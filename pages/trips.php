<?php
// =====================================================
// pages/trips.php — Search page (Frontend only)
// =====================================================

$filters = [
    'from'  => $_GET['from']  ?? '',
    'to'    => $_GET['to']    ?? '',
    'date'  => $_GET['date']  ?? '',
    'price' => $_GET['price'] ?? '',
    'seats' => $_GET['seats'] ?? '',
];

$cities = get_cities();
$found  = get_trips($filters);
?>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
  <div class="mb-6">
    <h1 class="text-2xl md:text-3xl font-bold text-gray-900">Find a Ride</h1>
    <p class="text-gray-500 text-sm mt-1">Search and filter available trips across Morocco</p>
  </div>

  <form action="traitements/search_ride.php" method="get" class="bg-white rounded-2xl card-shadow p-5 border border-gray-100 mb-8">
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
      <div>
        <label class="text-xs text-gray-500 mb-1 block">Departure</label>
        <select name="from" class="w-full bg-gray-bg border border-gray-200 rounded-xl px-3 py-2.5 text-sm">
          <option value="">Any city</option>
          <?php foreach ($cities as $city): ?>
            <option value="<?= e($city) ?>" <?= $filters['from'] === $city ? 'selected' : '' ?>><?= e($city) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div>
        <label class="text-xs text-gray-500 mb-1 block">Arrival</label>
        <select name="to" class="w-full bg-gray-bg border border-gray-200 rounded-xl px-3 py-2.5 text-sm">
          <option value="">Any city</option>
          <?php foreach ($cities as $city): ?>
            <option value="<?= e($city) ?>" <?= $filters['to'] === $city ? 'selected' : '' ?>><?= e($city) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div>
        <label class="text-xs text-gray-500 mb-1 block">Date</label>
        <input name="date" type="date" value="<?= e($filters['date']) ?>" class="w-full bg-gray-bg border border-gray-200 rounded-xl px-3 py-2.5 text-sm">
      </div>
      <div>
        <label class="text-xs text-gray-500 mb-1 block">Max Price (MAD)</label>
        <input name="price" type="number" placeholder="e.g. 200" value="<?= e($filters['price']) ?>" class="w-full bg-gray-bg border border-gray-200 rounded-xl px-3 py-2.5 text-sm">
      </div>
      <div>
        <label class="text-xs text-gray-500 mb-1 block">Min Seats</label>
        <select name="seats" class="w-full bg-gray-bg border border-gray-200 rounded-xl px-3 py-2.5 text-sm">
          <option value="">Any</option>
          <option value="1" <?= $filters['seats'] === '1' ? 'selected' : '' ?>>1+</option>
          <option value="2" <?= $filters['seats'] === '2' ? 'selected' : '' ?>>2+</option>
          <option value="3" <?= $filters['seats'] === '3' ? 'selected' : '' ?>>3+</option>
        </select>
      </div>
    </div>
    <div class="flex gap-3 mt-4">
      <button class="bg-primary text-white text-sm font-semibold px-5 py-2.5 rounded-xl flex items-center gap-2">
        <i data-lucide="filter" class="w-4 h-4"></i> Apply Filters
      </button>
      <a href="index.php?page=search" class="bg-gray-bg text-gray-600 text-sm font-semibold px-5 py-2.5 rounded-xl">Reset</a>
    </div>
  </form>

  <p class="text-sm text-gray-500 mb-4"><span class="font-semibold text-gray-900"><?= count($found) ?></span> trip(s) found</p>

  <?php if (empty($found)): ?>
    <div class="bg-white rounded-2xl card-shadow p-12 border border-gray-100 text-center">
      <div class="w-16 h-16 rounded-2xl bg-gray-bg flex items-center justify-center mx-auto mb-4">
        <i data-lucide="search-x" class="w-7 h-7 text-gray-400"></i>
      </div>
      <h3 class="font-semibold text-gray-900 mb-1">No trips found</h3>
      <p class="text-sm text-gray-500 mb-4">Try adjusting your filters.</p>
      <a href="index.php?page=search" class="bg-primary text-white text-sm font-semibold px-5 py-2.5 rounded-xl">Clear Filters</a>
    </div>
  <?php else: ?>
    <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
      <?php foreach ($found as $id => $trip): ?>
        <?php tripCard($id, $trip); ?>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
</div>