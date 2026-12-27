@props(['pretitle' => null, 'title', 'subtitle' => null])

{{--
    ترويسة صفحة موحّدة.
    الاستخدام:
    <x-page-header pretitle="إدارة البيانات" title="بيانات الطلاب">
        <x-slot:actions> ... أزرار ... </x-slot:actions>
    </x-page-header>

    subtitle="{{ … }}" يصل مهرَّباً من Blade، فتهريبه ثانيةً كان يُظهر
    &#039; بدل الفاصلة العليا. e(…, false) يهرّب مرّة واحدة ويبقى آمناً.
--}}

<div class="page-header d-print-none mb-4">
    <div class="row align-items-center">
        <div class="col">
            @if ($pretitle)
                <div class="page-pretitle">{!! e($pretitle, false) !!}</div>
            @endif
            <h2 class="page-title">{!! e($title, false) !!}</h2>
            @if ($subtitle)
                <div class="page-subtitle">{!! e($subtitle, false) !!}</div>
            @endif
        </div>

        @isset($actions)
            {{-- تحت ٥٧٦ تنزل الأزرار إلى سطرها وتلتفّ: ثلاثة أزرار بجانب
                 عنوان طويل تتجاوز ٣٧٥ بكسل --}}
            <div class="col-12 col-sm-auto d-flex flex-wrap align-items-center gap-2 mt-2 mt-sm-0">
                {{ $actions }}
            </div>
        @endisset
    </div>
</div>
