<?php

namespace Proudnerds\SearchSuggestions\Domain\Model;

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

/**
 * Search criteria
 */
#[\AllowDynamicProperties] class Searchword extends AbstractEntity
{
    /**
     * The keyword to look for
     *
     * @var string
     */
    #[Validate('NotEmpty')]
    protected string $keyword;

    /**
     * Show picture when searchword is found
     *
     * @var string
     */
    protected string $keywordMedia;

    /**
     * Results options for the searchword found
     *
     * @var ObjectStorage<Result>
     */
    protected ObjectStorage $results;

    public function __construct()
    {
        //Do not remove the next line: It would break the functionality
        $this->initStorageObjects();
    }

    /**
     * Initializes all ObjectStorage properties
     */
    protected function initStorageObjects(): void
    {
        $this->results = new ObjectStorage();
    }

    /**
     * @param string $keyword
     */
    public function setKeyword($keyword): void
    {
        $this->keyword = $keyword;
    }

    /**
     * @return string
     */
    public function getKeyword(): string
    {
        return $this->keyword;
    }

    /**
     * @param string $keywordMedia
     */
    public function setKeywordMedia($keywordMedia): void
    {
        $this->keywordMedia = $keywordMedia;
    }

    /**
     * @return string
     */
    public function getKeywordMedia(): string
    {
        return $this->keywordMedia;
    }

    /**
     * @param ObjectStorage<Result> $results
     */
    public function setResults(ObjectStorage $results): void
    {
        $this->results = $results;
    }

    /**
     * @return ObjectStorage<Result>
     */
    public function getResults(): ObjectStorage
    {
        return $this->results;
    }

    /**
     * @param Result $result the Result to be added
     */
    public function addResult(Result $result): void
    {
        $this->results->attach($result);
    }

    /**
     * @param Result $resultToRemove the Result to be removed
     */
    public function removeResult(Result $resultToRemove): void
    {
        $this->results->detach($resultToRemove);
    }

}
