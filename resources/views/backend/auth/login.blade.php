<!DOCTYPE html>
<html lang="en" class="light-style customizer-hide" dir="ltr" data-theme="theme-default"
    data-assets-path="../assets/" data-template="vertical-menu-template-free">

<head>
    <meta charset="utf-8" />
    <meta name="viewport"
        content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0" />
    <title>Login | WELCOME TO GHARMA</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- Favicon -->
<link rel="shortcut icon" type="image/png" href="{{ asset('assets/img/logo/fav-icon.jfif') }}">
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
        href="https://fonts.googleapis.com/css2?family=Public+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,500;1,600;1,700&display=swap"
        rel="stylesheet" />

    <!-- Icons -->
    <link rel="stylesheet" href="../assets/vendor/fonts/boxicons.css" />

    <!-- Core CSS -->
    <link rel="stylesheet" href="../assets/vendor/css/core.css" class="template-customizer-core-css" />
    <link rel="stylesheet" href="../assets/vendor/css/theme-default.css" class="template-customizer-theme-css" />
    <link rel="stylesheet" href="../assets/css/demo.css" />

    <!-- Vendors CSS -->
    <link rel="stylesheet" href="../assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.css" />

    <!-- Page CSS -->
    <link rel="stylesheet" href="../assets/vendor/css/pages/page-auth.css" />

    <script src="../assets/vendor/js/helpers.js"></script>
    <script src="../assets/js/config.js"></script>

    <!-- Cloudflare Turnstile -->
    <script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script>

    <style>
        .custom-notification {
            position: fixed;
            top: 20px;
            right: 20px;
            padding: 15px;
            color: #fff;
            border-radius: 5px;
            display: none;
            z-index: 9999;
        }

        .input-group-text {
            cursor: pointer;
            z-index: 5;
        }

        .input-group-text i {
            pointer-events: none;
        }

        .input-group.is-invalid-group .form-control,
        .input-group.is-invalid-group .input-group-text {
            border-color: #dc3545 !important;
        }

        /* Turnstile captcha */
        .turnstile-wrap {
            width: 100%;
            display: flex;
            justify-content: center;
        }

        .turnstile-wrap .cf-turnstile {
            width: 100%;
        }

        /* Disabled sign-in button */
        #signin-btn:disabled {
            opacity: .6;
            cursor: not-allowed;
        }
    </style>
</head>

<body>
    <!-- Notification -->
    <div id="customNotification" class="custom-notification"></div>

    <div class="container-xxl">
        <div class="authentication-wrapper authentication-basic container-p-y">
            <div class="authentication-inner">
                <div class="card">
                    <div class="card-body">
                        <!-- Logo -->
                        <div class="app-brand justify-content-center">
                            <a href="index.html" class="app-brand-link gap-2">
                                <span class="app-brand-logo demo">
                                    <img style="width: 200px;" src="gharma ecommerce.svg" alt="logo"
                                        onerror="this.style.display='none'">
                                </span>
                            </a>
                        </div>

                        <h4 class="mb-2">WELCOME TO GHARMA</h4>
                        <p class="mb-4">Please sign-in to your account and start the adventure</p>

                        @include('layouts.include.alertMessage')

                        <form id="login-form" class="mb-3" action="{{ route('loginuser') }}" method="POST"
                            enctype="multipart/form-data" autocomplete="off">
                            @csrf

                            <div class="mb-3">
                                <label for="email" class="form-label">Email or Username</label>
                                <input type="text" class="form-control" id="email" name="email"
                                    placeholder="Enter your email or username" autofocus />
                                @error('email')
                                <p class="text-danger small">Please input email or username.</p>
                                @enderror
                            </div>

                            <div class="mb-3 form-password-toggle">
                                <div class="d-flex justify-content-between">
                                    <label class="form-label" for="password">Password</label>
                                    <a href="{{ route('admin.forgotpassword') }}"><small>Forgot Password?</small></a>
                                </div>
                                <div class="input-group input-group-merge">
                                    <input type="password" id="password" class="form-control" name="password"
                                        placeholder="············" aria-describedby="password" />
                                    <span class="input-group-text cursor-pointer">
                                        <i class="bx bx-hide" id="togglePassword"></i>
                                    </span>
                                </div>
                                @error('password')
                                <p class="text-danger small">Please input password.</p>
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

                            <div class="mb-3">
                                <!-- Disabled until captcha is solved -->
                                <button class="btn btn-primary d-grid w-100" type="submit" id="signin-btn" disabled>
                                    Sign in
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Core JS -->
    <script src="../assets/vendor/libs/jquery/jquery.js"></script>
    <script src="../assets/vendor/libs/popper/popper.js"></script>
    <script src="../assets/vendor/js/bootstrap.js"></script>
    <script src="../assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js"></script>
    <script src="../assets/vendor/js/menu.js"></script>
    <script src="../assets/js/main.js"></script>

    <!-- jQuery Validate -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.5/jquery.validate.min.js"></script>

    <script>
        // Turnstile callbacks (must be global)
        function onCaptchaSuccess() {
            $('#signin-btn').prop('disabled', false);
        }

        function onCaptchaExpired() {
            $('#signin-btn').prop('disabled', true);
        }

        function showNotification(message, type) {
            var n = document.getElementById('customNotification');
            n.textContent = message;
            n.style.backgroundColor = (type === 'success') ? '#28a745' : '#dc3545';
            n.style.display = 'block';
            setTimeout(function() {
                n.style.display = 'none';
            }, 3000);
        }

        $(document).ready(function() {

            // Password toggle
            $('.input-group-text').on('click', function() {
                var input = $('#password');
                var isPassword = input.attr('type') === 'password';
                input.attr('type', isPassword ? 'text' : 'password');
                $(this).find('i').toggleClass('bx-hide bx-show');
            });

            // Validation rules
            $('#login-form').validate({
                rules: {
                    email: {
                        required: true
                    },
                    password: {
                        required: true
                    }
                },
                messages: {
                    email: {
                        required: 'Please enter email or username'
                    },
                    password: {
                        required: 'Please enter password'
                    }
                },
                errorClass: 'text-danger small',

                errorPlacement: function(error, element) {
                    if (element.closest('.input-group').length) {
                        error.insertAfter(element.closest('.input-group'));
                    } else {
                        error.insertAfter(element);
                    }
                },

                highlight: function(el) {
                    var $el = $(el);
                    if ($el.closest('.input-group').length) {
                        $el.closest('.input-group').addClass('is-invalid-group');
                    }
                    $el.addClass('is-invalid');
                },
                unhighlight: function(el) {
                    var $el = $(el);
                    if ($el.closest('.input-group').length) {
                        $el.closest('.input-group').removeClass('is-invalid-group');
                    }
                    $el.removeClass('is-invalid');
                },

                submitHandler: function(form) {
                    var $btn = $('#signin-btn');
                    $btn.prop('disabled', true)
                        .html('<span class="spinner-border spinner-border-sm"></span> Signing in...');

                    $.ajax({
                        url: $(form).attr('action'),
                        type: 'POST',
                        data: new FormData(form),
                        processData: false,
                        contentType: false,
                        success: function(res) {
                            if (res.type == 'success') {
                                window.location.href = res.url;
                            } else {
                                showNotification(res.message, 'error');
                                $btn.html('Sign in'); // stays disabled until captcha solved again
                                turnstile.reset();
                            }
                        },
                        error: function(xhr) {
                            $btn.html('Sign in'); // stays disabled until captcha solved again
                            turnstile.reset();

                            if (xhr.responseJSON && xhr.responseJSON.message) {
                                showNotification(xhr.responseJSON.message, 'error');
                            } else if (xhr.status === 422 && xhr.responseJSON && xhr.responseJSON.errors) {
                                $.each(xhr.responseJSON.errors, function(key, val) {
                                    showNotification(val[0], 'error');
                                });
                            } else {
                                showNotification('Invalid Email or Password!', 'error');
                            }
                        }
                    });

                    return false; // prevent normal form submit
                }
            });

        });
    </script>

</body>

</html>