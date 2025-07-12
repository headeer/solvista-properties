console.log('🚀 Property Exclusive Offers JS loaded');

class ExclusivePropertiesPage {
    constructor() {
        console.log('🏗️ ExclusivePropertiesPage constructor called');
        this.properties = [];
        this.filteredProperties = [];
        this.currentFilter = 'all';
        this.apiUrl = 'https://solvistaproperty.com/wp-json/solvista/v1/enhanced-properties?cache_all=true&per_page=-1';
        
        this.init();
    }
    
    async init() {
        console.log('🔄 Initializing ExclusivePropertiesPage');
        await this.loadProperties();
        this.setupEventListeners();
        this.renderProperties();
        console.log('✅ ExclusivePropertiesPage initialization complete');
    }
    
    async loadProperties() {
        try {
            console.log('📡 Loading exclusive properties from:', this.apiUrl);
            const response = await fetch(this.apiUrl);
            console.log('📨 API Response status:', response.status);
            
            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }
            
            const data = await response.json();
            console.log('📊 API Response data:', data);
            
            if (data && data.properties) {
                this.properties = data.properties.filter(property => 
                    property.source === 'manual' && property.for_sale
                );
                this.filteredProperties = [...this.properties];
                console.log(`✅ Loaded ${this.properties.length} exclusive properties`);
                console.log('🏠 Sample properties:', this.properties.slice(0, 2));
            } else {
                throw new Error('Invalid response format - no properties found');
            }
        } catch (error) {
            console.error('❌ Error loading properties:', error);
            this.showError('Failed to load properties. Please try again later.');
        }
    }
    
    setupEventListeners() {
        console.log('🎧 Setting up event listeners');
        const filterButtons = document.querySelectorAll('.quick-filter-btn');
        console.log('🔘 Found filter buttons:', filterButtons.length);
        
        filterButtons.forEach((button, index) => {
            console.log(`🔘 Setting up button ${index}:`, button.textContent, button.dataset.filter);
            button.addEventListener('click', (e) => {
                e.preventDefault();
                console.log('🖱️ Filter button clicked:', button.dataset.filter);
                
                // Remove active class from all buttons
                filterButtons.forEach(btn => btn.classList.remove('active'));
                
                // Add active class to clicked button
                button.classList.add('active');
                
                // Apply filter
                const filter = button.dataset.filter;
                this.applyFilter(filter);
            });
        });
        
        console.log('✅ Event listeners setup complete');
    }
    
    applyFilter(filter) {
        console.log('🔍 Applying filter:', filter);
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
        
        console.log(`🔍 Filter '${filter}' applied: ${originalCount} → ${this.filteredProperties.length} properties`);
        this.renderProperties();
    }
    
    renderProperties() {
        console.log('🎨 Rendering properties');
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
        console.log('📊 Updated results count:', countElement.textContent);
        
        // Clear grid
        grid.innerHTML = '';
        
        if (count === 0) {
            grid.innerHTML = '<div class="error-message">No results found matching your criteria.</div>';
            console.log('⚠️ No properties to display');
            return;
        }
        
        // Render properties
        console.log('🏠 Rendering', count, 'properties');
        this.filteredProperties.forEach((property, index) => {
            console.log(`🏠 Rendering property ${index + 1}:`, property.title);
            const card = this.createPropertyCard(property);
            grid.appendChild(card);
        });
        
        console.log('✅ Properties rendering complete');
    }
    
    createPropertyCard(property) {
        const card = document.createElement('div');
        card.className = 'property-card';
        
        const price = this.formatPrice(property.price);
        const location = property.location || property.province || 'Costa del Sol';
        const type = property.type || property.propertyType || 'Property';
        
        console.log(`🏠 Creating card for: ${property.title} - ${price}`);
        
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
        console.log('❌ Showing error:', message);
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
    console.log('🎛️ Initializing quick filters toggle');
    const toggleButton = document.getElementById('quick-filters-toggle');
    const content = document.getElementById('quick-filters-content');
    const arrow = document.getElementById('quick-filters-arrow');
    
    console.log('🎛️ Toggle elements found:', {
        toggleButton: !!toggleButton,
        content: !!content,
        arrow: !!arrow
    });
    
    if (toggleButton && content && arrow) {
        toggleButton.addEventListener('click', function() {
            console.log('🎛️ Quick filters toggle clicked');
            content.classList.toggle('collapsed');
            arrow.classList.toggle('rotated');
            console.log('🎛️ Quick filters state:', {
                collapsed: content.classList.contains('collapsed'),
                rotated: arrow.classList.contains('rotated')
            });
        });
        console.log('✅ Quick filters toggle initialized');
    } else {
        console.error('❌ Quick filters toggle elements not found');
    }
}


// Set up map area hover events
function initializeMapHoverEvents() {
    console.log('👆 Initializing map hover events');
    const areas = document.querySelectorAll('area[data-region]');
    console.log('👆 Found map areas:', areas.length);
    
    areas.forEach((area, index) => {
        const region = area.getAttribute('data-region');
        console.log(`👆 Setting up area ${index}: ${region}`);
        
        if (region) {
            area.addEventListener('mouseover', () => {
                console.log('👆 Mouse over region:', region);
                showOverlay(region);
            });
            area.addEventListener('mouseout', () => {
                console.log('👆 Mouse out region:', region);
                hideOverlay();
            });
        }
    });
    
    console.log('✅ Map hover events initialized');
}

// Initialize everything when DOM is loaded
document.addEventListener('DOMContentLoaded', () => {
    console.log('🌟 DOM Content Loaded - Starting initialization');
    
    // Check if all required elements exist
    const requiredElements = {
        'properties-grid': document.getElementById('properties-grid'),
        'results-count': document.getElementById('results-count'),
        'quick-filters-toggle': document.getElementById('quick-filters-toggle'),
        'open-map-lightbox': document.getElementById('open-map-lightbox'),
        'map-lightbox': document.getElementById('map-lightbox')
    };
    
    console.log('🔍 Required elements check:', requiredElements);
    
    new ExclusivePropertiesPage();
    initializeQuickFiltersToggle();
    initializeMapLightbox();
    initializeImageMapResizer();
    initializeMapHoverEvents();
    
    console.log('🎉 All initializations complete');
});

// Make showOverlay and hideOverlay globally available for inline handlers (if needed)
window.showOverlay = showOverlay;
window.hideOverlay = hideOverlay;

console.log('📝 Property Exclusive Offers JS file fully loaded'); 