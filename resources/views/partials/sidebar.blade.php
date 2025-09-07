<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

<style>
    :root {
        --sidebar-bg: #ff6f00;
        /* Orange tua */
        --main-bg: #fff8f2;
        /* Latar belakang lembut */
        --card-bg: #ffffff;
        /* Putih bersih */
        --text-primary: #2d2d2d;
        /* Hitam keabu */
        --text-secondary: #666;
        /* Abu sedang */
        --text-light: #fff;
        /* Putih */
        --border-color: #ffd9b3;
        /* Border lembut */
        --accent-orange: #ff9800;
        /* Orange utama */
        --accent-danger: #e53935;
        /* Merah untuk danger */
    }


    body {
        font-family: 'Poppins', sans-serif;
        margin: 0;
        padding: 0;
        display: flex;
        background-color: var(--main-bg);
        color: var(--text-primary);
    }

    .sidebar {
        width: 250px;
        background-color: #333333;
        color: var(--text-light);
        display: flex;
        flex-direction: column;
        padding: 20px;
        height: 100vh;
        box-sizing: border-box;
        position: fixed;
    }

    .sidebar-header {
        font-size: 1.8em;
        font-weight: 700;
        margin-bottom: 40px;
        text-align: center;
    }

    .sidebar-menu {
        list-style: none;
        padding: 0;
        margin: 0;
        flex-grow: 1;
    }

    .sidebar-menu li a {
        color: var(--text-light);
        text-decoration: none;
        display: flex;
        align-items: center;
        padding: 12px 15px;
        border-radius: 0;
        transition: color 0.3s, border-left 0.3s;
        cursor: pointer;
        border-left: 3px solid transparent;
    }

    .sidebar-menu li a:hover {
        color: var(--accent-orange);
    }

    .sidebar-menu li.active>a {
        color: var(--accent-orange);
        font-weight: 600;
        border-left: 3px solid var(--accent-orange);
        background-color: rgba(255, 152, 0, 0.05);
    }


    /* Dropdown */
    .dropdown {
        display: none;
        list-style: none;
        padding-left: 20px;
        margin: 10px 0 0 0;
    }

    .dropdown li a {
        font-size: 0.9em;
        padding: 10px 15px;
        background: rgba(255, 255, 255, 0.05);
    }

    /* Logout Form and Button Styles */
    .logout-form {
        margin-top: 20px;
        /* Jarak dari menu di atas */
        padding-top: 20px;
        border-top: 1px solid rgba(255, 255, 255, 0.1);
    }

    .logout-btn {
        width: 100%;
        background-color: transparent;
        border: 1px solid #ff6f00;
        color: #ff6f00;
        padding: 12px 15px;
        border-radius: 8px;
        font-family: 'Poppins', sans-serif;
        font-size: 1em;
        cursor: pointer;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .logout-btn:hover {
        background-color: rgba(220, 53, 69, 0.1);
        color: var(--accent-danger);
        border-color: var(--accent-danger);
    }
</style>

<aside class="sidebar">
    <div>
        <h1 class="sidebar-header">{{ Auth::user()->username  }}</h1>
        <ul class="sidebar-menu">
            <li><a href="{{ route('dashboardAdmin') }}">Dashboard</a></li>
            <li><a href="{{ route('beranda') }}">Beranda Carousel</a></li>
            <li><a href="{{ route('carouselkabupaten') }}">Kabupaten Carousel</a></li>
            <li><a href="{{ route('PesonadigitalAdmin') }}">Pesona Digital</a></li>
            <li><a href="{{ route('profilprovinsiAdmin') }}">Profil Provinsi</a></li>
            <li><a href="{{ route('profileLeader.index') }}">Profil Leader</a></li>
            <li><a href="{{ route('buletinAdmin') }}">Buletin</a></li>
            <li><a href="{{ route('dataOPDAdmin') }}">Data OPD</a></li>
        </ul>
    </div>
    <form method="POST" action="{{ route('logout') }}" class="logout-form">
        @csrf
        <button type="submit" class="logout-btn">
            <i class="fa-solid fa-right-from-bracket"></i>
            <span>Logout</span>
        </button>
    </form>
</aside>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const profilToggle = document.getElementById('profilToggle');
        const profilDropdown = document.getElementById('profilDropdown');

        if (profilToggle && profilDropdown) {
            profilToggle.addEventListener('click', (event) => {
                event.preventDefault();
                const isDisplayed = profilDropdown.style.display === 'block';
                profilDropdown.style.display = isDisplayed ? 'none' : 'block';
            });
        }

        const currentPageUrl = window.location.href;
        const sidebarLinks = document.querySelectorAll('.sidebar-menu a');
        sidebarLinks.forEach(link => {
            if (link.href === currentPageUrl) {
                const listItem = link.closest('li');
                listItem.classList.add('active');

                const dropdownParent = listItem.closest('.dropdown');
                if (dropdownParent) {
                    // Tampilkan dropdown
                    dropdownParent.style.display = 'block';
                    // Tandai juga menu "Profil" sebagai aktif
                    dropdownParent.parentElement.classList.add('active');
                }
            }
        });
    });
</script>