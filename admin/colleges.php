<?php
// MANAGE COLLEGES
//   colleges.php                           -> list (filter ?university_id=)
//   colleges.php?action=add&university_id= -> empty form
//   colleges.php?action=edit&id=           -> filled form
require_once __DIR__ . '/includes/admin_bootstrap.php';

$action = getString('action') ?: 'list';
$errors = [];

$emptyForm = ['id' => 0, 'university_id' => getInt('university_id'), 'name' => '', 'description' => ''];
$form = $emptyForm;

// =====================================================================
// POST
// =====================================================================
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    requireCsrf('colleges.php');
    $postAction = postValue('action');

    if ($postAction === 'delete') {
        $q = $dbh->prepare('SELECT university_id FROM colleges WHERE id = ?');
        $q->execute([postInt('id')]);
        $uniId = (int)$q->fetchColumn();

        $dbh->prepare('DELETE FROM colleges WHERE id = ?')->execute([postInt('id')]);
        flash('success', 'College deleted (with all its majors).');
        redirect('colleges.php' . ($uniId ? '?university_id=' . $uniId : ''));
    }

    if ($postAction === 'save') {
        $form = [
            'id'            => postInt('id'),
            'university_id' => postInt('university_id'),
            'name'          => trim(postValue('name')),
            'description'   => trim(postValue('description')),
        ];

        $q = $dbh->prepare('SELECT COUNT(*) FROM universities WHERE id = ?');
        $q->execute([$form['university_id']]);
        if (!$q->fetchColumn()) {
            $errors[] = 'Please choose a university.';
        }
        if ($form['name'] === '' || mb_strlen($form['name']) > 150) {
            $errors[] = 'College name is required (max 150 characters).';
        }

        if (!$errors) {
            try {
                if ($form['id'] > 0) {
                    $dbh->prepare('UPDATE colleges SET university_id = ?, name = ?, description = ? WHERE id = ?')
                        ->execute([$form['university_id'], $form['name'], $form['description'], $form['id']]);
                } else {
                    $dbh->prepare('INSERT INTO colleges (university_id, name, description) VALUES (?, ?, ?)')
                        ->execute([$form['university_id'], $form['name'], $form['description']]);
                }
                flash('success', $form['id'] > 0 ? 'College updated.' : 'College added.');
                redirect('colleges.php?university_id=' . $form['university_id']);
            } catch (PDOException $e) {
                error_log($e->getMessage());
                $errors[] = 'Database error: the college could not be saved.';
            }
        }
        $action = 'form';
    }
}

// =====================================================================
// GET
// =====================================================================
if ($action === 'add') {
    $action = 'form';
}

if ($action === 'edit') {
    $q = $dbh->prepare('SELECT id, university_id, name, description FROM colleges WHERE id = ?');
    $q->execute([getInt('id')]);
    $row = $q->fetch();
    if (!$row) {
        flash('error', 'College not found.');
        redirect('colleges.php');
    }
    $form   = $row;
    $action = 'form';
}

$universityOptions = fetchUniversityOptions($dbh);

if ($action !== 'form') {
    $filterUni = getInt('university_id');
    $search    = getString('search');

    $sql = 'SELECT c.id, c.name, c.description, u.id AS university_id, u.name AS university_name,
                   (SELECT COUNT(*) FROM majors m WHERE m.college_id = c.id) AS major_count
            FROM colleges c
            JOIN universities u ON u.id = c.university_id
            WHERE 1 = 1';
    $params = [];
    if ($filterUni) {
        $sql .= ' AND u.id = ?';
        $params[] = $filterUni;
    }
    if ($search !== '') {
        $sql .= ' AND c.name LIKE ?';
        $params[] = '%' . $search . '%';
    }
    $sql .= ' ORDER BY u.name, c.name';

    $q = $dbh->prepare($sql);
    $q->execute($params);
    $colleges = $q->fetchAll();
}

$pageTitle = 'Colleges';
$activeNav = 'colleges';
include __DIR__ . '/includes/layout_header.php';
?>

<?php if ($action === 'form'): ?>

    <div class="admin-page-head">
        <div>
            <a href="colleges.php" class="admin-back"><i data-lucide="arrow-left"></i> All colleges</a>
            <h2><?= $form['id'] ? 'Edit college' : 'Add a new college' ?></h2>
        </div>
    </div>

    <?php if (!$universityOptions): ?>
        <div class="admin-alert admin-alert-error"><i data-lucide="alert-circle"></i>
            <span>Add a <a href="universities.php?action=add">university</a> first.</span></div>
    <?php endif; ?>

    <?php renderErrors($errors); ?>

    <form method="post" action="colleges.php" class="admin-card admin-form">
        <?= csrfField() ?>
        <input type="hidden" name="action" value="save">
        <input type="hidden" name="id" value="<?= (int)$form['id'] ?>">

        <div class="admin-form-grid">
            <div class="field field-full">
                <label for="university_id">University <span class="req">*</span></label>
                <select id="university_id" name="university_id" required>
                    <option value="">— Choose a university —</option>
                    <?php foreach ($universityOptions as $u): ?>
                        <option value="<?= (int)$u['id'] ?>"<?= selected($form['university_id'], $u['id']) ?>><?= e($u['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="field field-full">
                <label for="name">College name <span class="req">*</span></label>
                <input type="text" id="name" name="name" maxlength="150" required value="<?= e($form['name']) ?>">
            </div>

            <div class="field field-full">
                <label for="description">Description</label>
                <textarea id="description" name="description" rows="6"><?= e($form['description']) ?></textarea>
            </div>
        </div>

        <div class="admin-form-actions">
            <a href="colleges.php" class="btn btn-light">Cancel</a>
            <button type="submit" class="btn btn-primary"><i data-lucide="save"></i> Save college</button>
        </div>
    </form>

<?php else: ?>

    <div class="admin-page-head">
        <div>
            <h2>Colleges</h2>
            <p class="admin-muted"><?= count($colleges) ?> colleges</p>
        </div>
        <a href="colleges.php?action=add<?= $filterUni ? '&amp;university_id=' . $filterUni : '' ?>" class="btn btn-primary">
            <i data-lucide="plus"></i> Add college
        </a>
    </div>

    <form method="get" action="colleges.php" class="admin-toolbar">
        <div class="admin-search">
            <i data-lucide="search"></i>
            <input type="search" name="search" placeholder="Search colleges…" value="<?= e($search) ?>">
        </div>
        <select name="university_id" data-autosubmit>
            <option value="">All universities</option>
            <?php foreach ($universityOptions as $u): ?>
                <option value="<?= (int)$u['id'] ?>"<?= selected($filterUni, $u['id']) ?>><?= e($u['name']) ?></option>
            <?php endforeach; ?>
        </select>
        <button type="submit" class="btn btn-light">Filter</button>
        <?php if ($filterUni || $search !== ''): ?>
            <a href="colleges.php" class="admin-link">Clear</a>
        <?php endif; ?>
    </form>

    <div class="admin-card admin-table-card">
        <?php if (!$colleges): ?>
            <p class="admin-empty">No colleges found.</p>
        <?php else: ?>
            <div class="admin-table-wrap">
                <table class="admin-table">
                    <thead>
                        <tr><th>College</th><th>University</th><th>Majors</th><th class="col-actions">Actions</th></tr>
                    </thead>
                    <tbody>
                    <?php foreach ($colleges as $c): ?>
                        <tr>
                            <td>
                                <strong><?= e($c['name']) ?></strong>
                                <?php if ($c['description'] !== ''): ?>
                                    <div class="admin-muted admin-small"><?= e(shorten($c['description'], 90)) ?></div>
                                <?php endif; ?>
                            </td>
                            <td><?= e($c['university_name']) ?></td>
                            <td><a class="admin-link" href="majors.php?college_id=<?= (int)$c['id'] ?>"><?= (int)$c['major_count'] ?></a></td>
                            <td class="col-actions">
                                <div class="admin-actions">
                                    <a href="../colleges.php?id=<?= (int)$c['id'] ?>" target="_blank" class="icon-btn" title="View on website"><i data-lucide="eye"></i></a>
                                    <a href="majors.php?action=add&amp;college_id=<?= (int)$c['id'] ?>" class="icon-btn" title="Add a major to this college"><i data-lucide="plus"></i></a>
                                    <a href="colleges.php?action=edit&amp;id=<?= (int)$c['id'] ?>" class="icon-btn" title="Edit"><i data-lucide="pencil"></i></a>
                                    <form method="post" action="colleges.php"
                                          data-confirm="Delete “<?= e($c['name']) ?>”? All its majors will be deleted too.">
                                        <?= csrfField() ?>
                                        <input type="hidden" name="action" value="delete">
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
    </div>

<?php endif; ?>

<?php include __DIR__ . '/includes/layout_footer.php'; ?>
