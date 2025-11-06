<?php
require_once __DIR__ . '/config.php';
$flash = get_flash();
?>
<!doctype html>
<html lang="en" class="h-full">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no">
  <title>VidZone Admin</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
  <style>
    body { background: #0b0f17; color: #e5e7eb; font-family: Inter, system-ui, -apple-system, Segoe UI, Roboto, Arial, sans-serif; }
    body, body * { user-select: none; -webkit-user-select: none; }
    input, textarea, select { user-select: text !important; -webkit-user-select: text !important; }
  </style>
</head>
<body class="min-h-full">
  <header class="sticky top-0 z-50 backdrop-blur bg-black bg-opacity-60 border-b border-gray-800">
    <div class="max-w-7xl mx-auto px-4 py-3 flex items-center gap-4">
      <a href="index.php" class="text-white font-semibold">Admin ? VidZone</a>
      <nav class="flex items-center gap-3 text-sm">
        <a href="users.php" class="hover:underline">Users</a>
        <a href="channels.php" class="hover:underline">Channels</a>
        <a href="videos.php" class="hover:underline">Videos</a>
        <a href="comments.php" class="hover:underline">Comments</a>
        <a href="ads.php" class="hover:underline">Ads</a>
        <a href="notifications.php" class="hover:underline">Notifications</a>
        <a href="settings.php" class="hover:underline">Settings</a>
        <a href="../index.php" class="hover:underline">Site</a>
      </nav>
      <div class="ml-auto">
        <a href="../index.php?action=logout" class="text-rose-400 hover:underline">Logout</a>
      </div>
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
