<?php

defined('TYPO3') or die();

$ll = 'LLL:EXT:pn_search_suggestions/Resources/Private/Language/locallang_db.xlf:';
$ll_gen = 'LLL:EXT:core/Resources/Private/Language/locallang_general.xlf';

return [
    'ctrl' => [
        'title' => $ll . 'tx_searchsuggestions_domain_model_searchword',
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
            'showitem' => 'sys_language_uid, l10n_parent, l10n_diffsource, hidden, keyword, results,--div--;core.form.tabs:access,starttime, endtime',
        ],
    ],
    'columns' => [
        'sys_language_uid' => [
            'exclude' => true,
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
                'foreign_table_where' => 'AND {#tx_searchsuggestions_domain_model_searchword}.{#pid}=###CURRENT_PID### AND {#tx_searchsuggestions_domain_model_searchword}.{#sys_language_uid} IN (-1,0)',
            ],
        ],
        'l10n_diffsource' => [
            'config' => [
                'type' => 'passthrough',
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
            'label' => $ll . 'tx_searchsuggestions_domain_model_searchword.keyword',
            'config' => [
                'type' => 'input',
                'size' => 30,
                'max' => 255,
                'eval' => 'trim',
                'required' => true,
            ],
        ],
        'results' => [
            'label' => $ll . 'tx_searchsuggestions_domain_model_searchword.results',
            'config' => [
                'type' => 'select',
                'renderType' => 'selectMultipleSideBySide',
                'foreign_table' => 'tx_searchsuggestions_domain_model_result',
                'foreign_table_where' => 'AND {#tx_searchsuggestions_domain_model_result}.{#pid}=###CURRENT_PID### ORDER BY tx_searchsuggestions_domain_model_result.title',
                'MM' => 'tx_searchsuggestions_searchword_result_mm',
                'maxitems' => 999,
                'size' => 40,
                'fieldControl' => [
                    'editPopup' => [
                        'disabled' => false,
                    ],
                    'addRecord' => [
                        'disabled' => false,
                    ],
                ],
            ],
        ],
    ],
];
