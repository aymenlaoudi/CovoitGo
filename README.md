# CovoitGo 🚗

CovoitGo is a simple carpooling web application built with **PHP**, **MySQL (MySQLi)** and **Docker**.  
It allows users to search for rides, book seats, publish trips as a driver, and leave reviews.

---

## Features

- **Visitor**
  - Search for trips by city, date, price, and seats
  - View trip details and reviews
  - Register a new account
  - Log in

- **Passenger**
  - Book a trip and choose the number of seats
  - View "My Reservations"
  - Leave a review after a confirmed trip that has passed
  - Log out

- **Driver**
  - Publish a new trip
  - Edit or delete their own trips
  - View received reservations
  - Change reservation status (`pending`, `confirmed`, `cancelled`)
  - Log out

---

## Project Structure

```text
CovoitGo/
├── index.php                  # Router + shared layout (navbar, footer, toast)
├── style.css                  # Custom CSS
├── Dockerfile                 # PHP 8.2 + Apache + MySQLi extension
├── docker-compose.yml         # MySQL + phpMyAdmin + PHP services
├── co_data.sql                # Database schema + test data
├── config/
│   └── db.php                 # MySQLi connection (uses environment variables)
├── pages/                     # Frontend (display + simple SELECT queries)
│   ├── data.php               # Shared helper functions
│   ├── home.php               # Home page
│   ├── trips.php              # Search page
│   ├── trip_details.php       # Trip details + booking + review forms
│   ├── passenger_dashboard.php# Passenger reservations
│   ├── driver_dashboard.php   # Driver trips + received reservations
│   ├── login.php              # Login form
│   ├── register.php           # Register form
│   └── logout.php             # Destroys session
└── traitements/               # Backend (form processing)
    ├── login.php
    ├── register.php
    ├── logout.php
    ├── search-ride.php
    ├── reserve-ride.php
    ├── review.php
    ├── publish-trip.php
    ├── modify-trip.php
    ├── delete-trip.php
    └── reservation_status.php