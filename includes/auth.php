<?php
// includes/auth.php
session_start();
function require_login() {
  if (!isset($_SESSION['user'])) {
    header('Location: /login.php'); exit;
  }
}
function current_user() { return $_SESSION['user'] ?? null; }
function require_level($levels = []) {
  $u = current_user();
  if (!$u || (!empty($levels) && !in_array($u['level_name'], $levels))) {
    http_response_code(403);
    echo "Forbidden"; exit;
  }
}