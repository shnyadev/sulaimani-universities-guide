<?php
// MANAGE MAJORS (study programs)
//   majors.php                         -> list with filters
//   majors.php?action=add&college_id=  -> empty form
//   majors.php?action=edit&id=         -> filled form
require_once __DIR__ . '/includes/admin_bootstrap.php';

$action = getString('action') ?: 'list';
$errors = [];

$degreeLevels   = ['Diploma', 'Bachelor', 'Master', 'PhD'];   // same as the ENUM in the database
$languageHints  = ['English', 'Kurdish', 'Arabic', 'English & Kurdish', 'English & Arabic'];

$emptyForm = [
    'id' => 0, 'college_id' => getInt('college_id'), 'name' => '', 'degree_level' => 'Bachelor',
    'duration_years' => '4', 'study_language' => 'English', 'admission_info' => '', 'description' => '',
];
$form = $emptyForm;

// =====================================================================
// POST
// =====================================================================
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    requireCsrf('majors.php');
    $postAction = postValue('action');

    if ($postAction === 'delete') {
        $dbh->prepare('DELETE FROM majors WHERE id = ?')->execute([postInt('id')]);
        flash('success', 'Major deleted.');
        redirect('majors.php');
    }

    if ($postAction === 'save') {
        $form = [
            'id'             => postInt('id'),
            'college_id'     => postInt('college_id'),
            'name'           => trim(postValue('name')),
            'degree_level'   => postValue('degree_level'),
            'duration_years' => trim(postValue('duration_years')),
            'study_language' => trim(postValue('study_language')),
            'admission_info' => trim(postValue('admission_info')),
            'description'    => trim(postValue('description')),
        ];

        $q = $dbh->prepare('SELECT COUNT(*) FROM colleges WHERE id = ?');
        $q->execute([$form['college_id']]);
        if (!$q->fetchColumn()) {
            $errors[] = 'Please choose a college.';
        }
        if ($form['name'] === '' || mb_strlen($form['name']) > 150) {
            $errors[] = 'Major name is required (max 150 characters).';
        }
        if (!in_array($form['degree_level'], $degreeLevels, true)) {
            $errors[] = 'Please choose a valid degree level.';
        }
        if (!ctype_digit($form['duration_years']) || (int)$form['duration_years'] < 1 || (int)$form['duration_years'] > 10) {
            $errors[] = 'Duration must be a whole number of years between 1 and 10.';
        }
        if ($form['study_language'] === '' || mb_strlen($form['study_language']) > 50) {
            $errors[] = 'Study language is required (max 50 characters).';
        }

        if (!$errors) {
            $params = [
                $form['college_id'], $form['name'], $form['degree_level'], (int)$form['duration_years'],
                $form['study_language'], $form['admission_info'], $form['description'],
            ];
            try {
                if ($form['id'] > 0) {
                    $params[] = $form['id'];
                    $dbh->prepare(
                        'UPDATE majors
                         SET college_id = ?, name = ?, degree_level = ?, duration_years = ?,
                             study_language = ?, admission_info = ?, description = ?
                         WHERE id = ?'
                    )->execute($params);
                } else {
                    $dbh->prepare(
                        'INSERT INTO majors
                            (college_id, name, degree_level, duration_years, study_language, admission_info, description)
                         VALUES (?, ?, ?, ?, ?, ?, ?)'
                    )->execute($params);
                }
                flash('success', $form['id'] > 0 ? 'Major updated.' : 'Major added.');
                redirect('majors.php?college_id=' . $form['college_id']);
            } catch (PDOException $e) {
                error_log($e->getMessage());
                $errors[] = 'Database error: the major could not be saved. (Did you run admin/setup.sql?)';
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
    $q = $dbh->prepare(
        'SELECT id, college_id, name, degree_level, duration_years, study_language, admission_info, description
         FROM majors WHERE id = ?'
    );
    $q->execute([getInt('id')]);
    $row = $q->fetch();
    if (!$row) {
        flash('error', 'Major not found.');
        redirect('majors.php');
    }
    $form   = array_merge($emptyForm, $row);
    $action = 'form';
}

$collegeOptions    = fetchCollegeOptions($dbh);
$universityOptions = fetchUniversityOptions($dbh);

// group colleges by university for <optgroup>
$collegesByUni = [];
foreach ($collegeOptions as $c) {
    $collegesByUni[$c['university_name']][] = $c;
}

if ($action !== 'form') {
    $filterUni     = getInt('university_id');
    $filterCollege = getInt('college_id');
    $filterDegree  = getString('degree');
    $search        = getString('search');

    $sql = 'SELECT m.id, m.name, m.degree_level, m.duration_years, m.study_language,
                   c.id AS college_id, c.name AS college_name, u.name AS university_name
            FROM majors m
            JOIN colleges c ON c.id = m.college_id
            JOIN universities u ON u.id = c.university_id
            WHERE 1 = 1';
    $params = [];
    if ($filterUni) {
        $sql .= ' AND u.id = ?';
        $params[] = $filterUni;
    }
    if ($filterCollege) {
        $sql .= ' AND c.id = ?';
        $params[] = $filterCollege;
    }
    if (in_array($filterDegree, $degreeLevels, true)) {
        $sql .= ' AND m.degree_level = ?';
        $params[] = $filterDegree;
    }
    if ($search !== '') {
        $sql .= ' AND m.name LIKE ?';
        $params[] = '%' . $search . '%';
    }
    $sql .= ' ORDER BY u.name, c.name, m.name';

    $q = $dbh->prepare($sql);
    $q->execute($params);
    $majors = $q->fetchAll();
}

$pageTitle = 'Majors';
$activeNav = 'majors';
include __DIR__ . '/includes/layout_header.php';
?>

<?php if ($action === 'form'): ?>

    <div class="admin-page-head">
        <div>
            <a href="majors.php" class="admin-back"><i data-lucide="arrow-left"></i> All majors</a>
            <h2><?= $form['id'] ? 'Edit major' : 'Add a new major' ?></h2>
        </div>
    </div>

    <?php if (!$collegeOptions): ?>
        <div class="admin-alert admin-alert-error"><i data-lucide="alert-circle"></i>
            <span>Add a <a href="colleges.php?action=add">college</a> first.</span></div>
    <?php endif; ?>

    <?php renderErrors($errors); ?>

    <form method="post" action="majors.php" class="admin-card admin-form">
        <?= csrfField() ?>
        <input type="hidden" name="action" value="save">
        <input type="hidden" name="id" value="<?= (int)$form['id'] ?>">

        <div class="admin-form-grid">

            <div class="field field-full">
                <label for="college_id">College <span class="req">*</span></label>
                <select id="college_id" name="college_id" required>
                    <option value="">— Choose a college —</option>
                    <?php foreach ($collegesByUni as $uniName => $list): ?>
                        <optgroup label="<?= e($uniName) ?>">
                            <?php foreach ($list as $c): ?>
                                <option value="<?= (int)$c['id'] ?>"<?= selected($form['college_id'], $c['id']) ?>><?= e($c['name']) ?></option>
                            <?php endforeach; ?>
                        </optgroup>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="field field-full">
                <label for="name">Major name <span class="req">*</span></label>
                <input type="text" id="name" name="name" maxlength="150" required value="<?= e($form['name']) ?>">
            </div>

            <div class="field">
                <label for="degree_level">Degree level <span class="req">*</span></label>
                <select id="degree_level" name="degree_level" required>
                    <?php foreach ($degreeLevels as $level): ?>
                        <option value="<?= e($level) ?>"<?= selected($form['degree_level'], $level) ?>><?= e($level) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="field">
                <label for="duration_years">Duration (years) <span class="req">*</span></label>
                <input type="number" id="duration_years" name="duration_years" min="1" max="10" required
                       value="<?= e($form['duration_years']) ?>">
            </div>

            <div class="field field-full">
                <label for="study_language">Study language <span class="req">*</span></label>
                <input type="text" id="study_language" name="study_language" maxlength="50" required list="languageList"
                       value="<?= e($form['study_language']) ?>">
                <datalist id="languageList">
                    <?php foreach ($languageHints as $lang): ?>
                        <option value="<?= e($lang) ?>">
                    <?php endforeach; ?>
                </datalist>
            </div>

            <div class="field field-full">
                <label for="description">Description <small>(shown on the major page)</small></label>
                <textarea id="description" name="description" rows="6"><?= e($form['description']) ?></textarea>
            </div>

            <div class="field field-full">
                <label for="admission_info">Admission information</label>
                <textarea id="admission_info" name="admission_info" rows="4"
                          placeholder="Requirements, minimum grade, tuition…"><?= e($form['admission_info']) ?></textarea>
            </div>

        </div>

        <div class="admin-form-actions">
            <a href="majors.php" class="btn btn-light">Cancel</a>
            <button type="submit" class="btn btn-primary"><i data-lucide="save"></i> Save major</button>
        </div>
    </form>

<?php else: ?>

    <div class="admin-page-head">
        <div>
            <h2>Majors</h2>
            <p class="admin-muted"><?= count($majors) ?> majors</p>
        </div>
        <a href="majors.php?action=add<?= $filterCollege ? '&amp;college_id=' . $filterCollege : '' ?>" class="btn btn-primary">
            <i data-lucide="plus"></i> Add major
        </a>
    </div>

    <form method="get" action="majors.php" class="admin-toolbar">
        <div class="admin-search">
            <i data-lucide="search"></i>
            <input type="search" name="search" placeholder="Search majors…" value="<?= e($search) ?>">
        </div>

        <select name="university_id" data-autosubmit>
            <option value="">All universities</option>
            <?php foreach ($universityOptions as $u): ?>
                <option value="<?= (int)$u['id'] ?>"<?= selected($filterUni, $u['id']) ?>><?= e($u['name']) ?></option>
            <?php endforeach; ?>
        </select>

        <select name="college_id" data-autosubmit>
            <option value="">All colleges</option>
            <?php foreach ($collegeOptions as $c): ?>
                <?php if ($filterUni && (int)$c['university_id'] !== $filterUni) continue; ?>
                <option value="<?= (int)$c['id'] ?>"<?= selected($filterCollege, $c['id']) ?>>
                    <?= e($c['name']) ?><?= $filterUni ? '' : ' — ' . e($c['university_name']) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <select name="degree" data-autosubmit>
            <option value="">All degrees</option>
            <?php foreach ($degreeLevels as $level): ?>
                <option value="<?= e($level) ?>"<?= selected($filterDegree, $level) ?>><?= e($level) ?></option>
            <?php endforeach; ?>
        </select>

        <button type="submit" class="btn btn-light">Filter</button>
        <?php if ($filterUni || $filterCollege || $filterDegree !== '' || $search !== ''): ?>
            <a href="majors.php" class="admin-link">Clear</a>
        <?php endif; ?>
    </form>

    <div class="admin-card admin-table-card">
        <?php if (!$majors): ?>
            <p class="admin-empty">No majors found.</p>
        <?php else: ?>
            <div class="admin-table-wrap">
                <table class="admin-table">
                    <thead>
                        <tr><th>Major</th><th>College / University</th><th>Degree</th><th>Years</th><th>Language</th><th class="col-actions">Actions</th></tr>
                    </thead>
                    <tbody>
                    <?php foreach ($majors as $m): ?>
                        <tr>
                            <td><strong><?= e($m['name']) ?></strong></td>
                            <td>
                                <?= e($m['college_name']) ?>
                                <div class="admin-muted admin-small"><?= e($m['university_name']) ?></div>
                            </td>
                            <td><span class="badge badge-primary"><?= e($m['degree_level']) ?></span></td>
                            <td><?= (int)$m['duration_years'] ?></td>
                            <td><?= e($m['study_language']) ?></td>
                            <td class="col-actions">
                                <div class="admin-actions">
                                    <a href="../major.php?id=<?= (int)$m['id'] ?>" target="_blank" class="icon-btn" title="View on website"><i data-lucide="eye"></i></a>
                                    <a href="majors.php?action=edit&amp;id=<?= (int)$m['id'] ?>" class="icon-btn" title="Edit"><i data-lucide="pencil"></i></a>
                                    <form method="post" action="majors.php" data-confirm="Delete the major “<?= e($m['name']) ?>”?">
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
