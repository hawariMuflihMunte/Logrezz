<?php

namespace App\Http\Controllers;

use App\Models\Dosen;
use App\Models\DosenSeminar;
use App\Models\JadwalSeminar;
use App\Models\Judul;
use App\Models\Lampiran;
use App\Models\LampiranJadwal;
use App\Models\LampiranPeserta;
use App\Models\Pembimbing;
use App\Models\Penguji;
use App\Models\PesertaSeminar;
use App\Models\TahunAkademik;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class PesertaSeminarController extends Controller
{
    //
    public function peserta(Request $request)
    {
        $jadwal = JadwalSeminar::firstWhere(['slug' => $request->slug]);
        // dd($peserta);
        if (Auth::user()->hasRole('Admin Prodi')) {
            $peserta = PesertaSeminar::where('jadwal_id', $jadwal->id)->get();
            return view('pages.jadwal-peserta', compact('jadwal', 'peserta'));
        }

        if (Auth::user()->hasRole('Koordinator TGA')) {
            $peserta = PesertaSeminar::where('jadwal_id', $jadwal->id)->where('status_berkas', '1')->get();
            return view('pages.koordinator-jadwal-peserta', compact('jadwal', 'peserta'));
        }
    }

    public function detailPeserta(Request $request)
    {
        // dd($request->id);
        $peserta = PesertaSeminar::firstWhere(['id' => $request->id]);
        // $lampiran = Lampiran::all();
        $lampiran = LampiranJadwal::where('jadwal_id', $peserta->jadwal_id)->get();
        // dd($peserta);

        foreach ($lampiran as $l) {
            $file = LampiranPeserta::firstWhere(['mhs_nim' => $peserta->mhs_nim, 'jadwal_id' => $peserta->jadwal_id, 'lampiran_id' => $l->id]);

            $lampirans[] = [
                'nama' => $l->lampiran->name,
                'slug' => $l->lampiran->slug,
                'type' => $l->lampiran->format,
                'size' => $l->lampiran->upload_size,
                'file' => ($file->path ?? ''),
                'fileName' => ($file->nama ?? '')
            ];
        }

        $data = [
            'judul' => $peserta->judul->judul,
            'mahasiswa' => $peserta->mahasiswa->name,
            'lampirans' => $lampirans
        ];
        return json_encode($data);
    }

    public function verifikasi(Request $request)
    {
        PesertaSeminar::firstWhere(['id' => $request->id])->update(['status_berkas' => '1']);
        return redirect()->back()->with('success', 'Berhasil melakukan verifikasi peserta!!');
    }

    public function pesertaSeminar(Request $request)
    {
        $peserta = PesertaSeminar::firstWhere(['id' => $request->id]);
        $jadwal = JadwalSeminar::firstWhere(['id' => $peserta->jadwal_id]);

        $data = [
            'mahasiswa' => $peserta->mahasiswa->name,
            'judul' => $peserta->judul->judul,
            'jenis_seminar' => $jadwal->jenis_seminar,
        ];

        if ($jadwal->jenis_seminar == '1') {
            $pembimbing = DB::table('pembimbings')->select('dosen_nidn')->where('mhs_nim', $peserta->mahasiswa->nim)->pluck('dosen_nidn');
            // $dosen = Dosen::all();
            // $dosen = DB::table('dosens')->whereNotIn('nidn', $pembimbing)->get();
            $dosen = Dosen::whereNotIn('nidn', $pembimbing)->get();
            foreach ($dosen as $item) {
                $array[] = [
                    'nidn' => $item->nidn,
                    'name' => $item->name,
                    'penguji' => $item->jumlahDiUji->count()
                ];
            }
            // dd($dosen);
            $data['dosen'] = $array;
        }

        return json_encode($data);
    }

    public function jadwalkanPeserta(Request $request)
    {
        $semester = TahunAkademik::firstWhere(['status' => '1']);
        $peserta = PesertaSeminar::firstWhere(['id' => $request->id]);
        $jadwal = $peserta->seminar;

        //rules untuk form pada modal
        $rules = [
            'ruang' => 'required',
            'tanggal' => 'required'
        ];

        if ($jadwal->jenis_seminar == '1') {
            $rules['penguji_1'] = 'required';
            $rules['penguji_2'] = 'required';
        }

        $validate = Validator::make($request->all(), $rules);
        if ($validate->fails()) {
            return redirect()->back()->withErrors($validate)
                ->withInput();
        }

        if ($request->penguji_1 != '' && $request->penguji_2 != 's') {
            if ($request->penguji_1 == $request->penguji_2) {
                return redirect()->back()->with('error', 'Penguji I dan Penguji II tidak boleh sama!!');
            }
        }

        // dd($pembimbing);

        if ($jadwal->jenis_seminar == '1') {
            $penguji1 = [
                'judul_id' => $peserta->judul_id,
                'mhs_nim' => $peserta->mhs_nim,
                'dosen_nidn' => $request->penguji_1,
                'jenis' => '0',
                'tanggal_penunjukan' => date('Y-m-d'),
                'semester_kode_penunjukan' => $semester->id
            ];
            Penguji::create($penguji1);

            $penguji2 = [
                'judul_id' => $peserta->judul_id,
                'mhs_nim' => $peserta->mhs_nim,
                'dosen_nidn' => $request->penguji_2,
                'jenis' => '1',
                'tanggal_penunjukan' => date('Y-m-d'),
                'semester_kode_penunjukan' => $semester->id
            ];
            Penguji::create($penguji2);
        }

        // tambahkan pembimbing kedalam dosen_seminar
        $pembimbing = Pembimbing::where('mhs_nim', $peserta->mhs_nim)->get();
        foreach ($pembimbing as $p) {
            $data = [
                'jadwal_id' => $jadwal->id,
                'peserta_id' => $peserta->id,
                'judul_id' => $peserta->judul_id,
                'mhs_nim' => $peserta->mhs_nim,
                'dosen_nidn' => $p->dosen_nidn,
                'prodi_kode' => $peserta->mahasiswa->prodi_kode,
                'ruang' => $request->ruang,
                'tanggal' => $request->tanggal,
            ];
            DosenSeminar::create($data);
        }

        // tambahkan penguji kedalam dosen_seminar
        $penguji = Penguji::where('mhs_nim', $peserta->mhs_nim)->get();
        foreach ($penguji as $p) {
            $data = [
                'jadwal_id' => $jadwal->id,
                'peserta_id' => $peserta->id,
                'judul_id' => $peserta->judul_id,
                'mhs_nim' => $peserta->mhs_nim,
                'dosen_nidn' => $p->dosen_nidn,
                'prodi_kode' => $peserta->mahasiswa->prodi_kode,
                'ruang' => $request->ruang,
                'tanggal' => $request->tanggal,
            ];
            DosenSeminar::create($data);
        }
        // dd($penguji2, $penguji1);
        PesertaSeminar::firstWhere(['id' => $peserta->id])->update(['tanggal' => $request->tanggal, 'ruang' => $request->ruang]);

        return redirect()->back()->with('success', 'Penjadwalan Seminar mahasiswa berhasil dilakukan');
    }

    public function getKondisiPeserta(Request $request)
    {
        $jadwal = JadwalSeminar::firstWhere(['id' => $request->jadwal]);

        $sudahFinal = PesertaSeminar::where(['selesai' => '1', 'jadwal_id' => $jadwal->id])->count();

        $belumFinal = PesertaSeminar::where(['selesai' => '0', 'jadwal_id' => $jadwal->id])->get();
        // dd($belumFinal);

        $belumNilai = 0;

        foreach ($belumFinal as $peserta) {
            $nilai = DosenSeminar::firstWhere(['peserta_id' => $peserta->id, 'status' => '']);
            if ($nilai) {
                $belumNilai++;
            }
        }

        $data = [
            'belumNilai' => $belumNilai,
            'belumFinal' => $belumFinal->count(),
            'sudahFinal' => $sudahFinal,
        ];

        return response()->json($data);
    }

    public function getPesertaByKondisi(Request $request)
    {
        $type = $request->type;
        $peserta = PesertaSeminar::where('jadwal_id', $request->jadwal)
            // ->where('status', '')
            ->get();
        $pesertaBelumNilai = [];
        $pesertaSudahNilai = [];
        $pesertaBedaStatus = [];
        $pesertaSudahFinal = [];
        foreach ($peserta as $key) {
            $pembimbing  = [];
            // dd($key->pembimbing);
            foreach ($key->pembimbing as $a) {
                array_push($pembimbing, $a->dosen->name);
            }
            $penguji  = [];
            foreach ($key->penguji as $a) {
                array_push($penguji, $a->dosen->name);
            }

            $belumNilai = DosenSeminar::firstWhere(['peserta_id' => $key->id, 'nilai_total' => 0]);
            $nilai = DosenSeminar::where('peserta_id', $key->id);
            $lulus = $nilai->where('status', '1')->count();
            $tidakLulus = $nilai->where('status', '0')->count();
            // if ($lulus != 0 || $tidakLulus != 0) {
            //     $pesertaBedaStatus[] = [
            //         'nim' => $key->mhs_nim,
            //         'name' => $key->mahasiswa->name,
            //         'pembimbing' => $pembimbing,
            //         'penguji' => $penguji,
            //         'prodi' => $key->mahasiswa->prodi->name,
            //         'status' => 'beda',
            //         'id' => $key->id
            //     ];
            // }
            if ($key->selesai == '1') {
                $pesertaSudahFinal[] = [
                    'nim' => $key->mhs_nim,
                    'name' => $key->mahasiswa->name,
                    'pembimbing' => $pembimbing,
                    'penguji' => $penguji,
                    'prodi' => $key->mahasiswa->prodi->name,
                    'status' => 'beda',
                    'id' => $key->id
                ];
            }
            if ($belumNilai) {
                $pesertaBelumNilai[] = [
                    'nim' => $key->mhs_nim,
                    'name' => $key->mahasiswa->name,
                    'pembimbing' => $pembimbing,
                    'penguji' => $penguji,
                    'prodi' => $key->mahasiswa->prodi->name,
                    'status' => 'belum',
                    'id' => $key->id
                ];
            } elseif ($key->selesai == 0) {
                $pesertaSudahNilai[] = [
                    'nim' => $key->mhs_nim,
                    'name' => $key->mahasiswa->name,
                    'pembimbing' => $pembimbing,
                    'penguji' => $penguji,
                    'prodi' => $key->mahasiswa->prodi->name,
                    'status' => 'sudah',
                    'id' => $key->id
                ];
            }
        }
        if ($type == 'sudah') {
            return response()->json($pesertaSudahNilai);
        }
        if ($type == 'belum') {
            return response()->json($pesertaBelumNilai);
        }
        if ($type == 'final') {
            return response()->json($pesertaSudahFinal);
        }
        // if ($type == 'beda') {
        //     return response()->json($pesertaBedaStatus);
        // }

        return response()->json();
    }

    public function detailBelumNilai(Request $request)
    {
        $peserta = PesertaSeminar::firstWhere(['id' => $request->peserta]);
        $penilai = DosenSeminar::where('peserta_id', $request->peserta)->get();
        $judul = Judul::firstWhere(['mhs_nim' => $peserta->nim, 'status' => '1']);

        // return $penilai;
        // dd($penilai);
        return view('pages.koordinator-detail-belum-nilai', compact('peserta', 'penilai', 'judul'));
    }

    public function detailSudahNilai(Request $request)
    {
        $peserta = PesertaSeminar::firstWhere(['id' => $request->peserta]);
        $penilai = DosenSeminar::where('peserta_id', $request->peserta)->get();
        $judul = Judul::firstWhere(['mhs_nim' => $peserta->nim, 'status' => '1']);

        // return $penilai;
        // dd($penilai);
        return view('pages.koordinator-detail-sudah-nilai', compact('peserta', 'penilai', 'judul'));
    }

    public function detailBedaNilai(Request $request)
    {
        $peserta = PesertaSeminar::firstWhere(['id' => $request->peserta]);
        $penilai = DosenSeminar::where('peserta_id', $request->peserta)->get();
        $judul = Judul::firstWhere(['mhs_nim' => $peserta->nim, 'status' => '1']);

        // return $penilai;
        // dd($penilai);
        return view('pages.koordinator-detail-beda-nilai', compact('peserta', 'penilai', 'judul'));
    }
}
