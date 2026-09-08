<?php

defined('TYPO3') or die();

$ll_gen = 'LLL:EXT:core/Resources/Private/Language/locallang_general.xlf';

return [
    'ctrl' => [
        'title' => 'LLL:EXT:pn_search_suggestions/Resources/Private/Language/locallang_db.xlf:tx_searchsuggestions_domain_model_result',
        'label' => 'title',
        'tstamp' => 'tstamp',
        'crdate' => 'crdate',
        'versioningWS' => true,
        'origUid' => 't3_origuid',
        'languageField' => 'sys_language_uid',
        'transOrigPointerField' => 'l10n_parent',
        'transOrigDiffSourceField' => 'l10n_diffsource',
        'delete' => 'deleted',
        'enablecolumns' => [
            'disabled' => 'hidden',
            'starttime' => 'starttime',
            'endtime' => 'endtime',
        ],
        'security' => [
            'ignorePageTypeRestriction' => true,
        ],
        'typeicon_classes' => [
            'default' => 'tx_searchsuggestions_domain_model_result',
        ],
    ],
    'types' => [
        '1' => [
            'showitem' => 'sys_language_uid, l10n_parent, l10n_diffsource, hidden, title, description, link, link_media,--div--;LLL:EXT:cms/locallang_ttc.xlf:tabs.access,starttime, endtime',
        ],
    ],
    'palettes' => [
        '1' => ['showitem' => ''],
    ],
    'columns' => [
        'sys_language_uid' => [
            'exclude' => 1,
            'label' => $ll_gen . ':LGL.language',
            'config' => [
                'type' => 'language',
            ],
        ],
        'l10n_parent' => [
            'displayCond' => 'FIELD:sys_language_uid:>:0',
            'label' => $ll_gen . ':LGL.l18n_parent',
            'config' => [
                'type' => 'select',
                'renderType' => 'selectSingle',
                'default' => 0,
                'items' => [
                    ['label' => '', 'value' => 0],
                ],
                'foreign_table' => 'tx_searchsuggestions_domain_model_result',
                'foreign_table_where' => 'AND tx_searchsuggestions_domain_model_result.pid=###CURRENT_PID### AND tx_searchsuggestions_domain_model_result.sys_language_uid IN (-1,0)',
            ],
        ],
        'l10n_diffsource' => [
            'config' => [
                'type' => 'passthrough',
            ],
        ],
        't3ver_label' => [
            'label' => $ll_gen . ':LGL.versionLabel',
            'config' => [
                'type' => 'input',
                'size' => '30',
                'max' => '255',
                'searchable' => false,
            ],
        ],
        'hidden' => [
            'exclude' => true,
            'label' => $ll_gen . ':LGL.visible',
            'config' => [
                'type' => 'check',
                'renderType' => 'checkboxToggle',
                'items' => [
                    [
                        'label' => '',
                        'invertStateDisplay' => true,
                    ],
                ],
            ],
        ],
        'starttime' => [
            'exclude' => true,
            'label' => 'LLL:EXT:frontend/Resources/Private/Language/locallang_ttc.xlf:starttime_formlabel',
            'config' => [
                'type' => 'datetime',
                'searchable' => false,
            ],
        ],
        'endtime' => [
            'exclude' => true,
            'label' => 'LLL:EXT:frontend/Resources/Private/Language/locallang_ttc.xlf:endtime_formlabel',
            'config' => [
                'type' => 'datetime',
                'searchable' => false,
            ],
        ],
        'link' => [
            'exclude' => 0,
            'label' => 'LLL:EXT:pn_search_suggestions/Resources/Private/Language/locallang_db.xlf:tx_searchsuggestions_domain_model_result.link',
            'config' => [
                'type' => 'link',
                'size' => 50,
                'required' => true,
                'appearance' => ['browserTitle' => 'LLL:EXT:frontend/Resources/Private/Language/locallang_ttc.xlf:header_link_formlabel'],
            ],
        ],
        //        'link_media' => [
        //            'exclude' => 0,
        //            'label' => 'LLL:EXT:pn_search_suggestions/Resources/Private/Language/locallang_db.xlf:tx_searchsuggestions_domain_model_result.link_media',
        //            'config' => \TYPO3\CMS\Core\Utility\ExtensionManagementUtility::getFileFieldTCAConfig(
        //                'link_media',
        //                [
        //                    'maxitems' => 1,
        //                    'appearance' => [
        //                        'createNewRelationLinkTitle' => 'LLL:EXT:frontend/Resources/Private/Language/locallang_ttc.xlf:images.addFileReference'
        //                    ],
        //                ],
        //                $GLOBALS['TYPO3_CONF_VARS']['GFX']['imagefile_ext']
        //            ),
        //        ],
        'title' => [
            'exclude' => 0,
            'label' => 'LLL:EXT:pn_search_suggestions/Resources/Private/Language/locallang_db.xlf:tx_searchsuggestions_domain_model_result.title',
            'config' => [
                'type' => 'input',
                'size' => '30',
                'max' => '255',
                'eval' => 'trim',
                'required' => true,
            ],
        ],
        'description' => [
            'exclude' => 0,
            'label' => 'LLL:EXT:pn_search_suggestions/Resources/Private/Language/locallang_db.xlf:tx_searchsuggestions_domain_model_result.description',
            'config' => [
                'type' => 'text',
                'cols' => 40,
                'rows' => 5,
                'eval' => 'trim',
                'enableRichtext' => true,
                // 'softref' => 'typolink_tag',
            ],
        ],
    ],
];
