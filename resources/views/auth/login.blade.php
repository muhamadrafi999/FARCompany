<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="shortcut icon" href="{{ asset('assets/Logo_FARCompany.png') }}" type="image/x-icon">
    <title>FAR Company</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
    body {
        background: linear-gradient(90deg, #1565c0, #1e88e5);
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        font-family: 'Poppins', sans-serif;
    }

    .card {
        border: none;
        border-radius: 15px;
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.15);
        width: 100%;
        max-width: 420px;
        padding: 30px;
    }

    .card h4 {
        color: #1565c0;
        font-weight: 600;
        text-align: center;
        margin-bottom: 25px;
    }

    .btn-primary {
        background: linear-gradient(45deg, #2196f3, #42a5f5);
        border: none;
        transition: all 0.3s ease;
    }

    .btn-primary:hover {
        background: linear-gradient(45deg, #1976d2, #2196f3);
        transform: scale(1.03);
    }

    .alert {
        border-radius: 10px;
        font-size: 0.9rem;
    }

    a {
        text-decoration: none;
        color: #1565c0;
        transition: 0.3s;
    }

    a:hover {
        text-decoration: underline;
    }

    .logo {
        display: block;
        margin: 0 auto 10px;
        width: 70px;
    }
    </style>
</head>
<body>
    <div class="card bg-white">
        <img src="{{ asset('assets/Logo_FARCompany.png') }}" alt="Logo" class="logo">
        <h4>Login ke FAR Company</h4>

        @if (Session::get('success'))
            <div class="alert alert-success">{{ Session::get('success') }}</div>
        @endif
        @if (Session::get('error'))
            <div class="alert alert-danger">{{ Session::get('error') }}</div>
        @endif

        <form method="POST" action="{{ route('login.auth') }}">
            @csrf
            @error('email')
                <small class="text-danger">{{ $message }}</small>
            @enderror
            <div class="form-outline mb-4">
                <input type="email" id="form1Example1" class="form-control @error('email') is-invalid @enderror" name="email" />
                <label class="form-label" for="form1Example1">Email</label>
            </div>
            @error('password')
                <small class="text-danger">{{ $message }}</small>
            @enderror
            <div class="form-outline mb-4">
                <input type="password" id="form1Example2" class="form-control @error('password') is-invalid @enderror" name="password"/>
                <label class="form-label" for="form1Example2">Password</label>
            </div>
            <button type="submit" class="btn btn-primary w-100 py-2">Login</button>
            <div class="text-center mt-3">
                <a href="{{ route('home') }}"><i class="fas fa-arrow-left me-1"></i> Kembali ke Beranda</a>
            </div>
        </form>
    </div>
   <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
