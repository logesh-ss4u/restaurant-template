<?php

defined('TYPO3') or die();

// Static TypoScript for sys_template based sites (alternative to the site set "restaurant-template/site")
\TYPO3\CMS\Core\Utility\ExtensionManagementUtility::addStaticFile(
    'restaurant_template',
    'Configuration/TypoScript',
    'Restaurant Template'
);
