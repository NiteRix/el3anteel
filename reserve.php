<?php
require 'includes/functions.php';

$dinner_options = upcoming_dinners($dinners);
$errors = [];
$problem = '';
$chosen = $_GET['dinner'] ?? '';
$r = ['dinner' => is_string($chosen) ? $chosen : '', 'name' => '', 'email' => '', 'phone' => '', 'seats' => '2', 'notes' => ''];

try {
    db(); // connect before printing anything, so a database problem can be shown nicely

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        check_csrf();
        $r = reservation_from_post();
        $errors = validate_reservation($r, $dinner_options);

        if (!$errors) {
            if (save_reservation($r, 'pending')) {
                $_SESSION['booked'] = $r;
                redirect('reserve.php?done=1'); // so refreshing the page does not book twice
            }
            $errors['seats'] = 'Only ' . seats_left($r['dinner']) . ' left at this dinner. Choose fewer seats or another date.';
        }
    }
    db()->query('SELECT 1 FROM reservations LIMIT 1');
} catch (PDOException $ex) {
    error_log($ex->getMessage());
    $problem = 'Reservations are unavailable right now. Please try again in a few minutes.';
}

$booked = null;
if (isset($_GET['done'])) {
    $booked = $_SESSION['booked'] ?? null;
    unset($_SESSION['booked']);
}

$title = 'Reserve a seat';
include 'includes/header.php';
?>
<div class="container section narrow">
    <?php if ($booked): $d = $dinners[$booked['dinner']]; ?>
        <div class="alert alert-success" role="status">
            <h1 class="h3">Your seats are requested</h1>
            <p class="mb-0">
                <?= e($booked['name']) ?>, we’re holding <?= (int) $booked['seats'] ?>
                <?= $booked['seats'] == 1 ? 'seat' : 'seats' ?> at <?= e($d['title']) ?> on
                <?= nice_date($d['date']) ?>, <?= e($d['time']) ?> (<?= e($d['place']) ?>).
                We’ll contact you at <?= e($booked['email']) ?> to confirm.
            </p>
        </div>
        <a href="reserve.php">Make another reservation</a>
    <?php else: ?>
        <h1>Reserve a seat</h1>
        <?php if ($problem): ?>
            <div class="alert alert-danger" role="alert"><?= e($problem) ?></div>
        <?php elseif (!$dinner_options): ?>
            <p class="lead">There are no dinners open for reservations. Check back soon for new dates.</p>
        <?php else: ?>
            <p class="lead">Up to <?= MAX_SEATS_PER_BOOKING ?> seats per reservation. You pay on the night.</p>
            <?php if ($errors): ?>
                <div class="alert alert-danger" role="alert">Your seats aren’t reserved yet. Fix the fields marked below.</div>
            <?php endif ?>
            <form method="post" action="reserve.php" class="row g-3">
                <?= csrf_field() ?>
                <?php include 'includes/reservation_fields.php' ?>
                <div class="col-12">
                    <button class="btn btn-primary btn-lg" type="submit">Reserve seats</button>
                </div>
            </form>
        <?php endif ?>
    <?php endif ?>
</div>
<?php include 'includes/footer.php' ?>
