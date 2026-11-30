<?php

defined('TYPO3') or die();

// Page TSconfig for sites without the site set "restaurant-template/site" (page properties > Resources)
\TYPO3\CMS\Core\Utility\ExtensionManagementUtility::registerPageTSConfigFile(
    'restaurant_template',
    'Configuration/TsConfig/Page/All.tsconfig',
    'Restaurant Template'
);
