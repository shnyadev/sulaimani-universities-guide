<?php
require_once 'config/dbcon.php';
require_once 'includes/functions.php';
require_once 'includes/auth.php';
require_once 'includes/language.php';

requireGuest();

$errors = [];
$name = '';
$email = '';
$isKurdish = $currentLang === 'ku';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name = trim(postValue('name'));
    $email = strtolower(trim(postValue('email')));
    $password = postValue('password');
    $confirmPassword = postValue('confirm_password');

    if (!verifyCsrf(postValue('csrf_token'))) {
        $errors[] = $isKurdish
            ? 'ماوەی دانیشتنەکەت تەواو بووە. تکایە دووبارە هەوڵ بدەرەوە.'
            : 'Your session expired. Please try again.';
    }

    if ($name === '') {
        $errors[] = $isKurdish
            ? 'تکایە ناوی تەواوت بنووسە.'
            : 'Please enter your full name.';
    } elseif (mb_strlen($name) > 150) {
        $errors[] = $isKurdish
            ? 'ناوەکەت زۆر درێژە.'
            : 'Your name is too long (150 characters max).';
    }

    if ($email === '') {
        $errors[] = $isKurdish
            ? 'تکایە ئیمەیڵەکەت بنووسە.'
            : 'Please enter your email.';
    } elseif (
        !filter_var($email, FILTER_VALIDATE_EMAIL)
        || strlen($email) > 150
    ) {
        $errors[] = $isKurdish
            ? 'تکایە ئیمەیڵێکی دروست بنووسە.'
            : 'Please enter a valid email address.';
    }

    if (strlen($password) < 8) {
        $errors[] = $isKurdish
            ? 'وشەی نهێنی دەبێت لانیکەم ٨ پیت بێت.'
            : 'Your password must be at least 8 characters.';
    } elseif (strlen($password) > 72) {
        $errors[] = $isKurdish
            ? 'وشەی نهێنی زۆر درێژە.'
            : 'Your password is too long (72 bytes max).';
    } elseif ($password !== $confirmPassword) {
        $errors[] = $isKurdish
            ? 'هەردوو وشەی نهێنی یەکسان نین.'
            : 'The two passwords do not match.';
    }

    if (!$errors && getUserByEmail($dbh, $email)) {
        $errors[] = $isKurdish
            ? 'هەژمارێک بە ئەم ئیمەیڵە پێشتر دروست کراوە.'
            : 'An account with this email already exists.';
    }

    if (!$errors) {
        try {

            $userId = createUser(
                $dbh,
                $name,
                $email,
                $password
            );

            loginUser($userId, $name, 'user');

            header('Location: universities.php?lang=' .
                urlencode($currentLang));
            exit;

        } catch (PDOException $e) {

            if ($e->getCode() === '23000') {

                $errors[] = $isKurdish
                    ? 'هەژمارێک بە ئەم ئیمەیڵە پێشتر دروست کراوە.'
                    : 'An account with this email already exists.';

            } else {

                error_log($e->getMessage());

                $errors[] = $isKurdish
                    ? 'هەڵەیەک ڕوویدا. تکایە دواتر هەوڵ بدەرەوە.'
                    : 'Something went wrong. Please try again later.';
            }
        }
    }
}

include 'includes/header.php';
include 'includes/navbar.php';
?>

<main class="auth-page auth-signup">

    <div class="auth-layout">

        <!-- INTRO SECTION -->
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

        <!-- REGISTRATION PANEL -->
        <section class="auth-panel">

            <div class="auth-panel-content">

                <div class="auth-panel-icon">
                    <i data-lucide="user-round-plus"></i>
                </div>

                <h2>
                    <?= $isKurdish
                        ? 'هەژمارێک دروست بکە'
                        : 'Create an account' ?>
                </h2>

                <p class="auth-subtitle">
                    <?= $isKurdish
                        ? 'گەشتی خوێندنت لە ئەمڕۆوە دەست پێ بکە.'
                        : 'Start your academic journey today.' ?>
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

                <!-- SIGN UP FORM -->
                <form method="post"
                      action="signup.php?lang=<?= $currentLang ?>"
                      class="auth-form"
                      novalidate>

                    <?= csrfField() ?>

                    <!-- FULL NAME -->
                    <div class="form-group">

                        <label for="name">
                            <?= $isKurdish
                                ? 'ناوی تەواو'
                                : 'Full name' ?>
                        </label>

                        <div class="auth-input-wrap">

                            <i data-lucide="user-round"></i>

                            <input
                                type="text"
                                id="name"
                                name="name"
                                maxlength="150"
                                autocomplete="name"
                                required
                                placeholder="<?= $isKurdish
                                    ? 'ناوی تەواوت بنووسە'
                                    : 'Enter your full name' ?>"
                                value="<?= htmlspecialchars(
                                    $name,
                                    ENT_QUOTES,
                                    'UTF-8'
                                ) ?>">

                        </div>

                    </div>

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
                                minlength="8"
                                maxlength="72"
                                autocomplete="new-password"
                                required
                                placeholder="<?= $isKurdish
                                    ? 'وشەی نهێنی بنووسە'
                                    : 'Enter your password' ?>">

                            <button
                                type="button"
                                class="auth-password-toggle"
                                data-target="password"
                                aria-controls="password"
                                aria-pressed="false"
                                aria-label="<?= $isKurdish
                                    ? 'پیشاندانی وشەی نهێنی'
                                    : 'Show password' ?>">

                                <i data-lucide="eye"></i>

                            </button>

                        </div>

                        <small class="auth-field-hint">
                            <?= $isKurdish
                                ? 'لانیکەم ٨ پیت.'
                                : 'At least 8 characters.' ?>
                        </small>

                    </div>

                    <!-- CONFIRM PASSWORD -->
                    <div class="form-group">

                        <label for="confirm_password">
                            <?= $isKurdish
                                ? 'دووبارەکردنەوەی وشەی نهێنی'
                                : 'Confirm password' ?>
                        </label>

                        <div class="auth-input-wrap">

                            <i data-lucide="lock-keyhole"></i>

                            <input
                                type="password"
                                id="confirm_password"
                                name="confirm_password"
                                minlength="8"
                                maxlength="72"
                                autocomplete="new-password"
                                required
                                placeholder="<?= $isKurdish
                                    ? 'وشەی نهێنی دووبارە بنووسە'
                                    : 'Confirm your password' ?>">

                            <button
                                type="button"
                                class="auth-password-toggle"
                                data-target="confirm_password"
                                aria-controls="confirm_password"
                                aria-pressed="false"
                                aria-label="<?= $isKurdish
                                    ? 'پیشاندانی وشەی نهێنی'
                                    : 'Show password' ?>">

                                <i data-lucide="eye"></i>

                            </button>

                        </div>

                    </div>

                    <!-- SUBMIT BUTTON -->
                    <button type="submit" class="auth-submit">

                        <?= $isKurdish
                            ? 'دروستکردنی هەژمار'
                            : 'Create account' ?>

                        <i data-lucide="arrow-right"></i>

                    </button>

                </form>

                <div class="auth-bottom">

                    <span>
                        <?= $isKurdish
                            ? 'پێشتر هەژمارت هەیە؟'
                            : 'Already have an account?' ?>
                    </span>

                    <a href="signin.php?lang=<?= $currentLang ?>">
                        <?= uiText('sign_in') ?>
                    </a>

                </div>

            </div>

        </section>

    </div>

</main>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const toggles = document.querySelectorAll(
        '.auth-password-toggle[data-target]'
    );

    toggles.forEach(function (toggle) {

        const input = document.getElementById(
            toggle.dataset.target
        );

        if (!input) return;

        toggle.addEventListener('click', function () {

            const visible = input.type === 'password';

            input.type = visible ? 'text' : 'password';

            toggle.setAttribute(
                'aria-pressed',
                String(visible)
            );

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

    });

});
</script>

<?php include 'includes/footer.php'; ?>