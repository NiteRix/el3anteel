<?php
require 'includes/functions.php';
require_admin();

/* ---------- Confirm, cancel or delete ---------- */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    $id = (int) post('id');
    $action = post('action');
    $r = find_reservation($id);

    if (!$r) {
        $_SESSION['message'] = ['danger', 'That reservation no longer exists.'];
    } elseif ($action === 'delete') {
        db()->prepare('DELETE FROM reservations WHERE id = ?')->execute([$id]);
        $_SESSION['message'] = ['success', "Reservation for {$r['name']} deleted."];
    } elseif (in_array($action, ['confirmed', 'cancelled'], true)) {
        $_SESSION['message'] = save_reservation($r, $action, $id)
            ? ['success', "Reservation for {$r['name']} $action."]
            : ['danger', "Not enough seats left to confirm {$r['name']}."];
    }
    redirect('admin.php?' . http_build_query(['dinner' => post('filter_dinner'), 'status' => post('filter_status')]));
}

/* ---------- List, with optional filters ---------- */
$dinner = $_GET['dinner'] ?? '';
$status = $_GET['status'] ?? '';
$dinner = is_string($dinner) && isset($dinners[$dinner]) ? $dinner : '';
$status = in_array($status, STATUSES, true) ? $status : '';

$stmt = db()->prepare(
    "SELECT * FROM reservations
     WHERE (? = '' OR dinner = ?) AND (? = '' OR status = ?)
     ORDER BY created_at DESC, id DESC"
);
$stmt->execute([$dinner, $dinner, $status, $status]);
$reservations = $stmt->fetchAll();

$message = $_SESSION['message'] ?? null;
unset($_SESSION['message']);
$badges = ['pending' => 'text-bg-warning', 'confirmed' => 'text-bg-success', 'cancelled' => 'text-bg-secondary'];

$title = 'Reservations';
include 'includes/header.php';
?>
<div class="container section">
    <div class="d-flex justify-content-between align-items-start gap-3">
        <h1>Reservations</h1>
        <form method="post" action="admin_logout.php">
            <?= csrf_field() ?>
            <button class="btn btn-outline-secondary btn-sm">Log out</button>
        </form>
    </div>

    <?php if ($message): ?>
        <div class="alert alert-<?= $message[0] ?>" role="status"><?= e($message[1]) ?></div>
    <?php endif ?>

    <h2 class="h4 mt-3">Seats taken</h2>
    <ul class="list-unstyled seats-taken">
        <?php foreach ($dinners as $key => $d): ?>
            <li><?= e($d['title']) ?>: <strong><?= $d['seats'] - seats_left($key) ?> of <?= $d['seats'] ?></strong></li>
        <?php endforeach ?>
    </ul>

    <form class="row g-2 align-items-end my-3" method="get">
        <div class="col-sm-auto">
            <label class="form-label" for="f-dinner">Dinner</label>
            <select class="form-select" id="f-dinner" name="dinner">
                <option value="">All dinners</option>
                <?php foreach ($dinners as $key => $d): ?>
                    <option value="<?= e($key) ?>" <?= $dinner === $key ? 'selected' : '' ?>><?= e($d['title']) ?></option>
                <?php endforeach ?>
            </select>
        </div>
        <div class="col-sm-auto">
            <label class="form-label" for="f-status">Status</label>
            <select class="form-select" id="f-status" name="status">
                <option value="">Any status</option>
                <?php foreach (STATUSES as $s): ?>
                    <option value="<?= $s ?>" <?= $status === $s ? 'selected' : '' ?>><?= ucfirst($s) ?></option>
                <?php endforeach ?>
            </select>
        </div>
        <div class="col-sm-auto"><button class="btn btn-primary">Filter</button></div>
    </form>

    <?php if (!$reservations): ?>
        <p>No reservations to show<?= $dinner || $status ? ' for this filter. <a href="admin.php">Show all</a>' : ' yet' ?>.</p>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr><th>Guest</th><th>Dinner</th><th>Seats</th><th>Notes</th><th>Booked</th><th>Status</th><th>Actions</th></tr>
                </thead>
                <tbody>
                <?php foreach ($reservations as $r): ?>
                    <tr>
                        <td>
                            <strong><?= e($r['name']) ?></strong><br>
                            <a href="mailto:<?= e($r['email']) ?>"><?= e($r['email']) ?></a><br><?= e($r['phone']) ?>
                        </td>
                        <td><?= e($dinners[$r['dinner']]['title'] ?? $r['dinner']) ?></td>
                        <td><?= $r['seats'] ?></td>
                        <td class="notes"><?= nl2br(e($r['notes'])) ?></td>
                        <td class="text-nowrap"><?= date('j M Y, H:i', strtotime($r['created_at'])) ?></td>
                        <td><span class="badge <?= $badges[$r['status']] ?>"><?= ucfirst($r['status']) ?></span></td>
                        <td>
                            <form method="post" class="d-flex gap-1">
                                <?= csrf_field() ?>
                                <input type="hidden" name="id" value="<?= $r['id'] ?>">
                                <input type="hidden" name="filter_dinner" value="<?= e($dinner) ?>">
                                <input type="hidden" name="filter_status" value="<?= e($status) ?>">
                                <?php if ($r['status'] !== 'confirmed'): ?>
                                    <button class="btn btn-sm btn-success" name="action" value="confirmed">Confirm</button>
                                <?php endif ?>
                                <?php if ($r['status'] !== 'cancelled'): ?>
                                    <button class="btn btn-sm btn-outline-secondary" name="action" value="cancelled">Cancel</button>
                                <?php endif ?>
                                <a class="btn btn-sm btn-outline-secondary" href="admin_edit.php?id=<?= $r['id'] ?>">Edit</a>
                                <button class="btn btn-sm btn-outline-danger" name="action" value="delete"
                                        onclick="return confirm('Delete this reservation for good?')">Delete</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach ?>
                </tbody>
            </table>
        </div>
    <?php endif ?>
</div>
<?php include 'includes/footer.php' ?>
