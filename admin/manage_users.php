<?php session_start();
if (!isset($_SESSION['admin_id'])) { header("Location: login.php"); exit; }
include '../config.php';

if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM users WHERE id=$id");
    header("Location: manage_users.php");
}

$users = $conn->query("SELECT * FROM users ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Users | Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { margin: 0; font-family: 'Segoe UI', sans-serif; overflow-x: hidden; background: #000; padding-top: 80px; }
        .navbar { position: fixed; top:0; width:100%; z-index:999; background: rgba(0,0,0,0.85); backdrop-filter: blur(8px); border-bottom:1px solid #1a237e; }
        .nav-pills .nav-link { background:#ffc107; color:#000; margin:0 4px; border-radius:6px; }
        .nav-pills .nav-link.active, .nav-pills .nav-link:hover { background:#ffdd33; }
        .bg-pattern { position:fixed; top:0; left:0; width:100%; height:100%; background:#000 url('../bg.png') repeat; z-index:-2; opacity:0.7; }
        .bg-logo { position:fixed; top:0; left:0; width:100%; height:100%; background:url('../logo.png') center/contain no-repeat; opacity:0.1; z-index:-1; }
        .card { background:rgba(20,20,40,0.85); backdrop-filter: blur(8px); border:1px solid #1a237e; color:#fff; }
    </style>
</head>
<body>
    <div class="bg-pattern"></div>
    <div class="bg-logo"></div>

    <nav class="navbar navbar-expand-lg navbar-dark py-3">
        <div class="container">
            <a class="navbar-brand text-warning fw-bold" href="index.php"><img src="../logo.png" height="40" class="me-2"> Admin</a>
            <div class="collapse navbar-collapse">
                <ul class="nav nav-pills me-auto">
                    <li class="nav-item"><a class="nav-link" href="index.php">Dashboard</a></li>
                    <li class="nav-item"><a class="nav-link" href="manage_stories.php">Manage Stories</a></li>
                    <li class="nav-item"><a class="nav-link active" href="manage_users.php">Manage Users</a></li>
                </ul>
                <a href="logout.php" class="btn btn-outline-warning">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container py-5 text-white">
        <h1 class="mb-4 text-warning">Registered Users</h1>
        <div class="card p-4 shadow">
            <div class="table-responsive">
                <table class="table table-dark table-striped">
                    <thead><tr><th>Name</th><th>Email</th><th>Registered</th><th>Actions</th></tr></thead>
                    <tbody>
                    <?php while ($row = $users->fetch_assoc()): ?>
                        <tr>
                            <td><?= $row['fullname'] ?></td>
                            <td><?= $row['email'] ?></td>
                            <td><?= $row['created_at'] ?></td>
                            <td>
                                <a href="?delete=<?= $row['id'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete this user?')">Delete</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>