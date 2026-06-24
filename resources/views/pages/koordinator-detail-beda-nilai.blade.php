@extends('layouts.master')
@section('title') @lang('translation.dashboards') @endsection
@section('content')

<div class="row">
    <div class="col-xl-6">
        <div class="card">
            <div class="card-header align-items-center d-flex">
                <h4 class="card-title mb-0 flex-grow-1">Detail Mahasiswa</h4>
            </div>
            <div class="card-body">
                <table class="table table-wrap">
                    <tr>
                        <th>Nama</th>
                        <td>: </td>
                        <td>{{ $peserta->mahasiswa->name }}</td>
                    </tr>
                    <tr>
                        <th>NIM</th>
                        <td>: </td>
                        <td>{{ $peserta->mahasiswa->nim }}</td>
                    </tr>
                    <tr>
                        <th>Fakultas</th>
                        <td>: </td>
                        <td>{{ $peserta->mahasiswa->fakultas->name }}</td>
                    </tr>
                    <tr>
                        <th>Jurusan/Program Studi</th>
                        <td>: </td>
                        <td>{{ $peserta->mahasiswa->jurusan->name.'/'.$peserta->mahasiswa->prodi->name }}</td>
                    </tr>
                    <tr>
                        <th>Judul Tugas Akhir</th>
                        <td>: </td>
                        <td>
                            @if ($judul)
                                {{ $judul->judul }}
                            @else
                                Belum ada judul yang di approve <a href="/judul">Cek Proses</a> Pengajuan Judul
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <th>Proses Terakhir</th>
                        <td>: </td>
                        <td>
                            @if ($judul)
                                @switch($judul->proses)
                                    @case(0)
                                        Pengajuan Judul
                                        @break
                                    @case(1)
                                        Seminar Proposal
                                        @break
                                    @case(2)
                                        Seminar Hasil
                                        @break
                                    @case(3)
                                        Sidang Akhir
                                        @break  
                                
                                    @default
                                        Pengajuan Judul
                                @endswitch
                            @else
                            Pengajuan Judul
                            @endif
                        </td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
    <div class="col-xl-6">
        <div class="card">
            <div class="card-header align-items-center d-flex">
                <h4 class="card-title mb-0 flex-grow-1">Pembimbing dan Penguji</h4>
            </div>
            <div class="card-body">
                <table class="table table-wrap">
                    <h4>Pembimbing</h4>
                    @php
                        $pembimbing = $peserta->mahasiswa->pembimbing;
                    @endphp
                    @if ($pembimbing->count())
                        <tr>
                            <th width="30%">Pembimbing Utama</th>
                            <td>: </td>
                            <td>
                                @php
                                    $pembimbing1 = $peserta->mahasiswa->pembimbing->where('jenis', '0')->first()
                                @endphp
                                {{ $pembimbing1->dosen->name }}
                            </td>
                        </tr>
                        <tr>
                            <th>Pembimbing Pendamping</th>
                            <td>: </td>
                            <td>
                                @php
                                    $pembimbing1 = $peserta->mahasiswa->pembimbing->where('jenis', '1')->first()
                                @endphp
                                {{ $pembimbing1->dosen->name }}
                            </td>
                        </tr>
                    @else
                    <tr>
                        <td rowspan="2">
                            <span class="alert alert-warning">
                                Pembimbing anda belum ditunjuk
                            </span>
                        </td>
                    </tr>
                    @endif
                </table>
                <table class="table table-wrap">
                    <h4>Penguji</h4>
                    @php
                        $pengujis = $peserta->mahasiswa->penguji;
                    @endphp
                    @if ($pengujis->count())
                        @foreach ($pengujis as $penguji)
                            <tr>
                                <th width="30%">Penguji {{ $loop->iteration }}</th>
                                <td>: </td>
                                <td>
                                    {{ $penguji->dosen->name }}
                                </td>
                            </tr>
                        @endforeach
                    @else
                        <tr>
                            <td rowspan="2">
                                <span class="alert alert-warning">
                                    Penguji anda belum ditunjuk
                                </span>
                            </td>
                        </tr>
                    @endif
                    
                    {{-- <tr>
                        <th>Penguji II</th>
                        <td>: </td>
                        <td>
                        </td>
                    </tr> --}}
                </table>
            </div>
        </div>
    </div>
    <div class="col-xl-12">
        <div class="card">
            <div class="card-header align-items-center d-flex">
                <h4 class="card-title mb-0 flex-grow-1">Komisi Penilaian Seminar</h4>
                {{-- <a href="/import/dosen" class="btn btn-md btn-secondary float-end" style="margin-right: 4px">Import Dosen</a> --}}
                {{-- <a href="/jadwal-seminar/create" class="btn btn-md btn-primary float-end">Tambah Jadwal</a> --}}
            </div><!-- end card header -->

            <div class="card-body">
                <div class="live-preview">
                    <div class="table-responsive">
                        <table class="table align-middle table-nowrap mb-0" id="example">
                            <thead>
                                <tr>
                                    <th scope="col">#</th>
                                    <th scope="col">Dosen</th>
                                    <th scope="col">Nilai Total</th>
                                    <th scope="col">Komentar</th>
                                    <th scope="col">Keputusan</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($penilai as $p)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>
                                            {{ $p->dosen->name }}<br>
                                            NIDN:{{ $p->dosen->nidn }}
                                        </td>
                                        <td>{{ $p->nilai_total }}</td>
                                        <td>{{ $p->komentar }}</td>
                                        <td>
                                            @switch($p->status)
                                                @case(0)
                                                    Tidak Lulus
                                                    @break
                                                @case(1)
                                                    Lulus
                                                    @break
                                                @default
                                                    Belum diputuskan/dinilai
                                            @endswitch
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div><!-- end card -->
    </div>
    <!-- end col -->
</div>
<!-- end row -->

@endsection
@section('script')
<script src="{{ URL::asset('build/js/app.js') }}"></script>
<script src="{{ URL::asset('build/js/pages/datatables.init.js') }}"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
    let table = new DataTable('#example',);
});
</script>
@endsection
