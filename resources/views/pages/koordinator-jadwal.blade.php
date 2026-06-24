@extends('layouts.master')
@section('title') @lang('translation.dashboards') @endsection
@section('content')

<div class="row">
    <div class="col-xl-12">
        <div class="card">
            <div class="card-header align-items-center d-flex">
                <h4 class="card-title mb-0 flex-grow-1">Jadwal Seminar Progam Studi {{ $prodi->prodi->name }}</h4>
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
                                    <th scope="col">Tahun Akademik</th>
                                    {{-- <th scope="col">Program Studi</th> --}}
                                    <th scope="col">Jenis Seminar</th>
                                    <th scope="col">Tanggal Tutup Pendaftaran</th>
                                    <th scope="col">Peserta</th>
                                    <th scope="col">Action</th>
                                    {{-- <th scope="col">SK</th> --}}
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($seminar as $s)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $s->semester->semester.' '.$s->semester->name }}</td>
                                    {{-- <td>{{ $p->name }}</td> --}}
                                    <td>
                                        @switch($s->jenis_seminar)
                                        @case('1')
                                        {{ 'Seminar Proposal' }}
                                        @break
                                        @case('2')
                                        {{ 'Seminar Hasil' }}
                                        @break
                                        @case('3')
                                        {{ 'Sidang Kolokium' }}
                                        @break

                                        @default
                                        {{ 'Seminar Proposal' }}
                                        @break
                                        @endswitch
                                    </td>
                                    <td>{{ \App\Helpers\DateHelper::formatTanggalIndonesia($s->tgl_tutup, 'EEEE, d MMMM yyyy') }}</td>
                                    <td>
                                        <a href="/koordinator/peserta-seminar/{{ $s->slug }}" class="text-success">{{ $s->peserta->where('status_berkas','1')->count() }}</a>
                                    </td>
                                    <td>
                                        {{-- <a href="/jadwal-seminar/{{ $s->slug }}/edit" class="btn btn-sm btn-warning">Edit</a> --}}
                                        <a href="/jadwal-seminar/tutup/{{ $s->slug }}" class="btn btn-sm btn-info" title="Tutup Seminar"><span class="ri-checkbox-circle-line"></span></a>
                                        {{-- <button type="button" class="btn btn-sm btn-info">Dokumen SK</button> --}}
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
    document.addEventListener('DOMContentLoaded', function() {
        let table = new DataTable('#example', );
    });
</script>
@endsection