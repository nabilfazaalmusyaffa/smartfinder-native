/* SmartFinder - skrip halaman eksplor-topik */
document.addEventListener('DOMContentLoaded', function() {
            const searchInput = document.getElementById('exploreSearchInput');
            const searchBtn = document.getElementById('exploreSearchBtn');
            const resetBtn = document.getElementById('resetSearchBtn');
            const searchIndicator = document.getElementById('searchIndicator');
            const searchTextDisplay = document.getElementById('searchTextDisplay');
            const emptyState = document.getElementById('emptySearchState');
            
            const topicCards = document.querySelectorAll('.topik-card2');
            const materialCards = document.querySelectorAll('.materi-card');

            const topikHeader = document.getElementById('topikHeader');
            const topikGrid = document.getElementById('topikGrid');
            const materiHeader = document.getElementById('materiHeader');
            const materiGrid = document.getElementById('materiGrid');

            function filterContent() {
                const keyword = searchInput.value.toLowerCase().trim();
                let visibleTopics = 0;
                let visibleMaterials = 0;

                topicCards.forEach(card => {
                    const searchableText = card.dataset.search || card.innerText.toLowerCase();
                    if (keyword === '' || searchableText.includes(keyword)) {
                        card.style.display = '';
                        visibleTopics++;
                    } else {
                        card.style.display = 'none';
                    }
                });

                materialCards.forEach(card => {
                    const searchableText = card.dataset.search || card.innerText.toLowerCase();
                    if (keyword === '' || searchableText.includes(keyword)) {
                        card.style.display = 'flex';
                        visibleMaterials++;
                    } else {
                        card.style.display = 'none';
                    }
                });

                // Update UI
                if (keyword !== '') {
                    searchIndicator.style.display = 'flex';
                    searchTextDisplay.textContent = searchInput.value;
                    
                    if (topikHeader) topikHeader.style.display = visibleTopics > 0 ? 'flex' : 'none';
                    if (topikGrid) topikGrid.style.display = visibleTopics > 0 ? 'grid' : 'none';
                    
                    if (materiHeader) materiHeader.style.display = visibleMaterials > 0 ? 'flex' : 'none';
                    if (materiGrid) materiGrid.style.display = visibleMaterials > 0 ? 'grid' : 'none';
                    
                    if (emptyState) emptyState.style.display = (visibleTopics === 0 && visibleMaterials === 0) ? 'block' : 'none';
                } else {
                    if (searchIndicator) searchIndicator.style.display = 'none';
                    if (topikHeader) topikHeader.style.display = 'flex';
                    if (topikGrid) topikGrid.style.display = 'grid';
                    if (materiHeader) materiHeader.style.display = 'flex';
                    if (materiGrid) materiGrid.style.display = 'grid';
                    if (emptyState) emptyState.style.display = 'none';
                }
            }

            if (searchInput) {
                searchInput.addEventListener('input', filterContent);
                if (searchBtn) searchBtn.addEventListener('click', filterContent);
                if (resetBtn) {
                    resetBtn.addEventListener('click', () => {
                        searchInput.value = '';
                        filterContent();
                    });
                }
            }
        });
