<?php
// index.php (in /pos)
session_start();

// Redirect authenticated users to dashboard
if (isset($_SESSION['user_id'])) {
    header("Location: public/dashboard.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome to Click POS System</title>
    <!-- Bootstrap 5 CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Animate.css for transitions -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    <!-- Custom CSS -->
    <link rel="stylesheet" href="public/css/style.css">
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-light sticky-top">
        <div class="container">
            <a class="navbar-brand" href="#">
                <i class="fas fa-cash-register"></i>ClickPOS
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="#features">Features</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#about">About</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#contact">Contact</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="public/login.php">Login</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="public/register.php">Register</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <main class="container py-4">
        <!-- Carousel Section -->
        <section class="carousel-section mb-4">
            <div id="posCarousel" class="carousel slide hero-carousel" data-bs-ride="carousel" data-bs-interval="3000">
                <div class="carousel-indicators">
                    <button type="button" data-bs-target="#posCarousel" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
                    <button type="button" data-bs-target="#posCarousel" data-bs-slide-to="1" aria-label="Slide 2"></button>
                    <button type="button" data-bs-target="#posCarousel" data-bs-slide-to="2" aria-label="Slide 3"></button>
                </div>
                <div class="carousel-inner">
                    <div class="carousel-item active">
                        <img src="public/images/slide1.jpg" class="d-block w-100" alt="Track Sales">
                        <div class="carousel-caption">
                            <h2 class="animate__animated animate__fadeInDown">Track Sales Instantly</h2>
                            <p class="animate__animated animate__fadeInUp">Monitor your business performance in real-time with our intuitive dashboard.</p>
                        </div>
                    </div>
                    <div class="carousel-item">
                        <img src="public/images/slide2.jpg" class="d-block w-100" alt="Manage Inventory">
                        <div class="carousel-caption">
                            <h2 class="animate__animated animate__fadeInDown">Manage Inventory Easily</h2>
                            <p class="animate__animated animate__fadeInUp">Keep your stock organized and track inventory levels effortlessly.</p>
                        </div>
                    </div>
                    <div class="carousel-item">
                        <img src="public/images/slide3.jpg" class="d-block w-100" alt="Simplify Business">
                        <div class="carousel-caption">
                            <h2 class="animate__animated animate__fadeInDown">Simplify Your Business</h2>
                            <p class="animate__animated animate__fadeInUp">User-friendly tools to streamline operations and boost productivity.</p>
                        </div>
                    </div>
                </div>
                <button class="carousel-control-prev" type="button" data-bs-target="#posCarousel" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Previous</span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#posCarousel" data-bs-slide="next">
                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Next</span>
                </button>
            </div>
        </section>

        <!-- Welcome Section -->
        <section class="welcome-section animate__animated animate__fadeInUp">
            <p class="greeting" id="dynamicGreeting"></p>
            <h1 class="welcome-title">Welcome to Click POS System</h1>
            <p class="welcome-subtitle">Streamline your business with our intuitive Point of Sale system. Manage sales, inventory, and customers all in one place.</p>
            <div class="d-flex justify-content-center flex-wrap">
                <a href="public/login.php" class="btn btn-primary btn-lg">Login</a>
                <a href="public/register.php" class="btn btn-success btn-lg">Register</a>
            </div>
        </section>

        <!-- Features Section -->
        <section id="features" class="features-section">
            <div class="section-title">
                <h2>Powerful Features</h2>
                <p>Everything you need to run your business efficiently</p>
            </div>
            <div class="container">
                <div class="row g-4">
                    <div class="col-md-4">
                        <div class="feature-card">
                            <div class="feature-icon">
                                <i class="fas fa-chart-line"></i>
                            </div>
                            <h3>Sales Analytics</h3>
                            <p>Track sales performance, identify trends, and make data-driven decisions with comprehensive reports.</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="feature-card">
                            <div class="feature-icon">
                                <i class="fas fa-boxes"></i>
                            </div>
                            <h3>Inventory Management</h3>
                            <p>Manage stock levels, set low stock alerts, and track inventory across multiple locations.</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="feature-card">
                            <div class="feature-icon">
                                <i class="fas fa-users"></i>
                            </div>
                            <h3>Customer Management</h3>
                            <p>Build customer profiles, track purchase history, and implement loyalty programs.</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="feature-card">
                            <div class="feature-icon">
                                <i class="fas fa-receipt"></i>
                            </div>
                            <h3>Billing & Invoicing</h3>
                            <p>Create professional invoices, accept multiple payment methods, and manage transactions.</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="feature-card">
                            <div class="feature-icon">
                                <i class="fas fa-mobile-alt"></i>
                            </div>
                            <h3>Mobile Ready</h3>
                            <p>Access your POS system from any device, anywhere, with our responsive design.</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="feature-card">
                            <div class="feature-icon">
                                <i class="fas fa-shield-alt"></i>
                            </div>
                            <h3>Secure & Reliable</h3>
                            <p>Your data is protected with enterprise-grade security and regular backups.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <!-- Footer -->
    <footer>
        <div class="container">
            <div class="row">
                <div class="col-md-4 mb-4">
                    <div class="footer-logo">
                        <i class="fas fa-cash-register me-2"></i>ClickPOS
                    </div>
                    <p>Streamline your business operations with our powerful and intuitive Point of Sale system.</p>
                    <div class="social-icons mt-3">
                        <a href="#"><i class="fab fa-facebook-f"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-linkedin-in"></i></a>
                    </div>
                </div>
                <div class="col-md-2 mb-4">
                    <div class="footer-links">
                        <h5>Quick Links</h5>
                        <ul>
                            <li><a href="#">Home</a></li>
                            <li><a href="#features">Features</a></li>
                            <li><a href="#about">About</a></li>
                            <li><a href="#contact">Contact</a></li>
                        </ul>
                    </div>
                </div>
                <div class="col-md-2 mb-4">
                    <div class="footer-links">
                        <h5>Account</h5>
                        <ul>
                            <li><a href="public/login.php">Login</a></li>
                            <li><a href="public/register.php">Register</a></li>
                            <li><a href="#">Forgot Password</a></li>
                            <li><a href="#">Support</a></li>
                        </ul>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="footer-links">
                        <h5>Contact Us</h5>
                        <ul>
                            <li><i class="fas fa-map-marker-alt me-2"></i> 123 Business Ave, Suite 100</li>
                            <li><i class="fas fa-phone me-2"></i> +1 (555) 123-4567</li>
                            <li><i class="fas fa-envelope me-2"></i> info@clickpos.com</li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="copyright">
                <p>&copy; 2023 ClickPOS. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS CDN -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <!-- Custom JS -->
    <script src="public/js/landing.js"></script>
</body>
</html>