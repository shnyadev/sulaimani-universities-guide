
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
include 'includes/navbar.php';
?>

<main class="universities-page">

    <!-- Page heading -->
    <section class="universities-hero">

        <div class="container">

            <span class="universities-label">
                Discover your options
            </span>

            <h1>Universities in Sulaimani</h1>

            <p>
                Explore universities and find the right
                place for your future.
            </p>

        </div>

    </section>

    <!-- University list -->
    <section class="universities-section">

        <div class="container">

            <div class="universities-heading">

                <h2>All universities</h2>

                <span>
                    <?= count($universities) ?> universities
                </span>

            </div>

            <?php if (empty($universities)): ?>

                <p>No universities found.</p>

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
                                    <?= htmlspecialchars(ucfirst($uni['type'])) ?>
                                </span>

                                <h2>
                                    <?= htmlspecialchars($uni['name']) ?>
                                </h2>

                                <div class="uni-list-link">

                                    <span>View details</span>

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
