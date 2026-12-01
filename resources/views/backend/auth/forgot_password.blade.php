@extends('layouts.external')
@section('title')
    Forget Password
@endsection

@section('main-content')
    <style>
        /* ===== Page ===== */
        html,
        body {
            margin: 0;
            background: #f5f5f9 !important;
        }

        .fp-page {
            min-height: 100vh;
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1.5rem;
            box-sizing: border-box;
            font-family: 'Public Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        }

        /* ===== Card ===== */
        .fp-card {
            width: 100%;
            max-width: 400px;
            background: #fff;
            border-radius: .5rem;
            padding: 2rem;
            box-sizing: border-box;
            box-shadow: 0 2px 6px 0 rgba(67, 89, 113, .12);
        }

        /* ===== Logo ===== */
        .fp-brand {
            display: flex;
            justify-content: center;
            margin-bottom: 1.5rem;
        }

        .fp-brand img {
            width: 200px;
            max-width: 100%;
            height: auto;
        }

        /* ===== Heading ===== */
        .fp-heading {
            margin: 0 0 .5rem;
            font-size: 1.375rem;
            font-weight: 500;
            line-height: 1.2;
            color: #566a7f;
        }

        .fp-text {
            margin: 0 0 1.5rem;
            font-size: .9375rem;
            line-height: 1.5;
            color: #697a8d;
        }

        /* ===== Alerts ===== */
        .fp-alert {
            padding: .75rem 1rem;
            margin-bottom: 1rem;
            border-radius: .375rem;
            font-size: .875rem;
        }

        .fp-alert-error {
            color: #842029;
            background: #f8d7da;
            border: 1px solid #f5c2c7;
        }

        .fp-alert-success {
            color: #0f5132;
            background: #d1e7dd;
            border: 1px solid #badbcc;
        }

        /* ===== Form ===== */
        .fp-group {
            margin-bottom: 1rem;
        }

        .fp-label {
            display: inline-block;
            margin-bottom: .375rem;
            font-size: .75rem;
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: .5px;
            color: #566a7f;
        }

        .fp-input {
            display: block;
            width: 100%;
            padding: .4375rem .875rem;
            font-size: .9375rem;
            line-height: 1.5;
            color: #697a8d;
            background: #fff;
            border: 1px solid #d9dee3;
            border-radius: .375rem;
            box-sizing: border-box;
            transition: border-color .15s ease-in-out, box-shadow .15s ease-in-out;
        }

        .fp-input::placeholder {
            color: #b4bdc6;
        }

        .fp-input:focus {
            outline: 0;
            border-color: #696cff;
            box-shadow: 0 0 0 .05rem #696cff;
        }

        .fp-input.fp-invalid {
            border-color: #dc3545;
        }

        .fp-error {
            display: block;
            margin-top: .25rem;
            font-size: .8125rem;
            color: #dc3545;
        }

        /* ===== Captcha ===== */
        .fp-captcha {
            width: 100%;
            display: flex;
            justify-content: center;
            margin: 1.5rem 0 1rem;
        }

        .fp-captcha .cf-turnstile {
            width: 100%;
        }

        /* ===== Button ===== */
        .fp-btn {
            display: block;
            width: 100%;
            padding: .4375rem 1.25rem;
            font-size: .9375rem;
            font-weight: 500;
            line-height: 1.5;
            color: #fff;
            background: #696cff;
            border: 1px solid #696cff;
            border-radius: .375rem;
            cursor: pointer;
            box-shadow: 0 .125rem .25rem 0 rgba(105, 108, 255, .4);
            transition: all .2s ease-in-out;
        }

        .fp-btn:hover:not(:disabled) {
            background: #5f61e8;
            border-color: #5f61e8;
            transform: translateY(-1px);
        }

        .fp-btn:disabled {
            opacity: .65;
            cursor: not-allowed;
            box-shadow: none;
        }

        /* ===== Back to login ===== */
        .fp-back {
            margin-top: 1rem;
            text-align: center;
        }

        .fp-back a {
            display: inline-flex;
            align-items: center;
            gap: .25rem;
            font-size: .9375rem;
            color: #696cff;
            text-decoration: none;
        }

        .fp-back a:hover {
            color: #5f61e8;
        }

        .fp-back svg {
            width: 18px;
            height: 18px;
            stroke: currentColor;
            fill: none;
            stroke-width: 2;
            stroke-linecap: round;
            stroke-linejoin: round;
        }
    </style>

    <div class="fp-page">
        <div class="fp-card">

            @if (Session::has('error'))
                <div class="fp-alert fp-alert-error" role="alert">{{ Session::get('error') }}</div>
            @endif
            @if (Session::has('success'))
                <div class="fp-alert fp-alert-success" role="alert">{{ Session::get('success') }}</div>
            @endif

            <div class="fp-brand">
                <a href="#">
                    <img src="{{ asset('backpanel/assets/images/brand-logos/desktop-gharma ecommerce.svg') }}"
                        alt="logo" onerror="this.style.display='none'">
                </a>
            </div>

            <h4 class="fp-heading">Forgot Password?</h4>
            <p class="fp-text">Enter your email and we will help you reset your password</p>

            <form action="{{ route('admin.checkuser') }}" method="POST" id="fp-form" autocomplete="off">
                @csrf

                <div class="fp-group">
                    <label class="fp-label" for="fp-email">Email</label>
                    <input class="fp-input" type="text" name="email" id="fp-email"
                        placeholder="Enter your email" value="{{ old('email') }}" autofocus>
                    @error('email')
                        <span class="fp-error">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Cloudflare Turnstile captcha -->
                <div class="fp-captcha">
                    <div class="cf-turnstile"
                        data-sitekey="{{ config('services.turnstile.site_key') }}"
                        data-theme="light"
                        data-size="flexible"
                        data-callback="onCaptchaSuccess"
                        data-expired-callback="onCaptchaExpired"
                        data-error-callback="onCaptchaExpired"></div>
                </div>

                <!-- Disabled until captcha is solved -->
                <button type="submit" id="fp-submit" class="fp-btn" disabled>Send Reset Link</button>

                <div class="fp-back">
                    <a href="{{ route('admin.login') }}">
                        <svg viewBox="0 0 24 24"><polyline points="15 18 9 12 15 6"></polyline></svg>
                        Back to login
                    </a>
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
            $('#fp-submit').prop('disabled', false);
        }

        function onCaptchaExpired() {
            $('#fp-submit').prop('disabled', true);
        }

        $("#fp-form").validate({
            errorElement: 'span',
            errorClass: 'fp-error',
            rules: {
                email: {
                    required: true
                }
            },
            messages: {
                email: {
                    required: "Please enter email"
                }
            },
            highlight: function(el) {
                $(el).addClass('fp-invalid');
            },
            unhighlight: function(el) {
                $(el).removeClass('fp-invalid');
            },
            submitHandler: function(form) {
                $('#fp-submit').prop('disabled', true).text('Submitting...');
                form.submit();
            }
        });
    </script>
@endsection