<?php

namespace App\Http\Controllers;

use App\Models\Jurusan;
use App\Models\Dosen;
use App\Models\Jabfung;
use App\Models\PangkatGolongan;
use App\Models\Pembimbing;
use App\Models\Penguji;
use App\Models\Prodi;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class DosenController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $dosen = Dosen::all();

        return view('pages.dosen', compact('dosen'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $jurusan = Jurusan::all();
        $prodi = Prodi::all();
        $jabfung = Jabfung::all();
        $pangkatGolongan = PangkatGolongan::all();

        return view('pages.dosen-add', compact('jurusan', 'prodi', 'jabfung', 'pangkatGolongan'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

        $data = $request->validate([
            'nidn' => 'required|unique:dosens,nidn',
            'pangkatgolongan_id' => 'required',
            'jabfung_id' => 'required',
            'nip' => 'required|unique:dosens,nip',
            'name' => 'required',
            'no_hp' => 'required',
            'email' => 'required|unique:dosens,email',
            'fakultas_kode' => 'required',
            'jurusan_kode' => 'required',
            'prodi_kode' => 'required',
        ]);

        Dosen::create($data);

        $user = User::create([
            'name' => $data['nip'],
            'email' => $data['email'],
            'password' => Hash::make('12345678'),
            'avatar' =>  'dosen-default.png',
        ]);
        $user->assignRole('Dosen');

        return redirect('/dosen')->with(['success' => 'Berhasil menambahkan data dosen']);
    }

    /**
     * Display the specified resource.
     */
    public function show(Dosen $dosen)
    {
        $jurusan = Jurusan::all();
        $prodi = Prodi::all();

        return view('pages.dosen-detail', compact('jurusan', 'prodi', 'dosen'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Dosen $dosen)
    {
        $jurusan = Jurusan::all();
        $prodi = Prodi::all();
        $jabfung = Jabfung::all();
        $pangkatGolongan = PangkatGolongan::all();


        return view('pages.dosen-edit', compact('jurusan', 'prodi', 'dosen', 'jabfung', 'pangkatGolongan'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Dosen $dosen)
    {
        $data = [
            // 'nip' => 'required',
            'pangkatgolongan_id' => 'required',
            'jabfung_id' => 'required',
            'name' => 'required',
            'no_hp' => 'required',
            // 'email' => 'required',
            'fakultas_kode' => 'required',
            'jurusan_kode' => 'required',
            'prodi_kode' => 'required',
        ];

        if ($dosen->nidn != $request->nidn) {
            $data['nidn'] = 'required|unique:dosens,nidn';
        }

        if ($dosen->nip != $request->nip) {
            $data['nip'] = 'required|unique:dosens,nip';
        }

        if ($dosen->email != $request->email) {
            $data['email'] = 'required|unique:dosens,email';
        }

        $data = $request->validate($data);

        Dosen::where(['slug' => $dosen->slug])->update($data);
        User::firstWhere('email', $dosen->email)->update([
            'name' => $data['nidn'] ?? $dosen->nidn,
            'email' => $data['email'],
        ]);

        return redirect('/dosen')->with(['success' => 'Berhasil memperbarui data dosen']);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Dosen $dosen)
    {
        Dosen::where(['slug' => $dosen->slug])->delete();
        return redirect('/dosen')->with(['success' => 'Berhasil menghapus data dosen']);
    }

    public function getDosen(Request $request)
    {
        if ($request->prodi != '-') {
            $dosen = Dosen::where('prodi_kode', $request->prodi)->get();
            $dataDosen = [];

            foreach ($dosen as $key) {
                $pembimbingCount = Pembimbing::where('status_bayar', '1')
                    ->where('dosen_nidn', $key->nidn)
                    ->count();
                $pengujiCount = Penguji::where('status_bayar', '1')
                    ->where('dosen_nidn', $key->nidn)
                    ->count();

                $dataDosen[] = [
                    'nidn' => $key->nidn,
                    'name' => $key->name,
                    'fakultas' => $key->fakultas->name,
                    'jumlahBayar' => $pembimbingCount + $pengujiCount,
                    'prodi' => $key->prodi->name,
                    'slug' => $key->slug
                ];
            }
            return json_encode($dataDosen);
        }

        if ($request->fakultas != '-') {
            $dosen = Dosen::where('fakultas_kode', $request->fakultas)->get();
            $dataDosen = [];

            foreach ($dosen as $key) {
                $pembimbingCount = Pembimbing::where('status_bayar', '1')
                    ->where('dosen_nidn', $key->nidn)
                    ->count();
                $pengujiCount = Penguji::where('status_bayar', '1')
                    ->where('dosen_nidn', $key->nidn)
                    ->count();

                $dataDosen[] = [
                    'nidn' => $key->nidn,
                    'name' => $key->name,
                    'fakultas' => $key->fakultas->name,
                    'jumlahBayar' => $pembimbingCount + $pengujiCount,
                    'prodi' => $key->prodi->name,
                    'slug' => $key->slug
                ];
            }
            return json_encode($dataDosen);
        }

        $dosen = Dosen::all();
        $dataDosen = [];

        foreach ($dosen as $key) {
            $pembimbingCount = Pembimbing::where('status_bayar', '1')
                ->where('dosen_nidn', $key->nidn)
                ->count();
            $pengujiCount = Penguji::where('status_bayar', '1')
                ->where('dosen_nidn', $key->nidn)
                ->count();

            $dataDosen[] = [
                'nidn' => $key->nidn,
                'name' => $key->name,
                'fakultas' => $key->fakultas->name,
                'jumlahBayar' => $pembimbingCount + $pengujiCount,
                'prodi' => $key->prodi->name,
                'slug' => $key->slug
            ];
        }
        return json_encode($dataDosen);
    }
}
