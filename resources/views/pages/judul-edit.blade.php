@extends('layouts.master')
@section('title') @lang('translation.dashboards') @endsection
@section('content')

<div class="row">
    <div class="col-xl-12">
        <div class="card">
            <div class="card-header align-items-center d-flex">
                <h4 class="card-title mb-0 flex-grow-1">Form Pengajuan Judul</h4>
                <a href="/judul" class="btn btn-md btn-warning float-end">Judul</a>
            </div><!-- end card header -->

            <div class="card-body">
                <form action="/judul/{{ $judul->slug }}" method="post">
                    @method('put')
                    @csrf
                    <div class="row mb-3">
                        <div class="col-lg-3">
                            <label for="firstNameinput" class="form-label">Nomor Induk Mahasiswa</label>
                        </div>
                        <div class="col-lg-9">
                            <input type="text" name="mhs_nim" class="form-control" value="{{ old('mhs_nim', $nim->mahasiswa->nim) }}" readonly>
                            @error('nim')
                                <small class="text text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-lg-3">
                            <label for="firstNameinput" class="form-label">Nama Mahasiswa</label>
                        </div>
                        <div class="col-lg-9">
                            <input type="text" name="mhs" class="form-control" value="{{ old('mhs', $nim->mahasiswa->name) }}" readonly>
                            @error('nama')
                                <small class="text text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-lg-3">
                            <label for="firstNameinput" class="form-label">Program Studi</label>
                        </div>
                        <div class="col-lg-9">
                            <input type="text" name="prodi" class="form-control" value="{{ old('prodi', $nim->mahasiswa->prodi->name) }}" readonly>
                            <input type="hidden" name="prodi_kode" class="form-control" value="{{ old('prodi', $nim->mahasiswa->prodi->kode) }}">
                            @error('prodi_kode')
                                <small class="text text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-lg-3">
                            <label for="firstNameinput" class="form-label">Judul</label>
                        </div>
                        <div class="col-lg-9">
                            <textarea name="judul" id="" class="form-control" rows="6">{{ old('judul',$judul->judul) }}</textarea>
                            @error('judul')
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
