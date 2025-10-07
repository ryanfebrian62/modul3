<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DataTamu extends Controller
{
    public function Datatamu()
    {
        $nama = "data masih kosong";
        $umur = "data masih kosong";
        $alamat = "data masih kosong";
        return view('Datatamu', compact ('nama', 'umur', 'alamat'));
    }

    public function tambahTamu(Request $request){
        return view('tambahTamu');
    }

    public function prosesTambah(Request $request){
        $nama = $request->input('nama');
        $umur = $request->input('umur');
        $alamat = $request->input('alamat');
      
        return view('Datatamu', compact('nama', 'umur', 'alamat'));
    }
}