/**
 * PropertySearchApp - Main application controller
 * Orchestrates all modules and manages the overall application lifecycle
 */

import { CONFIG } from './Config.js';
import { EventBus, EVENTS } from './EventBus.js';
import { PropertyApiService } from '../services/PropertyApiService.js';
import { UrlService } from '../services/UrlService.js';
import { PropertyCacheService } from '../services/PropertyCacheService.js';
import { MapController } from '../components/MapController.js';
import { FilterManager } from '../components/FilterManager.js';
import { PropertyRenderer } from '../components/PropertyRenderer.js';
import { LoadingManager } from '../components/LoadingManager.js';
import { UIInteractionManager } from '../components/UIInteractionManager.js';
import { PerformanceOptimizer } from '../utils/PerformanceOptimizer.js';

export class PropertySearchApp {
    constructor(config = {}) {
        // Merge user config with defaults
        this.config = {
            ...CONFIG,
            ...config
        };

        // Initialize event bus
        this.eventBus = new EventBus();
        
        // Enable debug mode if configured
        if (this.config.DEBUG.ENABLED) {
            this.eventBus.enableDebug();
        }

        // Application state
        this.state = {
            initialized: false,
            loading: false,
            error: null,
            currentPage: 1,
            totalPages: 1,
            properties: [],
            filters: { ...this.config.FILTERS.DEFAULT_VALUES }
        };

        // Module instances (will be initialized later)
        this.modules = {
            mapController: null,
            filterManager: null,
            propertyService: null,
            propertyRenderer: null,
            urlService: null,
            cacheService: null,
            loadingManager: null,
            uiInteractionManager: null,
            performanceOptimizer: null
        };

        // Store instance globally for backward compatibility
        window.propertySearchApp = this;
    }

    /**
     * Initialize the application
     */
    async initialize() {
        try {
            this.log('Initializing Property Search Application...');
            
            // Set loading state
            this.setState({ loading: true });
            this.eventBus.emit(EVENTS.UI_LOADING_START, { message: 'Initializing...' });

            // Load required scripts
            await this.loadDependencies();

            // Initialize modules in order
            await this.initializeModules();

            // Setup event listeners
            this.setupEventListeners();

            // Load initial data
            await this.loadInitialData();

            // Mark as initialized
            this.setState({ 
                initialized: true, 
                loading: false 
            });

            this.eventBus.emit(EVENTS.SYSTEM_READY);
            this.eventBus.emit(EVENTS.UI_LOADING_END);
            
            this.log('Application initialized successfully');

        } catch (error) {
            this.setState({ 
                initialized: false, 
                loading: false,
                error: error
            });
            this.handleError('Failed to initialize application', error);
            throw error; // Re-throw to ensure calling code knows initialization failed
        }
    }

    /**
     * Load external dependencies (Leaflet, etc.)
     */
    async loadDependencies() {
        return new Promise((resolve, reject) => {
            // Check if Leaflet is already loaded
            if (typeof L !== 'undefined') {
                this.log('Leaflet already loaded, skipping dependency loading');
                resolve();
                return;
            }

            this.log('Leaflet not found, loading dependencies...');
            
            // Since Leaflet should be loaded by the PHP template, 
            // let's wait a bit and check again
            setTimeout(() => {
                if (typeof L !== 'undefined') {
                    this.log('Leaflet detected after delay');
                    resolve();
                } else {
                    this.log('Leaflet still not found, initialization may fail');
                    reject(new Error('Leaflet library not available'));
                }
            }, 1000);
        });
    }

    /**
     * Initialize all modules
     */
    async initializeModules() {
        this.log('Initializing modules...');

        // Initialize URL service first (needed for initial state)
        this.modules.urlService = new UrlService(this.config.FILTERS);
        this.state.filters = this.modules.urlService.getFiltersFromUrl();
        this.log('URL service initialized, initial filters:', this.state.filters);

        // Initialize cache service
        this.modules.cacheService = new PropertyCacheService(this.config.PERFORMANCE);
        this.modules.cacheService.startAutoCleanup();
        this.log('Cache service initialized');

        // Initialize property API service
        this.modules.propertyService = new PropertyApiService(this.config.API);
        this.log('Property API service initialized');

        // Initialize map controller
        this.modules.mapController = new MapController(this.config.MAP, this.eventBus);
        await this.modules.mapController.initialize();
        this.log('Map controller initialized');

        // Initialize filter manager
        this.modules.filterManager = new FilterManager(this.config.FILTERS, this.eventBus);
        this.modules.filterManager.initialize();
        this.log('Filter manager initialized');

        // Initialize property renderer
        this.modules.propertyRenderer = new PropertyRenderer(this.config.UI, this.eventBus);
        this.modules.propertyRenderer.initialize();
        this.log('Property renderer initialized');

        // Initialize loading manager
        this.modules.loadingManager = new LoadingManager(this.config.LOADING, this.eventBus);
        this.modules.loadingManager.initialize();
        this.log('Loading manager initialized');

        // Initialize UI interaction manager
        this.modules.uiInteractionManager = new UIInteractionManager(this.config.UI, this.eventBus);
        this.modules.uiInteractionManager.initialize();
        this.log('UI Interaction manager initialized');

        // Initialize performance optimizer
        this.modules.performanceOptimizer = new PerformanceOptimizer(this.config.PERFORMANCE);
        this.modules.performanceOptimizer.initialize();
        this.log('Performance optimizer initialized');

        this.log('All modules initialized');
    }

    /**
     * Setup event listeners for all modules
     */
    setupEventListeners() {
        // Property and map events
        this.eventBus.on('map:visible-cities-changed', this.handleVisibleCitiesChanged.bind(this));
        this.eventBus.on('map:marker-clicked', this.handleMapMarkerClicked.bind(this));
        this.eventBus.on('map:error', this.handleMapError.bind(this));
        this.eventBus.on('map:zoom-threshold-crossed', this.handleZoomThresholdCrossed.bind(this));
        this.eventBus.on('map:high-zoom-changed', this.handleHighZoomChanged.bind(this));
        this.eventBus.on('map:no-cities-visible', this.handleNoCitiesVisible.bind(this));
        this.eventBus.on('map:zoom-too-low', this.handleZoomTooLow.bind(this));

        // Filter events
        this.eventBus.on('filters:changed', this.handleFiltersChanged.bind(this));
        this.eventBus.on('filters:reset', this.handleFiltersReset.bind(this));
        this.eventBus.on('filters:url-location-reset', this.handleUrlLocationReset.bind(this));

        // Renderer events
        this.eventBus.on('renderer:property-selected', this.handlePropertySelected.bind(this));
        this.eventBus.on('renderer:sort-changed', this.handleSortChanged.bind(this));

        // Error events
        this.eventBus.on('cache:error', this.handleCacheError.bind(this));
        this.eventBus.on('api:error', this.handleApiError.bind(this));
        this.eventBus.on('url:error', this.handleUrlError.bind(this));

        // Legacy compatibility events
        this.eventBus.on('map:moved', this.handleMapMoved.bind(this));
        this.eventBus.on('map:bounds-changed', this.handleMapBoundsChanged.bind(this));
        this.eventBus.on('filters:reset', this.handleFiltersReset.bind(this));
        this.eventBus.on('property:selected', this.handlePropertySelected.bind(this));
    }

    /**
     * Load initial data
     */
    async loadInitialData() {
        try {
            this.log('Loading initial data...');
            
            // Load filters from URL first
            let initialFilters = {};
            if (this.modules.urlService) {
                initialFilters = this.modules.urlService.getFiltersFromUrl();
                this.log('Filters loaded from URL:', initialFilters);
            }
            
            // Apply default values for missing filters
            const defaultFilters = { ...CONFIG.FILTERS.DEFAULT_VALUES };
            const mergedFilters = { ...defaultFilters, ...initialFilters };
            
            // Ensure we always have a location
            if (!mergedFilters.location || mergedFilters.location === '') {
                mergedFilters.location = 'Málaga';
                this.log('No location specified, defaulting to Málaga');
            }
            
            // Update state with merged filters
            this.setState({ filters: mergedFilters });
            
            // Apply filters to UI
            if (this.modules.filterManager) {
                this.modules.filterManager.applyFiltersToUI(mergedFilters);
            }
            
            // Load initial properties
            await this.loadProperties();
            
        } catch (error) {
            this.handleError('Failed to load initial data', error);
        }
    }

    /**
     * Load properties with current filters - Enhanced with progressive loading
     */
    async loadProperties(page = 1) {
        console.log('🔍 DEBUG PropertySearchApp.loadProperties called with page:', page);
        console.log('🔍 DEBUG Current state:', this.state);
        console.log('🔍 DEBUG Available modules:', Object.keys(this.modules));
        
        try {
            // Start performance timing
            const startTime = Date.now();
            if (this.modules.performanceOptimizer) {
                this.modules.performanceOptimizer.startTiming('loadProperties');
            }

            this.setState({ loading: true });
            this.eventBus.emit(EVENTS.PROPERTIES_LOADING, { page });

            // Show loading indicator with enhanced messaging
            if (this.modules.loadingManager) {
                this.modules.loadingManager.startOperation('properties', 'Loading Properties...');
                console.log('🔍 DEBUG Loading indicator started');
            }

            let properties = [];
            let totalPages = 1;
            let result = {};

            // Get current zoom level for performance optimization
            const currentZoom = this.modules.mapController ? this.modules.mapController.getZoom() : 12;
            console.log('🗺️ Current map zoom level:', currentZoom);

            // Try to get cached properties first
            if (this.modules.cacheService) {
                console.log('🔍 DEBUG Checking cache...');
                const cacheKey = this.modules.cacheService.generateFilterKey({
                    ...this.state.filters,
                    page,
                    zoom: currentZoom // Include zoom in cache key
                });
                const cachedProperties = this.modules.cacheService.getCachedProperties(cacheKey);
                
                if (cachedProperties) {
                    console.log('🔍 DEBUG Using cached properties:', cachedProperties.length);
                    properties = cachedProperties;
                    
                    // Set state and emit events for cached results
                    this.setState({ 
                        properties,
                        currentPage: page,
                        loading: false 
                    });

                    // Hide loading indicator for cached results
                    if (this.modules.loadingManager) {
                        this.modules.loadingManager.finishOperation('properties');
                    }

                    this.eventBus.emit(EVENTS.PROPERTIES_LOADED, { 
                        properties, 
                        page, 
                        totalPages: this.state.totalPages,
                        fromCache: true,
                        zoomLevel: currentZoom
                    });
                    
                    return;
                }
                console.log('🔍 DEBUG No cached properties found');
            }

            // Load from API with progressive loading features
            if (this.modules.propertyService) {
                console.log('🔍 DEBUG Loading from enhanced API service...');
                console.log('🔍 DEBUG Property service available:', !!this.modules.propertyService);
                console.log('🔍 DEBUG Current filters:', this.state.filters);
                
                // Simple progress callback without loading manager calls to avoid errors
                const progressCallback = (progressData) => {
                    console.log('📊 API Progress:', progressData);
                    // Just emit progress events for other components - no loading manager calls
                    this.eventBus.emit('properties:progress', progressData);
                };
                
                result = await this.modules.propertyService.getProperties(
                    this.state.filters, 
                    page, 
                    { 
                        onProgress: progressCallback,
                        startTime: startTime,
                        zoom: currentZoom // Pass zoom level for performance optimization
                    }
                );
                console.log('🔍 DEBUG Enhanced API service returned:', result);
                
                properties = result.properties || [];
                totalPages = result.totalPages || 1;

                // Show message if using fallback data or limited results
                if (result.source && result.source.startsWith('fallback')) {
                    console.log('⚠️ Using fallback data source:', result.source);
                } else if (result.isLimited) {
                    console.log('📊 Properties limited due to zoom level:', result.zoomLevel);
                    // Show user-friendly message about zoom requirement
                    if (result.message && this.modules.loadingManager) {
                        this.showUserMessage(result.message, 'info');
                    }
                }

                // Cache the results (only if from API, not fallback)
                if (this.modules.cacheService && properties.length > 0 && result.source === 'api') {
                    console.log('🔍 DEBUG Caching', properties.length, 'properties');
                    const cacheKey = this.modules.cacheService.generateFilterKey({
                        ...this.state.filters,
                        page,
                        zoom: currentZoom
                    });
                    this.modules.cacheService.cacheProperties(cacheKey, properties, {
                        tags: ['api-results', `page-${page}`, `zoom-${currentZoom}`]
                    });
                }
            } else {
                console.log('🔍 DEBUG No property service available, using fallback');
                // Fallback to existing SearchByMap logic
                this.log('Fallback to SearchByMap for page', page);
                if (window.searchByMap) {
                    await window.searchByMap.loadProperties(page);
                    properties = window.searchByMap.properties || [];
                    totalPages = window.searchByMap.totalPages || 1;
                }
            }

            console.log('🔍 DEBUG Final properties count:', properties.length);
            console.log('🔍 DEBUG Setting state...');

            this.setState({ 
                properties,
                currentPage: page,
                totalPages,
                loading: false,
                lastLoadInfo: result // Store load info for debugging
            });

            // Display properties in renderer and map
            if (this.modules.propertyRenderer) {
                console.log('🔍 DEBUG Displaying properties in renderer');
                this.modules.propertyRenderer.displayProperties(properties, {
                    page,
                    sortOrder: this.state.filters.sortOrder || 'default',
                    isLimited: result.isLimited,
                    limitMessage: result.message
                });
            }

            if (this.modules.mapController) {
                console.log('🔍 DEBUG Displaying properties on map');
                this.modules.mapController.displayProperties(properties);
            }

            const loadTime = Date.now() - startTime;
            console.log(`⚡ Total load time: ${loadTime}ms`);

            this.eventBus.emit(EVENTS.PROPERTIES_LOADED, { 
                properties, 
                page, 
                totalPages,
                fromCache: false,
                loadTime: loadTime,
                source: result.source || 'api',
                isLimited: result.isLimited,
                zoomLevel: currentZoom
            });

            // End performance timing
            if (this.modules.performanceOptimizer) {
                this.modules.performanceOptimizer.endTiming('loadProperties');
            }

            // Hide loading indicator
            if (this.modules.loadingManager) {
                this.modules.loadingManager.finishOperation('properties');
                console.log('🔍 DEBUG Loading indicator finished');
            }

        } catch (error) {
            console.error('🔍 DEBUG loadProperties error:', error);
            this.setState({ loading: false });
            
            // Hide loading indicator on error
            if (this.modules.loadingManager) {
                this.modules.loadingManager.finishOperation('properties');
            }
            
            this.eventBus.emit(EVENTS.PROPERTIES_ERROR, { error });
            throw error;
        }
    }

    /**
     * Update filters and reload properties
     */
    async updateFilters(newFilters) {
        this.log('Updating filters:', newFilters);

        const updatedFilters = { ...this.state.filters, ...newFilters };
        this.setState({ filters: updatedFilters });

        // Update URL
        if (this.modules.urlService) {
            this.modules.urlService.updateUrl(updatedFilters);
        }

        // Emit filter change event - the handler will load properties
        console.log('🔄 updateFilters: Emitting filters:changed event for:', newFilters);
        this.eventBus.emit(EVENTS.FILTERS_CHANGED, { 
            filters: updatedFilters,
            changes: newFilters,
            source: 'updateFilters'
        });

        // Note: loadProperties is now handled by the event handler to prevent duplicates
    }

    /**
     * Reset all filters to defaults
     */
    async resetFilters() {
        this.log('Resetting filters');
        
        const defaultFilters = { ...this.config.FILTERS.DEFAULT_VALUES };
        this.setState({ filters: defaultFilters });

        if (this.modules.urlService) {
            this.modules.urlService.updateUrl(defaultFilters);
        }

        this.eventBus.emit(EVENTS.FILTERS_RESET, { filters: defaultFilters });
        
        await this.loadProperties(1);
    }

    /**
     * Event Handlers
     */
    handleMapMoved(data) {
        this.log('Map moved:', data);
        
        // Update visible cities and potentially reload properties
        if (this.modules.mapController) {
            const visibleCities = this.modules.mapController.getVisibleCities();
            if (visibleCities.length > 0) {
                this.updateFilters({ location: visibleCities });
            }
        }
    }

    handleMapBoundsChanged(data) {
        this.log('Map bounds changed:', data);
    }

    async handleFiltersChanged(data) {
        // Don't update state again - updateFilters already did it
        console.log('🔄 handleFiltersChanged: Received event from:', data.source);
        
        // Update URL with new filters (skip if already done by updateFilters)
        if (data.source !== 'updateFilters' && this.modules.urlService) {
            this.modules.urlService.updateUrl(data.filters);
        }
        
        // Update city boundaries if location changed
        if (data.changes && data.changes.location && this.modules.mapController) {
            const locations = Array.isArray(data.changes.location) ? 
                data.changes.location : [data.changes.location];
            await this.modules.mapController.updateCityOverlays(locations);
        }
        
        // Load properties with new filters
        await this.loadProperties(1);
        
        // Update map view if location changed
        if (this.modules.mapController && data.filters.location) {
            this.modules.mapController.centerOnLocation(data.filters.location);
        }
    }

    async handleFiltersReset(data) {
        this.log('Filters reset:', data.filters);
        
        // Reset map view
        if (this.modules.mapController) {
            this.modules.mapController.resetView();
        }
    }

    handlePropertySelected(data) {
        this.log('Property selected:', data.property);
        
        // Center map on property
        if (this.modules.mapController && data.property.latitude && data.property.longitude) {
            this.modules.mapController.centerOnProperty(data.property);
        }
    }

    /**
     * Handle visible cities changed with enhanced property reload logic
     */
    handleVisibleCitiesChanged(data) {
        this.log('🏙️ Visible cities changed:', {
            cities: data.visibleCities,
            cityCount: data.cityCount,
            shouldLimit: data.limitProperties,
            zoom: data.zoom,
            triggerReload: data.triggerPropertyReload
        });
        
        // Update filters based on visible cities
        const visibleCities = data.visibleCities || [];
        
        if (visibleCities.length > 0) {
            // Check if location filter should be updated
            const currentLocation = this.state.filters.location;
            const shouldUpdateLocation = !currentLocation || 
                (Array.isArray(currentLocation) ? 
                 !this.arraysEqual(currentLocation.sort(), visibleCities.sort()) :
                 !visibleCities.includes(currentLocation));
            
            if (shouldUpdateLocation && !this.modules.urlService?.isLocationFromUrl()) {
                this.log('📍 Updating location filter to:', visibleCities);
                
                // Determine the new location filter value
                let newLocation;
                if (visibleCities.length === 1) {
                    // Single city - use string
                    newLocation = visibleCities[0];
                    this.log('🎯 Focusing on single city:', newLocation);
                } else {
                    // Multiple cities - use array and limit properties
                    newLocation = visibleCities;
                    this.log('📊 Multiple cities detected, will limit to 50 properties:', visibleCities);
                }
                
                // Update filters with new location and property limiting info
                const newFilters = { 
                    location: newLocation,
                    _multipleCities: visibleCities.length > 1,
                    _cityCount: visibleCities.length
                };
                
                // Update filters and trigger property reload
                this.updateFilters(newFilters);
                
                // Update city boundaries
                if (this.modules.mapController) {
                    this.modules.mapController.updateCityOverlays(visibleCities);
                }
            } else if (data.triggerPropertyReload) {
                this.log('📍 Location unchanged but reload requested - refreshing properties');
                
                // Even if location didn't change, reload properties if explicitly requested
                this.loadProperties(1);
                
                // Still update boundaries
                if (this.modules.mapController) {
                    this.modules.mapController.updateCityOverlays(visibleCities);
                }
            } else {
                this.log('📍 Location filter unchanged - skipping reload');
                
                // Still update boundaries even if not changing filters
                if (this.modules.mapController) {
                    this.modules.mapController.updateCityOverlays(visibleCities);
                }
            }
        }
    }

    /**
     * Handle when no cities are visible (user moved to area with no tracked cities)
     */
    handleNoCitiesVisible(data) {
        this.log('📍 No cities visible in current map area:', data);
        
        // Don't automatically clear location filters - let user control this
        // Just clear city boundaries
        if (this.modules.mapController) {
            this.modules.mapController.clearCityOverlays();
        }
    }

    /**
     * Handle when zoom level is too low for city detection
     */
    handleZoomTooLow(data) {
        this.log('🔍 Zoom level too low for city detection:', data);
        
        // Clear city boundaries but keep location filters
        if (this.modules.mapController) {
            this.modules.mapController.clearCityOverlays();
        }
    }

    /**
     * Utility to compare arrays for equality
     */
    arraysEqual(a, b) {
        if (!Array.isArray(a) || !Array.isArray(b)) return false;
        if (a.length !== b.length) return false;
        return a.every((val, i) => val === b[i]);
    }

    handleMapMarkerClicked(data) {
        this.log('Map marker clicked:', data.property);
        
        // Highlight property in renderer
        if (this.modules.propertyRenderer) {
            this.modules.propertyRenderer.highlightProperty(
                data.property.id || data.property.reference
            );
        }
    }

    handleMapError(data) {
        this.handleError('Map error: ' + data.message, data.error);
    }

    handleUrlLocationReset() {
        this.log('URL location flag reset');
        // This can be used to re-enable map movement functionality
    }

    handleSortChanged(data) {
        this.log('Sort order changed:', data.sortOrder);
        
        // Update filters without reloading properties
        this.setState({ 
            filters: { ...this.state.filters, sortOrder: data.sortOrder }
        });
        
        // Update URL
        if (this.modules.urlService) {
            this.modules.urlService.updateUrl(this.state.filters, { pushState: false });
        }
    }

    handleCacheError(data) {
        this.handleError('Cache error: ' + data.message, data.error);
    }

    handleApiError(data) {
        this.handleError('API error: ' + data.message, data.error);
    }

    handleUrlError(data) {
        this.handleError('URL error: ' + data.message, data.error);
    }

    /**
     * Handle zoom threshold crossing - user zoomed in enough to see all properties
     */
    async handleZoomThresholdCrossed(data) {
        this.log('🚀 Zoom threshold crossed - reloading all properties:', data);
        
        // Clear cache for current filters to force fresh load
        if (this.modules.cacheService) {
            const cacheKey = this.modules.cacheService.generateFilterKey({
                ...this.state.filters,
                page: 1
            });
            this.modules.cacheService.clearCache(cacheKey);
        }
        
        // Show user message about loading more properties
        this.showUserMessage('Loading all properties for this area...', 'info');
        
        // Reload properties with full dataset (no zoom limitation)
        await this.loadProperties(1);
    }

    /**
     * Handle high zoom level changes - user is zooming in a specific area
     */
    async handleHighZoomChanged(data) {
        this.log('🔍 High zoom level changed:', data);
        
        // Check if we need to update location based on current view
        const bounds = data.bounds;
        const center = data.center;
        
        // Find the closest city to current center
        let closestCity = null;
        let closestDistance = Infinity;
        
        for (const [cityName, coords] of Object.entries(CONFIG.CITIES)) {
            const distance = this.calculateDistance(center.lat, center.lng, coords.lat, coords.lng);
            if (distance < closestDistance) {
                closestDistance = distance;
                closestCity = cityName;
            }
        }
        
        // If we're focused on a specific city and it's different from current filter
        if (closestCity && closestDistance < 5 && // Within 5km
            (!this.state.filters.location || 
             (Array.isArray(this.state.filters.location) ? 
              !this.state.filters.location.includes(closestCity) : 
              this.state.filters.location !== closestCity))) {
            
            this.log(`🎯 Focusing on city: ${closestCity} (${closestDistance.toFixed(1)}km away)`);
            this.updateFilters({ location: closestCity });
        }
    }

    /**
     * Calculate distance between two coordinates (utility method)
     */
    calculateDistance(lat1, lng1, lat2, lng2) {
        const R = 6371; // Earth's radius in kilometers
        const dLat = this.toRadians(lat2 - lat1);
        const dLng = this.toRadians(lng2 - lng1);
        const a = Math.sin(dLat / 2) * Math.sin(dLat / 2) +
                  Math.cos(this.toRadians(lat1)) * Math.cos(this.toRadians(lat2)) *
                  Math.sin(dLng / 2) * Math.sin(dLng / 2);
        const c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));
        return R * c;
    }

    /**
     * Convert degrees to radians
     */
    toRadians(degrees) {
        return degrees * (Math.PI / 180);
    }

    /**
     * Update application state
     */
    setState(newState) {
        this.state = { ...this.state, ...newState };
        this.log('State updated:', newState);
    }

    /**
     * Get current application state
     */
    getState() {
        return { ...this.state };
    }

    /**
     * Error handling
     */
    handleError(message, error) {
        console.error(`[PropertySearchApp] ${message}:`, error);
        
        this.setState({ 
            error: { message, error },
            loading: false 
        });

        // Only emit UI error to avoid infinite loops with system error handler
        this.eventBus.emit(EVENTS.UI_ERROR, { message });
    }

    /**
     * Logging utility
     */
    log(...args) {
        if (this.config.DEBUG.ENABLED) {
            console.log('[PropertySearchApp]', ...args);
        }
    }

    /**
     * Cleanup and destroy
     */
    destroy() {
        this.log('Destroying application...');

        // Remove all event listeners
        this.eventBus.removeAllListeners();

        // Destroy modules (order matters for cleanup)
        if (this.modules.cacheService) {
            this.modules.cacheService.destroy();
        }
        if (this.modules.urlService) {
            this.modules.urlService.destroy();
        }
        if (this.modules.propertyService) {
            this.modules.propertyService.destroy();
        }
        if (this.modules.mapController) {
            this.modules.mapController.destroy();
        }
        if (this.modules.filterManager) {
            this.modules.filterManager.destroy();
        }
        if (this.modules.propertyRenderer) {
            this.modules.propertyRenderer.destroy();
        }
        if (this.modules.loadingManager) {
            this.modules.loadingManager.destroy();
        }
        if (this.modules.performanceOptimizer) {
            this.modules.performanceOptimizer.destroy();
        }

        // Destroy remaining modules
        Object.values(this.modules).forEach(module => {
            if (module && typeof module.destroy === 'function') {
                try {
                    module.destroy();
                } catch (error) {
                    console.warn('Error destroying module:', error);
                }
            }
        });

        // Clear modules
        this.modules = {
            mapController: null,
            filterManager: null,
            propertyService: null,
            propertyRenderer: null,
            urlService: null,
            cacheService: null,
            loadingManager: null,
            performanceOptimizer: null
        };

        // Clear state
        this.state = {
            initialized: false,
            loading: false,
            error: null,
            currentPage: 1,
            totalPages: 1,
            properties: [],
            filters: {}
        };

        // Remove global reference
        if (window.propertySearchApp === this) {
            delete window.propertySearchApp;
        }

        this.log('Application destroyed');
    }

    /**
     * Get module instance
     */
    getModule(moduleName) {
        return this.modules[moduleName];
    }

    /**
     * Check if application is ready
     */
    isReady() {
        return this.state.initialized && !this.state.loading;
    }

    /**
     * Get debug information
     */
    getDebugInfo() {
        const debugInfo = {
            state: this.getState(),
            config: this.config,
            modules: Object.keys(this.modules).filter(key => this.modules[key] !== null),
            eventBus: this.eventBus.getDebugInfo(),
            services: {}
        };

        // Add service-specific debug info
        if (this.modules.cacheService) {
            debugInfo.services.cache = this.modules.cacheService.getStats();
        }
        if (this.modules.urlService) {
            debugInfo.services.url = this.modules.urlService.getStats();
        }
        if (this.modules.propertyService) {
            debugInfo.services.api = this.modules.propertyService.getStats();
        }

        // Add component-specific debug info
        debugInfo.components = {};
        if (this.modules.mapController) {
            debugInfo.components.map = this.modules.mapController.getStats();
        }
        if (this.modules.filterManager) {
            debugInfo.components.filters = this.modules.filterManager.getStats();
        }
        if (this.modules.propertyRenderer) {
            debugInfo.components.renderer = this.modules.propertyRenderer.getStats();
        }
        if (this.modules.loadingManager) {
            debugInfo.components.loading = this.modules.loadingManager.getStats();
        }

        // Add performance info
        debugInfo.performance = {};
        if (this.modules.performanceOptimizer) {
            debugInfo.performance = this.modules.performanceOptimizer.getStats();
        }

        return debugInfo;
    }

    /**
     * Get cache statistics
     */
    getCacheStats() {
        if (this.modules.cacheService) {
            return this.modules.cacheService.getStats();
        }
        return null;
    }

    /**
     * Clear cache
     */
    clearCache() {
        if (this.modules.cacheService) {
            this.modules.cacheService.clearAll();
            this.log('Cache cleared');
        }
    }

    /**
     * Invalidate cache for specific filters
     */
    invalidateCache(pattern) {
        if (this.modules.cacheService) {
            this.modules.cacheService.invalidateCache(pattern);
            this.log('Cache invalidated for pattern:', pattern);
        }
    }

    /**
     * Show user-friendly message (placeholder for future UI integration)
     */
    showUserMessage(message, type = 'info') {
        console.log(`💬 User Message (${type}):`, message);
        // TODO: Integrate with UI notification system
    }
}

export default PropertySearchApp; 