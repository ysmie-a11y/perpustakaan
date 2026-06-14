<!DOCTYPE html>
<html>
<head>
    <title>PustakaKu</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f4f6f9;
        }

        /* Navbar */
        .navbar-custom {
            background: linear-gradient(90deg, #0d6efd, #4e73df);
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }

        .navbar-brand {
            font-weight: bold;
            letter-spacing: 1px;
        }

        .nav-btn {
            border-radius: 8px;
            font-weight: 500;
            transition: 0.3s;
        }

        .nav-btn:hover {
            transform: scale(1.05);
        }

        /* Container */
        .content-wrapper {
            padding-top: 20px;
        }
    </style>
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark navbar-custom sticky-top">
    <div class="container">

        <a class="navbar-brand" href="/">
            📚 PustakaKu
        </a>

        <div class="d-flex align-items-center gap-2">

            <!-- Optional user info -->
            <span class="text-white me-2">
                👤 Admin
            </span>

            <form action="/logout" method="POST">
                @csrf
                <button class="btn btn-danger btn-sm nav-btn">
                    🚪 Logout
                </button>
            </form>

        </div>

    </div>
</nav>

<!-- CONTENT -->
<div class="container content-wrapper">
    @yield('content')
</div>

</body>
</html>