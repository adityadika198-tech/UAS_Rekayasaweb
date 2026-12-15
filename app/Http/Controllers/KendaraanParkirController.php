<?php

namespace App\Http\Controllers;

use App\Models\KendaraanParkir;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class KendaraanParkirController extends Controller
{
    public function index()
    {
        $data = KendaraanParkir::orderBy('jam_masuk', 'desc')->get();
        return view('kendaraan.index', compact('data'));
    }

    public function create()
    {
        return view('kendaraan.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nomor_plat' => 'required|string|max:20',
            'jenis_kendaraan' => 'required|in:Motor,Mobil,Truk,Sepeda',
            'nama_pemilik' => 'required|string|max:100',
            'jam_masuk' => 'required|date',
            'jam_keluar' => 'nullable|date|after_or_equal:jam_masuk',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ], [
            'nomor_plat.required' => 'Nomor plat wajib diisi.',
            'jenis_kendaraan.required' => 'Jenis kendaraan wajib dipilih.',
            'nama_pemilik.required' => 'Nama pemilik wajib diisi.',
            'jam_masuk.required' => 'Jam masuk wajib diisi.',
            'jam_keluar.after_or_equal' => 'Jam keluar harus setelah jam masuk.',
            'gambar.image' => 'File yang diupload harus berupa gambar.',
            'gambar.max' => 'Ukuran gambar maksimal 2MB.',
        ]);

        if ($request->hasFile('gambar')) {
            $validated['gambar'] = $request->file('gambar')->store('gambar', 'public');
        }

        KendaraanParkir::create($validated);

        return redirect()->route('kendaraan.index')->with('sukses', 'Data kendaraan parkir berhasil ditambah.');
    }

    public function show(string $id)
    {
        $kendaraan = KendaraanParkir::findOrFail($id);
        return view('kendaraan.show', compact('kendaraan'));
    }

    public function edit(string $id)
    {
        $kendaraan = KendaraanParkir::findOrFail($id);
        return view('kendaraan.edit', compact('kendaraan'));
    }

    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'nomor_plat' => 'required|string|max:20',
            'jenis_kendaraan' => 'required|in:Motor,Mobil,Truk,Sepeda',
            'nama_pemilik' => 'required|string|max:100',
            'jam_masuk' => 'required|date',
            'jam_keluar' => 'nullable|date|after_or_equal:jam_masuk',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ], [
            'nomor_plat.required' => 'Nomor plat wajib diisi.',
            'jenis_kendaraan.required' => 'Jenis kendaraan wajib dipilih.',
            'nama_pemilik.required' => 'Nama pemilik wajib diisi.',
            'jam_masuk.required' => 'Jam masuk wajib diisi.',
            'jam_keluar.after_or_equal' => 'Jam keluar harus setelah jam masuk.',
            'gambar.image' => 'File yang diupload harus berupa gambar.',
            'gambar.max' => 'Ukuran gambar maksimal 2MB.',
        ]);

        $kendaraan = KendaraanParkir::findOrFail($id);

        if ($request->hasFile('gambar')) {
            if ($kendaraan->gambar) {
                Storage::disk('public')->delete($kendaraan->gambar);
            }
            $validated['gambar'] = $request->file('gambar')->store('gambar', 'public');
        }

        $kendaraan->update($validated);

        return redirect()->route('kendaraan.index')->with('sukses', 'Data kendaraan parkir berhasil diubah.');
    }

    public function destroy(string $id)
    {
        $kendaraan = KendaraanParkir::findOrFail($id);

        if ($kendaraan->gambar) {
            Storage::disk('public')->delete($kendaraan->gambar);
        }

        $kendaraan->delete();

        return redirect()->route('kendaraan.index')->with('sukses', 'Data kendaraan parkir berhasil dihapus.');
    }

    public function exportPdf()
    {
        $data = KendaraanParkir::orderBy('jam_masuk', 'asc')->get();
        $pdf = Pdf::loadView('kendaraan.pdf', compact('data'));
        $pdf->setPaper('a4', 'landscape');
        return $pdf->download('laporan-kendaraan-parkir.pdf');
    }
}
