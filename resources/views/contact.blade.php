@extends('layouts.app')

@section('content')
    <h3 class="mb-3">Kontak</h3>

    @if (session('sukses'))
        <div class="alert alert-success">{{ session('sukses') }}</div>
    @endif

    <div class="row">
        <div class="col-md-5 mb-4 mb-md-0">
            <div class="bg-white rounded shadow-sm p-4 h-100">
                <h5 class="mb-3">Hubungi Kami</h5>
                <p class="text-secondary mb-2">
                    Kalau ada pertanyaan soal kendaraan yang parkir atau aplikasi ini,
                    silakan hubungi kontak di bawah atau kirim pesan lewat form di samping.
                </p>
                <hr>
                <p class="mb-2"><strong>Alamat</strong><br>
                    <span class="text-secondary">Jl. Puspitek Raya No. 10, Serpong, Tangerang Selatan</span>
                </p>
                <p class="mb-2"><strong>Email</strong><br>
                    <span class="text-secondary">sistem_informasi@unpam.ac.id</span>
                </p>
                <p class="mb-2"><strong>Telepon</strong><br>
                    <span class="text-secondary">(021) 742 7010</span>
                </p>
                <p class="mb-0"><strong>Jam Layanan Parkir</strong><br>
                    <span class="text-secondary">Senin - Sabtu, 07.00 - 21.00 WIB</span>
                </p>
            </div>
        </div>

        <div class="col-md-7">
            <div class="bg-white rounded shadow-sm p-4">
                <h5 class="mb-3">Kirim Pesan</h5>
                <form action="{{ route('contact') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Nama <span class="text-danger">*</span></label>
                        <input type="text" name="nama" class="form-control @error('nama') is-invalid @enderror" value="{{ old('nama') }}" placeholder="Masukkan nama kamu">
                        @error('nama') <div class="text-danger small">{{ $message }}</div> @enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email <span class="text-danger">*</span></label>
                        <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" placeholder="Masukkan email kamu">
                        @error('email') <div class="text-danger small">{{ $message }}</div> @enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Pesan <span class="text-danger">*</span></label>
                        <textarea name="pesan" rows="4" class="form-control @error('pesan') is-invalid @enderror" placeholder="Tulis pesan kamu di sini">{{ old('pesan') }}</textarea>
                        @error('pesan') <div class="text-danger small">{{ $message }}</div> @enderror
                    </div>
                    <button type="submit" class="btn btn-primary">Kirim Pesan</button>
                </form>
            </div>
        </div>
    </div>
@endsection
