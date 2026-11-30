<?php

defined('TYPO3') or die();

return [
    'ctrl' => [
        'title' => 'LLL:EXT:restaurant_template/Resources/Private/Language/locallang_db.xlf:tx_restauranttemplate_portfolioitems',
        'label' => 'tx_restauranttemplate_fulltitleitem',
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
            'showitem' => '--palette--;;language, hidden, tx_restauranttemplate_fulltitleitem, tx_restauranttemplate_shorttitleitem, tx_restauranttemplate_descriptionitem, tx_restauranttemplate_categoriesitem, tx_restauranttemplate_tagsitem, tx_restauranttemplate_thumbnailimage, tx_restauranttemplate_imagesitem, --div--;LLL:EXT:core/Resources/Private/Language/Form/locallang_tabs.xlf:access, starttime, endtime',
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
        'tx_restauranttemplate_fulltitleitem' => [
            'exclude' => true,
            'label' => 'LLL:EXT:restaurant_template/Resources/Private/Language/locallang_db.xlf:tx_restauranttemplate_portfolioitems.tx_restauranttemplate_fulltitleitem',
            'config' => [
                'type' => 'input',
                'size' => 50,
                'max' => 255,
            ],
        ],
        'tx_restauranttemplate_shorttitleitem' => [
            'exclude' => true,
            'label' => 'LLL:EXT:restaurant_template/Resources/Private/Language/locallang_db.xlf:tx_restauranttemplate_portfolioitems.tx_restauranttemplate_shorttitleitem',
            'config' => [
                'type' => 'input',
                'size' => 50,
                'max' => 255,
            ],
        ],
        'tx_restauranttemplate_descriptionitem' => [
            'exclude' => true,
            'label' => 'LLL:EXT:restaurant_template/Resources/Private/Language/locallang_db.xlf:tx_restauranttemplate_portfolioitems.tx_restauranttemplate_descriptionitem',
            'config' => [
                'type' => 'text',
                'cols' => 40,
                'rows' => 5,
                'enableRichtext' => true,
            ],
        ],
        'tx_restauranttemplate_categoriesitem' => [
            'exclude' => true,
            'label' => 'LLL:EXT:restaurant_template/Resources/Private/Language/locallang_db.xlf:tx_restauranttemplate_portfolioitems.tx_restauranttemplate_categoriesitem',
            'config' => [
                'type' => 'inline',
                'foreign_table' => 'tx_restauranttemplate_categoriesitem',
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
        'tx_restauranttemplate_tagsitem' => [
            'exclude' => true,
            'label' => 'LLL:EXT:restaurant_template/Resources/Private/Language/locallang_db.xlf:tx_restauranttemplate_portfolioitems.tx_restauranttemplate_tagsitem',
            'config' => [
                'type' => 'input',
                'size' => 50,
                'max' => 255,
            ],
        ],
        'tx_restauranttemplate_thumbnailimage' => [
            'exclude' => true,
            'label' => 'LLL:EXT:restaurant_template/Resources/Private/Language/locallang_db.xlf:tx_restauranttemplate_portfolioitems.tx_restauranttemplate_thumbnailimage',
            'config' => [
                'type' => 'file',
                'allowed' => 'common-image-types',
            ],
        ],
        'tx_restauranttemplate_imagesitem' => [
            'exclude' => true,
            'label' => 'LLL:EXT:restaurant_template/Resources/Private/Language/locallang_db.xlf:tx_restauranttemplate_portfolioitems.tx_restauranttemplate_imagesitem',
            'config' => [
                'type' => 'file',
                'allowed' => 'common-image-types',
            ],
        ],
    ],
];
