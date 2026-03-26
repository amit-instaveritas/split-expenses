<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Split Expense Manager</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #004360 0%, #007bff 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
        }
        .welcome-container {
            background: white;
            border-radius: 10px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
            padding: 40px;
            text-align: center;
        }
        .btn-primary {
            background-color: #ffb700;
            border-color: #ffb700;
            color: #000;
            font-weight: bold;
        }
        .btn-primary:hover {
            background-color: #e6a500;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="welcome-container">
                    <h1 class="mb-4">💰 Split Expense Manager</h1>
                    <p class="lead mb-4">Easily manage and split expenses with friends and family</p>

                    @if(auth()->check())
                        <a href="{{ route('dashboard') }}" class="btn btn-primary btn-lg">Go to Dashboard</a>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-primary btn-lg me-2">Login</a>
                        <a href="{{ route('register') }}" class="btn btn-outline-primary btn-lg">Register</a>
                    @endif
                </div>
            </div>
        </div>
    </div>
</body>
</html>
