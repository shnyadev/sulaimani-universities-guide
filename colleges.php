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

<main>
    <p>
        <a href="university.php?id=<?= (int)$college['university_id'] ?>">
            &larr; <?= htmlspecialchars($college['university_name']) ?>
        </a>
    </p>

    <h1><?= htmlspecialchars($college['name']) ?></h1>

    <h2>Majors</h2>
    <?php if (empty($majors)): ?>
        <p>No majors added yet.</p>
    <?php else: ?>
        <ul>
            <?php foreach ($majors as $major): ?>
                <li>
                    <a href="major.php?id=<?= (int)$major['id'] ?>">
                        <?= htmlspecialchars($major['name']) ?>
                    </a>
                    (<?= htmlspecialchars($major['degree_level']) ?>)
                </li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
</main>

<?php include 'includes/footer.php'; ?>