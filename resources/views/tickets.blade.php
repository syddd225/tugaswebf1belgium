@extends('layouts.app')

@section('title', 'Paket Tiket')

@push('styles')
<style>
    /* Warna Bronze */
    .border-bronze { border-color: #cd7f32 !important; }
    .bg-bronze { background-color: #cd7f32 !important; color: white; }
    .btn-bronze { background-color: #cd7f32; color: white; }
    .btn-bronze:hover { background-color: #a66627; color: white; }

    /* Warna Gold */
    .border-gold { border-color: #ffd700 !important; }
    .bg-gold { background-color: #ffd700 !important; color: black; }
    .btn-gold { background-color: #ffd700; color: black; }
    .btn-gold:hover { background-color: #d4af37; color: black; }
</style>
@endpush

@section('content')
    <div class="container my-5">
        <div class="text-center mb-5">
            <h2 class="display-5 fw-bold">Pilihan Paket Tiket</h2>
            <p class="text-muted">Pilih pengalaman menonton balapan F1 terbaik sesuai keinginanmu.</p>
        </div>

        <div class="row g-4">
            
            <!-- Tiket 1: General Admission (BRONZE) -->
            <div class="col-md-4">
                <div class="card h-100 shadow-sm border-bronze">
                    <div class="card-header bg-bronze text-center py-3">
                        <h4 class="my-0 fw-normal">Bronze (General Admission)</h4>
                    </div>
                    <div class="card-body text-center d-flex flex-column">
                        <h2 class="card-title pricing-card-title mb-4">Rp 5.000.000 <small class="text-muted fw-light fs-5">/ 3 Hari</small></h2>
                        <ul class="list-unstyled mt-3 mb-4 text-start">
                            <li class="mb-2">✅ Akses ke area sirkuit</li>
                            <li class="mb-2">✅ Nonton dari bukit Kemmel Straight</li>
                            <li class="mb-2">✅ Akses F1 Fan Zone</li>
                            <li class="mb-2">❌ Tanpa tempat duduk bernomor</li>
                        </ul>
                        <a href="{{ route('checkout') }}" class="w-100 btn btn-lg btn-bronze mt-auto fw-bold">Pilih Bronze</a>
                    </div>
                </div>
            </div>

            <!-- Tiket 2: Grandstand (GOLD) -->
            <div class="col-md-4">
                <div class="card h-100 shadow-sm border-gold">
                    <div class="card-header bg-gold text-center py-3">
                        <h4 class="my-0 fw-normal">Gold (Grandstand)</h4>
                    </div>
                    <div class="card-body text-center d-flex flex-column">
                        <h2 class="card-title pricing-card-title mb-4">Rp 10.000.000 <small class="text-muted fw-light fs-5">/ 3 Hari</small></h2>
                        <ul class="list-unstyled mt-3 mb-4 text-start">
                            <li class="mb-2">✅ Semua fasilitas Bronze</li>
                            <li class="mb-2">✅ Kursi di trek lurus Start/Finish</li>
                            <li class="mb-2">✅ Layar TV raksasa di seberang</li>
                            <li class="mb-2">✅ Pelindung atap dari hujan</li>
                        </ul>
                        <a href="{{ route('checkout') }}" class="w-100 btn btn-lg btn-gold mt-auto fw-bold">Pilih Gold</a>
                    </div>
                </div>
            </div>

            <!-- Tiket 3: Paddock Club (VIP) -->
            <div class="col-md-4">
                <div class="card h-100 shadow-sm border-dark">
                    <div class="card-header bg-dark text-white text-center py-3">
                        <h4 class="my-0 fw-normal">VIP Paddock Club</h4>
                    </div>
                    <div class="card-body text-center d-flex flex-column">
                        <h2 class="card-title pricing-card-title mb-4">Rp 60.000.000 <small class="text-muted fw-light fs-5">/ 3 Hari</small></h2>
                        <ul class="list-unstyled mt-3 mb-4 text-start">
                            <li class="mb-2">✅ Akses tepat di atas garasi tim (Pit Lane)</li>
                            <li class="mb-2">✅ Makanan & minuman premium</li>
                            <li class="mb-2">✅ Pit Lane Walk harian</li>
                            <li class="mb-2">✅ Bertemu pembalap & legenda F1</li>
                        </ul>
                        <a href="{{ route('checkout') }}" class="w-100 btn btn-lg btn-dark mt-auto fw-bold">Pilih VIP</a>
                    </div>
                </div>
            </div>

        </div>
    </div>
@endsection