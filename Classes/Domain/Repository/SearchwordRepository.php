<?php

namespace Proudnerds\SearchSuggestions\Domain\Repository;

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

use TYPO3\CMS\Extbase\Persistence\QueryInterface;
use TYPO3\CMS\Extbase\Persistence\Repository;

/**
 * Repository for Searchword
 */
class SearchwordRepository extends Repository
{
    protected $defaultOrderings = [
        'tstamp' => QueryInterface::ORDER_DESCENDING,
    ];

    /**
     * Find searchword for search criteria
     *
     * @param string $arguments
     * @return ?object
     */
    public function findOneBySearchCriteria(string $arguments): ?object
    {
        $searchWords = $this->sanitizeKeyword($arguments);
        $result = null;
        if ($searchWords) {
            $query = $this->createQuery();
            $query->matching($query->like('keyword', $searchWords));
            $queryResult = $query->execute();
            if ($queryResult->count() > 0) {
                $result = $queryResult->getFirst();
            }
        }
        return $result;
    }

    /**
     * Prepare keyword for db use
     * @param string $value
     */
    private function sanitizeKeyword(string $value): string
    {
        $sword = urldecode($value);
        $sword = str_replace(['\'', ',', '?'], ['"', ' ', ''], $sword);
        return $sword;
    }
}
