@extends('layouts.app')

@section('title', 'Paket Tiket')

@push('styles')
<style>
    .border-bronze { border-color: #cd7f32 !important; }
    .bg-bronze { background-color: #cd7f32 !important; color: white; }
    .btn-bronze { background-color: #cd7f32; color: white; }
    .border-gold { border-color: #ffd700 !important; }
    .bg-gold { background-color: #ffd700 !important; color: black; }
    .btn-gold { background-color: #ffd700; color: black; }
</style>
@endpush

@section('content')
    <div class="container my-5">
        <div class="text-center mb-5">
            <h2 class="display-5 fw-bold">Pilihan Paket Tiket</h2>
        </div>

        <div class="row g-4">
            <!-- Bronze -->
            <div class="col-md-4">
                <div class="card h-100 shadow-sm border-bronze">
                    <div class="card-header bg-bronze text-center py-3">
                        <h4 class="my-0 fw-normal">Bronze</h4>
                    </div>
                    <div class="card-body text-center d-flex flex-column">
                        <h1 class="card-title">€175</h1>
                        <a href="{{ route('guide') }}" class="w-100 btn btn-lg btn-bronze mt-auto fw-bold">Pilih Bronze</a>
                    </div>
                </div>
            </div>
            <!-- Gold -->
            <div class="col-md-4">
                <div class="card h-100 shadow-sm border-gold">
                    <div class="card-header bg-gold text-center py-3">
                        <h4 class="my-0 fw-normal">Gold</h4>
                    </div>
                    <div class="card-body text-center d-flex flex-column">
                        <h1 class="card-title">€495</h1>
                        <a href="{{ route('guide') }}" class="w-100 btn btn-lg btn-gold mt-auto fw-bold">Pilih Gold</a>
                    </div>
                </div>
            </div>
            <!-- VIP -->
            <div class="col-md-4">
                <div class="card h-100 shadow-sm border-dark">
                    <div class="card-header bg-dark text-white text-center py-3">
                        <h4 class="my-0 fw-normal">VIP</h4>
                    </div>
                    <div class="card-body text-center d-flex flex-column">
                        <h1 class="card-title">€3.500</h1>
                        <a href="{{ route('guide') }}" class="w-100 btn btn-lg btn-dark mt-auto fw-bold">Pilih VIP</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection