<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Our Services - Linkwire</title>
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
            <div class="row text-center mb-5">
                <div class="col">
                    <h1 class="display-4">Our Services</h1>
                    <p class="lead">Comprehensive communication solutions tailored for your business needs</p>
                </div>
            </div>

            <!-- Live Chat Service -->
            <div class="row align-items-center mb-5">
                <div class="col-lg-6">
                    <h2 class="mb-4">Live Chat Support</h2>
                    <p class="mb-4">Provide instant customer support with our integrated live chat system. Engage with your customers in real-time, resolve issues quickly, and improve customer satisfaction.</p>
                    <ul class="list-unstyled">
                        <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Real-time messaging</li>
                        <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Multi-agent support</li>
                        <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Chat history and analytics</li>
                        <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Customizable chat widgets</li>
                    </ul>
                </div>
                <div class="col-lg-6">
                    <img src="https://via.placeholder.com/600x400/17a2b8/ffffff?text=Live+Chat" alt="Live Chat" class="img-fluid rounded">
                </div>
            </div>

            <!-- WhatsApp Integration -->
            <div class="row align-items-center mb-5">
                <div class="col-lg-6 order-lg-2">
                    <h2 class="mb-4">WhatsApp Business Integration</h2>
                    <p class="mb-4">Connect with your customers on the world's most popular messaging platform. Send automated messages, receive inquiries, and provide support through WhatsApp.</p>
                    <ul class="list-unstyled">
                        <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Automated responses</li>
                        <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Business profile setup</li>
                        <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Message templates</li>
                        <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Analytics and reporting</li>
                    </ul>
                </div>
                <div class="col-lg-6 order-lg-1">
                    <img src="https://via.placeholder.com/600x400/28a745/ffffff?text=WhatsApp" alt="WhatsApp Integration" class="img-fluid rounded">
                </div>
            </div>

            <!-- Global Connectivity -->
            <div class="row align-items-center mb-5">
                <div class="col-lg-6">
                    <h2 class="mb-4">Global Connectivity Solutions</h2>
                    <p class="mb-4">Reach customers worldwide with our robust global infrastructure. Ensure reliable communication across different regions and time zones.</p>
                    <ul class="list-unstyled">
                        <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Multi-language support</li>
                        <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Global data centers</li>
                        <li class="mb-2"><i class="fas fa-check text-success me-2"></i>24/7 monitoring</li>
                        <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Scalable infrastructure</li>
                    </ul>
                </div>
                <div class="col-lg-6">
                    <img src="https://via.placeholder.com/600x400/6f42c1/ffffff?text=Global" alt="Global Connectivity" class="img-fluid rounded">
                </div>
            </div>

            <!-- CTA Section -->
            <div class="row text-center">
                <div class="col">
                    <div class="bg-light p-5 rounded">
                        <h2 class="mb-4">Ready to Transform Your Communication?</h2>
                        <p class="lead mb-4">Get started with our comprehensive communication solutions today.</p>
                        <a href="contact.php" class="btn btn-primary btn-lg me-3">Get Started</a>
                        <a href="https://wa.me/+8801780567803" class="btn btn-success btn-lg" target="_blank">
                            <i class="fas fa-comment-dots me-2"></i>Contact via WhatsApp
                        </a>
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
