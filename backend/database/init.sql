-- Database initialization for FreedHome Booking System
USE freedhome_db;

-- Create bookings table
CREATE TABLE IF NOT EXISTS `bookings` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `email` varchar(255) NOT NULL,
  `date` datetime NOT NULL,
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_date` (`date`),
  KEY `idx_email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insert some sample data
INSERT INTO `bookings` (`name`, `email`, `date`) VALUES
('Mario Rossi', 'mario.rossi@example.com', '2025-10-15 10:00:00'),
('Giulia Bianchi', 'giulia.bianchi@example.com', '2025-10-16 14:30:00'),
('Luca Verdi', 'luca.verdi@example.com', '2025-10-17 09:15:00'); 