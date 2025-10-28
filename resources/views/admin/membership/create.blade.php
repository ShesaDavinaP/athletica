<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Athletica | Create Membership</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #1e1e1e;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .create-card {
            background: #fff;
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
            background: #212529;
            color: #fff;
            width: 100%;
            padding: 10px;
            border-radius: 8px;
            font-weight: 500;
            transition: all 0.3s;
        }

        .btn-main:hover {
            background: #343a40;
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
        <h3>Create Membership</h3>
        <form method="POST" action="{{ route('admin.memberships.store') }}">
            @csrf
            <div class="mb-3">
                <label for="package_name">Package</label>
                <select name="package_name" id="package_name"
                    class="form-control @error('package_name') is-invalid @enderror">
                    <option disabled hidden selected>Package Select</option>
                    <option value="Silver">Silver</option>
                    <option value="Gold">Gold</option>
                </select>
                @error('package_name')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>
            <div class="mb-3">
                <input type="number" class="form-control @error('price') is-invalid @enderror"
                    placeholder="Price (Rp)" name="price" id="price">
                @error('price')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>
            <div class="mb-3">
                <input type="number" class="form-control @error('duration') is-invalid @enderror"
                    placeholder="Duration (Bulan)" name="duration" id="duration">
                @error('duration')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>
            <button type="submit" class="btn btn-main">Create</button>
        </form>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
