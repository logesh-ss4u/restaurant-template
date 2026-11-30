<?php

defined('TYPO3') or die();

use RestaurantTemplate\RestaurantTemplate\Preview\ContentPreviewRenderer;
use TYPO3\CMS\Core\Utility\ExtensionManagementUtility;

$ll = 'LLL:EXT:restaurant_template/Resources/Private/Language/locallang_db.xlf:';

// Additional tt_content fields of the restaurant template content elements
ExtensionManagementUtility::addTCAcolumns('tt_content', [
    'tx_restauranttemplate_bannerbutton' => [
        'exclude' => true,
        'label' => 'LLL:EXT:restaurant_template/Resources/Private/Language/locallang_db.xlf:tt_content.tx_restauranttemplate_bannerbutton',
        'config' => [
            'type' => 'input',
            'size' => 50,
            'max' => 255,
        ],
    ],
    'tx_restauranttemplate_bannerimagesbox' => [
        'exclude' => true,
        'label' => 'LLL:EXT:restaurant_template/Resources/Private/Language/locallang_db.xlf:tt_content.tx_restauranttemplate_bannerimagesbox',
        'config' => [
            'type' => 'inline',
            'foreign_table' => 'tx_restauranttemplate_bannerimagesbox',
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
    'tx_restauranttemplate_bannersubtitle' => [
        'exclude' => true,
        'label' => 'LLL:EXT:restaurant_template/Resources/Private/Language/locallang_db.xlf:tt_content.tx_restauranttemplate_bannersubtitle',
        'config' => [
            'type' => 'input',
            'size' => 50,
            'max' => 255,
        ],
    ],
    'tx_restauranttemplate_bannertitle' => [
        'exclude' => true,
        'label' => 'LLL:EXT:restaurant_template/Resources/Private/Language/locallang_db.xlf:tt_content.tx_restauranttemplate_bannertitle',
        'config' => [
            'type' => 'input',
            'size' => 50,
            'max' => 255,
        ],
    ],
    'tx_restauranttemplate_bannertitlesbox' => [
        'exclude' => true,
        'label' => 'LLL:EXT:restaurant_template/Resources/Private/Language/locallang_db.xlf:tt_content.tx_restauranttemplate_bannertitlesbox',
        'config' => [
            'type' => 'inline',
            'foreign_table' => 'tx_restauranttemplate_bannertitlesbox',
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
    'tx_restauranttemplate_businesscard' => [
        'exclude' => true,
        'label' => 'LLL:EXT:restaurant_template/Resources/Private/Language/locallang_db.xlf:tt_content.tx_restauranttemplate_businesscard',
        'config' => [
            'type' => 'inline',
            'foreign_table' => 'tx_restauranttemplate_businesscard',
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
    'tx_restauranttemplate_categoriesbox' => [
        'exclude' => true,
        'label' => 'LLL:EXT:restaurant_template/Resources/Private/Language/locallang_db.xlf:tt_content.tx_restauranttemplate_categoriesbox',
        'config' => [
            'type' => 'inline',
            'foreign_table' => 'tx_restauranttemplate_categoriesbox',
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
    'tx_restauranttemplate_clientsboxmain' => [
        'exclude' => true,
        'label' => 'LLL:EXT:restaurant_template/Resources/Private/Language/locallang_db.xlf:tt_content.tx_restauranttemplate_clientsboxmain',
        'config' => [
            'type' => 'inline',
            'foreign_table' => 'tx_restauranttemplate_clientsboxmain',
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
    'tx_restauranttemplate_clientstitleone' => [
        'exclude' => true,
        'label' => 'LLL:EXT:restaurant_template/Resources/Private/Language/locallang_db.xlf:tt_content.tx_restauranttemplate_clientstitleone',
        'config' => [
            'type' => 'input',
            'size' => 50,
            'max' => 255,
        ],
    ],
    'tx_restauranttemplate_clientstitletwo' => [
        'exclude' => true,
        'label' => 'LLL:EXT:restaurant_template/Resources/Private/Language/locallang_db.xlf:tt_content.tx_restauranttemplate_clientstitletwo',
        'config' => [
            'type' => 'input',
            'size' => 50,
            'max' => 255,
        ],
    ],
    'tx_restauranttemplate_contactheadertextbottom' => [
        'exclude' => true,
        'label' => 'LLL:EXT:restaurant_template/Resources/Private/Language/locallang_db.xlf:tt_content.tx_restauranttemplate_contactheadertextbottom',
        'config' => [
            'type' => 'input',
            'size' => 50,
            'max' => 255,
        ],
    ],
    'tx_restauranttemplate_contactheadertexttop' => [
        'exclude' => true,
        'label' => 'LLL:EXT:restaurant_template/Resources/Private/Language/locallang_db.xlf:tt_content.tx_restauranttemplate_contactheadertexttop',
        'config' => [
            'type' => 'input',
            'size' => 50,
            'max' => 255,
        ],
    ],
    'tx_restauranttemplate_contactheadertitle' => [
        'exclude' => true,
        'label' => 'LLL:EXT:restaurant_template/Resources/Private/Language/locallang_db.xlf:tt_content.tx_restauranttemplate_contactheadertitle',
        'config' => [
            'type' => 'input',
            'size' => 50,
            'max' => 255,
        ],
    ],
    'tx_restauranttemplate_contacttitlebottom' => [
        'exclude' => true,
        'label' => 'LLL:EXT:restaurant_template/Resources/Private/Language/locallang_db.xlf:tt_content.tx_restauranttemplate_contacttitlebottom',
        'config' => [
            'type' => 'input',
            'size' => 50,
            'max' => 255,
        ],
    ],
    'tx_restauranttemplate_contacttitlehoursone' => [
        'exclude' => true,
        'label' => 'LLL:EXT:restaurant_template/Resources/Private/Language/locallang_db.xlf:tt_content.tx_restauranttemplate_contacttitlehoursone',
        'config' => [
            'type' => 'input',
            'size' => 50,
            'max' => 255,
        ],
    ],
    'tx_restauranttemplate_contacttitlehourstwo' => [
        'exclude' => true,
        'label' => 'LLL:EXT:restaurant_template/Resources/Private/Language/locallang_db.xlf:tt_content.tx_restauranttemplate_contacttitlehourstwo',
        'config' => [
            'type' => 'input',
            'size' => 50,
            'max' => 255,
        ],
    ],
    'tx_restauranttemplate_contacttitleone' => [
        'exclude' => true,
        'label' => 'LLL:EXT:restaurant_template/Resources/Private/Language/locallang_db.xlf:tt_content.tx_restauranttemplate_contacttitleone',
        'config' => [
            'type' => 'input',
            'size' => 50,
            'max' => 255,
        ],
    ],
    'tx_restauranttemplate_contacttitletop' => [
        'exclude' => true,
        'label' => 'LLL:EXT:restaurant_template/Resources/Private/Language/locallang_db.xlf:tt_content.tx_restauranttemplate_contacttitletop',
        'config' => [
            'type' => 'input',
            'size' => 50,
            'max' => 255,
        ],
    ],
    'tx_restauranttemplate_contacttitletwo' => [
        'exclude' => true,
        'label' => 'LLL:EXT:restaurant_template/Resources/Private/Language/locallang_db.xlf:tt_content.tx_restauranttemplate_contacttitletwo',
        'config' => [
            'type' => 'input',
            'size' => 50,
            'max' => 255,
        ],
    ],
    'tx_restauranttemplate_logo' => [
        'exclude' => true,
        'label' => 'LLL:EXT:restaurant_template/Resources/Private/Language/locallang_db.xlf:tt_content.tx_restauranttemplate_logo',
        'config' => [
            'type' => 'file',
            'allowed' => 'common-image-types',
        ],
    ],
    'tx_restauranttemplate_logotext' => [
        'exclude' => true,
        'label' => 'LLL:EXT:restaurant_template/Resources/Private/Language/locallang_db.xlf:tt_content.tx_restauranttemplate_logotext',
        'config' => [
            'type' => 'input',
            'size' => 50,
            'max' => 255,
        ],
    ],
    'tx_restauranttemplate_portfolioitems' => [
        'exclude' => true,
        'label' => 'LLL:EXT:restaurant_template/Resources/Private/Language/locallang_db.xlf:tt_content.tx_restauranttemplate_portfolioitems',
        'config' => [
            'type' => 'inline',
            'foreign_table' => 'tx_restauranttemplate_portfolioitems',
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
    'tx_restauranttemplate_portfoliosubtitle' => [
        'exclude' => true,
        'label' => 'LLL:EXT:restaurant_template/Resources/Private/Language/locallang_db.xlf:tt_content.tx_restauranttemplate_portfoliosubtitle',
        'config' => [
            'type' => 'input',
            'size' => 50,
            'max' => 255,
        ],
    ],
    'tx_restauranttemplate_portfoliotitle' => [
        'exclude' => true,
        'label' => 'LLL:EXT:restaurant_template/Resources/Private/Language/locallang_db.xlf:tt_content.tx_restauranttemplate_portfoliotitle',
        'config' => [
            'type' => 'input',
            'size' => 50,
            'max' => 255,
        ],
    ],
    'tx_restauranttemplate_row1hoursleft' => [
        'exclude' => true,
        'label' => 'LLL:EXT:restaurant_template/Resources/Private/Language/locallang_db.xlf:tt_content.tx_restauranttemplate_row1hoursleft',
        'config' => [
            'type' => 'input',
            'size' => 50,
            'max' => 255,
        ],
    ],
    'tx_restauranttemplate_row1hoursright' => [
        'exclude' => true,
        'label' => 'LLL:EXT:restaurant_template/Resources/Private/Language/locallang_db.xlf:tt_content.tx_restauranttemplate_row1hoursright',
        'config' => [
            'type' => 'input',
            'size' => 50,
            'max' => 255,
        ],
    ],
    'tx_restauranttemplate_row1left' => [
        'exclude' => true,
        'label' => 'LLL:EXT:restaurant_template/Resources/Private/Language/locallang_db.xlf:tt_content.tx_restauranttemplate_row1left',
        'config' => [
            'type' => 'input',
            'size' => 50,
            'max' => 255,
        ],
    ],
    'tx_restauranttemplate_row1right' => [
        'exclude' => true,
        'label' => 'LLL:EXT:restaurant_template/Resources/Private/Language/locallang_db.xlf:tt_content.tx_restauranttemplate_row1right',
        'config' => [
            'type' => 'input',
            'size' => 50,
            'max' => 255,
        ],
    ],
    'tx_restauranttemplate_row2hoursleft' => [
        'exclude' => true,
        'label' => 'LLL:EXT:restaurant_template/Resources/Private/Language/locallang_db.xlf:tt_content.tx_restauranttemplate_row2hoursleft',
        'config' => [
            'type' => 'input',
            'size' => 50,
            'max' => 255,
        ],
    ],
    'tx_restauranttemplate_row2hoursright' => [
        'exclude' => true,
        'label' => 'LLL:EXT:restaurant_template/Resources/Private/Language/locallang_db.xlf:tt_content.tx_restauranttemplate_row2hoursright',
        'config' => [
            'type' => 'input',
            'size' => 50,
            'max' => 255,
        ],
    ],
    'tx_restauranttemplate_row2left' => [
        'exclude' => true,
        'label' => 'LLL:EXT:restaurant_template/Resources/Private/Language/locallang_db.xlf:tt_content.tx_restauranttemplate_row2left',
        'config' => [
            'type' => 'input',
            'size' => 50,
            'max' => 255,
        ],
    ],
    'tx_restauranttemplate_row2right' => [
        'exclude' => true,
        'label' => 'LLL:EXT:restaurant_template/Resources/Private/Language/locallang_db.xlf:tt_content.tx_restauranttemplate_row2right',
        'config' => [
            'type' => 'input',
            'size' => 50,
            'max' => 255,
        ],
    ],
    'tx_restauranttemplate_row3hoursleft' => [
        'exclude' => true,
        'label' => 'LLL:EXT:restaurant_template/Resources/Private/Language/locallang_db.xlf:tt_content.tx_restauranttemplate_row3hoursleft',
        'config' => [
            'type' => 'input',
            'size' => 50,
            'max' => 255,
        ],
    ],
    'tx_restauranttemplate_row3hoursright' => [
        'exclude' => true,
        'label' => 'LLL:EXT:restaurant_template/Resources/Private/Language/locallang_db.xlf:tt_content.tx_restauranttemplate_row3hoursright',
        'config' => [
            'type' => 'input',
            'size' => 50,
            'max' => 255,
        ],
    ],
    'tx_restauranttemplate_row3left' => [
        'exclude' => true,
        'label' => 'LLL:EXT:restaurant_template/Resources/Private/Language/locallang_db.xlf:tt_content.tx_restauranttemplate_row3left',
        'config' => [
            'type' => 'input',
            'size' => 50,
            'max' => 255,
        ],
    ],
    'tx_restauranttemplate_row3right' => [
        'exclude' => true,
        'label' => 'LLL:EXT:restaurant_template/Resources/Private/Language/locallang_db.xlf:tt_content.tx_restauranttemplate_row3right',
        'config' => [
            'type' => 'input',
            'size' => 50,
            'max' => 255,
        ],
    ],
    'tx_restauranttemplate_servicesbox' => [
        'exclude' => true,
        'label' => 'LLL:EXT:restaurant_template/Resources/Private/Language/locallang_db.xlf:tt_content.tx_restauranttemplate_servicesbox',
        'config' => [
            'type' => 'inline',
            'foreign_table' => 'tx_restauranttemplate_servicesbox',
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
    'tx_restauranttemplate_servicestitle' => [
        'exclude' => true,
        'label' => 'LLL:EXT:restaurant_template/Resources/Private/Language/locallang_db.xlf:tt_content.tx_restauranttemplate_servicestitle',
        'config' => [
            'type' => 'input',
            'size' => 50,
            'max' => 255,
        ],
    ],
    'tx_restauranttemplate_servicetexttop' => [
        'exclude' => true,
        'label' => 'LLL:EXT:restaurant_template/Resources/Private/Language/locallang_db.xlf:tt_content.tx_restauranttemplate_servicetexttop',
        'config' => [
            'type' => 'input',
            'size' => 50,
            'max' => 255,
        ],
    ],
    'tx_restauranttemplate_skillnamebox' => [
        'exclude' => true,
        'label' => 'LLL:EXT:restaurant_template/Resources/Private/Language/locallang_db.xlf:tt_content.tx_restauranttemplate_skillnamebox',
        'config' => [
            'type' => 'inline',
            'foreign_table' => 'tx_restauranttemplate_skillnamebox',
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
    'tx_restauranttemplate_teamsubtitle' => [
        'exclude' => true,
        'label' => 'LLL:EXT:restaurant_template/Resources/Private/Language/locallang_db.xlf:tt_content.tx_restauranttemplate_teamsubtitle',
        'config' => [
            'type' => 'input',
            'size' => 50,
            'max' => 255,
        ],
    ],
    'tx_restauranttemplate_teamtitle' => [
        'exclude' => true,
        'label' => 'LLL:EXT:restaurant_template/Resources/Private/Language/locallang_db.xlf:tt_content.tx_restauranttemplate_teamtitle',
        'config' => [
            'type' => 'input',
            'size' => 50,
            'max' => 255,
        ],
    ],
]);

// Own group in the CType select box and in the new content element wizard
$GLOBALS['TCA']['tt_content']['columns']['CType']['config']['itemGroups']['restauranttemplate'] = $ll . 'tt_content.CType.div._restauranttemplate_';

$contentElements = [
    'bannerslider' => 'content-carousel-image',
    'clientsbox' => 'content-quote',
    'contactbox' => 'content-briefcase',
    'contactheadbox' => 'content-header',
    'contacthours' => 'content-clock',
    'homelogo' => 'content-image',
    'ourteambox' => 'content-menu-card',
    'portfoliobox' => 'content-coffee',
    'servicesheaderbox' => 'content-text-teaser',
    'skillsbox' => 'content-target',
];

foreach ($contentElements as $name => $icon) {
    $cType = 'restauranttemplate_' . $name;
    ExtensionManagementUtility::addTcaSelectItem('tt_content', 'CType', [
        'label' => $ll . 'tt_content.CType.' . $cType,
        'description' => 'LLL:EXT:restaurant_template/Resources/Private/Language/locallang_db_new_content_el.xlf:wizards.newContentElement.' . $name . '_description',
        'value' => $cType,
        'icon' => $icon,
        'group' => 'restauranttemplate',
    ]);
    $GLOBALS['TCA']['tt_content']['ctrl']['typeicon_classes'][$cType] = $icon;
}

$GLOBALS['TCA']['tt_content']['types'] = array_replace($GLOBALS['TCA']['tt_content']['types'], [
    'restauranttemplate_bannerslider' => [
        'showitem' => 'tx_restauranttemplate_bannertitle,tx_restauranttemplate_bannersubtitle,tx_restauranttemplate_bannertitlesbox,tx_restauranttemplate_bannerbutton,tx_restauranttemplate_bannerimagesbox, --div--;LLL:EXT:frontend/Resources/Private/Language/locallang_ttc.xlf:tabs.appearance, --palette--;;frames, --palette--;;appearanceLinks, --div--;LLL:EXT:core/Resources/Private/Language/Form/locallang_tabs.xlf:categories, categories, --div--;LLL:EXT:core/Resources/Private/Language/Form/locallang_tabs.xlf:extended',
        'previewRenderer' => ContentPreviewRenderer::class,
    ],
    'restauranttemplate_clientsbox' => [
        'showitem' => 'tx_restauranttemplate_clientstitleone,tx_restauranttemplate_clientstitletwo,tx_restauranttemplate_clientsboxmain, --div--;LLL:EXT:frontend/Resources/Private/Language/locallang_ttc.xlf:tabs.appearance, --palette--;;frames, --palette--;;appearanceLinks, --div--;LLL:EXT:core/Resources/Private/Language/Form/locallang_tabs.xlf:categories, categories, --div--;LLL:EXT:core/Resources/Private/Language/Form/locallang_tabs.xlf:extended',
        'previewRenderer' => ContentPreviewRenderer::class,
    ],
    'restauranttemplate_contactbox' => [
        'showitem' => 'tx_restauranttemplate_contacttitleone,tx_restauranttemplate_contacttitletwo,tx_restauranttemplate_row1left,tx_restauranttemplate_row1right,tx_restauranttemplate_row2left,tx_restauranttemplate_row2right,tx_restauranttemplate_row3left,tx_restauranttemplate_row3right, --div--;LLL:EXT:frontend/Resources/Private/Language/locallang_ttc.xlf:tabs.appearance, --palette--;;frames, --palette--;;appearanceLinks, --div--;LLL:EXT:core/Resources/Private/Language/Form/locallang_tabs.xlf:categories, categories, --div--;LLL:EXT:core/Resources/Private/Language/Form/locallang_tabs.xlf:extended',
        'previewRenderer' => ContentPreviewRenderer::class,
    ],
    'restauranttemplate_contactheadbox' => [
        'showitem' => 'tx_restauranttemplate_contactheadertitle,tx_restauranttemplate_contactheadertexttop,tx_restauranttemplate_contactheadertextbottom, --div--;LLL:EXT:frontend/Resources/Private/Language/locallang_ttc.xlf:tabs.appearance, --palette--;;frames, --palette--;;appearanceLinks, --div--;LLL:EXT:core/Resources/Private/Language/Form/locallang_tabs.xlf:categories, categories, --div--;LLL:EXT:core/Resources/Private/Language/Form/locallang_tabs.xlf:extended',
        'previewRenderer' => ContentPreviewRenderer::class,
    ],
    'restauranttemplate_contacthours' => [
        'showitem' => 'tx_restauranttemplate_contacttitlehoursone,tx_restauranttemplate_contacttitlehourstwo,tx_restauranttemplate_row1hoursleft,tx_restauranttemplate_row1hoursright,tx_restauranttemplate_row2hoursleft,tx_restauranttemplate_row2hoursright,tx_restauranttemplate_row3hoursleft,tx_restauranttemplate_row3hoursright, --div--;LLL:EXT:frontend/Resources/Private/Language/locallang_ttc.xlf:tabs.appearance, --palette--;;frames, --palette--;;appearanceLinks, --div--;LLL:EXT:core/Resources/Private/Language/Form/locallang_tabs.xlf:categories, categories, --div--;LLL:EXT:core/Resources/Private/Language/Form/locallang_tabs.xlf:extended',
        'previewRenderer' => ContentPreviewRenderer::class,
    ],
    'restauranttemplate_homelogo' => [
        'showitem' => 'tx_restauranttemplate_logo,tx_restauranttemplate_logotext, --div--;LLL:EXT:frontend/Resources/Private/Language/locallang_ttc.xlf:tabs.appearance, --palette--;;frames, --palette--;;appearanceLinks, --div--;LLL:EXT:core/Resources/Private/Language/Form/locallang_tabs.xlf:categories, categories, --div--;LLL:EXT:core/Resources/Private/Language/Form/locallang_tabs.xlf:extended',
        'previewRenderer' => ContentPreviewRenderer::class,
    ],
    'restauranttemplate_ourteambox' => [
        'showitem' => 'tx_restauranttemplate_teamtitle,tx_restauranttemplate_teamsubtitle,tx_restauranttemplate_businesscard, --div--;LLL:EXT:frontend/Resources/Private/Language/locallang_ttc.xlf:tabs.appearance, --palette--;;frames, --palette--;;appearanceLinks, --div--;LLL:EXT:core/Resources/Private/Language/Form/locallang_tabs.xlf:categories, categories, --div--;LLL:EXT:core/Resources/Private/Language/Form/locallang_tabs.xlf:extended',
        'previewRenderer' => ContentPreviewRenderer::class,
    ],
    'restauranttemplate_portfoliobox' => [
        'showitem' => 'tx_restauranttemplate_portfoliotitle,tx_restauranttemplate_portfoliosubtitle,tx_restauranttemplate_categoriesbox,tx_restauranttemplate_portfolioitems, --div--;LLL:EXT:frontend/Resources/Private/Language/locallang_ttc.xlf:tabs.appearance, --palette--;;frames, --palette--;;appearanceLinks, --div--;LLL:EXT:core/Resources/Private/Language/Form/locallang_tabs.xlf:categories, categories, --div--;LLL:EXT:core/Resources/Private/Language/Form/locallang_tabs.xlf:extended',
        'previewRenderer' => ContentPreviewRenderer::class,
    ],
    'restauranttemplate_servicesheaderbox' => [
        'showitem' => 'tx_restauranttemplate_servicestitle,tx_restauranttemplate_servicetexttop,tx_restauranttemplate_servicesbox, --div--;LLL:EXT:frontend/Resources/Private/Language/locallang_ttc.xlf:tabs.appearance, --palette--;;frames, --palette--;;appearanceLinks, --div--;LLL:EXT:core/Resources/Private/Language/Form/locallang_tabs.xlf:categories, categories, --div--;LLL:EXT:core/Resources/Private/Language/Form/locallang_tabs.xlf:extended',
        'previewRenderer' => ContentPreviewRenderer::class,
    ],
    'restauranttemplate_skillsbox' => [
        'showitem' => 'tx_restauranttemplate_contacttitletop,tx_restauranttemplate_contacttitlebottom,tx_restauranttemplate_skillnamebox, --div--;LLL:EXT:frontend/Resources/Private/Language/locallang_ttc.xlf:tabs.appearance, --palette--;;frames, --palette--;;appearanceLinks, --div--;LLL:EXT:core/Resources/Private/Language/Form/locallang_tabs.xlf:categories, categories, --div--;LLL:EXT:core/Resources/Private/Language/Form/locallang_tabs.xlf:extended',
        'previewRenderer' => ContentPreviewRenderer::class,
    ],
]);
