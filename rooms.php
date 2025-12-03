<?php
require_once 'config/database.php';

$conn = getConnection();
$rooms_query = "SELECT * FROM rooms ORDER BY room_type, price";
$rooms_result = $conn->query($rooms_query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rooms - Carlitos Hotel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="bg-light">
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="index.php">
                <img src="hotel_logo.jpg" alt="Carlitos Hotel Logo" class="rounded-circle me-2" style="width: 48px; height: 48px; object-fit: cover;">
                <h1 class="h4 mb-0 fw-bold">Carlitos Hotel & Resto</h1>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link fw-semibold" href="index.php">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="rooms.php">Rooms</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="booking.php">Booking</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="restaurant.php">Restaurant</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="bg-primary text-white py-5" style="background: linear-gradient(135deg, #0d6efd 0%, #0842a0 100%);">
        <div class="container text-center py-4">
            <h2 class="display-3 fw-bold mb-3">Our Rooms</h2>
            <p class="fs-4">Comfort, Elegance, and Modern Amenities</p>
        </div>
    </section>

    <!-- Rooms Section -->
    <section class="py-5">
        <div class="container">
            <div class="row g-4">
                <?php while ($room = $rooms_result->fetch_assoc()): ?>
                <div class="col-md-6 col-lg-4">
                    <div class="card h-100 shadow border-0">
                        <div class="position-relative">
                            <img src="<?php echo $room['image']; ?>" 
                                 alt="<?php echo htmlspecialchars($room['room_type']); ?>" 
                                 class="card-img-top" style="height: 250px; object-fit: cover; background-color: #e9ecef;"
                                 onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                            <div class="d-none align-items-center justify-content-center text-muted" style="height: 250px; background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);">
                                <div class="text-center">
                                    <i class="bi bi-house-door fs-1 mb-3 text-primary opacity-50"></i>
                                    <p class="mb-0 fw-semibold"><?php echo htmlspecialchars($room['room_type']); ?></p>
                                    <p class="small text-muted">Image not available</p>
                                </div>
                            </div>
                            <div class="position-absolute top-0 end-0 m-3">
                                <span class="badge rounded-pill
                                    <?php 
                                    echo match($room['status']) {
                                        'available' => 'bg-success',
                                        'occupied' => 'bg-danger',
                                        'maintenance' => 'bg-warning text-dark',
                                        default => 'bg-secondary'
                                    };
                                    ?>">
                                    <?php echo ucfirst($room['status']); ?>
                                </span>
                            </div>
                        </div>
                        
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <div>
                                    <h3 class="card-title h4 fw-bold text-dark"><?php echo htmlspecialchars($room['room_type']); ?></h3>
                                    <p class="text-muted mb-0">Room #<?php echo htmlspecialchars($room['room_number']); ?></p>
                                </div>
                                <div class="text-end">
                                    <p class="h3 fw-bold text-primary mb-0">₱<?php echo number_format($room['price'], 2); ?></p>
                                    <p class="small text-muted">per night</p>
                                </div>
                            </div>
                            
                            <p class="text-muted mb-3"><?php echo htmlspecialchars($room['description']); ?></p>
                            
                            <div class="d-flex gap-3 mb-3 text-secondary">
                                <div class="d-flex align-items-center">
                                    <i class="bi bi-people-fill text-primary fs-5 me-2"></i>
                                    <span><?php echo $room['capacity']; ?> Guest<?php echo $room['capacity'] > 1 ? 's' : ''; ?></span>
                                </div>
                                
                                <div class="d-flex align-items-center">
                                    <i class="bi bi-wifi text-primary fs-5 me-2"></i>
                                    <span>Free WiFi</span>
                                </div>
                            </div>
                            
                            <div class="border-top pt-3">
                                <h4 class="fw-semibold mb-2">Amenities:</h4>
                                <ul class="row row-cols-2 g-2 small text-muted list-unstyled">
                                    <li class="col d-flex align-items-center">
                                        <i class="bi bi-check-circle-fill text-success me-1"></i>
                                        Air Conditioning
                                    </li>
                                    <li class="col d-flex align-items-center">
                                        <i class="bi bi-check-circle-fill text-success me-1"></i>
                                        Flat Screen TV
                                    </li>
                                    <li class="col d-flex align-items-center">
                                        <i class="bi bi-check-circle-fill text-success me-1"></i>
                                        Mini Bar
                                    </li>
                                    <li class="col d-flex align-items-center">
                                        <i class="bi bi-check-circle-fill text-success me-1"></i>
                                        Room Service
                                    </li>
                                    <li class="col d-flex align-items-center">
                                        <i class="bi bi-check-circle-fill text-success me-1"></i>
                                        Private Bath
                                    </li>
                                    <li class="col d-flex align-items-center">
                                        <i class="bi bi-check-circle-fill text-success me-1"></i>
                                        Daily Housekeeping
                                    </li>
                                </ul>
                            </div>
                            
                            <div class="mt-4">
                                <?php if ($room['status'] === 'available'): ?>
                                    <a href="booking.php" class="btn btn-primary w-100 fw-bold py-2">
                                        Book Now
                                    </a>
                                <?php else: ?>
                                    <button disabled class="btn btn-secondary w-100 fw-bold py-2">
                                        Not Available
                                    </button>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endwhile; ?>
            </div>
        </div>
    </section>

    <!-- Call to Action -->
    <section class="bg-primary text-white py-5">
        <div class="container text-center py-4">
            <h2 class="h2 fw-bold mb-3">Ready to Book Your Stay?</h2>
            <p class="fs-5 mb-4">Experience luxury and comfort at Carlitos Hotel</p>
            <a href="booking.php" class="btn btn-warning text-primary fw-bold py-3 px-5 rounded-pill">
                Make a Reservation
            </a>
        </div>
    </section>

    <footer class="bg-primary text-white py-4">
        <div class="container text-center">
            <p class="mb-0">&copy; 2025 Carlitos Hotel & Resto. All rights reserved.</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<?php
$conn->close();
?>
