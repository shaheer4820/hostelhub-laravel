<!DOCTYPE html>
<html>
<head>
    <title>Student Dashboard - HostelHub</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { background: #0F0F0F; color: white; }
        .sidebar { background: #171717; min-height: 100vh; }
        .main-content { padding: 20px; }
        .card { background: #1F1F1F; border: 1px solid #2a2a2a; border-radius: 16px; }
        .btn-logout { background: #f87171; color: white; border: none; padding: 8px 20px; border-radius: 8px; }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-3 col-lg-2 sidebar p-4">
                <h4>HostelHub</h4>
                <hr>
                <a href="#" class="text-white">Dashboard</a><br>
                <a href="#" class="text-white">My Complaints</a><br>
                <form method="POST" action="{{ route('logout') }}" class="mt-4">
                    @csrf
                    <button type="submit" class="btn-logout">Logout</button>
                </form>
            </div>
            <div class="col-md-9 col-lg-10 main-content">
                <h2>Student Dashboard</h2>
                <p>Welcome back, {{ auth()->user()->name }}!</p>
                <div class="card p-3">Your Room: Not Assigned</div>
            </div>
        </div>
    </div>
</body>
</html>