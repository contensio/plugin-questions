<?php

/**
 * Questions & Answers - Contensio plugin.
 * https://contensio.com
 *
 * @copyright   Copyright (c) 2026 Iosif Gabriel Chimilevschi
 * @license     https://www.gnu.org/licenses/agpl-3.0.txt  AGPL-3.0-or-later
 */

namespace Contensio\Questions\Support;

use Contensio\Support\PluginOptions;

class QuestionsConfig
{
    private const PLUGIN = 'contensio/plugin-questions';

    public static function all(): array
    {
        return PluginOptions::get(self::PLUGIN) ?? [];
    }

    public static function pageTitle(): string
    {
        return self::all()['page_title'] ?? 'Questions & Answers';
    }

    public static function pageSlug(): string
    {
        return self::all()['page_slug'] ?? 'questions';
    }

    public static function perPage(): int
    {
        return (int) (self::all()['per_page'] ?? 20);
    }

    /** Whether guests (unauthenticated users) may post questions and answers. */
    public static function allowGuests(): bool
    {
        return (bool) (self::all()['allow_guests'] ?? false);
    }

    /** Whether voting requires authentication. */
    public static function requireAuthToVote(): bool
    {
        return (bool) (self::all()['require_auth_to_vote'] ?? false);
    }

    /** Whether downvoting is enabled. */
    public static function allowDownvotes(): bool
    {
        return (bool) (self::all()['allow_downvotes'] ?? true);
    }

    public static function save(array $data): void
    {
        PluginOptions::save(self::PLUGIN, $data);
    }
}
