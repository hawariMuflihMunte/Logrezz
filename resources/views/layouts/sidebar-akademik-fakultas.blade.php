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
                <li class="menu-title"><span>Menu Akademik Fakultas</span></li>
                <li class="nav-item">
                    <a class="nav-link" href="/akademik/dashboard">
                        <i class="ri-dashboard-2-line"></i> <span>Dashboard</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="/akademik/list-bayar">
                        <i class="ri-bank-card-fill"></i> <span>Jumlah Bayar</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="/akademik/list-sidang-akhir">
                        <i class="ri-calendar-todo-fill"></i> <span>List Sidang Akhir</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="/akademik/list-dosen-pembimbing">
                        <i class="ri-group-fill"></i> <span>List Dosen Pembimbing</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="/akademik/list-sedang-ta">
                        <i class="ri-file-list-3-line"></i> <span>List Mahasiswa Sedang Tugas Akhir</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="/akademik/list-selesai-ta">
                        <i class="ri-file-list-3-fill"></i> <span>List Mahasiswa Selesai Tugas Akhir</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="/akademik/tarif">
                        <i class="ri-money-dollar-circle-fill"></i> <span>Tarif Pembimbing Penguji</span>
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
