@extends('layouts.master')
@section('title') @lang('translation.dashboards') @endsection
@section('content')

<div class="row">
    <div class="col-xl-12">
        <div class="card">
            <div class="card-header align-items-center d-flex">
                <h4 class="card-title mb-0 flex-grow-1">List Bimbingan dan Penguji</h4>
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
                                    <th scope="col">Proses Terakhir</th>
                                    <th scope="col">Komisi Pembimbing</th>
                                    <th scope="col">Komisi Penguji</th>
                                    <th scope="col">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($data as $key)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>
                                            {{ $key['namaMahasiswa'] }}<br>
                                            NIM : {{ $key['nim'] }}<br>
                                            Prodi : {{ $key['prodi'] }}
                                        </td>
                                        <td>
                                            @switch($key['proses'])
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
                                                {{ 'Pengajuan Judul' }}
                                                @break
                                            @endswitch
                                            <br>
                                            @if ($key['tanggal'] != '')
                                            {{ \App\Helpers\DateHelper::formatTanggalIndonesia($key['tanggal'], 'EEEE, d MMMM yyyy') }}
                                            @endif
                                        </td>
                                        <td>
                                            @foreach ($key['pembimbing'][0] as $item)
                                                {{ $item }}<br>
                                            @endforeach
                                        </td>
                                        <td>
                                            @foreach ($key['penguji'][0] as $item)
                                                {{ $item }}<br>
                                            @endforeach
                                        </td>
                                        <td>
                                            <a href="/dosen/bimbingan-penguji/detail/{{ $key['nim'] }}" class="btn btn-sm btn-info">Detail</a>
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
