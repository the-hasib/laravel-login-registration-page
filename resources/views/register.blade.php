<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - DataVault</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        body {
            /* Background Configuration */
            background-image: url('/images/register-bg.jpg');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            background-attachment: fixed;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            padding: 20px 0;
        }
        .register-card {
            border: none;
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.4);
            overflow: visible;
            /* Glassmorphism Style */
            background: rgba(255, 255, 255, 0.2);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.3);
            max-width: 550px;
            width: 100%;
            margin-top: 50px;
            color: white;
        }
        .brand-logo-container {
            display: flex;
            justify-content: center;
            margin-top: -50px;
            margin-bottom: 10px;
        }
        .brand-logo {
            width: 90px;
            height: 90px;
            background: linear-gradient(135deg, #2b5876 0%, #4e4376 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 8px 20px rgba(0,0,0, 0.3);
            border: 4px solid rgba(255, 255, 255, 0.2);
        }
        .brand-logo i { font-size: 35px; color: white; }
        .card-body { padding: 30px 40px 40px; }

        /* Form Elements */
        .form-label { color: white !important; font-weight: 600; font-size: 0.9rem; }
        .input-group-text {
            background-color: rgba(255, 255, 255, 0.15);
            border: 1px solid rgba(255, 255, 255, 0.3);
            border-right: none;
            color: white;
        }
        .form-control, .form-select {
            border-radius: 0 10px 10px 0;
            padding: 10px 12px;
            background-color: rgba(255, 255, 255, 0.15);
            border: 1px solid rgba(255, 255, 255, 0.3);
            border-left: none;
            color: white !important;
        }
        .form-control::placeholder { color: rgba(255, 255, 255, 0.6); }
        .form-control:focus, .form-select:focus {
            box-shadow: none;
            border-color: rgba(255, 255, 255, 0.7);
            background-color: rgba(255, 255, 255, 0.25);
        }

        .form-select option { background-color: #4e4376; color: white; }

        /* Prefix Style */
        .phone-prefix {
            max-width: 130px;
            border-right: 1px solid rgba(255,255,255,0.3) !important;
            border-radius: 0 !important;
        }

        .btn-register {
            background: linear-gradient(135deg, #2b5876 0%, #4e4376 100%);
            border: 1px solid rgba(255, 255, 255, 0.3);
            color: white;
            padding: 12px;
            border-radius: 10px;
            font-weight: 800;
            letter-spacing: 1px;
            transition: 0.3s;
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }
        .btn-register:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.4);
            color: white;
            background: linear-gradient(135deg, #366a8f 0%, #5d528a 100%);
        }
        .login-link {
            color: rgba(255, 255, 255, 0.8);
            font-weight: 700;
            text-decoration: none;
        }
        .login-link:hover { color: white; text-decoration: underline; }

        .alert-transparent {
            background: rgba(220, 53, 69, 0.2);
            border: 1px solid rgba(220, 53, 69, 0.4);
            color: white;
            backdrop-filter: blur(5px);
        }
    </style>
</head>
<body>

<div class="container d-flex flex-column align-items-center">

    <div class="card register-card">
        <div class="card-body text-center">

            <div class="brand-logo-container">
                <div class="brand-logo">
                    <i class="fas fa-user-plus"></i>
                </div>
            </div>

            <h3 class="fw-bold mb-4" style="color: white;">Create Account</h3>

            @if ($errors->any())
                <div class="alert alert-transparent py-2 mb-3 rounded-3 text-start">
                    <ul class="mb-0 small ps-3">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="/register" method="POST" class="text-start" id="regForm">
                @csrf

                <div class="mb-3">
                    <label class="form-label">FULL NAME</label>
                    <div class="input-group">
                        <span class="input-group-text rounded-start-3"><i class="fas fa-user"></i></span>
                        <input type="text" name="name" class="form-control rounded-end-3" placeholder="S M Hasibur rahman" value="{{ old('name') }}" required>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">EMAIL ADDRESS</label>
                    <div class="input-group">
                        <span class="input-group-text rounded-start-3"><i class="fas fa-envelope"></i></span>
                        <input type="email" name="email" class="form-control rounded-end-3" placeholder="smhasiburrahman@gmail.com" value="{{ old('email') }}" required>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-7 mb-3">
                        <label class="form-label">PHONE NUMBER</label>
                        <div class="input-group">
                            <span class="input-group-text rounded-start-3"><i class="fas fa-phone"></i></span>

                            <select id="phone_prefix" class="form-select phone-prefix" required>
                                <option value="" selected disabled>Code</option>
                                <option value="+88017">+88017</option>
                                <option value="+88019">+88019</option>
                                <option value="+88018">+88018</option>
                                <option value="+88016">+88016</option>
                                <option value="+88015">+88015</option>
                                <option value="+88014">+88014</option>
                                <option value="+88013">+88013</option>
                            </select>

                            <input type="text" id="phone_body" class="form-control rounded-end-3"
                                   placeholder="12345678"
                                   maxlength="8"
                                   oninput="this.value = this.value.replace(/[^0-9]/g, '')"
                                   required>

                            <input type="hidden" name="phone" id="full_phone">
                        </div>
                    </div>

                    <div class="col-md-5 mb-3">
                        <label class="form-label">GENDER</label>
                        <div class="input-group">
                            <span class="input-group-text rounded-start-3"><i class="fas fa-venus-mars"></i></span>
                            <select name="gender" class="form-select rounded-end-3" required>
                                <option value="" selected disabled>Select</option>
                                <option value="Male" {{ old('gender') == 'Male' ? 'selected' : '' }}>Male</option>
                                <option value="Female" {{ old('gender') == 'Female' ? 'selected' : '' }}>Female</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label">PASSWORD</label>
                    <div class="input-group">
                        <span class="input-group-text rounded-start-3"><i class="fas fa-lock"></i></span>
                        <input type="password" name="password" class="form-control rounded-end-3" placeholder="Min. 4 characters" required>
                    </div>
                </div>

                <button type="submit" class="btn btn-register w-100 mb-3">REGISTER NOW</button>
            </form>

            <div class="text-center">
                <p class="mb-0" style="color: rgba(255,255,255,0.7);">Already have an account?
                    <a href="/" class="login-link">Login Here</a>
                </p>
            </div>

        </div>
    </div>

    <div class="footer-credit text-center mt-4 mb-3" style="color: rgba(255,255,255,0.7); font-size: 14px;">
        <p class="mb-1">Powered by <strong>Hasib IT Ltd</strong></p>
        <p class="mb-0">Copyright © 2026 smhasiburrahman. All rights reserved.</p>
    </div>

</div>

<script>
    const form = document.getElementById('regForm');
    const prefix = document.getElementById('phone_prefix');
    const body = document.getElementById('phone_body');
    const fullPhone = document.getElementById('full_phone');

    form.addEventListener('submit', function(e) {
        // 1. Check if length is exactly 8
        if (body.value.length !== 8) {
            e.preventDefault(); // Stop submission
            alert('Phone number must be exactly 8 digits after the operator code!');
            body.focus();
            return;
        }

        // 2. Check if prefix is selected
        if (!prefix.value) {
            e.preventDefault();
            alert('Please select an operator code!');
            prefix.focus();
            return;
        }

        // 3. Merge and proceed
        fullPhone.value = prefix.value + body.value;
    });
</script>

</body>
</html>
