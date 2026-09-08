<?php

declare(strict_types=1);

namespace Proudnerds\SearchSuggestions\EventListener;

use TYPO3\CMS\Backend\RecordList\Event\ModifyRecordListRecordActionsEvent;
use TYPO3\CMS\Backend\Template\Components\ActionGroup;
use TYPO3\CMS\Backend\Template\Components\ComponentFactory;
use TYPO3\CMS\Core\Database\ConnectionPool;
use TYPO3\CMS\Core\Imaging\IconFactory;
use TYPO3\CMS\Core\Imaging\IconSize;
use TYPO3\CMS\Core\Utility\GeneralUtility;

final class MarkBrokenLinkRecordListener
{
    public function __construct(
        private readonly ComponentFactory $componentFactory,
        private readonly IconFactory $iconFactory,
    ) {}

    public function __invoke(ModifyRecordListRecordActionsEvent $event): void
    {
        if ($event->getRecord()->getMainType() !== 'tx_searchsuggestions_domain_model_result') {
            return;
        }

        $uid = $event->getRecord()->getUid();
        if ($uid <= 0) {
            return;
        }

        $count = GeneralUtility::makeInstance(ConnectionPool::class)
            ->getConnectionForTable('tx_linkvalidator_link')
            ->count('uid', 'tx_linkvalidator_link', [
                'record_uid' => $uid,
                'table_name' => 'tx_searchsuggestions_domain_model_result',
            ]);

        if ($count === 0) {
            return;
        }

        $indicator = $this->componentFactory->createGenericButton()
            ->setTag('span')
            ->setIcon($this->iconFactory->getIcon('status-dialog-warning', IconSize::SMALL))
            ->setLabel('Broken link')
            ->setTitle('This result record contains a broken link')
            ->setAttributes(['data-tx-searchsuggestions-broken-link' => '']);

        $event->setAction($indicator, '_brokenLink', ActionGroup::primary);
    }
}
