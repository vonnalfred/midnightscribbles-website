<?php session_start();
if (!isset($_SESSION['user_id'])) { header("Location: ../login.php"); exit; }
include '../config.php';

$user_id = $_SESSION['user_id'];
$story_id = $_GET['id'];

// Get story data
$stmt = $conn->prepare("SELECT * FROM stories WHERE id = ? AND user_id = ?");
$stmt->bind_param("ii", $story_id, $user_id);
$stmt->execute();
$result = $stmt->get_result();
$story = $result->fetch_assoc();
if (!$story) { header("Location: my_stories.php"); exit; }

// Update story
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = trim($_POST['title']);
    $genre = trim($_POST['genre']);
    $description = trim($_POST['description']);
    $content = trim($_POST['content']);
    
    $update = $conn->prepare("UPDATE stories SET title=?, genre=?, description=?, content=? WHERE id=? AND user_id=?");
    $update->bind_param("ssssii", $title, $genre, $description, $content, $story_id, $user_id);
    if ($update->execute()) {
        $success = "Story updated successfully!";
        // Refresh data
        $stmt->execute();
        $result = $stmt->get_result();
        $story = $result->fetch_assoc();
    } else {
        $error = "Update failed.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Story | Writer</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { margin:0; font-family:'Segoe UI', sans-serif; overflow-x:hidden; background:#000; padding-top:80px; }
        .navbar { position:fixed; top:0; width:100%; z-index:999; background:rgba(0,0,0,0.85); backdrop-filter:blur(8px); border-bottom:1px solid #1a237e; }
        .nav-pills .nav-link { background:#ffc107; color:#000; margin:0 4px; border-radius:6px; }
        .nav-pills .nav-link.active, .nav-pills .nav-link:hover { background:#ffdd33; }
        .bg-pattern { position:fixed; top:0; left:0; width:100%; height:100%; background:#000 url('../bg.png') repeat; z-index:-2; opacity:0.7; }
        .bg-logo { position:fixed; top:0; left:0; width:100%; height:100%; background:url('../logo.png') center/contain no-repeat; opacity:0.1; z-index:-1; }
        .card { background:rgba(20,20,40,0.85); backdrop-filter:blur(8px); border:1px solid #1a237e; color:#fff; }
        .form-control, .form-select { background:#1a1a2e !important; color:#fff !important; border:1px solid #1a237e !important; }
        .btn-warning { background:#ffc107; border-color:#ffc107; color:#000; }
    </style>
</head>
<body>
    <div class="bg-pattern"></div>
    <div class="bg-logo"></div>

    <nav class="navbar navbar-expand-lg navbar-dark py-3">
        <div class="container">
            <a class="navbar-brand text-warning fw-bold" href="index.php"><img src="../logo.png" height="40" class="me-2"> Writer</a>
            <div class="collapse navbar-collapse">
                <ul class="nav nav-pills me-auto">
                    <li class="nav-item"><a class="nav-link" href="index.php">Dashboard</a></li>
                    <li class="nav-item"><a class="nav-link" href="new_story.php">New Story</a></li>
                    <li class="nav-item"><a class="nav-link active" href="my_stories.php">My Stories</a></li>
                </ul>
                <a href="../logout.php" class="btn btn-outline-warning">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-10">
                <div class="card p-4 shadow">
                    <h2 class="mb-4 text-warning">Edit Story</h2>
                    <?php if (isset($success)) echo "<div class='alert alert-success'>$success</div>"; ?>
                    <?php if (isset($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>

                    <form method="POST">
                        <div class="row g-3 mb-3">
                            <div class="col-md-8">
                                <label class="form-label">Story Title</label>
                                <input type="text" name="title" class="form-control" value="<?= $story['title'] ?>" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Genre</label>
                                <select name="genre" class="form-select" required>
                                    <option <?= $story['genre']=='Romance'?'selected':'' ?>>Romance</option>
                                    <option <?= $story['genre']=='Fantasy'?'selected':'' ?>>Fantasy</option>
                                    <option <?= $story['genre']=='Mystery'?'selected':'' ?>>Mystery</option>
                                    <option <?= $story['genre']=='Sci-Fi'?'selected':'' ?>>Sci-Fi</option>
                                    <option <?= $story['genre']=='Horror'?'selected':'' ?>>Horror</option>
                                    <option <?= $story['genre']=='Drama'?'selected':'' ?>>Drama</option>
                                </select>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Short Description</label>
                            <textarea name="description" class="form-control" rows="3"><?= $story['description'] ?></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Story Content</label>
                            <textarea name="content" class="form-control" rows="12" required><?= $story['content'] ?></textarea>
                        </div>
                        <button class="btn btn-warning">Update Story</button>
                        <a href="my_stories.php" class="btn btn-outline-light ms-2">Cancel</a>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>