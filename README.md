# EXT:pn_search_suggestions

Toont handmatig toegevoegde zoekresultaten bij bepaalde belangrijke zoektermen, bovenaan de resultatenlijst.
Vergelijkbaar met gesponsorde zoekresultaten. De zoektermen en bijbehorende resultaten worden door de
webredactie bijgehouden.

## Installatie

```bash
composer require proudnerds/pn-search-suggestions
```

Werk daarna het databaseschema bij (**Analyze Database Structure** in de Install Tool, of
`typo3 database:updateschema`).


## Inrichting

1. Neem de Site Set `proudnerds/pn-search-suggestions` op in de `dependencies` van de site.
2. Maak een map voor de zoekwoorden en resultaten en zet het uid in de site setting
   `searchSuggestionsStoragePid` (`config/sites/<site>/settings.yaml`). Het plugin-element heeft
   geen veld voor de opslagmap; zonder deze setting vindt de plugin niets.
3. Zet het element **Search Suggestions** op de zoekresultatenpagina, boven het Solr-resultatenelement.

De plugin leest de zoekterm uit `q` en anders uit `tx_solr[q]`, in dezelfde volgorde als EXT:solr,
en toont niets vanaf pagina 2 (`tx_solr[page]`). Andere parameternamen stel je in met de constanten
onder `plugin.tx_searchsuggestions.settings`.

Kapotte links in resultaten markeert de lijstmodule op basis van de linkcontrole
(`mod.linkvalidator.searchFields` staat in `Configuration/page.tsconfig`). Die moet daarvoor gedraaid
hebben, bijvoorbeeld via een scheduler-taak.

De redactiehandleiding staat in `Resources/Private/Manual/` en verschijnt als dashboardwidget
`pnSearchSuggestionsManual`.

## Ontwikkeling

```bash
composer install
.Build/bin/phpunit -c phpunit.functional.xml  # functionele tests, SQLite
```

## Licentie

GPL-2.0-or-later, zie [LICENSE](LICENSE).
