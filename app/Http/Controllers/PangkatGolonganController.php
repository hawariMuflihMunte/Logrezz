<?php

namespace App\Http\Controllers;

use App\Models\PangkatGolongan;
use Illuminate\Http\Request;

class PangkatGolonganController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $pangkatGolongan = PangkatGolongan::all();
        return view('pages.pangkat-golongan', compact('pangkatGolongan'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        return view('pages.pangkat-golongan-add');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validate = $request->validate([
            'pangkat' => 'required',
            'golongan' => 'required'
        ]);

        PangkatGolongan::create($validate);
        return redirect('/pangkat-golongan')->with('success', 'Data Pangkat dan Golongan berhasil ditambah');
    }

    /**
     * Display the specified resource.
     */
    public function show(PangkatGolongan $pangkatGolongan)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(PangkatGolongan $pangkatGolongan)
    {
        //
        return view('pages.pangkat-golongan-edit', compact('pangkatGolongan'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, PangkatGolongan $pangkatGolongan)
    {
        //
        $validate = $request->validate([
            'pangkat' => 'required',
            'golongan' => 'required'
        ]);
        PangkatGolongan::firstWhere(['id' => $pangkatGolongan->id])->update($validate);
        return redirect('/pangkat-golongan')->with('success', 'Data Pangkat dan Golongan berhasil di ubah');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(PangkatGolongan $pangkatGolongan)
    {
        //
        PangkatGolongan::firstWhere(['id' => $pangkatGolongan->id])->delete();
        return redirect('/pangkat-golongan')->with('success', 'Data Pangkat dan Golongan berhasil di hapus');
    }
}
