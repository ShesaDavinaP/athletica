<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Athletica | Edit Trainer Data</title>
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

        .create-card {
            background: #343A40;
            border-radius: 12px;
            padding: 40px 30px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 700px;
        }

        .create-card h3 {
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
    <div class="create-card">
        @if (Session::get('success'))
            <div class="alert alert-success">{{ Session::get('success') }}</div>
        @endif
        @if (Session::get('error'))
            <div class="alert alert-danger">{{ Session::get('error') }}</div>
        @endif
        <h3 class="text-light">Edit Trainer Data</h3>
        <form method="POST" action="{{ route('admin.trainers.update', $trainer['id']) }}">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name"
                    placeholder="Full Name" value="{{ $trainer['name'] }}">
                @error('name')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>
            <div class="mb-3">
                <input type="email" class="form-control @error('email') is-invalid @enderror" id="email"
                    placeholder="Email Address" name="email" value="{{ $trainer['email'] }}">
                @error('email')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>
            <div class="mb-3">
                <input type="password" class="form-control @error('password') is-invalid @enderror" id="password"
                    placeholder="Password" name="password">
                @error('password')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>
            <button type="submit" class="btn btn-main">Edit</button>
        </form>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
