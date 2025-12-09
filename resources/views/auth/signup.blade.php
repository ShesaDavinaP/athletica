<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Athletica | Login</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #EFEFEF;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .card {
            background: #343A40;
            border-radius: 12px;
            padding: 40px 30px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 700px;
        }

        .card h3 {
            font-weight: 600;
            margin-bottom: 25px;
            text-align: center;
        }

        .btn-main {
            background: #EFEFEF;
            color: #343A40;
            width: 100%;
            padding: 10px;
            border-radius: 8px;
            font-weight: 500;
            transition: all 0.3s;
        }

        .btn-main:hover {
            background: #606b76;
        }
    </style>
</head>

<body>
    <div class="card">
        <h3 class="text-light">Sign Up to Athletica</h3>
        <form method="POST" action="{{ route('signup.register') }}">
            @csrf
            <div class="row mb-4">
                <div class="col">
                    <div data-mdb-input-init class="form-outline">
                        <input type="text" id="form3Example1" class="form-control @error('first_name') is-invalid @enderror" placeholder="First name"
                            name="first_name" />
                        @error('first_name')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                </div>
                <div class="col">
                    <div data-mdb-input-init class="form-outline">
                        <input type="text" id="form3Example2" class="form-control @error('last_name') is-invalid @enderror" placeholder="Last name"
                            name="last_name" />
                        @error('last_name')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                </div>
            </div>
            <div class="mb-3">
                <input type="email" class="form-control @error('email') is-invalid @enderror" placeholder="Email address" name="email">
                @error('email')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>
            <div class="mb-3">
                <input type="password" class="form-control @error('password') is-invalid @enderror" placeholder="Password" name="password">
                @error('password')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>
            <button type="submit" class="btn btn-main">Sign Up</button>
        </form>
        <div class="mt-3 text-center text-light">
            <small>Already have an account? <a href="{{ route('login') }}">Login</a></small><br>
            <small>Back to <a href="{{ route('home') }}">Home</a></small>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
