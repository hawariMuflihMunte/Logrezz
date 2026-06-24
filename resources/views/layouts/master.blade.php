<!doctype html >
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-layout="vertical" data-topbar="light" data-sidebar="dark" data-sidebar-size="lg" data-sidebar-image="none" data-preloader="disable">

<head>
    <meta charset="utf-8" />
    <title>@yield('title')| Sistem Manajemen Tugas Akhir Mahasiswa</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta content="Premium Multipurpose Admin & Dashboard Template" name="description" />
    <meta content="Themesbrand" name="author" />
    <!-- App favicon -->
    <link rel="shortcut icon" href="{{ URL::asset('build/images/favicon.ico')}}">
    @include('layouts.head-css')
</head>

@section('body')
    @include('layouts.body')
@show
    <!-- Begin page -->
    <div id="layout-wrapper">
        @include('layouts.topbar')
        @if (Auth::user()->hasRole('Super Admin'))
            @include('layouts.sidebar-super-admin')
        @elseif (Auth::user()->hasRole('Dosen'))
            @include('layouts.sidebar-dosen')
        @elseif (Auth::user()->hasRole('Ketua Jurusan'))
            @include('layouts.sidebar-ketua-jurusan')
        @elseif (Auth::user()->hasRole('Koordinator TGA'))
            @include('layouts.sidebar-koordinator-tga')
        @elseif (Auth::user()->hasRole('Mahasiswa'))
            @include('layouts.sidebar-mahasiswa')
        @elseif (Auth::user()->hasRole('Admin Prodi'))
            @include('layouts.sidebar-admin-prodi')
        @elseif (Auth::user()->hasRole('Akademik'))
            @include('layouts.sidebar-akademik')
        @elseif (Auth::user()->hasRole('Akademik Fakultas'))
            @include('layouts.sidebar-akademik-fakultas')
        @elseif (Auth::user()->hasRole('Keuangan'))
            @include('layouts.sidebar-keuangan')
        @endif

        <!-- ============================================================== -->
        <!-- Start right Content here -->
        <!-- ============================================================== -->
        <div class="main-content">
            <div class="page-content">
                <div class="container-fluid">
                    @include('layouts.flash-message')
                    @yield('content')
                </div>
                <!-- container-fluid -->
            </div>
            <!-- End Page-content -->
            @include('layouts.footer')
        </div>
        <!-- end main content-->
    </div>
    <!-- END layout-wrapper -->

    {{-- @include('layouts.customizer') --}}

    <!-- JAVASCRIPT -->
    @include('layouts.vendor-scripts')
</body>

</html>
