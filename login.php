<?php include 'config.php';
session_start();

// If user is logged in, redirect to their dashboard

$error = '';
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $pass = $_POST['password'];
    $stmt = $conn->prepare("SELECT id, password FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();
    if ($stmt->num_rows > 0) {
        $stmt->bind_result($id, $hashed_pass);
        $stmt->fetch();
        if (password_verify($pass, $hashed_pass)) {
            session_start();
            $_SESSION['user_id'] = $id;
            header("Location: dashboard/index.php");
        } else $error = "Invalid password";
    } else $error = "Email not found";
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login | BookLane</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <link rel="stylesheet" href="style.css">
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
        /* Base arrow pattern background */
        .bg-pattern {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: #000 url('bg.png') repeat;
            z-index: -2;
            opacity: 0.7;
        }
        /* Faint logo overlay */
        .bg-logo {  
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: url('logo.png') center center / contain no-repeat;
            opacity: 0.12;
            z-index: 0;
        }
        .bg-container {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -1;
        }
        .card {
            position: relative;
            z-index: 2;
            background: rgba(20, 20, 40, 0.88) !important;
            backdrop-filter: blur(10px);
            border: 1px solid #1a237e;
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
        .form-control {
            background-color: #1a1a2e !important;
            color: #fff !important;
            border: 1px solid #1a237e !important;
        }
    </style>
</head>
<body>
    <div class="bg-container"></div>
    <div class="bg-pattern"></div>
    <div class="bg-logo"></div>

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-4 col-sm-8">
                <div class="card text-white p-4 shadow-lg">
                    <h2 class="text-center mb-4">Login to Midnight Scribbles</h2>
                    <?php if ($error) echo "<div class='alert alert-danger'>$error</div>"; ?>
                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label">Email Address</label>
                            <input type="email" name="email" class="form-control" required>
                        </div>
                        <div class="mb-3 password-field">
                            <label class="form-label">Password</label>
                            <input type="password" name="password" id="loginPassword" class="form-control" required><br>
                            <i class="bi bi-eye-slash password-toggle" id="loginToggle"></i>
                        </div>
                        <button class="btn btn-warning w-100 fw-bold">Login</button>
                        <p class="text-center mt-3 mb-0">
                            Don’t have an account? <a href="signup.php" class="text-warning text-decoration-none">Sign Up</a>
                        </p>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Login Password Toggle
        const loginPassword = document.getElementById('loginPassword');
        const loginToggle = document.getElementById('loginToggle');
        loginToggle.addEventListener('click', function() {
            const isPassword = loginPassword.type === 'password';
            loginPassword.type = isPassword ? 'text' : 'password';
            this.classList.toggle('bi-eye-slash', !isPassword);
            this.classList.toggle('bi-eye', isPassword);
        });
    </script>
</body>
</html>