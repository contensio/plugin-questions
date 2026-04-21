@extends('contensio::admin.layout')
@section('title', 'Question: ' . Str::limit($question->title, 60))

@section('content')
<div class="flex items-center gap-3 mb-6">
    <a href="{{ route('contensio-questions.admin.index') }}"
       class="text-gray-400 hover:text-gray-600 transition-colors"><i class="bi bi-arrow-left text-lg"></i></a>
    <h1 class="text-xl font-semibold text-gray-900">Question Detail</h1>
</div>

@if(session('success'))
    <div class="mb-4 px-4 py-3 bg-green-50 border border-green-200 text-green-700 rounded-lg text-sm">{{ session('success') }}</div>
@endif

<div class="grid grid-cols-1 gap-6 lg:grid-cols-3">

    {{-- Main column --}}
    <div class="lg:col-span-2 space-y-5">

        {{-- Question card --}}
        <div class="bg-white border border-gray-200 rounded-xl p-6">
            <div class="flex items-start gap-3 mb-3">
                @if($question->is_pinned)
                    <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-orange-50 text-orange-600 border border-orange-200">
                        <i class="bi bi-pin-fill mr-1"></i> Pinned
                    </span>
                @endif
                <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium {{ $question->statusBadgeClass() }}">
                    {{ ucfirst($question->status) }}
                </span>
                @if($question->hasAcceptedAnswer())
                    <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-green-50 text-green-700 border border-green-200">
                        <i class="bi bi-check-circle-fill mr-1"></i> Answered
                    </span>
                @endif
            </div>

            <h2 class="text-lg font-semibold text-gray-900 mb-3">{{ $question->title }}</h2>

            @if($question->content)
                <div class="text-sm text-gray-700 leading-relaxed whitespace-pre-line mb-4">{{ $question->content }}</div>
            @endif

            @if($question->tagsArray())
                <div class="flex flex-wrap gap-1 mb-4">
                    @foreach($question->tagsArray() as $tag)
                        <span class="inline-block bg-gray-100 text-gray-500 rounded px-2 py-0.5 text-xs">{{ $tag }}</span>
                    @endforeach
                </div>
            @endif

            <div class="flex items-center gap-4 text-xs text-gray-400 border-t border-gray-100 pt-3">
                <span><i class="bi bi-person"></i> {{ $question->displayAuthor() }}</span>
                <span><i class="bi bi-eye"></i> {{ number_format($question->views) }} views</span>
                <span><i class="bi bi-hand-thumbs-up"></i> {{ $question->vote_count }} votes</span>
                <span><i class="bi bi-calendar3"></i> {{ $question->created_at->format('M j, Y g:i A') }}</span>
            </div>
        </div>

        {{-- Answers --}}
        <div class="bg-white border border-gray-200 rounded-xl overflow-hidden">
            <div class="px-5 py-3 border-b border-gray-100 flex items-center justify-between">
                <h3 class="text-sm font-semibold text-gray-700">
                    {{ $question->answer_count }} {{ $question->answer_count === 1 ? 'Answer' : 'Answers' }}
                </h3>
            </div>

            @if($question->answers->isEmpty())
                <div class="px-5 py-10 text-center text-gray-400 text-sm">No answers yet.</div>
            @else
                <div class="divide-y divide-gray-100">
                    @foreach($question->answers as $answer)
                    <div class="px-5 py-4 {{ $answer->is_accepted ? 'bg-green-50' : '' }}">
                        <div class="flex items-start gap-3">
                            <div class="flex flex-col items-center gap-1 shrink-0 pt-0.5">
                                @if($answer->is_accepted)
                                    <i class="bi bi-check-circle-fill text-green-500 text-xl"></i>
                                @else
                                    <i class="bi bi-circle text-gray-200 text-xl"></i>
                                @endif
                                <span class="text-sm font-semibold {{ $answer->vote_count > 0 ? 'text-gray-700' : ($answer->vote_count < 0 ? 'text-red-500' : 'text-gray-400') }}">
                                    {{ $answer->vote_count }}
                                </span>
                            </div>

                            <div class="flex-1 min-w-0">
                                <div class="text-sm text-gray-700 leading-relaxed whitespace-pre-line">{{ $answer->content }}</div>

                                <div class="flex items-center gap-4 mt-2 text-xs text-gray-400">
                                    <span><i class="bi bi-person"></i> {{ $answer->author_name ?? 'Anonymous' }}</span>
                                    <span><i class="bi bi-calendar3"></i> {{ $answer->created_at->format('M j, Y g:i A') }}</span>
                                    @if($answer->is_accepted)
                                        <span class="text-green-600 font-medium"><i class="bi bi-check-circle-fill"></i> Accepted</span>
                                    @endif
                                </div>
                            </div>

                            <div class="shrink-0">
                                <form action="{{ route('contensio-questions.admin.destroy-answer', $answer->id) }}"
                                      method="POST" onsubmit="return confirm('Delete this answer?')">
                                    @csrf @method('DELETE')
                                    <button class="inline-flex items-center px-2 py-1.5 text-xs text-red-600 border border-red-200 rounded-lg hover:bg-red-50 transition-colors">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            @endif
        </div>

    </div>

    {{-- Sidebar --}}
    <div class="space-y-4">

        {{-- Actions --}}
        <div class="bg-white border border-gray-200 rounded-xl p-5 space-y-2">
            <h3 class="text-sm font-semibold text-gray-700 mb-3">Actions</h3>

            @if($question->status === 'open')
                <form action="{{ route('contensio-questions.admin.close', $question->id) }}" method="POST">
                    @csrf
                    <button class="w-full px-4 py-2 text-sm font-medium text-amber-600 border border-amber-200 rounded-lg hover:bg-amber-50 transition-colors">
                        <i class="bi bi-lock mr-1"></i> Close Question
                    </button>
                </form>
            @elseif($question->status === 'closed')
                <form action="{{ route('contensio-questions.admin.reopen', $question->id) }}" method="POST">
                    @csrf
                    <button class="w-full px-4 py-2 text-sm font-medium text-green-600 border border-green-200 rounded-lg hover:bg-green-50 transition-colors">
                        <i class="bi bi-unlock mr-1"></i> Reopen Question
                    </button>
                </form>
            @endif

            <form action="{{ route('contensio-questions.admin.pin', $question->id) }}" method="POST">
                @csrf
                <button class="w-full px-4 py-2 text-sm font-medium text-gray-600 border border-gray-200 rounded-lg hover:bg-gray-50 transition-colors">
                    @if($question->is_pinned)
                        <i class="bi bi-pin-angle mr-1"></i> Unpin
                    @else
                        <i class="bi bi-pin mr-1"></i> Pin to Top
                    @endif
                </button>
            </form>

            @if($question->status !== 'deleted')
                <form action="{{ route('contensio-questions.admin.destroy', $question->id) }}" method="POST"
                      onsubmit="return confirm('Remove this question?')">
                    @csrf @method('DELETE')
                    <button class="w-full px-4 py-2 text-sm font-medium text-red-600 border border-red-200 rounded-lg hover:bg-red-50 transition-colors">
                        <i class="bi bi-trash mr-1"></i> Remove
                    </button>
                </form>
            @endif
        </div>

        {{-- Meta --}}
        <div class="bg-white border border-gray-200 rounded-xl p-5 space-y-3">
            <h3 class="text-sm font-semibold text-gray-700 mb-1">Details</h3>
            <div class="text-xs text-gray-500 space-y-2">
                <div class="flex justify-between">
                    <span class="text-gray-400">Author</span>
                    <span class="font-medium text-gray-700">{{ $question->displayAuthor() }}</span>
                </div>
                @if($question->author_email)
                <div class="flex justify-between">
                    <span class="text-gray-400">Email</span>
                    <span class="font-medium text-gray-700">{{ $question->author_email }}</span>
                </div>
                @endif
                <div class="flex justify-between">
                    <span class="text-gray-400">Status</span>
                    <span class="font-medium text-gray-700">{{ ucfirst($question->status) }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-400">Views</span>
                    <span class="font-medium text-gray-700">{{ number_format($question->views) }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-400">Votes</span>
                    <span class="font-medium text-gray-700">{{ $question->vote_count }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-400">Answers</span>
                    <span class="font-medium text-gray-700">{{ $question->answer_count }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-400">Asked</span>
                    <span class="font-medium text-gray-700">{{ $question->created_at->format('M j, Y') }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-400">Slug</span>
                    <span class="font-mono text-gray-700 truncate max-w-[140px]" title="{{ $question->slug }}">{{ $question->slug }}</span>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection
