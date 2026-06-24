@extends('layouts.master')

@section('content')

    @section('css')
    <style>
        input[readonly], select.readonly {
            background-color: #dfe5ec8c; 
            cursor: not-allowed;
            pointer-events: none; 
            outline: none; 
        }
    </style>
    @endsection

    @if (Auth::user()->hasRole('Dosen'))
        @include('pages.profile-dosen')
    @elseif (Auth::user()->hasRole('Mahasiswa'))
        @include('pages.profile-mahasiswa')
    @elseif (Auth::user()->hasRole('Admin Prodi'))
        @include('pages.profile-operator')
    @elseif (Auth::user()->hasRole('Akademik'))
        @include('pages.profile-operator')
    @elseif (Auth::user()->hasRole('Akademik Fakultas'))
        @include('pages.profile-operator')
    @elseif (Auth::user()->hasRole('Keuangan'))
        @include('pages.profile-operator')
    @endif
    
@endsection