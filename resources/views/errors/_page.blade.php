{{--
    صفحة خطأ عربية — كانت صفحات Laravel الإنجليزية الافتراضية تظهر في
    منصّة عربية RTL، و500 مع APP_DEBUG تكشف تتبّع الكود.

    طريق صفحة الدخول نفسه، مقطوع في منتصفه: الطالب عند القطع، ورقم الخطأ
    في الفجوة، وقبّعة التخرّج في الجهة الأخرى.
    مستقلّة: لا تحتاج جلسة ولا مستخدماً ولا قاعدة، ولذلك بلا مبدّل لغة.

    @param string      $code
    @param string      $title
    @param string      $text
    @param string|null $actionUrl
    @param string|null $actionLabel
--}}
<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <title>{{ $title }}، {{ __('تخرُّج') }}</title>
    <link rel="icon" href="{{ asset('assets/img/takharruj-logo.svg') }}">
    {{-- خطوط مستضافة محلياً بدل fonts.googleapis.com --}}
    <link rel="preload" href="{{ asset('assets/fonts/IBMPlexSansArabic-400-arabic.woff2') }}" as="font" type="font/woff2" crossorigin>
    <link href="{{ asset('assets/fonts/fonts.css') }}" rel="stylesheet">
    <link href="{{ asset(app()->getLocale() === 'ar' ? 'vendor/tabler/css/tabler.rtl.min.css' : 'vendor/tabler/css/tabler.min.css') }}" rel="stylesheet">
    <link href="{{ asset('css/dashboard.css') }}?v={{ filemtime(public_path('css/dashboard.css')) }}" rel="stylesheet">
</head>

<body class="auth-body er-page">
    <a class="lg-brand er-brand" href="{{ url('/') }}">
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

    <main class="er-say">
        <h1>{{ $title }}</h1>
        <p>{{ $text }}</p>
        @if (! empty($actionUrl))
            <a href="{{ $actionUrl }}" class="btn btn-login er-go">{{ $actionLabel }}</a>
        @else
            <a href="{{ url('/') }}" class="btn btn-login er-go">{{ __('العودة إلى الموقع') }}</a>
        @endif
    </main>

    <div class="er-road" aria-hidden="true">
        <svg class="cast-defs" width="0" height="0" focusable="false"><defs>@include('partials.cast')</defs></svg>
        {{-- الحافة المكسورة: امتداد للطريق نفسه، يُعكس للجهة المقابلة --}}
        @php($edge = 'M-2,1 H26 L38,11 L22,20 L42,30 L28,43 H-2')
        <div class="er-side is-near">
            <span class="er-walk"><svg class="rd-who" viewBox="-30 -98 60 102"><use href="#hj-boy" /></svg></span>
            <svg class="er-edge" viewBox="0 0 44 44"><path d="{{ $edge }}" /></svg>
        </div>
        <b class="er-code">{{ $code }}</b>
        <div class="er-side is-far">
            <svg class="er-edge" viewBox="0 0 44 44"><path d="{{ $edge }}" /></svg>
            <svg class="er-cap" viewBox="-20 -12 40 28"><use href="#hj-cap" /></svg>
        </div>
    </div>

    <script>
        // الأرجل تتحرّك ما دام الطالب يمشي (er-walk في dashboard.css)
        (function () {
            var legs = document.querySelector('.cast-defs'), walk = document.querySelector('.er-walk');
            if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
            legs.classList.add('is-walking');
            walk.addEventListener('animationend', function () { legs.classList.remove('is-walking'); }, { once: true });
        })();
    </script>
</body>

</html>
