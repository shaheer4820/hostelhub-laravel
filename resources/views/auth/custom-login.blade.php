<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - HostelHub</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            background: #0F0F0F;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .glass-card {
            background: rgba(31, 31, 31, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 24px;
            border: 1px solid rgba(0, 200, 150, 0.3);
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
            padding: 40px;
            width: 100%;
            max-width: 450px;
        }
        .accent-color { color: #00C896; }
        .btn-accent {
            background: #00C896;
            color: #0F0F0F;
            border: none;
            padding: 12px;
            font-weight: 600;
            width: 100%;
            border-radius: 8px;
            transition: all 0.3s;
        }
        .btn-accent:hover {
            background: #00b386;
            transform: translateY(-2px);
        }
        .form-control {
            background: #2a2a2a;
            border: 1px solid #3a3a3a;
            color: white;
            padding: 12px;
        }
        .form-control:focus {
            background: #2a2a2a;
            border-color: #00C896;
            color: white;
            box-shadow: none;
        }
        .form-control::placeholder { color: #6c757d; }
        .input-group-text {
            background: #2a2a2a;
            border: 1px solid #3a3a3a;
            color: #00C896;
        }
        .alert-danger {
            background: rgba(248,113,113,0.15);
            border: 1px solid #f87171;
            color: #f87171;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-12">
                <div class="glass-card">
                    <div class="text-center mb-4">
                        <i class="fas fa-building fa-3x accent-color mb-3"></i>
                        <h2 class="text-white">Hostel<span class="accent-color">Hub</span></h2>
                        <p class="text-light-emphasis">Smart Hostel Management System</p>
                    </div>
                    
                    @if($errors->any())
                        <div class="alert alert-danger">
                            @foreach($errors->all() as $error)
                                {{ $error }}<br>
                            @endforeach
                        </div>
                    @endif
                    
                    <form method="POST" action="{{ route('login') }}">
                        @csrf
                        <div class="mb-3">
                            <label class="text-white mb-2">Email Address</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                                <input type="email" name="email" class="form-control" placeholder="Enter your email" required value="{{ old('email') }}">
                            </div>
                        </div>
                        <div class="mb-4">
                            <label class="text-white mb-2">Password</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-lock"></i></span>
                                <input type="password" name="password" class="form-control" placeholder="Enter password" required>
                            </div>
                        </div>
                        <button type="submit" class="btn-accent">
                            <i class="fas fa-sign-in-alt me-2"></i> Login
                        </button>
                    </form>
                    
                    <div class="text-center mt-4 pt-3">
                        <hr class="border-secondary">
                        <small class="text-muted">
                            Demo Credentials:<br>
                            <strong class="text-success">Admin:</strong> admin@hostelhub.com / admin123<br>
                            <strong class="text-success">Student:</strong> student@test.com / student123
                        </small>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>