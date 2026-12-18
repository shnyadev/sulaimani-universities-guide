<?php
// This page show all the universities available in sulaimani

require_once 'config/dbcon.php';
require_once 'includes/functions.php';
require_once 'includes/auth.php';

$universities = getUniversityBasic($dbh);

include 'includes/header.php';
include 'includes/navbar.php';
?>

<main>
    <h1>Universities in Sulaimani</h1>

    <?php if (empty($universities)): ?>
        <p>No universities found.</p>
    <?php else: ?>
        <div class="university-list">
            <?php foreach ($universities as $uni): ?>
                <div class="university-card">
                    <?php if (!empty($uni['image'])): ?>
                        <img src="assests/images/uni_logos/<?= htmlspecialchars($uni['image']) ?>"
                             alt="<?= htmlspecialchars($uni['name']) ?>" width="200">
                    <?php endif; ?>

                    <h2>
                        <a href="university.php?id=<?= (int)$uni['id'] ?>">
                            <?= htmlspecialchars($uni['name']) ?>
                        </a>
                    </h2>
                    <p><?= htmlspecialchars(ucfirst($uni['type'])) ?></p>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</main>

<?php include 'includes/footer.php'; ?>
