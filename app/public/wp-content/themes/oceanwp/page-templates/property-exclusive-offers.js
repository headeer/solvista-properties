
class ExclusivePropertiesPage {
    constructor() {
        this.properties = [];
        this.filteredProperties = [];
        this.currentFilter = 'all';
        this.apiUrl = 'https://solvistaproperty.com/wp-json/solvista/v1/enhanced-properties?cache_all=true&per_page=-1';
        
        this.init();
    }
    
    async init() {
        await this.loadProperties();
        this.setupEventListeners();
        this.renderProperties();
    }
    
    async loadProperties() {
        try {
            const response = await fetch(this.apiUrl);
            
            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }
            
            const data = await response.json();
            
            if (data && data.properties) {
                this.properties = data.properties.filter(property => 
                    property.source === 'manual' && property.for_sale
                );
                this.filteredProperties = [...this.properties];
            } else {
                throw new Error('Invalid response format - no properties found');
            }
        } catch (error) {
            console.error('❌ Error loading properties:', error);
            this.showError('Failed to load properties. Please try again later.');
        }
    }
    
    setupEventListeners() {
        return;
        
    }
    
    applyFilter(filter) {
        this.currentFilter = filter;
        
        const originalCount = this.properties.length;
        
        switch (filter) {
            case 'new':
                this.filteredProperties = this.properties.filter(p => 
                    p.title.toLowerCase().includes('new') || 
                    p.description.toLowerCase().includes('new development')
                );
                break;
            case 'beach':
                this.filteredProperties = this.properties.filter(p => 
                    p.title.toLowerCase().includes('beach') || 
                    p.description.toLowerCase().includes('beach') ||
                    p.location.toLowerCase().includes('beach')
                );
                break;
            case 'golf':
                this.filteredProperties = this.properties.filter(p => 
                    p.title.toLowerCase().includes('golf') || 
                    p.description.toLowerCase().includes('golf')
                );
                break;
            case 'modern':
                this.filteredProperties = this.properties.filter(p => 
                    p.title.toLowerCase().includes('modern') || 
                    p.title.toLowerCase().includes('luxury') ||
                    p.description.toLowerCase().includes('modern')
                );
                break;
            default:
                this.filteredProperties = [...this.properties];
        }
        
        this.renderProperties();
    }
    
    renderProperties() {
        const grid = document.getElementById('properties-grid');
        const countElement = document.getElementById('results-count');
        
        if (!grid) {
            console.error('❌ Properties grid element not found!');
            return;
        }
        
        if (!countElement) {
            console.error('❌ Results count element not found!');
            return;
        }
        
        // Update count
        const count = this.filteredProperties.length;
        countElement.textContent = `${count} Result${count !== 1 ? 's' : ''} Found`;
        
        // Clear grid
        grid.innerHTML = '';
        
        if (count === 0) {
            grid.innerHTML = '<div class="error-message">No results found matching your criteria.</div>';
            return;
        }
        
        // Render properties
        this.filteredProperties.forEach((property, index) => {
            const card = this.createPropertyCard(property);
            grid.appendChild(card);
        });
        
    }
    
    createPropertyCard(property) {
        const card = document.createElement('div');
        card.className = 'property-card';
        
        const price = this.formatPrice(property.price);
        const location = property.location || property.province || 'Costa del Sol';
        const type = property.type || property.propertyType || 'Property';
        
        
        card.innerHTML = `
            <div class="property-image">
                ${property.pictureUrl ? `<img src="${property.pictureUrl}" alt="${property.title}">` : 'No Image Available'}
            </div>
            <div class="property-content">
                <div>
                    <div class="property-location">${location}</div>
                    <div class="property-price">${price}</div>
                    <h3 class="property-title">${property.title}</h3>
                    <p class="property-description">${property.description || 'Luxury property in Costa del Sol'}</p>
                    <div class="property-features">
                        <div class="rs-row pricee2">
                            ${property.bedrooms ? `<div class="rs-display-container rs-border-bottom pricee3">
                                <div class="rs-display-left">${property.bedrooms}</div>
                                <div class="rs-display-right">Bedrooms</div>
                            </div>` : ''}
                            ${property.bathrooms ? `<div class="rs-display-container rs-border-bottom pricee3">
                                <div class="rs-display-left">${property.bathrooms}</div>
                                <div class="rs-display-right">Bathrooms</div>
                            </div>` : ''}
                            ${property.built ? `<div class="rs-display-container rs-border-bottom pricee3">
                                <div class="rs-display-left">${property.built}</div>
                                <div class="rs-display-right">sq ft</div>
                            </div>` : ''}
                            <div class="rs-display-container pricee3">
                                <div class="rs-display-left">${property.reference}</div>
                                <div class="rs-display-right">ref. id</div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="property-footer">
                    <a href="${property.url}" class="learn-more-btn" target="_blank">LEARN MORE</a>
                </div>
            </div>
        `;
        
        return card;
    }
    
    formatPrice(price) {
        if (!price || price === 0) return 'Contact for Price';
        
        if (price >= 1000000) {
            return `€${(price / 1000000).toFixed(1)}M`;
        } else if (price >= 1000) {
            return `€${(price / 1000).toFixed(0)}K`;
        } else {
            return `€${price.toLocaleString()}`;
        }
    }
    
    showError(message) {
        const grid = document.getElementById('properties-grid');
        const countElement = document.getElementById('results-count');
        
        if (countElement) {
            countElement.textContent = '0 Results Found';
        }
        
        if (grid) {
            grid.innerHTML = `<div class="error-message">${message}</div>`;
        }
    }
}

// Quick filters toggle functionality
function initializeQuickFiltersToggle() {
    const toggleButton = document.getElementById('quick-filters-toggle');
    const mobileContent = document.getElementById('quick-filters-content-mobile');
    const desktopContent = document.getElementById('quick-filters-content-desktop');
    const arrow = document.getElementById('quick-filters-arrow');
    
    
    
    if (toggleButton && arrow) {
        toggleButton.addEventListener('click', function() {
            const isMobile = window.matchMedia('(max-width: 768px)').matches;
            // Re-resolve in case DOM changes
            const mobileEl = document.getElementById('quick-filters-content-mobile');
            const desktopEl = document.getElementById('quick-filters-content-desktop');
            const content = isMobile ? mobileEl : desktopEl;
            if (content) {
                content.classList.toggle('collapsed');
            }
            arrow.classList.toggle('rotated');
        });
    } else {
        console.error('❌ Quick filters toggle elements not found');
    }
}


// Set up map area hover events
function initializeMapHoverEvents() {
    const areas = document.querySelectorAll('area[data-region]');
    
    areas.forEach((area, index) => {
        const region = area.getAttribute('data-region');
        
        if (region) {
            area.addEventListener('mouseover', () => {
                showOverlay(region);
            });
            area.addEventListener('mouseout', () => {
                hideOverlay();
            });
        }
    });
    
}

// Initialize everything when DOM is loaded
document.addEventListener('DOMContentLoaded', () => {
    
    // Check if all required elements exist
    const requiredElements = {
        'properties-grid': document.getElementById('properties-grid'),
        'results-count': document.getElementById('results-count'),
        'quick-filters-toggle': document.getElementById('quick-filters-toggle'),
        'open-map-lightbox': document.getElementById('open-map-lightbox'),
        'map-lightbox': document.getElementById('map-lightbox')
    };
    
    
    new ExclusivePropertiesPage();
    initializeQuickFiltersToggle();
    initializeMapLightbox();
    initializeImageMapResizer();
    initializeMapHoverEvents();
    
});

// Make showOverlay and hideOverlay globally available for inline handlers (if needed)
window.showOverlay = showOverlay;
window.hideOverlay = hideOverlay;
