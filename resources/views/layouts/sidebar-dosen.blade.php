<!-- ========== App Menu ========== -->
<div class="app-menu navbar-menu">
    <!-- LOGO -->
    <div class="navbar-brand-box">
        <!-- Dark Logo-->
        <a href="index" class="logo logo-dark">
            <span class="logo-sm">
                <img src="{{ URL::asset('images/unimal-logo.png') }}" alt="" height="115">
            </span>
            <span class="logo-lg">
                <img src="{{ URL::asset('images/unimal-logo.png') }}" alt="" height="120">
            </span>
        </a>
        <!-- Light Logo-->
        <a href="index" class="logo logo-light">
            <span class="logo-sm">
                <img src="{{ URL::asset('images/unimal-logo.png') }}" alt="" height="115">
            </span>
            <span class="logo-lg">
                <img src="{{ URL::asset('images/unimal-logo.png') }}" alt="" height="120">
            </span>
        </a>
        <button type="button" class="btn btn-sm p-0 fs-20 header-item float-end btn-vertical-sm-hover" id="vertical-hover">
            <i class="ri-record-circle-line"></i>
        </button>
    </div>

    <div id="scrollbar">
        <div class="container-fluid">

            <div id="two-column-menu">
            </div>
            <ul class="navbar-nav" id="navbar-nav">
                <li class="menu-title"><span>Menu Dosen</span></li>

                <li class="nav-item">
                    <a class="nav-link" href="/dosen/dashboard">
                        <i class="ri-dashboard-2-line"></i> <span>Dashboard</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="/dosen/jadwal-seminar">
                        <i class="ri-calendar-event-line"></i> <span>Jadwal Seminar</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="/dosen/bimbingan-penguji">
                        <i class="ri-user-2-line"></i> <span>Mahasiswa Bimbingan/Penguji</span>
                    </a>
                </li>
            </ul>
            @if (Auth::user()->hasRole('Ketua Jurusan'))
            <ul class="navbar-nav" id="navbar-nav">
                <li class="menu-title"><span>Menu Ketua Jurusan</span></li>
                <li class="nav-item">
                    <a class="nav-link" href="/kajur/dashboard">
                        <i class="ri-dashboard-2-line"></i> <span>Dashboard</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="/kajur/mahasiswa/pengajuan-judul">
                        <i class="ri-file-text-line"></i> <span>Pengajuan Judul Mahasiswa</span>
                    </a>
                </li>
                {{-- <li class="nav-item">
                    <a class="nav-link" href="/kajur/mahasiswa">
                        <i class="ri-group-line"></i> <span>Mahasiswa</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#">
                        <i class="ri-user-line"></i> <span>Dosen Pembimbing</span>
                    </a>
                </li> --}}
            </ul>
            @endif
            @if (Auth::user()->hasRole('Ka. Program Studi'))
            <ul class="navbar-nav" id="navbar-nav">
                <li class="menu-title"><span>Menu Ka. Program Studi</span></li>
                <li class="nav-item">
                    <a class="nav-link" href="/kaprodi/dashboard">
                        <i class="ri-dashboard-2-line"></i> <span>Dashboard</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="/kaprodi/mahasiswa/pengajuan-judul">
                        <i class="ri-file-text-line"></i> <span>Pengajuan Judul Mahasiswa</span>
                    </a>
                </li>
            </ul>
            @endif
            @if (Auth::user()->hasRole('Koordinator TGA'))
            <ul class="navbar-nav" id="navbar-nav">
                <li class="menu-title"><span>Menu Koordinator TGA</span></li>

                <li class="nav-item">
                    <a class="nav-link" href="/koordinator/dashboard">
                        <i class="ri-dashboard-2-line"></i> <span>Dashboard</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="/koordinator/jadwal-seminar">
                        <i class="ri-calendar-event-line"></i> <span>List Jadwal Seminar</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="/koordinator/kategori-nilai">
                        <i class="ri-file-list-line"></i> <span>Kategori Penilaian</span>
                    </a>
                </li>
            </ul>
            @endif
        </div>
        <!-- Sidebar -->
    </div>
    <div class="sidebar-background"></div>
</div>
<!-- Left Sidebar End -->
<!-- Vertical Overlay-->
<div class="vertical-overlay"></div>
