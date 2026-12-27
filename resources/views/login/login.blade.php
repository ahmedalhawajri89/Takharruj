<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <title>{{ __('تسجيل الدخول | تخرُّج') }}</title>
    <link rel="icon" href="{{ asset('assets/img/takharruj-logo.svg') }}">
    {{-- خطوط مستضافة محلياً بدل fonts.googleapis.com --}}
    <link rel="preload" href="{{ asset('assets/fonts/IBMPlexSansArabic-400-arabic.woff2') }}" as="font" type="font/woff2" crossorigin>
    <link href="{{ asset('assets/fonts/fonts.css') }}" rel="stylesheet">
    <link href="{{ asset(app()->getLocale() === 'ar' ? 'vendor/tabler/css/tabler.rtl.min.css' : 'vendor/tabler/css/tabler.min.css') }}" rel="stylesheet">
    <link href="{{ asset('vendor/tabler-icons/tabler-icons.min.css') }}" rel="stylesheet">
    <link href="{{ asset('css/dashboard.css') }}?v={{ filemtime(public_path('css/dashboard.css')) }}" rel="stylesheet">
</head>

<body class="auth-body lg-page">
    @php($demo = \App\Support\Demo::enabled())
    {{-- مع بطاقة التجربة تقف الشخصيات داخل البطاقة، فلا تتكرّر خلفها --}}
    @include('login._path', ['pathOnly' => $demo])

    @php($isEn = app()->getLocale() === 'en')
    @php($failed = Session::get('fail') || $errors->any())
    <main class="lg-col @if ($demo) has-demo @endif">
        <div class="lg-card">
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

            <div class="lg-panels">
                {{-- الأسهم مكتوبة للعربية، وdashboard.css يعكسها في الإنجليزية --}}
                {{-- النسخة التجريبية وحدها: دخول بنقرة بلا تسجيل (DemoController) --}}
                @if ($demo)
                    <section class="demo-try lg-demo" aria-labelledby="lg-demo-h">
                        <h2 id="lg-demo-h">{{ __('جرّب المنصّة بنقرة، بلا تسجيل') }}</h2>
                        <p class="lg-demo-lead">{{ __('اختر دوراً وتجوّل في لوحته ببيانات تجريبية.') }}</p>
                        <div class="lg-roles">
                            @foreach ([
                                ['student', 'hj-boy', __('طالب'), __('مشروع ومراحل ونقاش ومناقشة')],
                                ['supervisor', 'hj-supervisor', __('مشرف'), __('مجموعات وطلبات ولجنة مناقشة')],
                                ['admin', 'hj-admin', $isEn ? 'Admin' : __('مسؤول'), __('مخطِّط المناقشات والإحصائيات')],
                            ] as [$role, $who, $label, $hint])
                                <form method="POST" action="{{ route('demo.enter', $role) }}">
                                    @csrf
                                    <button type="submit" class="lg-role is-{{ $role }}">
                                        <span class="lg-who" aria-hidden="true">
                                            <svg viewBox="-30 -92 60 72"><use href="#{{ $who }}" /></svg>
                                        </span>
                                        <span class="lg-role-text"><b>{{ $label }}</b><small>{{ $hint }}</small></span>
                                        <i class="ti ti-arrow-left lg-go" aria-hidden="true"></i>
                                    </button>
                                </form>
                            @endforeach
                        </div>
                    </section>
                    <p class="lg-or"><span>{{ __('أو ادخل بحسابك') }}</span></p>
                @endif

                <section class="lg-sign" aria-labelledby="lg-sign-h">
                    <h1 id="lg-sign-h">{{ __('تسجيل الدخول') }}</h1>
                    {{-- السطر يشرح اكتشاف الدور التلقائي في AuthController@login --}}
                    <p class="lg-lead">{{ __('سنفتح لك لوحتك حسب دورك.') }}</p>

                    @if (Session::get('fail'))
                        <div class="alert" role="alert">{{ Session::get('fail') }}</div>
                    @endif

                    <form action="{{ route('login.check') }}" method="POST" novalidate data-login>
                        @csrf

                        <div class="lg-field">
                            <label class="form-label" for="identify">{{ __('البريد الإلكتروني أو الرقم الجامعي') }}</label>
                            <div class="lg-input">
                                {{-- الأيقونة تتبع ما يُكتب: بطاقة للرقم الجامعي وظرف للبريد --}}
                                <i class="ti ti-user" data-kind aria-hidden="true"></i>
                                <input id="identify" type="text"
                                    class="form-control @error('identify') is-invalid @enderror" name="identify"
                                    value="{{ old('identify') }}" placeholder="{{ __('مثال: 2300000238') }}" required
                                    autocomplete="username" autocapitalize="none" spellcheck="false"
                                    aria-describedby="identify-error" @error('identify') aria-invalid="true" @enderror
                                    {{-- مع التجربة لا تُفتح لوحة مفاتيح الجوال فوق الأدوار --}}
                                    @if (! $demo || $failed) autofocus @endif>
                            </div>
                            <p class="lg-error" id="identify-error" role="alert" @unless ($errors->has('identify')) hidden @endunless>{{ $errors->first('identify') ?: __('أدخل بريدك الإلكتروني أو رقمك الجامعي.') }}</p>
                        </div>

                        <div class="lg-field">
                            <label class="form-label" for="password">{{ __('كلمة السر') }}</label>
                            <div class="lg-input">
                                <i class="ti ti-lock" aria-hidden="true"></i>
                                <input id="password" type="password"
                                    class="form-control @error('password') is-invalid @enderror" name="password"
                                    required autocomplete="current-password"
                                    aria-describedby="password-error caps-hint" @error('password') aria-invalid="true" @enderror>
                                <button type="button" class="toggle-password" aria-label="{{ __('إظهار كلمة السر') }}"
                                    data-target="password">
                                    <i class="ti ti-eye" aria-hidden="true"></i>
                                </button>
                            </div>
                            <p class="lg-error" id="password-error" role="alert" @unless ($errors->has('password')) hidden @endunless>{{ $errors->first('password') ?: __('أدخل كلمة السر.') }}</p>
                            <p class="lg-caps" id="caps-hint" role="status" hidden>{{ __('زر الأحرف الكبيرة (Caps Lock) مفعّل.') }}</p>
                        </div>

                        <button type="submit" class="btn btn-login">{{ __('دخول') }}</button>

                        {{-- بلا مدخل ظاهر هنا لا قيمة لمسار الاسترجاع: من نسي
                             كلمته لا يبحث عن رابط في صفحة أخرى --}}
                        <p class="lg-forgot">
                            <a href="{{ route('password.request') }}">{{ __('نسيت كلمة السر؟') }}</a>
                        </p>
                    </form>

                    {{-- يجيب السؤال الأكثر وروداً في نموذج التواصل: أين أسجّل؟ --}}
                    <p class="lg-note">{{ __('ليس لديك حساب؟ إدارة القسم هي من تنشئ الحسابات.') }}</p>
                </section>
            </div>
        </div>

        <footer class="lg-foot">
            <a href="{{ route('site.home') }}" class="auth-back">
                <i class="ti ti-arrow-right" aria-hidden="true"></i>
                <span>{{ __('العودة إلى الموقع') }}</span>
            </a>
            <p>© {{ date('Y') }} {{ __('تخرُّج، جميع الحقوق محفوظة') }}</p>
        </footer>
    </main>

    <script>
        var authText = {
            show: @json(__('إظهار كلمة السر')),
            hide: @json(__('إخفاء كلمة السر')),
            busy: @json(__('جارٍ الدخول…'))
        };

        // إظهار/إخفاء كلمة السر
        document.querySelectorAll('.toggle-password').forEach(function (btn) {
            btn.addEventListener('click', function () {
                var input = document.getElementById(btn.dataset.target);
                var icon = btn.querySelector('i');
                var show = input.type === 'password';
                input.type = show ? 'text' : 'password';
                icon.classList.toggle('ti-eye', !show);
                icon.classList.toggle('ti-eye-off', show);
                btn.setAttribute('aria-label', show ? authText.hide : authText.show);
            });
        });

        // اللغة من الخادم (كوكي locale)، والتبديل يمرّ به ليتبعه الدخول واللوحة.
        // تُحفظ أيضاً لصفحات الموقع العامة التي تقرأ localStorage
        var langBtn = document.querySelector('[data-auth-lang]');
        if (langBtn) langBtn.addEventListener('click', function () {
            var next = langBtn.dataset.next;
            try { localStorage.setItem('locale', next); } catch (e) {}
            window.location.href = @json(url('/locale')) + '/' + next;
        });

        var login = document.querySelector('[data-login]');
        var idf = document.getElementById('identify');
        var pass = document.getElementById('password');

        // الأيقونة تتبع نوع المُدخل
        var kind = document.querySelector('[data-kind]');
        function readKind() {
            var v = idf.value.trim();
            kind.className = 'ti ' + (/^\d+$/.test(v) ? 'ti-id' : /@/.test(v) ? 'ti-mail' : 'ti-user');
        }
        idf.addEventListener('input', readKind);
        readKind();

        // تنبيه Caps Lock وهو يكتب كلمة السر
        var caps = document.getElementById('caps-hint');
        ['keydown', 'keyup'].forEach(function (type) {
            pass.addEventListener(type, function (e) {
                if (e.getModifierState) caps.hidden = !e.getModifierState('CapsLock');
            });
        });
        pass.addEventListener('blur', function () { caps.hidden = true; });

        // الحقل الفارغ يُنبَّه إليه مكانه، قبل رحلة إلى الخادم
        function mark(input, bad) {
            input.classList.toggle('is-invalid', bad);
            if (bad) input.setAttribute('aria-invalid', 'true'); else input.removeAttribute('aria-invalid');
            document.getElementById(input.id + '-error').hidden = !bad;
        }
        [idf, pass].forEach(function (input) {
            input.addEventListener('input', function () { mark(input, false); });
        });

        login.addEventListener('submit', function (e) {
            var empty = [idf, pass].filter(function (input) {
                var bad = !input.value.trim();
                mark(input, bad);
                return bad;
            });
            if (empty.length) {
                e.preventDefault();
                empty[0].focus();
                return;
            }
            busy(login.querySelector('.btn-login'), authText.busy);
        });

        document.querySelectorAll('.lg-roles form').forEach(function (form) {
            form.addEventListener('submit', function () { busy(form.querySelector('.lg-role')); });
        });

        // حالة تحميل، ومنع الإرسال المزدوج من أي زر في الصفحة
        function busy(btn, text) {
            document.querySelectorAll('.lg-role, .btn-login').forEach(function (b) { b.disabled = true; });
            btn.classList.add('is-busy');
            btn.setAttribute('aria-busy', 'true');
            if (text) btn.innerHTML = '<span class="spinner-border spinner-border-sm" aria-hidden="true"></span>' + text;
        }

        // الرجوع من اللوحة بزر المتصفح يعيد الصفحة كما تُركت: أزرار معطّلة
        window.addEventListener('pageshow', function (e) { if (e.persisted) window.location.reload(); });
    </script>
</body>

</html>
