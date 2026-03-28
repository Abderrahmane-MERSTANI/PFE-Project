<section class="hero">
    <div class="hero__copy" style="--delay: 0.1s;">
        <p class="eyebrow">AeroLux Travel</p>
        <h1>Find your next flight with clarity and calm.</h1>
        <p class="lead">
            A simple, secure booking interface built with PHP MVC, MySQL, and clean UI.
            Search, filter, and pick a flight in seconds.
        </p>
        <div class="hero__stats">
            <div>
                <p class="stat-value">120+</p>
                <p class="stat-label">Destinations</p>
            </div>
            <div>
                <p class="stat-value">24/7</p>
                <p class="stat-label">Support</p>
            </div>
        </div>
    </div>

    <div class="hero__card" style="--delay: 0.25s;">
        <form class="search-card" method="get" action="<?= base_url('flights') ?>">
            <div class="search-card__grid">
                <div class="field">
                    <label for="origin">Departure</label>
                    <input type="text" id="origin" name="origin" placeholder="Paris or PAR">
                </div>
                <div class="field">
                    <label for="destination">Destination</label>
                    <input type="text" id="destination" name="destination" placeholder="Dubai or DXB">
                </div>
                <div class="field">
                    <label for="depart_date">Depart date</label>
                    <input type="date" id="depart_date" name="depart_date">
                </div>
                <div class="field">
                    <label for="return_date">Return date</label>
                    <input type="date" id="return_date" name="return_date">
                </div>
                <div class="field">
                    <label for="passengers">Passengers</label>
                    <input type="number" id="passengers" name="passengers" min="1" max="9" value="1">
                </div>
            </div>
            <div class="search-card__actions">
                <button class="btn btn--primary" type="submit">Search flights</button>
                <a class="btn btn--ghost" href="<?= base_url('flights') ?>">Browse live flights</a>
            </div>
            <p class="helper">Use a city name or IATA code (ex: Paris/PAR, Dubai/DXB). Leave fields empty to browse live flights worldwide.</p>
        </form>
    </div>
</section>
