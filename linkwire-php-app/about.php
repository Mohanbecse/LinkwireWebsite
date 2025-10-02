<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us - Linkwire</title>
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

    <section class="py-5">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 mx-auto text-center">
                    <h1 class="display-4 mb-4">About Linkwire</h1>
                    <p class="lead mb-5">We are dedicated to connecting businesses worldwide through innovative communication solutions.</p>
                </div>
            </div>
            <div class="row align-items-center mb-5">
                <div class="col-lg-6">
                    <h2 class="mb-4">Our Mission</h2>
                    <p>To empower businesses with seamless, secure, and efficient communication tools that bridge gaps and foster growth in the global marketplace.</p>
                    <h2 class="mb-4 mt-5">Our Vision</h2>
                    <p>To be the leading provider of integrated communication solutions, enabling businesses to connect with their customers anytime, anywhere.</p>
                </div>
                <div class="col-lg-6">
                    <img src="https://via.placeholder.com/600x400/007bff/ffffff?text=About+Us" alt="About Linkwire" class="img-fluid rounded">
                </div>
            </div>
            <div class="row text-center">
                <div class="col">
                    <h2 class="mb-4">Why Choose Us?</h2>
                </div>
            </div>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="text-center">
                        <i class="fas fa-shield-alt fa-3x text-primary mb-3"></i>
                        <h5>Security First</h5>
                        <p>End-to-end encryption ensures your communications are always secure.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="text-center">
                        <i class="fas fa-clock fa-3x text-success mb-3"></i>
                        <h5>24/7 Support</h5>
                        <p>Round-the-clock technical support to keep your business running smoothly.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="text-center">
                        <i class="fas fa-rocket fa-3x text-info mb-3"></i>
                        <h5>Innovation</h5>
                        <p>Constantly evolving with the latest technology to meet your needs.</p>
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
