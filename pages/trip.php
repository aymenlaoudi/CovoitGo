<?php
/** @var string $page  (it comes from index.php) */
if (!isset($page)) { header('Location: index.php'); exit; } // opened directly
require_once 'pages/data.php'; // $users, $trips, $reviews, $cities + functions
require_once "src/db.php";
$conn = getConnection();
?>
<?php
$id = (int) ($_GET['tripId'] ?? 0);
if ($page === 'trip-details' && isset($trips[$id])):
    $trip = $trips[$id];
    $seats = (int) ($_POST['seats'] ?? 0);
    if (isset($_SESSION['userId']) && $seats >= 1 && $seats <= min($trip['availableSeats'], 4)) {
        $_SESSION['booked'][$id] = $seats;
        $_SESSION['toast'] = 'Booking confirmed!';
    }
    $driver = getUser($trip['driverId']);
    $tripReviews = array_filter($reviews, fn($r) => $r['driverId'] === $trip['driverId']);
?>
<div class="p-8 text-center">Trip not found.</div>;

  const driver = getUser(trip.driverId);
  const reviews = getDriverReviews(trip.driverId);
  const user = getCurrentUser();
  const isDriver = user && user.id === trip.driverId;
  const userReservation = user ? appData.reservations.find(r => r.passengerId === user.id && r.tripId === trip.id) : null;
  const hasReviewed = user ? appData.reviews.some(r => r.passengerId === user.id && r.tripId === trip.id) : false;
  const canReview = user && userReservation && userReservation.status === 'completed' && !hasReviewed;
  const canBook = user && !isDriver && trip.availableSeats > 0 && !userReservation;

  return

  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <a href="index.php?page=search" class="text-sm text-gray-500 hover:text-primary flex items-center gap-1 mb-6 transition-all">
      <i data-lucide="arrow-left" class="w-4 h-4"></i> Back to search
    </a>
    <div class="grid lg:grid-cols-3 gap-8">
      <!-- Main Info -->
      <div class="lg:col-span-2 space-y-6">
        <!-- Trip Card -->
        <div class="bg-white rounded-2xl card-shadow p-6 border border-gray-100">
          <div class="flex items-center justify-between mb-6">
            <div class="flex items-center gap-3">
              <img src="<?= e($driver['avatar']) ?>" class="w-14 h-14 rounded-full object-cover" alt="">
              <div>
                <p class="font-semibold text-gray-900"><?= e($driver['fullName']) ?></p>
                <div class="flex items-center gap-1 mt-1">
                  <?= renderStars($driver['rating'], 4) ?>
                  <span class="text-sm text-gray-500 ml-1"><?= e($driver['rating']) ?> (<?= e($driver['reviewCount']) ?> reviews)</span>
                </div>
              </div>
            </div>
            <span class="bg-primary-light text-primary text-sm font-semibold px-3 py-1.5 rounded-xl"><?= e($trip['availableSeats']) ?> seats left</span>
          </div>
          <div class="grid sm:grid-cols-2 gap-6">
            <div class="bg-gray-bg rounded-xl p-4">
              <p class="text-xs text-gray-400 mb-1">Departure</p>
              <p class="font-bold text-gray-900 text-lg"><?= e($trip['departureCity']) ?></p>
              <p class="text-sm text-gray-500 mt-1 flex items-center gap-1"><i data-lucide="calendar" class="w-3.5 h-3.5"></i> <?= formatDate($trip['travelDate']) ?></p>
              <p class="text-sm text-gray-500 flex items-center gap-1"><i data-lucide="clock" class="w-3.5 h-3.5"></i> <?= formatTime($trip['departureTime']) ?></p>
            </div>
            <div class="bg-gray-bg rounded-xl p-4">
              <p class="text-xs text-gray-400 mb-1">Arrival</p>
              <p class="font-bold text-gray-900 text-lg"><?= e($trip['arrivalCity']) ?></p>
              <p class="text-sm text-gray-500 mt-1">Estimated arrival</p>
              <p class="text-sm text-gray-500">Same day</p>
            </div>
          </div>
          <div class="mt-6">
            <p class="text-sm text-gray-500 mb-2">Description</p>
            <p class="text-sm text-gray-700 leading-relaxed bg-gray-bg rounded-xl p-4"><?= e($trip['description']) ?></p>
          </div>
          <div class="flex items-center justify-between mt-6 pt-6 border-t border-gray-100">
            <div>
              <span class="text-2xl font-bold text-primary"><?= e($trip['price']) ?></span>
              <span class="text-sm text-gray-400"> MAD / seat</span>
            </div>
          </div>
        </div>
        <!-- Reviews -->
        <div class="bg-white rounded-2xl card-shadow p-6 border border-gray-100">
          <h3 class="font-semibold text-gray-900 mb-4 flex items-center gap-2">
            <i data-lucide="message-square" class="w-4 h-4 text-primary"></i> Reviews (<?= count($tripReviews) ?>)
          </h3>
          <?php if (!$tripReviews): ?><p class="text-sm text-gray-500">No reviews yet.</p><?php else: ?>
            <div class="space-y-4">
              <?php foreach ($tripReviews as $r): $passenger = getUser($r['passengerId']); ?>
                <div class="bg-gray-bg rounded-xl p-4">
                  <div class="flex items-center gap-3 mb-2">
                    <img src="<?= e($passenger['avatar']) ?>" class="w-8 h-8 rounded-full object-cover" alt="">
                    <div>
                      <p class="text-sm font-medium text-gray-900"><?= e($passenger['fullName']) ?></p>
                      <div class="flex items-center gap-1"><?= renderStars($r['rating'], 3) ?></div>
                    </div>
                  </div>
                  <p class="text-sm text-gray-700"><?= e($r['comment']) ?></p>
                </div><?php endforeach; ?>
            </div>
          <?php endif; ?>
        </div>
        
      </div>
      <!-- Booking Sidebar -->
      <div class="lg:col-span-1">
        <div class="bg-white rounded-2xl card-shadow p-6 border border-gray-100 sticky top-24">
          <h3 class="font-semibold text-gray-900 mb-4">Book Your Seat</h3>
          <?php if (!isset($_SESSION['userId'])): ?><p class="text-sm text-gray-500 mb-4">Please log in to book this trip.</p><a href="index.php?page=login" class="inline-block text-center w-full bg-primary text-white font-semibold py-3 rounded-xl">Login to Book</a>
<?php elseif (isset($_SESSION['booked'][$id])): ?>
<div class="bg-primary-light text-primary text-sm font-medium p-3 rounded-xl text-center">You have booked this trip (<?= $_SESSION['booked'][$id] ?> seat(s)).</div>
<?php else: ?><form method="post" class="space-y-4">
              <div>
                <label class="text-sm text-gray-600 mb-2 block">Number of Seats</label>
                <select name="seats" onchange="document.getElementById('booking-total').textContent = this.value * <?= $trip['price'] ?>" class="w-full bg-gray-bg border border-gray-200 rounded-xl px-4 py-3 text-sm">
                  <?php for ($i = 1; $i <= min($trip['availableSeats'], 4); $i++): ?><option value="<?= $i ?>"><?= $i ?> seat(s)</option><?php endfor; ?>
                </select>
              </div>
              <div class="bg-gray-bg rounded-xl p-4 flex items-center justify-between">
                <span class="text-sm text-gray-500">Total Price</span>
                <span class="text-xl font-bold text-primary"><span id="booking-total"><?= e($trip['price']) ?></span> MAD</span>
              </div>
              <button type="submit" class="w-full bg-primary text-white font-semibold py-3 rounded-xl hover:bg-primary/90 transition-all">Confirm Booking</button>
            </form><?php endif; ?></div>
      </div>
    </div>
  </div>
  <?php else:
    $f = [];
    foreach (['from', 'to', 'date', 'price', 'seats'] as $k) $f[$k] = $_GET[$k] ?? '';
    $found = array_filter($trips, fn($t) =>
        ($f['from'] === '' || $t['departureCity'] === $f['from']) &&
        ($f['to'] === '' || $t['arrivalCity'] === $f['to']) &&
        ($f['date'] === '' || $t['travelDate'] === $f['date']) &&
        ($f['price'] === '' || $t['price'] <= $f['price']) &&
        ($f['seats'] === '' || $t['availableSeats'] >= $f['seats']));
?>

  
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="mb-6">
      <h1 class="text-2xl md:text-3xl font-bold text-gray-900">Find a Ride</h1>
      <p class="text-gray-500 text-sm mt-1">Search and filter available trips across Morocco</p>
    </div>
    <form action="index.php" class="bg-white rounded-2xl card-shadow p-5 border border-gray-100 mb-8"><input type="hidden" name="page" value="search">
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
        <div>
          <label class="text-xs text-gray-500 mb-1 block">Departure</label>
          <select name="from" class="w-full bg-gray-bg border border-gray-200 rounded-xl px-3 py-2.5 text-sm">
            <option value="">Any city</option>
            <?php foreach ($cities as $c): ?><option <?= $f['from'] === $c ? 'selected' : '' ?>><?= $c ?></option><?php endforeach; ?>
          </select>
        </div>
        <div>
          <label class="text-xs text-gray-500 mb-1 block">Arrival</label>
          <select name="to" class="w-full bg-gray-bg border border-gray-200 rounded-xl px-3 py-2.5 text-sm">
            <option value="">Any city</option>
            <?php foreach ($cities as $c): ?><option <?= $f['to'] === $c ? 'selected' : '' ?>><?= $c ?></option><?php endforeach; ?>
          </select>
        </div>
        <div>
          <label class="text-xs text-gray-500 mb-1 block">Date</label>
          <input name="date" type="date" value="<?= e($f['date']) ?>" class="w-full bg-gray-bg border border-gray-200 rounded-xl px-3 py-2.5 text-sm">
        </div>
        <div>
          <label class="text-xs text-gray-500 mb-1 block">Max Price (MAD)</label>
          <input name="price" type="number" placeholder="e.g. 200" value="<?= e($f['price']) ?>" class="w-full bg-gray-bg border border-gray-200 rounded-xl px-3 py-2.5 text-sm">
        </div>
        <div>
          <label class="text-xs text-gray-500 mb-1 block">Min Seats</label>
          <select name="seats" class="w-full bg-gray-bg border border-gray-200 rounded-xl px-3 py-2.5 text-sm">
            <option value="">Any</option>
            <option value="1" <?= $f['seats'] == 1 ? 'selected' : '' ?>>1+</option>
            <option value="2" <?= $f['seats'] == 2 ? 'selected' : '' ?>>2+</option>
            <option value="3" <?= $f['seats'] == 3 ? 'selected' : '' ?>>3+</option>
          </select>
        </div>
      </div>
      <div class="flex gap-3 mt-4">
        <button class="bg-primary text-white text-sm font-semibold px-5 py-2.5 rounded-xl hover:bg-primary/90 transition-all flex items-center gap-2">
          <i data-lucide="filter" class="w-4 h-4"></i> Apply Filters
        </button>
        <a href="index.php?page=search" class="inline-block text-center bg-gray-bg text-gray-600 text-sm font-semibold px-5 py-2.5 rounded-xl hover:bg-gray-200 transition-all">Reset</a>
      </div>
    </form>
<div class="mb-4 flex items-center justify-between">
      <p class="text-sm text-gray-500"><span class="font-semibold text-gray-900"><?= count($found) ?></span> trip(s) found</p>
    </div>
    <?php if (!$found): ?>
      <div class="bg-white rounded-2xl card-shadow p-12 border border-gray-100 text-center">
        <div class="w-16 h-16 rounded-2xl bg-gray-bg flex items-center justify-center mx-auto mb-4">
          <i data-lucide="search-x" class="w-7 h-7 text-gray-400"></i>
        </div>
        <h3 class="font-semibold text-gray-900 mb-1">No trips found</h3>
        <p class="text-sm text-gray-500 mb-4">Try adjusting your filters or search for a different date.</p>
        <a href="index.php?page=search" class="inline-block text-center bg-primary text-white text-sm font-semibold px-5 py-2.5 rounded-xl hover:bg-primary/90 transition-all">Clear Filters</a>
      </div>
    <?php else: ?>
      <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
        <?php foreach ($found as $id => $t) tripCard($id, $t); ?>
      </div>
    <?php endif; ?>
  </div>
  <?php endif; ?>