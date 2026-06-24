<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Cetak Berkas Berita Acara | Universitas Malikussaleh</title>
    <style>

        @page {
            size: A4;
            margin: 2.4cm;
        }

        /* Hilangkan elemen yang tidak perlu saat print */
        @media print {
            .no-print {
                display: none;
            }
        }

    </style>

</head>
<body onload="window.print()" style="display: flex; justify-content: center; align-items: center; font-family: 'Times New Roman', serif;">
    <section>
        <p style="margin-top:0pt; margin-bottom:0pt; text-align:center; line-height:normal; font-size:12pt">
            <strong><u><span style="font-family:'Times New Roman'; ">BERITA ACARA
                @switch($peserta->seminar->jenis_seminar)
                    @case('1')
                        SEMINAR PROPOSAL TUGAS AKHIR
                        @break
                    @case('2')
                        SEMINAR HASIL TUGAS AKHIR
                        @break
                    @case('3')
                        SIDANG KOLOKIUM TUGAS AKHIR
                    @break
                    @default
                        SEMINAR PROPOSAL TUGAS AKHIR
                    @break
                @endswitch
            </span></u></strong>
        </p>
        <p style="margin-top:0pt; margin-bottom:0pt; text-align:center; line-height:normal; font-size:12pt">
            <strong><span style="font-family:'Times New Roman'; ">&#xa0;</span></strong>
        </p>
        <p style="margin-top:0pt; margin-bottom:0pt; line-height:normal; font-size:12pt">
            <strong><span style="font-family:'Times New Roman'; ">DENGAN INI MENYATAKAN BAHWA PADA :</span></strong>
        </p>
        <p style="margin-top:0pt; margin-bottom:0pt; line-height:normal; font-size:12pt">
            <strong><span style="font-family:'Times New Roman'; ">&#xa0;</span></strong>
        </p>
        <table cellspacing="0" cellpadding="0" style="margin-left:35.2pt; border-collapse:collapse">
            <tr>
                <td style="width:141.75pt; vertical-align:top">
                    <p style="margin-top:0pt; margin-bottom:0pt; font-size:12pt">
                        <span style="font-family:'Times New Roman'">HARI/ TANGGAL</span>
                    </p>
                </td>
                <td style="width:7.1pt; vertical-align:top">
                    <p style="margin-top:0pt; margin-bottom:0pt; font-size:12pt">
                        <span style="font-family:'Times New Roman'">:</span>
                    </p>
                </td>
                <td style="width:255.4pt; vertical-align:top">
                    <p style="margin-top:0pt; margin-bottom:0pt; font-size:12pt">
                        <span style="font-family:'Times New Roman'">{{ \App\Helpers\DateHelper::formatTanggalIndonesia($peserta->tanggal, 'EEEE, d MMMM yyyy') }}</span>
                    </p>
                </td>
            </tr>
            <tr>
                <td style="width:141.75pt; vertical-align:top">
                    <p style="margin-top:0pt; margin-bottom:0pt; font-size:12pt">
                        <span style="font-family:'Times New Roman'">WAKTU</span>
                    </p>
                </td>
                <td style="width:7.1pt; vertical-align:top">
                    <p style="margin-top:0pt; margin-bottom:0pt; font-size:12pt">
                        <span style="font-family:'Times New Roman'">:</span>
                    </p>
                </td>
                <td style="width:255.4pt; vertical-align:top">
                    <p style="margin-top:0pt; margin-bottom:0pt; font-size:12pt">
                        <span style="font-family:'Times New Roman'">08.00 WIB</span>
                    </p>
                </td>
            </tr>
            <tr>
                <td style="width:141.75pt; vertical-align:top">
                    <p style="margin-top:0pt; margin-bottom:0pt; font-size:12pt">
                        <span style="font-family:'Times New Roman'">BERTEMPAT DI</span>
                    </p>
                </td>
                <td style="width:7.1pt; vertical-align:top">
                    <p style="margin-top:0pt; margin-bottom:0pt; font-size:12pt">
                        <span style="font-family:'Times New Roman'">:</span>
                    </p>
                </td>
                <td style="width:255.4pt; vertical-align:top">
                    <p style="margin-top:0pt; margin-bottom:0pt; font-size:12pt">
                        <span style="font-family:'Times New Roman'">{{ $peserta->ruang }}</span>
                    </p>
                </td>
            </tr>
        </table>
        <p style="margin-top:0pt; margin-bottom:0pt; line-height:normal; font-size:12pt">
            <span style="font-family:'Times New Roman'">&#xa0;</span>
        </p>
        <p style="margin-top:0pt; margin-bottom:0pt; line-height:normal; font-size:12pt">
            <span style="font-family:'Times New Roman', serif; word-break: keep-all">TELAH BERLANGSUNG @switch($peserta->seminar->jenis_seminar)
                @case('1')
                    SEMINAR PROPOSAL TUGAS AKHIR
                    @break
                @case('2')
                    SEMINAR HASIL TUGAS AKHIR
                    @break
                @case('3')
                    SIDANG KOLOKIUM TUGAS AKHIR
                @break
                @default
                    SEMINAR PROPOSAL TUGAS AKHIR
                @break
            @endswitch DENGAN PESERTA :</span>
        </p>
        <p style="margin-top:0pt; margin-bottom:0pt; line-height:normal; font-size:12pt">
            <span style="font-family:'Times New Roman'">&#xa0;</span>
        </p>
        <table cellspacing="0" cellpadding="0" style="margin-left:35.2pt; border-collapse:collapse">
            <tr>
                <td style="width:141.75pt; vertical-align:top">
                    <p style="margin-top:0pt; margin-bottom:0pt; font-size:12pt">
                        <span style="font-family:'Times New Roman'">NAMA MAHASISWA</span>
                    </p>
                </td>
                <td style="width:7.1pt; vertical-align:top">
                    <p style="margin-top:0pt; margin-bottom:0pt; font-size:12pt">
                        <span style="font-family:'Times New Roman'">:</span>
                    </p>
                </td>
                <td style="width:255.4pt; vertical-align:top">
                    <p style="margin-top:0pt; margin-bottom:0pt; font-size:12pt">
                        <span style="font-family:'Times New Roman'">{{ $peserta->mahasiswa->name }}</span>
                    </p>
                </td>
            </tr>
            <tr>
                <td style="width:141.75pt; vertical-align:top">
                    <p style="margin-top:0pt; margin-bottom:0pt; font-size:12pt">
                        <span style="font-family:'Times New Roman'">NIM</span>
                    </p>
                </td>
                <td style="width:7.1pt; vertical-align:top">
                    <p style="margin-top:0pt; margin-bottom:0pt; font-size:12pt">
                        <span style="font-family:'Times New Roman'">:</span>
                    </p>
                </td>
                <td style="width:255.4pt; vertical-align:top">
                    <p style="margin-top:0pt; margin-bottom:0pt; font-size:12pt">
                        <span style="font-family:'Times New Roman'">{{ $peserta->mhs_nim }}</span>
                    </p>
                </td>
            </tr>
            <tr>
                <td style="width:141.75pt; vertical-align:top">
                    <p style="margin-top:0pt; margin-bottom:0pt; font-size:12pt">
                        <span style="font-family:'Times New Roman'">JUDUL SKRIPSI</span>
                    </p>
                </td>
                <td style="width:7.1pt; vertical-align:top">
                    <p style="margin-top:0pt; margin-bottom:0pt; font-size:12pt">
                        <span style="font-family:'Times New Roman'">:</span>
                    </p>
                </td>
                <td style="width:255.4pt; vertical-align:top">
                    <p style="margin-top:0pt; margin-bottom:0pt; font-size:12pt">
                        <span style="font-family:'Times New Roman'">{{ $peserta->mahasiswa->judulLulus->judul }}</span>
                    </p>
                </td>
            </tr>
        </table>
        <p style="margin-top:0pt; margin-bottom:0pt; line-height:normal; font-size:12pt">
            <span style="font-family:'Times New Roman'">&#xa0;</span>
        </p>
        <p style="margin-top:0pt; margin-bottom:0pt; line-height:normal; font-size:12pt">
            <span style="font-family:'Times New Roman'">DINYATAKAN :</span><span style="width:21.01pt; font-family:'Times New Roman'; display:inline-block">&#xa0;</span>
            <span style="width:36pt; font-family:'Times New Roman'; display:inline-block">&#xa0;</span>
            <span style="width:36pt; font-family:'Times New Roman'; display:inline-block">&#xa0;</span>
            <span style="font-family:'Times New Roman'">DENGAN NILAI :</span>
        </p>
        <p style="margin-top:0pt; margin-bottom:0pt; line-height:normal; font-size:12pt">
            <span style="font-family:'Times New Roman'">&#xa0;</span>
        </p>
        <table cellspacing="0" cellpadding="0" style="border-collapse:collapse">
            <tr style="height:13.65pt">
                <td style="width:113.4pt; vertical-align:top">
                    <p style="margin-top:0pt; margin-bottom:0pt; font-size:12pt">
                        <span style="font-family:'Times New Roman'">DENGAN CATATAN</span>
                    </p>
                </td>
                <td style="width:6.85pt; vertical-align:top">
                    <p style="margin-top:0pt; margin-bottom:0pt; font-size:12pt">
                        <span style="font-family:'Times New Roman'">:</span>
                    </p>
                </td>
                <td style="width:319.95pt; vertical-align:top">
                    <p style="margin-top:0pt; margin-bottom:0pt; font-size:12pt">
                        <span style="font-family:'Times New Roman'">MEMPERBAIKI LAPORAN SEPERTI YANG TERCANTUM DALAM MINIT SIDANG KOLOKIUM TUGAS AKHIR</span>
                    </p>
                </td>
            </tr>
        </table>
        <p style="margin-top:0pt; margin-left:108pt; margin-bottom:0pt; text-indent:36pt; line-height:normal; font-size:12pt">
            <span style="font-family:'Times New Roman'">&#xa0;</span>
        </p>
        <p style="margin-top:0pt; margin-left:108pt; margin-bottom:0pt; text-indent:36pt; line-height:normal; font-size:12pt">
            <span style="font-family:'Times New Roman'">BUKIT INDAH, {{ \App\Helpers\DateHelper::formatTanggalIndonesia($peserta->tanggal, 'EEEE, d MMMM yyyy') }}</span>
        </p>
        <p style="margin-top:0pt; margin-bottom:0pt; line-height:normal; font-size:12pt">
            <span style="font-family:'Times New Roman'">&#xa0;</span>
        </p>
        <p style="margin-top:0pt; margin-bottom:0pt; margin-left:163.05pt; line-height:normal; font-size:12pt">
            <strong><span style="font-family:'Times New Roman'; ">TIM PEMBIMBING</span></strong>
        </p>
        <table cellspacing="0" cellpadding="0" style="margin-left:21.05pt; border-collapse:collapse">
            <tr>
                <td style="width:134.9pt; vertical-align:top">
                    <p style="margin-top:0pt; margin-bottom:0pt; text-align:center; font-size:12pt">
                        <strong><span style="font-family:'Times New Roman'; ">UTAMA</span></strong>
                    </p>
                </td>
                <td style="width:72.1pt; vertical-align:top">
                    <p style="margin-top:0pt; margin-bottom:0pt; text-align:center; font-size:12pt">
                        <span style="font-family:'Times New Roman'">&#xa0;</span>
                    </p>
                </td>
                <td style="width:62.55pt; vertical-align:top">
                    <p style="margin-top:0pt; margin-bottom:0pt; text-align:center; font-size:12pt">
                        <span style="font-family:'Times New Roman'">&#xa0;</span>
                    </p>
                </td>
                <td style="width:160.7pt; vertical-align:top">
                    <p style="margin-top:0pt; margin-bottom:0pt; text-align:center; font-size:12pt">
                        <strong><span style="font-family:'Times New Roman'; ">PENDAMPING</span></strong>
                    </p>
                </td>
            </tr>
            <tr style="height:64.75pt">
                <td style="width:134.9pt; vertical-align:top">
                    <p style="margin-top:0pt; margin-bottom:0pt; font-size:12pt">
                        <span style="font-family:'Times New Roman'">&#xa0;</span>
                    </p>
                </td>
                <td style="width:72.1pt; vertical-align:top">
                    <p style="margin-top:0pt; margin-bottom:0pt; font-size:12pt">
                        <span style="font-family:'Times New Roman'">&#xa0;</span>
                    </p>
                </td>
                <td style="width:62.55pt; vertical-align:top">
                    <p style="margin-top:0pt; margin-bottom:0pt; font-size:12pt">
                        <span style="font-family:'Times New Roman'">&#xa0;</span>
                    </p>
                </td>
                <td style="width:160.7pt; vertical-align:top">
                    <p style="margin-top:0pt; margin-bottom:0pt; font-size:12pt">
                        <span style="font-family:'Times New Roman'">&#xa0;</span>
                    </p>
                </td>
            </tr>
            <tr>
                <td style="width:134.9pt; vertical-align:top">
                    <p style="margin-top:0pt; margin-bottom:0pt; font-size:12pt">
                        <span style="font-family:'Times New Roman'">{{ $peserta->pembimbing->where('jenis','0')->first()->dosen->name}}</span>
                    </p>
                    <p style="margin-top:0pt; margin-bottom:0pt; font-size:12pt">
                        <span style="font-family:'Times New Roman'">NIP. {{ $peserta->pembimbing->where('jenis','0')->first()->dosen->nip}}</span>
                    </p>
                </td>
                <td style="width:72.1pt; vertical-align:top">
                    <p style="margin-top:0pt; margin-bottom:0pt; font-size:12pt">
                        <span style="font-family:'Times New Roman'">&#xa0;</span>
                    </p>
                </td>
                <td style="width:62.55pt; vertical-align:top">
                    <p style="margin-top:0pt; margin-bottom:0pt; font-size:12pt">
                        <span style="font-family:'Times New Roman'">&#xa0;</span>
                    </p>
                </td>
                <td style="width:160.7pt; vertical-align:top">
                    <p style="margin-top:0pt; margin-bottom:0pt; font-size:12pt">
                        <span style="font-family:'Times New Roman'">{{ $peserta->pembimbing->where('jenis','1')->first()->dosen->name}}</span>
                    </p>
                    <p style="margin-top:0pt; margin-bottom:0pt; font-size:12pt">
                        <span style="font-family:'Times New Roman'">NIP. {{ $peserta->pembimbing->where('jenis','1')->first()->dosen->nip}}</span>
                    </p>
                </td>
            </tr>
        </table>
        <p style="margin-top:0pt; margin-bottom:0pt; line-height:normal; font-size:12pt">
            <span style="font-family:'Times New Roman'">&#xa0;</span>
        </p>
        <p style="margin-top:0pt; margin-bottom:0pt; margin-left:168.05pt; line-height:normal; font-size:12pt">
            <strong><span style="font-family:'Times New Roman'; ">TIM PENGUJI</span></strong>
        </p>
        <table cellspacing="0" cellpadding="0" style="margin-left:21.05pt; border-collapse:collapse">
            <tr>
                <td style="width:134.9pt; vertical-align:top">
                    <p style="margin-top:0pt; margin-bottom:0pt; text-align:center; font-size:12pt">
                        <strong><span style="font-family:'Times New Roman'; ">KETUA</span></strong>
                    </p>
                </td>
                <td style="width:72.1pt; vertical-align:top">
                    <p style="margin-top:0pt; margin-bottom:0pt; text-align:center; font-size:12pt">
                        <span style="font-family:'Times New Roman'">&#xa0;</span>
                    </p>
                </td>
                <td style="width:62.55pt; vertical-align:top">
                    <p style="margin-top:0pt; margin-bottom:0pt; text-align:center; font-size:12pt">
                        <span style="font-family:'Times New Roman'">&#xa0;</span>
                    </p>
                </td>
                <td style="width:160.7pt; vertical-align:top">
                    <p style="margin-top:0pt; margin-bottom:0pt; text-align:center; font-size:12pt">
                        <strong><span style="font-family:'Times New Roman'; ">ANGGOTA</span></strong>
                    </p>
                </td>
            </tr>
            <tr style="height:66.25pt">
                <td style="width:134.9pt; vertical-align:top">
                    <p style="margin-top:0pt; margin-bottom:0pt; font-size:12pt">
                        <span style="font-family:'Times New Roman'">&#xa0;</span>
                    </p>
                </td>
                <td style="width:72.1pt; vertical-align:top">
                    <p style="margin-top:0pt; margin-bottom:0pt; font-size:12pt">
                        <span style="font-family:'Times New Roman'">&#xa0;</span>
                    </p>
                </td>
                <td style="width:62.55pt; vertical-align:top">
                    <p style="margin-top:0pt; margin-bottom:0pt; font-size:12pt">
                        <span style="font-family:'Times New Roman'">&#xa0;</span>
                    </p>
                </td>
                <td style="width:160.7pt; vertical-align:top">
                    <p style="margin-top:0pt; margin-bottom:0pt; font-size:12pt">
                        <span style="font-family:'Times New Roman'">&#xa0;</span>
                    </p>
                </td>
            </tr>
            <tr>
                <td style="width:134.9pt; vertical-align:top">
                    <p style="margin-top:0pt; margin-bottom:0pt; font-size:12pt">
                        <span style="font-family:'Times New Roman'">{{ $peserta->penguji->where('jenis','0')->first()->dosen->name}}</span>
                    </p>
                    <p style="margin-top:0pt; margin-bottom:0pt; font-size:12pt">
                        <span style="font-family:'Times New Roman'">NIP. {{ $peserta->penguji->where('jenis','0')->first()->dosen->nip}}</span>
                    </p>
                </td>
                <td style="width:72.1pt; vertical-align:top">
                    <p style="margin-top:0pt; margin-bottom:0pt; font-size:12pt">
                        <span style="font-family:'Times New Roman'">&#xa0;</span>
                    </p>
                </td>
                <td style="width:62.55pt; vertical-align:top">
                    <p style="margin-top:0pt; margin-bottom:0pt; font-size:12pt">
                        <span style="font-family:'Times New Roman'">&#xa0;</span>
                    </p>
                </td>
                <td style="width:160.7pt; vertical-align:top">
                    <p style="margin-top:0pt; margin-bottom:0pt; font-size:12pt">
                        <span style="font-family:'Times New Roman'">{{ $peserta->penguji->where('jenis','1')->first()->dosen->name}}</span>
                    </p>
                    <p style="margin-top:0pt; margin-bottom:0pt; font-size:12pt">
                        <span style="font-family:'Times New Roman'">NIP. {{ $peserta->penguji->where('jenis','1')->first()->dosen->nip}}</span>
                    </p>
                </td>
            </tr>
        </table>
        <p style="margin-top:0pt; margin-bottom:0pt; line-height:normal; font-size:12pt">
            <span style="font-family:'Times New Roman'">&#xa0;</span>
        </p>
        <p style="margin-top:0pt; margin-bottom:0pt; margin-left:163.05pt; line-height:normal; font-size:12pt">
            <span style="font-family:'Times New Roman'">MENGETAHUI :</span>
        </p>
        <p style="margin-top:0pt; margin-bottom:0pt; margin-left:100pt; line-height:normal; font-size:12pt">
            <span style="font-family:'Times New Roman'">KETUA PRODI {{ strtoupper($peserta->mahasiswa->prodi->name) }}</span>
        </p>
        <p style="margin-top:0pt; margin-bottom:0pt; text-align:center; line-height:normal; font-size:12pt">
            <span style="font-family:'Times New Roman'">&#xa0;</span>
        </p>
        <p style="margin-top:0pt; margin-bottom:0pt; text-align:center; line-height:normal; font-size:12pt">
            <span style="font-family:'Times New Roman'">&#xa0;</span>
        </p>
        <p style="margin-top:0pt; margin-bottom:0pt; text-align:center; line-height:normal; font-size:12pt">
            <span style="font-family:'Times New Roman'">&#xa0;</span>
        </p>
        <p style="margin-top:0pt; margin-bottom:0pt; text-align:center; line-height:normal; font-size:12pt">
            <span style="font-family:'Times New Roman'">&#xa0;</span>
        </p>
        <p style="margin-top:0pt; margin-left:145pt; margin-bottom:0pt; line-height:normal; font-size:12pt">
            <span style="font-family:'Times New Roman'">{{ $peserta->mahasiswa->prodi->kaprodi->dosen->name }}</span>
        </p>
        <p style="margin-top:0pt; margin-left:145pt; margin-bottom:0pt; line-height:normal; font-size:12pt">
            <span style="font-family:'Times New Roman'">NIP. {{ $peserta->mahasiswa->prodi->kaprodi->dosen->nip }}</span>
        </p>
    </section>
</body>
</html>
