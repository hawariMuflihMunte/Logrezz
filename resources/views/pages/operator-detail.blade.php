@extends('layouts.master')
@section('title') @lang('translation.dashboards') @endsection
@section('content')

<div class="row">
    <div class="col-xl-12">
        <div class="card">
            <div class="card-header align-items-center d-flex">
                <h4 class="card-title mb-0 flex-grow-1">Detail Data Operator</h4>
                <a href="/operator" class="btn btn-md btn-warning float-end">Operator</a>
            </div><!-- end card header -->
            <div class="card-body">
                @csrf
                @method('put')
                <div class="row mb-3">
                    <div class="col-3">
                        <img src="{{ is_null($operator->foto) ? URL::asset('build/images/users/user-dummy-img.jpg') : URL::asset($operator->foto) }}" alt="Foto {{ $operator->name }}" class="img-fluid">
                    </div>
                    <div class="col-9">
                        <div class="row mb-3">
                            <div class="col-2">
                                NIP
                            </div>
                            <div class="col-1">:</div>
                            <div class="col-9">
                                {{ $operator->nip }}
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-2">
                                Nama
                            </div>
                            <div class="col-1">:</div>
                            <div class="col-9">
                                {{ $operator->name }}
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-2">
                                Nomor HP
                            </div>
                            <div class="col-1">:</div>
                            <div class="col-9">
                                {{ $operator->no_hp }}
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-2">
                                E-mail
                            </div>
                            <div class="col-1">:</div>
                            <div class="col-9">
                                {{ $operator->email }}
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-2">
                                Jurusan
                            </div>
                            <div class="col-1">:</div>
                            <div class="col-9">
                                @if (!is_null($operator->jurusan))
                                    {{ $operator->jurusan->name }}
                                @else
                                    @switch($operator->jurusan_kode)
                                        @case('77')
                                            {{ 'Akademik Fakultas' }}
                                            @break
                                        @case('88')
                                            {{ 'Akademik' }}
                                            @break
                                        @case('99')
                                            {{ 'Keuangan' }}
                                            @break
                                    @endswitch
                                @endif
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-2">
                                Fakultas
                            </div>
                            <div class="col-1">:</div>
                            <div class="col-9">
                                @if (!is_null($operator->fakultas))
                                    {{ $operator->fakultas->name }}
                                @else
                                    @switch($operator->jurusan_kode)
                                        @case('77')
                                            {{ 'Operator Fakultas' }}
                                            @break
                                        @case('88')
                                            {{ 'Akademik' }}
                                            @break
                                        @case('99')
                                            {{ 'Keuangan' }}
                                            @break
                                    @endswitch
                                @endif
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
