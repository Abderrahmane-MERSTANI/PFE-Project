<?php
$filters = $filters ?? [];
$maxPrice = $filters['max_price'] ?? 2000;
$stops = $filters['stops'] ?? [];
$sort = $filters['sort'] ?? 'price_asc';
$searchError = $searchError ?? '';
?>
<section class="results">
    <aside class="filters glass-card" style="--delay: 0.15s;">
        <h2>Filters</h2>
        <form class="filters__form" id="filtersForm" data-filters method="get" action="<?= base_url('flights') ?>">
            <input type="hidden" name="origin" value="<?= e($filters['origin'] ?? '') ?>">
            <input type="hidden" name="destination" value="<?= e($filters['destination'] ?? '') ?>">
            <input type="hidden" name="depart_date" value="<?= e($filters['depart_date'] ?? '') ?>">
            <input type="hidden" name="return_date" value="<?= e($filters['return_date'] ?? '') ?>">
            <input type="hidden" name="passengers" value="<?= e((string) ($filters['passengers'] ?? '')) ?>">

            <div class="filter-block">
                <div class="filter-title">
                    <span>Price range</span>
                    <span class="filter-value" data-price-value><?= e((string) $maxPrice) ?> EUR</span>
                </div>
                <input class="range" type="range" min="50" max="2000" step="50" name="max_price" value="<?= e((string) $maxPrice) ?>" data-price-range>
            </div>

            <div class="filter-block">
                <p class="filter-title">Stops</p>
                <label class="checkbox">
                    <input type="checkbox" name="stops[]" value="0" <?= in_array(0, $stops, true) ? 'checked' : '' ?>>
                    Non-stop
                </label>
                <label class="checkbox">
                    <input type="checkbox" name="stops[]" value="1" <?= in_array(1, $stops, true) ? 'checked' : '' ?>>
                    1 stop
                </label>
                <label class="checkbox">
                    <input type="checkbox" name="stops[]" value="2" <?= in_array(2, $stops, true) ? 'checked' : '' ?>>
                    2+ stops
                </label>
            </div>

            <div class="filter-block">
                <label class="filter-title" for="airline">Airline</label>
                <select id="airline" name="airline">
                    <option value="">All airlines</option>
                    <option value="Emirates" <?= ($filters['airline'] ?? '') === 'Emirates' ? 'selected' : '' ?>>Emirates</option>
                    <option value="Lufthansa" <?= ($filters['airline'] ?? '') === 'Lufthansa' ? 'selected' : '' ?>>Lufthansa</option>
                    <option value="Air France" <?= ($filters['airline'] ?? '') === 'Air France' ? 'selected' : '' ?>>Air France</option>
                    <option value="Qatar Airways" <?= ($filters['airline'] ?? '') === 'Qatar Airways' ? 'selected' : '' ?>>Qatar Airways</option>
                </select>
            </div>

            <div class="filter-block">
                <label class="filter-title" for="sort">Sort by</label>
                <select id="sort" name="sort">
                    <option value="price_asc" <?= $sort === 'price_asc' ? 'selected' : '' ?>>Price (low to high)</option>
                    <option value="price_desc" <?= $sort === 'price_desc' ? 'selected' : '' ?>>Price (high to low)</option>
                    <option value="duration_asc" <?= $sort === 'duration_asc' ? 'selected' : '' ?>>Duration (shortest)</option>
                </select>
            </div>

            <button class="btn btn--primary" type="submit">Apply filters</button>
        </form>
    </aside>

    <div class="results__main">
        <div class="results__header glass-card" style="--delay: 0.2s;">
            <div>
                <p class="eyebrow">Available flights</p>
                <h2><?= e($filters['origin'] ?: 'Any origin') ?> to <?= e($filters['destination'] ?: 'Any destination') ?></h2>
                <p class="muted">Depart <?= e($filters['depart_date'] ?: 'any date') ?></p>
            </div>
            <div class="results__meta">
                <span data-results-count><?= count($flights) ?></span> results
            </div>
        </div>

        <?php if ($searchError !== '') : ?>
            <div class="alert"><?= e($searchError) ?></div>
        <?php endif; ?>

        <div class="results__list" data-results data-api="<?= e($apiUrl) ?>" data-booking="<?= e(base_url('booking')) ?>">
            <?php if (empty($flights)) : ?>
                <div class="empty-state glass-card">
                    <h3>No flights found</h3>
                    <p>Try adjusting your filters or search for another date.</p>
                </div>
            <?php else : ?>
                <?php foreach ($flights as $index => $flight) : ?>
                    <?php
                    $durationMinutes = (int) ($flight['duration_minutes'] ?? 0);
                    $durationLabel = $durationMinutes > 0 ? format_duration($durationMinutes) : 'TBD';
                    $flightRef = $flight['flight_no'] ?? ($flight['id'] ?? '');
                    $priceValue = (float) ($flight['price'] ?? 0);
                    $priceLabel = $priceValue > 0 ? number_format($priceValue, 0) . ' EUR' : 'On request';
                    ?>
                    <article class="flight-card" style="--delay: <?= e((string) (0.15 + $index * 0.05)) ?>s;">
                        <div class="flight-card__body">
                            <p class="flight-airline"><?= e($flight['airline']) ?></p>
                            <p class="flight-route"><?= e($flight['origin']) ?> to <?= e($flight['destination']) ?></p>
                            <p class="flight-time"><?= e($flight['depart_time']) ?> - <?= e($flight['arrive_time']) ?></p>
                            <p class="flight-details">Duration <?= e($durationLabel) ?> | <?= e(format_stops((int) $flight['stops'])) ?></p>
                        </div>
                        <div class="flight-card__actions">
                            <div class="flight-price"><?= e($priceLabel) ?></div>
                            <a class="btn btn--ghost" href="<?= base_url('booking?flight=' . urlencode((string) $flightRef)) ?>">Select flight</a>
                        </div>
                    </article>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</section>
