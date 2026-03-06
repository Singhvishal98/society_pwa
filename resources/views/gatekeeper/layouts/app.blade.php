<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'SocietyPWA') }} - Gatekeeper</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f8f9fa; }
        .sidebar { min-height: 100vh; width: 250px; background-color: #1a237e; color: #fff; position: fixed; }
        .sidebar a { color: #e8eaf6; text-decoration: none; padding: 12px 15px; display: block; border-radius: 4px; margin-bottom: 5px;}
        .sidebar a:hover, .sidebar a.active { color: #fff; background-color: #283593; }
        .main-content { margin-left: 250px; padding: 20px; width: calc(100% - 250px); }
        .navbar { background-color: #fff; box-shadow: 0 2px 4px rgba(0,0,0,.08); }
    </style>
</head>
<body>
    <div class="d-flex">
        <!-- Sidebar -->
        <div class="sidebar p-3">
            <h4 class="text-center text-white mb-4 fw-bold"><i class="bi bi-shield-check"></i> Gatekeeper HD</h4>
            <a href="{{ route('gatekeeper.dashboard') }}" class="{{ request()->routeIs('gatekeeper.dashboard') ? 'active' : '' }}"><i class="bi bi-speedometer2 me-2"></i> Dashboard</a>
            <a href="{{ route('gatekeeper.visitors.index') }}" class="{{ request()->routeIs('gatekeeper.visitors.*') ? 'active' : '' }}"><i class="bi bi-people me-2"></i> Visitor Log</a>
            
            <hr class="text-white-50 mt-5">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn btn-link text-warning text-start w-100 p-0 text-decoration-none" style="padding: 10px 15px !important;"><i class="bi bi-box-arrow-right me-2"></i> Duty Off (Logout)</button>
            </form>
        </div>

        <!-- Main Content -->
        <div class="main-content">
            <!-- Navbar -->
            <nav class="navbar navbar-expand-lg mb-4 rounded px-3 d-flex justify-content-between">
                <span class="navbar-brand mb-0 h4 fw-bold">@yield('title')</span>
                
                <div class="d-flex align-items-center">
                    <span class="badge bg-primary me-3 fs-6"><i class="bi bi-circle-fill text-success small me-1"></i> Active Duty</span>
                    <span class="fw-bold">{{ Auth::user()->name }}</span>
                </div>
            </nav>

            <!-- Alerts -->
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
                    <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i> {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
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
