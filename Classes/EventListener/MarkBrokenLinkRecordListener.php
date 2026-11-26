<?php

declare(strict_types=1);

namespace ProudNerds\PnSearchSuggestions\EventListener;

use TYPO3\CMS\Backend\RecordList\Event\ModifyRecordListRecordActionsEvent;
use TYPO3\CMS\Backend\Template\Components\ActionGroup;
use TYPO3\CMS\Backend\Template\Components\ComponentFactory;
use TYPO3\CMS\Core\Attribute\AsEventListener;
use TYPO3\CMS\Core\Database\ConnectionPool;
use TYPO3\CMS\Core\Imaging\IconFactory;
use TYPO3\CMS\Core\Imaging\IconSize;
use TYPO3\CMS\Core\Localization\LanguageService;
use TYPO3\CMS\Core\Utility\ExtensionManagementUtility;

#[AsEventListener(identifier: 'proudnerds/pn-search-suggestions/mark-broken-link-record')]
final class MarkBrokenLinkRecordListener
{
    private const TABLE = 'tx_searchsuggestions_domain_model_result';
    private const LLL = 'LLL:EXT:pn_search_suggestions/Resources/Private/Language/locallang_be.xlf:';

    /**
     * @var array<int, true>|null
     */
    private ?array $brokenUids = null;

    public function __construct(
        private readonly ComponentFactory $componentFactory,
        private readonly IconFactory $iconFactory,
        private readonly ConnectionPool $connectionPool,
    ) {}

    public function __invoke(ModifyRecordListRecordActionsEvent $event): void
    {
        $record = $event->getRecord();
        if ($record->getMainType() !== self::TABLE || !isset($this->getBrokenUids()[$record->getUid()])) {
            return;
        }

        $languageService = $this->getLanguageService();
        $indicator = $this->componentFactory->createGenericButton()
            ->setTag('span')
            ->setIcon($this->iconFactory->getIcon('status-dialog-warning', IconSize::SMALL))
            ->setLabel($languageService->sL(self::LLL . 'brokenLink.label'))
            ->setTitle($languageService->sL(self::LLL . 'brokenLink.title'))
            // GenericButton drops attributes with an empty value
            ->setAttributes(['data-tx-searchsuggestions-broken-link' => '1']);

        $event->setAction($indicator, '_brokenLink', ActionGroup::primary);
    }

    /**
     * One query per request instead of one per listed record.
     *
     * @return array<int, true>
     */
    private function getBrokenUids(): array
    {
        if ($this->brokenUids !== null) {
            return $this->brokenUids;
        }
        $this->brokenUids = [];
        if (!ExtensionManagementUtility::isLoaded('linkvalidator')) {
            return $this->brokenUids;
        }

        $queryBuilder = $this->connectionPool->getQueryBuilderForTable('tx_linkvalidator_link');
        $uids = $queryBuilder
            ->select('record_uid')
            ->distinct()
            ->from('tx_linkvalidator_link')
            ->where($queryBuilder->expr()->eq('table_name', $queryBuilder->createNamedParameter(self::TABLE)))
            ->executeQuery()
            ->fetchFirstColumn();
        foreach ($uids as $uid) {
            $this->brokenUids[(int)$uid] = true;
        }

        return $this->brokenUids;
    }

    private function getLanguageService(): LanguageService
    {
        return $GLOBALS['LANG'];
    }
}
