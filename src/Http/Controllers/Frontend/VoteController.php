<?php

/**
 * Questions & Answers - Contensio plugin.
 * https://contensio.com
 *
 * @copyright   Copyright (c) 2026 Iosif Gabriel Chimilevschi
 * @license     https://www.gnu.org/licenses/agpl-3.0.txt  AGPL-3.0-or-later
 */

namespace Contensio\Questions\Http\Controllers\Frontend;

use Contensio\Questions\Support\QuestionsConfig;
use Contensio\Questions\Support\VoteManager;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class VoteController extends Controller
{
    public function vote(Request $request, string $type, int $id)
    {
        // Auth check
        if (QuestionsConfig::requireAuthToVote() && ! auth()->check()) {
            if ($request->expectsJson()) {
                return response()->json(['success' => false, 'message' => 'Login required to vote.'], 403);
            }
            return back()->with('error', 'You must be logged in to vote.');
        }

        $value = (int) $request->input('value', 1);
        if (! in_array($value, [1, -1], true)) {
            $value = 1;
        }

        // Block downvotes if disabled
        if ($value === -1 && ! QuestionsConfig::allowDownvotes()) {
            if ($request->expectsJson()) {
                return response()->json(['success' => false, 'message' => 'Downvoting is disabled.'], 403);
            }
            return back()->with('error', 'Downvoting is disabled.');
        }

        $result = VoteManager::cast($type, $id, $value, auth()->id(), $request->ip());

        if ($request->expectsJson()) {
            return response()->json($result);
        }

        return back()->with(
            $result['success'] ? 'success' : 'error',
            $result['message']
        );
    }
}
