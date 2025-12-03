<?php
require_once 'config/database.php';

// Import PHPMailer classes
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

require 'vendor/autoload.php';

$message = '';
$error = '';

// Email configuration
define('SMTP_HOST', 'smtp.gmail.com');
define('SMTP_PORT', 587);
define('SMTP_USERNAME', 'vmctaccollege@gmail.com'); // Change this to your email
define('SMTP_PASSWORD', 'tqqs fkkh lbuz jbeg'); // Change this to your app password
define('FROM_EMAIL', 'carlitoshotelandrestaurant@yahoo.com'); // Change this to your email
define('FROM_NAME', 'Carlitos Hotel & Resto');

// Function to send email notification
function sendBookingStatusEmail($guest_email, $guest_name, $booking_id, $status, $room_number, $room_type, $check_in, $check_out) {
    $mail = new PHPMailer(true);
    
    try {
        // Server settings
        $mail->isSMTP();
        $mail->Host       = SMTP_HOST;
        $mail->SMTPAuth   = true;
        $mail->Username   = SMTP_USERNAME;
        $mail->Password   = SMTP_PASSWORD;
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = SMTP_PORT;
        
        // Recipients
        $mail->setFrom(FROM_EMAIL, FROM_NAME);
        $mail->addAddress($guest_email, $guest_name);
        
        // Content
        $mail->isHTML(true);
        $mail->Subject = 'Booking Status Update - Carlitos Hotel & Resto';
        
        // Email body based on status
        $statusMessage = '';
        switch($status) {
            case 'confirmed':
                $statusMessage = 'We are pleased to inform you that your booking has been <strong>confirmed</strong>!';
                break;
            case 'checked-in':
                $statusMessage = 'Welcome! Your check-in has been processed. We hope you enjoy your stay!';
                break;
            case 'checked-out':
                $statusMessage = 'Thank you for staying with us! Your checkout has been completed. We hope to see you again soon!';
                break;
            case 'cancelled':
                $statusMessage = 'Your booking has been <strong>cancelled</strong>. If you have any questions, please contact us.';
                break;
            case 'pending':
                $statusMessage = 'Your booking status has been updated to <strong>pending</strong>. We will confirm your reservation shortly.';
                break;
            default:
                $statusMessage = 'Your booking status has been updated to <strong>' . $status . '</strong>.';
        }
        
        $mail->Body = '
        <html>
        <head>
            <style>
                body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
                .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                .header { background-color: #1e3a8a; color: white; padding: 20px; text-align: center; }
                .content { background-color: #f9fafb; padding: 30px; }
                .booking-details { background-color: white; padding: 20px; margin: 20px 0; border-radius: 5px; }
                .detail-row { margin: 10px 0; }
                .label { font-weight: bold; color: #1e3a8a; }
                .footer { text-align: center; padding: 20px; color: #666; font-size: 12px; }
                .status-badge { display: inline-block; padding: 5px 15px; border-radius: 20px; font-weight: bold; }
            </style>
        </head>
        <body>
            <div class="container">
                <div class="header">
                    <h1>Carlitos Hotel & Resto</h1>
                    <p>Booking Status Update</p>
                </div>
                <div class="content">
                    <p>Dear ' . htmlspecialchars($guest_name) . ',</p>
                    <p>' . $statusMessage . '</p>
                    
                    <div class="booking-details">
                        <h3 style="color: #1e3a8a; margin-top: 0;">Booking Details</h3>
                        <div class="detail-row">
                            <span class="label">Booking ID:</span> #' . $booking_id . '
                        </div>
                        <div class="detail-row">
                            <span class="label">Status:</span> <span class="status-badge" style="background-color: ' . 
                            match($status) {
                                'pending' => '#fef3c7; color: #92400e',
                                'confirmed' => '#dbeafe; color: #1e40af',
                                'checked-in' => '#d1fae5; color: #065f46',
                                'checked-out' => '#e5e7eb; color: #1f2937',
                                'cancelled' => '#fee2e2; color: #991b1b',
                                default => '#e5e7eb; color: #1f2937'
                            } . ';">' . ucfirst(str_replace('-', ' ', $status)) . '</span>
                        </div>
                        <div class="detail-row">
                            <span class="label">Room:</span> ' . htmlspecialchars($room_number) . ' - ' . htmlspecialchars($room_type) . '
                        </div>
                        <div class="detail-row">
                            <span class="label">Check-In:</span> ' . date('F d, Y', strtotime($check_in)) . '
                        </div>
                        <div class="detail-row">
                            <span class="label">Check-Out:</span> ' . date('F d, Y', strtotime($check_out)) . '
                        </div>
                    </div>
                    
                    <p>If you have any questions or concerns, please don\'t hesitate to contact us.</p>
                    <p>Best regards,<br><strong>Carlitos Hotel & Resto Team</strong></p>
                </div>
                <div class="footer">
                    <p>&copy; 2025 Carlitos Hotel & Resto. All rights reserved.</p>
                </div>
            </div>
        </body>
        </html>
        ';
        
        $mail->AltBody = "Dear $guest_name,\n\n$statusMessage\n\nBooking ID: #$booking_id\nStatus: $status\nRoom: $room_number - $room_type\nCheck-In: " . date('F d, Y', strtotime($check_in)) . "\nCheck-Out: " . date('F d, Y', strtotime($check_out)) . "\n\nBest regards,\nCarlitos Hotel & Resto Team";
        
        $mail->send();
        return true;
    } catch (Exception $e) {
        return false;
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $conn = getConnection();
    
    // Update booking status
    if (isset($_POST['update_status'])) {
        $id = intval($_POST['booking_id']);
        $status = $conn->real_escape_string($_POST['status']);
        
        // Get booking details for email
        $booking_query = "SELECT b.*, r.room_number, r.room_type 
                         FROM bookings b 
                         JOIN rooms r ON b.room_id = r.id 
                         WHERE b.id = $id";
        $booking_result = $conn->query($booking_query);
        
        if ($booking_result && $booking_data = $booking_result->fetch_assoc()) {
            $sql = "UPDATE bookings SET status='$status' WHERE id=$id";
            
            if ($conn->query($sql)) {
                // Send email notification
                $email_sent = sendBookingStatusEmail(
                    $booking_data['email'],
                    $booking_data['guest_name'],
                    $id,
                    $status,
                    $booking_data['room_number'],
                    $booking_data['room_type'],
                    $booking_data['check_in'],
                    $booking_data['check_out']
                );
                
                if ($email_sent) {
                    $message = "Booking status updated successfully! Email notification sent to guest.";
                } else {
                    $message = "Booking status updated successfully! (Email notification failed to send)";
                }
            } else {
                $error = "Error updating status: " . $conn->error;
            }
        } else {
            $error = "Booking not found!";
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
    
    $conn->close();
}

// Get all bookings
$conn = getConnection();
$bookings_query = "SELECT b.*, r.room_number, r.room_type, r.price 
                   FROM bookings b 
                   JOIN rooms r ON b.room_id = r.id 
                   ORDER BY b.created_at DESC";
$bookings_result = $conn->query($bookings_query);

// Get statistics
$total_bookings = $conn->query("SELECT COUNT(*) as total FROM bookings")->fetch_assoc()['total'];
$pending_bookings = $conn->query("SELECT COUNT(*) as total FROM bookings WHERE status='pending'")->fetch_assoc()['total'];
$confirmed_bookings = $conn->query("SELECT COUNT(*) as total FROM bookings WHERE status='confirmed'")->fetch_assoc()['total'];
$checked_in = $conn->query("SELECT COUNT(*) as total FROM bookings WHERE status='checked-in'")->fetch_assoc()['total'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Bookings - Carlitos Hotel & Resto Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="bg-gray-100">
    <!-- Navigation -->
    <nav class="bg-blue-900 text-white shadow-lg">
        <div class="container mx-auto px-4">
            <div class="flex justify-between items-center py-4">
                <div class="flex items-center space-x-2">
                    <img src="hotel_logo.jpg" alt="Carlitos Hotel Logo" class="w-12 h-12 object-cover rounded-full">
                    <h1 class="text-2xl font-bold">Manage Bookings</h1>
                </div>
                <div class="flex space-x-4">
                    <a href="dashboard.php" class="bg-blue-700 hover:bg-blue-600 px-4 py-2 rounded transition">← Dashboard</a>
                    <a href="index.php" class="bg-blue-700 hover:bg-blue-600 px-4 py-2 rounded transition">Back to Site</a>
                </div>
            </div>
        </div>
    </nav>

    <div class="container mx-auto px-4 py-8">
        <h1 class="text-4xl font-bold text-gray-800 mb-8">Booking Management</h1>

        <!-- Messages -->
        <?php if ($message): ?>
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>
        
        <?php if ($error): ?>
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                <?php echo $error; ?>
            </div>
        <?php endif; ?>

        <!-- Statistics -->
        <div class="grid md:grid-cols-4 gap-6 mb-8">
            <div class="bg-white rounded-lg shadow-md p-6">
                <p class="text-gray-500 text-sm font-semibold">Total Bookings</p>
                <p class="text-3xl font-bold text-blue-600"><?php echo $total_bookings; ?></p>
            </div>
            <div class="bg-white rounded-lg shadow-md p-6">
                <p class="text-gray-500 text-sm font-semibold">Pending</p>
                <p class="text-3xl font-bold text-yellow-600"><?php echo $pending_bookings; ?></p>
            </div>
            <div class="bg-white rounded-lg shadow-md p-6">
                <p class="text-gray-500 text-sm font-semibold">Confirmed</p>
                <p class="text-3xl font-bold text-blue-600"><?php echo $confirmed_bookings; ?></p>
            </div>
            <div class="bg-white rounded-lg shadow-md p-6">
                <p class="text-gray-500 text-sm font-semibold">Checked In</p>
                <p class="text-3xl font-bold text-green-600"><?php echo $checked_in; ?></p>
            </div>
        </div>

        <!-- Bookings List -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <h2 class="text-2xl font-semibold mb-4 text-gray-800">All Bookings</h2>
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="px-4 py-2 text-left">ID</th>
                            <th class="px-4 py-2 text-left">Guest</th>
                            <th class="px-4 py-2 text-left">Contact</th>
                            <th class="px-4 py-2 text-left">Room</th>
                            <th class="px-4 py-2 text-left">Check-In</th>
                            <th class="px-4 py-2 text-left">Check-Out</th>
                            <th class="px-4 py-2 text-left">Guests</th>
                            <th class="px-4 py-2 text-left">Total</th>
                            <th class="px-4 py-2 text-left">Status</th>
                            <th class="px-4 py-2 text-left">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($booking = $bookings_result->fetch_assoc()): ?>
                            <tr class="border-b hover:bg-gray-50">
                                <td class="px-4 py-3"><?php echo $booking['id']; ?></td>
                                <td class="px-4 py-3 font-semibold"><?php echo htmlspecialchars($booking['guest_name']); ?></td>
                                <td class="px-4 py-3">
                                    <div class="text-sm"><?php echo htmlspecialchars($booking['email']); ?></div>
                                    <div class="text-xs text-gray-600"><?php echo htmlspecialchars($booking['phone']); ?></div>
                                </td>
                                <td class="px-4 py-3">
                                    <div class="font-semibold"><?php echo $booking['room_number']; ?></div>
                                    <div class="text-sm text-gray-600"><?php echo $booking['room_type']; ?></div>
                                </td>
                                <td class="px-4 py-3"><?php echo date('M d, Y', strtotime($booking['check_in'])); ?></td>
                                <td class="px-4 py-3"><?php echo date('M d, Y', strtotime($booking['check_out'])); ?></td>
                                <td class="px-4 py-3"><?php echo $booking['guests']; ?></td>
                                <td class="px-4 py-3 font-semibold">₱<?php echo number_format($booking['total_amount'], 2); ?></td>
                                <td class="px-4 py-3">
                                    <form method="POST" class="inline">
                                        <input type="hidden" name="booking_id" value="<?php echo $booking['id']; ?>">
                                        <select name="status" onchange="this.form.submit()" class="px-2 py-1 rounded text-xs font-semibold
                                            <?php 
                                            echo match($booking['status']) {
                                                'pending' => 'bg-yellow-200 text-yellow-800',
                                                'confirmed' => 'bg-blue-200 text-blue-800',
                                                'checked-in' => 'bg-green-200 text-green-800',
                                                'checked-out' => 'bg-gray-200 text-gray-800',
                                                'cancelled' => 'bg-red-200 text-red-800',
                                                default => 'bg-gray-200 text-gray-800'
                                            };
                                            ?>">
                                            <option value="pending" <?php echo $booking['status'] === 'pending' ? 'selected' : ''; ?>>Pending</option>
                                            <option value="confirmed" <?php echo $booking['status'] === 'confirmed' ? 'selected' : ''; ?>>Confirmed</option>
                                            <option value="checked-in" <?php echo $booking['status'] === 'checked-in' ? 'selected' : ''; ?>>Checked-In</option>
                                            <option value="checked-out" <?php echo $booking['status'] === 'checked-out' ? 'selected' : ''; ?>>Checked-Out</option>
                                            <option value="cancelled" <?php echo $booking['status'] === 'cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                                        </select>
                                        <input type="hidden" name="update_status" value="1">
                                    </form>
                                </td>
                                <td class="px-4 py-3">
                                    <button onclick="viewDetails(<?php echo htmlspecialchars(json_encode($booking)); ?>)" class="bg-blue-500 hover:bg-blue-600 text-white text-xs px-3 py-1 rounded transition mb-1">
                                        View
                                    </button>
                                    <form method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this booking?');">
                                        <input type="hidden" name="booking_id" value="<?php echo $booking['id']; ?>">
                                        <button type="submit" name="delete_booking" class="bg-red-500 hover:bg-red-600 text-white text-xs px-3 py-1 rounded transition">
                                            Delete
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Details Modal -->
    <div id="detailsModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
        <div class="bg-white rounded-lg p-8 max-w-2xl w-full mx-4 max-h-screen overflow-y-auto">
            <h2 class="text-2xl font-semibold mb-4">Booking Details</h2>
            <div class="space-y-4">
                <div class="grid md:grid-cols-2 gap-4">
                    <div>
                        <p class="text-sm text-gray-600">Booking ID</p>
                        <p class="font-semibold" id="detail_id"></p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Status</p>
                        <p class="font-semibold" id="detail_status"></p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Guest Name</p>
                        <p class="font-semibold" id="detail_guest"></p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Email</p>
                        <p class="font-semibold" id="detail_email"></p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Phone</p>
                        <p class="font-semibold" id="detail_phone"></p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Room</p>
                        <p class="font-semibold" id="detail_room"></p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Check-In</p>
                        <p class="font-semibold" id="detail_checkin"></p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Check-Out</p>
                        <p class="font-semibold" id="detail_checkout"></p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Number of Guests</p>
                        <p class="font-semibold" id="detail_guests"></p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Total Amount</p>
                        <p class="font-semibold text-blue-600" id="detail_amount"></p>
                    </div>
                </div>
                <div>
                    <p class="text-sm text-gray-600">Special Requests</p>
                    <p class="font-semibold" id="detail_requests"></p>
                </div>
                <div>
                    <p class="text-sm text-gray-600">Created At</p>
                    <p class="font-semibold" id="detail_created"></p>
                </div>
            </div>
            <div class="mt-6">
                <button onclick="closeDetailsModal()" class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-6 rounded-lg transition">
                    Close
                </button>
            </div>
        </div>
    </div>

    <footer class="bg-blue-900 text-white py-8 mt-12">
        <div class="container mx-auto px-4 text-center">
            <p>&copy; 2025 Carlitos Hotel & Resto Admin. All rights reserved.</p>
        </div>
    </footer>

    <script>
        function viewDetails(booking) {
            document.getElementById('detail_id').textContent = booking.id;
            document.getElementById('detail_status').textContent = booking.status.charAt(0).toUpperCase() + booking.status.slice(1);
            document.getElementById('detail_guest').textContent = booking.guest_name;
            document.getElementById('detail_email').textContent = booking.email;
            document.getElementById('detail_phone').textContent = booking.phone;
            document.getElementById('detail_room').textContent = booking.room_number + ' - ' + booking.room_type;
            document.getElementById('detail_checkin').textContent = new Date(booking.check_in).toLocaleDateString();
            document.getElementById('detail_checkout').textContent = new Date(booking.check_out).toLocaleDateString();
            document.getElementById('detail_guests').textContent = booking.guests;
            document.getElementById('detail_amount').textContent = '₱' + parseFloat(booking.total_amount).toFixed(2);
            document.getElementById('detail_requests').textContent = booking.special_requests || 'None';
            document.getElementById('detail_created').textContent = new Date(booking.created_at).toLocaleString();
            document.getElementById('detailsModal').classList.remove('hidden');
        }

        function closeDetailsModal() {
            document.getElementById('detailsModal').classList.add('hidden');
        }
    </script>
</body>
</html>

<?php
$conn->close();
?>
