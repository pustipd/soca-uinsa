<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

// Models
use App\Models\Ujian;
use App\Models\Peserta;
use App\Models\Penguji;
use App\Models\Mahasiswa;

class UjianController extends Controller
{
    public function index()
    {
        $ujian = Ujian::all();

        return view('master.ujian.index', [
            'ujian' => $ujian
        ]);
    }

    public function create()
    {
        return view('master.ujian.create');
    }

    public function store(Request $request)
    {
        $ujian = new Ujian();
        $ujian->nama = $request->nama;
        $ujian->sesi = $request->sesi;
        $ujian->waktu = $request->waktu;
        $ujian->kriteria = $request->kriteria;
        $ujian->batasnilai = $request->batasnilai;
        $ujian->save();

        return redirect('ujian');
    }

    public function edit($id)
    {

        $ujian = Ujian::find($id);

        if(! $ujian){
            return redirect('ujian');
        }

        return view('master.ujian.edit', [
            "ujian" => $ujian
        ]);
    }

    public function update($id, Request $request)
    {
        $ujian = Ujian::find($id);

        if(! $ujian){
            return redirect('ujian');
        }

        $ujian->nama = $request->nama;
        $ujian->sesi = $request->sesi;
        $ujian->waktu = $request->waktu;
        $ujian->kriteria = $request->kriteria;
        $ujian->batasnilai = $request->batasnilai;
        $ujian->save();

        return redirect('ujian');

    }

    public function listExamScheduled()
    {

        $list_peserta = Peserta::all();

        return view('master.ujian.exam_scheduled', [
            'list_peserta' => $list_peserta
        ]);
    }

    public function examScheduling()
    {
        $list_mahasiswa = Mahasiswa::all();
        $list_penguji = Penguji::all();
        $list_ujian = Ujian::all();

        return view('master.ujian.penjadwalan', [
            'list_mahasiswa' => $list_mahasiswa,
            'list_penguji' => $list_penguji,
            'list_ujian' => $list_ujian
        ]);
    }

    public function doExamScheduling(Request $request)
    {
        $peserta = new Peserta();
        $peserta->id_mahasiswa = $request->id_mahasiswa;
        $peserta->id_penguji1 = $request->id_penguji1;
        $peserta->id_penguji2 = $request->id_penguji2;
        $peserta->id_ujian_soca = $request->id_ujian_soca;
        $peserta->save();

        return redirect('exam-scheduled');
    }
}
