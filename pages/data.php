<?php
session_start();
require_once __DIR__ . '/../config/db.php';

// Escape output to prevent XSS
function e($text) {
    return htmlspecialchars((string) $text, ENT_QUOTES, 'UTF-8');
}

function formatDate($date) {
    return date('D, M j, Y', strtotime($date));
}

function formatTime($time) {
    return date('g:i A', strtotime($time));
}

function is_logged_in() {
    return isset($_SESSION['id_user']);
}

function current_user_id() {
    return isset($_SESSION['id_user']) ? (int) $_SESSION['id_user'] : 0;
}

function redirect($url) {
    header('Location: ' . $url);
    exit;
}

function require_login() {
    if (!is_logged_in()) {
        redirect('index.php?page=login');
    }
}

// Fetch a single user by their ID
function get_user($id) {
    global $conn;
    $stmt = $conn->prepare("SELECT id_user, name, email, phone, type FROM users WHERE id_user = ?");
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $user = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    return $user ?: null;
}

// Get all distinct cities used in trips
function get_cities() {
    global $conn;

    $sql = "SELECT DISTINCT departure AS city FROM trips
            UNION
            SELECT DISTINCT destination FROM trips
            ORDER BY city";
    $result = $conn->query($sql);

    $cities = [];
    while ($row = $result->fetch_assoc()) {
        $cities[] = $row['city'];
    }
    return $cities;
}

// Fetch all trips (or filtered trips)
function get_trips($filters = []) {
    global $conn;

    $sql = "SELECT t.id_trip, t.driver_id, t.departure, t.destination, t.date,
                   t.depart_time, t.price, t.available_seats,
                   u.name AS driver_name
            FROM trips t
            JOIN users u ON u.id_user = t.driver_id
            WHERE 1=1";

    if (!empty($filters['from'])) {
        $from = $conn->real_escape_string($filters['from']);
        $sql .= " AND t.departure = '$from'";
    }

    if (!empty($filters['to'])) {
        $to = $conn->real_escape_string($filters['to']);
        $sql .= " AND t.destination = '$to'";
    }

    if (!empty($filters['date'])) {
        $date = $conn->real_escape_string($filters['date']);
        $sql .= " AND t.date = '$date'";
    }

    if (!empty($filters['price'])) {
        $price = (float) $filters['price'];
        $sql .= " AND t.price <= $price";
    }

    if (!empty($filters['seats'])) {
        $seats = (int) $filters['seats'];
        $sql .= " AND t.available_seats >= $seats";
    }

    $sql .= " ORDER BY t.date";

    $result = $conn->query($sql);
    $trips = [];

    while ($row = $result->fetch_assoc()) {
        $trips[$row['id_trip']] = $row;
    }

    return $trips;
}

// Fetch one trip by ID
function get_trip($id) {
    global $conn;

    $stmt = $conn->prepare(
        "SELECT t.*, u.name AS driver_name
         FROM trips t
         JOIN users u ON u.id_user = t.driver_id
         WHERE t.id_trip = ?"
    );
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $trip = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    return $trip ?: null;
}

// Fetch reviews for a specific trip
function get_trip_reviews($tripId) {
    global $conn;

    $stmt = $conn->prepare(
        "SELECT r.comment, r.created_at, u.name AS author_name
         FROM reviews r
         JOIN reservations res ON res.id_reservation = r.reservation_id
         JOIN users u ON u.id_user = res.user_id
         WHERE res.trip_id = ?
         ORDER BY r.created_at DESC"
    );
    $stmt->bind_param('i', $tripId);
    $stmt->execute();
    $result = $stmt->get_result();

    $reviews = [];
    while ($row = $result->fetch_assoc()) {
        $reviews[] = $row;
    }
    $stmt->close();

    return $reviews;
}

// Fetch the latest N reviews for the home page
function get_latest_reviews($limit = 3) {
    global $conn;

    $stmt = $conn->prepare(
        "SELECT r.comment, r.created_at, u.name AS author_name
         FROM reviews r
         JOIN reservations res ON res.id_reservation = r.reservation_id
         JOIN users u ON u.id_user = res.user_id
         ORDER BY r.created_at DESC
         LIMIT ?"
    );
    $stmt->bind_param('i', $limit);
    $stmt->execute();
    $result = $stmt->get_result();

    $reviews = [];
    while ($row = $result->fetch_assoc()) {
        $reviews[] = $row;
    }
    $stmt->close();

    return $reviews;
}

// Render a single trip card
function tripCard($id, $trip) {
    ?>
    <div class="bg-white rounded-2xl card-shadow p-5 border border-gray-100 hover-lift transition-all flex flex-col">
      <div class="flex items-start justify-between mb-4">
        <div class="flex items-center gap-3">
          <div class="w-11 h-11 rounded-full bg-primary-light flex items-center justify-center">
            <i data-lucide="user" class="w-5 h-5 text-primary"></i>
          </div>
          <div>
            <p class="font-semibold text-gray-900 text-sm"><?= e($trip['driver_name']) ?></p>
          </div>
        </div>
        <span class="bg-primary-light text-primary text-xs font-semibold px-2.5 py-1 rounded-lg"><?= e($trip['available_seats']) ?> seats</span>
      </div>
      <div class="flex items-center gap-2 mb-4">
        <div class="flex-1">
          <p class="text-xs text-gray-400">From</p>
          <p class="font-semibold text-gray-900 text-sm"><?= e($trip['departure']) ?></p>
        </div>
        <div class="text-gray-300"><i data-lucide="arrow-right" class="w-4 h-4"></i></div>
        <div class="flex-1 text-right">
          <p class="text-xs text-gray-400">To</p>
          <p class="font-semibold text-gray-900 text-sm"><?= e($trip['destination']) ?></p>
        </div>
      </div>
      <div class="flex items-center gap-4 text-xs text-gray-500 mb-4">
        <span class="flex items-center gap-1"><i data-lucide="calendar" class="w-3.5 h-3.5"></i> <?= formatDate($trip['date']) ?></span>
        <span class="flex items-center gap-1"><i data-lucide="clock" class="w-3.5 h-3.5"></i> <?= formatTime($trip['depart_time']) ?></span>
      </div>
      <div class="flex items-center justify-between pt-4 border-t border-gray-100 mt-auto">
        <div>
          <span class="text-lg font-bold text-primary"><?= e($trip['price']) ?></span>
          <span class="text-xs text-gray-400"> MAD / seat</span>
        </div>
        <a href="index.php?page=trip-details&id=<?= $id ?>" class="bg-primary text-white text-sm font-semibold px-4 py-2 rounded-xl">View Details</a>
      </div>
    </div>
    <?php
}