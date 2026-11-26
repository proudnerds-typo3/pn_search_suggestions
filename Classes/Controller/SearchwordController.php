<?php

declare(strict_types=1);

namespace ProudNerds\PnSearchSuggestions\Controller;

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
use ProudNerds\PnSearchSuggestions\Domain\Repository\SearchwordRepository;
use Psr\Http\Message\ResponseInterface;
use TYPO3\CMS\Extbase\Mvc\Controller\ActionController;

class SearchwordController extends ActionController
{
    public function __construct(
        private readonly SearchwordRepository $searchwordRepository,
    ) {}

    public function searchAction(): ResponseInterface
    {
        if ($this->isBeyondFirstPage()) {
            return $this->htmlResponse('');
        }
        $this->view->assign('searchword', $this->findSearchword());
        return $this->htmlResponse();
    }

    private function isBeyondFirstPage(): bool
    {
        $pagination = $this->getRequestArgument((string)($this->settings['paginatorParameterPrefix'] ?? ''));
        $pageName = (string)($this->settings['paginatorParameterName'] ?? '');

        return is_array($pagination) && $pageName !== '' && (int)($pagination[$pageName] ?? 0) > 1;
    }

    private function findSearchword(): ?Searchword
    {
        $name = (string)($this->settings['searchBoxName'] ?? '');
        if ($name === '') {
            return null;
        }

        // A top-level parameter wins over the prefixed one, as in EXT:solr's
        // SearchController::mapGlobalQueryStringWhenEnabled()
        $term = $this->request->getQueryParams()[$name] ?? null;
        if (!is_string($term)) {
            $prefixed = $this->getRequestArgument((string)($this->settings['searchBoxPrefix'] ?? ''));
            $term = is_array($prefixed) ? ($prefixed[$name] ?? null) : null;
        }

        return is_string($term) ? $this->searchwordRepository->findOneByKeyword($term) : null;
    }

    private function getRequestArgument(string $name): mixed
    {
        if ($name === '') {
            return null;
        }
        $body = $this->request->getParsedBody();

        return (is_array($body) ? ($body[$name] ?? null) : null)
            ?? $this->request->getQueryParams()[$name]
            ?? null;
    }
}
