<?php
session_start();
if (!isset($_SESSION['user_id'])) { 
    header("Location: ../login.php"); 
    exit; 
}
include '../config.php';

// ✅ THEME SWITCH LOGIC — SYNCED WITH ALL PAGES
if (isset($_GET['theme'])) {
    $_SESSION['theme'] = $_GET['theme'] === 'light' ? 'light' : 'dark';
    header("Location: new_story.php");
    exit;
}
$theme = isset($_SESSION['theme']) ? $_SESSION['theme'] : 'dark';

$success = '';
$error = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user_id = $_SESSION['user_id'];
    $title = trim($_POST['title']);
    $genre = trim($_POST['genre']);
    $description = trim($_POST['description']);
    $content = trim($_POST['content']);
    
    if (empty($title) || empty($genre) || empty($content)) {
        $error = "❌ Title, Genre, and Content are required!";
    } else {
        // Insert works with your new status ENUM
        $stmt = $conn->prepare("INSERT INTO stories (user_id, title, genre, description, content, status) VALUES (?, ?, ?, ?, ?, 'pending')");
        $stmt->bind_param("issss", $user_id, $title, $genre, $description, $content);
        
        if ($stmt->execute()) {
            $success = "✅ Story published successfully! Status: Pending Review.";
        } else {
            $error = "❌ Database Error: " . $conn->error;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en" data-theme="<?= $theme ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Write New Story | Midnight Scribbles</title>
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
        .sidebar nav a:hover,
        .sidebar nav a.active {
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
        .sidebar .logout {
            margin-top: 10px;
        }

        /* ✅ MAIN CONTENT — THEME ADAPTED */
        .main {
            margin-left: 220px;
            flex: 1;
            padding: 30px 40px;
            position: relative;
            z-index: 2;
        }
        .card {
            background: var(--card-bg);
            border: 1px solid var(--border-color);
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 2px 8px var(--shadow);
        }
        /* ✅ FORM INPUTS — THEME ADAPTED */
        .form-control, .form-select {
            background: var(--input-bg) !important;
            border: 1px solid var(--border-color) !important;
            color: var(--text) !important;
        }
        .form-control:focus, .form-select:focus {
            border-color: var(--purple) !important;
            box-shadow: 0 0 0 0.2rem rgba(106, 76, 255, 0.25) !important;
        }
        .form-label {
            color: var(--text) !important;
        }
        .btn-purple {
            background: var(--purple);
            color: white;
            border: none;
            padding: 10px;
            width: 100%;
            font-weight: 500;
            border-radius: 6px;
        }
        .btn-purple:hover {
            background: var(--light-purple);
            color: white;
        }
        .alert { 
            border-radius: 8px; 
        }
        .alert-success {
            background: #d1e7dd;
            color: #0f5132;
            border-color: #badbcc;
        }
        .alert-danger {
            background: #f8d7da;
            color: #842029;
            border-color: #f5c2c7;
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
            <a href="/midnightscribbles/dashboard/new_story.php" class="active"><i class="bi bi-pencil-square"></i> Post</a>
            <a href="/midnightscribbles/dashboard/my_stories.php"><i class="bi bi-book"></i> My Stories</a>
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
        <h2 class="mb-4" style="color: var(--purple);">Write New Story</h2>

        <?php if ($success): ?>
            <div class="alert alert-success"><?= $success ?></div>
        <?php endif; ?>
        <?php if ($error): ?>
            <div class="alert alert-danger"><?= $error ?></div>
        <?php endif; ?>

        <div class="card">
            <form method="POST" action="">
                <div class="row mb-3">
                    <div class="col-md-8">
                        <label class="form-label">Story Title</label>
                        <input type="text" name="title" class="form-control" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Genre</label>
                        <select name="genre" class="form-select" required>
                            <option value="Romance">Romance</option>
                            <option value="Fantasy">Fantasy</option>
                            <option value="Mystery">Mystery</option>
                            <option value="Sci-Fi">Sci-Fi</option>
                            <option value="Horror">Horror</option>
                            <option value="Drama">Drama</option>
                        </select>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label">Short Description</label>
                    <textarea name="description" class="form-control" rows="3" placeholder="Write a short summary of your story..."></textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label">Full Story Content</label>
                    <textarea name="content" class="form-control" rows="12" placeholder="Write your full story here..." required></textarea>
                </div>
                <button type="submit" class="btn-purple">Publish Story</button>
            </form>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>