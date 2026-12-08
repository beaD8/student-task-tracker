<?php
// Set $page_title and $active before including. Pages that need login call require_login() first.
$logged = !empty($_SESSION['user_id']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($page_title ?? 'StudyTrack') ?> | StudyTrack</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= BASE_URL ?>assets/css/style.css">
</head>
<body class="<?= $logged ? 'app' : 'auth' ?>">
<?php if ($logged) include __DIR__ . '/sidebar.php'; ?>
<main class="content">
<?php if (!empty($_SESSION['flash'])): [$fm, $ft] = $_SESSION['flash']; unset($_SESSION['flash']); ?>
  <div class="alert alert-<?= e($ft) ?>" role="status"><?= e($fm) ?></div>
<?php endif; ?>
