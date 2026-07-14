<?php
require_once __DIR__ . '/../config/config.php';

/** Clean user input */
function clean($data) {
    return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
}

/** Redirect helper */
function redirect($path) {
    header('Location: ' . BASE_URL . $path);
    exit;
}

/** Flash message system (one-time messages after redirect) */
function set_flash($type, $message) {
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function get_flash() {
    if (isset($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}

/** Auth helpers */
function is_logged_in() {
    return isset($_SESSION['user_id']);
}

function current_role() {
    return $_SESSION['role'] ?? null;
}

function current_user_id() {
    return $_SESSION['user_id'] ?? null;
}

/** Restrict a page to specific role(s). Call at the top of protected pages. */
function require_role($roles) {
    $roles = is_array($roles) ? $roles : [$roles];
    if (!is_logged_in() || !in_array(current_role(), $roles, true)) {
        set_flash('error', 'Please log in to access that page.');
        redirect('/auth/login.php');
    }
}

function require_login() {
    if (!is_logged_in()) {
        set_flash('error', 'Please log in to continue.');
        redirect('/auth/login.php');
    }
}

/** Fetch logged-in user's full record */
function get_current_user_data($pdo) {
    if (!is_logged_in()) return null;
    $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->execute([current_user_id()]);
    return $stmt->fetch();
}
