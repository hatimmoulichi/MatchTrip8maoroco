CREATE DATABASE IF NOT EXISTS matchtrip_morocco CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE matchtrip_morocco;

DROP TABLE IF EXISTS bookings, trips, matches, users;

CREATE TABLE users(
 id INT AUTO_INCREMENT PRIMARY KEY,
 name VARCHAR(100) NOT NULL,
 email VARCHAR(150) NOT NULL UNIQUE,
 password VARCHAR(255) NOT NULL,
 phone VARCHAR(30),
 role ENUM('client','admin') DEFAULT 'client',
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE matches(
 id INT AUTO_INCREMENT PRIMARY KEY,
 home_team VARCHAR(100) NOT NULL,
 away_team VARCHAR(100) NOT NULL,
 stadium VARCHAR(150),
 city VARCHAR(100) NOT NULL,
 match_date DATETIME NOT NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE trips(
 id INT AUTO_INCREMENT PRIMARY KEY,
 match_id INT NOT NULL,
 departure_city VARCHAR(100) NOT NULL,
 arrival_city VARCHAR(100) NOT NULL,
 departure_time DATETIME NOT NULL,
 return_time DATETIME NULL,
 price DECIMAL(10,2) NOT NULL,
 seats_total INT NOT NULL DEFAULT 50,
 seats_available INT NOT NULL DEFAULT 50,
 bus_number VARCHAR(30),
 status ENUM('open','full','cancelled','completed') DEFAULT 'open',
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 FOREIGN KEY(match_id) REFERENCES matches(id) ON DELETE CASCADE
);

CREATE TABLE bookings(
 id INT AUTO_INCREMENT PRIMARY KEY,
 booking_code VARCHAR(30) NOT NULL UNIQUE,
 user_id INT NOT NULL,
 trip_id INT NOT NULL,
 seats INT NOT NULL DEFAULT 1,
 passenger_name VARCHAR(120) NOT NULL,
 passenger_phone VARCHAR(30),
 total_price DECIMAL(10,2) NOT NULL,
 status ENUM('pending','confirmed','cancelled','completed') DEFAULT 'pending',
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 FOREIGN KEY(user_id) REFERENCES users(id) ON DELETE CASCADE,
 FOREIGN KEY(trip_id) REFERENCES trips(id) ON DELETE CASCADE
);

INSERT INTO users(name,email,password,phone,role) VALUES
('Admin MatchTrip','admin@matchtrip.ma',SHA2('Admin1234',256),'0600000000','admin'),
('Client Demo','client@matchtrip.ma',SHA2('Client1234',256),'0611111111','client');

INSERT INTO matches(home_team,away_team,stadium,city,match_date) VALUES
('MAS Fès','Wydad AC','Complexe Sportif de Fès','Fès','2026-09-05 20:00:00'),
('Raja CA','FAR Rabat','Stade Mohammed V','Casablanca','2026-09-12 20:30:00'),
('Marrakech FC','MAS Fès','Grand Stade de Marrakech','Marrakech','2026-09-20 19:00:00');

INSERT INTO trips(match_id,departure_city,arrival_city,departure_time,return_time,price,seats_total,seats_available,bus_number) VALUES
(1,'Casablanca','Fès','2026-09-05 13:00:00','2026-09-06 01:00:00',120,50,50,'BUS-101'),
(1,'Rabat','Fès','2026-09-05 14:00:00','2026-09-06 01:00:00',100,50,50,'BUS-102'),
(2,'Fès','Casablanca','2026-09-12 12:00:00','2026-09-13 02:00:00',130,50,50,'BUS-201'),
(3,'Fès','Marrakech','2026-09-20 10:00:00','2026-09-21 02:00:00',180,50,50,'BUS-301');
