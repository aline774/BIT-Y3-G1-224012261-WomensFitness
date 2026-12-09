<?php
declare(strict_types=1);
session_start();

$host = 'localhost';
$db   = 'womens_fitness';
$user = 'root';
$pass = ''; // Default XAMPP MySQL password is usually blank.

// Admin is mapped to an existing users row so the database schema stays unchanged.
define('ADMIN_EMAIL', 'admin@fither.local');

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$db;charset=utf8mb4",
        $user,
        $pass,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
         PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]
    );
} catch (PDOException $e) {
    exit('Database connection failed. Check config.php and import database.sql. Details: ' .
         htmlspecialchars($e->getMessage()));
}

function e($value): string {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}
function logged_in(): bool { return isset($_SESSION['user_id']); }
function is_admin(): bool { return logged_in() && (($_SESSION['role'] ?? '') === 'admin'); }
function current_role(): string { return (string)($_SESSION['role'] ?? ''); }
function role_label(string $r): string { return ['admin'=>'Administrator','trainer'=>'Trainer','member'=>'Member'][$r] ?? ucfirst($r); }
function dashboard_url(?string $role = null): string {
    switch ($role ?? current_role()) {
        case 'admin':   return 'admin_dashboard.php';
        case 'trainer': return 'trainer_dashboard.php';
        default:        return 'dashboard.php';
    }
}
// Only allow redirects to our own pages, e.g. "my_workouts.php?program_id=3".
function safe_next($n): string {
    $n = (string)$n;
    return preg_match('/^[a-z_]+\.php(\?[A-Za-z0-9_=&]*)?$/', $n) ? $n : '';
}
function require_login(string $role = ''): void {
    if (!logged_in()) {
        flash('Please log in' . ($role ? ' as ' . strtolower(role_label($role)) : '') . ' or create an account to continue.', 'error');
        $q = [];
        if ($role) $q['role'] = $role;
        $next = safe_next(basename($_SERVER['REQUEST_URI'] ?? ''));
        if ($next) $q['next'] = $next;
        header('Location: login.php' . ($q ? '?' . http_build_query($q) : ''));
        exit;
    }
}
function require_role(string $role): void {
    require_login($role);
    if (current_role() !== $role) {
        flash('That page is only for ' . strtolower(role_label($role)) . ' accounts.', 'error');
        header('Location: ' . dashboard_url());
        exit;
    }
}
function flash(string $message, string $type='success'): void {
    $_SESSION['flash'] = ['message'=>$message, 'type'=>$type];
}
