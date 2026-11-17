<?php

namespace Proudnerds\SearchSuggestions\Controller;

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

use Proudnerds\SearchSuggestions\Domain\Repository\SearchwordRepository;
use Psr\Http\Message\ResponseInterface;
use TYPO3\CMS\Extbase\Mvc\Controller\ActionController;

/**
 * Controller for the Searchword object
 */
class SearchwordController extends ActionController
{
    /**
     * @var SearchwordRepository
     */
    protected $searchwordRepository;

    public function __construct(SearchwordRepository $searchwordRepository)
    {
        $this->searchwordRepository = $searchwordRepository;
    }

    /**
     * Displays the Results of a Searchword
     */
    public function searchAction(): ResponseInterface
    {
        $arguments = $this->request->getParsedBody()[$this->settings['paginatorParameterPrefix']] ?? $this->request->getQueryParams()[$this->settings['paginatorParameterPrefix']] ?? null;
        if (is_array($arguments)) {
            if (isset($arguments[$this->settings['paginatorParameterName']]) && $arguments[$this->settings['paginatorParameterName']] > 1) {
                return $this->htmlResponse(null);
            }
        }
        $this->view->assign('searchword', $this->searchResults());
        return $this->htmlResponse();
    }

    /**
     * @return ?object
     */
    public function searchResults(): ?object
    {
        // A top-level parameter wins over the prefixed one, as in EXT:solr's
        // SearchController::mapGlobalQueryStringWhenEnabled()
        $arguments = $this->request->getQueryParams()[$this->settings['searchBoxName']] ?? null;
        if (!is_string($arguments)) {
            $arguments = $this->request->getParsedBody()[$this->settings['searchBoxPrefix']] ?? $this->request->getQueryParams()[$this->settings['searchBoxPrefix']] ?? '';
            if (is_array($arguments)) {
                $arguments = $arguments[$this->settings['searchBoxName']] ?? '';
            }
        }
        return $this->searchwordRepository->findOneBySearchCriteria(is_string($arguments) ? $arguments : '');
    }
}
