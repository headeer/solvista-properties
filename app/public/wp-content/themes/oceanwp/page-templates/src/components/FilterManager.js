/**
 * FilterManager - Handles all filter-related functionality
 * Extracted from SearchByMap.setupFilterControls() and filter event handlers
 */

import { CONFIG } from '../core/Config.js';

export class FilterManager {
    constructor(config = {}, eventBus = null) {
        this.config = {
            ...CONFIG.FILTERS,
            ...config
        };
        
        this.eventBus = eventBus;
        
        // Filter state
        this.filters = { ...this.config.DEFAULT_VALUES };
        this.initialized = false;
        
        // DOM element cache
        this.elements = {
            filterToggle: null,
            filterContent: null,
            resetButton: null,
            customSelects: [],
            checkboxGroups: {}
        };
        
        this.log('FilterManager initialized');
    }

    /**
     * Initialize the filter manager
     */
    initialize() {
        try {
            this.log('Initializing FilterManager...');
            
            // Cache DOM elements
            this.cacheElements();
            
            // Setup event listeners
            this.setupEventListeners();
            
            // Initialize filters from URL
            this.loadFiltersFromUrl();
            
            // Update UI to match current filters
            this.updateUI();
            
            this.initialized = true;
            this.log('FilterManager initialized successfully');
            
            if (this.eventBus) {
                this.eventBus.emit('filters:initialized', { filters: this.filters });
            }
            
        } catch (error) {
            this.handleError('Failed to initialize FilterManager', error);
        }
    }

    /**
     * Cache DOM elements for performance
     */
    cacheElements() {
        // Main filter elements
        this.elements.filterToggle = document.querySelector('.filter-toggle');
        this.elements.filterContent = document.querySelector('.filter-content');
        this.elements.resetButton = document.querySelector('.reset-filters');
        
        // Custom select dropdowns
        this.elements.customSelects = Array.from(document.querySelectorAll('.custom-select'));
        
        // Checkbox groups
        this.elements.checkboxGroups = {
            location: Array.from(document.querySelectorAll('input[name="location"]')),
            propertyType: Array.from(document.querySelectorAll('input[name="property_type"]')),
            bedrooms: Array.from(document.querySelectorAll('input[name="bedrooms"]')),
            bathrooms: Array.from(document.querySelectorAll('input[name="bathrooms"]')),
            price: Array.from(document.querySelectorAll('input[name="price"]')),
            maxPrice: Array.from(document.querySelectorAll('input[name="max-price"]')),
            minBuilt: Array.from(document.querySelectorAll('input[name="min-built"]')),
            features: Array.from(document.querySelectorAll('input[name="features"]')),
            sort: Array.from(document.querySelectorAll('input[name="sort"]'))
        };
        
        this.log('Cached DOM elements:', {
            customSelects: this.elements.customSelects.length,
            checkboxGroups: Object.keys(this.elements.checkboxGroups).reduce((acc, key) => {
                acc[key] = this.elements.checkboxGroups[key].length;
                return acc;
            }, {})
        });
    }

    /**
     * Setup all event listeners
     */
    setupEventListeners() {
        // Filter panel toggle
        this.setupFilterToggle();
        
        // Custom select dropdowns
        this.setupCustomSelects();
        
        // Checkbox groups
        this.setupCheckboxGroups();
        
        // Quick filter buttons
        this.setupQuickFilters();
        
        // Reset button
        this.setupResetButton();
        
        // Advanced filters toggle
        this.setupAdvancedFilters();
        
        // Global click handler
        this.setupGlobalClickHandler();
    }

    /**
     * Setup filter panel toggle
     */
    setupFilterToggle() {
        if (!this.elements.filterToggle || !this.elements.filterContent) return;

        this.elements.filterToggle.addEventListener('click', (e) => {
            e.preventDefault();
            e.stopPropagation();
            
            this.elements.filterContent.classList.toggle('active');
            this.elements.filterToggle.classList.toggle('active');
            
            this.log('Filter panel toggled');
        });

        // Prevent filter content clicks from closing panel
        this.elements.filterContent.addEventListener('click', (e) => {
            e.stopPropagation();
        });
    }

    /**
     * Setup custom select dropdowns
     */
    setupCustomSelects() {
        this.elements.customSelects.forEach(select => {
            const header = select.querySelector('.select-header');
            const dropdown = select.querySelector('.select-dropdown');
            const searchBox = select.querySelector('.search-box input');

            if (header && dropdown) {
                // Toggle dropdown on header click
                header.addEventListener('click', (e) => {
                    e.stopPropagation();

                    // Close other dropdowns
                    this.closeOtherSelects(select);

                    // Toggle current dropdown
                    dropdown.classList.toggle('active');
                    select.classList.toggle('open');
                });

                // Prevent dropdown close on content click
                dropdown.addEventListener('click', (e) => {
                    e.stopPropagation();
                });
            }

            // Setup search functionality
            if (searchBox) {
                this.setupSelectSearch(searchBox, select);
            }
        });
    }

    /**
     * Setup search functionality for select dropdowns
     */
    setupSelectSearch(searchBox, select) {
        searchBox.addEventListener('input', (e) => {
            const searchTerm = e.target.value.toLowerCase();
            const options = select.querySelectorAll('.option-group');

            options.forEach(group => {
                const groupHeader = group.querySelector('.group-header');
                const groupItems = group.querySelectorAll('.group-items .checkbox-wrapper-4');
                let hasVisibleItems = false;

                // Check if group header matches search
                const headerText = groupHeader ? groupHeader.textContent.toLowerCase() : '';
                const headerMatches = headerText.includes(searchTerm);
                
                if (groupHeader) {
                    groupHeader.style.display = headerMatches ? 'block' : 'none';
                }

                // Check each item in the group
                groupItems.forEach(item => {
                    const itemText = item.textContent.toLowerCase();
                    const matches = itemText.includes(searchTerm);
                    item.style.display = matches ? 'block' : 'none';
                    if (matches) hasVisibleItems = true;
                });

                // Show/hide group based on matches
                group.style.display = (headerMatches || hasVisibleItems) ? 'block' : 'none';
            });
        });

        // Prevent dropdown close on search input click
        searchBox.addEventListener('click', (e) => {
            e.stopPropagation();
        });
    }

    /**
     * Close other select dropdowns
     */
    closeOtherSelects(currentSelect) {
        this.elements.customSelects.forEach(select => {
            if (select !== currentSelect) {
                const dropdown = select.querySelector('.select-dropdown');
                if (dropdown) {
                    dropdown.classList.remove('active');
                    select.classList.remove('open');
                }
            }
        });
    }

    /**
     * Setup checkbox groups
     */
    setupCheckboxGroups() {
        // Location checkboxes
        this.setupLocationCheckboxes();
        
        // Property type checkboxes
        this.setupPropertyTypeCheckboxes();
        
        // Bedroom checkboxes
        this.setupBedroomCheckboxes();
        
        // Bathroom checkboxes
        this.setupBathroomCheckboxes();
        
        // Price checkboxes
        this.setupPriceCheckboxes();
        
        // Max price checkboxes
        this.setupMaxPriceCheckboxes();
        
        // Min built size checkboxes
        this.setupMinBuiltCheckboxes();
        
        // Features checkboxes
        this.setupFeaturesCheckboxes();
        
        // Sort checkboxes
        this.setupSortCheckboxes();
    }

    /**
     * Setup location checkboxes
     */
    setupLocationCheckboxes() {
        this.elements.checkboxGroups.location.forEach(checkbox => {
            checkbox.addEventListener('change', (e) => {
                this.log('Location checkbox changed:', {
                    id: checkbox.id,
                    value: checkbox.value,
                    checked: checkbox.checked
                });

                // Reset URL flag for map movement
                this.resetUrlLocationFlag();

                if (checkbox.id === 'location-all') {
                    // Handle "All" checkbox
                    const isChecked = checkbox.checked;
                    this.elements.checkboxGroups.location.forEach(cb => {
                        if (cb.id !== 'location-all') {
                            cb.checked = isChecked;
                        }
                    });
                    this.updateFilters({ location: 'Málaga' });
                } else {
                    // Handle specific location
                    const allCheckbox = document.getElementById('location-all');
                    if (allCheckbox) {
                        allCheckbox.checked = false;
                    }
                    
                    // Allow multiple locations to be selected
                    const selectedLocations = [];
                    this.elements.checkboxGroups.location.forEach(cb => {
                        if (cb.checked && cb.id !== 'location-all') {
                            selectedLocations.push(cb.value);
                        }
                    });
                    
                    // Update filters based on selection count
                    if (selectedLocations.length === 0) {
                        // If nothing selected, default to Málaga
                        const malagaCheckbox = document.querySelector('input[name="location"][value="Málaga"]');
                        if (malagaCheckbox) {
                            malagaCheckbox.checked = true;
                        }
                        this.updateFilters({ location: 'Málaga' });
                    } else if (selectedLocations.length === 1) {
                        // Single location selected
                        this.updateFilters({ location: selectedLocations[0] });
                    } else {
                        // Multiple locations selected
                        this.updateFilters({ 
                            location: selectedLocations,
                            _multipleCities: true,
                            _cityCount: selectedLocations.length
                        });
                    }
                }
                
                this.updateSelectedText('location');
            });
        });
    }

    /**
     * Setup property type checkboxes
     */
    setupPropertyTypeCheckboxes() {
        this.elements.checkboxGroups.propertyType.forEach(checkbox => {
            checkbox.addEventListener('change', (e) => {
                if (checkbox.id === 'property_type-all') {
                    // Handle "All" checkbox
                    const isChecked = checkbox.checked;
                    this.elements.checkboxGroups.propertyType.forEach(cb => {
                        if (cb.id !== 'property_type-all') {
                            cb.checked = isChecked;
                        }
                    });
                    this.updateFilters({ propertyType: '' });
                } else {
                    // Handle specific property type
                    const allCheckbox = document.getElementById('property_type-all');
                    if (allCheckbox) {
                        allCheckbox.checked = false;
                    }
                    
                    const selectedTypes = this.getSelectedValues('propertyType');
                    this.updateFilters({ propertyType: selectedTypes });
                }
                
                this.updateSelectedText('property_type');
            });
        });
    }

    /**
     * Setup bedroom checkboxes
     */
    setupBedroomCheckboxes() {
        this.elements.checkboxGroups.bedrooms.forEach(checkbox => {
            checkbox.addEventListener('change', (e) => {
                if (checkbox.id === 'bedrooms-all') {
                    const isChecked = checkbox.checked;
                    this.elements.checkboxGroups.bedrooms.forEach(cb => {
                        if (cb.id !== 'bedrooms-all') {
                            cb.checked = isChecked;
                        }
                    });
                    this.updateFilters({ bedrooms: 0 });
                } else {
                    const allCheckbox = document.getElementById('bedrooms-all');
                    if (allCheckbox) {
                        allCheckbox.checked = false;
                    }
                    
                    const selectedBedrooms = this.getSelectedValues('bedrooms', parseInt);
                    this.updateFilters({ bedrooms: selectedBedrooms });
                }
                
                this.updateSelectedText('bedrooms');
            });
        });
    }

    /**
     * Setup bathroom checkboxes
     */
    setupBathroomCheckboxes() {
        this.elements.checkboxGroups.bathrooms.forEach(checkbox => {
            checkbox.addEventListener('change', (e) => {
                if (checkbox.id === 'bathrooms-all') {
                    const isChecked = checkbox.checked;
                    this.elements.checkboxGroups.bathrooms.forEach(cb => {
                        if (cb.id !== 'bathrooms-all') {
                            cb.checked = isChecked;
                        }
                    });
                    this.updateFilters({ bathrooms: 0 });
                } else {
                    const allCheckbox = document.getElementById('bathrooms-all');
                    if (allCheckbox) {
                        allCheckbox.checked = false;
                    }
                    
                    const selectedBathrooms = this.getSelectedValues('bathrooms', parseInt);
                    this.updateFilters({ bathrooms: selectedBathrooms });
                }
                
                this.updateSelectedText('bathrooms');
            });
        });
    }

    /**
     * Setup price checkboxes
     */
    setupPriceCheckboxes() {
        this.elements.checkboxGroups.price.forEach(checkbox => {
            checkbox.addEventListener('change', (e) => {
                if (checkbox.id === 'price-all') {
                    const isChecked = checkbox.checked;
                    this.elements.checkboxGroups.price.forEach(cb => {
                        if (cb.id !== 'price-all') {
                            cb.checked = isChecked;
                        }
                    });
                    this.updateFilters({ minPrice: 0, maxPrice: 0 });
                } else {
                    const allCheckbox = document.getElementById('price-all');
                    if (allCheckbox) {
                        allCheckbox.checked = false;
                    }
                    
                    // Parse price range from value (e.g., "100000-500000")
                    const priceRange = checkbox.value.split('-');
                    if (priceRange.length === 2) {
                        this.updateFilters({
                            minPrice: parseInt(priceRange[0]),
                            maxPrice: parseInt(priceRange[1])
                        });
                    }
                }
                
                this.updateSelectedText('price');
            });
        });
    }

    /**
     * Setup max price checkboxes (single selection)
     */
    setupMaxPriceCheckboxes() {
        this.elements.checkboxGroups.maxPrice.forEach(checkbox => {
            checkbox.addEventListener('change', (e) => {
                // Uncheck other max price checkboxes (single selection)
                this.elements.checkboxGroups.maxPrice.forEach(cb => {
                    if (cb !== checkbox) {
                        cb.checked = false;
                    }
                });
                
                const value = checkbox.value;
                this.updateFilters({ 
                    maxPrice: value === 'any' ? 0 : parseInt(value) 
                });
                
                // Update dropdown text
                this.updateSelectDropdownText(checkbox, 'Choose price to');
            });
        });
    }

    /**
     * Setup min built size checkboxes (single selection)
     */
    setupMinBuiltCheckboxes() {
        this.elements.checkboxGroups.minBuilt.forEach(checkbox => {
            checkbox.addEventListener('change', (e) => {
                // Uncheck other min built checkboxes (single selection)
                this.elements.checkboxGroups.minBuilt.forEach(cb => {
                    if (cb !== checkbox) {
                        cb.checked = false;
                    }
                });
                
                const value = checkbox.value;
                this.updateFilters({ 
                    minBuilt: value === 'any' ? 0 : parseInt(value) 
                });
                
                // Update dropdown text
                this.updateSelectDropdownText(checkbox, 'Choose size');
            });
        });
    }

    /**
     * Setup features checkboxes
     */
    setupFeaturesCheckboxes() {
        this.elements.checkboxGroups.features.forEach(checkbox => {
            checkbox.addEventListener('change', (e) => {
                const selectedFeatures = this.getSelectedValues('features');
                this.updateFilters({ 
                    features: selectedFeatures.join(',') 
                });
            });
        });
    }

    /**
     * Setup sort checkboxes (single selection)
     */
    setupSortCheckboxes() {
        this.elements.checkboxGroups.sort.forEach(checkbox => {
            checkbox.addEventListener('change', (e) => {
                // Uncheck other sort checkboxes (single selection)
                this.elements.checkboxGroups.sort.forEach(cb => {
                    if (cb !== checkbox) {
                        cb.checked = false;
                    }
                });
                
                this.updateFilters({ sortOrder: checkbox.value });
                
                // Update dropdown text
                this.updateSelectDropdownText(checkbox, 'Choose sorting');
                
                // Sort is a display-only change, emit separate event
                if (this.eventBus) {
                    this.eventBus.emit('filters:sort-changed', { 
                        sortOrder: checkbox.value 
                    });
                }
            });
        });
    }

    /**
     * Setup quick filter buttons
     */
    setupQuickFilters() {
        const quickFilterButtons = document.querySelectorAll('.quick-filter-button');
        
        quickFilterButtons.forEach(button => {
            button.addEventListener('click', () => {
                const filterType = button.dataset.filter;
                button.classList.toggle('active');
                
                const isActive = button.classList.contains('active');
                const filterUpdate = {};
                
                // Map filter types to filter properties
                switch (filterType) {
                    case 'new-development':
                        filterUpdate.new = isActive;
                        break;
                    case 'frontline-beach':
                    case 'beachfront':
                        filterUpdate.beach = isActive;
                        break;
                    case 'frontline-golf':
                    case 'golf':
                        filterUpdate.golf = isActive;
                        break;
                    case 'exclusive-offers':
                    case 'luxury':
                        filterUpdate.exclusive = isActive;
                        break;
                    case 'modern':
                        filterUpdate.modern = isActive;
                        break;
                    case 'sea-view':
                        filterUpdate.seaview = isActive;
                        break;
                    case 'investment':
                        filterUpdate.investment = isActive;
                        break;
                }
                
                this.updateFilters(filterUpdate);
                this.log('Quick filter toggled:', filterType, isActive);
            });
        });
    }

    /**
     * Setup reset button
     */
    setupResetButton() {
        if (!this.elements.resetButton) return;

        this.elements.resetButton.addEventListener('click', (e) => {
            e.preventDefault();
            this.resetAllFilters();
        });
    }

    /**
     * Setup advanced filters toggle
     */
    setupAdvancedFilters() {
        const toggleBtn = document.querySelector('.toggle-advanced-filters');
        const container = document.querySelector('.advanced-filters-container');
        
        if (toggleBtn && container) {
            toggleBtn.addEventListener('click', () => {
                const isHidden = container.style.display === 'none';
                container.style.display = isHidden ? 'block' : 'none';
                
                // Update button text
                const buttonText = toggleBtn.querySelector('span');
                if (buttonText) {
                    buttonText.textContent = isHidden ? 'Hide Advanced Filters' : 'Advanced Filters';
                }
            });
        }
    }

    /**
     * Setup global click handler
     */
    setupGlobalClickHandler() {
        document.addEventListener('click', (e) => {
            // Close filter panel when clicking outside
            if (this.elements.filterContent && 
                !this.elements.filterContent.contains(e.target) && 
                !this.elements.filterToggle?.contains(e.target)) {
                this.elements.filterContent.classList.remove('active');
                this.elements.filterToggle?.classList.remove('active');
            }

            // Close all select dropdowns when clicking outside
            this.elements.customSelects.forEach(select => {
                if (!select.contains(e.target)) {
                    const dropdown = select.querySelector('.select-dropdown');
                    if (dropdown) {
                        dropdown.classList.remove('active');
                        select.classList.remove('open');
                    }
                }
            });
        });
    }

    /**
     * Update filters and emit events
     */
    updateFilters(newFilters) {
        const oldFilters = { ...this.filters };
        
        // Update filters
        Object.assign(this.filters, newFilters);
        
        this.log('Filters updated:', newFilters);
        
        // Emit events
        if (this.eventBus) {
            this.eventBus.emit('filters:changed', { 
                filters: this.filters,
                changes: newFilters,
                oldFilters
            });
        }
    }

    /**
     * Reset all filters to defaults
     */
    resetAllFilters() {
        this.log('Resetting all filters');
        
        // Reset filters to defaults
        this.filters = { ...this.config.DEFAULT_VALUES };
        
        // Reset UI elements
        this.resetUI();
        
        // Emit reset event
        if (this.eventBus) {
            this.eventBus.emit('filters:reset', { 
                filters: this.filters 
            });
        }
    }

    /**
     * Reset UI elements to default state
     */
    resetUI() {
        // Reset all checkboxes
        document.querySelectorAll('input[type="checkbox"]').forEach(checkbox => {
            checkbox.checked = false;
        });

        // Reset select dropdown texts
        document.querySelectorAll('.custom-select .selected-text').forEach(text => {
            const select = text.closest('.custom-select');
            const filterType = select?.dataset.filter;
            text.textContent = filterType ? `Choose ${filterType}` : 'Choose option';
        });

        // Reset quick filter buttons
        document.querySelectorAll('.quick-filter-button').forEach(button => {
            button.classList.remove('active');
        });

        this.log('UI reset to default state');
    }

    /**
     * Load filters from URL parameters
     */
    loadFiltersFromUrl() {
        const urlParams = new URLSearchParams(window.location.search);
        const urlFilters = {};

        // Location
        if (urlParams.has('Location')) {
            const locationValue = urlParams.get('Location');
            const locations = locationValue.split(',').map(loc => decodeURIComponent(loc.trim()));
            urlFilters.location = locations.length === 1 ? locations[0] : locations;
        }

        // Property type
        if (urlParams.has('PropertyType')) {
            const propertyTypes = urlParams.get('PropertyType').split(',').map(type => type.trim());
            urlFilters.propertyType = propertyTypes.length === 1 ? propertyTypes[0] : propertyTypes;
        }

        // Price filters
        if (urlParams.has('PMin')) {
            urlFilters.minPrice = parseInt(urlParams.get('PMin')) || 0;
        }
        if (urlParams.has('PMax')) {
            urlFilters.maxPrice = parseInt(urlParams.get('PMax')) || 0;
        }

        // Size filters
        if (urlParams.has('MinSize')) {
            urlFilters.minSize = parseInt(urlParams.get('MinSize')) || 0;
        }
        if (urlParams.has('MaxSize')) {
            urlFilters.maxSize = parseInt(urlParams.get('MaxSize')) || 0;
        }

        // Room filters
        if (urlParams.has('Beds')) {
            const bedrooms = urlParams.get('Beds').split(',').map(bed => parseInt(bed.trim()));
            urlFilters.bedrooms = bedrooms.length === 1 ? bedrooms[0] : bedrooms;
        }
        if (urlParams.has('Baths')) {
            const bathrooms = urlParams.get('Baths').split(',').map(bath => parseInt(bath.trim()));
            urlFilters.bathrooms = bathrooms.length === 1 ? bathrooms[0] : bathrooms;
        }

        // Quick filters
        if (urlParams.has('beach')) urlFilters.beach = true;
        if (urlParams.has('golf')) urlFilters.golf = true;
        if (urlParams.has('exclusive')) urlFilters.exclusive = true;
        if (urlParams.has('modern')) urlFilters.modern = true;
        if (urlParams.has('new')) urlFilters.new = true;
        if (urlParams.has('seaview')) urlFilters.seaview = true;
        if (urlParams.has('investment')) urlFilters.investment = true;

        // Features
        if (urlParams.has('features')) {
            urlFilters.features = urlParams.get('features');
        }

        // Sort order
        if (urlParams.has('sort')) {
            urlFilters.sortOrder = urlParams.get('sort');
        }

        // Reference
        if (urlParams.has('rsoref') || urlParams.has('reference')) {
            urlFilters.reference = urlParams.get('rsoref') || urlParams.get('reference');
        }

        // Advanced filters (prefixed with filter_)
        for (const [key, value] of urlParams.entries()) {
            if (key.startsWith('filter_')) {
                const filterType = key.replace('filter_', '');
                if (!urlFilters.advanced) urlFilters.advanced = {};
                urlFilters.advanced[filterType] = value.split(',').map(v => v.trim());
            }
        }

        if (Object.keys(urlFilters).length > 0) {
            Object.assign(this.filters, urlFilters);
            this.log('Loaded filters from URL:', urlFilters);
        }
    }

    /**
     * Update UI to match current filters
     */
    updateUI() {
        this.updateCheckboxesFromFilters();
        this.updateQuickFiltersFromFilters();
        this.updateSelectTexts();
    }

    /**
     * Update checkboxes based on current filters
     */
    updateCheckboxesFromFilters() {
        // Location checkboxes
        if (this.filters.location) {
            const location = Array.isArray(this.filters.location) ? 
                this.filters.location[0] : this.filters.location;
            
            const locationCheckbox = document.querySelector(`input[name="location"][value="${location}"]`);
            if (locationCheckbox) {
                locationCheckbox.checked = true;
                
                // Uncheck "All" and other location checkboxes
                this.elements.checkboxGroups.location.forEach(cb => {
                    if (cb !== locationCheckbox) {
                        cb.checked = false;
                    }
                });
            }
        }

        // Property type checkboxes
        if (this.filters.propertyType) {
            const propertyTypes = Array.isArray(this.filters.propertyType) ? 
                this.filters.propertyType : [this.filters.propertyType];
            
            this.elements.checkboxGroups.propertyType.forEach(cb => {
                cb.checked = propertyTypes.includes(cb.value);
            });
        }

        // Room filters
        if (this.filters.bedrooms) {
            const bedrooms = Array.isArray(this.filters.bedrooms) ? 
                this.filters.bedrooms : [this.filters.bedrooms];
            
            this.elements.checkboxGroups.bedrooms.forEach(cb => {
                cb.checked = bedrooms.includes(parseInt(cb.value));
            });
        }

        if (this.filters.bathrooms) {
            const bathrooms = Array.isArray(this.filters.bathrooms) ? 
                this.filters.bathrooms : [this.filters.bathrooms];
            
            this.elements.checkboxGroups.bathrooms.forEach(cb => {
                cb.checked = bathrooms.includes(parseInt(cb.value));
            });
        }

        // Max price
        if (this.filters.maxPrice > 0) {
            this.elements.checkboxGroups.maxPrice.forEach(cb => {
                cb.checked = cb.value === this.filters.maxPrice.toString();
            });
        }

        // Features
        if (this.filters.features) {
            const features = this.filters.features.split(',');
            this.elements.checkboxGroups.features.forEach(cb => {
                cb.checked = features.includes(cb.value);
            });
        }

        // Sort order
        if (this.filters.sortOrder) {
            this.elements.checkboxGroups.sort.forEach(cb => {
                cb.checked = cb.value === this.filters.sortOrder;
            });
        }
    }

    /**
     * Update quick filter buttons based on current filters
     */
    updateQuickFiltersFromFilters() {
        const quickFilterButtons = document.querySelectorAll('.quick-filter-button');
        
        quickFilterButtons.forEach(button => {
            const filterType = button.dataset.filter;
            let isActive = false;
            
            switch (filterType) {
                case 'new-development':
                    isActive = !!this.filters.new;
                    break;
                case 'frontline-beach':
                case 'beachfront':
                    isActive = !!this.filters.beach;
                    break;
                case 'frontline-golf':
                case 'golf':
                    isActive = !!this.filters.golf;
                    break;
                case 'exclusive-offers':
                case 'luxury':
                    isActive = !!this.filters.exclusive;
                    break;
                case 'modern':
                    isActive = !!this.filters.modern;
                    break;
                case 'sea-view':
                    isActive = !!this.filters.seaview;
                    break;
                case 'investment':
                    isActive = !!this.filters.investment;
                    break;
            }
            
            button.classList.toggle('active', isActive);
        });
    }

    /**
     * Update selected text for all dropdowns
     */
    updateSelectTexts() {
        const filterTypes = ['location', 'property_type', 'bedrooms', 'bathrooms', 'price'];
        
        filterTypes.forEach(filterType => {
            this.updateSelectedText(filterType);
        });
    }

    /**
     * Update selected text for a specific filter dropdown
     */
    updateSelectedText(filterType) {
        const select = document.querySelector(`.${filterType}-filter`);
        if (!select) return;

        const selectedText = select.querySelector('.selected-text');
        if (!selectedText) return;

        let selectedOptions = [];
        let selectedCheckboxes = [];

        if (filterType === 'location') {
            // Handle location filter specially
            selectedCheckboxes = this.elements.checkboxGroups.location.filter(cb => 
                cb.checked && cb.id !== 'location-all'
            );
            selectedOptions = selectedCheckboxes.map(cb => cb.value);
        } else {
            // Handle other filters
            const dropdown = select.querySelector('.select-dropdown');
            if (dropdown) {
                selectedCheckboxes = Array.from(dropdown.querySelectorAll('input[type="checkbox"]:checked'));
                selectedOptions = selectedCheckboxes.map(cb => cb.value).filter(value => value !== 'all');
            }
        }

        // Update display text
        if (selectedOptions.length === 0) {
            selectedText.textContent = filterType === 'location' ? 'Choose location' : `Choose ${filterType}`;
            selectedText.removeAttribute('data-count');
        } else if (selectedOptions.length === 1) {
            const label = selectedCheckboxes[0].nextElementSibling?.querySelector('span');
            selectedText.textContent = label ? label.textContent : selectedOptions[0];
            selectedText.removeAttribute('data-count');
        } else {
            selectedText.textContent = `${selectedOptions.length} selected`;
            selectedText.setAttribute('data-count', selectedOptions.length);
        }

        this.log(`Updated ${filterType} selected text:`, selectedText.textContent);
    }

    /**
     * Update dropdown text for single selection filters
     */
    updateSelectDropdownText(checkbox, defaultText) {
        const selectHeader = checkbox.closest('.custom-select')?.querySelector('.selected-text');
        if (selectHeader) {
            const label = checkbox.nextElementSibling?.querySelector('span');
            selectHeader.textContent = label ? label.textContent : defaultText;
        }
    }

    /**
     * Get selected values for a checkbox group
     */
    getSelectedValues(groupName, transformer = null) {
        const checkboxes = this.elements.checkboxGroups[groupName] || [];
        return checkboxes
            .filter(cb => cb.checked && !cb.id.includes('-all'))
            .map(cb => transformer ? transformer(cb.value) : cb.value);
    }

    /**
     * Reset URL location flag (for map movement)
     */
    resetUrlLocationFlag() {
        // Communicate with main app to reset URL flag
        if (this.eventBus) {
            this.eventBus.emit('filters:url-location-reset');
        }
    }

    /**
     * Get current filters
     */
    getFilters() {
        return { ...this.filters };
    }

    /**
     * Set filters programmatically
     */
    setFilters(newFilters) {
        this.filters = { ...this.config.DEFAULT_VALUES, ...newFilters };
        this.updateUI();
        
        if (this.eventBus) {
            this.eventBus.emit('filters:changed', { 
                filters: this.filters,
                changes: newFilters
            });
        }
    }

    /**
     * Get filter statistics
     */
    getStats() {
        const activeFilters = Object.keys(this.filters).filter(key => {
            const value = this.filters[key];
            if (key === 'advanced') {
                return value && Object.keys(value).length > 0;
            }
            return value && value !== 0 && value !== '' && value !== false;
        });

        return {
            initialized: this.initialized,
            totalFilters: Object.keys(this.filters).length,
            activeFilters: activeFilters.length,
            activeFilterNames: activeFilters,
            currentFilters: this.filters
        };
    }

    /**
     * Error handling
     */
    handleError(message, error) {
        console.error(`[FilterManager] ${message}:`, error);
        
        if (this.eventBus) {
            this.eventBus.emit('filters:error', { message, error });
        }
    }

    /**
     * Logging utility
     */
    log(...args) {
        if (CONFIG.DEBUG.ENABLED && CONFIG.DEBUG.LOG_CATEGORIES.FILTERS) {
            console.log('[FilterManager]', ...args);
        }
    }

    /**
     * Destroy filter manager and cleanup
     */
    destroy() {
        // Remove event listeners would be complex here since we have many
        // In a real implementation, we'd track all listeners for cleanup
        
        // Reset state
        this.filters = { ...this.config.DEFAULT_VALUES };
        this.initialized = false;
        this.elements = {
            filterToggle: null,
            filterContent: null,
            resetButton: null,
            customSelects: [],
            checkboxGroups: {}
        };

        this.log('FilterManager destroyed');
    }

    /**
     * Apply filters to UI elements
     * @param {Object} filters - Filter values to apply
     */
    applyFiltersToUI(filters) {
        try {
            this.log('Applying filters to UI:', filters);
            
            // Apply location filter
            if (filters.location) {
                // Handle single location
                if (typeof filters.location === 'string') {
                    const locationCheckbox = document.querySelector(`input[name="location"][value="${filters.location}"]`);
                    if (locationCheckbox) {
                        locationCheckbox.checked = true;
                    }
                    
                    // Update dropdown if exists
                    const locationDropdown = document.querySelector('.location-filter');
                    if (locationDropdown) {
                        locationDropdown.value = filters.location;
                    }
                }
                // Handle multiple locations
                else if (Array.isArray(filters.location)) {
                    filters.location.forEach(location => {
                        const locationCheckbox = document.querySelector(`input[name="location"][value="${location}"]`);
                        if (locationCheckbox) {
                            locationCheckbox.checked = true;
                        }
                    });
                }
            }
            
            // Apply price filters
            if (filters.minPrice > 0) {
                const minPriceSelect = document.querySelector('.minprice-filter');
                if (minPriceSelect) {
                    minPriceSelect.value = filters.minPrice;
                }
            }
            
            if (filters.maxPrice > 0) {
                const maxPriceSelect = document.querySelector('.maxprice-filter');
                if (maxPriceSelect) {
                    maxPriceSelect.value = filters.maxPrice;
                }
            }
            
            // Apply other filters...
            // (Add more filter applications as needed)
            
            // Update selected text displays
            this.updateSelectedText('location');
            this.updateSelectedText('minprice');
            this.updateSelectedText('maxprice');
            
            this.log('Filters applied to UI successfully');
            
        } catch (error) {
            this.log('Error applying filters to UI:', error);
        }
    }

    /**
     * Get current filters from UI
     * @returns {Object} - Current filter values
     */
    getCurrentFilters() {
        const filters = {};
        
        try {
            // Get location filters
            const selectedLocations = [];
            this.elements.checkboxGroups.location.forEach(checkbox => {
                if (checkbox.checked && checkbox.id !== 'location-all') {
                    selectedLocations.push(checkbox.value);
                }
            });
            
            if (selectedLocations.length === 1) {
                filters.location = selectedLocations[0];
            } else if (selectedLocations.length > 1) {
                filters.location = selectedLocations;
                filters._multipleCities = true;
                filters._cityCount = selectedLocations.length;
            }
            
            // Get price filters
            const minPriceSelect = document.querySelector('.minprice-filter');
            if (minPriceSelect && minPriceSelect.value) {
                filters.minPrice = parseInt(minPriceSelect.value) || 0;
            }
            
            const maxPriceSelect = document.querySelector('.maxprice-filter');
            if (maxPriceSelect && maxPriceSelect.value) {
                filters.maxPrice = parseInt(maxPriceSelect.value) || 0;
            }
            
            // Add other filters as needed...
            
            return filters;
            
        } catch (error) {
            this.log('Error getting current filters:', error);
            return {};
        }
    }
}

export default FilterManager; 