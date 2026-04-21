<?php

/**
 * Questions & Answers - Contensio plugin.
 * https://contensio.com
 *
 * @copyright   Copyright (c) 2026 Iosif Gabriel Chimilevschi
 * @license     https://www.gnu.org/licenses/agpl-3.0.txt  AGPL-3.0-or-later
 */

namespace Contensio\Questions\Http\Controllers\Frontend;

use Contensio\Questions\Models\Answer;
use Contensio\Questions\Models\Question;
use Contensio\Questions\Support\QuestionsConfig;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class AnswerController extends Controller
{
    public function store(Request $request, int $questionId)
    {
        $allowGuests = QuestionsConfig::allowGuests();

        if (! $allowGuests && ! auth()->check()) {
            abort(403);
        }

        $question = Question::visible()->where('id', $questionId)->firstOrFail();

        if ($question->status === Question::STATUS_CLOSED) {
            return back()->with('error', 'This question is closed for new answers.');
        }

        $rules = ['content' => 'required|string|max:20000'];
        if ($allowGuests && ! auth()->check()) {
            $rules['author_name']  = 'required|string|max:150';
            $rules['author_email'] = 'nullable|email|max:200';
        }
        $request->validate($rules);

        Answer::create([
            'question_id'  => $question->id,
            'user_id'      => auth()->id(),
            'author_name'  => auth()->check()
                                ? auth()->user()->name
                                : strip_tags(trim($request->input('author_name', 'Anonymous'))),
            'author_email' => auth()->check()
                                ? auth()->user()->email
                                : ($request->filled('author_email') ? trim($request->input('author_email')) : null),
            'content'      => trim($request->input('content')),
        ]);

        // Update cached answer count
        $question->increment('answer_count');

        return redirect()->route('contensio-questions.public.show', $question->slug)
            ->with('success', 'Your answer has been posted.');
    }

    public function accept(Request $request, int $questionId, int $answerId)
    {
        $question = Question::findOrFail($questionId);

        // Only the question's author may accept an answer
        if (! auth()->check() || auth()->id() !== $question->user_id) {
            abort(403);
        }

        $answer = Answer::where('question_id', $questionId)->findOrFail($answerId);

        // Toggle: if already accepted, unaccept
        if ($question->accepted_answer_id === $answer->id) {
            $question->update(['accepted_answer_id' => null]);
            Answer::where('question_id', $questionId)->update(['is_accepted' => false]);
        } else {
            // Unaccept any previous
            Answer::where('question_id', $questionId)->update(['is_accepted' => false]);
            $answer->update(['is_accepted' => true]);
            $question->update(['accepted_answer_id' => $answer->id]);
        }

        return redirect()->route('contensio-questions.public.show', $question->slug)
            ->with('success', 'Answer acceptance updated.');
    }

    public function destroy(int $answerId)
    {
        $answer   = Answer::findOrFail($answerId);
        $question = $answer->question;

        // Only the answer author or an admin may delete
        if (! auth()->check()) {
            abort(403);
        }
        if (auth()->id() !== $answer->user_id) {
            abort(403);
        }

        if ($question && $question->accepted_answer_id === $answer->id) {
            $question->update(['accepted_answer_id' => null]);
        }

        $answer->delete();

        if ($question) {
            $question->update(['answer_count' => max(0, $question->answer_count - 1)]);
        }

        return redirect()->route('contensio-questions.public.show', $question->slug)
            ->with('success', 'Answer deleted.');
    }
}
