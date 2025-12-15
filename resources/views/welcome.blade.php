<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Welcome | TransaksiKu</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet" />

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(to right, #2e59d9, #4e73df);
            margin: 0;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
        }

        .card-welcome {
            background-color: #ffffff;
            border-radius: 1.5rem;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            padding: 3rem;
            max-width: 1000px;
            width: 100%;
            display: flex;
            flex-direction: row;
            gap: 2.5rem;
            animation: fadeIn 1s ease-out;
        }

        .welcome-text {
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: center;
            color: #343a40;
        }

        .brand {
            font-size: 2.75rem;
            font-weight: 700;
            color: #2e59d9;
            margin-bottom: 1rem;
        }

        .lead {
            font-size: 1.15rem;
            color: #555;
            margin-bottom: 2rem;
        }

        .btn-custom,
        .btn-outline-primary {
            border-radius: 50px;
            padding: 12px 30px;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            transition: all 0.3s ease;
        }

        .btn-custom {
            background-color: #2e59d9;
            color: #fff;
            border: none;
        }

        .btn-custom:hover {
            background-color: #1b3bb5;
            transform: translateY(-2px);
            box-shadow: 0 8px 16px rgba(46, 89, 217, 0.25);
        }

        .btn-outline-primary {
            border: 2px solid #2e59d9;
            color: #2e59d9;
            background-color: transparent;
        }

        .btn-outline-primary:hover {
            background-color: #f0f4ff;
            color: #1b3bb5;
        }

        .welcome-img {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .welcome-img img {
            max-width: 100%;
            border-radius: 1rem;
            animation: zoomIn 1s ease-out;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(30px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes zoomIn {
            0% {
                transform: scale(0.95);
                opacity: 0;
            }

            100% {
                transform: scale(1);
                opacity: 1;
            }
        }

        @media (max-width: 768px) {
            .card-welcome {
                flex-direction: column-reverse;
                padding: 2rem;
                text-align: center;
            }

            .welcome-img img {
                max-width: 90%;
                margin-bottom: 2rem;
            }

            .btn-custom,
            .btn-outline-primary {
                width: 100%;
                justify-content: center;
                margin-bottom: 1rem;
            }

            .brand {
                font-size: 2rem;
            }
        }
    </style>
</head>

<body>
    <div class="card-welcome">
        <div class="welcome-text">
            <h1 class="brand">
                <i class="bi bi-cash-stack me-2"></i> TransaksiKu
            </h1>
            <p class="lead">
                Catat pemasukan dan pengeluaranmu dengan cepat dan mudah. Yuk mulai kelola keuangan secara cerdas dan
                terarah!
            </p>
            <div class="d-flex gap-3 flex-wrap">
                <a href="{{ route('login') }}" class="btn btn-custom">
                    <i class="bi bi-box-arrow-in-right"></i> Login
                </a>
                <a href="{{ route('register') }}" class="btn btn-outline-primary">
                    <i class="bi bi-person-plus"></i> Register
                </a>
            </div>
        </div>

        <div class="welcome-img">
            <img src="https://awsimages.detik.net.id/community/media/visual/2020/12/15/ilustrasi-menabung_169.jpeg?w=1200"
                alt="Finance Illustration"alt="Keuangan Ilustrasi" />
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
