<?php
require_once 'config/dbcon.php';
require_once 'includes/functions.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id) {
    header('Location: universities.php');
    exit;
}

$major = getMajor($dbh, $id);

if (!$major) {
    header('Location: universities.php');
    exit;
}

include 'includes/header.php';

$isKurdish = ($direction === 'rtl');
$language = $isKurdish ? 'ku' : 'en';

include 'includes/navbar.php';
?>

<main class="md-page">

    <!-- MAJOR HERO -->
    <section class="md-hero">
        <div class="md-container">

            <a class="md-back"
               href="colleges.php?id=<?= (int)$major['college_id'] ?>&amp;lang=<?= $language ?>">

                <i data-lucide="arrow-left"></i>

                <?= htmlspecialchars($major['college_name']) ?>
            </a>

            <div class="md-hero-content">

                <div class="md-hero-icon">
                    <i data-lucide="book-open"></i>
                </div>

                <div class="md-hero-text">

                    <span class="md-badge">
                        <?= $isKurdish
                            ? 'بەرنامەی خوێندن'
                            : 'Study program' ?>
                    </span>

                    <h1>
                        <?= htmlspecialchars($major['name']) ?>
                    </h1>

                    <a class="md-university-link"
                       href="university.php?id=<?= (int)$major['university_id'] ?>&amp;lang=<?= $language ?>">

                        <i data-lucide="university"></i>

                        <?= htmlspecialchars($major['university_name']) ?>
                    </a>

                    <p class="md-college-name">
                        <?= htmlspecialchars($major['college_name']) ?>
                    </p>

                </div>

            </div>
        </div>
    </section>


    <!-- MAJOR INFORMATION -->
    <section class="md-body">
        <div class="md-container">

            <div class="md-info-grid">

                <!-- DEGREE -->
                <div class="md-info-card">

                    <div class="md-info-icon">
                        <i data-lucide="graduation-cap"></i>
                    </div>

                    <div>
                        <span>
                            <?= $isKurdish
                                ? 'بڕوانامە'
                                : 'Degree level' ?>
                        </span>

                        <strong>
                            <?= htmlspecialchars(
                                $major['degree_level'] ?? '—'
                            ) ?>
                        </strong>
                    </div>

                </div>


                <!-- DURATION -->
                <div class="md-info-card">

                    <div class="md-info-icon">
                        <i data-lucide="calendar"></i>
                    </div>

                    <div>
                        <span>
                            <?= $isKurdish
                                ? 'ماوەی خوێندن'
                                : 'Duration' ?>
                        </span>

                        <strong>
                            <?php if (!empty($major['duration_years'])): ?>

                                <?= (int)$major['duration_years'] ?>

                                <?= $isKurdish ? 'ساڵ' : 'years' ?>

                            <?php else: ?>

                                —

                            <?php endif; ?>
                        </strong>
                    </div>

                </div>


                <!-- STUDY LANGUAGE -->
                <div class="md-info-card">

                    <div class="md-info-icon">
                        <i data-lucide="languages"></i>
                    </div>

                    <div>
                        <span>
                            <?= $isKurdish
                                ? 'زمانی خوێندن'
                                : 'Study language' ?>
                        </span>

                        <strong>
                            <?= htmlspecialchars(
                                $major['study_language'] ?? '—'
                            ) ?>
                        </strong>
                    </div>

                </div>

            </div>


            <!-- DESCRIPTION -->
            <article class="md-description">

                <div class="md-description-heading">

                    <i data-lucide="file-text"></i>

                    <h2>
                        <?= $isKurdish
                            ? 'دەربارەی ئەم بەرنامەیە'
                            : 'About this program' ?>
                    </h2>

                </div>

                <?php if (!empty($major['description'])): ?>

                    <p>
                        <?= nl2br(htmlspecialchars(
                            $major['description']
                        )) ?>
                    </p>

                <?php else: ?>

                    <p class="md-empty-text">
                        <?= $isKurdish
                            ? 'هێشتا هیچ زانیارییەک زیاد نەکراوە.'
                            : 'No description is available yet.' ?>
                    </p>

                <?php endif; ?>

            </article>


            <!-- BACK BUTTON -->
            <div class="md-actions">

                <a class="md-back-button"
                   href="colleges.php?id=<?= (int)$major['college_id'] ?>&amp;lang=<?= $language ?>">

                    <i data-lucide="arrow-left"></i>

                    <?= $isKurdish
                        ? 'گەڕانەوە بۆ کۆلێژ'
                        : 'Explore other study programs' ?>

                </a>

            </div>

        </div>
    </section>

</main>

<?php include 'includes/footer.php'; ?>