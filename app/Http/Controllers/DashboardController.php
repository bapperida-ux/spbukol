<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Menampilkan halaman dashboard utama.
     * Ini adalah contoh OOP, di mana method ini bertanggung jawab
     * untuk satu tugas spesifik: menampilkan dashboard.
     */
    public function index()
    {
        // Di masa depan, kita akan mengambil data dari Model di sini.
        // Contoh:
        // $stokBBM = StokBBM::all();
        // $penjualanHariIni = Transaksi::whereDate('created_at', today())->sum('total');

        // Untuk sekarang, kita siapkan data dummy
        $data = [
            'total_penjualan_hari_ini' => 15200000,
            'total_transaksi' => 89,
            'stok' => [
                'pertalite' => 8500, // liter
                'pertamax' => 5200, // liter
                'solar' => 11000, // liter
            ]
        ];

        // Mengirim data ke View 'dashboard.blade.php'
        return view('dashboard', $data);
    }
}