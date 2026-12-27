<?php
// =====================================================
// pages/driver_dashboard.php — Driver dashboard (Interface)
// =====================================================

require_login();
global $conn;
$userId = current_user_id();

// Only Drivers can access
$user = get_user($userId);
if ($user['type'] !== 'Conducteur') {
    $_SESSION['toast'] = 'Access denied. Only drivers can view this page.';
    redirect('index.php?page=passenger-dashboard');
}

// Load trip if editing
$editTrip = null;
if (!empty($_GET['edit'])) {
    $editId = (int)$_GET['edit'];
    $stmt = $conn->prepare("SELECT * FROM trips WHERE id_trip = ? AND driver_id = ?");
    $stmt->bind_param('ii', $editId, $userId);
    $stmt->execute();
    $editTrip = $stmt->get_result()->fetch_assoc();
    $stmt->close();
}

// My trips with used seats
$stmt = $conn->prepare(
    "SELECT t.*,
            (SELECT COUNT(*) FROM reservations r
             WHERE r.trip_id = t.id_trip AND r.status <> 'cancelled') AS used
     FROM trips t
     WHERE t.driver_id = ?
     ORDER BY t.date DESC"
);
$stmt->bind_param('i', $userId);
$stmt->execute();
$result = $stmt->get_result();
$trips = [];
while ($row = $result->fetch_assoc()) {
    $trips[] = $row;
}
$stmt->close();

// Reservations received
$stmt = $conn->prepare(
    "SELECT r.id_reservation, r.status, r.date,
            u.name AS passenger_name, t.departure, t.destination
     FROM reservations r
     JOIN trips t ON t.id_trip = r.trip_id
     JOIN users u ON u.id_user = r.user_id
     WHERE t.driver_id = ?
     ORDER BY r.date DESC"
);
$stmt->bind_param('i', $userId);
$stmt->execute();
$result = $stmt->get_result();
$received = [];
while ($row = $result->fetch_assoc()) {
    $received[] = $row;
}
$stmt->close();
?>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
  <h1 class="text-2xl md:text-3xl font-bold text-gray-900 mb-6">Driver Dashboard</h1>

  <!-- Publish / edit form -->
  <form method="post" action="<?= $editTrip ? 'traitements/modify-trip.php' : 'traitements/publish-trip.php' ?>" class="bg-white rounded-2xl card-shadow p-6 border border-gray-100 mb-10 space-y-4">
    <h2 class="font-semibold text-gray-900"><?= $editTrip ? 'Edit Trip' : 'Publish a Trip' ?></h2>

    <?php if ($editTrip): ?>
      <input type="hidden" name="id" value="<?= (int)$editTrip['id_trip'] ?>">
    <?php endif; ?>

    <div class="grid sm:grid-cols-3 gap-4">
      <input name="departure"       required placeholder="Departure" value="<?= e($editTrip['departure'] ?? '') ?>"       class="bg-gray-bg border border-gray-200 rounded-xl px-4 py-3 text-sm">
      <input name="destination"     required placeholder="Destination" value="<?= e($editTrip['destination'] ?? '') ?>"   class="bg-gray-bg border border-gray-200 rounded-xl px-4 py-3 text-sm">
      <input type="date"   name="date" required value="<?= e($editTrip['date'] ?? '') ?>"                                class="bg-gray-bg border border-gray-200 rounded-xl px-4 py-3 text-sm">
      <input type="time"   name="depart_time" required value="<?= e($editTrip['depart_time'] ?? '') ?>"                  class="bg-gray-bg border border-gray-200 rounded-xl px-4 py-3 text-sm">
      <input type="number" step="0.01" name="price" required placeholder="Price MAD" value="<?= e($editTrip['price'] ?? '') ?>" class="bg-gray-bg border border-gray-200 rounded-xl px-4 py-3 text-sm">
      <input type="number" name="available_seats" required placeholder="Seats" value="<?= e($editTrip['available_seats'] ?? '') ?>" class="bg-gray-bg border border-gray-200 rounded-xl px-4 py-3 text-sm">
    </div>

    <button type="submit" class="bg-primary text-white font-semibold px-5 py-2.5 rounded-xl"><?= $editTrip ? 'Save Changes' : 'Publish Trip' ?></button>
    <?php if ($editTrip): ?>
      <a href="index.php?page=driver-dashboard" class="text-sm text-gray-500 ml-3">Cancel</a>
    <?php endif; ?>
  </form>

  <!-- My Trips -->
  <h2 class="text-lg font-bold text-gray-900 mb-4">My Trips</h2>
  <?php if (empty($trips)): ?>
    <p class="text-sm text-gray-500 mb-10">You have no trips yet.</p>
  <?php else: ?>
    <div class="space-y-3 mb-10">
      <?php foreach ($trips as $trip): ?>
        <?php $remaining = (int)$trip['available_seats'] - (int)$trip['used']; ?>
        <div class="bg-white rounded-2xl card-shadow p-5 border border-gray-100 flex items-center justify-between">
          <div>
            <p class="font-semibold text-gray-900"><?= e($trip['departure']) ?> → <?= e($trip['destination']) ?></p>
            <p class="text-sm text-gray-500"><?= formatDate($trip['date']) ?> · <?= formatTime($trip['depart_time']) ?></p>
            <p class="text-xs text-gray-400 mt-1"><?= $remaining ?> seat(s) left · <?= e($trip['price']) ?> MAD</p>
          </div>
          <div class="flex gap-2">
            <a href="index.php?page=driver-dashboard&edit=<?= (int)$trip['id_trip'] ?>" class="bg-gray-bg text-gray-700 text-sm font-semibold px-4 py-2 rounded-xl">Edit</a>
            <form method="post" action="traitements/delete-trip.php" onsubmit="return confirm('Delete this trip?');">
              <input type="hidden" name="id" value="<?= (int)$trip['id_trip'] ?>">
              <button class="bg-red-50 text-red-700 text-sm font-semibold px-4 py-2 rounded-xl">Delete</button>
            </form>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>

  <!-- Reservations Received -->
  <h2 class="text-lg font-bold text-gray-900 mb-4">Reservations Received</h2>
  <?php if (empty($received)): ?>
    <p class="text-sm text-gray-500">No reservations yet.</p>
  <?php else: ?>
    <div class="space-y-3">
      <?php foreach ($received as $res): ?>
        <div class="bg-white rounded-2xl card-shadow p-5 border border-gray-100 flex items-center justify-between">
          <div>
            <p class="font-semibold text-gray-900"><?= e($res['passenger_name']) ?> — <?= e($res['departure']) ?> → <?= e($res['destination']) ?></p>
            <p class="text-sm text-gray-500">Booked <?= formatDate($res['date']) ?></p>
          </div>
          <form method="post" action="traitements/reservation_status.php" class="flex items-center gap-2">
            <input type="hidden" name="id" value="<?= (int)$res['id_reservation'] ?>">
            <select name="status" class="bg-gray-bg border border-gray-200 rounded-xl px-3 py-2 text-sm">
              <option value="pending"   <?= $res['status'] === 'pending'   ? 'selected' : '' ?>>Pending</option>
              <option value="confirmed" <?= $res['status'] === 'confirmed' ? 'selected' : '' ?>>Confirmed</option>
              <option value="cancelled" <?= $res['status'] === 'cancelled' ? 'selected' : '' ?>>Cancelled</option>
            </select>
            <button class="bg-primary text-white text-sm font-semibold px-4 py-2 rounded-xl">Save</button>
          </form>
        </div>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
</div>