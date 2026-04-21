<?php

/**
 * Questions & Answers - Contensio plugin.
 * https://contensio.com
 *
 * @copyright   Copyright (c) 2026 Iosif Gabriel Chimilevschi
 * @license     https://www.gnu.org/licenses/agpl-3.0.txt  AGPL-3.0-or-later
 */

namespace Contensio\Questions\Http\Controllers\Frontend;

use Contensio\Questions\Models\Question;
use Contensio\Questions\Support\QuestionsConfig;
use Contensio\Questions\Support\VoteManager;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Str;

class QuestionBoardController extends Controller
{
    public function index(Request $request)
    {
        $filter = $request->query('filter', 'newest');
        $tag    = $request->query('tag');
        $search = $request->query('search');

        $questions = Question::visible()
            ->when($tag,    fn ($q) => $q->withTag($tag))
            ->when($search, fn ($q) => $q->where('title', 'like', '%' . $search . '%'));

        $questions = match ($filter) {
            'unanswered' => (clone $questions)->unanswered()->latest(),
            'votes'      => (clone $questions)->orderByDesc('vote_count'),
            'active'     => (clone $questions)->orderByDesc('answer_count'),
            default      => (clone $questions)
                ->orderByDesc('is_pinned')
                ->latest(),
        };

        $questions = $questions->paginate(QuestionsConfig::perPage())->withQueryString();

        // Popular tags (top 20)
        $allTags = Question::visible()
            ->whereNotNull('tags')
            ->pluck('tags')
            ->flatten()
            ->filter()
            ->countBy()
            ->sortDesc()
            ->take(20);

        $title      = QuestionsConfig::pageTitle();
        $allowGuests = QuestionsConfig::allowGuests();

        return view('contensio-questions::public.index',
            compact('questions', 'filter', 'tag', 'search', 'title', 'allTags', 'allowGuests'));
    }

    public function show(Request $request, string $slug)
    {
        $question = Question::visible()->where('slug', $slug)->firstOrFail();
        $question->incrementViews();

        // Answers: accepted first, then by vote_count desc, then newest
        $answers = $question->answers()
            ->orderByDesc('is_accepted')
            ->orderByDesc('vote_count')
            ->orderBy('created_at')
            ->get();

        $ip      = $request->ip();
        $userId  = auth()->id();

        // Current user's votes on question and answers
        $questionVote = VoteManager::userVote('question', $question->id, $userId, $ip);
        $answerVotes  = $answers->mapWithKeys(fn ($a) =>
            [$a->id => VoteManager::userVote('answer', $a->id, $userId, $ip)]
        );

        $allowGuests     = QuestionsConfig::allowGuests();
        $allowDownvotes  = QuestionsConfig::allowDownvotes();
        $requireAuthVote = QuestionsConfig::requireAuthToVote();
        $canPost         = $allowGuests || auth()->check();
        $canVote         = (! $requireAuthVote) || auth()->check();

        return view('contensio-questions::public.show',
            compact('question', 'answers', 'questionVote', 'answerVotes',
                    'allowGuests', 'allowDownvotes', 'canPost', 'canVote'));
    }

    public function ask()
    {
        if (! QuestionsConfig::allowGuests() && ! auth()->check()) {
            return redirect()->route('login')->with('error', 'Please log in to ask a question.');
        }

        return view('contensio-questions::public.ask', [
            'allowGuests' => QuestionsConfig::allowGuests(),
        ]);
    }

    public function store(Request $request)
    {
        $allowGuests = QuestionsConfig::allowGuests();

        if (! $allowGuests && ! auth()->check()) {
            abort(403);
        }

        $rules = [
            'title'   => 'required|string|max:300',
            'content' => 'nullable|string|max:20000',
            'tags'    => 'nullable|string|max:300',
        ];
        if ($allowGuests && ! auth()->check()) {
            $rules['author_name']  = 'required|string|max:150';
            $rules['author_email'] = 'nullable|email|max:200';
        }

        $request->validate($rules);

        $tags = [];
        if ($request->filled('tags')) {
            $tags = array_values(array_unique(array_filter(
                array_map(fn ($t) => strtolower(trim(strip_tags($t))),
                explode(',', $request->input('tags')))
            )));
        }

        $slug = $this->uniqueSlug(Str::slug($request->input('title')));

        $question = Question::create([
            'user_id'      => auth()->id(),
            'author_name'  => auth()->check()
                                ? auth()->user()->name
                                : strip_tags(trim($request->input('author_name', 'Anonymous'))),
            'author_email' => auth()->check()
                                ? auth()->user()->email
                                : ($request->filled('author_email') ? trim($request->input('author_email')) : null),
            'title'        => strip_tags(trim($request->input('title'))),
            'slug'         => $slug,
            'content'      => $request->filled('content') ? trim($request->input('content')) : null,
            'tags'         => $tags ?: null,
            'status'       => Question::STATUS_OPEN,
        ]);

        $slug = QuestionsConfig::pageSlug();
        return redirect()->route('contensio-questions.public.show', $question->slug)
            ->with('success', 'Your question has been posted.');
    }

    /* ── Private ─────────────────────────────────────────────────────── */

    private function uniqueSlug(string $base): string
    {
        $slug  = $base ?: 'question';
        $count = 1;
        while (Question::where('slug', $slug)->exists()) {
            $slug = $base . '-' . $count++;
        }
        return $slug;
    }
}
