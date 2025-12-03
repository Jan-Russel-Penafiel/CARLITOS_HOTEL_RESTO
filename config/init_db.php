<?php
require_once 'database.php';

// Initialize database
initDatabase();

$conn = getConnection();

// Create rooms table
$sql = "CREATE TABLE IF NOT EXISTS rooms (
    id INT AUTO_INCREMENT PRIMARY KEY,
    room_number VARCHAR(10) UNIQUE NOT NULL,
    room_type VARCHAR(50) NOT NULL,
    capacity INT NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    image VARCHAR(255),
    description TEXT,
    status ENUM('available', 'occupied', 'maintenance') DEFAULT 'available',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

if ($conn->query($sql) === TRUE) {
    echo "Rooms table created successfully<br>";
} else {
    echo "Error creating rooms table: " . $conn->error . "<br>";
}

// Create bookings table
$sql = "CREATE TABLE IF NOT EXISTS bookings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    guest_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    room_id INT NOT NULL,
    check_in DATE NOT NULL,
    check_out DATE NOT NULL,
    guests INT NOT NULL,
    total_amount DECIMAL(10,2) NOT NULL,
    status ENUM('pending', 'confirmed', 'checked-in', 'checked-out', 'cancelled') DEFAULT 'pending',
    special_requests TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (room_id) REFERENCES rooms(id)
)";

if ($conn->query($sql) === TRUE) {
    echo "Bookings table created successfully<br>";
} else {
    echo "Error creating bookings table: " . $conn->error . "<br>";
}

// Create restaurant menu table
$sql = "CREATE TABLE IF NOT EXISTS menu_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    category VARCHAR(50) NOT NULL,
    description TEXT,
    price DECIMAL(10,2) NOT NULL,
    image VARCHAR(255),
    available BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

if ($conn->query($sql) === TRUE) {
    echo "Menu items table created successfully<br>";
} else {
    echo "Error creating menu items table: " . $conn->error . "<br>";
}

// Insert sample rooms
$rooms = [
    ['101', 'Standard Single', 1, 80.00, 'room1.jpg', 'Cozy single room with comfortable bed and basic amenities'],
    ['102', 'Standard Double', 2, 120.00, 'room2.jpg', 'Spacious double room with queen-size bed'],
    ['201', 'Deluxe Suite', 3, 200.00, 'room3.jpg', 'Luxurious suite with separate living area and premium amenities'],
    ['202', 'Family Room', 4, 180.00, 'room4.jpg', 'Large family room with two double beds'],
    ['301', 'Presidential Suite', 4, 350.00, 'room5.jpg', 'Our finest suite with breathtaking views and exclusive services'],
    ['302', 'Executive Room', 2, 150.00, 'room6.jpg', 'Modern executive room perfect for business travelers']
];

$stmt = $conn->prepare("INSERT IGNORE INTO rooms (room_number, room_type, capacity, price, image, description) VALUES (?, ?, ?, ?, ?, ?)");

foreach ($rooms as $room) {
    $stmt->bind_param("ssiiss", $room[0], $room[1], $room[2], $room[3], $room[4], $room[5]);
    $stmt->execute();
}

echo "Sample rooms inserted<br>";

// Insert sample menu items
$menuItems = [
    ['Classic Breakfast', 'Breakfast', 'Eggs, bacon, toast, and coffee', 12.99, 'breakfast.jpg'],
    ['Continental Breakfast', 'Breakfast', 'Pastries, fruits, yogurt, and juice', 9.99, 'continental.jpg'],
    ['Grilled Steak', 'Main Course', 'Premium ribeye steak with vegetables', 28.99, 'steak.jpg'],
    ['Chicken Alfredo', 'Main Course', 'Creamy pasta with grilled chicken', 18.99, 'alfredo.jpg'],
    ['Caesar Salad', 'Appetizer', 'Fresh romaine lettuce with Caesar dressing', 8.99, 'salad.jpg'],
    ['Seafood Platter', 'Main Course', 'Fresh seafood selection with garlic butter', 32.99, 'seafood.jpg'],
    ['Chocolate Cake', 'Dessert', 'Rich chocolate cake with vanilla ice cream', 7.99, 'cake.jpg'],
    ['Fresh Fruit Bowl', 'Dessert', 'Seasonal fresh fruits', 6.99, 'fruits.jpg'],
    ['House Wine', 'Beverages', 'Red or white wine selection', 8.99, 'wine.jpg'],
    ['Fresh Juice', 'Beverages', 'Orange, apple, or mixed berries', 4.99, 'juice.jpg']
];

$stmt = $conn->prepare("INSERT IGNORE INTO menu_items (name, category, description, price, image) VALUES (?, ?, ?, ?, ?)");

foreach ($menuItems as $item) {
    $stmt->bind_param("sssds", $item[0], $item[1], $item[2], $item[3], $item[4]);
    $stmt->execute();
}

echo "Sample menu items inserted<br>";

$stmt->close();
$conn->close();

echo "<br>Database initialization complete!";
?>
