@php
    /** @var \Capell\AdminHelp\Data\AdminHelpPanelData $panel */
    $entry = $panel->entry;
@endphp

{{-- Filament components and fi-callout classes only: the admin theme does not compile utility classes for package views. --}}
{{-- Closed until its entry in the user menu opens it, or the ? by the page title inside a host's own panel. --}}
<x-filament::callout
    x-data="{ open: false }"
    x-show="open"
    x-cloak
    x-on:admin-help-toggle.window="open = $event.detail.open"
    x-on:click.window.capture="
        if ($event.target.closest('a')?.hash === '#capell-admin-help') {
            $event.preventDefault()
            open = true
            $nextTick(() => $el.scrollIntoView({ block: 'nearest' }))
        }
    "
    color="info"
    icon="heroicon-o-question-mark-circle"
    :heading="__('capell-admin-help::help.heading')"
    id="capell-admin-help"
    data-admin-help
>
    <x-slot name="controls">
        <x-filament::link
            tag="button"
            type="button"
            x-on:click="$dispatch('admin-help-toggle', { open: false }); (document.querySelector('[data-admin-help-trigger]') ?? document.querySelector('.fi-user-menu button'))?.focus()"
            data-admin-help-close
        >
            {{ __('capell-admin-help::help.hide') }}
        </x-filament::link>
    </x-slot>

    <x-slot name="footer">
        <div
            class="fi-callout-main"
            data-admin-help-content
        >
            <div class="fi-callout-text">
                <h5 class="fi-callout-heading">{{ $entry->title }}</h5>
                <p
                    class="fi-callout-description"
                    data-admin-help-summary
                >
                    {{ $entry->summary }}
                </p>
            </div>

            <div class="fi-callout-text">
                <h5 class="fi-callout-heading">
                    {{ __('capell-admin-help::help.next_step') }}
                </h5>
                <p
                    class="fi-callout-description"
                    data-admin-help-next
                >
                    {{ $entry->nextAction }}
                </p>
            </div>

            @if ($entry->answers !== [])
                <div
                    class="fi-callout-text"
                    data-admin-help-answers
                >
                    <h5 class="fi-callout-heading">
                        <x-filament::badge
                            color="gray"
                            icon="heroicon-o-chat-bubble-left-right"
                        >
                            {{ __('capell-admin-help::help.answers') }}
                        </x-filament::badge>
                    </h5>
                    @foreach ($entry->answers as $answer)
                        <details data-admin-help-answer>
                            <summary class="fi-callout-heading">
                                {{ $answer->question }}
                            </summary>
                            <p class="fi-callout-description">
                                {{ $answer->answer }}
                            </p>
                        </details>
                    @endforeach
                </div>
            @endif

            @if ($panel->glossary !== [])
                <div class="fi-callout-text">
                    <h5 class="fi-callout-heading">
                        <x-filament::badge
                            color="gray"
                            icon="heroicon-o-language"
                        >
                            {{ __('capell-admin-help::help.glossary') }}
                        </x-filament::badge>
                    </h5>
                    <dl
                        class="fi-callout-main"
                        data-admin-help-glossary
                    >
                        @foreach ($panel->glossary as $word)
                            <div class="fi-callout-text">
                                <dt class="fi-callout-heading">
                                    {{ $word['term'] }}
                                </dt>
                                <dd class="fi-callout-description">
                                    {{ $word['meaning'] }}
                                </dd>
                            </div>
                        @endforeach
                    </dl>
                </div>
            @endif

            @if ($entry->docsUrl !== null)
                <div>
                    <x-filament::link
                        :href="$entry->docsUrl"
                        tag="a"
                        icon="heroicon-o-book-open"
                        target="_blank"
                        data-admin-help-docs
                    >
                        {{ __('capell-admin-help::help.documentation') }}
                    </x-filament::link>
                </div>
            @endif
        </div>
    </x-slot>
</x-filament::callout>
