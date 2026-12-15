<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Data Kendaraan Parkir</title>
    <style>
        body { font-family: sans-serif; font-size: 11px; }
        h2, p { text-align: center; margin: 2px 0; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { border: 1px solid #333; padding: 5px; text-align: left; vertical-align: middle; }
        th { background-color: #1f3a5f; color: #fff; }
        img { width: 60px; height: 42px; object-fit: cover; }
    </style>
</head>
<body>
    <h2>Laporan Data Kendaraan Parkir</h2>
    <p>UAS Rekayasa Web Praktikum - NIM 251011700180</p>
    <p>Tanggal Cetak: {{ now()->format('d-m-Y H:i') }}</p>

    <table>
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
            </tr>
        </thead>
        <tbody>
            @foreach ($data as $item)
                @php
                    $pathGambar = $item->gambar
                        ? storage_path('app/public/' . $item->gambar)
                        : public_path($item->gambar_default);
                    $srcGambar = '';
                    if (file_exists($pathGambar)) {
                        $tipeGambar = mime_content_type($pathGambar) ?: 'image/jpeg';
                        $srcGambar = 'data:' . $tipeGambar . ';base64,' . base64_encode(file_get_contents($pathGambar));
                    }
                @endphp
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $item->id_parkir }}</td>
                    <td>
                        @if ($srcGambar)
                            <img src="{{ $srcGambar }}" alt="">
                        @else
                            -
                        @endif
                    </td>
                    <td>{{ $item->nomor_plat }}</td>
                    <td>{{ $item->jenis_kendaraan }}</td>
                    <td>{{ $item->nama_pemilik }}</td>
                    <td>{{ $item->jam_masuk->format('d-m-Y H:i') }}</td>
                    <td>{{ $item->jam_keluar ? $item->jam_keluar->format('d-m-Y H:i') : '-' }}</td>
                    <td>{{ $item->jam_keluar ? 'Sudah Keluar' : 'Masih Parkir' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
