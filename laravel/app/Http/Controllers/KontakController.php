<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class KontakController extends Controller
{
    public function index() {
        return view('kontak');
    }
    public function kirim(Request $request){
        $nama = $request->nama;
        $email = $request->email;
        $no_hp = $request->no_hp;
        $pesan = $request->pesan;

        $text = "Nama: $nama\nEmail: $email\nNo Hp: $no_hp\nPesan: $pesan";
        $no_tujuan = "6287704506535"; // Ganti dengan nomor tujuan yang diinginkan
        $url = "https://api.whatsapp.com/send?phone=$no_tujuan&text=" . urlencode($text);
        
        return redirect()->away($url);
        //return redirect()->route('kontak')->with('success', 'Pesan Anda telah terkirim!');
        //return view('kirim', compact('nama', 'email', 'pesan'));
    }
}
