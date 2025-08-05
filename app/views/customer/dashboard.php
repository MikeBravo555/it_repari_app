<?php require __DIR__ . '/../layouts/header.php'; ?>

<div class="w-full max-w-4xl p-8 rounded-2xl glass shadow-xl space-y-8">
  <h1 class="text-4xl font-bold text-center gradient-text">Customer Dashboard</h1>

  <!-- Summary cards -->
  <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
    <?php
      // Define the statuses and a color for each
      $statuses = ['Requested', 'In Repair', 'Billed', 'Dispatched'];
      $colors   = ['cyan', 'yellow', 'purple', 'green'];
      foreach ($statuses as $i => $status):
        $count = $statusCounts[$status] ?? 0;
        $color = $colors[$i];
    ?>
    <div class="p-6 rounded-xl glass border border-gray-700 shadow-inner">
      <h2 class="text-xl font-semibold text-<?php echo $color; ?>-300 mb-2">
        <?php echo $status; ?>
      </h2>
      <p class="text-3xl font-bold text-gray-100">
        <?php echo $count; ?>
      </p>
    </div>
    <?php endforeach; ?>
  </div>

  <!-- Quick action button -->
  <div class="text-center">
    <a href="<?php echo BASE_URL ?>/customer/new_request"
       class="inline-block mt-4 px-6 py-3 font-semibold rounded-full
              bg-gradient-to-r from-green-400 to-blue-500
              hover:from-blue-500 hover:to-green-400
              text-black btn-futuristic"
    >
      + Submit New Repair Request
    </a>
  </div>
</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
