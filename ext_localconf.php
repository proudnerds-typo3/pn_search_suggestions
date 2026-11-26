<?php

defined('TYPO3') or die();

\TYPO3\CMS\Extbase\Utility\ExtensionUtility::configurePlugin(
    'SearchSuggestions',
    'Pi1',
    [\ProudNerds\PnSearchSuggestions\Controller\SearchwordController::class => 'search'],
    [\ProudNerds\PnSearchSuggestions\Controller\SearchwordController::class => 'search']
);
