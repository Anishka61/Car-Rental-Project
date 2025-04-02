-- Create the database
CREATE DATABASE IF NOT EXISTS carocrate;
USE carocrate;

-- Users table
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    is_admin BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Brands table
CREATE TABLE IF NOT EXISTS brands (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    slug VARCHAR(255) NOT NULL UNIQUE,
    description TEXT,
    logo VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Car models table
CREATE TABLE IF NOT EXISTS car_models (
    id INT AUTO_INCREMENT PRIMARY KEY,
    brand_id INT NOT NULL,
    name VARCHAR(255) NOT NULL,
    slug VARCHAR(255) NOT NULL UNIQUE,
    type VARCHAR(50) NOT NULL, -- Sedan, SUV, etc.
    price DECIMAL(12, 2) NOT NULL,
    price_category ENUM('low', 'medium', 'high') NOT NULL,
    engine VARCHAR(255),
    power VARCHAR(255),
    torque VARCHAR(255),
    transmission VARCHAR(255),
    dimensions VARCHAR(255),
    features TEXT,
    description TEXT,
    image VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (brand_id) REFERENCES brands(id) ON DELETE CASCADE
);

-- Car listings table (for user car sales)
CREATE TABLE IF NOT EXISTS car_listings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    make VARCHAR(255) NOT NULL,
    model VARCHAR(255) NOT NULL,
    year INT NOT NULL,
    mileage INT NOT NULL,
    engine VARCHAR(255),
    transmission VARCHAR(255),
    color VARCHAR(255),
    seats INT NOT NULL,
    fuel_type VARCHAR(255),
    price DECIMAL(12, 2) NOT NULL,
    contact VARCHAR(255) NOT NULL,
    description TEXT,
    status ENUM('pending', 'approved', 'rejected', 'sold') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Car images table
CREATE TABLE IF NOT EXISTS car_images (
    id INT AUTO_INCREMENT PRIMARY KEY,
    car_listing_id INT NOT NULL,
    image_path VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (car_listing_id) REFERENCES car_listings(id) ON DELETE CASCADE
);

-- Car features junction table
CREATE TABLE IF NOT EXISTS car_features (
    car_listing_id INT NOT NULL,
    feature VARCHAR(255) NOT NULL,
    PRIMARY KEY (car_listing_id, feature),
    FOREIGN KEY (car_listing_id) REFERENCES car_listings(id) ON DELETE CASCADE
);

-- Insert some sample brands
INSERT INTO brands (name, slug, description, logo) VALUES
('Maruti Suzuki', 'maruti-suzuki', 'India\'s largest car manufacturer', 'suzukilogo.jpg'),
('Hyundai', 'hyundai', 'Leading Korean automobile manufacturer', 'hyundailogo.jpg'),
('Tata', 'tata', 'Indian multinational automotive manufacturing company', 'tatalogo.jpg'),
('Toyota', 'toyota', 'Japanese multinational automotive manufacturer', 'toyatalogo.jpg'),
('Honda', 'honda', 'Japanese public multinational conglomerate manufacturer', 'hondalogo.jpg'),
('Kia', 'kia', 'South Korean multinational automotive manufacturer', 'kia.jpg'),
('MG', 'mg', 'British automotive marque', 'mglogo.jpg'),
('Mahindra', 'mahindra', 'Indian multinational vehicle manufacturer', 'mahindralogo.jpg'),
('Nissan', 'nissan', 'Japanese multinational automobile manufacturer', 'nissan.jpg'),
('Citroen', 'citroen', 'French automobile manufacturer', 'citroen.jpg'),
('Skoda', 'skoda', 'Czech automobile manufacturer', 'skoda.jpg'),
('Volkswagen', 'volkswagen', 'German motor vehicle manufacturer', 'volkswagan.jpg'),
('Jeep', 'jeep', 'American automobile marque', 'jeeplogo.jpg'),
('Renault', 'renault', 'French multinational automobile manufacturer', 'renault.jpg'),
('BMW', 'bmw', 'German multinational manufacturer of luxury vehicles', 'bmwlogo.jpg'),
('Mercedes', 'mercedes', 'German luxury and commercial vehicle automotive brand', 'mercedes.jpg'),
('Audi', 'audi', 'German luxury vehicle manufacturer', 'audi.jpg'),
('Land Rover', 'landrover', 'British brand of predominantly four-wheel drive, off-road vehicles', 'landrover.jpg'),
('Jaguar', 'jaguar', 'British luxury vehicle manufacturer', 'jaguar.jpg'),
('Bentley', 'bentley', 'British manufacturer and marketer of luxury cars', 'bentlylogo.jpg'),
('Lexus', 'lexus', 'Luxury vehicle division of the Japanese automaker Toyota', 'lexus.jpg'),
('Rolls-Royce', 'rolls-royce', 'British luxury automobile maker', 'rollsroyce.jpg'),
('Lamborghini', 'lamborghini', 'Italian brand and manufacturer of luxury sports cars', 'lamborghini.jpg'),
('Ferrari', 'ferrari', 'Italian luxury sports car manufacturer', 'ferrari.jpg');

-- Insert admin user
INSERT INTO users (name, email, password, is_admin) VALUES
('Admin', 'admin@carocrate.com', '$2y$10$GtlYy4PxVYgY7vp1m/XeqeQ/O7lVMRKYKLGIx5oJK.0LHcGMQXhi6', 1);
-- Note: The password is 'admin123' - for development only, change in production

-- Create necessary database indexes for performance
CREATE INDEX idx_car_models_brand_id ON car_models(brand_id);
CREATE INDEX idx_car_listings_user_id ON car_listings(user_id);
CREATE INDEX idx_car_images_car_listing_id ON car_images(car_listing_id);
