<?php
require_once 'config/database.php';

$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $conn = getConnection();
    
    // Add new menu item
    if (isset($_POST['add_item'])) {
        $name = $conn->real_escape_string($_POST['name']);
        $category = $conn->real_escape_string($_POST['category']);
        $description = $conn->real_escape_string($_POST['description']);
        $price = floatval($_POST['price']);
        $available = isset($_POST['available']) ? 1 : 0;
        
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
            $sql = "INSERT INTO menu_items (name, category, description, price, image, available) 
                    VALUES ('$name', '$category', '$description', $price, '$image_escaped', $available)";
            
            if ($conn->query($sql)) {
                $message = "Menu item added successfully!";
            } else {
                $error = "Error adding item: " . $conn->error;
            }
        }
    }
    
    // Update menu item
    if (isset($_POST['update_item'])) {
        $id = intval($_POST['item_id']);
        $name = $conn->real_escape_string($_POST['name']);
        $category = $conn->real_escape_string($_POST['category']);
        $description = $conn->real_escape_string($_POST['description']);
        $price = floatval($_POST['price']);
        $available = isset($_POST['available']) ? 1 : 0;
        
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
            $sql = "UPDATE menu_items SET name='$name', category='$category', description='$description', 
                    price=$price, image='$image_escaped', available=$available WHERE id=$id";
            
            if ($conn->query($sql)) {
                $message = "Menu item updated successfully!";
            } else {
                $error = "Error updating item: " . $conn->error;
            }
        }
    }
    
    // Delete menu item
    if (isset($_POST['delete_item'])) {
        $id = intval($_POST['item_id']);
        $sql = "DELETE FROM menu_items WHERE id=$id";
        
        if ($conn->query($sql)) {
            $message = "Menu item deleted successfully!";
        } else {
            $error = "Error deleting item: " . $conn->error;
        }
    }
    
    $conn->close();
}

// Get all menu items
$conn = getConnection();
$menu_query = "SELECT * FROM menu_items ORDER BY category, name";
$menu_result = $conn->query($menu_query);

// Get categories
$categories_query = "SELECT DISTINCT category FROM menu_items ORDER BY category";
$categories_result = $conn->query($categories_query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Restaurant - Carlitos Hotel & Resto Admin</title>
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
                    <h1 class="text-2xl font-bold">Manage Restaurant Menu</h1>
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
            <h1 class="text-4xl font-bold text-gray-800">Restaurant Menu Management</h1>
            <button onclick="openAddModal()" class="bg-purple-600 hover:bg-purple-700 text-white font-bold py-3 px-6 rounded-lg transition">
                + Add New Menu Item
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
        <!-- Menu Items List -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <h2 class="text-2xl font-semibold mb-4 text-gray-800">All Menu Items</h2>
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="px-4 py-2 text-left">Name</th>
                            <th class="px-4 py-2 text-left">Category</th>
                            <th class="px-4 py-2 text-left">Description</th>
                            <th class="px-4 py-2 text-left">Price</th>
                            <th class="px-4 py-2 text-left">Image</th>
                            <th class="px-4 py-2 text-left">Available</th>
                            <th class="px-4 py-2 text-left">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($item = $menu_result->fetch_assoc()): ?>
                            <tr class="border-b hover:bg-gray-50">
                                <td class="px-4 py-3 font-semibold"><?php echo htmlspecialchars($item['name']); ?></td>
                                <td class="px-4 py-3">
                                    <span class="px-2 py-1 bg-blue-100 text-blue-800 rounded text-xs font-semibold">
                                        <?php echo htmlspecialchars($item['category']); ?>
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-sm"><?php echo htmlspecialchars(substr($item['description'], 0, 50)) . '...'; ?></td>
                                <td class="px-4 py-3 font-semibold">₱<?php echo number_format($item['price'], 2); ?></td>
                                <td class="px-4 py-3 text-sm text-gray-600"><?php echo htmlspecialchars($item['image']); ?></td>
                                <td class="px-4 py-3">
                                    <span class="px-2 py-1 rounded text-xs font-semibold
                                        <?php echo $item['available'] ? 'bg-green-200 text-green-800' : 'bg-red-200 text-red-800'; ?>">
                                        <?php echo $item['available'] ? 'Yes' : 'No'; ?>
                                    </span>
                                </td>
                                <td class="px-4 py-3">
                                    <div class="flex gap-2">
                                        <button onclick="editItem(<?php echo htmlspecialchars(json_encode($item)); ?>)" class="bg-yellow-500 hover:bg-yellow-600 text-white text-xs px-3 py-1 rounded transition">
                                            Edit
                                        </button>
                                        
                                        <form method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this item?');">
                                            <input type="hidden" name="item_id" value="<?php echo $item['id']; ?>">
                                            <button type="submit" name="delete_item" class="bg-red-500 hover:bg-red-600 text-white text-xs px-3 py-1 rounded transition">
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
            <h2 class="text-2xl font-semibold mb-4">Add New Menu Item</h2>
            <form method="POST" enctype="multipart/form-data" class="grid md:grid-cols-3 gap-4">
                <div>
                    <label class="block text-gray-700 mb-2">Item Name *</label>
                    <input type="text" name="name" required class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                
                <div>
                    <label class="block text-gray-700 mb-2">Category *</label>
                    <input type="text" name="category" required list="categories" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <datalist id="categories">
                        <?php 
                        $categories_result->data_seek(0);
                        while ($cat = $categories_result->fetch_assoc()): 
                        ?>
                            <option value="<?php echo htmlspecialchars($cat['category']); ?>">
                        <?php endwhile; ?>
                    </datalist>
                </div>
                
                <div>
                    <label class="block text-gray-700 mb-2">Price (₱) *</label>
                    <input type="number" name="price" step="0.01" min="0" required class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                
                <div>
                    <label class="block text-gray-700 mb-2">Upload Image *</label>
                    <input type="file" name="image" accept="image/*" required class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                
                <div class="flex items-center">
                    <label class="flex items-center cursor-pointer">
                        <input type="checkbox" name="available" checked class="mr-2 w-5 h-5">
                        <span class="text-gray-700 font-semibold">Available</span>
                    </label>
                </div>
                
                <div></div>
                
                <div class="md:col-span-3">
                    <label class="block text-gray-700 mb-2">Description *</label>
                    <textarea name="description" rows="2" required class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"></textarea>
                </div>
                
                <div class="md:col-span-3 flex gap-2">
                    <button type="submit" name="add_item" class="bg-purple-600 hover:bg-purple-700 text-white font-bold py-2 px-6 rounded-lg transition">
                        Add Menu Item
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
            <h2 class="text-2xl font-semibold mb-4">Edit Menu Item</h2>
            <form method="POST" enctype="multipart/form-data" class="grid md:grid-cols-3 gap-4">
                <input type="hidden" name="item_id" id="edit_item_id">
                
                <div>
                    <label class="block text-gray-700 mb-2">Item Name *</label>
                    <input type="text" name="name" id="edit_name" required class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                
                <div>
                    <label class="block text-gray-700 mb-2">Category *</label>
                    <input type="text" name="category" id="edit_category" required list="categories" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                
                <div>
                    <label class="block text-gray-700 mb-2">Price (₱) *</label>
                    <input type="number" name="price" id="edit_price" step="0.01" min="0" required class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                
                <div>
                    <label class="block text-gray-700 mb-2">Upload New Image (optional)</label>
                    <input type="file" name="image" id="edit_image" accept="image/*" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <input type="hidden" name="current_image" id="edit_current_image">
                    <small class="text-gray-600">Current: <span id="edit_image_name"></span></small>
                </div>
                
                <div class="flex items-center">
                    <label class="flex items-center cursor-pointer">
                        <input type="checkbox" name="available" id="edit_available" class="mr-2 w-5 h-5">
                        <span class="text-gray-700 font-semibold">Available</span>
                    </label>
                </div>
                
                <div></div>
                
                <div class="md:col-span-3">
                    <label class="block text-gray-700 mb-2">Description *</label>
                    <textarea name="description" id="edit_description" rows="3" required class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"></textarea>
                </div>
                
                <div class="md:col-span-3 flex gap-2">
                    <button type="submit" name="update_item" class="bg-purple-600 hover:bg-purple-700 text-white font-bold py-2 px-6 rounded-lg transition">
                        Update Item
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

        function editItem(item) {
            document.getElementById('edit_item_id').value = item.id;
            document.getElementById('edit_name').value = item.name;
            document.getElementById('edit_category').value = item.category;
            document.getElementById('edit_price').value = item.price;
            document.getElementById('edit_current_image').value = item.image;
            document.getElementById('edit_image_name').textContent = item.image;
            document.getElementById('edit_description').value = item.description;
            document.getElementById('edit_available').checked = item.available == 1;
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
