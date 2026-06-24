<?php

namespace App\Http\Controllers;

use App\Models\Jabfung;
use App\Models\PangkatGolongan;
use App\Models\Tarif;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TarifController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $operator = Auth::user()->operator;
        $tarif = Tarif::where('fakultas_id', $operator->fakultas_kode)->get();
        return view('pages.tarif', compact('tarif'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        $pangkatGolongan = PangkatGolongan::all();
        $jabatan = Jabfung::all();
        return view('pages.tarif-add', compact('pangkatGolongan', 'jabatan'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $fakultasKode = Auth::user()->operator->fakultas_kode;

        $validate = $request->validate([
            'pangkatgolongan_id' => 'required',
            'jabatan_id' => 'required',
            'tarif_pembimbing_utama' => 'required|numeric',
            'tarif_pembimbing_pendamping' => 'required|numeric',
            'tarif_penguji_1' => 'required|numeric',
            'tarif_penguji_2' => 'required|numeric',
        ]);

        $validate['fakultas_id'] = $fakultasKode;
        // dd($validate);
        Tarif::create($validate);
        return redirect('/akademik/tarif')->with('success', 'Data tarif berhasil diset');
    }

    /**
     * Display the specified resource.
     */
    public function show(Tarif $tarif)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Tarif $tarif)
    {
        //
        $pangkatGolongan = PangkatGolongan::all();
        $jabatan = Jabfung::all();
        return view('pages.tarif-edit', compact('tarif', 'pangkatGolongan', 'jabatan'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Tarif $tarif)
    {
        //
        $validate = $request->validate([
            'pangkatgolongan_id' => 'required',
            'jabatan_id' => 'required',
            'tarif_pembimbing_utama' => 'required|numeric',
            'tarif_pembimbing_pendamping' => 'required|numeric',
            'tarif_penguji_1' => 'required|numeric',
            'tarif_penguji_2' => 'required|numeric',
        ]);

        // $validate['fakultas_id'] = $fakultasKode;
        // dd($validate);
        Tarif::firstWhere(['id' => $tarif->id])->update($validate);
        return redirect('/akademik/tarif')->with('success', 'Data tarif berhasil diubah');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Tarif $tarif)
    {
        //
        Tarif::firstWhere(['id' => $tarif->id])->delete();
        return redirect('/akademik/tarif')->with('success', 'Data tarif berhasil dihapus');
    }
}
