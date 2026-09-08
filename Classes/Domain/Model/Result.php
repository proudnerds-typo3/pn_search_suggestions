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

/**
 * The link result for the searchword
 */
class Result extends AbstractEntity
{
    /**
     * The title of the link
     *
     * @var string
     */
    #[Validate('NotEmpty')]
    protected string $title;

    /**
     * The description of the link
     *
     * @var string
     */
    protected string $description;
    /**
     * The reference to the result page
     *
     * @var string
     */
    #[Validate('NotEmpty')]
    protected string $link;

    /**
     * Show picture when result is shown
     *
     * @var string
     */
    protected string $linkMedia;

    /**
     * @param string $title
     */
    public function setTitle($title): void
    {
        $this->title = $title;
    }

    /**
     * @return string
     */
    public function getTitle(): string
    {
        return $this->title;
    }

    /**
     * @param string $description
     */
    public function setDescription($description): void
    {
        $this->description = $description;
    }

    /**
     * @return string
     */
    public function getDescription(): string
    {
        return $this->description;
    }

    /**
     * @param string $link
     */
    public function setLink($link): void
    {
        $this->link = $link;
    }

    /**
     * @return string
     */
    public function getLink(): string
    {
        return $this->link;
    }

    /**
     * @param string $linkMedia
     */
    public function setLinkMedia($linkMedia): void
    {
        $this->linkMedia = $linkMedia;
    }

    /**
     * @return string
     */
    public function getLinkMedia(): string
    {
        return $this->linkMedia;
    }

}
