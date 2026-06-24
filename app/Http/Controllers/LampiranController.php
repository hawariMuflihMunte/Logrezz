<?php

namespace App\Http\Controllers;

use App\Models\Lampiran;
use Illuminate\Http\Request;

class LampiranController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $lampiran = Lampiran::all();
        return view('pages.lampiran', compact('lampiran'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('pages.lampiran-add');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validate = $request->validate([
            'name' => 'required',
            'format' => 'required',
            'upload_size' => 'required',
            'status_file' => 'required'
        ]);

        Lampiran::create($validate);
        return redirect('/lampirans')->with('success', 'Data Lampiran berhasil ditambah');
    }

    /**
     * Display the specified resource.
     */
    public function show(Lampiran $lampiran) {}

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Lampiran $lampiran)
    {
        return view('pages.lampiran-edit', compact('lampiran'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Lampiran $lampiran)
    {
        $validate = $request->validate([
            'name' => 'required',
            'format' => 'required',
            'upload_size' => 'required',
            'status_file' => 'required'
        ]);

        // dd(Lampiran::find($lampiran));
        // Lampiran::upda

        Lampiran::where('slug', $lampiran->slug)->update($validate);
        return redirect('/lampirans')->with('success', 'Data Lampiran berhasil diubah');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Lampiran $lampiran)
    {
        //
    }
}
