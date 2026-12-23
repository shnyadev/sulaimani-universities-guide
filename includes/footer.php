<?php
require_once __DIR__ . '/language.php';

$footerText = $currentLang === 'ku' ? [
    'description' => 'یارمەتیدانی خوێندکاران بۆ ناسینی زانکۆکان و هەڵبژاردنی داهاتووی خوێندنیان.',
    'quick_links' => 'بەستەرە خێراکان',
    'explore' => 'گەڕان',
    'contact' => 'پەیوەندی',
    'location' => 'سلێمانی، هەرێمی کوردستان، عێراق',
    'rights' => 'هەموو مافەکان پارێزراون.',
    'designed' => 'دروستکراوە بۆ خوێندکاران'
] : [
    'description' => 'Helping students discover universities and choose the right academic future.',
    'quick_links' => 'Quick links',
    'explore' => 'Explore',
    'contact' => 'Contact',
    'location' => 'Sulaimani, Kurdistan Region, Iraq',
    'rights' => 'All rights reserved.',
    'designed' => 'Designed for students'
];
?>

<footer class="sg-footer">

    <div class="container sg-footer-container">

        <div class="sg-footer-grid">

            <!-- Website Brand -->
            <div class="sg-footer-brand">

                <a href="index.php" class="sg-footer-logo">
                    <i data-lucide="graduation-cap"></i>
                    <span><?= uiText('site_name') ?></span>
                </a>

                <p><?= $footerText['description'] ?></p>

            </div>

            <!-- Quick Links -->
            <div class="sg-footer-column">

                <h3><?= $footerText['quick_links'] ?></h3>

                <a href="index.php">
                    <?= uiText('home') ?>
                </a>

                <a href="about.php">
                    <?= uiText('about') ?>
                </a>

                <a href="contact.php">
                    <?= uiText('contact') ?>
                </a>

            </div>

            <!-- Explore -->
            <div class="sg-footer-column">

                <h3><?= $footerText['explore'] ?></h3>

                <a href="universities.php">
                    <?= uiText('universities') ?>
                </a>

                <a href="majors.php">
                    <?= uiText('majors') ?>
                </a>

            </div>

            <!-- Contact -->
            <div class="sg-footer-column">

                <h3><?= $footerText['contact'] ?></h3>

                <div class="sg-footer-location">
                    <i data-lucide="map-pin"></i>
                    <span><?= $footerText['location'] ?></span>
                </div>

                <a href="contact.php">
                    <?= uiText('contact') ?>
                </a>

            </div>

        </div>

        <!-- Copyright -->
        <div class="sg-footer-bottom">

            <p>
                &copy; <?= date('Y') ?>
                <?= uiText('site_name') ?>.
                <?= $footerText['rights'] ?>
            </p>

            <p class="sg-footer-credit">
                <i data-lucide="graduation-cap"></i>
                <?= $footerText['designed'] ?>
            </p>

        </div>

    </div>

</footer>