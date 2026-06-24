<?php

namespace App\Http\Controllers;

use App\Models\Jurusan;
use App\Models\Mahasiswa;
use App\Models\PesertaSeminar;
use App\Models\Prodi;
use App\Models\User;
use DateTime;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class MahasiswaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $operator = Auth::user()->operator;
        $mahasiswa = Mahasiswa::all();
        if ($operator) {
            $mahasiswa = Mahasiswa::where('jurusan_kode', $operator->jurusan_kode)->get();
        }

        return view('pages.mahasiswa', compact('mahasiswa'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $operator = Auth::user()->operator;
        $jurusan = Jurusan::all();
        $prodi = Prodi::all();
        if ($operator) {
            $prodi = Prodi::where('jurusan_kode', $operator->jurusan_kode)->get();
        }

        return view('pages.mahasiswa-add', compact('jurusan', 'prodi'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'nim' => 'required|unique:mahasiswas,nim',
            'name' => 'required',
            'no_hp' => 'required',
            'email' => 'required|email',
            'tahun_masuk' => 'required',
            'tanggal_lahir' => 'required',
            'jenis_kelamin' => 'required',
            'fakultas_kode' => 'required',
            'jurusan_kode' => 'required',
            'prodi_kode' => 'required',
        ], [
            'required' => 'This field is required.'
        ]);

        $m = [
            'nim' => $data['nim'],
            'name' => $data['name'],
            'no_hp' => $data['no_hp'],
            'email' => $data['email'],
            'tahun_masuk' => $data['tahun_masuk'],
            'tgl_lahir' => Date('Y-m-d', strtotime($data['tanggal_lahir'])),
            'jenis_kelamin' => $data['jenis_kelamin'],
            'fakultas_kode' => $data['fakultas_kode'],
            'jurusan_kode' => $data['jurusan_kode'],
            'prodi_kode' => $data['prodi_kode'],
        ];

        Mahasiswa::create($m);

        $user = User::create([
            'name' => $data['nim'],
            'email' => $data['email'],
            'password' => Hash::make('12345678'),
            'avatar' => 'user-dummy-img.jpg',
        ]);
        $user->assignRole('Mahasiswa');

        return redirect('/mahasiswa')->with(['success' => 'Berhasil menambahkan data mahasiswa']);
    }

    /**
     * Display the specified resource.
     */
    public function show(Mahasiswa $mahasiswa)
    {
        $jurusan = Jurusan::all();
        $prodi = Prodi::all();

        return view('pages.mahasiswa-detail', compact('mahasiswa', 'jurusan', 'prodi'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Mahasiswa $mahasiswa)
    {
        $operator = Auth::user()->operator;
        $jurusan = Jurusan::all();
        $prodi = Prodi::all();
        if ($operator) {
            $prodi = Prodi::where('jurusan_kode', $operator->jurusan_kode)->get();
        }

        return view('pages.mahasiswa-edit', compact('mahasiswa', 'jurusan', 'prodi'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Mahasiswa $mahasiswa)
    {
        $rules = [
            'name' => 'required',
            'no_hp' => 'required',
            'email' => 'required|email',
            'tahun_masuk' => 'required',
            'tanggal_lahir' => 'required',
            'jenis_kelamin' => 'required',
            'fakultas_kode' => 'required',
            'jurusan_kode' => 'required',
            'prodi_kode' => 'required',
        ];

        if ($request->nim != $mahasiswa->nim) {
            $rules['nim'] = 'required|unique:mahasiswas,nim';
        }

        $data = $request->validate($rules, [
            'required' => 'This field is required.'
        ]);

        $m = [
            'nim' => $data['nim'] ?? $mahasiswa->nim,
            'name' => $data['name'],
            'no_hp' => $data['no_hp'],
            'email' => $data['email'],
            'tahun_masuk' => $data['tahun_masuk'],
            'tgl_lahir' => Date('Y-m-d', strtotime($data['tanggal_lahir'])),
            'jenis_kelamin' => $data['jenis_kelamin'],
            'fakultas_kode' => $data['fakultas_kode'],
            'jurusan_kode' => $data['jurusan_kode'],
            'prodi_kode' => $data['prodi_kode'],
        ];

        Mahasiswa::firstWhere('slug', $mahasiswa->slug)->update($m);

        User::firstWhere('email', $mahasiswa->email)->update([
            'name' => $m['nim'],
            'email' => $m['email'],
        ]);

        return redirect('/mahasiswa')->with(['success' => 'Berhasil memperbarui data mahasiswa']);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Mahasiswa $mahasiswa)
    {
        Mahasiswa::firstWhere(['slug' => $mahasiswa->slug])->delete();

        return redirect('/mahasiswa')->with(['success' => 'Berhasil menghapus data mahasiswa']);
    }

    public function mahasiswaByJurusan()
    {
        $jurusan = Auth::user()->dosen->kajur->jurusan_kode;
        $mahasiswa = Mahasiswa::where('jurusan_kode', $jurusan)->get();
        return view('kajur-mahasiswa', compact('mahasiswa'));
        // dd($mahasiswa);
    }

    public function getDataMahasiswa(Request $request)
    {
        $tahun = $request->tahun;
        $status = $request->status;
        $posisi = $request->posisi;

        if ($status == '3') {
            if ($posisi == 'kajur') {
                $kajur = Auth::user()->dosen->kajur;
                $mahasiswa = Mahasiswa::where('proses_ta', '3')->where('semester_id_selesai', $tahun)->where('jurusan_kode', $kajur->jurusan_kode)->get();
                foreach ($mahasiswa as $key) {
                    // Proses Terakhir
                    switch ($key->proses_ta) {
                        case '1':
                            $proses = 'Seminar Proposal';
                            break;
                        case '2':
                            $proses = 'Seminar Hasil';
                            break;
                        case '3':
                            $proses = 'Sidang Akhir';
                            break;

                        default:
                            $proses = '';
                            break;
                    }

                    //Lama Bimbingan
                    $mulai = new DateTime(substr($key->tanggal_mulai, 0, 10));
                    $selesai = new DateTime(substr($key->tanggal_selesai, 0, 10));
                    $interval = $mulai->diff($selesai);
                    $lama = $interval->format('%y Tahun, %m Bulan, %d Hari');

                    // Pembimbing 
                    foreach ($key->pembimbing as $p) {
                        $pembimbing[] = [
                            'name' => $p->dosen->name,
                        ];
                    }

                    // Penguji 
                    foreach ($key->penguji as $p) {
                        $penguji[] = [
                            'name' => $p->dosen->name,
                        ];
                    }

                    $data[] = [
                        'name' => $key->name,
                        'nim' => $key->nim,
                        'proses' => $proses,
                        'pembimbing' => $pembimbing,
                        'penguji' => $penguji,
                        'lama_bimbingan' => $lama
                    ];
                }
            }
        }
        if ($status != '3') {
            if ($posisi == 'kajur') {
                $kajur = Auth::user()->dosen->kajur;
                $mahasiswa = Mahasiswa::whereNot('proses_ta', '3')->whereNot('proses_ta', '0')->where('jurusan_kode', $kajur->jurusan_kode)->get();
                foreach ($mahasiswa as $key) {
                    // Proses Terakhir
                    switch ($key->proses_ta) {
                        case '1':
                            $proses = 'Seminar Proposal';
                            break;
                        case '2':
                            $proses = 'Seminar Hasil';
                            break;
                        case '3':
                            $proses = 'Sidang Akhir';
                            break;

                        default:
                            $proses = '';
                            break;
                    }

                    //Lama Bimbingan
                    $mulai = new DateTime(substr($key->tanggal_mulai, 0, 10));
                    $selesai = new DateTime(substr($key->tanggal_selesai, 0, 10));
                    $interval = $mulai->diff($selesai);
                    $lama = $interval->format('%y Tahun, %m Bulan, %d Hari');

                    // Pembimbing 
                    foreach ($key->pembimbing as $p) {
                        $pembimbing[] = [
                            'name' => $p->dosen->name,
                        ];
                    }

                    // Penguji 
                    foreach ($key->penguji as $p) {
                        $penguji[] = [
                            'name' => $p->dosen->name,
                        ];
                    }

                    $data[] = [
                        'name' => $key->name,
                        'nim' => $key->nim,
                        'proses' => $proses,
                        'pembimbing' => $pembimbing,
                        'penguji' => $penguji,
                        'lama_bimbingan' => $lama
                    ];
                }
            }
        }

        return $data;
    }

    public function cetakBeritaAcara(Request $request)
    {
        $peserta = PesertaSeminar::firstWhere(['id' => $request->id]);
        return view('pages.cetak-berita-acara', compact('peserta'));
    }

    public function cetakFormNilai(Request $request)
    {
        $peserta = PesertaSeminar::firstWhere(['id' => $request->id]);
        return view('pages.cetak-form-penilaian', compact('peserta'));
    }

    public function cetakMinit(Request $request)
    {
        $peserta = PesertaSeminar::firstWhere(['id' => $request->id]);
        return view('pages.cetak-minit-seminar', compact('peserta'));
    }
}
