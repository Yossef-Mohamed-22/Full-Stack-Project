<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Page Not Found</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .error-container {
            text-align: center;
            max-width: 500px;
            padding: 40px;
            background-color: #fff;
            border-radius: 12px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.1);
        }

        .error-code {
            font-size: 100px;
            font-weight: 700;
            color: #dc3545;
        }

        .error-message {
            font-size: 1.5rem;
            margin: 20px 0;
            color: #343a40;
        }

        .error-desc {
            font-size: 1rem;
            color: #6c757d;
            margin-bottom: 30px;
        }
    </style>
</head>
<body>

<div class="error-container">
    <div class="error-code">404</div>
    <div class="error-message">Oops! Page Not Found</div>
    <div class="error-desc">
        The page you are looking for might have been removed, had its name changed, or is temporarily unavailable.
    </div>
    <a href="{{ Route('index') }}" class="btn btn-primary btn-lg">Go to Home</a>
</div>

</body>
</html>
