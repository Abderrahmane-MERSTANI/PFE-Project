<?php
$experiences = $experiences ?? [];
$error = $error ?? '';
$success = $success ?? '';
$form = $form ?? [];
$title = $form['title'] ?? '';
$location = $form['location'] ?? '';
$notes = $form['notes'] ?? '';
$ratingValue = $form['rating'] ?? 5;
?>
<section class="experience-layout">
    <div class="glass-card experience-intro" style="--delay: 0.15s;">
        <p class="eyebrow">Experiences</p>
        <h1>Share your experience.</h1>
        <p class="lead">Save your travel moments and keep notes for the next trip.</p>
        <a class="btn btn--ghost" href="<?= base_url('/') ?>">Back to flights</a>
    </div>

    <div class="glass-card experience-form" style="--delay: 0.2s;">
        <h2>Add a new experience</h2>
        <?php if ($error !== '') : ?>
            <div class="alert"><?= e($error) ?></div>
        <?php endif; ?>
        <?php if ($success !== '') : ?>
            <div class="alert alert--success"><?= e($success) ?></div>
        <?php endif; ?>

        <?php if (!Auth::check()) : ?>
            <p class="lead">Log in to add your experience.</p>
            <a class="btn btn--primary" href="<?= base_url('login') ?>">Log in</a>
        <?php else : ?>
            <form class="auth-form" method="post" action="<?= base_url('experiences') ?>">
                <?= csrf_field() ?>
                <div class="field">
                    <label for="title">Title</label>
                    <input type="text" id="title" name="title" value="<?= e($title) ?>" required>
                </div>
                <div class="field">
                    <label for="location">Location</label>
                    <input type="text" id="location" name="location" value="<?= e($location) ?>" required>
                </div>
                <div class="field">
                    <label for="rating">Rating</label>
                    <select id="rating" name="rating" required>
                        <?php for ($i = 1; $i <= 5; $i++) : ?>
                            <option value="<?= $i ?>" <?= (int) $ratingValue === $i ? 'selected' : '' ?>><?= $i ?>/5</option>
                        <?php endfor; ?>
                    </select>
                </div>
                <div class="field">
                    <label for="notes">Notes</label>
                    <textarea id="notes" name="notes" rows="4" placeholder="Share your highlights..." required><?= e($notes) ?></textarea>
                </div>
                <button class="btn btn--primary" type="submit">Save experience</button>
            </form>
        <?php endif; ?>
    </div>

    <div class="experience-list" style="--delay: 0.25s;">
        <h2>Your experiences</h2>
        <?php if (!Auth::check()) : ?>
            <p class="muted">Log in to see your saved experiences.</p>
        <?php elseif (empty($experiences)) : ?>
            <div class="empty-state glass-card">
                <h3>No experiences yet</h3>
                <p>Add your first travel note.</p>
            </div>
        <?php else : ?>
            <?php foreach ($experiences as $experience) : ?>
                <article class="experience-card">
                    <div>
                        <p class="experience-title"><?= e($experience['title']) ?></p>
                        <p class="experience-location"><?= e($experience['location']) ?></p>
                        <p class="experience-notes"><?= e($experience['notes']) ?></p>
                    </div>
                    <div class="experience-meta">
                        <span class="experience-rating">Rating <?= e((string) $experience['rating']) ?>/5</span>
                        <span class="muted"><?= e(date('M d, Y', strtotime($experience['created_at']))) ?></span>
                        <form class="experience-actions" method="post" action="<?= base_url('experiences/delete') ?>" onsubmit="return confirm('Delete this experience?');">
                            <?= csrf_field() ?>
                            <input type="hidden" name="experience_id" value="<?= e((string) $experience['id']) ?>">
                            <button class="btn btn--ghost btn--danger" type="submit">Delete</button>
                        </form>
                    </div>
                </article>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</section>
