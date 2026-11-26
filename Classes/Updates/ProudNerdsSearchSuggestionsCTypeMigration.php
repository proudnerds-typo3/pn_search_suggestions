<?php

declare(strict_types=1);

namespace ProudNerds\PnSearchSuggestions\Updates;

use TYPO3\CMS\Core\Attribute\UpgradeWizard;
use TYPO3\CMS\Core\Upgrades\AbstractListTypeToCTypeUpdate;

#[UpgradeWizard('proudnerdsSearchSuggestionsCTypeMigration')]
final class ProudNerdsSearchSuggestionsCTypeMigration extends AbstractListTypeToCTypeUpdate
{
    public function getTitle(): string
    {
        return 'Migrate "Proud Nerds search suggestions" plugins to content elements.';
    }

    public function getDescription(): string
    {
        return 'The "Proud Nerds search suggestions" plugins are now registered as content element. Update migrates existing records and backend user permissions.';
    }

    /**
     * This must return an array containing the "list_type" to "CType" mapping
     *
     *  Example:
     *
     *  [
     *      'pi_plugin1' => 'pi_plugin1',
     *      'pi_plugin2' => 'new_content_element',
     *  ]
     *
     * @return array<string, string>
     */
    protected function getListTypeToCTypeMapping(): array
    {
        // Both sides are "searchsuggestions_pi1": ExtensionUtility::registerPlugin()
        // derives the signature as strtolower(ucwords(extensionName)) . '_' . pluginName,
        // so "search_suggestions" + "Pi1" produced the same identifier for the old
        // list_type as it now does for the CType. An identity mapping is what the
        // core's own list_type wizards use in this situation.
        //
        // The abstract parent throws when this array is empty, which takes the whole
        // upgrade wizard subsystem down with it - upgrade:list and upgrade:run then
        // fail for every wizard, not just this one.
        return [
            'searchsuggestions_pi1' => 'searchsuggestions_pi1',
        ];
    }
}
