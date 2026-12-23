<?php
require 'includes/functions.php';
$title = 'Chefs';
include 'includes/header.php';
?>
<div class="container section">
    <h1>The chefs</h1>
    <p class="lead">Four cooks take turns running the kitchen, wherever it happens to be.</p>

    <?php foreach ($chefs as $chef): ?>
        <article class="row g-4 gx-lg-5 align-items-center chef">
            <div class="col-md-5">
                <img class="chef-photo" src="assets/images/<?= $chef['photo'] ?>" loading="lazy"
                     alt="Food from <?= e($chef['name']) ?>’s kitchen">
            </div>
            <div class="col-md-7">
                <h2><?= e($chef['name']) ?></h2>
                <?php foreach ($chef['story'] as $paragraph): ?>
                    <p><?= e($paragraph) ?></p>
                <?php endforeach ?>
                <p>Cooking:
                    <?php foreach ($chef['cooks'] as $i => $key): ?><?= $i ? ' and ' : '' ?><a href="menus.php#<?= e($key) ?>"><?= e($dinners[$key]['title']) ?></a><?php endforeach ?>
                </p>
            </div>
        </article>
    <?php endforeach ?>
</div>
<?php include 'includes/footer.php' ?>
