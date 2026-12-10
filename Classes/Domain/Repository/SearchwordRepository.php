<?php

declare(strict_types=1);

namespace ProudNerds\PnSearchSuggestions\Domain\Repository;

/***************************************************************
 *  Copyright notice
 *
 *  (c) 2012 Tania Morales <extensions@netcreators.com>, Netcreators
 *
 *  All rights reserved
 *
 *  This script is part of the TYPO3 project. The TYPO3 project is
 *  free software; you can redistribute it and/or modify
 *  it under the terms of the GNU General Public License as published by
 *  the Free Software Foundation; either version 3 of the License, or
 *  (at your option) any later version.
 *
 *  The GNU General Public License can be found at
 *  http://www.gnu.org/copyleft/gpl.html.
 *
 *  This script is distributed in the hope that it will be useful,
 *  but WITHOUT ANY WARRANTY; without even the implied warranty of
 *  MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
 *  GNU General Public License for more details.
 *
 *  This copyright notice MUST APPEAR in all copies of the script!
 ***************************************************************/

use ProudNerds\PnSearchSuggestions\Domain\Model\Searchword;
use TYPO3\CMS\Extbase\Persistence\QueryInterface;
use TYPO3\CMS\Extbase\Persistence\Repository;

/**
 * @extends Repository<Searchword>
 */
class SearchwordRepository extends Repository
{
    protected $defaultOrderings = [
        'tstamp' => QueryInterface::ORDER_DESCENDING,
    ];

    /**
     * Finds the searchword whose keyword equals the visitor's search term, after
     * normalizeSearchTerm(). Returns null when the term is empty or nothing matches;
     * with duplicate keywords the most recently changed one wins.
     */
    public function findOneByKeyword(string $keyword): ?Searchword
    {
        $keyword = $this->normalizeSearchTerm($keyword);
        if ($keyword === '') {
            return null;
        }

        $query = $this->createQuery();
        $result = $query
            ->matching($query->equals('keyword', $keyword))
            ->setLimit(1)
            ->execute()
            ->getFirst();

        return $result instanceof Searchword ? $result : null;
    }

    /**
     * Drops question marks and collapses whitespace, so "parkeren?" and
     * " parkeren  centrum " match the keywords "parkeren" and "parkeren centrum",
     * as the editor manual promises.
     */
    private function normalizeSearchTerm(string $term): string
    {
        return trim((string)preg_replace('/\s+/u', ' ', str_replace('?', '', $term)));
    }
}
