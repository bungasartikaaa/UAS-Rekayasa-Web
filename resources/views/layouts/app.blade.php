
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Admin') | MODE.</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="admin-body">

    <div class="admin-wrapper">

        <aside class="admin-sidebar">

            <div class="sidebar-brand">
                <h2>MODE.</h2>
                <small>FASHION CAMPAIGN</small>
            </div>

            <p class="sidebar-heading">MENU UTAMA</p>

            <a href="{{ route('admin.dashboard') }}"
               class="sidebar-link">
                Dashboard
            </a>

            <a href="{{ route('admin.campaigns.index') }}"
               class="sidebar-link">
                Data Campaign
            </a>

            <a href="{{ route('admin.talents.index') }}"
               class="sidebar-link">
                Data Talent
            </a>

            <div class="sidebar-bottom">

                <a href="{{ route('home') }}">
                    Lihat Website
                </a>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit">Logout</button>
                </form>

            </div>

        </aside>

        <main class="admin-main">

            <header class="admin-header">
                <div>
                    <small>ADMIN PANEL</small>
                    <h5>@yield('header', 'Dashboard')</h5>
                </div>

                <div class="admin-profile">
                    {{ Auth::user()->name }}
                </div>
            </header>

            <section class="admin-page">
                @yield('content')
            </section>

        </main>

    </div>

</body>
</html>
