<?php
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/language.php';

$activePage = basename($_SERVER['SCRIPT_NAME']);

$englishQuery = http_build_query(
    array_merge($_GET, ['lang' => 'en'])
);

$kurdishQuery = http_build_query(
    array_merge($_GET, ['lang' => 'ku'])
);
?>

<header class="site-header">

    <div class="container navbar">

        <!-- Website Logo -->
        <a href=<?php
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/language.php';

$activePage = basename($_SERVER['SCRIPT_NAME']);

$englishQuery = http_build_query(
    array_merge($_GET, ['lang' => 'en'])
);

$kurdishQuery = http_build_query(
    array_merge($_GET, ['lang' => 'ku'])
);
?>

<header class="site-header">

    <div class="container navbar">

        <!-- Website Logo -->
        <a href="index.php" class="brand">

            <div class="brand-icon">
                <i data-lucide="graduation-cap"></i>
            </div>

            <div class="brand-text">

                <span class="brand-name">
                    <?= uiText('site_name') ?>
                </span>

                <span class="brand-tagline">
                    <?= uiText('site_tagline') ?>
                </span>

            </div>

        </a>

        <!-- Navigation Links -->
        <nav class="nav-links" id="navLinks">

            <a href="index.php"
               class="<?= $activePage === 'index.php' ? 'active' : '' ?>">
                <?= uiText('home') ?>
            </a>

            <a href="universities.php"
            class="<?= in_array($activePage, ['universities.php', 'university.php', 'colleges.php'], true) ? 'active' : '' ?>">
                <?= uiText('universities') ?>
            </a>

            <a href="majors.php"
            class="<?= in_array($activePage, ['majors.php', 'major.php'], true) ? 'active' : '' ?>">
                <?= uiText('majors') ?>
            </a>

            <a href="quiz.php"
            class="<?= $activePage === 'quiz.php' ? 'active' : '' ?>">
                <?= uiText('major_quiz') ?>
            </a>

           <a href="about.php"
            class="<?= $activePage === 'about.php' ? 'active' : '' ?>">
                <?= uiText('about') ?>
            </a>

           <a href="contact.php"
            class="<?= $activePage === 'contact.php' ? 'active' : '' ?>">
                <?= uiText('contact') ?>
            </a>

            <!-- Mobile Authentication -->
            <div class="mobile-auth">
                <?php include __DIR__ . '/auth_nav.php'; ?>
            </div>

            </nav>

        <!-- Navigation Actions -->
        <div class="nav-actions">

            <!-- Language Switcher -->
            <div class="language-switcher">

                <i data-lucide="globe"></i>

                <a href="?<?= htmlspecialchars($englishQuery, ENT_QUOTES, 'UTF-8') ?>"
                   class="<?= $currentLang === 'en' ? 'selected' : '' ?>">
                    EN
                </a>

                <span class="language-divider"></span>

                <a href="?<?= htmlspecialchars($kurdishQuery, ENT_QUOTES, 'UTF-8') ?>"
                   class="<?= $currentLang === 'ku' ? 'selected' : '' ?>">
                    کوردی
                </a>

            </div>

            <!-- Desktop Authentication -->
            <div class="desktop-auth">
                <?php include __DIR__ . '/auth_nav.php'; ?>
            </div>

            <!-- Mobile Menu -->
            <button type="button"
                    class="menu-toggle"
                    id="menuToggle"
                    aria-label="Toggle navigation"
                    aria-controls="navLinks"
                    aria-expanded="false">

                <i data-lucide="menu"></i>

            </button>

        </div>

    </div>

</header>
"index.php" class="brand">

            <div class="brand-icon">
                <i data-lucide="graduation-cap"></i>
            </div>

            <div class="brand-text">

                <span class="brand-name">
                    <?= uiText('site_name') ?>
                </span>

                <span class="brand-tagline">
                    <?= uiText('site_tagline') ?>
                </span>

            </div>

        </a>

        <!-- Navigation Links -->
        <nav class="nav-links" id="navLinks">

            <a href="index.php"
               class="<?= $activePage === 'index.php' ? 'active' : '' ?>">
                <?= uiText('home') ?>
            </a>

            <a href="universities.php"
            class="<?= in_array($activePage, ['universities.php', 'university.php', 'colleges.php'], true) ? 'active' : '' ?>">
                <?= uiText('universities') ?>
            </a>

            <a href="majors.php"
            class="<?= in_array($activePage, ['majors.php', 'major.php'], true) ? 'active' : '' ?>">
                <?= uiText('majors') ?>
            </a>

           <a href="about.php"
            class="<?= $activePage === 'about.php' ? 'active' : '' ?>">
                <?= uiText('about') ?>
            </a>

           <a href="contact.php"
            class="<?= $activePage === 'contact.php' ? 'active' : '' ?>">
                <?= uiText('contact') ?>
            </a>

            <!-- Mobile Authentication -->
            <div class="mobile-auth">
                <?php include __DIR__ . '/auth_nav.php'; ?>
            </div>

            </nav>

        <!-- Navigation Actions -->
        <div class="nav-actions">

            <!-- Language Switcher -->
            <div class="language-switcher">

                <i data-lucide="globe"></i>

                <a href="?<?= htmlspecialchars($englishQuery, ENT_QUOTES, 'UTF-8') ?>"
                   class="<?= $currentLang === 'en' ? 'selected' : '' ?>">
                    EN
                </a>

                <span class="language-divider"></span>

                <a href="?<?= htmlspecialchars($kurdishQuery, ENT_QUOTES, 'UTF-8') ?>"
                   class="<?= $currentLang === 'ku' ? 'selected' : '' ?>">
                    کوردی
                </a>

            </div>

            <!-- Desktop Authentication -->
            <div class="desktop-auth">
                <?php include __DIR__ . '/auth_nav.php'; ?>
            </div>

            <!-- Mobile Menu -->
            <button type="button"
                    class="menu-toggle"
                    id="menuToggle"
                    aria-label="Toggle navigation"
                    aria-controls="navLinks"
                    aria-expanded="false">

                <i data-lucide="menu"></i>

            </button>

        </div>

    </div>

</header>
