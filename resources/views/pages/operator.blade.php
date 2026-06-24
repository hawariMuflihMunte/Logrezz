@extends('layouts.master')
@section('title') @lang('translation.dashboards') @endsection
@section('content')

<div class="row">
    <div class="col-xl-12">
        <div class="card">
            <div class="card-header align-items-center d-flex">
                <h4 class="card-title mb-0 flex-grow-1">Operator</h4>
                <a href="/operator/create" class="btn btn-md btn-primary float-end">Tambah Operator</a>
            </div><!-- end card header -->
            <div class="card-body">
                <div class="live-preview">
                    <div class="table-responsive">
                        <table class="table align-middle table-nowrap mb-0" id="example">
                            <thead>
                                <tr>
                                    <th scope="col">#</th>
                                    <th scope="col">NIP</th>
                                    <th scope="col">Nama</th>
                                    <th scope="col">Fakultas</th>
                                    <th scope="col">Jurusan</th>
                                    <th scope="col">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($operators as $o)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $o->nip }}</td>
                                        <td>{{ $o->name }}</td>
                                        <td>
                                            @if (!is_null($o->fakultas))
                                                {{ $o->fakultas->name }}
                                            @else
                                                @switch($o->jurusan_kode)
                                                    @case('77')
                                                        {{ 'Akademik Fakultas' }}
                                                        @break
                                                    @case('88')
                                                        {{ 'Akademik' }}
                                                        @break
                                                    @case('99')
                                                        {{ 'Keuangan' }}
                                                        @break
                                                @endswitch
                                            @endif
                                        </td>
                                        <td>
                                            @if (!is_null($o->jurusan))
                                                {{ $o->jurusan->name }}
                                            @else
                                                @switch($o->jurusan_kode)
                                                    @case('77')
                                                        {{ 'Akademik Fakultas' }}
                                                        @break
                                                    @case('88')
                                                        {{ 'Akademik' }}
                                                        @break
                                                    @case('99')
                                                        {{ 'Keuangan' }}
                                                        @break
                                                @endswitch
                                            @endif
                                        </td>
                                        <td>
                                            <a href="/operator/{{ $o->slug }}" class="btn btn-sm btn-primary">Rincian</a>
                                            <a href="/operator/{{ $o->slug }}/edit" class="btn btn-sm btn-warning">Edit</a>
                                            <form action="/operator/{{ $o->slug }}" method="post" class="d-inline">
                                                @csrf
                                                @method('delete')
                                                <button type="button" class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#modalDelete-{{ $o->slug }}">Hapus</button>
                                                <div id="modalDelete-{{ $o->slug }}" class="modal fade" tabindex="-1" aria-labelledby="modalDeleteLabel-{{ $o->slug }}" aria-hidden="true" style="display: none;">
                                                    <div class="modal-dialog">
                                                        <div class="modal-content">
                                                            <div class="modal-header">
                                                                <h5 class="modal-title" id="modalDeleteLabel-{{ $o->slug }}">Hapus Data ?</h5>
                                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"> </button>
                                                            </div>
                                                            <div class="modal-body">
                                                                <h5 class="fs-15">
                                                                    Apakah anda yakin ingin menghapus data operator ini ?
                                                                </h5>
                                                            </div>
                                                            <div class="modal-footer">
                                                                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                                                                <button type="submit" class="btn btn-danger ">Ya</button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </form>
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
