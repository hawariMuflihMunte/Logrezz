@extends('layouts.master')
@section('title') @lang('translation.dashboards') @endsection
@section('content')

<div class="row">
    <div class="col-xl-12">
        <div class="card">
            <div class="card-header align-items-center d-flex">
                <h4 class="card-title mb-0 flex-grow-1">Form Tambah Data Pangkat Golongan</h4>
                <a href="/pangkat-golongan" class="btn btn-md btn-warning float-end">Pangkat Golongan</a>
            </div><!-- end card header -->
            <div class="card-body">
                <form action="/pangkat-golongan/{{ $pangkatGolongan->id }}" method="post" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="row mb-3">
                        <div class="col-lg-3">
                            <label for="nim" class="form-label">Pangkat</label>
                        </div>
                        <div class="col-lg-9">
                            <input type="text" class="form-control" placeholder="Pangkat" name="pangkat" id="pangkat" value="{{ old('pangkat', $pangkatGolongan->pangkat) }}" required>
                            @error('pangkat')
                                <small class="text text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-lg-3">
                            <label for="name" class="form-label">Golongan</label>
                        </div>
                        <div class="col-lg-9">
                            <input type="text" class="form-control" placeholder="Golongan" name="golongan" id="golongan" value="{{ old('golongan', $pangkatGolongan->golongan) }}" required>
                            @error('golongan')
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
