<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us - Linkwire</title>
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
                    <h1 class="display-4">Contact Us</h1>
                    <p class="lead">Get in touch with us for your eyecare management needs</p>
                </div>
            </div>

            <div class="row">
                <div class="col-lg-6">
                    <div class="card">
                        <div class="card-body p-4">
                            <h3 class="card-title mb-4">Send us a Message</h3>
                            <form>
                                <div class="mb-3">
                                    <label for="name" class="form-label">Name</label>
                                    <input type="text" class="form-control" id="name" required>
                                </div>
                                <div class="mb-3">
                                    <label for="email" class="form-label">Email</label>
                                    <input type="email" class="form-control" id="email" required>
                                </div>
                                <div class="mb-3">
                                    <label for="message" class="form-label">Message</label>
                                    <textarea class="form-control" id="message" rows="5" required></textarea>
                                </div>
                                <button type="submit" class="btn btn-primary">Send Message</button>
                            </form>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="card">
                        <div class="card-body p-4">
                            <h3 class="card-title mb-4">Contact Information</h3>
                            <p><i class="fas fa-map-marker-alt me-2 text-primary"></i>123 Business Street, City, State 12345</p>
                            <p><i class="fas fa-phone me-2 text-success"></i>+1 (555) 123-4567</p>
                            <p><i class="fas fa-envelope me-2 text-info"></i>info@linkwire.com</p>
                            <p><i class="fas fa-clock me-2 text-warning"></i>Monday - Friday: 9AM - 6PM</p>

                            <div class="mt-4">
                                <button id="liveChatBtn" class="btn btn-success me-3">
                                    <i class="fas fa-comments me-2"></i>Live Chat
                                </button>
                                <a href="https://wa.me/+8801780567803" class="btn btn-success" target="_blank">
                                    <i class="fas fa-comment-dots me-2"></i>WhatsApp
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Chat Widget -->
    <div id="chatWidget" class="chat-widget" style="display: none;">
        <div class="chat-header">
            <span>Live Chat Support</span>
            <button id="closeChat" class="btn-close btn-close-white"></button>
        </div>
        <div id="chatMessages" class="chat-messages">
            <div class="message bot-message">
                <div class="message-content">Hello! How can we help you today?</div>
            </div>
        </div>
        <div class="chat-input">
            <input type="text" id="chatInput" placeholder="Type your message..." class="form-control">
            <button id="sendMessage" class="btn btn-primary">Send</button>
        </div>
    </div>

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
