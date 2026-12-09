CREATE DATABASE IF NOT EXISTS vehicle_rental_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE vehicle_rental_db;

CREATE TABLE IF NOT EXISTS rentals (
    id INT AUTO_INCREMENT PRIMARY KEY,
    customer_name VARCHAR(100) NOT NULL,
    vehicle_plate VARCHAR(20) NOT NULL,
    rental_start DATE NOT NULL,
    return_date DATE NOT NULL
);

INSERT INTO rentals (customer_name, vehicle_plate, rental_start, return_date) VALUES
('Alvin Dumama', 'MAA-4821', '2026-11-10', '2026-11-13'),
('Saira Benito', 'MAB-7319', '2026-11-15', '2026-11-18'),
('Dennis Guiani', 'MAC-2094', '2026-11-20', '2026-11-22');
