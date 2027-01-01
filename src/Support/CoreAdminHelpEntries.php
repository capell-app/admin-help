<?php

declare(strict_types=1);

namespace Capell\AdminHelp\Support;

use Capell\AdminHelp\Data\AdminHelpAnswerData;
use Capell\AdminHelp\Data\AdminHelpEntryData;

/**
 * Help for the screens Core ships, keyed by admin route name. Translation keys
 * stay literal so the language-key checks can see every one of them.
 */
final class CoreAdminHelpEntries
{
    public static function register(AdminHelpRegistry $registry): void
    {
        foreach (self::entries() as $route => $entry) {
            $registry->register($route, $entry);
        }
    }

    /** @return array<string, AdminHelpEntryData> route name => help */
    public static function entries(): array
    {
        $entries = [];

        foreach (self::screens() as $screen => $entry) {
            $entries[AdminHelpRegistry::routeFor($screen)] = $entry;
        }

        return $entries;
    }

    /** @return array<string, AdminHelpEntryData> the screen's route name without its panel => help */
    private static function screens(): array
    {
        return [
            'resources.pages.index' => new AdminHelpEntryData(
                title: (string) __('capell-admin-help::help.pages.title'),
                summary: (string) __('capell-admin-help::help.pages.summary'),
                nextAction: (string) __('capell-admin-help::help.pages.next'),
                answers: [
                    new AdminHelpAnswerData(
                        (string) __('capell-admin-help::help.pages.answers.add_page.question'),
                        (string) __('capell-admin-help::help.pages.answers.add_page.answer'),
                    ),
                    new AdminHelpAnswerData(
                        (string) __('capell-admin-help::help.pages.answers.find_page.question'),
                        (string) __('capell-admin-help::help.pages.answers.find_page.answer'),
                    ),
                    new AdminHelpAnswerData(
                        (string) __('capell-admin-help::help.pages.answers.move_page.question'),
                        (string) __('capell-admin-help::help.pages.answers.move_page.answer'),
                    ),
                    new AdminHelpAnswerData(
                        (string) __('capell-admin-help::help.pages.answers.remove_page.question'),
                        (string) __('capell-admin-help::help.pages.answers.remove_page.answer', [
                            'more' => __('capell-admin::media.more'),
                            'delete' => __('capell-admin::button.delete'),
                        ]),
                    ),
                ],
            ),
            'resources.pages.edit' => new AdminHelpEntryData(
                title: (string) __('capell-admin-help::help.page_edit.title'),
                summary: (string) __('capell-admin-help::help.page_edit.summary'),
                nextAction: (string) __('capell-admin-help::help.page_edit.next'),
                answers: [
                    new AdminHelpAnswerData(
                        (string) __('capell-admin-help::help.page_edit.answers.change_content.question'),
                        (string) __('capell-admin-help::help.page_edit.answers.change_content.answer'),
                    ),
                    new AdminHelpAnswerData(
                        (string) __('capell-admin-help::help.page_edit.answers.publish.question'),
                        (string) __('capell-admin-help::help.page_edit.answers.publish.answer', [
                            'publish' => __('capell-admin::button.publish'),
                            'schedule' => __('capell-admin::button.schedule'),
                        ]),
                    ),
                    new AdminHelpAnswerData(
                        (string) __('capell-admin-help::help.page_edit.answers.change_address.question'),
                        (string) __('capell-admin-help::help.page_edit.answers.change_address.answer'),
                    ),
                    new AdminHelpAnswerData(
                        (string) __('capell-admin-help::help.page_edit.answers.restore_version.question'),
                        (string) __('capell-admin-help::help.page_edit.answers.restore_version.answer', [
                            'publish_panel' => __('capell-admin::publish_panel.title'),
                            'history' => __('capell-admin::event-sourcing.version_history'),
                            'restore' => __('capell-admin::event-sourcing.rollback_action'),
                        ]),
                    ),
                ],
            ),
            'resources.media.index' => new AdminHelpEntryData(
                title: (string) __('capell-admin-help::help.media.title'),
                summary: (string) __('capell-admin-help::help.media.summary'),
                nextAction: (string) __('capell-admin-help::help.media.next'),
                answers: [
                    new AdminHelpAnswerData(
                        (string) __('capell-admin-help::help.media.answers.upload.question'),
                        (string) __('capell-admin-help::help.media.answers.upload.answer', [
                            'upload_files' => __('capell-admin::media.upload_files'),
                        ]),
                    ),
                    new AdminHelpAnswerData(
                        (string) __('capell-admin-help::help.media.answers.describe_image.question'),
                        (string) __('capell-admin-help::help.media.answers.describe_image.answer'),
                    ),
                    new AdminHelpAnswerData(
                        (string) __('capell-admin-help::help.media.answers.find_usage.question'),
                        (string) __('capell-admin-help::help.media.answers.find_usage.answer'),
                    ),
                    new AdminHelpAnswerData(
                        (string) __('capell-admin-help::help.media.answers.delete_used_file.question'),
                        (string) __('capell-admin-help::help.media.answers.delete_used_file.answer', [
                            'delete_unused' => __('capell-admin::bulk_actions.media_delete_unused'),
                        ]),
                    ),
                ],
            ),
            'resources.sites.index' => new AdminHelpEntryData(
                title: (string) __('capell-admin-help::help.sites.title'),
                summary: (string) __('capell-admin-help::help.sites.summary'),
                nextAction: (string) __('capell-admin-help::help.sites.next'),
            ),
            'resources.layouts.index' => new AdminHelpEntryData(
                title: (string) __('capell-admin-help::help.layouts.title'),
                summary: (string) __('capell-admin-help::help.layouts.summary'),
                nextAction: (string) __('capell-admin-help::help.layouts.next'),
            ),
            'resources.themes.index' => new AdminHelpEntryData(
                title: (string) __('capell-admin-help::help.themes.title'),
                summary: (string) __('capell-admin-help::help.themes.summary'),
                nextAction: (string) __('capell-admin-help::help.themes.next'),
            ),
            'resources.blueprints.index' => new AdminHelpEntryData(
                title: (string) __('capell-admin-help::help.blueprints.title'),
                summary: (string) __('capell-admin-help::help.blueprints.summary'),
                nextAction: (string) __('capell-admin-help::help.blueprints.next'),
            ),
            'resources.users.index' => new AdminHelpEntryData(
                title: (string) __('capell-admin-help::help.users.title'),
                summary: (string) __('capell-admin-help::help.users.summary'),
                nextAction: (string) __('capell-admin-help::help.users.next'),
                answers: [
                    new AdminHelpAnswerData(
                        (string) __('capell-admin-help::help.users.answers.invite.question'),
                        (string) __('capell-admin-help::help.users.answers.invite.answer'),
                    ),
                    new AdminHelpAnswerData(
                        (string) __('capell-admin-help::help.users.answers.invitation_missing.question'),
                        (string) __('capell-admin-help::help.users.answers.invitation_missing.answer'),
                    ),
                    new AdminHelpAnswerData(
                        (string) __('capell-admin-help::help.users.answers.change_role.question'),
                        (string) __('capell-admin-help::help.users.answers.change_role.answer'),
                    ),
                    new AdminHelpAnswerData(
                        (string) __('capell-admin-help::help.users.answers.remove_access.question'),
                        (string) __('capell-admin-help::help.users.answers.remove_access.answer'),
                    ),
                ],
            ),
            'resources.shield.roles.index' => new AdminHelpEntryData(
                title: (string) __('capell-admin-help::help.roles.title'),
                summary: (string) __('capell-admin-help::help.roles.summary'),
                nextAction: (string) __('capell-admin-help::help.roles.next'),
            ),
            'pages.settings' => new AdminHelpEntryData(
                title: (string) __('capell-admin-help::help.settings.title'),
                summary: (string) __('capell-admin-help::help.settings.summary'),
                nextAction: (string) __('capell-admin-help::help.settings.next'),
                answers: [
                    new AdminHelpAnswerData(
                        (string) __('capell-admin-help::help.settings.answers.what_changes.question'),
                        (string) __('capell-admin-help::help.settings.answers.what_changes.answer'),
                    ),
                    new AdminHelpAnswerData(
                        (string) __('capell-admin-help::help.settings.answers.visitor_impact.question'),
                        (string) __('capell-admin-help::help.settings.answers.visitor_impact.answer'),
                    ),
                    new AdminHelpAnswerData(
                        (string) __('capell-admin-help::help.settings.answers.undo_change.question'),
                        (string) __('capell-admin-help::help.settings.answers.undo_change.answer'),
                    ),
                    new AdminHelpAnswerData(
                        (string) __('capell-admin-help::help.settings.answers.hidden_settings.question'),
                        (string) __('capell-admin-help::help.settings.answers.hidden_settings.answer'),
                    ),
                ],
            ),
            'pages.extensions' => new AdminHelpEntryData(
                title: (string) __('capell-admin-help::help.extensions.title'),
                summary: (string) __('capell-admin-help::help.extensions.summary'),
                nextAction: (string) __('capell-admin-help::help.extensions.next'),
            ),
            'resources.redirects.index' => new AdminHelpEntryData(
                title: (string) __('capell-admin-help::help.redirects.title'),
                summary: (string) __('capell-admin-help::help.redirects.summary'),
                nextAction: (string) __('capell-admin-help::help.redirects.next'),
            ),
            'pages.sitemap' => new AdminHelpEntryData(
                title: (string) __('capell-admin-help::help.sitemap.title'),
                summary: (string) __('capell-admin-help::help.sitemap.summary'),
                nextAction: (string) __('capell-admin-help::help.sitemap.next'),
            ),
            'pages.site-health' => new AdminHelpEntryData(
                title: (string) __('capell-admin-help::help.site_health.title'),
                summary: (string) __('capell-admin-help::help.site_health.summary'),
                nextAction: (string) __('capell-admin-help::help.site_health.next'),
            ),
            'resources.languages.index' => new AdminHelpEntryData(
                title: (string) __('capell-admin-help::help.languages.title'),
                summary: (string) __('capell-admin-help::help.languages.summary'),
                nextAction: (string) __('capell-admin-help::help.languages.next'),
            ),
            'resources.activities.index' => new AdminHelpEntryData(
                title: (string) __('capell-admin-help::help.activity.title'),
                summary: (string) __('capell-admin-help::help.activity.summary'),
                nextAction: (string) __('capell-admin-help::help.activity.next'),
            ),
            'pages.analytics-dashboard' => new AdminHelpEntryData(
                title: (string) __('capell-admin-help::help.analytics.title'),
                summary: (string) __('capell-admin-help::help.analytics.summary'),
                nextAction: (string) __('capell-admin-help::help.analytics.next'),
            ),
            'pages.upgrade' => new AdminHelpEntryData(
                title: (string) __('capell-admin-help::help.upgrade.title'),
                summary: (string) __('capell-admin-help::help.upgrade.summary'),
                nextAction: (string) __('capell-admin-help::help.upgrade.next'),
            ),
            'pages.capell-dashboard' => new AdminHelpEntryData(
                title: (string) __('capell-admin-help::help.dashboard.title'),
                summary: (string) __('capell-admin-help::help.dashboard.summary'),
                nextAction: (string) __('capell-admin-help::help.dashboard.next'),
            ),
        ];
    }
}
