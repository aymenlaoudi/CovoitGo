# CovoitGo

CovoitGo is a carpooling web application I built to practice PHP, MySQL, MySQLi and Docker.  
Users can search for trips, book seats, publish rides as drivers, and leave reviews after travelling.

The project is fully dockerized: one container for MySQL, one for phpMyAdmin, and one for PHP + Apache.

---

## Technologies utilisées
 
- **PHP** : développement Back-End
- **MySQL** : base de données relationnelle
- **MySQLi** : connexion et requêtes préparées entre PHP et MySQL
- **HTML / CSS** : interface, à partir d'un template gratuit
- **Apache** : serveur web
- **Docker et Docker Compose** : exécution du projet dans des conteneurs
- **phpMyAdmin** : gestion de la base de données
- **Git et GitHub** : gestion de versions et partage du code
 

## What the app can do

The app has 3 kinds of users:

**Visitor (not logged in)**
- Search trips by departure city, destination, date, max price, and minimum seats
- View trip details and existing reviews
- Register a new account
- Log in

**Passenger**
- Book a trip and choose how many seats they want
- See all their bookings in "My Reservations"
- Leave a review only if the reservation is confirmed and the trip date has passed
- Log out

**Driver**
- Publish new trips
- Edit or delete their own trips
- See reservations received on their trips
- Change reservation status: pending / confirmed / cancelled
- Log out

---

## Project rules

These rules are enforced in the backend code:

- A driver cannot book their own trip.
- A passenger cannot book more seats than are currently available.
- A passenger cannot have two active bookings on the same trip.
- A review is only allowed if the reservation is `confirmed` and the trip date is in the past.
- Only the driver who published a trip can edit or delete it.
- Only the driver who owns the trip can change a reservation status.
- Passengers cannot open the driver dashboard, and drivers cannot open the passenger dashboard.

---
