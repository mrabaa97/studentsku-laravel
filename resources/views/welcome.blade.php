<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>StudentsKU</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
        }
        .welcome-card {
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }
    </style>
</head>
<body>
<div class="container d-flex align-items-center justify-content-center min-vh-100">
    <div class="col-md-6">
        <div class="card welcome-card">
            <div class="card-header bg-primary text-white text-center py-4">
                <h1 class="mb-0">Welcome to StudentsKU</h1>
            </div>
            <div class="card-body p-5 text-center">
                <p class="lead mb-4">Your Car Management System</p>

                @if (Route::has('login'))
                    <div class="d-grid gap-3">
                        @auth
                            <a href="{{ url('/cars') }}" class="btn btn-primary btn-lg">Go to Dashboard</a>
                        @else
                            <a href="{{ route('login') }}" class="btn btn-primary btn-lg">Login</a>
                            @if (Route::has('register'))
                                <a href="{{ route('register') }}" class="btn btn-secondary btn-lg">Register</a>
                            @endif
                        @endauth
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
</body>
</html>
