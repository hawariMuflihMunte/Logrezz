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
                <li class="menu-title"><span>Menu Admin Prodi</span></li>

                <li class="nav-item">
                    <a class="nav-link" href="index">
                        <i class="ri-dashboard-2-line"></i> <span>Dashboard</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="/jadwal-seminar">
                        <i class="ri-calendar-event-line"></i> <span>Jadwal Seminar</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="/mahasiswa">
                        <i class="ri-user-line"></i> <span>Mahasiswa</span>
                    </a>
                </li>
                {{-- <li class="nav-item">
                    <a class="nav-link" href="#">
                        <i class="ri-bar-chart-2-fill"></i> <span>Penilaian Seminar</span>
                    </a>
                </li> --}}
            </ul>
        </div>
        <!-- Sidebar -->
    </div>
    <div class="sidebar-background"></div>
</div>
<!-- Left Sidebar End -->
<!-- Vertical Overlay-->
<div class="vertical-overlay"></div>
