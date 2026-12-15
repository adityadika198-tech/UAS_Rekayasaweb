<?php

namespace App\Http\Controllers;

use App\Models\KendaraanParkir;

class HomeController extends Controller
{
    public function index()
    {
        $sedangParkir = KendaraanParkir::whereNull('jam_keluar')
            ->orderBy('jam_masuk', 'desc')
            ->take(6)
            ->get();

        $terbaru = KendaraanParkir::orderBy('jam_masuk', 'desc')->take(8)->get();

        return view('beranda', compact('sedangParkir', 'terbaru'));
    }
}
