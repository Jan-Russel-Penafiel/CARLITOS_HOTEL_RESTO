<?php
require_once 'config/database.php';

$conn = getConnection();

// Get statistics
$total_rooms_query = "SELECT COUNT(*) as total FROM rooms";
$total_rooms = $conn->query($total_rooms_query)->fetch_assoc()['total'];

$available_rooms_query = "SELECT COUNT(*) as total FROM rooms WHERE status='available'";
$available_rooms = $conn->query($available_rooms_query)->fetch_assoc()['total'];

$total_bookings_query = "SELECT COUNT(*) as total FROM bookings";
$total_bookings = $conn->query($total_bookings_query)->fetch_assoc()['total'];

$active_bookings_query = "SELECT COUNT(*) as total FROM bookings WHERE status IN ('pending', 'confirmed', 'checked-in')";
$active_bookings = $conn->query($active_bookings_query)->fetch_assoc()['total'];

$total_menu_items_query = "SELECT COUNT(*) as total FROM menu_items";
$total_menu_items = $conn->query($total_menu_items_query)->fetch_assoc()['total'];

$revenue_query = "SELECT SUM(total_amount) as revenue FROM bookings WHERE status='checked-out'";
$total_revenue = $conn->query($revenue_query)->fetch_assoc()['revenue'] ?? 0;

// Get recent bookings
$recent_bookings_query = "SELECT b.*, r.room_number, r.room_type 
                          FROM bookings b 
                          JOIN rooms r ON b.room_id = r.id 
                          ORDER BY b.created_at DESC LIMIT 5";
$recent_bookings = $conn->query($recent_bookings_query);

// Get rooms summary
$rooms_summary_query = "SELECT status, COUNT(*) as count FROM rooms GROUP BY status";
$rooms_summary = $conn->query($rooms_summary_query);

// Get bookings by status
$bookings_status_query = "SELECT status, COUNT(*) as count FROM bookings GROUP BY status";
$bookings_status = $conn->query($bookings_status_query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Carlitos Hotel & Resto</title>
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
                    <h1 class="text-2xl font-bold">Carlitos Hotel & Resto - Admin Dashboard</h1>
                </div>
                <div class="flex space-x-4">
                    <a href="index.php" class="bg-blue-700 hover:bg-blue-600 px-4 py-2 rounded transition">Back to Site</a>
                </div>
            </div>
        </div>
    </nav>

    <div class="container mx-auto px-4 py-8">
        <h1 class="text-4xl font-bold text-gray-800 mb-8">Admin Dashboard</h1>

        <!-- Statistics Cards -->
        <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <!-- Total Rooms -->
            <div class="bg-white rounded-lg shadow-md p-6 hover:shadow-xl transition">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm font-semibold">Total Rooms</p>
                        <p class="text-3xl font-bold text-blue-600"><?php echo $total_rooms; ?></p>
                        <p class="text-sm text-gray-600 mt-1"><?php echo $available_rooms; ?> available</p>
                    </div>
                    <div class="bg-blue-100 p-3 rounded-full">
                        <svg class="w-8 h-8 text-blue-600" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"/>
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Total Bookings -->
            <div class="bg-white rounded-lg shadow-md p-6 hover:shadow-xl transition">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm font-semibold">Total Bookings</p>
                        <p class="text-3xl font-bold text-green-600"><?php echo $total_bookings; ?></p>
                        <p class="text-sm text-gray-600 mt-1"><?php echo $active_bookings; ?> active</p>
                    </div>
                    <div class="bg-green-100 p-3 rounded-full">
                        <svg class="w-8 h-8 text-green-600" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z" clip-rule="evenodd"/>
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Menu Items -->
            <div class="bg-white rounded-lg shadow-md p-6 hover:shadow-xl transition">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm font-semibold">Menu Items</p>
                        <p class="text-3xl font-bold text-purple-600"><?php echo $total_menu_items; ?></p>
                        <p class="text-sm text-gray-600 mt-1">Restaurant menu</p>
                    </div>
                    <div class="bg-purple-100 p-3 rounded-full">
                        <svg class="w-8 h-8 text-purple-600" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9 2a1 1 0 000 2h2a1 1 0 100-2H9z"/>
                            <path fill-rule="evenodd" d="M4 5a2 2 0 012-2 3 3 0 003 3h2a3 3 0 003-3 2 2 0 012 2v11a2 2 0 01-2 2H6a2 2 0 01-2-2V5zm3 4a1 1 0 000 2h.01a1 1 0 100-2H7zm3 0a1 1 0 000 2h3a1 1 0 100-2h-3zm-3 4a1 1 0 100 2h.01a1 1 0 100-2H7zm3 0a1 1 0 100 2h3a1 1 0 100-2h-3z" clip-rule="evenodd"/>
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Total Revenue -->
            <div class="bg-white rounded-lg shadow-md p-6 hover:shadow-xl transition">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm font-semibold">Total Revenue</p>
                        <p class="text-3xl font-bold text-yellow-600">₱<?php echo number_format($total_revenue, 2); ?></p>
                        <p class="text-sm text-gray-600 mt-1">From bookings</p>
                    </div>
                    <div class="bg-yellow-100 p-3 rounded-full">
                        <svg class="w-8 h-8 text-yellow-600" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M8.433 7.418c.155-.103.346-.196.567-.267v1.698a2.305 2.305 0 01-.567-.267C8.07 8.34 8 8.114 8 8c0-.114.07-.34.433-.582zM11 12.849v-1.698c.22.071.412.164.567.267.364.243.433.468.433.582 0 .114-.07.34-.433.582a2.305 2.305 0 01-.567.267z"/>
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-13a1 1 0 10-2 0v.092a4.535 4.535 0 00-1.676.662C6.602 6.234 6 7.009 6 8c0 .99.602 1.765 1.324 2.246.48.32 1.054.545 1.676.662v1.941c-.391-.127-.68-.317-.843-.504a1 1 0 10-1.51 1.31c.562.649 1.413 1.076 2.353 1.253V15a1 1 0 102 0v-.092a4.535 4.535 0 001.676-.662C13.398 13.766 14 12.991 14 12c0-.99-.602-1.765-1.324-2.246A4.535 4.535 0 0011 9.092V7.151c.391.127.68.317.843.504a1 1 0 101.511-1.31c-.563-.649-1.413-1.076-2.354-1.253V5z" clip-rule="evenodd"/>
                        </svg>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="grid md:grid-cols-3 gap-6 mb-8">
            <a href="admin_bookings.php" class="bg-blue-600 hover:bg-blue-700 text-white p-6 rounded-lg shadow-md transition transform hover:-translate-y-1">
                <h3 class="text-xl font-bold mb-2">Manage Bookings</h3>
                <p class="text-blue-100">View, create, edit and manage all bookings</p>
            </a>
            
            <a href="admin_rooms.php" class="bg-green-600 hover:bg-green-700 text-white p-6 rounded-lg shadow-md transition transform hover:-translate-y-1">
                <h3 class="text-xl font-bold mb-2">Manage Rooms</h3>
                <p class="text-green-100">View and update room information</p>
            </a>
            
            <a href="admin_restaurant.php" class="bg-purple-600 hover:bg-purple-700 text-white p-6 rounded-lg shadow-md transition transform hover:-translate-y-1">
                <h3 class="text-xl font-bold mb-2">Manage Restaurant</h3>
                <p class="text-purple-100">Update menu items and prices</p>
            </a>
        </div>

        <div class="grid lg:grid-cols-2 gap-8">
            <!-- Recent Bookings -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <h2 class="text-2xl font-bold text-gray-800 mb-4">Recent Bookings</h2>
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gray-100">
                            <tr>
                                <th class="px-4 py-2 text-left text-xs">Guest</th>
                                <th class="px-4 py-2 text-left text-xs">Room</th>
                                <th class="px-4 py-2 text-left text-xs">Check-In</th>
                                <th class="px-4 py-2 text-left text-xs">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($booking = $recent_bookings->fetch_assoc()): ?>
                                <tr class="border-b hover:bg-gray-50">
                                    <td class="px-4 py-3 text-sm"><?php echo htmlspecialchars($booking['guest_name']); ?></td>
                                    <td class="px-4 py-3 text-sm"><?php echo $booking['room_number']; ?></td>
                                    <td class="px-4 py-3 text-sm"><?php echo date('M d', strtotime($booking['check_in'])); ?></td>
                                    <td class="px-4 py-3">
                                        <span class="px-2 py-1 rounded text-xs font-semibold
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
                                            <?php echo ucfirst($booking['status']); ?>
                                        </span>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
                <div class="mt-4">
                    <a href="admin_bookings.php" class="text-blue-600 hover:text-blue-800 font-semibold">View All Bookings →</a>
                </div>
            </div>

            <!-- Statistics Charts -->
            <div class="space-y-6">
                <!-- Room Status -->
                <div class="bg-white rounded-lg shadow-md p-6">
                    <h2 class="text-2xl font-bold text-gray-800 mb-4">Room Status</h2>
                    <div class="space-y-3">
                        <?php 
                        $rooms_summary->data_seek(0);
                        while ($status = $rooms_summary->fetch_assoc()): 
                            $percentage = ($status['count'] / $total_rooms) * 100;
                        ?>
                            <div>
                                <div class="flex justify-between mb-1">
                                    <span class="text-sm font-semibold text-gray-700"><?php echo ucfirst($status['status']); ?></span>
                                    <span class="text-sm font-semibold text-gray-700"><?php echo $status['count']; ?></span>
                                </div>
                                <div class="w-full bg-gray-200 rounded-full h-2">
                                    <div class="h-2 rounded-full <?php 
                                        echo match($status['status']) {
                                            'available' => 'bg-green-500',
                                            'occupied' => 'bg-red-500',
                                            'maintenance' => 'bg-yellow-500',
                                            default => 'bg-gray-500'
                                        };
                                    ?>" style="width: <?php echo $percentage; ?>%"></div>
                                </div>
                            </div>
                        <?php endwhile; ?>
                    </div>
                </div>

                <!-- Bookings Status -->
                <div class="bg-white rounded-lg shadow-md p-6">
                    <h2 class="text-2xl font-bold text-gray-800 mb-4">Bookings Status</h2>
                    <div class="space-y-3">
                        <?php 
                        $bookings_status->data_seek(0);
                        while ($status = $bookings_status->fetch_assoc()): 
                            $percentage = ($status['count'] / $total_bookings) * 100;
                        ?>
                            <div>
                                <div class="flex justify-between mb-1">
                                    <span class="text-sm font-semibold text-gray-700"><?php echo ucfirst($status['status']); ?></span>
                                    <span class="text-sm font-semibold text-gray-700"><?php echo $status['count']; ?></span>
                                </div>
                                <div class="w-full bg-gray-200 rounded-full h-2">
                                    <div class="h-2 rounded-full <?php 
                                        echo match($status['status']) {
                                            'pending' => 'bg-yellow-500',
                                            'confirmed' => 'bg-blue-500',
                                            'checked-in' => 'bg-green-500',
                                            'checked-out' => 'bg-gray-500',
                                            'cancelled' => 'bg-red-500',
                                            default => 'bg-gray-500'
                                        };
                                    ?>" style="width: <?php echo $percentage; ?>%"></div>
                                </div>
                            </div>
                        <?php endwhile; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <footer class="bg-blue-900 text-white py-8 mt-12">
        <div class="container mx-auto px-4 text-center">
            <p>&copy; 2025 Carlitos Hotel & Resto Admin Dashboard. All rights reserved.</p>
        </div>
    </footer>
</body>
</html>

<?php
$conn->close();
?>
