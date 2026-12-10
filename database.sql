CREATE DATABASE IF NOT EXISTS travel_package_db;
USE travel_package_db;

CREATE TABLE IF NOT EXISTS packages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    package_number VARCHAR(50) NOT NULL,
    package_name VARCHAR(100) NOT NULL,
    destination VARCHAR(100) NOT NULL,
    duration VARCHAR(50) NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    status ENUM('Available', 'Unavailable') DEFAULT 'Available'
);

INSERT INTO packages
(package_number, package_name, destination, duration, price, status)
VALUES
('TP001', 'Beach Getaway', 'Boracay', '3 Days / 2 Nights', 5000.00, 'Available'),
('TP002', 'Mountain Adventure', 'Baguio', '2 Days / 1 Night', 3500.00, 'Available'),
('TP003', 'Island Hopping', 'Palawan', '4 Days / 3 Nights', 8500.00, 'Unavailable');