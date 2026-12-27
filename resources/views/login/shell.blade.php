{{--
    قشرة صفحتَي استرجاع كلمة السر، بتصميم صفحة الدخول نفسه: الطريق ثم النموذج.
    صفحات الأخطاء على login.layout (بطاقة واحدة بلا مشهد).
--}}
<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <title>@yield('title')، {{ __('تخرُّج') }}</title>
    <link rel="icon" href="{{ asset('assets/img/takharruj-logo.svg') }}">
    {{-- خطوط مستضافة محلياً بدل fonts.googleapis.com --}}
    <link rel="preload" href="{{ asset('assets/fonts/IBMPlexSansArabic-400-arabic.woff2') }}" as="font" type="font/woff2" crossorigin>
    <link href="{{ asset('assets/fonts/fonts.css') }}" rel="stylesheet">
    <link href="{{ asset(app()->getLocale() === 'ar' ? 'vendor/tabler/css/tabler.rtl.min.css' : 'vendor/tabler/css/tabler.min.css') }}" rel="stylesheet">
    <link href="{{ asset('vendor/tabler-icons/tabler-icons.min.css') }}" rel="stylesheet">
    <link href="{{ asset('css/dashboard.css') }}?v={{ filemtime(public_path('css/dashboard.css')) }}" rel="stylesheet">
</head>

<body class="auth-body lg-page">
    <main class="lg-wrap">
        @include('login._top')
        @include('login._scene', ['demo' => false])

        <section class="lg-sign" aria-labelledby="lg-sign-h">
            @yield('card')
        </section>

        <footer class="lg-foot">
            {{-- السهم مكتوب للعربية، وdashboard.css يعكسه في الإنجليزية --}}
            <a href="{{ route('login') }}" class="auth-back">
                <i class="ti ti-arrow-right" aria-hidden="true"></i>
                <span>{{ __('العودة إلى تسجيل الدخول') }}</span>
            </a>
            <p>© {{ date('Y') }} {{ __('تخرُّج، جميع الحقوق محفوظة') }}</p>
        </footer>
    </main>

    <script>
        var authText = {
            show: @json(__('إظهار كلمة السر')),
            hide: @json(__('إخفاء كلمة السر')),
            busy: @json(__('جارٍ المعالجة…'))
        };

        // إظهار/إخفاء كلمة السر
        document.querySelectorAll('.toggle-password').forEach(function (btn) {
            btn.addEventListener('click', function () {
                var input = document.getElementById(btn.dataset.target);
                if (!input) return;
                var icon = btn.querySelector('i');
                var show = input.type === 'password';
                input.type = show ? 'text' : 'password';
                icon.classList.toggle('ti-eye', !show);
                icon.classList.toggle('ti-eye-off', show);
                btn.setAttribute('aria-label', show ? authText.hide : authText.show);
            });
        });

        // الرجوع بزر المتصفح يعيد الصفحة كما تُركت: زر معطّل
        window.addEventListener('pageshow', function (e) { if (e.persisted) window.location.reload(); });

        // حالة تحميل الزرّ لمنع الإرسال المزدوج، وهو وارد هنا
        // خصوصاً: المستخدم قلق فيضغط مرّتين
        var form = document.querySelector('.lg-sign form');
        if (form) {
            form.addEventListener('submit', function (e) {
                var btn = e.target.querySelector('button[type="submit"]');
                if (btn) {
                    btn.disabled = true;
                    btn.innerHTML = '<span class="spinner-border spinner-border-sm" aria-hidden="true"></span>'
                        + (btn.dataset.loading || authText.busy);
                }
            });
        }
    </script>
</body>

</html>
