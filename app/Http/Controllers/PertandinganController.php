<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PertandinganController extends Controller
{
    public function index()
    {
        $pertandingan = [
        ['tanggal' => '2025-11-10', 'nama_team' => 'Alter Ego vs RRQ', 'hasil' => '7 - 0'],
        ['tanggal' => '2025-11-12', 'nama_team' => 'Alter Ego vs ONIC', 'hasil' => '2 - 0'],
        ['tanggal' => '2025-11-14', 'nama_team' => 'Alter Ego vs Bigetron', 'hasil' => '2 - 0'],
        ['tanggal' => '2025-11-16', 'nama_team' => 'Alter Ego vs Evos', 'hasil' => '2 - 1'],
];

return view('produk.Pertandingan', compact('pertandingan'));

    }
}
