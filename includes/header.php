<?php
require_once __DIR__ . '/functions.php';

$pageTitle = $pageTitle ?? 'Campus Events Manager';
$activePage = $activePage ?? basename($_SERVER['PHP_SELF'] ?? '');
$navigation = [
    'arrays.php' => 'Arrays',
    'events.php' => 'Events',
    'add.php' => 'Add Event',
    'live.html' => 'Live Demo',
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle) ?> | Campus Events Manager</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<header class="site-header">
    <div class="container header-content">
        <a class="brand" href="events.php">Campus Events Manager</a>
        <nav aria-label="Main navigation">
            <?php foreach ($navigation as $page => $label): ?>
                <a href="<?= e($page) ?>"<?= $activePage === $page ? ' class="active" aria-current="page"' : '' ?>><?= e($label) ?></a>
            <?php endforeach; ?>
        </nav>
    </div>
</header>
<main class="container">
