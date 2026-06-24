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
                                    <th scope="col">Program Studi</th>
                                    <th scope="col">Fakultas/Jurusan</th>
                                    <th scope="col">Jumlah Mahasiswa <br>{{ $card }}</th>
                                    <th scope="col">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($prodi as $item)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $item->name }}</td>
                                        <td>
                                            {{ $item->fakultas->name }}<br>
                                            Jurusan : {{ $item->jurusan->name }}
                                        </td>
                                        <td>
                                            @php
                                                $mahasiswa = $item->mahasiswa->where('proses_ta', $proses)->count()
                                            @endphp
                                            {{ $mahasiswa }}
                                        </td>
                                        <td>
                                            <form action="/detail/{{ $selectCard }}" target="_blank" method="post">
                                                @csrf
                                                <input type="hidden" name="card" value="Pengajuan Judul">
                                                <input type="hidden" name="key" value="prodi">
                                                <input type="hidden" name="prodi" value="{{ $item->kode }}">
                                                <button type="submit" class="btn btn-sm btn-info">
                                                    Detail
                                                </button>                                        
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
