<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title') - HostelHub Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { background: #0F0F0F; color: white; font-family: 'Segoe UI', sans-serif; }
        .admin-nav {
            background: #171717; padding: 15px; margin-bottom: 20px; border-radius: 10px;
        }
        .admin-nav a {
            color: #00C896; display: inline-block; margin-right: 15px; text-decoration: none;
            margin-bottom: 8px;
        }
        .admin-nav a:hover { color: #00e6ad; }
        .content-wrap { padding: 20px; background: #1F1F1F; border-radius: 10px; border: 1px solid #2a2a2a; }
        .card-dark { background: #1F1F1F; border: 1px solid #2a2a2a; border-radius: 16px; }
        .form-control, .form-select {
            background: #2a2a2a !important; border: 1px solid #3a3a3a !important; color: white !important;
        }
        .form-control:focus, .form-select:focus {
            border-color: #00C896 !important; box-shadow: none !important;
        }
        .btn-accent { background: #00C896; color: #0F0F0F; border: none; }
        .btn-accent:hover { background: #00b386; color: #0F0F0F; }
        @media (max-width: 768px) {
            .admin-nav a { display: block; margin-right: 0; }
        }
    </style>
    @stack('styles')
</head>
<body class="p-3 p-md-4">

<div class="admin-nav">
    <h3 class="mb-3">Hostel<span style="color:#00C896">Hub</span> Admin</h3>
    <a href="{{ route('admin.dashboard') }}"><i class="fas fa-home me-1"></i>Dashboard</a>
    <a href="{{ route('admin.students.index') }}"><i class="fas fa-users me-1"></i>Students</a>
    <a href="{{ route('admin.rooms.index') }}"><i class="fas fa-door-open me-1"></i>Rooms</a>
    <a href="{{ route('admin.fees.index') }}"><i class="fas fa-money-bill me-1"></i>Fees</a>
    <a href="{{ route('admin.complaints.index') }}"><i class="fas fa-comment-dots me-1"></i>Complaints</a>
    <a href="{{ route('admin.visitors.index') }}"><i class="fas fa-user-friends me-1"></i>Visitors</a>
    <a href="{{ route('admin.notices.index') }}"><i class="fas fa-bullhorn me-1"></i>Notices</a>
    <form action="{{ route('logout') }}" method="POST" class="d-inline">
        @csrf
        <button type="submit" class="btn btn-sm" style="background:#f87171; color:white; border:none;">
            <i class="fas fa-sign-out-alt me-1"></i>Logout
        </button>
    </form>
</div>

<div class="content-wrap">
    @yield('content')
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
