<?php
$flightRef = $flightRef ?? '';
?>
<section class="page-section">
    <div class="glass-card" style="--delay: 0.2s;">
        <p class="eyebrow">Booking</p>
        <h1>Flight saved.</h1>
        <p class="lead">Your selection is ready. Continue to manage details or share the reference.</p>
        <p class="helper">Reference: <?= e($flightRef !== '' ? $flightRef : 'Not provided') ?></p>
        <a class="btn btn--primary" href="<?= base_url('manage') ?>">Manage booking</a>
    </div>
</section>
