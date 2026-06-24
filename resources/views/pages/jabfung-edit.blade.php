@extends('layouts.master')
@section('title') @lang('translation.dashboards') @endsection
@section('content')

<div class="row">
    <div class="col-xl-12">
        <div class="card">
            <div class="card-header align-items-center d-flex">
                <h4 class="card-title mb-0 flex-grow-1">Form Edit Data Jabatan Fungsional</h4>
                <a href="/jabfung" class="btn btn-md btn-warning float-end">Jabatan Fungsional</a>
            </div><!-- end card header -->
            <div class="card-body">
                <form action="/jabfung/{{ $jabfung->id }}" method="post" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="row mb-3">
                        <div class="col-lg-3">
                            <label for="nim" class="form-label">Jabatan Fungsional</label>
                        </div>
                        <div class="col-lg-9">
                            <input type="text" class="form-control" placeholder="Jabatan Fungsional" name="jabatan" id="jabatan" value="{{ old('jabatan', $jabfung->jabatan) }}" required>
                            @error('jabatan')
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
