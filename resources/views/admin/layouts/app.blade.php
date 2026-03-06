<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'SocietyPWA') }} - Admin</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f8f9fa; }
        .sidebar { min-height: 100vh; width: 250px; background-color: #212529; color: #fff; position: fixed; }
        .sidebar a { color: #adb5bd; text-decoration: none; padding: 10px 15px; display: block; border-radius: 4px;}
        .sidebar a:hover, .sidebar a.active { color: #fff; background-color: #343a40; }
        .main-content { margin-left: 250px; padding: 20px; width: calc(100% - 250px); }
        .navbar { background-color: #fff; box-shadow: 0 2px 4px rgba(0,0,0,.08); }
    </style>
</head>
<body>
    <div class="d-flex">
        <!-- Sidebar -->
        <div class="sidebar p-3">
            <h4 class="text-center text-white mb-4"><i class="bi bi-building"></i> SocietyPWA</h4>
            <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"><i class="bi bi-speedometer2 me-2"></i> Dashboard</a>
            <a href="{{ route('admin.societies.index') }}" class="{{ request()->routeIs('admin.societies.*') ? 'active' : '' }}"><i class="bi bi-houses me-2"></i> Societies</a>
            <a href="{{ route('admin.wings.index') }}" class="{{ request()->routeIs('admin.wings.*') ? 'active' : '' }}"><i class="bi bi-building-add me-2"></i> Wings</a>
            <a href="{{ route('admin.flats.index') }}" class="{{ request()->routeIs('admin.flats.*') ? 'active' : '' }}"><i class="bi bi-door-closed me-2"></i> Flats</a>
            <a href="{{ route('admin.users.index') }}" class="{{ request()->routeIs('admin.users.*') ? 'active' : '' }}"><i class="bi bi-people me-2"></i> Members</a>
            <a href="{{ route('admin.complaints.index') }}" class="{{ request()->routeIs('admin.complaints.*') ? 'active' : '' }}"><i class="bi bi-chat-left-text me-2"></i> Complaints</a>
            <a href="{{ route('admin.bills.index') }}" class="{{ request()->routeIs('admin.bills.*') ? 'active' : '' }}"><i class="bi bi-receipt me-2"></i> Bills</a>
            <a href="{{ route('admin.expenses.index') }}" class="{{ request()->routeIs('admin.expenses.*') ? 'active' : '' }}"><i class="bi bi-wallet2 me-2"></i> Expenses</a>
            <a href="{{ route('admin.reports.balance_sheet') }}" class="{{ request()->routeIs('admin.reports.balance_sheet') ? 'active' : '' }}"><i class="bi bi-file-earmark-spreadsheet me-2"></i> Balance Sheet</a>
            <a href="{{ route('admin.meetings.index') }}" class="{{ request()->routeIs('admin.meetings.*') ? 'active' : '' }}"><i class="bi bi-calendar-event me-2"></i> Meetings</a>
            <a href="{{ route('admin.facilities.index') }}" class="{{ request()->routeIs('admin.facilities.*') ? 'active' : '' }}"><i class="bi bi-building-add me-2"></i> Facilities</a>
            <a href="{{ route('admin.vehicles.index') }}" class="{{ request()->routeIs('admin.vehicles.*') ? 'active' : '' }}"><i class="bi bi-car-front me-2"></i> Vehicle Directory</a>
            <a href="{{ route('admin.notices.index') }}" class="{{ request()->routeIs('admin.notices.*') ? 'active' : '' }}"><i class="bi bi-megaphone me-2"></i> Notice Board</a>
            <a href="{{ route('admin.polls.index') }}" class="{{ request()->routeIs('admin.polls.*') ? 'active' : '' }}"><i class="bi bi-pie-chart-fill me-2"></i> Polls</a>
            <a href="{{ route('admin.staff.index') }}" class="{{ request()->routeIs('admin.staff.*') ? 'active' : '' }}"><i class="bi bi-person-badge me-2"></i> Staff Directory</a>
            <hr class="text-secondary">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn btn-link text-danger text-start w-100 p-0 text-decoration-none" style="padding: 10px 15px !important;"><i class="bi bi-box-arrow-right me-2"></i> Logout</button>
            </form>
        </div>

        <!-- Main Content -->
        <div class="main-content">
            <!-- Navbar -->
            <nav class="navbar navbar-expand-lg mb-4 rounded px-3 d-flex justify-content-between">
                <span class="navbar-brand mb-0 h1">@yield('title')</span>
                
                <div class="dropdown">
                    <button class="btn btn-light dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                        {{ Auth::user()->name }} (Admin)
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="{{ route('profile.edit') }}">Profile</a></li>
                    </ul>
                </div>
            </nav>

            <!-- Alerts -->
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <!-- Content Area -->
            @yield('content')
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>
