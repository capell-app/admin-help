# Admin Help reference

<!-- prettier-ignore-start -->

Developer reference for `capell-app/admin-help`. Start with the [README](../README.md) for what the extension does and how to install it.

## Package Details

Admin Help is an **Available** Capell package in the **Capell Essentials** product group. It ships as `capell-app/admin-help` and extends these surfaces: admin.

- Status: Available
- Tier: free
- Bundle: foundation
- Composer package: `capell-app/admin-help`
- Namespace: `Capell\AdminHelp`
- Theme key: not applicable

## Technical Shape

### Service providers

- `Capell\AdminHelp\Providers\AdminHelpServiceProvider`

### Actions

- `BuildAdminHelpPanelAction`
- `ResolveAdminHelpAction`

### Data objects

- `AdminHelpAnswerData`
- `AdminHelpEntryData`
- `AdminHelpPanelData`

### Health checks

- `Capell\AdminHelp\Health\AdminHelpHealthCheck`

### Blade views

- `packages/admin-help/resources/views/components/admin-help-trigger.blade.php`
- `packages/admin-help/resources/views/components/admin-help.blade.php`


## Data Model

This package has no schema impact. It registers runtime behaviour through `Capell\AdminHelp\Providers\AdminHelpServiceProvider` while persistence remains with Capell core or required packages.

<!-- prettier-ignore-end -->
