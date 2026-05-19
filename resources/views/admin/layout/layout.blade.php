<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Voyage - Tableau de Bord</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body { font-family: 'Poppins', sans-serif; background-color: #f4f7f6; }
        .wrapper { display: flex; align-items: stretch; }
        #sidebar { min-width: 250px; max-width: 250px; background: #2c3e50; color: #fff; transition: all 0.3s; min-height: 100vh; }
        #sidebar .sidebar-header { padding: 20px; background: #1a252f; text-align: center; }
        #sidebar ul li a { padding: 15px 20px; font-size: 1.1em; display: block; color: #adb5bd; text-decoration: none; transition: 0.3s; }
        #sidebar ul li a:hover { color: #fff; background: #34495e; border-left: 4px solid #3498db;}
        #sidebar ul li.active > a { color: #fff; background: #34495e; border-left: 4px solid #3498db; }
        #content { width: 100%; padding: 20px; }
        .navbar-custom { background: white; border-radius: 15px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); }
    </style>
</head>
<body>
    <div class="wrapper">
        <nav id="sidebar">
            <div class="sidebar-header">
                <h3><i class="fas fa-plane-departure me-2"></i>Voyage Admin</h3>
            </div>

            <ul class="list-unstyled components mt-4">
                <li class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <a href="{{ route('admin.dashboard') }}"><i class="fas fa-home me-2"></i> Dashboard</a>
                </li>

                <li class="{{ request()->is('admin/banner*') ? 'active' : '' }}">
                    <a href="{{ route('admin.banner.index') }}"><i class="fas fa-image me-2"></i> Banner (Hero)</a>
                </li>

                <li class="{{ request()->is('admin/destinations*') ? 'active' : '' }}">
                    <a href="{{ route('admin.destinations.index') }}"><i class="fas fa-map-marked-alt me-2"></i> Destinations</a>
                </li>

                <li>
                    <a href="#"><i class="fas fa-hotel me-2"></i> Hôtels</a>
                </li>

                <li class="mt-5">
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="btn btn-link text-danger w-100 text-start ps-4 text-decoration-none shadow-none">
                            <i class="fas fa-sign-out-alt me-2"></i> Déconnexion
                        </button>
                    </form>
                </li>
            </ul>
        </nav>

        <div id="content">
            @include('admin.layout.navbar')

            <div class="container-fluid">
                @yield('content')
            </div>
        </div>
    </div>
</body>
</html>
