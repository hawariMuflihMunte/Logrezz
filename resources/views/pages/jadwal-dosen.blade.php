@extends('layouts.master')
@section('title') @lang('translation.dashboards') @endsection
@section('content')

<div class="row">
    <div class="col-xl-12">
        <div class="alert alert-info">
            <span class="ri-alert-fill"> </span>Perhatian <br>
            Pada halaman ini sistem akan menampilan semua jadwal seminar anda pada <strong>3 Hari Mendatang</strong>, namun tombol <strong>Nilai</strong> akan aktif pada hari pelaksanaan seminar berlangsung.
        </div>
        <div class="card">
            <div class="card-header align-items-center d-flex">
                <h4 class="card-title mb-0 flex-grow-1">Jadwal Seminar</h4>
                {{-- <a href="/import/dosen" class="btn btn-md btn-secondary float-end" style="margin-right: 4px">Import Dosen</a> --}}
                {{-- <a href="/jadwal-seminar/create" class="btn btn-md btn-primary float-end">Tambah Jadwal</a> --}}
            </div><!-- end card header -->

            <div class="card-body">
                <div class="live-preview">
                    <div class="table-responsive">
                        <table class="table align-middle table-wrap mb-0" id="example">
                            <thead>
                                <tr>
                                    <th scope="col">#</th>
                                    <th scope="col">Mahasiswa</th>
                                    {{-- <th scope="col">Program Studi</th> --}}
                                    <th scope="col">Jenis Seminar</th>
                                    <th scope="col">Jadwal</th>
                                    <th scope="col">Status Nilai</th>
                                    <th scope="col">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($jadwal as $key)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>
                                            {{ $key['mahasiswa'] }}<br>
                                            NIM: {{ $key['nim'] }}<br>
                                            Prodi: {{ $key['prodi'] }}
                                        </td>
                                        <td>
                                            @switch($key['jenis_seminar'])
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
                                        <td>
                                            Tanggal: {{ \App\Helpers\DateHelper::formatTanggalIndonesia($key['jadwal']['tanggal'], 'EEEE, d MMMM yyyy') }}<br>
                                            Ruang: {{ $key['jadwal']['ruang'] }}
                                        </td>
                                        <td>
                                            @if ($key['nilai'] == 0)
                                                <span class="badge text-bg-warning">Belum dinilai</span>
                                            @else
                                                <span class="badge text-bg-success">Sudah dinilai</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if ($key['button'])
                                            <a href="/dosen/penilaian-seminar/{{ $key['id'] }}" class="btn btn-sm btn-info">Nilai</a>
                                            @else
                                            <button class="btn btn-sm btn-info" @disabled(true)>Nilai</button>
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
