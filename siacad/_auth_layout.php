<?php
// Layout khusus login dan register
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($judul) ?> - SIACAD</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            min-height: 100vh;
            margin: 0;
            font-family: Arial, sans-serif;
            background: #111827;
            color: white;
        }

        .auth-wrapper {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 30px 15px;
            background:
                linear-gradient(rgba(5, 12, 25, .65), rgba(5, 12, 25, .75)),
                url('https://images.unsplash.com/photo-1506146332389-18140dc7b2fb?q=80&w=2000&auto=format&fit=crop')
                center/cover no-repeat fixed;
        }

        .auth-container {
            width: 100%;
            max-width: 1000px;
            min-height: 560px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            overflow: hidden;
            border-radius: 20px;
            box-shadow: 0 15px 50px rgba(0,0,0,.4);
        }

        .auth-brand {
            padding: 55px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            background: rgba(0,0,0,.20);
        }

        .auth-brand h1 {
            font-size: 45px;
            font-weight: 700;
            margin-bottom: 20px;
        }

        .auth-brand p {
            color: #d1d5db;
            line-height: 1.8;
            font-size: 15px;
        }

        .auth-form {
            padding: 55px 45px;
            display: flex;
            align-items: center;
            background: rgba(18,25,38,.65);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border-left: 1px solid rgba(255,255,255,.1);
        }

        .auth-content {
            width: 100%;
            max-width: 370px;
            margin: auto;
        }

        .auth-content h2 {
            font-size: 32px;
            margin-bottom: 40px;
            font-weight: 600;
        }

        .form-label {
            color: #d1d5db;
            font-size: 13px;
        }

        .form-control {
            background: transparent;
            border: none;
            border-bottom: 1px solid rgba(255,255,255,.4);
            border-radius: 0;
            color: white;
            padding: 10px 5px;
        }

        .form-control:focus {
            background: transparent;
            color: white;
            box-shadow: none;
            border-bottom: 1px solid white;
        }

        .form-control::placeholder {
            color: rgba(255,255,255,.4);
        }

        .btn-login {
            width: 100%;
            padding: 12px;
            border-radius: 30px;
            border: 1px solid white;
            background: transparent;
            color: white;
            transition: .3s;
        }

        .btn-login:hover {
            background: white;
            color: #111827;
        }

        .auth-link {
            color: #d1d5db;
            font-size: 13px;
            text-decoration: none;
        }

        .auth-link:hover {
            color: white;
            text-decoration: underline;
        }

        .brand-small {
            color: #93c5fd;
            letter-spacing: 4px;
            font-size: 13px;
            font-weight: bold;
            margin-bottom: 15px;
        }

        @media (max-width: 768px) {
            .auth-container {
                grid-template-columns: 1fr;
                max-width: 450px;
            }

            .auth-brand {
                padding: 35px 30px;
                text-align: center;
                min-height: 200px;
            }

            .auth-brand h1 {
                font-size: 32px;
            }

            .auth-form {
                padding: 40px 30px;
            }
        }
    </style>
</head>

<body>

<div class="auth-wrapper">

    <div class="auth-container">

        <!-- BAGIAN BRANDING -->
        <div class="auth-brand">

            <div class="brand-small">SIPN</div>

            <h1>Sistem Informasi Akademik</h1>

            <p>
                Selamat datang di SIACAD.
                Sistem informasi akademik untuk membantu
                pengelolaan data siswa, guru, mata pelajaran,
                dan nilai secara lebih mudah dan terstruktur.
            </p>

        </div>

        <!-- BAGIAN FORM -->
        <div class="auth-form">

            <div class="auth-content">

                <?= $isi ?>

            </div>

        </div>

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>