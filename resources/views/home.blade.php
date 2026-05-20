@extends('layouts.app')

@section('title', 'Beranda')

@section('content')
    <!-- HERO SECTION -->
    <header class="bg-dark text-white text-center py-5">
        <div class="container py-5">
            <h1 class="display-3 fw-bold">Belgian Grand Prix 2026</h1>
            <p class="lead mb-4">Rasakan Sensasi Adrenalin di Circuit Legendaris Spa-Francorchamps. Amankan Tempatmu di Eau Rouge Sekarang!</p>
            <a href="{{ route('tickets') }}" class="btn btn-warning btn-lg fw-bold">Beli Tiket Sekarang</a>
        </div>
    </header>

    <!-- INTRO SECTION -->
    <section class="container my-5 text-center">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <h2 class="fw-bold mb-3">Mengapa Spa-Francorchamps?</h2>
                <p class="text-muted lead">
                    Spa-Francorchamps adalah sirkuit terpanjang di kalender F1 dengan beberapa macam tikungan ikonik dan cuaca yang selalu membawa kejutan di setiap putarannya.
                </p>
            </div>
        </div>
    </section>

    <!-- FITUR UNGGULAN -->
    <section class="container mb-5">
        <div class="row g-4 text-center">
            <div class="col-md-4">
                <div class="p-4 border rounded shadow-sm bg-white h-100 border-top border-danger border-4">
                    <h4 class="fw-bold mt-2">🏎️ Trek Legendaris</h4>
                    <p class="text-muted">Saksikan langsung mobil F1 melibas tikungan menanjak Eau Rouge pada kecepatan 300 km/jam.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="p-4 border rounded shadow-sm bg-white h-100 border-top border-warning border-4">
                    <h4 class="fw-bold mt-2">🌧️ Cuaca Ekstrem</h4>
                    <p class="text-muted">Cuaca microclimate hutan Ardennes membuat balapan selalu tak tertebak. Siap-siap untuk kejutan!</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="p-4 border rounded shadow-sm bg-white h-100 border-top border-dark border-4">
                    <h4 class="fw-bold mt-2">🍟 Atmosfer Fanzone</h4>
                    <p class="text-muted">Nikmati kuliner khas Belgia dan pesta bersama puluhan ribu penggemar balap dari seluruh Eropa.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- SECTION BARU: PINTASAN KE HALAMAN LAIN -->
    <section class="container mb-5">
        <hr class="my-5"> <!-- Garis pembatas yang rapi -->
        <h3 class="fw-bold text-center mb-4">Jelajahi Lebih Lanjut</h3>
        
        <div class="row g-4 align-items-stretch">
            
            <!-- Teaser Circuit Guide -->
            <div class="col-md-6">
                <div class="p-5 text-white bg-dark rounded-3 h-100 d-flex flex-column justify-content-center shadow">
                    <h2 class="fw-bold">🏁 Circuit Guide</h2>
                    <p>Pelajari statistik lintasan sepanjang 7 km ini. Temukan rahasia di balik tikungan maut Eau Rouge hingga zona pengereman berat di Bus Stop Chicane.</p>
                    <div class="mt-auto">
                        <a href="{{ route('circuit') }}" class="btn btn-outline-light fw-bold">Lihat Peta & Info Sirkuit</a>
                    </div>
                </div>
            </div>

            <!-- Teaser Event Guide -->
            <div class="col-md-6">
                <div class="p-5 text-white bg-danger rounded-3 h-100 d-flex flex-column justify-content-center shadow">
                    <h2 class="fw-bold">📅 Event Guide</h2>
                    <p>Jangan lewatkan satu momen pun! Cek jadwal lengkap sesi Latihan Bebas, Kualifikasi, Balapan, serta panduan lengkap transportasi dan area kemping.</p>
                    <div class="mt-auto">
                        <a href="{{ route('guide') }}" class="btn btn-outline-light fw-bold">Lihat Jadwal & Panduan</a>
                    </div>
                </div>
            </div>

        </div>
    </section>
@endsection