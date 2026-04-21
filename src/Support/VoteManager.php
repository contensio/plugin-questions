<?php

/**
 * Questions & Answers - Contensio plugin.
 * https://contensio.com
 *
 * @copyright   Copyright (c) 2026 Iosif Gabriel Chimilevschi
 * @license     https://www.gnu.org/licenses/agpl-3.0.txt  AGPL-3.0-or-later
 */

namespace Contensio\Questions\Support;

use Contensio\Questions\Models\Answer;
use Contensio\Questions\Models\Question;
use Contensio\Questions\Models\Vote;

class VoteManager
{
    /**
     * Cast or retract a vote.
     *
     * @param  string   $type    'question' or 'answer'
     * @param  int      $id
     * @param  int      $value   1 (up) or -1 (down)
     * @param  int|null $userId
     * @param  string   $ip
     * @return array{success: bool, message: string, new_count: int, action: string}
     */
    public static function cast(string $type, int $id, int $value, ?int $userId, string $ip): array
    {
        if (! in_array($type, ['question', 'answer'], true)) {
            return ['success' => false, 'message' => 'Invalid type.', 'new_count' => 0, 'action' => 'none'];
        }

        $model = $type === 'question'
            ? Question::find($id)
            : Answer::find($id);

        if (! $model) {
            return ['success' => false, 'message' => 'Not found.', 'new_count' => 0, 'action' => 'none'];
        }

        // Cannot vote on own post
        if ($userId && $model->user_id === $userId) {
            return ['success' => false, 'message' => 'You cannot vote on your own post.', 'new_count' => $model->vote_count, 'action' => 'none'];
        }

        // Find existing vote
        $existing = Vote::where('votable_type', $type)
            ->where('votable_id', $id)
            ->when($userId, fn ($q) => $q->where('user_id', $userId))
            ->when(! $userId, fn ($q) => $q->where('ip_address', $ip))
            ->first();

        if ($existing) {
            if ($existing->value === $value) {
                // Retract vote
                $delta = -$value;
                $existing->delete();
                $action = 'retracted';
            } else {
                // Change vote direction (e.g. up -> down)
                $delta = $value - $existing->value;
                $existing->update(['value' => $value]);
                $action = $value === 1 ? 'upvoted' : 'downvoted';
            }
        } else {
            // New vote
            Vote::create([
                'votable_type' => $type,
                'votable_id'   => $id,
                'user_id'      => $userId,
                'ip_address'   => $ip,
                'value'        => $value,
                'created_at'   => now(),
            ]);
            $delta  = $value;
            $action = $value === 1 ? 'upvoted' : 'downvoted';
        }

        // Update cached vote_count
        $model->timestamps = false;
        $model->increment('vote_count', $delta);
        $model->timestamps = true;

        return [
            'success'   => true,
            'message'   => 'Vote recorded.',
            'new_count' => $model->fresh()->vote_count,
            'action'    => $action,
        ];
    }

    /** Check whether a user/IP has already voted on an item. Returns 1, -1, or 0. */
    public static function userVote(string $type, int $id, ?int $userId, string $ip): int
    {
        $vote = Vote::where('votable_type', $type)
            ->where('votable_id', $id)
            ->when($userId, fn ($q) => $q->where('user_id', $userId))
            ->when(! $userId, fn ($q) => $q->where('ip_address', $ip))
            ->value('value');

        return (int) ($vote ?? 0);
    }
}
