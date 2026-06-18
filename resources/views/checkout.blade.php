@extends('layouts.app')

@section('title', 'Checkout')

@section('content')
    <header class="bg-dark text-white text-center py-4">
        <div class="container">
            <h2 class="fw-bold">Selesaikan Pemesanan Anda</h2>
            <p class="mb-0">Isi data diri dengan benar untuk pengiriman e-ticket.</p>
        </div>
    </header>

    <div class="container my-5">
        <div class="row g-5">
            <!-- Ringkasan Pesanan -->
            <div class="col-md-5 col-lg-4 order-md-last">
                <h4 class="d-flex justify-content-between align-items-center mb-3">
                    <span class="text-danger">Ringkasan</span>
                    <span class="badge bg-danger rounded-pill">1</span>
                </h4>
                <ul class="list-group mb-3 shadow-sm">
                    <li class="list-group-item d-flex justify-content-between lh-sm">
                        <div>
                            <h6 class="my-0">Tiket F1 Spa 2026</h6>
                            <small class="text-muted">Jenis tiket yang dipilih</small>
                        </div>
                        <span class="text-muted">F1 Ticket</span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between bg-light">
                        <div class="text-success">
                            <h6 class="my-0">Pajak & Biaya Layanan</h6>
                            <small>Termasuk PPN</small>
                        </div>
                        <span class="text-success">+ Rp 500.000</span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between">
                        <span>Total (IDR)</span>
                        <strong>Dihitung...</strong>
                    </li>
                </ul>
            </div>

            <!-- Form Data Diri -->
            <div class="col-md-7 col-lg-8">
                <h4 class="mb-3">Data Pemesan</h4>
                <form onsubmit="event.preventDefault(); alert('Yeay! Pemesanan Tiket Berhasil. E-Ticket akan segera dikirim ke email Anda.'); window.location.href='{{ route('home') }}';">
                    <div class="row g-3">
                        <div class="col-sm-6">
                            <label class="form-label">Nama Depan</label>
                            <input type="text" class="form-control" required>
                        </div>
                        <div class="col-sm-6">
                            <label class="form-label">Nama Belakang</label>
                            <input type="text" class="form-control" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Email</label>
                            <input type="email" class="form-control" placeholder="nama@kampusmu.ac.id" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Pilih Paket Tiket</label>
                            <select class="form-select" required>
                                <option value="">Pilih tiket...</option>
                                <option value="bronze">Bronze (General Admission) - Rp 5.000.000</option>
                                <option value="gold">Gold (Grandstand) - Rp 10.000.000</option>
                                <option value="vip">VIP Paddock Club - Rp 60.000.000</option>
                            </select>
                        </div>
                    </div>

                    <hr class="my-4">
                    <h4 class="mb-3">Metode Pembayaran</h4>
                    <div class="my-3">
                        <div class="form-check">
                            <input name="paymentMethod" type="radio" class="form-check-input" checked required>
                            <label class="form-check-label">Kartu Kredit / Debit</label>
                        </div>
                        <div class="form-check">
                            <input name="paymentMethod" type="radio" class="form-check-input" required>
                            <label class="form-check-label">Transfer Bank (Virtual Account)</label>
                        </div>
                    </div>
                    <hr class="my-4">
                    <button class="w-100 btn btn-success btn-lg fw-bold" type="submit">Selesaikan Pembayaran</button>
                </form>
            </div>
        </div>
    </div>
@endsection