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
        return view('uts.index'); // uts_page = nama file view
    }
    public function showPemweb()
    {
        return view('uts.pemweb');  
    }
    public function showDatabase()
    {
        return view('uts.database'); 
    }
}