<?php

declare(strict_types=1);

// The tables predate the ProudNerds\PnSearchSuggestions namespace; without this
// mapping Extbase would derive tx_pnsearchsuggestions_* from the class names.
return [
    \ProudNerds\PnSearchSuggestions\Domain\Model\Searchword::class => [
        'tableName' => 'tx_searchsuggestions_domain_model_searchword',
    ],
    \ProudNerds\PnSearchSuggestions\Domain\Model\Result::class => [
        'tableName' => 'tx_searchsuggestions_domain_model_result',
    ],
];
