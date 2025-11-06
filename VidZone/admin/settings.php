<?php
require_once __DIR__ . '/common/config.php';
require_admin();

// Simple admin info
$php = phpversion();
$server = $_SERVER['SERVER_SOFTWARE'] ?? 'PHP Server';
$db_ok = db()->ping();
?>
<?php include __DIR__ . '/common/header.php'; ?>
<h1 class="text-2xl font-semibold mb-6">Settings</h1>
<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
  <div class="p-4 bg-gray-900 border border-gray-800 rounded-lg">
    <div class="font-semibold mb-2">Environment</div>
    <ul class="text-sm text-gray-300 space-y-1">
      <li>PHP: <?php echo sanitize($php); ?></li>
      <li>Server: <?php echo sanitize($server); ?></li>
      <li>Database: <?php echo $db_ok ? 'Connected' : 'Disconnected'; ?></li>
    </ul>
  </div>
  <div class="p-4 bg-gray-900 border border-gray-800 rounded-lg">
    <div class="font-semibold mb-2">Admin</div>
    <p class="text-sm text-gray-300">You're logged in as <span class="font-semibold"><?php echo sanitize(current_user()['username']); ?></span>.</p>
  </div>
</div>
<?php include __DIR__ . '/common/footer.php'; ?>