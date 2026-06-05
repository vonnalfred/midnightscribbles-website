<?php
session_start();
if (!isset($_SESSION['user_id'])) { 
    header("Location: ../login.php"); 
    exit; 
}
include '../config.php';

// ✅ THEME SWITCH LOGIC — NOW WORKS 100%
if (isset($_GET['theme'])) {
    $_SESSION['theme'] = $_GET['theme'] === 'light' ? 'light' : 'dark';
    header("Location: index.php");
    exit;
}
$theme = isset($_SESSION['theme']) ? $_SESSION['theme'] : 'dark';

// ✅ Auto-add missing columns safely
$conn->query("ALTER TABLE users ADD COLUMN IF NOT EXISTS username VARCHAR(50) NULL");
$conn->query("ALTER TABLE users ADD COLUMN IF NOT EXISTS profile_pic VARCHAR(255) DEFAULT 'https://cdn-icons-png.flaticon.com/512/149/149071.png'");

$user_id = $_SESSION['user_id'];

// ✅ Handle Profile Picture Upload — FULLY WORKING
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_FILES["profile_pic"]) && $_FILES["profile_pic"]["error"] == 0) {
    $target_dir = $_SERVER['DOCUMENT_ROOT'] . "/midnightscribbles/uploads/profiles/";
    if (!file_exists($target_dir)) {
        mkdir($target_dir, 0777, true);
    }

    $file_name = time() . "_" . preg_replace("/[^A-Za-z0-9.\-_]/", "", basename($_FILES["profile_pic"]["name"]));
    $target_file = $target_dir . $file_name;
    $uploadOk = 1;
    $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

    $check = getimagesize($_FILES["profile_pic"]["tmp_name"]);
    if ($check === false) {
        $error = "❌ File is not a valid image.";
        $uploadOk = 0;
    }

    if ($_FILES["profile_pic"]["size"] > 2000000) {
        $error = "❌ File is too large (max 2MB).";
        $uploadOk = 0;
    }

    if (!in_array($imageFileType, ["jpg", "jpeg", "png", "gif"])) {
        $error = "❌ Only JPG, JPEG, PNG & GIF files allowed.";
        $uploadOk = 0;
    }

    if ($uploadOk == 1) {
        if (move_uploaded_file($_FILES["profile_pic"]["tmp_name"], $target_file)) {
            $pic_path = "uploads/profiles/" . $file_name;
            $stmt = $conn->prepare("UPDATE users SET profile_pic = ? WHERE id = ?");
            $stmt->bind_param("si", $pic_path, $user_id);
            if ($stmt->execute()) {
                header("Location: index.php");
                exit;
            } else {
                $error = "❌ Database error.";
            }
        } else {
            $error = "❌ Error saving file. Check folder permissions.";
        }
    }
}

// ✅ Get user data
$stmt = $conn->prepare("SELECT fullname, created_at, profile_pic, username FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$stmt->bind_result($fullname, $joined, $profile_pic, $username);
$stmt->fetch();

// Fix path
if (!empty($profile_pic) && strpos($profile_pic, "http") !== 0) {
    $profile_pic = "/midnightscribbles/" . ltrim($profile_pic, "/");
}

// Defaults
if (empty($profile_pic)) $profile_pic = "https://cdn-icons-png.flaticon.com/512/149/149071.png";
if (empty($username)) $username = "user_" . substr(md5($user_id), 0, 8);

// ✅ Get Story Count
$total_posts = 0;
$stmt = $conn->prepare("SELECT COUNT(*) AS total FROM stories WHERE user_id = ?");
if ($stmt) {
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $stmt->bind_result($count);
    $stmt->fetch();
    $total_posts = $count;
}

$following = 0;
$followers = 0;
?>
<!DOCTYPE html>
<html lang="en" data-theme="<?= $theme ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile | Midnight Scribbles</title>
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

        /* ✅ LIGHT THEME COLORS — FULLY UPDATED */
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
            position: relative;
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
            margin-left: 200px; 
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

        /* PROFILE HEADER */
        .profile-header { 
            background: linear-gradient(90deg, #6a4cff, #ff66c4, #ff8a65); 
            border-radius: 12px; 
            padding: 40px 25px; 
            text-align: center;
            margin-bottom: 20px; 
        }
        .profile-header h1 { 
            font-size: 42px; 
            font-weight: 900; 
            letter-spacing: 1px; 
            margin: 0;
            color: #ffffff;
        }

        /* ✅ PROFILE CARD — THEME ADAPTED */
        .profile-card { 
            background: var(--card-bg); 
            border-radius: 12px; 
            padding: 25px; 
            position: relative; 
            z-index: 4; 
            border: 1px solid var(--border-color); 
            display: flex; 
            gap: 20px; 
            align-items: flex-start; 
            max-width: 600px;
            box-shadow: 0 2px 8px var(--shadow);
        }
        .profile-img { 
            width: 90px; 
            height: 90px; 
            border-radius: 10px; 
            border: 2px solid var(--purple); 
            background: var(--input-bg); 
            overflow: hidden; 
            position: relative;
            flex-shrink: 0;
        }
        .profile-img img { 
            width: 100%; 
            height: 100%; 
            object-fit: cover; 
        }

        /* ✅ UPLOAD BUTTON — INSIDE IMAGE */
        .upload-btn {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            background: rgba(106, 76, 255, 0.85);
            color: white;
            font-size: 11px;
            padding: 3px 0;
            text-align: center;
            cursor: pointer;
        }
        .upload-btn input { display: none; }

        /* ✅ PROFILE INFO — THEME ADAPTED */
        .profile-info { flex: 1; }
        .profile-info h2 { 
            font-size: 18px; 
            margin: 0 0 4px 0;
            color: var(--text);
            font-weight: 600;
        }
        .profile-info .fullname {
            font-size: 14px;
            color: var(--muted);
            margin-bottom: 10px;
        }
        .stats { 
            display: flex; 
            gap: 15px; 
            font-size: 13px; 
            color: var(--muted); 
            margin-bottom: 12px; 
            flex-wrap: wrap;
        }
        .stats span strong { color: var(--text); margin-right: 2px; }
        .profile-actions button { 
            border: none; 
            padding: 6px 16px; 
            border-radius: 4px; 
            font-weight: 500; 
            margin-right: 8px; 
            font-size: 14px;
        }
        .btn-follow { background: var(--purple); color: white; }
        .btn-message { background: var(--input-bg); color: var(--text); border: 1px solid var(--border-color) !important; }

        /* ✅ TABS — THEME ADAPTED */
        .tabs { 
            display: flex; 
            gap: 30px; 
            border-bottom: 1px solid var(--border-color); 
            margin: 20px 0; 
        }
        .tabs a { 
            color: var(--muted); 
            padding: 10px 0; 
            text-decoration: none; 
            border-bottom: 2px solid transparent; 
            font-size: 14px;
        }
        .tabs a.active { 
            color: var(--text); 
            border-bottom: 2px solid var(--purple); 
        }

        /* ✅ EMPTY STATE — THEME ADAPTED */
        .empty-state { 
            text-align: center; 
            padding: 60px 20px; 
            color: var(--muted); 
        }
        .empty-state i { 
            font-size: 40px; 
            margin-bottom: 15px; 
            opacity: 0.4; 
        }

        /* FLOATING MESSAGE BUTTON */
        .float-msg { 
            position: fixed; 
            bottom: 25px; 
            right: 25px; 
            background: var(--purple); 
            color: white; 
            border: none; 
            padding: 10px 20px; 
            border-radius: 20px; 
            display: flex; 
            align-items: center; 
            gap: 8px; 
            box-shadow: 0 4px 12px var(--shadow); 
            z-index: 99;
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
            <a href="index.php" class="active"><i class="bi bi-house"></i> Home</a>
            <a href="/midnightscribbles/dashboard/new_story.php"><i class="bi bi-pencil-square"></i> Post</a>
            <a href="/midnightscribbles/dashboard/my_stories.php"><i class="bi bi-book"></i> My Stories</a>
            <a href="#"><i class="bi bi-person-badge"></i> Author</a>
            <a href="#"><i class="bi bi-bookmark"></i> Bookmarks</a>
            <a href="#"><i class="bi bi-chat-dots"></i> Messages</a>
            <a href="index.php" class="active"><i class="bi bi-person-circle"></i> Profile</a>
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
        <!-- TOP BAR -->
        <div class="top-bar">
            <div class="search-bar">
                <i class="bi bi-search"></i>
                <input type="text" placeholder="Search posts and people...">
            </div>
            <div class="top-icons">
                <i class="bi bi-trophy"></i>
                <i class="bi bi-bell"></i>
                <i class="bi bi-gift"></i>
                <i class="bi bi-person-circle"></i>
            </div>
        </div>

        <!-- PROFILE HEADER -->
        <div class="profile-header">
            <h1>WELCOME TO Midnight Scribbles</h1>
        </div>

        <!-- PROFILE CARD -->
        <div class="profile-card">
            <div class="profile-img">
                <img src="<?= $profile_pic ?>" alt="Profile Picture">
                <form method="POST" enctype="multipart/form-data">
                    <label for="profile_pic" class="upload-btn">
                        <i class="bi bi-camera"></i> Upload
                        <input type="file" name="profile_pic" id="profile_pic" accept="image/*" onchange="this.form.submit()">
                    </label>
                </form>
            </div>
            <div class="profile-info">
                <h2>@<?= htmlspecialchars($username) ?></h2>
                <div class="fullname"><?= htmlspecialchars($fullname) ?></div>

                <div class="stats">
                    <span><strong><?= $following ?></strong> following</span>
                    <span><strong><?= $followers ?></strong> followers</span>
                    <span><strong><?= $total_posts ?></strong> posts</span>
                    <span><i class="bi bi-calendar3"></i> Joined <?= date('F Y', strtotime($joined)) ?></span>
                </div>
                <div class="profile-actions">
                    <button class="btn-follow">Follow</button>
                    <button class="btn-message">Message</button>
                </div>
            </div>
            <div style="margin-left:auto;">
                <i class="bi bi-three-dots-vertical"></i>
            </div>
        </div>

        <!-- TABS -->
        <div class="tabs">
            <a href="new_story.php" class="active">Posts</a>
            <a href="my_stories.php">My Stories</a>
            <a href="#">About</a>
        </div>

        <!-- CONTENT AREA -->
        <div class="empty-state">
            <i class="bi bi-files"></i>
            <h4>No posts yet</h4>
            <p>When you share something, it will appear here.</p>
        </div>

    </div>

    <!-- FLOATING MESSAGE BUTTON -->
    <button class="float-msg">
        <i class="bi bi-chat-dots"></i> Messages
    </button>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>