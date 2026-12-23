<?php
require 'includes/functions.php';

if (!empty($_SESSION['is_admin'])) {
    redirect('admin.php');
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    $password_ok = password_verify(post('password'), ADMIN_PASSWORD_HASH);
    if (post('username') === ADMIN_USER && $password_ok) {
        session_regenerate_id(true);
        $_SESSION['is_admin'] = true;
        redirect('admin.php');
    }
    $error = 'That username and password don’t match. Try again.';
}

$title = 'Admin login';
include 'includes/header.php';
?>
<div class="container section login">
    <h1>Admin login</h1>
    <?php if ($error): ?>
        <div class="alert alert-danger" role="alert"><?= $error ?></div>
    <?php endif ?>
    <form method="post">
        <?= csrf_field() ?>
        <label class="form-label" for="username">Username</label>
        <input class="form-control mb-3" id="username" name="username" autocomplete="username" required>
        <label class="form-label" for="password">Password</label>
        <input class="form-control mb-3" id="password" name="password" type="password" autocomplete="current-password" required>
        <button class="btn btn-primary" type="submit">Log in</button>
    </form>
</div>
<?php include 'includes/footer.php' ?>
