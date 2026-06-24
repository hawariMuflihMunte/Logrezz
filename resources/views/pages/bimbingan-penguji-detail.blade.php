@extends('layouts.master')
@section('title') @lang('translation.dashboards') @endsection
@section('content')

<div class="row">
    <div class="col-xl-6">
        <div class="card">
            <div class="card-header align-items-center d-flex">
                <h4 class="card-title mb-0 flex-grow-1">Detail Proses Judul TA</h4>
            </div>
            <div class="card-body">
                <table class="table table-wrap">
                    <tr>
                        <th>Nama</th>
                        <td>: </td>
                        <td>{{ $mahasiswa->name }}</td>
                    </tr>
                    <tr>
                        <th>NIM</th>
                        <td>: </td>
                        <td>{{ $mahasiswa->nim }}</td>
                    </tr>
                    <tr>
                        <th>Fakultas</th>
                        <td>: </td>
                        <td>{{ $mahasiswa->fakultas->name }}</td>
                    </tr>
                    <tr>
                        <th>Jurusan/Program Studi</th>
                        <td>: </td>
                        <td>{{ $mahasiswa->jurusan->name.'/'.$mahasiswa->prodi->name }}</td>
                    </tr>
                    <tr>
                        <th>Judul Tugas Akhir</th>
                        <td>: </td>
                        <td>
                            @if ($mahasiswa->judulLulus)
                                {{ $mahasiswa->judulLulus->judul }}
                                @if ($utama && $mahasiswa->proses_ta != '0')
                                    <br><a href="#" class="badge badge-soft-danger" data-bs-toggle="modal" data-bs-target="#myModal">Edit Judul</a>
                                @endif
                            @else
                                Belum ada judul yang di approve <a href="/judul">Cek Proses</a> Pengajuan Judul
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <th>Proses Terakhir</th>
                        <td>: </td>
                        <td>
                            @if ($mahasiswa->judulLulus)
                                @switch($mahasiswa->judulLulus->proses)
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
                        $pembimbing = $mahasiswa->pembimbing;
                    @endphp
                    @if ($pembimbing->count())
                        <tr>
                            <th width="30%">Pembimbing Utama</th>
                            <td>: </td>
                            <td>
                                @php
                                    $pembimbing1 = $mahasiswa->pembimbing->where('jenis', '0')->first()
                                @endphp
                                {{ $pembimbing1->dosen->name }}
                            </td>
                        </tr>
                        <tr>
                            <th>Pembimbing Pendamping</th>
                            <td>: </td>
                            <td>
                                @php
                                    $pembimbing1 = $mahasiswa->pembimbing->where('jenis', '1')->first()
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
                        $pengujis = $mahasiswa->penguji;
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
                <h4 class="card-title mb-0 flex-grow-1">Riwayat Seminar</h4>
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
                                    <th scope="col">Jenis</th>
                                    <th scope="col">Tahun Akademik</th>
                                    <th scope="col">Tanggal / Ruang</th>
                                    <th scope="col">Hasil</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($mahasiswa->seminar as $p)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>
                                            @switch($p->seminar->jenis_seminar)
                                                @case('1')
                                                    Seminar Proposal
                                                    @break
                                                @case('2')
                                                    Seminar Hasil
                                                    @break
                                                @case('3')
                                                    Sidang Akhir
                                                    @break
                                                @default
                                                    
                                            @endswitch
                                        </td>
                                        <td>
                                            {{ $p->seminar->semester->semester.' '.$p->seminar->semester->name }}
                                        </td>
                                        <td>
                                            @if ($p->status_berkas == '0')
                                            <small class="badge text-bg-danger">verifikasi berkas</small>
                                            @php
                                                continue;
                                            @endphp
                                            @endif
                                            @if ($p->tanggal)
                                                Tanggal Seminar : {{ \App\Helpers\DateHelper::formatTanggalIndonesia($p->tanggal, 'EEEE, d MMMM yyyy') }}<br>
                                                Ruang Seminar : {{ $p->ruang }}
                                            @else
                                                <small class="badge text-bg-secondary">Menunggu Jadwal</small>
                                            @endif
                                        </td>
                                        <td>
                                            @switch($p->status)
                                                @case('1')
                                                    Lulus
                                                    @break
                                                @case('0')
                                                    Tidak Lulus
                                                    @break
                                                @default
                                                    Proses Penilaian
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
<!-- Default Modals -->
<div id="myModal" class="modal fade" tabindex="-1" aria-labelledby="myModalLabel" aria-hidden="true" style="display: none;">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="myModalLabel">Form Edit Judul Mahasiswa</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"> </button>
            </div>
            <div class="modal-body">
                <div class="alert alert-info">
                    <span class="ri-alert-fill"> </span>Perhatian <br>
                    Anda sebagai <strong>Pembimbing Utama</strong> dapat merubah judul mahasiswa sesuai dengan hasil dari <strong>Seminar Proposal</strong>
                </div>
                <form action="/dosen/updateJudul" method="POST" id="form-edit-judul">
                    @csrf
                    <div class="mb-3">
                        <label for="">Judul Mahasiswa</label>
                        <input type="hidden" name="id_judul" value="{{ $mahasiswa->judulLulus->id }}">
                        <textarea name="judul" id="judul" class="form-control" rows="5">{{ $mahasiswa->judulLulus->judul }}</textarea>
                    </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary" id="btnSimpan">Simpan Judul</button>
            </div>
        </form>

        </div><!-- /.modal-content -->
    </div><!-- /.modal-dialog -->
</div><!-- /.modal -->

@endsection
@section('script')
<script src="{{ URL::asset('build/js/app.js') }}"></script>
<script src="{{ URL::asset('build/js/pages/datatables.init.js') }}"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
    let table = new DataTable('#example',);
});
</script>
<script>
    $(document).ready(function() {
        $('#btnSimpan').on('click', function() {
            Swal.fire({
                title: 'Apakah Anda yakin?',
                text: "Judul Mahasiswa akan berubah",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Ya, Simpan'
            }).then((result) => {
                if (result.isConfirmed) {
                    // Jika pengguna mengklik "Yes", submit form secara manual
                    $('#form-edit-judul').submit();
                }
            });
        });
    });
</script>
@endsection
