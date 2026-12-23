
<?php
include 'includes/header.php';

$isKurdish = ($currentLang === 'ku');

include 'includes/navbar.php';

$about = [
    'eyebrow' => $isKurdish
        ? 'زیاتر دەربارەی ئێمە بزانە'
        : 'GET TO KNOW US',

    'title' => $isKurdish
        ? 'دەربارەی ڕێبەری زانکۆکانی سلێمانی'
        : 'About Sulaimani Guide',

    'subtitle' => $isKurdish
        ? 'یارمەتیدانی خوێندکاران بۆ ناسینی زانکۆکان و هەڵبژاردنی داهاتووی خوێندنیان.'
        : 'Helping students discover universities and make informed decisions about their academic future.',

    'who_title' => $isKurdish
        ? 'ئێمە کێین؟'
        : 'Who we are',

    'who_text' => $isKurdish
        ? 'ڕێبەری زانکۆکانی سلێمانی پڕۆژەیەکی زانکۆییە کە زانیارییەکانی زانکۆ، کۆلێژ و بەشەکانی خوێندن لە یەک پلاتفۆرمدا کۆدەکاتەوە.'
        : 'Sulaimani Guide is a university project designed to bring information about universities, colleges and study programs together in one accessible platform.',

    'purpose' => $isKurdish
        ? 'ئامانجی ئێمە'
        : 'Our purpose',

    'features' => $isKurdish
        ? 'پلاتفۆرمەکە چی پێشکەش دەکات؟'
        : 'What our platform offers',

    'team_title' => $isKurdish
        ? 'تیمی پەرەپێدان'
        : 'Our development team',

    'team_text' => $isKurdish
        ? 'ئەم پڕۆژەیە لەلایەن تیمێکی خوێندکاری زانکۆوە پەرەی پێدراوە، بە ئامانجی بەکارهێنانی تەکنەلۆژیا بۆ خزمەتکردنی خوێندکاران.'
        : 'This platform was developed by a team of university students with the goal of using technology to improve access to educational information.',

    'cta_title' => $isKurdish
        ? 'ئامادەیت بۆ ناسینی داهاتووت؟'
        : 'Ready to explore your future?',

    'cta_text' => $isKurdish
        ? 'زانکۆ و بەشەکانی خوێندن بناسە.'
        : 'Discover universities and find the right study program.',

    'universities' => $isKurdish
        ? 'ناسینی زانکۆکان'
        : 'Explore universities',

    'majors' => $isKurdish
        ? 'ناسینی بەشەکان'
        : 'Explore majors'
];

$purposeCards = [
    [
        'icon' => 'target',
        'title' => $isKurdish ? 'ئەرکی ئێمە' : 'Our mission',
        'text' => $isKurdish
            ? 'ئاسانکردنی دەستگەیشتن بە زانیارییەکانی زانکۆکان.'
            : 'Make university information easy to find, understand and access.'
    ],
    [
        'icon' => 'eye',
        'title' => $isKurdish ? 'دیدگای ئێمە' : 'Our vision',
        'text' => $isKurdish
            ? 'یارمەتیدانی خوێندکاران بۆ هەڵبژاردنی ڕێگای دروستی خوێندن.'
            : 'Help every student choose the right academic path with confidence.'
    ],
    [
        'icon' => 'flag',
        'title' => $isKurdish ? 'ئامانجەکانمان' : 'Our goals',
        'text' => $isKurdish
            ? 'کۆکردنەوەی زانیارییەکانی خوێندن لە یەک شوێندا.'
            : 'Connect students with educational opportunities through one platform.'
    ]
];

$featureCards = [
    [
        'icon' => 'university',
        'title' => $isKurdish ? 'زانکۆکان' : 'University directory',
        'text' => $isKurdish
            ? 'ناسینی زانکۆ حکومی و ئەهلییەکان.'
            : 'Explore public and private universities in Sulaimani.'
    ],
    [
        'icon' => 'book-open',
        'title' => $isKurdish ? 'بەشەکانی خوێندن' : 'Study programs',
        'text' => $isKurdish
            ? 'زانیاری دەربارەی بەش و بەرنامەکانی خوێندن.'
            : 'Discover colleges, majors and academic programs.'
    ],
    [
        'icon' => 'search',
        'title' => $isKurdish ? 'گەڕان و فلتەرکردن' : 'Search and filters',
        'text' => $isKurdish
            ? 'بە ئاسانی ئەو زانیارییانە بدۆزەوە کە پێویستتن.'
            : 'Find relevant information using search and filtering tools.'
    ],
    [
        'icon' => 'languages',
        'title' => $isKurdish ? 'دوو زمان' : 'Bilingual interface',
        'text' => $isKurdish
            ? 'بەکارهێنانی پلاتفۆرمەکە بە کوردی و ئینگلیزی.'
            : 'Browse the platform in Kurdish and English.'
    ]
];
?>

<main class="ab-page">

    <!-- HERO -->
    <section class="ab-hero">
        <div class="ab-container">

            <span class="ab-eyebrow">
                <?= $about['eyebrow'] ?>
            </span>

            <h1><?= $about['title'] ?></h1>

            <p><?= $about['subtitle'] ?></p>

        </div>
    </section>

    <section class="ab-body">
        <div class="ab-container">

            <!-- WHO WE ARE -->
            <article class="ab-intro">

                <div class="ab-intro-icon">
                    <i data-lucide="graduation-cap"></i>
                </div>

                <div>
                    <h2><?= $about['who_title'] ?></h2>
                    <p><?= $about['who_text'] ?></p>
                </div>

            </article>

            <!-- PURPOSE -->
            <section class="ab-section">

                <h2 class="ab-section-title">
                    <?= $about['purpose'] ?>
                </h2>

                <div class="ab-purpose-grid">

                    <?php foreach ($purposeCards as $card): ?>

                        <article class="ab-card">

                            <div class="ab-card-icon">
                                <i data-lucide="<?= $card['icon'] ?>"></i>
                            </div>

                            <h3><?= $card['title'] ?></h3>

                            <p><?= $card['text'] ?></p>

                        </article>

                    <?php endforeach; ?>

                </div>

            </section>

            <!-- FEATURES -->
            <section class="ab-section">

                <h2 class="ab-section-title">
                    <?= $about['features'] ?>
                </h2>

                <div class="ab-features-grid">

                    <?php foreach ($featureCards as $card): ?>

                        <article class="ab-card">

                            <div class="ab-card-icon">
                                <i data-lucide="<?= $card['icon'] ?>"></i>
                            </div>

                            <h3><?= $card['title'] ?></h3>

                            <p><?= $card['text'] ?></p>

                        </article>

                    <?php endforeach; ?>

                </div>

            </section>

            <!-- DEVELOPMENT TEAM -->
            <section class="ab-team">

                <div class="ab-intro-icon">
                    <i data-lucide="users"></i>
                </div>

                <div>
                    <h2><?= $about['team_title'] ?></h2>
                    <p><?= $about['team_text'] ?></p>
                </div>

            </section>

            <!-- CALL TO ACTION -->
            <section class="ab-cta">

                <div>
                    <h2><?= $about['cta_title'] ?></h2>
                    <p><?= $about['cta_text'] ?></p>
                </div>

                <div class="ab-cta-actions">

                    <a href="universities.php?lang=<?= $currentLang ?>"
                       class="ab-button ab-button-primary">

                        <?= $about['universities'] ?>

                        <i data-lucide="arrow-right"></i>

                    </a>

                    <a href="majors.php?lang=<?= $currentLang ?>"
                       class="ab-button ab-button-secondary">

                        <?= $about['majors'] ?>

                    </a>

                </div>

            </section>

        </div>
    </section>

</main>

<?php include 'includes/footer.php'; ?>

</body>
</html>
