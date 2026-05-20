@extends('layouts.app')

@section('title', 'Info Sirkuit')

@section('content')
    <header class="bg-dark text-white text-center py-5">
        <div class="container">
            <h1 class="display-4 fw-bold">Circuit de Spa-Francorchamps</h1>
        </div>
    </header>

    <div class="container my-5">
        <div class="row g-5">
            <div class="col-lg-6">
                <h3 class="mb-4">Statistik Sirkuit</h3>
                <table class="table table-striped table-hover mb-0">
                    <tbody>
                        <tr><th class="ps-4 py-3">Panjang Lintasan</th><td class="py-3">7.004 km</td></tr>
                        <tr><th class="ps-4 py-3">Jumlah Lap</th><td class="py-3">44</td></tr>
                    </tbody>
                </table>
            </div>
            <div class="col-lg-6">
                <h3 class="mb-4">Tikungan Ikonik</h3>
                <div class="accordion" id="accordionCircuit">
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne">
                                1. Eau Rouge & Raidillon
                            </button>
                        </h2>
                        <div id="collapseOne" class="accordion-collapse collapse show" data-bs-parent="#accordionCircuit">
                            <div class="accordion-body">Kombinasi tikungan paling terkenal di kalender F1.</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection