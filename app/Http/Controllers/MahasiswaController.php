<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MahasiswaController extends Controller
{
    public function index()
    {
        $data = [
            'nama' => 'Suci Putri Febby',
            'nim'  => '09020282428026',
            'jurusan' => 'Komputerisasi Akuntansi'
        ];
        
        return view('mahasiswa.index', $data);
    }
}