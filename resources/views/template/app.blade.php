<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Athletica</title>
    {{-- Jquery (prioritas) --}}
    <script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>

<body>
    <header class="navigation fixed-top bg-dark">
        <div class="container">
            <nav class="navbar navbar-expand-lg navbar-light">
                <a class="navbar-brand fw-bold text-light" href="{{ route('home') }}">
                    Athletica
                </a>

                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                    aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav ms-auto">
                        @if (Auth::check() && Auth::user()->role == 'admin')
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('admin.dashboard') }}">Dashboard</a>
                            </li>
                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle" href="#" id="navbarDropdownMenuLink"
                                    role="button" data-mdb-toggle="dropdown" aria-expanded="false">
                                    Data Master
                                </a>
                                <ul class="dropdown-menu" aria-labelledby="navbarDropdownMenuLink">
                                    <li>
                                        <a class="dropdown-item" href="{{ route('admin.trainers.index') }}">Trainers</a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item" href="{{ route('admin.memberships.index')}}">Memberships</a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item" href="{{ route('admin.classes.index') }}">Classes</a>
                                    </li>
                                </ul>
                            </li>
                        @elseif (Auth::check() && Auth::user()->role == 'trainer')
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('trainer.dashboard') }}">Dashboard</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('trainer.schedules.index') }}">Schedule</a>
                            </li>
                        @else
                            <li class="nav-item"><a class="nav-link active" href="{{ route('home') }}">Home</a></li>
                            <li class="nav-item"><a class="nav-link" href="{{ route('home.schedules.active') }}">Classes</a></li>
                            {{-- <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle" href="#" id="classesDropdown" role="button"
                                    data-bs-toggle="dropdown" aria-expanded="false">Classes</a>
                                <ul class="dropdown-menu" aria-labelledby="classesDropdown">
                                    <li><a class="dropdown-item" href="#">Classes</a></li>
                                    <li><a class="dropdown-item" href="#">Trainers</a></li>
                                    <li><a class="dropdown-item" href="#">Membership</a></li>
                                </ul>
                            </li> --}}
                            <li class="nav-item"><a class="nav-link" href="{{ route('contact') }}">Contact</a></li>
                        @endif
                        <li class="nav-item">
                            @if (Auth::check())
                                <a class="nav-link text-danger" href="{{ route('logout') }}">Logout</a>
                            @else
                                <a class="nav-link" href="{{ route('login') }}">Login</a>
                            @endif
                        </li>
                    </ul>
                </div>
            </nav>

        </div>
    </header>

    <main style="margin-top: 80px;">
        @yield('content')
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    {{-- datatables --}}
    <script src="https://cdn.datatables.net/2.3.4/js/dataTables.min.js"></script>
    @stack('script')
</body>
</html>
