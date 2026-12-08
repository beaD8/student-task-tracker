<?php
require __DIR__ . '/includes/db_connect.php';
if (!empty($_SESSION['user_id'])) redirect(BASE_URL . 'dashboard.php');
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $email = trim($_POST['email'] ?? '');
    $stmt = $conn->prepare('SELECT user_id, full_name, password FROM users WHERE email = ?');
    $stmt->bind_param('s', $email);
    $stmt->execute();
    $u = $stmt->get_result()->fetch_assoc();
    if ($u && password_verify($_POST['password'] ?? '', $u['password'])) {
        session_regenerate_id(true);
        $_SESSION['user_id'] = (int)$u['user_id'];
        $_SESSION['full_name'] = $u['full_name'];
        redirect(BASE_URL . 'dashboard.php');
    }
    $error = 'Email or password is incorrect.';
}
$page_title = 'Log in';
include __DIR__ . '/includes/header.php';
?>
<div class="auth-card">
  <h1>StudyTrack</h1>
  <p class="muted">Log in to see what's due next.</p>
  <?php if ($error): ?><div class="alert alert-error"><?= e($error) ?></div><?php endif; ?>
  <form method="post">
    <input type="hidden" name="csrf" value="<?= csrf_token() ?>">
    <label>Email <input type="email" name="email" required autofocus value="<?= e($_POST['email'] ?? '') ?>"></label>
    <label>Password <input type="password" name="password" required></label>
    <button class="btn" type="submit">Log in</button>
  </form>
  <p class="muted center">New here? <a href="register.php">Create an account</a></p>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
