{{-- Settings hub card for Questions & Answers plugin --}}
@php
    try {
        $qaTotal    = \Contensio\Questions\Models\Question::count();
        $qaOpen     = \Contensio\Questions\Models\Question::open()->count();
        $qaAnswers  = \Contensio\Questions\Models\Answer::count();
    } catch (\Throwable) {
        $qaTotal   = 0;
        $qaOpen    = 0;
        $qaAnswers = 0;
    }
@endphp
<div class="bg-white border border-gray-200 rounded-xl p-5">
    <div class="flex items-center justify-between mb-3">
        <h3 class="text-sm font-semibold text-gray-900 flex items-center gap-2">
            <i class="bi bi-patch-question text-gray-400"></i>
            Questions & Answers
        </h3>
        <a href="{{ route('contensio-questions.settings.index') }}"
           class="text-xs text-ember-500 hover:text-ember-600">Settings</a>
    </div>
    <div class="grid grid-cols-3 gap-2 mb-3 text-sm">
        <div>
            <div class="text-xl font-bold text-green-600">{{ $qaOpen }}</div>
            <div class="text-xs text-gray-500">Open</div>
        </div>
        <div>
            <div class="text-xl font-bold text-gray-900">{{ $qaTotal }}</div>
            <div class="text-xs text-gray-500">Total</div>
        </div>
        <div>
            <div class="text-xl font-bold text-blue-600">{{ $qaAnswers }}</div>
            <div class="text-xs text-gray-500">Answers</div>
        </div>
    </div>
    <a href="{{ route('contensio-questions.admin.index') }}"
       class="block w-full px-3 py-1.5 text-xs text-center border border-gray-200 text-gray-600 rounded-lg hover:bg-gray-50 transition-colors">
        Manage Questions
    </a>
</div>
