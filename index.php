<?php
require 'includes/functions.php';
$upcoming = upcoming_dinners($dinners);
$next_key = array_key_first($upcoming);
$next = $next_key ? $upcoming[$next_key] : null;
$title = 'Pop-up supper club';
include 'includes/header.php';
?>
<section class="hero gingham" style="--cloth: <?= $next['cloth'] ?? '#c8372d' ?>">
    <img class="plate plate-1" src="assets/images/paella.jpg" alt="">
    <img class="plate plate-2" src="assets/images/greens.jpg" alt="">
    <img class="plate plate-3" src="assets/images/dumplings.jpg" alt="">
    <img class="plate plate-4" src="assets/images/tart.jpg" alt="">
    <div class="hero-card">
        <h1>One table, a new dinner every month</h1>
        <p>The Moving Table is a pop-up supper club. The theme, the chef and the room change each time.</p>
        <?php if ($next): ?>
            <p><strong>Next: <?= e($next['title']) ?></strong><br><?= nice_date($next['date']) ?></p>
        <?php endif ?>
        <a class="btn btn-primary" href="reserve.php<?= $next ? '?dinner=' . e($next_key) : '' ?>">Reserve a seat</a>
    </div>
</section>

<section class="container section">
    <div class="row gy-5 gx-lg-5">
        <div class="col-lg-5">
            <h2>How a night works</h2>
            <p>We borrow a room that isn’t a restaurant: a print works, a boatyard, a fish market after hours. A guest chef writes a four-course menu for it.</p>
            <p>Everyone sits down together at one long table and eats the same thing. Then we pack up and move on.</p>
            <p><a href="chefs.php">Meet the chefs</a></p>
        </div>
        <div class="col-lg-7">
            <h2>Coming up</h2>
            <?php if (!$upcoming): ?>
                <p>The next season is being planned. Check back soon for new dates.</p>
            <?php endif ?>
            <ul class="list-unstyled dates">
                <?php foreach ($upcoming as $key => $d): ?>
                    <li>
                        <span class="swatch gingham" style="--cloth: <?= $d['cloth'] ?>"></span>
                        <a href="menus.php#<?= e($key) ?>"><?= e($d['title']) ?></a>
                        <span><?= date('D j M', strtotime($d['date'])) ?></span>
                    </li>
                <?php endforeach ?>
            </ul>
        </div>
    </div>
</section>
<?php include 'includes/footer.php' ?>
