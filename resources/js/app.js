import './bootstrap';

const heroVideo = document.querySelector('.hero-video');
if (heroVideo instanceof HTMLVideoElement && window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
    heroVideo.pause();
    heroVideo.removeAttribute('autoplay');
}

const packageDiscountRate = 0.10;
const themeStorageKey = 'wayfare-theme';
const savedTheme = localStorage.getItem(themeStorageKey);
const initialTheme = savedTheme === 'light' || savedTheme === 'dark'
    ? savedTheme
    : window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';

document.documentElement.dataset.theme = initialTheme;

document.querySelectorAll('[data-theme-toggle]').forEach((button) => {
    const updateThemeButton = (theme) => {
        const nextTheme = theme === 'dark' ? 'light' : 'dark';
        button.setAttribute('aria-label', `Switch to ${nextTheme} mode`);
        button.setAttribute('title', `Switch to ${nextTheme} mode`);
    };

    updateThemeButton(initialTheme);
    button.addEventListener('click', () => {
        const nextTheme = document.documentElement.dataset.theme === 'dark' ? 'light' : 'dark';
        document.documentElement.dataset.theme = nextTheme;
        localStorage.setItem(themeStorageKey, nextTheme);
        document.querySelectorAll('[data-theme-toggle]').forEach((themeButton) => {
            themeButton.setAttribute('aria-label', `Switch to ${nextTheme === 'dark' ? 'light' : 'dark'} mode`);
            themeButton.setAttribute('title', `Switch to ${nextTheme === 'dark' ? 'light' : 'dark'} mode`);
        });
    });
});

const toast = document.querySelector('#toast-message');
let toastTimer;

function showToast(message) {
    if (!toast) return;

    toast.textContent = message;
    toast.classList.add('visible');
    window.clearTimeout(toastTimer);
    toastTimer = window.setTimeout(() => toast.classList.remove('visible'), 3600);
}

if (toast?.classList.contains('visible')) {
    toastTimer = window.setTimeout(() => toast.classList.remove('visible'), 3600);
}

document.querySelectorAll('[data-toast]').forEach((button) => {
    button.addEventListener('click', () => showToast(button.dataset.toast));
});

document.querySelector('#contact-form')?.addEventListener('submit', (event) => {
    event.preventDefault();

    const form = event.currentTarget;
    if (!(form instanceof HTMLFormElement) || !form.reportValidity()) return;

    const formData = new FormData(form);
    const subject = `Wayfare travel enquiry from ${String(formData.get('name')).trim()}`;
    const message = [
        `Name: ${String(formData.get('name')).trim()}`,
        `Reply email: ${String(formData.get('email')).trim()}`,
        '',
        String(formData.get('message')).trim(),
    ].join('\n');
    const mailto = `mailto:${form.dataset.email}?subject=${encodeURIComponent(subject)}&body=${encodeURIComponent(message)}`;

    window.location.href = mailto;
});

const menuToggle = document.querySelector('.menu-toggle');
const mainNav = document.querySelector('#main-nav');

menuToggle?.addEventListener('click', () => {
    const isOpen = menuToggle.getAttribute('aria-expanded') === 'true';
    menuToggle.setAttribute('aria-expanded', String(!isOpen));
    menuToggle.setAttribute('aria-label', isOpen ? 'Open navigation' : 'Close navigation');
    mainNav?.classList.toggle('open', !isOpen);
});

mainNav?.querySelectorAll('a').forEach((link) => {
    link.addEventListener('click', () => {
        mainNav.classList.remove('open');
        menuToggle?.setAttribute('aria-expanded', 'false');
        menuToggle?.setAttribute('aria-label', 'Open navigation');
    });
});

const bookingOptions = {
    flights: {
        search: 'Search flights',
        from: 'FROM',
        to: 'TO',
        origin: 'City or airport',
        destination: 'City or airport',
        originHint: 'Where are you leaving from?',
        destinationHint: 'Where would you like to go?',
        date: 'DEPART',
        dateHint: 'Add your travel dates',
        guests: 'TRAVELERS',
        guestHint: 'Economy · 1 room',
        roundTrip: 'Round trip',
        travelerLabel: 'travelers',
        travelerOptions: ['1 traveler', '2 travelers', '3 travelers', '4 travelers', '5+ travelers'],
        dateToggle: 'Round trip',
        secondaryDate: 'RETURN',
        extraLabel: 'CABIN',
        extraOptions: ['Economy', 'Premium economy', 'Business', 'First class'],
        flexibleDates: false,
        destinationRequired: true,
        swap: true,
    },
    stays: {
        search: 'Search stays',
        from: 'DESTINATION',
        to: 'AREA (OPTIONAL)',
        origin: 'City, region or hotel',
        destination: 'Neighborhood or landmark',
        originHint: 'Where are you staying?',
        destinationHint: 'Narrow down your search',
        date: 'CHECK IN',
        dateHint: 'Choose your stay dates',
        guests: 'GUESTS',
        guestHint: '1 room',
        roundTrip: 'Add check-out date',
        travelerLabel: 'guests',
        travelerOptions: ['1 guest · 1 room', '2 guests · 1 room', '2 guests · 2 rooms', '4 guests · 2 rooms', '6 guests · 3 rooms'],
        dateToggle: 'Add check-out date',
        secondaryDate: 'CHECK OUT',
        extraLabel: 'PROPERTY TYPE',
        extraOptions: ['Any stay', 'Hotel', 'Guesthouse', 'Apartment', 'Resort'],
        flexibleDates: false,
        destinationRequired: false,
        swap: false,
    },
    cars: {
        search: 'Find a car',
        from: 'PICK-UP LOCATION',
        to: 'DROP-OFF LOCATION',
        origin: 'City or airport',
        destination: 'Same as pick-up',
        originHint: 'Where do you need a car?',
        destinationHint: 'Change if dropping off elsewhere',
        date: 'PICK-UP DATE',
        dateHint: 'Choose your pick-up date',
        guests: 'DRIVERS',
        guestHint: 'Driver age 30+',
        roundTrip: 'Add return date',
        travelerLabel: 'drivers',
        travelerOptions: ['1 driver', '2 drivers', '3 drivers', '4 drivers'],
        dateToggle: 'Add return date',
        secondaryDate: 'DROP-OFF',
        extraLabel: 'CAR TYPE',
        extraOptions: ['Any car', 'Compact', 'SUV', 'Electric', 'Convertible'],
        flexibleDates: false,
        destinationRequired: false,
        swap: true,
    },
    guides: {
        search: 'Find a guide',
        from: 'DESTINATION',
        to: 'EXPERIENCE (OPTIONAL)',
        origin: 'Where are you exploring?',
        destination: 'Food, history, nature...',
        originHint: 'Pick a city or region',
        destinationHint: 'What are you curious about?',
        date: 'WHEN',
        dateHint: 'Choose a date',
        guests: 'GROUP SIZE',
        guestHint: 'Private or small group',
        roundTrip: 'Flexible dates',
        travelerLabel: 'group size',
        travelerOptions: ['1 person · private', '2 people', '3 people', '4 people', '5 people', '6+ people'],
        dateToggle: 'Flexible dates',
        secondaryDate: null,
        extraLabel: 'GUIDE STYLE',
        extraOptions: ['Any experience', 'Food & drink', 'History & culture', 'Outdoors & nature', 'Art & local life'],
        flexibleDates: true,
        destinationRequired: false,
        swap: false,
    },
    tours: {
        search: 'Explore tours',
        from: 'DESTINATION',
        to: 'WHAT YOU LOVE (OPTIONAL)',
        origin: 'City or region',
        destination: 'Culture, outdoors, food...',
        originHint: 'Where would you like to explore?',
        destinationHint: 'Find your kind of adventure',
        date: 'DATE',
        dateHint: 'Choose a date',
        guests: 'TRAVELERS',
        guestHint: 'Small group experiences',
        roundTrip: 'Flexible dates',
        travelerLabel: 'travelers',
        travelerOptions: ['1 traveler', '2 travelers', '3 travelers', '4 travelers', '5 travelers', '6+ travelers'],
        dateToggle: 'Flexible dates',
        secondaryDate: null,
        extraLabel: 'TOUR STYLE',
        extraOptions: ['Any experience', 'Food & drink', 'Culture & history', 'Outdoors & nature', 'Day trips'],
        flexibleDates: true,
        destinationRequired: false,
        swap: false,
    },
};

const sriLankaPackages = {
    cultural: {
        name: 'Ancient cities & tea country',
        duration: '7 days · 6 nights',
        price: 1190,
        route: 'Colombo · Sigiriya · Kandy · Ella',
        style: 'Culture & history',
        details: 'A sample heritage-and-highlands itinerary; train seats and site entry are subject to availability.',
    },
    classic: {
        name: 'From the rock to the reef',
        duration: '10 days · 9 nights',
        price: 1690,
        route: 'Colombo · Sigiriya · Kandy · Ella · Galle',
        style: 'Day trips',
        details: 'A sample island loop with cultural landmarks, highland scenery, and time on the southern coast.',
    },
    wildlife: {
        name: 'Leopards, lagoons & ocean air',
        duration: '9 days · 8 nights',
        price: 1590,
        route: 'Kandy · Ella · Yala · Mirissa · Galle',
        style: 'Outdoors & nature',
        details: 'A sample hill-country and south-coast route; safari is optional and wildlife sightings are never guaranteed.',
    },
    'east-coast': {
        name: 'Ancient cities & turquoise bays',
        duration: '8 days · 7 nights',
        price: 1490,
        route: 'Colombo · Polonnaruwa · Trincomalee · Passikudah',
        style: 'Outdoors & nature',
        details: 'A sample cultural and east-coast itinerary; beach conditions and activities depend on the season.',
    },
};

const bookingForm = document.querySelector('#booking-form');
let selectedBooking = 'flights';

function updateDateOptions() {
    const option = bookingOptions[selectedBooking];
    const addSecondaryDate = document.querySelector('#round-trip').checked;
    const secondaryField = document.querySelector('#secondary-date-field');
    const secondaryDate = document.querySelector('#return-date');
    const departDateInput = document.querySelector('#depart-date');
    const isFlexible = option.flexibleDates && addSecondaryDate;

    secondaryField.hidden = !option.secondaryDate || !addSecondaryDate;
    if (secondaryDate) {
        secondaryDate.required = Boolean(option.secondaryDate && addSecondaryDate);
        secondaryDate.min = departDateInput.value || departDateInput.min;
    }
    departDateInput.required = !isFlexible;
}

function selectBooking(type) {
    const option = bookingOptions[type];
    if (!option) return;

    if (selectedBooking !== type) {
        document.querySelector('#destination').value = '';
    }
    document.querySelector('#selected-package').value = '';
    selectedBooking = type;
    document.querySelectorAll('.booking-tab').forEach((tab) => {
        const isActive = tab.dataset.booking === type;
        tab.classList.toggle('active', isActive);
        tab.setAttribute('aria-selected', String(isActive));
    });

    document.querySelector('#search-label').textContent = option.search;
    document.querySelector('#origin-label').textContent = option.from;
    document.querySelector('#destination-label').textContent = option.to;
    document.querySelector('#origin').placeholder = option.origin;
    document.querySelector('#destination').placeholder = option.destination;
    document.querySelector('#origin-hint').textContent = option.originHint;
    document.querySelector('#destination-hint').textContent = option.destinationHint;
    document.querySelector('#depart-label').textContent = option.date;
    document.querySelector('#return-hint').textContent = option.dateHint;
    document.querySelector('#guests-label').textContent = option.guests;
    document.querySelector('#guest-hint').textContent = option.guestHint;
    document.querySelector('#trip-type-label').textContent = option.roundTrip;

    const destination = document.querySelector('#destination');
    destination.required = option.destinationRequired;
    document.querySelector('.swap-button').hidden = !option.swap;
    document.querySelector('#round-trip').checked = type === 'flights' || type === 'stays' || type === 'cars' || option.flexibleDates;
    document.querySelector('.trip-type').hidden = false;
    document.querySelector('#travelers').setAttribute('aria-label', option.travelerLabel);
    document.querySelector('#travelers').innerHTML = option.travelerOptions
        .map((label, index) => `<option value="${index + 1}">${label}</option>`)
        .join('');
    document.querySelector('#booking-extras').innerHTML = `
        ${option.secondaryDate ? `<label class="field-block field-date" id="secondary-date-field" for="return-date" hidden>
            <span class="field-label">${option.secondaryDate}</span>
            <input id="return-date" name="return" type="date" aria-label="${option.secondaryDate.toLowerCase()} date">
            <span class="field-hint">Your last day</span>
        </label>` : '<span id="secondary-date-field" hidden></span>'}
        <label class="field-block booking-extra-field" for="booking-preference">
            <span class="field-label">${option.extraLabel}</span>
            <select id="booking-preference" name="preference" aria-label="${option.extraLabel.toLowerCase()}">
                ${option.extraOptions.map((value, index) => `<option value="${index}">${value}</option>`).join('')}
            </select>
            <span class="field-hint">${type === 'flights' ? 'Choose your cabin' : 'Choose what suits you'}</span>
        </label>`;
    document.querySelectorAll('.booking-results').forEach((results) => {
        results.hidden = true;
        results.replaceChildren();
    });
    document.querySelector('#depart-date').setAttribute(
        'aria-label',
        type === 'stays' ? 'Check-in date' : type === 'cars' ? 'Pick-up date' : 'Travel date',
    );
    updateDateOptions();
}

document.querySelectorAll('.booking-tab').forEach((tab) => {
    tab.addEventListener('click', () => selectBooking(tab.dataset.booking));
});

document.querySelectorAll('[data-experience]').forEach((card) => {
    card.addEventListener('click', () => {
        selectBooking(card.dataset.experience);
        document.querySelector('#plan-trip')?.scrollIntoView({ behavior: 'smooth' });
    });
});

document.querySelectorAll('[data-plan-package]').forEach((button) => {
    button.addEventListener('click', () => {
        const packageId = button.dataset.planPackage;
        const selectedPackage = sriLankaPackages[packageId];
        if (!selectedPackage) return;

        selectBooking('tours');
        document.querySelector('#origin').value = 'Sri Lanka';
        document.querySelector('#destination').value = selectedPackage.style;
        document.querySelector('#booking-preference').value = String(
            bookingOptions.tours.extraOptions.indexOf(selectedPackage.style),
        );
        document.querySelector('#selected-package').value = packageId;
        document.querySelector('#booking-results').hidden = true;
        document.querySelector('#plan-trip')?.scrollIntoView({ behavior: 'smooth', block: 'center' });
        document.querySelector('#origin').focus({ preventScroll: true });
    });
});

const hotelPackageForm = document.querySelector('#hotel-package-search');
const hotelPackageResults = document.querySelector('#hotel-package-results');
const hotelMealPlans = {
    breakfast: {
        name: 'Breakfast included',
        description: 'Daily breakfast with local and familiar favorites.',
        adjustment: 0,
        icon: '☕',
    },
    'half-board': {
        name: 'Breakfast + dinner',
        description: 'Daily breakfast plus dinner each evening.',
        adjustment: 38,
        icon: '◐',
    },
    'full-board': {
        name: 'Three meals daily',
        description: 'Daily breakfast, lunch, and dinner.',
        adjustment: 68,
        icon: '♨',
    },
    'all-inclusive': {
        name: 'All-inclusive',
        description: 'Daily meals plus selected non-alcoholic drinks.',
        adjustment: 105,
        icon: '✳',
    },
};

const hotelExamples = [
    { name: 'The Garden House', type: 'Boutique hotel', base: 112, food: 'Sample menu · local & seasonal' },
    { name: 'Harbour & Hill Retreat', type: 'Scenic resort', base: 164, food: 'Sample menu · regional dishes' },
    { name: 'The Little City Stay', type: 'Design hotel', base: 138, food: 'Sample menu · local favorites' },
];

function setDateDaysFromToday(input, days) {
    const date = new Date();
    date.setDate(date.getDate() + days);
    const localDate = new Date(date.getTime() - date.getTimezoneOffset() * 60_000)
        .toISOString()
        .slice(0, 10);
    input.min = localDate;
    input.value = localDate;
}

const hotelCheckIn = document.querySelector('#hotel-check-in');
const hotelCheckOut = document.querySelector('#hotel-check-out');
if (hotelCheckIn && hotelCheckOut) {
    setDateDaysFromToday(hotelCheckIn, 14);
    setDateDaysFromToday(hotelCheckOut, 17);
    hotelCheckOut.min = hotelCheckIn.value;
    hotelCheckIn.addEventListener('change', () => {
        hotelCheckOut.min = hotelCheckIn.value;
        if (hotelCheckOut.value <= hotelCheckIn.value) {
            const checkOut = new Date(`${hotelCheckIn.value}T12:00:00`);
            checkOut.setDate(checkOut.getDate() + 1);
            hotelCheckOut.value = new Date(checkOut.getTime() - checkOut.getTimezoneOffset() * 60_000)
                .toISOString()
                .slice(0, 10);
        }
    });
}

function renderHotelPackageResults(search) {
    const plan = hotelMealPlans[search.mealPlan];
    const nights = Math.max(
        1,
        Math.round((new Date(`${search.checkOut}T12:00:00`) - new Date(`${search.checkIn}T12:00:00`)) / 86_400_000),
    );
    const guests = Number(search.guests);
    const cards = hotelExamples.map((hotel, index) => {
        const nightlyEstimate = hotel.base + plan.adjustment * guests;
        const stayEstimate = nightlyEstimate * nights;
        const discountedStayEstimate = Math.round(stayEstimate * (1 - packageDiscountRate));
        const discountedNightlyEstimate = Math.round(nightlyEstimate * (1 - packageDiscountRate));

        return `<article class="hotel-result-card">
            <div class="hotel-result-visual" aria-hidden="true">${index === 0 ? '⌂' : index === 1 ? '✳' : '▱'}</div>
            <div class="hotel-result-info">
                <span class="hotel-result-label">${hotel.type.toUpperCase()} · SAMPLE STAY</span>
                <h4>${hotel.name}</h4>
                <p>${nights} night${nights === 1 ? '' : 's'} · ${guests} guest${guests === 1 ? '' : 's'} · ${hotel.food}</p>
                <div class="hotel-food-inclusion"><span aria-hidden="true">${plan.icon}</span>${plan.description}</div>
                <div class="hotel-price-row">
                    <div><small class="hotel-price-original"><s>US$${stayEstimate.toLocaleString()}</s></small><strong>US$${discountedStayEstimate.toLocaleString()}</strong><small>10% off · illustrative total · US$${discountedNightlyEstimate}/night</small></div>
                    <button class="hotel-select-button" type="button" data-hotel-select="${index}" data-hotel-name="${hotel.name}">Select stay</button>
                </div>
            </div>
        </article>`;
    }).join('');

    const dateRange = `${formatTripDate(search.checkIn)} – ${formatTripDate(search.checkOut)}`;
    hotelPackageResults.innerHTML = `
        <div class="hotel-result-heading">
            <div><span class="section-kicker">A FEW SAMPLE IDEAS</span><h3>Stay &amp; dine in ${escapeHtml(search.destination)}</h3>
                <p>${escapeHtml(dateRange)} · ${guests} guest${guests === 1 ? '' : 's'} · ${escapeHtml(plan.name)}</p>
            </div>
            <span class="sample-tag"><i></i> ILLUSTRATIVE ESTIMATES</span>
        </div>
        <div class="hotel-result-grid">${cards}</div>
        <p class="results-disclaimer">Example properties and estimates only. The 10% offer is illustrative, not a live or bookable discount; confirm availability, prices, dietary requirements, and meal inclusions directly with the hotel.</p>`;
    hotelPackageResults.hidden = false;

    hotelPackageResults.querySelectorAll('[data-hotel-select]').forEach((button) => {
        button.addEventListener('click', () => {
            hotelPackageResults.querySelectorAll('[data-hotel-select]').forEach((selectButton) => {
                selectButton.textContent = 'Select stay';
                selectButton.classList.remove('selected');
                selectButton.setAttribute('aria-pressed', 'false');
            });
            button.textContent = 'Selected ✓';
            button.classList.add('selected');
            button.setAttribute('aria-pressed', 'true');
            showToast(`${button.dataset.hotelName} selected as a sample stay. Hotel booking is not connected.`);
        });
    });
}

hotelPackageForm?.addEventListener('submit', (event) => {
    event.preventDefault();
    const formData = new FormData(hotelPackageForm);
    renderHotelPackageResults({
        destination: String(formData.get('destination') ?? '').trim(),
        checkIn: String(formData.get('check_in') ?? ''),
        checkOut: String(formData.get('check_out') ?? ''),
        guests: String(formData.get('guests') ?? '2'),
        mealPlan: String(formData.get('meal_plan') ?? 'breakfast'),
    });
});

const departDate = document.querySelector('#depart-date');
if (departDate) {
    const today = new Date();
    const localToday = new Date(today.getTime() - today.getTimezoneOffset() * 60_000)
        .toISOString()
        .slice(0, 10);
    departDate.min = localToday;
    departDate.value = localToday;
}

if (bookingForm) {
    selectBooking('flights');
}
document.querySelector('#round-trip')?.addEventListener('change', updateDateOptions);
departDate?.addEventListener('change', updateDateOptions);

document.querySelector('.swap-button')?.addEventListener('click', () => {
    const origin = document.querySelector('#origin');
    const destination = document.querySelector('#destination');
    [origin.value, destination.value] = [destination.value, origin.value];
    origin.focus();
});

bookingForm?.addEventListener('submit', (event) => {
    event.preventDefault();
    const formData = new FormData(bookingForm);
    const search = {
        category: selectedBooking,
        origin: String(formData.get('origin') ?? '').trim(),
        destination: String(formData.get('destination') ?? '').trim(),
        depart: String(formData.get('depart') ?? ''),
        return: String(formData.get('return') ?? ''),
        travelers: String(formData.get('travelers') ?? '1'),
        preference: document.querySelector('#booking-preference')?.selectedOptions[0]?.textContent ?? '',
        preferenceIndex: String(document.querySelector('#booking-preference')?.value ?? '0'),
        packageId: String(formData.get('package') ?? ''),
        roundTrip: document.querySelector('#round-trip').checked,
    };

    renderBookingResults(search);
});

const sampleBookingOptions = {
    flights: [
        { name: 'Singapore Airlines', detail: 'Nonstop · 7h 50m · 1 checked bag', price: 842, note: 'Best balance', mark: 'SQ' },
        { name: 'Qatar Airways', detail: '1 stop · 11h 20m · 1 checked bag', price: 716, note: 'Great value', mark: 'QR' },
        { name: 'Emirates', detail: '1 stop · 12h 05m · 1 checked bag', price: 889, note: 'Popular choice', mark: 'EK' },
    ],
    stays: [
        { name: 'The Sunday House', detail: 'Hotel · Breakfast included · Free cancellation', price: 184, note: 'Guest favorite', mark: '✳', tag: 'Hotel' },
        { name: 'Garden Lane Residence', detail: 'Apartment · Kitchen · Walkable location', price: 132, note: 'Great location', mark: '⌂', tag: 'Apartment' },
        { name: 'Moss & Mountain Retreat', detail: 'Resort · Pool · Flexible cancellation', price: 219, note: 'A little special', mark: '✦', tag: 'Resort' },
    ],
    cars: [
        { name: 'Mini Cooper or similar', detail: 'Compact · 4 seats · Unlimited mileage', price: 38, note: 'Easy around town', mark: 'C', tag: 'Compact' },
        { name: 'Toyota RAV4 or similar', detail: 'SUV · 5 seats · Automatic · 2 bags', price: 64, note: 'Room to roam', mark: 'S', tag: 'SUV' },
        { name: 'Electric city car', detail: 'Electric · 4 seats · Charging included', price: 52, note: 'Lower-emission pick', mark: 'E', tag: 'Electric' },
    ],
    guides: [
        { name: 'A local’s table', detail: 'Food & drink · 3 hours · Small group', price: 46, note: 'Taste the neighborhood', mark: '◎', tag: 'Food & drink' },
        { name: 'Stories in the old town', detail: 'History & culture · 2 hours · Private option', price: 35, note: 'Local expert', mark: '↗', tag: 'History & culture' },
        { name: 'Hidden paths & viewpoints', detail: 'Outdoors & nature · 4 hours · Easy pace', price: 58, note: 'Small-group favorite', mark: '✦', tag: 'Outdoors & nature' },
    ],
    tours: [
        { name: 'A day beyond the city', detail: 'Day trips · 8 hours · Transport included', price: 92, note: 'Full-day escape', mark: '✳', tag: 'Day trips' },
        { name: 'Market morning & cooking', detail: 'Food & drink · 4 hours · Lunch included', price: 74, note: 'Hands-on experience', mark: '◎', tag: 'Food & drink' },
        { name: 'Coastline at golden hour', detail: 'Outdoors & nature · 3 hours · Small group', price: 51, note: 'Most loved', mark: '↗', tag: 'Outdoors & nature' },
    ],
};

function escapeHtml(value) {
    return value.replace(/[&<>"']/g, (character) => ({
        '&': '&amp;',
        '<': '&lt;',
        '>': '&gt;',
        '"': '&quot;',
        "'": '&#039;',
    })[character]);
}

function formatTripDate(value) {
    if (!value) return '';
    return new Intl.DateTimeFormat(undefined, { month: 'short', day: 'numeric' }).format(new Date(`${value}T12:00:00`));
}

function renderBookingResults(search) {
    const results = document.querySelector('#booking-results');
    const option = bookingOptions[search.category];
    const location = search.category === 'flights'
        ? `${search.origin} to ${search.destination}`
        : `${option.from === 'PICK-UP LOCATION' ? 'Pick-up in ' : 'In '}${search.origin}${search.destination ? ` · ${search.destination}` : ''}`;
    const travelDates = [formatTripDate(search.depart), formatTripDate(search.return)].filter(Boolean).join(' – ');
    const travelers = option.travelerOptions[Number(search.travelers) - 1] ?? option.travelerOptions[0];
    const resultsHeading = search.packageId && sriLankaPackages[search.packageId]
        ? 'Sri Lanka package idea'
        : search.category === 'flights' ? 'flight options' : search.category;
    let matchingOptions = sampleBookingOptions[search.category];
    if (search.category === 'tours' && sriLankaPackages[search.packageId]) {
        const selectedPackage = sriLankaPackages[search.packageId];
        matchingOptions = [{
            name: selectedPackage.name,
            detail: `${selectedPackage.duration} · ${selectedPackage.route} · ${selectedPackage.details}`,
            price: selectedPackage.price,
            note: 'Sample Sri Lanka package · estimate per person',
            mark: 'LK',
        }];
    } else if (search.category === 'stays' && search.preference !== 'Any stay') {
        matchingOptions = matchingOptions.filter((item) => item.tag === search.preference);
    } else if (search.category === 'cars' && search.preference !== 'Any car') {
        matchingOptions = matchingOptions.filter((item) => item.tag === search.preference);
    } else if (['guides', 'tours'].includes(search.category) && search.preference !== 'Any experience') {
        const selectedTag = search.preference === 'Outdoors & nature' ? 'Outdoors & nature' : search.preference;
        matchingOptions = matchingOptions.filter((item) => item.tag === selectedTag);
    }

    const cabinMultipliers = [1, 1.55, 3.4, 5.8];
    const priceMultiplier = search.category === 'flights'
        ? cabinMultipliers[Number(search.preferenceIndex)] ?? 1
        : 1;
    const flightCabin = search.category === 'flights' ? `${search.preference} · ` : '';
    const isSriLankaPackage = search.category === 'tours' && Boolean(search.packageId && sriLankaPackages[search.packageId]);
    const cards = matchingOptions.map((item, index) => {
        const originalPrice = Math.round(item.price * priceMultiplier);
        const displayPrice = isSriLankaPackage
            ? Math.round(originalPrice * (1 - packageDiscountRate))
            : originalPrice;
        const price = isSriLankaPackage
            ? `<s class="result-price-original">$${originalPrice.toLocaleString()}</s><strong>$${displayPrice.toLocaleString()}</strong><span>10% off · per person estimate</span>`
            : `<strong>$${displayPrice.toLocaleString()}</strong><span>${search.category === 'flights' ? 'per traveler' : 'starting price'}</span>`;

        return `<article class="result-card">
            <div class="result-mark result-mark-${search.category}" aria-hidden="true">${item.mark}</div>
            <div class="result-main">
                <span class="result-note">${item.note}</span>
                <h4>${item.name}</h4>
                <p>${flightCabin}${item.detail}</p>
            </div>
            <div class="result-price">${price}</div>
            <button class="result-select" type="button" data-result-index="${index}" data-result-name="${escapeHtml(item.name)}">Select</button>
        </article>`;
    }).join('');

    results.innerHTML = `
        <div class="results-heading">
            <div><span class="section-kicker">A FEW IDEAS TO GET YOU STARTED</span><h3>Sample ${resultsHeading}</h3>
                <p>${escapeHtml(location)}${travelDates ? ` · ${travelDates}` : ''} · ${escapeHtml(travelers)}${search.preference ? ` · ${escapeHtml(search.preference)}` : ''}</p>
            </div>
            <span class="sample-tag"><i></i> DEMO RESULTS</span>
        </div>
        ${matchingOptions.length ? `<div class="result-list">${cards}</div>` : `<p class="results-empty">No sample ${escapeHtml(resultsHeading)} match “${escapeHtml(search.preference)}”. Try another option to explore more.</p>`}
        <p class="results-disclaimer">${isSriLankaPackage ? 'Indicative sample itinerary and estimate only (USD per person, twin-share). The 10% offer is illustrative, not a live or bookable discount; confirm current inclusions, availability, and prices with a local operator.' : 'These are illustrative examples, not live availability or prices. Booking partners are not connected yet.'}</p>`;
    results.hidden = false;

    results.querySelectorAll('[data-result-index]').forEach((button) => {
        button.addEventListener('click', () => {
            results.querySelectorAll('[data-result-index]').forEach((resultButton) => {
                resultButton.textContent = 'Select';
                resultButton.classList.remove('selected');
                resultButton.setAttribute('aria-pressed', 'false');
            });
            button.textContent = 'Selected ✓';
            button.classList.add('selected');
            button.setAttribute('aria-pressed', 'true');
            showToast(`${button.dataset.resultName} selected as a sample. A booking provider is not connected.`);
        });
    });

    results.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
}

let lookupType = 'flight';
const flightLookup = document.querySelector('#flight-lookup');
const liveAircraftResults = document.querySelector('#live-aircraft-results');
const liveResultCount = document.querySelector('#live-result-count');
const liveResultLabel = document.querySelector('#live-result-label');
const flightDataMessage = document.querySelector('#flight-data-message');
let liveLookupBusy = false;
let lastSuccessfulLookup = null;

document.querySelectorAll('.lookup-mode').forEach((button) => {
    button.addEventListener('click', () => {
        lastSuccessfulLookup = null;
        lookupType = button.dataset.lookup;
        const isAirport = lookupType === 'airport';
        document.querySelectorAll('.lookup-mode').forEach((modeButton) => {
            const isActive = modeButton === button;
            modeButton.classList.toggle('active', isActive);
            modeButton.setAttribute('aria-pressed', String(isActive));
        });
        document.querySelector('#lookup-label').textContent = isAirport
            ? 'Airport IATA or ICAO code'
            : 'Flight number, callsign or aircraft hex';
        document.querySelector('#flight-number').placeholder = isAirport
            ? 'e.g. LHR or EGLL'
            : 'e.g. BA178, BAW178, 4CA87C';
        document.querySelector('#flight-number').setAttribute(
            'aria-label',
            isAirport ? 'Airport IATA or ICAO code' : 'Flight number, callsign or aircraft hex',
        );
        document.querySelector('#flight-number').maxLength = isAirport ? 4 : 12;
    });
});

function formatLiveValue(value, suffix = '') {
    return value === null || value === undefined ? '—' : `${value}${suffix}`;
}

function renderLiveAircraft(data) {
    const aircraft = data.aircraft;
    liveResultCount.textContent = String(aircraft.length);
    liveResultLabel.textContent = data.type === 'airport'
        ? `aircraft within ${data.radius_nm} NM`
        : 'live aircraft matches';

    const resultHeading = data.type === 'airport'
        ? `${data.airport.name} (${data.airport.iata} / ${data.airport.icao})`
        : `Live results for ${data.searched_as}`;
    const locationText = data.type === 'airport' && data.airport.location
        ? `${data.airport.location}${data.airport.country ? `, ${data.airport.country}` : ''}`
        : 'ADS-B aircraft broadcast';
    const refreshedAt = new Intl.DateTimeFormat(undefined, {
        hour: 'numeric',
        minute: '2-digit',
        timeZoneName: 'short',
    }).format(new Date(data.updated_at));

    if (!aircraft.length) {
        liveAircraftResults.innerHTML = `
            <div class="live-search-heading"><strong>${escapeHtml(resultHeading)}</strong><span>${escapeHtml(locationText)}</span></div>
            <p class="live-empty">No aircraft are currently reporting for this search. Aircraft visibility changes with live receiver coverage.</p>`;
        flightDataMessage.textContent = `Checked ${refreshedAt} · no aircraft reported.`;
        return;
    }

    liveAircraftResults.innerHTML = `
        <div class="live-search-heading"><strong>${escapeHtml(resultHeading)}</strong><span>${escapeHtml(locationText)} · Updated ${escapeHtml(refreshedAt)}</span></div>
        ${aircraft.map((plane) => {
            const title = plane.callsign || plane.registration || plane.icao_hex || 'Aircraft';
            const status = plane.on_ground ? 'On ground' : plane.altitude_ft === null ? 'Position reported' : 'Airborne';
            const aircraftInfo = [plane.registration, plane.aircraft_type, plane.icao_hex ? `ICAO ${plane.icao_hex}` : null]
                .filter(Boolean)
                .join(' · ');
            const coordinates = Number.isFinite(plane.latitude) && Number.isFinite(plane.longitude)
                ? `<a class="live-position-link" href="https://www.openstreetmap.org/?mlat=${plane.latitude}&mlon=${plane.longitude}#map=8/${plane.latitude}/${plane.longitude}" target="_blank" rel="noopener noreferrer">View position ↗</a>`
                : '';

            return `<article class="live-aircraft-row">
                <span class="airline-mark live-aircraft-mark">${plane.on_ground ? 'GND' : '✈'}</span>
                <div class="flight-route">
                    <strong>${escapeHtml(title)}</strong>
                    <small>${escapeHtml(aircraftInfo || 'Aircraft identity not broadcast')}</small>
                    <small>${escapeHtml(status)} · ${formatLiveValue(plane.altitude_ft, ' ft')} · ${formatLiveValue(plane.ground_speed_kt, ' kt')}</small>
                </div>
                <div class="live-aircraft-meta">
                    <span>${plane.heading_deg === null ? '—' : `${plane.heading_deg}°`}</span>
                    ${plane.last_seen_seconds === null ? '' : `<small>${plane.last_seen_seconds < 5 ? 'Now' : `${plane.last_seen_seconds}s ago`}</small>`}
                    ${coordinates}
                </div>
            </article>`;
        }).join('')}`;
    flightDataMessage.textContent = `${aircraft.length} live result${aircraft.length === 1 ? '' : 's'} · checked ${refreshedAt} · refreshes every 30 sec.`;
}

flightLookup?.addEventListener('submit', async (event) => {
    event.preventDefault();
    if (liveLookupBusy) return;

    const input = document.querySelector('#flight-number');
    const submitButton = flightLookup.querySelector('button[type="submit"]');
    const lookupValue = input.value.trim().toUpperCase();
    if (!lookupValue) {
        input.focus();
        return;
    }

    liveLookupBusy = true;
    liveAircraftResults.setAttribute('aria-busy', 'true');
    liveAircraftResults.innerHTML = '<p class="live-empty">Checking the live aircraft feed…</p>';
    liveResultCount.textContent = '…';
    flightDataMessage.textContent = 'Requesting current ADS-B data…';
    submitButton.disabled = true;
    submitButton.textContent = '…';

    try {
        const url = new URL(flightLookup.dataset.url, window.location.origin);
        url.search = new URLSearchParams({ type: lookupType, query: lookupValue });
        const response = await fetch(url, { headers: { Accept: 'application/json' } });
        const result = await response.json();

        if (!response.ok) {
            lastSuccessfulLookup = null;
            const message = result.message || 'The live flight lookup could not be completed.';
            liveAircraftResults.innerHTML = `<p class="live-error">${escapeHtml(message)}</p>`;
            liveResultCount.textContent = '—';
            liveResultLabel.textContent = 'aircraft in your search';
            flightDataMessage.textContent = 'Live flight data is temporarily unavailable for this search.';
            return;
        }

        lastSuccessfulLookup = { type: lookupType, query: lookupValue };
        renderLiveAircraft(result);
    } catch (error) {
        lastSuccessfulLookup = null;
        if (error instanceof TypeError) {
            liveAircraftResults.innerHTML = '<p class="live-error">Could not reach the live flight service. Check your connection and try again.</p>';
            liveResultCount.textContent = '—';
            liveResultLabel.textContent = 'aircraft in your search';
            flightDataMessage.textContent = 'Unable to connect to the live flight-data service.';
            return;
        }

        if (error instanceof SyntaxError) {
            liveAircraftResults.innerHTML = '<p class="live-error">The live flight service returned an unreadable response. Please try again shortly.</p>';
            liveResultCount.textContent = '—';
            liveResultLabel.textContent = 'aircraft in your search';
            flightDataMessage.textContent = 'The live flight-data response could not be read.';
            return;
        }

        throw error;
    } finally {
        liveLookupBusy = false;
        liveAircraftResults.setAttribute('aria-busy', 'false');
        submitButton.disabled = false;
        submitButton.textContent = '→';
    }
});

window.setInterval(() => {
    if (!lastSuccessfulLookup || liveLookupBusy || document.visibilityState !== 'visible') return;

    lookupType = lastSuccessfulLookup.type;
    document.querySelector('#flight-number').value = lastSuccessfulLookup.query;
    flightLookup?.requestSubmit();
}, 30_000);
