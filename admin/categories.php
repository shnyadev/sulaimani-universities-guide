<?php
// MANAGE NEWS CATEGORIES (e.g. "Admissions", "Events", "Scholarships")
//   categories.php          -> list + add form
//   categories.php?edit=ID  -> list + edit form
require_once __DIR__ . '/includes/admin_bootstrap.php';

$errors = [];
$form   = ['id' => 0, 'name' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    requireCsrf('categories.php');
    $postAction = postValue('action');

    if ($postAction === 'delete') {
        $dbh->prepare('DELETE FROM categories WHERE id = ?')->execute([postInt('id')]);
        flash('success', 'Category deleted (with its news posts).');
        redirect('categories.php');
    }

    if ($postAction === 'save') {
        $form = ['id' => postInt('id'), 'name' => trim(postValue('name'))];

        if ($form['name'] === '' || mb_strlen($form['name']) > 100) {
            $errors[] = 'Category name is required (max 100 characters).';
        }

        if (!$errors) {
            try {
                if ($form['id'] > 0) {
                    $dbh->prepare('UPDATE categories SET name = ? WHERE id = ?')->execute([$form['name'], $form['id']]);
                } else {
                    $dbh->prepare('INSERT INTO categories (name) VALUES (?)')->execute([$form['name']]);
                }
                flash('success', $form['id'] > 0 ? 'Category updated.' : 'Category added.');
                redirect('categories.php');
            } catch (PDOException $e) {
                error_log($e->getMessage());
                $errors[] = isDuplicateError($e)
                    ? 'A category with this name already exists.'
                    : 'Database error: the category could not be saved.';
            }
        }
    }
}

$editId = getInt('edit');
if ($editId && $_SERVER['REQUEST_METHOD'] !== 'POST') {
    $q = $dbh->prepare('SELECT id, name FROM categories WHERE id = ?');
    $q->execute([$editId]);
    $form = $q->fetch() ?: $form;
}

$categories = $dbh->query(
    'SELECT c.id, c.name, (SELECT COUNT(*) FROM news n WHERE n.categories_id = c.id) AS news_count
     FROM categories c ORDER BY c.name'
)->fetchAll();

$pageTitle = 'News categories';
$activeNav = 'categories';
include __DIR__ . '/includes/layout_header.php';
?>

<div class="admin-page-head">
    <div>
        <h2>News categories</h2>
        <p class="admin-muted">Every news post belongs to one category.</p>
    </div>
</div>

<div class="admin-split">

    <section class="admin-card admin-table-card">
        <?php if (!$categories): ?>
            <p class="admin-empty">No categories yet.</p>
        <?php else: ?>
            <div class="admin-table-wrap">
                <table class="admin-table">
                    <thead><tr><th>Name</th><th>News posts</th><th class="col-actions">Actions</th></tr></thead>
                    <tbody>
                    <?php foreach ($categories as $c): ?>
                        <tr class="<?= (int)$form['id'] === (int)$c['id'] ? 'is-editing' : '' ?>">
                            <td><strong><?= e($c['name']) ?></strong></td>
                            <td><?= (int)$c['news_count'] ?></td>
                            <td class="col-actions">
                                <div class="admin-actions">
                                    <a href="categories.php?edit=<?= (int)$c['id'] ?>" class="icon-btn" title="Edit"><i data-lucide="pencil"></i></a>
                                    <form method="post" action="categories.php"
                                          data-confirm="Delete “<?= e($c['name']) ?>”?<?= $c['news_count'] ? ' Its ' . (int)$c['news_count'] . ' news post(s) will be deleted too!' : '' ?>">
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
    </section>

    <section class="admin-card">
        <div class="admin-card-head">
            <h3><?= $form['id'] ? 'Rename category' : 'Add category' ?></h3>
        </div>

        <?php renderErrors($errors); ?>

        <form method="post" action="categories.php" class="admin-form">
            <?= csrfField() ?>
            <input type="hidden" name="action" value="save">
            <input type="hidden" name="id" value="<?= (int)$form['id'] ?>">

            <div class="field">
                <label for="name">Category name <span class="req">*</span></label>
                <input type="text" id="name" name="name" maxlength="100" required value="<?= e($form['name']) ?>">
            </div>

            <div class="admin-form-actions">
                <?php if ($form['id']): ?>
                    <a href="categories.php" class="btn btn-light">Cancel</a>
                <?php endif; ?>
                <button type="submit" class="btn btn-primary"><i data-lucide="save"></i> Save</button>
            </div>
        </form>
    </section>

</div>

<?php include __DIR__ . '/includes/layout_footer.php'; ?>
