/**
 * Live filtering of property results (Ajax-style: filter in browser without page reload)
 */
(function () {
    const grid = document.getElementById('property-grid');
    const noResults = document.getElementById('no-results');
    if (!grid) return;

    const locationInput = document.getElementById('filter-location');
    const minPriceInput = document.getElementById('filter-min-price');
    const maxPriceInput = document.getElementById('filter-max-price');
    const typeSelect = document.getElementById('filter-type');

    function getValues() {
        return {
            location: (locationInput && locationInput.value.trim().toLowerCase()) || '',
            minPrice: minPriceInput && minPriceInput.value !== '' ? parseFloat(minPriceInput.value) : null,
            maxPrice: maxPriceInput && maxPriceInput.value !== '' ? parseFloat(maxPriceInput.value) : null,
            type: (typeSelect && typeSelect.value) || ''
        };
    }

    function filterCards() {
        const { location, minPrice, maxPrice, type } = getValues();
        const cards = grid.querySelectorAll('.property-card');
        let visible = 0;

        cards.forEach(function (card) {
            const cardLocation = (card.getAttribute('data-location') || '').toLowerCase();
            const cardPrice = parseFloat(card.getAttribute('data-price')) || 0;
            const cardType = (card.getAttribute('data-type') || '').toLowerCase();

            const matchLocation = !location || cardLocation.indexOf(location) !== -1;
            const matchMin = minPrice === null || cardPrice >= minPrice;
            const matchMax = maxPrice === null || cardPrice <= maxPrice;
            const matchType = !type || cardType === type;

            const show = matchLocation && matchMin && matchMax && matchType;
            card.style.display = show ? '' : 'none';
            if (show) visible++;
        });

        if (noResults) {
            noResults.classList.toggle('hidden', visible > 0);
        }
    }

    [locationInput, minPriceInput, maxPriceInput, typeSelect].forEach(function (el) {
        if (el) {
            el.addEventListener('input', filterCards);
            el.addEventListener('change', filterCards);
        }
    });

    filterCards();
})();
