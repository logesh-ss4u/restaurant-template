<?php

defined('TYPO3') or die();

// CKEditor 5 preset of the template (used via page TSconfig RTE.default.preset)
$GLOBALS['TYPO3_CONF_VARS']['RTE']['Presets']['restaurant_template'] = 'EXT:restaurant_template/Configuration/RTE/Default.yaml';

// EXT:form configuration (booking form) for the form editor/backend in TYPO3 13.4.
// TYPO3 14 discovers Configuration/Form/RestaurantTemplate/config.yaml automatically.
if ((new \TYPO3\CMS\Core\Information\Typo3Version())->getMajorVersion() < 14) {
    \TYPO3\CMS\Core\Utility\ExtensionManagementUtility::addTypoScriptSetup(
        'module.tx_form.settings.yamlConfigurations.1732785701 = EXT:restaurant_template/Configuration/Form/RestaurantTemplate/config.yaml'
    );
}
