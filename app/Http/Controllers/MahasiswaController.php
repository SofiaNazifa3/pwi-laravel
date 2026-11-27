<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MahasiswaController extends Controller
{
    public function index()
    {
        $mahasiswa = [
            'Sofiyah Nazifa Mayhendrison',
            'Tsalisa Latifa Fahmadina',
            'Bintang Agifta'
        ];

        return view('pages.mahasiswa', compact('mahasiswa'));
    }
}