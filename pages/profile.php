<?php
require __DIR__ . '/../includes/db_connect.php';
require_login();
$uid = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    if (($_POST['form'] ?? '') === 'info') {
        $name = trim($_POST['full_name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $chk = $conn->prepare('SELECT 1 FROM users WHERE email=? AND user_id<>?');
        $chk->bind_param('si', $email, $uid);
        $chk->execute();
        if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) flash('Enter your name and a valid email.', 'error');
        elseif ($chk->get_result()->num_rows) flash('That email is used by another account.', 'error');
        else {
            $u = $conn->prepare('UPDATE users SET full_name=?, email=? WHERE user_id=?');
            $u->bind_param('ssi', $name, $email, $uid);
            $u->execute();
            $_SESSION['full_name'] = $name;
            flash('Profile updated.');
        }
    } else {
        $q = $conn->prepare('SELECT password FROM users WHERE user_id=?');
        $q->bind_param('i', $uid);
        $q->execute();
        $hash = $q->get_result()->fetch_assoc()['password'];
        $new = $_POST['new_password'] ?? '';
        if (!password_verify($_POST['current_password'] ?? '', $hash)) flash('Current password is incorrect.', 'error');
        elseif (strlen($new) < 8) flash('Use a new password with at least 8 characters.', 'error');
        elseif ($new !== ($_POST['confirm'] ?? '')) flash('New passwords do not match.', 'error');
        else {
            $h = password_hash($new, PASSWORD_DEFAULT);
            $u = $conn->prepare('UPDATE users SET password=? WHERE user_id=?');
            $u->bind_param('si', $h, $uid);
            $u->execute();
            flash('Password changed.');
        }
    }
    redirect('profile.php');
}

$q = $conn->prepare('SELECT full_name, email, created_at FROM users WHERE user_id=?');
$q->bind_param('i', $uid);
$q->execute();
$me = $q->get_result()->fetch_assoc();

$page_title = 'Profile'; $active = 'profile';
include __DIR__ . '/../includes/header.php';
?>
<h1>Profile</h1>
<p class="muted">Member since <?= date('F j, Y', strtotime($me['created_at'])) ?></p>
<div class="grid2">
  <form class="card" method="post">
    <h2>Account details</h2>
    <input type="hidden" name="csrf" value="<?= csrf_token() ?>"><input type="hidden" name="form" value="info">
    <label>Full name <input name="full_name" required value="<?= e($me['full_name']) ?>"></label>
    <label>Email <input type="email" name="email" required value="<?= e($me['email']) ?>"></label>
    <button class="btn" type="submit">Save changes</button>
  </form>
  <form class="card" method="post">
    <h2>Change password</h2>
    <input type="hidden" name="csrf" value="<?= csrf_token() ?>"><input type="hidden" name="form" value="password">
    <label>Current password <input type="password" name="current_password" required></label>
    <label>New password <input type="password" name="new_password" minlength="8" required></label>
    <label>Confirm new password <input type="password" name="confirm" minlength="8" required></label>
    <button class="btn" type="submit">Change password</button>
  </form>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
