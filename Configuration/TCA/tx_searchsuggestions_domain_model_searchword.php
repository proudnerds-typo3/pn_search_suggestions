<?php

$ll_gen = 'LLL:EXT:core/Resources/Private/Language/locallang_general.xlf';

return [
    'ctrl' => [
        'title' => 'LLL:EXT:pn_search_suggestions/Resources/Private/Language/locallang_db.xlf:tx_searchsuggestions_domain_model_searchword',
        'label' => 'keyword',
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
            'default' => 'tx_searchsuggestions_domain_model_searchword',
        ],
    ],
    'types' => [
        '1' => [
            'showitem' => 'sys_language_uid, l10n_parent, l10n_diffsource, hidden, keyword, keyword_media, results,--div--;LLL:EXT:cms/locallang_ttc.xlf:tabs.access,starttime, endtime',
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
                'foreign_table' => 'tx_searchsuggestions_domain_model_searchword',
                'foreign_table_where' => 'AND tx_searchsuggestions_domain_model_searchword.pid=###CURRENT_PID### AND tx_searchsuggestions_domain_model_searchword.sys_language_uid IN (-1,0)',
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
        'keyword' => [
            'exclude' => 0,
            'label' => 'LLL:EXT:pn_search_suggestions/Resources/Private/Language/locallang_db.xlf:tx_searchsuggestions_domain_model_searchword.keyword',
            'config' => [
                'type' => 'input',
                'size' => '30',
                'max' => '255',
                'eval' => 'trim',
                'required' => true,
            ],
        ],
        //        'keyword_media' => [
        //            'exclude' => 0,
        //            'label' => 'LLL:EXT:pn_search_suggestions/Resources/Private/Language/locallang_db.xlf:tx_searchsuggestions_domain_model_searchword.keyword_media',
        //            'config' => \TYPO3\CMS\Core\Utility\ExtensionManagementUtility::getFileFieldTCAConfig(
        //                'keyword_media',
        //                [
        //                    'maxitems' => 1,
        //                    'appearance' => [
        //                        'createNewRelationLinkTitle' => 'LLL:EXT:frontend/Resources/Private/Language/locallang_ttc.xlf:images.addFileReference'
        //                    ],
        //                ],
        //                $GLOBALS['TYPO3_CONF_VARS']['GFX']['imagefile_ext']
        //            ),
        //        ],
        'results' => [
            'exclude' => 0,
            'label' => 'LLL:EXT:pn_search_suggestions/Resources/Private/Language/locallang_db.xlf:tx_searchsuggestions_domain_model_searchword.results',
            'config' => [
                'type' => 'select',
                'renderType' => 'selectMultipleSideBySide',
                'foreign_table' => 'tx_searchsuggestions_domain_model_result',
                'foreign_table_where' => 'AND 1=1 ORDER BY tx_searchsuggestions_domain_model_result.title',
                'MM' => 'tx_searchsuggestions_searchword_result_mm',
                'selectedListStyle' => 'width: 400px; ',
                'itemListStyle' => 'width: 400px;',
                'maxitems' => 999,
                'size' => 40,
                'wizards' => [
                    '_PADDING' => 2,
                    '_VERTICAL' => 1,
                    'add' => [
                        'type' => 'script',
                        'title' => 'add',
                        'icon' => 'actions-add',
                        'params' => [
                            'table' => 'tx_searchsuggestions_domain_model_result',
                            'pid' => '###CURRENT_PID###',
                            'setValue' => 'append',
                        ],
                        'script' => 'wizard_add.php',
                    ],
                    'edit' => [
                        'type' => 'popup',
                        'title' => 'edit',
                        'script' => 'wizard_edit.php',
                        'popup_onlyOpenIfSelected' => 1,
                        'icon' => 'actions-open',
                        'JSopenParams' => 'height=500,width=660,status=0,menubar=0,scrollbars=1',
                        'params' => [
                            'table' => 'tx_searchsuggestions_domain_model_result',
                        ],
                    ],
                ],
            ],
        ],
    ],
];
