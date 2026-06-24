<?php

namespace App\Http\Controllers;

use App\Models\Judul;
use App\Models\Mahasiswa;
use App\Models\Pembimbing;
use App\Models\Penguji;
use App\Models\PesertaSeminar;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BimbinganDosenController extends Controller
{
    public function index()
    {
        $nidn =  Auth::user()->dosen->nidn;
        $pembimbing = Pembimbing::where('dosen_nidn', $nidn)->get();
        $penguji = Penguji::where('dosen_nidn', $nidn)->get();
        // dd($penguji);
        $data = [];
        if ($pembimbing) {
            foreach ($pembimbing as $key) {
                $tanggal = '';
                if ($key->mahasiswa->proses_ta != '0') {
                    $peserta = PesertaSeminar::where('mhs_nim', $key->mahasiswa->nim)
                        ->orderBy('tanggal', 'DESC')->first();
                    $tanggal = $peserta->tanggal;
                }
                $pembimbings = [];
                foreach ($key->mahasiswa->pembimbing as $value) {
                    // $pembimbings[] = [
                    //     'dosen' => $value->dosen->name
                    // ];
                    array_push($pembimbings, $value->dosen->name);
                }
                $pengujis = [];
                foreach ($key->mahasiswa->penguji as $value) {
                    // $pengujis[] = [
                    //     'dosen' => $value->dosen->name
                    // ];
                    array_push($pengujis, $value->dosen->name);
                }
                $data[] = [
                    'nim' => $key->mhs_nim,
                    'namaMahasiswa' => $key->mahasiswa->name,
                    'fakultas' => $key->mahasiswa->fakultas->name,
                    'jurusan' => $key->mahasiswa->jurusan->name,
                    'prodi' => $key->mahasiswa->prodi->name,
                    'proses' => $key->mahasiswa->proses_ta,
                    'tanggal' => $tanggal,
                    // 'judul' => $key->mahasiswa->judulLulus->judul,
                    'pembimbing' => [
                        $pembimbings,
                    ],
                    'penguji' => [
                        $pengujis,
                    ],
                ];
            }
        }
        if ($penguji) {
            foreach ($penguji as $key) {
                $tanggal = '';
                if ($key->mahasiswa->proses_ta != '0') {
                    $peserta = PesertaSeminar::where('mhs_nim', $key->mahasiswa->nim)
                        ->orderBy('tanggal', 'DESC')->first();
                    $tanggal = $peserta->tanggal;
                }
                // dd($key->mahasiswa->pembimbing);
                $pembimbings = [];
                foreach ($key->mahasiswa->pembimbing as $value) {
                    // $pembimbings[] = [
                    //     'dosen' => $value->dosen->name
                    // ];
                    array_push($pembimbings, $value->dosen->name);
                }
                $pengujis = [];
                foreach ($key->mahasiswa->penguji as $value) {
                    // $pengujis[] = [
                    //     'dosen' => $value->dosen->name
                    // ];
                    array_push($pengujis, $value->dosen->name);
                }
                $data[] = [
                    'nim' => $key->mhs_nim,
                    'namaMahasiswa' => $key->mahasiswa->name,
                    'fakultas' => $key->mahasiswa->fakultas->name,
                    'jurusan' => $key->mahasiswa->jurusan->name,
                    'prodi' => $key->mahasiswa->prodi->name,
                    'proses' => $key->mahasiswa->proses_ta,
                    'tanggal' => $tanggal,
                    // 'judul' => $key->mahasiswa->judulLulus->judul,
                    'pembimbing' => [
                        $pembimbings
                    ],
                    'penguji' => [
                        $pengujis
                    ],
                ];
            }
        }
        // dd($data);
        usort($data, function ($a, $b) {
            return $a['nim'] <=> $b['nim'];
        });
        // dd($data);
        return view('pages.bimbingan-penguji', compact('data'));
    }

    public function detail(Request $request)
    {
        $nim = $request->nim;
        $mahasiswa = Mahasiswa::firstWhere(['nim' => $nim]);

        $utama = false;

        $username = Auth::user()->dosen->nidn;
        $pembimbingUtama = $mahasiswa->pembimbing->where('jenis', '0')->first();
        // dd($pembimbingUtama->dosen_nidn);
        if ($username === $pembimbingUtama->dosen_nidn) {
            $utama = true;
        }
        // dd($username);

        return view('pages.bimbingan-penguji-detail', compact('mahasiswa', 'utama'));
    }

    public function updateJudulMahasiswa(Request $request)
    {
        $id = $request->id_judul;
        $judul = $request->judul;

        if ($judul == '' || $id == '') {
            return redirect()->back()->with('error', 'Terjadi kesalahan saat proses penyimpanan judul berlangsung');
        }

        Judul::firstWhere(['id' => $id])->update(['judul' => $judul]);
        return redirect()->back()->with('success', 'Judul berhasil diubah');
    }
}
