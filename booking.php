<?php
require_once 'config/database.php';

// Handle form submissions
$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $conn = getConnection();
    
    // Create booking
    if (isset($_POST['create_booking'])) {
        $guest_name = $conn->real_escape_string($_POST['guest_name']);
        $email = $conn->real_escape_string($_POST['email']);
        $phone = $conn->real_escape_string($_POST['phone']);
        $room_id = intval($_POST['room_id']);
        $check_in = $_POST['check_in'];
        $check_out = $_POST['check_out'];
        $guests = intval($_POST['guests']);
        $special_requests = $conn->real_escape_string($_POST['special_requests']);
        
        // Get room price
        $room_query = "SELECT price FROM rooms WHERE id = $room_id";
        $room_result = $conn->query($room_query);
        $room = $room_result->fetch_assoc();
        
        // Calculate total amount
        $date1 = new DateTime($check_in);
        $date2 = new DateTime($check_out);
        $nights = $date2->diff($date1)->days;
        $total_amount = $nights * $room['price'];
        
        $sql = "INSERT INTO bookings (guest_name, email, phone, room_id, check_in, check_out, guests, total_amount, special_requests) 
                VALUES ('$guest_name', '$email', '$phone', $room_id, '$check_in', '$check_out', $guests, $total_amount, '$special_requests')";
        
        if ($conn->query($sql)) {
            $message = "Booking created successfully! Total: ₱$total_amount for $nights night(s)";
        } else {
            $error = "Error creating booking: " . $conn->error;
        }
    }
    
    // Update booking
    if (isset($_POST['update_booking'])) {
        $id = intval($_POST['booking_id']);
        $guest_name = $conn->real_escape_string($_POST['guest_name']);
        $email = $conn->real_escape_string($_POST['email']);
        $phone = $conn->real_escape_string($_POST['phone']);
        $check_in = $_POST['check_in'];
        $check_out = $_POST['check_out'];
        $guests = intval($_POST['guests']);
        $special_requests = $conn->real_escape_string($_POST['special_requests']);
        
        $sql = "UPDATE bookings SET guest_name='$guest_name', email='$email', phone='$phone', 
                check_in='$check_in', check_out='$check_out', guests=$guests, special_requests='$special_requests' 
                WHERE id=$id";
        
        if ($conn->query($sql)) {
            $message = "Booking updated successfully!";
        } else {
            $error = "Error updating booking: " . $conn->error;
        }
    }
    
    // Delete booking
    if (isset($_POST['delete_booking'])) {
        $id = intval($_POST['booking_id']);
        $sql = "DELETE FROM bookings WHERE id=$id";
        
        if ($conn->query($sql)) {
            $message = "Booking deleted successfully!";
        } else {
            $error = "Error deleting booking: " . $conn->error;
        }
    }
    
    // Check-in
    if (isset($_POST['check_in_booking'])) {
        $id = intval($_POST['booking_id']);
        $sql = "UPDATE bookings SET status='checked-in' WHERE id=$id";
        
        if ($conn->query($sql)) {
            $message = "Guest checked in successfully!";
        } else {
            $error = "Error checking in: " . $conn->error;
        }
    }
    
    // Check-out
    if (isset($_POST['check_out_booking'])) {
        $id = intval($_POST['booking_id']);
        $sql = "UPDATE bookings SET status='checked-out' WHERE id=$id";
        
        if ($conn->query($sql)) {
            $message = "Guest checked out successfully!";
        } else {
            $error = "Error checking out: " . $conn->error;
        }
    }
    
    $conn->close();
}

// Get all bookings
$conn = getConnection();
$bookings_query = "SELECT b.*, r.room_number, r.room_type, r.price 
                   FROM bookings b 
                   JOIN rooms r ON b.room_id = r.id 
                   ORDER BY b.created_at DESC";
$bookings_result = $conn->query($bookings_query);

// Get available rooms
$rooms_query = "SELECT * FROM rooms WHERE status='available' ORDER BY room_type";
$rooms_result = $conn->query($rooms_query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking Management - Carlitos Hotel</title>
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
                        <a class="nav-link fw-semibold" href="index.php">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="rooms.php">Rooms</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="booking.php">Booking</a>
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
            <h2 class="display-3 fw-bold mb-3">Booking Management</h2>
            <p class="fs-4">Reserve Your Perfect Stay at Carlitos Hotel</p>
        </div>
    </section>

    <!-- Bookings Section -->
    <section class="py-5">
        <div class="container">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="h3 fw-bold">All Bookings</h2>
                <button type="button" class="btn btn-primary btn-lg" data-bs-toggle="modal" data-bs-target="#createBookingModal">
                    <i class="bi bi-plus-circle me-2"></i>Create New Booking
                </button>
            </div>

        <!-- Messages -->
        <?php if ($message): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <?php echo $message; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        
        <?php if ($error): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <?php echo $error; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <!-- All Bookings Table -->
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-primary text-white">
                <h2 class="h4 mb-0">All Bookings</h2>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>ID</th>
                                <th>Guest Name</th>
                                <th>Contact</th>
                                <th>Room</th>
                                <th>Check-In</th>
                                <th>Check-Out</th>
                                <th>Guests</th>
                                <th>Total</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $bookings_result->data_seek(0);
                            while ($booking = $bookings_result->fetch_assoc()): 
                            ?>
                                <tr>
                                    <td><?php echo $booking['id']; ?></td>
                                    <td class="fw-semibold"><?php echo htmlspecialchars($booking['guest_name']); ?></td>
                                    <td>
                                        <small class="d-block"><?php echo htmlspecialchars($booking['email']); ?></small>
                                        <small class="text-muted"><?php echo htmlspecialchars($booking['phone']); ?></small>
                                    </td>
                                    <td>
                                        <div class="fw-semibold"><?php echo $booking['room_number']; ?></div>
                                        <small class="text-muted"><?php echo $booking['room_type']; ?></small>
                                    </td>
                                    <td><?php echo date('M d, Y', strtotime($booking['check_in'])); ?></td>
                                    <td><?php echo date('M d, Y', strtotime($booking['check_out'])); ?></td>
                                    <td><?php echo $booking['guests']; ?></td>
                                    <td class="fw-semibold">₱<?php echo number_format($booking['total_amount'], 2); ?></td>
                                    <td>
                                        <span class="badge 
                                            <?php 
                                            echo match($booking['status']) {
                                                'pending' => 'bg-warning text-dark',
                                                'confirmed' => 'bg-info',
                                                'checked-in' => 'bg-success',
                                                'checked-out' => 'bg-secondary',
                                                'cancelled' => 'bg-danger',
                                                default => 'bg-secondary'
                                            };
                                            ?>">
                                            <?php echo ucfirst($booking['status']); ?>
                                        </span>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>

    <!-- Call to Action -->
    <section class="bg-primary text-white py-5">
        <div class="container text-center py-4">
            <h2 class="h2 fw-bold mb-3">Need Help with Your Booking?</h2>
            <p class="fs-5 mb-4">Our team is here to assist you 24/7</p>
            <a href="tel:+15551234567" class="btn btn-warning text-primary fw-bold py-3 px-5 rounded-pill">
                Contact Us
            </a>
        </div>
    </section>

    <footer class="bg-primary text-white py-4">
        <div class="container text-center">
            <p class="mb-0">&copy; 2025 Carlitos Hotel & Resto. All rights reserved.</p>
        </div>
    </footer>

    <!-- Create Booking Modal -->
    <div class="modal fade" id="createBookingModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title">Create New Booking</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST">
                    <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Guest Name *</label>
                            <input type="text" name="guest_name" required class="form-control">
                        </div>
                        
                        <div class="col-md-6">
                            <label class="form-label">Email *</label>
                            <input type="email" name="email" required class="form-control">
                        </div>
                        
                        <div class="col-md-6">
                            <label class="form-label">Phone *</label>
                            <input type="tel" name="phone" required class="form-control">
                        </div>
                        
                        <div class="col-md-6">
                            <label class="form-label">Room *</label>
                            <select name="room_id" required class="form-select">
                                <option value="">Select a room</option>
                                <?php 
                                $rooms_result->data_seek(0);
                                while ($room = $rooms_result->fetch_assoc()): ?>
                                    <option value="<?php echo $room['id']; ?>">
                                        <?php echo $room['room_number'] . ' - ' . $room['room_type'] . ' (₱' . number_format($room['price'], 2) . '/night)'; ?>
                                    </option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                        
                        <div class="col-md-4">
                            <label class="form-label">Check-In Date *</label>
                            <input type="date" name="check_in" required min="<?php echo date('Y-m-d'); ?>" class="form-control">
                        </div>
                        
                        <div class="col-md-4">
                            <label class="form-label">Check-Out Date *</label>
                            <input type="date" name="check_out" required min="<?php echo date('Y-m-d'); ?>" class="form-control">
                        </div>
                        
                        <div class="col-md-4">
                            <label class="form-label">Number of Guests *</label>
                            <input type="number" name="guests" min="1" required class="form-control">
                        </div>
                        
                        <div class="col-12">
                            <label class="form-label">Special Requests</label>
                            <textarea name="special_requests" rows="3" class="form-control"></textarea>
                        </div>
                    </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" name="create_booking" class="btn btn-primary">
                            <i class="bi bi-calendar-check me-2"></i>Create Booking
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Edit Modal -->
    <div class="modal fade" id="editModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Booking</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST">
                    <div class="modal-body">
                        <input type="hidden" name="booking_id" id="edit_booking_id">
                        
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Guest Name *</label>
                                <input type="text" name="guest_name" id="edit_guest_name" required class="form-control">
                            </div>
                            
                            <div class="col-md-6">
                                <label class="form-label">Email *</label>
                                <input type="email" name="email" id="edit_email" required class="form-control">
                            </div>
                            
                            <div class="col-md-6">
                                <label class="form-label">Phone *</label>
                                <input type="tel" name="phone" id="edit_phone" required class="form-control">
                            </div>
                            
                            <div class="col-md-6">
                                <label class="form-label">Check-In Date *</label>
                                <input type="date" name="check_in" id="edit_check_in" required class="form-control">
                            </div>
                            
                            <div class="col-md-6">
                                <label class="form-label">Check-Out Date *</label>
                                <input type="date" name="check_out" id="edit_check_out" required class="form-control">
                            </div>
                            
                            <div class="col-md-6">
                                <label class="form-label">Number of Guests *</label>
                                <input type="number" name="guests" id="edit_guests" min="1" required class="form-control">
                            </div>
                            
                            <div class="col-12">
                                <label class="form-label">Special Requests</label>
                                <textarea name="special_requests" id="edit_special_requests" rows="3" class="form-control"></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" name="update_booking" class="btn btn-primary">Update Booking</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

   

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function editBooking(booking) {
            document.getElementById('edit_booking_id').value = booking.id;
            document.getElementById('edit_guest_name').value = booking.guest_name;
            document.getElementById('edit_email').value = booking.email;
            document.getElementById('edit_phone').value = booking.phone;
            document.getElementById('edit_check_in').value = booking.check_in;
            document.getElementById('edit_check_out').value = booking.check_out;
            document.getElementById('edit_guests').value = booking.guests;
            document.getElementById('edit_special_requests').value = booking.special_requests || '';
            new bootstrap.Modal(document.getElementById('editModal')).show();
        }
    </script>
</body>
</html>

<?php
$conn->close();
?>
