<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DateController extends Controller
{
    public function index()
    {
        return $this->prosesTanggal(date('Y-m-d'));
    }

    public function cekHari(Request $request)
    {
        return $this->prosesTanggal($request->tanggal);
    }

    private function prosesTanggal($tanggal)
    {
        $hariAngka = date('N', strtotime($tanggal)); // 1–7
        $hariNama  = date('l', strtotime($tanggal));

        $status = ($hariAngka >= 6)
            ? 'Weekend'
            : 'Weekday';

        return view('cek-hari', [
            'tanggal' => $tanggal,
            'hari'    => $hariNama,
            'status'  => $status
        ]);
    }
}
