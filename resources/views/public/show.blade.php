@extends(config('contensio-questions.public_layout', 'contensio::public.layout'))
@section('title', $question->title)

@section('content')
<div class="contensio-qa-show" style="max-width:820px;margin:0 auto;">

    {{-- Breadcrumb --}}
    <div style="margin-bottom:1.5rem;">
        <a href="{{ route('contensio-questions.public.index') }}"
           style="font-size:.9rem;color:#6b7280;text-decoration:none;display:inline-flex;align-items:center;gap:.375rem;">
            <i class="bi bi-arrow-left"></i> All Questions
        </a>
    </div>

    @if(session('success'))
        <div style="margin-bottom:1.25rem;padding:.75rem 1rem;background:#f0fdf4;border:1px solid #bbf7d0;border-radius:8px;color:#15803d;font-size:.9375rem;">
            {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div style="margin-bottom:1.25rem;padding:.75rem 1rem;background:#fef2f2;border:1px solid #fecaca;border-radius:8px;color:#dc2626;font-size:.9375rem;">
            {{ session('error') }}
        </div>
    @endif

    {{-- Question --}}
    <div style="border:1px solid #e5e7eb;border-radius:14px;background:#fff;overflow:hidden;margin-bottom:2rem;">

        {{-- Status bar --}}
        @if($question->status === 'closed')
            <div style="padding:.625rem 1.5rem;background:#fffbeb;border-bottom:1px solid #fef3c7;font-size:.875rem;color:#92400e;display:flex;align-items:center;gap:.5rem;">
                <i class="bi bi-lock"></i> This question is closed.
            </div>
        @endif

        <div style="display:flex;gap:0;">

            {{-- Vote column --}}
            <div style="padding:1.75rem 1.25rem 1.75rem 1.5rem;display:flex;flex-direction:column;align-items:center;gap:.5rem;flex-shrink:0;border-right:1px solid #f3f4f6;">
                @if($canVote)
                    <button onclick="castVote('question', {{ $question->id }}, 1, this)"
                            data-type="question" data-id="{{ $question->id }}" data-value="1"
                            style="width:2rem;height:2rem;display:flex;align-items:center;justify-content:center;border:1px solid {{ $questionVote === 1 ? '#f97316' : '#e5e7eb' }};border-radius:6px;background:{{ $questionVote === 1 ? '#fff7ed' : '#fff' }};color:{{ $questionVote === 1 ? '#f97316' : '#9ca3af' }};cursor:pointer;font-size:1rem;transition:all .15s;">
                        <i class="bi bi-chevron-up"></i>
                    </button>
                @else
                    <div style="width:2rem;height:2rem;display:flex;align-items:center;justify-content:center;border:1px solid #f3f4f6;border-radius:6px;color:#d1d5db;font-size:1rem;">
                        <i class="bi bi-chevron-up"></i>
                    </div>
                @endif

                <span id="q-vote-{{ $question->id }}" style="font-size:1.25rem;font-weight:800;color:#374151;min-width:2rem;text-align:center;">
                    {{ $question->vote_count }}
                </span>

                @if($canVote && $allowDownvotes)
                    <button onclick="castVote('question', {{ $question->id }}, -1, this)"
                            data-type="question" data-id="{{ $question->id }}" data-value="-1"
                            style="width:2rem;height:2rem;display:flex;align-items:center;justify-content:center;border:1px solid {{ $questionVote === -1 ? '#ef4444' : '#e5e7eb' }};border-radius:6px;background:{{ $questionVote === -1 ? '#fef2f2' : '#fff' }};color:{{ $questionVote === -1 ? '#ef4444' : '#9ca3af' }};cursor:pointer;font-size:1rem;transition:all .15s;">
                        <i class="bi bi-chevron-down"></i>
                    </button>
                @elseif($allowDownvotes)
                    <div style="width:2rem;height:2rem;display:flex;align-items:center;justify-content:center;border:1px solid #f3f4f6;border-radius:6px;color:#d1d5db;font-size:1rem;">
                        <i class="bi bi-chevron-down"></i>
                    </div>
                @endif
            </div>

            {{-- Question body --}}
            <div style="flex:1;min-width:0;padding:1.75rem 1.75rem 1.5rem;">
                <div style="display:flex;align-items:flex-start;gap:.75rem;margin-bottom:1rem;flex-wrap:wrap;">
                    @if($question->is_pinned)
                        <span style="font-size:.75rem;font-weight:600;padding:.2rem .625rem;border-radius:99px;background:#fff7ed;border:1px solid #fed7aa;color:#c2410c;display:inline-flex;align-items:center;gap:.25rem;">
                            <i class="bi bi-pin-fill"></i> Pinned
                        </span>
                    @endif
                    @if($question->hasAcceptedAnswer())
                        <span style="font-size:.75rem;font-weight:600;padding:.2rem .625rem;border-radius:99px;background:#f0fdf4;border:1px solid #86efac;color:#15803d;display:inline-flex;align-items:center;gap:.25rem;">
                            <i class="bi bi-check-circle-fill"></i> Answered
                        </span>
                    @endif
                </div>

                <h1 style="font-size:1.5rem;font-weight:800;color:#111827;margin:0 0 1.25rem;line-height:1.35;">{{ $question->title }}</h1>

                @if($question->content)
                    <div style="font-size:1rem;line-height:1.7;color:#374151;white-space:pre-line;margin-bottom:1.25rem;">{{ $question->content }}</div>
                @endif

                @if($question->tagsArray())
                    <div style="display:flex;flex-wrap:wrap;gap:.375rem;margin-bottom:1rem;">
                        @foreach($question->tagsArray() as $t)
                            <a href="{{ route('contensio-questions.public.index', ['tag' => $t]) }}"
                               style="font-size:.8125rem;padding:.25rem .625rem;border-radius:5px;background:#f3f4f6;border:1px solid #e5e7eb;color:#6b7280;text-decoration:none;">
                                {{ $t }}
                            </a>
                        @endforeach
                    </div>
                @endif

                <div style="font-size:.8125rem;color:#9ca3af;display:flex;gap:1rem;flex-wrap:wrap;">
                    <span>asked by <strong style="color:#6b7280;">{{ $question->displayAuthor() }}</strong></span>
                    <span>{{ $question->created_at->format('M j, Y \a\t g:i A') }}</span>
                    <span>{{ number_format($question->views) }} views</span>
                </div>
            </div>
        </div>
    </div>

    {{-- Answers --}}
    @if($answers->isNotEmpty())
    <h2 style="font-size:1.1875rem;font-weight:700;color:#111827;margin:0 0 1rem;">
        {{ $answers->count() }} {{ $answers->count() === 1 ? 'Answer' : 'Answers' }}
    </h2>

    <div style="display:flex;flex-direction:column;gap:1rem;margin-bottom:2rem;">
        @foreach($answers as $answer)
        <div id="answer-{{ $answer->id }}"
             style="border:1px solid {{ $answer->is_accepted ? '#86efac' : '#e5e7eb' }};border-radius:14px;background:{{ $answer->is_accepted ? '#f0fdf4' : '#fff' }};overflow:hidden;">

            @if($answer->is_accepted)
                <div style="padding:.5rem 1.25rem;background:#dcfce7;border-bottom:1px solid #bbf7d0;font-size:.8125rem;color:#15803d;display:flex;align-items:center;gap:.5rem;font-weight:600;">
                    <i class="bi bi-check-circle-fill"></i> Accepted Answer
                </div>
            @endif

            <div style="display:flex;gap:0;">

                {{-- Vote --}}
                <div style="padding:1.5rem 1.125rem 1.5rem 1.25rem;display:flex;flex-direction:column;align-items:center;gap:.5rem;flex-shrink:0;border-right:1px solid #f3f4f6;">
                    @if($canVote)
                        <button onclick="castVote('answer', {{ $answer->id }}, 1, this)"
                                style="width:2rem;height:2rem;display:flex;align-items:center;justify-content:center;border:1px solid {{ ($answerVotes[$answer->id] ?? 0) === 1 ? '#f97316' : '#e5e7eb' }};border-radius:6px;background:{{ ($answerVotes[$answer->id] ?? 0) === 1 ? '#fff7ed' : '#fff' }};color:{{ ($answerVotes[$answer->id] ?? 0) === 1 ? '#f97316' : '#9ca3af' }};cursor:pointer;font-size:1rem;transition:all .15s;">
                            <i class="bi bi-chevron-up"></i>
                        </button>
                    @else
                        <div style="width:2rem;height:2rem;display:flex;align-items:center;justify-content:center;border:1px solid #f3f4f6;border-radius:6px;color:#d1d5db;font-size:1rem;">
                            <i class="bi bi-chevron-up"></i>
                        </div>
                    @endif

                    <span id="a-vote-{{ $answer->id }}" style="font-size:1.125rem;font-weight:800;color:#374151;min-width:2rem;text-align:center;">
                        {{ $answer->vote_count }}
                    </span>

                    @if($canVote && $allowDownvotes)
                        <button onclick="castVote('answer', {{ $answer->id }}, -1, this)"
                                style="width:2rem;height:2rem;display:flex;align-items:center;justify-content:center;border:1px solid {{ ($answerVotes[$answer->id] ?? 0) === -1 ? '#ef4444' : '#e5e7eb' }};border-radius:6px;background:{{ ($answerVotes[$answer->id] ?? 0) === -1 ? '#fef2f2' : '#fff' }};color:{{ ($answerVotes[$answer->id] ?? 0) === -1 ? '#ef4444' : '#9ca3af' }};cursor:pointer;font-size:1rem;transition:all .15s;">
                            <i class="bi bi-chevron-down"></i>
                        </button>
                    @elseif($allowDownvotes)
                        <div style="width:2rem;height:2rem;display:flex;align-items:center;justify-content:center;border:1px solid #f3f4f6;border-radius:6px;color:#d1d5db;font-size:1rem;">
                            <i class="bi bi-chevron-down"></i>
                        </div>
                    @endif

                    {{-- Accept toggle (question author only) --}}
                    @auth
                        @if(auth()->id() === $question->user_id && $question->status !== 'closed')
                            <form action="{{ route('contensio-questions.public.answers.accept', [$question->id, $answer->id]) }}" method="POST" style="margin-top:.25rem;">
                                @csrf
                                <button type="submit" title="{{ $answer->is_accepted ? 'Unaccept' : 'Accept this answer' }}"
                                        style="width:2rem;height:2rem;display:flex;align-items:center;justify-content:center;border:1px solid {{ $answer->is_accepted ? '#22c55e' : '#e5e7eb' }};border-radius:6px;background:{{ $answer->is_accepted ? '#f0fdf4' : '#fff' }};color:{{ $answer->is_accepted ? '#16a34a' : '#d1d5db' }};cursor:pointer;font-size:1rem;transition:all .15s;">
                                    <i class="bi bi-check-lg"></i>
                                </button>
                            </form>
                        @endif
                    @endauth
                </div>

                {{-- Answer body --}}
                <div style="flex:1;min-width:0;padding:1.5rem 1.5rem 1.25rem;">
                    <div style="font-size:1rem;line-height:1.7;color:#374151;white-space:pre-line;margin-bottom:1rem;">{{ $answer->content }}</div>

                    <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:.5rem;">
                        <div style="font-size:.8125rem;color:#9ca3af;">
                            answered by <strong style="color:#6b7280;">{{ $answer->author_name ?? 'Anonymous' }}</strong>
                            &middot; {{ $answer->created_at->format('M j, Y') }}
                        </div>

                        @auth
                            @if(auth()->id() === $answer->user_id)
                                <form action="{{ route('contensio-questions.public.answers.destroy', $answer->id) }}" method="POST"
                                      onsubmit="return confirm('Delete your answer?')">
                                    @csrf @method('DELETE')
                                    <button style="font-size:.8125rem;color:#ef4444;background:none;border:none;cursor:pointer;padding:0;text-decoration:underline;">
                                        Delete
                                    </button>
                                </form>
                            @endif
                        @endauth
                    </div>
                </div>

            </div>
        </div>
        @endforeach
    </div>
    @endif

    {{-- Answer form --}}
    @if($canPost && $question->status !== 'closed')
    <div style="border:1px solid #e5e7eb;border-radius:14px;background:#fff;padding:1.75rem;margin-bottom:1.5rem;">
        <h3 style="font-size:1.125rem;font-weight:700;color:#111827;margin:0 0 1.25rem;">Your Answer</h3>

        <form action="{{ route('contensio-questions.public.answers.store', $question->id) }}" method="POST">
            @csrf

            @if($allowGuests && !auth()->check())
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:.875rem;margin-bottom:1rem;">
                    <div>
                        <label style="display:block;font-size:.9375rem;font-weight:600;color:#374151;margin-bottom:.375rem;">
                            Your Name <span style="color:#ef4444;">*</span>
                        </label>
                        <input type="text" name="author_name" value="{{ old('author_name') }}"
                               maxlength="150" required
                               style="width:100%;border:1px solid {{ $errors->has('author_name') ? '#fca5a5' : '#d1d5db' }};border-radius:8px;padding:.5rem .875rem;font-size:.9375rem;box-sizing:border-box;">
                        @error('author_name')
                            <p style="color:#ef4444;font-size:.8125rem;margin:.25rem 0 0;">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label style="display:block;font-size:.9375rem;font-weight:600;color:#374151;margin-bottom:.375rem;">
                            Email <span style="color:#9ca3af;font-weight:400;">(optional)</span>
                        </label>
                        <input type="email" name="author_email" value="{{ old('author_email') }}"
                               maxlength="200"
                               style="width:100%;border:1px solid {{ $errors->has('author_email') ? '#fca5a5' : '#d1d5db' }};border-radius:8px;padding:.5rem .875rem;font-size:.9375rem;box-sizing:border-box;">
                        @error('author_email')
                            <p style="color:#ef4444;font-size:.8125rem;margin:.25rem 0 0;">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            @endif

            <div style="margin-bottom:1.125rem;">
                <textarea name="content" rows="6" required maxlength="20000"
                          placeholder="Write your answer here..."
                          style="width:100%;border:1px solid {{ $errors->has('content') ? '#fca5a5' : '#d1d5db' }};border-radius:8px;padding:.75rem .875rem;font-size:.9375rem;line-height:1.6;resize:vertical;box-sizing:border-box;">{{ old('content') }}</textarea>
                @error('content')
                    <p style="color:#ef4444;font-size:.8125rem;margin:.25rem 0 0;">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit"
                    style="padding:.6875rem 2rem;background:#f97316;color:#fff;border:none;border-radius:8px;font-size:1rem;font-weight:700;cursor:pointer;">
                Post Your Answer
            </button>
        </form>
    </div>
    @elseif($question->status === 'closed')
        <div style="padding:1rem 1.25rem;background:#fafafa;border:1px solid #e5e7eb;border-radius:10px;font-size:.9375rem;color:#6b7280;text-align:center;">
            This question is closed and no longer accepts answers.
        </div>
    @elseif(!auth()->check())
        <div style="padding:1rem 1.25rem;background:#fafafa;border:1px solid #e5e7eb;border-radius:10px;font-size:.9375rem;color:#6b7280;text-align:center;">
            <a href="{{ route('login') }}" style="color:#f97316;font-weight:600;">Log in</a> to post an answer.
        </div>
    @endif

</div>

@if($canVote)
<script>
function castVote(type, id, value, btn) {
    fetch('{{ route('contensio-questions.public.vote', ['type' => '__TYPE__', 'id' => '__ID__']) }}'
        .replace('__TYPE__', type).replace('__ID__', id), {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '{{ csrf_token() }}',
            'Accept': 'application/json'
        },
        body: JSON.stringify({ value: value })
    })
    .then(r => r.json())
    .then(data => {
        if (! data.success) return;
        const countEl = type === 'question'
            ? document.getElementById('q-vote-' + id)
            : document.getElementById('a-vote-' + id);
        if (countEl) countEl.textContent = data.new_count;
    });
}
</script>
@endif
@endsection
