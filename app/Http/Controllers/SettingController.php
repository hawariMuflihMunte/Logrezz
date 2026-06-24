<?php

namespace App\Http\Controllers;

use App\Models\Jurusan;
use App\Models\JurusanHasKajur;
use App\Models\ProdiHasKaProdi;
use App\Models\ProdiHasKoordinator;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;

class SettingController extends Controller
{
    public function kajur_add(Request $request)
    {
        $validate = $request->validate([
            'jurusan_kode' => 'required',
            'nip' => 'required',
        ]);
        // dd($validate);
        $cek = JurusanHasKajur::firstWhere(['jurusan_kode' => $request->jurusan_kode]);
        // dd($cek);
        if ($cek) {
            $oldKajur = $cek->nip;
            // Remove roles from old kajur
            $user = User::firstWhere(['name' => $oldKajur]);
            $user->removeRole('Ketua Jurusan');
            // update new kajur to dabatase
            $cek->update($validate);
            // Assign role to new kajur
            $user = User::firstWhere(['name' => $request->nip]);
            $user->assignRole('Ketua Jurusan');
        } else {
            JurusanHasKajur::create($validate);
            $user = User::firstWhere(['name' => $request->nip]);
            $user->assignRole('Ketua Jurusan');
        }

        return Redirect::back();
    }

    public function koordinator_add(Request $request)
    {
        $validate = $request->validate([
            'prodi_kode' => 'required',
            'nip' => 'required'
        ]);

        // dd($validate);
        $cek = ProdiHasKoordinator::firstWhere(['prodi_kode' => $request->prodi_kode]);
        // dd($cek);
        if ($cek) {
            $oldKajur = $cek->nip;
            // Remove roles from old kaprodi
            $user = User::firstWhere(['name' => $oldKajur]);
            $user->removeRole('Koordinator TGA');
            // update new kaprodi to database
            $cek->update($validate);
            // Assign roles to new ka prodi
            $user = User::firstWhere(['name' => $request->nip]);
            $user->assignRole('Koordinator TGA');
        } else {
            ProdiHasKoordinator::create($validate);
            $user = User::firstWhere(['name' => $request->nip]);
            $user->assignRole('Koordinator TGA');
        }

        return Redirect::back();
    }
    public function kaprodi_add(Request $request)
    {
        $validate = $request->validate([
            'prodi_kode' => 'required',
            'nip' => 'required'
        ]);

        // dd($validate);
        $cek = ProdiHasKaProdi::firstWhere(['prodi_kode' => $request->prodi_kode]);
        // dd($cek);
        if ($cek) {
            $oldKajur = $cek->nip;
            // Remove roles from old kaprodi
            $user = User::firstWhere(['name' => $oldKajur]);
            $user->removeRole('Ka. Program Studi');
            // update new kaprodi to database
            $cek->update($validate);
            // Assign roles to new ka prodi
            $user = User::firstWhere(['name' => $request->nip]);
            $user->assignRole('Ka. Program Studi');
        } else {
            ProdiHasKaProdi::create($validate);
            $user = User::firstWhere(['name' => $request->nip]);
            $user->assignRole('Ka. Program Studi');
        }

        return Redirect::back();
    }
}
