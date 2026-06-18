@extends('layouts.app')

@section('title', 'Info Sirkuit')

@section('content')
    <header class="bg-dark text-white text-center py-5">
        <div class="container">
            <h1 class="display-4 fw-bold">Circuit de Spa-Francorchamps</h1>
            <p class="lead mb-0">Permata dari Hutan Ardennes, Ujian Tertinggi bagi Pembalap F1</p>
        </div>
    </header>

    <div class="container my-5">
        
        <!-- SEJARAH SINGKAT (Section Baru) -->
        <div class="row mb-5">
            <div class="col-12">
                <div class="card shadow-sm border-0 bg-light">
                    <div class="card-body p-4">
                        <h4 class="fw-bold text-danger border-bottom border-danger pb-2 mb-3">Sejarah Singkat</h4>
                        <p class="text-muted mb-0">Dirancang pada tahun 1920, Spa-Francorchamps awalnya adalah sirkuit jalan raya sepanjang 15 km yang menghubungkan desa Francorchamps, Malmedy, dan Stavelot. Kini, sirkuit ini telah berevolusi menjadi lintasan permanen sepanjang 7 km yang menggabungkan lintasan lurus super cepat dengan tikungan teknis tingkat tinggi, menjadikannya favorit mutlak di kalangan pembalap maupun penggemar.</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-5">
            <!-- KOLOM KIRI: Statistik & Sektor -->
            <div class="col-lg-5">
                <h3 class="mb-4 fw-bold">Data & Statistik</h3>
                <div class="card shadow-sm border-0 mb-4">
                    <div class="card-body p-0">
                        <table class="table table-striped table-hover mb-0">
                            <tbody>
                                <tr><th class="ps-4 py-3">Panjang Lintasan</th><td class="py-3 text-end pe-4">7.004 km</td></tr>
                                <tr><th class="ps-4 py-3">Jumlah Lap</th><td class="py-3 text-end pe-4">44 Lap</td></tr>
                                <tr><th class="ps-4 py-3">Jarak Total</th><td class="py-3 text-end pe-4">308.052 km</td></tr>
                                <tr><th class="ps-4 py-3">Rekor Lap</th><td class="py-3 text-end pe-4">1:46.286 (V. Bottas)</td></tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <h4 class="fw-bold mt-5 mb-3">Karakteristik Sektor</h4>
                <ul class="list-group shadow-sm">
                    <li class="list-group-item d-flex justify-content-between align-items-start">
                        <div class="ms-2 me-auto">
                            <div class="fw-bold">Sektor 1 (Kecepatan Murni)</div>
                            Fokus pada tenaga mesin dari garis Start menuju Les Combes.
                        </div>
                        <span class="badge bg-danger rounded-pill">Top Speed</span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-start">
                        <div class="ms-2 me-auto">
                            <div class="fw-bold">Sektor 2 (Teknis)</div>
                            Berliku-liku menuruni bukit, menuntut downforce tinggi.
                        </div>
                        <span class="badge bg-warning text-dark rounded-pill">Downforce</span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-start">
                        <div class="ms-2 me-auto">
                            <div class="fw-bold">Sektor 3 (Keseimbangan)</div>
                            Kembali melaju cepat menuju zona pengereman Bus Stop.
                        </div>
                        <span class="badge bg-dark rounded-pill">Slipstream</span>
                    </li>
                </ul>
            </div>

            <!-- KOLOM KANAN: Accordion Tikungan Lengkap -->
            <div class="col-lg-7">
                <h3 class="mb-4 fw-bold">Panduan Tikungan Maut</h3>
                <div class="accordion shadow-sm" id="accordionCircuit">
                    
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#col1">
                                1. La Source (T1)
                            </button>
                        </h2>
                        <div id="col1" class="accordion-collapse collapse show" data-bs-parent="#accordionCircuit">
                            <div class="accordion-body">Tikungan lambat bentuk jepit rambut (hairpin) persis setelah garis start. Sangat rawan terjadi kecelakaan karambol di lap pertama saat 20 mobil berebut posisi.</div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#col2">
                                2. Eau Rouge & Raidillon (T3-T4)
                            </button>
                        </h2>
                        <div id="col2" class="accordion-collapse collapse" data-bs-parent="#accordionCircuit">
                            <div class="accordion-body">Kombinasi paling ikonik sedunia. Pembalap melaju menuruni lembah lalu mendaki buta dengan kecepatan 300 km/jam tanpa melepas pedal gas (flat-out).</div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#col3">
                                3. Pouhon (T10-T11)
                            </button>
                        </h2>
                        <div id="col3" class="accordion-collapse collapse" data-bs-parent="#accordionCircuit">
                            <div class="accordion-body">Tikungan ke kiri ganda yang sangat panjang dan cepat (mencapai 5G forces). Di sinilah nyali dan daya cengkeram aerodinamika mobil benar-benar diuji.</div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#col4">
                                4. Blanchimont & Bus Stop (T17-T20)
                            </button>
                        </h2>
                        <div id="col4" class="accordion-collapse collapse" data-bs-parent="#accordionCircuit">
                            <div class="accordion-body">Mobil berakselerasi penuh di Blanchimont sebelum mengerem sangat keras dari 320 km/jam ke 80 km/jam di Bus Stop Chicane untuk masuk ke garis finish atau Pit Lane.</div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
@endsection