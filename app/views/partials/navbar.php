<?php
$activePage = $activePage ?? '';
?>
<nav class="nav">
    <div class="nav__brand">
        <img class="nav__logo" src="<?= base_url('assets/images/aerolux-logo.svg') ?>" alt="AeroLux logo">
        <span>AeroLux</span>
    </div>
    <div class="nav__links">
        <a class="nav__link <?= $activePage === 'flights' ? 'is-active' : '' ?>" href="<?= base_url('/') ?>">Flights</a>
        <a class="nav__link <?= $activePage === 'hotels' ? 'is-active' : '' ?>" href="<?= base_url('hotels') ?>">Hotels</a>
        <a class="nav__link <?= $activePage === 'experiences' ? 'is-active' : '' ?>" href="<?= base_url('experiences') ?>">Experiences</a>
        <a class="nav__link <?= $activePage === 'manage' ? 'is-active' : '' ?>" href="<?= base_url('manage') ?>">Manage Booking</a>
    </div>
    <div class="nav__actions">
        <?php if (Auth::check()) : ?>
            <span class="nav__user"><?= e(Auth::userEmail()) ?></span>
            <a class="btn btn--ghost" href="<?= base_url('logout') ?>">Log out</a>
        <?php else : ?>
            <a class="btn btn--ghost" href="<?= base_url('login') ?>">Log In</a>
            <a class="btn btn--primary" href="<?= base_url('signup') ?>">Sign Up</a>
        <?php endif; ?>
    </div>
</nav>
