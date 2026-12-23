<?php
// Top part of every admin page: <head>, sidebar, top bar and flash messages.
// Before including it, a page sets:  $pageTitle  and  $activeNav

$pageTitle = $pageTitle ?? 'Admin';
$activeNav = $activeNav ?? '';

// menu items: key => [link, lucide icon, label]
$navItems = [
    'dashboard'    => ['index.php',        'layout-dashboard', 'Dashboard'],
    'universities' => ['universities.php', 'building-2',       'Universities'],
    'colleges'     => ['colleges.php',     'landmark',         'Colleges'],
    'majors'       => ['majors.php',       'book-open',        'Majors'],
    'news'         => ['news.php',         'newspaper',        'News'],
    'categories'   => ['categories.php',   'tags',             'News categories'],
    'messages'     => ['messages.php',     'mail',             'Messages'],
    'users'        => ['users.php',        'users',            'Users'],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title><?= e($pageTitle) ?> · Admin · Sulaimani Universities Guide</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="assets/admin.css">

    <script src="https://unpkg.com/lucide@0.468.0/dist/umd/lucide.min.js" defer></script>
    <script src="assets/admin.js" defer></script>
</head>
<body class="admin-body">

<div class="admin-shell">

    <!-- SIDEBAR -->
    <aside class="admin-sidebar" id="adminSidebar">

        <a href="index.php" class="admin-brand">
            <span class="admin-brand-icon"><i data-lucide="graduation-cap"></i></span>
            <span class="admin-brand-text">
                <strong>Uni Guide</strong>
                <small>Admin panel</small>
            </span>
        </a>

        <nav class="admin-nav">
            <?php foreach ($navItems as $key => [$href, $icon, $label]): ?>
                <a href="<?= e($href) ?>" class="<?= $activeNav === $key ? 'active' : '' ?>">
                    <i data-lucide="<?= e($icon) ?>"></i>
                    <span><?= e($label) ?></span>
                </a>
            <?php endforeach; ?>
        </nav>

        <a href="../index.php" class="admin-nav-site" target="_blank" rel="noopener">
            <i data-lucide="external-link"></i>
            <span>View website</span>
        </a>

    </aside>

    <div class="admin-overlay" id="adminOverlay"></div>

    <!-- MAIN AREA -->
    <div class="admin-main">

        <header class="admin-topbar">

            <button type="button" class="admin-menu-btn" id="adminMenuBtn" aria-label="Open menu">
                <i data-lucide="menu"></i>
            </button>

            <h1 class="admin-topbar-title"><?= e($pageTitle) ?></h1>

            <div class="admin-topbar-user">
                <span class="admin-avatar"><?= e(strtoupper(substr($adminUser['name'], 0, 1))) ?></span>
                <span class="admin-topbar-name"><?= e($adminUser['name']) ?></span>

                <form method="post" action="../logout.php">
                    <?= csrfField() ?>
                    <button type="submit" class="btn btn-light btn-sm" title="Log out">
                        <i data-lucide="log-out"></i>
                        <span>Log out</span>
                    </button>
                </form>
            </div>

        </header>

        <main class="admin-content">

            <?php foreach (takeFlashes() as $flash): ?>
                <div class="admin-alert admin-alert-<?= e($flash['type']) ?>" role="status">
                    <i data-lucide="<?= $flash['type'] === 'success' ? 'check-circle-2' : 'alert-circle' ?>"></i>
                    <span><?= e($flash['message']) ?></span>
                    <button type="button" class="admin-alert-close" aria-label="Dismiss">&times;</button>
                </div>
            <?php endforeach; ?>
