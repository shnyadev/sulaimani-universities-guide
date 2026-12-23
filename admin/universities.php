<?php
// MANAGE UNIVERSITIES
//   universities.php                 -> list
//   universities.php?action=add      -> empty form
//   universities.php?action=edit&id= -> filled form
//   POST action=save / action=delete -> changes the database
require_once __DIR__ . '/includes/admin_bootstrap.php';

$action = getString('action') ?: 'list';
$errors = [];

$emptyForm = [
    'id' => 0, 'name' => '', 'type' => 'public', 'address' => '', 'website' => '',
    'image' => '', 'established_year' => '', 'latitude' => '', 'longitude' => '',
];
$form = $emptyForm;

// =====================================================================
// HANDLE FORM SUBMISSIONS (POST)
// =====================================================================
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    requireCsrf('universities.php');
    $postAction = postValue('action');

    // ---------- DELETE ----------
    if ($postAction === 'delete') {
        $id = postInt('id');
        $q  = $dbh->prepare('SELECT image FROM universities WHERE id = ?');
        $q->execute([$id]);
        $row = $q->fetch();

        if ($row) {
            // ON DELETE CASCADE also removes its colleges, majors, contacts and news
            $dbh->prepare('DELETE FROM universities WHERE id = ?')->execute([$id]);
            deleteImage(UNI_LOGO_DIR, $row['image']);
            flash('success', 'University deleted (with its colleges, majors, contacts and news).');
        } else {
            flash('error', 'That university no longer exists.');
        }
        redirect('universities.php');
    }

    // ---------- SAVE (add or edit) ----------
    if ($postAction === 'save') {
        $id   = postInt('id');
        $form = [
            'id'               => $id,
            'name'             => trim(postValue('name')),
            'type'             => postValue('type'),
            'address'          => trim(postValue('address')),
            'website'          => trim(postValue('website')),
            'established_year' => trim(postValue('established_year')),
            'latitude'         => trim(postValue('latitude')),
            'longitude'        => trim(postValue('longitude')),
            'image'            => '',
        ];

        $existing = null;
        if ($id > 0) {
            $q = $dbh->prepare('SELECT * FROM universities WHERE id = ?');
            $q->execute([$id]);
            $existing = $q->fetch();
            if (!$existing) {
                flash('error', 'That university no longer exists.');
                redirect('universities.php');
            }
            $form['image'] = $existing['image'];
        }

        // validation
        if ($form['name'] === '' || mb_strlen($form['name']) > 150) {
            $errors[] = 'Name is required (max 150 characters).';
        }
        if (!in_array($form['type'], ['public', 'private'], true)) {
            $errors[] = 'Type must be public or private.';
        }
        if (mb_strlen($form['address']) > 255) {
            $errors[] = 'Address is too long (max 255 characters).';
        }
        if ($form['website'] !== '' && (!filter_var($form['website'], FILTER_VALIDATE_URL)
                || !preg_match('#^https?://#i', $form['website']) || strlen($form['website']) > 255)) {
            $errors[] = 'Website must be a full link, e.g. https://www.univsul.edu.iq';
        }
        $year = (int)$form['established_year'];
        if (!ctype_digit($form['established_year']) || $year < 1800 || $year > (int)date('Y')) {
            $errors[] = 'Established year must be between 1800 and ' . date('Y') . '.';
        }
        if ($form['latitude'] !== '' && (!is_numeric($form['latitude']) || abs((float)$form['latitude']) > 90)) {
            $errors[] = 'Latitude must be a number between -90 and 90 (e.g. 35.5608).';
        }
        if ($form['longitude'] !== '' && (!is_numeric($form['longitude']) || abs((float)$form['longitude']) > 180)) {
            $errors[] = 'Longitude must be a number between -180 and 180 (e.g. 45.4375).';
        }

        // upload the logo only when everything else is valid
        $newImage = null;
        if (!$errors) {
            $newImage = handleImageUpload('image', UNI_LOGO_DIR, 'uni_', $uploadError);
            if ($uploadError) {
                $errors[] = $uploadError;
            }
        }

        if (!$errors) {
            if ($newImage) {
                $form['image'] = $newImage;
            }

            $params = [
                $form['name'],
                $form['type'],
                $form['address'],
                $form['website'],
                $form['image'],
                $year,
                $form['latitude']  === '' ? null : $form['latitude'],
                $form['longitude'] === '' ? null : $form['longitude'],
            ];

            try {
                if ($id > 0) {
                    $params[] = $id;
                    $dbh->prepare(
                        'UPDATE universities
                         SET name = ?, type = ?, address = ?, website = ?, image = ?,
                             established_year = ?, latitude = ?, longitude = ?
                         WHERE id = ?'
                    )->execute($params);
                } else {
                    $dbh->prepare(
                        'INSERT INTO universities
                            (name, type, address, website, image, established_year, latitude, longitude)
                         VALUES (?, ?, ?, ?, ?, ?, ?, ?)'
                    )->execute($params);
                }
            } catch (PDOException $e) {
                error_log($e->getMessage());
                if ($newImage) {
                    deleteImage(UNI_LOGO_DIR, $newImage);
                }
                $errors[] = 'Database error: the university could not be saved.';
            }

            if (!$errors) {
                // a new logo replaced the old one -> remove the old file
                if ($newImage && $existing && $existing['image'] !== '') {
                    deleteImage(UNI_LOGO_DIR, $existing['image']);
                }
                flash('success', $id > 0 ? 'University updated.' : 'University added.');
                redirect('universities.php');
            }
        }

        $action = 'form';   // show the form again with the errors
    }
}

// =====================================================================
// PREPARE DATA FOR DISPLAY (GET)
// =====================================================================
if ($action === 'add') {
    $action = 'form';
}

if ($action === 'edit') {
    $q = $dbh->prepare('SELECT * FROM universities WHERE id = ?');
    $q->execute([getInt('id')]);
    $row = $q->fetch();
    if (!$row) {
        flash('error', 'University not found.');
        redirect('universities.php');
    }
    $form   = array_merge($emptyForm, $row);
    $action = 'form';
}

if ($action !== 'form') {
    $search = getString('search');
    $sql = 'SELECT u.id, u.name, u.type, u.image, u.established_year, u.website,
                   (SELECT COUNT(*) FROM colleges c WHERE c.university_id = u.id)            AS college_count,
                   (SELECT COUNT(*) FROM university_contact uc WHERE uc.university_id = u.id) AS contact_count
            FROM universities u';
    $params = [];
    if ($search !== '') {
        $sql .= ' WHERE u.name LIKE ?';
        $params[] = '%' . $search . '%';
    }
    $sql .= ' ORDER BY u.name';
    $q = $dbh->prepare($sql);
    $q->execute($params);
    $universities = $q->fetchAll();
}

$pageTitle = 'Universities';
$activeNav = 'universities';
include __DIR__ . '/includes/layout_header.php';
?>

<?php if ($action === 'form'): ?>

    <!-- ================= ADD / EDIT FORM ================= -->
    <div class="admin-page-head">
        <div>
            <a href="universities.php" class="admin-back"><i data-lucide="arrow-left"></i> All universities</a>
            <h2><?= $form['id'] ? 'Edit university' : 'Add a new university' ?></h2>
        </div>
    </div>

    <?php renderErrors($errors); ?>

    <form method="post" action="universities.php" enctype="multipart/form-data" class="admin-card admin-form">
        <?= csrfField() ?>
        <input type="hidden" name="action" value="save">
        <input type="hidden" name="id" value="<?= (int)$form['id'] ?>">

        <div class="admin-form-grid">

            <div class="field field-full">
                <label for="name">University name <span class="req">*</span></label>
                <input type="text" id="name" name="name" maxlength="150" required value="<?= e($form['name']) ?>">
            </div>

            <div class="field">
                <label for="type">Type <span class="req">*</span></label>
                <select id="type" name="type" required>
                    <option value="public"<?= selected($form['type'], 'public') ?>>Public</option>
                    <option value="private"<?= selected($form['type'], 'private') ?>>Private</option>
                </select>
            </div>

            <div class="field">
                <label for="established_year">Established year <span class="req">*</span></label>
                <input type="number" id="established_year" name="established_year" min="1800" max="<?= date('Y') ?>"
                       required value="<?= e($form['established_year']) ?>">
            </div>

            <div class="field field-full">
                <label for="address">Address</label>
                <input type="text" id="address" name="address" maxlength="255" value="<?= e($form['address']) ?>">
            </div>

            <div class="field field-full">
                <label for="website">Website</label>
                <input type="url" id="website" name="website" maxlength="255" placeholder="https://"
                       value="<?= e($form['website']) ?>">
            </div>

            <div class="field">
                <label for="latitude">Latitude <small>(for the map)</small></label>
                <input type="text" id="latitude" name="latitude" inputmode="decimal" placeholder="35.5608"
                       value="<?= e($form['latitude']) ?>">
            </div>

            <div class="field">
                <label for="longitude">Longitude <small>(for the map)</small></label>
                <input type="text" id="longitude" name="longitude" inputmode="decimal" placeholder="45.4375"
                       value="<?= e($form['longitude']) ?>">
            </div>

            <div class="field field-full">
                <label for="image">Logo <small>(JPG, PNG, GIF or WEBP, max 5 MB)</small></label>
                <div class="admin-upload">
                    <img id="logoPreview" class="admin-upload-preview"
                         src="<?= $form['image'] !== '' ? e(UNI_LOGO_URL . $form['image']) : '' ?>"
                         alt="" <?= $form['image'] === '' ? 'hidden' : '' ?>>
                    <input type="file" id="image" name="image" accept="image/jpeg,image/png,image/gif,image/webp"
                           data-preview="logoPreview">
                </div>
                <?php if ($form['id'] && $form['image'] !== ''): ?>
                    <p class="field-hint">Leave empty to keep the current logo.</p>
                <?php endif; ?>
            </div>

        </div>

        <div class="admin-form-actions">
            <a href="universities.php" class="btn btn-light">Cancel</a>
            <button type="submit" class="btn btn-primary"><i data-lucide="save"></i> Save university</button>
        </div>
    </form>

<?php else: ?>

    <!-- ================= LIST ================= -->
    <div class="admin-page-head">
        <div>
            <h2>Universities</h2>
            <p class="admin-muted"><?= count($universities) ?> universities</p>
        </div>
        <a href="universities.php?action=add" class="btn btn-primary"><i data-lucide="plus"></i> Add university</a>
    </div>

    <form method="get" action="universities.php" class="admin-toolbar">
        <div class="admin-search">
            <i data-lucide="search"></i>
            <input type="search" name="search" placeholder="Search by name…" value="<?= e($search) ?>">
        </div>
        <button type="submit" class="btn btn-light">Search</button>
        <?php if ($search !== ''): ?>
            <a href="universities.php" class="admin-link">Clear</a>
        <?php endif; ?>
    </form>

    <div class="admin-card admin-table-card">
        <?php if (!$universities): ?>
            <p class="admin-empty">No universities found.</p>
        <?php else: ?>
            <div class="admin-table-wrap">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>University</th>
                            <th>Type</th>
                            <th>Founded</th>
                            <th>Colleges</th>
                            <th>Contacts</th>
                            <th class="col-actions">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($universities as $u): ?>
                        <tr>
                            <td>
                                <div class="admin-cell-main">
                                    <span class="admin-thumb">
                                        <?php if ($u['image'] !== ''): ?>
                                            <img src="<?= e(UNI_LOGO_URL . $u['image']) ?>" alt="" loading="lazy">
                                        <?php else: ?>
                                            <i data-lucide="university"></i>
                                        <?php endif; ?>
                                    </span>
                                    <div>
                                        <strong><?= e($u['name']) ?></strong>
                                        <?php if ($u['website'] !== ''): ?>
                                            <a href="<?= e($u['website']) ?>" target="_blank" rel="noopener" class="admin-sub-link">
                                                <?= e(preg_replace('#^https?://(www\.)?#i', '', $u['website'])) ?>
                                            </a>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </td>
                            <td><span class="badge badge-<?= $u['type'] === 'public' ? 'primary' : 'accent' ?>"><?= e(ucfirst($u['type'])) ?></span></td>
                            <td><?= (int)$u['established_year'] ?></td>
                            <td><a class="admin-link" href="colleges.php?university_id=<?= (int)$u['id'] ?>"><?= (int)$u['college_count'] ?></a></td>
                            <td><a class="admin-link" href="contacts.php?university_id=<?= (int)$u['id'] ?>"><?= (int)$u['contact_count'] ?></a></td>
                            <td class="col-actions">
                                <div class="admin-actions">
                                    <a href="../university.php?id=<?= (int)$u['id'] ?>" target="_blank" class="icon-btn" title="View on website"><i data-lucide="eye"></i></a>
                                    <a href="contacts.php?university_id=<?= (int)$u['id'] ?>" class="icon-btn" title="Phones &amp; emails"><i data-lucide="phone"></i></a>
                                    <a href="universities.php?action=edit&amp;id=<?= (int)$u['id'] ?>" class="icon-btn" title="Edit"><i data-lucide="pencil"></i></a>
                                    <form method="post" action="universities.php"
                                          data-confirm="Delete “<?= e($u['name']) ?>”? This also deletes ALL its colleges, majors, contacts and news.">
                                        <?= csrfField() ?>
                                        <input type="hidden" name="action" value="delete">
                                        <input type="hidden" name="id" value="<?= (int)$u['id'] ?>">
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
