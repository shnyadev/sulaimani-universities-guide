<?php
require_once 'config/dbcon.php';
require_once 'includes/functions.php';
require_once 'includes/auth.php';
require_once 'includes/language.php';

requireGuest();

$errors = [];
$email = '';
$isKurdish = $currentLang === 'ku';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = strtolower(trim(postValue('email')));
    $password = postValue('password');

    if (!verifyCsrf(postValue('csrf_token'))) {
        $errors[] = $isKurdish
            ? 'ماوەی دانیشتنەکەت تەواو بووە. تکایە دووبارە هەوڵ بدەرەوە.'
            : 'Your session expired. Please try again.';

    } elseif ($email === '' || $password === '') {
        $errors[] = $isKurdish
            ? 'تکایە ئیمەیڵ و وشەی نهێنی بنووسە.'
            : 'Please enter your email and password.';

    } else {
        $user = getUserByEmail($dbh, $email);

        if ($user) {
            $passwordOk = password_verify(
                $password,
                $user['password']
            );
        } else {
            password_hash($password, PASSWORD_DEFAULT);
            $passwordOk = false;
        }

        if ($user && $passwordOk) {
            loginUser(
                $user['id'],
                $user['name'],
                $user['role']
            );

            header('Location: universities.php');
            exit;
        }

        $errors[] = $isKurdish
            ? 'ئیمەیڵ یان وشەی نهێنی هەڵەیە.'
            : 'Incorrect email or password.';
    }
}

include 'includes/header.php';
include 'includes/navbar.php';
?>

<main class="auth-page">

    <div class="auth-layout">

        <!-- LEFT SIDE -->
        <section class="auth-intro">

            <div class="auth-intro-content">

                <div class="auth-intro-icon">
                    <i data-lucide="graduation-cap"></i>
                </div>

                <span class="auth-intro-label">
                    <?= uiText('site_name') ?>
                </span>

                <h1>
                    <?= uiText('site_tagline') ?>
                </h1>

                <p>
                    <?= uiText('hero_description') ?>
                </p>

                <div class="auth-benefits">

                    <div class="auth-benefit">
                        <i data-lucide="building-2"></i>
                        <span>
                            <?= uiText('explore_universities') ?>
                        </span>
                    </div>

                    <div class="auth-benefit">
                        <i data-lucide="book-open"></i>
                        <span>
                            <?= uiText('study_programs') ?>
                        </span>
                    </div>

                    <div class="auth-benefit">
                        <i data-lucide="compass"></i>
                        <span>
                            <?= $isKurdish
                                ? 'پلانی داهاتووت دابنێ'
                                : 'Plan your future' ?>
                        </span>
                    </div>

                </div>

            </div>

        </section>

        <!-- RIGHT SIDE -->
        <section class="auth-panel">

            <div class="auth-panel-content">

                <div class="auth-panel-icon">
                    <i data-lucide="user-round"></i>
                </div>

                <h2>
                    <?= $isKurdish
                        ? 'بەخێربێیتەوە'
                        : 'Welcome back' ?>
                </h2>

                <p class="auth-subtitle">
                    <?= $isKurdish
                        ? 'بچۆرەوە ناو هەژمارەکەت بۆ بەردەوامبوون.'
                        : 'Sign in to your account to continue.' ?>
                </p>

                <!-- ERROR MESSAGES -->
                <?php if ($errors): ?>

                    <div class="form-errors" role="alert">

                        <i data-lucide="alert-circle"></i>

                        <ul>
                            <?php foreach ($errors as $error): ?>
                                <li>
                                    <?= htmlspecialchars(
                                        $error,
                                        ENT_QUOTES,
                                        'UTF-8'
                                    ) ?>
                                </li>
                            <?php endforeach; ?>
                        </ul>

                    </div>

                <?php endif; ?>

                <!-- SIGN IN FORM -->
                <form method="post"
                      action="signin.php?lang=<?= $currentLang ?>"
                      class="auth-form"
                      novalidate>

                    <?= csrfField() ?>

                    <!-- EMAIL -->
                    <div class="form-group">

                        <label for="email">
                            <?= uiText('email') ?>
                        </label>

                        <div class="auth-input-wrap">

                            <i data-lucide="mail"></i>

                            <input
                                type="email"
                                id="email"
                                name="email"
                                maxlength="150"
                                autocomplete="email"
                                dir="ltr"
                                required
                                placeholder="<?= $isKurdish
                                    ? 'ئیمەیڵەکەت بنووسە'
                                    : 'Enter your email' ?>"
                                value="<?= htmlspecialchars(
                                    $email,
                                    ENT_QUOTES,
                                    'UTF-8'
                                ) ?>">

                        </div>

                    </div>

                    <!-- PASSWORD -->
                    <div class="form-group">

                        <label for="password">
                            <?= $isKurdish
                                ? 'وشەی نهێنی'
                                : 'Password' ?>
                        </label>

                        <div class="auth-input-wrap">

                            <i data-lucide="lock"></i>

                            <input
                                type="password"
                                id="password"
                                name="password"
                                autocomplete="current-password"
                                required
                                placeholder="<?= $isKurdish
                                    ? 'وشەی نهێنی بنووسە'
                                    : 'Enter your password' ?>">

                            <button
                                type="button"
                                class="auth-password-toggle"
                                id="passwordToggle"
                                aria-controls="password"
                                aria-pressed="false"
                                aria-label="<?= $isKurdish
                                    ? 'پیشاندانی وشەی نهێنی'
                                    : 'Show password' ?>">

                                <i data-lucide="eye"></i>

                            </button>

                        </div>

                    </div>

                    <!-- SUBMIT BUTTON -->
                    <button type="submit"
                            class="auth-submit">

                        <?= uiText('sign_in') ?>

                        <i data-lucide="arrow-right"></i>

                    </button>

                </form>

                <div class="auth-bottom">

                    <span>
                        <?= $isKurdish
                            ? 'هەژمارت نییە؟'
                            : "Don't have an account?" ?>
                    </span>

                    <a href="signup.php?lang=<?= $currentLang ?>">
                        <?= uiText('sign_up') ?>
                    </a>

                </div>

            </div>

        </section>

    </div>

</main>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const password = document.getElementById('password');
    const toggle = document.getElementById('passwordToggle');

    if (password && toggle) {

        toggle.addEventListener('click', function () {

            const visible = password.type === 'password';

            password.type = visible ? 'text' : 'password';

            toggle.setAttribute('aria-pressed', String(visible));

            toggle.setAttribute(
                'aria-label',
                visible
                    ? <?= json_encode($isKurdish
                        ? 'شاردنەوەی وشەی نهێنی'
                        : 'Hide password') ?>
                    : <?= json_encode($isKurdish
                        ? 'پیشاندانی وشەی نهێنی'
                        : 'Show password') ?>
            );

            toggle.innerHTML = visible
                ? '<i data-lucide="eye-off"></i>'
                : '<i data-lucide="eye"></i>';

            if (window.lucide) {
                lucide.createIcons();
            }

        });

    }

});
</script>

<?php include 'includes/footer.php'; ?>