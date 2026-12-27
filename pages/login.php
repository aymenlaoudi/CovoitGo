<div class="max-w-md mx-auto px-4 py-16">
  <div class="bg-white rounded-2xl card-shadow p-8 border border-gray-100">
    <h1 class="text-2xl font-bold text-gray-900 mb-2">Welcome back</h1>
    <p class="text-sm text-gray-500 mb-6">Log in to book trips or publish your own.</p>
    <form method="post" action="traitements/login.php" class="space-y-4">
      <div><label class="text-sm text-gray-600 mb-1 block">Email</label><input type="email" name="email" required class="w-full bg-gray-bg border border-gray-200 rounded-xl px-4 py-3 text-sm"></div>
      <div><label class="text-sm text-gray-600 mb-1 block">Password</label><input type="password" name="password" required class="w-full bg-gray-bg border border-gray-200 rounded-xl px-4 py-3 text-sm"></div>
      <button type="submit" class="w-full bg-primary text-white font-semibold py-3 rounded-xl">Log in</button>
    </form>
    <p class="text-sm text-gray-500 mt-6 text-center">No account? <a href="index.php?page=register" class="text-primary font-medium">Register</a></p>
  </div>
</div>