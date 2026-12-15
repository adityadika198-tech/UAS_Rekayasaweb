@extends('layouts.app')

@section('content')
    @if (session('sukses'))
        <div class="alert alert-success">{{ session('sukses') }}</div>
    @endif

    <div class="bg-white rounded shadow-sm p-4 p-md-5 mb-4">
        <div class="row align-items-center">
            <div class="col-md-7 mb-3 mb-md-0">
                <p class="text-primary mb-1"><small>UAS Rekayasa Web Praktikum</small></p>
                <h1 class="fs-3 mb-3">Sistem Informasi Parkir Kendaraan</h1>
                <p class="text-secondary mb-4">
                    Aplikasi ini dipakai untuk mencatat kendaraan yang masuk dan keluar dari area parkir.
                    Di halaman ini pengunjung bisa melihat kendaraan yang sedang parkir beserta foto,
                    nomor plat, jenis kendaraan, dan nama pemiliknya. Pengelolaan data dilakukan
                    oleh petugas setelah login.
                </p>
                @auth
                    <a href="{{ route('kendaraan.index') }}" class="btn btn-primary">Kelola Data Parkir</a>
                @else
                    <a href="{{ route('login') }}" class="btn btn-primary">Login Petugas</a>
                    <a href="#sedang-parkir" class="btn btn-outline-secondary">Lihat yang Sedang Parkir</a>
                @endauth
            </div>
            <div class="col-md-5">
                <img src="{{ asset('images/mobil4.jpeg') }}" class="img-fluid rounded" alt="Foto mobil di area parkir">
                <p class="text-muted small text-center mt-2 mb-0">Gambar yang di ambil adalah gambar demo</p>
            </div>
        </div>
    </div>

    <h4 class="mb-3" id="sedang-parkir">Kendaraan yang Sedang Parkir</h4>
    <div class="row mb-4">
        @forelse ($sedangParkir as $item)
            <div class="col-md-4 col-sm-6 mb-4">
                <div class="card h-100 shadow-sm">
                    @if ($item->gambar)
                        <img src="{{ asset('storage/' . $item->gambar) }}" class="card-img-top" style="height:170px; object-fit:cover;" alt="Foto kendaraan {{ $item->nomor_plat }}">
                    @else
                        <img src="{{ asset($item->gambar_default) }}" class="card-img-top" style="height:170px; object-fit:cover;" alt="Foto {{ $item->jenis_kendaraan }} {{ $item->nomor_plat }}">
                    @endif
                    <div class="card-body">
                        <h5 class="card-title mb-1">{{ $item->nomor_plat }}</h5>
                        <p class="card-text text-secondary small mb-1">{{ $item->jenis_kendaraan }}</p>
                        <p class="card-text small mb-1">Pemilik: <strong>{{ $item->nama_pemilik }}</strong></p>
                        <p class="card-text text-muted small mb-0">Masuk: {{ $item->jam_masuk->format('d-m-Y H:i') }}</p>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="bg-white rounded shadow-sm p-4 text-center text-muted">
                    Saat ini tidak ada kendaraan yang sedang parkir.
                </div>
            </div>
        @endforelse
    </div>

    <div class="bg-white rounded shadow-sm p-4 mb-4">
        <h5 class="mb-1">Data Parkir Terbaru</h5>
        <p class="text-muted small mb-3">Data kendaraan yang terakhir tercatat masuk ke area parkir.</p>

        <div class="table-responsive">
            <table class="table table-striped align-middle mb-0">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Gambar</th>
                        <th>Nomor Plat</th>
                        <th>Jenis Kendaraan</th>
                        <th>Nama Pemilik</th>
                        <th>Jam Masuk</th>
                        <th>Jam Keluar</th>
                        <th>Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($terbaru as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>
                                @if ($item->gambar)
                                    <img src="{{ asset('storage/' . $item->gambar) }}" width="70" height="48" style="object-fit:cover" alt="Foto kendaraan {{ $item->nomor_plat }}">
                                @else
                                    <img src="{{ asset($item->gambar_default) }}" width="70" height="48" style="object-fit:cover" alt="Foto {{ $item->jenis_kendaraan }} {{ $item->nomor_plat }}">
                                @endif
                            </td>
                            <td><strong>{{ $item->nomor_plat }}</strong></td>
                            <td>{{ $item->jenis_kendaraan }}</td>
                            <td>{{ $item->nama_pemilik }}</td>
                            <td>{{ $item->jam_masuk->format('d-m-Y H:i') }}</td>
                            <td>{{ $item->jam_keluar ? $item->jam_keluar->format('d-m-Y H:i') : '-' }}</td>
                            <td>{{ $item->jam_keluar ? 'Sudah keluar' : 'Masih parkir' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted py-3">Belum ada data kendaraan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="bg-white rounded shadow-sm p-4">
        <h5 class="mb-3">Cara Parkir di Sini</h5>
        <div class="row">
            <div class="col-md-4 mb-3 mb-md-0">
                <h6>1. Saat Masuk</h6>
                <p class="text-secondary small mb-0">
                    Petugas mencatat nomor plat, jenis kendaraan, nama pemilik, dan jam masuknya.
                </p>
            </div>
            <div class="col-md-4 mb-3 mb-md-0">
                <h6>2. Selama Parkir</h6>
                <p class="text-secondary small mb-0">
                    Kendaraan akan terlihat di bagian "Sedang Parkir" sampai jam keluarnya diisi oleh petugas.
                </p>
            </div>
            <div class="col-md-4">
                <h6>3. Saat Keluar</h6>
                <p class="text-secondary small mb-0">
                    Petugas mengisi jam keluar, lalu lama kendaraan parkir bisa dilihat di halaman detail data.
                </p>
            </div>
        </div>

        @guest
            <hr>
            <p class="small text-secondary mb-0">
                Petugas yang mau mengelola data silakan
                <a href="{{ route('login') }}">login terlebih dahulu</a>.
            </p>
        @endguest
    </div>
@endsection
