@extends('layouts.external')

@section('title')
    Reset Password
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

        .custom-login label.error,
        .custom-login .error-text {
            display: block;
            margin-top: 4px;
            font-size: .8125rem;
            color: #dc3545;
        }

        /* ===== Show password checkbox ===== */
        .custom-login .form-check-input:checked {
            background-color: #696cff;
            border-color: #696cff;
        }

        .custom-login .form-check-input:focus {
            border-color: #696cff;
            box-shadow: 0 0 0 .1rem rgba(105, 108, 255, .15);
        }

        .custom-login .form-check-label {
            font-size: .9375rem;
            color: #697a8d;
            cursor: pointer;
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

            <h4 class="login-title">Reset Password</h4>
            <p class="login-subtitle">Enter your old password and choose a new one</p>

            <form action="{{ route('admin.resetpassword') }}" method="POST" id="login-form" autocomplete="off">
                @csrf
                <input type="hidden" name="id" id="id" value="{{ session('id') }}">

                <div class="mb-3">
                    <label class="form-label" for="current_password">Old Password</label>
                    <input class="form-control" placeholder="Enter old password" type="password"
                        name="current_password" id="current_password">
                    @error('current_password')
                        <span class="error-text">{{ $message }}</span>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label" for="password">New Password</label>
                    <input class="form-control" placeholder="Enter new password" type="password" name="password"
                        id="password">
                    @error('password')
                        <span class="error-text">{{ $message }}</span>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label" for="confirm_password">Confirm Password</label>
                    <input class="form-control" placeholder="Enter confirm password" type="password"
                        name="confirm_password" id="confirm_password">
                    @error('confirm_password')
                        <span class="error-text">{{ $message }}</span>
                    @enderror
                </div>

                <div class="mb-4">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" value="" id="show-password">
                        <label class="form-check-label" for="show-password">Show Password</label>
                    </div>
                </div>

                <button type="submit" id="submit-btn">Reset Password</button>
            </form>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        $("#login-form").validate({
            rules: {
                current_password: 'required',
                password: 'required',
                confirm_password: {
                    required: true,
                    equalTo: '#password'
                }
            },
            messages: {
                current_password: {
                    required: "Please enter current password"
                },
                password: {
                    required: "Please enter new password"
                },
                confirm_password: {
                    required: "Please enter confirm password",
                    equalTo: "Passwords do not match"
                }
            },
            submitHandler: function(form) {
                $('#submit-btn').prop('disabled', true).text('Resetting...');
                form.submit();
            }
        });

        // Show / hide all password fields together
        $('#show-password').off('change').on('change', function() {
            var type = this.checked ? 'text' : 'password';
            $('#current_password, #password, #confirm_password').prop('type', type);
        });
    </script>
@endsection