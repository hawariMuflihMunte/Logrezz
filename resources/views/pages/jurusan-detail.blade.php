@extends('layouts.master')
@section('title') @lang('translation.dashboards') @endsection
@section('content')

<div class="row">
    <div class="col-xl-6">
        <div class="card">
            <div class="card-header align-items-center d-flex">
                <h4 class="card-title mb-0 flex-grow-1">Detail Jurusan</h4>
                {{-- <a href="/import/dosen" class="btn btn-md btn-secondary float-end" style="margin-right: 4px">Import Dosen</a> --}}
                <a href="/jurusan" class="btn btn-md btn-warning float-end">Jurusan</a>
            </div><!-- end card header -->
            <div class="card-body">
                <table class="table align-middle table-nowrap mb-0">
                    <tr>
                        <th>Nama Jurusan</th>
                        <td>:</td>
                        <td>{{ $jurusan->name }}</td>
                    </tr>
                    <tr>
                        <th>Fakultas Asal</th>
                        <td>:</td>
                        <td>{{ $jurusan->fakultas->name }}</td>
                    </tr>
                    <tr>
                        <th>Prodi Yang Dibawahi</th>
                        <td>:</td>
                        <td>
                           @foreach ($jurusan->prodi as $prodi)
                               {{ $loop->iteration.'.'.$prodi->name }} <br>
                           @endforeach
                        </td>
                    </tr>
                </table>
            </div>
        </div><!-- end card -->
    </div>
    <!-- end col -->
    <div class="col-xl-6">
        <div class="card">
            <div class="card-header align-items-center d-flex">
                <h4 class="card-title mb-0 flex-grow-1">Ketua Jurusan</h4>
                {{-- <a href="/import/dosen" class="btn btn-md btn-secondary float-end" style="margin-right: 4px">Import Dosen</a> --}}
                {{-- <a href="/jurusan/create" class="btn btn-md btn-primary float-end">Tambah Jurusan</a> --}}
            </div><!-- end card header -->
            <div class="card-body">
                <form action="/kajur" method="post">
                    @csrf
                    <div class="row mb-3">
                        <div class="col-lg-3">
                            <label for="firstNameinput" class="form-label">Ketua Jurusan</label>
                        </div>
                        <div class="col-lg-9">
                            <select name="nip" id="nip" class="form-control">
                                @foreach ($dosen as $d)
                                    @if ($jurusan->kajur)
                                    <option value="{{ $d->nip }}" @selected(old('nip', $jurusan->kajur->nip)==$d->nip)>{{ $d->name }}</option>
                                    @else
                                    <option value="{{ $d->nip }}" @selected(old('nip'))>{{ $d->name }}</option>
                                    @endif
                                @endforeach
                            </select>
                            @error('nip')
                                <small class="text text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-lg-3">
                            <label for="firstNameinput" class="form-label">Jurusan</label>
                        </div>
                        <div class="col-lg-9">
                            <input type="text" class="form-control" placeholder="Jurusan" name="jurusan" value="{{ old('jurusan', $jurusan->name) }}" disabled>
                            <input type="hidden" class="form-control" placeholder="Jurusan" name="jurusan_kode" value="{{ old('jurusan', $jurusan->kode) }}">
                            @error('jurusan')
                                <small class="text text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                    </div>
                    <div class="text-end">
                        <button class="btn btn-md btn-primary" type="submit">Simpan</button>
                    </div>
                </form>
            </div>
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
