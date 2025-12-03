<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Carlitos Hotel - Welcome</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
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
                        <a class="nav-link active fw-semibold" href="index.php">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="rooms.php">Rooms</a>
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
            <h2 class="display-3 fw-bold mb-3">Welcome to Carlitos Hotel & Resto</h2>
            <p class="fs-4 mb-4">Experience Luxury, Comfort & Excellence</p>
            <a href="booking.php" class="btn btn-warning btn-lg rounded-pill px-5 fw-bold text-primary">Book Now</a>
        </div>
    </section>

    <!-- About Section -->
    <section class="py-5">
        <div class="container py-4">
            <div class="text-center mb-5">
                <h2 class="display-5 fw-bold mb-3">About Carlitos Hotel & Resto</h2>
                <hr class="border border-primary border-2 opacity-50 w-25 mx-auto">
            </div>
            
            <div class="row align-items-center g-4">
                <div class="col-lg-6">
                    <img src="hotel.jpg" alt="Hotel Exterior" class="img-fluid rounded shadow-lg" onerror="this.src='https://via.placeholder.com/600x400?text=Carlitos+Hotel'">
                </div>
                <div class="col-lg-6">
                    <h3 class="h2 fw-semibold mb-3">Your Home Away From Home</h3>
                    <p class="text-muted mb-3">
                        Carlitos Hotel has been providing exceptional hospitality since 1995. Located in the heart of the city, 
                        we offer luxury accommodations, world-class dining, and unparalleled service to make your stay unforgettable.
                    </p>
                    <p class="text-muted mb-3">
                        Our hotel features beautifully appointed rooms, state-of-the-art facilities, and a dedicated team committed 
                        to ensuring your comfort and satisfaction. Whether you're traveling for business or pleasure, Carlitos Hotel 
                        is your perfect destination.
                    </p>
                    <ul class="list-unstyled">
                        <li class="d-flex align-items-center mb-2">
                            <i class="bi bi-check-circle-fill text-success me-2 fs-5"></i>
                            <span>24/7 Front Desk Service</span>
                        </li>
                        <li class="d-flex align-items-center mb-2">
                            <i class="bi bi-check-circle-fill text-success me-2 fs-5"></i>
                            <span>Free High-Speed WiFi</span>
                        </li>
                        <li class="d-flex align-items-center mb-2">
                            <i class="bi bi-check-circle-fill text-success me-2 fs-5"></i>
                            <span>Complimentary Breakfast</span>
                        </li>
                        <li class="d-flex align-items-center mb-2">
                            <i class="bi bi-check-circle-fill text-success me-2 fs-5"></i>
                            <span>Swimming Pool & Fitness Center</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="bg-light py-5">
        <div class="container py-4">
            <div class="text-center mb-5">
                <h2 class="display-5 fw-bold mb-3">Our Facilities</h2>
                <hr class="border border-primary border-2 opacity-50 w-25 mx-auto">
            </div>
            
            <div class="row g-4">
                <div class="col-md-6 col-lg-3">
                    <div class="card h-100 text-center border-0 shadow-sm hover-shadow">
                        <div class="card-body p-4">
                            <i class="bi bi-house-door text-primary mb-3" style="font-size: 4rem;"></i>
                            <h3 class="h5 fw-semibold mb-2">Luxury Rooms</h3>
                            <p class="text-muted">Comfortable and elegant rooms with modern amenities</p>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-6 col-lg-3">
                    <div class="card h-100 text-center border-0 shadow-sm hover-shadow">
                        <div class="card-body p-4">
                            <i class="bi bi-cup-hot text-primary mb-3" style="font-size: 4rem;"></i>
                            <h3 class="h5 fw-semibold mb-2">Fine Dining</h3>
                            <p class="text-muted">Exquisite cuisine prepared by expert chefs</p>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-6 col-lg-3">
                    <div class="card h-100 text-center border-0 shadow-sm hover-shadow">
                        <div class="card-body p-4">
                            <i class="bi bi-calendar-event text-primary mb-3" style="font-size: 4rem;"></i>
                            <h3 class="h5 fw-semibold mb-2">Event Spaces</h3>
                            <p class="text-muted">Perfect venues for meetings and celebrations</p>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-6 col-lg-3">
                    <div class="card h-100 text-center border-0 shadow-sm hover-shadow">
                        <div class="card-body p-4">
                            <i class="bi bi-heart-pulse text-primary mb-3" style="font-size: 4rem;"></i>
                            <h3 class="h5 fw-semibold mb-2">Wellness Center</h3>
                            <p class="text-muted">Spa, gym, and relaxation facilities</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Information -->
    <section class="py-5">
        <div class="container py-4">
            <div class="text-center mb-5">
                <h2 class="display-5 fw-bold mb-3">Contact Us</h2>
                <hr class="border border-primary border-2 opacity-50 w-25 mx-auto">
            </div>
            
            <div class="row g-4 justify-content-center">
                <div class="col-md-4">
                    <div class="text-center">
                        <i class="bi bi-geo-alt-fill text-primary mb-3" style="font-size: 3rem;"></i>
                        <h3 class="h5 fw-semibold mb-2">Address</h3>
                        <p class="text-muted">National Highway, Kalawag 1<br>Isulan, Philippines</p>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="text-center">
                        <i class="bi bi-telephone-fill text-primary mb-3" style="font-size: 3rem;"></i>
                        <h3 class="h5 fw-semibold mb-2">Phone</h3>
                        <p class="text-muted">0917 117 4413</p>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="text-center">
                        <i class="bi bi-envelope-fill text-primary mb-3" style="font-size: 3rem;"></i>
                        <h3 class="h5 fw-semibold mb-2">Email</h3>
                        <p class="text-muted">carlitoshotelandrestaurant@yahoo.com</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-primary text-white py-4">
        <div class="container text-center">
            <p class="mb-1">&copy; 2025 Carlitos Hotel & Resto. All rights reserved.</p>
            <p class="mb-0">Experience luxury and comfort at its finest.</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/main.js"></script>
    <script>
        // Admin Dashboard Shortcut: Ctrl + Alt + A
        document.addEventListener('keydown', function(event) {
            if (event.ctrlKey && event.altKey && event.key === 'a') {
                event.preventDefault();
                window.location.href = 'dashboard.php';
            }
        });
    </script>
</body>
</html>
