<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>404 - Page Not Found</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root { --primary: #2d7a3a; --primary-dark: #1b5e20; }
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Inter', sans-serif;
            background: #f5f7fa;
            display: flex; align-items: center; justify-content: center;
            min-height: 100vh; color: #212121;
        }
        .error-card {
            text-align: center; padding: 60px 40px; max-width: 500px;
            background: white; border-radius: 16px;
            box-shadow: 0 4px 24px rgba(0,0,0,0.1);
        }
        .error-icon {
            width: 120px; height: 120px;
            background: linear-gradient(135deg, #fff3e0, #ffe0b2);
            border-radius: 50%; display: flex; align-items: center; justify-content: center;
            margin: 0 auto 24px; font-size: 48px; color: #ff9800;
        }
        h1 { font-size: 64px; font-weight: 700; color: var(--primary); margin-bottom: 8px; }
        h2 { font-size: 20px; font-weight: 600; margin-bottom: 12px; }
        p { color: #757575; font-size: 16px; line-height: 1.6; margin-bottom: 24px; }
        .btn {
            display: inline-flex; align-items: center; gap: 8px;
            padding: 14px 32px; background: var(--primary); color: white;
            border: none; border-radius: 8px; font-size: 16px; font-weight: 500;
            cursor: pointer; text-decoration: none; transition: background 0.2s;
        }
        .btn:hover { background: var(--primary-dark); }
    </style>
</head>
<body>
    <div class="error-card">
        <div class="error-icon"><i class="fas fa-exclamation-triangle"></i></div>
        <h1>404</h1>
        <h2>Page Not Found</h2>
        <p>The page you are looking for does not exist or has been moved.</p>
        <a href="/" class="btn"><i class="fas fa-home"></i> Go to Dashboard</a>
    </div>
</body>
</html>
