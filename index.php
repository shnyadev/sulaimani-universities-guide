
<?php include __DIR__ . '/includes/header.php'; ?>

<?php include __DIR__ . '/includes/navbar.php'; ?>


<main>

    <?php
    $isKurdish = $currentLang === 'ku';

    $homeText = [
        'eyebrow' => $isKurdish
            ? 'هەنگاوێک بەرەو داهاتوو'
            : 'DISCOVER YOUR NEXT CHAPTER',

        'search' => $isKurdish
            ? 'گەڕان بۆ زانکۆ، کۆلێژ یان بەش...'
            : 'Find a university, college or major...',

        'explore' => $isKurdish ? 'گەڕان' : 'Explore',
        'all' => $isKurdish ? 'هەموو زانکۆکان' : 'All universities',
        'public' => $isKurdish ? 'حکومی' : 'Public',
        'private' => $isKurdish ? 'ئەهلی' : 'Private',
        'programs' => $isKurdish ? 'بەشەکانی خوێندن' : 'Study programs',
        'heading' => $isKurdish ? 'زانکۆکان بناسە' : 'Explore universities',
        'view' => $isKurdish ? 'بینینی هەموو' : 'View all',
        'description' => $isKurdish
            ? 'کۆلێژ و بەشەکان بناسە'
            : 'Explore colleges and majors'
    ];

    $featuredUniversities = [
        [
            'name' => $isKurdish
                ? 'زانکۆی سلێمانی'
                : 'University of Sulaimani',
            'type' => $homeText['public'],
            'image' => 'sulaimani.jpg',
            'search' => 'University of Sulaimani'
        ],
        [
            'name' => $isKurdish
                ? 'زانکۆی کۆمار'
                : 'Komar University',
            'type' => $homeText['private'],
            'image' => 'komar.jpg',
            'search' => 'Komar'
        ],
        [
            'name' => $isKurdish
                ? 'زانکۆی ئەمریکی لە عێراق'
                : 'American University of Iraq, Sulaimani',
            'type' => $homeText['private'],
            'image' => 'auis.jpg',
            'search' => 'American University'
        ]
    ];
    ?>

    <!-- HERO SECTION -->

    <section class="home-hero">

        <div class="container">

            <div class="home-hero-grid">

                <div class="home-hero-content">

                    <span class="home-eyebrow">
                        <?= $homeText['eyebrow'] ?>
                    </span>

                    <h1>
                        <?= uiText('hero_title') ?>
                    </h1>

                    <p>
                        <?= uiText('hero_description') ?>
                    </p>

                </div>

                <div class="home-hero-image">

                    <img
                        src="assests/images/hero-campus.jpg"
                        alt="University of Sulaimani campus"
                        fetchpriority="high"
                    >

                </div>

            </div>

            <!-- SEARCH BAR -->

            <form
                class="home-search"
                action="universities.php"
                method="GET"
            >

                <i data-lucide="search"></i>

                <input
                    type="search"
                    name="search"
                    placeholder="<?= $homeText['search'] ?>"
                    aria-label="<?= $homeText['search'] ?>"
                >

                <button type="submit">
                    <?= $homeText['explore'] ?>
                    <i data-lucide="arrow-right"></i>
                </button>

            </form>

        </div>

    </section>

    <!-- UNIVERSITY CATEGORIES -->

    <section class="home-discover">

        <div class="container">

            <div class="home-category-grid">

                <a href="universities.php"
                   class="home-category">

                    <i data-lucide="landmark"></i>

                    <span><?= $homeText['all'] ?></span>

                </a>

                <a href="universities.php?type=public"
                   class="home-category">

                    <i data-lucide="school"></i>

                    <span><?= $homeText['public'] ?></span>

                </a>

                <a href="universities.php?type=private"
                   class="home-category">

                    <i data-lucide="graduation-cap"></i>

                    <span><?= $homeText['private'] ?></span>

                </a>

                <a href="majors.php"
                   class="home-category">

                    <i data-lucide="book-open"></i>

                    <span><?= $homeText['programs'] ?></span>

                </a>

            </div>

            <!-- FEATURED UNIVERSITIES -->

            <div class="home-section-heading">

                <h2><?= $homeText['heading'] ?></h2>

                <a href="universities.php">

                    <?= $homeText['view'] ?>

                    <i data-lucide="arrow-right"></i>

                </a>

            </div>

            <div class="home-university-grid">

                <?php foreach ($featuredUniversities as $university): ?>

                    <a
                        class="home-university-card"
                        href="universities.php?search=<?= urlencode($university['search']) ?>"
                    >

                        <div class="home-card-image">

                            <img
                                src="assests/images/<?= htmlspecialchars($university['image'], ENT_QUOTES, 'UTF-8') ?>"
                                alt="<?= htmlspecialchars($university['name'], ENT_QUOTES, 'UTF-8') ?>"
                                loading="lazy"
                            >

                        </div>

                        <div class="home-card-content">

                            <span class="home-card-type">

                                <?= $university['type'] ?>

                            </span>

                            <h3>
                                <?= $university['name'] ?>
                            </h3>

                            <p>
                                <?= $homeText['description'] ?>
                            </p>

                            <span class="home-card-arrow">
                                <i data-lucide="arrow-up-right"></i>
                            </span>

                        </div>

                    </a>

                <?php endforeach; ?>

            </div>

        </div>

    </section>

</main>


<script>
document.addEventListener('DOMContentLoaded', function () {

    if (window.lucide) {
        lucide.createIcons();
    }

    const menuToggle = document.getElementById('menuToggle');
    const navLinks = document.getElementById('navLinks');

    menuToggle.addEventListener('click', function () {

        const isOpen = navLinks.classList.toggle('open');

        menuToggle.setAttribute('aria-expanded', isOpen);
    });
});
</script>

</body>
</html>
