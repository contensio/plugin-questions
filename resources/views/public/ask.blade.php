@extends(config('contensio-questions.public_layout', 'contensio::public.layout'))
@section('title', 'Ask a Question')

@section('content')
<div class="contensio-qa-ask" style="max-width:720px;margin:0 auto;">

    {{-- Back --}}
    <div style="margin-bottom:1.5rem;">
        <a href="{{ route('contensio-questions.public.index') }}"
           style="font-size:.9rem;color:#6b7280;text-decoration:none;display:inline-flex;align-items:center;gap:.375rem;">
            <i class="bi bi-arrow-left"></i> Back to Questions
        </a>
    </div>

    <div style="border:1px solid #e5e7eb;border-radius:14px;background:#fff;padding:2rem;">

        <h1 style="font-size:1.5rem;font-weight:800;color:#111827;margin:0 0 .5rem;">Ask a Question</h1>
        <p style="color:#6b7280;font-size:.9375rem;margin:0 0 1.75rem;">Be specific and describe what you're trying to do or find out.</p>

        <form action="{{ route('contensio-questions.public.store') }}" method="POST">
            @csrf

            @if($allowGuests && !auth()->check())
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:.875rem;margin-bottom:1.25rem;">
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

            {{-- Title --}}
            <div style="margin-bottom:1.25rem;">
                <label style="display:block;font-size:.9375rem;font-weight:600;color:#374151;margin-bottom:.375rem;">
                    Title <span style="color:#ef4444;">*</span>
                </label>
                <p style="font-size:.8125rem;color:#9ca3af;margin:0 0 .5rem;">Summarize your question in one clear sentence.</p>
                <input type="text" name="title" value="{{ old('title') }}"
                       maxlength="300" required
                       placeholder="e.g. How do I configure the mail driver in Laravel?"
                       style="width:100%;border:1px solid {{ $errors->has('title') ? '#fca5a5' : '#d1d5db' }};border-radius:8px;padding:.5rem .875rem;font-size:.9375rem;box-sizing:border-box;">
                @error('title')
                    <p style="color:#ef4444;font-size:.8125rem;margin:.25rem 0 0;">{{ $message }}</p>
                @enderror
            </div>

            {{-- Content --}}
            <div style="margin-bottom:1.25rem;">
                <label style="display:block;font-size:.9375rem;font-weight:600;color:#374151;margin-bottom:.375rem;">
                    Details <span style="color:#9ca3af;font-weight:400;">(optional)</span>
                </label>
                <p style="font-size:.8125rem;color:#9ca3af;margin:0 0 .5rem;">Add context, what you've already tried, or any relevant details.</p>
                <textarea name="content" rows="7" maxlength="20000"
                          style="width:100%;border:1px solid {{ $errors->has('content') ? '#fca5a5' : '#d1d5db' }};border-radius:8px;padding:.75rem .875rem;font-size:.9375rem;line-height:1.6;resize:vertical;box-sizing:border-box;">{{ old('content') }}</textarea>
                @error('content')
                    <p style="color:#ef4444;font-size:.8125rem;margin:.25rem 0 0;">{{ $message }}</p>
                @enderror
            </div>

            {{-- Tags --}}
            <div style="margin-bottom:1.75rem;">
                <label style="display:block;font-size:.9375rem;font-weight:600;color:#374151;margin-bottom:.375rem;">
                    Tags <span style="color:#9ca3af;font-weight:400;">(optional)</span>
                </label>
                <p style="font-size:.8125rem;color:#9ca3af;margin:0 0 .5rem;">Separate tags with commas. Up to 5 tags help others find your question.</p>
                <input type="text" name="tags" value="{{ old('tags') }}"
                       maxlength="300"
                       placeholder="e.g. laravel, php, email"
                       style="width:100%;border:1px solid {{ $errors->has('tags') ? '#fca5a5' : '#d1d5db' }};border-radius:8px;padding:.5rem .875rem;font-size:.9375rem;box-sizing:border-box;">
                @error('tags')
                    <p style="color:#ef4444;font-size:.8125rem;margin:.25rem 0 0;">{{ $message }}</p>
                @enderror
            </div>

            <div style="display:flex;align-items:center;gap:1rem;">
                <button type="submit"
                        style="padding:.6875rem 2rem;background:#f97316;color:#fff;border:none;border-radius:8px;font-size:1rem;font-weight:700;cursor:pointer;">
                    Post Your Question
                </button>
                <a href="{{ route('contensio-questions.public.index') }}"
                   style="font-size:.9375rem;color:#6b7280;text-decoration:none;">
                    Cancel
                </a>
            </div>
        </form>
    </div>

</div>
@endsection
