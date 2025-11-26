<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Meat Ball Mart')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600&family=Poppins:wght@400;500&display=swap" rel="stylesheet">

    <style>
        body {
            margin: 0;
            min-height: 100vh;
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #c8a36b, #a4743f, #7a4c2b);
            background-size: 200% 200%;
            animation: gradientMove 6s ease infinite;
            overflow-y: auto;
        }

        @keyframes gradientMove {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        .auth-wrapper {
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 40px 15px;
        }

        .auth-card {
            width: 100%;
            max-width: 420px;
            padding: 40px;
            background: rgba(255, 255, 255, 0.15);
            border: 1px solid rgba(255, 255, 255, 0.25);
            border-radius: 20px;
            backdrop-filter: blur(12px);
            box-shadow: 0 8px 30px rgba(0,0,0,0.25);
            color: #3b2a15;
            animation: fadeIn 1s ease forwards;
        }

        .auth-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 40px rgba(0,0,0,0.3);
            transition: all 0.4s ease;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        h3 {
            font-family: 'Playfair Display', serif;
            color: #4b2f10;
            font-weight: 600;
        }

        .form-control {
            background: rgba(255, 255, 255, 0.8);
            border: 1px solid rgba(170, 130, 70, 0.4);
            border-radius: 10px;
            color: #3a2a18;
        }

        .form-control:focus {
            background: rgba(255, 255, 255, 0.95);
            border-color: #b88a4f;
            box-shadow: 0 0 8px rgba(210,180,120,0.6);
        }

        .auth-btn {
            background: linear-gradient(135deg, #d6b37b, #b8894a, #9c6b35);
            color: #fff8ef;
            border: none;
            border-radius: 12px;
            font-weight: 600;
            padding: 10px;
            transition: all 0.4s ease;
            position: relative;
            overflow: hidden;
        }

        .auth-btn::before {
            content: "";
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(120deg, rgba(255,255,255,0.4) 0%, rgba(255,255,255,0.1) 40%, transparent 100%);
            transition: all 0.6s;
        }

        .auth-btn:hover::before {
            left: 100%;
        }

        .auth-btn:hover {
            transform: scale(1.03);
            box-shadow: 0 0 25px rgba(200,150,80,0.4);
        }

        a {
            color: #7b4c1f;
            text-decoration: none;
            font-weight: 500;
        }

        a:hover {
            color: #5c3610;
            text-shadow: 0 0 8px rgba(255,220,150,0.6);
        }

        .logo {
            width: 90px;
            margin-bottom: 15px;
            filter: drop-shadow(0 0 8px rgba(255,240,200,0.8));
        }

        .brown-line {
            height: 1px;
            background: linear-gradient(90deg, transparent, #b8894a, transparent);
            margin: 20px 0;
        }

        @media (max-height: 600px) {
            .auth-wrapper {
                align-items: flex-start;
                padding-top: 60px;
                padding-bottom: 60px;
            }
        }
    </style>
</head>
<body>
    <div class="auth-wrapper">
        @yield('content')
    </div>
</body>
</html>
