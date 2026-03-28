<?php
$bookings = $bookings ?? [];
$error = $error ?? '';
$success = $success ?? '';
$form = $form ?? [];
$hotel = $form['hotel'] ?? '';
$city = $form['city'] ?? '';
$checkIn = $form['check_in'] ?? '';
$checkOut = $form['check_out'] ?? '';
$guests = $form['guests'] ?? 2;
$roomType = $form['room_type'] ?? 'Standard';
$notes = $form['notes'] ?? '';
?>
<section class="hotel-showcase">
    <div class="showcase-block" data-gallery>
        <div class="showcase-header">
            <h2>Rechercher par type d'hebergement</h2>
            <p class="muted">Choisissez l'ambiance qui vous ressemble.</p>
        </div>
        <div class="gallery">
            <button class="gallery-btn" type="button" aria-label="Previous" data-gallery-prev>&lsaquo;</button>
            <div class="gallery-track" data-gallery-track>
                <article class="gallery-card">
                    <img src="https://images.unsplash.com/photo-1566073771259-6a8506099945?auto=format&fit=crop&w=800&q=80" alt="Hotel room">
                    <div class="gallery-caption">
                        <p class="gallery-label">Hotels</p>
                        <p class="gallery-subtitle">City stays</p>
                    </div>
                </article>
                <article class="gallery-card">
                    <img src="https://images.unsplash.com/photo-1502005097973-6a7082348e28?auto=format&fit=crop&w=800&q=80" alt="Modern apartment">
                    <div class="gallery-caption">
                        <p class="gallery-label">Apartments</p>
                        <p class="gallery-subtitle">Flexible living</p>
                    </div>
                </article>
                <article class="gallery-card">
                    <img src="https://images.unsplash.com/photo-1505691938895-1758d7feb511?auto=format&fit=crop&w=800&q=80" alt="Resort suite">
                    <div class="gallery-caption">
                        <p class="gallery-label">Resorts</p>
                        <p class="gallery-subtitle">All inclusive</p>
                    </div>
                </article>
                <article class="gallery-card">
                    <img src="https://images.unsplash.com/photo-1507089947368-19c1da9775ae?auto=format&fit=crop&w=800&q=80" alt="Private villa">
                    <div class="gallery-caption">
                        <p class="gallery-label">Villas</p>
                        <p class="gallery-subtitle">Private escape</p>
                    </div>
                </article>
            </div>
            <button class="gallery-btn" type="button" aria-label="Next" data-gallery-next>&rsaquo;</button>
        </div>
    </div>

    <div class="showcase-block" data-gallery data-cities data-api="<?= e(base_url('api/cities')) ?>" data-default-country="Morocco">
        <div class="showcase-header showcase-header--split">
            <div>
                <h2>Explorez un pays</h2>
                <p class="muted">Choisissez un pays pour afficher ses villes.</p>
            </div>
            <form class="country-form" data-country-form>
                <label class="country-label" for="country">Pays</label>
                <input type="text" id="country" name="country" placeholder="Morocco" value="Morocco" data-country-input required>
                <button class="btn btn--ghost" type="submit">Charger</button>
            </form>
        </div>
        <p class="muted" data-cities-status aria-live="polite"></p>
        <form class="city-search" data-city-search-form>
            <label class="country-label" for="citySearch">Ville</label>
            <input type="text" id="citySearch" name="citySearch" placeholder="Rechercher une ville" data-city-search>
            <button class="btn btn--ghost" type="submit">Rechercher</button>
        </form>
        <div class="gallery">
            <button class="gallery-btn" type="button" aria-label="Previous" data-gallery-prev>&lsaquo;</button>
            <div class="gallery-track" data-gallery-track data-city-track></div>
            <button class="gallery-btn" type="button" aria-label="Next" data-gallery-next>&rsaquo;</button>
        </div>
        <div class="city-list" data-city-list></div>
        <div class="accommodation-section" data-accommodations>
            <div class="accommodation-header">
                <h3 data-selected-city>Selectionnez une ville</h3>
                <p class="muted">Hotels, villas et appartements disponibles.</p>
            </div>
            <div class="accommodation-grid" data-accommodation-list></div>
        </div>
    </div>
</section>

<section class="hotel-layout">
    <div class="glass-card hotel-intro" style="--delay: 0.15s;">
        <p class="eyebrow">Hotels</p>
        <h1>Book your stay.</h1>
        <p class="lead">Save your hotel booking details and manage them in one place.</p>
        <a class="btn btn--ghost" href="<?= base_url('/') ?>">Back to flights</a>
    </div>

    <div class="glass-card hotel-form" style="--delay: 0.2s;">
        <h2>New booking</h2>
        <?php if ($error !== '') : ?>
            <div class="alert"><?= e($error) ?></div>
        <?php elseif ($success !== '') : ?>
            <div class="alert alert--success"><?= e($success) ?></div>
        <?php endif; ?>

        <?php if (!Auth::check()) : ?>
            <p class="lead">Log in to save a booking.</p>
            <a class="btn btn--primary" href="<?= base_url('login') ?>">Log in</a>
        <?php else : ?>
            <form class="auth-form" method="post" action="<?= base_url('hotels') ?>" data-booking-form>
                <?= csrf_field() ?>
                <div class="field">
                    <label for="hotel">Hotel name</label>
                    <input type="text" id="hotel" name="hotel" value="<?= e($hotel) ?>" data-booking-hotel required>
                </div>
                <div class="field">
                    <label for="city">City</label>
                    <input type="text" id="city" name="city" value="<?= e($city) ?>" data-booking-city required>
                </div>
                <div class="field">
                    <label for="check_in">Check-in</label>
                    <input type="date" id="check_in" name="check_in" value="<?= e($checkIn) ?>" required>
                </div>
                <div class="field">
                    <label for="check_out">Check-out</label>
                    <input type="date" id="check_out" name="check_out" value="<?= e($checkOut) ?>" required>
                </div>
                <div class="field">
                    <label for="guests">Guests</label>
                    <input type="number" id="guests" name="guests" min="1" max="6" value="<?= e((string) $guests) ?>" required>
                </div>
                <div class="field">
                    <label for="room_type">Room type</label>
                    <select id="room_type" name="room_type" required>
                        <?php foreach (['Standard', 'Deluxe', 'Suite', 'Family'] as $type) : ?>
                            <option value="<?= e($type) ?>" <?= $roomType === $type ? 'selected' : '' ?>><?= e($type) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="field">
                    <label for="notes">Notes</label>
                    <textarea id="notes" name="notes" rows="4" placeholder="Add preferences or requests..." required><?= e($notes) ?></textarea>
                </div>
                <button class="btn btn--primary" type="submit">Save booking</button>
            </form>
        <?php endif; ?>
    </div>

    <div class="hotel-list" style="--delay: 0.25s;">
        <h2>Your bookings</h2>
        <?php if (!Auth::check()) : ?>
            <p class="muted">Log in to see your hotel bookings.</p>
        <?php elseif (empty($bookings)) : ?>
            <div class="empty-state glass-card">
                <h3>No bookings yet</h3>
                <p>Add your first hotel stay.</p>
            </div>
        <?php else : ?>
            <?php foreach ($bookings as $booking) : ?>
                <article class="hotel-card">
                    <div>
                        <p class="hotel-name"><?= e($booking['hotel_name']) ?></p>
                        <p class="hotel-city"><?= e($booking['city']) ?> · <?= e($booking['room_type']) ?></p>
                        <p class="hotel-dates">
                            <?= e(date('M d, Y', strtotime($booking['check_in']))) ?>
                            ->
                            <?= e(date('M d, Y', strtotime($booking['check_out']))) ?>
                        </p>
                        <p class="hotel-notes"><?= e($booking['notes']) ?></p>
                    </div>
                    <div class="hotel-meta">
                        <span class="hotel-guests"><?= e((string) $booking['guests']) ?> guests</span>
                        <span class="muted"><?= e(date('M d, Y', strtotime($booking['created_at']))) ?></span>
                        <form class="hotel-actions" method="post" action="<?= base_url('hotels/delete') ?>" onsubmit="return confirm('Delete this booking?');">
                            <?= csrf_field() ?>
                            <input type="hidden" name="booking_id" value="<?= e((string) $booking['id']) ?>">
                            <button class="btn btn--ghost btn--danger" type="submit">Delete</button>
                        </form>
                    </div>
                </article>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</section>
