<?php
require_once __DIR__ . '/functions.php';
ensure_db_ready_or_install();

// Handle logout via query string universally
if (isset($_GET['action']) && $_GET['action'] === 'logout') {
    logout_user();
    set_flash('success', 'You have been logged out.');
    redirect('index.php');
}

$flash = get_flash();
?>
<!doctype html>
<html lang="en" class="h-full">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no">
  <title>VidZone</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" integrity="sha512-" crossorigin="anonymous" referrerpolicy="no-referrer" />
  <style>
    html, body { height: 100%; }
    body { background: #0b0f17; color: #e5e7eb; font-family: 'Inter', system-ui, -apple-system, Segoe UI, Roboto, Arial, sans-serif; }
    /* Disable selection globally but allow in form fields */
    body, body * { user-select: none; -webkit-user-select: none; }
    input, textarea, select { user-select: text !important; -webkit-user-select: text !important; }
    ::-webkit-scrollbar { width: 10px; height: 10px; }
    ::-webkit-scrollbar-thumb { background: #1f2937; border-radius: 9999px; }
    ::-webkit-scrollbar-track { background: #0b0f17; }
    a { outline: none; }
  </style>
</head>
<body class="min-h-full">
  <header class="sticky top-0 z-50 backdrop-blur bg-black bg-opacity-60 border-b border-gray-800">
    <div class="max-w-7xl mx-auto px-4 py-3 flex items-center gap-3">
      <a href="index.php" class="flex items-center gap-2 text-white font-semibold text-lg">
        <i class="fa-solid fa-play text-rose-500"></i>
        <span>VidZone</span>
      </a>
      <form action="explore.php" method="get" class="flex-1 flex items-center">
        <div class="w-full flex items-center bg-gray-900 rounded-full border border-gray-800 focus-within:border-rose-500">
          <input type="text" name="q" placeholder="Search videos" class="flex-1 bg-transparent px-4 py-2 text-sm outline-none" />
          <button type="submit" class="px-4 py-2 text-gray-300 hover:text-white">
            <i class="fa-solid fa-magnifying-glass"></i>
          </button>
        </div>
      </form>
      <nav class="flex items-center gap-2">
        <a href="home.php" class="px-3 py-2 rounded-md hover:bg-gray-800 text-sm">Home</a>
        <a href="explore.php" class="px-3 py-2 rounded-md hover:bg-gray-800 text-sm">Explore</a>
        <?php if (is_logged_in()): ?>
          <a href="upload.php" class="px-3 py-2 rounded-md hover:bg-gray-800 text-sm">Upload</a>
          <a href="subscriptions.php" class="px-3 py-2 rounded-md hover:bg-gray-800 text-sm">Subscriptions</a>
          <a href="notifications.php" class="px-3 py-2 rounded-md hover:bg-gray-800 text-sm" aria-label="Notifications"><i class="fa-regular fa-bell"></i></a>
          <div class="relative group">
            <a href="profile.php" class="px-3 py-2 rounded-md hover:bg-gray-800 text-sm flex items-center gap-2">
              <i class="fa-regular fa-circle-user"></i>
              <span class="hidden sm:inline"><?php echo sanitize(current_user()['display_name'] ?? current_user()['username']); ?></span>
            </a>
            <div class="hidden group-hover:block absolute right-0 mt-2 w-44 bg-gray-900 border border-gray-800 rounded-lg shadow-lg">
              <?php if (is_admin()): ?>
                <a href="admin/index.php" class="block px-4 py-2 text-sm hover:bg-gray-800">Admin</a>
              <?php endif; ?>
              <a href="settings.php" class="block px-4 py-2 text-sm hover:bg-gray-800">Settings</a>
              <a href="?action=logout" class="block px-4 py-2 text-sm text-rose-400 hover:bg-gray-800">Logout</a>
            </div>
          </div>
        <?php else: ?>
          <a href="login.php" class="px-3 py-2 rounded-md bg-rose-600 hover:bg-rose-500 text-sm">Login</a>
          <a href="signup.php" class="px-3 py-2 rounded-md border border-gray-700 hover:bg-gray-800 text-sm">Sign up</a>
        <?php endif; ?>
      </nav>
    </div>
    <?php if ($flash): ?>
      <div class="max-w-7xl mx-auto px-4 pb-3">
        <div class="rounded-md px-4 py-3 text-sm <?php echo $flash['type']==='error' ? 'bg-rose-900 text-rose-200 border border-rose-700' : 'bg-emerald-900 text-emerald-200 border border-emerald-700'; ?>">
          <?php echo sanitize($flash['message']); ?>
        </div>
      </div>
    <?php endif; ?>
  </header>
  <main class="max-w-7xl mx-auto px-4 py-6">
