<?php

namespace App\Http\Controllers;

use App\Models\TahunAkademik;
use Illuminate\Http\Request;

class TahunAkademikController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $tahunAkademik = TahunAkademik::all();
        return view('pages.tahun-akademik', compact('tahunAkademik'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $cek = TahunAkademik::firstWhere(['status' => '1']);
        if ($cek) {
            return redirect('tahun-akademik')->with('error', 'Tahun Akademik hanya bisa aktif satu dalam satu waktu');
        }
        return view('pages.tahun-akademik-add');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validate = $request->validate([
            'name' => 'required',
            'semester' => 'required',
            // 'status' => 'required',
        ]);

        TahunAkademik::create($validate);
        return redirect('/tahun-akademik')->with('success', 'Data Tahun Akademik berhasil ditambah');
    }

    /**
     * Display the specified resource.
     */
    public function show(TahunAkademik $tahunAkademik)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(TahunAkademik $tahunAkademik)
    {
        return view('pages.tahun-akademik-edit', compact('tahunAkademik'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, TahunAkademik $tahunAkademik)
    {
        $validate = $request->validate([
            'name' => 'required',
            'semester' => 'required',
            // 'status' => 'required',
        ]);

        TahunAkademik::find($tahunAkademik->slug)->update($validate);
        return redirect('/tahun-akademik')->with('success', 'Data Tahun Akademik berhasil diubah');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(TahunAkademik $tahunAkademik)
    {
        //
    }
}
