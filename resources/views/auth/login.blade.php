<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1" />
    @section('title', 'تسجيل الدخول')
    @include('layouts.head')
</head>

<body>
    <div class="wrapper">
        <section class="height-100vh d-flex align-items-center page-section-ptb login"
            style="background-image: url({{ URL::asset('assets/images/login-bg.jpg') }});">
            <div class="container">
                <div class="row justify-content-center no-gutters vertical-align">
                    <div class="col-lg-4 col-md-6 login-fancy-bg bg"
                        style="background-image: url({{ URL::asset('assets/images/login-inner-bg.jpg') }});">
                        <div class="login-fancy">
                            <div class="bg-white rounded d-inline-block p-2 mb-20">@include('layouts.brand', ['height' => '60px'])</div>
                            <h2 class="text-white mb-20">{{ config('app.name') }}</h2>
                            <p class="mb-50 text-white">منصة متكاملة للإدارة والمعلمين والطلاب وأولياء الأمور.</p>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6 bg-white">
                        <div class="login-fancy pb-40 clearfix">
                            <h3 class="mb-30">تسجيل الدخول</h3>

                            <form method="POST" action="{{ route('login') }}">
                                @csrf

                                <div class="section-field mb-20">
                                    <label class="mb-10" for="email">البريد الإلكتروني *</label>
                                    <input id="email" type="email" name="email" value="{{ old('email') }}"
                                        class="web form-control @error('email') is-invalid @enderror"
                                        required autocomplete="email" autofocus>
                                    @error('email')
                                        <span class="invalid-feedback d-block"><strong>{{ $message }}</strong></span>
                                    @enderror
                                </div>

                                <div class="section-field mb-20">
                                    <label class="mb-10" for="password">كلمة المرور *</label>
                                    <input id="password" type="password" name="password"
                                        class="Password form-control @error('password') is-invalid @enderror"
                                        required autocomplete="current-password">
                                    @error('password')
                                        <span class="invalid-feedback d-block"><strong>{{ $message }}</strong></span>
                                    @enderror
                                </div>

                                <div class="section-field">
                                    <div class="remember-checkbox mb-30">
                                        <input type="checkbox" class="form-control" name="remember" id="remember"
                                            {{ old('remember') ? 'checked' : '' }}>
                                        <label for="remember">تذكرني</label>
                                    </div>
                                </div>

                                <button type="submit" class="button btn-block">
                                    <span>دخول</span><i class="fa fa-check"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>

    @include('layouts.footer-scripts')
</body>

</html>
