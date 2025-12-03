<?php
require_once 'config/database.php';

$conn = getConnection();

// Get all menu items grouped by category
$categories_query = "SELECT DISTINCT category FROM menu_items ORDER BY category";
$categories_result = $conn->query($categories_query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Restaurant Menu - Carlitos Hotel</title>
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
                        <a class="nav-link fw-semibold" href="rooms.php">Rooms</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link fw-semibold" href="booking.php">Booking</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link fw-semibold active" href="restaurant.php">Restaurant</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="bg-primary text-white py-5" style="background: linear-gradient(135deg, #0d6efd 0%, #0842a0 100%);">
        <div class="container text-center py-4">
            <h2 class="display-3 fw-bold mb-3">Restaurant Menu</h2>
            <p class="fs-4">Fine Dining Experience with Exquisite Cuisine</p>
        </div>
    </section>

    <!-- About Restaurant -->
    <section class="py-5 bg-white">
        <div class="container text-center">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <h3 class="display-6 fw-bold text-dark mb-4">Welcome to Our Restaurant</h3>
                    <p class="text-muted fs-5">
                        Experience culinary excellence at Carlitos Hotel Restaurant. Our expert chefs prepare each dish 
                        with the finest ingredients, creating a memorable dining experience for our guests. From breakfast 
                        to dinner, we offer a diverse menu that caters to all tastes.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Menu Section -->
    <section class="py-5">
        <div class="container">
            <?php while ($category = $categories_result->fetch_assoc()): ?>
                <?php
                $cat_name = $category['category'];
                $items_query = "SELECT * FROM menu_items WHERE category = '$cat_name' ORDER BY name";
                $items_result = $conn->query($items_query);
                ?>
                
                <div class="mb-5">
                    <div class="text-center mb-4">
                        <h2 class="display-5 fw-bold text-dark mb-3"><?php echo htmlspecialchars($cat_name); ?></h2>
                        <hr class="border border-primary border-2 opacity-75 mx-auto" style="width: 80px;">
                    </div>
                    
                    <div class="row g-4">
                        <?php while ($item = $items_result->fetch_assoc()): ?>
                            <div class="col-md-6 col-lg-4">
                                <div class="card h-100 shadow-sm">
                                    <div class="position-relative">
                                        <img src="<?php echo $item['image']; ?>" 
                                             alt="<?php echo htmlspecialchars($item['name']); ?>" 
                                             class="card-img-top" style="height: 200px; object-fit: cover; background-color: #e9ecef;"
                                             onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                                        <div class="d-none align-items-center justify-content-center text-muted" style="height: 200px; background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);">
                                            <div class="text-center">
                                                <i class="bi bi-egg-fried fs-1 mb-3 text-warning opacity-75"></i>
                                                <p class="mb-0 fw-semibold"><?php echo htmlspecialchars($item['name']); ?></p>
                                                <p class="small text-muted">Image not available</p>
                                            </div>
                                        </div>
                                        <?php if (!$item['available']): ?>
                                            <div class="position-absolute top-0 end-0 m-3">
                                                <span class="badge bg-danger rounded-pill">
                                                    Not Available
                                                </span>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                    
                                    <div class="card-body">
                                        <div class="d-flex justify-content-between align-items-start mb-3">
                                            <h3 class="card-title h5 fw-bold"><?php echo htmlspecialchars($item['name']); ?></h3>
                                            <p class="fs-4 fw-bold text-primary mb-0">₱<?php echo number_format($item['price'], 2); ?></p>
                                        </div>
                                        
                                        <p class="card-text text-muted"><?php echo htmlspecialchars($item['description']); ?></p>
                                        
                                        <?php if ($item['available']): ?>
                                            <div class="mt-3">
                                                <span class="badge bg-success-subtle text-success-emphasis rounded-pill">
                                                    Available Now
                                                </span>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        <?php endwhile; ?>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    </section>

    <!-- Restaurant Hours -->
    <section class="bg-light py-5">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="display-5 fw-bold text-dark mb-3">Restaurant Hours</h2>
                <hr class="border border-primary border-2 opacity-75 mx-auto" style="width: 80px;">
            </div>
            
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="card text-center shadow-sm h-100">
                        <div class="card-body">
                            <div class="text-primary mb-3">
                                <i class="bi bi-clock fs-1"></i>
                            </div>
                            <h3 class="card-title h5 fw-bold mb-3">Breakfast</h3>
                            <p class="card-text text-muted mb-2">6:00 AM - 11:00 AM</p>
                            <p class="text-muted small">Daily</p>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="card text-center shadow-sm h-100">
                        <div class="card-body">
                            <div class="text-primary mb-3">
                                <i class="bi bi-clock fs-1"></i>
                            </div>
                            <h3 class="card-title h5 fw-bold mb-3">Lunch</h3>
                            <p class="card-text text-muted mb-2">12:00 PM - 3:00 PM</p>
                            <p class="text-muted small">Daily</p>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="card text-center shadow-sm h-100">
                        <div class="card-body">
                            <div class="text-primary mb-3">
                                <i class="bi bi-clock fs-1"></i>
                            </div>
                            <h3 class="card-title h5 fw-bold mb-3">Dinner</h3>
                            <p class="card-text text-muted mb-2">6:00 PM - 11:00 PM</p>
                            <p class="text-muted small">Daily</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Special Features -->
    <section class="py-5 bg-white">
        <div class="container">
            <div class="row g-4">
                <div class="col-md-3 text-center">
                    <div class="text-primary mb-3">
                        <i class="bi bi-clipboard-check fs-2"></i>
                    </div>
                    <h3 class="fw-semibold mb-2">Room Service</h3>
                    <p class="text-muted small">24/7 available</p>
                </div>
                
                <div class="col-md-3 text-center">
                    <div class="text-primary mb-3">
                        <i class="bi bi-calendar-check fs-2"></i>
                    </div>
                    <h3 class="fw-semibold mb-2">Reservations</h3>
                    <p class="text-muted small">Call ahead</p>
                </div>
                
                <div class="col-md-3 text-center">
                    <div class="text-primary mb-3">
                        <i class="bi bi-cart-check fs-2"></i>
                    </div>
                    <h3 class="fw-semibold mb-2">Catering</h3>
                    <p class="text-muted small">For events</p>
                </div>
                
                <div class="col-md-3 text-center">
                    <div class="text-primary mb-3">
                        <i class="bi bi-mortarboard fs-2"></i>
                    </div>
                    <h3 class="fw-semibold mb-2">Chef's Special</h3>
                    <p class="text-muted small">Daily specials</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Call to Action -->
    <section class="bg-primary text-white py-5">
        <div class="container text-center">
            <h2 class="display-6 fw-bold mb-3">Make a Reservation</h2>
            <p class="fs-5 mb-4">Book your table or order room service</p>
            <div class="d-flex justify-content-center gap-3 flex-wrap">
                <a href="tel:+15551234567" class="btn btn-warning btn-lg fw-bold px-4 rounded-pill">
                    Call to Reserve
                </a>
                <a href="booking.php" class="btn btn-light btn-lg fw-bold px-4 rounded-pill">
                    Book a Room
                </a>
            </div>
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
