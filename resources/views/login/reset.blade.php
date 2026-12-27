@extends('login.shell')
@section('title', __('تعيين كلمة سر جديدة'))

@section('card')
    <h1 id="lg-sign-h">{{ __('كلمة سر جديدة') }}</h1>
    <p class="lg-lead">
        {{ __('اختر كلمة سر لا تقلّ عن 8 أحرف. ستُستعمل للدخول بعد الحفظ مباشرةً.') }}
    </p>

    @if ($errors->any())
        <div class="alert" role="alert">{{ $errors->first() }}</div>
    @endif

    <form action="{{ route('password.update', $guard) }}" method="POST" novalidate>
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">

        <div class="lg-field">
            <label class="form-label" for="email">{{ __('البريد الإلكتروني') }}</label>
            {{-- يأتي من الرابط: يُعرَض ليتأكّد المستخدم أنه يعيّن كلمة
                 سرّ الحساب الصحيح، ويبقى قابلاً للتصحيح --}}
            <div class="lg-input">
                <i class="ti ti-mail" aria-hidden="true"></i>
                <input id="email" type="email" dir="ltr"
                    class="form-control @error('email') is-invalid @enderror" name="email"
                    value="{{ old('email', $email) }}" required autocomplete="username">
            </div>
            @error('email')
                <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
        </div>

        <div class="lg-field">
            <label class="form-label" for="password">{{ __('كلمة السر الجديدة') }}</label>
            <div class="lg-input">
                <i class="ti ti-lock" aria-hidden="true"></i>
                <input id="password" type="password" class="form-control @error('password') is-invalid @enderror"
                    name="password" placeholder="{{ __('8 أحرف على الأقل') }}" required minlength="8"
                    autocomplete="new-password" autofocus>
                <button type="button" class="toggle-password" aria-label="{{ __('إظهار كلمة السر') }}" data-target="password">
                    <i class="ti ti-eye" aria-hidden="true"></i>
                </button>
            </div>
            @error('password')
                <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
        </div>

        <div class="lg-field">
            <label class="form-label" for="password_confirmation">{{ __('تأكيد كلمة السر') }}</label>
            <div class="lg-input">
                <i class="ti ti-lock" aria-hidden="true"></i>
                <input id="password_confirmation" type="password" class="form-control"
                    name="password_confirmation" placeholder="{{ __('أعد كتابة كلمة السر') }}" required autocomplete="new-password">
                <button type="button" class="toggle-password" aria-label="{{ __('إظهار كلمة السر') }}"
                    data-target="password_confirmation">
                    <i class="ti ti-eye" aria-hidden="true"></i>
                </button>
            </div>
        </div>

        <button type="submit" class="btn btn-login" data-loading="{{ __('جارٍ الحفظ…') }}">{{ __('حفظ كلمة السر') }}</button>
    </form>

    <p class="lg-note">
        {{ __('بعد الحفظ تُلغى جلساتك السابقة على الأجهزة الأخرى.') }}
    </p>
@endsection
