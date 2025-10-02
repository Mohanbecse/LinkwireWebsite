<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Linkwire - Connecting Businesses Worldwide</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw==" crossorigin="anonymous" referrerpolicy="no-referrer">
    <link rel="stylesheet" href="assets/css/styles.css">
    <script src="assets/js/scripts.js" defer></script>
</head>
<body>
    <?php $currentPage = basename($_SERVER['PHP_SELF'], '.php'); ?>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark fixed-top" style="background: linear-gradient(135deg, rgba(0, 123, 191, 0.95) 0%, rgba(40, 167, 69, 0.95) 100%); backdrop-filter: blur(10px); box-shadow: 0 2px 20px rgba(0,0,0,0.1); border-bottom: 1px solid rgba(255,255,255,0.1);">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="index.php" style="font-weight: 700; font-size: 1.5rem; text-shadow: 0 2px 4px rgba(0,0,0,0.3);">
                <i class="fas fa-eye me-2" style="color: #FFD700;"></i>
                Linkwire
            </a>
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation" style="background: rgba(255,255,255,0.1);">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item mx-1">
                        <a class="nav-link position-relative <?php if($currentPage=='index') echo 'active'; ?>" href="index.php" style="font-weight: 500; padding: 0.75rem 1rem; transition: all 0.3s ease; border-radius: 8px;">
                            <i class="fas fa-home me-1"></i>Home
                            <span class="nav-indicator" style="position: absolute; bottom: 0; left: 50%; width: 0; height: 2px; background: #FFD700; transition: all 0.3s ease; transform: translateX(-50%);"></span>
                        </a>
                    </li>
                    <li class="nav-item mx-1">
                        <a class="nav-link position-relative <?php if($currentPage=='about') echo 'active'; ?>" href="about.php" style="font-weight: 500; padding: 0.75rem 1rem; transition: all 0.3s ease; border-radius: 8px;">
                            <i class="fas fa-info-circle me-1"></i>About
                            <span class="nav-indicator" style="position: absolute; bottom: 0; left: 50%; width: 0; height: 2px; background: #FFD700; transition: all 0.3s ease; transform: translateX(-50%);"></span>
                        </a>
                    </li>
                    <li class="nav-item mx-1">
                        <a class="nav-link position-relative <?php if($currentPage=='services') echo 'active'; ?>" href="services.php" style="font-weight: 500; padding: 0.75rem 1rem; transition: all 0.3s ease; border-radius: 8px;">
                            <i class="fas fa-cogs me-1"></i>Services
                            <span class="nav-indicator" style="position: absolute; bottom: 0; left: 50%; width: 0; height: 2px; background: #FFD700; transition: all 0.3s ease; transform: translateX(-50%);"></span>
                        </a>
                    </li>
                    <li class="nav-item mx-1">
                        <a class="nav-link position-relative <?php if($currentPage=='products') echo 'active'; ?>" href="products.php" style="font-weight: 500; padding: 0.75rem 1rem; transition: all 0.3s ease; border-radius: 8px;">
                            <i class="fas fa-box-open me-1"></i>Products
                            <span class="nav-indicator" style="position: absolute; bottom: 0; left: 50%; width: 0; height: 2px; background: #FFD700; transition: all 0.3s ease; transform: translateX(-50%);"></span>
                        </a>
                    </li>
                    <li class="nav-item mx-1">
                        <a class="nav-link position-relative <?php if($currentPage=='clients') echo 'active'; ?>" href="clients.php" style="font-weight: 500; padding: 0.75rem 1rem; transition: all 0.3s ease; border-radius: 8px;">
                            <i class="fas fa-users me-1"></i>Clients
                            <span class="nav-indicator" style="position: absolute; bottom: 0; left: 50%; width: 0; height: 2px; background: #FFD700; transition: all 0.3s ease; transform: translateX(-50%);"></span>
                        </a>
                    </li>
                    <li class="nav-item mx-1">
                        <a class="nav-link position-relative <?php if($currentPage=='team') echo 'active'; ?>" href="team.php" style="font-weight: 500; padding: 0.75rem 1rem; transition: all 0.3s ease; border-radius: 8px;">
                            <i class="fas fa-user-friends me-1"></i>Team
                            <span class="nav-indicator" style="position: absolute; bottom: 0; left: 50%; width: 0; height: 2px; background: #FFD700; transition: all 0.3s ease; transform: translateX(-50%);"></span>
                        </a>
                    </li>
                    <li class="nav-item mx-1">
                        <a class="nav-link position-relative <?php if($currentPage=='contact') echo 'active'; ?>" href="contact.php" style="font-weight: 500; padding: 0.75rem 1rem; transition: all 0.3s ease; border-radius: 8px;">
                            <i class="fas fa-envelope me-1"></i>Contact
                            <span class="nav-indicator" style="position: absolute; bottom: 0; left: 50%; width: 0; height: 2px; background: #FFD700; transition: all 0.3s ease; transform: translateX(-50%);"></span>
                        </a>
                    </li>
                </ul>
                <div class="d-flex ms-3">
                    <a href="https://wa.me/+8801780567803" class="btn btn-success btn-sm me-2" target="_blank" style="border-radius: 20px; font-weight: 500;">
                        <i class="fas fa-comment-dots me-1"></i>WhatsApp
                    </a>
                    <button id="navbarChatBtn" class="btn btn-outline-light btn-sm" style="border-radius: 20px; font-weight: 500;">
                        <i class="fas fa-comments me-1"></i>Live Chat
                    </button>
                </div>
            </div>
        </div>
    </nav>

    <!-- Spacer for fixed navbar -->
    <div style="height: 80px;"></div>

    <!-- Hero Section -->
    <section class="hero bg-primary text-white py-5">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <h1 class="display-4 fw-bold">Advanced Eyecare Management Software</h1>
                    <p class="lead">Comprehensive software solutions for eye hospitals and clinics. Streamline patient care, enhance diagnostics, and improve operational efficiency.</p>
                    <a href="products.php" class="btn btn-light btn-lg me-3">Explore Products</a>
                    <a href="contact.php" class="btn btn-outline-light btn-lg">Get Demo</a>
                </div>
                <div class="col-lg-6">
                    <img src="https://images.unsplash.com/photo-1576091160399-112ba8d25d1f?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1000&q=80" alt="Eyecare Management Software" class="img-fluid rounded shadow">
                </div>
            </div>
        </div>
    </section>

    <!-- Key Features Section -->
    <section class="py-5">
        <div class="container">
            <div class="row">
                <div class="col">
                    <div class="card border-0 shadow">
                        <div class="card-body p-5">
                            <div class="row text-center mb-5">
                                <div class="col">
                                    <h2 class="display-5">Complete Eyecare Management Solution</h2>
                                    <p class="lead">End-to-end software for eye hospitals and clinics</p>
                                </div>
                            </div>
                            <div class="row g-4">
                                <div class="col-md-4">
                                    <div class="card h-100 border-0 shadow-sm bg-light">
                                        <div class="card-body text-center">
                                            <i class="fas fa-user-plus fa-3x text-primary mb-3"></i>
                                            <h5 class="card-title">Patient Registration</h5>
                                            <p class="card-text">Streamlined patient registration with comprehensive medical history and insurance details.</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="card h-100 border-0 shadow-sm bg-light">
                                        <div class="card-body text-center">
                                            <i class="fas fa-stethoscope fa-3x text-success mb-3"></i>
                                            <h5 class="card-title">Clinical Management</h5>
                                            <p class="card-text">Complete clinical workflow management from consultation to treatment planning.</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="card h-100 border-0 shadow-sm bg-light">
                                        <div class="card-body text-center">
                                            <i class="fas fa-chart-line fa-3x text-info mb-3"></i>
                                            <h5 class="card-title">Analytics & Reports</h5>
                                            <p class="card-text">Advanced reporting and analytics for better decision making and patient outcomes.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="bg-light py-5">
        <div class="container">
            <div class="row">
                <div class="col">
                    <div class="card border-0 shadow">
                        <div class="card-body p-5">
                            <div class="row align-items-center">
                                <div class="col-lg-6">
                                    <h2 class="display-5 mb-4">Why Choose Linkwire?</h2>
                                    <ul class="list-unstyled">
                                        <li class="mb-3">
                                            <i class="fas fa-check text-success me-2"></i>
                                            24/7 Customer Support
                                        </li>
                                        <li class="mb-3">
                                            <i class="fas fa-check text-success me-2"></i>
                                            Secure & Encrypted Communication
                                        </li>
                                        <li class="mb-3">
                                            <i class="fas fa-check text-success me-2"></i>
                                            Multi-platform Integration
                                        </li>
                                        <li class="mb-3">
                                            <i class="fas fa-check text-success me-2"></i>
                                            Scalable Solutions
                                        </li>
                                    </ul>
                                </div>
                                <div class="col-lg-6">
                                    <img src="https://images.unsplash.com/photo-1559757148-5c350d0d3c56?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1000&q=80" alt="Medical Technology" class="img-fluid rounded shadow">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-5">
        <div class="container">
            <div class="row">
                <div class="col">
                    <div class="card border-0 shadow bg-primary text-white">
                        <div class="card-body p-5 text-center">
                            <h2 class="display-5 mb-4">Ready to Get Started?</h2>
                            <p class="lead mb-4">Join thousands of businesses already using Linkwire</p>
                            <a href="contact.php" class="btn btn-light btn-lg me-3">Contact Us</a>
                            <a href="https://wa.me/+8801780567803" class="btn btn-success btn-lg" target="_blank">
                                <i class="fas fa-comment-dots me-2"></i>Chat on WhatsApp
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-secondary text-white py-5">
        <div class="container">
            <div class="row">
                <div class="col-lg-4">
                    <h5>Linkwire</h5>
                    <p>Advanced Eyecare Management Software solutions for modern healthcare facilities.</p>
                </div>
                <div class="col-lg-4">
                    <h5>Quick Links</h5>
                    <ul class="list-unstyled">
                        <li><a href="about.php" class="text-white">About Us</a></li>
                        <li><a href="services.php" class="text-white">Services</a></li>
                        <li><a href="products.php" class="text-white">Products</a></li>
                        <li><a href="contact.php" class="text-white">Contact</a></li>
                    </ul>
                </div>
                <div class="col-lg-4">
                    <h5>Contact Info</h5>
                    <p><i class="fas fa-map-marker-alt me-2"></i>123 Business St, City, State</p>
                    <p><i class="fas fa-phone me-2"></i>+1 (555) 123-4567</p>
                    <p><i class="fas fa-envelope me-2"></i>info@linkwire.com</p>
                </div>
            </div>
            <hr class="my-4">
            <div class="row">
                <div class="col-md-6">
                    <p>&copy; 2025 Linkwire. All rights reserved.</p>
                </div>
                <div class="col-md-6 text-md-end">
                    <a href="#" class="text-white me-3"><i class="fab fa-facebook"></i></a>
                    <a href="#" class="text-white me-3"><i class="fab fa-twitter"></i></a>
                    <a href="#" class="text-white me-3"><i class="fab fa-linkedin"></i></a>
                    <a href="#" class="text-white"><i class="fab fa-instagram"></i></a>
                </div>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
