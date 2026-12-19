<?php
require_once 'config/dbcon.php';
require_once 'includes/functions.php';

// read and validate the id from the URL
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) {
    header('Location: universities.php');
    exit;
}

$uni = getUniversity($dbh, $id);
if (!$uni) {
    header('Location: universities.php');   // no such university
    exit;
}

$contacts = getUniversityContacts($dbh, $id);
$colleges = getColleges($dbh, $id);

include 'includes/header.php';
include 'includes/navbar.php';
?>

<main>
    <p><a href="universities.php">&larr; All universities</a></p>

    <h1><?= htmlspecialchars($uni['name']) ?></h1>

    <?php if (!empty($uni['image'])): ?>
        <img src="assests/images/uni_logos/<?= htmlspecialchars($uni['image']) ?>"
             alt="<?= htmlspecialchars($uni['name']) ?>" width="200">
    <?php endif; ?>

    <p>Type: <?= htmlspecialchars(ucfirst($uni['type'])) ?></p>
    <p>Established: <?= (int)$uni['established_year'] ?></p>
    <p>Address: <?= htmlspecialchars($uni['address']) ?></p>
    <?php if (!empty($uni['website'])): ?>
        <p>Website:
            <a href="<?= htmlspecialchars($uni['website']) ?>" target="_blank" rel="noopener">
                <?= htmlspecialchars($uni['website']) ?>
            </a>
        </p>
    <?php endif; ?>

    <?php if ($contacts): ?>
        <h2>Contact</h2>
        <ul>
            <?php foreach ($contacts as $c): ?>
                <li>
                    <?= htmlspecialchars($c['label']) ?>:
                    <?= htmlspecialchars($c['value']) ?>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <?php if ($uni['latitude'] !== null && $uni['longitude'] !== null): ?>
        <h2>Location</h2>
        <div id="map" style="height: 350px;"></div>
        <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
        <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
        <script>
            const lat = <?= (float)$uni['latitude'] ?>;
            const lng = <?= (float)$uni['longitude'] ?>;
            const map = L.map('map').setView([lat, lng], 16);
            L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '&copy; OpenStreetMap contributors'
            }).addTo(map);
            L.marker([lat, lng]).addTo(map);
        </script>
    <?php endif; ?>

    <h2>Colleges</h2>
    <?php if (empty($colleges)): ?>
        <p>No colleges added yet.</p>
    <?php else: ?>
        <ul>
            <?php foreach ($colleges as $college): ?>
                <li>
                    <a href="colleges.php?id=<?= (int)$college['id'] ?>">
                        <?= htmlspecialchars($college['name']) ?>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
</main>

<?php include 'includes/footer.php'; ?>