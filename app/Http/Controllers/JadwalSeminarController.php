<?php

namespace App\Http\Controllers;

use App\Models\DosenSeminar;
use App\Models\JadwalSeminar;
use App\Models\Judul;
use App\Models\Lampiran;
use App\Models\LampiranJadwal;
use App\Models\LampiranPeserta;
use App\Models\Mahasiswa;
use App\Models\Pembimbing;
use App\Models\Penguji;
use App\Models\PesertaSeminar;
use App\Models\ProdiHasKoordinator;
use App\Models\TahunAkademik;
use App\Helpers\DateHelper;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

// use Illuminate\Support\Facades\Auth;

class JadwalSeminarController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $prodi = Auth::user()->operator->jurusan->prodi;
        return view('pages.jadwal', compact('prodi'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        $tahunAkademik = TahunAkademik::firstWhere(['status' => '1']);
        if (!$tahunAkademik) {
            return redirect('/jadwal-seminar')->with('error', 'Tahun Akademik belum di setting, silahkan hubungi admin');
        }
        $lampiran = Lampiran::all();
        $prodi = Auth::user()->operator->jurusan->prodi;
        // dd($prodi);
        return view('pages.jadwal-add', compact('lampiran', 'tahunAkademik', 'prodi'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $semester = TahunAkademik::firstWhere(['status' => '1']);
        // $prodi = Auth::user()->operator->jurusan->prodi;

        $request->validate([
            'prodi_kode' => 'required',
            'tgl_buka' => 'required',
            'tgl_tutup' => 'required',
            'jenis_seminar' => 'required'
        ]);

        $jadwal = new JadwalSeminar;
        $jadwal->semester_kode = $semester->id;
        $jadwal->prodi_kode = $request->prodi_kode;
        $jadwal->tgl_buka = $request->tgl_buka;
        $jadwal->tgl_tutup = $request->tgl_tutup;
        $jadwal->jenis_seminar = $request->jenis_seminar;
        $jadwal->save();

        $lampiran = Lampiran::all();
        foreach ($lampiran as $l) {
            $option = $request->input('status_file_' . $l->id);
            if ($option == '1') {
                $jadwalLampiran = new LampiranJadwal;
                $jadwalLampiran->jadwal_id = $jadwal->id;
                // $jadwalLampiran->lampiran_id = $request->input('status_file_' . $l->id);
                $jadwalLampiran->lampiran_id = $l->id;
                $jadwalLampiran->save();
            }
        }

        return redirect('/jadwal-seminar')->with('success', 'Jadwal Seminar berhasil dibuat');
    }

    /**
     * Display the specified resource.
     */
    public function show(JadwalSeminar $jadwalSeminar) {}

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(JadwalSeminar $jadwalSeminar)
    {
        // 
        return view('pages.jadwal-edit');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, JadwalSeminar $jadwalSeminar)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(JadwalSeminar $jadwalSeminar)
    {
        //
    }

    public function jadwalMahasiswa(Request $request)
    {
        $user = Auth::user()->mahasiswa;
        // $judul = $user->judul->where('status', '0');
        // dd($judul);
        $jadwal = JadwalSeminar::where('prodi_kode', $user->prodi_kode)
            ->where('tgl_tutup', '>=', date('Y-m-d'))
            ->where('status', '0')
            ->get();
        // dd($jadwal);
        return view('pages.jadwal-mahasiswa', compact('jadwal', 'user'));
    }

    public function daftarSeminar(Request $request)
    {

        $jadwal = JadwalSeminar::firstWhere(['slug' => $request->slug]);
        $mahasiswa = Auth::user()->mahasiswa;
        $judul = $mahasiswa->judul->where('status', '1')->first();
        // $lampiran = LampiranJadwal::where('jadwal_id', $jadwal->id)->get();
        // $lampiran = Lampiran::all();\
        $lampiran = LampiranJadwal::where('jadwal_id', $jadwal->id)->get();
        $jumlahUpload = 0;

        $peserta = PesertaSeminar::where('mhs_nim', $mahasiswa->nim)->get();

        foreach ($peserta as $p) {
            if ($p->jadwal_id == $jadwal->id) {
                continue;
            }
            if ($p->seminar->jenis_seminar == $jadwal->jenis_seminar) {
                return redirect()->back()->with('error', 'Anda sudah terdaftar pada jadwal seminar dengan jenis yang sama, tidak bisa mendaftar pada jadwal seminar ini!!!');
            }
        }

        foreach ($lampiran as $l) {
            $file = LampiranPeserta::firstWhere(['mhs_nim' => $mahasiswa->nim, 'jadwal_id' => $jadwal->id, 'lampiran_id' => $l->lampiran->id]);

            if ($file) {
                $jumlahUpload++;
            }

            $lampirans[] = [
                'nama' => $l->lampiran->name,
                'slug' => $l->lampiran->slug,
                'type' => $l->lampiran->format,
                'size' => $l->lampiran->upload_size,
                'file' => ($file->path ?? ''),
                'fileName' => ($file->nama ?? '')
            ];

            $final = false;
            $pesertaLampiran = $mahasiswa->pesertaLampiran;

            if ($jumlahUpload == $lampiran->count()) {
                $final = true;
            }
        }

        $peserta = PesertaSeminar::firstWhere(['jadwal_id' => $jadwal->id, 'mhs_nim' => $mahasiswa->nim]);
        // dd($lampirans);

        // dd($final);

        // dd($lampiran);
        return view('pages.mahasiswa-daftar-seminar', compact('jadwal', 'mahasiswa', 'judul', 'lampirans', 'final', 'peserta'));
    }

    public function upload(Request $request)
    {
        // dd($request);
        $mahasiswa = Auth::user()->mahasiswa;
        $jadwal = JadwalSeminar::firstWhere(['id' => $request->jadwal_id]);
        $nama = $request->lamp_slug;
        $lampiran = Lampiran::firstWhere(['slug' => $nama]);
        // dd($file = $request->file($request->lamp_slug));

        $request->validate([
            $nama => "required|mimes:$lampiran->format|max:$lampiran->upload_size",
        ]);

        $file = $request->file($request->lamp_slug);
        $name = $lampiran->slug;
        $ext = $file->getClientOriginalExtension();

        $formatFilename = time() . random_int(0, 9999) . str_replace('-', '', $mahasiswa->nim) . '.' . $ext;
        $path = $file->move('lampiran', $formatFilename);

        $cek = LampiranPeserta::firstWhere(['mhs_nim' => $mahasiswa->nim, 'lampiran_id' => $lampiran->id, 'jadwal_id' => $request->jadwal_id]);

        if (!$cek) {
            LampiranPeserta::create([
                'mhs_nim' => $mahasiswa->nim,
                'jadwal_id' => $request->jadwal_id,
                'lampiran_id' => $lampiran->id,
                'nama' => $name,
                'path' => $path,
            ]);
        } else {
            unlink($cek->path);

            $cek->update([
                'nama' => $name,
                'path' => $path,
            ]);
        }

        return redirect('/mahasiswa/daftar-seminar/' . $jadwal->slug)->with('success', 'Upload berkas berhasil dilakukan');
    }

    public function daftar(Request $request)
    {
        $mahasiswa = Auth::user()->mahasiswa;
        $judul = $mahasiswa->judul()->firstWhere(['status' => '1']);
        // dd($judul);
        // $lampiran = Lampiran::all();
        $jadwal = JadwalSeminar::firstWhere(['slug' => $request->slug]);
        $lampiran = LampiranJadwal::where('jadwal_id', $jadwal->id)->get();
        $jumlahUpload = 0;

        foreach ($lampiran as $l) {
            // $file = ($l->lampPeserta()->firstWhere(['mhs_nim' => $mahasiswa->nim, 'jadwal_id' => $jadwal->id, 'lampiran_id' => $l->id]));
            $file = LampiranPeserta::firstWhere(['mhs_nim' => $mahasiswa->nim, 'jadwal_id' => $jadwal->id, 'lampiran_id' => $l->lampiran->id]);
            // print_r($l->test);
            if ($file) {
                $jumlahUpload++;
            }

            $final = false;

            if ($jumlahUpload == $lampiran->count()) {
                $final = true;
            }
        }

        if ($final == false) {
            return redirect("/mahasiswa/daftar-seminar/$request->slug")->with('error', 'Berkas anda belum lengkap, tidak dapat mendaftar!!');
        }

        $peserta = [
            'jadwal_id' => $jadwal->id,
            'judul_id' => $judul->id,
            'mhs_nim' => $mahasiswa->nim,
            'prodi_kode' => $mahasiswa->prodi->kode,
        ];

        PesertaSeminar::create($peserta);

        return redirect("/mahasiswa/daftar-seminar/$request->slug")->with('success', 'Pendaftaran berhasil, Admin Prodi akan melakukan verifikasi pendaftaran anda.');
    }

    public function jadwalKoordinator(Request $request)
    {
        $prodi = Auth::user()->koordinator;

        $seminar = JadwalSeminar::where('prodi_kode', $prodi->prodi_kode)->get();

        return view('pages.koordinator-jadwal', compact('seminar', 'prodi'));
    }

    public function detail(Request $request)
    {
        $jadwal = JadwalSeminar::firstWhere(['slug' => $request->slug]);
        return view('pages.koordinator-jadwal-detail', compact('jadwal'));
    }

    public function finalisasiById(Request $request)
    {

        // variabel
        $peserta = PesertaSeminar::firstWhere(['id' => $request->peserta]);
        $jadwal = JadwalSeminar::firstWhere(['id' => $peserta->jadwal_id]);
        $semester = TahunAkademik::firstWhere(['status' => '1']);
        // dd($peserta);

        //variabel untuk menyimpan data pembimbing yang seteju dan tidak setuju
        $pembimbing = Pembimbing::where('mhs_nim', $peserta->mhs_nim)->get();
        $pembimbingSetuju = 0;
        $pembimbingTidakSetuju = 0;

        foreach ($pembimbing as $key) {
            $dosenSeminar = DosenSeminar::firstWhere(['dosen_nidn' => $key->dosen_nidn, 'peserta_id' => $request->peserta]);
            if ($dosenSeminar->status == '1') {
                $pembimbingSetuju++;
            }
            if ($dosenSeminar->status == '0') {
                $pembimbingTidakSetuju++;
            }
        }

        // variabel untuk menyimpan penguji yang setuju dan tidak setuju
        $penguji = Penguji::where('mhs_nim', $peserta->mhs_nim)->get();
        $pengujiSetuju = 0;
        $pengujiTidakSetuju = 0;
        foreach ($penguji as $key) {
            $dosenSeminar = DosenSeminar::firstWhere(['dosen_nidn' => $key->dosen_nidn, 'peserta_id' => $request->peserta]);
            if ($dosenSeminar->status == '1') {
                $pengujiSetuju++;
            }
            if ($dosenSeminar->status == '0') {
                $pengujiTidakSetuju++;
            }
        }

        // kondisi berdasarkan nilai setuju tidak setuju pembimbing dan penguji
        if ($pembimbingTidakSetuju >= '1') {
            $status = 0;
        }
        if ($pembimbingSetuju == 2 && $pengujiSetuju == 1) {
            $status = 1;
        }
        if ($pembimbingSetuju == 2 && $pengujiSetuju == 2) {
            $status = 1;
        }
        if ($pembimbingSetuju == 2 && $pembimbingTidakSetuju == 2) {
            $status = 1;
        }

        // kondisi untuk setiap nilai status
        if ($status == 0) {
            // Merubah status dosen dan peserta seminar menjadi selesai
            $peserta->update(['status' => '0', 'selesai' => '1']);
            DosenSeminar::where(['peserta_id' => $peserta->id])->update(['selesai' => '1']);

            // Aksi terhadap judul dan pembimbing jika peserta dinyatakan tidak layak
        }

        if ($status == 1) {
            $peserta->update(['status' => '1', 'selesai' => '1']);
            Judul::firstWhere(['mhs_nim' => $peserta->mhs_nim, 'status' => '1'])->update(['proses' => $jadwal->jenis_seminar]);
            Mahasiswa::firstWhere(['nim' => $peserta->mhs_nim])->update(['proses_ta' => $jadwal->jenis_seminar]);
            DosenSeminar::where(['peserta_id' => $peserta->id])->update(['selesai' => '1']);

            if ($jadwal->jenis_seminar === '3') {
                Pembimbing::where('mhs_nim', $peserta->mhs_nim)
                    ->update(['tanggal_selesai' => $peserta->tanggal, 'semester_id_selesai' => $semester->id, 'status' => '1']);
                Penguji::where('mhs_nim', $peserta->mhs_nim)
                    ->update(['tanggal_selesai' => $peserta->tanggal, 'semester_kode_selesai' => $semester->id, 'status' => '1']);
            }
        }
        // dd($pembimbingSetuju, $pembimbingTidakSetuju, $pengujiSetuju, $pembimbingTidakSetuju);

        // return 1;
    }
}
