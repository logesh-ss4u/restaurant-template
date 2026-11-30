<?php

defined('TYPO3') or die();

return [
    'ctrl' => [
        'title' => 'LLL:EXT:restaurant_template/Resources/Private/Language/locallang_db.xlf:tx_restauranttemplate_clientsboxmain',
        'label' => 'tx_restauranttemplate_client1name',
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
            'showitem' => '--palette--;;language, hidden, tx_restauranttemplate_client1img, tx_restauranttemplate_client1name, tx_restauranttemplate_client1position, tx_restauranttemplate_client1comment, tx_restauranttemplate_client2img, tx_restauranttemplate_client2name, tx_restauranttemplate_client2position, tx_restauranttemplate_client2comment, --div--;LLL:EXT:core/Resources/Private/Language/Form/locallang_tabs.xlf:access, starttime, endtime',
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
        'tx_restauranttemplate_client1img' => [
            'exclude' => true,
            'label' => 'LLL:EXT:restaurant_template/Resources/Private/Language/locallang_db.xlf:tx_restauranttemplate_clientsboxmain.tx_restauranttemplate_client1img',
            'config' => [
                'type' => 'file',
                'allowed' => 'common-image-types',
            ],
        ],
        'tx_restauranttemplate_client1name' => [
            'exclude' => true,
            'label' => 'LLL:EXT:restaurant_template/Resources/Private/Language/locallang_db.xlf:tx_restauranttemplate_clientsboxmain.tx_restauranttemplate_client1name',
            'config' => [
                'type' => 'input',
                'size' => 50,
                'max' => 255,
            ],
        ],
        'tx_restauranttemplate_client1position' => [
            'exclude' => true,
            'label' => 'LLL:EXT:restaurant_template/Resources/Private/Language/locallang_db.xlf:tx_restauranttemplate_clientsboxmain.tx_restauranttemplate_client1position',
            'config' => [
                'type' => 'input',
                'size' => 50,
                'max' => 255,
            ],
        ],
        'tx_restauranttemplate_client1comment' => [
            'exclude' => true,
            'label' => 'LLL:EXT:restaurant_template/Resources/Private/Language/locallang_db.xlf:tx_restauranttemplate_clientsboxmain.tx_restauranttemplate_client1comment',
            'config' => [
                'type' => 'text',
                'cols' => 40,
                'rows' => 5,
            ],
        ],
        'tx_restauranttemplate_client2img' => [
            'exclude' => true,
            'label' => 'LLL:EXT:restaurant_template/Resources/Private/Language/locallang_db.xlf:tx_restauranttemplate_clientsboxmain.tx_restauranttemplate_client2img',
            'config' => [
                'type' => 'file',
                'allowed' => 'common-image-types',
            ],
        ],
        'tx_restauranttemplate_client2name' => [
            'exclude' => true,
            'label' => 'LLL:EXT:restaurant_template/Resources/Private/Language/locallang_db.xlf:tx_restauranttemplate_clientsboxmain.tx_restauranttemplate_client2name',
            'config' => [
                'type' => 'input',
                'size' => 50,
                'max' => 255,
            ],
        ],
        'tx_restauranttemplate_client2position' => [
            'exclude' => true,
            'label' => 'LLL:EXT:restaurant_template/Resources/Private/Language/locallang_db.xlf:tx_restauranttemplate_clientsboxmain.tx_restauranttemplate_client2position',
            'config' => [
                'type' => 'input',
                'size' => 50,
                'max' => 255,
            ],
        ],
        'tx_restauranttemplate_client2comment' => [
            'exclude' => true,
            'label' => 'LLL:EXT:restaurant_template/Resources/Private/Language/locallang_db.xlf:tx_restauranttemplate_clientsboxmain.tx_restauranttemplate_client2comment',
            'config' => [
                'type' => 'text',
                'cols' => 40,
                'rows' => 5,
            ],
        ],
    ],
];
