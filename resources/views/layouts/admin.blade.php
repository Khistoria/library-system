<!DOCTYPE html>
<html>
<head>
    <title>LibraryMS - Admin</title>

    <style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f4f4f4;
        }

        .admin-wrapper {
            display: flex;
            min-height: 100vh;
        }

        .sidebar {
            width: 230px;
            background: #d9a060;
            padding: 18px;
            transition: 0.3s;
            overflow: hidden;
        }

        .sidebar.collapsed {
            width: 75px;
        }

        .logo {
            color: white;
            font-size: 20px;
            font-weight: bold;
            margin-bottom: 35px;
            white-space: nowrap;
        }

        .section-title {
            color: white;
            font-size: 13px;
            font-weight: bold;
            border-bottom: 1px solid white;
            padding-bottom: 8px;
            margin-top: 20px;
            margin-bottom: 10px;
        }

        .sidebar.collapsed .section-title,
        .sidebar.collapsed .link-text {
            display: none;
        }

        .sidebar a {
            display: flex;
            align-items: center;
            gap: 10px;
            color: black;
            text-decoration: none;
            padding: 10px;
            margin-bottom: 6px;
            border-radius: 20px;
            font-weight: bold;
            font-size: 14px;
            white-space: nowrap;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: #a8c99f;
        }

        .main {
            flex: 1;
            min-height: 100vh;
        }

        .topbar {
            height: 58px;
            background: #d9a060;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 25px;
            color: white;
            box-shadow: 0 3px 8px rgba(0,0,0,.15);
        }

        .top-left {
            display: flex;
            align-items: center;
            gap: 15px;
            font-weight: bold;
            font-size: 20px;
        }

        .toggle-btn {
            border: none;
            background: white;
            color: #55734d;
            font-size: 18px;
            padding: 7px 11px;
            border-radius: 8px;
            cursor: pointer;
        }

        .top-right {
            display: flex;
            align-items: center;
        }

        .profile-circle {
            background: #55734d;
            color: white;
            width: 42px;
            height: 42px;
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            font-weight: bold;
            text-decoration: none;
        }

        .content {
            padding: 28px;
            background: white;
            min-height: calc(100vh - 58px);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
        }

        th, td {
            border: 1px solid #9aad90;
            padding: 10px;
            text-align: left;
            font-size: 14px;
        }

        th {
            background: #55734d;
            color: white;
        }

        input, select {
            padding: 8px;
            width: 250px;
        }

        button {
            padding: 8px 15px;
            cursor: pointer;
        }
    </style>
</head>

<body>

<div class="admin-wrapper">

    <div class="sidebar" id="sidebar">
        <div class="logo">📚 <span class="link-text">LibraryMS</span></div>

        <div class="section-title">Menu</div>

        <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <span>📊</span>
            <span class="link-text">Dashboard</span>
        </a>

        <a href="{{ route('admin.books') }}" class="{{ request()->routeIs('admin.books') ? 'active' : '' }}">
            <span>📚</span>
            <span class="link-text">Catalog</span>
        </a>

        <a href="{{ route('admin.members') }}" class="{{ request()->routeIs('admin.members') ? 'active' : '' }}">
            <span>👥</span>
            <span class="link-text">Members</span>
        </a>

        <a href="{{ route('admin.reservations') }}" class="{{ request()->routeIs('admin.reservations') ? 'active' : '' }}">
            <span>📅</span>
            <span class="link-text">Reservations</span>
        </a>

        <a href="{{ route('admin.reports') }}" class="{{ request()->routeIs('admin.reports') ? 'active' : '' }}">
            <span>⚠️</span>
            <span class="link-text">Reports</span>
        </a>

        <div class="section-title">Account</div>

        <a href="{{ route('admin.profile') }}" class="{{ request()->routeIs('admin.profile') ? 'active' : '' }}">
            <span>👤</span>
            <span class="link-text">Profile</span>
        </a>

        <a href="{{ route('logout') }}">
            <span>↪</span>
            <span class="link-text">Logout</span>
        </a>
    </div>

    <div class="main">
        <div class="topbar">
            <div class="top-left">
                <button class="toggle-btn" onclick="toggleSidebar()">☰</button>
                <span>LibraryMS</span>
            </div>

            <div class="top-right">
                <a href="{{ route('admin.profile') }}" class="profile-circle">
                    {{ strtoupper(substr(session('user_name', 'Admin'), 0, 1)) }}{{ strtoupper(substr(session('user_name', 'G'), 1, 1)) }}
                </a>
            </div>
        </div>

        <div class="content">
            @yield('content')
        </div>
    </div>

</div>

<script>
    function toggleSidebar() {
        document.getElementById('sidebar').classList.toggle('collapsed');
    }
</script>

</body>
</html>