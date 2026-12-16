
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'IELTS Simulation')</title>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
        }

        body {
            min-height: 100vh;
            background: #f3f5f9;
            color: #1e293b;
        }

        .auth-wrapper {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
        }

        .auth-card {
            width: 100%;
            max-width: 420px;
            padding: 36px;
            background: white;
            border-radius: 14px;
            box-shadow: 0 8px 30px rgba(0,0,0,.07);
        }

        .auth-card h1 {
            font-size: 26px;
            margin-bottom: 10px;
        }

        .subtitle {
            color: #64748b;
            margin-bottom: 28px;
            line-height: 1.5;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-size: 14px;
            font-weight: 600;
        }

        .form-control {
            width: 100%;
            padding: 13px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            font-size: 15px;
            outline: none;
        }

        .form-control:focus {
            border-color: #2563eb;
        }

        .btn-primary {
            width: 100%;
            padding: 14px;
            border: none;
            border-radius: 8px;
            background: #2563eb;
            color: white;
            font-weight: 600;
            font-size: 15px;
            cursor: pointer;
        }

        .btn-primary:hover {
            background: #1d4ed8;
        }

        .btn-primary:disabled {
            opacity: .6;
            cursor: not-allowed;
        }

        .alert {
            display: none;
            padding: 12px;
            margin-bottom: 20px;
            background: #fee2e2;
            color: #b91c1c;
            border-radius: 8px;
            font-size: 14px;
        }

        .dashboard-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
            padding: 20px 5%;
            background: white;
            border-bottom: 1px solid #e2e8f0;
        }

        .dashboard-content {
            max-width: 1100px;
            margin: 40px auto;
            padding: 24px;
        }

        .dashboard-card {
            background: white;
            padding: 28px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,.04);
        }

        .btn-logout {
            padding: 10px 18px;
            background: #ef4444;
            color: white;
            border: none;
            border-radius: 7px;
            cursor: pointer;
        }

        @media(max-width: 480px) {
            .auth-card {
                padding: 25px;
            }
        }
    </style>
</head>

<body>
    @yield('content')

    @yield('scripts')
</body>
</html>
