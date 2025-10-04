<div id="layoutSidenav_nav">
    <nav class="sb-sidenav accordion sb-sidenav-dark" id="sidenavAccordion">
        <div class="sb-sidenav-menu">
            <div class="nav">
                <div class="sb-sidenav-menu-heading"></div>
                <a class="nav-link" href="{{ url('dashboard') }}">
                    <div class="sb-nav-link-icon"><i class="fas fa-tachometer-alt"></i></div>
                    Dashboard
                </a>
                <a class="nav-link" href="{{ url('jadwal') }}">
                    <div class="sb-nav-link-icon"><i class="fas fa-table"></i></div>
                    Jadwal Pengambilan
                </a>
                <a class="nav-link" href="{{ url('pendonor/show') }}">
                    <div class="sb-nav-link-icon"><i class="fas fa-table"></i></div>
                    Pendonor
                </a>
                <a class="nav-link" href="{{ url('darah') }}">
                    <div class="sb-nav-link-icon"><i class="fas fa-book"></i></div>
                    Stok Darah
                </a>
                <a class="nav-link" href="{{ url('users') }}">
                    <div class="sb-nav-link-icon"><i class="fas fa-user"></i></div>
                    User
                </a>
            </div>
        </div>
    </nav>
</div>