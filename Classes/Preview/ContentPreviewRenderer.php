<?php

declare(strict_types=1);

namespace RestaurantTemplate\RestaurantTemplate\Preview;

use TYPO3\CMS\Backend\Preview\StandardContentPreviewRenderer;
use TYPO3\CMS\Backend\Utility\BackendUtility;
use TYPO3\CMS\Backend\View\BackendLayout\Grid\GridColumnItem;
use TYPO3\CMS\Core\Database\Connection;
use TYPO3\CMS\Core\Database\ConnectionPool;
use TYPO3\CMS\Core\Database\Query\Restriction\DeletedRestriction;
use TYPO3\CMS\Core\Database\Query\Restriction\WorkspaceRestriction;
use TYPO3\CMS\Core\Resource\FileRepository;
use TYPO3\CMS\Core\Utility\GeneralUtility;
use TYPO3\CMS\Core\View\ViewFactoryData;
use TYPO3\CMS\Core\View\ViewFactoryInterface;

/**
 * Backend preview ("Page" module) of the restaurant template content elements.
 *
 * Renders Resources/Private/Backend/Templates/Content/<Type>.html with
 * - {row}: the raw tt_content record
 * - {processedRow}: the record with inline children (recursively) and file
 *   references resolved to arrays
 *
 * Replaces the tt_content_drawItem hook (PageLayoutView) of version 1.0.0.
 */
class ContentPreviewRenderer extends StandardContentPreviewRenderer
{
    private const TEMPLATE_PATH = 'EXT:restaurant_template/Resources/Private/Backend/Templates/Content/';

    public function renderPageModulePreviewContent(GridColumnItem $item): string
    {
        // TYPO3 14: getRow() returns the array, getRecord() a record object. TYPO3 13: getRecord() returns the array.
        $row = method_exists($item, 'getRow') ? $item->getRow() : $item->getRecord();
        $templateName = GeneralUtility::underscoredToUpperCamelCase(
            explode('_', (string)($row['CType'] ?? ''), 2)[1] ?? ''
        );
        $templateFile = GeneralUtility::getFileAbsFileName(self::TEMPLATE_PATH . $templateName . '.html');
        if ($templateName === '' || $templateFile === '' || !is_file($templateFile)) {
            return parent::renderPageModulePreviewContent($item);
        }

        $view = GeneralUtility::makeInstance(ViewFactoryInterface::class)->create(new ViewFactoryData(
            templatePathAndFilename: $templateFile,
            request: $GLOBALS['TYPO3_REQUEST'] ?? null,
        ));
        $view->assignMultiple([
            'row' => $row,
            'processedRow' => $this->processRecord('tt_content', $row),
        ]);
        $content = $view->render();

        return method_exists($item, 'getRow')
            ? $this->linkEditContent($content, $item->getRecord())
            : $this->linkEditContent($content, $row);
    }

    /**
     * Resolves inline (child table) and file fields of a record.
     */
    protected function processRecord(string $table, array $row): array
    {
        $processed = $row;
        $uid = (int)($row['_ORIG_uid'] ?? $row['uid'] ?? 0);
        foreach ($GLOBALS['TCA'][$table]['columns'] ?? [] as $field => $fieldConfig) {
            if (!str_starts_with($field, 'tx_restauranttemplate_')) {
                continue;
            }
            $config = $fieldConfig['config'] ?? [];
            if (($config['type'] ?? '') === 'file') {
                $processed[$field] = $this->getFiles($table, $field, $row);
            } elseif (($config['type'] ?? '') === 'inline' && !empty($config['foreign_field'])) {
                $processed[$field] = array_map(
                    fn(array $child): array => $this->processRecord($config['foreign_table'], $child),
                    $this->getChildren($config['foreign_table'], $config['foreign_field'], $config['foreign_table_field'] ?? '', $table, $uid)
                );
            }
        }
        return $processed;
    }

    protected function getChildren(string $childTable, string $foreignField, string $foreignTableField, string $parentTable, int $parentUid): array
    {
        if ($parentUid <= 0) {
            return [];
        }
        $queryBuilder = GeneralUtility::makeInstance(ConnectionPool::class)->getQueryBuilderForTable($childTable);
        $queryBuilder->getRestrictions()
            ->removeAll()
            ->add(GeneralUtility::makeInstance(DeletedRestriction::class))
            ->add(GeneralUtility::makeInstance(WorkspaceRestriction::class, $this->getBackendUser()->workspace));
        $queryBuilder->select('*')
            ->from($childTable)
            ->where($queryBuilder->expr()->eq($foreignField, $queryBuilder->createNamedParameter($parentUid, Connection::PARAM_INT)))
            ->orderBy('sorting');
        if ($foreignTableField !== '') {
            $queryBuilder->andWhere(
                $queryBuilder->expr()->eq($foreignTableField, $queryBuilder->createNamedParameter($parentTable))
            );
        }
        $children = [];
        foreach ($queryBuilder->executeQuery()->fetchAllAssociative() as $child) {
            BackendUtility::workspaceOL($childTable, $child);
            if (is_array($child)) {
                $children[] = $child;
            }
        }
        return $children;
    }

    /**
     * @return list<array{uid: int, name: string, title: string, hidden: bool}>
     */
    protected function getFiles(string $table, string $field, array $row): array
    {
        $files = [];
        try {
            $references = GeneralUtility::makeInstance(FileRepository::class)
                ->findByRelation($table, $field, (int)($row['_ORIG_uid'] ?? $row['uid']));
        } catch (\Throwable) {
            return [];
        }
        foreach ($references as $reference) {
            try {
                $files[] = [
                    'uid' => $reference->getUid(),
                    'name' => $reference->getName(),
                    'title' => (string)$reference->getTitle(),
                    'hidden' => (bool)$reference->getProperty('hidden'),
                ];
            } catch (\Throwable) {
                // File is missing in the storage: skip it in the preview
            }
        }
        return $files;
    }
}
