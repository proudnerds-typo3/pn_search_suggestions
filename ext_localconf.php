<?php

defined('TYPO3') or die();

\TYPO3\CMS\Extbase\Utility\ExtensionUtility::configurePlugin(
    'SearchSuggestions',
    'Pi1',
    [\Proudnerds\SearchSuggestions\Controller\SearchwordController::class => 'search'],
    [\Proudnerds\SearchSuggestions\Controller\SearchwordController::class => 'search']
);
