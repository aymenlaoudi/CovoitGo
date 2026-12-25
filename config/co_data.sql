CREATE DATABASE CovoitGo;
USE CovoitGo;
CREATE TABLE users(
    id_user INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) NOT NULL,
    email VARCHAR(50) NOT NULL,
    phone VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(50) NOT NULL,
    type ENUM ('Passager','Conducteur') NOT NULL
    );

CREATE TABLE trips(
    id_trip INT AUTO_INCREMENT PRIMARY KEY,
    departure VARCHAR(50) NOT NULL,
    destination VARCHAR(50) NOT NULL,
    date DATE NOT NULL,
    depart_time VARCHAR(10) NOT NULL,
    price DECIMAL NOT NULL,
    available_seats INT NOT NULL );

CREATE TABLE reservations ( 
    id_reservation INT AUTO_INCREMENT PRIMARY KEY, 
    user_id INT NOT NULL,
    trip_id INT NOT NULL,
    status ENUM ('pending','confirmed','cancelled') DEFAULT 'pending',
    date DATE NOT NULL , FOREIGN KEY (user_id) REFERENCES users(id_user) ON DELETE CASCADE ,
    FOREIGN KEY (trip_id) REFERENCES trips(id_trip) ON DELETE CASCADE
    );

CREATE TABLE reviews (
    id_review INT AUTO_INCREMENT PRIMARY KEY,
    reservation_id INT NOT NULL,
    comment TEXT,
    created_at TIMESTAMP,
    FOREIGN KEY (reservation_id) REFERENCES reservations(id_reservation) ON DELETE CASCADE
    );

show tables;
