<?php
// =====================================================
// pages/home.php — Landing page
// =====================================================

$cities   = get_cities();
$trips    = get_trips();
$reviews  = get_latest_reviews(3);
$featured = array_slice($trips, 0, 3, true); // first 3 trips
?>

<section class="relative overflow-hidden bg-gradient-to-br from-primary-light via-white to-white">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 md:py-24">
    <div class="grid md:grid-cols-2 gap-12 items-center">
      <div>
        <div class="inline-flex items-center gap-2 bg-primary/10 text-primary text-xs font-semibold px-3 py-1.5 rounded-full mb-6">
          <i data-lucide="sparkles" class="w-3.5 h-3.5"></i> #1 Carpooling in Morocco
        </div>
        <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold text-gray-900 leading-tight mb-4">
          Travel Together,<br><span class="text-primary">Save Together.</span>
        </h1>
        <p class="text-lg text-gray-600 mb-8 max-w-lg leading-relaxed">
          CovoitGo connects drivers and passengers across Morocco. Share your ride, split the cost, and make new friends along the way.
        </p>
        <div class="flex flex-wrap gap-3">
          <a href="index.php?page=search" class="bg-primary text-white font-semibold px-6 py-3 rounded-xl hover:bg-primary/90 transition-all flex items-center gap-2">
            <i data-lucide="search" class="w-4 h-4"></i> Find a Ride
          </a>
          <a href="index.php?page=register" class="bg-white text-gray-700 font-semibold px-6 py-3 rounded-xl border border-gray-200 hover:border-primary hover:text-primary transition-all flex items-center gap-2">
            <i data-lucide="car" class="w-4 h-4"></i> Offer a Ride
          </a>
        </div>
      </div>

      <div class="relative">
        <div class="bg-white rounded-2xl card-shadow p-6 border border-gray-100">
          <h3 class="font-semibold text-gray-900 mb-4 flex items-center gap-2">
            <i data-lucide="search" class="w-4 h-4 text-primary"></i> Quick Search
          </h3>
          <form action="index.php" method="get">
            <input type="hidden" name="page" value="search">
            <div class="space-y-3">
              <div class="grid grid-cols-2 gap-3">
                <div>
                  <label class="text-xs text-gray-500 mb-1 block">From</label>
                  <select name="from" class="w-full bg-gray-bg border border-gray-200 rounded-xl px-3 py-2.5 text-sm">
                    <option value="">Any city</option>
                    <?php foreach ($cities as $city): ?>
                      <option value="<?= e($city) ?>"><?= e($city) ?></option>
                    <?php endforeach; ?>
                  </select>
                </div>
                <div>
                  <label class="text-xs text-gray-500 mb-1 block">To</label>
                  <select name="to" class="w-full bg-gray-bg border border-gray-200 rounded-xl px-3 py-2.5 text-sm">
                    <option value="">Any city</option>
                    <?php foreach ($cities as $city): ?>
                      <option value="<?= e($city) ?>"><?= e($city) ?></option>
                    <?php endforeach; ?>
                  </select>
                </div>
              </div>
              <div class="grid grid-cols-2 gap-3">
                <div>
                  <label class="text-xs text-gray-500 mb-1 block">Date</label>
                  <input name="date" type="date" class="w-full bg-gray-bg border border-gray-200 rounded-xl px-3 py-2.5 text-sm">
                </div>
                <div>
                  <label class="text-xs text-gray-500 mb-1 block">Passengers</label>
                  <select name="seats" class="w-full bg-gray-bg border border-gray-200 rounded-xl px-3 py-2.5 text-sm">
                    <option value="">Any</option>
                    <option value="1">1+</option>
                    <option value="2">2+</option>
                    <option value="3">3+</option>
                  </select>
                </div>
              </div>
              <button type="submit" class="w-full bg-primary text-white font-semibold py-3 rounded-xl hover:bg-primary/90 transition-all">Search Rides</button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
  <div class="flex items-end justify-between mb-8">
    <div>
      <h2 class="text-2xl md:text-3xl font-bold text-gray-900">Featured Trips</h2>
      <p class="text-gray-500 mt-1 text-sm">Popular rides available right now</p>
    </div>
    <a href="index.php?page=search" class="text-primary text-sm font-semibold flex items-center gap-1 hover:gap-2 transition-all">
      View all <i data-lucide="arrow-right" class="w-4 h-4"></i>
    </a>
  </div>
  <div class="grid md:grid-cols-3 gap-6">
    <?php if (empty($featured)): ?>
      <p class="text-gray-500 text-sm">No trips available yet.</p>
    <?php else: ?>
      <?php foreach ($featured as $id => $trip): ?>
        <?php tripCard($id, $trip); ?>
      <?php endforeach; ?>
    <?php endif; ?>
  </div>
</section>

<section class="bg-white py-16 border-y border-gray-100">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="text-center mb-12">
      <h2 class="text-2xl md:text-3xl font-bold text-gray-900">How It Works</h2>
      <p class="text-gray-500 mt-2 text-sm">Get moving in three simple steps</p>
    </div>
    <div class="grid md:grid-cols-3 gap-8">
      <div class="text-center">
        <div class="w-14 h-14 rounded-2xl bg-primary-light flex items-center justify-center mx-auto mb-4"><i data-lucide="search" class="w-6 h-6 text-primary"></i></div>
        <h3 class="font-semibold text-gray-900 mb-2">1. Search</h3>
        <p class="text-sm text-gray-500 leading-relaxed">Find trips that match your route, date, and budget.</p>
      </div>
      <div class="text-center">
        <div class="w-14 h-14 rounded-2xl bg-primary-light flex items-center justify-center mx-auto mb-4"><i data-lucide="calendar-check" class="w-6 h-6 text-primary"></i></div>
        <h3 class="font-semibold text-gray-900 mb-2">2. Book</h3>
        <p class="text-sm text-gray-500 leading-relaxed">Reserve your seats instantly and pay the driver directly.</p>
      </div>
      <div class="text-center">
        <div class="w-14 h-14 rounded-2xl bg-primary-light flex items-center justify-center mx-auto mb-4"><i data-lucide="map-pin" class="w-6 h-6 text-primary"></i></div>
        <h3 class="font-semibold text-gray-900 mb-2">3. Travel</h3>
        <p class="text-sm text-gray-500 leading-relaxed">Meet your driver, hop in, and enjoy the ride!</p>
      </div>
    </div>
  </div>
</section>

<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
  <div class="text-center mb-12">
    <h2 class="text-2xl md:text-3xl font-bold text-gray-900">Why Choose CovoitGo?</h2>
    <p class="text-gray-500 mt-2 text-sm">The best way to travel across Morocco</p>
  </div>
  <div class="grid md:grid-cols-4 gap-6">
    <?php
      $features = [
        ['icon' => 'wallet',       'title' => 'Save Money',       'desc' => 'Split fuel and toll costs with fellow travelers.'],
        ['icon' => 'shield-check', 'title' => 'Verified Drivers', 'desc' => 'All drivers are rated and reviewed by passengers.'],
        ['icon' => 'leaf',         'title' => 'Eco-Friendly',     'desc' => 'Fewer cars on the road means less CO2 emissions.'],
        ['icon' => 'clock',        'title' => 'Flexible',         'desc' => 'Choose from hundreds of trips daily across Morocco.'],
      ];
    ?>
    <?php foreach ($features as $feature): ?>
      <div class="bg-white rounded-2xl card-shadow p-6 border border-gray-100 hover-lift transition-all">
        <div class="w-11 h-11 rounded-xl bg-primary-light flex items-center justify-center mb-4">
          <i data-lucide="<?= $feature['icon'] ?>" class="w-5 h-5 text-primary"></i>
        </div>
        <h3 class="font-semibold text-gray-900 mb-1.5 text-sm"><?= $feature['title'] ?></h3>
        <p class="text-xs text-gray-500 leading-relaxed"><?= $feature['desc'] ?></p>
      </div>
    <?php endforeach; ?>
  </div>
</section>

<section class="bg-white py-16 border-y border-gray-100">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="text-center mb-12">
      <h2 class="text-2xl md:text-3xl font-bold text-gray-900">What Our Passengers Say</h2>
      <p class="text-gray-500 mt-2 text-sm">Real reviews from real users</p>
    </div>
    <div class="grid md:grid-cols-3 gap-6">
      <?php if (empty($reviews)): ?>
        <p class="text-gray-500 text-sm">No reviews yet.</p>
      <?php else: ?>
        <?php foreach ($reviews as $review): ?>
          <div class="bg-gray-bg rounded-2xl p-6">
            <p class="text-sm text-gray-700 leading-relaxed mb-4">"<?= e($review['comment']) ?>"</p>
            <div class="flex items-center gap-3">
              <div class="w-9 h-9 rounded-full bg-primary-light flex items-center justify-center">
                <i data-lucide="user" class="w-4 h-4 text-primary"></i>
              </div>
              <div>
                <p class="text-sm font-medium text-gray-900"><?= e($review['author_name']) ?></p>
                <p class="text-xs text-gray-400">Passenger</p>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      <?php endif; ?>
    </div>
  </div>
</section>