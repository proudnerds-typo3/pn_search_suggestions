<?php

declare(strict_types=1);

namespace ProudNerds\PnSearchSuggestions\EventListener;

use TYPO3\CMS\Backend\Controller\Event\RenderAdditionalContentToRecordListEvent;
use TYPO3\CMS\Core\Attribute\AsEventListener;
use TYPO3\CMS\Core\Page\PageRenderer;

#[AsEventListener(identifier: 'proudnerds/pn-search-suggestions/backend-page-renderer')]
final class BackendPageRendererEventListener
{
    public function __construct(
        private readonly PageRenderer $pageRenderer,
    ) {}

    public function __invoke(RenderAdditionalContentToRecordListEvent $event): void
    {
        $this->pageRenderer->addInlineLanguageLabelFile(
            'EXT:pn_search_suggestions/Resources/Private/Language/locallang_be.xlf',
            'brokenLink.'
        );
        $this->pageRenderer->loadJavaScriptModule('@proudnerds/pn-search-suggestions/backend/broken-link-notifier.js');
    }
}
