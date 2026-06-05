<?php session_start();
if (!isset($_SESSION['admin_id'])) { header("Location: login.php"); exit; }
include '../config.php';

// Add / Edit / Delete logic
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM stories WHERE id=$id");
    header("Location: manage_stories.php");
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = $_POST['title'];
    $genre = $_POST['genre'];
    $status = $_POST['status'];
    $desc = $_POST['description'];
    
    if (isset($_POST['id']) && $_POST['id'] != '') {
        $id = $_POST['id'];
        $stmt = $conn->prepare("UPDATE stories SET title=?, genre=?, status=?, description=? WHERE id=?");
        $stmt->bind_param("ssssi", $title, $genre, $status, $desc, $id);
    } else {
        $stmt = $conn->prepare("INSERT INTO stories (title, genre, status, description) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $title, $genre, $status, $desc);
    }
    $stmt->execute();
    header("Location: manage_stories.php");
}

$stories = $conn->query("SELECT * FROM stories ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Stories | Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { margin: 0; font-family: 'Segoe UI', sans-serif; overflow-x: hidden; background: #000; padding-top: 80px; }
        .navbar { position: fixed; top:0; width:100%; z-index:999; background: rgba(0,0,0,0.85); backdrop-filter: blur(8px); border-bottom:1px solid #1a237e; }
        .nav-pills .nav-link { background:#ffc107; color:#000; margin:0 4px; border-radius:6px; }
        .nav-pills .nav-link.active, .nav-pills .nav-link:hover { background:#ffdd33; }
        .bg-pattern { position:fixed; top:0; left:0; width:100%; height:100%; background:#000 url('../bg.png') repeat; z-index:-2; opacity:0.7; }
        .bg-logo { position:fixed; top:0; left:0; width:100%; height:100%; background:url('../logo.png') center/contain no-repeat; opacity:0.1; z-index:-1; }
        .card { background:rgba(20,20,40,0.85); backdrop-filter: blur(8px); border:1px solid #1a237e; color:#fff; }
        .btn-warning { background:#ffc107; border-color:#ffc107; color:#000; }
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
                    <li class="nav-item"><a class="nav-link active" href="manage_stories.php">Manage Stories</a></li>
                    <li class="nav-item"><a class="nav-link" href="manage_users.php">Manage Users</a></li>
                </ul>
                <a href="logout.php" class="btn btn-outline-warning">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container py-5 text-white">
        <h1 class="mb-4 text-warning">Manage Stories</h1>

        <!-- Add/Edit Form -->
        <div class="card p-4 mb-5 shadow">
            <h5 class="mb-3">Add / Edit Story</h5>
            <form method="POST">
                <input type="hidden" name="id" id="storyId">
                <div class="row g-3">
                    <div class="col-md-4">
                        <label>Title</label>
                        <input type="text" name="title" class="form-control bg-dark text-white border-primary" required>
                    </div>
                    <div class="col-md-3">
                        <label>Genre</label>
                        <input type="text" name="genre" class="form-control bg-dark text-white border-primary" required>
                    </div>
                    <div class="col-md-3">
                        <label>Status</label>
                        <select name="status" class="form-select bg-dark text-white border-primary" required>
                            <option value="trending">Trending</option>
                            <option value="updated">Recently Updated</option>
                            <option value="completed">Completed</option>
                        </select>
                    </div>
                    <div class="col-md-12">
                        <label>Description</label>
                        <textarea name="description" class="form-control bg-dark text-white border-primary" rows="3"></textarea>
                    </div>
                    <div class="col-md-12">
                        <button type="submit" class="btn btn-warning">Save Story</button>
                    </div>
                </div>
            </form>
        </div>

        <!-- Stories List -->
        <div class="card p-4 shadow">
            <h5 class="mb-3">All Stories</h5>
            <div class="table-responsive">
                <table class="table table-dark table-striped">
                    <thead><tr><th>Title</th><th>Genre</th><th>Status</th><th>Actions</th></tr></thead>
                    <tbody>
                    <?php while ($row = $stories->fetch_assoc()): ?>
                        <tr>
                            <td><?= $row['title'] ?></td>
                            <td><?= $row['genre'] ?></td>
                            <td><span class="badge bg-primary"><?= $row['status'] ?></span></td>
                            <td>
                                <button class="btn btn-sm btn-outline-warning edit-btn" 
                                    data-id="<?= $row['id'] ?>" 
                                    data-title="<?= $row['title'] ?>" 
                                    data-genre="<?= $row['genre'] ?>" 
                                    data-status="<?= $row['status'] ?>" 
                                    data-desc="<?= $row['description'] ?>">Edit</button>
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
    <script>
        // Fill edit form
        $('.edit-btn').click(function(){
            $('#storyId').val($(this).data('id'));
            $('input[name="title"]').val($(this).data('title'));
            $('input[name="genre"]').val($(this).data('genre'));
            $('select[name="status"]').val($(this).data('status'));
            $('textarea[name="description"]').val($(this).data('desc'));
        });
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>