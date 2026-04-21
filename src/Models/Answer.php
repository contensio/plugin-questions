<?php

/**
 * Questions & Answers - Contensio plugin.
 * https://contensio.com
 *
 * @copyright   Copyright (c) 2026 Iosif Gabriel Chimilevschi
 * @license     https://www.gnu.org/licenses/agpl-3.0.txt  AGPL-3.0-or-later
 */

namespace Contensio\Questions\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Answer extends Model
{
    protected $table = 'contensio_qa_answers';

    protected $fillable = [
        'question_id', 'user_id', 'author_name', 'author_email',
        'content', 'is_accepted', 'vote_count',
    ];

    protected $casts = [
        'is_accepted' => 'boolean',
    ];

    /* ── Relations ─────────────────────────────────────────────────────── */

    public function question(): BelongsTo
    {
        return $this->belongsTo(Question::class, 'question_id');
    }

    public function votes(): HasMany
    {
        return $this->hasMany(Vote::class, 'votable_id')
                    ->where('votable_type', 'answer');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(\App\Models\User::class, 'user_id');
    }

    /* ── Scopes ────────────────────────────────────────────────────────── */

    public function scopeAccepted($query)
    {
        return $query->where('is_accepted', true);
    }

    /* ── Helpers ───────────────────────────────────────────────────────── */

    public function displayAuthor(): string
    {
        return $this->author_name ?? 'Anonymous';
    }

    /** Reputation: sum of upvotes received on all answers by this user. */
    public static function reputationFor(int $userId): int
    {
        return (int) static::where('user_id', $userId)
            ->sum('vote_count');
    }
}
