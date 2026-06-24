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
                <li class="menu-title"><span>Menu Super Admin</span></li>

                <li class="nav-item">
                    <a class="nav-link" href="index">
                        <i class="ri-dashboard-2-line"></i> <span>Dashboard</span>
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link menu-link" href="#sidebarPages" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="sidebarPages">
                        <i class="ri-pages-line"></i> <span>Data Master</span>
                    </a>
                    <div class="collapse menu-dropdown" id="sidebarPages">
                        <ul class="nav nav-sm flex-column">
                            <li class="nav-item">
                                <a href="/tahun-akademik" class="nav-link">Tahun Akademik</a>
                            </li>
                            <li class="nav-item">
                                <a href="/lampiran" class="nav-link">List Dokumen</a>
                            </li>
                            <li class="nav-item">
                                <a href="/roles" class="nav-link">Roles</a>
                            </li>
                            <li class="nav-item">
                                <a href="/fakultas" class="nav-link">Fakultas</a>
                            </li>
                            <li class="nav-item">
                                <a href="/jurusan" class="nav-link">Jurusan</a>
                            </li>
                            <li class="nav-item">
                                <a href="/prodi" class="nav-link">Program Studi</a>
                            </li>
                            <li class="nav-item">
                                <a href="/operator" class="nav-link">Operator</a>
                            </li>
                            <li class="nav-item">
                                <a href="/dosen" class="nav-link">Dosen</a>
                            </li>
                            <li class="nav-item">
                                <a href="/mahasiswa" class="nav-link">Mahasiswa</a>
                            </li>
                            <li class="nav-item">
                                <a href="/pangkat-golongan" class="nav-link">Pangkat Golongan</a>
                            </li>
                            <li class="nav-item">
                                <a href="/jabfung" class="nav-link">Jabatan Fungsional</a>
                            </li>
                        </ul>
                    </div>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#">
                        <i class="ri-user-line"></i> <span>Pengguna</span>
                    </a>
                </li>
            </ul>
        </div>
        <!-- Sidebar -->
    </div>
    <div class="sidebar-background"></div>
</div>
<!-- Left Sidebar End -->
<!-- Vertical Overlay-->
<div class="vertical-overlay"></div>
