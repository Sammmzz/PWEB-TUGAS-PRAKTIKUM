<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Cek apakah user sudah login dan memiliki level 1 (user)
if (!isset($_SESSION['user']) || (int)$_SESSION['user']['level'] !== 1) {
    header('Location: login.php');
    exit;
}

$username = htmlspecialchars($_SESSION['user']['username'], ENT_QUOTES, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Dashboard</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
        }
        body {
            display: flex;
            min-height: 100vh;
            background-color: #f4f6f9;
        }
        .sidebar {
            width: 220px;
            background-color: #0f172a;
            color: #ffffff;
            padding: 20px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }
        .sidebar-title {
            font-size: 18px;
            font-weight: bold;
            margin-bottom: 20px;
            padding-bottom: 12px;
            border-bottom: 1px solid #334155;
        }
        .logout-btn {
            display: block;
            text-align: center;
            text-decoration: none;
            background-color: #dc2626;
            color: #ffffff;
            padding: 10px 14px;
            border-radius: 6px;
            font-weight: bold;
        }
        .logout-btn:hover {
            background-color: #b91c1c;
        }
        .content {
            flex: 1;
            padding: 32px;
        }
    </style>
</head>
<body>
    <aside class="sidebar">
        <div>
            <div class="sidebar-title">User Menu</div>
        </div>
        <a href="logout.php" class="logout-btn">Logout</a>
    </aside>

    <main class="content">
        <h1>Selamat datang, <?= $username ?></h1>
    </main>
</body>
</html>