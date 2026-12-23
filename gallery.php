<?php
require 'includes/functions.php';
$title = 'Photos';
include 'includes/header.php';
?>
<div class="container section">
    <h1>Photos</h1>
    <p class="lead">Tables, plates and what was left at the end of the night.</p>

    <div class="photo-grid">
        <?php foreach ($gallery as $file => $caption): ?>
            <figure>
                <img src="assets/images/<?= $file ?>" alt="<?= e($caption) ?>" loading="lazy">
                <figcaption><?= e($caption) ?></figcaption>
            </figure>
        <?php endforeach ?>
    </div>

    <section id="credits" class="mt-5">
        <h2 class="h4">Photo credits</h2>
        <p class="small">
            All photos are from Flickr, used under
            <a href="https://creativecommons.org/licenses/by/2.0/">CC BY 2.0</a>. Some are cropped or resized.
            Photographers:
            <?php $n = 0; foreach ($credits as $file => [$author, $url]): ?><?= $n++ ? ', ' : '' ?><a href="<?= e($url) ?>"><?= e($author) ?></a> (<?= basename($file, '.jpg') ?>)<?php endforeach ?>.
        </p>
    </section>
</div>
<?php include 'includes/footer.php' ?>
