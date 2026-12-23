<?php
require 'includes/functions.php';
require_admin();

$id = (int) ($_GET['id'] ?? 0);
$r = find_reservation($id);
if (!$r) {
    $_SESSION['message'] = ['danger', 'That reservation no longer exists.'];
    redirect('admin.php');
}

$dinner_options = $dinners; // admins can also edit bookings for past dinners
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    $r = array_merge($r, reservation_from_post(), ['status' => post('status')]);
    $errors = validate_reservation($r, $dinner_options);
    if (!in_array($r['status'], STATUSES, true)) {
        $errors['status'] = 'Choose a status from the list.';
    }
    if (!$errors) {
        if (save_reservation($r, $r['status'], $id)) {
            $_SESSION['message'] = ['success', "Reservation for {$r['name']} saved."];
            redirect('admin.php');
        }
        $errors['seats'] = 'Only ' . seats_left($r['dinner'], $id) . ' left at this dinner.';
    }
}

$title = 'Edit reservation';
include 'includes/header.php';
?>
<div class="container section narrow">
    <h1>Edit reservation</h1>
    <form method="post" class="row g-3">
        <?= csrf_field() ?>
        <?php include 'includes/reservation_fields.php' ?>
        <div class="col-12">
            <label class="form-label" for="status">Status</label>
            <select class="form-select <?= $invalid('status') ?>" id="status" name="status">
                <?php foreach (STATUSES as $s): ?>
                    <option value="<?= $s ?>" <?= $r['status'] === $s ? 'selected' : '' ?>><?= ucfirst($s) ?></option>
                <?php endforeach ?>
            </select>
            <?= $error('status') ?>
        </div>
        <div class="col-12">
            <button class="btn btn-primary" type="submit">Save changes</button>
            <a class="btn btn-link" href="admin.php">Back to reservations</a>
        </div>
    </form>
</div>
<?php include 'includes/footer.php' ?>
