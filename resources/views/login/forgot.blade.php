@extends('login.shell')
@section('title', __('استرجاع كلمة السر'))

@section('card')
    <h1 id="lg-sign-h">{{ __('نسيت كلمة السر؟') }}</h1>
    <p class="lg-lead">
        {{ __('أدخل بريدك أو رقمك الجامعي، ونرسل إليك رابطاً لتعيين كلمة سر جديدة.') }}
    </p>

    {{-- الرسالة واحدة سواء وُجد الحساب أو لم يوجد — ردّ مختلف يحوّل
         النموذج إلى أداة تُعدّد البُرد المسجّلة --}}
    @if (Session::get('success'))
        <div class="alert alert-success" role="status">
            <i class="ti ti-mail-check me-1" aria-hidden="true"></i>
            {{ Session::get('success') }}
        </div>
    @endif

    <form action="{{ route('password.email') }}" method="POST" novalidate>
        @csrf

        <div class="lg-field">
            <label class="form-label" for="identify">{{ __('البريد الإلكتروني أو الرقم الجامعي') }}</label>
            <div class="lg-input">
                <i class="ti ti-user" aria-hidden="true"></i>
                <input id="identify" type="text" class="form-control @error('identify') is-invalid @enderror"
                    name="identify" value="{{ old('identify') }}" placeholder="{{ __('مثال: 2300000238') }}" required
                    autocomplete="username" autofocus>
            </div>
            @error('identify')
                <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="btn btn-login" data-loading="{{ __('جارٍ الإرسال…') }}">{{ __('إرسال الرابط') }}</button>
    </form>

    <p class="lg-note">
        {{ __('الرابط صالح 30 دقيقة ويُستعمل مرة واحدة. إن لم تصلك الرسالة فتحقّق من صندوق الرسائل غير المرغوبة، أو راجع إدارة القسم.') }}
    </p>
@endsection
