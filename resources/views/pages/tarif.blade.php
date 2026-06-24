@extends('layouts.master')
@section('title') Tarif Pembimbing Penguji @endsection
@section('content')

<div class="row">
    <div class="col-xl-12">
        <div class="card">
            <div class="card-header align-items-center d-flex">
                <h4 class="card-title mb-0 flex-grow-1">Tarif Pembimbing Penguji {{ Auth::user()->operator->fakultas->name }}</h4>
                {{-- <a href="/import/dosen" class="btn btn-md btn-secondary float-end" style="margin-right: 4px">Import Dosen</a> --}}
                {{-- <a href="/akademik/tarif/set" class="btn btn-md btn-info float-end" style="margin-right: 15px">Set Tarif</a> --}}
                <a href="/akademik/tarif/create" class="btn btn-md btn-primary float-end">Tambah Tarif</a>
            </div><!-- end card header -->

            <div class="card-body">
                <div class="live-preview">
                    <div class="table-responsive">
                        <table class="table align-middle table-nowrap mb-0" id="example">
                            <thead>
                                <tr>
                                    <th scope="col" rowspan="2">#</th>
                                    <th scope="col" rowspan="2">Pangkat/Golongan</th>
                                    <th scope="col" rowspan="2">Jabatan</th>
                                    <th scope="col" colspan="4" style="text-align: center;">Tarif</th>
                                    <th scope="col" rowspan="2">Action</th>
                                </tr>
                                <tr>
                                    <th scope="col">Pembimbing Utama</th>
                                    <th scope="col">Pembimbing Pendamping</th>
                                    <th scope="col">Penguji 1</th>
                                    <th scope="col">Penguji 2</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($tarif as $item)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $item->pangkatGolongan->pangkat.'/'.$item->pangkatGolongan->golongan }}</td>
                                        <td>{{ $item->jabfung->jabatan }}</td>
                                        <td>{{ $item->tarif_pembimbing_utama }}</td>
                                        <td>{{ $item->tarif_pembimbing_pendamping }}</td>
                                        <td>{{ $item->tarif_penguji_1 }}</td>
                                        <td>{{ $item->tarif_penguji_2 }}</td>
                                        <td>
                                            <a href="/akademik/tarif/{{ $item->id }}/edit" class="btn btn-sm btn-warning">Edit</a>
                                            <form action="/akademik/tarif/{{ $item->id }}" method="post" class="d-inline">
                                                @csrf
                                                @method('delete')
                                                <button type="button" class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#modalDelete-{{ $item->id }}">Hapus</button>
                                                <div id="modalDelete-{{ $item->id }}" class="modal fade" tabindex="-1" aria-labelledby="modalDeleteLabel-{{ $item->id }}" aria-hidden="true" style="display: none;">
                                                    <div class="modal-dialog">
                                                        <div class="modal-content">
                                                            <div class="modal-header">
                                                                <h5 class="modal-title" id="modalDeleteLabel-{{ $item->id }}">Hapus Data ?</h5>
                                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"> </button>
                                                            </div>
                                                            <div class="modal-body">
                                                                <span class="fs-15">
                                                                    Apakah anda yakin ingin menghapus data tarif ini ?
                                                                </span>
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
