<?php
// Database connection + shared helpers. Adjust credentials if needed.
if (session_status() === PHP_SESSION_NONE) session_start();
date_default_timezone_set('Asia/Manila');

define('BASE_URL', '/student-task-tracker/');   // must match the folder name inside htdocs
mysqli_report(MYSQLI_REPORT_OFF);
$conn = new mysqli('localhost', 'root', '', 'student_tracker');
if ($conn->connect_error) die('Database connection failed. Is MySQL running and did you import the SQL file?');
$conn->set_charset('utf8mb4');

const CATEGORIES = ['Assignment', 'Project', 'Quiz', 'Examination', 'Others'];
const PRIORITIES = ['High', 'Medium', 'Low'];
const STATUSES   = ['Pending', 'In Progress', 'Completed'];

function e($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
function redirect($url) { header('Location: ' . $url); exit; }
function require_login() { if (empty($_SESSION['user_id'])) redirect(BASE_URL . 'login.php'); }
function flash($msg, $type = 'success') { $_SESSION['flash'] = [$msg, $type]; }
function csrf_token() {
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(16));
    return $_SESSION['csrf'];
}
function csrf_check() {
    if (!hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '')) { http_response_code(400); die('Invalid request. Go back and try again.'); }
}
function slug($s) { return strtolower(str_replace(' ', '-', $s)); }
function badge($text) { return '<span class="badge b-' . slug($text) . '">' . e($text) . '</span>'; }

// Validates task form input. Returns [data, error].
function task_input() {
    $d = [
        'title' => trim($_POST['task_title'] ?? ''),
        'description' => trim($_POST['description'] ?? ''),
        'category' => $_POST['category'] ?? '',
        'due_date' => $_POST['due_date'] ?? '',
        'priority' => $_POST['priority'] ?? '',
        'status' => $_POST['status'] ?? 'Pending',
    ];
    $dt = DateTime::createFromFormat('Y-m-d', $d['due_date']);
    if ($d['title'] === '' || strlen($d['title']) > 150) return [$d, 'Enter a task title of up to 150 characters.'];
    if (!$dt || $dt->format('Y-m-d') !== $d['due_date']) return [$d, 'Choose a valid due date.'];
    if (!in_array($d['category'], CATEGORIES) || !in_array($d['priority'], PRIORITIES) || !in_array($d['status'], STATUSES))
        return [$d, 'Choose a valid category, priority and status.'];
    return [$d, null];
}

function icon($n) {
    $p = [
        'dashboard' => '<rect x="3" y="3" width="7" height="9"/><rect x="14" y="3" width="7" height="5"/><rect x="14" y="12" width="7" height="9"/><rect x="3" y="16" width="7" height="5"/>',
        'tasks' => '<path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/>',
        'calendar' => '<rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/>',
        'bell' => '<path d="M18 8a6 6 0 0 0-12 0c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.7 21a2 2 0 0 1-3.4 0"/>',
        'user' => '<path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/>',
        'logout' => '<path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4M16 17l5-5-5-5M21 12H9"/>',
        'menu' => '<path d="M3 6h18M3 12h18M3 18h18"/>',
    ];
    return '<svg class="ic" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . ($p[$n] ?? '') . '</svg>';
}
