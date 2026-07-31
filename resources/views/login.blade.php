<!DOCTYPE html>
<html lang="en">

<head>
    <title>{{ projectTitle() }}</title>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0">
    <meta name="description" content="Sanjeevan Hospital - Hospital Management System" />
    <link rel="icon" type="image/x-icon" href="{{ url('assets/img/vyawaharelogo.jpg') }}">

    <link href="{{ url('assets/fonts/roboto.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="{{ url('assets/fonts/fontawesome.css') }}">
    <link rel="stylesheet" href="{{ url('assets/libs/growl/growl.css') }}">

    <style>
        :root {
            --brand: #3badb5;
            --brand-dark: #2a969e;
            --brand-light: #e8f7f8;
            --text-dark: #1a2b3c;
            --text-muted: #6b7c8f;
            --border: #dce4ec;
            --white: #ffffff;
            --shadow: 0 20px 60px rgba(26, 43, 60, 0.12);
        }

        *, *::before, *::after {
            box-sizing: border-box;
        }

        html, body {
            margin: 0;
            padding: 0;
            height: 100%;
            font-family: 'Roboto', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            -webkit-font-smoothing: antialiased;
        }

        .login-page {
            display: flex;
            min-height: 100vh;
            width: 100%;
        }

        .login-image-panel {
            flex: 1.1;
            position: relative;
            background: url('{{ url('assets/img/bg/21.jpg') }}') center center / cover no-repeat;
            display: flex;
            align-items: flex-end;
            overflow: hidden;
        }

        .login-image-panel::before {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(
                160deg,
                rgba(26, 43, 60, 0.55) 0%,
                rgba(59, 173, 181, 0.45) 100%
            );
        }

        .login-image-content {
            position: relative;
            z-index: 1;
            padding: 3rem 3.5rem;
            color: var(--white);
        }

        .login-image-content .badge {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            background: rgba(255, 255, 255, 0.18);
            backdrop-filter: blur(8px);
            border: 1px solid rgba(255, 255, 255, 0.25);
            border-radius: 50px;
            padding: 0.4rem 1rem;
            font-size: 0.78rem;
            font-weight: 500;
            letter-spacing: 0.04em;
            text-transform: uppercase;
            margin-bottom: 1.25rem;
        }

        .login-image-content h1 {
            font-size: clamp(1.75rem, 3vw, 2.5rem);
            font-weight: 700;
            line-height: 1.25;
            margin: 0 0 0.75rem;
            letter-spacing: -0.02em;
        }

        .login-image-content p {
            font-size: 1rem;
            line-height: 1.65;
            opacity: 0.88;
            margin: 0;
            max-width: 420px;
        }

        .login-stats {
            display: flex;
            gap: 2rem;
            margin-top: 2.5rem;
            padding-top: 2rem;
            border-top: 1px solid rgba(255, 255, 255, 0.2);
        }

        .login-stats .stat strong {
            display: block;
            font-size: 1.5rem;
            font-weight: 700;
            line-height: 1;
        }

        .login-stats .stat span {
            font-size: 0.8rem;
            opacity: 0.75;
            margin-top: 0.25rem;
            display: block;
        }

        .login-form-panel {
            flex: 0.9;
            display: flex;
            align-items: center;
            justify-content: center;
            background: var(--white);
            padding: 2rem;
        }

        .login-form-inner {
            width: 100%;
            max-width: 400px;
            animation: fadeUp 0.6s ease both;
        }

        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(24px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        .login-logo {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin-bottom: 2rem;
        }

        .login-logo img {
            width: 64px;
            height: 64px;
            object-fit: contain;
            border-radius: 12px;
            box-shadow: 0 4px 16px rgba(59, 173, 181, 0.2);
        }

        .login-logo-text h2 {
            margin: 0;
            font-size: 1.35rem;
            font-weight: 700;
            color: var(--text-dark);
            line-height: 1.2;
        }

        .login-logo-text h2 span {
            color: var(--brand);
        }

        .login-logo-text p {
            margin: 0.2rem 0 0;
            font-size: 0.82rem;
            color: var(--text-muted);
        }

        .login-heading {
            margin-bottom: 1.75rem;
        }

        .login-heading h3 {
            margin: 0 0 0.35rem;
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--text-dark);
        }

        .login-heading p {
            margin: 0;
            font-size: 0.9rem;
            color: var(--text-muted);
        }

        .form-group {
            margin-bottom: 1.25rem;
        }

        .form-label {
            display: block;
            font-size: 0.82rem;
            font-weight: 600;
            color: var(--text-dark);
            margin-bottom: 0.45rem;
            letter-spacing: 0.01em;
        }

        .input-wrap {
            position: relative;
        }

        .input-wrap .input-icon {
            position: absolute;
            left: 0.9rem;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-muted);
            font-size: 0.95rem;
            pointer-events: none;
            transition: color 0.2s;
        }

        .form-control {
            width: 100%;
            padding: 0.75rem 1rem 0.75rem 2.6rem;
            font-size: 0.95rem;
            color: var(--text-dark);
            background: #f7f9fb;
            border: 1.5px solid var(--border);
            border-radius: 10px;
            outline: none;
            transition: border-color 0.2s, background 0.2s, box-shadow 0.2s;
            font-family: inherit;
        }

        .form-control:focus {
            border-color: var(--brand);
            background: var(--white);
            box-shadow: 0 0 0 3px rgba(59, 173, 181, 0.15);
        }

        .form-control:focus + .input-icon,
        .input-wrap:focus-within .input-icon {
            color: var(--brand);
        }

        .btn-signin {
            width: 100%;
            padding: 0.85rem 1.5rem;
            margin-top: 0.5rem;
            font-size: 0.95rem;
            font-weight: 600;
            letter-spacing: 0.04em;
            text-transform: uppercase;
            color: var(--white);
            background: linear-gradient(135deg, var(--brand) 0%, var(--brand-dark) 100%);
            border: none;
            border-radius: 10px;
            cursor: pointer;
            transition: transform 0.15s, box-shadow 0.2s, opacity 0.2s;
            box-shadow: 0 6px 20px rgba(59, 173, 181, 0.35);
            font-family: inherit;
        }

        .btn-signin:hover:not(:disabled) {
            transform: translateY(-1px);
            box-shadow: 0 10px 28px rgba(59, 173, 181, 0.45);
        }

        .btn-signin:active:not(:disabled) {
            transform: translateY(0);
        }

        .btn-signin:disabled {
            opacity: 0.7;
            cursor: not-allowed;
        }

        .login-footer {
            margin-top: 2rem;
            text-align: center;
            font-size: 0.78rem;
            color: var(--text-muted);
        }

        @media (max-width: 900px) {
            .login-page {
                flex-direction: column;
            }

            .login-image-panel {
                flex: none;
                min-height: 240px;
            }

            .login-image-content {
                padding: 2rem;
            }

            .login-stats {
                display: none;
            }

            .login-form-panel {
                flex: 1;
                padding: 2rem 1.5rem 3rem;
            }
        }

        @media (max-width: 480px) {
            .login-logo img {
                width: 52px;
                height: 52px;
            }

            .login-logo-text h2 {
                font-size: 1.15rem;
            }
        }
    </style>
</head>

<body>

    <div class="login-page">

        <div class="login-image-panel">
            <div class="login-image-content">
                <div class="badge">
                    <i class="fas fa-eye"></i> Eye Care Excellence
                </div>
                <h1>Your Vision,<br>Our Priority</h1>
                <p>Trusted healthcare management platform for Sanjeevan Hospital — delivering quality care with compassion and precision.</p>
                <div class="login-stats">
                    <div class="stat">
                        <strong>25+</strong>
                        <span>Years of Care</span>
                    </div>
                    <div class="stat">
                        <strong>50K+</strong>
                        <span>Patients Served</span>
                    </div>
                    <div class="stat">
                        <strong>100%</strong>
                        <span>Secure Access</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="login-form-panel">
            <div class="login-form-inner">

                <div class="login-logo">
                    <img src="{{ url('assets/img/vyawaharelogo.jpg') }}" alt="Sanjeevan Hospital">
                    <div class="login-logo-text">
                        <h2>Sanjeevan <span>Hospital</span></h2>
                        <p>Hospital Management System</p>
                    </div>
                </div>

                <div class="login-heading">
                    <h3>Welcome back</h3>
                    <p>Sign in to access your dashboard</p>
                </div>

                <form id="validation-form" method="post" novalidate="novalidate" autocomplete="off">
                    @csrf
                    <div class="form-group">
                        <label class="form-label" for="Username">Username</label>
                        <div class="input-wrap">
                            <input type="text" class="form-control" name="Username" id="Username" placeholder="Enter your username" autofocus>
                            <i class="fas fa-user input-icon"></i>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="Password">Password</label>
                        <div class="input-wrap">
                            <input type="password" class="form-control" name="Password" id="Password" placeholder="Enter your password">
                            <i class="fas fa-lock input-icon"></i>
                        </div>
                    </div>

                    <button type="submit" name="submit" id="login" class="btn-signin">Sign In</button>
                </form>

                <div class="login-footer">
                    &copy; {{ date('Y') }} Sanjeevan Hospital. All rights reserved.
                </div>

            </div>
        </div>

    </div>

    <script src="{{ url('assets/js/jquery-3.6.0.min.js') }}"></script>
    <script src="{{ url('assets/libs/growl/growl.js') }}"></script>

    <script>
        function error_toast() {
            var isRtl = $('body').attr('dir') === 'rtl' || $('html').attr('dir') === 'rtl';
            $.growl.error({
                title: 'Error',
                message: 'Invalid Username / Password',
                location: isRtl ? 'tl' : 'tr'
            });
        }

        function success_toast() {
            var isRtl = $('body').attr('dir') === 'rtl' || $('html').attr('dir') === 'rtl';
            $.growl.notice({
                title: 'Success',
                message: 'Login Successfull! Please Wait...',
                location: isRtl ? 'tl' : 'tr'
            });
        }

        $(document).ready(function () {
            $('#validation-form').on('submit', function (e) {
                e.preventDefault();
                $.ajax({
                    url: "{{ url('login') }}",
                    method: "POST",
                    data: new FormData(this),
                    contentType: false,
                    processData: false,
                    beforeSend: function () {
                        $('#login').attr('disabled', 'disabled');
                        $('#login').text('Please Wait...');
                    },
                    success: function (data) {
                        if (data == 1) {
                            success_toast();
                            setTimeout(function () {
                                window.location.href = '/{{ projectUrl() }}dashboard';
                            }, 2000);
                        } else {
                            error_toast();
                        }
                        $('#login').attr('disabled', false);
                        $('#login').text('Sign In');
                    },
                    error: function () {
                        error_toast();
                        $('#login').attr('disabled', false);
                        $('#login').text('Sign In');
                    }
                });
            });
        });
    </script>
</body>

</html>
