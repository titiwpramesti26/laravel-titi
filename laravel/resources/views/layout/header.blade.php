<header>
    <h1 style="text-align: center">Welcome to My Personal Website</h1>
</header>
<nav>
    <ul>
        <li class="{{ request()->routeIs('beranda') ? 'active' : '' }}">
            <a href="{{ route('beranda') }}">Beranda</a>
        </li>
        <li class="{{ request()->routeIs('datadiri') ? 'active' : '' }}">
            <a href="{{ route('datadiri') }}">Data Diri</a>
        </li>
        <li class="{{ request()->routeIs('aktivitas') ? 'active' : '' }}">
            <a href="{{ route('aktivitas') }}">Aktivitas</a>
        </li>
        <li class="{{ request()->routeIs('kontak') ? 'active' : ''  }}">
            <a href="{{ route('kontak') }}">Kontak</a>
        </li>
    </ul>
</nav>

<style>
    header {
        background-color: #FEE2AD;
        padding: 30px;
        text-align: center;
    }

    nav ul {
        list-style-type: none;
        padding: 5px;
        text-align: center;
        background-color: #FFC7A7;
    }

    nav ul li {
        display: inline;
        margin: 0 15px;
    }

    nav ul li a {
        color: #F08787;
        text-decoration: none;
        font-weight: bold;
    }

    nav ul li a:hover {
        text-decoration: underline;
    }

    .active a {
        text-decoration: underline;
    }
</style>

