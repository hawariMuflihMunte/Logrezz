<?php

namespace App\Http\Controllers;

use App\Models\Dosen;
use App\Models\Fakultas;
use App\Models\Jurusan;
use Illuminate\Http\Request;

class JurusanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $jurusan = Jurusan::all();
        return view('pages.jurusan', compact('jurusan'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $fakultas = Fakultas::all();
        return view('pages.jurusan-add', compact('fakultas'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validate = $request->validate([
            'kode' => 'required|unique:jurusans,kode',
            'name' => 'required',
            'fakultas_kode' => 'required'
        ]);

        Jurusan::create($validate);
        return redirect('/jurusan')->with('success', 'Data jurusan berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(Jurusan $jurusan)
    {
        $dosen = Dosen::where('fakultas_kode', $jurusan->fakultas->kode)->get();
        // dd($dosen);
        return view('pages.jurusan-detail', compact('jurusan', 'dosen'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Jurusan $jurusan)
    {
        $fakultas = Fakultas::all();
        return view('pages.jurusan-edit', compact('jurusan', 'fakultas'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Jurusan $jurusan)
    {
        $validate = $request->validate([
            'kode' => 'required',
            'name' => 'required',
            'fakultas_kode' => 'required'
        ]);

        Jurusan::where('slug', $jurusan->slug)->update($validate);
        return redirect('/jurusan')->with('success', 'Data jurusan berhasil diubah');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Jurusan $jurusan)
    {
        //
    }

    public function dataJurusan(Request $request)
    {
        $jurusan = Jurusan::firstWhere(['kode' => $request->kode]);
        return response()->json(['fakultas_kode' => $jurusan->fakultas->kode, 'fakultas_nama' => $jurusan->fakultas->name]);
    }
}
