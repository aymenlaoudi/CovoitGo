<?php
$id   = (int)($_GET['id'] ?? 0);
$trip = get_trip($id);

if (!$trip) {
    echo '<div class="p-8 text-center text-gray-500">Trip not found.</div>';
    return;
}

$reviews    = get_trip_reviews($id);
$isDriver   = is_logged_in() && current_user_id() === (int)$trip['driver_id'];
$hasBooking = false;
$canReview  = false;

if (is_logged_in()) {
    global $conn;
    $stmt = $conn->prepare(
        "SELECT status FROM reservations
         WHERE user_id = ? AND trip_id = ? AND status <> 'cancelled'
         LIMIT 1"
    );
    $stmt->bind_param('ii', $_SESSION['id_user'], $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    $stmt->close();

    if ($row) {
        $hasBooking = true;
        if ($row['status'] === 'confirmed' && strtotime($trip['date']) < time()) {
            $canReview = true;
        }
    }
}
?>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
  <a href="index.php?page=search" class="text-sm text-gray-500 hover:text-primary flex items-center gap-1 mb-6 transition-all">
    <i data-lucide="arrow-left" class="w-4 h-4"></i> Back to search
  </a>

  <div class="grid lg:grid-cols-3 gap-8">
    <div class="lg:col-span-2 space-y-6">
      <div class="bg-white rounded-2xl card-shadow p-6 border border-gray-100">
        <div class="flex items-center justify-between mb-6">
          <div class="flex items-center gap-3">
            <div class="w-14 h-14 rounded-full bg-primary-light flex items-center justify-center">
              <i data-lucide="user" class="w-7 h-7 text-primary"></i>
            </div>
            <div>
              <p class="font-semibold text-gray-900"><?= e($trip['driver_name']) ?></p>
            </div>
          </div>
        </div>

        <div class="grid sm:grid-cols-2 gap-6">
          <div class="bg-gray-bg rounded-xl p-4">
            <p class="text-xs text-gray-400 mb-1">Departure</p>
            <p class="font-bold text-gray-900 text-lg"><?= e($trip['departure']) ?></p>
            <p class="text-sm text-gray-500 mt-1 flex items-center gap-1">
              <i data-lucide="calendar" class="w-3.5 h-3.5"></i> <?= formatDate($trip['date']) ?>
            </p>
            <p class="text-sm text-gray-500 flex items-center gap-1">
              <i data-lucide="clock" class="w-3.5 h-3.5"></i> <?= formatTime($trip['depart_time']) ?>
            </p>
          </div>
          <div class="bg-gray-bg rounded-xl p-4">
            <p class="text-xs text-gray-400 mb-1">Arrival</p>
            <p class="font-bold text-gray-900 text-lg"><?= e($trip['destination']) ?></p>
            <p class="text-sm text-gray-500 mt-1">Estimated arrival</p>
            <p class="text-sm text-gray-500">Same day</p>
          </div>
        </div>

        <div class="flex items-center justify-between mt-6 pt-6 border-t border-gray-100">
          <div>
            <span class="text-2xl font-bold text-primary"><?= e($trip['price']) ?></span>
            <span class="text-sm text-gray-400"> MAD / seat</span>
          </div>
        </div>
      </div>

      <div class="bg-white rounded-2xl card-shadow p-6 border border-gray-100">
        <h3 class="font-semibold text-gray-900 mb-4 flex items-center gap-2">
          <i data-lucide="message-square" class="w-4 h-4 text-primary"></i> Reviews (<?= count($reviews) ?>)
        </h3>
        <?php if (empty($reviews)): ?>
          <p class="text-sm text-gray-500">No reviews yet.</p>
        <?php else: ?>
          <div class="space-y-4">
            <?php foreach ($reviews as $review): ?>
              <div class="bg-gray-bg rounded-xl p-4">
                <div class="flex items-center gap-3 mb-2">
                  <div class="w-8 h-8 rounded-full bg-primary-light flex items-center justify-center">
                    <i data-lucide="user" class="w-4 h-4 text-primary"></i>
                  </div>
                  <div>
                    <p class="text-sm font-medium text-gray-900"><?= e($review['author_name']) ?></p>
                  </div>
                </div>
                <p class="text-sm text-gray-700"><?= e($review['comment']) ?></p>
              </div>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>
      </div>

      <?php if ($canReview): ?>
        <div class="bg-white rounded-2xl card-shadow p-6 border border-gray-100">
          <h3 class="font-semibold text-gray-900 mb-4">Leave a Review</h3>
          <form method="post" action="traitements/review.php" class="space-y-4">
            <input type="hidden" name="trip_id" value="<?= $id ?>">
            <div>
              <label class="text-sm text-gray-600 mb-1 block">Comment</label>
              <textarea name="comment" rows="3" required class="w-full bg-gray-bg border border-gray-200 rounded-xl px-4 py-3 text-sm"></textarea>
            </div>
            <button type="submit" class="bg-primary text-white font-semibold px-5 py-2.5 rounded-xl">Submit Review</button>
          </form>
        </div>
      <?php endif; ?>
    </div>

    <div class="lg:col-span-1">
      <div class="bg-white rounded-2xl card-shadow p-6 border border-gray-100 sticky top-24">
        <h3 class="font-semibold text-gray-900 mb-4">Book Your Seat</h3>

        <?php if (!is_logged_in()): ?>
          <p class="text-sm text-gray-500 mb-4">Please log in to book this trip.</p>
          <a href="index.php?page=login" class="inline-block text-center w-full bg-primary text-white font-semibold py-3 rounded-xl">Login to Book</a>
        <?php elseif ($isDriver): ?>
          <div class="bg-yellow-50 text-yellow-800 text-sm p-3 rounded-xl text-center">You cannot book your own trip.</div>
        <?php elseif ($hasBooking): ?>
          <div class="bg-primary-light text-primary text-sm font-medium p-3 rounded-xl text-center">You have already booked this trip.</div>
        <?php elseif ((int)$trip['available_seats'] <= 0): ?>
          <div class="bg-red-50 text-red-700 text-sm p-3 rounded-xl text-center">No seats left.</div>
        <?php else: ?>
          <form method="post" action="traitements/reserve-ride.php" class="space-y-4">
            <input type="hidden" name="trip_id" value="<?= $id ?>">
            <div>
              <label class="text-sm text-gray-600 mb-2 block">Number of Seats</label>
              <select name="seats" class="w-full bg-gray-bg border border-gray-200 rounded-xl px-4 py-3 text-sm">
                <?php for ($i = 1; $i <= (int)$trip['available_seats']; $i++): ?>
                  <option value="<?= $i ?>"><?= $i ?> seat(s)</option>
                <?php endfor; ?>
              </select>
            </div>
            <button type="submit" class="w-full bg-primary text-white font-semibold py-3 rounded-xl">Confirm Booking</button>
          </form>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>