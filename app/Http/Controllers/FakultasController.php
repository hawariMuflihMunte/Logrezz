<?php

namespace App\Http\Controllers;

use App\Models\Fakultas;
use Illuminate\Http\Request;

class FakultasController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $fakultas = Fakultas::all();
        return view('pages.fakultas', compact('fakultas'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('pages.fakultas-add');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validate = $request->validate([
            'kode' => 'required',
            'name' => 'required',
        ]);

        Fakultas::create($validate);

        return redirect('/fakultas');
    }

    /**
     * Display the specified resource.
     */
    public function show(Fakultas $fakultas)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($slug)
    {
        $fakultas = Fakultas::firstWhere(['slug' => $slug]);
        return view('pages.fakultas-edit', compact('fakultas'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $slug)
    {
        $validate = $request->validate([
            'kode' => 'required',
            'name' => 'required'
        ]);

        Fakultas::firstWhere(['slug' => $slug])->update($validate);

        return redirect('/fakultas');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Fakultas $fakultas)
    {
        //
    }

    public function dataProdiFakultas(Request $request)
    {
        $fakultas = Fakultas::firstWhere(['kode' => $request->kode]);
        $prodi = $fakultas->prodi;

        return response()->json($prodi);
    }
}
