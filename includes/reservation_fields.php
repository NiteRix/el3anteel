<?php
// Form fields shared by reserve.php and admin_edit.php.
// Needs: $r (current values), $errors, $dinner_options (dinner key => dinner).

/** Bootstrap error class for a field. */
$invalid = fn($field) => isset($errors[$field]) ? 'is-invalid' : '';
$error = fn($field) => isset($errors[$field])
    ? '<div class="invalid-feedback" id="' . $field . '-error">' . e($errors[$field]) . '</div>' : '';
$aria = fn($field) => isset($errors[$field])
    ? 'aria-invalid="true" aria-describedby="' . $field . '-error"' : '';
?>
<div class="col-12">
    <label class="form-label" for="dinner">Dinner</label>
    <select class="form-select <?= $invalid('dinner') ?>" id="dinner" name="dinner" required <?= $aria('dinner') ?>>
        <option value="">Choose a dinner</option>
        <?php foreach ($dinner_options as $key => $d): $left = seats_left($key, (int) ($r['id'] ?? 0)); ?>
            <option value="<?= e($key) ?>" <?= $r['dinner'] === $key ? 'selected' : '' ?> <?= $left === 0 ? 'disabled' : '' ?>>
                <?= e($d['title']) ?>, <?= date('j F', strtotime($d['date'])) ?>
                (<?= $left === 0 ? 'sold out' : $left . ($left === 1 ? ' seat' : ' seats') . ' left' ?>)
            </option>
        <?php endforeach ?>
    </select>
    <?= $error('dinner') ?>
</div>
<div class="col-sm-8">
    <label class="form-label" for="name">Name</label>
    <input class="form-control <?= $invalid('name') ?>" id="name" name="name" maxlength="100" required
           autocomplete="name" value="<?= e($r['name']) ?>" <?= $aria('name') ?>>
    <?= $error('name') ?>
</div>
<div class="col-sm-4">
    <label class="form-label" for="seats">Seats</label>
    <input class="form-control <?= $invalid('seats') ?>" id="seats" name="seats" type="number" min="1"
           max="<?= MAX_SEATS_PER_BOOKING ?>" required value="<?= e($r['seats']) ?>" <?= $aria('seats') ?>>
    <?= $error('seats') ?>
</div>
<div class="col-sm-6">
    <label class="form-label" for="email">Email</label>
    <input class="form-control <?= $invalid('email') ?>" id="email" name="email" type="email" maxlength="150" required
           autocomplete="email" value="<?= e($r['email']) ?>" <?= $aria('email') ?>>
    <?= $error('email') ?>
</div>
<div class="col-sm-6">
    <label class="form-label" for="phone">Phone</label>
    <input class="form-control <?= $invalid('phone') ?>" id="phone" name="phone" type="tel" maxlength="30" required
           autocomplete="tel" value="<?= e($r['phone']) ?>" <?= $aria('phone') ?>>
    <?= $error('phone') ?>
</div>
<div class="col-12">
    <label class="form-label" for="notes">Allergies or requests (optional)</label>
    <textarea class="form-control <?= $invalid('notes') ?>" id="notes" name="notes" rows="3"
              maxlength="500" <?= $aria('notes') ?>><?= e($r['notes']) ?></textarea>
    <?= $error('notes') ?>
</div>
