<?php

declare(strict_types=1);

namespace ProudNerds\PnSearchSuggestions\Domain\Model;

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

use TYPO3\CMS\Extbase\Attribute\Validate;
use TYPO3\CMS\Extbase\DomainObject\AbstractEntity;
use TYPO3\CMS\Extbase\Persistence\ObjectStorage;

class Searchword extends AbstractEntity
{
    #[Validate('NotEmpty')]
    protected string $keyword = '';

    /**
     * @var ObjectStorage<Result>
     */
    protected ObjectStorage $results;

    public function __construct()
    {
        $this->initializeObject();
    }

    /**
     * Extbase thaws persisted objects without calling the constructor.
     */
    public function initializeObject(): void
    {
        $this->results = new ObjectStorage();
    }

    public function getKeyword(): string
    {
        return $this->keyword;
    }

    public function setKeyword(string $keyword): void
    {
        $this->keyword = $keyword;
    }

    /**
     * @return ObjectStorage<Result>
     */
    public function getResults(): ObjectStorage
    {
        return $this->results;
    }

    /**
     * @param ObjectStorage<Result> $results
     */
    public function setResults(ObjectStorage $results): void
    {
        $this->results = $results;
    }

    public function addResult(Result $result): void
    {
        $this->results->attach($result);
    }

    public function removeResult(Result $result): void
    {
        $this->results->detach($result);
    }
}
