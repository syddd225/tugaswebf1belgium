@extends('layouts.app')

@section('title', 'Event Guide')

@section('content')
    <header class="bg-dark text-white text-center py-4">
        <div class="container">
            <h2 class="fw-bold">Race Weekend & Travel Guide</h2>
        </div>
    </header>

    <div class="container my-5">
        <div class="row">
            <div class="col-lg-7 mb-5">
                <h3 class="mb-4">📅 Jadwal Akhir Pekan</h3>
                <p class="text-danger small fw-bold">*Semua jadwal menggunakan Waktu Lokal Sirkuit (CEST).</p>
                <ul class="nav nav-pills mb-3" id="pills-tab">
                    <li class="nav-item"><button class="nav-link active" data-bs-toggle="pill" data-bs-target="#pills-fri">Jumat</button></li>
                    <li class="nav-item"><button class="nav-link" data-bs-toggle="pill" data-bs-target="#pills-sat">Sabtu</button></li>
                    <li class="nav-item"><button class="nav-link" data-bs-toggle="pill" data-bs-target="#pills-sun">Minggu</button></li>
                </ul>
                <div class="tab-content border bg-white p-4 shadow-sm" id="pills-tabContent">
                    <div class="tab-pane fade show active" id="pills-fri"><h5>Latihan Bebas</h5><p>FP1 & FP2</p></div>
                    <div class="tab-pane fade" id="pills-sat"><h5>Kualifikasi</h5><p>FP3 & Qualy</p></div>
                    <div class="tab-pane fade" id="pills-sun"><h5>Race Day</h5><p>Belgian Grand Prix</p></div>
                </div>
            </div>
        </div>
    </div>
@endsection