<?php include 'config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>The Midnight Scribbles</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <style>
        body {
            margin: 0;
            font-family: 'Segoe UI', sans-serif;
            overflow-x: hidden;
            background: #000;
            padding-top: 80px; /* space for fixed navbar */
        }

        /* Fixed Navbar — always visible on scroll */
        .navbar {
            position: fixed;
            top: 0;
            width: 100%;
            z-index: 999;
            background-color: rgba(0, 0, 0, 0.85) !important;
            backdrop-filter: blur(8px);
            transition: all 0.3s ease;
            border-bottom: 1px solid #1a237e;
        }

        /* Nav Pills — YELLOW THEME as requested */
        .nav-pills .nav-link {
            color: #000 !important;
            background-color: #ffc107;
            border: 1px solid #ffc107;
            font-weight: 500;
            margin: 0 6px;
            padding: 6px 16px;
            border-radius: 6px;
            text-decoration: none;
            transition: all 0.3s ease;
        }
        .nav-pills .nav-link.active,
        .nav-pills .nav-link:hover {
            background-color: #ffdd33;
            color: #000 !important;
            border-color: #ffdd33;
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

        /* Logo as main background — faint so content is readable */
        .bg-logo {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: url('logo.png') center center / contain no-repeat;
            opacity: 0.1; /* adjust this to make logo brighter/fainter */
            z-index: -1;
        }

        section, footer {
            position: relative;
            z-index: 1;
        }

        .card {
            background: rgba(20, 20, 40, 0.85) !important;
            backdrop-filter: blur(8px);
            border: 1px solid #1a237e;
            color: #fff;
        }

        .btn-warning {
            background-color: #ffc107;
            border-color: #ffc107;
            color: #000 !important;
            font-weight: 500;
        }

        .btn-outline-light:hover {
            background-color: #ffc107;
            border-color: #ffc107;
            color: #000 !important;
        }
    </style>
</head>
<body>
    <!-- Background layers: pattern first, then logo -->
    <div class="bg-pattern"></div>
    <div class="bg-logo"></div>

      <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark py-3">
        <div class="container">
            <!-- Logo + Buttons Group -->
            <div class="d-flex align-items-center">
                <a class="navbar-brand me-3" href="#">
                    <img src="logo.png" alt="The Midnight Scribbles" height="60">
                </a>
                <!-- Nav pills -->
                <ul class="nav nav-pills">
                <li class="nav-item">
                    <a class="nav-link active" data-bs-toggle="pill" href="midnightscribbles/index.php">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" data-bs-toggle="pill" href="#">Browse</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" data-bs-toggle="pill" href="#">About Us</a>
                </li>
                </ul>
            </div>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link btn btn-warning text-dark px-3 ms-2" href="login.php">Login</a></li>
                    <li class="nav-item"><a class="nav-link btn btn-warning text-dark px-3 ms-2" href="signup.php">Sign Up</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero text-white text-center py-5">
        <div class="container">
            <h1 class="display-4 fw-bold">Explore the world of Midnight Scribbles</h1>
            <p class="lead">Uncover stories crafted with heart and imagination — written to comfort, inspire, and stay with you long after the final chapter.</p>
            <a href="#" class="btn btn-warning btn-lg px-4 me-2">Start Reading</a>
            <a href="login.php" class="btn btn-outline-light btn-lg px-4">Start Writing</a>
        </div>
    </section>

    <!-- Browse by Genre -->
    <section class="py-5 text-white">
        <div class="container">
            <h2 class="mb-4">Browse by Genre</h2>
            <div class="row g-3">
                <div class="col-md-2 col-6"><span class="badge bg-primary fs-6 p-3 w-100">Romance</span></div>
                <div class="col-md-2 col-6"><span class="badge bg-primary fs-6 p-3 w-100">Fantasy</span></div>
                <div class="col-md-2 col-6"><span class="badge bg-primary fs-6 p-3 w-100">Mystery</span></div>
                <div class="col-md-2 col-6"><span class="badge bg-primary fs-6 p-3 w-100">Sci-Fi</span></div>
                <div class="col-md-2 col-6"><span class="badge bg-primary fs-6 p-3 w-100">Horror</span></div>
                <div class="col-md-2 col-6"><span class="badge bg-primary fs-6 p-3 w-100">Drama</span></div>
            </div>
        </div>
    </section>

    <!-- Trending Now -->
    <section class="py-5 text-white">
        <div class="container">
            <h2 class="mb-4">Trending Now</h2>
            <div class="row g-4">
                <div class="col-md-3 col-6"><div class="card bg-dark text-light border-0 shadow">
                    <div class="card-body">Story Title 1</div>
                </div></div>
                <div class="col-md-3 col-6"><div class="card bg-dark text-light border-0 shadow">
                    <div class="card-body">Story Title 2</div>
                </div></div>
                <div class="col-md-3 col-6"><div class="card bg-dark text-light border-0 shadow">
                    <div class="card-body">Story Title 3</div>
                </div></div>
                <div class="col-md-3 col-6"><div class="card bg-dark text-light border-0 shadow">
                    <div class="card-body">Story Title 4</div>
                </div></div>
            </div>
        </div>
    </section>

    <!-- Recently Updated -->
    <section class="py-5 text-white">
        <div class="container">
            <h2 class="mb-4">Recently Updated</h2>
            <div class="row g-4">
                <div class="col-md-4"><div class="card bg-dark text-light border-0 shadow">
                    <div class="card-body">Updated Story 1</div>
                </div></div>
                <div class="col-md-4"><div class="card bg-dark text-light border-0 shadow">
                    <div class="card-body">Updated Story 2</div>
                </div></div>
                <div class="col-md-4"><div class="card bg-dark text-light border-0 shadow">
                    <div class="card-body">Updated Story 3</div>
                </div></div>
            </div>
        </div>
    </section>

    <!-- Completed Stories -->
    <section class="py-5 text-white">
        <div class="container">
            <h2 class="mb-4">Completed Stories</h2>
            <div class="row g-4">
                <div class="col-md-4"><div class="card bg-dark text-light border-0 shadow">
                    <div class="card-body">Completed Story 1</div>
                </div></div>
                <div class="col-md-4"><div class="card bg-dark text-light border-0 shadow">
                    <div class="card-body">Completed Story 2</div>
                </div></div>
                <div class="col-md-4"><div class="card bg-dark text-light border-0 shadow">
                    <div class="card-body">Completed Story 3</div>
                </div></div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-dark text-white py-4 border-top border-primary">
        <div class="container text-center">
            <p>&copy; 2026 BookLane • The Midnight Scribbles. All rights reserved.</p>
        </div>
    </footer>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="script.js"></script>
</body>
</html>