<?php

declare(strict_types=1);

namespace Proudnerds\SearchSuggestions\EventListener;

use TYPO3\CMS\Backend\Controller\Event\RenderAdditionalContentToRecordListEvent;
use TYPO3\CMS\Core\Page\PageRenderer;
use TYPO3\CMS\Core\Utility\GeneralUtility;

final class BackendPageRendererEventListener
{
    public function __invoke(RenderAdditionalContentToRecordListEvent $event): void
    {
        GeneralUtility::makeInstance(PageRenderer::class)
            ->loadJavaScriptModule('@proudnerds/pn-search-suggestions/backend/broken-link-notifier.js');
    }
}
