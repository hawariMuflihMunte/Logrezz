<?php

namespace App\Http\Controllers;

use App\Models\Jabfung;
use Illuminate\Http\Request;

class JabfungController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $jabfung = Jabfung::all();
        return view('pages.jabfung', compact('jabfung'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        return view('pages.jabfung-add');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $validate = $request->validate([
            'jabatan' => 'required'
        ]);

        Jabfung::create($validate);
        return redirect('/jabfung')->with('success', 'Data Jabatan Fungsional berhasil ditambah');
    }

    /**
     * Display the specified resource.
     */
    public function show(Jabfung $jabfung)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Jabfung $jabfung)
    {
        //
        return view('pages.jabfung-edit', compact('jabfung'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Jabfung $jabfung)
    {
        //
        $validate = $request->validate([
            'jabatan' => 'required'
        ]);

        Jabfung::firstWhere(['id' => $jabfung->id])->update($validate);
        return redirect('/jabfung')->with('success', 'Data Jabatan Fungsional berhasil diubah');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Jabfung $jabfung)
    {
        //
        Jabfung::firstWhere(['id' => $jabfung->id])->delete();
        return redirect('/jabfung')->with('success', 'Data Jabatan Fungsional berhasil dihapus');
    }
}
