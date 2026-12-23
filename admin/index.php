<?php
// ADMIN DASHBOARD: overview numbers + latest activity
require_once __DIR__ . '/includes/admin_bootstrap.php';

$counts = $dbh->query(
    'SELECT
        (SELECT COUNT(*) FROM universities)      AS universities,
        (SELECT COUNT(*) FROM colleges)          AS colleges,
        (SELECT COUNT(*) FROM majors)            AS majors,
        (SELECT COUNT(*) FROM news)              AS news,
        (SELECT COUNT(*) FROM categories)        AS categories,
        (SELECT COUNT(*) FROM contact_messages)  AS messages,
        (SELECT COUNT(*) FROM users)             AS users,
        (SELECT COUNT(*) FROM users WHERE role = \'admin\') AS admins'
)->fetch();

$latestMessages = $dbh->query(
    'SELECT id, name, email, message, sent_at
     FROM contact_messages ORDER BY sent_at DESC LIMIT 5'
)->fetchAll();

$latestUsers = $dbh->query(
    'SELECT id, name, email, role, created_at
     FROM users ORDER BY created_at DESC LIMIT 5'
)->fetchAll();

// universities that still have no colleges = content still missing
$emptyUniversities = $dbh->query(
    'SELECT u.id, u.name
     FROM universities u
     LEFT JOIN colleges c ON c.university_id = u.id
     WHERE c.id IS NULL
     ORDER BY u.name'
)->fetchAll();

$stats = [
    ['universities.php', 'building-2', 'Universities', $counts['universities']],
    ['colleges.php',     'landmark',   'Colleges',     $counts['colleges']],
    ['majors.php',       'book-open',  'Majors',       $counts['majors']],
    ['news.php',         'newspaper',  'News posts',   $counts['news']],
    ['messages.php',     'mail',       'Messages',     $counts['messages']],
    ['users.php',        'users',      'Users',        $counts['users']],
];

$pageTitle = 'Dashboard';
$activeNav = 'dashboard';
include __DIR__ . '/includes/layout_header.php';
?>

<section class="admin-welcome">
    <div>
        <h2>Welcome back, <?= e($adminUser['name']) ?> 👋</h2>
        <p>Here you can add, edit and delete everything that appears on the website.</p>
    </div>
    <div class="admin-welcome-actions">
        <a href="universities.php?action=add" class="btn btn-primary"><i data-lucide="plus"></i> Add university</a>
        <a href="majors.php?action=add" class="btn btn-light"><i data-lucide="plus"></i> Add major</a>
        <a href="news.php?action=add" class="btn btn-light"><i data-lucide="plus"></i> Add news</a>
    </div>
</section>

<section class="admin-stats">
    <?php foreach ($stats as [$href, $icon, $label, $value]): ?>
        <a href="<?= e($href) ?>" class="admin-stat">
            <span class="admin-stat-icon"><i data-lucide="<?= e($icon) ?>"></i></span>
            <span class="admin-stat-body">
                <strong><?= (int)$value ?></strong>
                <small><?= e($label) ?></small>
            </span>
        </a>
    <?php endforeach; ?>
</section>

<div class="admin-grid-2">

    <!-- latest messages -->
    <section class="admin-card">
        <div class="admin-card-head">
            <h3><i data-lucide="mail"></i> Latest messages</h3>
            <a href="messages.php" class="admin-link">View all</a>
        </div>

        <?php if (!$latestMessages): ?>
            <p class="admin-empty">No messages yet.</p>
        <?php else: ?>
            <ul class="admin-list">
                <?php foreach ($latestMessages as $m): ?>
                    <li>
                        <a href="messages.php?view=<?= (int)$m['id'] ?>">
                            <strong><?= e($m['name']) ?></strong>
                            <span><?= e(shorten($m['message'], 70)) ?></span>
                        </a>
                        <time><?= e(date('M j, H:i', strtotime($m['sent_at']))) ?></time>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </section>

    <!-- latest users -->
    <section class="admin-card">
        <div class="admin-card-head">
            <h3><i data-lucide="users"></i> Newest users</h3>
            <a href="users.php" class="admin-link">Manage</a>
        </div>

        <?php if (!$latestUsers): ?>
            <p class="admin-empty">No users yet.</p>
        <?php else: ?>
            <ul class="admin-list">
                <?php foreach ($latestUsers as $u): ?>
                    <li>
                        <div>
                            <strong><?= e($u['name']) ?></strong>
                            <span><?= e($u['email']) ?></span>
                        </div>
                        <span class="badge badge-<?= $u['role'] === 'admin' ? 'primary' : 'muted' ?>"><?= e($u['role']) ?></span>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </section>

</div>

<?php if ($emptyUniversities): ?>
    <section class="admin-card">
        <div class="admin-card-head">
            <h3><i data-lucide="alert-triangle"></i> Universities without colleges</h3>
        </div>
        <p class="admin-muted">These universities show no colleges on the website yet:</p>
        <div class="admin-chips">
            <?php foreach ($emptyUniversities as $u): ?>
                <a class="admin-chip" href="colleges.php?action=add&amp;university_id=<?= (int)$u['id'] ?>">
                    <?= e($u['name']) ?> <i data-lucide="plus"></i>
                </a>
            <?php endforeach; ?>
        </div>
    </section>
<?php endif; ?>

<?php include __DIR__ . '/includes/layout_footer.php'; ?>
