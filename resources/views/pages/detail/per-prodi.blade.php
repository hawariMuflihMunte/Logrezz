@extends('layouts.master')
@section('title') Detail {{ $card }} @endsection
@section('content')

<div class="row">
    <div class="col-xl-12">
        <div class="card">
            <div class="card-header align-items-center d-flex">
                <h4 class="card-title mb-0 flex-grow-1">{{ $card }}</h4>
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
                                    @foreach ($mahasiswa as $item)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>
                                                {{ $item->name }}<br>
                                                NIM : {{ $item->nim }}
                                            </td>
                                            <td>{{ $card }}</td>
                                            <td>
                                                @php
                                                    $pembimbing = $item->pembimbing;
                                                @endphp
                                                @if (!$pembimbing->count())
                                                    <span class="badge badge-soft-danger">Belum Ditentukan</span>
                                                @else
                                                    @foreach ($pembimbing as $key)
                                                        {{ $key->dosen->name }}<br>
                                                    @endforeach
                                                @endif
                                            </td>
                                            <td>
                                                @php
                                                    $penguji = $item->penguji;
                                                @endphp
                                                @if (!$penguji->count())
                                                    <span class="badge badge-soft-danger">Belum Ditentukan</span>
                                                @else
                                                    @foreach ($penguji as $key)
                                                        {{ $key->dosen->name }}<br>
                                                    @endforeach
                                                @endif
                                            </td>
                                            <td>
                                                <a href="/detail/mahasiswa/{{ $item->nim }}" class="btn btn-sm btn-info">Detail</a>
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
