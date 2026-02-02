<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DosenController extends Controller
{
    public function index()
    {
        $data = [
            'nama' => 'Prof. M Husni Syahbani',
            'mata_kuliah' => 'Pemrograman Web 2'
        ];
        
        return view('dosen.index', $data);
    }
}