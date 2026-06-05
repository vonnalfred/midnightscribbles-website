<?php
session_start();
if (!isset($_SESSION['user_id'])) { 
    header("Location: ../login.php"); 
    exit; 
}
include '../config.php';

// ✅ THEME SWITCH LOGIC — WORKS SAME AS PROFILE PAGE
if (isset($_GET['theme'])) {
    $_SESSION['theme'] = $_GET['theme'] === 'light' ? 'light' : 'dark';
    header("Location: my_stories.php");
    exit;
}
$theme = isset($_SESSION['theme']) ? $_SESSION['theme'] : 'dark';

$user_id = $_SESSION['user_id'];

// Delete Story
if (isset($_GET['delete'])) {
    $del_id = $_GET['delete'];
    $conn->query("DELETE FROM stories WHERE id = $del_id AND user_id = $user_id");
    header("Location: my_stories.php");
    exit;
}

// Get User Stories
$stmt = $conn->prepare("SELECT id, title, genre, status, created_at FROM stories WHERE user_id = ? ORDER BY created_at DESC");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en" data-theme="<?= $theme ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Stories | Midnight Scribbles</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <style>
        :root {
            /* ✅ DARK THEME COLORS */
            --dark-bg: #121226;
            --darker-bg: #0b0b1a;
            --card-bg: #1e1e3a;
            --border-color: #222244;
            --text: #ffffff;
            --muted: #a0a0c0;
            --input-bg: #1a1a33;
            --shadow: rgba(0, 0, 0, 0.3);
            --body-gradient: radial-gradient(circle at top left, #1a1a40 0%, #0b0b1a 70%);
        }

        /* ✅ LIGHT THEME COLORS — FULLY ADAPTED */
        [data-theme="light"] {
            --dark-bg: #f0f2f5;
            --darker-bg: #ffffff;
            --card-bg: #ffffff;
            --border-color: #dee2e6;
            --text: #1a1a2e;
            --muted: #6c757d;
            --input-bg: #e9ecef;
            --shadow: rgba(0, 0, 0, 0.1);
            --body-gradient: #ffffff;
        }

        /* Shared Colors */
        :root {
            --purple: #6a4cff;
            --light-purple: #9d85ff;
            --pink: #ff66c4;
        }

        * { margin:0; padding:0; box-sizing:border-box; transition: background 0.3s, color 0.3s, border-color 0.3s; }
        body { 
            font-family: 'Segoe UI', sans-serif; 
            background: var(--darker-bg); 
            color: var(--text); 
            display: flex; 
            min-height: 100vh; 
            background: var(--body-gradient);
        }

        /* Base arrow pattern background */
        .bg-pattern {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: #000 url('/midnightscribbles/bg.png') repeat;
            z-index: -2;
            opacity: 0.7;
        }   
        /* Faint logo overlay */
        .bg-logo {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: url('/midnightscribbles/logo.png') center center / contain no-repeat;
            opacity: 0.12;
            z-index: -1;
        }

        /* ✅ SIDEBAR — THEME ADAPTED */
        .sidebar { 
            width: 220px; 
            background: var(--dark-bg); 
            border-right: 1px solid var(--border-color); 
            padding: 20px 15px; 
            position: fixed; 
            height: 100vh; 
        }
        .sidebar .logo { 
            font-size: 24px; 
            font-weight: bold; 
            color: var(--purple); 
            margin-bottom: 30px; 
            display: flex; 
            align-items: center; 
            gap: 10px; 
        }
        .sidebar .logo img {
            max-width: 200px;
            height: auto;
        }
        .sidebar nav a { 
            display: flex; 
            align-items: center; 
            gap: 12px; 
            color: var(--muted); 
            padding: 10px 12px; 
            border-radius: 6px; 
            margin-bottom: 4px; 
            text-decoration: none; 
            transition: 0.2s; 
        }
        .sidebar nav a:hover, .sidebar nav a.active { 
            background: rgba(106, 76, 255, 0.15); 
            color: var(--text); 
        }
        .sidebar .theme-switch { 
            margin-top: 20px; 
            display: flex; 
            background: var(--input-bg); 
            border-radius: 6px; 
            padding: 3px; 
        }
        .sidebar .theme-switch a { 
            flex: 1; 
            border: none; 
            padding: 6px; 
            border-radius: 4px; 
            background: transparent; 
            color: var(--muted); 
            font-size: 13px;
            text-align: center;
            text-decoration: none;
        }
        .sidebar .theme-switch a.active { 
            background: var(--purple); 
            color: white; 
        }
        .sidebar .logout { margin-top: 10px; }

        /* ✅ MAIN CONTENT — THEME ADAPTED */
        .main { 
            margin-left: 220px; 
            flex: 1; 
            padding: 20px 40px; 
            position: relative;
            z-index: 2;
        }
        .top-bar { 
            display: flex; 
            justify-content: space-between; 
            align-items: center; 
            margin-bottom: 25px; 
        }
        .search-bar { 
            flex: 1; 
            max-width: 500px; 
            position: relative; 
        }
        .search-bar input { 
            width: 100%; 
            background: var(--input-bg); 
            border: 1px solid var(--border-color); 
            color: var(--text); 
            padding: 10px 15px 10px 40px; 
            border-radius: 20px; 
            outline: none; 
        }
        .search-bar i { 
            position: absolute; 
            left: 14px; 
            top: 50%; 
            transform: translateY(-50%); 
            color: var(--muted); 
        }
        .top-icons { 
            display: flex; 
            gap: 20px; 
            align-items: center; 
        }
        .top-icons i { 
            font-size: 20px; 
            color: var(--muted); 
            cursor: pointer; 
        }
        .top-icons i:hover { color: var(--text); }

        /* ✅ CARD & TABLE — THEME ADAPTED */
        .card {
            background: var(--card-bg);
            border: 1px solid var(--border-color);
            border-radius: 12px;
            box-shadow: 0 2px 8px var(--shadow);
        }
        .table {
            color: var(--text) !important;
            border-color: var(--border-color);
        }
        .table-dark {
            --bs-table-bg: var(--card-bg);
            --bs-table-striped-bg: var(--input-bg);
            --bs-table-color: var(--text);
            --bs-table-border-color: var(--border-color);
        }
        .badge {
            font-weight: 500;
        }
        .badge-published { background: #28a745; color: white; }
        .badge-draft { background: #ffc107; color: #000; }
        .badge-pending { background: #17a2b8; color: white; }

        h2.text-purple {
            color: var(--purple);
        }

        /* ✅ BUTTONS — THEME ADAPTED */
        .btn-outline-light {
            color: var(--text);
            border-color: var(--muted);
        }
        .btn-outline-light:hover {
            background: var(--purple);
            border-color: var(--purple);
            color: white;
        }
        .btn-outline-danger {
            color: #dc3545;
            border-color: #dc3545;
        }
        .btn-outline-danger:hover {
            background: #dc3545;
            color: white;
        }
    </style>
</head>
<body>

    <!-- Background layers -->
    <div class="bg-pattern"></div>
    <div class="bg-logo"></div>

    <!-- SIDEBAR -->
    <div class="sidebar">
        <div class="logo">
             <img src="/midnightscribbles/logo.png" alt="The Midnight Scribbles">
        </div>
        <nav>
            <a href="index.php"><i class="bi bi-house"></i> Home</a>
            <a href="/midnightscribbles/dashboard/new_story.php"><i class="bi bi-pencil-square"></i> Post</a>
            <a href="/midnightscribbles/dashboard/my_stories.php" class="active"><i class="bi bi-book"></i> My Stories</a>
            <a href="#"><i class="bi bi-person-badge"></i> Author</a>
            <a href="#"><i class="bi bi-bookmark"></i> Bookmarks</a>
            <a href="#"><i class="bi bi-chat-dots"></i> Messages</a>
            <a href="index.php"><i class="bi bi-person-circle"></i> Profile</a>
            <a href="#"><i class="bi bi-currency-dollar"></i> Earnings</a>

            <div class="theme-switch">
                <a href="?theme=light" class="<?= $theme === 'light' ? 'active' : '' ?>"><i class="bi bi-sun"></i> Light</a>
                <a href="?theme=dark" class="<?= $theme === 'dark' ? 'active' : '' ?>"><i class="bi bi-moon"></i> Dark</a>
            </div>

            <a href="/midnightscribbles/dashboard/logout.php" class="logout"><i class="bi bi-box-arrow-right"></i> Log out</a>
        </nav>
    </div>

    <!-- MAIN CONTENT -->
    <div class="main">
        <h2 class="mb-4 text-purple">My Stories</h2>

        <div class="card">
            <div class="table-responsive">
                <table class="table table-dark table-striped">
                    <thead>
                        <tr>
                            <th>Title</th>
                            <th>Genre</th>
                            <th>Status</th>
                            <th>Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php while ($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?= htmlspecialchars($row['title']) ?></td>
                            <td><?= htmlspecialchars($row['genre']) ?></td>
                            <td>
                                <span class="badge badge-<?= $row['status'] ?>"><?= ucfirst($row['status']) ?></span>
                            </td>
                            <td><?= date('M d, Y', strtotime($row['created_at'])) ?></td>
                            <td>
                                <a href="edit_story.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-outline-light">Edit</a>
                                <a href="?delete=<?= $row['id'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete this story?')">Delete</a>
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