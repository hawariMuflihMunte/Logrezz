@extends('layouts.master')
@section('title') Detail Sidang Akhir @endsection
@section('content')

<div class="row">
    <div class="col-xl-6">
        <div class="card">
            <div class="card-header align-items-center d-flex">
                <h4 class="card-title mb-0 flex-grow-1">List Mahasiswa Peserta Sidang</h4>
            </div><!-- end card header -->
            <div class="card-body">
                <table class="table table-wrap">
                    <tr>
                        <th>Program Studi</th>
                        <td>: </td>
                        <td>{{ $jadwal->prodi->name }}</td> 
                    </tr>
                    <tr>
                        <th>Semester</th>
                        <td>: </td>
                        <td>{{ $jadwal->semester->semester.' '.$jadwal->semester->name }}</td>
                    </tr>
                    <tr>
                        <th>Tanggal Sidang</th>
                        <td>: </td>
                        <td>{{ \App\Helpers\DateHelper::formatTanggalIndonesia($jadwal->tgl_tutup, 'EEEE, d MMMM yyyy') }}</td>
                    </tr>
                </table>
            </div>
        </div><!-- end card -->
    </div><!-- end col -->
    <div class="col-xl-12">
        <div class="card">
            <div class="card-body">
                <div class="live-preview">
                    <div class="table-responsive">
                        <table class="table align-middle table-wrap mb-0" id="example">
                            <thead>
                                <tr>
                                    <th scope="col">#</th>
                                    <th scope="col">Mahasiswa</th>
                                    <th scope="col">Judul</th>
                                    <th scope="col">Komisi Pembimbing</th>
                                    <th scope="col">Komisi Penguji</th>
                                    {{-- <th scope="col">Action</th> --}}
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($peserta as $item)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>
                                            {{ $item->mahasiswa->name }}<br>
                                            NIM: {{ $item->mhs_nim }}
                                        </td>
                                        <td>
                                            {{ $item->mahasiswa->judulLulus->judul }}
                                        </td>
                                        <td>
                                            @foreach ($item->mahasiswa->pembimbing as $key)
                                                {{ $key->dosen->name }}<br>
                                            @endforeach
                                        </td>
                                        <td>
                                            @foreach ($item->mahasiswa->penguji as $key)
                                                {{ $key->dosen->name }}<br>
                                            @endforeach
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div><!-- end card-body -->
        </div><!-- end card -->
    </div><!-- end col -->
</div><!-- end row -->

@endsection

@section('script')
<script src="{{ URL::asset('build/js/app.js') }}"></script>
<script src="{{ URL::asset('build/js/pages/datatables.init.js') }}"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        let table = new DataTable('#example', );
    });
</script>
@endsection
