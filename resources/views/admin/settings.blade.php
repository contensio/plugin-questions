@extends('contensio::admin.layout')
@section('title', 'Questions & Answers - Settings')

@section('content')
<div class="flex items-center gap-3 mb-6">
    <a href="{{ route('contensio-questions.admin.index') }}"
       class="text-gray-400 hover:text-gray-600 transition-colors"><i class="bi bi-arrow-left text-lg"></i></a>
    <h1 class="text-xl font-semibold text-gray-900">Questions & Answers - Settings</h1>
</div>

@if(session('success'))
    <div class="mb-4 px-4 py-3 bg-green-50 border border-green-200 text-green-700 rounded-lg text-sm">{{ session('success') }}</div>
@endif

<form action="{{ route('contensio-questions.settings.update') }}" method="POST" class="max-w-2xl space-y-6">
    @csrf

    {{-- General --}}
    <div class="bg-white border border-gray-200 rounded-xl p-6 space-y-4">
        <h2 class="text-base font-semibold text-gray-900 flex items-center gap-2">
            <i class="bi bi-sliders text-gray-400"></i>
            General
        </h2>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Page Title</label>
            <input type="text" name="page_title" maxlength="200"
                   value="{{ old('page_title', $settings['page_title'] ?? 'Questions & Answers') }}"
                   class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-ember-400 focus:border-transparent">
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Page URL Slug</label>
            <div class="flex items-center gap-2">
                <span class="text-sm text-gray-400">{{ url('/') }}/</span>
                <input type="text" name="page_slug" maxlength="100"
                       value="{{ old('page_slug', $settings['page_slug'] ?? 'questions') }}"
                       class="flex-1 border border-gray-300 rounded-lg px-3 py-2 text-sm font-mono focus:ring-2 focus:ring-ember-400 focus:border-transparent">
            </div>
            <p class="mt-1 text-xs text-gray-400">Changing this will break existing links.</p>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Questions Per Page</label>
            <input type="number" name="per_page" min="5" max="100"
                   value="{{ old('per_page', $settings['per_page'] ?? 20) }}"
                   class="w-32 border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-ember-400 focus:border-transparent">
        </div>
    </div>

    {{-- Posting --}}
    <div class="bg-white border border-gray-200 rounded-xl p-6 space-y-4">
        <h2 class="text-base font-semibold text-gray-900 flex items-center gap-2">
            <i class="bi bi-people text-gray-400"></i>
            Posting
        </h2>

        <label class="flex items-start gap-3 cursor-pointer">
            <input type="hidden" name="allow_guests" value="0">
            <input type="checkbox" name="allow_guests" value="1"
                   {{ old('allow_guests', $settings['allow_guests'] ?? false) ? 'checked' : '' }}
                   class="mt-0.5 w-4 h-4 rounded border-gray-300 text-ember-500 focus:ring-ember-400">
            <div>
                <div class="text-sm font-medium text-gray-700">Allow guest posting</div>
                <div class="text-xs text-gray-400 mt-0.5">Unauthenticated users can submit questions and answers (requires name).</div>
            </div>
        </label>
    </div>

    {{-- Voting --}}
    <div class="bg-white border border-gray-200 rounded-xl p-6 space-y-4">
        <h2 class="text-base font-semibold text-gray-900 flex items-center gap-2">
            <i class="bi bi-hand-thumbs-up text-gray-400"></i>
            Voting
        </h2>

        <label class="flex items-start gap-3 cursor-pointer">
            <input type="hidden" name="require_auth_to_vote" value="0">
            <input type="checkbox" name="require_auth_to_vote" value="1"
                   {{ old('require_auth_to_vote', $settings['require_auth_to_vote'] ?? false) ? 'checked' : '' }}
                   class="mt-0.5 w-4 h-4 rounded border-gray-300 text-ember-500 focus:ring-ember-400">
            <div>
                <div class="text-sm font-medium text-gray-700">Require login to vote</div>
                <div class="text-xs text-gray-400 mt-0.5">Only authenticated users can vote. Guests are blocked.</div>
            </div>
        </label>

        <label class="flex items-start gap-3 cursor-pointer">
            <input type="hidden" name="allow_downvotes" value="0">
            <input type="checkbox" name="allow_downvotes" value="1"
                   {{ old('allow_downvotes', $settings['allow_downvotes'] ?? true) ? 'checked' : '' }}
                   class="mt-0.5 w-4 h-4 rounded border-gray-300 text-ember-500 focus:ring-ember-400">
            <div>
                <div class="text-sm font-medium text-gray-700">Allow downvotes</div>
                <div class="text-xs text-gray-400 mt-0.5">Users can cast negative votes on questions and answers.</div>
            </div>
        </label>
    </div>

    <button type="submit"
            class="px-5 py-2.5 bg-ember-500 hover:bg-ember-600 text-white text-sm font-medium rounded-lg transition-colors">
        Save Settings
    </button>
</form>
@endsection
