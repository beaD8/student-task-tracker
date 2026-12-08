<?php
require __DIR__ . '/includes/db_connect.php';
if (!empty($_SESSION['user_id'])) redirect(BASE_URL . 'dashboard.php');
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $name = trim($_POST['full_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $pw = $_POST['password'] ?? '';
    if ($name === '' || strlen($name) > 100) $error = 'Enter your full name.';
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 100) $error = 'Enter a valid email address.';
    elseif (strlen($pw) < 8) $error = 'Use a password with at least 8 characters.';
    elseif ($pw !== ($_POST['confirm'] ?? '')) $error = 'Passwords do not match.';
    else {
        $s = $conn->prepare('SELECT 1 FROM users WHERE email = ?');
        $s->bind_param('s', $email);
        $s->execute();
        if ($s->get_result()->num_rows) $error = 'That email is already registered. Try logging in.';
        else {
            $hash = password_hash($pw, PASSWORD_DEFAULT);
            $i = $conn->prepare('INSERT INTO users (full_name, email, password) VALUES (?,?,?)');
            $i->bind_param('sss', $name, $email, $hash);
            $i->execute();
            flash('Account created. You can log in now.');
            redirect(BASE_URL . 'login.php');
        }
    }
}
$page_title = 'Register';
include __DIR__ . '/includes/header.php';
?>
<div class="auth-card">
  <h1>Create your account</h1>
  <p class="muted">Track assignments, quizzes and exams in one place.</p>
  <?php if ($error): ?><div class="alert alert-error"><?= e($error) ?></div><?php endif; ?>
  <form method="post">
    <input type="hidden" name="csrf" value="<?= csrf_token() ?>">
    <label>Full name <input name="full_name" required value="<?= e($_POST['full_name'] ?? '') ?>"></label>
    <label>Email <input type="email" name="email" required value="<?= e($_POST['email'] ?? '') ?>"></label>
    <label>Password <input type="password" name="password" minlength="8" required></label>
    <label>Confirm password <input type="password" name="confirm" minlength="8" required></label>
    <button class="btn" type="submit">Create account</button>
  </form>
  <p class="muted center">Already registered? <a href="login.php">Log in</a></p>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
