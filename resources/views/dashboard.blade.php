<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - DataVault</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        body {
            /* Background Configuration */
            background-image: url('{{ asset('images/landingpage.jpg') }}');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            background-attachment: fixed;
            height: 100vh;
            width: 100vw;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            margin: 0;
            padding: 0;
        }

        /* --- Floating Animation --- */
        @keyframes floatCard {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-8px); }
        }

        /* --- Main Dashboard Card --- */
        .dashboard-card {
            width: 100%;
            max-width: 450px;
            height: 85vh;
            max-height: 800px;
            position: relative;

            /* Crystal Clear Glass Effect */
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: none;
            -webkit-backdrop-filter: none;

            border: 1px solid rgba(255, 255, 255, 0.15);
            border-radius: 25px;
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.2);
            color: white;

            display: flex;
            flex-direction: column;
            animation: floatCard 7s ease-in-out infinite;
        }

        /* --- Mini Logout Button (Adjusted Position) --- */
        .mini-logout-btn {
            position: absolute;
            right: 20px;
            top: 38px; /* Adjusted to align perfectly with DataVault title */
            display: flex;
            flex-direction: column;
            align-items: center;
            text-decoration: none;
            z-index: 100;
            transition: transform 0.3s;
        }
        .mini-logout-btn:hover { transform: scale(1.1); }
        .logout-label {
            font-size: 0.55rem;
            color: rgba(255,255,255,0.9);
            font-weight: 700;
            margin-bottom: 2px;
            text-shadow: 0 1px 2px rgba(0,0,0,0.5);
        }
        .logout-icon-circle {
            width: 30px;
            height: 30px;
            background: linear-gradient(135deg, #2b5876 0%, #4e4376 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 10px rgba(0,0,0,0.3);
            border: 1px solid rgba(255,255,255,0.4);
        }
        .logout-icon-circle i { color: white; font-size: 0.8rem; margin-left: 2px; }

        /* --- Fixed Header --- */
        .card-header-custom {
            text-align: center;
            padding: 30px 20px 10px;
            flex-shrink: 0;
            position: relative; /* Ensure stacking context */
        }
        .brand-title {
            letter-spacing: 2px;
            text-shadow: 0 2px 8px rgba(0,0,0,0.6);
            margin-bottom: 5px;
            margin-top: 5px; /* Added margin to align vertically with logout btn */
        }

        .section-badge {
            background: rgba(0, 0, 0, 0.3);
            padding: 4px 12px;
            border-radius: 50px;
            font-size: 0.75rem;
            font-weight: 500;
            letter-spacing: 0.5px;
            display: inline-block;
            margin-bottom: 15px;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        .user-avatar {
            width: 80px;
            height: 80px;
            background: rgba(0, 0, 0, 0.4);
            color: white;
            border-radius: 50%;
            margin: 0 auto 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 5px 15px rgba(0,0,0,0.3);
            font-size: 35px;
            border: 2px solid rgba(255,255,255,0.2);
        }
        .user-name { font-weight: 700; font-size: 1.5rem; margin-bottom: 0; text-shadow: 0 2px 8px rgba(0,0,0,0.6); }

        /* --- Scrollable Content --- */
        .scrollable-content {
            flex-grow: 1;
            overflow-y: auto;
            padding: 10px 0;
            margin-right: 5px;
        }
        .scrollable-content::-webkit-scrollbar { width: 4px; }
        .scrollable-content::-webkit-scrollbar-thumb { background: rgba(255,255,255,0.6); border-radius: 10px; }

        /* Table Styles */
        .info-table { width: 100%; margin-top: 5px; }
        .info-table tr { border-bottom: 1px solid rgba(255, 255, 255, 0.1); }
        .info-table tr:hover { background: rgba(255, 255, 255, 0.05); }
        .info-table th { padding: 12px 25px; font-weight: 600; text-transform: uppercase; font-size: 0.75rem; color: rgba(255, 255, 255, 0.9); letter-spacing: 1px; text-shadow: 0 1px 3px rgba(0,0,0,0.5); }
        .info-table td { padding: 12px 25px; text-align: right; font-weight: 600; font-size: 0.9rem; text-shadow: 0 1px 3px rgba(0,0,0,0.5); }

        /* Stats Box */
        .stats-box {
            background: rgba(0, 0, 0, 0.3);
            margin: 15px 25px 5px;
            padding: 15px;
            border-radius: 12px;
            text-align: center;
            border: 1px solid rgba(255,255,255,0.1);
        }

        /* Updated Style for "Total Registered Users" title */
        .stats-title {
            text-transform: uppercase;
            color: rgba(255,255,255,0.9); /* Matches list text color */
            letter-spacing: 1px;
            font-size: 0.8rem;
            text-shadow: 0 1px 2px rgba(0,0,0,0.5);
        }

        /* List Styling */
        .user-list-container { margin: 0 25px 20px; }
        .list-toggle-btn { font-size: 0.8rem; color: rgba(255,255,255,0.9); text-decoration: none; cursor: pointer; transition: 0.3s; text-shadow: 0 1px 2px rgba(0,0,0,0.5); }
        .list-toggle-btn:hover { color: white; }
        .custom-list {
            background: rgba(0,0,0,0.4);
            border-radius: 10px;
            margin-top: 10px;
        }
        .list-item-glass { background: transparent !important; color: white !important; border-bottom: 1px solid rgba(255,255,255,0.1) !important; font-size: 0.85rem; padding: 8px 15px; }

        /* Footer */
        .card-footer-custom {
            text-align: center;
            padding: 15px;
            flex-shrink: 0;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
        }
        /* Updated Footer Text Style */
        .footer-text {
            color: rgba(255,255,255,0.9); /* Matches list text color */
            text-shadow: 0 1px 2px rgba(0,0,0,0.5);
            font-size: 0.8rem;
        }

        /* Success Toast */
        #success-alert {
            position: fixed; top: 30px; right: 30px; background: rgba(255, 255, 255, 0.95); color: #333; padding: 15px 25px; border-radius: 8px; border-left: 5px solid #28a745; box-shadow: 0 10px 30px rgba(0,0,0,0.2); display: flex; align-items: center; z-index: 9999; transform: translateX(120%); transition: transform 0.5s ease;
        }
        #success-alert.show { transform: translateX(0); }

    </style>
</head>
<body>

@if(Session::has('success'))
    <div id="success-alert">
        <i class="fas fa-check-circle fa-lg text-success me-3"></i>
        <div>
            <h6 class="mb-0 fw-bold">Success!</h6>
            <small>{{ session('success') }}</small>
        </div>
    </div>
@endif

<div class="dashboard-card">

    <a href="/logout" class="mini-logout-btn">
        <span class="logout-label">LOGOUT</span>
        <div class="logout-icon-circle">
            <i class="fas fa-sign-out-alt"></i>
        </div>
    </a>

    <div class="card-header-custom">
        <h3 class="fw-bold brand-title">DataVault</h3>
        <div class="section-badge">Personal Information</div>

        <div class="user-avatar">
            <i class="fas fa-user-tie"></i>
        </div>
        <h2 class="user-name">{{ auth()->user()->name }}</h2>
        <p class="mb-0 text-white-50 small">{{ auth()->user()->email }}</p>
    </div>

    <div class="scrollable-content">
        <table class="info-table">
            <tr>
                <th>DataVault ID</th>
                <td>#{{ str_pad(auth()->user()->id, 4, '0', STR_PAD_LEFT) }}</td>
            </tr>
            <tr>
                <th>Phone</th>
                <td>{{ auth()->user()->phone }}</td>
            </tr>
            <tr>
                <th>Gender</th>
                <td>{{ auth()->user()->gender }}</td>
            </tr>
            <tr>
                <th>Joined</th>
                <td>{{ auth()->user()->created_at->format('d M, Y') }}</td>
            </tr>
        </table>

        <div class="stats-box">
            <div class="stats-title">Total Registered Users</div>
            <h3 class="mb-0 fw-bold mt-1 text-white text-shadow">{{ $totalUsers }}</h3>

            <div class="mt-2 border-top border-white-50 pt-2">
                <a class="list-toggle-btn" data-bs-toggle="collapse" href="#userListCollapse" role="button" aria-expanded="false" aria-controls="userListCollapse">
                    <i class="fas fa-users me-1"></i> List of all registered users <i class="fas fa-chevron-down ms-1"></i>
                </a>
            </div>
        </div>

        <div class="user-list-container collapse" id="userListCollapse">
            <div class="custom-list">
                <ul class="list-group list-group-flush">
                    @if(isset($users))
                        @foreach($users as $user)
                            <li class="list-group-item list-item-glass d-flex align-items-center">
                                <i class="fas fa-user-circle me-2 opacity-50"></i> {{ $user->name }}
                            </li>
                        @endforeach
                    @else
                        <li class="list-group-item list-item-glass text-center">User list not available</li>
                    @endif
                </ul>
            </div>
        </div>
    </div>

    <div class="card-footer-custom">
        <span class="footer-text">Powered by <strong class="text-white fw-bold">Hasib IT Ltd</strong></span>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Toast Logic
    document.addEventListener("DOMContentLoaded", function() {
        var alertBox = document.getElementById('success-alert');
        if(alertBox) {
            setTimeout(() => alertBox.classList.add('show'), 300);
            setTimeout(() => {
                alertBox.classList.remove('show');
                setTimeout(() => alertBox.remove(), 500);
            }, 5000);
        }
    });
</script>

</body>
</html>
