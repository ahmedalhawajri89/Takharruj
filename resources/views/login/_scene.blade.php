{{-- المسار نفسه: طريق بأربع محطّات من تقديم الطلب إلى التخرّج، وعلى كل
     محطّة من يعمل عندها. في النسخة التجريبية كل شخصية زرّ يُدخل إلى
     لوحتها (DemoController)، وبلا تجربة (demo = false، ومنها صفحات
     الاسترجاع) تبقى رسماً يشرح المنصّة.
     الإحداثيات بنظام 720×560 والبداية من اليمين؛ في LTR يُعكس الرسم. --}}
@php($isEn = app()->getLocale() === 'en')
<section class="lg-scene @if ($demo) demo-try @endif" aria-labelledby="lg-scene-h">
    <div class="lg-scene-head">
        <h2 id="lg-scene-h">{{ $demo ? __('جرّب المنصّة بنقرة، بلا تسجيل') : __('من تقديم الطلب إلى يوم المناقشة') }}</h2>
        <p>{{ $demo ? __('اختر شخصية وادخل لوحتها ببيانات تجريبية.') : __('كل مشروع تخرّج يمرّ بهذه المحطّات، وتتابعه هنا خطوة بخطوة.') }}</p>
    </div>

    <svg class="lg-defs" width="0" height="0" aria-hidden="true" focusable="false"><defs>@include('partials.cast')</defs></svg>
    <div class="rd" data-road>
        @php($road = 'M1160,470 H190 A90,90 0 0 1 190,290 H530 A85,85 0 0 0 530,120 H110')
        <svg class="rd-svg" viewBox="0 0 720 560" aria-hidden="true">
            <path class="rd-edge" d="{{ $road }}" />
            <path class="rd-base" d="{{ $road }}" />
            <path class="rd-dash" d="{{ $road }}" />
            <path class="rd-done" d="{{ $road }}" pathLength="100" />
        </svg>

        @foreach ([
            ['student', 1, 'hj-boy', 22.2, 83.9, __('طالب'), __('يقدّم مشروعه')],
            ['supervisor', 2, 'hj-supervisor', 68, 83.9, __('مشرف'), __('يوافق ويتابع')],
            ['admin', 4, 'hj-admin', 65.3, 21.4, $isEn ? 'Admin' : __('مسؤول'), __('ينظّم المناقشات')],
        ] as [$role, $n, $who, $x, $y, $label, $does])
            @if ($demo)
                <form method="POST" action="{{ route('demo.enter', $role) }}" class="rd-stop is-{{ $role }}" style="--x: {{ $x }}%; --y: {{ $y }}%">
                    @csrf
                    <button type="submit" class="rd-role">
            @else
                <div class="rd-stop is-{{ $role }}" style="--x: {{ $x }}%; --y: {{ $y }}%">
                    <div class="rd-role">
            @endif
                        <svg class="rd-who" viewBox="-30 -98 60 102" aria-hidden="true"><use href="#{{ $who }}" /></svg>
                        <span class="rd-chip">
                            <i class="rd-n" aria-hidden="true">{{ $n }}</i>
                            <span class="rd-text"><b>{{ $label }}</b><small>{{ $does }}</small></span>
                            {{-- السهم مكتوب للعربية، وdashboard.css يعكسه في الإنجليزية --}}
                            @if ($demo) <i class="ti ti-arrow-left rd-go" aria-hidden="true"></i> @endif
                        </span>
            @if ($demo)
                    </button>
                </form>
            @else
                    </div>
                </div>
            @endif
        @endforeach

        {{-- المحطّة الثالثة: الفريق في منتصف الطريق، ثم القبّعة في آخره --}}
        <div class="rd-stop is-team" style="--x: 37.5%; --y: 51.8%" aria-hidden="true">
            <div class="rd-crowd">
                @foreach (['hj-boy2', 'hj-girl'] as $who)
                    <svg class="rd-who" viewBox="-30 -98 60 102"><use href="#{{ $who }}" /></svg>
                @endforeach
            </div>
            <span class="rd-chip is-plain"><i class="rd-n">3</i><b>{{ __('متابعة التنفيذ') }}</b></span>
        </div>
        <div class="rd-stop is-end" style="--x: 86%; --y: 21.4%" aria-hidden="true">
            <svg class="rd-cap" viewBox="-20 -12 40 28"><use href="#hj-cap" /></svg>
        </div>
    </div>
</section>
