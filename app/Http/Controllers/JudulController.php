<?php

namespace App\Http\Controllers;

use App\Models\Dosen;
use App\Models\Judul;
use App\Models\Mahasiswa;
use App\Models\Pembimbing;
use App\Models\PesertaSeminar;
use App\Models\TahunAkademik;
use GuzzleHttp\Client;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class JudulController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // $nim = '150170043'; //ganti data dari Auth::user()
        $nim = Auth::user()->name;
        $judul = Judul::where('mhs_nim', $nim)->get();
        return view('pages.judul', compact('judul'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // $nim = '150170043';
        $nim = Auth::user();

        $cek = Judul::firstWhere(['status' => '1', 'mhs_nim' => $nim->name]);
        if ($cek != null) {
            return redirect('/judul')->with('error', 'Judul anda sudah di setujui, tidak bisa menambah judul!!');
        }
        return view('pages.judul-add', compact('nim'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validate = $request->validate([
            'judul' => 'required',
            'mhs_nim' => 'required',
            'prodi_kode' => 'required'
        ]);

        Judul::create($validate);
        return redirect('/judul')->with('success', 'Judul berhasil ditambah');
    }

    /**
     * Display the specified resource.
     */
    public function show(Judul $judul)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Judul $judul)
    {
        $nim = Auth::user();
        $cek = Judul::firstWhere(['status' => '1', 'mhs_nim' => $nim->name]);
        // dd($cek);
        if ($cek != null) {
            return redirect('/judul')->with('error', 'Judul anda sudah di setujui, tidak bisa merubah judul!!');
        }
        return view('pages.judul-edit', compact('judul', 'nim'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Judul $judul)
    {
        // dd($judul->slug);
        $validate = $request->validate([
            'judul' => 'required',
            'mhs_nim' => 'required',
            'prodi_kode' => 'required'
        ]);

        Judul::where('slug', $judul->slug)->update($validate);
        return redirect('/judul')->with('success', 'Judul berhasil diubah');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Judul $judul)
    {
        $nim = Auth::user();
        $cek = Judul::firstWhere(['status' => '1', 'mhs_nim' => $nim->name]);
        if ($cek != null) {
            return redirect('/judul')->with('error', 'Judul anda sudah di setujui, tidak bisa menghapus judul!!');
        }
        Judul::firstWhere(['slug' => $judul->slug])->delete();
        return redirect('/judul')->with('success', 'Judul berhasil dihapus');
    }

    public function pengajuanJudul(Request $request)
    {
        $role = $request->role;
        $mahasiswa = [];
        if ($role == 'kajur') {
            $jurusan = Auth::user()->dosen->kajur->jurusan_kode;
            $dataMahasiswa = Mahasiswa::where('jurusan_kode', $jurusan)->where('proses_ta', '0')->get();
        } elseif ($role == 'kaprodi') {
            $prodi = Auth::user()->dosen->kaprodi->prodi_kode;
            $dataMahasiswa = Mahasiswa::where('prodi_kode', $prodi)->where('proses_ta', '0')->get();
        } else {
            return redirect('/auth-404-basic');
        }
        foreach ($dataMahasiswa as $key) {
            if ($key->judul->count() != 0) {
                array_push($mahasiswa, [
                    'name' => $key->name,
                    'nim' => $key->nim,
                    'jurusan' => $key->jurusan->name,
                    'prodi' => $key->prodi->name,
                    'judul' => $key->judul->count(),
                    'judulApprove' => $key->judul->where('status', '1')->count(),
                ]);
            }
        }
        usort($mahasiswa, function ($a, $b) {
            return $a['judulApprove'] <=> $b['judulApprove']; // Sorting ascending
        });
        $dosen = Dosen::all();
        return view('pages.kajur-pengajuan-judul', compact('mahasiswa', 'dosen'));
    }

    public function judulDanPembimbing(Request $request)
    {
        // Mengambil role user aktif
        $role = '';
        if (Auth::user()->hasRole('Ka. Program Studi')) {
            $role = 'kaprodi';
        } elseif (Auth::user()->hasRole('Ketua Jurusan')) {
            $role = 'kajur';
        } else {
            return redirect('/auth-404-basic');
        }

        $dataJudul = Judul::firstWhere(['slug' => $request->judul]);
        $semester = TahunAkademik::firstWhere(['status' => '1']);


        $validate = Validator::make($request->all(), [
            'judul' => 'required',
            'pembimbing_1' => 'required',
            'pembimbing_2' => 'required',
        ], [
            'judul.required' => 'Judul wajib di pilih',
            'pembimbing_1.required' => 'Pembimbing 1 wajib dipilih',
            'pembimbing_2.required' => 'Pembimbing 2 wajib dipilih',
        ]);

        if ($validate->fails()) {
            return redirect("/$role/mahasiswa/pengajuan-judul")->withErrors($validate)
                ->withInput();
        }

        if ($request->pembimbing_1 == $request->pembimbing_2) {
            return redirect("/$role/mahasiswa/pengajuan-judul")->with('error', 'Pembimbing 1 dan Pembimbing 2 tidak boleh sama!!');
        }
        // dd($request->all());
        $pembimbing1 = [
            'judul_id' => $dataJudul->id,
            'mhs_nim' => $dataJudul->mhs_nim,
            'dosen_nidn' => $request->pembimbing_1,
            'jenis' => '0',
            'tanggal_penunjukan' => date('Y-m-d'),
            'semester_id_penunjukan' => $semester->id,
        ];
        Pembimbing::create($pembimbing1);

        $pembimbing2 = [
            'judul_id' => $dataJudul->id,
            'mhs_nim' => $dataJudul->mhs_nim,
            'dosen_nidn' => $request->pembimbing_2,
            'jenis' => '1',
            'tanggal_penunjukan' => date('Y-m-d'),
            'semester_id_penunjukan' => $semester->id,
        ];
        Pembimbing::create($pembimbing2);

        $updateJudul = [
            'status' => '0'
        ];
        Judul::where('mhs_nim', $dataJudul->mhs_nim)->update($updateJudul);

        Judul::firstWhere(['slug' => $request->judul])->update(['status' => '1']);


        return redirect("/$role/mahasiswa/pengajuan-judul")->with('success', 'data Judul dan Pembimbing berhasil di update');
    }

    public function dataJudulByNim(Request $request)
    {
        $nim = $request->nim;
        $judul = Judul::where('mhs_nim', $nim)->get();
        return response()->json($judul);
    }

    public function detailJudul(Request $request)
    {
        $data = [];
        $data['pembimbing'] = [];
        $nim = $request->nim;
        $judul = Judul::firstWhere(['mhs_nim' => $nim, 'status' => '1']);
        $pembimbing = Pembimbing::where('mhs_nim', $nim)->get();
        $data['judul'] = $judul->judul;
        foreach ($pembimbing as $p) {
            array_push($data['pembimbing'], $p->dosen->name);
        }
        // dd($data);
        return response()->json($data);
    }

    public function batalkanJudul(Request $request)
    {
        $cekSeminar = PesertaSeminar::firstWhere(['mhs_nim' => $request->nim_mhs]);
        $cekProses = Mahasiswa::firstWhere(['nim' => $request->nim_mhs]);

        if ($cekSeminar || $cekProses->proses_ta > 0) {
            return redirect()->back()->with('error', 'Pembatalan tidak bisa dilakukan!!!');
        }

        Judul::where('mhs_nim', $request->nim_mhs)->update(['status' => '']);
        Pembimbing::where('mhs_nim', $request->nim_mhs)->delete();

        return redirect()->back()->with('success', 'Persetujuan Judul dan Penugasan pembimbing berhasil di batalkan');
    }

    // fungis untuk mengecek kesamaan judul menggunakan python
    public function kesamaanJudul(Request $request)
    {
        $client = new Client();
        $userInput = $request->input('text');

        // Kirim request ke API Flask yang dibuat dengan Python 
        // port dapat di ganti sesuai kebutuhan
        $response = $client->post('http://localhost:3000/compare', [
            'json' => ['user_input' => $userInput]
        ]);

        // Parsing response dari API Python
        $data = json_decode($response->getBody(), true);

        return response()->json($data);
    }
}
