<?php
/**
 * 404 Error Page
 * Location: C:\xampp\htdocs\FYA_BloodDonar_Team\404.php
 */
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>404 - Page Not Found</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }
        .error-container {
            background: white;
            padding: 50px;
            border-radius: 12px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            text-align: center;
            max-width: 500px;
        }
        .error-container .icon { font-size: 80px; display: block; margin-bottom: 20px; }
        .error-container h1 { font-size: 72px; color: #e74c3c; margin-bottom: 10px; }
        .error-container h2 { font-size: 24px; color: #2c3e50; margin-bottom: 10px; }
        .error-container p { color: #666; font-size: 16px; margin-bottom: 20px; }
        .error-container a {
            display: inline-block;
            padding: 12px 30px;
            background: #e74c3c;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            transition: background 0.3s;
        }
        .error-container a:hover { background: #c0392b; }
    </style>
</head>
<body>
    <div class="error-container">
        <span class="icon">🔍</span>
        <h1>404</h1>
        <h2>Page Not Found</h2>
        <p>Oops! The page you're looking for doesn't exist or has been moved.</p>
        <a href="index.php">Go to Home</a>
    </div>
</body>
</html>