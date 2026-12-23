
<?php
require_once 'config/dbcon.php';
require_once 'includes/functions.php';

$search = trim((string)($_GET['search'] ?? ''));

$universityId = (int)($_GET['university'] ?? 0);
$collegeId = (int)($_GET['college'] ?? 0);
$degree = (string)($_GET['degree'] ?? '');

$majors = getAllMajors(
    $dbh,
    $search,
    $universityId,
    $collegeId,
    $degree
);

$universities = getUniversityBasic($dbh);
$colleges = getMajorFilterColleges($dbh);
$degrees = getDegreeLevels($dbh);

include 'includes/header.php';

$isKurdish = ($direction === 'rtl');
$language = $isKurdish ? 'ku' : 'en';

include 'includes/navbar.php';
?>

<main class="mp-page">

    <!-- HERO SECTION -->
    <section class="mp-hero">
        <div class="mp-container">

            <span class="mp-eyebrow">
                <?= $isKurdish
                    ? 'داهاتووت هەڵبژێرە'
                    : 'DISCOVER YOUR FUTURE' ?>
            </span>

            <h1>
                <?= $isKurdish
                    ? 'بەرنامەکانی خوێندن بناسە'
                    : 'Explore study programs' ?>
            </h1>

            <p>
                <?= $isKurdish
                    ? 'بەش و بەرنامەکانی خوێندن لە زانکۆکانی سلێمانی بدۆزەوە.'
                    : 'Discover academic programs across universities in Sulaimani and find the right path for your future.' ?>
            </p>

        </div>
    </section>

    <!-- SEARCH AND FILTERS -->
    <section class="mp-body">
        <div class="mp-container">

            <form method="get"
                  action="majors.php"
                  class="mp-filter-panel">

                <input type="hidden"
                       name="lang"
                       value="<?= $language ?>">

                <div class="mp-search">

                    <i data-lucide="search"></i>

                    <input type="search"
                           name="search"
                           aria-label="<?= $isKurdish ? 'گەڕان' : 'Search programs' ?>"
                           value="<?= htmlspecialchars($search) ?>"
                           placeholder="<?= $isKurdish
                               ? 'بەشێک بدۆزەوە...'
                               : 'Search for a major...' ?>">

                    <button type="submit">
                        <?= $isKurdish ? 'گەڕان' : 'Search' ?>
                    </button>

                </div>

                <div class="mp-filters">

                    <!-- UNIVERSITY FILTER -->
                    <div class="mp-filter-group">

                        <label for="mp-university">
                            <?= $isKurdish ? 'زانکۆ' : 'University' ?>
                        </label>

                        <select name="university"
                                id="mp-university">

                            <option value="0">
                                <?= $isKurdish
                                    ? 'هەموو زانکۆکان'
                                    : 'All universities' ?>
                            </option>

                            <?php foreach ($universities as $university): ?>

                                <option
                                    value="<?= (int)$university['id'] ?>"
                                    <?= $universityId === (int)$university['id']
                                        ? 'selected' : '' ?>>

                                    <?= htmlspecialchars($university['name']) ?>

                                </option>

                            <?php endforeach; ?>

                        </select>
                    </div>

                    <!-- COLLEGE FILTER -->
                    <div class="mp-filter-group">

                        <label for="mp-college">
                            <?= $isKurdish ? 'کۆلێژ' : 'College' ?>
                        </label>

                        <select name="college"
                                id="mp-college">

                            <option value="0">
                                <?= $isKurdish
                                    ? 'هەموو کۆلێژەکان'
                                    : 'All colleges' ?>
                            </option>

                            <?php foreach ($colleges as $college): ?>

                                <option
                                    value="<?= (int)$college['id'] ?>"
                                    data-university="<?= (int)$college['university_id'] ?>"
                                    <?= $collegeId === (int)$college['id']
                                        ? 'selected' : '' ?>>

                                    <?= htmlspecialchars(
                                        $college['name'] . ' — ' .
                                        $college['university_name']
                                    ) ?>

                                </option>

                            <?php endforeach; ?>

                        </select>
                    </div>

                    <!-- DEGREE FILTER -->
                    <div class="mp-filter-group">

                        <label for="mp-degree">
                            <?= $isKurdish
                                ? 'بڕوانامە'
                                : 'Degree level' ?>
                        </label>

                        <select name="degree" id="mp-degree">

                            <option value="">
                                <?= $isKurdish
                                    ? 'هەموو بڕوانامەکان'
                                    : 'All degree levels' ?>
                            </option>

                            <?php foreach ($degrees as $level): ?>

                                <option
                                    value="<?= htmlspecialchars($level) ?>"
                                    <?= $degree === $level
                                        ? 'selected' : '' ?>>

                                    <?= htmlspecialchars($level) ?>

                                </option>

                            <?php endforeach; ?>

                        </select>
                    </div>

                    <a class="mp-reset"
                       href="majors.php?lang=<?= $language ?>">

                        <i data-lucide="rotate-ccw"></i>

                        <?= $isKurdish
                            ? 'پاککردنەوە'
                            : 'Reset filters' ?>

                    </a>

                </div>

            </form>

            <!-- RESULTS HEADING -->
            <div class="mp-results-heading">

                <h2>
                    <?= $isKurdish
                        ? 'بەرنامەکانی خوێندن'
                        : 'Available study programs' ?>
                </h2>

                <span>
                    <?= count($majors) ?>
                    <?= $isKurdish ? 'بەرنامە' : 'programs found' ?>
                </span>

            </div>

            <!-- MAJOR CARDS -->
            <?php if (!empty($majors)): ?>

                <div class="mp-grid">

                    <?php foreach ($majors as $major): ?>

                        <article class="mp-card">

                            <div class="mp-card-top">

                                <div class="mp-card-icon">
                                    <i data-lucide="book-open"></i>
                                </div>

                                <span class="mp-degree">
                                    <?= htmlspecialchars(
                                        $major['degree_level'] ?? '—'
                                    ) ?>
                                </span>

                            </div>

                            <h3>
                                <?= htmlspecialchars($major['name']) ?>
                            </h3>

                            <div class="mp-card-university">

                                <i data-lucide="university"></i>

                                <?= htmlspecialchars(
                                    $major['university_name']
                                ) ?>

                            </div>

                            <p class="mp-card-college">
                                <?= htmlspecialchars(
                                    $major['college_name']
                                ) ?>
                            </p>

                            <div class="mp-card-meta">

                                <span>
                                    <i data-lucide="calendar"></i>

                                    <?php if (!empty($major['duration_years'])): ?>

                                        <?= (int)$major['duration_years'] ?>
                                        <?= $isKurdish ? 'ساڵ' : 'years' ?>

                                    <?php else: ?>

                                        —

                                    <?php endif; ?>

                                </span>

                                <span>
                                    <i data-lucide="languages"></i>

                                    <?= htmlspecialchars(
                                        $major['study_language'] ?? '—'
                                    ) ?>
                                </span>

                            </div>

                            <a class="mp-card-link"
                               href="major.php?id=<?= (int)$major['id'] ?>&amp;lang=<?= $language ?>">

                                <?= $isKurdish
                                    ? 'بینینی وردەکاری'
                                    : 'View program details' ?>

                                <i data-lucide="arrow-right"></i>

                            </a>

                        </article>

                    <?php endforeach; ?>

                </div>

            <?php else: ?>

                <div class="mp-empty">

                    <i data-lucide="search-x"></i>

                    <h2>
                        <?= $isKurdish
                            ? 'هیچ بەرنامەیەک نەدۆزرایەوە'
                            : 'No programs found' ?>
                    </h2>

                    <p>
                        <?= $isKurdish
                            ? 'هەوڵ بدە گەڕانەکەت بگۆڕیت.'
                            : 'Try changing your search or filters.' ?>
                    </p>

                    <a href="majors.php?lang=<?= $language ?>">
                        <?= $isKurdish
                            ? 'بینینی هەموو بەرنامەکان'
                            : 'View all programs' ?>
                    </a>

                </div>

            <?php endif; ?>

        </div>
    </section>

</main>

<script>
const universityFilter = document.getElementById('mp-university');
const collegeFilter = document.getElementById('mp-college');
const degreeFilter = document.getElementById('mp-degree');

function updateColleges() {
    const universityId = universityFilter.value;

    Array.from(collegeFilter.options).forEach(option => {
        const available =
            option.value === '0' ||
            universityId === '0' ||
            option.dataset.university === universityId;

        option.hidden = !available;
        option.disabled = !available;
    });

    if (collegeFilter.selectedOptions[0]?.disabled) {
        collegeFilter.value = '0';
    }
}

universityFilter.addEventListener('change', () => {
    collegeFilter.value = '0';
    updateColleges();
    universityFilter.form.requestSubmit();
});

collegeFilter.addEventListener('change', () => {
    collegeFilter.form.requestSubmit();
});

degreeFilter.addEventListener('change', () => {
    degreeFilter.form.requestSubmit();
});

updateColleges();
</script>

<?php include 'includes/footer.php'; ?>
