<?php

namespace App\Http\Controllers;

use App\Models\DosenSeminar;
use App\Models\JadwalSeminar;
use App\Models\Judul;
use App\Models\Mahasiswa;
use App\Models\Pembimbing;
use App\Models\PesertaSeminar;
use App\Models\Prodi;
use App\Models\TahunAkademik;
use Carbon\Carbon;
use DateTime;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function mahasiswa()
    {
        $mahasiswa = Auth::user()->mahasiswa;
        // dd($mahasiswa->nim);
        $pembimbing = Pembimbing::where('mhs_nim', $mahasiswa->nim)->get();
        $judul = Judul::firstWhere(['mhs_nim' => $mahasiswa->nim, 'status' => '1']);
        $peserta = PesertaSeminar::where('mhs_nim', $mahasiswa->nim)->get();
        return view('pages.dashboard-mahasiswa', compact('mahasiswa', 'pembimbing', 'judul', 'peserta'));
    }

    public function dosen()
    {
        $dosen = Auth::user()->dosen;
        $bimbinganSelesai = Pembimbing::where('dosen_nidn', $dosen->nidn)
            ->where('status', '1')
            ->count();
        $bimbinganBelum = Pembimbing::where('dosen_nidn', $dosen->nidn)
            ->where('status', '0')
            ->count();
        $bimbingan = Pembimbing::where('dosen_nidn', $dosen->nidn)->get();
        $seminar = DosenSeminar::where('dosen_nidn', $dosen->nidn)->where('selesai', '0')->whereBetween('tanggal', [Carbon::today()->subDays(3), Carbon::today()->addDays(3)])
            ->get();
        // $seminar3Hari = DosenSeminar::

        $data = [];

        foreach ($bimbingan as $key) {
            //lama_bimbingan
            $mulai = new DateTime(substr($key->mahasiswa->tanggal_mulai, 0, 10));
            if ($key->mahasiswa->proses_ta != '3') {
                $selesai = new DateTime(today());
            } else {
                $selesai = new DateTime(substr($key->mahasiswa->tanggal_selesai, 0, 10));
            }
            $interval = $mulai->diff($selesai);
            $lama = $interval->format('%y Tahun, %m Bulan, %d Hari');

            $data[] = [
                'name' => $key->mahasiswa->name,
                'nim' => $key->mhs_nim,
                'proses' => $key->mahasiswa->proses_ta,
                'pembimbing' => $key->mahasiswa->pembimbing,
                'penguji' => $key->mahasiswa->penguji,
                'lama_bimbingan' => $lama
            ];
            usort($data, function ($a, $b) {
                return $b['lama_bimbingan'] <=> $a['lama_bimbingan'];
            });
        }

        return view('pages.dashboard-dosen', compact('dosen', 'bimbinganSelesai', 'bimbinganBelum', 'seminar', 'data'));
    }

    public function kajur()
    {
        $kajur = Auth::user()->kajur;

        $tahunAkademik = TahunAkademik::all();
        $tahunAktif = TahunAkademik::firstWhere(['status' => '1']);
        $tahunAkademik = TahunAkademik::all();
        $tahunAktif = TahunAkademik::firstWhere(['status' => '1']);

        $mahasiswaJudul = Mahasiswa::where('jurusan_kode', $kajur->jurusan_kode)
            ->where('proses_ta', '0')
            ->get();
        $mahasiswaProposal = Mahasiswa::where('jurusan_kode', $kajur->jurusan_kode)
            ->where('proses_ta', '1')
            ->get();
        $mahasiswaHasil = Mahasiswa::where('jurusan_kode', $kajur->jurusan_kode)
            ->where('proses_ta', '2')
            ->get();
        $mahasiswaSidang = Mahasiswa::where('jurusan_kode', $kajur->jurusan_kode)
            ->where('proses_ta', '3')
            ->get();

        $prodiJurusan = Prodi::where(['jurusan_kode' => $kajur->jurusan_kode])->get();
        $mahasiswaAjukanJudul = 0;
        foreach ($prodiJurusan as $key) {
            $data = DB::table('juduls')->distinct('mhs_nim')->where('prodi_kode', $key->kode)->where('status', '')->count();
            $mahasiswaAjukanJudul = $mahasiswaAjukanJudul + $data;
        }

        return view('pages.dashboard-kajur', compact('tahunAkademik', 'tahunAktif', 'mahasiswaJudul', 'mahasiswaProposal', 'mahasiswaHasil', 'mahasiswaSidang', 'mahasiswaAjukanJudul'));
    }

    public function kaprodi()
    {
        $prodi = Auth::user()->dosen->kaprodi;

        $tahunAkademik = TahunAkademik::all();
        $tahunAktif = TahunAkademik::firstWhere(['status' => '1']);

        $mahasiswaJudul = Mahasiswa::where('prodi_kode', $prodi->prodi_kode)
            ->where('proses_ta', '0')
            ->get();
        $mahasiswaProposal = Mahasiswa::where('prodi_kode', $prodi->prodi_kode)
            ->where('proses_ta', '1')
            ->get();
        $mahasiswaHasil = Mahasiswa::where('prodi_kode', $prodi->prodi_kode)
            ->where('proses_ta', '2')
            ->get();
        $mahasiswaSidang = Mahasiswa::where('prodi_kode', $prodi->prodi_kode)
            ->where('proses_ta', '3')
            ->where('semester_id_selesai', $tahunAktif->id)
            ->get();

        $mahasiswaAjukanJudul = DB::table('juduls')->where('prodi_kode', $prodi->prodi_kode)->where('status', '')->distinct();

        return view('pages.dashboard-kaprodi', compact('tahunAkademik', 'tahunAktif', 'mahasiswaJudul', 'mahasiswaProposal', 'mahasiswaHasil', 'mahasiswaSidang', 'mahasiswaAjukanJudul'));
    }

    public function koordinator()
    {
        $koordinatorTga = Auth::user()->dosen;

        $tahunAkademik = TahunAkademik::all();
        $tahunAktif = TahunAkademik::firstWhere(['status' => '1']);

        $mahasiswaJudul = Mahasiswa::where('prodi_kode', $koordinatorTga->prodi_kode)
            ->where('proses_ta', '0')
            ->get();
        $mahasiswaProposal = Mahasiswa::where('prodi_kode', $koordinatorTga->prodi_kode)
            ->where('proses_ta', '1')
            ->get();
        $mahasiswaHasil = Mahasiswa::where('prodi_kode', $koordinatorTga->prodi_kode)
            ->where('proses_ta', '2')
            ->get();
        $mahasiswaSidang = Mahasiswa::where('prodi_kode', $koordinatorTga->prodi_kode)
            ->where('proses_ta', '3')
            ->get();

        $mahasiswaTunggu = PesertaSeminar::where('status_berkas', '1')->where('prodi_kode', $koordinatorTga->prodi_kode)->where('ruang', '')->get();

        return view('pages.dashboard-koordinator', compact('tahunAkademik', 'tahunAktif', 'mahasiswaJudul', 'mahasiswaProposal', 'mahasiswaHasil', 'mahasiswaSidang', 'mahasiswaTunggu'));
    }

    public function akademik()
    {
        $operator = Auth::user()->operator;

        $tahunAkademik = TahunAkademik::all();
        $tahunAktif = TahunAkademik::firstWhere(['status' => '1']);

        $mahasiswaJudul = Mahasiswa::where('fakultas_kode', $operator->fakultas_kode)
            ->where('proses_ta', '0')
            ->get();
        $mahasiswaProposal = Mahasiswa::where('fakultas_kode', $operator->fakultas_kode)
            ->where('proses_ta', '1')
            ->get();
        $mahasiswaHasil = Mahasiswa::where('fakultas_kode', $operator->fakultas_kode)
            ->where('proses_ta', '2')
            ->get();
        $mahasiswaSidang = Mahasiswa::where('fakultas_kode', $operator->fakultas_kode)
            ->where('proses_ta', '3')
            ->get();

        return view('pages.dashboard-akademik', compact('tahunAkademik', 'tahunAktif', 'mahasiswaJudul', 'mahasiswaProposal', 'mahasiswaHasil', 'mahasiswaSidang'));
    }

    // Fungsi untuk melihat detail dari setiap card yang di klik
    public function dashboardDetail(Request $request)
    {
        $card = $request->card;
        $selectCard = $request->selectcard;
        $proses = '';

        switch ($request->selectcard) {
            case 'pangajuan-judul':
                $proses = '0';
                break;
            case 'seminar-proposal':
                $proses = '1';
                break;
            case 'seminar-hasil':
                $proses = '2';
                break;
            case 'sidang-akhir':
                $proses = '3';
                break;

            default:
                $proses = '0';
                break;
        }

        if ($request->key === 'prodi') {
            $mahasiswa = Mahasiswa::where(['prodi_kode' => $request->prodi, 'proses_ta' => $proses])->get();
            return view('pages.detail.per-prodi', compact('mahasiswa', 'card'));
        } elseif ($request->key === 'fakultas') {
            $prodi = Prodi::where('fakultas_kode', $request->fakultas)->get();
            return view('pages.detail.semua-prodi', compact('prodi', 'card', 'selectCard', 'proses'));
        } elseif ($request->key === 'jurusan') {
            $prodi = Prodi::where('jurusan_kode', $request->jurusan)->get();
            return view('pages.detail.semua-prodi', compact('prodi', 'card', 'selectCard', 'proses'));
        }
    }

    public function detailMahasiswa(Request $request)
    {
        $nim = $request->nim;
        $mahasiswa = Mahasiswa::firstWhere(['nim' => $nim]);
        return view('pages.detail.mahasiswa', compact('mahasiswa'));
    }

    public function getBimbinganByStatus(Request $request)
    {
        $dosen = Auth::user()->dosen;
        $status = $request->status;
        if ($status == 'belum-lulus') {
            $mahasiswa = Pembimbing::where('dosen_nidn', $dosen->nidn)
                ->where('status', '0')
                ->get();
        }

        if ($status == 'lulus') {
            $mahasiswa = Pembimbing::where('dosen_nidn', $dosen->nidn)
                ->where('status', '1')
                ->get();
        }
        foreach ($mahasiswa as $key) {
            // Proses Terakhir
            switch ($key->mahasiswa->proses_ta) {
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
            $mulai = new DateTime(substr($key->mahasiswa->tanggal_mulai, 0, 10));
            if ($key->mahasiswa->proses_ta != '3') {
                $selesai = new DateTime(today());
            } else {
                $selesai = new DateTime(substr($key->mahasiswa->tanggal_selesai, 0, 10));
            }
            $interval = $mulai->diff($selesai);
            $lama = $interval->format('%y Tahun, %m Bulan, %d Hari');

            // Pembimbing 
            foreach ($key->mahasiswa->pembimbing as $p) {
                $pembimbing[] = [
                    'name' => $p->dosen->name,
                ];
            }

            // Penguji 
            foreach ($key->mahasiswa->penguji as $p) {
                $penguji[] = [
                    'name' => $p->dosen->name,
                ];
            }

            $data[] = [
                'name' => $key->mahasiswa->name,
                'nim' => $key->mhs_nim,
                'proses' => $proses,
                'pembimbing' => $pembimbing,
                'penguji' => $penguji,
                'lama_bimbingan' => $lama
            ];

            usort($data, function ($a, $b) {
                return $b['lama_bimbingan'] <=> $a['lama_bimbingan'];
            });
        }
        return $data;
    }

    public function getDataKajur(Request $request)
    {
        $kajur = Auth::user()->dosen->kajur;
        $tahun =  $request->tahunAkademik;
        $mahasiswa = [];
        $sedangTga = Mahasiswa::whereNot('proses_ta', '3')->whereNot('proses_ta', '0')->where('jurusan_kode', $kajur->jurusan_kode)->get();
        $lulus = Mahasiswa::where('proses_ta', '3')->where('semester_id_selesai', $tahun)->where('jurusan_kode', $kajur->jurusan_kode)->get();
        $mahasiswa = [
            'sedang' => $sedangTga->count(),
            'lulus' => $lulus->count(),
        ];

        return $mahasiswa;
    }
}
