<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UtsController extends Controller
{
    /**
     * Menampilkan halaman UTS.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        // Anda bisa meneruskan data ke view di sini jika diperlukan
        $data = [
            'judul' => 'Halaman Ujian Tengah Semester',
            'konten' => 'Selamat datang di halaman UTS Laravel Anda.'
        ];

        return view('uts.index', $data); // uts_page = nama file view
    }
}