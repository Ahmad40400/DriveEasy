<?php
require 'config.php';
session_start();

// Redirect to login if user is not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Check if vehicle ID is provided
if (!isset($_GET['id'])) {
    header("Location: vehicles.php");
    exit();
}

$vehicle_id = $_GET['id'];

// Get vehicle details
$stmt = $pdo->prepare("SELECT * FROM vehicles WHERE id = ?");
$stmt->execute([$vehicle_id]);
$vehicle = $stmt->fetch();

if (!$vehicle) {
    header("Location: vehicles.php");
    exit();
}

// Initialize variables
$error = '';
$success = '';
$pickup_date = '';
$return_date = '';
$total_amount = 0;

// Handle booking form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['book_vehicle'])) {
    $pickup_date = $_POST['pickup_date'];
    $return_date = $_POST['return_date'];
    
    // Validate dates
    if (empty($pickup_date) || empty($return_date)) {
        $error = 'Please select both pickup and return dates';
    } elseif (strtotime($pickup_date) < strtotime('today')) {
        $error = 'Pickup date cannot be in the past';
    } elseif (strtotime($return_date) <= strtotime($pickup_date)) {
        $error = 'Return date must be after pickup date';
    } else {
        // Calculate number of days
        $days = (strtotime($return_date) - strtotime($pickup_date)) / (60 * 60 * 24);
        
        // Calculate total amount
        if ($days >= 30) {
            $total_amount = $vehicle['monthly_rate'] * floor($days / 30);
            $remaining_days = $days % 30;
            if ($remaining_days >= 7) {
                $total_amount += $vehicle['weekly_rate'] * floor($remaining_days / 7);
                $remaining_days = $remaining_days % 7;
            }
            $total_amount += $vehicle['daily_rate'] * $remaining_days;
        } elseif ($days >= 7) {
            $total_amount = $vehicle['weekly_rate'] * floor($days / 7);
            $remaining_days = $days % 7;
            $total_amount += $vehicle['daily_rate'] * $remaining_days;
        } else {
            $total_amount = $vehicle['daily_rate'] * $days;
        }
        
        // Round to 2 decimal places
        $total_amount = round($total_amount, 2);
        
        try {
            // Start transaction
            $pdo->beginTransaction();
            
            // Create booking
            $stmt = $pdo->prepare("INSERT INTO bookings (user_id, vehicle_id, pickup_date, return_date, total_amount, status) 
                                  VALUES (?, ?, ?, ?, ?, 'pending')");
            $stmt->execute([
                $_SESSION['user_id'],
                $vehicle_id,
                $pickup_date,
                $return_date,
                $total_amount
            ]);
            
            // Get the booking ID
            $booking_id = $pdo->lastInsertId();
            
            // Create payment record
            $stmt = $pdo->prepare("INSERT INTO payments (booking_id, amount, payment_method, status) 
                                  VALUES (?, ?, 'cash', 'pending')");
            $stmt->execute([$booking_id, $total_amount]);
            
            // Commit transaction
            $pdo->commit();
            
            $success = 'Vehicle booked successfully! Your booking ID is #' . $booking_id;
        } catch (PDOException $e) {
            $pdo->rollBack();
            $error = 'Database error: ' . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($vehicle['make'] . ' ' . $vehicle['model']) ?> | DriveEasy</title>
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
        
        .vehicle-detail-card {
            border-radius: 10px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
            border: none;
        }
        
        .vehicle-image {
            height: 400px;
            object-fit: cover;
            width: 100%;
            border-radius: 10px 10px 0 0;
        }
        
        .booking-card {
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
            padding: 20px;
        }
        
        .feature-icon {
            color: var(--primary-color);
            margin-right: 10px;
        }
        
        .btn-primary {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
        }
        
        .btn-primary:hover {
            background-color: var(--primary-dark);
            border-color: var(--primary-dark);
        }
        
        .price-highlight {
            font-size: 2rem;
            color: var(--primary-color);
            font-weight: bold;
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
                        <a class="nav-link active" href="vehicles.php">Vehicles</a>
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
                            <li><a class="dropdown-item" href="bookings.php">My Bookings</a></li>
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
        <div class="row">
            <div class="col-lg-8">
                <div class="card vehicle-detail-card mb-4">
                    <img src="images/vehicles/<?= htmlspecialchars($vehicle['image_path']) ?>" class="vehicle-image" alt="<?= htmlspecialchars($vehicle['make'] . ' ' . $vehicle['model']) ?>">
                    <div class="card-body">
                        <h2 class="card-title"><?= htmlspecialchars($vehicle['make'] . ' ' . $vehicle['model']) ?></h2>
                        <h5 class="text-muted mb-4"><?= htmlspecialchars($vehicle['year']) ?></h5>
                        
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <p><i class="fas fa-tachometer-alt feature-icon"></i> <strong>Mileage:</strong> <?= number_format($vehicle['mileage']) ?> miles</p>
                                <p><i class="fas fa-cog feature-icon"></i> <strong>Transmission:</strong> <?= htmlspecialchars($vehicle['transmission']) ?></p>
                                <p><i class="fas fa-gas-pump feature-icon"></i> <strong>Fuel Type:</strong> <?= htmlspecialchars($vehicle['fuel_type']) ?></p>
                            </div>
                            <div class="col-md-6">
                                <p><i class="fas fa-users feature-icon"></i> <strong>Seats:</strong> <?= htmlspecialchars($vehicle['seats']) ?></p>
                                <p><i class="fas fa-door-open feature-icon"></i> <strong>Doors:</strong> <?= htmlspecialchars($vehicle['doors']) ?></p>
                                <p><i class="fas fa-snowflake feature-icon"></i> <strong>Air Conditioning:</strong> <?= $vehicle['air_conditioning'] ? 'Yes' : 'No' ?></p>
                            </div>
                        </div>
                        
                        <h4 class="mt-4">Description</h4>
                        <p class="card-text"><?= htmlspecialchars($vehicle['description']) ?></p>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-4">
                <div class="booking-card">
                    <h3 class="mb-4">Book This Vehicle</h3>
                    
                    <?php if ($error): ?>
                        <div class="alert alert-danger"><?= $error ?></div>
                    <?php endif; ?>
                    
                    <?php if ($success): ?>
                        <div class="alert alert-success"><?= $success ?></div>
                    <?php endif; ?>
                    
                    <form method="POST" action="vehicle_details.php?id=<?= $vehicle_id ?>">
                        <div class="mb-3">
                            <label for="pickup_date" class="form-label">Pickup Date</label>
                            <input type="date" class="form-control" id="pickup_date" name="pickup_date" value="<?= htmlspecialchars($pickup_date) ?>" required>
                        </div>
                        <div class="mb-3">
                            <label for="return_date" class="form-label">Return Date</label>
                            <input type="date" class="form-control" id="return_date" name="return_date" value="<?= htmlspecialchars($return_date) ?>" required>
                        </div>
                        
                       <div class="mb-4">
    <h5>Pricing</h5>
    <ul class="list-unstyled">
        <li><small>Daily Rate: $<?= number_format($vehicle['daily_rate'], 2) ?></small></li>
        <li><small>Weekly Rate: $<?= number_format($vehicle['weekly_rate'], 2) ?> (save <?= number_format(100 - ($vehicle['weekly_rate'] / ($vehicle['daily_rate'] * 7)) * 100, 0) ?>%)</small></li>
        <li><small>Monthly Rate: $<?= number_format($vehicle['monthly_rate'], 2) ?> (save <?= number_format(100 - ($vehicle['monthly_rate'] / ($vehicle['daily_rate'] * 30)) * 100, 0) ?>%)</small></li>
    </ul>
</div>
                            
                            <?php if ($total_amount > 0): ?>
                                <div class="text-center my-3">
                                    <h5>Estimated Total</h5>
                                    <div class="price-highlight">$<?= number_format($total_amount, 2) ?></div>
                                </div>
                            <?php endif; ?>
                        </div>
                        
                        <button type="submit" name="book_vehicle" class="btn btn-primary w-100 py-2">Book Now</button>
                    </form>
                </div>
            </div>
        </div>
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
        // Set minimum dates for date pickers
        document.addEventListener('DOMContentLoaded', function() {
            const today = new Date().toISOString().split('T')[0];
            document.getElementById('pickup_date').min = today;
            
            // Update return date min when pickup date changes
            document.getElementById('pickup_date').addEventListener('change', function() {
                document.getElementById('return_date').min = this.value;
            });
        });
    </script>
</body>
</html>