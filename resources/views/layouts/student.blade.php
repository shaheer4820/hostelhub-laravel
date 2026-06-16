<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title') - HostelHub Student</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { background: #0F0F0F; font-family: 'Segoe UI', sans-serif; color: #fff; }
        .sidebar {
            background: #171717; min-height: 100vh; position: fixed; width: 260px;
            padding: 20px; z-index: 1000; transition: transform 0.3s ease;
        }
        .main-content { margin-left: 260px; padding: 20px; min-height: 100vh; }
        .nav-link { color: #a0a0a0; text-decoration: none; display: block; padding: 10px 0; }
        .nav-link:hover, .nav-link.active { color: #00C896; }
        .btn-logout { background: #f87171; color: white; padding: 8px; border: none; border-radius: 8px; width: 100%; }
        .card-dark { background: #1F1F1F; border: 1px solid #2a2a2a; border-radius: 16px; }
        .accent { color: #00C896; }
        .mobile-toggle {
            display: none; position: fixed; top: 15px; left: 15px; z-index: 1100;
            background: #00C896; color: #0F0F0F; border: none; border-radius: 8px; padding: 8px 12px;
        }
        @media (max-width: 768px) {
            .sidebar { transform: translateX(-100%); }
            .sidebar.show { transform: translateX(0); }
            .main-content { margin-left: 0; padding-top: 60px; }
            .mobile-toggle { display: block; }
        }
    </style>
    @stack('styles')
</head>
<body>
<button class="mobile-toggle" type="button" onclick="document.querySelector('.sidebar').classList.toggle('show')">
    <i class="fas fa-bars"></i>
</button>

<div class="sidebar">
    <h3 class="text-white">Hostel<span class="accent">Hub</span></h3>
    <hr class="border-secondary">
    <a href="{{ route('student.dashboard') }}" class="nav-link"><i class="fas fa-home me-2"></i>Dashboard</a>
    <a href="{{ route('student.complaints.index') }}" class="nav-link"><i class="fas fa-comment-dots me-2"></i>My Complaints</a>
    <a href="{{ route('student.notices.index') }}" class="nav-link"><i class="fas fa-bullhorn me-2"></i>Notices</a>
    <hr class="border-secondary">
    <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button type="submit" class="btn-logout"><i class="fas fa-sign-out-alt me-2"></i>Logout</button>
    </form>
</div>

<div class="main-content">
    @yield('content')
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
