@extends('layouts.master')
@section('title') @lang('translation.dashboards') @endsection
@section('content')

<div class="row">
    <div class="col-xl-12">
        <div class="card">
            <div class="card-header align-items-center d-flex">
                <h4 class="card-title mb-0 flex-grow-1">Form Edit Kategori Nilai</h4>
                <a href="/koordinator/kategori-nilai" class="btn btn-md btn-warning float-end">Kategori Nilai</a>
            </div><!-- end card header -->

            <div class="card-body">
                <form action="/koordinator/kategori-nilai/{{ $kategori->slug }}" method="post">
                    @csrf
                    @method('PUT')
                    <div class="row mb-3">
                        <div class="col-lg-3">
                            <label for="firstNameinput" class="form-label">Jenis Seminar</label>
                        </div>
                        <div class="col-lg-9">
                            <select name="jenis_seminar" id="jenis_seminar" class="form-select">
                                <option value="1" @selected(old('jenis_seminar', $kategori->jenis_seminar)=='1')>Seminar Proposal</option>
                                <option value="2" @selected(old('jenis_seminar', $kategori->jenis_seminar)=='2')>Seminar Hasil</option>
                                <option value="3" @selected(old('jenis_seminar', $kategori->jenis_seminar)=='3')>Sidang Akhir</option>
                            </select>
                            @error('jenis_seminar')
                            <small class="text text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-lg-3">
                            <label for="firstNameinput" class="form-label">Nama</label>
                        </div>
                        <div class="col-lg-9">
                            <input type="text" class="form-control" placeholder="Nama" name="name" value="{{ old('name',$kategori->name) }}">
                            @error('name')
                            <small class="text text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-lg-3">
                            <label for="firstNameinput" class="form-label">Persentase</label>
                        </div>
                        <div class="col-lg-9">
                            <input type="number" class="form-control" placeholder="Persentase" name="persentase" value="{{ old('persentase', $kategori->persentase) }}">
                            @error('persentase')
                            <small class="text text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-lg-3">
                            <label for="firstNameinput" class="form-label">Maksimal</label>
                        </div>
                        <div class="col-lg-9">
                            <input type="number" class="form-control" placeholder="Maksimal" name="maksimal" value="{{ old('maksimal', $kategori->maksimal) }}">
                            @error('maksimal')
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