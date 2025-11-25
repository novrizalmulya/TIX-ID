{{-- panggil file template --}}
@extends('templates.app')
{{-- ngisi yield --}}
@section('content')
@if (Session::get('success'))
{{-- Auth::user()->field: mengambil data orang yang ingin login, field dari fillable model --}}
    <div class="alert alert-success">{{Session::get('success')}} <b>Selamat Datang, {{Auth::user()->name}}</b> </div>
@endif

@if (Session::get('logout'))
{{-- Auth::user()->field: mengambil data orang yang ingin login, field dari fillable model --}}
    <div class="alert alert-warning">{{Session::get('logout')}} </div>
@endif


    <div class="dropdown">
        <button class="btn btn-light dropdown-toggle d-flex align-items-center w-100" type="button" data-bs-toggle="dropdown"
            aria-expanded="false">
            <i class="fas fa-location-dot me-2"></i>Bogor
        </button>
        <ul class="dropdown-menu w-100">
            <li><a class="dropdown-item" href="#">Bogor</a></li>
            <li><a class="dropdown-item" href="#">Jakarta</a></li>
            <li><a class="dropdown-item" href="#">Bandung</a></li>
        </ul>

    </div>

    {{-- BANNER --}}
    <div id="carouselExampleInterval" class="carousel slide" data-mdb-ride="carousel" data-mdb-carousel-init>
        <div class="carousel-inner">
            <div class="carousel-item active" data-mdb-interval="10000">
                <img src="https://asset.tix.id/microsite_v2/bb361820-3302-470a-b183-1b52b9ff11ec.webp" class="d-block w-100"
                    alt="Wild Landscape" />
            </div>
            <div class="carousel-item" data-mdb-interval="2000">
                <img src="https://asset.tix.id/microsite_v2/eecadfbb-5a01-4b2f-bf0b-2bda3883f593.webp" class="d-block w-100"
                    alt="Camera" />
            </div>
            <div class="carousel-item">
                <img src="https://asset.tix.id/microsite_v2/5e2383b7-04be-4e11-99fd-02c45d7946c7.webp" class="d-block w-100"
                    alt="Exotic Fruits" />
            </div>
        </div>
        <button class="carousel-control-prev" data-mdb-target="#carouselExampleInterval" type="button"
            data-mdb-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
        </button>
        <button class="carousel-control-next" data-mdb-target="#carouselExampleInterval" type="button"
            data-mdb-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
        </button>
    </div>

    <div class="container my-3">
        <div class="d-flex justify-content-between align-items-center w-100">
            <div class="mt-3">
                <h5>
                    <i class="fa-solid fa-clapperboard"></i> Sedang Tayang
            </div>
            <div>
                <a href="{{route('home.movies.active')}}" class="btn btn-warning rounded-pill"> Semua </a>
            </div>
        </div>
        <div class="d-flex my-3 gap-2">
            <a href="{{route('home.movies.active')}}" class="btn btn-outline-primary rounded-pill" style="padding: 5px 10px !important"><small>Semua
                    Film</small></a>
            <a href="" class="btn btn-outline-primary rounded-pill"
                style="padding: 5px 10px !important"><small>XXI</small></a>
            <a href="" class="btn btn-outline-primary rounded-pill"
                style="padding: 5px 10px !important"><small>CGV</small></a>
            <a href="" class="btn btn-outline-primary rounded-pill"
                style="padding: 5px 10px !important"><small>Cinepolis</small></a>
        </div>


        {{-- DAFTAR FILM --}}
        <div class="d-flex justify-content-center gap-4 my-3">
            @foreach ($movies as $movie)
            <div class="card" style="width: 13rem;">
                <img src="{{ asset('storage/'. $movie->poster) }}"
                    class="card-img-top" alt="{{$movie->title}}" style="height: 300px; object-fit:cover;" />
                <div class="card-body" style="padding: 0 !important">
                    <p class="card-text text-center bg-primary py-2"><a href="{{ route('schedule.detail', $movie->id) }}" class="text-warning"><b>Beli
                                TIket</b></a></p>
                </div>
            </div>
            @endforeach
        </div>
    </div>


        <footer class="bg-body-tertiery text-center text-lg-start mt-5">
            <div class="text-center p-3" style="background-color: rgba(0, 0, 0, 0.05);">
                © 2025 Copyright:
                <a class="text-body" href="">TIX ID</a>
            </div>
        </footer>
        @endsection
