<x-filament::icon-button
    icon="heroicon-o-question-mark-circle"
    color="gray"
    size="lg"
    :label="__('capell-admin-help::help.heading')"
    :tooltip="__('capell-admin-help::help.heading')"
    x-data="{ open: false }"
    x-on:click="open = ! open; $dispatch('admin-help-toggle', { open })"
    x-on:admin-help-toggle.window="open = $event.detail.open"
    x-bind:aria-expanded="open.toString()"
    aria-controls="capell-admin-help"
    style="display: inline-flex; vertical-align: middle; margin-inline-start: 0.25rem"
    data-admin-help-trigger
/>
{{-- The ? sits on the title's line; the admin theme does not compile utility classes for package views, so the rule is here, after the button so the button stays next to the title. --}}
<style>
    .fi-header-heading:has(+ [data-admin-help-trigger]) {
        display: inline;
    }
</style>
