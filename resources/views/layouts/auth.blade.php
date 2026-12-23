<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Study First - Auth')</title>
    {{-- <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet"> --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #1A8F9A;
            --primary-gradient: linear-gradient(90deg, #2E7280 0%, #1195A1 100%);
            --primary-hover: #126570;
            --dark-navy: #1B2559;
            --text-gray: #5A607F;
            --border-color: #D0D5DD;
            --error: #D92D20;
            --bg-page: #ffffff;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Poppins', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
        }

        body {
            background-color: var(--bg-page);
            min-height: 100vh;
            min-height: 100dvh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
            color: var(--dark-navy);
        }

        .auth-card {
            background: #FFFFFF;
            width: 100%;
            max-width: 1080px;
            margin: auto 0;
            border: 1px solid rgba(27, 37, 89, 0.08);
            border-radius: 24px;
            box-shadow: 0 0 8px rgba(27, 37, 89, 0.06),
                        0 2px 12px rgba(27, 37, 89, 0.08);
            display: grid;
            grid-template-columns: 1.05fr 0.95fr;
            align-items: center;
            overflow: hidden;
            min-height: 540px;
        }

        .auth-left {
            padding: 52px 64px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .brand {
            color: var(--primary);
            font-weight: 700;
            font-size: 21px;
            margin-bottom: 16px;
        }

        .auth-title {
            font-size: 32px;
            font-weight: 700;
            color: var(--dark-navy);
            margin-bottom: 10px;
            line-height: 1.25;
        }

        .auth-subtitle {
            font-size: 14px;
            color: var(--text-gray);
            margin-bottom: 32px;
            line-height: 1.6;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-label {
            display: block;
            font-size: 14px;
            font-weight: 600;
            color: var(--dark-navy);
            margin-bottom: 8px;
        }

        .input-wrapper {
            position: relative;
            display: flex;
            align-items: center;
        }

        .input-icon-left {
            position: absolute;
            left: 16px;
            color: var(--primary);
            display: flex;
            align-items: center;
            pointer-events: none;
        }

        .input-icon-right {
            position: absolute;
            right: 16px;
            color: #667085;
            cursor: pointer;
            background: none;
            border: none;
            display: flex;
            align-items: center;
            padding: 4px;
        }

        .form-control {
            width: 100%;
            height: 48px;
            padding: 0 44px;
            border: 1px solid var(--border-color);
            border-radius: 10px;
            font-size: 14px;
            color: var(--dark-navy);
            outline: none;
            transition: all 0.2s ease;
            background: #fff;
        }

        .form-control::placeholder {
            color: #7B8190;
        }

        .form-control:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(21, 122, 134, 0.12);
        }

        .form-control.is-invalid {
            border-color: var(--error);
        }

        .form-row-between {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 24px;
            font-size: 13.5px;
            flex-wrap: wrap;
        }

        .checkbox-label {
            display: flex;
            align-items: center;
            gap: 8px;
            color: var(--text-gray);
            cursor: pointer;
        }

        .checkbox-label input[type="checkbox"] {
            width: 18px;
            height: 18px;
            border-radius: 4px;
            accent-color: var(--primary);
            cursor: pointer;
        }

        .link-primary {
            color: var(--primary);
            text-decoration: none;
            font-weight: 600;
        }

        .link-primary:hover {
            text-decoration: underline;
        }

        .btn-primary {
            width: 100%;
            height: 48px;
            background: var(--primary-gradient);
            color: #fff;
            border: none;
            border-radius: 10px;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            transition: opacity 0.2s;
            text-decoration: none;
        }

        .btn-primary:hover:not(:disabled) {
            opacity: 0.92;
        }

        .btn-primary:disabled {
            opacity: 0.7;
            cursor: not-allowed;
        }

        .back-link-wrapper {
            margin-top: 22px;
            text-align: center;
        }

        .back-link {
            color: var(--text-gray);
            font-size: 13.5px;
            font-weight: 500;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .back-link:hover {
            color: var(--dark-navy);
        }

        .auth-right {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 32px 40px 32px 16px;
            height: 100%;
        }

        .auth-right img,
        .auth-right svg {
            width: 100%;
            height: auto;
            max-width: 390px;
            max-height: 380px;
            object-fit: contain;
            display: block;
        }

        /* OTP Boxes */
        .otp-container {
            display: flex;
            gap: 10px;
            margin-bottom: 24px;
        }

        .otp-input {
            width: 100%;
            aspect-ratio: 1 / 1;
            max-width: 58px;
            height: 58px;
            text-align: center;
            font-size: 22px;
            font-weight: 700;
            color: var(--dark-navy);
            border: 1px solid var(--border-color);
            border-radius: 10px;
            outline: none;
            transition: all 0.2s;
        }

        .otp-input:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(21, 122, 134, 0.12);
        }

        .otp-input.is-invalid {
            border-color: var(--error);
        }

        .helper-text {
            font-size: 13px;
            color: var(--text-gray);
            margin-top: -10px;
            margin-bottom: 20px;
        }

        .resend-text {
            text-align: center;
            font-size: 13.5px;
            color: var(--text-gray);
            margin-top: 18px;
        }

        /* Modal Overlay */
        .modal-overlay {
            position: fixed;
            inset: 0;
            background: rgba(107, 114, 128, 0.65);
            display: none;
            align-items: center;
            justify-content: center;
            z-index: 999;
            padding: 16px;
        }

        .modal-overlay.active {
            display: flex;
        }

        .modal-box {
            background: #fff;
            width: 100%;
            max-width: 420px;
            border-radius: 20px;
            padding: 36px 32px;
            text-align: center;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.15);
            animation: popIn 0.2s ease-out;
        }

        @keyframes popIn {
            from { transform: scale(0.95); opacity: 0; }
            to { transform: scale(1); opacity: 1; }
        }

        .modal-icon {
            width: 64px;
            height: 64px;
            border-radius: 50%;
            margin: 0 auto 20px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .modal-icon.error {
            border: 2px solid var(--error);
            color: var(--error);
        }

        .modal-icon.success {
            background: #E6F7F5;
            color: var(--primary);
        }

        .modal-icon.success-outline {
            border: 2px solid var(--primary);
            color: var(--primary);
        }

        .modal-title {
            font-size: 22px;
            font-weight: 700;
            color: var(--dark-navy);
            margin-bottom: 8px;
        }

        .modal-desc {
            font-size: 14px;
            color: var(--text-gray);
            margin-bottom: 24px;
            line-height: 1.5;
        }

        /* Spinner */
        .spinner {
            width: 18px;
            height: 18px;
            border: 2.5px solid rgba(255, 255, 255, 0.4);
            border-top-color: #fff;
            border-radius: 50%;
            animation: spin 0.7s linear infinite;
            display: none;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        .is-loading .spinner {
            display: inline-block;
        }

        /* ===== RESPONSIVE ===== */

        @media (max-width: 960px) {
            .auth-card {
                grid-template-columns: 1fr 0.85fr;
                min-height: 480px;
            }
            .auth-left {
                padding: 36px 32px;
            }
            .auth-title {
                font-size: 26px;
            }
            .auth-right {
                padding: 24px 24px 24px 8px;
            }
            .auth-right img,
            .auth-right svg {
                max-width: 310px;
                max-height: 310px;
            }
        }

        @media (max-width: 768px) {
            body {
                padding: 16px;
                align-items: flex-start;
            }
            .auth-card {
                grid-template-columns: 1fr;
                max-width: 480px;
                min-height: auto;
                border-radius: 20px;
            }
            .auth-left {
                padding: 32px 28px 16px;
            }
            .auth-title {
                font-size: 25px;
            }
            .auth-subtitle {
                margin-bottom: 24px;
            }
            .auth-right {
                padding: 4px 28px 28px;
                height: auto;
            }
            .auth-right img,
            .auth-right svg {
                max-width: 250px;
                max-height: 185px;
            }
            .otp-container {
                gap: 8px;
            }
            .otp-input {
                height: 50px;
                font-size: 20px;
            }
        }

        @media (max-width: 480px) {
            body {
                padding: 12px;
            }
            .auth-card {
                border-radius: 18px;
            }
            .auth-left {
                padding: 26px 20px 12px;
            }
            .brand {
                font-size: 18px;
                margin-bottom: 10px;
            }
            .auth-title {
                font-size: 23px;
            }
            .auth-subtitle {
                font-size: 13.5px;
                margin-bottom: 22px;
            }
            .form-control {
                height: 44px;
                font-size: 13.5px;
            }
            .btn-primary {
                height: 44px;
                font-size: 14px;
            }
            .form-row-between {
                font-size: 13px;
                margin-bottom: 20px;
            }
            .back-link-wrapper {
                margin-top: 18px;
            }
            .auth-right {
                padding: 4px 20px 24px;
            }
            .auth-right img,
            .auth-right svg {
                max-width: 210px;
                max-height: 155px;
            }
            .otp-container {
                gap: 6px;
            }
            .otp-input {
                height: 44px;
                font-size: 18px;
                border-radius: 8px;
            }
            .modal-box {
                padding: 28px 22px;
            }
            .modal-title {
                font-size: 20px;
            }
        }

        @media (max-height: 500px) and (orientation: landscape) {
            body {
                align-items: flex-start;
            }
            .auth-card {
                grid-template-columns: 1fr 0.8fr;
                min-height: auto;
            }
            .auth-left {
                padding: 24px;
            }
            .auth-right img,
            .auth-right svg {
                max-height: 200px;
                max-width: 200px;
            }
        }

        @media (max-width: 767px) {
            .auth-right {
                display: none;
            }
            .auth-card {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>

    @if (session('status'))
        <p role="status" style="position: fixed; top: 1rem; z-index: 50; padding: .75rem; background: white; border-radius: .5rem;">{{ session('status') }}</p>
    @endif
    @yield('content')

    <script>
        // Toggle password visibility
        function togglePassword(inputId, btn) {
            const input = document.getElementById(inputId);
            if (input.type === 'password') {
                input.type = 'text';
                btn.innerHTML = `<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"></path><line x1="1" y1="1" x2="23" y2="23"></line></svg>`;
            } else {
                input.type = 'password';
                btn.innerHTML = `<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg>`;
            }
        }

        // Loading state on submit
        function handleFormSubmit(form, btnId) {
            const btn = document.getElementById(btnId);
            if (btn) {
                btn.classList.add('is-loading');
                btn.disabled = true;
            }
        }
    </script>
    @stack('scripts')
</body>
</html>