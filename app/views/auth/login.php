<?php
// Prevent caching so “Back” won’t re-show form data
header("Cache-Control: no-cache, no-store, must-revalidate");
header("Pragma: no-cache");
header("Expires: 0");
?>
<?php require __DIR__ . '/../layouts/header.php'; ?>

<div class="w-full max-w-sm p-8 rounded-2xl glass shadow-lg">
  <h2 class="text-3xl font-bold mb-6 text-center gradient-text">SYSTEM LOGIN</h2>

  <!-- Flash success -->
  <?php if (!empty($_SESSION['flash_success'])): ?>
    <div class="mb-4 p-3 text-green-200 bg-green-900 bg-opacity-30 rounded" id="successBanner">
      <?= $_SESSION['flash_success']; unset($_SESSION['flash_success']); ?>
    </div>
  <?php endif; ?>

  <!-- Flash error -->
  <?php if (!empty($_SESSION['flash_error'])): ?>
    <div class="mb-4 p-3 text-red-200 bg-red-900 bg-opacity-30 rounded" id="errorBanner">
      <?= $_SESSION['flash_error']; unset($_SESSION['flash_error']); ?>
    </div>
  <?php endif; ?>

  <form
    id="loginForm"
    action="<?= BASE_URL ?>/login/process"
    method="POST"
    autocomplete="off"
    class="space-y-4"
  >
    <div>
      <label class="block text-gray-300">Email</label>
      <input
        id="emailInput"
        type="email"
        name="email"
        required
        autocomplete="off"
        class="w-full px-4 py-2 mt-1 bg-gray-800 text-gray-100 border border-gray-700 rounded focus:outline-none focus:ring-2 focus:ring-cyan-400"
        placeholder="you@domain.com"
      />
    </div>
    <div>
      <label class="block text-gray-300">Password</label>
      <input
        id="passwordInput"
        type="password"
        name="password"
        required
        autocomplete="off"
        class="w-full px-4 py-2 mt-1 bg-gray-800 text-gray-100 border border-gray-700 rounded focus:outline-none focus:ring-2 focus:ring-cyan-400"
        placeholder="••••••••"
      />
    </div>
    <button
      type="submit"
      class="w-full py-2 font-semibold rounded-full bg-gradient-to-r from-cyan-400 to-purple-500 text-white btn-futuristic"
    >
      ENTER
    </button>
  </form>

  <p class="mt-6 text-center text-gray-400">
    New here?
    <a href="<?= BASE_URL ?>/register" class="text-cyan-400 hover:underline">CREATE ACCOUNT</a>
  </p>
</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
