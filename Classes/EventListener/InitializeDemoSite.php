<?php

declare(strict_types=1);

namespace RestaurantTemplate\RestaurantTemplate\EventListener;

use Psr\Log\LoggerInterface;
use Symfony\Component\Yaml\Yaml;
use TYPO3\CMS\Core\Attribute\AsEventListener;
use TYPO3\CMS\Core\Configuration\SiteConfiguration;
use TYPO3\CMS\Core\Configuration\SiteWriter;
use TYPO3\CMS\Core\Core\Environment;
use TYPO3\CMS\Core\Database\Connection;
use TYPO3\CMS\Core\Database\ConnectionPool;
use TYPO3\CMS\Core\Package\Event\PackageInitializationEvent;
use TYPO3\CMS\Core\Package\Initialization\ImportStaticSqlDataOnPackageInitialization;
use TYPO3\CMS\Core\Package\PackageManager;
use TYPO3\CMS\Core\Registry;
use TYPO3\CMS\Core\Utility\ExtensionManagementUtility;
use TYPO3\CMS\Core\Utility\PathUtility;

/**
 * Completes the demo site after TYPO3 imported ext_tables_static+adt.sql
 * ("extension:setup", or activation in the Extension Manager followed by "extension:setup"):
 *
 * - writes the site configuration (Initialisation/Site/restaurant-template/config.yaml).
 *   A site that the TYPO3 installer created for root page 1 is replaced: its "base"
 *   is kept and its placeholder setup.typoscript is renamed to setup.typoscript.bak.
 * - imports the demo records of the optional extension go_maps_ext (map) and adds its
 *   site set, when it is installed. When it is installed later, the records are imported
 *   on its own setup.
 */
final class InitializeDemoSite
{
    private const EXTENSION_KEY = 'restaurant_template';
    private const SITE_IDENTIFIER = 'restaurant-template';
    private const SITE_SET = 'restaurant-template/site';
    private const ROOT_PAGE_ID = 1;
    private const REGISTRY_NAMESPACE = 'tx_restauranttemplate';

    /**
     * Optional extensions: demo data file in Initialisation/Data/ and site set to add.
     */
    private const OPTIONAL_EXTENSIONS = [
        'go_maps_ext' => [
            'file' => 'go_maps_ext.php',
            'table' => 'tx_gomapsext_domain_model_map',
            'set' => 'clickstorm/go-maps-ext',
        ],
    ];

    public function __construct(
        private readonly Registry $registry,
        private readonly SiteConfiguration $siteConfiguration,
        private readonly SiteWriter $siteWriter,
        private readonly ConnectionPool $connectionPool,
        private readonly PackageManager $packageManager,
        private readonly LoggerInterface $logger,
    ) {}

    #[AsEventListener(identifier: 'restaurant-template/initialize-demo-site', after: ImportStaticSqlDataOnPackageInitialization::class)]
    public function __invoke(PackageInitializationEvent $event): void
    {
        $extensionKey = $event->getExtensionKey();
        if ($extensionKey === self::EXTENSION_KEY) {
            $importedHash = $this->getImportedDemoDataHash();
            if ($importedHash === '') {
                return;
            }
            if ($this->registry->get(self::REGISTRY_NAMESPACE, 'siteConfigurationWritten') !== $importedHash) {
                $this->writeSiteConfiguration();
                $this->registry->set(self::REGISTRY_NAMESPACE, 'siteConfigurationWritten', $importedHash);
            }
            foreach (array_keys(self::OPTIONAL_EXTENSIONS) as $optionalExtension) {
                $this->importOptionalExtensionData($optionalExtension);
            }
        } elseif (isset(self::OPTIONAL_EXTENSIONS[$extensionKey])
            && $this->packageManager->isPackageActive(self::EXTENSION_KEY)
            && $this->getImportedDemoDataHash() !== ''
        ) {
            $this->importOptionalExtensionData($extensionKey);
        }
    }

    /**
     * Hash of ext_tables_static+adt.sql as stored by TYPO3 after the import,
     * empty string if the demo data was not imported (yet).
     */
    private function getImportedDemoDataHash(): string
    {
        $file = ExtensionManagementUtility::extPath(self::EXTENSION_KEY) . 'ext_tables_static+adt.sql';
        // Registry key of TYPO3 14 / of TYPO3 13
        $hash = $this->registry->get('extensionDataImport', self::EXTENSION_KEY . ':ext_tables_static+adt.sql')
            ?: $this->registry->get('extensionDataImport', PathUtility::stripPathSitePrefix($file));
        return is_string($hash) || is_int($hash) ? (string)$hash : '';
    }

    private function writeSiteConfiguration(): void
    {
        $template = Yaml::parseFile(
            ExtensionManagementUtility::extPath(self::EXTENSION_KEY) . 'Initialisation/Site/' . self::SITE_IDENTIFIER . '/config.yaml'
        );
        $identifier = self::SITE_IDENTIFIER;
        $replace = null;
        foreach ($this->siteConfiguration->resolveAllExistingSites(false) as $site) {
            $configuration = $site->getConfiguration();
            if ($site->getRootPageId() === self::ROOT_PAGE_ID) {
                if (in_array(self::SITE_SET, $configuration['dependencies'] ?? [], true)) {
                    // Already configured (e.g. by a previous run): keep it
                    return;
                }
                $replace = $site;
                break;
            }
            // A site whose root page was removed by the demo data import (e.g. the "Home" page that
            // "typo3 setup --create-site" created when the template was already installed)
            if ($replace === null && !$this->pageExists($site->getRootPageId())) {
                $replace = $site;
            }
        }
        if ($replace !== null) {
            // Replace the installer's site and keep its base URL
            $identifier = $replace->getIdentifier();
            $base = $replace->getConfiguration()['base'] ?? '';
            if ($base !== '') {
                $template['base'] = $base;
            }
            $siteTypoScript = Environment::getConfigPath() . '/sites/' . $identifier . '/setup.typoscript';
            if (is_file($siteTypoScript)) {
                rename($siteTypoScript, $siteTypoScript . '.bak');
            }
        }
        $this->siteWriter->write($identifier, $template);
        $this->logger->info('restaurant_template: site configuration "{site}" written', ['site' => $identifier]);
    }

    private function importOptionalExtensionData(string $extensionKey): void
    {
        $config = self::OPTIONAL_EXTENSIONS[$extensionKey];
        if (!$this->packageManager->isPackageActive($extensionKey)
            || $this->registry->get(self::REGISTRY_NAMESPACE, 'optionalDataImported:' . $extensionKey)
            || !$this->tableExists($config['table'])
        ) {
            return;
        }
        $file = ExtensionManagementUtility::extPath(self::EXTENSION_KEY) . 'Initialisation/Data/' . $config['file'];
        $data = is_file($file) ? include $file : [];
        foreach ($data as $table => $rows) {
            $connection = $this->connectionPool->getConnectionForTable($table);
            foreach ($rows as $row) {
                try {
                    $connection->insert($table, $row);
                } catch (\Throwable $e) {
                    $this->logger->warning('restaurant_template: demo record of {extension} not imported: {error}', [
                        'extension' => $extensionKey,
                        'error' => $e->getMessage(),
                    ]);
                }
            }
        }
        $this->addSiteSet($config['set']);
        $this->registry->set(self::REGISTRY_NAMESPACE, 'optionalDataImported:' . $extensionKey, 1);
    }

    private function addSiteSet(string $set): void
    {
        foreach ($this->siteConfiguration->resolveAllExistingSites(false) as $site) {
            $configuration = $site->getConfiguration();
            $dependencies = $configuration['dependencies'] ?? [];
            if ($site->getRootPageId() !== self::ROOT_PAGE_ID
                || !in_array(self::SITE_SET, $dependencies, true)
                || in_array($set, $dependencies, true)
            ) {
                continue;
            }
            // Load the raw configuration to not persist resolved placeholders
            $rawConfiguration = $this->siteConfiguration->load($site->getIdentifier());
            $rawConfiguration['dependencies'] = array_values(array_unique([...($rawConfiguration['dependencies'] ?? []), $set]));
            $this->siteWriter->write($site->getIdentifier(), $rawConfiguration);
        }
    }

    private function pageExists(int $uid): bool
    {
        $queryBuilder = $this->connectionPool->getQueryBuilderForTable('pages');
        $queryBuilder->getRestrictions()->removeAll();
        return (bool)$queryBuilder->count('uid')
            ->from('pages')
            ->where($queryBuilder->expr()->eq('uid', $queryBuilder->createNamedParameter($uid, Connection::PARAM_INT)))
            ->executeQuery()
            ->fetchOne();
    }

    private function tableExists(string $table): bool
    {
        try {
            return $this->connectionPool->getConnectionForTable($table)->createSchemaManager()->tablesExist([$table]);
        } catch (\Throwable) {
            return false;
        }
    }
}
