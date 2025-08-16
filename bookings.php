<?php
require 'config.php';
session_start();

// Redirect to login if user is not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Handle cancel booking request
if (isset($_POST['cancel_booking']) && isset($_POST['booking_id'])) {
    $booking_id = $_POST['booking_id'];
    
    // Check if the booking belongs to the user
    $stmt = $pdo->prepare("SELECT * FROM bookings WHERE id = ? AND user_id = ?");
    $stmt->execute([$booking_id, $_SESSION['user_id']]);
    $booking = $stmt->fetch();
    
    if ($booking) {
        // Only allow cancellation if booking is pending or confirmed
        if ($booking['status'] == 'pending' || $booking['status'] == 'confirmed') {
            // Update booking status to cancelled
            $update_stmt = $pdo->prepare("UPDATE bookings SET status = 'cancelled' WHERE id = ?");
            $update_stmt->execute([$booking_id]);
            
            // You might want to add additional logic here, like sending a notification
            $_SESSION['success_message'] = "Booking #$booking_id has been cancelled successfully.";
        } else {
            $_SESSION['error_message'] = "Booking #$booking_id cannot be cancelled as it's already " . $booking['status'] . ".";
        }
    } else {
        $_SESSION['error_message'] = "Invalid booking or you don't have permission to cancel this booking.";
    }
    
    // Redirect to prevent form resubmission
    header("Location: bookings.php");
    exit();
}

// Get user's bookings
$stmt = $pdo->prepare("SELECT b.*, v.make, v.model, v.image_path 
                      FROM bookings b
                      JOIN vehicles v ON b.vehicle_id = v.id
                      WHERE b.user_id = ?
                      ORDER BY b.pickup_date DESC");
$stmt->execute([$_SESSION['user_id']]);
$bookings = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Bookings | DriveEasy</title>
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
            background-color: #f5f5f5;
        }
        
        .booking-card {
            border-radius: 10px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
            margin-bottom: 20px;
            overflow: hidden;
            transition: transform 0.3s ease;
        }
        
        .booking-card:hover {
            transform: translateY(-5px);
        }
        
        .booking-header {
            background: linear-gradient(135deg, var(--primary-color), var(--primary-dark));
            color: white;
            padding: 15px;
        }
        
        .booking-image {
            height: 150px;
            object-fit: cover;
            width: 100%;
        }
        
        .status-badge {
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: bold;
        }
        
        .status-pending {
            background-color: #fff3cd;
            color: #856404;
        }
        
        .status-confirmed {
            background-color: #d4edda;
            color: #155724;
        }
        
        .status-cancelled {
            background-color: #f8d7da;
            color: #721c24;
        }
        
        .status-completed {
            background-color: #e2e3e5;
            color: #383d41;
        }
        
        .cancel-btn {
            background-color: #dc3545;
            color: white;
            border: none;
            padding: 5px 15px;
            border-radius: 5px;
            transition: background-color 0.3s;
        }
        
        .cancel-btn:hover {
            background-color: #c82333;
        }
        
        .cancel-btn:disabled {
            background-color: #6c757d;
            cursor: not-allowed;
        }
        
        .alert {
            border-radius: 8px;
        }
    </style>
</head>
<body>
    <!-- Navigation -->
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
                        <a class="nav-link" href="about.php">About</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="contact.php">Contact</a>
                    </li>
                </ul>
                <div class="d-flex">
                    <div class="dropdown">
                        <a href="#" class="d-flex align-items-center text-decoration-none dropdown-toggle" id="dropdownUser" data-bs-toggle="dropdown" aria-expanded="false">
                            <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                <?= strtoupper(substr($_SESSION['username'], 0, 1)) ?>
                            </div>
                            <span class="ms-2 d-none d-sm-inline"><?= htmlspecialchars($_SESSION['username']) ?></span>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="dropdownUser">
                            <li><a class="dropdown-item" href="profile.php">Profile</a></li>
                            <li><a class="dropdown-item active" href="bookings.php">My Bookings</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="logout.php">Sign out</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="container py-5">
        <h1 class="mb-4">My Bookings</h1>
        
        <!-- Display success/error messages -->
        <?php if (isset($_SESSION['success_message'])): ?>
            <div class="alert alert-success alert-dismissible fade show mb-4">
                <?= $_SESSION['success_message'] ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            <?php unset($_SESSION['success_message']); ?>
        <?php endif; ?>
        
        <?php if (isset($_SESSION['error_message'])): ?>
            <div class="alert alert-danger alert-dismissible fade show mb-4">
                <?= $_SESSION['error_message'] ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            <?php unset($_SESSION['error_message']); ?>
        <?php endif; ?>
        
        <?php if (count($bookings) > 0): ?>
            <div class="row">
                <?php foreach ($bookings as $booking): ?>
                <div class="col-md-6">
                    <div class="booking-card">
                        <div class="booking-header d-flex justify-content-between align-items-center">
                            <h5 class="mb-0">Booking #<?= $booking['id'] ?></h5>
                            <span class="status-badge status-<?= $booking['status'] ?>">
                                <?= ucfirst($booking['status']) ?>
                            </span>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-4">
                                    <img src="images/vehicles/<?= htmlspecialchars($booking['image_path']) ?>" class="booking-image" alt="<?= htmlspecialchars($booking['make'] . ' ' . $booking['model']) ?>">
                                </div>
                                <div class="col-md-8">
                                    <h5><?= htmlspecialchars($booking['make'] . ' ' . $booking['model']) ?></h5>
                                    <p class="text-muted"><?= htmlspecialchars(date('F j, Y', strtotime($booking['pickup_date']))) ?> to <?= htmlspecialchars(date('F j, Y', strtotime($booking['return_date']))) ?></p>
                                    <p><strong>Total Amount:</strong> $<?= number_format($booking['total_amount'], 2) ?></p>
                                    <p><strong>Booking Date:</strong> <?= htmlspecialchars(date('F j, Y H:i', strtotime($booking['booking_date']))) ?></p>
                                    
                                    <!-- Cancel Booking Button -->
                                    <form method="post" class="mt-3">
                                        <input type="hidden" name="booking_id" value="<?= $booking['id'] ?>">
                                        <button type="submit" name="cancel_booking" class="cancel-btn" 
                                            <?= ($booking['status'] == 'cancelled' || $booking['status'] == 'completed') ? 'disabled' : '' ?>>
                                            <i class="fas fa-times-circle me-1"></i> Cancel Booking
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="text-center py-5">
                <h4>You don't have any bookings yet.</h4>
                <p class="text-muted">Browse our vehicles and make your first booking!</p>
                <a href="vehicles.php" class="btn btn-primary mt-3">Browse Vehicles</a>
            </div>
        <?php endif; ?>
    </div>

    <!-- Footer -->
    <footer class="bg-dark text-white py-4 mt-5">
        <div class="container">
            <div class="text-center">
                <p class="mb-0">&copy; <?php echo date('Y'); ?> DriveEasy. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Confirm before cancelling booking
        document.querySelectorAll('form[method="post"]').forEach(form => {
            form.addEventListener('submit', function(e) {
                if (this.querySelector('button[name="cancel_booking"]')) {
                    if (!confirm('Are you sure you want to cancel this booking?')) {
                        e.preventDefault();
                    }
                }
            });
        });
    </script>
</body>
</html>