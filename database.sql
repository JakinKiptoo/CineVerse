-- Create the CineVerse database
CREATE DATABASE cineverse;

-- Select the database
USE cineverse;

-- Create the bookings table
CREATE TABLE bookings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    fullname VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    movie VARCHAR(100) NOT NULL,
    showdate DATE NOT NULL,
    tickets INT NOT NULL,
    booking_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);