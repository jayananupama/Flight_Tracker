<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#f8f9f6">
    <title>Wayfare — Go where life takes you</title>
    <meta name="description" content="Track flights around the world and plan every part of your next trip with Wayfare.">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <header class="site-header">
        <a class="brand" href="#home" aria-label="Wayfare home">
            <span class="brand-mark" aria-hidden="true">
                <svg viewBox="0 0 32 32" fill="none"><path d="M4 18.2 28 6l-8.1 21-4.3-8.1L4 18.2Z" fill="currentColor"/><path d="m15.6 18.9 5.2-5.4" stroke="#f8f9f6" stroke-width="1.7" stroke-linecap="round"/></svg>
            </span>
            <span>wayfare<span class="brand-period">.</span></span>
        </a>
        <nav class="main-nav" id="main-nav" aria-label="Main navigation">
            <a class="nav-link active" href="#home">Discover</a>
            <a class="nav-link" href="#track">Flight tracker</a>
            <a class="nav-link" href="#experiences">Experiences</a>
            <a class="nav-link" href="#hotel-packages">Hotels &amp; food</a>
            <a class="nav-link" href="#sri-lanka-tours">Sri Lanka</a>
            <a class="nav-link" href="#contact">Contact</a>
        </nav>
        <div class="header-actions">
            <button class="theme-toggle" type="button" data-theme-toggle aria-label="Switch to dark mode" title="Switch to dark mode">
                <svg class="theme-icon theme-icon-moon" viewBox="0 0 24 24" aria-hidden="true"><path d="M20.1 15.2A8.4 8.4 0 0 1 8.8 3.9 8.5 8.5 0 1 0 20.1 15.2Z"/></svg>
                <svg class="theme-icon theme-icon-sun" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="4"/><path d="M12 2v2m0 16v2M4.93 4.93l1.42 1.42m11.3 11.3 1.42 1.42M2 12h2m16 0h2M4.93 19.07l1.42-1.42m11.3-11.3 1.42-1.42"/></svg>
            </button>
            @auth
                <span class="account-greeting">Hi, {{ auth()->user()->name }}</span>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button class="text-button" type="submit">Log out</button>
                </form>
            @else
                <a class="text-button" href="{{ route('login') }}">Log in</a>
                <a class="button button-dark button-small" href="{{ route('register') }}">Sign up</a>
            @endauth
        </div>
        <button class="menu-toggle" type="button" aria-label="Open navigation" aria-expanded="false" aria-controls="main-nav">
            <span></span><span></span>
        </button>
    </header>

    <main id="home">
        <section class="hero page-width">
            <div class="hero-copy">
                <div class="eyebrow"><span class="eyebrow-dot"></span> THE WORLD, WITHIN REACH</div>
                <h1>Go where<br>life <em>takes you.</em></h1>
                <p class="hero-description">From the first flight to the last little detail, make your next journey one to remember.</p>
                <a class="hero-link" href="#plan-trip">Find your next escape <span aria-hidden="true">↗</span></a>
                <div class="traveler-proof">
                    <div class="avatar-stack" aria-hidden="true">
                        <img src="https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=80&h=80&q=80" alt="">
                        <img src="https://images.unsplash.com/photo-1500648767791-00dcc994a43e?auto=format&fit=crop&w=80&h=80&q=80" alt="">
                        <img src="https://images.unsplash.com/photo-1531123897727-8f129e1688ce?auto=format&fit=crop&w=80&h=80&q=80" alt="">
                    </div>
                    <span>Loved by <strong>24k+</strong> curious travelers</span>
                </div>
            </div>
            <div class="hero-visual">
                <div class="hero-image" role="img" aria-label="Aerial view of a tropical coastline"></div>
                <video class="hero-video" autoplay muted loop playsinline preload="none" poster="https://images.pexels.com/videos/3116760/free-video-3116760.jpg" aria-hidden="true" tabindex="-1">
                    <source src="https://videos.pexels.com/video-files/3116760/3116760-hd_1280_720_25fps.mp4" type="video/mp4">
                </video>
                <div class="image-shade"></div>
                <div class="image-caption">
                    <div><span class="caption-label">SOMEWHERE BEAUTIFUL</span><strong>Amalfi Coast, Italy</strong></div>
                    <span class="caption-arrow" aria-hidden="true">↗</span>
                </div>
                <div class="floating-note">
                    <span class="note-icon" aria-hidden="true">✳</span>
                    <span><strong>1,284</strong><small>flights in the air</small></span>
                    <span class="live-pulse"></span>
                </div>
                <div class="image-index"><span>01</span> <i></i> 04</div>
            </div>
            <div class="hero-side-label">A LITTLE FURTHER, A LITTLE FREER</div>
        </section>

        <section class="booking-section page-width" id="plan-trip" aria-label="Plan your trip">
            <div class="booking-card">
                <div class="booking-topline">
                    <div class="booking-tabs" role="tablist" aria-label="Choose what to book">
                        <button class="booking-tab active" type="button" role="tab" aria-selected="true" data-booking="flights"><span aria-hidden="true">✈</span> Flights</button>
                        <button class="booking-tab" type="button" role="tab" aria-selected="false" data-booking="stays"><span aria-hidden="true">⌂</span> Stays</button>
                        <button class="booking-tab" type="button" role="tab" aria-selected="false" data-booking="cars"><span aria-hidden="true">↗</span> Cars</button>
                        <button class="booking-tab" type="button" role="tab" aria-selected="false" data-booking="guides"><span aria-hidden="true">◎</span> Guides</button>
                        <button class="booking-tab" type="button" role="tab" aria-selected="false" data-booking="tours"><span aria-hidden="true">✳</span> Tours</button>
                    </div>
                    <label class="trip-type"><input type="checkbox" id="round-trip" checked><span class="custom-check" aria-hidden="true"></span><span id="trip-type-label">Round trip</span></label>
                </div>
                <form class="booking-form" id="booking-form">
                    <input id="selected-package" name="package" type="hidden" value="">
                    <label class="field-block field-location" for="origin">
                        <span class="field-label" id="origin-label">FROM</span>
                        <input id="origin" name="origin" type="text" placeholder="City or airport" autocomplete="off" required>
                        <span class="field-hint" id="origin-hint">Where are you leaving from?</span>
                    </label>
                    <button class="swap-button" type="button" aria-label="Swap origin and destination">⇄</button>
                    <label class="field-block field-location" for="destination">
                        <span class="field-label" id="destination-label">TO</span>
                        <input id="destination" name="destination" type="text" placeholder="City or airport" autocomplete="off" required>
                        <span class="field-hint" id="destination-hint">Where would you like to go?</span>
                    </label>
                    <label class="field-block field-date" for="depart-date">
                        <span class="field-label" id="depart-label">DEPART</span>
                        <input id="depart-date" name="depart" type="date" required>
                        <span class="field-hint" id="return-hint">Add your travel dates</span>
                    </label>
                    <label class="field-block field-guests" for="travelers">
                        <span class="field-label" id="guests-label">TRAVELERS</span>
                        <select id="travelers" name="travelers" aria-label="Travelers">
                            <option value="1">1 traveler</option><option value="2">2 travelers</option><option value="3">3 travelers</option><option value="4">4 travelers</option><option value="5">5+ travelers</option>
                        </select>
                        <span class="field-hint" id="guest-hint">Economy · 1 room</span>
                    </label>
                    <div class="booking-extras" id="booking-extras"></div>
                    <button class="button button-accent search-button" type="submit"><span id="search-label">Search flights</span><span aria-hidden="true">↗</span></button>
                </form>
                <div class="booking-footnote"><span class="shield-icon" aria-hidden="true">✓</span> <span>Thoughtful trips, all in one place</span><span class="footnote-separator">·</span><span>Free to explore, always</span></div>
                <section class="booking-results" id="booking-results" aria-live="polite" aria-atomic="false" hidden></section>
            </div>
        </section>

        <section class="tracker-section page-width" id="track">
            <div class="section-heading">
                <div><span class="section-kicker">THE SKY IS ALWAYS MOVING</span><h2>See the world <em>in motion.</em></h2></div>
                <a class="subtle-link" href="#flight-lookup">Track a flight <span aria-hidden="true">↗</span></a>
            </div>
            <div class="tracker-card">
                <div class="map-panel">
                    <div class="map-grid" aria-hidden="true"></div>
                    <svg class="world-map" viewBox="0 0 900 390" role="img" aria-label="Illustrated world map with sample flight routes">
                        <defs><pattern id="dots" x="0" y="0" width="8" height="8" patternUnits="userSpaceOnUse"><circle cx="1.5" cy="1.5" r="1.15" fill="#93a49c" opacity=".38"/></pattern></defs>
                        <path d="m89 90 20-19 37-11 22 7 7 18 26 6 9 15-14 13 7 19-13 17-22 3-9 17-18 4-6 18-15 5-4 25-13 15-8 31-16 8-4-14-9-7 3-19-13-11 6-20-12-17 11-19-6-18 13-17-3-18 14-13-2-14 17-8 1-8Zm67 174 20 4 18 14-4 19-12 9-2 27-12 16-10-8 1-22-11-12 4-19-12-12 10-16Zm121-215 25-13 23 6 18-8 32 9 8 15 19 4 10 16-11 17 3 18-15 14-16-5-8 17 10 17-8 19-19 9-12 26-18 8-17-16-9-25-17-7-11-21-19-10 5-17-16-10 4-18-14-17 9-16-4-14 15-10Zm89 184 17-13 22 7 12 18-8 25-16 14-16-12-12-22 1-17Zm66-177 29-14 25 4 11 14-13 11-29 0-23-8Zm52 73 19-17 30-2 28 14 24 4 12 16-7 20-20 10-6 20-19 12-8 20-18 3-13 18-20-3-11-21-21-12 4-19-13-9 5-20 24-15 1-19Zm40 101 19-8 21 11 11 22-13 23-14 23-19-10-14-24-5-22 14-15Zm123-87 24-14 42 5 25 22-8 17-21 9-18-9-13 13-20-5-14-17 3-21Z" fill="url(#dots)" stroke="#82978c" stroke-width="1.2" opacity=".93"/>
                        <path class="route route-one" d="M207 145 Q365 27 493 154"/>
                        <path class="route route-two" d="M493 154 Q587 104 701 169"/>
                        <path class="route route-three" d="M362 239 Q465 100 623 157"/>
                        <g class="map-point"><circle cx="207" cy="145" r="5"/><circle cx="207" cy="145" r="11"/></g>
                        <g class="map-point map-point-two"><circle cx="493" cy="154" r="5"/><circle cx="493" cy="154" r="11"/></g>
                        <g class="map-point map-point-three"><circle cx="701" cy="169" r="5"/><circle cx="701" cy="169" r="11"/></g>
                        <text x="183" y="131">JFK</text><text x="469" y="140">LHR</text><text x="680" y="155">DXB</text><text x="344" y="259">GRU</text>
                        <g class="map-plane" transform="translate(330 61) rotate(16)"><path d="M0 0 20 8 2 10 0 17-3 11-9 10-3 7Z" fill="#f5a65b"/></g>
                        <g class="map-plane plane-two" transform="translate(593 127) rotate(30)"><path d="M0 0 20 8 2 10 0 17-3 11-9 10-3 7Z" fill="#f5a65b"/></g>
                    </svg>
                    <div class="map-label">A WORLD OF POSSIBILITIES <span>✦</span></div>
                    <div class="map-legend"><i></i> Sample routes <span>·</span> Illustrative map</div>
                </div>
                <aside class="flight-panel">
                    <div class="flight-panel-top"><div><span class="section-kicker">LIVE AIRCRAFT DATA</span><h3>On the move</h3></div><span class="live-data-tag"><i></i> ADS-B</span></div>
                    <div class="activity-stat"><strong id="live-result-count">—</strong><span id="live-result-label">aircraft in your search</span><span class="activity-spark" aria-hidden="true">⌁</span></div>
                    <div class="flight-list live-flight-list" id="live-aircraft-results" aria-live="polite" aria-busy="false">
                        <p class="live-empty">Search a flight or airport to see current aircraft positions.</p>
                    </div>
                    <form class="flight-lookup" id="flight-lookup" data-url="{{ route('flight-tracking.lookup') }}">
                        <div class="lookup-modes" role="group" aria-label="Choose lookup type">
                            <button class="lookup-mode active" type="button" data-lookup="flight" aria-pressed="true">Flight</button>
                            <button class="lookup-mode" type="button" data-lookup="airport" aria-pressed="false">Airport</button>
                        </div>
                        <label id="lookup-label" for="flight-number">Flight number, callsign or aircraft hex</label>
                        <div><input id="flight-number" type="search" placeholder="e.g. BA178, BAW178, 4CA87C" aria-label="Flight number, callsign or aircraft hex" autocomplete="off" required maxlength="12"><button type="submit" aria-label="Look up live flight or airport">→</button></div>
                    </form>
                    <p class="demo-disclaimer"><span id="flight-data-message">Search current aircraft broadcast near your flight or airport.</span> Data: <a href="https://adsb.lol/" target="_blank" rel="noopener noreferrer">ADSB.lol</a> · Coverage varies.</p>
                </aside>
            </div>
        </section>

        <section class="experiences-section page-width" id="experiences">
            <div class="section-heading">
                <div><span class="section-kicker">MORE THAN THE JOURNEY</span><h2>Every detail, <em>beautifully sorted.</em></h2></div>
                <a class="subtle-link" href="#plan-trip">Plan your trip <span aria-hidden="true">↗</span></a>
            </div>
            <div class="experience-grid">
                <button class="experience-card experience-stays" type="button" data-experience="stays">
                    <span class="experience-number">01 / REST</span><span class="experience-icon" aria-hidden="true">⌂</span>
                    <span class="experience-content"><strong>Stay somewhere<br>that stays with you.</strong><small>Handpicked hotels & hideaways <span>↗</span></small></span>
                </button>
                <button class="experience-card experience-cars" type="button" data-experience="cars">
                    <span class="experience-number">02 / ROAM</span><span class="experience-icon" aria-hidden="true">↗</span>
                    <span class="experience-content"><strong>Take the scenic<br>route.</strong><small>Find your perfect wheels <span>↗</span></small></span>
                </button>
                <button class="experience-card experience-guides" type="button" data-experience="guides">
                    <span class="experience-number">03 / CONNECT</span><span class="experience-icon" aria-hidden="true">◎</span>
                    <span class="experience-content"><strong>Meet the people<br>who know.</strong><small>Local guides, real stories <span>↗</span></small></span>
                </button>
                <button class="experience-card experience-tours" type="button" data-experience="tours">
                    <span class="experience-number">04 / DISCOVER</span><span class="experience-icon" aria-hidden="true">✳</span>
                    <span class="experience-content"><strong>Leave room<br>for wonder.</strong><small>Small-group tours & day trips <span>↗</span></small></span>
                </button>
            </div>
        </section>

        <section class="hotel-packages-section page-width" id="hotel-packages">
            <div class="section-heading">
                <div><span class="section-kicker">STAY WELL · EAT WELL</span><h2>Good nights, <em>great meals.</em></h2></div>
                <a class="subtle-link" href="#hotel-package-search">Search all stays <span aria-hidden="true">↗</span></a>
            </div>
            <p class="hotel-packages-intro">Find a hotel-and-food package in any destination. Pick your dates and meal plan to see illustrative options for your trip.</p>
            <form class="hotel-package-search" id="hotel-package-search">
                <label class="hotel-search-field hotel-destination-field" for="hotel-destination">
                    <span class="field-label">WHERE TO?</span>
                    <input id="hotel-destination" name="destination" type="text" placeholder="Any city, region or country" required maxlength="100" autocomplete="off">
                </label>
                <label class="hotel-search-field" for="hotel-check-in">
                    <span class="field-label">CHECK IN</span>
                    <input id="hotel-check-in" name="check_in" type="date" required>
                </label>
                <label class="hotel-search-field" for="hotel-check-out">
                    <span class="field-label">CHECK OUT</span>
                    <input id="hotel-check-out" name="check_out" type="date" required>
                </label>
                <label class="hotel-search-field" for="hotel-guests">
                    <span class="field-label">GUESTS</span>
                    <select id="hotel-guests" name="guests" aria-label="Hotel guests">
                        <option value="1">1 guest</option>
                        <option value="2" selected>2 guests</option>
                        <option value="3">3 guests</option>
                        <option value="4">4 guests</option>
                        <option value="5">5+ guests</option>
                    </select>
                </label>
                <fieldset class="meal-plan-options">
                    <legend>CHOOSE YOUR FOOD PACKAGE</legend>
                    <label class="meal-plan-choice"><input type="radio" name="meal_plan" value="breakfast" checked><span class="meal-plan-icon" aria-hidden="true">☕</span><span><strong>Breakfast</strong><small>Bed &amp; breakfast</small></span></label>
                    <label class="meal-plan-choice"><input type="radio" name="meal_plan" value="half-board"><span class="meal-plan-icon" aria-hidden="true">◐</span><span><strong>Half board</strong><small>Breakfast + dinner</small></span></label>
                    <label class="meal-plan-choice"><input type="radio" name="meal_plan" value="full-board"><span class="meal-plan-icon" aria-hidden="true">♨</span><span><strong>Full board</strong><small>Three meals daily</small></span></label>
                    <label class="meal-plan-choice"><input type="radio" name="meal_plan" value="all-inclusive"><span class="meal-plan-icon" aria-hidden="true">✳</span><span><strong>All-inclusive</strong><small>Meals + selected drinks</small></span></label>
                </fieldset>
                <button class="button button-accent hotel-search-submit" type="submit">Find hotel packages <span aria-hidden="true">↗</span></button>
            </form>
            <div class="hotel-package-results" id="hotel-package-results" aria-live="polite" aria-atomic="false" hidden></div>
            <p class="hotel-packages-disclaimer">Packages and prices shown are illustrative estimates only; no hotel inventory, meal availability, or reservations are connected.</p>
        </section>

        <section class="sri-lanka-section page-width" id="sri-lanka-tours">
            <div class="section-heading">
                <div><span class="section-kicker">AYUBOWAN · SRI LANKA</span><h2>One island, <em>a thousand stories.</em></h2></div>
                <a class="subtle-link" href="#plan-trip">Build your own trip <span aria-hidden="true">↗</span></a>
            </div>
            <p class="sri-lanka-intro">From the ancient rock fortress to tea-country train rides and palm-fringed shores, find a route that feels like yours.</p>
            <div class="package-grid">
                <article class="package-card">
                    <div class="package-image package-cultural" role="img" aria-label="Sri Lankan tea country and misty highlands">
                        <span class="package-duration">7 DAYS · 6 NIGHTS</span>
                        <span class="package-image-title">The Cultural Heart</span>
                    </div>
                    <div class="package-content">
                        <div class="package-tags"><span>HERITAGE</span><span>HIGHLANDS</span></div>
                        <h3>Ancient cities &amp; tea country</h3>
                        <p class="package-route">Colombo · Sigiriya · Kandy · Ella</p>
                        <ul class="package-highlights">
                            <li>Climb to Sigiriya’s celebrated rock fortress</li>
                            <li>Explore Kandy and the central highlands</li>
                            <li>Ride the scenic train towards Ella</li>
                        </ul>
                        <div class="package-bottom">
                            <div><small>INDICATIVE ESTIMATE FROM</small><span class="package-offer">10% OFF</span><s class="package-price-original">US$1,190</s><strong>US$1,071 <span>/ person</span></strong></div>
                            <button class="button button-accent package-button" type="button" data-plan-package="cultural">Plan this route <span aria-hidden="true">↗</span></button>
                        </div>
                    </div>
                </article>
                <article class="package-card">
                    <div class="package-image package-classic" role="img" aria-label="Tropical coastline and palm trees in Sri Lanka">
                        <span class="package-duration">10 DAYS · 9 NIGHTS</span>
                        <span class="package-image-title">The Island Loop</span>
                    </div>
                    <div class="package-content">
                        <div class="package-tags"><span>BEST OF SRI LANKA</span><span>COAST</span></div>
                        <h3>From the rock to the reef</h3>
                        <p class="package-route">Colombo · Sigiriya · Kandy · Ella · Galle</p>
                        <ul class="package-highlights">
                            <li>Discover the Cultural Triangle and Kandy</li>
                            <li>See waterfalls and hill-country scenery</li>
                            <li>Unwind by the southern coast in Galle</li>
                        </ul>
                        <div class="package-bottom">
                            <div><small>INDICATIVE ESTIMATE FROM</small><span class="package-offer">10% OFF</span><s class="package-price-original">US$1,690</s><strong>US$1,521 <span>/ person</span></strong></div>
                            <button class="button button-accent package-button" type="button" data-plan-package="classic">Plan this route <span aria-hidden="true">↗</span></button>
                        </div>
                    </div>
                </article>
                <article class="package-card">
                    <div class="package-image package-wildlife" role="img" aria-label="Wildlife safari and green landscape in Sri Lanka">
                        <span class="package-duration">9 DAYS · 8 NIGHTS</span>
                        <span class="package-image-title">The Wild South</span>
                    </div>
                    <div class="package-content">
                        <div class="package-tags"><span>WILDLIFE</span><span>SOUTH COAST</span></div>
                        <h3>Leopards, lagoons &amp; ocean air</h3>
                        <p class="package-route">Kandy · Ella · Yala · Mirissa · Galle</p>
                        <ul class="package-highlights">
                            <li>Explore hill-country trails around Ella</li>
                            <li>Optional guided safari in Yala National Park</li>
                            <li>Finish with time by the Indian Ocean</li>
                        </ul>
                        <div class="package-bottom">
                            <div><small>INDICATIVE ESTIMATE FROM</small><span class="package-offer">10% OFF</span><s class="package-price-original">US$1,590</s><strong>US$1,431 <span>/ person</span></strong></div>
                            <button class="button button-accent package-button" type="button" data-plan-package="wildlife">Plan this route <span aria-hidden="true">↗</span></button>
                        </div>
                    </div>
                </article>
                <article class="package-card">
                    <div class="package-image package-east-coast" role="img" aria-label="Turquoise water along Sri Lanka's eastern coast">
                        <span class="package-duration">8 DAYS · 7 NIGHTS</span>
                        <span class="package-image-title">The East Coast Escape</span>
                    </div>
                    <div class="package-content">
                        <div class="package-tags"><span>BEACHES</span><span>EAST COAST</span></div>
                        <h3>Ancient cities &amp; turquoise bays</h3>
                        <p class="package-route">Colombo · Polonnaruwa · Trincomalee · Passikudah</p>
                        <ul class="package-highlights">
                            <li>Explore the ancient city of Polonnaruwa</li>
                            <li>Discover Trincomalee’s temples and coastline</li>
                            <li>Relax on the calm shores of Passikudah</li>
                        </ul>
                        <div class="package-bottom">
                            <div><small>INDICATIVE ESTIMATE FROM</small><span class="package-offer">10% OFF</span><s class="package-price-original">US$1,490</s><strong>US$1,341 <span>/ person</span></strong></div>
                            <button class="button button-accent package-button" type="button" data-plan-package="east-coast">Plan this route <span aria-hidden="true">↗</span></button>
                        </div>
                    </div>
                </article>
            </div>
            <p class="package-disclaimer">Sample itinerary ideas and indicative USD estimates for planning only (per person, twin-share). The 10% offer is illustrative, not a live or bookable discount; inclusions, availability, park access and seasonal travel conditions must be confirmed with a local operator.</p>
        </section>

        <section class="contact-section page-width" id="contact">
            <div class="section-heading">
                <div><span class="section-kicker">LET'S TALK TRAVEL</span><h2>Questions? <em>We're listening.</em></h2></div>
            </div>
            <p class="contact-intro">Get in touch about a trip, tour, or anything you’d like to know. We’re an online service for travelers worldwide.</p>
            <div class="contact-layout">
                <div class="contact-details">
                    <a class="contact-detail-card" href="mailto:anupamajayan103@gmail.com">
                        <span class="contact-detail-icon" aria-hidden="true">✉</span>
                        <span><small>EMAIL US</small><strong>anupamajayan103@gmail.com</strong><em>Send us a message anytime</em></span>
                        <span class="contact-detail-arrow" aria-hidden="true">↗</span>
                    </a>
                    <a class="contact-detail-card" href="tel:0702495305">
                        <span class="contact-detail-icon" aria-hidden="true">⌕</span>
                        <span><small>CALL US</small><strong>070 249 5305</strong><em>Phone support</em></span>
                        <span class="contact-detail-arrow" aria-hidden="true">↗</span>
                    </a>
                    <div class="location-card">
                        <div class="location-art" aria-hidden="true">
                            <span class="location-orbit orbit-one"></span><span class="location-orbit orbit-two"></span>
                            <span class="location-globe">✳</span><span class="location-pin">●</span>
                            <span class="location-coordinate coordinate-one">TRAVEL WITHOUT BORDERS</span>
                            <span class="location-coordinate coordinate-two">ONLINE · WORLDWIDE</span>
                        </div>
                        <div class="location-copy">
                            <span class="contact-detail-icon" aria-hidden="true">⌖</span>
                            <span><small>OUR SERVICE AREA</small><strong>Worldwide · Online travel planning</strong><em>No walk-in office; reach us by email or phone.</em></span>
                        </div>
                    </div>
                </div>
                <form class="contact-form" id="contact-form" data-email="anupamajayan103@gmail.com">
                    <span class="section-kicker">SEND A NOTE</span>
                    <h3>How can we help?</h3>
                    <p class="contact-form-note">Your email app will open with your message ready to send. We don’t store form messages on this site.</p>
                    <label for="contact-name">YOUR NAME</label>
                    <input id="contact-name" name="name" type="text" maxlength="100" autocomplete="name" placeholder="How should we address you?" required>
                    <label for="contact-email">YOUR EMAIL</label>
                    <input id="contact-email" name="email" type="email" maxlength="255" autocomplete="email" placeholder="you@example.com" required>
                    <label for="contact-message">YOUR MESSAGE</label>
                    <textarea id="contact-message" name="message" rows="4" maxlength="2000" placeholder="Tell us a little about what you need..." required></textarea>
                    <button class="button button-accent contact-submit" type="submit">Open email draft <span aria-hidden="true">↗</span></button>
                </form>
            </div>
        </section>

        <section class="closing-banner page-width">
            <div><span class="section-kicker">YOUR NEXT CHAPTER IS OUT THERE</span><h2>Ready when <em>you are.</em></h2></div>
            <a class="button button-light" href="#plan-trip">Start planning <span aria-hidden="true">↗</span></a>
            <span class="banner-decoration" aria-hidden="true">✳</span>
        </section>
    </main>

    <footer class="site-footer page-width">
        <a class="brand footer-brand" href="#home"><span class="brand-mark" aria-hidden="true"><svg viewBox="0 0 32 32" fill="none"><path d="M4 18.2 28 6l-8.1 21-4.3-8.1L4 18.2Z" fill="currentColor"/><path d="m15.6 18.9 5.2-5.4" stroke="#f8f9f6" stroke-width="1.7" stroke-linecap="round"/></svg></span><span>wayfare<span class="brand-period">.</span></span></a>
        <span>Make the long way feel like the right way.</span>
        <span>© {{ date('Y') }} Wayfare · Made by Jayan Anupama Senadeera</span>
    </footer>
    @if (session('status'))
        <div class="toast-message visible" id="toast-message" role="status" aria-live="polite">{{ session('status') }}</div>
    @else
        <div class="toast-message" id="toast-message" role="status" aria-live="polite"></div>
    @endif
</body>
</html>
