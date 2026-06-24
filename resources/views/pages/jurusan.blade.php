@extends('layouts.master')
@section('title') @lang('translation.dashboards') @endsection
@section('content')

<div class="row">
    <div class="col-xl-12">
        <div class="card">
            <div class="card-header align-items-center d-flex">
                <h4 class="card-title mb-0 flex-grow-1">Jurusan</h4>
                {{-- <a href="/import/dosen" class="btn btn-md btn-secondary float-end" style="margin-right: 4px">Import Dosen</a> --}}
                <a href="/jurusan/create" class="btn btn-md btn-primary float-end">Tambah Jurusan</a>
            </div><!-- end card header -->

            <div class="card-body">
                <div class="live-preview">
                    <div class="table-responsive">
                        <table class="table align-middle table-nowrap mb-0" id="example">
                            <thead>
                                <tr>
                                    <th scope="col">#</th>
                                    <th scope="col">Kode</th>
                                    <th scope="col">Nama</th>
                                    <th scope="col">Fakultas</th>
                                    <th scope="col">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($jurusan as $j)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $j->kode }}</td>
                                        <td>{{ $j->name }}</td>
                                        <td>{{ $j->fakultas->name }}</td>
                                        <td>
                                            <a href="/jurusan/{{ $j->slug }}" class="btn btn-sm btn-primary">Detail</a>
                                            <a href="/jurusan/{{ $j->slug }}/edit" class="btn btn-sm btn-warning">Edit</a>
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
