@extends('layouts.master')
@section('title') @lang('translation.dashboards') @endsection
@section('content')

<div class="row">
    <div class="col-xl-12">
        <div class="card">
            <div class="card-header align-items-center d-flex">
                <h4 class="card-title mb-0 flex-grow-1">Form Edit Data Jurusan</h4>
                <a href="/jurusan" class="btn btn-md btn-warning float-end">Jurusan</a>
            </div><!-- end card header -->

            <div class="card-body">
                <form action="/jurusan/{{ $jurusan->slug }}" method="post">
                    @method('put')
                    @csrf
                    <div class="row mb-3">
                        <div class="col-lg-3">
                            <label for="firstNameinput" class="form-label">Kode</label>
                        </div>
                        <div class="col-lg-9">
                            <input type="text" class="form-control" placeholder="Kode" name="kode" value="{{ old('kode', $jurusan->kode) }}">
                            @error('kode')
                                <small class="text text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-lg-3">
                            <label for="firstNameinput" class="form-label">Nama</label>
                        </div>
                        <div class="col-lg-9">
                            <input type="text" class="form-control" placeholder="Nama" name="name" value="{{ old('name', $jurusan->name) }}">
                            @error('name')
                                <small class="text text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-lg-3">
                            <label for="firstNameinput" class="form-label">Fakultas</label>
                        </div>
                        <div class="col-lg-9">
                            <select name="fakultas_kode" id="fakultas" class="form-control">
                                <option value="">Pilih...</option>
                                @foreach ($fakultas as $f)
                                    <option value="{{ $f->kode }}" @selected(old('fakultas_kode',$jurusan->fakultas_kode)==$f->kode) >{{ $f->name }}</option>
                                @endforeach
                            </select>
                            @error('fakultas_kode')
                                <small class="text text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                    </div>
                    <div class="text-end">
                        <button class="btn btn-md btn-primary" type="submit">Simpan</button>
                    </div>
                </form>
            </div><!-- end card-body -->
        </div><!-- end card -->
    </div>
    <!-- end col -->
</div>
<!-- end row -->

@endsection
@section('script')
<script src="{{ URL::asset('build/js/app.js') }}"></script>
<script>
    const name = document.querySelector('#name');
    const slug = document.querySelector('#slug');

    name.addEventListener('change', function() {
        fetch('/slugDosen?name=' + name.value)
            .then(response => response.json())
            .then(data => slug.value = data.slug)
    });

</script>
@endsection
