<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\Dosen;
use App\Models\Fakultas;
use App\Models\Jurusan;
use App\Models\Jabfung;
use App\Models\PangkatGolongan;
use App\Models\Prodi;
use App\Models\Operator;
use App\Models\Mahasiswa;

class ProfileController extends Controller
{
    /**
     * Menampilkan data profil
     */
    public function index()
    {
        // Model dan Auth
        $user = Auth::user();
        $jurusan = Jurusan::all();
        $prodi = Prodi::all();
        $jabfung = Jabfung::all();
        $fakultas = Fakultas::all();
        $pangkatGolongan = PangkatGolongan::all();

        // Inisialisasi awal
        $profileData = null;
        $role = null;

        // Cek role dan ambil data sesuai peran
        if ($user->hasRole('Dosen')) {
            $profileData = $user->dosen;
            $role = 'Dosen';
        } elseif ($user->hasRole('Mahasiswa')) {
            $profileData = $user->mahasiswa;
            $role = 'Mahasiswa';
        } elseif ($user->hasRole(['Admin Prodi', 'Akademik', 'Akademik Fakultas', 'Keuangan'])) {
            $profileData = $user->operator;
            $role = 'Operator';
        }

        return view('pages.profile-main', compact('profileData', 'jurusan', 'prodi', 'jabfung', 'pangkatGolongan', 'fakultas', 'role'));
    }

    /**
     * Main / Switch Proses Ubah Profil
     */
    public function updateProfile(Request $request, $slug, $role) 
    {
        switch ($role) {
            case 'Dosen':
                $dosen = Dosen::where('slug', $slug)->firstOrFail();
                return $this->profileDosenUpdate($request, $dosen);
            case 'Mahasiswa':
                $mahasiswa = Mahasiswa::where('slug', $slug)->firstOrFail();
                return $this->profileMahasiswaUpdate($request, $mahasiswa);
            case 'Operator':
                $operator = Operator::where('slug', $slug)->firstOrFail();
                return $this->profileOperatorUpdate($request, $operator);
            default:
                abort(404, 'Role profil tidak valid');
        }
    }

    /**
     * Mengubah Profil Dosen
     */
    public function profileDosenUpdate(Request $request, Dosen $dosen)
    {
        // Aturan validasi untuk data yang dikirim
        $rules = [
            'pangkatgolongan_id' => 'required',
            'jabfung_id' => 'required',
            'name' => 'required',
            'no_hp' => 'required',
            'fakultas_kode' => 'required',
            'jurusan_kode' => 'required',
            'prodi_kode' => 'required',
        ];

        // Tambahkan validasi unik jika ada perubahan pada nidn, nip, atau email
        $uniqueRules = [];
        foreach (['nidn', 'nip', 'email'] as $field) {
            if ($request->filled($field) && $dosen->$field !== $request->$field) {
                $uniqueRules[$field] = "required|unique:dosens,$field";
            }
        }

        // Gabungkan aturan validasi
        $data = $request->validate(array_merge($rules, $uniqueRules));

        // Update data dosen
        $dosen->update($data);

        // Update data user jika ada perubahan email
        if (isset($data['email'])) {
            optional(User::firstWhere('email', $dosen->email))->update([
                'name' => $data['nidn'] ?? $dosen->nidn,
                'email' => $data['email'] ?? $dosen->email, // Gunakan nilai lama jika email tidak diubah
            ]);
        }

        return back()->with(['success' => 'Berhasil memperbarui data profil']);
    }

    /**
     * Mengubah Profil Mahaswiswa
     */
    public function profileMahasiswaUpdate(Request $request, Mahasiswa $mahasiswa)
    {
        // dd($request->all());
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
            'required' => 'Kolom ini wajib diisi.'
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

        // Update data user jika ada perubahan email
        if (isset($data['email'])) {
            optional(User::firstWhere('email', $mahasiswa->email))->update([
                'name' => $data['nim'] ?? $mahasiswa->nim,
                'email' => $data['email'] ?? $mahasiswa->email, // Gunakan nilai lama jika email tidak diubah
            ]);
        }

        return back()->with(['success' => 'Berhasil memperbarui data profil']);
    }

    /**
     * Mengubah Profil Operator
     */
    public function profileOperatorUpdate(Request $request, Operator $operator)
    {
        // Cari user berdasarkan email operator
        $user = User::firstWhere('email', $operator->email);

        // Aturan validasi untuk data yang dikirim
        $data = [
            'name' => 'required', 
            'no_hp' => 'required', 
            'email' => 'required', 
            'fakultas_kode' => 'required_unless:jurusan_kode,88,99', 
            'jurusan_kode' => 'required', 
        ];

        // Jika jurusan adalah 88 atau 99, fakultas_kode diisi dengan nilai yang sama
        if ($data['jurusan_kode'] === '88' || $data['jurusan_kode'] === '99') {
            $data['fakultas_kode'] = $data['jurusan_kode'];
        }

        // Jika NIP berubah, lakukan validasi agar unik di tabel operators
        if ($operator->nip != $request->nip) {
            $data['nip'] = 'required|unique:operators,nip';
        }

        // Validasi data berdasarkan aturan yang telah ditentukan
        $data = $request->validate($data);

        // Cari ulang user berdasarkan email operator
        $user = User::firstWhere('email', $operator->email);

        // Hapus semua role yang ada terlebih dahulu
        // $user->removeRole(); // Jika diperlukan, bisa diaktifkan kembali
        $user->syncRoles([]); // Kosongkan role terlebih dahulu sebelum menetapkan role baru

        // Tentukan role berdasarkan jurusan_kode yang dikirim
        switch ($request->jurusan_kode) {
            case '77':
                $user->assignRole('Akademik Fakultas'); // Jika jurusan 77, beri role Akademik Fakultas
                break;
            case '88':
                $user->assignRole('Akademik'); // Jika jurusan 88, beri role Akademik
                break;
            case '99':
                $user->assignRole('Keuangan'); // Jika jurusan 99, beri role Keuangan
                break;
            default:
                $user->assignRole('Admin Prodi'); // Jika bukan salah satu di atas, beri role Admin Prodi
                break;
        }

        // Update data operator berdasarkan slug
        Operator::where(['slug' => $operator->slug])->update($data);
        
        // Jika email diubah, update juga data user
        if (isset($data['email'])) {
            optional(User::firstWhere('email', $operator->email))->update([
                'name' => $data['nip'] ?? $operator->nip, 
                'email' => $data['email'] ?? $operator->email, 
            ]);
        }

        // Redirect kembali dengan pesan sukses
        return back()->with(['success' => 'Berhasil memperbarui data profil']);
    }

}