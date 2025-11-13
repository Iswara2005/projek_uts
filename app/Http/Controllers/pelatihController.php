<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PelatihController extends Controller
{
    public function index()
    {
        $pelatih = [
            [
                'id' => 1,
                'nama' => 'Xapher',
                'posisi' => 'Head Coach',
                'asal' => 'Jakarta',
            ],
            [
                'id' => 2,
                'nama' => 'Nafari',
                'posisi' => 'Analyst',
                'asal' => 'Padang',
            ],
            [
                'id' => 3,
                'nama' => 'REKT',
                'posisi' => 'Assistant Coach',
                'asal' => 'Jakarta',
            ],
        ];

        return view('pelatih', compact('pelatih'));
    }

    public function detail($id)
    {
        $pelatih = [
            1 => [
                'nama' => 'Xepher',
                'posisi' => 'Head Coach',
                'asal' => 'Jakarta',
                'prestasi' => 'Juara MPL Season 16 dan Juara M7',
                'foto' => 'Xepher.jpg',
            ],
            2 => [
                'nama' => 'Nafari',
                'posisi' => 'Analyst',
                'asal' => 'Padang',
                'prestasi' => 'Juara MPL Season 10–16, Juara M7 dan Juara MSC 2025',
                'foto' => 'Nafari.jpg',
            ],
            3 => [
                'nama' => 'REKT',
                'posisi' => 'Assistant Coach',
                'asal' => 'Jakarta',
                'prestasi' => 'Juara MPL Season 15 & 16 dan Juara M7',
                'foto' => 'REKT.jpg',
            ],
        ];

        if (!isset($pelatih[$id])) {
            abort(404, 'Pelatih tidak ditemukan');
        }

        return view('detailpelatih', ['pelatih' => $pelatih[$id]]);
    }
}
