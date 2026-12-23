<?php
// MANAGE NEWS POSTS
//   news.php                  -> list
//   news.php?action=add       -> empty form
//   news.php?action=edit&id=  -> filled form
require_once __DIR__ . '/includes/admin_bootstrap.php';

$action = getString('action') ?: 'list';
$errors = [];

$emptyForm = [
    'id' => 0, 'title' => '', 'body' => '', 'image' => '',
    'published_at' => date('Y-m-d\TH:i'), 'categories_id' => 0, 'university_id' => 0,
];
$form = $emptyForm;

// =====================================================================
// POST
// =====================================================================
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    requireCsrf('news.php');
    $postAction = postValue('action');

    if ($postAction === 'delete') {
        $q = $dbh->prepare('SELECT image FROM news WHERE id = ?');
        $q->execute([postInt('id')]);
        $row = $q->fetch();
        if ($row) {
            $dbh->prepare('DELETE FROM news WHERE id = ?')->execute([postInt('id')]);
            deleteImage(NEWS_IMG_DIR, $row['image']);
            flash('success', 'News post deleted.');
        }
        redirect('news.php');
    }

    if ($postAction === 'save') {
        $id   = postInt('id');
        $form = [
            'id'            => $id,
            'title'         => trim(postValue('title')),
            'body'          => trim(postValue('body')),
            'published_at'  => trim(postValue('published_at')),
            'categories_id' => postInt('categories_id'),
            'university_id' => postInt('university_id'),
            'image'         => '',
        ];

        $existing = null;
        if ($id > 0) {
            $q = $dbh->prepare('SELECT * FROM news WHERE id = ?');
            $q->execute([$id]);
            $existing = $q->fetch();
            if (!$existing) {
                flash('error', 'That news post no longer exists.');
                redirect('news.php');
            }
            $form['image'] = $existing['image'];
        }

        if ($form['title'] === '' || mb_strlen($form['title']) > 200) {
            $errors[] = 'Title is required (max 200 characters).';
        }
        if ($form['body'] === '') {
            $errors[] = 'The news text is required.';
        }

        $date = DateTime::createFromFormat('Y-m-d\TH:i', $form['published_at']);
        if (!$date) {
            $errors[] = 'Please choose a valid publish date and time.';
        }

        $q = $dbh->prepare('SELECT COUNT(*) FROM categories WHERE id = ?');
        $q->execute([$form['categories_id']]);
        if (!$q->fetchColumn()) {
            $errors[] = 'Please choose a category.';
        }

        $q = $dbh->prepare('SELECT COUNT(*) FROM universities WHERE id = ?');
        $q->execute([$form['university_id']]);
        if (!$q->fetchColumn()) {
            $errors[] = 'Please choose a university.';
        }

        $newImage = null;
        if (!$errors) {
            $newImage = handleImageUpload('image', NEWS_IMG_DIR, 'news_', $uploadError);
            if ($uploadError) {
                $errors[] = $uploadError;
            }
        }

        if (!$errors) {
            if ($newImage) {
                $form['image'] = $newImage;
            }
            $params = [
                $form['title'], $form['body'], $form['image'], $date->format('Y-m-d H:i:s'),
                $form['categories_id'], $form['university_id'],
            ];
            try {
                if ($id > 0) {
                    $params[] = $id;
                    $dbh->prepare(
                        'UPDATE news SET title = ?, body = ?, image = ?, published_at = ?,
                                         categories_id = ?, university_id = ?
                         WHERE id = ?'
                    )->execute($params);
                } else {
                    $dbh->prepare(
                        'INSERT INTO news (title, body, image, published_at, categories_id, university_id)
                         VALUES (?, ?, ?, ?, ?, ?)'
                    )->execute($params);
                }
            } catch (PDOException $e) {
                error_log($e->getMessage());
                if ($newImage) {
                    deleteImage(NEWS_IMG_DIR, $newImage);
                }
                $errors[] = 'Database error: the news post could not be saved.';
            }

            if (!$errors) {
                if ($newImage && $existing && $existing['image'] !== '') {
                    deleteImage(NEWS_IMG_DIR, $existing['image']);
                }
                flash('success', $id > 0 ? 'News post updated.' : 'News post published.');
                redirect('news.php');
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
    $q = $dbh->prepare('SELECT * FROM news WHERE id = ?');
    $q->execute([getInt('id')]);
    $row = $q->fetch();
    if (!$row) {
        flash('error', 'News post not found.');
        redirect('news.php');
    }
    $row['published_at'] = date('Y-m-d\TH:i', strtotime($row['published_at']));
    $form   = array_merge($emptyForm, $row);
    $action = 'form';
}

$categoryOptions   = fetchCategoryOptions($dbh);
$universityOptions = fetchUniversityOptions($dbh);

if ($action !== 'form') {
    $news = $dbh->query(
        'SELECT n.id, n.title, n.image, n.published_at,
                c.name AS category_name, u.name AS university_name
         FROM news n
         JOIN categories c ON c.id = n.categories_id
         JOIN universities u ON u.id = n.university_id
         ORDER BY n.published_at DESC'
    )->fetchAll();
}

$pageTitle = 'News';
$activeNav = 'news';
include __DIR__ . '/includes/layout_header.php';
?>

<?php if ($action === 'form'): ?>

    <div class="admin-page-head">
        <div>
            <a href="news.php" class="admin-back"><i data-lucide="arrow-left"></i> All news</a>
            <h2><?= $form['id'] ? 'Edit news post' : 'Write a news post' ?></h2>
        </div>
    </div>

    <?php if (!$categoryOptions): ?>
        <div class="admin-alert admin-alert-error"><i data-lucide="alert-circle"></i>
            <span>You need at least one <a href="categories.php">news category</a> before writing news.</span></div>
    <?php endif; ?>

    <?php renderErrors($errors); ?>

    <form method="post" action="news.php" enctype="multipart/form-data" class="admin-card admin-form">
        <?= csrfField() ?>
        <input type="hidden" name="action" value="save">
        <input type="hidden" name="id" value="<?= (int)$form['id'] ?>">

        <div class="admin-form-grid">

            <div class="field field-full">
                <label for="title">Title <span class="req">*</span></label>
                <input type="text" id="title" name="title" maxlength="200" required value="<?= e($form['title']) ?>">
            </div>

            <div class="field">
                <label for="categories_id">Category <span class="req">*</span></label>
                <select id="categories_id" name="categories_id" required>
                    <option value="">— Choose —</option>
                    <?php foreach ($categoryOptions as $c): ?>
                        <option value="<?= (int)$c['id'] ?>"<?= selected($form['categories_id'], $c['id']) ?>><?= e($c['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="field">
                <label for="university_id">University <span class="req">*</span></label>
                <select id="university_id" name="university_id" required>
                    <option value="">— Choose —</option>
                    <?php foreach ($universityOptions as $u): ?>
                        <option value="<?= (int)$u['id'] ?>"<?= selected($form['university_id'], $u['id']) ?>><?= e($u['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="field">
                <label for="published_at">Publish date <span class="req">*</span></label>
                <input type="datetime-local" id="published_at" name="published_at" required value="<?= e($form['published_at']) ?>">
            </div>

            <div class="field">
                <label for="image">Image <small>(optional, max 5 MB)</small></label>
                <input type="file" id="image" name="image" accept="image/jpeg,image/png,image/gif,image/webp" data-preview="newsPreview">
            </div>

            <div class="field field-full">
                <img id="newsPreview" class="admin-upload-preview admin-upload-preview-wide"
                     src="<?= $form['image'] !== '' ? e(NEWS_IMG_URL . $form['image']) : '' ?>"
                     alt="" <?= $form['image'] === '' ? 'hidden' : '' ?>>
            </div>

            <div class="field field-full">
                <label for="body">Text <span class="req">*</span></label>
                <textarea id="body" name="body" rows="10" required><?= e($form['body']) ?></textarea>
            </div>

        </div>

        <div class="admin-form-actions">
            <a href="news.php" class="btn btn-light">Cancel</a>
            <button type="submit" class="btn btn-primary"><i data-lucide="send"></i> Save news</button>
        </div>
    </form>

<?php else: ?>

    <div class="admin-page-head">
        <div>
            <h2>News</h2>
            <p class="admin-muted"><?= count($news) ?> posts</p>
        </div>
        <a href="news.php?action=add" class="btn btn-primary"><i data-lucide="plus"></i> Write news</a>
    </div>

    <div class="admin-card admin-table-card">
        <?php if (!$news): ?>
            <p class="admin-empty">No news yet.</p>
        <?php else: ?>
            <div class="admin-table-wrap">
                <table class="admin-table">
                    <thead><tr><th>Title</th><th>Category</th><th>University</th><th>Published</th><th class="col-actions">Actions</th></tr></thead>
                    <tbody>
                    <?php foreach ($news as $n): ?>
                        <tr>
                            <td>
                                <div class="admin-cell-main">
                                    <span class="admin-thumb">
                                        <?php if ($n['image'] !== ''): ?>
                                            <img src="<?= e(NEWS_IMG_URL . $n['image']) ?>" alt="" loading="lazy">
                                        <?php else: ?>
                                            <i data-lucide="newspaper"></i>
                                        <?php endif; ?>
                                    </span>
                                    <strong><?= e($n['title']) ?></strong>
                                </div>
                            </td>
                            <td><span class="badge badge-accent"><?= e($n['category_name']) ?></span></td>
                            <td><?= e($n['university_name']) ?></td>
                            <td>
                                <?= e(date('M j, Y H:i', strtotime($n['published_at']))) ?>
                                <?php if (strtotime($n['published_at']) > time()): ?>
                                    <span class="badge badge-muted">scheduled</span>
                                <?php endif; ?>
                            </td>
                            <td class="col-actions">
                                <div class="admin-actions">
                                    <a href="news.php?action=edit&amp;id=<?= (int)$n['id'] ?>" class="icon-btn" title="Edit"><i data-lucide="pencil"></i></a>
                                    <form method="post" action="news.php" data-confirm="Delete “<?= e($n['title']) ?>”?">
                                        <?= csrfField() ?>
                                        <input type="hidden" name="action" value="delete">
                                        <input type="hidden" name="id" value="<?= (int)$n['id'] ?>">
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
