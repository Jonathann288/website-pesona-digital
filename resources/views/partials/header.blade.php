<header>
    <div class="container header-container">
        <div class="logo">
            <img src="{{ asset('assets/images/logo.png') }}" alt="Logo Provinsi Papua Selatan" />
        </div>
        <nav id="main-nav">
            <button class="menu-toggle" id="menu-toggle">&#9776;</button>
            <ul class="nav-list">
                <li><a href="{{ route('home') }}">Beranda</a></li>
                <li class="dropdown">
                    <a class="dropbtn">Profil</a>
                    <ul class="dropdown-menu">
                        <li><a href="{{ route('pesonaDigital')  }}">Pesona Digital</a></li>
                        <li><a href="{{ route('profilProvinsi.show') }}">Profil Provinsi</a></li>
                        <li><a href="{{ route('profilGubernur') }}">Gubernur</a></li>
                        <li><a href="{{ route('profilWagub') }}">Wakil Gubernur</a></li>
                        <li><a href="{{ route('profilSekda') }}">Sekretaris Daerah</a></li>
                    </ul>
                </li>
                <li class="dropdown">
                    <a class="dropbtn">Layanan</a>
                    <ul class="dropdown-menu">
                        <li><a href="https://bssn.go.id/">Keamanan Siber</a></li>
                        <li><a href="https://www.lapor.go.id">Pengaduan Masyarakat</a></li>
                    </ul>
                </li>
                <li><a href="{{ route('dataOPD') }}">Data OPD</a></li>
                <li><a href="{{ route('Buletin') }}">Buletin</a></li>
            </ul>
        </nav>
    </div>
</header>