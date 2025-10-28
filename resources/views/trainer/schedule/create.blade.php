<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Athletica | Create Schedule</title>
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
        <h3>Create Schedule</h3>
        <form method="POST" action="{{ route('trainer.schedules.store') }}">
            @csrf
            <div class="mb-3">
                <label for="class_id">Class :</label>
                <select name="class_id" id="class_id" class="form-select @error('class_id') is-invalid @enderror">
                    <option disabled hidden selected>Class Select</option>
                    @foreach ($classes as $class)
                        <option value="{{ $class['id'] }}">{{ $class['class_name'] }}</option>
                    @endforeach
                </select>
                @error('class_id')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>
            <div class="mb-3">
                <label for="class_id">Date :</label>
                <input type="date" name="date" id="date" class="form-control @error('date') is-invalid @enderror"
                    placeholder="Date">
                @error('date')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>
            <div class="mb-3">
                <label for="class_id">Start time :</label>
                <input type="time" class="form-control @error('start_time') is-invalid @enderror"
                    placeholder="start_time" name="start_time" id="start_time">
                @error('start_time')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>
            <div class="mb-3">
                <label for="class_id">End time :</label>
                <input type="time" class="form-control @error('end_time') is-invalid @enderror"
                    placeholder="end_time" name="end_time" id="end_time">
                @error('end_time')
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
