<?php
// MANAGE PHONE NUMBERS / EMAILS OF ONE UNIVERSITY
//   contacts.php?university_id=3          -> list + "add" form
//   contacts.php?university_id=3&edit=12  -> list + "edit" form
require_once __DIR__ . '/includes/admin_bootstrap.php';

$universityId = getInt('university_id') ?: postInt('university_id');

$q = $dbh->prepare('SELECT id, name FROM universities WHERE id = ?');
$q->execute([$universityId]);
$university = $q->fetch();

if (!$university) {
    flash('error', 'Choose a university first.');
    redirect('universities.php');
}

$backUrl   = 'contacts.php?university_id=' . $universityId;
$errors    = [];
$emptyForm = ['id' => 0, 'type' => 'phone', 'value' => '', 'label' => ''];
$form      = $emptyForm;

// =====================================================================
// POST
// =====================================================================
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    requireCsrf($backUrl);
    $postAction = postValue('action');

    if ($postAction === 'delete') {
        $dbh->prepare('DELETE FROM university_contact WHERE id = ? AND university_id = ?')
            ->execute([postInt('id'), $universityId]);
        flash('success', 'Contact deleted.');
        redirect($backUrl);
    }

    if ($postAction === 'save') {
        $form = [
            'id'    => postInt('id'),
            'type'  => postValue('type'),
            'value' => trim(postValue('value')),
            'label' => trim(postValue('label')),
        ];

        if (!in_array($form['type'], ['phone', 'email'], true)) {
            $errors[] = 'Type must be phone or email.';
        }
        if ($form['value'] === '' || mb_strlen($form['value']) > 150) {
            $errors[] = 'Value is required (max 150 characters).';
        } elseif ($form['type'] === 'email' && !filter_var($form['value'], FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Please enter a valid email address.';
        } elseif ($form['type'] === 'phone' && !preg_match('/^[0-9+\-\s()]{5,30}$/', $form['value'])) {
            $errors[] = 'A phone number may only contain digits, spaces, +, - and brackets.';
        }
        if (mb_strlen($form['label']) > 100) {
            $errors[] = 'Label is too long (max 100 characters).';
        }

        if (!$errors) {
            try {
                if ($form['id'] > 0) {
                    $dbh->prepare(
                        'UPDATE university_contact SET type = ?, value = ?, label = ?
                         WHERE id = ? AND university_id = ?'
                    )->execute([$form['type'], $form['value'], $form['label'], $form['id'], $universityId]);
                } else {
                    $dbh->prepare(
                        'INSERT INTO university_contact (university_id, type, value, label)
                         VALUES (?, ?, ?, ?)'
                    )->execute([$universityId, $form['type'], $form['value'], $form['label']]);
                }
                flash('success', $form['id'] > 0 ? 'Contact updated.' : 'Contact added.');
                redirect($backUrl);
            } catch (PDOException $e) {
                error_log($e->getMessage());
                $errors[] = isDuplicateError($e)
                    ? 'This university already has exactly this ' . $form['type'] . '.'
                    : 'Database error: the contact could not be saved.';
            }
        }
    }
}

// =====================================================================
// GET
// =====================================================================
$editId = getInt('edit');
if ($editId && $_SERVER['REQUEST_METHOD'] !== 'POST') {
    $q = $dbh->prepare('SELECT id, type, value, label FROM university_contact WHERE id = ? AND university_id = ?');
    $q->execute([$editId, $universityId]);
    $row = $q->fetch();
    if ($row) {
        $form = $row;
    }
}

$q = $dbh->prepare(
    'SELECT id, type, value, label FROM university_contact
     WHERE university_id = ? ORDER BY type, label'
);
$q->execute([$universityId]);
$contacts = $q->fetchAll();

$pageTitle = 'Contacts';
$activeNav = 'universities';
include __DIR__ . '/includes/layout_header.php';
?>

<div class="admin-page-head">
    <div>
        <a href="universities.php" class="admin-back"><i data-lucide="arrow-left"></i> All universities</a>
        <h2>Contacts of <?= e($university['name']) ?></h2>
        <p class="admin-muted">Phone numbers and emails shown on the university page.</p>
    </div>
</div>

<div class="admin-split">

    <!-- LIST -->
    <section class="admin-card admin-table-card">
        <?php if (!$contacts): ?>
            <p class="admin-empty">No contacts yet. Add the first one with the form.</p>
        <?php else: ?>
            <div class="admin-table-wrap">
                <table class="admin-table">
                    <thead>
                        <tr><th>Type</th><th>Value</th><th>Label</th><th class="col-actions">Actions</th></tr>
                    </thead>
                    <tbody>
                    <?php foreach ($contacts as $c): ?>
                        <tr class="<?= (int)$form['id'] === (int)$c['id'] ? 'is-editing' : '' ?>">
                            <td>
                                <span class="badge badge-<?= $c['type'] === 'phone' ? 'primary' : 'accent' ?>">
                                    <i data-lucide="<?= $c['type'] === 'phone' ? 'phone' : 'mail' ?>"></i> <?= e($c['type']) ?>
                                </span>
                            </td>
                            <td><strong><?= e($c['value']) ?></strong></td>
                            <td><?= e($c['label']) ?></td>
                            <td class="col-actions">
                                <div class="admin-actions">
                                    <a href="<?= e($backUrl) ?>&amp;edit=<?= (int)$c['id'] ?>" class="icon-btn" title="Edit"><i data-lucide="pencil"></i></a>
                                    <form method="post" action="contacts.php" data-confirm="Delete this contact?">
                                        <?= csrfField() ?>
                                        <input type="hidden" name="action" value="delete">
                                        <input type="hidden" name="university_id" value="<?= (int)$universityId ?>">
                                        <input type="hidden" name="id" value="<?= (int)$c['id'] ?>">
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
    </section>

    <!-- FORM -->
    <section class="admin-card">
        <div class="admin-card-head">
            <h3><?= $form['id'] ? 'Edit contact' : 'Add contact' ?></h3>
        </div>

        <?php renderErrors($errors); ?>

        <form method="post" action="contacts.php" class="admin-form">
            <?= csrfField() ?>
            <input type="hidden" name="action" value="save">
            <input type="hidden" name="university_id" value="<?= (int)$universityId ?>">
            <input type="hidden" name="id" value="<?= (int)$form['id'] ?>">

            <div class="field">
                <label for="type">Type <span class="req">*</span></label>
                <select id="type" name="type">
                    <option value="phone"<?= selected($form['type'], 'phone') ?>>Phone</option>
                    <option value="email"<?= selected($form['type'], 'email') ?>>Email</option>
                </select>
            </div>

            <div class="field">
                <label for="value">Phone number / email <span class="req">*</span></label>
                <input type="text" id="value" name="value" maxlength="150" required value="<?= e($form['value']) ?>">
            </div>

            <div class="field">
                <label for="label">Label <small>(e.g. “Registration office”)</small></label>
                <input type="text" id="label" name="label" maxlength="100" value="<?= e($form['label']) ?>">
            </div>

            <div class="admin-form-actions">
                <?php if ($form['id']): ?>
                    <a href="<?= e($backUrl) ?>" class="btn btn-light">Cancel</a>
                <?php endif; ?>
                <button type="submit" class="btn btn-primary"><i data-lucide="save"></i> Save contact</button>
            </div>
        </form>
    </section>

</div>

<?php include __DIR__ . '/includes/layout_footer.php'; ?>
