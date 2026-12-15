@extends('layouts.app')

@section('content')
    <div class="bg-white rounded shadow-sm p-4 p-md-5 mb-4">
        <div class="row align-items-center">
            <div class="col-md-7 mb-3 mb-md-0">
                <p class="text-primary mb-1"><small>Tentang Aplikasi</small></p>
                <h1 class="fs-3 mb-3">Aplikasi Data Kendaraan Parkir</h1>
                <p class="text-secondary">
                    Aplikasi ini dibuat untuk memenuhi tugas UAS Rekayasa Web Praktikum
                    Universitas Pamulang, Program Studi Sistem Informasi S-1.
                    Aplikasi ini digunakan petugas parkir untuk mencatat kendaraan yang
                    masuk dan keluar dari area parkir secara sederhana.
                </p>
                <p class="text-secondary mb-0">
                    NIM: <strong>251011700180</strong> &nbsp;|&nbsp; Kategori data: <strong>Data Kendaraan Parkir</strong>
                </p>
            </div>
            <div class="col-md-5">
                <img src="{{ asset('images/motor.jpeg') }}" class="img-fluid rounded" alt="Ilustrasi motor di area parkir">
                <p class="text-muted small text-center mt-2 mb-0">Salah satu kendaraan yang tercatat di aplikasi</p>
            </div>
        </div>
    </div>

    <div class="bg-white rounded shadow-sm p-4 mb-4">
        <h5 class="mb-3">Fitur Aplikasi</h5>
        <div class="row">
            <div class="col-md-6">
                <ul class="text-secondary mb-md-0">
                    <li>Menampilkan kendaraan yang sedang parkir lengkap dengan foto, nomor plat, jenis kendaraan, dan nama pemilik.</li>
                    <li>Mencatat jam masuk dan jam keluar kendaraan.</li>
                </ul>
            </div>
            <div class="col-md-6">
                <ul class="text-secondary mb-0">
                    <li>Login petugas untuk mengelola data (tambah, edit, hapus) dengan pencarian DataTables.</li>
                    <li>Export laporan data parkir ke PDF.</li>
                </ul>
            </div>
        </div>
    </div>

    <div class="bg-white rounded shadow-sm p-4">
        <h5 class="mb-2">Teknologi yang Dipakai</h5>
        <p class="text-secondary mb-0">
            Aplikasi ini dibuat menggunakan Laravel, database MySQL, serta Bootstrap untuk tampilannya.
            Halaman beranda, about, dan contact bisa dibuka tanpa login, sedangkan halaman data
            kendaraan parkir hanya bisa diakses setelah login.
        </p>
    </div>
@endsection
