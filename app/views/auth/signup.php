<?php
$error = $error ?? '';
$email = $email ?? '';
?>
<section class="page-section">
    <div class="glass-card" style="--delay: 0.2s;">
        <p class="eyebrow">Create account</p>
        <h1>Sign up.</h1>
        <p class="lead">Create a secure account to save your trips.</p>

        <?php if ($error !== '') : ?>
            <div class="alert"><?= e($error) ?></div>
        <?php endif; ?>

        <form class="auth-form" method="post" action="<?= base_url('signup') ?>">
            <?= csrf_field() ?>
            <div class="field">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" value="<?= e($email) ?>" required>
            </div>
            <div class="field">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required>
            </div>
            <div class="field">
                <label for="confirm_password">Confirm password</label>
                <input type="password" id="confirm_password" name="confirm_password" required>
            </div>
            <button class="btn btn--primary" type="submit">Create account</button>
        </form>
        <p class="helper">Already have an account? <a class="text-link" href="<?= base_url('login') ?>">Log in</a></p>
    </div>
</section>
