<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Welcome | Transaksiku</title>

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet" />

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet" />

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #c2e9fb, #a1c4fd);
            height: 100vh;
            margin: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }

        .card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 15px 50px rgba(0, 0, 0, 0.1);
            padding: 3rem 4rem;
            max-width: 600px;
            width: 100%;
            text-align: center;
            animation: fadeIn 1.2s ease-out forwards;
            opacity: 0;
            transform: translateY(30px);
        }

        @keyframes fadeIn {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .brand {
            font-size: 3rem;
            font-weight: 700;
            color: #003366;
            margin-bottom: 1.2rem;
            display: inline-flex;
            align-items: center;
            gap: 0.6rem;
            animation: bounceIn 1.5s ease;
        }

        .brand i {
            font-size: 3rem;
            color: #007bff;
            animation: pulse 2s infinite ease-in-out;
        }

        @keyframes bounceIn {
            0% {
                transform: scale(0.9);
                opacity: 0;
            }
            50% {
                transform: scale(1.1);
                opacity: 1;
            }
            100% {
                transform: scale(1);
            }
        }

        @keyframes pulse {
            0%,
            100% {
                transform: scale(1);
                opacity: 1;
            }
            50% {
                transform: scale(1.15);
                opacity: 0.7;
            }
        }

        .lead {
            font-size: 1.25rem;
            color: #555;
            margin-bottom: 2rem;
            font-weight: 500;
        }

        .btn-custom {
            background: linear-gradient(45deg, #1976d2, #42a5f5);
            color: white;
            border-radius: 50px;
            padding: 12px 36px;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 0.6rem;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            text-decoration: none;
            border: none;
        }

        .btn-custom:hover {
            transform: scale(1.05);
            box-shadow: 0 10px 20px rgba(25, 118, 210, 0.4);
            color: white;
        }

        .btn-outline-secondary {
            border-radius: 50px;
            padding: 12px 36px;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 0.6rem;
            transition: transform 0.3s ease, background-color 0.3s ease;
            color: #1976d2;
            border: 2px solid #1976d2;
            background-color: white;
            text-decoration: none;
        }

        .btn-outline-secondary:hover {
            transform: scale(1.05);
            background-color: #e3f2fd;
            color: #003366;
            text-decoration: none;
        }

        @media (max-width: 600px) {
            .card {
                padding: 2rem;
            }

            .brand {
                font-size: 2.2rem;
            }

            .btn-custom,
            .btn-outline-secondary {
                width: 100%;
                justify-content: center;
            }
        }
    </style>
</head>

<body>
    <div class="card">
        <h1 class="brand">
            <i class="bi bi-cash-stack"></i> Transaksiku
        </h1>
        <p class="lead">Selamat datang di Aplikasi Catatan Keuangan Pribadi Anda!</p>
        <div class="d-flex justify-content-center gap-3 flex-wrap">
            <a href="{{ route('login') }}" class="btn btn-custom" aria-label="Login">
                <i class="bi bi-box-arrow-in-right"></i> Login
            </a>
            <a href="{{ route('register') }}" class="btn btn-outline-secondary" aria-label="Register">
                <i class="bi bi-person-plus"></i> Register
            </a>
        </div>
    </div>

    <!-- Bootstrap Bundle (Popper included) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
