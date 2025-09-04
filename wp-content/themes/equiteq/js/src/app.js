document.addEventListener('DOMContentLoaded', function () {
    console.log('Filter script initialized');

    const searchInput = document.getElementById('search-name');
    const locationSelect = document.getElementById('filter-location');
    const industrySelect = document.getElementById('filter-industry');
    const expertCards = document.querySelectorAll('.expert-card');
    const noResults = document.getElementById('no-results');

    if (!searchInput || !locationSelect || !industrySelect || expertCards.length === 0) {
        console.warn('Filter script: Required elements are missing.');
        return; // Stop execution if something important is missing
    }

    function filterExperts() {
        const searchTerm = searchInput.value.toLowerCase().trim();
        const selectedLocation = locationSelect.value;
        const selectedIndustry = industrySelect.value;

        let visibleCount = 0;

        expertCards.forEach(card => {
            const name = (card.getAttribute('data-name') || '').toLowerCase();
            const location = card.getAttribute('data-location') || '';
            const industries = (card.getAttribute('data-industries') || '')
                .split(',')
                .map(i => i.trim().toLowerCase())
                .filter(i => i);

            let showCard = true;

            // Name search
            if (searchTerm && !name.includes(searchTerm)) {
                showCard = false;
            }

            // Location filter
            if (selectedLocation && location !== selectedLocation) {
                showCard = false;
            }

            // Industry filter
            if (selectedIndustry && !industries.includes(selectedIndustry.toLowerCase())) {
                showCard = false;
            }

            // Show/hide card
            if (showCard) {
                card.style.display = 'block';
                visibleCount++;
            } else {
                card.style.display = 'none';
            }
        });

        // Show/hide no results message
        if (noResults) {
            noResults.style.display = visibleCount === 0 ? 'block' : 'none';
        } else {
            console.warn('Filter script: #no-results element is missing.');
        }
    }

    // Event listeners
    searchInput.addEventListener('input', filterExperts);
    locationSelect.addEventListener('change', filterExperts);
    industrySelect.addEventListener('change', filterExperts);
});
