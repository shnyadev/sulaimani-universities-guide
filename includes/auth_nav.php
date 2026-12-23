<?php
// Authentication navigation for guests and logged-in users.
?>

<div class="auth-nav">

    <?php if (isLoggedIn()): ?>

        <span class="auth-nav-name">
            <?= htmlspecialchars(currentUserName()) ?>
        </span>

        <form method="post" action="logout.php" class="auth-nav-logout">

            <?= csrfField() ?>

            <button type="submit">
                <?= uiText('log_out') ?>
            </button>

        </form>

    <?php else: ?>

        <a href="signin.php">
            <?= uiText('sign_in') ?>
        </a>

        <a href="signup.php">
            <?= uiText('sign_up') ?>
        </a>

    <?php endif; ?>

</div>