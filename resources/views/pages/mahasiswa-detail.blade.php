@extends('layouts.master')
@section('title') @lang('translation.dashboards') @endsection
@section('content')

<div class="row">
    <div class="col-xl-12">
        <div class="card">
            <div class="card-header align-items-center d-flex">
                <h4 class="card-title mb-0 flex-grow-1">Rincian Data Mahasiswa</h4>
                <a href="/mahasiswa" class="btn btn-md btn-warning float-end">Mahasiswa</a>
            </div><!-- end card header -->
            <div class="card-body">
                @csrf
                @method('put')
                <div class="row mb-3">
                    <div class="col-3">
                        <img src="{{ is_null($mahasiswa->foto) ? URL::asset('build/images/users/user-dummy-img.jpg') : URL::asset($mahasiswa->foto) }}" alt="Foto {{ $mahasiswa->name }}" class="img-fluid">
                    </div>
                    <div class="col-9">
                        <div class="row mb-3">
                            <div class="col-2">
                                NIM
                            </div>
                            <div class="col-1">:</div>
                            <div class="col-9">
                                {{ $mahasiswa->nim }}
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-2">
                                Nama
                            </div>
                            <div class="col-1">:</div>
                            <div class="col-9">
                                {{ $mahasiswa->name }}
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-2">
                                Tahun Masuk
                            </div>
                            <div class="col-1">:</div>
                            <div class="col-9">
                                {{ $mahasiswa->tahun_masuk }}
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-2">
                                Tanggal Lahir
                            </div>
                            <div class="col-1">:</div>
                            <div class="col-9">
                                {{ Date('d-m-Y', strtotime($mahasiswa->tgl_lahir)) }}
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-2">
                                Jenis Kelamin
                            </div>
                            <div class="col-1">:</div>
                            <div class="col-9">
                                {{ $mahasiswa->jenis_kelamin }}
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-2">
                                Prodi
                            </div>
                            <div class="col-1">:</div>
                            <div class="col-9">
                                {{ $mahasiswa->prodi->name }}
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-2">
                                Jurusan
                            </div>
                            <div class="col-1">:</div>
                            <div class="col-9">
                                {{ $mahasiswa->jurusan->name }}
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-2">
                                Fakultas
                            </div>
                            <div class="col-1">:</div>
                            <div class="col-9">
                                {{ $mahasiswa->fakultas->name }}
                            </div>
                        </div>
                    </div>
                </div>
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
