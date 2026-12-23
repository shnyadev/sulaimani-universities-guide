<?php
// MANAGE USER ACCOUNTS
//   - see every account
//   - promote a user to admin / demote an admin to user
//   - delete accounts
//   - create an account (e.g. a second admin)
// You can never change or delete YOUR OWN account here, so the site always keeps at least one admin.
require_once __DIR__ . '/includes/admin_bootstrap.php';

$errors  = [];
$newUser = ['name' => '', 'email' => '', 'role' => 'user'];
$myId    = (int)$adminUser['id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    requireCsrf('users.php');
    $postAction = postValue('action');
    $targetId   = postInt('id');

    if (in_array($postAction, ['role', 'delete'], true) && $targetId === $myId) {
        flash('error', 'You cannot change or delete your own account.');
        redirect('users.php');
    }

    if ($postAction === 'role') {
        $role = postValue('role');
        if (in_array($role, ['admin', 'user'], true)) {
            $dbh->prepare('UPDATE users SET role = ? WHERE id = ?')->execute([$role, $targetId]);
            flash('success', 'Role updated.');
        }
        redirect('users.php');
    }

    if ($postAction === 'delete') {
        $dbh->prepare('DELETE FROM users WHERE id = ?')->execute([$targetId]);
        flash('success', 'User deleted.');
        redirect('users.php');
    }

    if ($postAction === 'create') {
        $newUser = [
            'name'  => trim(postValue('name')),
            'email' => strtolower(trim(postValue('email'))),
            'role'  => postValue('role'),
        ];
        $password = postValue('password');

        if ($newUser['name'] === '' || mb_strlen($newUser['name']) > 150) {
            $errors[] = 'Name is required (max 150 characters).';
        }
        if (!filter_var($newUser['email'], FILTER_VALIDATE_EMAIL) || strlen($newUser['email']) > 150) {
            $errors[] = 'Please enter a valid email address.';
        }
        if (strlen($password) < 8) {
            $errors[] = 'The password must be at least 8 characters.';
        }
        if (!in_array($newUser['role'], ['admin', 'user'], true)) {
            $errors[] = 'Invalid role.';
        }

        if (!$errors) {
            try {
                $dbh->prepare('INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)')
                    ->execute([$newUser['name'], $newUser['email'], password_hash($password, PASSWORD_DEFAULT), $newUser['role']]);
                flash('success', 'Account created for ' . $newUser['email'] . '.');
                redirect('users.php');
            } catch (PDOException $e) {
                error_log($e->getMessage());
                $errors[] = isDuplicateError($e)
                    ? 'An account with this email already exists.'
                    : 'Database error: the account could not be created.';
            }
        }
    }
}

$search = getString('search');
$sql    = 'SELECT id, name, email, role, created_at FROM users';
$params = [];
if ($search !== '') {
    $sql .= ' WHERE name LIKE ? OR email LIKE ?';
    $params = ['%' . $search . '%', '%' . $search . '%'];
}
$sql .= ' ORDER BY role = \'admin\' DESC, created_at DESC';
$q = $dbh->prepare($sql);
$q->execute($params);
$users = $q->fetchAll();

$pageTitle = 'Users';
$activeNav = 'users';
include __DIR__ . '/includes/layout_header.php';
?>

<div class="admin-page-head">
    <div>
        <h2>Users</h2>
        <p class="admin-muted"><?= count($users) ?> accounts</p>
    </div>
</div>

<div class="admin-split">

    <section>
        <form method="get" action="users.php" class="admin-toolbar">
            <div class="admin-search">
                <i data-lucide="search"></i>
                <input type="search" name="search" placeholder="Search name or email…" value="<?= e($search) ?>">
            </div>
            <button type="submit" class="btn btn-light">Search</button>
            <?php if ($search !== ''): ?><a href="users.php" class="admin-link">Clear</a><?php endif; ?>
        </form>

        <div class="admin-card admin-table-card">
            <div class="admin-table-wrap">
                <table class="admin-table">
                    <thead><tr><th>User</th><th>Role</th><th>Joined</th><th class="col-actions">Actions</th></tr></thead>
                    <tbody>
                    <?php foreach ($users as $u): ?>
                        <?php $isMe = (int)$u['id'] === $myId; ?>
                        <tr>
                            <td>
                                <strong><?= e($u['name']) ?></strong><?= $isMe ? ' <span class="badge badge-muted">you</span>' : '' ?>
                                <div class="admin-muted admin-small"><?= e($u['email']) ?></div>
                            </td>
                            <td>
                                <?php if ($isMe): ?>
                                    <span class="badge badge-primary">admin</span>
                                <?php else: ?>
                                    <form method="post" action="users.php" class="admin-inline-form"
                                          data-confirm="Change the role of <?= e($u['name']) ?>?">
                                        <?= csrfField() ?>
                                        <input type="hidden" name="action" value="role">
                                        <input type="hidden" name="id" value="<?= (int)$u['id'] ?>">
                                        <select name="role" data-autosubmit aria-label="Role">
                                            <option value="user"<?= selected($u['role'], 'user') ?>>user</option>
                                            <option value="admin"<?= selected($u['role'], 'admin') ?>>admin</option>
                                        </select>
                                        <noscript><button type="submit" class="btn btn-light btn-sm">Save</button></noscript>
                                    </form>
                                <?php endif; ?>
                            </td>
                            <td class="admin-nowrap"><?= e(date('M j, Y', strtotime($u['created_at']))) ?></td>
                            <td class="col-actions">
                                <?php if (!$isMe): ?>
                                    <form method="post" action="users.php" data-confirm="Delete the account of <?= e($u['name']) ?>?">
                                        <?= csrfField() ?>
                                        <input type="hidden" name="action" value="delete">
                                        <input type="hidden" name="id" value="<?= (int)$u['id'] ?>">
                                        <button type="submit" class="icon-btn icon-btn-danger" title="Delete"><i data-lucide="trash-2"></i></button>
                                    </form>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </section>

    <section class="admin-card">
        <div class="admin-card-head">
            <h3><i data-lucide="user-plus"></i> Create account</h3>
        </div>

        <?php renderErrors($errors); ?>

        <form method="post" action="users.php" class="admin-form" autocomplete="off">
            <?= csrfField() ?>
            <input type="hidden" name="action" value="create">

            <div class="field">
                <label for="name">Name <span class="req">*</span></label>
                <input type="text" id="name" name="name" maxlength="150" required value="<?= e($newUser['name']) ?>">
            </div>
            <div class="field">
                <label for="email">Email <span class="req">*</span></label>
                <input type="email" id="email" name="email" maxlength="150" required value="<?= e($newUser['email']) ?>">
            </div>
            <div class="field">
                <label for="password">Password <span class="req">*</span> <small>(min. 8 characters)</small></label>
                <input type="password" id="password" name="password" minlength="8" required autocomplete="new-password">
            </div>
            <div class="field">
                <label for="role">Role</label>
                <select id="role" name="role">
                    <option value="user"<?= selected($newUser['role'], 'user') ?>>user</option>
                    <option value="admin"<?= selected($newUser['role'], 'admin') ?>>admin</option>
                </select>
            </div>

            <div class="admin-form-actions">
                <button type="submit" class="btn btn-primary"><i data-lucide="user-plus"></i> Create</button>
            </div>
        </form>
    </section>

</div>

<?php include __DIR__ . '/includes/layout_footer.php'; ?>
