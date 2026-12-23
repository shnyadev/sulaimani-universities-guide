<?php
require_once __DIR__ . '/config/dbcon.php';
require_once __DIR__ . '/includes/functions.php';

$universities = getUniversityBasic($dbh);

include __DIR__ . '/includes/header.php';
include __DIR__ . '/includes/navbar.php';
?>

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

    $featuredUniversities = [];

    $featuredNames = [
        'University of Sulaimani',
        'Komar',
        'American University'
    ];

    foreach ($featuredNames as $featuredName) {
        foreach ($universities as $uni) {
            if (stripos(trim($uni['name']), $featuredName) === 0) {
                $featuredUniversities[] = $uni;
                break;
            }
        }
}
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
                        href="university.php?id=<?= (int)$university['id'] ?>"
                    >

                        <div class="home-card-image">

                            <img
                                src="assests/images/uni_logos/<?= htmlspecialchars($university['image'], ENT_QUOTES, 'UTF-8') ?>"
                                alt="<?= htmlspecialchars($university['name'], ENT_QUOTES, 'UTF-8') ?>"
                                loading="lazy"
                            >

                        </div>

                        <div class="home-card-content">

                            <span class="home-card-type">

                                <?= uiText(strtolower($university['type'])) ?>

                            </span>

                            <h3>
                                <?= htmlspecialchars($university['name'], ENT_QUOTES, 'UTF-8') ?>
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
                    <?php include 'includes/footer.php'; ?>

</body>
</html>
</body>
</html>
