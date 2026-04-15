<?php
// index.php
?>
<!DOCTYPE html>
<html lang="en">
<head>
        <meta charset="UTF-8">
        <title>Landing Page</title>
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <!-- Bootstrap CSS CDN -->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
        <!-- Navbar -->
        <nav class="navbar navbar-expand-lg navbar-light bg-light">
            <div class="container">
                <a class="navbar-brand" href="#">BrandName</a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav ms-auto">
                        <li class="nav-item"><a class="nav-link active" href="#">Home</a></li>
                        <li class="nav-item"><a class="nav-link" href="#">Features</a></li>
                        <li class="nav-item"><a class="nav-link" href="#">Contact</a></li>
                    </ul>
                </div>
            </div>
        </nav>

        <!-- Hero Section -->
        <section class="py-5 text-center bg-primary text-white">
            <div class="container">
                <h1 class="display-4">Welcome to Our Landing Page</h1>
                <p class="lead">A simple, modern landing page built with Bootstrap.</p>
                <a href="#" class="btn btn-light btn-lg mt-3">Get Started</a>
            </div>
        </section>

        <!-- Features Section -->
        <section class="py-5">
            <div class="container">
                <div class="row text-center">
                    <div class="col-md-4">
                        <div class="mb-3">
                            <span class="fs-1 text-primary">&#9733;</span>
                        </div>
                        <h3>Feature One</h3>
                        <p>Short description of the first feature.</p>
                    </div>
                    <div class="col-md-4">
                        <div class="mb-3">
                            <span class="fs-1 text-primary">&#9889;</span>
                        </div>
                        <h3>Feature Two</h3>
                        <p>Short description of the second feature.</p>
                    </div>
                    <div class="col-md-4">
                        <div class="mb-3">
                            <span class="fs-1 text-primary">&#128640;</span>
                        </div>
                        <h3>Feature Three</h3>
                        <p>Short description of the third feature.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Footer -->
        <footer class="bg-light py-4">
            <div class="container text-center">
                <span class="text-muted">&copy; <?php echo date("Y"); ?> BrandName. All rights reserved.</span>
            </div>
        </footer>

        <!-- Bootstrap JS CDN -->
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>