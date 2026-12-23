<?php

require_once 'config/dbcon.php';
require_once 'includes/functions.php';
require_once 'includes/auth.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id) {
    header('Location: universities.php');
    exit;
}

$uni = getUniversity($dbh, $id);

if (!$uni) {
    header('Location: universities.php');
    exit;
}

$contacts = getUniversityContacts($dbh, $id);
$colleges = getColleges($dbh, $id);

include 'includes/header.php';
include 'includes/navbar.php';

$isKurdish = $currentLang === 'ku';

$t = [
    'back' => $isKurdish ? 'هەموو زانکۆکان' : 'All universities',
    'public' => $isKurdish ? 'حکومی' : 'Public',
    'private' => $isKurdish ? 'ئەهلی' : 'Private',
    'established' => $isKurdish ? 'ساڵی دامەزراندن' : 'Established',
    'type' => $isKurdish ? 'جۆری زانکۆ' : 'University type',
    'website' => $isKurdish ? 'ماڵپەڕی فەرمی' : 'Official website',
    'visit' => $isKurdish ? 'سەردانی ماڵپەڕ' : 'Visit website',
    'colleges' => $isKurdish ? 'کۆلێژەکان' : 'Colleges',
    'programs' => $isKurdish ? 'بەشەکانی خوێندن' : 'Explore study programs',
    'contact' => $isKurdish ? 'زانیاری پەیوەندی' : 'Contact information',
    'address' => $isKurdish ? 'ناونیشان' : 'Address',
    'location' => $isKurdish ? 'شوێن' : 'Location',
    'empty' => $isKurdish ? 'هیچ کۆلێژێک زیاد نەکراوە' : 'No colleges added yet.',
    'unavailable' => $isKurdish ? 'بەردەست نییە' : 'Not available'
];

$typeKey = strtolower($uni['type']);
$typeLabel = $t[$typeKey] ?? ucfirst($uni['type']);

function detailEscape($value) {
    return htmlspecialchars(
        (string)$value,
        ENT_QUOTES,
        'UTF-8'
    );
}

$website = $uni['website'] ?? '';

$validWebsite = filter_var($website, FILTER_VALIDATE_URL)
    && in_array(
        strtolower(parse_url($website, PHP_URL_SCHEME) ?? ''),
        ['http', 'https'],
        true
    );

?>

<main class="ud-page">

    <!-- UNIVERSITY HERO -->

    <section class="ud-hero">

        <div class="container">

            <a href="universities.php" class="ud-back">
                <i data-lucide="arrow-left"></i>
                <?= $t['back'] ?>
            </a>

            <div class="ud-hero-content">

                <div class="ud-logo">

                    <?php if (!empty($uni['image'])): ?>

                        <img
                            src="assests/images/uni_logos/<?= detailEscape($uni['image']) ?>"
                            alt="<?= detailEscape($uni['name']) ?>"
                        >

                    <?php else: ?>

                        <i data-lucide="university"></i>

                    <?php endif; ?>

                </div>

                <div class="ud-hero-text">

                    <span class="ud-badge">
                        <?= detailEscape($typeLabel) ?>
                    </span>

                    <h1>
                        <?= detailEscape($uni['name']) ?>
                    </h1>

                    <?php if (!empty($uni['address'])): ?>

                        <p>
                            <i data-lucide="map-pin"></i>
                            <?= detailEscape($uni['address']) ?>
                        </p>

                    <?php endif; ?>

                </div>

            </div>

        </div>

    </section>

    <section class="ud-body">

        <div class="container">

            <!-- QUICK INFORMATION -->

            <div class="ud-info-grid">

                <div class="ud-info-card">

                    <i data-lucide="calendar-days"></i>

                    <div>
                        <span><?= $t['established'] ?></span>

                        <h3>
                            <?= !empty($uni['established_year'])
                                ? (int)$uni['established_year']
                                : $t['unavailable'] ?>
                        </h3>
                    </div>

                </div>

                <div class="ud-info-card">

                    <i data-lucide="landmark"></i>

                    <div>
                        <span><?= $t['type'] ?></span>

                        <h3><?= detailEscape($typeLabel) ?></h3>
                    </div>

                </div>

                <div class="ud-info-card">

                    <i data-lucide="globe"></i>

                    <div>

                        <span><?= $t['website'] ?></span>

                        <?php if ($validWebsite): ?>

                            <a
                                href="<?= detailEscape($website) ?>"
                                target="_blank"
                                rel="noopener noreferrer"
                            >
                                <?= $t['visit'] ?>
                                <i data-lucide="arrow-up-right"></i>
                            </a>

                        <?php else: ?>

                            <h3><?= $t['unavailable'] ?></h3>

                        <?php endif; ?>

                    </div>

                </div>

            </div>

            <!-- COLLEGES -->

            <section class="ud-section">

                <div class="ud-section-heading">

                    <h2><?= $t['colleges'] ?></h2>

                    <span>
                        <?= count($colleges) ?>
                        <?= $t['colleges'] ?>
                    </span>

                </div>

                <?php if (empty($colleges)): ?>

                    <p><?= $t['empty'] ?></p>

                <?php else: ?>

                    <div class="ud-colleges-grid">

                        <?php foreach ($colleges as $college): ?>

                            <a
                                class="ud-college-card"
                                href="colleges.php?id=<?= (int)$college['id'] ?>"
                            >

                                <div class="ud-college-icon">
                                    <i data-lucide="graduation-cap"></i>
                                </div>

                                <div class="ud-college-text">

                                    <h3>
                                        <?= detailEscape($college['name']) ?>
                                    </h3>

                                    <p><?= $t['programs'] ?></p>

                                </div>

                                <i
                                    class="ud-college-arrow"
                                    data-lucide="arrow-up-right"
                                ></i>

                            </a>

                        <?php endforeach; ?>

                    </div>

                <?php endif; ?>

            </section>

            <!-- CONTACT AND LOCATION -->

            <div class="ud-bottom-grid">

                <section class="ud-panel">

                    <h2><?= $t['contact'] ?></h2>

                    <?php if (!empty($uni['address'])): ?>

                        <div class="ud-contact-row">

                            <i data-lucide="map-pin"></i>

                            <div>
                                <span><?= $t['address'] ?></span>

                                <p>
                                    <?= detailEscape($uni['address']) ?>
                                </p>
                            </div>

                        </div>

                    <?php endif; ?>

                    <?php foreach ($contacts as $c): ?>

                        <?php
                        $contactType = strtolower($c['type'] ?? '');

                        $contactIcon = match ($contactType) {
                            'email' => 'mail',
                            'phone', 'telephone' => 'phone',
                            'website' => 'globe',
                            default => 'info'
                        };
                        ?>

                        <div class="ud-contact-row">

                            <i data-lucide="<?= $contactIcon ?>"></i>

                            <div>

                                <span>
                                    <?= detailEscape($c['label']) ?>
                                </span>

                                <p>
                                    <?= detailEscape($c['value']) ?>
                                </p>

                            </div>

                        </div>

                    <?php endforeach; ?>

                </section>

                <?php if (
                    is_numeric($uni['latitude']) &&
                    is_numeric($uni['longitude'])
                ): ?>

                    <section class="ud-panel">

                        <h2><?= $t['location'] ?></h2>

                        <div id="map" class="ud-map"></div>

                    </section>

                    <link
                        rel="stylesheet"
                        href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
                    >

                    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

                    <script>

                        const lat = <?= (float)$uni['latitude'] ?>;
                        const lng = <?= (float)$uni['longitude'] ?>;

                        const map = L.map('map', {
                            scrollWheelZoom: false
                        }).setView([lat, lng], 16);

                        L.tileLayer(
                            'https://tile.openstreetmap.org/{z}/{x}/{y}.png',
                            {
                                attribution: '&copy; OpenStreetMap contributors'
                            }
                        ).addTo(map);

                        L.marker([lat, lng]).addTo(map);

                    </script>

                <?php endif; ?>

            </div>

        </div>

    </section>

</main>

<?php include 'includes/footer.php'; ?>
