
<?php
require_once 'config/dbcon.php';
require_once 'includes/functions.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id) {
    header('Location: universities.php');
    exit;
}

$college = getCollege($dbh, $id);

if (!$college) {
    header('Location: universities.php');
    exit;
}

$majors = getMajorsByCollege($dbh, $id);

include 'includes/header.php';
include 'includes/navbar.php';
?>

<main class="cd-page">

    <!-- College header -->

    <section class="cd-hero">

        <div class="container">

            <a class="cd-back"
               href="university.php?id=<?= (int)$college['university_id'] ?>">

                <i data-lucide="arrow-left"></i>

                <?= htmlspecialchars($college['university_name']) ?>

            </a>

            <div class="cd-hero-content">

                <div class="cd-icon">
                    <i data-lucide="graduation-cap"></i>
                </div>

                <div class="cd-hero-text">

                    <span class="cd-label">College</span>

                    <h1>
                        <?= htmlspecialchars($college['name']) ?>
                    </h1>

                    <p>
                        <i data-lucide="university"></i>

                        <?= htmlspecialchars($college['university_name']) ?>
                    </p>

                </div>

            </div>

        </div>

    </section>

    <!-- Study programs -->

    <section class="cd-body">

        <div class="container">

            <div class="cd-heading">

                <h2>Study programs</h2>

                <span><?= count($majors) ?> majors</span>

            </div>

            <?php if (empty($majors)): ?>

                <div class="cd-empty">

                    <div class="cd-empty-icon">
                        <i data-lucide="book-open"></i>
                    </div>

                    <h3>No study programs available yet</h3>

                    <p>
                        Study programs will appear here
                        once they are added.
                    </p>

                    <a class="cd-empty-button"
                       href="university.php?id=<?= (int)$college['university_id'] ?>">

                        <i data-lucide="arrow-left"></i>

                        Back to university

                    </a>

                </div>

            <?php else: ?>

                <div class="cd-majors-grid">

                    <?php foreach ($majors as $major): ?>

                        <a class="cd-major-card"
                           href="major.php?id=<?= (int)$major['id'] ?>">

                            <div class="cd-major-icon">
                                <i data-lucide="book-open"></i>
                            </div>

                            <div class="cd-major-content">

                                <h3>
                                    <?= htmlspecialchars($major['name']) ?>
                                </h3>

                                <p>
                                    <?= htmlspecialchars($major['degree_level'] ?? '') ?>
                                </p>

                            </div>

                            <i class="cd-major-arrow"
                               data-lucide="arrow-up-right"></i>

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
