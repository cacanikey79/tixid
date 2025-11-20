<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>TIXID</title>
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet" />
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css?family=Roboto:300,400,500,700&display=swap" rel="stylesheet" />
    <!-- MDB -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/9.1.0/mdb.min.css" rel="stylesheet" />
    <!-- CDN JQUEry -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="https://cdn.datatables.net/2.3.4/css/dataTables.dataTables.min.css">
</head>

<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg bg-body-tertiary">
        <!-- Container wrapper -->
        <div class="container">
            <!-- Navbar brand -->
            <a class="navbar-brand me-2" href="https://mdbgo.com/">
                <img src="data:image/jpeg;base64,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"
                    height="16" alt="MDB Logo" loading="lazy" style="margin-top: -1px;" />
            </a>

            <!-- Toggle button -->
            <button data-mdb-collapse-init class="navbar-toggler" type="button" data-mdb-target="#navbarButtonsExample"
                aria-controls="navbarButtonsExample" aria-expanded="false" aria-label="Toggle navigation">
                <i class="fas fa-bars"></i>
            </button>

            <!-- Collapsible wrapper -->
            <div class="collapse navbar-collapse" id="navbarButtonsExample">
                <!-- Left links -->
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    @if (Auth::check() && Auth::user()->role == 'admin')
                        <li class="nav-item">
                            <a class="nav-link" href="#">Dashboard</a>
                        </li>
                        <li class="nav-item dropdown">
                            <a data-mdb-dropdown-init class="nav-link dropdown-toggle" href="#"
                                id="navbarDropdownMenuLink" role="button" aria-expanded="false">
                                Data master
                            </a>
                            <ul class="dropdown-menu" aria-labelledby="navbarDropdownMenuLink">
                                <li>
                                    <a class="dropdown-item" href="{{ route('admin.cinemas.index') }}">Data Bioskop</a>
                                </li>
                                <li>
                                    <a class="dropdown-item" href="{{route('admin.movies.index')}}">Data Film</a>
                                </li>
                                <li>
                                    <a class="dropdown-item" href="{{ route('admin.pengguna.index') }}">Data Petugas</a>
                                </li>
                            </ul>
                        </li>
                        @elseif (Auth::check()&& Auth::user()->role=='staff')
                        <li class="nav-item">
                            <a class="nav-link" href="{{route('staff.schedules.index')}}">Jadwal Tiket</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{route('staff.promo.index')}}">Promo</a>
                        </li>
                    @else
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('home') }}">Beranda</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('cinemas.list') }}">Bioskop</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('tickets.index') }}">Tiket</a>
                        </li>
                    @endif
                </ul>
                <!-- Left links -->

                <div class="d-flex align-items-center">
                    @if (Auth::check())
                        <a href="{{ route('logout') }}" class="btn btn-danger">Logout</a>
                    @else
                        <a href="{{ route('login') }}" data-mdb-ripple-init type="button"
                            class="btn btn-link px-3 me-2">
                            Login
                        </a>
                        <a href="{{ route('sign_up') }}" data-mdb-ripple-init type="button"
                            class="btn btn-primary me-3">
                            Sign up
                        </a>
                    @endif

                </div>
            </div>
            <!-- Collapsible wrapper -->
        </div>
        <!-- Container wrapper -->
    </nav>

@if (Session::get('accessDenied'))
<div class="alert alert-danger alert-top-right">{{ Session::get('accessDenied') }}</div>
@endif
    @yield('content')
    <script src="https://cdn.datatables.net/2.3.4/js/dataTables.min.js"></script>
    <!-- Navbar -->
    <!-- boostrap -->
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.min.js" integrity="sha384-G/EV+4j2dNv+tEPo3++6LCgdCROaejBqfUeNjuKAiuXbjrxilcCdDz6ZAVfHWe1Y" crossorigin="anonymous"></script>
    <!-- MDB -->
    <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/9.1.0/mdb.umd.min.js"></script>
    @stack('script')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</body>

</html>
