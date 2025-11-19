<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

// Models
use App\Models\Kriteria;

class KriteriaController extends Controller
{
    public function index()
    {
        $kriteria = Kriteria::all();

        return view('master.kriteria.index', [
            'kriteria' => $kriteria
        ]);
    }

    public function create()
    {
        return view('master.kriteria.create');
    }

    public function store(Request $request)
    {
        $kriteria = new Kriteria();
        $kriteria->nama = $request->nama;
        $kriteria->totalnilai = $request->totalnilai;
        $kriteria->save();

        return redirect('kriteria');
    }

    public function edit($id)
    {
        $kriteria = Kriteria::find($id);

        if(! $kriteria)
        {
            return redirect('kriteria');
        }

        return view('master.kriteria.edit', [
            "kriteria" => $kriteria
        ]);
    }

    public function update($id, Request $request)
    {
        $kriteria = Kriteria::find($id);

        if(! $kriteria)
        {
            return redirect('kriteria');
        }

        $kriteria->nama = $request->nama;
        $kriteria->totalnilai = $request->totalnilai;
        $kriteria->save();

        return redirect('kriteria');

    }
}
