@extends('layouts.master')
@section('title') @lang('translation.dashboards') @endsection
@section('content')

<div class="row">
    <div class="col-xl-12">
        <div class="card">
            <div class="card-header align-items-center d-flex">
                <h4 class="card-title mb-0 flex-grow-1">Form Edit Data Fakultas</h4>
                <a href="/fakultas" class="btn btn-md btn-warning float-end">Fakultas</a>
            </div><!-- end card header -->

            <div class="card-body">
                <form action="/fakultas/{{ $fakultas->slug }}" method="post">
                    @method('put')
                    @csrf
                    <div class="row mb-3">
                        <div class="col-lg-3">
                            <label for="firstNameinput" class="form-label">Kode</label>
                        </div>
                        <div class="col-lg-9">
                            <input type="text" class="form-control" placeholder="Kode" name="kode" value="{{ old('kode', $fakultas->kode) }}">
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
                            <input type="text" class="form-control" placeholder="Nama" name="name" value="{{ old('name', $fakultas->name) }}">
                            @error('name')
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
