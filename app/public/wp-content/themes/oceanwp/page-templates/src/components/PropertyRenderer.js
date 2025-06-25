/**
 * PropertyRenderer - Handles property list rendering and display
 * Extracted from SearchByMap.displayProperties() and createPropertyCard()
 */

import { CONFIG } from '../core/Config.js';

export class PropertyRenderer {
    constructor(config = {}, eventBus = null) {
        this.config = {
            ...CONFIG.UI,
            ...config
        };
        
        this.eventBus = eventBus;
        
        // State
        this.properties = [];
        this.sortOrder = 'default';
        this.currentPage = 1;
        this.itemsPerPage = 10;
        
        // DOM elements
        this.container = null;
        this.resultsCount = null;
        this.sortingDropdown = null;
        
        this.log('PropertyRenderer initialized');
    }

    /**
     * Initialize the property renderer
     */
    initialize() {
        try {
            this.log('Initializing PropertyRenderer...');
            
            // Find or create container
            this.setupContainer();
            
            // Setup sorting dropdown
            this.setupSorting();
            
            // Setup result count element
            this.setupResultsCount();
            
            this.log('PropertyRenderer initialized successfully');
            
            if (this.eventBus) {
                this.eventBus.emit('renderer:initialized');
            }
            
        } catch (error) {
            this.handleError('Failed to initialize PropertyRenderer', error);
        }
    }

    /**
     * Setup or find the main container
     */
    setupContainer() {
        this.container = document.querySelector('.property-list');
        
        if (!this.container) {
            this.container = document.createElement('div');
            this.container.className = 'property-list';
            
            // Try to insert after map container
            const mapContainer = document.getElementById('map');
            if (mapContainer && mapContainer.parentNode) {
                mapContainer.parentNode.insertBefore(this.container, mapContainer.nextSibling);
            } else {
                // Fallback to body
                document.body.appendChild(this.container);
            }
            
            this.log('Created property list container');
        }
    }

    /**
     * Setup results count element
     */
    setupResultsCount() {
        this.resultsCount = document.getElementById('results-count');
        if (!this.resultsCount) {
            this.resultsCount = document.createElement('span');
            this.resultsCount.id = 'results-count';
            this.resultsCount.textContent = '0';
            this.log('Created results count element');
        }
    }

    /**
     * Setup sorting dropdown
     */
    setupSorting() {
        this.sortingDropdown = document.getElementById('property-sorting-dropdown');
        
        if (!this.sortingDropdown) {
            this.createSortingDropdown();
        }
        
        if (this.sortingDropdown) {
            this.sortingDropdown.addEventListener('change', (e) => {
                this.sortOrder = e.target.value;
                this.log('Sort order changed to:', this.sortOrder);
                
                // Sort and re-render without new data fetch
                this.sortProperties();
                this.renderProperties();
                
                // Emit sort change event
                if (this.eventBus) {
                    this.eventBus.emit('renderer:sort-changed', { 
                        sortOrder: this.sortOrder 
                    });
                }
            });
        }
    }

    /**
     * Create sorting dropdown if it doesn't exist
     */
    createSortingDropdown() {
        const sortingContainer = document.querySelector('.sorting-container') || this.container;
        
        if (!sortingContainer) return;

        const dropdown = document.createElement('select');
        dropdown.id = 'property-sorting-dropdown';
        dropdown.className = 'sorting-dropdown';

        // Add sort options from config
        const sortOptions = CONFIG.SORTING?.OPTIONS || {
            'default': 'Default',
            'price-asc': 'Price: Low to High',
            'price-desc': 'Price: High to Low',
            'size-asc': 'Size: Small to Large',
            'size-desc': 'Size: Large to Small',
            'newest': 'Newest First'
        };

        Object.entries(sortOptions).forEach(([value, label]) => {
            const option = document.createElement('option');
            option.value = value;
            option.textContent = label;
            dropdown.appendChild(option);
        });

        // Add label
        const label = document.createElement('label');
        label.textContent = 'Sort by: ';
        label.appendChild(dropdown);

        sortingContainer.insertBefore(label, sortingContainer.firstChild);
        this.sortingDropdown = dropdown;
        
        this.log('Created sorting dropdown');
    }

    /**
     * Display properties in the DOM
     * @param {Array} properties - Array of property objects
     * @param {Object} loadInfo - Information about the load (isLimited, etc.)
     */
    displayProperties(properties, loadInfo = {}) {
        if (!Array.isArray(properties)) {
            this.log('Invalid properties data provided');
            return;
        }

        this.log('Displaying properties:', properties.length, 'items');
        
        // Clear existing content
        this.clearProperties();
        
        // Sort properties
        const sortedProperties = this.sortProperties(properties);
        
        if (!sortedProperties || sortedProperties.length === 0) {
            this.showNoResults();
            return;
        }

        // Show performance message if properties are limited
        if (loadInfo.isLimited && loadInfo.message) {
            this.showPerformanceMessage(loadInfo.message, loadInfo.limitReason);
        }

        // Render each property
        const container = this.container;
        if (container) {
            const fragment = document.createDocumentFragment();
            
            sortedProperties.forEach(property => {
                const propertyElement = this.renderProperty(property);
                if (propertyElement) {
                    fragment.appendChild(propertyElement);
                }
            });
            
            container.appendChild(fragment);
        }

        // Update pagination if needed
        if (loadInfo.totalPages) {
            this.updatePagination(loadInfo.currentPage || 1, loadInfo.totalPages);
        }

        // Update properties state and results count
        this.properties = sortedProperties;
        this.updateResultsCount();

        // Emit completion event
        if (this.eventBus) {
            this.eventBus.emit('renderer:properties-displayed', {
                count: sortedProperties.length,
                sorted: this.currentSort,
                isLimited: loadInfo.isLimited || false,
                multipleCities: loadInfo.multipleCities || false,
                cityCount: loadInfo.cityCount || 1,
                limitReason: loadInfo.limitReason
            });
        }

        this.log('Properties displayed successfully');
    }

    /**
     * Show performance message for limited results
     */
    showPerformanceMessage(message, reason) {
        // Remove any existing performance message
        const existingMessage = document.querySelector('.performance-message');
        if (existingMessage) {
            existingMessage.remove();
        }

        // Create performance message element
        const messageElement = document.createElement('div');
        messageElement.className = `performance-message ${reason ? `reason-${reason}` : ''}`;
        
        // Add icon based on reason
        let icon = '📍';
        if (reason === 'multiple_cities') {
            icon = '🏙️';
        } else if (reason === 'zoom_level') {
            icon = '🔍';
        }
        
        messageElement.innerHTML = `
            <div class="performance-message-content">
                <span class="performance-icon">${icon}</span>
                <span class="performance-text">${message}</span>
            </div>
        `;

        // Insert before properties container
        const container = this.container;
        if (container && container.parentNode) {
            container.parentNode.insertBefore(messageElement, container);
        }

        // Auto-hide after delay if it's a zoom message
        if (reason === 'zoom_level') {
            setTimeout(() => {
                if (messageElement.parentNode) {
                    messageElement.classList.add('fade-out');
                    setTimeout(() => messageElement.remove(), 300);
                }
            }, 8000);
        }
    }

    /**
     * Show no results message
     */
    showNoResults() {
        if (!this.container) return;

        // Reset properties state and update count
        this.properties = [];
        this.updateResultsCount();

        const noResults = document.createElement('div');
        noResults.className = 'no-properties-message';
        noResults.innerHTML = `
            <i class="fas fa-search"></i>
            <h3>No Properties Found</h3>
            <p>Try adjusting your search filters</p>
        `;
        
        this.container.appendChild(noResults);
        this.log('Rendered no results state');
    }

    /**
     * Update property statistics display
     */
    updatePropertyStats(count, isLimited) {
        const statsContainer = document.querySelector('.property-stats');
        if (statsContainer) {
            const limitedText = isLimited ? ' (limited for performance)' : '';
            statsContainer.textContent = `Showing ${count} properties${limitedText}`;
        }
    }

    /**
     * Clear the container
     */
    clearContainer() {
        if (this.container) {
            this.container.innerHTML = '';
        }
    }

    /**
     * Update results count display
     */
    updateResultsCount() {
        if (this.resultsCount) {
            this.resultsCount.textContent = this.properties.length.toString();
        }
    }

    /**
     * Render empty state
     */
    renderEmptyState() {
        if (!this.container) return;

        const emptyState = document.createElement('div');
        emptyState.className = 'no-properties-message';
        emptyState.innerHTML = `
            <i class="fas fa-search"></i>
            <h3>No Properties Found</h3>
            <p>Try adjusting your search filters</p>
        `;
        
        this.container.appendChild(emptyState);
        this.log('Rendered empty state');
    }

    /**
     * Sort properties based on sort order and return sorted array
     */
    sortProperties(properties, sortOrder = 'default') {
        if (!properties || !Array.isArray(properties) || properties.length === 0) {
            return [];
        }

        // Create a copy to avoid mutating the original array
        const propertiesCopy = [...properties];

        const sortFunctions = {
            'default': () => 0,
            'price-asc': (a, b) => this.getPrice(a) - this.getPrice(b),
            'price-desc': (a, b) => this.getPrice(b) - this.getPrice(a),
            'size-asc': (a, b) => this.getSize(a) - this.getSize(b),
            'size-desc': (a, b) => this.getSize(b) - this.getSize(a),
            'newest': (a, b) => new Date(b.dateAdded || 0) - new Date(a.dateAdded || 0),
            'oldest': (a, b) => new Date(a.dateAdded || 0) - new Date(b.dateAdded || 0)
        };

        const sortFn = sortFunctions[sortOrder] || sortFunctions['default'];
        propertiesCopy.sort(sortFn);

        this.log(`Sorted ${propertiesCopy.length} properties by:`, sortOrder);
        return propertiesCopy;
    }

    /**
     * Render a single property element
     */
    renderProperty(property, index) {
        try {
            return this.createPropertyCard(property, index);
        } catch (error) {
            this.log('Error creating property card:', error);
            return null;
        }
    }

    /**
     * Create a property card element
     */
    createPropertyCard(property, index = 0) {
        const card = document.createElement('div');
        card.className = 'property-card';
        card.dataset.propertyId = property.id || property.reference;
        
        // Determine layout (alternating or consistent)
        const useAlternatingLayout = this.config.ALTERNATING_LAYOUT !== false;
        if (useAlternatingLayout) {
            card.classList.add(index % 2 === 0 ? 'layout-even' : 'layout-odd');
        }

        // Get property data with fallbacks
        const propertyData = this.extractPropertyData(property);
        
        // Create card HTML
        card.innerHTML = this.createCardHTML(propertyData);
        
        // Add event listeners
        this.attachCardEventListeners(card, property);
        
        return card;
    }

    /**
     * Extract property data with fallbacks
     */
    extractPropertyData(property) {
        return {
            id: property.id || property.reference || '',
            title: property.title || `${property.propertyType || 'Property'} in ${property.location || 'Unknown'}`,
            price: property.price || property.sale_price || 0,
            location: property.location || property.province || 'Location not specified',
            bedrooms: property.bedrooms || property.beds || 0,
            bathrooms: property.bathrooms || property.baths || 0,
            propertySize: property.propertySize || property.built || property.area || 0,
            propertyType: property.propertyType || property.type || 'Property',
            reference: property.reference || property.property_reference || '',
            description: property.description || property.title || '',
            image: this.getPropertyImage(property),
            url: this.getPropertyUrl(property),
            status: this.getPropertyStatus(property),
            features: this.getPropertyFeatures(property)
        };
    }

    /**
     * Get property image with fallback
     */
    getPropertyImage(property) {
        // Try various image properties
        const imageFields = ['image', 'thumbnail', 'pictureUrl', 'picture_url', 'main_image'];
        
        for (const field of imageFields) {
            if (property[field]) {
                return property[field];
            }
        }

        // Check pictures array
        if (property.pictures && Array.isArray(property.pictures) && property.pictures.length > 0) {
            return property.pictures[0].PictureURL || property.pictures[0].url;
        }

        // Return placeholder
        return 'https://via.placeholder.com/400x250/f0f0f0/666666?text=No+Image';
    }

    /**
     * Get property URL
     */
    getPropertyUrl(property) {
        return property.url || 
               property.propertyUrl || 
               property.property_url || 
               `/property/${property.reference || property.id}`;
    }

    /**
     * Get property status
     */
    getPropertyStatus(property) {
        if (property.is_new || property.new) return 'new';
        if (property.is_exclusive || property.exclusive) return 'exclusive';
        if (property.is_reduced || property.reduced) return 'reduced';
        return null;
    }

    /**
     * Get property features array
     */
    getPropertyFeatures(property) {
        if (Array.isArray(property.features)) {
            return property.features;
        }
        
        const features = [];
        
        // Add common features
        if (property.pool || property.has_pool) features.push('Pool');
        if (property.garden || property.has_garden) features.push('Garden');
        if (property.parking || property.has_parking) features.push('Parking');
        if (property.terrace || property.has_terrace) features.push('Terrace');
        if (property.sea_view || property.seaview) features.push('Sea View');
        if (property.mountain_view) features.push('Mountain View');
        
        return features;
    }

    /**
     * Create card HTML structure
     */
    createCardHTML(data) {
        const statusBadge = data.status ? 
            `<div class="property-status status-${data.status}">${data.status.charAt(0).toUpperCase() + data.status.slice(1)}</div>` : '';

        return `
            ${statusBadge}
            <div class="property-image">
                <img src="${data.image}" alt="${data.title}" loading="lazy" 
                     onerror="this.src='https://via.placeholder.com/400x250/f0f0f0/666666?text=No+Image'">
            </div>
            <div class="property-details">
                <div class="property-title-container">
                    <div class="property-title">${data.location}</div>
                    <div class="property-price">${this.formatPrice(data.price)}</div>
                </div>
                <div class="property-description">
                    ${this.truncateText(data.description, 100)}
                </div>
                <div class="property-features">
                    ${this.renderFeatures(data)}
                </div>
                <a href="${data.url}" class="property-link" target="_blank">View Details</a>
            </div>
        `;
    }

    /**
     * Render property features
     */
    renderFeatures(data) {
        const features = [
            {
                value: data.bedrooms,
                label: data.bedrooms === 1 ? 'Bedroom' : 'Bedrooms',
                show: data.bedrooms > 0
            },
            {
                value: data.bathrooms,
                label: data.bathrooms === 1 ? 'Bathroom' : 'Bathrooms',
                show: data.bathrooms > 0
            },
            {
                value: data.propertySize,
                label: 'sq ft',
                show: data.propertySize > 0
            },
            {
                value: data.reference,
                label: 'ref',
                show: !!data.reference
            }
        ];

        return features
            .filter(feature => feature.show)
            .map(feature => `
                <div class="property-feature">
                    <span>${feature.value}</span>
                    <span>${feature.label}</span>
                </div>
            `)
            .join('');
    }

    /**
     * Attach event listeners to property card
     */
    attachCardEventListeners(card, property) {
        // Card click handler (excluding links)
        card.addEventListener('click', (e) => {
            // Don't trigger if clicking on the "View Details" link
            if (e.target.classList.contains('property-link') || 
                e.target.closest('.property-link')) {
                return;
            }
            
            e.preventDefault();
            
            // Remove active class from all cards
            document.querySelectorAll('.property-card').forEach(c => 
                c.classList.remove('active'));
            
            // Add active class to this card
            card.classList.add('active');
            
            // Emit property selection event
            if (this.eventBus) {
                this.eventBus.emit('renderer:property-selected', { 
                    property,
                    card,
                    element: card
                });
            }
            
            this.log('Property card selected:', property.id || property.reference);
        });

        // Link click tracking
        const link = card.querySelector('.property-link');
        if (link) {
            link.addEventListener('click', (e) => {
                if (this.eventBus) {
                    this.eventBus.emit('renderer:property-link-clicked', { 
                        property,
                        url: link.href
                    });
                }
            });
        }
    }

    /**
     * Highlight a specific property card
     */
    highlightProperty(propertyId) {
        // Remove existing highlights
        document.querySelectorAll('.property-card').forEach(card => 
            card.classList.remove('active', 'highlight'));

        // Find and highlight the target card
        const targetCard = document.querySelector(`[data-property-id="${propertyId}"]`);
        if (targetCard) {
            targetCard.classList.add('active', 'highlight');
            
            // Scroll into view
            targetCard.scrollIntoView({ 
                behavior: 'smooth', 
                block: 'center' 
            });
            
            this.log('Highlighted property:', propertyId);
            return targetCard;
        }
        
        return null;
    }

    /**
     * Update a specific property card
     */
    updatePropertyCard(propertyId, newData) {
        const card = document.querySelector(`[data-property-id="${propertyId}"]`);
        if (!card) return null;

        // Find the property in our data
        const propertyIndex = this.properties.findIndex(p => 
            (p.id || p.reference) === propertyId);
        
        if (propertyIndex !== -1) {
            // Update the property data
            this.properties[propertyIndex] = { ...this.properties[propertyIndex], ...newData };
            
            // Re-render the card
            const propertyData = this.extractPropertyData(this.properties[propertyIndex]);
            card.innerHTML = this.createCardHTML(propertyData);
            this.attachCardEventListeners(card, this.properties[propertyIndex]);
            
            this.log('Updated property card:', propertyId);
            return card;
        }
        
        return null;
    }

    /**
     * Add new properties to the list
     */
    addProperties(newProperties, options = {}) {
        const {
            append = true,
            sort = true
        } = options;

        if (append) {
            this.properties.push(...newProperties);
        } else {
            this.properties = [...newProperties];
        }

        if (sort) {
            this.sortProperties();
        }

        this.renderProperties();
        this.updateResultsCount();

        this.log(`Added ${newProperties.length} properties`);
    }

    /**
     * Remove properties from the list
     */
    removeProperties(propertyIds) {
        const idsToRemove = Array.isArray(propertyIds) ? propertyIds : [propertyIds];
        
        this.properties = this.properties.filter(property => 
            !idsToRemove.includes(property.id || property.reference));

        // Remove cards from DOM
        idsToRemove.forEach(id => {
            const card = document.querySelector(`[data-property-id="${id}"]`);
            if (card) {
                card.remove();
            }
        });

        this.updateResultsCount();
        this.log(`Removed ${idsToRemove.length} properties`);
    }

    /**
     * Get price for sorting
     */
    getPrice(property) {
        return parseInt(property.price || property.sale_price || 0);
    }

    /**
     * Get size for sorting
     */
    getSize(property) {
        return parseInt(property.propertySize || property.built || property.area || 0);
    }

    /**
     * Format price for display
     */
    formatPrice(price) {
        if (!price || price === 0) return 'Price on request';
        
        return parseInt(price).toLocaleString('es-ES', {
            style: 'currency',
            currency: 'EUR',
            minimumFractionDigits: 0,
            maximumFractionDigits: 0
        });
    }

    /**
     * Truncate text to specified length
     */
    truncateText(text, maxLength) {
        if (!text || text.length <= maxLength) return text || '';
        return text.substring(0, maxLength) + '...';
    }

    /**
     * Get current properties
     */
    getProperties() {
        return [...this.properties];
    }

    /**
     * Get property count
     */
    getPropertyCount() {
        return this.properties.length;
    }

    /**
     * Clear existing properties from display
     */
    clearProperties() {
        if (this.container) {
            this.container.innerHTML = '';
        }
        
        // Also clear any message containers
        const messageContainer = document.querySelector('.property-message-container');
        if (messageContainer) {
            messageContainer.innerHTML = '';
        }
        
        if (this.eventBus) {
            this.eventBus.emit('renderer:properties-cleared');
        }
        
        this.log('Properties cleared');
    }

    /**
     * Set sort order
     */
    setSortOrder(sortOrder) {
        this.sortOrder = sortOrder;
        
        if (this.sortingDropdown) {
            this.sortingDropdown.value = sortOrder;
        }
        
        this.sortProperties();
        this.renderProperties();
        
        this.log('Sort order set to:', sortOrder);
    }

    /**
     * Get current sort order
     */
    getSortOrder() {
        return this.sortOrder;
    }

    /**
     * Get renderer statistics
     */
    getStats() {
        return {
            propertyCount: this.properties.length,
            sortOrder: this.sortOrder,
            currentPage: this.currentPage,
            itemsPerPage: this.itemsPerPage,
            hasContainer: !!this.container,
            hasSorting: !!this.sortingDropdown
        };
    }

    /**
     * Error handling
     */
    handleError(message, error) {
        console.error(`[PropertyRenderer] ${message}:`, error);
        
        if (this.eventBus) {
            this.eventBus.emit('renderer:error', { message, error });
        }
    }

    /**
     * Logging utility
     */
    log(...args) {
        if (CONFIG.DEBUG.ENABLED && CONFIG.DEBUG.LOG_CATEGORIES.UI) {
            console.log('[PropertyRenderer]', ...args);
        }
    }

    /**
     * Destroy renderer and cleanup
     */
    destroy() {
        // Clear properties
        this.clearProperties();
        
        // Remove event listeners (in a real implementation, we'd track these)
        if (this.sortingDropdown) {
            this.sortingDropdown.removeEventListener('change', () => {});
        }
        
        // Clear references
        this.container = null;
        this.resultsCount = null;
        this.sortingDropdown = null;
        this.properties = [];
        
        this.log('PropertyRenderer destroyed');
    }

    /**
     * Update pagination display (placeholder for future implementation)
     */
    updatePagination(page) {
        // TODO: Implement pagination UI
        this.log('Pagination updated for page:', page);
    }
}

export default PropertyRenderer; 