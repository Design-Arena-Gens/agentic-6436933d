<?php
require_once __DIR__ . '/common/header.php';
?>
<section class="text-center py-12">
  <h1 class="text-3xl sm:text-4xl font-bold mb-4">Watch and share videos on VidZone</h1>
  <p class="text-gray-400 max-w-2xl mx-auto mb-8">A modern, clean, dark mode video platform. Upload, explore, and enjoy ? all on a fast, mobile-first experience.</p>
  <div class="flex items-center justify-center gap-3">
    <a href="home.php" class="px-5 py-3 rounded-md bg-rose-600 hover:bg-rose-500">Start Watching</a>
    <?php if (!is_logged_in()): ?>
      <a href="signup.php" class="px-5 py-3 rounded-md border border-gray-700 hover:bg-gray-800">Create account</a>
    <?php else: ?>
      <a href="upload.php" class="px-5 py-3 rounded-md border border-gray-700 hover:bg-gray-800">Upload a video</a>
    <?php endif; ?>
  </div>
</section>
<?php
require_once __DIR__ . '/common/footer.php';
?>
