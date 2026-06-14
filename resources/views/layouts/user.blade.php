<!DOCTYPE html>
<html>
<head>
    <title>PustakaKu - User</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f4f6f9;
        }

        /* TOPBAR */
        .topbar {
            background: linear-gradient(90deg, #0d6efd, #4e73df);
            color: white;
            padding: 12px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }

        .user-badge {
            background: rgba(255,255,255,0.2);
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 13px;
        }

        /* CONTENT */
        .content {
            padding: 20px;
        }

        /* CARD */
        .card-box {
            border: none;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
            transition: 0.3s;
        }

        .card-box:hover {
            transform: translateY(-5px);
        }

        .btn-custom {
            border-radius: 8px;
        }



   

    .dashboard-title {
        font-weight: bold;
        margin-bottom: 20px;
    }

    .welcome-card {
        border: none;
        border-radius: 15px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.08);
        margin-bottom: 20px;
    }

    .card-dashboard {
        border: none;
        border-radius: 15px;
        box-shadow: 0 8px 20px rgba(0,0,0,0.08);
        transition: 0.3s;
        height: 100%;
    }

    .card-dashboard:hover {
        transform: translateY(-5px);
        box-shadow: 0 12px 25px rgba(0,0,0,0.15);
    }

    .card-body {
        text-align: center;
        padding: 30px 20px;
    }

    .icon {
        font-size: 45px;
        margin-bottom: 10px;
    }

    .btn-dashboard {
        margin-top: 10px;
        border-radius: 8px;
        font-weight: bold;
    }

    </style>
</head>

<body>

<!-- TOPBAR -->
<div class="topbar">

    <div>
        📚 PustakaKu - User Dashboard
    </div>

    <div class="d-flex align-items-center gap-2">

        <span class="user-badge">
            👤 {{ session('name') }} ({{ session('role') }})
        </span>

        <form action="/logout" method="POST">
            @csrf
            <button class="btn btn-danger btn-sm">
                Logout
            </button>
        </form>

    </div>

</div>

<!-- CONTENT -->
<div class="content">

    @yield('content')

</div>

</body>
</html>