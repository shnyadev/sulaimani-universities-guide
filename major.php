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
include 'includes/navbar.php';
?>

<main>
    <p>
        <a href="university.php?id=<?= (int)$major['university_id'] ?>">
            <?= htmlspecialchars($major['university_name']) ?>
        </a>
        &rsaquo;
        <a href="college.php?id=<?= (int)$major['college_id'] ?>">
            <?= htmlspecialchars($major['college_name']) ?>
        </a>
    </p>

    <h1><?= htmlspecialchars($major['name']) ?></h1>

    <p>Degree: <?= htmlspecialchars($major['degree_level']) ?></p>
    <p>Duration: <?= (int)$major['duration_years'] ?> years</p>
    <p>Study language: <?= htmlspecialchars($major['study_language']) ?></p>

    <h2>Description</h2>
    <p><?= nl2br(htmlspecialchars($major['description'])) ?></p>
</main>

<?php include 'includes/footer.php'; ?>