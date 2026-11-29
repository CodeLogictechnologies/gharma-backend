@extends('layouts.external')
@section('title')
    Otp
@endsection

@section('main-content')
    <style>
        /* ===== Page background (same as login) ===== */
        body {
            background: #f5f5f9 !important;
        }

        .custom-login {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px 16px;
            background: #f5f5f9;
        }

        /* ===== Card (same as login) ===== */
        .custom-login .custom-login-box {
            width: 100%;
            max-width: 450px;
            background: #fff;
            border-radius: 8px;
            padding: 2rem;
            box-shadow: 0 2px 6px 0 rgba(67, 89, 113, .12);
        }

        .custom-login .login-logo {
            display: flex;
            justify-content: center;
            margin-bottom: 1.5rem;
        }

        .custom-login .login-logo img {
            width: 200px;
            max-width: 100%;
            height: auto;
        }

        /* ===== Heading ===== */
        .custom-login .login-title {
            margin: 0 0 .5rem;
            font-size: 1.375rem;
            font-weight: 500;
            text-transform: uppercase;
            color: #566a7f;
        }

        .custom-login .login-subtitle {
            margin: 0 0 1.5rem;
            color: #697a8d;
            font-size: .9375rem;
        }

        /* ===== Form ===== */
        .custom-login .form-label {
            display: block;
            margin-bottom: .375rem;
            font-size: .75rem;
            font-weight: 500;
            text-transform: uppercase;
            color: #566a7f;
        }

        .custom-login .form-control {
            width: 100%;
            padding: .5rem .875rem;
            font-size: .9375rem;
            color: #697a8d;
            background: #fff;
            border: 1px solid #d9dee3;
            border-radius: 6px;
            box-shadow: none;
            transition: border-color .15s ease-in-out, box-shadow .15s ease-in-out;
        }

        .custom-login .form-control:focus {
            border-color: #696cff;
            box-shadow: 0 0 0 .1rem rgba(105, 108, 255, .15);
            outline: 0;
        }

        .custom-login .form-control.error {
            border-color: #dc3545;
        }

        /* OTP input: centered, spaced characters */
        .custom-login #otp {
            text-align: center;
            font-size: 1.25rem;
            letter-spacing: .4rem;
        }

        .custom-login #otp::placeholder {
            font-size: .9375rem;
            letter-spacing: normal;
        }

        .custom-login label.error,
        .custom-login .error-text {
            display: block;
            margin-top: 4px;
            font-size: .8125rem;
            color: #dc3545;
        }

        /* ===== Captcha ===== */
        .custom-login .turnstile-wrap {
            width: 100%;
            display: flex;
            justify-content: center;
        }

        .custom-login .turnstile-wrap .cf-turnstile {
            width: 100%;
        }

        /* ===== Button (same as login) ===== */
        .custom-login #submit-btn {
            width: 100%;
            padding: .5rem 1.25rem;
            font-size: .9375rem;
            font-weight: 500;
            color: #fff;
            background: #696cff;
            border: 1px solid #696cff;
            border-radius: 6px;
            box-shadow: 0 .125rem .25rem 0 rgba(105, 108, 255, .4);
            transition: all .2s ease-in-out;
        }

        .custom-login #submit-btn:hover:not(:disabled) {
            background: #5f61e6;
            border-color: #5f61e6;
            transform: translateY(-1px);
        }

        .custom-login #submit-btn:disabled {
            opacity: .6;
            cursor: not-allowed;
            box-shadow: none;
        }

        /* ===== Back to login ===== */
        .custom-login .back-to-login {
            margin-top: 1rem;
            text-align: center;
        }

        .custom-login .back-to-login a {
            font-size: .9375rem;
            color: #696cff;
            text-decoration: none;
        }

        .custom-login .back-to-login a:hover {
            text-decoration: underline;
        }

        /* ===== Alerts ===== */
        .custom-login .alert {
            border-radius: 6px;
            font-size: .875rem;
        }
    </style>

    <div class="custom-login">
        <div class="custom-login-box">
            @if (Session::has('error'))
                <div class="alert alert-danger" role="alert">{{ Session::get('error') }}</div>
            @endif
            @if (Session::has('success'))
                <div class="alert alert-success" role="alert">{{ Session::get('success') }}</div>
            @endif

            <div class="login-logo">
                <a href="#" class="header-logo">
                    <img src="{{ asset('backpanel/assets/images/brand-logos/desktop-gharma ecommerce.svg') }}"
                        alt="logo" onerror="this.style.display='none'">
                </a>
            </div>

            <h4 class="login-title">Enter OTP</h4>
            <p class="login-subtitle">Enter the one-time password to continue</p>

            {{-- No hidden "id" field needed — user id comes from session on the server. --}}
            <form action="{{ route('admin.validotp') }}" method="POST" id="login-form" autocomplete="off">
                @csrf

                <div class="mb-3">
                    <label class="form-label" for="otp">OTP</label>
                    <input class="form-control" placeholder="Enter your otp" type="text" name="otp"
                        id="otp" inputmode="numeric" autocomplete="one-time-code" autofocus>
                    @error('otp')
                        <span class="error-text">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Cloudflare Turnstile captcha -->
                <div class="mt-4 mb-3 turnstile-wrap">
                    <div class="cf-turnstile"
                        data-sitekey="{{ config('services.turnstile.site_key') }}"
                        data-theme="light"
                        data-size="flexible"
                        data-callback="onCaptchaSuccess"
                        data-expired-callback="onCaptchaExpired"
                        data-error-callback="onCaptchaExpired"></div>
                </div>

                <!-- Disabled until captcha is solved -->
                <button type="submit" id="submit-btn" disabled>Submit</button>

                <div class="back-to-login">
                    <a href="{{ route('admin.login') }}">Back to login</a>
                </div>
            </form>
        </div>
    </div>
@endsection

@section('scripts')
    <!-- Cloudflare Turnstile -->
    <script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script>

    <script>
        // Turnstile callbacks (must be global)
        function onCaptchaSuccess() {
            $('#submit-btn').prop('disabled', false);
        }

        function onCaptchaExpired() {
            $('#submit-btn').prop('disabled', true);
        }

        $("#login-form").validate({
            rules: {
                otp: {
                    required: true
                }
            },
            messages: {
                otp: {
                    required: "Please enter otp"
                }
            },
            submitHandler: function(form) {
                $('#submit-btn').prop('disabled', true).text('Submitting...');
                form.submit();
            }
        });
    </script>
@endsection