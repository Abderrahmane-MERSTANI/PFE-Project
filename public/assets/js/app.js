const escapeHTML = (value) => {
    if (value === null || value === undefined) {
        return '';
    }
    return String(value)
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#039;');
};

const formatDuration = (value) => {
    const minutes = Number(value);
    if (!Number.isFinite(minutes) || minutes <= 0) {
        return 'TBD';
    }
    const hours = Math.floor(minutes / 60);
    const mins = minutes % 60;
    return `${hours}h ${String(mins).padStart(2, '0')}m`;   // Converts 125 to "2h 05m"
};

const formatPrice = (value) => {
    const number = Number(value);
    if (!Number.isFinite(number) || number <= 0) {
        return 'On request';
    }
    return `${new Intl.NumberFormat('en-US', { maximumFractionDigits: 0 }).format(number)} EUR`;  // Converts 1234.56 to "1,235 EUR"
};

const formatStops = (value) => {
    const stops = Number(value);
    if (!Number.isFinite(stops) || stops <= 0) {
        return 'Non-stop';
    }
    if (stops === 1) {
        return '1 stop';
    }
    return `${stops}+ stops`; // Converts 2 to "2+ stops"
};

document.addEventListener('DOMContentLoaded', () => {
    const priceRange = document.querySelector('[data-price-range]');
    const priceValue = document.querySelector('[data-price-value]');

    if (priceRange && priceValue) {
        const updatePriceLabel = () => {
            priceValue.textContent = `${priceRange.value} EUR`;
        };
        updatePriceLabel();
        priceRange.addEventListener('input', updatePriceLabel);
    }

    const resultsEl = document.querySelector('[data-results]');
    const resultsCount = document.querySelector('[data-results-count]');
    const filtersForm = document.querySelector('[data-filters]');

    if (resultsEl && filtersForm) {
        const apiBase = resultsEl.getAttribute('data-api');
        const bookingBase = resultsEl.getAttribute('data-booking');

        const buildUrl = () => {
            const params = new URLSearchParams();
            const formData = new FormData(filtersForm);
            for (const [key, value] of formData.entries()) {
                params.append(key, value);
            }
            return `${apiBase}?${params.toString()}`;
        };

        const renderFlights = (flights) => {
            resultsEl.innerHTML = '';

            if (!flights.length) {
                resultsEl.innerHTML = `
                    <div class="empty-state glass-card">
                        <h3>No flights found</h3>
                        <p>Try adjusting your filters or search for another date.</p>
                    </div>
                `;
                if (resultsCount) {
                    resultsCount.textContent = '0';
                }
                return;
            }

            flights.forEach((flight, index) => {
                const card = document.createElement('article');
                card.className = 'flight-card';
                card.style.setProperty('--delay', `${0.15 + index * 0.05}s`);

                const airline = escapeHTML(flight.airline);
                const origin = escapeHTML(flight.origin);
                const destination = escapeHTML(flight.destination);
                const departTime = escapeHTML(flight.depart_time);
                const arriveTime = escapeHTML(flight.arrive_time);
                const stops = escapeHTML(formatStops(flight.stops));
                const reference = flight.flight_no || flight.id || '';
                const bookingUrl = bookingBase && reference
                    ? `${bookingBase}?flight=${encodeURIComponent(reference)}`
                    : '#';

                card.innerHTML = `
                    <div class="flight-card__body">
                        <p class="flight-airline">${airline}</p>
                        <p class="flight-route">${origin} to ${destination}</p>
                        <p class="flight-time">${departTime} - ${arriveTime}</p>
                        <p class="flight-details">Duration ${formatDuration(flight.duration_minutes)} | ${stops}</p>
                    </div>
                    <div class="flight-card__actions">
                        <div class="flight-price">${formatPrice(flight.price)}</div>
                        <a class="btn btn--ghost" href="${bookingUrl}">Select flight</a>
                    </div>
                `;

                resultsEl.appendChild(card);
            });

            if (resultsCount) {
                resultsCount.textContent = String(flights.length);
            }
        };

        const fetchResults = async () => {
            if (!apiBase) {
                return;
            }

            try {
                const response = await fetch(buildUrl(), {
                    headers: {
                        Accept: 'application/json',
                    },
                });

                if (!response.ok) {
                    return;
                }

                const data = await response.json();
                renderFlights(Array.isArray(data) ? data : []);
            } catch (error) {
                console.error('Failed to load flights', error);
            }
        };

        filtersForm.addEventListener('change', fetchResults);

        if (priceRange) {
            priceRange.addEventListener('change', fetchResults);
        }
    }

    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    document.querySelectorAll('[data-gallery]').forEach((gallery) => {
        const track = gallery.querySelector('[data-gallery-track]');
        const prevBtn = gallery.querySelector('[data-gallery-prev]');
        const nextBtn = gallery.querySelector('[data-gallery-next]');

        if (!track) {
            return;
        }

        const scrollByAmount = () => Math.max(track.clientWidth * 0.8, 240);

        const scrollTrack = (direction) => {
            track.scrollBy({
                left: direction * scrollByAmount(),
                behavior: prefersReducedMotion ? 'auto' : 'smooth',
            });
        };

        if (prevBtn) {
            prevBtn.addEventListener('click', () => scrollTrack(-1));
        }

        if (nextBtn) {
            nextBtn.addEventListener('click', () => scrollTrack(1));
        }
    });

    const citySection = document.querySelector('[data-cities]');
    if (citySection) {
        const apiUrl = citySection.getAttribute('data-api');
        const defaultCountry = citySection.getAttribute('data-default-country') || '';
        const form = citySection.querySelector('[data-country-form]');
        const input = citySection.querySelector('[data-country-input]');
        const track = citySection.querySelector('[data-city-track]');
        const list = citySection.querySelector('[data-city-list]');
        const status = citySection.querySelector('[data-cities-status]');
        const placeholder =
            'data:image/gif;base64,R0lGODlhAQABAAD/ACwAAAAAAQABAAA=';
        const imageFallback = (() => {
            const svg = "<svg xmlns='http://www.w3.org/2000/svg' width='800' height='600'><defs><linearGradient id='g' x1='0' y1='0' x2='1' y2='1'><stop offset='0%' stop-color='#0b1324'/><stop offset='100%' stop-color='#1b2a44'/></linearGradient></defs><rect width='100%' height='100%' fill='url(#g)'/></svg>";
            return `data:image/svg+xml;charset=UTF-8,${encodeURIComponent(svg)}`;
        })();
        const citySearchForm = citySection.querySelector('[data-city-search-form]');
        const citySearchInput = citySection.querySelector('[data-city-search]');
        const selectedCityEl = citySection.querySelector('[data-selected-city]');
        const accommodationList = citySection.querySelector('[data-accommodation-list]');
        const bookingForm = document.querySelector('[data-booking-form]');
        const bookingHotelInput = bookingForm?.querySelector('[data-booking-hotel]');
        const bookingCityInput = bookingForm?.querySelector('[data-booking-city]');
        let allCities = [];
        let popularCities = [];
        let selectedCity = '';
        const imageCache = new Map();
        const accommodationImages = {
            Hotel: [
                'https://images.unsplash.com/photo-1566073771259-6a8506099945?auto=format&fit=crop&w=800&q=80',
                'https://images.unsplash.com/photo-1501117716987-c8e1ecb2100b?auto=format&fit=crop&w=800&q=80',
            ],
            Appartement: [
                'https://images.unsplash.com/photo-1502005097973-6a7082348e28?auto=format&fit=crop&w=800&q=80',
                'https://images.unsplash.com/photo-1560448204-e02f11c3d0e2?auto=format&fit=crop&w=800&q=80',
            ],
            Villa: [
                'https://images.unsplash.com/photo-1507089947368-19c1da9775ae?auto=format&fit=crop&w=800&q=80',
                'https://images.unsplash.com/photo-1502672023488-70e25813eb80?auto=format&fit=crop&w=800&q=80',
            ],
        };
        const bannedImageTerms = [
            'flag',
            'coat of arms',
            'coat',
            'arms',
            'map',
            'seal',
            'logo',
            'emblem',
            'crest',
            'symbol',
        ];

        const setStatus = (text) => {
            if (status) {
                status.textContent = text;
            }
        };

        const normalizeCityName = (value) => {
            return value.normalize('NFD').replace(/[\u0300-\u036f]/g, '');
        };

        const setImageWithFallback = (img, sources, card) => {
            if (!img) {
                return;
            }
            if (!sources.length) {
                img.src = imageFallback;
                if (card) {
                    card.classList.add('is-fallback');
                }
                return;
            }
            let index = 0;
            const tryNext = () => {
                if (index >= sources.length) {
                    if (card) {
                        card.classList.add('is-fallback');
                    }
                    return;
                }
                img.src = sources[index];
                index += 1;
            };
            img.addEventListener('error', tryNext);
            tryNext();
        };

        const isBadImageTitle = (title) => {
            if (!title) {
                return true;
            }
            const cleaned = title.toLowerCase().replace(/file:/g, '').replace(/[_-]+/g, ' ');
            if (cleaned.endsWith('.svg')) {
                return true;
            }
            return bannedImageTerms.some((term) => cleaned.includes(term));
        };

        const uniqueQueries = (queries) => {
            const seen = new Set();
            return queries.filter((query) => {
                const key = query.toLowerCase();
                if (seen.has(key)) {
                    return false;
                }
                seen.add(key);
                return true;
            });
        };

        const buildQueryVariants = (value) => {
            if (!value) {
                return [];
            }
            const trimmed = value.trim();
            if (!trimmed) {
                return [];
            }
            const normalized = normalizeCityName(trimmed);
            if (normalized && normalized !== trimmed) {
                return [trimmed, normalized];
            }
            return [trimmed];
        };

        const fetchWikimediaImage = async (query) => {
            if (!query) {
                return null;
            }
            const params = new URLSearchParams({
                action: 'query',
                format: 'json',
                origin: '*',
                generator: 'search',
                gsrsearch: query,
                gsrnamespace: '6',
                gsrlimit: '8',
                prop: 'imageinfo',
                iiprop: 'url|mime',
                iiurlwidth: '900',
            });
            const url = `https://commons.wikimedia.org/w/api.php?${params.toString()}`;
            try {
                const response = await fetch(url, {
                    headers: {
                        Accept: 'application/json',
                    },
                });
                if (!response.ok) {
                    return null;
                }
                const data = await response.json();
                const pages = data?.query?.pages ? Object.values(data.query.pages) : [];
                const page = pages.find((item) => {
                    if (!item || isBadImageTitle(item.title)) {
                        return false;
                    }
                    const info = item.imageinfo && item.imageinfo[0];
                    if (!info || !info.mime) {
                        return false;
                    }
                    if (!info.mime.startsWith('image/') || info.mime === 'image/svg+xml') {
                        return false;
                    }
                    return true;
                });
                const info = page && page.imageinfo && page.imageinfo[0];
                if (!info) {
                    return null;
                }
                return info.thumburl || info.url || null;
            } catch (error) {
                return null;
            }
        };

        const getCachedImage = (query) => {
            const key = query ? query.trim().toLowerCase() : '';
            if (!key) {
                return Promise.resolve(null);
            }
            if (imageCache.has(key)) {
                return imageCache.get(key);
            }
            const promise = fetchWikimediaImage(key);
            imageCache.set(key, promise);
            return promise;
        };

        const findBestImage = async (queries) => {
            for (const query of uniqueQueries(queries)) {
                const image = await getCachedImage(query);
                if (image) {
                    return image;
                }
            }
            return null;
        };

        const fetchCityImage = async (city, country) => {
            const cityVariants = buildQueryVariants(city);
            const countryVariants = buildQueryVariants(country);
            const queries = [];
            cityVariants.forEach((cityName) => {
                if (countryVariants.length) {
                    countryVariants.forEach((countryName) => {
                        queries.push(`${cityName} ${countryName} city`);
                        queries.push(`${cityName} ${countryName} skyline`);
                        queries.push(`${cityName} ${countryName}`);
                    });
                }
                queries.push(`${cityName} city`);
                queries.push(`${cityName} skyline`);
                queries.push(`${cityName} aerial view`);
                queries.push(cityName);
            });
            if (countryVariants.length) {
                countryVariants.forEach((countryName) => {
                    queries.push(`${countryName} city`);
                });
            }
            return findBestImage(queries);
        };

        const setSelectedCity = (city) => {
            selectedCity = city;
            if (selectedCityEl) {
                selectedCityEl.textContent = `Ville selectionnee: ${city}`;
            }
            if (citySearchInput) {
                citySearchInput.value = city;
            }
            renderAccommodations(city, input?.value || '');
            if (list) {
                list.querySelectorAll('.city-chip').forEach((chip) => {
                    chip.classList.toggle('is-active', chip.dataset.city === city);
                });
            }
        };

        const renderCityList = (cities, filter = '') => {
            if (!list) {
                return;
            }
            list.innerHTML = '';
            const query = normalizeCityName(filter).toLowerCase();
            const filtered = query
                ? cities.filter((city) =>
                    normalizeCityName(city).toLowerCase().includes(query))
                : cities;
            filtered.forEach((city) => {
                const chip = document.createElement('button');
                chip.type = 'button';
                chip.className = 'city-chip';
                if (city === selectedCity) {
                    chip.classList.add('is-active');
                }
                chip.textContent = city;
                chip.dataset.city = city;
                list.appendChild(chip);
            });
        };

        const renderCityCards = async (cities, country) => {
            if (!track) {
                return;
            }
            track.innerHTML = '';
            const topCities = cities.slice(0, 10);
            const cards = topCities.map((city) => {
                const card = document.createElement('article');
                card.className = 'gallery-card is-fallback is-clickable';
                card.dataset.city = city;
                card.innerHTML = `
                    <img src="${placeholder}" alt="${escapeHTML(city)}" loading="lazy">
                    <div class="gallery-caption">
                        <p class="gallery-label">${escapeHTML(city)}</p>
                        <p class="gallery-subtitle">Ville populaire</p>
                    </div>
                `;
                track.appendChild(card);
                return {
                    city,
                    card,
                    imgEl: card.querySelector('img'),
                };
            });

            await Promise.all(
                cards.map(async ({ city, card, imgEl }) => {
                    const imageUrl = await fetchCityImage(city, country);
                    if (imageUrl) {
                        imgEl.src = imageUrl;
                        card.classList.remove('is-fallback');
                    }
                })
            );
        };

        const buildAccommodations = (city, country) => {
            const templates = [
                { type: 'Hotel', variants: ['Grand', 'Palais'] },
                { type: 'Appartement', variants: ['Loft', 'Residence'] },
                { type: 'Villa', variants: ['Oasis', 'Garden'] },
            ];
            const results = [];
            let price = 90;
            templates.forEach((template) => {
                template.variants.forEach((variant, index) => {
                    price += 25;
                    const name = `${variant} ${template.type} ${city}`;
                    const images = accommodationImages[template.type] || [];
                    const image = images.length ? images[index % images.length] : imageFallback;
                    results.push({
                        name,
                        type: template.type,
                        price: `${price} EUR / nuit`,
                        rating: (4 + (price % 10) / 10).toFixed(1),
                        image,
                        country,
                        city,
                    });
                });
            });
            return results;
        };

        const fetchAccommodationImage = async (item) => {
            const typeAliases = {
                Hotel: 'hotel',
                Appartement: 'apartment',
                Villa: 'villa',
            };
            const typeQuery = typeAliases[item.type] || item.type.toLowerCase();
            const cityVariants = buildQueryVariants(item.city);
            const countryVariants = buildQueryVariants(item.country);
            const queries = [];

            cityVariants.forEach((cityName) => {
                if (countryVariants.length) {
                    countryVariants.forEach((countryName) => {
                        queries.push(`${typeQuery} ${cityName} ${countryName}`);
                    });
                }
                queries.push(`${typeQuery} ${cityName}`);
            });
            countryVariants.forEach((countryName) => {
                queries.push(`${typeQuery} ${countryName}`);
            });
            queries.push(`${typeQuery} building`);
            queries.push(`${typeQuery} exterior`);
            queries.push(`${typeQuery} interior`);

            return findBestImage(queries);
        };

        const renderAccommodations = (city, country) => {
            if (!accommodationList || !city) {
                return;
            }
            const accommodations = buildAccommodations(city, country);
            accommodationList.innerHTML = '';

            accommodations.forEach((item) => {
                const card = document.createElement('article');
                card.className = 'accommodation-card';
                card.innerHTML = `
                    <img src="${placeholder}" alt="${escapeHTML(item.name)}" loading="lazy">
                    <div class="accommodation-body">
                        <span class="accommodation-type">${escapeHTML(item.type)}</span>
                        <h4 class="accommodation-title">${escapeHTML(item.name)}</h4>
                        <div class="accommodation-meta">
                            <span>${escapeHTML(item.city)}</span>
                            <span>${escapeHTML(item.rating)} / 5</span>
                        </div>
                        <div class="accommodation-actions">
                            <span class="accommodation-price">${escapeHTML(item.price)}</span>
                            <button class="btn btn--ghost" type="button" data-book-hotel="${escapeHTML(item.name)}" data-book-city="${escapeHTML(item.city)}">Reserver</button>
                        </div>
                    </div>
                `;
                const imgEl = card.querySelector('img');
                fetchAccommodationImage(item).then((imageUrl) => {
                    const sources = [imageUrl || item.image, imageFallback].filter(Boolean);
                    setImageWithFallback(imgEl, sources, card);
                });
                accommodationList.appendChild(card);
            });
        };

        const scrollToBooking = () => {
            if (bookingForm) {
                bookingForm.scrollIntoView({
                    behavior: prefersReducedMotion ? 'auto' : 'smooth',
                    block: 'start',
                });
            }
        };

        const loadCities = async (country) => {
            if (!apiUrl) {
                return;
            }
            const value = country.trim();
            if (!value) {
                setStatus('Veuillez saisir un pays.');
                return;
            }

            setStatus('Chargement des villes...');
            if (track) {
                track.innerHTML = '';
            }
            if (list) {
                list.innerHTML = '';
            }

            try {
                const response = await fetch(`${apiUrl}?country=${encodeURIComponent(value)}`, {
                    headers: {
                        Accept: 'application/json',
                    },
                });
                if (!response.ok) {
                    setStatus('Impossible de charger les villes.');
                    return;
                }

                const data = await response.json();
                if (!data || !data.ok || !Array.isArray(data.cities)) {
                    setStatus('Aucune ville trouvee pour ce pays.');
                    return;
                }

                const cities = data.cities.filter((city) => city && city.trim());
                if (!cities.length) {
                    setStatus('Aucune ville trouvee pour ce pays.');
                    return;
                }

                if (data.country && input) {
                    input.value = data.country;
                }
                const popularList = Array.isArray(data.popular) && data.popular.length
                    ? data.popular
                    : cities;
                allCities = cities;
                popularCities = popularList;
                setStatus(`${data.country}: ${cities.length} villes chargees.`);
                renderCityList(cities, citySearchInput?.value || '');
                renderCityCards(popularList, data.country);
                if (!selectedCity) {
                    const defaultCity = popularList[0] || cities[0];
                    if (defaultCity) {
                        setSelectedCity(defaultCity);
                    }
                }
            } catch (error) {
                setStatus('Impossible de charger les villes.');
            }
        };

        if (form && input) {
            form.addEventListener('submit', (event) => {
                event.preventDefault();
                selectedCity = '';
                loadCities(input.value);
            });
        }

        if (citySearchForm && citySearchInput) {
            citySearchForm.addEventListener('submit', (event) => {
                event.preventDefault();
                const value = citySearchInput.value.trim();
                if (!value) {
                    return;
                }
                const normalized = normalizeCityName(value).toLowerCase();
                const exact = allCities.find((city) =>
                    normalizeCityName(city).toLowerCase() === normalized
                );
                const partial = allCities.find((city) =>
                    normalizeCityName(city).toLowerCase().includes(normalized)
                );
                setSelectedCity(exact || partial || value);
            });
        }

        if (citySearchInput) {
            citySearchInput.addEventListener('input', () => {
                renderCityList(allCities, citySearchInput.value);
            });
        }

        if (list) {
            list.addEventListener('click', (event) => {
                const target = event.target.closest('.city-chip');
                if (!target) {
                    return;
                }
                const city = target.dataset.city;
                if (city) {
                    setSelectedCity(city);
                }
            });
        }

        if (track) {
            track.addEventListener('click', (event) => {
                const card = event.target.closest('.gallery-card');
                const city = card?.dataset.city;
                if (city) {
                    setSelectedCity(city);
                }
            });
        }

        if (accommodationList) {
            accommodationList.addEventListener('click', (event) => {
                const button = event.target.closest('[data-book-hotel]');
                if (!button) {
                    return;
                }
                const hotelName = button.getAttribute('data-book-hotel');
                const cityName = button.getAttribute('data-book-city');
                if (bookingHotelInput && hotelName) {
                    bookingHotelInput.value = hotelName;
                }
                if (bookingCityInput && cityName) {
                    bookingCityInput.value = cityName;
                }
                scrollToBooking();
            });
        }

        if (input && defaultCountry && input.value.trim() === '') {
            input.value = defaultCountry;
        }

        if (input) {
            loadCities(input.value || defaultCountry);
        }
    }
});
