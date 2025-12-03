<?php
require_once 'config/database.php';

$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $conn = getConnection();
    
    // Add new room
    if (isset($_POST['add_room'])) {
        $room_number = $conn->real_escape_string($_POST['room_number']);
        $room_type = $conn->real_escape_string($_POST['room_type']);
        $capacity = intval($_POST['capacity']);
        $price = floatval($_POST['price']);
        $description = $conn->real_escape_string($_POST['description']);
        $status = $conn->real_escape_string($_POST['status']);
        
        // Handle file upload
        $image = '';
        if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
            $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
            $filename = $_FILES['image']['name'];
            $filetype = pathinfo($filename, PATHINFO_EXTENSION);
            
            if (in_array(strtolower($filetype), $allowed)) {
                $newname = uniqid() . '_' . $filename;
                $destination = $newname;
                
                if (move_uploaded_file($_FILES['image']['tmp_name'], $destination)) {
                    $image = $newname;
                } else {
                    $error = "Failed to upload image.";
                }
            } else {
                $error = "Invalid file type. Allowed: JPG, JPEG, PNG, GIF, WEBP";
            }
        }
        
        if (empty($error) && !empty($image)) {
            $image_escaped = $conn->real_escape_string($image);
            $sql = "INSERT INTO rooms (room_number, room_type, capacity, price, description, image, status) 
                    VALUES ('$room_number', '$room_type', $capacity, $price, '$description', '$image_escaped', '$status')";
            
            if ($conn->query($sql)) {
                $message = "Room added successfully!";
            } else {
                $error = "Error adding room: " . $conn->error;
            }
        }
    }
    
    // Update room
    if (isset($_POST['update_room'])) {
        $id = intval($_POST['room_id']);
        $room_number = $conn->real_escape_string($_POST['room_number']);
        $room_type = $conn->real_escape_string($_POST['room_type']);
        $capacity = intval($_POST['capacity']);
        $price = floatval($_POST['price']);
        $description = $conn->real_escape_string($_POST['description']);
        $status = $conn->real_escape_string($_POST['status']);
        
        // Handle file upload
        $image = $_POST['current_image']; // Keep current image by default
        if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
            $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
            $filename = $_FILES['image']['name'];
            $filetype = pathinfo($filename, PATHINFO_EXTENSION);
            
            if (in_array(strtolower($filetype), $allowed)) {
                $newname = uniqid() . '_' . $filename;
                $destination = $newname;
                
                if (move_uploaded_file($_FILES['image']['tmp_name'], $destination)) {
                    // Delete old image if it exists
                    if (!empty($_POST['current_image']) && file_exists($_POST['current_image'])) {
                        @unlink($_POST['current_image']);
                    }
                    $image = $newname;
                } else {
                    $error = "Failed to upload image.";
                }
            } else {
                $error = "Invalid file type. Allowed: JPG, JPEG, PNG, GIF, WEBP";
            }
        }
        
        if (empty($error)) {
            $image_escaped = $conn->real_escape_string($image);
            $sql = "UPDATE rooms SET room_number='$room_number', room_type='$room_type', capacity=$capacity, 
                    price=$price, description='$description', image='$image_escaped', status='$status' WHERE id=$id";
            
            if ($conn->query($sql)) {
                $message = "Room updated successfully!";
            } else {
                $error = "Error updating room: " . $conn->error;
            }
        }
    }
    
    // Delete room
    if (isset($_POST['delete_room'])) {
        $id = intval($_POST['room_id']);
        $sql = "DELETE FROM rooms WHERE id=$id";
        
        if ($conn->query($sql)) {
            $message = "Room deleted successfully!";
        } else {
            $error = "Error deleting room: " . $conn->error;
        }
    }
    
    $conn->close();
}

// Get all rooms
$conn = getConnection();
$rooms_query = "SELECT * FROM rooms ORDER BY room_number";
$rooms_result = $conn->query($rooms_query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Rooms - Carlitos Hotel & Resto Admin</title>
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
                    <h1 class="text-2xl font-bold">Manage Rooms</h1>
                </div>
                <div class="flex space-x-4">
                    <a href="dashboard.php" class="bg-blue-700 hover:bg-blue-600 px-4 py-2 rounded transition">← Dashboard</a>
                    <a href="index.php" class="bg-blue-700 hover:bg-blue-600 px-4 py-2 rounded transition">Back to Site</a>
                </div>
            </div>
        </div>
    </nav>

    <div class="container mx-auto px-4 py-8">
        <div class="flex justify-between items-center mb-8">
            <h1 class="text-4xl font-bold text-gray-800">Room Management</h1>
            <button onclick="openAddModal()" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-6 rounded-lg transition">
                + Add New Room
            </button>
        </div>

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
        <!-- Rooms List -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <h2 class="text-2xl font-semibold mb-4 text-gray-800">All Rooms</h2>
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="px-4 py-2 text-left">Room #</th>
                            <th class="px-4 py-2 text-left">Type</th>
                            <th class="px-4 py-2 text-left">Capacity</th>
                            <th class="px-4 py-2 text-left">Price</th>
                            <th class="px-4 py-2 text-left">Status</th>
                            <th class="px-4 py-2 text-left">Image</th>
                            <th class="px-4 py-2 text-left">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($room = $rooms_result->fetch_assoc()): ?>
                            <tr class="border-b hover:bg-gray-50">
                                <td class="px-4 py-3 font-semibold"><?php echo htmlspecialchars($room['room_number']); ?></td>
                                <td class="px-4 py-3"><?php echo htmlspecialchars($room['room_type']); ?></td>
                                <td class="px-4 py-3"><?php echo $room['capacity']; ?> guest(s)</td>
                                <td class="px-4 py-3">₱<?php echo number_format($room['price'], 2); ?></td>
                                <td class="px-4 py-3">
                                    <span class="px-2 py-1 rounded text-xs font-semibold
                                        <?php 
                                        echo match($room['status']) {
                                            'available' => 'bg-green-200 text-green-800',
                                            'occupied' => 'bg-red-200 text-red-800',
                                            'maintenance' => 'bg-yellow-200 text-yellow-800',
                                            default => 'bg-gray-200 text-gray-800'
                                        };
                                        ?>">
                                        <?php echo ucfirst($room['status']); ?>
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-sm text-gray-600"><?php echo htmlspecialchars($room['image']); ?></td>
                                <td class="px-4 py-3">
                                    <div class="flex gap-2">
                                        <button onclick="editRoom(<?php echo htmlspecialchars(json_encode($room)); ?>)" class="bg-yellow-500 hover:bg-yellow-600 text-white text-xs px-3 py-1 rounded transition">
                                            Edit
                                        </button>
                                        
                                        <form method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this room?');">
                                            <input type="hidden" name="room_id" value="<?php echo $room['id']; ?>">
                                            <button type="submit" name="delete_room" class="bg-red-500 hover:bg-red-600 text-white text-xs px-3 py-1 rounded transition">
                                                Delete
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Add Modal -->
    <div id="addModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
        <div class="bg-white rounded-lg p-8 max-w-3xl w-full mx-4 max-h-screen overflow-y-auto">
            <h2 class="text-2xl font-semibold mb-4">Add New Room</h2>
            <form method="POST" enctype="multipart/form-data" class="grid md:grid-cols-3 gap-4">
                <div>
                    <label class="block text-gray-700 mb-2">Room Number *</label>
                    <input type="text" name="room_number" required class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                
                <div>
                    <label class="block text-gray-700 mb-2">Room Type *</label>
                    <input type="text" name="room_type" required class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                
                <div>
                    <label class="block text-gray-700 mb-2">Capacity *</label>
                    <input type="number" name="capacity" min="1" required class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                
                <div>
                    <label class="block text-gray-700 mb-2">Price (₱) *</label>
                    <input type="number" name="price" step="0.01" min="0" required class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                
                <div>
                    <label class="block text-gray-700 mb-2">Upload Image *</label>
                    <input type="file" name="image" accept="image/*" required class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                
                <div>
                    <label class="block text-gray-700 mb-2">Status *</label>
                    <select name="status" required class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="available">Available</option>
                        <option value="occupied">Occupied</option>
                        <option value="maintenance">Maintenance</option>
                    </select>
                </div>
                
                <div class="md:col-span-3">
                    <label class="block text-gray-700 mb-2">Description *</label>
                    <textarea name="description" rows="2" required class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"></textarea>
                </div>
                
                <div class="md:col-span-3 flex gap-2">
                    <button type="submit" name="add_room" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded-lg transition">
                        Add Room
                    </button>
                    <button type="button" onclick="closeAddModal()" class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-6 rounded-lg transition">
                        Cancel
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Edit Modal -->
    <div id="editModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
        <div class="bg-white rounded-lg p-8 max-w-3xl w-full mx-4 max-h-screen overflow-y-auto">
            <h2 class="text-2xl font-semibold mb-4">Edit Room</h2>
            <form method="POST" enctype="multipart/form-data" class="grid md:grid-cols-3 gap-4">
                <input type="hidden" name="room_id" id="edit_room_id">
                <input type="hidden" name="current_image" id="edit_current_image">
                
                <div>
                    <label class="block text-gray-700 mb-2">Room Number *</label>
                    <input type="text" name="room_number" id="edit_room_number" required class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                
                <div>
                    <label class="block text-gray-700 mb-2">Room Type *</label>
                    <input type="text" name="room_type" id="edit_room_type" required class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                
                <div>
                    <label class="block text-gray-700 mb-2">Capacity *</label>
                    <input type="number" name="capacity" id="edit_capacity" min="1" required class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                
                <div>
                    <label class="block text-gray-700 mb-2">Price (₱) *</label>
                    <input type="number" name="price" id="edit_price" step="0.01" min="0" required class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                
                <div>
                    <label class="block text-gray-700 mb-2">Upload New Image (optional)</label>
                    <input type="file" name="image" id="edit_image" accept="image/*" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <small class="text-gray-600">Current: <span id="edit_image_name"></span></small>
                </div>
                
                <div>
                    <label class="block text-gray-700 mb-2">Status *</label>
                    <select name="status" id="edit_status" required class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="available">Available</option>
                        <option value="occupied">Occupied</option>
                        <option value="maintenance">Maintenance</option>
                    </select>
                </div>
                
                <div class="md:col-span-3">
                    <label class="block text-gray-700 mb-2">Description *</label>
                    <textarea name="description" id="edit_description" rows="3" required class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"></textarea>
                </div>
                
                <div class="md:col-span-3 flex gap-2">
                    <button type="submit" name="update_room" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded-lg transition">
                        Update Room
                    </button>
                    <button type="button" onclick="closeEditModal()" class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-6 rounded-lg transition">
                        Cancel
                    </button>
                </div>
            </form>
        </div>
    </div>

    <footer class="bg-blue-900 text-white py-8 mt-12">
        <div class="container mx-auto px-4 text-center">
            <p>&copy; 2025 Carlitos Hotel & Resto Admin. All rights reserved.</p>
        </div>
    </footer>

    <script>
        function openAddModal() {
            document.getElementById('addModal').classList.remove('hidden');
        }

        function closeAddModal() {
            document.getElementById('addModal').classList.add('hidden');
        }

        function editRoom(room) {
            document.getElementById('edit_room_id').value = room.id;
            document.getElementById('edit_room_number').value = room.room_number;
            document.getElementById('edit_room_type').value = room.room_type;
            document.getElementById('edit_capacity').value = room.capacity;
            document.getElementById('edit_price').value = room.price;
            document.getElementById('edit_current_image').value = room.image;
            document.getElementById('edit_image_name').textContent = room.image;
            document.getElementById('edit_status').value = room.status;
            document.getElementById('edit_description').value = room.description;
            document.getElementById('editModal').classList.remove('hidden');
        }

        function closeEditModal() {
            document.getElementById('editModal').classList.add('hidden');
        }
    </script>
</body>
</html>

<?php
$conn->close();
?>
