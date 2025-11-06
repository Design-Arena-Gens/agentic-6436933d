<?php
// VidZone common functions
declare(strict_types=1);

require_once __DIR__ . '/config.php';

function sanitize(string $value): string {
    return htmlspecialchars(trim($value), ENT_QUOTES, 'UTF-8');
}

function set_flash(string $type, string $message): void {
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function get_flash(): ?array {
    if (!empty($_SESSION['flash'])) {
        $f = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $f;
    }
    return null;
}

function is_logged_in(): bool {
    return !empty($_SESSION['user']);
}

function current_user(): ?array {
    return $_SESSION['user'] ?? null;
}

function require_login(): void {
    if (!is_logged_in()) {
        set_flash('error', 'Please login to continue.');
        redirect('login.php');
    }
}

function login_user(array $user): void {
    $_SESSION['user'] = [
        'id' => (int)$user['id'],
        'username' => $user['username'],
        'email' => $user['email'],
        'display_name' => $user['display_name'],
        'role' => $user['role'],
    ];
}

function logout_user(): void {
    unset($_SESSION['user']);
}

function is_admin(): bool {
    return is_logged_in() && ($_SESSION['user']['role'] ?? '') === 'admin';
}

function upload_file(array $file, array $allowedMime, string $destDir, ?string $newBaseName = null): array {
    if ($file['error'] !== UPLOAD_ERR_OK) {
        return [false, 'Upload error code: ' . $file['error']];
    }
    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime  = $finfo->file($file['tmp_name']);
    if (!in_array($mime, $allowedMime, true)) {
        return [false, 'Invalid file type'];
    }
    $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
    $safeBase = $newBaseName ? preg_replace('/[^A-Za-z0-9_-]/', '_', $newBaseName) : pathinfo($file['name'], PATHINFO_FILENAME);
    $safeBase = substr($safeBase, 0, 50);
    $filename = $safeBase . '_' . time() . '.' . $ext;
    $destPath = rtrim($destDir, '/').'/'.$filename;
    if (!is_dir($destDir)) {
        @mkdir($destDir, 0777, true);
    }
    if (!move_uploaded_file($file['tmp_name'], $destPath)) {
        return [false, 'Failed to move uploaded file'];
    }
    return [true, $destPath];
}

function fetch_one(string $sql, string $types = '', array $params = []): ?array {
    $stmt = db()->prepare($sql);
    if ($types !== '' && !empty($params)) {
        $stmt->bind_param($types, ...$params);
    }
    $stmt->execute();
    $res = $stmt->get_result();
    $row = $res->fetch_assoc();
    $stmt->close();
    return $row ?: null;
}

function fetch_all(string $sql, string $types = '', array $params = []): array {
    $stmt = db()->prepare($sql);
    if ($types !== '' && !empty($params)) {
        $stmt->bind_param($types, ...$params);
    }
    $stmt->execute();
    $res = $stmt->get_result();
    $rows = $res->fetch_all(MYSQLI_ASSOC);
    $stmt->close();
    return $rows;
}

function exec_stmt(string $sql, string $types = '', array $params = []): bool {
    $stmt = db()->prepare($sql);
    if ($types !== '' && !empty($params)) {
        $stmt->bind_param($types, ...$params);
    }
    $ok = $stmt->execute();
    $stmt->close();
    return $ok;
}

function last_insert_id(): int {
    return db()->insert_id;
}

function to_web_path(string $absolutePath): string {
    $normalized = str_replace('\\', '/', $absolutePath);
    $root = str_replace('\\', '/', ROOT_DIR . '/');
    if (strpos($normalized, $root) === 0) {
        return substr($normalized, strlen($root));
    }
    return $absolutePath;
}

function ensure_db_ready_or_install(): void {
    global $DB_READY;
    if (!$DB_READY) {
        header('Location: install.php');
        exit;
    }
}

?>