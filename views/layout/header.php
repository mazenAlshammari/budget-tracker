<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($title ?? 'Budget Tracker') ?> | Budget Tracker</title>
    <meta name="description" content="Track your personal budget and daily expenses: add, edit and review spending by category and month.">
    <link rel="icon" href="favicon.svg" type="image/svg+xml">
    <link rel="stylesheet" href="css/style.css">
    <script src="js/validation.js" defer></script>
</head>
<body>
<header class="topbar">
    <div class="container topbar-inner">
        <a class="brand" href="<?= url(current_user_id() ? 'expenses' : 'login') ?>">💰 Budget Tracker</a>
        <nav class="nav">
            <?php if (current_user_id()): ?>
                <span class="hello">Hi, <?= e($_SESSION['user_name']) ?></span>
                <a href="<?= url('expenses') ?>">Expenses</a>
                <a href="<?= url('create') ?>">Add</a>
                <a href="<?= url('logout') ?>">Log out</a>
            <?php else: ?>
                <a href="<?= url('login') ?>">Log in</a>
                <a href="<?= url('register') ?>">Register</a>
            <?php endif; ?>
        </nav>
    </div>
</header>
<main class="container">
<?php if ($flash): ?>
    <div class="alert alert-<?= e($flash['type']) ?>"><?= e($flash['message']) ?></div>
<?php endif; ?>
<?php if (!empty($errors)): ?>
    <div class="alert alert-error">
        <ul><?php foreach ($errors as $err): ?><li><?= e($err) ?></li><?php endforeach; ?></ul>
    </div>
<?php endif; ?>
