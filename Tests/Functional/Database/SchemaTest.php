<?php

declare(strict_types=1);

namespace ProudNerds\PnSearchSuggestions\Tests\Functional\Database;

use TYPO3\CMS\Core\Database\ConnectionPool;
use TYPO3\CMS\Core\Utility\GeneralUtility;
use TYPO3\TestingFramework\Core\Functional\FunctionalTestCase;

/**
 * Smoke test for the functional test harness itself.
 *
 * Booting a real TYPO3 instance, activating a package from packages/ and
 * creating its tables from TCA is the part that tends to break after a core
 * update. Keeping one cheap test that exercises exactly that gives every new
 * functional test in this distribution a known-good baseline to start from.
 */
final class SchemaTest extends FunctionalTestCase
{
    protected array $testExtensionsToLoad = [
        'proudnerds/pn-search-suggestions',
    ];

    /**
     * @return list<array{string}>
     */
    public static function tableProvider(): array
    {
        return [
            ['tx_searchsuggestions_domain_model_searchword'],
            ['tx_searchsuggestions_domain_model_result'],
            ['tx_searchsuggestions_searchword_result_mm'],
        ];
    }

    /**
     * @param string $tableName
     */
    #[\PHPUnit\Framework\Attributes\DataProvider('tableProvider')]
    public function testTableIsCreated(string $tableName): void
    {
        $schemaManager = GeneralUtility::makeInstance(ConnectionPool::class)
            ->getConnectionForTable($tableName)
            ->createSchemaManager();

        self::assertContains($tableName, $schemaManager->listTableNames());
    }

    public function testTableIsQueryableAndStartsEmpty(): void
    {
        $count = GeneralUtility::makeInstance(ConnectionPool::class)
            ->getConnectionForTable('tx_searchsuggestions_domain_model_searchword')
            ->count('*', 'tx_searchsuggestions_domain_model_searchword', []);

        self::assertSame(0, $count);
    }
}
