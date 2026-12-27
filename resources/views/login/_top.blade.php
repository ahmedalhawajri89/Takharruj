{{-- شعار المنصّة ومبدّل اللغة أعلى صفحات الدخول والاسترجاع --}}
@php($isEn = app()->getLocale() === 'en')
<header class="lg-top">
    {{-- العلامة نفسها المستعملة في هيدر الموقع: عقد على مسار --}}
    <a class="lg-brand" href="{{ route('site.home') }}">
        <span class="auth-mark" aria-hidden="true">
            <svg width="26" height="26" viewBox="0 0 32 32" fill="none">
                <path d="M6 16h20" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                <circle cx="6" cy="16" r="3.2" fill="currentColor"/>
                <circle cx="16" cy="16" r="3.2" fill="currentColor"/>
                <circle cx="26" cy="16" r="3.2" fill="none" stroke="currentColor" stroke-width="2"/>
            </svg>
        </span>
        <span class="auth-brand-name">{{ __('تخرُّج') }}</span>
    </a>
    {{-- التبديل يمرّ بالخادم (كوكي locale) ليتبعه الدخول واللوحة --}}
    {{-- اسم اللغة الأخرى بلغتها هي، فلا يُترجَم --}}
    <button type="button" class="auth-lang" data-auth-lang data-next="{{ $isEn ? 'ar' : 'en' }}"
        lang="{{ $isEn ? 'ar' : 'en' }}"
        aria-label="{{ $isEn ? 'التبديل إلى العربية' : 'Switch to English' }}">{{ $isEn ? 'العربية' : 'English' }}</button>
</header>
<script>
    // اللغة من الخادم (كوكي locale)، والتبديل يمرّ به ليتبعه الدخول واللوحة.
    // تُحفظ أيضاً لصفحات الموقع العامة التي تقرأ localStorage
    var langBtn = document.querySelector('[data-auth-lang]');
    if (langBtn) langBtn.addEventListener('click', function () {
        var next = langBtn.dataset.next;
        try { localStorage.setItem('locale', next); } catch (e) {}
        window.location.href = @json(url('/locale')) + '/' + next;
    });
</script>
