<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PrestasiController extends Controller
{
    public function index()
    {
        $prestasi = [
            [
                'tahun' => '2025',
                'turnamen' => 'M7 World Championship',
                'posisi' => 'Juara 1',
                'deskripsi' => 'Alter Ego berhasil menjadi juara dunia setelah mengalahkan tim-tim terbaik dari berbagai negara di turnamen M7.',
                'gambar' => 'm7.jpg',
            ],
            [
                'tahun' => '2024',
                'turnamen' => 'MPL Indonesia Season 16',
                'posisi' => 'Juara 1',
                'deskripsi' => 'Performa luar biasa dari Alter Ego sepanjang musim membuat mereka menjuarai MPL ID Season 16 dengan dominasi penuh.',
                'gambar' => 'mpl.jpg',
            ],
            [
                'tahun' => '2023',
                'turnamen' => 'MSC 2023',
                'posisi' => 'Runner-Up',
                'deskripsi' => 'Alter Ego tampil gemilang sepanjang turnamen MSC 2023, membuat mereka menjadi raja dari segala raja dengan menjuarai MSC',
                'gambar' => 'msc.jpg',
            ],
        ];

        return view('Prestasi', compact('prestasi'));
    }
}
