<?php

/**
 * Questions & Answers - Contensio plugin.
 * https://contensio.com
 *
 * @copyright   Copyright (c) 2026 Iosif Gabriel Chimilevschi
 * @license     https://www.gnu.org/licenses/agpl-3.0.txt  AGPL-3.0-or-later
 */

namespace Contensio\Questions\Http\Controllers\Admin;

use Contensio\Questions\Models\Answer;
use Contensio\Questions\Models\Question;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class QuestionController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->query('status', 'all');
        $search = $request->query('search');

        $questions = Question::query()
            ->when($status !== 'all', fn ($q) => $q->where('status', $status))
            ->when($search, fn ($q) => $q->where('title', 'like', '%' . $search . '%'))
            ->latest()
            ->paginate(30)
            ->withQueryString();

        $counts = [
            'all'     => Question::count(),
            'open'    => Question::open()->count(),
            'closed'  => Question::where('status', Question::STATUS_CLOSED)->count(),
            'deleted' => Question::where('status', Question::STATUS_DELETED)->count(),
        ];

        return view('contensio-questions::admin.questions.index',
            compact('questions', 'status', 'search', 'counts'));
    }

    public function show(int $id)
    {
        $question = Question::with(['answers' => fn ($q) => $q->orderByDesc('is_accepted')->orderByDesc('vote_count')])->findOrFail($id);

        return view('contensio-questions::admin.questions.show', compact('question'));
    }

    public function close(int $id)
    {
        Question::findOrFail($id)->update(['status' => Question::STATUS_CLOSED]);
        return back()->with('success', 'Question closed.');
    }

    public function reopen(int $id)
    {
        Question::findOrFail($id)->update(['status' => Question::STATUS_OPEN]);
        return back()->with('success', 'Question reopened.');
    }

    public function destroy(int $id)
    {
        Question::findOrFail($id)->update(['status' => Question::STATUS_DELETED]);
        return back()->with('success', 'Question removed.');
    }

    public function destroyAnswer(int $answerId)
    {
        $answer   = Answer::findOrFail($answerId);
        $question = $answer->question;
        $answer->delete();

        // Update cached answer count
        if ($question) {
            $question->update(['answer_count' => $question->answers()->count()]);
        }

        return back()->with('success', 'Answer deleted.');
    }

    public function pin(int $id)
    {
        $question = Question::findOrFail($id);
        $question->update(['is_pinned' => ! $question->is_pinned]);
        return back()->with('success', $question->is_pinned ? 'Question pinned.' : 'Question unpinned.');
    }
}
