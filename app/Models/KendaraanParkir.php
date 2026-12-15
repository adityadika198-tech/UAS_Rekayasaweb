<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;

class KendaraanParkir extends Model
{
    protected $table = 'kendaraan_parkir';
    protected $primaryKey = 'id_parkir';

    protected $fillable = [
        'gambar',
        'nomor_plat',
        'jenis_kendaraan',
        'nama_pemilik',
        'jam_masuk',
        'jam_keluar',
    ];

    protected $casts = [
        'jam_masuk' => 'datetime',
        'jam_keluar' => 'datetime',
    ];

    protected function gambarDefault(): Attribute
    {
        return Attribute::get(function () {
            if ($this->jenis_kendaraan == 'Motor' || $this->jenis_kendaraan == 'Sepeda') {
                return 'images/motor.jpeg';
            }

            $daftarMobil = ['mobil.jpeg', 'mobil2.jpeg', 'mobil3.jpeg', 'mobil4.jpeg'];
            $index = $this->id_parkir ? ($this->id_parkir - 1) % count($daftarMobil) : 0;

            return 'images/' . $daftarMobil[$index];
        });
    }
}
