<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="shortcut icon" href="https://play-lh.googleusercontent.com/FcRZx_UEXN2uc7uKM5EKGn7Jmb65c8VVELlmligxdfUcjKKIpzFX0SHXFePllD2g4ik" type="image/x-icon">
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
        max-width: 500px;
        padding: 30px;
        background: #fff;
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

    <div class="card">
        <img src="{{ asset('assets/Logo_FARCompany.png') }}" alt="Logo" class="logo">
        <h4>Daftar Akun FAR Company</h4>

        @if (Session::get('error'))
            <div class="alert alert-danger">{{ Session::get('error') }}</div>
        @endif

        <form class="w-100 d-block mx-auto my-3" method="POST" action="{{route('signup.register')}}">
            @csrf
            <div class="row mb-4">
                <div class="col">
                    <div data-mdb-input-init class="form-outline">
                        <input type="text" id="form3Example1" class="form-control @error('first_name') is-invalid @enderror" name="first_name" value="{{old ('first_name')}}"/>
                        <label class="form-label" for="form3Example1">First name</label>
                    </div>
                    @error('first_name')
                    <small class="text-danger">{{$message}}</small>
                    @enderror
                </div>
                <div class="col">
                    <div data-mdb-input-init class="form-outline">
                        <input type="text" id="form3Example2" class="form-control @error('last_name') is-invalid @enderror" name="last_name" value="{{old ('last_name')}}"/>
                        <label class="form-label" for="form3Example2">Last name</label>
                    </div>
                    @error('last_name')
                    <small class="text-danger">{{$message}}</small>
                    @enderror
                </div>
            </div>
            @error('email')
                <small class="text-danger">{{$message}}</small>
            @enderror
            <div data-mdb-input-init class="form-outline mb-4">
                <input type="email" id="form3Example3" class="form-control @error('email') is-invalid @enderror" name="email" value="{{old ('email')}}"/>
                <label class="form-label" for="form3Example3">Email address</label>
            </div>

            @error('password')
                <small class="text-danger">{{$message}}</small>
            @enderror
            <div data-mdb-input-init class="form-outline mb-4">
                <input type="password" id="form3Example4" class="form-control @error('password') is-invalid @enderror" name="password" value="{{old ('password')}}"/>
                <label class="form-label" for="form3Example4">Password</label>
            </div>

            <button data-mdb-input-init type="submit" class="btn btn-primary btn-block w-100 py-2">
                Sign up
            </button>
            <div class="text-center mt-3">
                <a href="{{ route('home') }}"><i class="fas fa-arrow-left me-1"></i> Kembali</a>
            </div>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
