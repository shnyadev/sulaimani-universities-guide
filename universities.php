
<?php

require_once 'config/dbcon.php';
require_once 'includes/functions.php';
require_once 'includes/auth.php';

$search = isset($_GET['search']) && is_string($_GET['search'])
    ? trim($_GET['search']) : '';

$type = isset($_GET['type']) && is_string($_GET['type'])
    ? strtolower(trim($_GET['type'])) : '';

$universities = getUniversityBasic($dbh, $search, $type);

include 'includes/header.php';
$isKurdish = ($currentLang === 'ku');
include 'includes/navbar.php';
?>

<main class="universities-page">

    <!-- Page heading -->
    <section class="universities-hero">

        <div class="container">

            <span class="universities-label">
                <?= $isKurdish ? 'بژاردەکانت بناسە' : 'Discover your options' ?>
            </span>

            <h1><?= $isKurdish ? 'زانکۆکانی سلێمانی' : 'Universities in Sulaimani' ?></h1>

            <p>
                <?= $isKurdish
                    ? 'زانکۆکان بناسە و باشترین شوێن بۆ داهاتووت هەڵبژێرە.'
                    : 'Explore universities and find the right place for your future.' ?>
            </p>

        </div>

    </section>

    <!-- University list -->
    <section class="universities-section">

        <div class="container">

                <!-- Search and filters -->

        <div class="uni-filter-panel">

            <form class="uni-search-form"
                action="universities.php"
                method="GET">

                <i data-lucide="search"></i>

                <input
                    type="search"
                    name="search"
                    placeholder="<?= uiText('search_placeholder') ?>"
                    value="<?= htmlspecialchars($search, ENT_QUOTES, 'UTF-8') ?>"
                >

                <input type="hidden"
                    name="type"
                    value="<?= htmlspecialchars($type, ENT_QUOTES, 'UTF-8') ?>">

                <button type="submit">
                    <?= uiText('search') ?>
                </button>

            </form>

            <div class="uni-filter-buttons">

                <?php
                $filters = [
                    '' => 'all_universities',
                    'public' => 'public',
                    'private' => 'private'
                ];
                ?>

                <?php foreach ($filters as $value => $label): ?>

                    <a class="uni-filter-btn <?= $type === $value ? 'active' : '' ?>"
                    href="universities.php?<?= htmlspecialchars(http_build_query([
                        'type' => $value,
                        'search' => $search
                    ]), ENT_QUOTES, 'UTF-8') ?>">

                        <?= uiText($label) ?>

                    </a>

                <?php endforeach; ?>

                <?php if ($search !== '' || $type !== ''): ?>

                    <a href="universities.php"
                    class="uni-clear-filter">

                        <i data-lucide="x"></i>
                        <?= uiText('clear_filters') ?>

                    </a>

                <?php endif; ?>

            </div>

                </div>

        <div class="universities-heading">

            <h2><?= uiText('all_universities') ?></h2>

            <span>
                <?= count($universities) ?> <?= $isKurdish ? 'زانکۆ' : 'universities' ?>
            </span>

        </div>

            <?php if (empty($universities)): ?>

                <p><?= uiText('no_results') ?></p>

            <?php else: ?>

                <div class="universities-grid">

                    <?php foreach ($universities as $uni): ?>

                        <a class="uni-list-card"
                           href="university.php?id=<?= (int)$uni['id'] ?>">

                            <div class="uni-list-logo">

                                <?php if (!empty($uni['image'])): ?>

                                    <img
                                        src="assests/images/uni_logos/<?= htmlspecialchars($uni['image']) ?>"
                                        alt="<?= htmlspecialchars($uni['name']) ?>"
                                        loading="lazy">

                                <?php else: ?>

                                    <i data-lucide="university"></i>

                                <?php endif; ?>

                            </div>

                            <div class="uni-list-content">

                                <span class="uni-type-badge">
                                    <?= uiText(strtolower($uni['type'])) ?>
                                </span>

                                <h2>
                                    <?= htmlspecialchars($uni['name']) ?>
                                </h2>

                                <div class="uni-list-link">

                                    <span><?= uiText('view_details') ?></span>

                                    <i data-lucide="arrow-up-right"></i>

                                </div>

                            </div>

                        </a>

                    <?php endforeach; ?>

                </div>

            <?php endif; ?>

        </div>

    </section>

</main>

<?php include 'includes/footer.php'; ?>

</body>
</html>
