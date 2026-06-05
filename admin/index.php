<?php session_start();
if (!isset($_SESSION['admin_id'])) { header("Location: login.php"); exit; }
include '../config.php';

// Get stats
$users = $conn->query("SELECT COUNT(*) AS total FROM users")->fetch_assoc()['total'];
$stories = $conn->query("SELECT COUNT(*) AS total FROM stories")->fetch_assoc()['total'];
$trending = $conn->query("SELECT COUNT(*) AS total FROM stories WHERE status='trending'")->fetch_assoc()['total'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | The Midnight Scribbles</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <style>
        body {
            margin: 0;
            font-family: 'Segoe UI', sans-serif;
            overflow-x: hidden;
            background: #000;
            padding-top: 80px;
        }
        .navbar {
            position: fixed;
            top: 0;
            width: 100%;
            z-index: 999;
            background-color: rgba(0, 0, 0, 0.85) !important;
            backdrop-filter: blur(8px);
            border-bottom: 1px solid #1a237e;
        }
        .nav-pills .nav-link {
            color: #000 !important;
            background-color: #ffc107;
            border: 1px solid #ffc107;
            font-weight: 500;
            margin: 0 4px;
            border-radius: 6px;
        }
        .nav-pills .nav-link:hover, .nav-pills .nav-link.active {
            background-color: #ffdd33;
            border-color: #ffdd33;
        }
        .bg-pattern {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: #000 url('../bg.png') repeat;
            z-index: -2;
            opacity: 0.7;
        }
        .bg-logo {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: url('../logo.png') center center / contain no-repeat;
            opacity: 0.1;
            z-index: -1;
        }
        .card {
            background: rgba(20, 20, 40, 0.85) !important;
            backdrop-filter: blur(8px);
            border: 1px solid #1a237e;
            color: #fff;
        }
        .card-stat {
            border-left: 4px solid #ffc107;
        }
    </style>
</head>
<body>
    <div class="bg-pattern"></div>
    <div class="bg-logo"></div>

    <!-- Admin Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark py-3">
        <div class="container">
            <a class="navbar-brand text-warning fw-bold" href="index.php">
                <img src="../logo.png" height="40" class="me-2"> Admin Panel
            </a>
            <div class="collapse navbar-collapse">
                <ul class="nav nav-pills me-auto">
                    <li class="nav-item"><a class="nav-link active" href="index.php">Dashboard</a></li>
                    <li class="nav-item"><a class="nav-link" href="manage_stories.php">Manage Stories</a></li>
                    <li class="nav-item"><a class="nav-link" href="manage_users.php">Manage Users</a></li>
                    
                </ul>
                <a href="logout.php" class="btn btn-outline-warning">Logout</a>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="container py-5 text-white">
        <h1 class="mb-4 text-warning">Dashboard Overview</h1>
        
        <div class="row g-4 mb-5">
            <div class="col-md-3">
                <div class="card card-stat p-4 shadow">
                    <h3 class="text-warning"><?= $users ?></h3>
                    <p class="mb-0">Registered Users</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card card-stat p-4 shadow">
                    <h3 class="text-warning"><?= $stories ?></h3>
                    <p class="mb-0">Total Stories</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card card-stat p-4 shadow">
                    <h3 class="text-warning"><?= $trending ?></h3>
                    <p class="mb-0">Trending Stories</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card card-stat p-4 shadow">
                    <h3 class="text-warning">0</h3>
                    <p class="mb-0">New Today</p>
                </div>
            </div>
        </div>

        <div class="card p-4 shadow">
            <h4 class="mb-3 text-warning">Quick Actions</h4>
            <a href="manage_stories.php" class="btn btn-warning me-2">Add New Story</a>
            <a href="../index.php" target="_blank" class="btn btn-outline-light">View Site</a>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>