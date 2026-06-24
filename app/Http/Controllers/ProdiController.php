<?php

namespace App\Http\Controllers;

use App\Models\Dosen;
use App\Models\Jurusan;
use App\Models\Prodi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProdiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $prodi = Prodi::all();
        return view('pages.prodi', compact('prodi'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $jurusan = Jurusan::all();
        return view('pages.prodi-add', compact('jurusan'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validate = $request->validate([
            'kode' => 'required|unique:prodis,kode',
            'name' => 'required',
            'jurusan_kode' => 'required',
            'fakultas_kode' => 'required'
        ]);
        Prodi::create($validate);
        return redirect('/prodi')->with('success', 'Data Program Studi berhasil ditambah');
    }

    /**
     * Display the specified resource.
     */
    public function show(Prodi $prodi)
    {
        $kajurs = DB::table('jurusan_has_kajurs')
            ->select('nip')
            ->pluck('nip');

        $dosen = DB::table('dosens')
            ->whereNotIn('nip', $kajurs)
            ->where('prodi_kode', $prodi->kode)
            ->get();

        return view('pages.prodi-detail', compact('dosen', 'prodi'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Prodi $prodi)
    {
        $jurusan = Jurusan::all();
        return view('pages.prodi-edit', compact('jurusan', 'prodi'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Prodi $prodi)
    {
        $rules = [
            // 'kode' => 'required|unique:prodis,kode',
            'name' => 'required',
            'jurusan_kode' => 'required',
            'fakultas_kode' => 'required'
        ];
        if ($prodi->kode != $request->kode) {
            $rules['kode'] = 'required|unique:prodis,kode';
        }
        $validate = $request->validate($rules);
        // Prodi::create($validate);
        Prodi::where('slug', $prodi->slug)->update($validate);
        return redirect('/prodi')->with('success', 'Data Program Studi berhasil ditambah');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Prodi $prodi)
    {
        //
    }

    public function getProdi(Request $request)
    {
        $prodi = Prodi::where('fakultas_kode', $request->fakultas)->get();
        return json_encode($prodi);
    }

    public function dataProdi(Request $request)
    {
        $prodi = Prodi::firstWhere(['kode' => $request->kode]);
        return response()->json(['fakultas_kode' => $prodi->fakultas->kode, 'fakultas_nama' => $prodi->fakultas->name, 'jurusan_kode' => $prodi->jurusan->kode, 'jurusan_nama' => $prodi->jurusan->name]);
    }
}
