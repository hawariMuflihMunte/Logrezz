@extends('layouts.master')
@section('title') @lang('translation.dashboards') @endsection
@section('content')

<div class="row">
    <div class="col-xl-12">
        <div class="card">
            <div class="card-header align-items-center d-flex">
                <h4 class="card-title mb-0 flex-grow-1">Detail Data Dosen</h4>
                <a href="/dosen" class="btn btn-md btn-warning float-end">Dosen</a>
            </div><!-- end card header -->
            <div class="card-body">
                @csrf
                @method('put')
                <div class="row mb-3">
                    <div class="col-3">
                        <img src="{{ is_null($dosen->foto) ? URL::asset('build/images/users/dosen-default.png') : URL::asset($dosen->foto) }}" alt="Foto {{ $dosen->name }}" class="img-fluid">
                    </div>
                    <div class="col-9">
                        <div class="row mb-3">
                            <div class="col-2">
                                NIDN
                            </div>
                            <div class="col-1">:</div>
                            <div class="col-9">
                                {{ $dosen->nidn }}
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-2">
                                NIP
                            </div>
                            <div class="col-1">:</div>
                            <div class="col-9">
                                {{ $dosen->nip }}
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-2">
                                Nama
                            </div>
                            <div class="col-1">:</div>
                            <div class="col-9">
                                {{ $dosen->name }}
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-2">
                                Nomor HP
                            </div>
                            <div class="col-1">:</div>
                            <div class="col-9">
                                {{ $dosen->no_hp }}
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-2">
                                E-mail
                            </div>
                            <div class="col-1">:</div>
                            <div class="col-9">
                                {{ $dosen->email }}
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-2">
                                Prodi
                            </div>
                            <div class="col-1">:</div>
                            <div class="col-9">
                                {{ $dosen->prodi->name }}
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-2">
                                Jurusan
                            </div>
                            <div class="col-1">:</div>
                            <div class="col-9">
                                {{ $dosen->jurusan->name }}
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-2">
                                Fakultas
                            </div>
                            <div class="col-1">:</div>
                            <div class="col-9">
                                {{ $dosen->fakultas->name }}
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
