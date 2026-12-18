<?php
// Sign in / Sign up links for guests, the user's name and a Log out button for logged-in users.
// The page must load includes/auth.php at its top, before any output.
?>
<div class="auth-nav">
    <?php if (isLoggedIn()): ?>
        <span class="auth-nav-name"><?= htmlspecialchars(currentUserName()) ?></span>
        <form method="post" action="logout.php" class="auth-nav-logout">
            <?= csrfField() ?>
            <button type="submit">Log out</button>
        </form>
    <?php else: ?>
        <a href="signin.php">Sign in</a>
        <a href="signup.php">Sign up</a>
    <?php endif; ?>
</div>