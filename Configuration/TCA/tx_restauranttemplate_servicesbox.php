<?php

defined('TYPO3') or die();

return [
    'ctrl' => [
        'title' => 'LLL:EXT:restaurant_template/Resources/Private/Language/locallang_db.xlf:tx_restauranttemplate_servicesbox',
        'label' => 'tx_restauranttemplate_servicemaintitle',
        'tstamp' => 'tstamp',
        'crdate' => 'crdate',
        'delete' => 'deleted',
        'sortby' => 'sorting',
        'versioningWS' => true,
        'languageField' => 'sys_language_uid',
        'transOrigPointerField' => 'l10n_parent',
        'transOrigDiffSourceField' => 'l10n_diffsource',
        'translationSource' => 'l10n_source',
        'enablecolumns' => [
            'disabled' => 'hidden',
            'starttime' => 'starttime',
            'endtime' => 'endtime',
        ],
        'iconfile' => 'EXT:restaurant_template/Resources/Public/Icons/Extension.png',
        'hideTable' => true,
        'security' => [
            'ignorePageTypeRestriction' => true,
        ],
    ],
    'types' => [
        1 => [
            'showitem' => '--palette--;;language, hidden, tx_restauranttemplate_serviceimage, tx_restauranttemplate_servicemaintitle, tx_restauranttemplate_servicemaintitle2, tx_restauranttemplate_servicedescription, tx_restauranttemplate_servicessubnamesbox, --div--;LLL:EXT:core/Resources/Private/Language/Form/locallang_tabs.xlf:access, starttime, endtime',
        ],
    ],
    'palettes' => [
        'language' => [
            'showitem' => 'sys_language_uid, l10n_parent',
        ],
    ],
    'columns' => [
        'parentid' => [
            'config' => [
                'type' => 'passthrough',
            ],
        ],
        'parenttable' => [
            'config' => [
                'type' => 'passthrough',
            ],
        ],
        'tx_restauranttemplate_serviceimage' => [
            'exclude' => true,
            'label' => 'LLL:EXT:restaurant_template/Resources/Private/Language/locallang_db.xlf:tx_restauranttemplate_servicesbox.tx_restauranttemplate_serviceimage',
            'config' => [
                'type' => 'file',
                'allowed' => 'common-image-types',
            ],
        ],
        'tx_restauranttemplate_servicemaintitle' => [
            'exclude' => true,
            'label' => 'LLL:EXT:restaurant_template/Resources/Private/Language/locallang_db.xlf:tx_restauranttemplate_servicesbox.tx_restauranttemplate_servicemaintitle',
            'config' => [
                'type' => 'input',
                'size' => 50,
                'max' => 255,
            ],
        ],
        'tx_restauranttemplate_servicemaintitle2' => [
            'exclude' => true,
            'label' => 'LLL:EXT:restaurant_template/Resources/Private/Language/locallang_db.xlf:tx_restauranttemplate_servicesbox.tx_restauranttemplate_servicemaintitle2',
            'config' => [
                'type' => 'input',
                'size' => 50,
                'max' => 255,
            ],
        ],
        'tx_restauranttemplate_servicedescription' => [
            'exclude' => true,
            'label' => 'LLL:EXT:restaurant_template/Resources/Private/Language/locallang_db.xlf:tx_restauranttemplate_servicesbox.tx_restauranttemplate_servicedescription',
            'config' => [
                'type' => 'input',
                'size' => 50,
                'max' => 255,
            ],
        ],
        'tx_restauranttemplate_servicessubnamesbox' => [
            'exclude' => true,
            'label' => 'LLL:EXT:restaurant_template/Resources/Private/Language/locallang_db.xlf:tx_restauranttemplate_servicesbox.tx_restauranttemplate_servicessubnamesbox',
            'config' => [
                'type' => 'inline',
                'foreign_table' => 'tx_restauranttemplate_servicessubnamesbox',
                'foreign_field' => 'parentid',
                'foreign_table_field' => 'parenttable',
                'appearance' => [
                    'useSortable' => true,
                    'levelLinksPosition' => 'top',
                    'showPossibleLocalizationRecords' => true,
                    'enabledControls' => [
                        'dragdrop' => true,
                        'localize' => true,
                    ],
                ],
            ],
        ],
    ],
];
