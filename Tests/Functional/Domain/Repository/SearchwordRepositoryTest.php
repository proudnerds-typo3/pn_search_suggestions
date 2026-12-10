<?php

declare(strict_types=1);

namespace ProudNerds\PnSearchSuggestions\Tests\Functional\Domain\Repository;

use PHPUnit\Framework\Attributes\DataProvider;
use ProudNerds\PnSearchSuggestions\Domain\Repository\SearchwordRepository;
use TYPO3\CMS\Core\Database\ConnectionPool;
use TYPO3\TestingFramework\Core\Functional\FunctionalTestCase;

final class SearchwordRepositoryTest extends FunctionalTestCase
{
    protected array $testExtensionsToLoad = [
        'proudnerds/pn-search-suggestions',
    ];

    /**
     * Stores the searchwords at pid 0: without a request Extbase falls back to
     * storage page 0.
     */
    protected function setUp(): void
    {
        parent::setUp();
        $connection = $this->get(ConnectionPool::class)
            ->getConnectionForTable('tx_searchsuggestions_domain_model_searchword');
        foreach (['parkeren', 'parkeren centrum'] as $uid => $keyword) {
            $connection->insert('tx_searchsuggestions_domain_model_searchword', [
                'uid' => $uid + 1,
                'pid' => 0,
                'keyword' => $keyword,
            ]);
        }
    }

    /**
     * @return array<string, array{string, string|null}>
     */
    public static function searchTermProvider(): array
    {
        return [
            'exact keyword' => ['parkeren', 'parkeren'],
            'trailing question mark' => ['parkeren?', 'parkeren'],
            'question marks and outer whitespace' => [' parkeren ?? ', 'parkeren'],
            'repeated inner whitespace' => ['parkeren   centrum', 'parkeren centrum'],
            'question mark in a phrase' => ['parkeren centrum?', 'parkeren centrum'],
            'longer phrase does not match' => ['parkeren in het centrum', null],
            'variant does not match' => ['parkeer', null],
            'only question marks' => ['??', null],
            'empty term' => ['', null],
        ];
    }

    #[DataProvider('searchTermProvider')]
    public function testFindOneByKeywordMatchesNormalizedSearchTerm(string $searchTerm, ?string $expectedKeyword): void
    {
        $searchword = $this->get(SearchwordRepository::class)->findOneByKeyword($searchTerm);

        self::assertSame($expectedKeyword, $searchword?->getKeyword());
    }
}
