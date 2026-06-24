@extends('layouts.master')
@section('title') @lang('translation.dashboards') @endsection
@section('content')

<div class="row">
    <div class="col-xl-12">
        <div class="card">
            <div class="card-header align-items-center d-flex">
                <h4 class="card-title mb-0 flex-grow-1">Jadwal Seminar</h4>
                {{-- <a href="/import/dosen" class="btn btn-md btn-secondary float-end" style="margin-right: 4px">Import Dosen</a> --}}
                {{-- <a href="/fakultas/create" class="btn btn-md btn-primary float-end">Tambah Fakultas</a> --}}
            </div><!-- end card header -->

            <div class="card-body">
                <div class="live-preview">
                    <div class="table-responsive">
                        <table class="table align-middle table-nowrap mb-0" id="example">
                            <thead>
                                <tr>
                                    <th scope="col">#</th>
                                    <th scope="col">Tahun Akademik</th>
                                    <th scope="col">Jenis Seminar</th>
                                    <th scope="col">Tutup Pendaftaran</th>
                                    <th scope="col">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($jadwal as $j)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $j->semester->semester.' '.$j->semester->name }}</td>
                                        <td>
                                            @switch($j->jenis_seminar)
                                            @case('1')
                                                {{ 'Seminar Proposal' }}
                                                @break
                                            @case('2')
                                                {{ 'Seminar Hasil' }}
                                                @break
                                            @case('3')
                                                {{ 'Sidang Akhir' }}
                                                @break
                                        
                                            @default
                                            {{ 'Seminar Proposal' }}
                                            @break
                                        @endswitch
                                        </td>
                                        {{-- <td>{{ date('d-m-Y', strtotime($j->tgl_tutup)) }}</td> --}}
                                        <td>{{ \App\Helpers\DateHelper::formatTanggalIndonesia($j->tgl_tutup, 'EEEE, d MMMM yyyy') }}</td>
                                        <td>
                                            @if ($j->jenis_seminar == '1')
                                            @php
                                                $judul = $user->judul->where('status', '1');
                                                // $mahasiswa = $user->mahasiswa;
                                                // dd($user);
                                            @endphp
                                                @if ($judul->count() && $user->proses_ta == 0)
                                                    <a href="/mahasiswa/daftar-seminar/{{ $j->slug }}" class="btn btn-sm btn-success">Daftar</a>
                                                @else
                                                    Tidak bisa mendaftar
                                                @endif
                                            @endif
                                            @if ($j->jenis_seminar == '2')
                                            @php
                                                $judul = $user->judul->where('proses','1')
                                            @endphp
                                                @if ($judul->count())
                                                <a href="/mahasiswa/daftar-seminar/{{ $j->slug }}" class="btn btn-sm btn-success">Daftar</a>
                                                @else
                                                    Tidak bisa mendaftar
                                                @endif
                                            @endif
                                            @if ($j->jenis_seminar == '3')
                                            @php
                                                $judul = $user->judul->where('proses','2')
                                            @endphp
                                                @if ($judul->count())
                                                <a href="/mahasiswa/daftar-seminar/{{ $j->slug }}" class="btn btn-sm btn-success">Daftar</a>
                                                @else
                                                    Tidak bisa mendaftar
                                                @endif
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div><!-- end card-body -->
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
