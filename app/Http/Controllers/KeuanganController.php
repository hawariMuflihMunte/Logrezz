<?php

namespace App\Http\Controllers;

use App\Models\Fakultas;
use App\Models\Pembimbing;
use App\Models\Penguji;
use App\Models\Dosen;
use App\Models\TahunAkademik;
use Illuminate\Http\Request;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
use PhpOffice\PhpSpreadsheet\Style\Font;
use PhpOffice\PhpSpreadsheet\Cell\DataType;

class KeuanganController extends Controller
{
    /**
     * Handles the keuangan page, retrieving and merging relevant data.
     *
     * @return \Illuminate\View\View
     */
    public function keuangan()
    {
        $fakultas = Fakultas::all();

        return view('pages.keuangan', compact('fakultas'));
    }

    /**
     * Handles the keuangan detail page, retrieving relevant data based on the provided slug.
     *
     * @param Request $request The HTTP request containing the slug parameter.
     * @return \Illuminate\View\View The rendered keuangan detail page view.
     */
    public function keuanganDetail(Request $request)
    {
        $tahunAkademik = TahunAkademik::all();
        $dosen = Dosen::firstWhere(['slug' => $request->slug]);

        return view('pages.keuangan-detail', compact('dosen', 'tahunAkademik'));
    }

    /**
     * Handles the keuangan jumlah bayar prodi page, retrieving all fakultas data.
     *
     * @return \Illuminate\View\View The rendered keuangan jumlah bayar prodi page view.
     */
    public function jumlahBayarProdi()
    {
        $fakultas = Fakultas::all();
        $tahunAkademik = TahunAkademik::all();

        return view('pages.keuangan-jumlah-bayar-prodi', compact('fakultas', 'tahunAkademik'));
    }

    /**
     * Handles the keuangan jumlah bayar prodi detail page.
     *
     * @return \Illuminate\View\View The rendered keuangan jumlah bayar prodi detail page view.
     */
    public function jumlahBayarProdiDetail(Request $request)
    {
        $dosen = Dosen::firstWhere(['slug' => $request->slug]);

        $semester = TahunAkademik::firstWhere('id', $request->semesterData);

        if ($dosen) {
            $jumlahBayar = 0;
            $pembimbingCount = Pembimbing::where('status_bayar', '1')
                ->where('dosen_nidn', $dosen->nidn)
                ->count();
            $pengujiCount = Penguji::where('status_bayar', '1')
                ->where('dosen_nidn', $dosen->nidn)
                ->count();

            $jumlahBayar = $pembimbingCount + $pengujiCount;
        }

        return view('pages.keuangan-jumlah-bayar-prodi-detail', compact('dosen', 'jumlahBayar', 'semester'));
    }

    public function belumBayar(Request $request)
    {
        $status = $request->statusDosen;
        $semester = $request->semester;
        $nidn = $request->nidn;

        $data = [];

        if ($status == 0) {
            $pembimbing = Pembimbing::where('dosen_nidn', $nidn)
                ->where('status_bayar', '1')
                ->where('proses_bayar', '0')
                ->where('semester_id_selesai', $semester)
                ->get();

            $tahunAkademik = TahunAkademik::where('id', $semester)->first();

            foreach ($pembimbing as $key) {
                $data[] = [
                    'name' => $key->mahasiswa->name,
                    'nim' => $key->mhs_nim,
                    'judul' => $key->mahasiswa->judulLulus->judul,
                    'semester' => $tahunAkademik,
                    'status' => 'Pembimbing',
                ];
            }
        }

        if ($status == 1) {
            $penguji = Penguji::where('dosen_nidn', $nidn)
                ->where('status_bayar', '1')
                ->where('proses_bayar', '0')
                ->where('semester_kode_selesai', $semester)
                ->get();

            $tahunAkademik = TahunAkademik::where('id', $semester)->first();

            foreach ($penguji as $key) {
                $data[] = [
                    'name' => $key->mahasiswa->name,
                    'nim' => $key->mhs_nim,
                    'judul' => $key->mahasiswa->judulLulus->judul,
                    'semester' => $tahunAkademik,
                    'status' => 'Penguji'
                ];
            }
        }

        return response()->json($data);
    }

    public function sudahBayar(Request $request)
    {
        $status = $request->statusDosen;
        $semester = $request->semester;
        $nidn = $request->nidn;

        $data = [];

        if ($status == 0) {
            $pembimbing = Pembimbing::where('dosen_nidn', $nidn)
                ->where('proses_bayar', '1')
                ->where('semester_id_selesai', $semester)
                ->get();

            $tahunAkademik = TahunAkademik::where('id', $semester)->first();

            foreach ($pembimbing as $key) {
                $data[] = [
                    'name' => $key->mahasiswa->name,
                    'nim' => $key->mhs_nim,
                    'judul' => $key->mahasiswa->judulLulus->judul,
                    'semester' => $tahunAkademik,
                    'status' => 'Pembimbing',
                ];
            }
        }

        if ($status == 1) {
            $penguji = Penguji::where('dosen_nidn', $nidn)
                ->where('proses_bayar', '1')
                ->where('semester_kode_selesai', $semester)
                ->get();

            $tahunAkademik = TahunAkademik::where('id', $semester)->first();

            foreach ($penguji as $key) {
                $data[] = [
                    'name' => $key->mahasiswa->name,
                    'nim' => $key->mhs_nim,
                    'judul' => $key->mahasiswa->judulLulus->judul,
                    'semester' => $tahunAkademik,
                    'status' => 'Penguji'
                ];
            }
        }

        return response()->json($data);
    }

    public function prosesBayar(Request $request)
    {
        $mahasiswa = $request->ids;
        // foreac
        if ($request->status_dosen == '0') {
            foreach ($mahasiswa as $key) {
                Pembimbing::where('mhs_nim', $key)
                    ->where('dosen_nidn', $request->nidn)
                    // ->get();
                    ->update(['proses_bayar' => '1', 'tgl_bayar' => date('Y-m-d')]);
            }
        }
        // dd($pembimbing);

        if ($request->status_dosen == '1') {
            foreach ($mahasiswa as $key) {
                Penguji::where('mhs_nim', $key)
                    ->where('dosen_nidn', $request->nidn)
                    ->update(['proses_bayar' => '1', 'tgl_bayar' => date('Y-m-d')]);
            }
        }

        return 1;
    }

    public function exportRekapBimbingan(Request $request)
    {
        $spreadsheet = new Spreadsheet();
        $spreadsheet->getProperties()
            ->setCreator('Universitas Malikussaleh')
            ->setCompany('Universitas Malikussaleh')
            ->setCreated(date('d-m-Y'))
            ->setTitle('Rekap Data Bimbingan - Sistem Tugas Akhir Universitas Malikussaleh');

        // Sheet Rekap Bimbingan
        $sheet = $spreadsheet->getActiveSheet()->mergeCells("A1:G1");
        $sheet->setTitle('Rekap Bimbingan');
        $sheet->setCellValue('A1', 'Rekap Bimbingan');
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(12);

        // Header Tabel Rekap Bimbingan
        $sheet->setCellValue('A2', 'No')
            ->setCellValue('B2', 'Nama')
            ->setCellValue('C2', 'NIP')
            ->setCellValue('D2', 'Jumlah Bimbingan 1')
            ->setCellValue('E2', 'Jumlah Bimbingan 2')
            ->setCellValue('F2', 'Jumlah Penguji 1')
            ->setCellValue('G2', 'Jumlah Penguji 2');

        // Style Header Rekap Bimbingan
        $sheet->getStyle('A2:G2')->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setARGB('FFADD8E6');
        $sheet->getStyle('A2:G2')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('A2:G2')->getFont()->setBold(true)->setSize(12);

        // Autosize untuk kolom rekap bimbingan
        foreach (range('A', 'G') as $columnID) {
            $sheet->getColumnDimension($columnID)->setAutoSize(true);
        }

        // Isian Data Rekap Bimbingan
        // $dataBimbingan = Dosen::with(['bimbingans'])->get(); 
        // $row = 4;
        // foreach ($dataBimbingan as $index => $dosen) {
        //     $sheet->setCellValueExplicit("A$row", $index + 1, DataType::TYPE_NUMERIC);
        //     $sheet->setCellValueExplicit("B$row", $dosen->nama, DataType::TYPE_STRING);
        //     $sheet->setCellValueExplicit("C$row", $dosen->nip, DataType::TYPE_STRING);
        //     $sheet->setCellValueExplicit("D$row", $dosen->jumlah_bimbingan_1 ?? 0, DataType::TYPE_NUMERIC);
        //     $sheet->setCellValueExplicit("E$row", $dosen->jumlah_bimbingan_2 ?? 0, DataType::TYPE_NUMERIC);
        //     $sheet->setCellValueExplicit("F$row", $dosen->jumlah_penguji_1 ?? 0, DataType::TYPE_NUMERIC);
        //     $sheet->setCellValueExplicit("G$row", $dosen->jumlah_penguji_2 ?? 0, DataType::TYPE_NUMERIC);
        //     $row++;
        // }
        
        // Style Value
            // $sheet->getStyle("A$row")->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_NUMBER);
            // $sheet->getStyle("B$row")->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_TEXT);
            // $sheet->getStyle("C$row")->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_TEXT);
            // $sheet->getStyle("D$row")->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_NUMBER);
            // $sheet->getStyle("E$row")->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_NUMBER);
            // $sheet->getStyle("F$row")->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_NUMBER);
            // $sheet->getStyle("G$row")->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_NUMBER);

        // Ekspor Rekap Data
        $writer = new Xlsx($spreadsheet);
        $timestamp = date('d-m-Y');
        $fileName = "Rekap Data Bimbingan - Sistem Tugas Akhir Universitas Malikussaleh ({$timestamp}).xlsx";
        $temp_file = tempnam(sys_get_temp_dir(), $fileName);
        $writer->save($temp_file);
        
        return response()->download($temp_file, $fileName)->deleteFileAfterSend(true);
    }
    
    public function exportRekapPembayaran(Request $request)
    {
        // $pembayaran = ;
        $spreadsheet = new Spreadsheet();
        $spreadsheet->getProperties()
            ->setCreator('Universitas Malikussaleh')
            ->setCompany('Universitas Malikussaleh')
            ->setCreated(date('d-m-Y'))
            ->setTitle('Rekap Data Pembayaran - Sistem Tugas Akhir Universitas Malikussaleh');

        // Sheet : Rekap Pembayaran
        $sheet = $spreadsheet->getActiveSheet()->mergeCells("A1:H1");
        $sheet->setTitle('Rekap Pembayaran');
        $sheet->setCellValue('A1', 'Rekap Pembayaran');
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(12);

        // Header Tabel Rekap Pembayaran
        $sheet->setCellValue('A2', 'No')
            ->setCellValue('B2', 'Nama')
            ->setCellValue('C2', 'NIP')
            ->setCellValue('D2', 'Pangkat/Jabatan')
            ->setCellValue('E2', 'Nama Mahasiswa')
            ->setCellValue('F2', 'NIM')
            ->setCellValue('G2', 'Status')
            ->setCellValue('H2', 'Tarif');

        // Style Header Rekap Pembayaran
        $sheet->getStyle('A2:H2')->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setARGB('FFADD8E6');
        $sheet->getStyle('A3:H2')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('A3:H2')->getFont()->setBold(true)->setSize(12);
        
        // Autosize untuk kolom rekap pembayaran
        foreach (range('A', 'H') as $columnID) {
            $sheet->getColumnDimension($columnID)->setAutoSize(true);
        }
        
        // Isian Data Rekap Pembayaran
        // $row = 4;
        // foreach ($pembayarans as $index => $pembayaran) {
        //     $sheet->setCellValueExplicit("A$row", $index + 1, DataType::TYPE_NUMERIC);
        //     $sheet->setCellValueExplicit("B$row", $pembayaran->nama, DataType::TYPE_STRING);
        //     $sheet->setCellValueExplicit("C$row", $pembayaran->nip, DataType::TYPE_STRING);
        //     $sheet->setCellValueExplicit("D$row", $pembayaran->pangkatgolongan->jabatan ?? '-', DataType::TYPE_STRING);
        //     $sheet->setCellValueExplicit("E$row", $pembayaran->mahasiswa->nama ?? '-', DataType::TYPE_STRING);
        //     $sheet->setCellValueExplicit("F$row", $pembayaran->mahasiswa->nim ?? '-', DataType::TYPE_STRING);
        //     $sheet->setCellValueExplicit("G$row", $pembayaran->status ?? '-', DataType::TYPE_STRING);
        //     $sheet->setCellValueExplicit("H$row", $pembayaran->tarif ?? 0, DataType::TYPE_NUMERIC);
        
        //     $row++;
        // }

            // Style Value
            // $sheet->getStyle("A$row")->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_NUMBER);
            // $sheet->getStyle("B$row")->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_TEXT);
            // $sheet->getStyle("C$row")->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_TEXT);
            // $sheet->getStyle("D$row")->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_TEXT);
            // $sheet->getStyle("E$row")->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_TEXT);
            // $sheet->getStyle("F$row")->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_TEXT);
            // $sheet->getStyle("G$row")->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_TEXT);
            // $sheet->getStyle("H$row")->getNumberFormat()->setFormatCode('#,###;[red]-#,###');

        // Ekspor Rekap Pembayaran
        $writer = new Xlsx($spreadsheet);
        $timestamp = date('d-m-Y');
        $fileName = "Rekap Data Pembayaran - Sistem Tugas Akhir Universitas Malikussaleh ({$timestamp}).xlsx";
        $temp_file = tempnam(sys_get_temp_dir(), $fileName);
        $writer->save($temp_file);
        
        return response()->download($temp_file, $fileName)->deleteFileAfterSend(true);
    }
    
}
