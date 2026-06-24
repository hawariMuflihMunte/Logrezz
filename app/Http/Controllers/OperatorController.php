<?php

namespace App\Http\Controllers;

use App\Models\Fakultas;
use App\Models\Jurusan;
use App\Models\Operator;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class OperatorController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $operators = Operator::all();

        return view('pages.operator', compact('operators'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $jurusan = Jurusan::all();
        $fakultas = Fakultas::all();

        return view('pages.operator-add', compact('jurusan', 'fakultas'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        /**
         * 77 - Operator Fakultas
         * 88 - Akademik
         * 99 - Keuangan
         */

        $data = $request->validate([
            'nip' => 'required|unique:operators,nip',
            'name' => 'required',
            'no_hp' => 'required',
            'email' => 'required',
            'fakultas_kode' => 'required_unless:jurusan_kode,88,99',
            'jurusan_kode' => 'required',
        ]);

        if ($data['jurusan_kode'] === '88' || $data['jurusan_kode'] === '99') {
            $data['fakultas_kode'] = $data['jurusan_kode'];
        }

        Operator::create($data);

        $user = User::create([
            'name' => $data['nip'],
            'email' => $data['email'],
            'password' => Hash::make('12345678'),
            'avatar' =>  'dosen-default.png',
        ]);

        switch ($request->jurusan_kode) {
            case '77':
                $user->assignRole('Akademik Fakultas');
                break;
            case '88':
                $user->assignRole('Akademik');
                break;
            case '99':
                $user->assignRole('Keuangan');
                break;
            default:
                $user->assignRole('Admin Prodi');
                break;
        }

        return redirect('/operator')->with(['success' => 'Berhasil menambahkan data operator']);
    }

    /**
     * Display the specified resource.
     */
    public function show(Operator $operator)
    {
        $jurusan = Jurusan::all();
        $fakultas = Fakultas::all();

        // dd($jurusan, $operator);

        return view('pages.operator-detail', compact('jurusan', 'operator', 'fakultas'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Operator $operator)
    {
        $jurusan = Jurusan::all();
        $fakultas = Fakultas::all();

        return view('pages.operator-edit', compact('jurusan', 'operator', 'fakultas'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Operator $operator)
    {
        $user = User::firstWhere('email', $operator->email);

        $data = [
            'name' => 'required',
            'no_hp' => 'required',
            'email' => 'required',
            'fakultas_kode' => 'required_unless:jurusan_kode,88,99',
            'jurusan_kode' => 'required',
        ];

        if ($data['jurusan_kode'] === '88' || $data['jurusan_kode'] === '99') {
            $data['fakultas_kode'] = $data['jurusan_kode'];
        }

        if ($operator->nip != $request->nip) {
            $data['nip'] = 'required|unique:operators,nip';
        }

        $data = $request->validate($data);

        $user = User::firstWhere('email', $operator->email);

        // $user->removeRole();
        $user->syncRoles([]);

        switch ($request->jurusan_kode) {
            case '77':
                $user->assignRole('Akademik Fakultas');
                break;
            case '88':
                $user->assignRole('Akademik');
                break;
            case '99':
                $user->assignRole('Keuangan');
                break;
            default:
                $user->assignRole('Admin Prodi');
                break;
        }

        Operator::where(['slug' => $operator->slug])->update($data);
        $user->update([
            'name' => $data['nip'] ?? $operator->nip,
            'email' => $data['email'],
        ]);

        return redirect('/operator')->with(['success' => 'Berhasil memperbarui data operator']);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Operator $operator)
    {
        Operator::firstWhere(['slug' => $operator->slug])->delete();

        return redirect('/operator')->with(['success' => 'Berhasil menghapus data operator']);
    }
}
