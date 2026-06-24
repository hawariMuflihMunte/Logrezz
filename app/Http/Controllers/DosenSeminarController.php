<?php

namespace App\Http\Controllers;

use App\Models\DosenSeminar;
use App\Models\JadwalSeminar;
use App\Models\KategoriNilai;
use App\Models\NilaiSeminar;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DosenSeminarController extends Controller
{
    public function index()
    {
        $dosen = Auth::user()->dosen->nidn;
        // $peserta = DosenSeminar::where('dosen_nidn', $dosen)
        //     ->whereBetween('tanggal', [Carbon::today(), Carbon::today()->addDays(3)])
        //     ->get();
        $peserta = DosenSeminar::where(['dosen_nidn' => $dosen, 'selesai' => '0'])->get();

        $jadwal = [];

        foreach ($peserta as $key) {
            // dd($key->mahasiswa);
            // $cekJadwal = JadwalSeminar::firstWhere(['id' => $key->jadwal_id]);
            $button = false;
            if ($key->peserta->status == '' && substr($key->tanggal, 0, 10) <= date('Y-m-d')) {
                $button = true;
            }
            $jadwal[] = [
                'peserta_id' => $key->peserta_id,
                'id' => $key->id,
                'nim' => $key->mhs_nim,
                'mahasiswa' => $key->mahasiswa->name,
                'prodi' => $key->mahasiswa->prodi->name,
                'jenis_seminar' => $key->jadwal->jenis_seminar,
                'nilai' => $key->nilai_total,
                // 'judul' => $key->mahasiswa->judulLulus->judul,
                'jadwal' => [
                    'tanggal' => $key->tanggal,
                    'ruang' => $key->ruang
                ],
                'button' => $button,
            ];
            // }
        }
        // dd($jadwal);

        return view('pages.jadwal-dosen', compact('jadwal'));
    }

    public function penilaian(Request $request)
    {
        $peserta = DosenSeminar::firstWhere(['id' => $request->id]);
        $jadwal = JadwalSeminar::firstWhere(['id' => $peserta->jadwal_id]);
        $kategori = KategoriNilai::where('prodi_kode', $jadwal->prodi_kode)->where('jenis_seminar', $jadwal->jenis_seminar)->get();
        // $nilai = $kategori->nilai->where('dosen_peserta_id', $peserta->id)->where('peserta_id', $peserta->peserta_id);
        $nilai = NilaiSeminar::firstWhere(['dosen_peserta_id' => $peserta->id, 'peserta_id' => $peserta->peserta_id]);
        $status = 'create';
        if ($nilai) {
            $status = 'update';
        }

        return view('pages.jadwal-penilaian', compact('jadwal', 'peserta', 'kategori', 'status'));
    }

    public function penilaianAct($status, Request $request)
    {
        // dd($status);
        $nidn = Auth::user()->dosen->nidn;
        $nim = $request->nim;
        $jadwal = JadwalSeminar::firstWhere(['id' => $request->id]);
        $kategori = KategoriNilai::where('prodi_kode', $jadwal->prodi_kode)->where('jenis_seminar', $jadwal->jenis_seminar)->get();
        $dosenSeminar = DosenSeminar::firstWhere(['jadwal_id' => $request->id, 'dosen_nidn' => $nidn, 'mhs_nim' => $nim]);
        // dd($dosenSeminar);


        foreach ($kategori as $key) {
            $rules[$key->slug] = "numeric|required|max:$key->maksimal|min:1";
        }

        $rules['status_lulus'] = "required";
        $rules['komentar'] = "required";

        $customMessages = [
            'required' => 'Nilai wajib diisi',
            'komentar.required' => 'Komentar wajib diisi',
            'status_lulus.required' => 'Status wajib dipilih',
            'max' => 'Nilai tidak boleh melebihi maksimal.',
            'min' => 'Nilai tidak boleh 0.',
            'numeric' => 'Wajib diisi dengan nilai'
        ];

        $request->validate($rules, $customMessages);
        // dd($rules);

        $totalNilai = 0;
        foreach ($kategori as $key) {
            if ($status == 'create') {
                $data = [
                    'nilai_kategori_id' => $key->id,
                    'peserta_id' => $dosenSeminar->peserta_id,
                    'dosen_peserta_id' => $dosenSeminar->id,
                    'mhs_nim' => $dosenSeminar->mhs_nim,
                    'nilai' => $request[$key->slug],
                    'nilai_' => ($key->persentase / 100) * $request[$key->slug]
                ];
                $totalNilai = $totalNilai + $request[$key->slug];
                NilaiSeminar::create($data);
            }

            if ($status == 'update') {
                $data = [
                    'nilai' => $request[$key->slug],
                    'nilai_' => ($key->persentase / 100) * $request[$key->slug]
                ];
                $where = [
                    'nilai_kategori_id' => $key->id,
                    'peserta_id' => $dosenSeminar->peserta_id,
                    'dosen_peserta_id' => $dosenSeminar->id,
                    'mhs_nim' => $dosenSeminar->mhs_nim,
                ];
                $totalNilai = $totalNilai + $request[$key->slug];
                NilaiSeminar::firstWhere($where)->update($data);
            }
        }

        $data = [
            'nilai_total' => $totalNilai,
            'status' => $request->status_lulus,
            'komentar' => $request->komentar
        ];

        // dd($data);

        $message = '';

        if ($status == 'create') {
            $message = 'Penilaian sudah berhasil dilakukan';
        }

        if ($status == 'update') {
            $message = 'Perubahan nilai berhasil disimpan';
        }

        // $dosenSeminar::firstWhere(['id' => $dosenSeminar->id])->update($data);
        $dosenSeminar::where('id', $dosenSeminar->id)->first()->update($data);
        // dd($dosenSeminar);
        return redirect('/dosen/jadwal-seminar')->with('success', $message);
    }

    public function penilaianUpdate(Request $request)
    {
        dd($request->all());
    }
}
