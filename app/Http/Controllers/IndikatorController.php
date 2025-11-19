<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

// Models
use App\Models\Indikator;
use App\Models\Kriteria;

class IndikatorController extends Controller
{
    public function index()
    {
        $indikator = Indikator::all();

        return view('master.indikator.index', [
            'indikator' => $indikator
        ]);
    }

    public function create()
    {
        $list_kriteria = Kriteria::all();
        return view('master.indikator.create', [
            'list_kriteria' => $list_kriteria
        ]);
    }

    public function store(Request $request)
    {
        $indikator = new Indikator();
        $indikator->id_kriteria = $request->id_kriteria;
        $indikator->deskripsi = $request->deskripsi;
        $indikator->skormax = $request->skormax;
        $indikator->save();

        return redirect('indikator');
    }

    public function edit($id)
    {
        $indikator = Indikator::find($id);

        if(! $indikator)
        {
            return redirect('indikator');
        }

        return view('master.indikator.edit', [
            "indikator" => $indikator
        ]);
    }

    public function update($id, Request $request)
    {
        $indikator = Indikator::find($id);

        if(! $indikator)
        {
            return redirect('indikator');
        }

        $indikator->id_kriteria = $request->id_kriteria;
        $indikator->deskripsi = $request->deskripsi;
        $indikator->skormax = $request->skormax;
        $indikator->save();

        return redirect('indikator');

    }
}
