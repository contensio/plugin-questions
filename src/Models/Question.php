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
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Question extends Model
{
    protected $table = 'contensio_qa_questions';

    protected $fillable = [
        'user_id', 'author_name', 'author_email',
        'title', 'slug', 'content', 'status', 'tags',
        'views', 'vote_count', 'answer_count', 'accepted_answer_id',
        'is_featured', 'is_pinned',
    ];

    protected $casts = [
        'tags'        => 'array',
        'is_featured' => 'boolean',
        'is_pinned'   => 'boolean',
    ];

    const STATUS_OPEN    = 'open';
    const STATUS_CLOSED  = 'closed';
    const STATUS_DELETED = 'deleted';

    /* ── Relations ─────────────────────────────────────────────────────── */

    public function answers(): HasMany
    {
        return $this->hasMany(Answer::class, 'question_id');
    }

    public function votes(): HasMany
    {
        return $this->hasMany(Vote::class, 'votable_id')
                    ->where('votable_type', 'question');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(\App\Models\User::class, 'user_id');
    }

    public function acceptedAnswer()
    {
        if (! $this->accepted_answer_id) {
            return null;
        }
        return $this->answers()->find($this->accepted_answer_id);
    }

    /* ── Scopes ────────────────────────────────────────────────────────── */

    public function scopeVisible($query)
    {
        return $query->where('status', '!=', self::STATUS_DELETED);
    }

    public function scopeOpen($query)
    {
        return $query->where('status', self::STATUS_OPEN);
    }

    public function scopeUnanswered($query)
    {
        return $query->open()->where('answer_count', 0);
    }

    public function scopePinned($query)
    {
        return $query->where('is_pinned', true);
    }

    public function scopeWithTag($query, string $tag)
    {
        return $query->whereJsonContains('tags', $tag);
    }

    /* ── Helpers ───────────────────────────────────────────────────────── */

    public function hasAcceptedAnswer(): bool
    {
        return $this->accepted_answer_id !== null;
    }

    public function isAnswered(): bool
    {
        return $this->answer_count > 0;
    }

    public function displayAuthor(): string
    {
        return $this->author_name ?? 'Anonymous';
    }

    public function tagsArray(): array
    {
        return $this->tags ?? [];
    }

    public function statusBadgeClass(): string
    {
        return match ($this->status) {
            self::STATUS_OPEN    => 'bg-green-50 text-green-700 border border-green-200',
            self::STATUS_CLOSED  => 'bg-yellow-50 text-yellow-700 border border-yellow-200',
            self::STATUS_DELETED => 'bg-red-50 text-red-600 border border-red-200',
            default              => 'bg-gray-100 text-gray-500 border border-gray-200',
        };
    }

    /** Increment view count without touching updated_at. */
    public function incrementViews(): void
    {
        $this->timestamps = false;
        $this->increment('views');
        $this->timestamps = true;
    }
}
