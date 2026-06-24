<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Cetak Berkas MINIT Seminar | Universitas Malikussaleh</title>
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
    <div>
        <div style="clear:both">
            <p style="margin-top:0pt; margin-left:60.7pt; margin-bottom:0pt; text-align:center">
                <span style="height:0pt; text-align:left; display:block; position:absolute; z-index:-65537">
                    <img src="{{ URL::asset('images/unimal-logo.png') }}" width="114" height="113" alt="" style="margin-top:-2pt; margin-left:-60.95pt; position:absolute">
                </span>
                KEMENTERIAN PENDIDIKAN, KEBUDAYAAN, RISET DAN TEKNOLOGI
            </p>
            <p style="margin-top:0pt; margin-left:56.7pt; margin-bottom:0pt; text-align:center; font-size:14pt">
                UNIVERSITAS MALIKUSSALEH
            </p>
            <p style="margin-top:0pt; margin-left:56.7pt; margin-bottom:0pt; text-align:center; font-size:14pt">
                <strong>{{ strtoupper($peserta->mahasiswa->fakultas->name) }}</strong>
            </p>
            <p style="margin-top:0pt; margin-left:56.7pt; margin-bottom:0pt; text-align:center; font-size:10pt">
                {{ $peserta->mahasiswa->fakultas->alamat }} – Aceh ({{ $peserta->mahasiswa->fakultas->kode_pos }})
            </p>
            <p style="margin-top:0pt; margin-left:56.7pt; margin-bottom:0pt; text-align:center; font-size:10pt">
                Telepon. {{ $peserta->mahasiswa->fakultas->telepon }} Faks. {{ $peserta->mahasiswa->fakultas->faks }}
            </p>
            <p style="margin-top:0pt; margin-left:56.7pt; margin-bottom:0pt; text-align:center">
                <span style="font-size:10pt">Laman : </span><a href="{{ $peserta->mahasiswa->fakultas->website }}" style="text-decoration:none"><u><span style="font-size:10pt; color:#0000ff">{{ $peserta->mahasiswa->fakultas->website }}</span></u></a><span style="font-size:10pt"> Email: </span><a href="mailto:{{ $peserta->mahasiswa->fakultas->email }}" style="text-decoration:none"><u><span style="font-size:10pt; color:#0000ff">{{ $peserta->mahasiswa->fakultas->email }}</span></u></a>
            </p>
            <p style="margin-top:4pt; margin-bottom:4pt; border-top: 2px solid black; width: 100%;"></p>
        </div>
        <p style="margin-top:0pt; margin-bottom:0pt; text-align:center; font-size:14pt">
            <strong><u>MINIT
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
            @endswitch   </u></strong>
        </p>
        <p style="margin-top:0pt; margin-bottom:0pt">
            &#xa0;
        </p>
        <table cellspacing="0" cellpadding="0" style="width:495.9pt; border-collapse:collapse">
            <tr>
                <td style="width:158.35pt; padding-right:5.4pt; padding-left:5.4pt; vertical-align:top">
                    <p style="margin-top:0pt; margin-bottom:0pt; font-size:12pt">
                        Pelaksanaan Seminar Proposal
                    </p>
                </td>
                <td style="width:3.35pt; padding-right:5.4pt; padding-left:5.4pt; vertical-align:top">
                    <p style="margin-top:0pt; margin-bottom:0pt; font-size:12pt">
                        :
                    </p>
                </td>
                <td style="width:301.8pt; padding-right:5.4pt; padding-left:5.4pt; vertical-align:top">
                    <p style="margin-top:0pt; margin-bottom:0pt; font-size:12pt">
                        Semester {{ $peserta->seminar->semester->semester }} T.A. {{ $peserta->seminar->semester->name }}
                    </p>
                </td>
            </tr>
            <tr>
                <td style="width:158.35pt; padding-right:5.4pt; padding-left:5.4pt; vertical-align:top">
                    <p style="margin-top:0pt; margin-bottom:0pt; font-size:12pt">
                        Hari, Tanggal
                    </p>
                </td>
                <td style="width:3.35pt; padding-right:5.4pt; padding-left:5.4pt; vertical-align:top">
                    <p style="margin-top:0pt; margin-bottom:0pt; font-size:12pt">
                        :
                    </p>
                </td>
                <td style="width:301.8pt; padding-right:5.4pt; padding-left:5.4pt; vertical-align:top">
                    <p style="margin-top:0pt; margin-bottom:0pt; font-size:12pt">
                        {{ \App\Helpers\DateHelper::formatTanggalIndonesia($peserta->tanggal, 'EEEE, d MMMM yyyy') }}
                    </p>
                </td>
            </tr>
            <tr>
                <td style="width:158.35pt; padding-right:5.4pt; padding-left:5.4pt; vertical-align:top">
                    <p style="margin-top:0pt; margin-bottom:0pt; font-size:12pt">
                        Tempat
                    </p>
                </td>
                <td style="width:3.35pt; padding-right:5.4pt; padding-left:5.4pt; vertical-align:top">
                    <p style="margin-top:0pt; margin-bottom:0pt; font-size:12pt">
                        :
                    </p>
                </td>
                <td style="width:301.8pt; padding-right:5.4pt; padding-left:5.4pt; vertical-align:top">
                    <p style="margin-top:0pt; margin-bottom:0pt; font-size:12pt">
                        {{ $peserta->ruang }}
                    </p>
                </td>
            </tr>
            <tr>
                <td style="width:158.35pt; padding-right:5.4pt; padding-left:5.4pt; vertical-align:top">
                    <p style="margin-top:0pt; margin-bottom:0pt; font-size:12pt">
                        Nama Mahasiswa
                    </p>
                </td>
                <td style="width:3.35pt; padding-right:5.4pt; padding-left:5.4pt; vertical-align:top">
                    <p style="margin-top:0pt; margin-bottom:0pt; font-size:12pt">
                        :
                    </p>
                </td>
                <td style="width:301.8pt; padding-right:5.4pt; padding-left:5.4pt; vertical-align:top">
                    <p style="margin-top:0pt; margin-bottom:0pt; font-size:12pt">
                        {{ $peserta->mahasiswa->name }}
                    </p>
                </td>
            </tr>
            <tr>
                <td style="width:158.35pt; padding-right:5.4pt; padding-left:5.4pt; vertical-align:top">
                    <p style="margin-top:0pt; margin-bottom:0pt; font-size:12pt">
                        NIM
                    </p>
                </td>
                <td style="width:3.35pt; padding-right:5.4pt; padding-left:5.4pt; vertical-align:top">
                    <p style="margin-top:0pt; margin-bottom:0pt; font-size:12pt">
                        :
                    </p>
                </td>
                <td style="width:301.8pt; padding-right:5.4pt; padding-left:5.4pt; vertical-align:top">
                    <p style="margin-top:0pt; margin-bottom:0pt; font-size:12pt">
                        {{ $peserta->mhs_nim }}
                    </p>
                </td>
            </tr>
            <tr>
                <td style="width:158.35pt; padding-right:5.4pt; padding-left:5.4pt; vertical-align:top">
                    <p style="margin-top:0pt; margin-bottom:0pt; font-size:12pt">
                        Judul Skripsi
                    </p>
                </td>
                <td style="width:3.35pt; padding-right:5.4pt; padding-left:5.4pt; vertical-align:top">
                    <p style="margin-top:0pt; margin-bottom:0pt; font-size:12pt">
                        :
                    </p>
                </td>
                <td style="width:301.8pt; padding-right:5.4pt; padding-left:5.4pt; vertical-align:top">
                    <p style="margin-top:0pt; margin-bottom:0pt; text-align:justify; font-size:12pt">
                        {{ $peserta->mahasiswa->judulLulus->judul }}
                    </p>
                </td>
            </tr>
            <tr>
                <td style="width:158.35pt; padding-right:5.4pt; padding-left:5.4pt; vertical-align:top">
                    <p style="margin-top:0pt; margin-bottom:0pt; font-size:12pt">
                        Pembimbing Utama
                    </p>
                </td>
                <td style="width:3.35pt; padding-right:5.4pt; padding-left:5.4pt; vertical-align:top">
                    <p style="margin-top:0pt; margin-bottom:0pt; font-size:12pt">
                        :
                    </p>
                </td>
                <td style="width:301.8pt; padding-right:5.4pt; padding-left:5.4pt; vertical-align:top">
                    <p style="margin-top:0pt; margin-bottom:0pt; font-size:12pt">
                        {{ $peserta->pembimbing->where('jenis','0')->first()->dosen->name }}
                    </p>
                    <p style="margin-top:0pt; margin-bottom:0pt; font-size:12pt">
                        NIP. {{ $peserta->pembimbing->where('jenis','0')->first()->dosen->nip }}
                    </p>
                </td>
            </tr>
            <tr>
                <td style="width:158.35pt; padding-right:5.4pt; padding-left:5.4pt; vertical-align:top">
                    <p style="margin-top:0pt; margin-bottom:0pt; font-size:12pt">
                        Pembimbing Pendamping
                    </p>
                </td>
                <td style="width:3.35pt; padding-right:5.4pt; padding-left:5.4pt; vertical-align:top">
                    <p style="margin-top:0pt; margin-bottom:0pt; font-size:12pt">
                        :
                    </p>
                </td>
                <td style="width:301.8pt; padding-right:5.4pt; padding-left:5.4pt; vertical-align:top">
                    <p style="margin-top:0pt; margin-bottom:0pt; font-size:12pt">
                        {{ $peserta->pembimbing->where('jenis','1')->first()->dosen->name }}
                    </p>
                    <p style="margin-top:0pt; margin-bottom:0pt; font-size:12pt">
                        NIP. {{ $peserta->pembimbing->where('jenis','0')->first()->dosen->nip }}
                    </p>
                </td>
            </tr>
        </table>
        <p style="margin-top:0pt; margin-bottom:0pt">
            <span style="width:36pt; display:inline-block">&#xa0;</span>
        </p>
        <p style="margin-top:0pt; margin-bottom:0pt; text-indent:36pt">
            &#xa0;
        </p>
        <table cellspacing="0" cellpadding="0" style="width:494.3pt; border:0.75pt solid #000000; border-collapse:collapse">
            <tr>
                <td style="width:17.7pt; border-right-style:solid; border-right-width:0.75pt; border-bottom-style:solid; border-bottom-width:0.75pt; padding-right:5.03pt; padding-left:5.03pt; vertical-align:top">
                    <p style="margin-top:0pt; margin-bottom:0pt; text-align:center; font-size:12pt">
                        <strong>No.</strong>
                    </p>
                </td>
                <td style="width:329pt; border-right-style:solid; border-right-width:0.75pt; border-left-style:solid; border-left-width:0.75pt; border-bottom-style:solid; border-bottom-width:0.75pt; padding-right:5.03pt; padding-left:5.03pt; vertical-align:top">
                    <p style="margin-top:0pt; margin-bottom:0pt; text-align:center; font-size:12pt">
                        <strong>Komentar</strong>
                    </p>
                </td>
                <td style="width:60.7pt; border-right-style:solid; border-right-width:0.75pt; border-left-style:solid; border-left-width:0.75pt; border-bottom-style:solid; border-bottom-width:0.75pt; padding-right:5.03pt; padding-left:5.03pt; vertical-align:top">
                    <p style="margin-top:0pt; margin-bottom:0pt; text-align:center; font-size:12pt">
                        <strong>Keterangan/ Dosen</strong>
                    </p>
                </td>
                <td style="width:42.95pt; border-left-style:solid; border-left-width:0.75pt; border-bottom-style:solid; border-bottom-width:0.75pt; padding-right:5.03pt; padding-left:5.03pt; vertical-align:top">
                    <p style="margin-top:0pt; margin-bottom:0pt; text-align:center; font-size:12pt">
                        <strong>Paraf</strong>
                    </p>
                </td>
            </tr>
            <tr style="height:151.3pt">
                <td style="width:17.7pt; border-top-style:solid; border-top-width:0.75pt; border-right-style:solid; border-right-width:0.75pt; padding-right:5.03pt; padding-left:5.03pt; vertical-align:top">
                    <p style="margin-top:0pt; margin-bottom:0pt; font-size:12pt">
                        &#xa0;
                    </p>
                </td>
                <td style="width:329pt; border-top-style:solid; border-top-width:0.75pt; border-right-style:solid; border-right-width:0.75pt; border-left-style:solid; border-left-width:0.75pt; padding-right:5.03pt; padding-left:5.03pt; vertical-align:top">
                    <p style="margin-top:0pt; margin-bottom:0pt; font-size:12pt">
                        &#xa0;
                    </p>
                </td>
                <td style="width:60.7pt; border-top-style:solid; border-top-width:0.75pt; border-right-style:solid; border-right-width:0.75pt; border-left-style:solid; border-left-width:0.75pt; padding-right:5.03pt; padding-left:5.03pt; vertical-align:top">
                    <p style="margin-top:0pt; margin-bottom:0pt; font-size:12pt">
                        &#xa0;
                    </p>
                </td>
                <td style="width:42.95pt; border-top-style:solid; border-top-width:0.75pt; border-left-style:solid; border-left-width:0.75pt; padding-right:5.03pt; padding-left:5.03pt; vertical-align:top">
                    <p style="margin-top:0pt; margin-bottom:0pt; font-size:12pt">
                        &#xa0;
                    </p>
                </td>
            </tr>
        </table>
        <p style="margin-top:4pt; margin-bottom:0pt">
            Note : Paraf oleh dosen yang memberi rekomendasi diberikan setelah hasil rekomendasi selesai
        </p>
        <p style="margin-top:0pt; margin-left:269.35pt; margin-bottom:0pt">
            &#xa0;
        </p>
        <p style="margin-top:0pt; margin-left:269.35pt; margin-bottom:0pt">
            Mengetahui,
        </p>
        <p style="margin-top:0pt; margin-left:269.35pt; margin-bottom:0pt">
            Dosen,
        </p>
        <p style="margin-top:0pt; margin-left:269.35pt; margin-bottom:0pt">
            &#xa0;
        </p>
        <p style="margin-top:0pt; margin-left:269.35pt; margin-bottom:0pt">
            &#xa0;
        </p>
        <h1 style="margin-top:0pt; margin-left:269.35pt; margin-bottom:0pt; page-break-after:avoid; font-size:12pt">
            {{ $peserta->pembimbing->where('jenis','0')->first()->dosen->name }}
        </h1>
        <h1 style="margin-top:0pt; margin-left:269.35pt; margin-bottom:0pt; page-break-after:avoid; font-size:12pt">
            <span style="font-weight:normal">NIP. {{ $peserta->pembimbing->where('jenis','0')->first()->dosen->nip }}</span>
        </h1>
        <p style="margin-top:0pt; margin-bottom:8pt; line-height:108%">
            &#xa0;
        </p>
    </div>
</body>
</html>
