-- Create customers table
CREATE TABLE IF NOT EXISTS customers (
    customer_id INT PRIMARY KEY AUTO_INCREMENT,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Create reservations table
CREATE TABLE IF NOT EXISTS reservations (
    reservation_id INT PRIMARY KEY AUTO_INCREMENT,
    customer_id INT NOT NULL,
    room_type ENUM('Single', 'Double', 'Deluxe') NOT NULL,
    room_preference ENUM('No Preference', 'Non Smoking', 'Smoking') NOT NULL,
    check_in_date DATE NOT NULL,
    check_out_date DATE NOT NULL,
    num_adults INT NOT NULL,
    num_children INT NOT NULL DEFAULT 0,
    special_requests TEXT,
    total_price DECIMAL(10, 2) NOT NULL,
    status ENUM('Pending', 'Confirmed', 'Cancelled') DEFAULT 'Pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (customer_id) REFERENCES customers(customer_id),
    CHECK (check_out_date > check_in_date),
    CHECK (num_adults > 0)
);

-- Create rooms table for inventory management
CREATE TABLE IF NOT EXISTS rooms (
    room_id INT PRIMARY KEY AUTO_INCREMENT,
    room_number VARCHAR(10) NOT NULL UNIQUE,
    room_type ENUM('Single', 'Double', 'Deluxe') NOT NULL,
    room_preference ENUM('No Preference', 'Non Smoking', 'Smoking') NOT NULL,
    price_per_night DECIMAL(10, 2) NOT NULL,
    max_occupancy INT NOT NULL,
    status ENUM('Available', 'Occupied', 'Maintenance') DEFAULT 'Available',
    UNIQUE (room_number)
);

-- Create room availability table to track bookings
CREATE TABLE IF NOT EXISTS room_availability (
    availability_id INT PRIMARY KEY AUTO_INCREMENT,
    room_id INT NOT NULL,
    reservation_id INT NOT NULL,
    check_in_date DATE NOT NULL,
    check_out_date DATE NOT NULL,
    FOREIGN KEY (room_id) REFERENCES rooms(room_id),
    FOREIGN KEY (reservation_id) REFERENCES reservations(reservation_id)
);

-- Insert initial room types and prices
INSERT INTO rooms (room_number, room_type, room_preference, price_per_night, max_occupancy) VALUES
('101', 'Single', 'Non Smoking', 250.00, 2),
('102', 'Single', 'Smoking', 250.00, 2),
('201', 'Double', 'Non Smoking', 400.00, 4),
('202', 'Double', 'Smoking', 400.00, 4),
('301', 'Deluxe', 'Non Smoking', 650.00, 6),
('302', 'Deluxe', 'Non Smoking', 650.00, 6);

-- Create indexes for better query performance
CREATE INDEX idx_reservations_dates ON reservations(check_in_date, check_out_date);
CREATE INDEX idx_room_availability_dates ON room_availability(check_in_date, check_out_date);
CREATE INDEX idx_customer_email ON customers(email);
