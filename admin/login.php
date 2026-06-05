<?php session_start();
include '../config.php';

$error = '';
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user = trim($_POST['username']);
    $pass = $_POST['password'];
    
    $stmt = $conn->prepare("SELECT id, password FROM admin WHERE username = ?");
    $stmt->bind_param("s", $user);
    $stmt->execute();
    $stmt->store_result();
    
    if ($stmt->num_rows > 0) {
        $stmt->bind_result($id, $hashed_pass);
        $stmt->fetch();
        
        // This line is critical — it verifies correctly
        if (password_verify($pass, $hashed_pass)) {
            $_SESSION['admin_id'] = $id;
            header("Location: index.php");
            exit;
        } else {
            $error = "❌ Invalid password";
        }
    } else {
        $error = "❌ Username not found";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login | The Midnight Scribbles</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <style>
        body {
            margin: 0;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            background: #000;
            overflow: hidden;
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
            background: rgba(20, 20, 40, 0.88) !important;
            backdrop-filter: blur(10px);
            border: 1px solid #1a237e;
            color: #fff;
        }
        .btn-warning {
            background-color: #ffc107;
            border-color: #ffc107;
            color: #000 !important;
            font-weight: 500;
        }
        .password-field {
            position: relative;
        }
        .password-toggle {
            position: absolute;
            top: 50%;
            right: 12px;
            transform: translateY(-50%);
            color: #aaa;
            cursor: pointer;
            transition: color 0.3s;
        }
        .password-toggle:hover {
            color: #ffc107;
        }
    </style>
</head>
<body>
    <div class="bg-pattern"></div>
    <div class="bg-logo"></div>

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-4 col-sm-8">
                <div class="card p-4 shadow-lg">
                    <h2 class="text-center mb-4 text-warning">Admin Panel</h2>
                    <?php if ($error) echo "<div class='alert alert-danger text-center'>$error</div>"; ?>
                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label">Username</label>
                            <input type="text" name="username" class="form-control bg-dark text-white border-primary" required>
                        </div>
                        <div class="mb-3 password-field">
                            <label class="form-label">Password</label>
                            <input type="password" name="password" id="adminPass" class="form-control bg-dark text-white border-primary" required><br>
                            <i class="bi bi-eye-slash password-toggle" id="toggleIcon"></i>
                        </div>
                        <button class="btn btn-warning w-100 fw-bold mt-2">Login</button>
                        <p class="text-center mt-3 mb-0">
                            <a href="../index.php" class="text-warning text-decoration-none">← Back to Site</a>
                        </p>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Show/Hide password
        const passInput = document.getElementById('adminPass');
        const toggleIcon = document.getElementById('toggleIcon');
        toggleIcon.addEventListener('click', function() {
            const isPass = passInput.type === 'password';
            passInput.type = isPass ? 'text' : 'password';
            this.classList.toggle('bi-eye-slash', !isPass);
            this.classList.toggle('bi-eye', isPass);
        });
    </script>
</body>
</html>