<div class="max-w-md mx-auto px-4 py-16">
  <div class="bg-white rounded-2xl card-shadow p-8 border border-gray-100">
    <h1 class="text-2xl font-bold text-gray-900 mb-2">Create your account</h1>
    <p class="text-sm text-gray-500 mb-6">Join CovoitGo in less than a minute.</p>
    <form method="post" action="traitements/register.php" class="space-y-4">
      <div><label class="text-sm text-gray-600 mb-1 block">Full name</label><input name="name" required class="w-full bg-gray-bg border border-gray-200 rounded-xl px-4 py-3 text-sm"></div>
      <div><label class="text-sm text-gray-600 mb-1 block">Email</label><input type="email" name="email" required class="w-full bg-gray-bg border border-gray-200 rounded-xl px-4 py-3 text-sm"></div>
      <div><label class="text-sm text-gray-600 mb-1 block">Phone</label><input name="phone" required class="w-full bg-gray-bg border border-gray-200 rounded-xl px-4 py-3 text-sm"></div>
      <div><label class="text-sm text-gray-600 mb-1 block">Password</label><input type="password" name="password" required class="w-full bg-gray-bg border border-gray-200 rounded-xl px-4 py-3 text-sm"></div>
      <div>
        <label class="text-sm text-gray-600 mb-1 block">Account type</label>
        <select name="type" class="w-full bg-gray-bg border border-gray-200 rounded-xl px-4 py-3 text-sm">
          <option value="Passager">Passenger</option>
          <option value="Conducteur">Driver</option>
        </select>
      </div>
      <button type="submit" class="w-full bg-primary text-white font-semibold py-3 rounded-xl">Register</button>
    </form>
    <p class="text-sm text-gray-500 mt-6 text-center">Already have an account? <a href="index.php?page=login" class="text-primary font-medium">Log in</a></p>
  </div>
</div>