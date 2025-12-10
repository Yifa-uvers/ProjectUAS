<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard')</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .sidebar {
            width: 250px;
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            background-color: #343a40;
            color: white;
            padding-top: 60px;
        }
        .sidebar a {
            color: white;
            text-decoration: none;
            padding: 10px 20px;
            display: block;
        }
        .sidebar a:hover {
            background-color: #495057;
        }
        .content {
            margin-left: 250px;
            padding-top: 60px;
        }
        .topbar {
            height: 60px;
            position: fixed;
            top: 0;
            left: 250px;
            right: 0;
            background-color: #fff;
            border-bottom: 1px solid #dee2e6;
            z-index: 1000;
        }
        .footer {
            background-color: #f8f9fa;
            padding: 20px 80px;
            text-align: center;
        }
    </style>
</head>
<body>
    <!-- Topbar -->
    <nav class="topbar navbar navbar-expand-lg navbar-light bg-light">
        <div class="container-fluid">
            <span class="navbar-brand mb-0 h1">Dashboard</span>
            <div class="d-flex">
                <span class="navbar-text me-3">Welcome, User</span>
                <button class="btn btn-outline-secondary btn-sm">Logout</button>
            </div>
        </div>
    </nav>

    <!-- Sidebar -->
    <div class="sidebar">
        <a href="/dashboard"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
        <a href="{{ route('userlogin.index') }}"><i class="fas fa-users"></i> User Management</a>
        <a href="{{ route('menu.index') }}"><i class="fas fa-list"></i> Menu Management</a>
        <a href="{{ route('businessunit.index') }}"><i class="fas fa-building"></i> Business Unit Management</a>
        <a href="{{ route('region.index') }}"><i class="fas fa-map-marker-alt"></i> Region Management</a>
        <a href="{{ route('privilege.index') }}"><i class="fas fa-key"></i> Privilege Management</a>
        <a href="{{ route('master.index') }}"><i class="fas fa-database"></i> Master & Detail Data</a>
        
    </div>

    <!-- Main Content -->
    <div class="content">
        <div class="container-fluid">
            @yield('content')
        </div>
    </div>

    <!-- Footer -->
    <footer class="footer">
        <p>&copy; TPL 2023 </p>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

