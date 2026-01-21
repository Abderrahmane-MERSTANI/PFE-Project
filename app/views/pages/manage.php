<?php
$reference = $reference ?? '';
?>
<section class="page-section">
    <div class="glass-card" style="--delay: 0.2s;">
        <p class="eyebrow">Manage booking</p>
        <h1>Retrieve your booking.</h1>
        <p class="lead">Enter your booking reference to view details or change your seat.</p>
        <form class="auth-form" method="get" action="<?= base_url('manage') ?>">
            <div class="field">
                <label for="reference">Booking reference</label>
                <input type="text" id="reference" name="reference" placeholder="AL102" value="<?= e($reference) ?>" required>
            </div>
            <button class="btn btn--primary" type="submit">Find booking</button>
        </form>
        <?php if ($reference !== '') : ?>
            <p class="helper">Demo only: reference <?= e($reference) ?> not found.</p>
        <?php endif; ?>
    </div>
</section>
