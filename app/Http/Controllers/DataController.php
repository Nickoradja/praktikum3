<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DataController extends Controller
{
    public function form() {
        return view('form');
    }

    public function proses(Request $request) {
        $nama = $request->input('nama');
        $nim = $request->input('nim');
        $kelas = $request->input('kelas');

        return view('hasil', compact('nama', 'nim', 'kelas'));
    }
}
