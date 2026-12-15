@extends('layouts.app')

@section('content')
    <h3 class="mb-3">Edit Data Kendaraan Parkir</h3>

    <div class="card shadow-sm">
        <div class="card-body">
            <form action="{{ route('kendaraan.update', $kendaraan->id_parkir) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Nomor Plat <span class="text-danger">*</span></label>
                    <input type="text" name="nomor_plat" class="form-control @error('nomor_plat') is-invalid @enderror" value="{{ old('nomor_plat', $kendaraan->nomor_plat) }}" placeholder="Contoh: B 1234 ABC">
                    @error('nomor_plat') <div class="text-danger small">{{ $message }}</div> @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Jenis Kendaraan <span class="text-danger">*</span></label>
                    <select name="jenis_kendaraan" class="form-select @error('jenis_kendaraan') is-invalid @enderror">
                        <option value="">-- Pilih Jenis Kendaraan --</option>
                        <option value="Motor" {{ old('jenis_kendaraan', $kendaraan->jenis_kendaraan) == 'Motor' ? 'selected' : '' }}>Motor</option>
                        <option value="Mobil" {{ old('jenis_kendaraan', $kendaraan->jenis_kendaraan) == 'Mobil' ? 'selected' : '' }}>Mobil</option>
                        <option value="Truk" {{ old('jenis_kendaraan', $kendaraan->jenis_kendaraan) == 'Truk' ? 'selected' : '' }}>Truk</option>
                        <option value="Sepeda" {{ old('jenis_kendaraan', $kendaraan->jenis_kendaraan) == 'Sepeda' ? 'selected' : '' }}>Sepeda</option>
                    </select>
                    @error('jenis_kendaraan') <div class="text-danger small">{{ $message }}</div> @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Nama Pemilik <span class="text-danger">*</span></label>
                    <input type="text" name="nama_pemilik" class="form-control @error('nama_pemilik') is-invalid @enderror" value="{{ old('nama_pemilik', $kendaraan->nama_pemilik) }}" placeholder="Masukkan nama pemilik kendaraan">
                    @error('nama_pemilik') <div class="text-danger small">{{ $message }}</div> @enderror
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Jam Masuk <span class="text-danger">*</span></label>
                        <input type="datetime-local" name="jam_masuk" class="form-control @error('jam_masuk') is-invalid @enderror" value="{{ old('jam_masuk', $kendaraan->jam_masuk->format('Y-m-d\TH:i')) }}">
                        @error('jam_masuk') <div class="text-danger small">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Jam Keluar</label>
                        <input type="datetime-local" name="jam_keluar" class="form-control @error('jam_keluar') is-invalid @enderror" value="{{ old('jam_keluar', $kendaraan->jam_keluar ? $kendaraan->jam_keluar->format('Y-m-d\TH:i') : '') }}">
                        <small class="text-muted">Kosongkan dulu kalau kendaraan masih parkir.</small>
                        @error('jam_keluar') <div class="text-danger small">{{ $message }}</div> @enderror
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Gambar Kendaraan</label>
                    @if ($kendaraan->gambar)
                        <div class="mb-2">
                            <img src="{{ asset('storage/' . $kendaraan->gambar) }}" width="150" class="img-thumbnail" alt="gambar kendaraan">
                        </div>
                    @else
                        <div class="mb-2">
                            <img src="{{ asset($kendaraan->gambar_default) }}" width="150" class="img-thumbnail" alt="gambar kendaraan">
                        </div>
                    @endif
                    <input type="file" name="gambar" class="form-control @error('gambar') is-invalid @enderror" accept="image/*">
                    <small class="text-muted">Kalau tidak diganti, kosongkan saja. Format jpg, jpeg, png. Maksimal 2MB.</small>
                    @error('gambar') <div class="text-danger small">{{ $message }}</div> @enderror
                </div>

                <button type="submit" class="btn btn-primary">Update</button>
                <a href="{{ route('kendaraan.index') }}" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>
@endsection
