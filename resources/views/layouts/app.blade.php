12:47 PM
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Laravel App') | Abillon </title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
    <style>
        :root {
            --sidebar-width: 250px;
            --primary: #4f46e5;
            --primary-dark: #3730a3;
        }
        body { background: #f1f5f9; font-family: 'Segoe UI', sans-serif; }

        /* Sidebar */
        #sidebar {
            width: var(--sidebar-width);
            min-height: 100vh;
            background: linear-gradient(180deg, #1e1b4b 0%, #312e81 100%);
            position: fixed;
            top: 0; left: 0;
            z-index: 1040;
            transition: transform 0.3s ease;
            overflow-y: auto;
        }
        #sidebar .sidebar-brand {
            padding: 1.5rem 1.2rem;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }
        #sidebar .sidebar-brand h4 {
            color: #fff;
            font-weight: 700;
            margin: 0;
            font-size: 1.1rem;
        }
        #sidebar .sidebar-brand small { color: #a5b4fc; font-size: 0.75rem; }
        #sidebar .nav-link {
            color: #c7d2fe;
            padding: 0.75rem 1.2rem;
            border-radius: 8px;
            margin: 2px 8px;
            transition: all 0.2s;
            font-size: 0.9rem;
            display: flex;
            align-items: center;
        }
        #sidebar .nav-link:hover, #sidebar .nav-link.active {
            background: rgba(255,255,255,0.15);
            color: #fff;
        }
        #sidebar .nav-link i { margin-right: 8px; width: 18px; }
        #sidebar .nav-section {
            color: #818cf8;
            font-size: 0.7rem;
            font-weight: 600;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            padding: 1rem 1.5rem 0.3rem;
        }

        /* Overlay for mobile */
        #sidebar-overlay {
            display: none;
            position: fixed;
            top: 0; left: 0;
            width: 100%; height: 100%;
            background: rgba(0,0,0,0.5);
            z-index: 1039;
        }
        #sidebar-overlay.show { display: block; }

        /* Main content */
        #main-content {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
            transition: margin-left 0.3s ease;
        }

        /* Topbar */
        .topbar {
            background: #fff;
            border-bottom: 1px solid #e2e8f0;
            padding: 0.75rem 1.5rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 99;
        }
        .topbar .user-info img {
            width: 36px; height: 36px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid var(--primary);
        }
        .topbar .user-info .avatar-placeholder {
            width: 36px; height: 36px;
            border-radius: 50%;
            background: var(--primary);
            color: #fff;
            display: flex; align-items: center; justify-content: center;
            font-weight: 700; font-size: 0.85rem;
            flex-shrink: 0;
        }
        .hamburger-btn {
            display: none;
            background: none;
            border: none;
            font-size: 1.4rem;
            color: #4f46e5;
            cursor: pointer;
            padding: 0;
            margin-right: 10px;
        }

        /* Cards */
        .stat-card {
            background: #fff;
            border-radius: 12px;
            padding: 1.5rem;
            border: none;
            box-shadow: 0 1px 3px rgba(0,0,0,0.08);
        }
        .stat-card .icon {
            width: 48px; height: 48px;
            border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.3rem;
            flex-shrink: 0;
        }

        .card { border: none; border-radius: 12px; box-shadow: 0 1px 3px rgba(0,0,0,0.08); }
        .card-header { background: #fff; border-bottom: 1px solid #f1f5f9; font-weight: 600; border-radius: 12px 12px 0 0 !important; }

        /* Badge types */
        .badge-Regular { background: #dbeafe; color: #1e40af; }
        .badge-VIP { background: #fef9c3; color: #854d0e; }
        .badge-Corporate { background: #dcfce7; color: #166534; }

        /* Page content */
        .page-content { padding: 1.5rem; }

        .btn-primary { background: var(--primary); border-color: var(--primary); }
        .btn-primary:hover { background: var(--primary-dark); border-color: var(--primary-dark); }

        /* Table */
        .table th { font-size: 0.8rem; text-transform: uppercase; letter-spacing: 0.05em; color: #64748b; font-weight: 600; }
        .table td { vertical-align: middle; }

        /* MOBILE RESPONSIVE */
        @media (max-width: 768px) {
            #sidebar {
                transform: translateX(-100%);
            }
            #sidebar.show {
                transform: translateX(0);
            }
            #main-content {
                margin-left: 0 !important;
            }
            .hamburger-btn {
                display: block;
            }
            .topbar {
                padding: 0.6rem 1rem;
            }
            .page-content {
                padding: 1rem;
            }
            .stat-card {
                padding: 1rem;
            }
            .stat-card .icon {
                width: 40px; height: 40px;
                font-size: 1.1rem;
            }
            .user-name, .user-email {
                display: none;
            }
            .table-responsive {
                font-size: 0.8rem;
            }
            .page-title-area {
                display: none;
            }
        }
    </style>
    @yield('styles')
</head>
<body>

<!-- Sidebar Overlay (mobile) -->
<div id="sidebar-overlay" onclick="closeSidebar()"></div>

<!-- Sidebar -->
<div id="sidebar">
    <div class="sidebar-brand d-flex align-items-center justify-content-between">
        <div>
            <h4><i class="bi bi-layers-fill me-2"></i>Abillon</h4>
            <small>Customer List</small>
        </div>
        <button onclick="closeSidebar()" class="d-md-none btn btn-sm" style="color:#a5b4fc;background:none;border:none;font-size:1.2rem;">
            <i class="bi bi-x-lg"></i>
        </button>
    </div>
    <nav class="mt-2">
        <div class="nav-section">Main</div>
        <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" onclick="closeSidebar()">
            <i class="bi bi-speedometer2"></i> Dashboard
        </a>

        <div class="nav-section">Management</div>
        <a href="{{ route('users.index') }}" class="nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}" onclick="closeSidebar()">
            <i class="bi bi-people"></i> Users
        </a>
        <a href="{{ route('customers.index') }}" class="nav-link {{ request()->routeIs('customers.*') ? 'active' : '' }}" onclick="closeSidebar()">
            <i class="bi bi-person-vcard"></i> Customers
        </a>

        <div class="nav-section">Account</div>
        <a href="{{ route('profile') }}" class="nav-link {{ request()->routeIs('profile') ? 'active' : '' }}" onclick="closeSidebar()">
            <i class="bi bi-person-circle"></i> Profile
        </a>
        <a href="{{ route('logout') }}" class="nav-link"
   onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
    <i class="bi bi-box-arrow-left"></i> Logout
</a>
<form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
    @csrf
</form>
    </nav>
</div>

<!-- Main Content -->
<div id="main-content">
    <!-- Topbar -->
    <div class="topbar">
        <div class="d-flex align-items-center">
            <button class="hamburger-btn" onclick="toggleSidebar()">
                <i class="bi bi-list"></i>
            </button>
            <div class="page-title-area">
                <h6 class="mb-0 fw-semibold text-dark">@yield('page-title', 'Dashboard')</h6>
                <small class="text-muted">@yield('page-subtitle', '')</small>
            </div>
        </div>
        <div class="user-info d-flex align-items-center gap-2">
            @if(Auth::user()->profile_picture)
                <img src="{{ asset('storage/profiles/' . Auth::user()->profile_picture) }}" alt="Profile">
            @else
                <div class="avatar-placeholder">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</div>
            @endif
            <div>
                <div class="fw-semibold text-dark user-name" style="font-size:0.85rem;">{{ Auth::user()->name }}</div>
                <div class="text-muted user-email" style="font-size:0.75rem;">{{ Auth::user()->email }}</div>
            </div>
        </div>
    </div>

    <!-- Page Content -->
    <div class="page-content">
        @yield('content')
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
<script>
    function toggleSidebar() {
        document.getElementById('sidebar').classList.toggle('show');
        document.getElementById('sidebar-overlay').classList.toggle('show');
    }
    function closeSidebar() {
        document.getElementById('sidebar').classList.remove('show');
        document.getElementById('sidebar-overlay').classList.remove('show');
    }

    toastr.options = {
        "positionClass": "toast-top-right",
        "timeOut": "4000",
        "progressBar": true,
        "closeButton": true,
    };
    @if(session('toast_success'))
        toastr.success("{{ session('toast_success') }}");
    @endif
    @if(session('toast_error'))
        toastr.error("{{ session('toast_error') }}");
    @endif
    @if($errors->any())
        @foreach($errors->all() as $error)
            toastr.error("{{ $error }}");
        @endforeach
    @endif
</script>
@yield('scripts')
</body>
</html>