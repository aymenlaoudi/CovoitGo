<?php
// Fake data (in a real site it comes from a database)
session_start(); // remembers who is logged in

$cities = ['Safi', 'Casablanca', 'Rabat', 'Marrakech', 'Agadir', 'Tanger'];

$users = [
    1 => ['fullName' => 'Youssef Amrani', 'email' => 'test@covoitgo.ma', 'password' => password_hash('123456', PASSWORD_DEFAULT), 'avatar' => 'https://i.pravatar.cc/150?img=3', 'rating' => 4.8, 'reviewCount' => 1],
    2 => ['fullName' => 'Salma Bennani', 'email' => 'salma@covoitgo.ma', 'password' => password_hash('123456', PASSWORD_DEFAULT), 'avatar' => 'https://i.pravatar.cc/150?img=5', 'rating' => 4.6, 'reviewCount' => 1],
];
$users += $_SESSION['newUsers'] ?? []; // accounts from Register

$trips = [
    1 => ['driverId' => 1, 'departureCity' => 'Safi', 'arrivalCity' => 'Marrakech', 'travelDate' => '2027-01-10', 'departureTime' => '09:00', 'price' => 70, 'availableSeats' => 3, 'description' => 'Clean car, one bag per person.'],
    2 => ['driverId' => 2, 'departureCity' => 'Casablanca', 'arrivalCity' => 'Rabat', 'travelDate' => '2027-01-11', 'departureTime' => '08:30', 'price' => 40, 'availableSeats' => 2, 'description' => 'Clean car, one bag per person.'],
    3 => ['driverId' => 1, 'departureCity' => 'Agadir', 'arrivalCity' => 'Safi', 'travelDate' => '2027-01-12', 'departureTime' => '14:00', 'price' => 110, 'availableSeats' => 4, 'description' => 'Clean car, one bag per person.'],
];

$reviews = [
    ['driverId' => 1, 'passengerId' => 2, 'rating' => 5, 'comment' => 'Great driver, very punctual.'],
    ['driverId' => 2, 'passengerId' => 1, 'rating' => 4, 'comment' => 'Nice trip and clean car.'],
];

function e($text) { return htmlspecialchars((string) $text); }
function getUser($id) { global $users; return $users[$id] ?? null; }
function findUser($email) {
    global $users;
    foreach ($users as $id => $u) if ($u['email'] === $email) return $id;
    return null;
}
function formatDate($d) { return date('D, M j, Y', strtotime($d)); }
function formatTime($t) { return date('g:i A', strtotime($t)); }
function renderStars($rating, $size = 4) {
    $html = '';
    for ($i = 1; $i <= 5; $i++) {
        $color = $i <= round($rating) ? 'star-filled' : 'star-empty';
        $html .= "<i data-lucide='star' class='w-$size h-$size $color'></i>";
    }
    return $html;
}
function tripCard($id, $trip) {
    $driver = getUser($trip['driverId']);
?>
  <div class="bg-white rounded-2xl card-shadow p-5 border border-gray-100 hover-lift transition-all flex flex-col">
    <div class="flex items-start justify-between mb-4">
      <div class="flex items-center gap-3">
        <img src="<?= e($driver['avatar']) ?>" class="w-11 h-11 rounded-full object-cover" alt="">
        <div>
          <p class="font-semibold text-gray-900 text-sm"><?= e($driver['fullName']) ?></p>
          <div class="flex items-center gap-1 mt-0.5">
            <?= renderStars($driver['rating'], 3) ?>
            <span class="text-xs text-gray-400 ml-1"><?= e($driver['rating']) ?></span>
          </div>
        </div>
      </div>
      <span class="bg-primary-light text-primary text-xs font-semibold px-2.5 py-1 rounded-lg"><?= e($trip['availableSeats']) ?> seats</span>
    </div>
    <div class="flex items-center gap-2 mb-4">
      <div class="flex-1">
        <p class="text-xs text-gray-400">From</p>
        <p class="font-semibold text-gray-900 text-sm"><?= e($trip['departureCity']) ?></p>
      </div>
      <div class="text-gray-300"><i data-lucide="arrow-right" class="w-4 h-4"></i></div>
      <div class="flex-1 text-right">
        <p class="text-xs text-gray-400">To</p>
        <p class="font-semibold text-gray-900 text-sm"><?= e($trip['arrivalCity']) ?></p>
      </div>
    </div>
    <div class="flex items-center gap-4 text-xs text-gray-500 mb-4">
      <span class="flex items-center gap-1"><i data-lucide="calendar" class="w-3.5 h-3.5"></i> <?= formatDate($trip['travelDate']) ?></span>
      <span class="flex items-center gap-1"><i data-lucide="clock" class="w-3.5 h-3.5"></i> <?= formatTime($trip['departureTime']) ?></span>
    </div>
    <div class="flex items-center justify-between pt-4 border-t border-gray-100 mt-auto">
      <div>
        <span class="text-lg font-bold text-primary"><?= e($trip['price']) ?></span>
        <span class="text-xs text-gray-400"> MAD / seat</span>
      </div>
      <a href="index.php?page=trip-details&tripId=<?= $id ?>" class="bg-primary text-white text-sm font-semibold px-4 py-2 rounded-xl">View Details</a>
    </div>
  </div>
<?php }