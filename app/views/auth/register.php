<?php require __DIR__ . '/../layouts/header.php'; ?>

<div class="w-full max-w-sm p-8 rounded-2xl glass shadow-lg">
  <h2 class="text-3xl font-bold mb-6 text-center gradient-text">USER REGISTRATION</h2>

  <!-- Flash error -->
  <?php if (!empty($_SESSION['flash_error'])): ?>
    <div class="mb-4 p-3 text-red-200 bg-red-900 bg-opacity-30 rounded">
      <?= $_SESSION['flash_error']; unset($_SESSION['flash_error']); ?>
    </div>
  <?php endif; ?>

  <form action="<?= BASE_URL ?>/register/process" method="POST" class="space-y-4">
    <div>
      <label class="block text-gray-300">Full Name</label>
      <input
        type="text"
        name="name"
        required
        class="w-full px-4 py-2 mt-1 bg-gray-800 text-gray-100 border border-gray-700 rounded focus:outline-none focus:ring-2 focus:ring-green-400"
        placeholder="John Doe"
      />
    </div>
    <div>
      <label class="block text-gray-300">Email</label>
      <input
        type="email"
        name="email"
        required
        class="w-full px-4 py-2 mt-1 bg-gray-800 text-gray-100 border border-gray-700 rounded focus:outline-none focus:ring-2 focus:ring-green-400"
        placeholder="you@domain.com"
      />
    </div>
    <div>
      <label class="block text-gray-300">Password</label>
      <input
        type="password"
        name="password"
        required
        class="w-full px-4 py-2 mt-1 bg-gray-800 text-gray-100 border border-gray-700 rounded focus:outline-none focus:ring-2 focus:ring-green-400"
        placeholder="••••••••"
      />
    </div>
    <div>
      <label class="block text-gray-300">Phone</label>
      <input
        type="text"
        name="phone"
        class="w-full px-4 py-2 mt-1 bg-gray-800 text-gray-100 border border-gray-700 rounded focus:outline-none focus:ring-2 focus:ring-green-400"
        placeholder="+977-98XXXXXXXX"
      />
    </div>
    <div>
      <label class="block text-gray-300">Address</label>
      <textarea
        name="address"
        class="w-full px-4 py-2 mt-1 bg-gray-800 text-gray-100 border border-gray-700 rounded focus:outline-none focus:ring-2 focus:ring-green-400"
        rows="3"
        placeholder="Your address"
      ></textarea>
    </div>
    <button
      type="submit"
      class="w-full py-2 font-semibold rounded-full bg-gradient-to-r from-green-400 to-blue-500 text-white btn-futuristic"
    >
      REGISTER
    </button>
  </form>

  <p class="mt-6 text-center text-gray-400">
    Already onboard?
    <a href="<?= BASE_URL ?>/login" class="text-cyan-400 hover:underline">LOG IN</a>
  </p>
</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
