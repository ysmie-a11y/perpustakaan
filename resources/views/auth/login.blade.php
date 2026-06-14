
<!DOCTYPE html><html>
<head>
    <title>Login Perpustakaan</title>
    <meta name="viewport" content="width=device-width, initial-scale=1"><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
    body {
        background: linear-gradient(135deg, #667eea, #764ba2);
        height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .card {
        border: none;
        border-radius: 15px;
    }

    .card-header {
        background: transparent;
        border-bottom: none;
    }

    .card-header h4 {
        font-weight: bold;
        color: #333;
    }

    .card-body {
        padding: 25px;
    }

    .form-control {
        border-radius: 10px;
        padding: 10px;
    }

    .form-control:focus {
        box-shadow: 0 0 5px #667eea;
        border-color: #667eea;
    }

    .btn-primary {
        background: #667eea;
        border: none;
        border-radius: 10px;
        padding: 10px;
        font-weight: bold;
        transition: 0.3s;
    }

    .btn-primary:hover {
        background: #5563c1;
    }

    .card {
        box-shadow: 0 10px 30px rgba(0,0,0,0.2);
    }
</style>

</head>
<body><div class="container">
    <div class="row justify-content-center">    <div class="col-md-4">

        <div class="card">

            <div class="card-header text-center">
                <h4>📚 Login Perpustakaan</h4>
            </div>

            <div class="card-body">

                @if(session('error'))
                    <div class="alert alert-danger">
                        {{ session('error') }}
                    </div>
                @endif

                @if($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="/login" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label>Email</label>
                        <input
                            type="email"
                            name="email"
                            class="form-control"
                            placeholder="Masukkan email"
                            value="{{ old('email') }}"
                            required>
                    </div>

                    <div class="mb-3">
                        <label>Password</label>
                        <input
                            type="password"
                            name="password"
                            class="form-control"
                            placeholder="Masukkan password"
                            required>
                    </div>

                    <button type="submit" class="btn btn-primary w-100">
                        Login
                    </button>
                </form>

            </div>

        </div>

    </div>

</div>

</div></body>
</html>