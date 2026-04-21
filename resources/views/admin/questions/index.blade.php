@extends('contensio::admin.layout')
@section('title', 'Questions & Answers')

@section('content')
<div class="flex items-center justify-between mb-6">
    <h1 class="text-xl font-semibold text-gray-900">Questions & Answers</h1>
    <div class="flex items-center gap-2">
        <a href="{{ route('contensio-questions.settings.index') }}"
           class="inline-flex items-center gap-1.5 px-3 py-1.5 text-sm text-gray-600 border border-gray-200 rounded-lg hover:bg-gray-50 transition-colors">
            <i class="bi bi-gear"></i> Settings
        </a>
        <a href="{{ route('contensio-questions.public.index') }}" target="_blank"
           class="inline-flex items-center gap-1.5 px-3 py-1.5 text-sm text-gray-600 border border-gray-200 rounded-lg hover:bg-gray-50 transition-colors">
            <i class="bi bi-box-arrow-up-right"></i> View board
        </a>
    </div>
</div>

@if(session('success'))
    <div class="mb-4 px-4 py-3 bg-green-50 border border-green-200 text-green-700 rounded-lg text-sm">{{ session('success') }}</div>
@endif

{{-- Status tabs --}}
<div class="flex gap-1 mb-4 border-b border-gray-200">
    @foreach([
        ['all',     'All',     $counts['all']],
        ['open',    'Open',    $counts['open']],
        ['closed',  'Closed',  $counts['closed']],
        ['deleted', 'Deleted', $counts['deleted']],
    ] as [$key, $label, $count])
    <a href="{{ route('contensio-questions.admin.index', ['status' => $key, 'search' => $search]) }}"
       class="px-4 py-2 text-sm font-medium border-b-2 -mb-px transition-colors {{ $status === $key ? 'border-ember-500 text-ember-600' : 'border-transparent text-gray-500 hover:text-gray-700' }}">
        {{ $label }} <span class="ml-1 text-xs {{ $status === $key ? 'text-ember-400' : 'text-gray-400' }}">{{ $count }}</span>
    </a>
    @endforeach
</div>

{{-- Search --}}
<form method="GET" class="flex gap-3 mb-4">
    <input type="hidden" name="status" value="{{ $status }}">
    <input type="text" name="search" value="{{ $search }}" placeholder="Search questions..."
           class="flex-1 border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-ember-400 focus:border-transparent">
    <button type="submit" class="px-4 py-2 bg-ember-500 hover:bg-ember-600 text-white text-sm font-medium rounded-lg transition-colors">Search</button>
    @if($search)
        <a href="{{ route('contensio-questions.admin.index', ['status' => $status]) }}"
           class="px-3 py-2 border border-gray-300 text-gray-600 text-sm rounded-lg hover:bg-gray-50 transition-colors">Clear</a>
    @endif
</form>

<div class="bg-white border border-gray-200 rounded-xl overflow-hidden">
    @if($questions->isEmpty())
        <div class="px-6 py-16 text-center text-gray-400">
            <i class="bi bi-patch-question text-4xl block mb-3"></i>
            No questions found.
        </div>
    @else
        <table class="w-full text-sm">
            <thead>
                <tr class="bg-gray-50 border-b border-gray-200">
                    <th class="px-4 py-3 text-left font-medium text-gray-600">Question</th>
                    <th class="px-4 py-3 text-center font-medium text-gray-600">Answers</th>
                    <th class="px-4 py-3 text-center font-medium text-gray-600">Votes</th>
                    <th class="px-4 py-3 text-left font-medium text-gray-600">Status</th>
                    <th class="px-4 py-3 text-left font-medium text-gray-600">Asked</th>
                    <th class="px-4 py-3"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @foreach($questions as $q)
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-3">
                        <div class="font-medium text-gray-900 flex items-center gap-1.5">
                            @if($q->is_pinned) <i class="bi bi-pin-fill text-ember-400 text-xs"></i> @endif
                            @if($q->hasAcceptedAnswer()) <i class="bi bi-check-circle-fill text-green-500 text-xs"></i> @endif
                            <a href="{{ route('contensio-questions.admin.show', $q->id) }}"
                               class="hover:text-ember-600">{{ Str::limit($q->title, 80) }}</a>
                        </div>
                        <div class="text-xs text-gray-400 mt-0.5">by {{ $q->displayAuthor() }}
                            @if($q->tagsArray())
                                &middot;
                                @foreach($q->tagsArray() as $tag)
                                    <span class="inline-block bg-gray-100 text-gray-500 rounded px-1 py-0.5 text-xs">{{ $tag }}</span>
                                @endforeach
                            @endif
                        </div>
                    </td>
                    <td class="px-4 py-3 text-center">
                        <span class="{{ $q->hasAcceptedAnswer() ? 'text-green-600 font-semibold' : ($q->answer_count > 0 ? 'text-blue-600' : 'text-gray-400') }}">
                            {{ $q->answer_count }}
                        </span>
                    </td>
                    <td class="px-4 py-3 text-center text-gray-500">{{ $q->vote_count }}</td>
                    <td class="px-4 py-3">
                        <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium {{ $q->statusBadgeClass() }}">
                            {{ ucfirst($q->status) }}
                        </span>
                    </td>
                    <td class="px-4 py-3 text-xs text-gray-400">{{ $q->created_at->format('M j, Y') }}</td>
                    <td class="px-4 py-3 text-right">
                        <div class="flex items-center justify-end gap-1">
                            <a href="{{ route('contensio-questions.admin.show', $q->id) }}"
                               class="inline-flex items-center px-2.5 py-1.5 text-xs font-medium text-gray-600 border border-gray-200 rounded-lg hover:bg-gray-50 transition-colors">
                                View
                            </a>
                            @if($q->status === 'open')
                            <form action="{{ route('contensio-questions.admin.close', $q->id) }}" method="POST">
                                @csrf
                                <button class="inline-flex items-center px-2.5 py-1.5 text-xs font-medium text-amber-600 border border-amber-200 rounded-lg hover:bg-amber-50 transition-colors">
                                    Close
                                </button>
                            </form>
                            @elseif($q->status === 'closed')
                            <form action="{{ route('contensio-questions.admin.reopen', $q->id) }}" method="POST">
                                @csrf
                                <button class="inline-flex items-center px-2.5 py-1.5 text-xs font-medium text-green-600 border border-green-200 rounded-lg hover:bg-green-50 transition-colors">
                                    Reopen
                                </button>
                            </form>
                            @endif
                            <form action="{{ route('contensio-questions.admin.destroy', $q->id) }}" method="POST"
                                  onsubmit="return confirm('Remove this question?')">
                                @csrf @method('DELETE')
                                <button class="inline-flex items-center px-2 py-1.5 text-xs text-red-600 border border-red-200 rounded-lg hover:bg-red-50 transition-colors">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @if($questions->hasPages())
            <div class="px-4 py-3 border-t border-gray-100">{{ $questions->links() }}</div>
        @endif
    @endif
</div>
@endsection
