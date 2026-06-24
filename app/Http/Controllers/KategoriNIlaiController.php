<?php

namespace App\Http\Controllers;

use App\Models\KategoriNilai;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class KategoriNIlaiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $prodi = Auth::user()->koordinator;
        $kategoriNilai = KategoriNilai::where('prodi_kode', $prodi->prodi_kode)->get();
        // dd($kategoriNilai);
        return view('pages.kategori-nilai', compact('kategoriNilai', 'prodi'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        return view('pages.kategori-nilai-add');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $request->validate([
            'jenis_seminar' => 'required',
            'name' => 'required',
            'persentase' => 'required',
            'maksimal' => 'required',
        ]);

        $data = [
            'prodi_kode' => Auth::user()->koordinator->prodi_kode,
            'jenis_seminar' => $request->jenis_seminar,
            'name' => $request->name,
            'persentase' => $request->persentase,
            'maksimal' => $request->maksimal
        ];

        KategoriNilai::create($data);

        return redirect('/koordinator/kategori-nilai')->with('success', 'Data kategori berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(KategoriNilai $kategoriNilai)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(KategoriNilai $kategoriNilai)
    {
        //
        $kategori = $kategoriNilai;
        return view('pages.kategori-nilai-edit', compact('kategori'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, KategoriNilai $kategoriNilai)
    {
        //
        $validate = $request->validate([
            'jenis_seminar' => 'required',
            'name' => 'required',
            'persentase' => 'required',
            'maksimal' => 'required',
        ]);

        KategoriNilai::where(['slug' => $kategoriNilai->slug])->update($validate);
        return redirect('/koordinator/kategori-nilai')->with('success', 'Data Kategori Nilai berhasil diubah!!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(KategoriNilai $kategoriNilai)
    {
        //
    }
}
