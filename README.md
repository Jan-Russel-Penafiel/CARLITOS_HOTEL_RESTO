# Carlitos Hotel Management System

A comprehensive hotel management system built with PHP, MySQL, HTML, CSS (Tailwind CSS), and JavaScript.

## Features

### 1. Landing Page (index.php)
- Hotel information and about section
- Facilities showcase
- Contact information
- Responsive navigation

### 2. Booking Management (booking.php)
- **Create** new bookings
- **Read/View** all bookings
- **Update** existing bookings
- **Delete** bookings
- **Check-in** functionality
- **Check-out** functionality
- Total amount calculation
- Guest information management

### 3. Rooms (rooms.php)
- Display room pictures
- Show room prices
- Room capacity information
- Room status (available/occupied/maintenance)
- Detailed amenities list
- Direct booking links

### 4. Restaurant Menu (restaurant.php)
- Menu items grouped by category
- Item descriptions and prices
- Availability status
- Restaurant hours
- Special features

## Installation

1. **Setup XAMPP**
   - Install XAMPP on your system
   - Start Apache and MySQL services

2. **Copy Files**
   - Copy the `hotel` folder to `C:\xampp\htdocs\`

3. **Initialize Database**
   - Open your browser and navigate to: `http://localhost/hotel/config/init_db.php`
   - This will create the database and tables automatically
   - Sample data will be inserted

4. **Access the System**
   - Home Page: `http://localhost/hotel/index.php`
   - Rooms: `http://localhost/hotel/rooms.php`
   - Booking: `http://localhost/hotel/booking.php`
   - Restaurant: `http://localhost/hotel/restaurant.php`

## Database Structure

### Tables:
- **rooms**: Room information (room number, type, capacity, price, status)
- **bookings**: Booking records (guest info, dates, status, amount)
- **menu_items**: Restaurant menu (items, categories, prices)

## Technologies Used

- **Backend**: PHP 7.4+
- **Database**: MySQL
- **Frontend**: HTML5, CSS3, JavaScript
- **CSS Framework**: Tailwind CSS (CDN)
- **Server**: Apache (XAMPP)

## Default Database Configuration

- Host: localhost
- Username: root
- Password: (empty)
- Database Name: carlitos_hotel

To modify these settings, edit `config/database.php`

## Features Breakdown

### Booking System CRUD Operations:
- ✅ Create new bookings with guest details
- ✅ View all bookings in a table
- ✅ Edit booking information
- ✅ Delete bookings
- ✅ Check-in guests (change status to "checked-in")
- ✅ Check-out guests (change status to "checked-out")
- ✅ Automatic total amount calculation based on dates

### Room Management:
- ✅ Display room images
- ✅ Show room prices per night
- ✅ Display room capacity
- ✅ Room status indicators
- ✅ Amenities listing

### Restaurant:
- ✅ Menu organized by categories
- ✅ Item prices displayed
- ✅ Item descriptions
- ✅ Restaurant operating hours

## License

This project is open source and available for educational purposes.

## Support

For any issues or questions, please contact the development team.

---

**Carlitos Hotel Management System** - Experience luxury through technology
