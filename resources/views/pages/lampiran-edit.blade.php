@extends('layouts.master')
@section('title') @lang('translation.dashboards') @endsection
@section('content')

<div class="row">
    <div class="col-xl-12">
        <div class="card">
            <div class="card-header align-items-center d-flex">
                <h4 class="card-title mb-0 flex-grow-1">Form Edit Data Lampiran</h4>
                <a href="/lampirans" class="btn btn-md btn-warning float-end">Lampiran</a>
            </div><!-- end card header -->

            <div class="card-body">
                <form action="/lampirans/{{ $lampiran->slug }}" method="post">
                    @method('put')
                    @csrf
                    <div class="row mb-3">
                        <div class="col-lg-3">
                            <label for="firstNameinput" class="form-label">Nama</label>
                        </div>
                        <div class="col-lg-9">
                            <input type="text" class="form-control" placeholder="Nama" name="name" value="{{ old('name',$lampiran->name) }}">
                            @error('name')
                                <small class="text text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-lg-3">
                            <label for="firstNameinput" class="form-label">Format</label>
                        </div>
                        <div class="col-lg-9">
                            <input type="text" class="form-control" placeholder="Format" name="format" value="{{ old('format', $lampiran->format) }}">
                            @error('format')
                                <small class="text text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-lg-3">
                            <label for="firstNameinput" class="form-label">Upload Size</label>
                        </div>
                        <div class="col-lg-9">
                            <input type="number" class="form-control" placeholder="Upload Size" name="upload_size" value="{{ old('upload_size', $lampiran->upload_size) }}">
                            @error('upload_size')
                                <small class="text text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-lg-3">
                            <label for="firstNameinput" class="form-label">Status File</label>
                        </div>
                        <div class="col-lg-9">
                            <select name="status_file" id="status_file" class="form-control">
                                <option value="">Pilih...</option>
                                <option value="1" @selected(old('status_file',$lampiran->status_file)=='1')>Wajib</option>
                                <option value="0" @selected(old('status_file',$lampiran->status_file)=='2')>Tidak Wajib</option>
                            </select>
                            @error('status_file')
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
