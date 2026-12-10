2026-12-10 14.3.2 Emile Blume <emile.blume@proudnerds.com>

	* Ignore question marks and repeated whitespace in the search term again, as the
	  editor manual describes: since 14.3.1 "parkeren?" no longer matched "parkeren"

2026-11-26 14.3.1 Emile Blume <emile.blume@proudnerds.com>

	* Match the search term exactly instead of with an unescaped LIKE: "%", "_" and a
	  double-decoded "%25" made every search show the newest searchword
	* Render nothing beyond page 1 of the search results (an empty wrapper was rendered)
	* Stop nesting the description, which may contain links, inside the title link, and
	  drop the fixed h3; the result list gets an accessible name (NL/EN)
	* Fix the broken-link marker in the Records module: GenericButton dropped its empty
	  data attribute, so the row highlight and notification never appeared
	* Query linkvalidator once per request instead of once per record, and skip it when
	  linkvalidator is not installed; translate the backend labels
	* Remove ext_tables.sql; TYPO3 14 builds the schema from TCA. The database compare
	  then offers the obsolete t3ver_* and *_media columns for removal (they are empty)
	* Replace the removed TCA wizards with the add/edit field controls and limit the
	  results selector to records in the same folder
	* Rename the namespace to ProudNerds\PnSearchSuggestions; table names, CType and
	  TypoScript keys are unchanged
	* Require the core packages in use, suggest typo3/cms-linkvalidator

2026-10-29 14.3.0 Emile Blume <emile.blume@proudnerds.com>

	* Remove the call to the nonexistent sc:excludeDisplayedResults ViewHelper, which
	  made the plugin throw a Fluid parse error as soon as a searchword matched
	* Enable softref = typolink_tag on the description field (it was commented out)
	* Replace the obsolete LLL:EXT:cms access tab label with core.form.tabs:access
	* Add an editor manual as a pn_backend_manual dashboard widget
	* Add the Site Set proudnerds/pn-search-suggestions with the setting
	  searchSuggestionsStoragePid for the storage folder
	* Read the search term from a top-level q before tx_solr[q], as EXT:solr does;
	  searches from the header search box never matched a searchword

2026-04-28 0.0.4 Emile Blume <emile.blume@proudnerds.com>

	* GADW-29: Integrate linkvalidator — register link and description fields via
	  page TSconfig (mod.linkvalidator.searchFields) so broken links in result records
	  are detected by the TYPO3 linkvalidator task
	* GADW-29: Add softref = typolink_tag to description TCA field so embedded
	  RTE links are also checked by the linkvalidator
	* GADW-29: Add ModifyRecordListRecordActionsEvent listener that injects a hidden
	  marker span into the actions cell of any result record that has entries in
	  tx_linkvalidator_link
	* GADW-29: Add RenderAdditionalContentToRecordListEvent listener that loads the
	  backend broken-link-notifier JS module when the list module renders
	* GADW-29: Add broken-link-notifier.js — adds Bootstrap danger class to the
	  parent TR of marked records and shows a persistent warning notification

2012-12-05 0.0.3 Frans van der Veen <extensions@netcreators.com>
	* fixed bug where deleted records were still found
	* changed the number of search results limit, now set for 999. This should be enough for everyone.
	* added (changes to) changelog
	* updated version number to reflect changes

2012-09-12 0.0.2 Frans van der Veen <extensions@netcreators.com>

	* changed how the results are displayed in the backend (ordered, bigger list view)
	* added (changes to) changelog
	* updated version number to reflect changes