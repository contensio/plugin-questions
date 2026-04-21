@extends(config('contensio-questions.public_layout', 'contensio::public.layout'))
@section('title', $title)

@section('content')
<div class="contensio-qa-board">

    {{-- Header --}}
    <div style="display:flex;align-items:flex-start;justify-content:space-between;gap:1rem;flex-wrap:wrap;margin-bottom:1.75rem;">
        <div>
            <h1 style="font-size:1.875rem;font-weight:800;color:#111827;margin:0 0 .375rem;">{{ $title }}</h1>
            <p style="color:#6b7280;font-size:1rem;margin:0;">{{ $questions->total() }} {{ $questions->total() === 1 ? 'question' : 'questions' }}</p>
        </div>
        @if($allowGuests || auth()->check())
            <a href="{{ route('contensio-questions.public.ask') }}"
               style="display:inline-flex;align-items:center;gap:.5rem;padding:.625rem 1.375rem;background:#f97316;color:#fff;border-radius:8px;font-size:1rem;font-weight:700;text-decoration:none;white-space:nowrap;">
                <i class="bi bi-plus-lg"></i> Ask a Question
            </a>
        @endif
    </div>

    <div style="display:flex;gap:2rem;align-items:flex-start;">

        {{-- Main --}}
        <div style="flex:1;min-width:0;">

            {{-- Filter tabs --}}
            <div style="display:flex;gap:.25rem;border-bottom:1px solid #e5e7eb;margin-bottom:1.25rem;">
                @foreach(['newest' => 'Newest', 'votes' => 'Most Voted', 'unanswered' => 'Unanswered', 'active' => 'Most Active'] as $key => $label)
                <a href="{{ route('contensio-questions.public.index', array_filter(['filter' => $key, 'tag' => $tag, 'search' => $search])) }}"
                   style="padding:.5rem 1rem;font-size:.9375rem;font-weight:500;text-decoration:none;border-bottom:2px solid transparent;margin-bottom:-1px;white-space:nowrap;{{ $filter === $key ? 'border-color:#f97316;color:#ea580c;' : 'color:#6b7280;border-color:transparent;' }}">
                    {{ $label }}
                </a>
                @endforeach
            </div>

            {{-- Search --}}
            <form method="GET" style="display:flex;gap:.625rem;margin-bottom:1.25rem;">
                <input type="hidden" name="filter" value="{{ $filter }}">
                @if($tag) <input type="hidden" name="tag" value="{{ $tag }}"> @endif
                <input type="text" name="search" value="{{ $search }}"
                       placeholder="Search questions..."
                       style="flex:1;border:1px solid #d1d5db;border-radius:8px;padding:.5rem .875rem;font-size:.9375rem;">
                <button type="submit"
                        style="padding:.5rem 1.25rem;background:#f97316;color:#fff;border:none;border-radius:8px;font-size:.9375rem;font-weight:600;cursor:pointer;">
                    Search
                </button>
                @if($search || $tag)
                    <a href="{{ route('contensio-questions.public.index', ['filter' => $filter]) }}"
                       style="padding:.5rem 1rem;border:1px solid #e5e7eb;color:#374151;border-radius:8px;font-size:.9375rem;text-decoration:none;">
                        Clear
                    </a>
                @endif
            </form>

            @if($tag)
                <div style="margin-bottom:1rem;display:flex;align-items:center;gap:.625rem;">
                    <span style="font-size:.9375rem;color:#374151;">Filtered by tag:</span>
                    <span style="display:inline-flex;align-items:center;gap:.375rem;padding:.25rem .75rem;background:#fff7ed;border:1px solid #fed7aa;border-radius:99px;font-size:.875rem;color:#c2410c;font-weight:600;">
                        {{ $tag }}
                        <a href="{{ route('contensio-questions.public.index', array_filter(['filter' => $filter, 'search' => $search])) }}"
                           style="color:#c2410c;text-decoration:none;">&times;</a>
                    </span>
                </div>
            @endif

            {{-- Questions list --}}
            @if($questions->isEmpty())
                <div style="text-align:center;padding:4rem 1rem;color:#9ca3af;">
                    <div style="font-size:3rem;margin-bottom:.75rem;">&#10067;</div>
                    No questions found.
                </div>
            @else
                <div style="display:flex;flex-direction:column;gap:0;border:1px solid #e5e7eb;border-radius:12px;overflow:hidden;">
                    @foreach($questions as $question)
                    <div style="display:flex;gap:1.25rem;padding:1.125rem 1.25rem;background:#fff;border-bottom:1px solid #f3f4f6;{{ $loop->last ? 'border-bottom:none;' : '' }}"
                         onmouseover="this.style.background='#fafafa'"
                         onmouseout="this.style.background='#fff'">

                        {{-- Stats --}}
                        <div style="display:flex;flex-direction:column;gap:.625rem;align-items:center;min-width:3.5rem;flex-shrink:0;">
                            <div style="text-align:center;">
                                <div style="font-size:1.0625rem;font-weight:700;{{ $question->vote_count > 0 ? 'color:#111827;' : ($question->vote_count < 0 ? 'color:#ef4444;' : 'color:#9ca3af;') }}">
                                    {{ $question->vote_count }}
                                </div>
                                <div style="font-size:.6875rem;color:#9ca3af;margin-top:.125rem;">votes</div>
                            </div>
                            <div style="text-align:center;">
                                <div style="font-size:1.0625rem;font-weight:700;{{ $question->hasAcceptedAnswer() ? 'color:#16a34a;' : ($question->answer_count > 0 ? 'color:#2563eb;' : 'color:#9ca3af;') }};{{ $question->hasAcceptedAnswer() ? 'background:#f0fdf4;border:2px solid #86efac;border-radius:6px;padding:.125rem .375rem;' : '' }}">
                                    {{ $question->answer_count }}
                                </div>
                                <div style="font-size:.6875rem;color:#9ca3af;margin-top:.125rem;">answers</div>
                            </div>
                        </div>

                        {{-- Content --}}
                        <div style="flex:1;min-width:0;">
                            <div style="display:flex;align-items:flex-start;gap:.5rem;margin-bottom:.375rem;">
                                @if($question->is_pinned)
                                    <i class="bi bi-pin-fill" style="color:#f97316;font-size:.8125rem;margin-top:.25rem;flex-shrink:0;"></i>
                                @endif
                                <a href="{{ route('contensio-questions.public.show', $question->slug) }}"
                                   style="font-size:1.0625rem;font-weight:700;color:#111827;text-decoration:none;line-height:1.4;"
                                   onmouseover="this.style.color='#ea580c'"
                                   onmouseout="this.style.color='#111827'">
                                    {{ $question->title }}
                                </a>
                            </div>

                            <div style="display:flex;align-items:center;gap:.75rem;flex-wrap:wrap;margin-top:.375rem;">
                                @if($question->tagsArray())
                                    @foreach($question->tagsArray() as $t)
                                        <a href="{{ route('contensio-questions.public.index', ['tag' => $t, 'filter' => $filter]) }}"
                                           style="font-size:.75rem;padding:.125rem .5rem;border-radius:4px;background:#f3f4f6;border:1px solid #e5e7eb;color:#6b7280;text-decoration:none;"
                                           onmouseover="this.style.background='#fff7ed';this.style.color='#c2410c'"
                                           onmouseout="this.style.background='#f3f4f6';this.style.color='#6b7280'">
                                            {{ $t }}
                                        </a>
                                    @endforeach
                                @endif
                                <span style="font-size:.8125rem;color:#9ca3af;margin-left:auto;">
                                    asked by <strong style="color:#6b7280;">{{ $question->displayAuthor() }}</strong>
                                    &middot; {{ $question->created_at->diffForHumans() }}
                                </span>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>

                @if($questions->hasPages())
                    <div style="margin-top:1.5rem;">{{ $questions->links() }}</div>
                @endif
            @endif
        </div>

        {{-- Sidebar --}}
        @if($allTags->isNotEmpty())
        <div style="width:220px;flex-shrink:0;">
            <div style="border:1px solid #e5e7eb;border-radius:12px;padding:1.125rem;background:#fff;">
                <h3 style="font-size:.875rem;font-weight:700;color:#374151;margin:0 0 .875rem;">Popular Tags</h3>
                <div style="display:flex;flex-wrap:wrap;gap:.375rem;">
                    @foreach($allTags as $tagName => $count)
                        <a href="{{ route('contensio-questions.public.index', ['tag' => $tagName, 'filter' => $filter]) }}"
                           style="display:inline-flex;align-items:center;gap:.25rem;padding:.25rem .625rem;border-radius:5px;background:{{ $tag === $tagName ? '#fff7ed' : '#f3f4f6' }};border:1px solid {{ $tag === $tagName ? '#fed7aa' : '#e5e7eb' }};color:{{ $tag === $tagName ? '#c2410c' : '#6b7280' }};font-size:.8125rem;text-decoration:none;">
                            {{ $tagName }}
                            <span style="font-size:.6875rem;opacity:.7;">{{ $count }}</span>
                        </a>
                    @endforeach
                </div>
            </div>
        </div>
        @endif

    </div>

</div>
@endsection
