<?php
// Sign in page: checks email + password and starts a session

require_once 'config/dbcon.php';
require_once 'includes/functions.php';
require_once 'includes/auth.php';

requireGuest();

$errors = [];
$email  = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = strtolower(trim(postValue('email')));
    $password = postValue('password');

    if (!verifyCsrf(postValue('csrf_token'))) {
        $errors[] = 'Your session expired. Please try again.';
    } elseif ($email === '' || $password === '') {
        $errors[] = 'Please enter your email and password.';
    } else {
        $user = getUserByEmail($dbh, $email);

        if ($user) {
            $passwordOk = password_verify($password, $user['password']);
        } else {
            // unknown email: still do the same slow hashing work, so the response time
            // doesn't reveal which emails have an account
            password_hash($password, PASSWORD_DEFAULT);
            $passwordOk = false;
        }

        if ($user && $passwordOk) {
            loginUser($user['id'], $user['name'], $user['role']);
            header('Location: universities.php');
            exit;
        }

        // same message for "no such email" and "wrong password" on purpose
        $errors[] = 'Incorrect email or password.';
    }
}

include 'includes/header.php';
include 'includes/navbar.php';
?>

<main>
    <h1>Sign in</h1>

    <?php if ($errors): ?>
        <div class="form-errors" role="alert">
            <ul>
                <?php foreach ($errors as $error): ?>
                    <li><?= htmlspecialchars($error) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form method="post" action="signin.php" class="auth-form" novalidate>
        <?= csrfField() ?>

        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" maxlength="150"
                   autocomplete="email" required
                   value="<?= htmlspecialchars($email) ?>">
        </div>

        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" id="password" name="password"
                   autocomplete="current-password" required>
        </div>

        <button type="submit">Sign in</button>
    </form>

    <p>Don't have an account? <a href="signup.php">Sign up</a></p>
</main>

<?php include 'includes/footer.php'; ?>