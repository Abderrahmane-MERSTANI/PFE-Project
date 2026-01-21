<?php
$error = $error ?? '';
$email = $email ?? '';
?>
<section class="page-section">
    <div class="glass-card" style="--delay: 0.2s;">
        <p class="eyebrow">Member access</p>
        <h1>Log in.</h1>
        <p class="lead">Access your saved trips and manage bookings securely.</p>

        <?php if ($error !== '') : ?>
            <div class="alert"><?= e($error) ?></div>
        <?php endif; ?>

        <form class="auth-form" method="post" action="<?= base_url('login') ?>">
            <?= csrf_field() ?>
            <div class="field">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" value="<?= e($email) ?>" required>
            </div>
            <div class="field">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required>
            </div>
            <button class="btn btn--primary" type="submit">Log in</button>
        </form>
        <p class="helper">No account yet? <a class="text-link" href="<?= base_url('signup') ?>">Create one</a></p>
    </div>
</section>
