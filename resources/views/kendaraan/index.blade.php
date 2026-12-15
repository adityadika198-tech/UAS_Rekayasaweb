@extends('layouts.app')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="mb-0">Data Kendaraan Parkir</h3>
        <div>
            <a href="{{ route('kendaraan.exportPdf') }}" class="btn btn-danger">Export PDF</a>
            <a href="{{ route('kendaraan.create') }}" class="btn btn-primary">+ Tambah Data</a>
        </div>
    </div>

    @if (session('sukses'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('sukses') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table id="tabelKendaraan" class="table table-striped table-bordered" style="width:100%">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>ID Parkir</th>
                            <th>Gambar</th>
                            <th>Nomor Plat</th>
                            <th>Jenis Kendaraan</th>
                            <th>Nama Pemilik</th>
                            <th>Jam Masuk</th>
                            <th>Jam Keluar</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($data as $item)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $item->id_parkir }}</td>
                                <td>
                                    @if ($item->gambar)
                                        <img src="{{ asset('storage/' . $item->gambar) }}" width="60" height="45" style="object-fit:cover" alt="gambar kendaraan">
                                    @else
                                        <img src="{{ asset($item->gambar_default) }}" width="60" height="45" style="object-fit:cover" alt="gambar kendaraan">
                                    @endif
                                </td>
                                <td><strong>{{ $item->nomor_plat }}</strong></td>
                                <td>{{ $item->jenis_kendaraan }}</td>
                                <td>{{ $item->nama_pemilik }}</td>
                                <td>{{ $item->jam_masuk->format('d-m-Y H:i') }}</td>
                                <td>{{ $item->jam_keluar ? $item->jam_keluar->format('d-m-Y H:i') : '-' }}</td>
                                <td>
                                    @if ($item->jam_keluar)
                                        <span class="badge bg-success">Sudah Keluar</span>
                                    @else
                                        <span class="badge bg-warning text-dark">Masih Parkir</span>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('kendaraan.show', $item->id_parkir) }}" class="btn btn-info btn-sm">Detail</a>
                                    <a href="{{ route('kendaraan.edit', $item->id_parkir) }}" class="btn btn-warning btn-sm">Edit</a>
                                    <form action="{{ route('kendaraan.destroy', $item->id_parkir) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        $(document).ready(function () {
            $('#tabelKendaraan').DataTable({
                "language": {
                    "url": "//cdn.datatables.net/plug-ins/1.13.6/i18n/id.json"
                }
            });
        });
    </script>
@endpush
