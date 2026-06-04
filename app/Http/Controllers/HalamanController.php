<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HalamanController extends Controller
{
    public function index()
    {
        $data = ['judul' => 'Halaman Saya'];
        return view('halaman-saya', $data);
    }
}