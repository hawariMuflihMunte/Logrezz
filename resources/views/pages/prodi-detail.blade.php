@extends('layouts.master')
@section('title') @lang('translation.dashboards') @endsection
@section('content')

<div class="row">
    <div class="col-xl-6">
        <div class="card">
            <div class="card-header align-items-center d-flex">
                <h4 class="card-title mb-0 flex-grow-1">Detail Program Studi</h4>
                {{-- <a href="/import/dosen" class="btn btn-md btn-secondary float-end" style="margin-right: 4px">Import Dosen</a> --}}
                <a href="/prodi" class="btn btn-md btn-warning float-end">Program Studi</a>
            </div><!-- end card header -->
            <div class="card-body">
                <table class="table align-middle table-nowrap mb-0">
                    <tr>
                        <th>Nama Program Studi</th>
                        <td>:</td>
                        <td>{{ $prodi->name }}</td>
                    </tr>
                    <tr>
                        <th>Jurusan Asal</th>
                        <td>:</td>
                        <td>{{ $prodi->jurusan->name }}</td>
                    </tr>
                    <tr>
                        <th>Fakultas Asal</th>
                        <td>:</td>
                        <td>{{ $prodi->fakultas->name }}</td>
                    </tr>
                </table>
            </div>
        </div><!-- end card -->
    </div>
    <!-- end col -->
    <div class="col-xl-6">
        <div class="card">
            <div class="card-header align-items-center d-flex">
                <h4 class="card-title mb-0 flex-grow-1">Ka. Program Studi</h4>
                {{-- <a href="/import/dosen" class="btn btn-md btn-secondary float-end" style="margin-right: 4px">Import Dosen</a> --}}
                {{-- <a href="/jurusan/create" class="btn btn-md btn-primary float-end">Tambah Jurusan</a> --}}
            </div><!-- end card header -->
            <div class="card-body">
                <form action="/kaprodi" method="post">
                    @csrf
                    <div class="row mb-3">
                        <div class="col-lg-3">
                            <label for="firstNameinput" class="form-label">Ka. Program Studi</label>
                        </div>
                        <div class="col-lg-9">
                            <select name="nip" id="nip" class="form-control">
                                @foreach ($dosen as $d)
                                    @if ($prodi->kaprodi)
                                    <option value="{{ $d->nip }}" @selected(old('nip', $prodi->kaprodi->nip)==$d->nip)>{{ $d->name }}</option>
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
                            <label for="firstNameinput" class="form-label">Program Studi</label>
                        </div>
                        <div class="col-lg-9">
                            <input type="text" class="form-control" placeholder="Program Studi" name="prodi" value="{{ old('prodi', $prodi->name) }}" disabled>
                            <input type="hidden" class="form-control" placeholder="Program Studi" name="prodi_kode" value="{{ old('prodi', $prodi->kode) }}">
                            @error('prodi')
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
    <div class="col-xl-6">
        <div class="card">
            <div class="card-header align-items-center d-flex">
                <h4 class="card-title mb-0 flex-grow-1">Koordinator TGA</h4>
                {{-- <a href="/import/dosen" class="btn btn-md btn-secondary float-end" style="margin-right: 4px">Import Dosen</a> --}}
                {{-- <a href="/jurusan/create" class="btn btn-md btn-primary float-end">Tambah Jurusan</a> --}}
            </div><!-- end card header -->
            <div class="card-body">
                <form action="/koordinator" method="post">
                    @csrf
                    <div class="row mb-3">
                        <div class="col-lg-3">
                            <label for="firstNameinput" class="form-label">Koordinator TGA</label>
                        </div>
                        <div class="col-lg-9">
                            <select name="nip" id="nip" class="form-control">
                                @foreach ($dosen as $d)
                                    @if ($prodi->koordinator)
                                    <option value="{{ $d->nip }}" @selected(old('nip', $prodi->koordinator->nip)==$d->nip)>{{ $d->name }}</option>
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
                            <label for="firstNameinput" class="form-label">Program Studi</label>
                        </div>
                        <div class="col-lg-9">
                            <input type="text" class="form-control" placeholder="Program Studi" name="prodi" value="{{ old('prodi', $prodi->name) }}" disabled>
                            <input type="hidden" class="form-control" placeholder="Program Studi" name="prodi_kode" value="{{ old('prodi', $prodi->kode) }}">
                            @error('prodi')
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
