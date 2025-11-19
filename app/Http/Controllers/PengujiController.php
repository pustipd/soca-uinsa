<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

// Models
use App\Models\Peserta;

class PengujiController extends Controller
{
    public function index()
    {
        $penguji_id = 1;

        $list_ujian = Peserta::with('ujian.kriteria')->where("id_penguji1", $penguji_id)->orWhere("id_penguji2", $penguji_id)->get();

        return view('ujian.list_ujian', [
            "list_ujian" => $list_ujian
        ]);
    }

    public function exam($id)
    {
        $peserta = Peserta::find($id);

        if(! $peserta) {
            return redirect('penguji/list-ujian');
        }

        return view ('ujian.index', [
            'ujian' => $peserta
        ]);
    }
}
