<?php
// Sign up page: creates a new account and logs the user in

require_once 'config/dbcon.php';
require_once 'includes/functions.php';
require_once 'includes/auth.php';

requireGuest();

$errors = [];
$name   = '';
$email  = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name            = trim(postValue('name'));
    $email           = strtolower(trim(postValue('email')));
    $password        = postValue('password');
    $confirmPassword = postValue('confirm_password');

    if (!verifyCsrf(postValue('csrf_token'))) {
        $errors[] = 'Your session expired. Please try again.';
    }

    // limits match the users table: name VARCHAR(150), email VARCHAR(150)
    if ($name === '') {
        $errors[] = 'Please enter your full name.';
    } elseif (mb_strlen($name) > 150) {
        $errors[] = 'Your name is too long (150 characters max).';
    }

    if ($email === '') {
        $errors[] = 'Please enter your email.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 150) {
        $errors[] = 'Please enter a valid email address.';
    }

    if (strlen($password) < 8) {
        $errors[] = 'Your password must be at least 8 characters.';
    } elseif (strlen($password) > 72) {
        // bcrypt (the default hash) ignores everything after 72 bytes
        $errors[] = 'Your password is too long (72 characters max).';
    } elseif ($password !== $confirmPassword) {
        $errors[] = 'The two passwords do not match.';
    }

    if (!$errors && getUserByEmail($dbh, $email)) {
        $errors[] = 'An account with this email already exists.';
    }

    if (!$errors) {
        try {
            $userId = createUser($dbh, $name, $email, $password);
            loginUser($userId, $name, 'user');
            header('Location: universities.php');
            exit;
        } catch (PDOException $e) {
            // 23000 = duplicate email: two people signed up with it at the same moment
            if ($e->getCode() === '23000') {
                $errors[] = 'An account with this email already exists.';
            } else {
                error_log($e->getMessage());
                $errors[] = 'Something went wrong. Please try again later.';
            }
        }
    }
}

include 'includes/header.php';
include 'includes/navbar.php';
?>

<main>
    <h1>Create an account</h1>

    <?php if ($errors): ?>
        <div class="form-errors" role="alert">
            <ul>
                <?php foreach ($errors as $error): ?>
                    <li><?= htmlspecialchars($error) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form method="post" action="signup.php" class="auth-form" novalidate>
        <?= csrfField() ?>

        <div class="form-group">
            <label for="name">Full name</label>
            <input type="text" id="name" name="name" maxlength="150"
                   autocomplete="name" required
                   value="<?= htmlspecialchars($name) ?>">
        </div>

        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" maxlength="150"
                   autocomplete="email" required
                   value="<?= htmlspecialchars($email) ?>">
        </div>

        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" minlength="8"
                   maxlength="72" autocomplete="new-password" required>
            <small>At least 8 characters.</small>
        </div>

        <div class="form-group">
            <label for="confirm_password">Confirm password</label>
            <input type="password" id="confirm_password" name="confirm_password"
                   minlength="8" maxlength="72" autocomplete="new-password" required>
        </div>

        <button type="submit">Sign up</button>
    </form>

    <p>Already have an account? <a href="signin.php">Sign in</a></p>
</main>

<?php include 'includes/footer.php'; ?>