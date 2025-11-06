<?php
// Admin shared bootstrap
require_once __DIR__ . '/../../common/config.php';
require_once __DIR__ . '/../../common/functions.php';

function require_admin(): void {
  if (!is_admin()) {
    set_flash('error', 'Admin access required.');
    header('Location: ../login.php');
    exit;
  }
}
?>