<?php
session_start();
require __DIR__ . '/../config/database.php';

// Protection XSS
function e($v) { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }

// Protection CSRF
$_SESSION['csrf'] ??= bin2hex(random_bytes(32));
function csrf_field() { return '<input type="hidden" name="csrf" value="' . e($_SESSION['csrf']) . '">'; }
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !hash_equals($_SESSION['csrf'], $_POST['csrf'] ?? '')) {
    http_response_code(403);
    exit('Requête refusée.');
}

function require_login() {
    if (empty($_SESSION['user'])) { header('Location: login.php'); exit; }
}
function redirect($page) { header("Location: $page"); exit; }
