@extends('templates.app')

@section('content')

@if (Session::get('success'))
<div class="alert alert-success w-100">
    {{ Session::get('success') }} <b>Selamat Datang, {{ Auth::user()->name }}</b>
</div>
@endif

@if (Session::get('logout'))
<div class="alert alert-warning w-100">
    {{ Session::get('logout') }}
</div>
@endif

{{-- Dropdown Location --}}
<div class="dropdown mb-2">
    <button class="btn btn-light dropdown-toggle w-100 d-flex align-items-center" type="button" id="dropdownMenuButton"
        data-mdb-dropdown-init data-mdb-ripple-init aria-expanded="false">
        <i class="fa-solid fa-location-dot me-2"></i>
        Bogor
    </button>
    <ul class="dropdown-menu w-100" aria-labelledby="dropdownMenuButton">
        <li><a class="dropdown-item" href="#">Action</a></li>
        <li><a class="dropdown-item" href="#">Another action</a></li>
        <li><a class="dropdown-item" href="#">Something else here</a></li>
    </ul>
</div>

{{-- Carousel --}}
<div id="carouselExampleIndicators" class="carousel slide mb-4" data-mdb-ride="carousel" data-mdb-carousel-init>
    <div class="carousel-indicators">
        <button type="button" data-mdb-target="#carouselExampleIndicators" data-mdb-slide-to="0" class="active"
            aria-current="true" aria-label="Slide 1"></button>
        <button type="button" data-mdb-target="#carouselExampleIndicators" data-mdb-slide-to="1"
            aria-label="Slide 2"></button>
        <button type="button" data-mdb-target="#carouselExampleIndicators" data-mdb-slide-to="2"
            aria-label="Slide 3"></button>
    </div>
    <div class="carousel-inner" style="height: 650px;">
        <div class="carousel-item active">
            <img src="https://cosettepaneque.com/wp-content/uploads/2014/06/Maleficent.jpg" class="d-block w-100 h-100" style="object-fit: cover;" alt="Wild Landscape" />
        </div>
        <div class="carousel-item">
            <img src="https://img-s-msn-com.akamaized.net/tenant/amp/entityid/AA1w3wmy.img?w=768&h=432&m=6" class="d-block w-100 h-100" style="object-fit: cover;" alt="Camera" />
        </div>
        <div class="carousel-item">
            <img src="https://assets.telkomsel.com/public/2024-10/01.%20Header_IndiHome_Juli%202024%20-%20Week%203.jpg" class="d-block w-100 h-100" style="object-fit: cover;" alt="Exotic Fruits" />
        </div>
    </div>
    <button class="carousel-control-prev" type="button" data-mdb-target="#carouselExampleIndicators" data-mdb-slide="prev">
        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Previous</span>
    </button>
    <button class="carousel-control-next" type="button" data-mdb-target="#carouselExampleIndicators" data-mdb-slide="next">
        <span class="carousel-control-next-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Next</span>
    </button>
</div>

{{-- Heading Sedang Tayang --}}
<div class="d-flex justify-content-between container mt-3">
    <div class="d-flex align-items-center gap-2">
        <i class="fa-solid fa-clapperboard"></i>
        <h5 class="mt-2">Sedang Tayang</h5>
    </div>
    <div>
        <a href="{{route('home.movies')}}" class="btn btn-warning rounded-pill">Semua <i class="fa-solid fa-angle-right"></i></a>
    </div>
</div>

{{-- Filter Buttons --}}
<div class="d-flex gap-2 container my-3">
    <button type="button" class="btn btn-outline-primary rounded-pill" data-mdb-ripple-init data-mdb-ripple-color="dark">Semua Film</button>
    <button type="button" class="btn btn-outline-secondary rounded-pill" data-mdb-ripple-init data-mdb-ripple-color="dark">XXI</button>
    <button type="button" class="btn btn-outline-secondary rounded-pill" data-mdb-ripple-init data-mdb-ripple-color="dark">Cinepolis</button>
    <button type="button" class="btn btn-outline-secondary rounded-pill" data-mdb-ripple-init data-mdb-ripple-color="dark">Imax</button>
</div>

{{-- Movie Cards --}}
<div class=" mt-3 d-flex justify-content-center container d-flex flex-wrap gap-3">
    @foreach ($movies as $movie)
    <div class="card" style="width: 15rem;">
        <img src="{{ asset('storage/' . $movie->poster) }}" class="card-img-top" alt="{{ $movie->title }}" style="height: 300px; object-fit: cover;">
        <div class="card-body text-center p-2">
            <h5 class="fw-bold mb-3">{{ $movie->title }}</h5>
            <a href="{{ route('schedules.detail',$movie['id']) }}" class="btn btn-primary w-100 fw-bold text-warning">Beli tiket</a>
        </div>
    </div>
    @endforeach
</div>

{{-- Footer --}}
<footer class="bg-body-tertiary text-center text-lg-start">
    <div class="text-center p-3" style="background-color: rgba(0, 0, 0, 0.05);">
        © 2027 Tixid:
        <a class="text-body" href="https://mdbootstrap.com/">MDBootstrap.com</a>
    </div>
</footer>

@endsection
