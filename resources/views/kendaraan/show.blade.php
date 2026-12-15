@extends('layouts.app')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="mb-0">Detail Kendaraan Parkir</h3>
        <a href="{{ route('kendaraan.index') }}" class="btn btn-secondary">Kembali</a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <div class="row">
                <div class="col-md-4 text-center">
                    @if ($kendaraan->gambar)
                        <img src="{{ asset('storage/' . $kendaraan->gambar) }}" class="img-fluid img-thumbnail" alt="gambar kendaraan">
                    @else
                        <img src="{{ asset($kendaraan->gambar_default) }}" class="img-fluid img-thumbnail" alt="gambar kendaraan">
                    @endif
                </div>
                <div class="col-md-8">
                    <table class="table table-borderless">
                        <tr>
                            <th style="width:180px">ID Parkir</th>
                            <td>: {{ $kendaraan->id_parkir }}</td>
                        </tr>
                        <tr>
                            <th>Nomor Plat</th>
                            <td>: <strong>{{ $kendaraan->nomor_plat }}</strong></td>
                        </tr>
                        <tr>
                            <th>Jenis Kendaraan</th>
                            <td>: {{ $kendaraan->jenis_kendaraan }}</td>
                        </tr>
                        <tr>
                            <th>Nama Pemilik</th>
                            <td>: {{ $kendaraan->nama_pemilik }}</td>
                        </tr>
                        <tr>
                            <th>Jam Masuk</th>
                            <td>: {{ $kendaraan->jam_masuk->format('d-m-Y H:i') }}</td>
                        </tr>
                        <tr>
                            <th>Jam Keluar</th>
                            <td>: {{ $kendaraan->jam_keluar ? $kendaraan->jam_keluar->format('d-m-Y H:i') : '-' }}</td>
                        </tr>
                        <tr>
                            <th>Status</th>
                            <td>:
                                @if ($kendaraan->jam_keluar)
                                    <span class="badge bg-success">Sudah Keluar</span>
                                @else
                                    <span class="badge bg-warning text-dark">Masih Parkir</span>
                                @endif
                            </td>
                        </tr>
                        @if ($kendaraan->jam_keluar)
                            @php
                                $menit = $kendaraan->jam_masuk->diffInMinutes($kendaraan->jam_keluar);
                                $jam = intdiv($menit, 60);
                                $sisaMenit = $menit % 60;
                            @endphp
                            <tr>
                                <th>Durasi Parkir</th>
                                <td>: {{ $jam }} jam {{ $sisaMenit }} menit</td>
                            </tr>
                        @endif
                    </table>

                    <a href="{{ route('kendaraan.edit', $kendaraan->id_parkir) }}" class="btn btn-warning">Edit</a>
                    <form action="{{ route('kendaraan.destroy', $kendaraan->id_parkir) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">Hapus</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
