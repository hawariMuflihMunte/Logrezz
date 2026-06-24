<?php

namespace App\Http\Controllers;

use App\Models\Dosen;
use App\Models\Judul;
use App\Models\Mahasiswa;
use App\Models\Fakultas;
use App\Models\Prodi;
use App\Models\Penguji;
use App\Models\Pembimbing;
use App\Models\JadwalSeminar;
use App\Models\PesertaSeminar;
use App\Models\TahunAkademik;
use App\Models\Tarif;
use Illuminate\Http\Request;

use function Laravel\Prompts\error;

class AkademikController extends Controller
{
    //Fungsi menampilkan index  
    public function index()
    {
        $dosen = Dosen::all();
        $fakultas = Fakultas::all();
        // $jadwal = JadwalSeminar::all();
        $semester = TahunAkademik::orderBy('id', 'asc')->get();

        return view('pages.list-sidang-akhir', compact('fakultas', 'dosen', 'semester'));
    }
    //Fungsi menampilkan Detai Sidang Akhir
    public function detailSidang(Request $request)
    {
        $jadwal = JadwalSeminar::firstWhere('slug', $request->slug);
        $peserta = PesertaSeminar::where('jadwal_id', $jadwal->id)->get();

        return view('pages.detail-sidang', compact('jadwal', 'peserta'));
    }

    // Fungsi menampilkan List Bayar
    public function jumlahBayar(Request $request)
    {
        $dosen = Dosen::all();
        $fakultas = Fakultas::all();
        $semester = TahunAkademik::orderBy('id', 'asc')->get();

        return view('pages.list-bayar', compact('fakultas', 'semester', 'dosen'));
    }

    // Fungsi menampilkan Detail Bayar
    public function detailBayar(Request $request)
    {
        // dd($request->semester);
        $semester = TahunAkademik::firstWhere('slug', $request->semester);
        // $mahasiswa = Mahasiswa::all();
        $dosen = Dosen::firstWhere('slug', $request->dosen);
        $jadwal = JadwalSeminar::firstWhere('slug', $request->slug);

        // Variabel yang akan dikembalikan oleh json
        $totalBayarPembimbing = '0';
        $totalBayarPenguji = '0';

        // Ambil Tarif dari set tarif fakultas
        $tarif = Tarif::firstWhere(['fakultas_id' => $dosen->fakultas_kode, 'jabatan_id' => $dosen->jabfung_id, 'pangkatgolongan_id' => $dosen->pangkatgolongan_id]);
        if (!$tarif) {
            $jumlahBayar = 'belum-set';
        } else {
            //menghitung biaya pembimbing utama
            $jumlahpembimbingUtama = Pembimbing::where('dosen_nidn', $dosen->nidn)
                ->where('status_bayar', '0')
                ->where('semester_id_selesai', $semester->id)
                ->where('jenis', '0')
                ->count();
            $pembimbingUtama = $tarif->tarif_pembimbing_utama * $jumlahpembimbingUtama;

            //menghitung biaya pembimbing pendamping
            $jumlahpembimbingPendamping = Pembimbing::where('dosen_nidn', $dosen->nidn)
                ->where('status_bayar', '0')
                ->where('semester_id_selesai', $semester->id)
                ->where('jenis', '1')
                ->count();
            $pembimbingPendamping = $tarif->tarif_pembimbing_pendamping * $jumlahpembimbingPendamping;

            // Menghitung biaya penguji 1
            $jumlahPenguji1 = Penguji::where('dosen_nidn', $dosen->nidn)
                ->where('status_bayar', '0')
                ->where('semester_kode_selesai', $semester->id)
                ->where('jenis', '0')
                ->count();
            $penguji1 = $tarif->tarif_penguji_1 * $jumlahPenguji1;

            // Menghitung biaya penguji 2
            $jumlahPenguji2 = Penguji::where('dosen_nidn', $dosen->nidn)
                ->where('status_bayar', '0')
                ->where('semester_kode_selesai', $semester->id)
                ->where('jenis', '1')
                ->count();
            $penguji2 = $tarif->tarif_penguji_1 * $jumlahPenguji2;

            $totalBayarPembimbing = $pembimbingUtama + $pembimbingPendamping;
            $totalBayarPenguji = $penguji1 + $penguji2;
            $jumlahBayar = $totalBayarPembimbing + $totalBayarPenguji;
        }


        return view('pages.detail-bayar ', compact('dosen', 'jumlahBayar', 'semester'));
    }

    //  fungsi untuk menampilkan data mahasiswa pada menu detail-bayar
    public function getMahasiswaListBayar(Request $request)
    {
        $statusDosen = $request->status_dosen;
        $semester = $request->semester;
        $nidn = $request->nidn;
        // dd($statusDosen);

        $data = [];

        if ($statusDosen == '0') {
            $pembimbing = Pembimbing::where('dosen_nidn', $nidn)
                ->where('status_bayar', '0')
                ->where('semester_id_selesai', $semester)
                ->get();
            foreach ($pembimbing as $key) {
                $data[] = [
                    'name' => $key->mahasiswa->name,
                    'nim' => $key->mahasiswa->nim,
                    'judul' => $key->mahasiswa->judulLulus->judul,
                    'status' => 'Selesai',
                    'dosen' => $nidn
                ];
            }
            return response()->json($data);
        }

        if ($statusDosen == '1') {
            $penguji = Penguji::where('dosen_nidn', $nidn)
                ->where('status_bayar', '0')
                ->where('semester_kode_selesai', $semester)
                ->get();

            foreach ($penguji as $key) {
                $data[] = [
                    'name' => $key->mahasiswa->name,
                    'nim' => $key->mahasiswa->nim,
                    'judul' => $key->mahasiswa->judulLulus->judul,
                    'status' => 'Selesai',
                    'dosen' => $nidn
                ];
            }

            return response()->json($data);
        }
    }

    // Fungsi Menampilkan List Dosen Pembimbing
    public function listDospem(Request $request)
    {
        $semester = TahunAkademik::orderBy('id', 'asc')->get();
        $pembimbings = Pembimbing::all();
        $fakultas = Fakultas::all();

        $dosen = Dosen::all();

        return view('pages.list-dospem', compact('dosen', 'fakultas', 'semester'));
    }

    // Fungsi Filter Data List Dosen Pembimbing
    public function getListDospem(Request $request)
    {

        $prodi = $request->prodi;
        $fakultas = $request->fakultas;
        $semester = $request->semester;
        $dataSemester = TahunAkademik::firstWhere(['id' => $semester]);
        // $dosens = [];

        $dataDosen = [];

        if ($prodi != '-') {
            $dosen = Dosen::where('prodi_kode', $prodi)->get();

            foreach ($dosen as $key) {
                $selesai = Pembimbing::where('dosen_nidn', $key->nidn)
                    ->where('status', '1')
                    ->where('semester_id_selesai', $semester)
                    ->count();
                $belum = Pembimbing::where('dosen_nidn', $key->nidn)
                    ->where('status', '0')
                    // ->where('semester_id_selesai', $semester)
                    ->count();
                $dataDosen[] = [
                    'nidn' => $key->nidn,
                    'dosen' => $key->slug,
                    'name' => $key->name,
                    'belumSelesai' => $belum,
                    'sudahSelesai' => $selesai,
                    'prodi' => $key->prodi->name,
                    'semester' => $dataSemester->slug
                ];
            }

            return response()->json($dataDosen);
        }
        if ($fakultas != '-') {
            $dataProdi = Prodi::where('fakultas_kode', $fakultas)->get();
            // dd($dataProdi);

            foreach ($dataProdi as $item) {
                $dosen = Dosen::where('prodi_kode', $item->kode)->get();
                // dd($dosen);
                foreach ($dosen as $key) {
                    // echo "<pre>";
                    // print_r($key->nidn);
                    // echo "</pre>";
                    $selesai = Pembimbing::where('dosen_nidn', $key->nidn)
                        ->where('status', '1')
                        ->where('semester_id_selesai', $semester)
                        ->count();
                    $belum = Pembimbing::where('dosen_nidn', $key->nidn)
                        ->where('status', '0')
                        // ->where('semester_id_selesai', $semester)
                        ->count();
                    $dataDosen[] = [
                        'nidn' => $key->nidn,
                        'dosen' => $key->slug,
                        'name' => $key->name,
                        'belumSelesai' => $belum,
                        'sudahSelesai' => $selesai,
                        'prodi' => $key->prodi->name,
                        'semester' => $dataSemester->slug
                    ];
                }
            }

            return response()->json($dataDosen);
        }

        $dosen = Dosen::all();

        foreach ($dosen as $key) {
            $selesai = Pembimbing::where('dosen_nidn', $key->nidn)
                ->where('status', '1')
                ->where('semester_id_selesai', $semester)
                ->count();
            $belum = Pembimbing::where('dosen_nidn', $key->nidn)
                ->where('status', '0')
                // ->where('semester_id_selesai', $semester)
                ->count();
            $dataDosen[] = [
                'nidn' => $key->nidn,
                'dosen' => $key->slug,
                'name' => $key->name,
                'belumSelesai' => $belum,
                'sudahSelesai' => $selesai,
                'prodi' => $key->prodi->name,
                'semester' => $dataSemester->slug
            ];
        }

        return response()->json($dataDosen);
    }


    // Fungsi Menampilkan Detail Dosen Pembimbing
    public function detailDospem(Request $request)
    {
        $dosen = Dosen::firstWhere(['slug' => $request->dosen]);
        $semester = TahunAkademik::firstWhere(['slug' => $request->semester]);

        return view('pages.detail-dospem', compact('dosen', 'semester'));
    }

    //fungsi menampilkan list mahasiswa pada detail bimbingan
    public function getListBimbingan(Request $request)
    {
        // dd($request)
        $semester = $request->semester;
        $dosen = $request->nidn;
        $status = $request->statusMahasiswa;
        $mahasiswa = [];

        if ($status == '1') {
            $selesai = Pembimbing::where('status', '1')
                ->where('semester_id_selesai', $semester)
                ->where('dosen_nidn', $dosen)
                ->get();

            foreach ($selesai as $key) {
                $mahasiswa[] = [
                    'nim' => $key->mhs_nim,
                    'name' => $key->mahasiswa->name,
                    'judul' => $key->mahasiswa->judulLulus->judul,
                    'proses' => 'Sidang Akhir',
                    'status_bimbingan' => 'Pembimbing'
                ];
            }

            return response()->json($mahasiswa);
        }

        if ($status == '0') {
            $selesai = Pembimbing::where('status', '0')
                // ->where('semester_id_selesai', $semester)
                ->where('dosen_nidn', $dosen)
                ->get();
            foreach ($selesai as $key) {
                switch ($key->mahasiswa->proses_ta) {
                    case '1':
                        $proses = 'Seminar Proposal';
                        break;
                    case '2':
                        $proses = 'Seminar Proposal';
                        break;

                    default:
                        $proses = 'Pengajuan Judul';
                        break;
                }
                $mahasiswa[] = [
                    'nim' => $key->mhs_nim,
                    'name' => $key->mahasiswa->name,
                    'judul' => $key->mahasiswa->judulLulus->judul,
                    'proses' => $proses,
                    'status_bimbingan' => 'Pembimbing'
                ];
            }

            return response()->json($mahasiswa);
        }
    }

    // FILTER
    // Fungsi Menampilkan List Mahasiswa Sedang Tugas Akhir
    public function sedangTa(Request $request)
    {
        // $dosen = Dosen::all();
        $fakultas = Fakultas::all();
        // $mahasiswa = Mahasiswa::all();
        // $semester = TahunAkademik::orderBy('id', 'asc')->get();

        return view('pages.list-sedang-ta', compact('fakultas'));
    }


    public function getDataSidang(Request $request)
    {
        // dd($request->all());
        $fakultas = $request->fakultas;
        $prodi = $request->prodi;
        $semester = $request->semester;
        $data = [];

        if ($prodi != '-') {
            $sidang = JadwalSeminar::where('jenis_seminar', '3')
                ->where('prodi_kode', $prodi)
                ->where('semester_kode', $semester)
                ->get();
            foreach ($sidang as $key) {
                $data[] = [
                    'semester' => $key->semester->semester . ' ' . $key->semester->name,
                    'jenis' => 'Sidang Akhir',
                    'tgl_buka' => \App\Helpers\DateHelper::formatTanggalIndonesia($key->tgl_buka, 'EEEE, d MMMM yyyy'),
                    'tgl_tutup' => \App\Helpers\DateHelper::formatTanggalIndonesia($key->tgl_tutup, 'EEEE, d MMMM yyyy'),
                    'prodi' => $key->prodi->name,
                    'jadwal' => $key->slug
                ];
            }

            return response()->json($data);
        }

        if ($fakultas != '-') {
            $dataProdi = Prodi::where('fakultas_kode', $fakultas)->get();

            foreach ($dataProdi as $key) {
                // dd($key->kode);
                $sidang = JadwalSeminar::where('jenis_seminar', '3')
                    ->where('prodi_kode', $key->kode)
                    ->where('semester_kode', $semester)
                    ->get();

                foreach ($sidang as $item) {
                    $data[] = [
                        'semester' => $item->semester->semester . ' ' . $item->semester->name,
                        'jenis' => 'Sidang Akhir',
                        'tgl_buka' => \App\Helpers\DateHelper::formatTanggalIndonesia($item->tgl_buka, 'EEEE, d MMMM yyyy'),
                        'tgl_tutup' => \App\Helpers\DateHelper::formatTanggalIndonesia($item->tgl_tutup, 'EEEE, d MMMM yyyy'),
                        'prodi' => $item->prodi->name,
                        'jadwal' => $item->slug
                    ];
                }
            }

            return response()->json($data);
        }

        $sidang = JadwalSeminar::where('jenis_seminar', '3')
            // ->where('prodi_kode', $key->prodi_kode)
            ->where('semester_kode', $semester)
            ->get();

        foreach ($sidang as $item) {
            $data[] = [
                'semester' => $item->semester->semester . ' ' . $item->semester->name,
                'jenis' => 'Sidang Akhir',
                'tgl_buka' => \App\Helpers\DateHelper::formatTanggalIndonesia($item->tgl_buka, 'EEEE, d MMMM yyyy'),
                'tgl_tutup' => \App\Helpers\DateHelper::formatTanggalIndonesia($item->tgl_tutup, 'EEEE, d MMMM yyyy'),
                'prodi' => $item->prodi->name,
                'jadwal' => $item->slug
            ];
        }

        return response()->json($data);
    }

    // Fungsi Menampilkan Detail Mahasiswa Sedang Tugas Akhir
    public function detailSedangTa(Request $request)
    {
        $mahasiswa = Mahasiswa::firstWhere('slug', $request->mahasiswa);
        $pembimbing = Pembimbing::where('mhs_nim', $mahasiswa->nim)->get();
        $judul = Judul::firstWhere(['mhs_nim' => $mahasiswa->nim, 'status' => '1']);
        $peserta = PesertaSeminar::where('mhs_nim', $mahasiswa->nim)->get();

        return view('pages.detail-sedang-ta', compact('mahasiswa', 'judul', 'pembimbing', 'peserta'));
    }


    // Fungsi Menampilkan List Mahasiswa Selesai Tugas Akhir
    public function selesaiTa(Request $request)
    {
        $dosen = Dosen::all();
        $fakultas = Fakultas::all();
        $mahasiswa = Mahasiswa::all();
        // $semester = TahunAkademik::orderBy('id', 'asc')->get();

        return view('pages.list-selesai-ta', compact('fakultas', 'dosen', 'mahasiswa'));
    }

    // Fungsi Menampilkan Detail Mahasiswa Selesai Tugas Akhir
    public function detailSelesaiTa(Request $request)
    {
        $mahasiswa = Mahasiswa::firstWhere('slug', $request->mahasiswa);
        $pembimbing = Pembimbing::where('mhs_nim', $mahasiswa->nim)->get();
        $judul = Judul::firstWhere(['mhs_nim' => $mahasiswa->nim, 'status' => '1']);
        $peserta = PesertaSeminar::where('mhs_nim', $mahasiswa->nim)->get();

        return view('pages.detail-selesai-ta', compact('mahasiswa', 'judul', 'pembimbing', 'peserta'));
    }

    // Fungsi Filter untuk data halaman List Sidang
    public function getDosenListSidang(Request $request)
    {
        $dosen = Dosen::where('prodi_kode', $request->prodi)->get();
        $dataDosen = [];

        foreach ($dosen as $key) {
            $dataDosen[] = [
                'semester' => $key->semester,
                'jenis_seminar' => $key->jenis_seminar,
                'tgl_buka' => $key->tgl_buka,
                'tgl_buka' => $key->tgl_tutup,
                'prodi' => $key->prodi->name
            ];
        }
        // dd($request->all());

        return response()->json($dataDosen);
    }

    // Fungsi Filter Untuk data halaman List Bayar
    public function getDosenListBayar(Request $request)
    {
        $fakultas = $request->fakultas;
        $prodi = $request->prodi;
        $semester = $request->semester;
        $dataSemester = TahunAkademik::firstWhere(['id' => $semester]);
        $dataDosen = [];

        if ($prodi != '-') {
            $dosen = Dosen::where('prodi_kode', $prodi)->get();
            foreach ($dosen as $key) {
                // Variabel yang akan dikembalikan oleh json
                $totalBayarPembimbing = '0';
                $totalBayarPenguji = '0';

                // Ambil Tarif dari set tarif fakultas
                $tarif = Tarif::firstWhere(['fakultas_id' => $key->fakultas_kode, 'jabatan_id' => $key->jabfung_id, 'pangkatgolongan_id' => $key->pangkatgolongan_id]);
                if (!$tarif) {
                    $totalBayarPembimbing = '<div class="text-danger"><span class="ri-alert-fill"> </span>Tidak Dapat dihitung</div>';
                    $totalBayarPenguji = '<div class="text-danger"><span class="ri-alert-fill"> </span>Tidak Dapat dihitung</div>';
                } else {
                    //menghitung biaya pembimbing utama
                    $jumlahpembimbingUtama = Pembimbing::where('dosen_nidn', $key->nidn)
                        ->where('status_bayar', '0')
                        ->where('semester_id_selesai', $semester)
                        ->where('jenis', '0')
                        ->count();
                    $pembimbingUtama = $tarif->tarif_pembimbing_utama * $jumlahpembimbingUtama;

                    //menghitung biaya pembimbing pendamping
                    $jumlahpembimbingPendamping = Pembimbing::where('dosen_nidn', $key->nidn)
                        ->where('status_bayar', '0')
                        ->where('semester_id_selesai', $semester)
                        ->where('jenis', '1')
                        ->count();
                    $pembimbingPendamping = $tarif->tarif_pembimbing_pendamping * $jumlahpembimbingPendamping;

                    // Menghitung biaya penguji 1
                    $jumlahPenguji1 = Penguji::where('dosen_nidn', $key->nidn)
                        ->where('status_bayar', '0')
                        ->where('semester_kode_selesai', $semester)
                        ->where('jenis', '0')
                        ->count();
                    $penguji1 = $tarif->tarif_penguji_1 * $jumlahPenguji1;

                    // Menghitung biaya penguji 2
                    $jumlahPenguji2 = Penguji::where('dosen_nidn', $key->nidn)
                        ->where('status_bayar', '0')
                        ->where('semester_kode_selesai', $semester)
                        ->where('jenis', '1')
                        ->count();
                    $penguji2 = $tarif->tarif_penguji_1 * $jumlahPenguji2;

                    $totalBayarPembimbing = $pembimbingUtama + $pembimbingPendamping;
                    $totalBayarPenguji = $penguji1 + $penguji2;
                }
                $dataDosen[] = [
                    'dosen' => $key->slug,
                    'nidn' => $key->nidn,
                    'name' => $key->name,
                    // 'jumlah_bayar' => $pembimbing + $penguji,
                    'pembimbing' => $totalBayarPembimbing,
                    'penguji' => $totalBayarPenguji,
                    'prodi' => $key->prodi->name,
                    'semester' => $dataSemester->slug
                ];
            }

            return response()->json($dataDosen);
        }

        if ($fakultas != '-') {
            $dataProdi = Prodi::where('fakultas_kode', $fakultas)->get();
            // dd($dataProdi);
            foreach ($dataProdi as $item) {
                $dosen = Dosen::where('prodi_kode', $item->kode)->get();
                // dd($dosen);
                foreach ($dosen as $key) {
                    // Variabel yang akan dikembalikan oleh json
                    $totalBayarPembimbing = '0';
                    $totalBayarPenguji = '0';

                    // Ambil Tarif dari set tarif fakultas
                    $tarif = Tarif::firstWhere(['fakultas_id' => $key->fakultas_kode, 'jabatan_id' => $key->jabfung_id, 'pangkatgolongan_id' => $key->pangkatgolongan_id]);
                    if (!$tarif) {
                        $totalBayarPembimbing = '<div class="text-danger"><span class="ri-alert-fill"> </span>Tidak Dapat dihitung</div>';
                        $totalBayarPenguji = '<div class="text-danger"><span class="ri-alert-fill"> </span>Tidak Dapat dihitung</div>';
                    } else {
                        //menghitung biaya pembimbing utama
                        $jumlahpembimbingUtama = Pembimbing::where('dosen_nidn', $key->nidn)
                            ->where('status_bayar', '0')
                            ->where('semester_id_selesai', $semester)
                            ->where('jenis', '0')
                            ->count();
                        $pembimbingUtama = $tarif->tarif_pembimbing_utama * $jumlahpembimbingUtama;

                        //menghitung biaya pembimbing pendamping
                        $jumlahpembimbingPendamping = Pembimbing::where('dosen_nidn', $key->nidn)
                            ->where('status_bayar', '0')
                            ->where('semester_id_selesai', $semester)
                            ->where('jenis', '1')
                            ->count();
                        $pembimbingPendamping = $tarif->tarif_pembimbing_pendamping * $jumlahpembimbingPendamping;

                        // Menghitung biaya penguji 1
                        $jumlahPenguji1 = Penguji::where('dosen_nidn', $key->nidn)
                            ->where('status_bayar', '0')
                            ->where('semester_kode_selesai', $semester)
                            ->where('jenis', '0')
                            ->count();
                        $penguji1 = $tarif->tarif_penguji_1 * $jumlahPenguji1;

                        // Menghitung biaya penguji 2
                        $jumlahPenguji2 = Penguji::where('dosen_nidn', $key->nidn)
                            ->where('status_bayar', '0')
                            ->where('semester_kode_selesai', $semester)
                            ->where('jenis', '1')
                            ->count();
                        $penguji2 = $tarif->tarif_penguji_1 * $jumlahPenguji2;

                        $totalBayarPembimbing = $pembimbingUtama + $pembimbingPendamping;
                        $totalBayarPenguji = $penguji1 + $penguji2;
                    }
                    $dataDosen[] = [
                        'dosen' => $key->slug,
                        'nidn' => $key->nidn,
                        'name' => $key->name,
                        // 'jumlah_bayar' => $pembimbing + $penguji,
                        'pembimbing' => $totalBayarPembimbing,
                        'penguji' => $totalBayarPenguji,
                        'prodi' => $key->prodi->name,
                        'semester' => $dataSemester->slug
                    ];
                }
            }

            return response()->json($dataDosen);
        }
        $dosen = Dosen::all();
        foreach ($dosen as $key) {
            // Variabel yang akan dikembalikan oleh json
            $totalBayarPembimbing = '0';
            $totalBayarPenguji = '0';

            // Ambil Tarif dari set tarif fakultas
            $tarif = Tarif::firstWhere(['fakultas_id' => $key->fakultas_kode, 'jabatan_id' => $key->jabfung_id, 'pangkatgolongan_id' => $key->pangkatgolongan_id]);
            if (!$tarif) {
                $totalBayarPembimbing = '<div class="text-danger"><span class="ri-alert-fill"> </span>Tidak Dapat dihitung</div>';
                $totalBayarPenguji = '<div class="text-danger"><span class="ri-alert-fill"> </span>Tidak Dapat dihitung</div>';
            } else {
                //menghitung biaya pembimbing utama
                $jumlahpembimbingUtama = Pembimbing::where('dosen_nidn', $key->nidn)
                    ->where('status_bayar', '0')
                    ->where('semester_id_selesai', $semester)
                    ->where('jenis', '0')
                    ->count();
                $pembimbingUtama = $tarif->tarif_pembimbing_utama * $jumlahpembimbingUtama;

                //menghitung biaya pembimbing pendamping
                $jumlahpembimbingPendamping = Pembimbing::where('dosen_nidn', $key->nidn)
                    ->where('status_bayar', '0')
                    ->where('semester_id_selesai', $semester)
                    ->where('jenis', '1')
                    ->count();
                $pembimbingPendamping = $tarif->tarif_pembimbing_pendamping * $jumlahpembimbingPendamping;

                // Menghitung biaya penguji 1
                $jumlahPenguji1 = Penguji::where('dosen_nidn', $key->nidn)
                    ->where('status_bayar', '0')
                    ->where('semester_kode_selesai', $semester)
                    ->where('jenis', '0')
                    ->count();
                $penguji1 = $tarif->tarif_penguji_1 * $jumlahPenguji1;

                // Menghitung biaya penguji 2
                $jumlahPenguji2 = Penguji::where('dosen_nidn', $key->nidn)
                    ->where('status_bayar', '0')
                    ->where('semester_kode_selesai', $semester)
                    ->where('jenis', '1')
                    ->count();
                $penguji2 = $tarif->tarif_penguji_1 * $jumlahPenguji2;

                $totalBayarPembimbing = $pembimbingUtama + $pembimbingPendamping;
                $totalBayarPenguji = $penguji1 + $penguji2;
            }
            $dataDosen[] = [
                'dosen' => $key->slug,
                'nidn' => $key->nidn,
                'name' => $key->name,
                // 'jumlah_bayar' => $pembimbing + $penguji,
                'pembimbing' => $totalBayarPembimbing,
                'penguji' => $totalBayarPenguji,
                'prodi' => $key->prodi->name,
                'semester' => $dataSemester->slug
            ];
        }

        return response()->json($dataDosen);
    }

    //Fungsi Filter untuk data halaman List Dosen pembimbing
    public function getDosenListDospem(Request $request)
    {
        $dosen = Dosen::where('prodi_kode', $request->prodi)->get();
        $dataDosen = [];

        foreach ($dosen as $key) {
            $bimbinganBelumCount = Pembimbing::where('status', '0')
                ->where('dosen_nidn', $key->nidn)
                ->count();
            $bimbinganSelesaiCount = Pembimbing::where('status', '1')
                ->where('dosen_nidn', $key->nidn)
                ->count();
            $dataDosen[] = [
                'nidn' => $key->nidn,
                'name' => $key->name,
                'jumlah_bimbingan_selesai' => $bimbinganSelesaiCount,
                'jumlah_bimbingan_belum_selesai' => $bimbinganBelumCount,
                'prodi' => $key->prodi->name
            ];
        }

        return response()->json($dataDosen);
    }
    //Fungsi Filter untuk data halaman List Mahasiswa Sedang Tugas Akhir
    public function getMahasiswaTa(Request $request)
    {
        $fakultas = $request->fakultas;
        $prodi = $request->prodi;

        if ($prodi != '-') {
            $mahasiswa = Mahasiswa::where('prodi_kode', $prodi)
                ->whereNot('proses_ta', '3')
                ->get();
            // dd($mahasiswa);
            // $dosen = Dosen::where('prodi_kode', $request->prodi)->get();
            $dataMahasiswa = [];
            foreach ($mahasiswa as $key) {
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
                        $proses = 'Penganjuan Judul';
                        break;
                }

                $pembimbing  = [];

                foreach ($key->pembimbing as $a) {
                    array_push($pembimbing, $a->dosen->name);
                }

                $penguji  = [];

                foreach ($key->penguji as $a) {
                    array_push($penguji, $a->dosen->name);
                }

                $dataMahasiswa[] = [
                    'nim' => $key->nim,
                    'name' => $key->name,
                    'judul' => $key->judulLulus->judul ?? 'Belum Memiliki Judul',
                    'pembimbing' => $pembimbing,
                    'penguji' => $penguji,
                    'proses' => $proses,
                    'slug' => $key->slug,
                    // 'prodi' => $key->prodi->name
                ];
            }

            return response()->json($dataMahasiswa);
        }

        if ($fakultas != '-') {
            $dataMahasiswa = [];
            $dataProdi = Prodi::where('fakultas_kode', $fakultas)->get();

            foreach ($dataProdi as $item) {
                $mahasiswa = Mahasiswa::where('prodi_kode', $item->kode)
                    ->whereNot('proses_ta', '3')
                    ->get();
                // dd($mahasiswa);
                // $dosen = Dosen::where('prodi_kode', $request->prodi)->get();
                foreach ($mahasiswa as $key) {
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
                            $proses = 'Penganjuan Judul';
                            break;
                    }

                    $pembimbing  = [];

                    foreach ($key->pembimbing as $a) {
                        array_push($pembimbing, $a->dosen->name);
                    }

                    $penguji  = [];

                    foreach ($key->penguji as $a) {
                        array_push($penguji, $a->dosen->name);
                    }

                    $dataMahasiswa[] = [
                        'nim' => $key->nim,
                        'name' => $key->name,
                        'judul' => $key->judulLulus->judul ?? 'Belum Memiliki Judul',
                        'pembimbing' => $pembimbing,
                        'penguji' => $penguji,
                        'proses' => $proses,
                        'slug' => $key->slug,
                        // 'prodi' => $key->prodi->name
                    ];
                }
            }

            return response()->json($dataMahasiswa);
        }

        $mahasiswa = Mahasiswa::whereNot('proses_ta', '3')
            ->get();
        // dd($mahasiswa);
        // $dosen = Dosen::where('prodi_kode', $request->prodi)->get();
        $dataMahasiswa = [];
        foreach ($mahasiswa as $key) {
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
                    $proses = 'Penganjuan Judul';
                    break;
            }

            $pembimbing  = [];

            foreach ($key->pembimbing as $a) {
                array_push($pembimbing, $a->dosen->name);
            }

            $penguji  = [];

            foreach ($key->penguji as $a) {
                array_push($penguji, $a->dosen->name);
            }

            $dataMahasiswa[] = [
                'nim' => $key->nim,
                'name' => $key->name,
                'judul' => $key->judulLulus->judul ?? 'Belum Memiliki Judul',
                'pembimbing' => $pembimbing,
                'penguji' => $penguji,
                'proses' => $proses,
                'slug' => $key->slug,
                // 'prodi' => $key->prodi->name
            ];
        }

        return response()->json($dataMahasiswa);
    }

    public function getMahasiswaSelesai(Request $request)
    {
        $fakultas = $request->fakultas;
        $prodi = $request->prodi;

        if ($prodi != '-') {
            $mahasiswa = Mahasiswa::where('prodi_kode', $prodi)
                ->where('proses_ta', '3')
                ->get();
            // dd($mahasiswa);
            // $dosen = Dosen::where('prodi_kode', $request->prodi)->get();
            $dataMahasiswa = [];
            foreach ($mahasiswa as $key) {
                $pembimbing  = [];
                foreach ($key->pembimbing as $a) {
                    array_push($pembimbing, $a->dosen->name);
                }
                $penguji  = [];
                foreach ($key->penguji as $a) {
                    array_push($penguji, $a->dosen->name);
                }
                $dataMahasiswa[] = [
                    'nim' => $key->nim,
                    'name' => $key->name,
                    'judul' => $key->judulLulus->judul ?? 'Belum Memiliki Judul',
                    'pembimbing' => $pembimbing,
                    'penguji' => $penguji,
                    'slug' => $key->slug,
                    // 'prodi' => $key->prodi->name
                ];
            }

            return response()->json($dataMahasiswa);
        }

        if ($fakultas != '-') {
            $dataMahasiswa = [];
            $dataProdi = Prodi::where('fakultas_kode', $fakultas)->get();

            foreach ($dataProdi as $item) {
                $mahasiswa = Mahasiswa::where('prodi_kode', $item->kode)
                    ->where('proses_ta', '3')
                    ->get();
                // dd($mahasiswa);
                // $dosen = Dosen::where('prodi_kode', $request->prodi)->get();
                foreach ($mahasiswa as $key) {
                    $pembimbing  = [];

                    foreach ($key->pembimbing as $a) {
                        array_push($pembimbing, $a->dosen->name);
                    }

                    $penguji  = [];

                    foreach ($key->penguji as $a) {
                        array_push($penguji, $a->dosen->name);
                    }

                    $dataMahasiswa[] = [
                        'nim' => $key->nim,
                        'name' => $key->name,
                        'judul' => $key->judulLulus->judul ?? 'Belum Memiliki Judul',
                        'pembimbing' => $pembimbing,
                        'penguji' => $penguji,
                        'slug' => $key->slug,
                        // 'prodi' => $key->prodi->name
                    ];
                }
            }

            return response()->json($dataMahasiswa);
        }

        $mahasiswa = Mahasiswa::where('proses_ta', '3')
            ->get();
        // dd($mahasiswa);
        // $dosen = Dosen::where('prodi_kode', $request->prodi)->get();
        $dataMahasiswa = [];

        foreach ($mahasiswa as $key) {
            $pembimbing  = [];

            foreach ($key->pembimbing as $a) {
                array_push($pembimbing, $a->dosen->name);
            }

            $penguji  = [];

            foreach ($key->penguji as $a) {
                array_push($penguji, $a->dosen->name);
            }

            $dataMahasiswa[] = [
                'nim' => $key->nim,
                'name' => $key->name,
                'judul' => $key->judulLulus->judul ?? 'Belum Memiliki Judul',
                'pembimbing' => $pembimbing,
                'penguji' => $penguji,
                'slug' => $key->slug,
                // 'prodi' => $key->prodi->name
            ];
        }

        return response()->json($dataMahasiswa);
    }

    public function verifikasiBayar(Request $request)
    {
        // Pengecekan apakah tarif sudah ada atau belum
        $dosen = Dosen::firstWhere(['nidn' => $request->nidn]);
        $tarif = Tarif::firstWhere(['fakultas_id' => $dosen->fakultas_kode, 'jabatan_id' => $dosen->jabfung_id, 'pangkatgolongan_id' => $dosen->pangkatgolongan_id]);

        //jika tarif belum ada maka akan mengembalikan error
        if (!$tarif) {
            return response()->json(['message' => 'Tarif belum di set, tidak dapat melakukan verifikasi'], 404);
        }

        $mahasiswa = $request->ids;

        if ($request->status_dosen == '0') {
            foreach ($mahasiswa as $key) {
                Pembimbing::where('mhs_nim', $key)
                    ->where('dosen_nidn', $request->nidn)
                    // ->get();
                    ->update(['status_bayar' => '1']);
            }
        }

        if ($request->status_dosen == '1') {
            foreach ($mahasiswa as $key) {
                Penguji::where('mhs_nim', $key)
                    ->where('dosen_nidn', $request->nidn)
                    ->update(['status_bayar' => '1']);
            }
        }

        return 1;
    }
}
