@extends('layouts.master')
@section('title') @lang('translation.dashboards') @endsection
@section('content')

<div class="row">
    <div class="col-xl-12">
        <div class="card">
            <div class="card-header align-items-center d-flex">
                <h4 class="card-title mb-0 flex-grow-1">Kategori Penilaian Prodi {{ $prodi->prodi->name }}</h4>
                {{-- <a href="/import/dosen" class="btn btn-md btn-secondary float-end" style="margin-right: 4px">Import Dosen</a> --}}
                <a href="/koordinator/kategori-nilai/create" class="btn btn-md btn-primary float-end">Tambah Kategori</a>
            </div><!-- end card header -->

            <div class="card-body">
                <div class="live-preview">
                    <div class="table-responsive">
                        <table class="table align-middle table-nowrap mb-0" id="example">
                            <thead>
                                <tr>
                                    <th scope="col">#</th>
                                    <th scope="col">Jenis Seminar</th>
                                    <th scope="col">Kategori</th>
                                    <th scope="col">Persentase (%)</th>
                                    <th scope="col">Maksimal</th>
                                    <th scope="col">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($kategoriNilai as $k)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>
                                            @switch($k->jenis_seminar)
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
                                        <td>{{ $k->name }}</td>
                                        <td>{{ $k->persentase }} %</td>
                                        <td>{{ $k->maksimal }}</td>
                                        <td>    
                                            <a href="/koordinator/kategori-nilai/{{ $k->slug }}/edit" class="btn btn-sm btn-warning">Edit</a>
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
