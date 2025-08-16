<?php
require 'config.php';
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us - DriveEasy</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary-color: #3498db;
            --primary-dark: #2980b9;
            --secondary-color: #2c3e50;
            --light-color: #f8f9fa;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        .about-hero {
            background: linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.7)), 
                        url('https://images.unsplash.com/photo-1492144534655-ae79c964c9d7?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1583&q=80');
            background-size: cover;
            background-position: center;
            color: white;
            padding: 5rem 0;
            text-align: center;
        }
        
        .mission-icon {
            font-size: 2.5rem;
            color: var(--primary-color);
            margin-bottom: 1rem;
        }
        
        .team-member {
            transition: transform 0.3s ease;
            margin-bottom: 20px;
        }
        
        .team-member:hover {
            transform: translateY(-5px);
        }
        
        .team-img {
            width: 150px;
            height: 150px;
            object-fit: cover;
            border: 5px solid white;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        
        .timeline {
            position: relative;
            padding-left: 50px;
        }
        
        .timeline::before {
            content: '';
            position: absolute;
            left: 20px;
            top: 0;
            bottom: 0;
            width: 2px;
            background: var(--primary-color);
        }
        
        .timeline-item {
            position: relative;
            margin-bottom: 30px;
        }
        
        .timeline-item::before {
            content: '';
            position: absolute;
            left: -38px;
            top: 5px;
            width: 20px;
            height: 20px;
            border-radius: 50%;
            background: white;
            border: 3px solid var(--primary-color);
        }
    </style>
</head>
<body>
    <!-- Navigation (same as index.php) -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white sticky-top">
        <div class="container">
            <a class="navbar-brand fw-bold fs-3 text-primary" href="index.php">
                <i class="fas fa-car me-2"></i>DriveEasy
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="vehicles.php">Vehicles</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="about.php">About</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="contact.php">Contact</a>
                    </li>
                </ul>
                <div class="d-flex">
                    <?php if(isset($_SESSION['user_id'])): ?>
                        <!-- User is logged in - show profile dropdown -->
                        <div class="dropdown">
                            <a href="#" class="d-flex align-items-center text-decoration-none dropdown-toggle" id="dropdownUser" data-bs-toggle="dropdown" aria-expanded="false">
                                <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                    <?= strtoupper(substr($_SESSION['username'], 0, 1)) ?>
                                </div>
                                <span class="ms-2 d-none d-sm-inline"><?= htmlspecialchars($_SESSION['username']) ?></span>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="dropdownUser">
                                <li><a class="dropdown-item" href="profile.php">Profile</a></li>
                                <li><a class="dropdown-item" href="bookings.php">My Bookings</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item" href="logout.php">Sign out</a></li>
                            </ul>
                        </div>
                    <?php else: ?>
                        <!-- User is not logged in - show login/signup buttons -->
                        <a href="login.php" class="btn btn-outline-primary me-2">Login</a>
                        <a href="signup.php" class="btn btn-primary">Sign Up</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="about-hero">
        <div class="container">
            <h1 class="display-4 fw-bold mb-4">About DriveEasy</h1>
            <p class="lead">Your trusted partner for hassle-free vehicle rentals</p>
        </div>
    </section>

    <!-- Our Story -->
    <section class="py-5">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 mb-4 mb-lg-0">
                    <h2 class="mb-4">Our Story</h2>
                    <p>Founded in 2010, DriveEasy began with a simple mission: to make vehicle rentals easy, affordable, and stress-free. What started as a small local business with just three cars has grown into one of the most trusted rental services in the region.</p>
                    <p>Our journey has been fueled by our commitment to customer satisfaction and our passion for providing high-quality vehicles. Every day, we work hard to maintain the trust our customers have placed in us.</p>
                    <a href="vehicles.php" class="btn btn-primary mt-3">Explore Our Fleet</a>
                </div>
                <div class="col-lg-6">
                    <img src="images/vehicles/bmw5.jpg" alt="Our Story" class="img-fluid rounded shadow">
                </div>
            </div>
        </div>
    </section>

    <!-- Our Mission -->
    <section class="py-5 bg-light">
        <div class="container">
            <h2 class="text-center mb-5">Our Mission & Values</h2>
            <div class="row text-center">
                <div class="col-md-4 mb-4">
                    <div class="mission-icon">
                        <i class="fas fa-hand-holding-heart"></i>
                    </div>
                    <h4>Customer First</h4>
                    <p>We prioritize your needs and work tirelessly to exceed your expectations with every rental experience.</p>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="mission-icon">
                        <i class="fas fa-car-side"></i>
                    </div>
                    <h4>Quality Fleet</h4>
                    <p>Our vehicles undergo rigorous maintenance to ensure your safety and comfort on the road.</p>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="mission-icon">
                        <i class="fas fa-percentage"></i>
                    </div>
                    <h4>Fair Pricing</h4>
                    <p>Transparent pricing with no hidden fees, offering the best value for your money.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Our Team -->
    <section class="py-5">
        <div class="container">
            <h2 class="text-center mb-5">Meet Our Team</h2>
            <div class="row justify-content-center">
                <div class="col-md-4 col-lg-3 text-center mb-4">
                    <div class="team-member">
                        <img src="https://randomuser.me/api/portraits/men/32.jpg" alt="Team Member" class="rounded-circle team-img mb-3">
                        <h4>John Smith</h4>
                        <p class="text-primary">Founder & CEO</p>
                        <div class="social-icons">
                            <a href="#" class="text-muted me-2"><i class="fab fa-linkedin-in"></i></a>
                            <a href="#" class="text-muted"><i class="fab fa-twitter"></i></a>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 col-lg-3 text-center mb-4">
                    <div class="team-member">
                        <img src="https://randomuser.me/api/portraits/women/44.jpg" alt="Team Member" class="rounded-circle team-img mb-3">
                        <h4>Sarah Johnson</h4>
                        <p class="text-primary">Operations Manager</p>
                        <div class="social-icons">
                            <a href="#" class="text-muted me-2"><i class="fab fa-linkedin-in"></i></a>
                            <a href="#" class="text-muted"><i class="fab fa-twitter"></i></a>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 col-lg-3 text-center mb-4">
                    <div class="team-member">
                        <img src="https://randomuser.me/api/portraits/men/75.jpg" alt="Team Member" class="rounded-circle team-img mb-3">
                        <h4>Michael Chen</h4>
                        <p class="text-primary">Customer Service</p>
                        <div class="social-icons">
                            <a href="#" class="text-muted me-2"><i class="fab fa-linkedin-in"></i></a>
                            <a href="#" class="text-muted"><i class="fab fa-twitter"></i></a>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 col-lg-3 text-center mb-4">
                    <div class="team-member">
                        <img src="https://randomuser.me/api/portraits/women/68.jpg" alt="Team Member" class="rounded-circle team-img mb-3">
                        <h4>Emily Rodriguez</h4>
                        <p class="text-primary">Fleet Manager</p>
                        <div class="social-icons">
                            <a href="#" class="text-muted me-2"><i class="fab fa-linkedin-in"></i></a>
                            <a href="#" class="text-muted"><i class="fab fa-twitter"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Our Journey -->
    <section class="py-5 bg-light">
        <div class="container">
            <h2 class="text-center mb-5">Our Journey</h2>
            <div class="timeline">
                <div class="timeline-item">
                    <h4>2010</h4>
                    <p>Founded with just 3 vehicles in a single location, serving local customers.</p>
                </div>
                <div class="timeline-item">
                    <h4>2013</h4>
                    <p>Expanded to 3 locations across the city with a fleet of 25 vehicles.</p>
                </div>
                <div class="timeline-item">
                    <h4>2016</h4>
                    <p>Launched our online booking platform, making reservations easier than ever.</p>
                </div>
                <div class="timeline-item">
                    <h4>2020</h4>
                    <p>Reached 10,000 satisfied customers and expanded our fleet to 100+ vehicles.</p>
                </div>
                <div class="timeline-item">
                    <h4>2023</h4>
                    <p>Opened our 10th location and introduced electric vehicles to our fleet.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Call to Action -->
    <section class="py-5 bg-primary text-white">
        <div class="container text-center">
            <h2 class="mb-4">Ready to Experience DriveEasy?</h2>
            <p class="lead mb-5">Join thousands of satisfied customers who trust us for their vehicle rental needs.</p>
            <a href="vehicles.php" class="btn btn-light btn-lg px-4 me-2">Browse Vehicles</a>
            <a href="contact.php" class="btn btn-outline-light btn-lg px-4">Contact Us</a>
        </div>
    </section>

    <!-- Footer (same as index.php) -->
    <footer class="bg-dark text-white py-5">
        <div class="container">
            <div class="row">
                <div class="col-md-4 mb-4">
                    <h5><i class="fas fa-car me-2"></i>DriveEasy</h5>
                    <p>Your trusted partner for vehicle rentals with the best prices and service in town.</p>
                    <div class="social-icons">
                        <a href="#" class="text-white me-2"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" class="text-white me-2"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="text-white me-2"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="text-white"><i class="fab fa-linkedin-in"></i></a>
                    </div>
                </div>
                <div class="col-md-2 mb-4">
                    <h5>Quick Links</h5>
                    <ul class="list-unstyled">
                        <li><a href="index.php" class="text-white">Home</a></li>
                        <li><a href="vehicles.php" class="text-white">Vehicles</a></li>
                        <li><a href="about.php" class="text-white">About Us</a></li>
                        <li><a href="contact.php" class="text-white">Contact</a></li>
                    </ul>
                </div>
                <div class="col-md-2 mb-4">
                    <h5>Services</h5>
                    <ul class="list-unstyled">
                        <li><a href="#" class="text-white">Car Rentals</a></li>
                        <li><a href="#" class="text-white">SUV Rentals</a></li>
                        <li><a href="#" class="text-white">Van Rentals</a></li>
                        <li><a href="#" class="text-white">Long Term Rentals</a></li>
                    </ul>
                </div>
                <div class="col-md-4 mb-4">
                    <h5>Contact Us</h5>
                    <address>
                        <i class="fas fa-map-marker-alt me-2"></i> 123 Drive Street, City<br>
                        <i class="fas fa-phone me-2"></i> (123) 456-7890<br>
                        <i class="fas fa-envelope me-2"></i> info@driveeasy.com
                    </address>
                </div>
            </div>
            <hr class="my-4 bg-light">
            <div class="text-center">
                <p class="mb-0">&copy; <?php echo date('Y'); ?> DriveEasy. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>