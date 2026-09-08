<?php

defined('TYPO3') or die();

// The extension name argument below is intentionally kept as the original
// "search_suggestions" (not the new "pn_search_suggestions" extension key):
// it determines the Extbase plugin signature / CType stored in existing
// tt_content records, and must not change to avoid orphaning them.
\TYPO3\CMS\Extbase\Utility\ExtensionUtility::registerPlugin(
    'search_suggestions',
    'Pi1',
    'Search Suggestions',
    'pn_search_suggestions'
);
