<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PemainController extends Controller
{
    public function index()
    {
        // Data pemain (contoh statis, bisa diganti dari database nanti)
        $pemain = [
            [
                'id' => 1,
                'nama' => 'Yazuke',
                'role' => 'Jungler',
                'asal' => 'Sulawesi',
            ],
            [
                'id' => 2,
                'nama' => 'Nino',
                'role' => 'Exp Laner',
                'asal' => 'Jakarta',
            ],
            [
                'id' => 3,
                'nama' => 'Alek',
                'role' => 'Roamer',
                'asal' => 'Surabaya',
            ],
            [
                'id' => 4,
                'nama' => 'Arfy',
                'role' => 'Gold Laner',
                'asal' => 'Medan',
            ],
            [
                'id' => 5,
                'nama' => 'Hijume',
                'role' => 'Mid Laner',
                'asal' => 'Pontianak',
            ],
        ];

        // Kirim data pemain ke view "pemain.blade.php"
        return view('pemain', compact('pemain'));
    }

    public function detail($id)
    {
        $pemain = [
            1 => [
                'nama' => 'Yazuke',
                'role' => 'Jungler',
                'asal' => 'Sulawesi',
                'prestasi' => 'Juara MPL Season 16 dan Juara M7',
                'foto' => 'yazuke.jpg',
            ],
            2 => [
                'nama' => 'Nino',
                'role' => 'Exp Laner',
                'asal' => 'Jakarta',
                'prestasi' => 'Juara MPL Season 10–16, Juara M7 dan Juara MSC 2025',
                'foto' => 'Nino.jpg',
            ],
            3 => [
                'nama' => 'Alex',
                'role' => 'Roamer',
                'asal' => 'Surabaya',
                'prestasi' => 'Juara MPL Season 15 & 16 dan Juara M7',
                'foto' => 'alex.jpg',
            ],
            4 => [
                'nama' => 'Arfy',
                'role' => 'Gold Laner',
                'asal' => 'Medan',
                'prestasi' => 'Juara MPL Season 16 dan M7',
                'foto' => 'arfy.jpg',
            ],
            5 => [
                'nama' => 'Hijume',
                'role' => 'Mid Laner',
                'asal' => 'Pontianak',
                'prestasi' => 'Juara MPL Season 16 dan M7',
                'foto' => 'hijume.jpg',
            ],
        ];

        if (!isset($pemain[$id])) {
            abort(404, 'Pemain tidak ditemukan');
        }

        return view('detailview', ['pemain' => $pemain[$id]]);
    }
}
