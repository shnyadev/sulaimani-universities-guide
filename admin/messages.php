<?php
// CONTACT MESSAGES sent from the website's contact form
//   messages.php          -> inbox
//   messages.php?view=ID  -> read one message
require_once __DIR__ . '/includes/admin_bootstrap.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    requireCsrf('messages.php');

    if (postValue('action') === 'delete') {
        $dbh->prepare('DELETE FROM contact_messages WHERE id = ?')->execute([postInt('id')]);
        flash('success', 'Message deleted.');
    }
    redirect('messages.php');
}

$message = null;
if (getInt('view')) {
    $q = $dbh->prepare('SELECT id, name, email, message, sent_at FROM contact_messages WHERE id = ?');
    $q->execute([getInt('view')]);
    $message = $q->fetch();
    if (!$message) {
        flash('error', 'Message not found.');
        redirect('messages.php');
    }
}

$search = getString('search');
if (!$message) {
    $sql    = 'SELECT id, name, email, message, sent_at FROM contact_messages';
    $params = [];
    if ($search !== '') {
        $sql .= ' WHERE name LIKE ? OR email LIKE ? OR message LIKE ?';
        $params = array_fill(0, 3, '%' . $search . '%');
    }
    $sql .= ' ORDER BY sent_at DESC';
    $q = $dbh->prepare($sql);
    $q->execute($params);
    $messages = $q->fetchAll();
}

$pageTitle = 'Messages';
$activeNav = 'messages';
include __DIR__ . '/includes/layout_header.php';
?>

<?php if ($message): ?>

    <div class="admin-page-head">
        <div>
            <a href="messages.php" class="admin-back"><i data-lucide="arrow-left"></i> Inbox</a>
            <h2>Message from <?= e($message['name']) ?></h2>
        </div>
    </div>

    <article class="admin-card admin-message">
        <dl class="admin-meta">
            <div><dt>From</dt><dd><?= e($message['name']) ?></dd></div>
            <div><dt>Email</dt><dd><a class="admin-link" href="mailto:<?= e($message['email']) ?>"><?= e($message['email']) ?></a></dd></div>
            <div><dt>Sent</dt><dd><?= e(date('F j, Y · H:i', strtotime($message['sent_at']))) ?></dd></div>
        </dl>

        <div class="admin-message-body"><?= nl2br(e($message['message'])) ?></div>

        <div class="admin-form-actions">
            <form method="post" action="messages.php" data-confirm="Delete this message?">
                <?= csrfField() ?>
                <input type="hidden" name="action" value="delete">
                <input type="hidden" name="id" value="<?= (int)$message['id'] ?>">
                <button type="submit" class="btn btn-danger"><i data-lucide="trash-2"></i> Delete</button>
            </form>
            <a class="btn btn-primary" href="mailto:<?= e($message['email']) ?>?subject=<?= rawurlencode('Re: your message to Sulaimani Universities Guide') ?>">
                <i data-lucide="reply"></i> Reply by email
            </a>
        </div>
    </article>

<?php else: ?>

    <div class="admin-page-head">
        <div>
            <h2>Messages</h2>
            <p class="admin-muted"><?= count($messages) ?> messages from the contact form</p>
        </div>
    </div>

    <form method="get" action="messages.php" class="admin-toolbar">
        <div class="admin-search">
            <i data-lucide="search"></i>
            <input type="search" name="search" placeholder="Search name, email or text…" value="<?= e($search) ?>">
        </div>
        <button type="submit" class="btn btn-light">Search</button>
        <?php if ($search !== ''): ?><a href="messages.php" class="admin-link">Clear</a><?php endif; ?>
    </form>

    <div class="admin-card admin-table-card">
        <?php if (!$messages): ?>
            <p class="admin-empty">No messages.</p>
        <?php else: ?>
            <div class="admin-table-wrap">
                <table class="admin-table">
                    <thead><tr><th>From</th><th>Message</th><th>Sent</th><th class="col-actions">Actions</th></tr></thead>
                    <tbody>
                    <?php foreach ($messages as $m): ?>
                        <tr>
                            <td>
                                <strong><?= e($m['name']) ?></strong>
                                <div class="admin-muted admin-small"><?= e($m['email']) ?></div>
                            </td>
                            <td><a class="admin-row-link" href="messages.php?view=<?= (int)$m['id'] ?>"><?= e(shorten($m['message'], 90)) ?></a></td>
                            <td class="admin-nowrap"><?= e(date('M j, Y H:i', strtotime($m['sent_at']))) ?></td>
                            <td class="col-actions">
                                <div class="admin-actions">
                                    <a href="messages.php?view=<?= (int)$m['id'] ?>" class="icon-btn" title="Read"><i data-lucide="eye"></i></a>
                                    <form method="post" action="messages.php" data-confirm="Delete this message?">
                                        <?= csrfField() ?>
                                        <input type="hidden" name="action" value="delete">
                                        <input type="hidden" name="id" value="<?= (int)$m['id'] ?>">
                                        <button type="submit" class="icon-btn icon-btn-danger" title="Delete"><i data-lucide="trash-2"></i></button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>

<?php endif; ?>

<?php include __DIR__ . '/includes/layout_footer.php'; ?>
