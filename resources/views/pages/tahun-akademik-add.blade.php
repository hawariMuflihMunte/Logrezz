@extends('layouts.master')
@section('title') @lang('translation.dashboards') @endsection
@section('content')

<div class="row">
    <div class="col-xl-12">
        <div class="card">
            <div class="card-header align-items-center d-flex">
                <h4 class="card-title mb-0 flex-grow-1">Form Tambah Data Tahun Akademik</h4>
                <a href="/tahun-akademik" class="btn btn-md btn-warning float-end">Tahun Akademik</a>
            </div><!-- end card header -->

            <div class="card-body">
                <form action="/tahun-akademik" method="post">
                    @csrf
                    <div class="row mb-3">
                        <div class="col-lg-3">
                            <label for="firstNameinput" class="form-label">Tahun</label>
                        </div>
                        <div class="col-lg-9">
                            <input type="text" class="form-control" placeholder="Tahun" name="name" value="{{ old('name') }}">
                            @error('name')
                                <small class="text text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-lg-3">
                            <label for="firstNameinput" class="form-label">Semester</label>
                        </div>
                        <div class="col-lg-9">
                            <select name="semester" id="semester" class="form-control">
                                <option value="Ganjil" @selected(old('semester')=='Ganjil')>Ganjil</option>
                                <option value="Genap" @selected(old('semester')=='Genap')>Genap</option>
                            </select>
                            @error('semester')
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
@endsection
