<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - DataVault</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        body {
            /* Background Image Setup */
            background-image: url('/images/sky.jpg');
            background-size: cover;       /* Cover full screen */
            background-position: center;  /* Center align */
            background-repeat: no-repeat; /* No repeat */
            background-attachment: fixed; /* Fixed background */

            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: #333;
        }
        .login-card {
            border: none;
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.4);
            overflow: visible;
            /* Transparent Glass Effect */
            background: rgba(255, 255, 255, 0.2); /* 20% White opacity */
            backdrop-filter: blur(10px); /* Blur effect */
            border: 1px solid rgba(255, 255, 255, 0.3); /* Light border */
            max-width: 450px;
            width: 100%;
            margin-top: 60px;
            color: white; /* All text white */
        }
        .brand-logo-container {
            display: flex;
            justify-content: center;
            margin-top: -50px;
            margin-bottom: 20px;
        }
        .brand-logo {
            width: 100px;
            height: 100px;
            background: linear-gradient(135deg, #2b5876 0%, #4e4376 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 8px 20px rgba(43, 88, 118, 0.5);
            border: 5px solid rgba(255, 255, 255, 0.2); /* Transparent border */
        }
        .brand-logo i {
            font-size: 40px;
            color: white;
        }
        .card-body {
            padding: 30px 40px 50px;
        }
        /* Force White Text */
        .text-dark, .text-muted, .form-label {
            color: white !important;
        }
        .input-group-text {
            /* Transparent Icon Area */
            background-color: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.3);
            border-right: none;
            color: white;
        }
        .form-control {
            /* Transparent Input Field */
            border-radius: 0 10px 10px 0;
            padding: 12px;
            background-color: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.3);
            border-left: none;
            color: white; /* Typed text color */
        }

        .form-control::placeholder {
            color: rgba(255, 255, 255, 0.6);
        }
        .form-control:focus {
            box-shadow: none;
            border-color: rgba(255, 255, 255, 0.6);
            background-color: rgba(255, 255, 255, 0.2);
            color: white;
        }
        .input-group:focus-within .input-group-text {
            border-color: rgba(255, 255, 255, 0.6);
            background-color: rgba(255, 255, 255, 0.2);
            color: white;
        }
        .btn-login {
            /* Button Style */
            background: linear-gradient(135deg, #2b5876 0%, #4e4376 100%);
            border: 1px solid rgba(255, 255, 255, 0.3);
            color: white;
            padding: 14px;
            border-radius: 10px;
            font-weight: 800;
            font-size: 1.1rem;
            letter-spacing: 1px;
            transition: 0.3s;
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }
        .btn-login:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.4);
            color: white;
            background: linear-gradient(135deg, #366a8f 0%, #5d528a 100%); /* Brighter on hover */
        }
        .footer-credit {
            color: rgba(255, 255, 255, 0.7);
            font-size: 14px;
            margin-top: 30px;
            text-align: center;
        }
        .footer-credit strong {
            color: #fff;
            font-weight: 600;
        }
        .create-account-link {
            color: rgba(255, 255, 255, 0.8); /* White link color */
            font-weight: 700;
            text-decoration: none;
            transition: 0.2s;
        }
        .create-account-link:hover {
            color: white;
            text-decoration: underline;
        }
    </style>
</head>
<body>

<div class="container d-flex flex-column align-items-center">

    <div class="card login-card">
        <div class="card-body text-center">

            <div class="brand-logo-container">
                <div class="brand-logo">
                    <i class="fas fa-database"></i>
                </div>
            </div>

            <h2 class="fw-bold mb-1" style="color: white;">DataVault</h2>
            <p class="mb-5" style="color: rgba(255,255,255,0.7);">Welcme to DataVault</p>

            @if(Session::has('fail'))
                <div class="alert alert-danger py-2 mb-4 rounded-3">{{ Session::get('fail') }}</div>
            @endif
            @if(Session::has('success'))
                <div class="alert alert-success py-2 mb-4 rounded-3">{{ Session::get('success') }}</div>
            @endif

            <form action="/login" method="POST" class="text-start">
                @csrf

                <div class="mb-4">
                    <label class="form-label" style="color: white;">EMAIL ADDRESS</label>
                    <div class="input-group">
                        <span class="input-group-text rounded-start-3"><i class="fas fa-envelope"></i></span>
                        <input type="email" name="email" class="form-control rounded-end-3" placeholder="hasib@gamil.com" required>
                    </div>
                </div>

                <div class="mb-5">
                    <label class="form-label" style="color: white;">PASSWORD</label>
                    <div class="input-group">
                        <span class="input-group-text rounded-start-3"><i class="fas fa-key"></i></span>
                        <input type="password" name="password" class="form-control rounded-end-3" placeholder="••••••••" required>
                    </div>
                </div>

                <button type="submit" class="btn btn-login w-100 mb-4">LOGIN TO VAULT</button>
            </form>

            <div class="text-center">
                <p class="mb-0" style="color: rgba(255,255,255,0.7);">New to DataVault?
                    <a href="/register" class="create-account-link">Create Account</a>
                </p>
            </div>

        </div>
    </div>

    <div class="footer-credit">
        <p class="mb-1">Powered by <strong>Hasib IT Ltd</strong></p>
        <p class="mb-0">Copyright © 2026 smhasiburrahman. All rights reserved.</p>
    </div>

</div>

</body>
</html>
