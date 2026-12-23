<?php
require 'includes/functions.php';
$upcoming = upcoming_dinners($dinners);
$title = 'Menus';
include 'includes/header.php';
?>
<div class="container section">
    <h1>This season’s menus</h1>
    <p class="lead">Every dinner is four courses at a set price. Tell us about allergies when you reserve.</p>

    <!-- The grid itself is CSS Grid (see .menu-grid in style.css). The cards are styled with Tailwind. -->
    <div class="menu-grid">
        <?php foreach ($dinners as $key => $d): ?>
            <article id="<?= e($key) ?>" style="--cloth: <?= $d['cloth'] ?>"
                     class="menu-card tw:group tw:bg-white tw:rounded-sm tw:overflow-hidden tw:text-center tw:shadow-md tw:transition tw:duration-300 tw:hover:-translate-y-1 tw:hover:shadow-xl">
                <div class="gingham tw:flex tw:justify-center tw:py-6">
                    <img src="assets/images/<?= $d['photo'] ?>" alt="<?= e($d['alt']) ?>" width="640" height="640" loading="lazy"
                         class="tw:size-48 tw:rounded-full tw:object-cover tw:border-8 tw:border-white tw:shadow-lg tw:transition-transform tw:duration-700 tw:group-hover:rotate-12 tw:group-hover:scale-105 tw:motion-reduce:transform-none">
                </div>
                <header class="tw:px-6 tw:pt-6">
                    <h2 class="tw:text-3xl tw:mb-2"><?= e($d['title']) ?></h2>
                    <p class="tw:mb-0"><?= e($d['intro']) ?></p>
                </header>
                <?php foreach ($d['menu'] as $dish => $detail): ?>
                    <div class="tw:px-6">
                        <h3 class="tw:text-lg tw:font-bold tw:mb-0"><?= e($dish) ?></h3>
                        <p class="tw:text-sm tw:mb-0"><?= e($detail) ?></p>
                    </div>
                <?php endforeach ?>
                <footer class="tw:mx-6 tw:py-5 tw:border-0 tw:border-t-2 tw:border-dashed tw:border-(--cloth)">
                    <p class="tw:mb-1 tw:font-bold"><?= nice_date($d['date']) ?><br><?= e($d['time']) ?></p>
                    <p class="tw:mb-4 tw:text-sm"><?= e($d['place']) ?><br>Cooked by <?= e($d['chef']) ?>. $<?= $d['price'] ?> per seat.</p>
                    <?php if (isset($upcoming[$key])): ?>
                        <a class="btn btn-primary" href="reserve.php?dinner=<?= e($key) ?>"
                           aria-label="Reserve a seat at <?= e($d['title']) ?>">Reserve a seat</a>
                    <?php else: ?>
                        <p class="tw:mb-0">This dinner has finished.</p>
                    <?php endif ?>
                </footer>
            </article>
        <?php endforeach ?>
    </div>
</div>
<?php include 'includes/footer.php' ?>
