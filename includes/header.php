<?php
// Set $title before including this file.
$pages = [
    'index.php'   => 'Home',
    'menus.php'   => 'Menus',
    'chefs.php'   => 'Chefs',
    'gallery.php' => 'Photos',
    'reserve.php' => 'Reserve a seat',
];
$current = basename($_SERVER['SCRIPT_NAME']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($title) ?> | The Moving Table</title>
    <link rel="icon" href="data:,">
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/style.css">

    <!-- Tailwind utilities, all prefixed with "tw:" so they never clash with Bootstrap's class names.
         Tailwind's own reset (preflight) is left out because Bootstrap already has one. -->
    <style type="text/tailwindcss">
        @import "tailwindcss/theme" prefix(tw);
        @import "tailwindcss/utilities" prefix(tw);
    </style>
    <script src="assets/js/tailwind.js"></script>
</head>
<body>
<nav class="navbar navbar-expand-md sticky-top">
    <div class="container">
        <a class="navbar-brand" href="index.php">The Moving Table</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav"
                aria-controls="nav" aria-expanded="false" aria-label="Open or close the menu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="nav">
            <ul class="navbar-nav ms-auto">
                <?php foreach ($pages as $file => $label): ?>
                    <li class="nav-item">
                        <a class="nav-link <?= $file === $current ? 'active' : '' ?>" href="<?= $file ?>"
                           <?= $file === $current ? 'aria-current="page"' : '' ?>><?= $label ?></a>
                    </li>
                <?php endforeach ?>
            </ul>
        </div>
    </div>
</nav>
<main>
