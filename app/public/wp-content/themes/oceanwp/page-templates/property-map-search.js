// Global filters object
const globalFilters = {
    location: 'Málaga',
    propertyType: '',
    minPrice: 250000, // Default to 250,000 EUR
    maxPrice: 0,
    minSize: 0,
    maxSize: 0,
    bedrooms: 0,
    bathrooms: 0,
    beach: false,
    golf: false,
    modern: false,
    new: false,
    seaview: false,
    investment: false,
    minBuilt: 0,
    features: '',
    sortOrder: 'default',
    advanced: {}
};
// Add sorting options
const sortOptions = {
    'default': { label: 'Default', fn: (a, b) => 0 },
    'price-asc': { label: 'Price: Low to High', fn: (a, b) => {
        const priceA = parseInt(a.price) || 0;
        const priceB = parseInt(b.price) || 0;
        return priceA - priceB;
    }},
    'price-desc': { label: 'Price: High to Low', fn: (a, b) => {
        const priceA = parseInt(a.price) || 0;
        const priceB = parseInt(b.price) || 0;
        return priceB - priceA;
    }},
    'size-desc': { label: 'Size: Largest First', fn: (a, b) => {
        const sizeA = parseInt(a.propertySize) || 0;
        const sizeB = parseInt(b.propertySize) || 0;
        return sizeB - sizeA;
    }},
    'date-desc': { label: 'Newest First', fn: (a, b) => {
        const dateA = new Date(a.dateAdded || 0);
        const dateB = new Date(b.dateAdded || 0);
        return dateB - dateA;
    }}
};
// Global loader functions
window.showGlobalLoader = function() {
    let loader = document.getElementById('global-loader');
    if (!loader) {
        loader = document.createElement('div');
        loader.id = 'global-loader';
        loader.innerHTML = `
            <div class="global-loader-content">
                <div class="global-loader-spinner"></div>
                <div class="global-loader-text">Loading Properties...</div>
                <div class="global-loader-subtext">Please wait</div>
            </div>
        `;
        loader.style.cssText = `
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(255, 255, 255, 0.9);
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 9999;
            font-family: "Onest", sans-serif;
        `;
        const content = loader.querySelector('.global-loader-content');
        content.style.cssText = `
            text-align: center;
            padding: 2rem;
            background: white;
            border-radius: 8px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
        `;
        const spinner = loader.querySelector('.global-loader-spinner');
        spinner.style.cssText = `
            width: 48px;
            height: 48px;
            border: 3px solid rgba(234, 104, 47, 0.1);
            border-top: 3px solid #EA682F;
            border-radius: 50%;
            animation: spin 1s linear infinite;
            margin: 0 auto 1.5rem;
        `;
        const text = loader.querySelector('.global-loader-text');
        text.style.cssText = `
            font-size: 1.2rem;
            color: #333;
            margin-bottom: 0.5rem;
            font-weight: 500;
        `;
        const subtext = loader.querySelector('.global-loader-subtext');
        subtext.style.cssText = `
            font-size: 1rem;
            color: #666;
        `;
        document.body.appendChild(loader);
    }
    loader.style.display = 'flex';
};
window.hideGlobalLoader = function() {
    const loader = document.getElementById('global-loader');
    if (loader) {
        loader.style.display = 'none';
    }
    
    // Also reset any search button loading state
    const searchButton = document.querySelector('.search-properties-button');
    if (searchButton) {
        searchButton.removeAttribute('data-loading');
        searchButton.style.pointerEvents = 'auto';
        searchButton.style.opacity = '1';
    }
};
// Helper function for logging
// Debounce helper function
function debounce(func, wait) {
    let timeout;
    return function(...args) {
        const context = this;
        clearTimeout(timeout);
        timeout = setTimeout(() => func.apply(context, args), wait);
    };
}
// Add city coordinates at the top of the file
const cityCoordinates = {
    'Málaga': { lat: 36.7213, lng: -4.4217 },
    'Marbella': { lat: 36.5101, lng: -4.8824 },
    'Estepona': { lat: 36.4182, lng: -5.1456 },
    'Fuengirola': { lat: 36.5394, lng: -4.6245 },
    'Mijas': { lat: 36.5956, lng: -4.6378 },
    'Benalmadena': { lat: 36.5982, lng: -4.5148 },
    'Torremolinos': { lat: 36.6177, lng: -4.5005 },
    'Antequera': { lat: 37.0196, lng: -4.5599 },
    'Ronda': { lat: 36.7465, lng: -5.1651 },
    'Sotogrande': { lat: 36.2814, lng: -5.2714 },
    'Casares': { lat: 36.3494, lng: -5.3250 },
    'Benahavis': { lat: 36.5126, lng: -5.0463 }
};
// Zoom-based property loading strategy removed - using client-side filtering instead
// Zoom-based property limit function removed - using client-side filtering instead
// Quick filter mapping to correct ParamName values from the API
const quickFilterMapping = {
    'new-development': '1Category15', // New Development
    'frontline-beach': '1Setting1',   // Beachfront (Frontline Beach)
    'frontline-golf': '1Setting2',    // Frontline Golf
    'modern': '1Category14'           // Contemporary (Modern)
};
// Add this at the top of the file, after the globalFilters object
const featureMap = {
    'Beachfront': '1Setting1',
    'Frontline Golf': '1Setting2',
    'Town': '1Setting3',
    'Suburban': '1Setting4',
    'Country': '1Setting5',
    'Commercial Area': '1Setting6',
    'Beachside': '1Setting7',
    'Port': '1Setting8',
    'Village': '1Setting9',
    'Mountain Pueblo': '1Setting10',
    'Close To Golf': '1Setting11',
    'Close To Port': '1Setting12',
    'Close To Shops': '1Setting13',
    'Close To Sea': '1Setting14',
    'Close To Town': '1Setting15',
    'Close To Schools': '1Setting16',
    'Close To Skiing': '1Setting17',
    'Close To Forest': '1Setting18',
    'Marina': '1Setting19',
    'Close To Marina': '1Setting20',
    'Urbanisation': '1Setting21',
    'Front Line Beach Complex': '1Setting22',
    // Pool features
    'Communal Pool': '1Pool1',
    'Private Pool': '1Pool2',
    'Indoor Pool': '1Pool3',
    'Heated Pool': '1Pool4',
    'Room For Pool': '1Pool5',
    'Childrens Pool': '1Pool6'
};
// Add CSS for sorting dropdown
function addSortingStyles() {
    const style = document.createElement('style');
    style.textContent = `
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        .property-sorting-toolbar {
            display: flex;
            justify-content: flex-end;
            margin-bottom: 20px;
            padding: 10px;
            background-color: #f9f9f9;
            border-radius: 5px;
        }
        .sorting-container {
            display: flex;
            align-items: center;
        }
        .sorting-container label {
            margin-right: 10px;
            font-weight: 500;
        }
        .sorting-dropdown {
            padding: 8px 12px;
            border: 1px solid #ddd;
            border-radius: 4px;
            background-color: white;
            cursor: pointer;
            min-width: 180px;
        }
        .sorting-dropdown:focus {
            outline: none;
            border-color: #0073aa;
        }
        /* Button Styles */
        .view-details-btn, .property-link {
            display: inline-block;
            padding: 12px 24px;
            background-color: #EA682F;
            color: #ffffff;
            text-decoration: none;
            border-radius: 2px;
            font-weight: 500;
            letter-spacing: 0.5px;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
            text-align: center;
            font-size: 14px;
        }
        .view-details-btn:hover, .property-link:hover {
            background: var( --e-global-color-475fe97 );
            color: white !important;
        }
        .view-details-btn:active, .property-link:active {
            transform: translateY(0);
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }
        /* Property Card Button Styles */
        .property-card .property-link {
            width: 100%;
            margin-top: 15px;
            background-color: #EA682F;
            color: #ffffff;
            padding: 12px 20px;
            border-radius: 2px;
            text-align: center;
            display: block;
            text-decoration: none;
            font-weight: 500;
            transition: all 0.3s ease;
        }
        .property-card .property-link:hover {
            background: var( --e-global-color-475fe97 );
            color: white !important;
        }
        /* Popup Button Styles */
        .property-popup .view-details-btn {
            width: 100%;
            margin-top: 15px;
            background-color: #EA682F;
            color: #ffffff;
            padding: 12px 20px;
            border-radius: 2px;
            text-align: center;
            display: block;
            text-decoration: none;
            font-weight: 500;
            transition: all 0.3s ease;
        }
        .quick-filter-button.active {
        text-decoration: underline
            color: #ffffff;
        }
        .quick-filter-button.active:hover {
            opacity: 0.9;
        }
    `;
    document.head.appendChild(style);
}
// Add city boundaries data
// Remove static cityBoundaries
// Add city boundary cache and layers
const cityBoundaryCache = {};
let cityBoundaryLayers = {};
// Property Search Map Script
class SearchByMap {
    constructor(config = {}) {
        // Check if already initialized
        if (window.searchByMap && window.searchByMap.initialized) {
            return window.searchByMap;
        }
        this.config = {
            apiUrl: 'https://solvistaproperty.com/wp-json/resales/v1/map-properties',
            hasApiKey: true,
            itemsPerPage: 10,
            defaultLocation: 'Málaga',
            ...config
        };
        this.map = null;
        this.markers = [];
        this.properties = [];
        this.currentPage = 1;
        this.totalPages = 1;
        this.isLoading = false;
        this.markerCluster = null;
        this.initialized = false;
        this.tooltipContainer = null;
        this.closeButton = null;
        this.currentBounds = null;
        this.visibleCities = new Set();
        this.debounceTimer = null;
        this.debounceDelay = 1000; // 1 second debounce
        this.isMapUpdating = false;
        this.locationSetFromUrl = false; // Flag to track if location was set from URL
        this.originalLocationParam = null; // Store original location parameter from URL
        this.mainLocationForUI = null; // Store main location for UI display
        this.propertyOffsets = new Map(); // Store offsets persistently
        this.cityOverlay = null;
        this.cityBoundary = null;
        this.mapStyle = null;
        this.urlResetTimer = null; // Timer to reset URL flag
        this.zoomDebounceTimer = null; // Timer for zoom-based property reloading
        this.lastZoom = 12; // Store last zoom level
        this.lastRequestParams = null; // Track last request to avoid duplicates
        this.isLoadingProperties = false; // Flag to prevent multiple simultaneous property loads
        // Loading enhancement timers
        this.loadingStartTime = null;
        this.loadingEnhancementTimer = null;
        this.loadingStageTimer = null;
        this.loadingTimerInterval = null;
        this.encouragingMessageTimer = null;
        this.currentLoadingStage = 0;
        
        // Background loading properties
        this.allProperties = new Map(); // location -> properties
        this.backgroundLoaded = false;
        this.backgroundLoading = false;
        this.initialLoadComplete = false;
        // Store instance in window object for global access
        // If there's already an instance, only destroy if it's not the same instance and the existing one is truly broken
        if (window.searchByMap && window.searchByMap !== this && typeof window.searchByMap.destroy === 'function') {
            // Only destroy if the existing instance is completely broken (no map at all)
            if (!window.searchByMap.map) {
                window.searchByMap.destroy();
            } else {
                return; // Don't replace the instance that has a map
            }
        }
        window.searchByMap = this;
        // Initialize pending property shows array
        this.pendingPropertyShow = [];
        // Restore any pending property shows from previous instance
        if (window.pendingPropertyShows && window.pendingPropertyShows.length > 0) {
            this.pendingPropertyShow = [...window.pendingPropertyShows];
            // Don't clear window storage immediately - let it be cleared after successful processing
        } else {
        }
        // Initialize debounce timer
        this.debounceTimer = null;
        this.lastDebounceCall = 0;
        this.isPropertyFocused = false;
        this.propertyFocusTimeout = null;
        this.propertyFocusDuration = 1500; // ms, adjust as needed
        
        // List of all locations for background loading
        this.allLocations = [
            'Málaga', 'Marbella', 'Estepona', 'Fuengirola', 
            'Mijas', 'Benalmadena', 'Torremolinos', 'Antequera',
            'Ronda', 'Sotogrande', 'Casares', 'Benahavis'
        ];
    }
    // Create debounced version of loadProperties that returns a Promise
    debouncedLoadProperties(page, source = 'unknown') {
        const callTime = Date.now();
        this.lastDebounceCall = callTime;
        return new Promise((resolve, reject) => {
            clearTimeout(this.debounceTimer);
            const timeoutId = setTimeout(async () => {
                // Check if this is still the latest call
                if (callTime !== this.lastDebounceCall) {
                    return; // Don't resolve or reject, just exit
                }
                try {
                    const result = await this.loadProperties(page);
                    resolve(result);
                } catch (error) {
                    reject(error);
                }
            }, 300);
            this.debounceTimer = timeoutId;
        });
    }
    async initialize() {
        try {
            // Prevent multiple initializations of the same instance
            if (this.initialized) {
                return;
            }
            await this.loadScripts();
            // Add sorting styles
            addSortingStyles();
            this.initMap();
            // Initialize filters from URL BEFORE setting up filter controls
            this.initializeFiltersFromUrl();
            this.setupFilterControls();
            this.initializeQuickFilters();
            this.setupEventListeners();
            // Initialize the max price filter manually
            this.initializeMaxPriceFilter();
            
            // Load initial properties (50 only for fast loading)
            await this.loadInitialProperties();
            
            // Start background loading after initial load
            setTimeout(() => {
                this.startBackgroundLoading();
            }, 2000); // 2 second delay to prioritize user interaction
            
            // Ensure results count is updated after initial load
            this.updateResultsCount();
            this.initialized = true;
            // Process any pending property shows that were queued before map was ready
            this.processPendingPropertyShows();
            // Try a few more times with delays to ensure pending shows are processed
            setTimeout(() => {
                this.processPendingPropertyShows();
            }, 1000);
            setTimeout(() => {
                this.processPendingPropertyShows();
            }, 2000);
            setTimeout(() => {
                this.processPendingPropertyShows();
            }, 3000);
        } catch (error) {
            throw error; // Re-throw to allow caller to handle
        }
    }
    async loadScripts() {
        return new Promise((resolve, reject) => {
            if (typeof L !== 'undefined') {
                resolve();
                return;
            }
            const leafletCss = document.createElement('link');
            leafletCss.rel = 'stylesheet';
            leafletCss.href = 'https://unpkg.com/leaflet@1.7.1/dist/leaflet.css';
            document.head.appendChild(leafletCss);
            const leafletScript = document.createElement('script');
            leafletScript.src = 'https://unpkg.com/leaflet@1.7.1/dist/leaflet.js';
            leafletScript.onload = () => {
                const markerClusterCss = document.createElement('link');
                markerClusterCss.rel = 'stylesheet';
                markerClusterCss.href = 'https://unpkg.com/leaflet.markercluster@1.4.1/dist/MarkerCluster.css';
                document.head.appendChild(markerClusterCss);
                const markerClusterScript = document.createElement('script');
                markerClusterScript.src = 'https://unpkg.com/leaflet.markercluster@1.4.1/dist/leaflet.markercluster.js';
                markerClusterScript.onload = resolve;
                markerClusterScript.onerror = reject;
                document.body.appendChild(markerClusterScript);
            };
            leafletScript.onerror = reject;
            document.body.appendChild(leafletScript);
        });
    }
    initMap() {
        const mapContainer = document.getElementById('map');
        if (!mapContainer) {
            throw new Error('Map container not found');
        }
        // Check if map is already initialized
        if (this.map) {
            // Clean up existing map
            this.map.remove();
            this.map = null;
        }
        // Check if the container has any existing Leaflet map instance
        if (mapContainer._leaflet_id) {
            // Remove any existing map instance from the container
            mapContainer._leaflet_id = undefined;
            mapContainer.innerHTML = '';
        }
        // Detect mobile device for better initial zoom
        const isMobile = window.innerWidth <= 768;
        const initialZoom = isMobile ? 14 : 16; // Increased zoom levels for better detail
        // Initialize map with Costa del Sol coordinates
        this.map = L.map('map', {
            center: L.latLng(36.7213, -4.4217), // Costa del Sol coordinates
            zoom: initialZoom, // Mobile-optimized initial zoom level
            zoomControl: true,
            minZoom: 12, // Increased minimum zoom for better detail
            maxZoom: 17, // Limit to 17 for optimal road visibility with unlimited properties
            crs: L.CRS.EPSG3857, // Explicitly set the coordinate reference system
            scrollWheelZoom: 'center', // Center-focused zoom with scroll wheel
            wheelDebounceTime: 150, // Increased debounce to reduce flickering
            attributionControl: false, // Disable attribution
            preferCanvas: true, // Use canvas renderer for better performance
            zoomSnap: 0.5, // Smoother zooming
        });
        const mapContainerElement = this.map.getContainer();
        const mapRect = mapContainerElement.getBoundingClientRect();
        // Ensure map container has proper positioning
        mapContainerElement.style.position = 'relative';
        mapContainerElement.style.overflow = 'hidden';
        mapContainerElement.style.zIndex = '1';
        
        // Set initial zoom level attribute for CSS targeting
        mapContainerElement.setAttribute('data-zoom', initialZoom);
        
        // Initialize high zoom layer tracking
        this.highZoomLayerAdded = false;
        
        // Track previous location for map centering only when needed
        this.previousLocation = null;
        // Back to original OpenStreetMap tiles that were working
        this.mapStyle = L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors',
            maxZoom: 17,
            detectRetina: true,
            tileSize: 256,
            zoomOffset: 0,
            subdomains: ['a', 'b', 'c']
        }).addTo(this.map);



        // Add zoom level tracking and high-zoom tile switching
        this.map.on('zoomend', () => {
            const currentZoom = this.map.getZoom();
            const mapContainer = this.map.getContainer();
            
            // Add zoom level to map container for CSS targeting
            mapContainer.setAttribute('data-zoom', Math.floor(currentZoom));

            // Switch to high-detail tile provider at zoom 16+ for better road visibility
            if (currentZoom >= 16 && !this.highZoomLayerAdded) {
                // Add CartoDB Voyager tiles which have excellent road detail
                this.highZoomLayer = L.tileLayer('https://{s}.basemaps.cartocdn.com/rastertiles/voyager/{z}/{x}/{y}{r}.png', {
                    attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors &copy; <a href="https://carto.com/attributions">CARTO</a>',
                    maxZoom: 17,
                    subdomains: 'abcd'
                });
                
                this.map.removeLayer(this.mapStyle);
                this.map.addLayer(this.highZoomLayer);
                this.highZoomLayerAdded = true;
                
            } else if (currentZoom < 16 && this.highZoomLayerAdded) {
                // Switch back to standard tiles at lower zoom levels
                this.map.removeLayer(this.highZoomLayer);
                this.map.addLayer(this.mapStyle);
                this.highZoomLayerAdded = false;
            }
        });
        // Add back the original grayscale filter that was working
        this.addGrayscaleFilter();
        
        // Trigger initial zoom event to set proper layer and filter state
        setTimeout(() => {
            this.map.fire('zoomend');
        }, 100);
        // Prevent zoom out beyond minZoom and ensure maxZoom is respected
        this.map.on('zoom', () => {
            const currentZoom = this.map.getZoom();
            if (currentZoom < 12) {
                this.map.setZoom(12);
            }
            // Limit zoom to 17 for optimal road visibility
            if (currentZoom > 17) {
                this.map.setZoom(17);
            }
        });
        // Initialize marker cluster group with optimized settings to prevent flickering
        this.markerCluster = L.markerClusterGroup({
            maxClusterRadius: 150,
            spiderfyOnMaxZoom: true,
            showCoverageOnHover: false,
            zoomToBoundsOnClick: true,
            disableClusteringAtZoom: 17,
            spiderfyDistanceMultiplier: 1.5,
            removeOutsideVisibleBounds: false,
            chunkedLoading: false,
            animate: false, // Disable animations to prevent flickering
            iconCreateFunction: function (cluster) {
                const childCount = cluster.getChildCount();
                let size = 'small';
                if (childCount > 100) {
                    size = 'large';
                } else if (childCount > 50) {
                    size = 'medium';
                }
                return L.divIcon({
                    html: `<div class="marker-cluster marker-cluster-${size}">
                            <div class="marker-cluster-count">${childCount}</div>
                          </div>`,
                    className: 'marker-cluster',
                    iconSize: new L.Point(60, 60)
                });
            }
        });
        this.map.addLayer(this.markerCluster);
        // Add tooltip container to the map
        this.tooltipContainer = L.DomUtil.create('div', 'property-tooltip');
        this.tooltipContainer.style.display = 'none';
        mapContainer.appendChild(this.tooltipContainer);
        // Add close button to tooltip
        this.closeButton = L.DomUtil.create('button', 'tooltip-close');
        this.closeButton.innerHTML = '×';
        this.tooltipContainer.appendChild(this.closeButton);
        this.closeButton.addEventListener('click', () => {
            this.tooltipContainer.style.display = 'none';
        });
                // Add zoom level change handler
        this.map.on('zoomend', () => {
            const currentZoom = this.map.getZoom();
        });
        // Mark map as loaded when it's fully initialized
        this.map._loaded = true;
        // Add debounced event listeners for map movement and zoom
        this.map.on('moveend', () => this.debouncedCheckVisibleCities());
        this.map.on('zoomend', () => {
            this.debouncedCheckVisibleCities();
            this.handleZoomChange();
        });
        // Prevent automatic popup closing during property focus
        this.map.on('popupclose', (e) => {
            if (this.preventPopupClose) {
                e.popup.openOn(this.map);
                return false;
            }
        });
        // Store initial zoom level
        this.lastZoom = this.map.getZoom();


        // Initialize zoom indicator only if we don't have cached data
        // Zoom indicator removed - using client-side filtering instead
        // Onboarding tooltip removed - using client-side filtering instead
    }


    // Method to properly destroy the map instance
    destroy() {
        // Preserve pending property shows before destroying
        if (this.pendingPropertyShow && this.pendingPropertyShow.length > 0) {
            window.pendingPropertyShows = [...this.pendingPropertyShow];
        } else if (window.pendingPropertyShows && window.pendingPropertyShows.length > 0) {
        } else {
        }
        // Clear any pending timers
        // Clear any pending timers
        if (this.debounceTimer) {
            clearTimeout(this.debounceTimer);
            this.debounceTimer = null;
        }
        if (this.zoomDebounceTimer) {
            clearTimeout(this.zoomDebounceTimer);
            this.zoomDebounceTimer = null;
        }
        if (this.urlResetTimer) {
            clearTimeout(this.urlResetTimer);
            this.urlResetTimer = null;
        }
        // Clear markers and marker cluster
        if (this.markerCluster) {
            this.markerCluster.clearLayers();
            this.markerCluster = null;
        }
        if (this.markers) {
            this.markers = [];
        }
        // Remove map instance
        if (this.map) {
            this.map.remove();
            this.map = null;
        }
        // Clean up the container
        const mapContainer = document.getElementById('map');
        if (mapContainer) {
            mapContainer._leaflet_id = undefined;
            mapContainer.innerHTML = '';
        }
        // Reset flags
        this.initialized = false;
        this.isLoading = false;
        this.isMapUpdating = false;
    }
    addGrayscaleFilter() {
        const style = document.createElement('style');
        style.textContent = `
            /* Original grayscale filter that was working well */
            .leaflet-container .leaflet-tile-pane {
                filter: grayscale(70%) brightness(1.2) contrast(1.1);
            }
            /* Reduce grayscale slightly at high zoom for better terrain visibility */
            .leaflet-container[data-zoom="16"] .leaflet-tile-pane,
            .leaflet-container[data-zoom="17"] .leaflet-tile-pane {
                filter: grayscale(40%) brightness(1.3) contrast(1.2);
            }
            /* When city is selected, make map slightly darker */
            .leaflet-container.city-selected .leaflet-tile-pane {
                filter: grayscale(70%) brightness(1.1) contrast(1.0);
            }
            /* Ensure markers and popups stay in color */
            .leaflet-marker-icon,
            .leaflet-popup-content-wrapper,
            .leaflet-popup-tip,
            .marker-cluster,
            .price-marker {
                filter: none !important;
            }
            /* Make sure popups are visible and in color */
            .leaflet-popup {
                filter: none !important;
            }
            /* Ensure marker clusters stay in color */
            .marker-cluster-small,
            .marker-cluster-medium,
            .marker-cluster-large {
                filter: none !important;
            }
            /* Hide default blue Leaflet markers — we render custom price markers instead */
            .leaflet-marker-icon[src$="marker-icon.png"],
            .leaflet-marker-icon[src$="marker-icon-2x.png"],
            .leaflet-marker-shadow[src$="marker-shadow.png"] {
                display: none !important;
            }
            .leaflet-marker-icon.custom-marker.leaflet-zoom-animated.leaflet-interactive {
    min-width: 110px;
            }
            /* Ensure custom markers are always visible */
            .custom-marker {
                display: block !important;
                visibility: visible !important;
                opacity: 1 !important;
                pointer-events: auto !important;
            }
            /* Ensure price markers are always visible */
            .price-marker {
                display: block !important;
                visibility: visible !important;
                opacity: 1 !important;
            }
            
            /* Style for price range markers */
            .custom-marker.price-range::after {
                content: '';
                position: absolute;
                bottom: -30px;
                left: 50%;
                transform: translateX(-50%);
                width: 0;
                height: 0;
                border-left: 6px solid transparent;
                border-right: 6px solid transparent;
                border-top: 8px solid #EA682F;
            }
        `;
        document.head.appendChild(style);
    }
    // Check if a location has properties before drawing border
    async checkLocationHasProperties(locationName) {
        try {
            // Build API URL to check for properties in this location
            const params = new URLSearchParams();
            params.set('Location', locationName);
            params.set('limit', '1'); // Only need to check if at least 1 property exists
            const apiUrl = `${this.config.apiUrl}?${params.toString()}`;
            const response = await fetch(apiUrl, {
                method: 'GET',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                }
            });
            if (!response.ok) {
                return false;
            }
            const data = await response.json();
            const hasProperties = data && Array.isArray(data) && data.length > 0;
            return hasProperties;
        } catch (error) {
            return false;
        }
    }
    // Add this method to fetch and draw boundaries for multiple cities
    async updateCityOverlays(cityNames) {
        if (!this.map) {
            return;
        }
        // First, let's get unique main cities (e.g., "Sotogrande" from "Sotogrande Alto")
        const mainCities = [...new Set(cityNames.map(city => {
            // Extract main city name before comma or first word for areas like "Sotogrande Alto"
            if (city.includes(',')) {
                return city.split(',')[0].trim();
            }
            // For areas like "Sotogrande Alto", use "Sotogrande"
            const words = city.split(' ');
            if (words.length > 1 && ['Alto', 'Costa', 'Marina', 'Puerto', 'Beach', 'Golf', 'Playa'].includes(words[1])) {
                return words[0];
            }
            return city;
        }))];
        if (cityNames.some(city => city.includes('Sotogrande'))) {
        }
        // Remove overlays for cities no longer selected
        for (const city in cityBoundaryLayers) {
            if (!mainCities.includes(city)) {
                this.map.removeLayer(cityBoundaryLayers[city]);
                delete cityBoundaryLayers[city];
            }
        }
        // For each city, check if it has properties before drawing boundary
        for (const cityName of mainCities) {
            if (cityBoundaryLayers[cityName]) {
                continue; // Already drawn
            }
            // Check if this location has properties before drawing border
            const hasProperties = await this.checkLocationHasProperties(cityName);
            if (!hasProperties) {
                continue;
            }
            let geojson = cityBoundaryCache[cityName];
            if (!geojson) {
                // Fetch OSM relation for the city
                try {
                    const searchUrl = `https://nominatim.openstreetmap.org/search?city=${encodeURIComponent(cityName)}&country=Spain&format=json&limit=1`;
                    const searchRes = await fetch(searchUrl);
                    const searchData = await searchRes.json();
                    if (!searchData[0]) {
                        continue;
                    }
                    const osmType = searchData[0].osm_type;
                    const osmId = searchData[0].osm_id;
                    if (osmType !== 'relation') {
                        // Let's try to use it anyway if it's a way or node
                    }
                    // Fetch boundary GeoJSON
                    const prefix = osmType === 'relation' ? 'R' : osmType === 'way' ? 'W' : 'N';
                    const lookupUrl = `https://nominatim.openstreetmap.org/lookup?osm_ids=${prefix}${osmId}&format=json&polygon_geojson=1`;
                    const lookupRes = await fetch(lookupUrl);
                    const lookupData = await lookupRes.json();
                    if (!lookupData[0] || !lookupData[0].geojson) {
                        continue;
                    }
                    geojson = lookupData[0].geojson;
                    cityBoundaryCache[cityName] = geojson;
                } catch (e) {
                    continue;
                }
            }
            // Draw boundary
            try {
                // Check if map is still available before drawing
                if (!this.map) {
                    return;
                }
                const layer = L.geoJSON(geojson, {
                    style: {
                        color: '#EA682F',
                        weight: 3,
                        fillColor: '#EA682F',
                        fillOpacity: 0.15
                    }
                }).addTo(this.map);
                cityBoundaryLayers[cityName] = layer;
            } catch (e) {
            }
        }
        // Add grayscale class if any city is selected
        const mapContainer = document.getElementById('map');
        if (mapContainer) {
            if (mainCities.length > 0) {
                mapContainer.classList.add('city-selected');
            } else {
                mapContainer.classList.remove('city-selected');
            }
        }
    }
    getRandomSpainCoordinates() {
        // Spain's approximate boundaries
        const minLat = 36.0;
        const maxLat = 44.0;
        const minLng = -9.0;
        const maxLng = 3.0;
        return {
            latitude: (Math.random() * (maxLat - minLat) + minLat).toFixed(6),
            longitude: (Math.random() * (maxLng - minLng) + minLng).toFixed(6)
        };
    }
    getApiUrl(page = 1) {
        const params = new URLSearchParams();
        // Add location filter
        if (globalFilters.location) {
            params.append('Location', globalFilters.location);
        }
        // Add property type filter
        if (globalFilters.propertyType) {
            params.append('PropertyType', globalFilters.propertyType);
        }
        // Add price range filters
        if (globalFilters.minPrice > 0) {
            params.append('PMin', globalFilters.minPrice);
        }
        if (globalFilters.maxPrice > 0) {
            params.append('PMax', globalFilters.maxPrice);
        }
        // Add size range filters
        if (globalFilters.minSize > 0) {
            params.append('MinSize', globalFilters.minSize);
        }
        if (globalFilters.maxSize > 0) {
            params.append('MaxSize', globalFilters.maxSize);
        }
        // Add bedrooms filter
        if (globalFilters.bedrooms > 0) {
            params.append('Beds', globalFilters.bedrooms);
        }
        // Add bathrooms filter
        if (globalFilters.bathrooms > 0) {
            params.append('Baths', globalFilters.bathrooms);
        }
        // Add features filter
        if (globalFilters.features) {
            params.append('features', globalFilters.features);
        }
        // Add min built size filter - use MinSize instead
        if (globalFilters.minBuilt > 0) {
            params.append('MinSize', globalFilters.minBuilt);
        }
        // Add sort order filter
        if (globalFilters.sortOrder) {
            params.append('SortOrder', globalFilters.sortOrder);
        }
        // Add quick filters
        if (globalFilters.beach) {
            params.append('Beach', '1');
        }
        if (globalFilters.golf) {
            params.append('Golf', '1');
        }
        if (globalFilters.new) {
            params.append('New', '1');
        }
        if (globalFilters.seaview) {
            params.append('Seaview', '1');
        }
        if (globalFilters.investment) {
            params.append('Investment', '1');
        }
        // Add pagination
        params.append('page', page);
        return `${this.config.apiUrl}?${params.toString()}`;
    }
    async loadProperties(page = 1) {
        // Check if map is initialized
        if (!this.map) {
            return;
        }
        if (this.isLoading) {
            return;
        }
        this.isLoading = true;
        this.currentPage = page;
        try {
            // Show loader
            if (window.showGlobalLoader) {
                window.showGlobalLoader();
            }
                    // Get current zoom level and property limit
        const currentZoom = this.map ? this.map.getZoom() : 12;
            // Zoom-based property limiting removed - using client-side filtering instead
            // Build API URL with filter parameters
            const params = new URLSearchParams();
            // Zoom-based limit parameter removed - using client-side filtering instead
            // Add filters with correct parameter names and separate parameters for multiple values
            if (globalFilters.location) {
                const locations = Array.isArray(globalFilters.location) ? globalFilters.location : [globalFilters.location];
                if (locations.length > 0) {
                    // Split by comma if it's a single string with comma-separated locations
                    const allLocations = [];
                    locations.forEach(location => {
                        if (location.includes(',')) {
                            allLocations.push(...location.split(',').map(loc => loc.trim()));
                        } else {
                            allLocations.push(location);
                        }
                    });
                    
                    // Add each location as a separate parameter
                    allLocations.forEach(location => {
                        params.append('Location', location);
                    });
                }
            }
            if (globalFilters.propertyType) {
                const propertyTypes = Array.isArray(globalFilters.propertyType) ? globalFilters.propertyType : [globalFilters.propertyType];
                if (propertyTypes.length > 0) {
                    params.set('PropertyType', propertyTypes.join(','));
                }
            }
            // Ensure both minPrice and maxPrice are properly set
            if (globalFilters.minPrice > 0) params.set('PMin', globalFilters.minPrice);
            if (globalFilters.maxPrice > 0) params.set('PMax', globalFilters.maxPrice);
            // Add size parameters
            if (globalFilters.minSize > 0) params.set('MinSize', globalFilters.minSize);
            if (globalFilters.maxSize > 0) params.set('MaxSize', globalFilters.maxSize);
            // Handle minBuilt as MinSize if minSize is not set
            if (globalFilters.minSize === 0 && globalFilters.minBuilt > 0) {
                params.set('MinSize', globalFilters.minBuilt);
            }
            if (globalFilters.bedrooms) {
                const bedrooms = Array.isArray(globalFilters.bedrooms) ? globalFilters.bedrooms : [globalFilters.bedrooms];
                if (bedrooms.length > 0) {
                    params.set('Beds', bedrooms.join(','));
                }
            }
            if (globalFilters.bathrooms) {
                const bathrooms = Array.isArray(globalFilters.bathrooms) ? globalFilters.bathrooms : [globalFilters.bathrooms];
                if (bathrooms.length > 0) {
                    params.set('Baths', bathrooms.join(','));
                }
            }
            // Build features array with correct ParamName values
            const features = [];
            // Add quick filter features using correct ParamName values
            if (globalFilters.beach) features.push('1Setting1'); // Beachfront
            if (globalFilters.golf) features.push('1Setting2'); // Frontline Golf
            if (globalFilters.modern) features.push('1Category14'); // Contemporary
            if (globalFilters.new) features.push('1Category15'); // New Development
            if (globalFilters.seaview) features.push('1Views1'); // Sea Views
            if (globalFilters.investment) features.push('1Category7'); // Investment
            // Add other features from the features filter
            if (globalFilters.features && globalFilters.features !== 'any') {
                const additionalFeatures = globalFilters.features.split(',');
                features.push(...additionalFeatures);
            }
            // Add features parameter if any features are selected
            if (features.length > 0) {
                params.set('Features', features.join(','));
            }
            // Add advanced filters with correct parameter names
            if (globalFilters.sortOrder && globalFilters.sortOrder !== 'default') params.set('SortOrder', globalFilters.sortOrder);
            // Add reference filter (rsoref parameter)
            if (globalFilters.reference && globalFilters.reference.trim() !== '') {
                params.set('rsoref', globalFilters.reference.trim());
            }
            const apiUrl = `${this.config.apiUrl}?${params.toString()}`;
            // Check if this is the same request as the last one
            const currentRequestParams = params.toString();
            if (this.lastRequestParams === currentRequestParams) {
                return; // Skip loading - same request as last time
            }
            // Store current request parameters for next comparison
            this.lastRequestParams = currentRequestParams;
           
            const response = await fetch(apiUrl, {
                method: 'GET',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                }
            });
            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }
            const data = await response.json();
            if (!data || !Array.isArray(data)) {
                throw new Error('API response is not in the expected format');
            }
            // Process properties
            let processedProperties = this.processProperties(data);
            this.properties = processedProperties;
            this.totalPages = Math.ceil(this.properties.length / this.config.itemsPerPage);
            // Update results count immediately after setting properties
            this.updateResultsCount();
            // Update URL with current filters
            this.updateUrlWithFilters();
            // Display properties
            this.displayProperties();
        } catch (error) {
            this.properties = [];
            this.totalPages = 0;
            this.updateResultsCount();
            this.displayProperties();
        } finally {
            // Hide loader
            if (window.hideGlobalLoader) {
                window.hideGlobalLoader();
            } else {
            }
            this.isLoading = false;
        }
    }

    // New method: Load initial properties (50 only for fast loading)
    async loadInitialProperties() {
        console.log('🚀 Loading initial properties (50 only)...');
        
        try {
            // Show loader
            if (window.showGlobalLoader) {
                window.showGlobalLoader();
            }
            
            const params = new URLSearchParams();
            
            // Add current location
            const currentLocation = globalFilters.location || 'Málaga';
            params.set('Location', currentLocation);
            
            // Add limit for fast initial load
            params.set('limit', '50');
            params.set('page', '1');
            
            // Add basic filters
            if (globalFilters.minPrice > 0) params.set('PMin', globalFilters.minPrice);
            if (globalFilters.maxPrice > 0) params.set('PMax', globalFilters.maxPrice);
            if (globalFilters.propertyType) params.set('PropertyType', globalFilters.propertyType);
            if (globalFilters.bedrooms) params.set('Beds', globalFilters.bedrooms);
            if (globalFilters.bathrooms) params.set('Baths', globalFilters.bathrooms);
            
            const apiUrl = `${this.config.apiUrl}?${params.toString()}`;
            console.log('🌐 Initial API Call:', apiUrl);
            
            const response = await fetch(apiUrl, {
                method: 'GET',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                }
            });
            
            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }
            
            const data = await response.json();
            console.log(`📦 Initial load: ${data.length} properties for ${currentLocation}`);
            
            if (!data || !Array.isArray(data)) {
                throw new Error('API response is not in the expected format');
            }
            
            // Process and display properties
            this.properties = this.processProperties(data);
            this.totalPages = Math.ceil(this.properties.length / this.config.itemsPerPage);
            this.updateResultsCount();
            this.displayProperties();
            
            // Store in background cache
            this.allProperties.set(currentLocation, data);
            this.initialLoadComplete = true;
            
            console.log('✅ Initial properties loaded successfully');
            
        } catch (error) {
            console.error('❌ Failed to load initial properties:', error);
            // Fallback to original method
            await this.loadProperties(1);
        } finally {
            // Hide loader
            if (window.hideGlobalLoader) {
                window.hideGlobalLoader();
            }
        }
    }

    // Start background loading of all locations
    startBackgroundLoading() {
        if (this.backgroundLoading) {
            console.log('🔄 Background loading already in progress...');
            return;
        }
        
        console.log('🔄 Starting background loading of all locations...');
        this.backgroundLoading = true;
        
        // Load each location in background
        this.allLocations.forEach((location, index) => {
            setTimeout(() => {
                this.loadLocationInBackground(location);
            }, index * 1000); // Stagger requests by 1 second
        });
    }

    // Load a specific location in background
    async loadLocationInBackground(location) {
        console.log(`📥 Background loading: ${location}`);
        
        try {
            const params = new URLSearchParams();
            params.set('Location', location);
            params.set('limit', '500'); // Load all properties for this location
            params.set('page', '1');
            
            const apiUrl = `${this.config.apiUrl}?${params.toString()}`;
            
            const response = await fetch(apiUrl);
            const data = await response.json();
            
            console.log(`✅ Background loaded ${data.length} properties for ${location}`);
            
            // Store in our map
            this.allProperties.set(location, data);
            
            // Update status
            this.updateBackgroundStatus();
            
        } catch (error) {
            console.error(`❌ Failed to background load ${location}:`, error);
        }
    }

    // Update background loading status
    updateBackgroundStatus() {
        const loadedCount = this.allProperties.size;
        const totalLocations = this.allLocations.length;
        
        console.log(`📊 Background progress: ${loadedCount}/${totalLocations} locations loaded`);
        
        if (loadedCount === totalLocations) {
            this.backgroundLoaded = true;
            this.backgroundLoading = false;
            console.log('🎉 All locations loaded! Client-side filtering enabled.');
            this.showBackgroundComplete();
        }
    }

    // Show background loading complete notification
    showBackgroundComplete() {
        // Remove zoom indicator completely since we now have cached data
        const zoomIndicator = document.getElementById('zoom-indicator');
        if (zoomIndicator) {
            zoomIndicator.remove();
        }
        
        // Create a subtle notification
        const notification = document.createElement('div');
        notification.innerHTML = `
            <div style="
                position: fixed;
                top: 20px;
                right: 20px;
                background: #28a745;
                color: white;
                padding: 10px 15px;
                border-radius: 6px;
                font-size: 14px;
                z-index: 1000;
                box-shadow: 0 4px 12px rgba(0,0,0,0.15);
            ">
                ✅ All locations loaded! Instant filtering enabled.
            </div>
        `;
        
        document.body.appendChild(notification);
        
        // Remove after 5 seconds
        setTimeout(() => {
            notification.remove();
        }, 5000);
    }

    // Client-side filtering (once all data is loaded)
    filterPropertiesClientSide(filters) {
        if (!this.backgroundLoaded) {
            console.log('⏳ Background loading not complete yet...');
            return false; // Indicate that client-side filtering is not available
        }
        
        // Only log filtering details in development mode or when debugging
        const isDebugMode = false; // Set to true only when debugging
        
        if (isDebugMode) {
            console.log('🔍 Client-side filtering with:', filters);
            console.log('📍 Location filter:', filters.location);
            console.log('📍 Location type:', typeof filters.location, Array.isArray(filters.location) ? 'array' : 'single');
        }
        
        let allProperties = [];
        
        // Collect all properties from all locations
        this.allProperties.forEach((properties, location) => {
            allProperties = allProperties.concat(properties);
        });
        
        if (isDebugMode) {
            console.log(`📊 Total properties available: ${allProperties.length}`);
        }
        
        // Apply filters efficiently
        const filtered = allProperties.filter(property => {
            // Location filter - handle both single location and array of locations
            if (filters.location && filters.location !== 'all') {
                // Early exit if property has no location
                if (!property.location) return false;
                
                let locationMatch = false;
                
                if (Array.isArray(filters.location)) {
                    // Multiple locations selected - use more efficient matching
                    locationMatch = filters.location.some(loc => 
                        property.location.includes(loc)
                    );
                } else {
                    // Single location - direct comparison
                    locationMatch = property.location.includes(filters.location);
                }
                
                if (!locationMatch) {
                    return false;
                }
            }
            
            // Price filter - early exit for invalid prices
            if (filters.minPrice && (!property.price || property.price < filters.minPrice)) return false;
            if (filters.maxPrice && (!property.price || property.price > filters.maxPrice)) return false;
            
            // Property type filter
            if (filters.propertyType && property.propertyType !== filters.propertyType) return false;
            
            // Bedrooms filter - early exit for invalid bedroom counts
            if (filters.bedrooms && (!property.bedrooms || property.bedrooms < filters.bedrooms)) return false;
            
            return true;
        });
        
        console.log(`✅ Filtered to ${filtered.length} properties`);
        
        // Process and display filtered properties
        this.properties = this.processProperties(filtered);
        this.totalPages = Math.ceil(this.properties.length / this.config.itemsPerPage);
        this.updateResultsCount();
        this.displayProperties();
        
        return true; // Indicate that client-side filtering was successful
    }

    // Get background loading stats
    getBackgroundStats() {
        const stats = {
            backgroundLoaded: this.backgroundLoaded,
            backgroundLoading: this.backgroundLoading,
            initialLoadComplete: this.initialLoadComplete,
            loadedLocations: this.allProperties.size,
            totalLocations: this.allLocations.length,
            totalProperties: 0
        };
        
        this.allProperties.forEach(properties => {
            stats.totalProperties += properties.length;
        });
        
        return stats;
    }
    processProperties(properties) {
        // Create a map to track coordinates and their counts
        const coordinateMap = new Map();
        return properties.map(property => {
            // Get coordinates if available, otherwise use random Spain coordinates
            let latitude = parseFloat(property.gps_x);
            let longitude = parseFloat(property.gps_y);
            // Validate coordinates
            if (isNaN(latitude) || isNaN(longitude) ||
                latitude < -90 || latitude > 90 ||
                longitude < -180 || longitude > 180) {
                const randomCoords = this.getRandomSpainCoordinates();
                latitude = parseFloat(randomCoords.latitude);
                longitude = parseFloat(randomCoords.longitude);
            }
            // Create a key for the coordinate (use city-level grouping for better clustering)
            const coordKey = `${latitude.toFixed(4)},${longitude.toFixed(4)}`; // Less precision for city-level grouping
            const propertyKey = `${property.reference}-${coordKey}`;
            // Get or create offset for this property
            let offset;
            if (this.propertyOffsets.has(propertyKey)) {
                offset = this.propertyOffsets.get(propertyKey);
            } else {
                // Get the count of properties at this coordinate
                const count = coordinateMap.get(coordKey) || 0;
                coordinateMap.set(coordKey, count + 1);
                // Generate new offset with larger spread for high-density areas
                if (count > 0) {
                    // Use larger offsets for properties in the same city area
                    const baseOffset = deterministicOffset(property.reference, count);
                    offset = {
                        lat: baseOffset.lat * 2, // Double the offset for better spread
                        lng: baseOffset.lng * 2
                    };
                } else {
                    offset = { lat: 0, lng: 0 };
                }
                // Store the offset
                this.propertyOffsets.set(propertyKey, offset);
            }
            // Create marker with validated coordinates and offset
            const markerLatLng = [latitude + offset.lat, longitude + offset.lng];
            const processedProperty = {
                id: property.reference,
                reference: property.reference,
                title: property.reference,
                price: property.price || 0,
                location: property.location || 'Location not specified',
                beds: property.beds || "",
                baths: property.baths || "",
                propertySize: property.propertySize || '',
                area: property.area || '',
                image: property.pictureUrl,
                status: 'For Sale',
                propertyType: property.propertyType || 'Property',
                latitude: markerLatLng[0],
                longitude: markerLatLng[1],
                province: property.province,
                description: property.description || '',
                features: [],
                dateAdded: new Date().toISOString(),
                isFeatured: false,
                isNew: false,
                isReduced: false,
                url: property.propertyUrl
            };
            if (properties.indexOf(property) < 3) {
         
            }
            return processedProperty;
        });
    }
    updateResultsCount() {
        const resultsCount = document.getElementById('results-count');
        if (resultsCount) {
            const count = this.properties.length;
            resultsCount.textContent = count === 0 ? 'No Results Found' : 
                count === 1 ? '1 Result Found' : `${count} Results Found`;
        } else {
        }
    }
    displayProperties() {
        // Clear existing markers efficiently
        if (this.markerCluster) {
            this.markerCluster.clearLayers();
        }
        this.markers = [];
        
        // Use requestAnimationFrame to ensure smooth rendering
        requestAnimationFrame(() => {
            this.renderProperties();
        });
    }
    
    renderProperties() {
        // Get or create properties container
        let container = document.querySelector('.property-list');
        if (!container) {
            container = document.createElement('div');
            container.className = 'property-list';
            const mapContainer = document.getElementById('map');
            if (mapContainer) {
                mapContainer.parentNode.insertBefore(container, mapContainer.nextSibling);
            } else {
                return;
            }
        }
        // Clear existing content
        container.innerHTML = '';
        // Update results count (also called here for redundancy)
        this.updateResultsCount();
        if (this.properties.length === 0) {
            // Display no properties message
            const noProperties = document.createElement('div');
            noProperties.className = 'no-properties-message';
            noProperties.innerHTML = `
                <i class="fas fa-search"></i>
                <h3>No Results Found</h3>
                <p>Try adjusting your search filters</p>
            `;
            container.appendChild(noProperties);
            return;
        }
        // Sort properties based on selected sort order
        this.sortProperties();
        // Create sorting dropdown
        this.createSortingDropdown(container);
        // Create properties grid
        const propertiesGrid = document.createElement('div');
        propertiesGrid.className = 'properties-grid';
        container.appendChild(propertiesGrid);
        // Add new markers and create property cards
        if (this.map && this.markerCluster) {
            this.properties.forEach(property => {
                try {
                    // Validate coordinates before creating marker
                    const lat = parseFloat(property.latitude);
                    const lng = parseFloat(property.longitude);
                    if (isNaN(lat) || isNaN(lng) ||
                        lat < -90 || lat > 90 ||
                        lng < -180 || lng > 180) {
                        return;
                    }
                    // Create marker with validated coordinates - Mobile optimized sizes
                    const isMobile = window.innerWidth <= 768;
                    const markerWidth = isMobile ? 70 : 56;
                    const markerHeight = isMobile ? 25 : 19;
                    // Ensure marker dimensions are even numbers for better centering
                    const adjustedWidth = markerWidth % 2 === 0 ? markerWidth : markerWidth + 1;
                    const adjustedHeight = markerHeight % 2 === 0 ? markerHeight : markerHeight + 1;
                    // Check if this property has a price range
                    const hasPriceRange = this.isPriceRange(property.price);
                    const markerClass = hasPriceRange ? 'custom-marker price-range' : 'custom-marker';
                    
                    const marker = L.marker([lat, lng], {
                        icon: L.divIcon({
                            className: markerClass,
                            html: `<div class="price-marker">${this.formatPrice(property.price)}</div>`,
                            iconSize: [adjustedWidth, adjustedHeight],
                            iconAnchor: [adjustedWidth/2, adjustedHeight], // Center horizontally, position at point
                            popupAnchor: [0, -adjustedHeight - 10], // Position popup above marker with small gap
                            interactive: true,
                            keyboard: true,
                            riseOnHover: false, // Disable rise on hover to prevent position changes
                            riseOffset: 0
                        }),
                        interactive: true,
                        keyboard: true,
                        riseOnHover: false, // Disable rise on hover to prevent position changes
                        riseOffset: 0
                    });
                    // Store property ID for later reference
                    marker.propertyId = property.id;
                    // Create popup content
                    const popupContent = this.createPropertyPopup(property);
                    marker.bindPopup(popupContent, {
                        offset: L.point(0, 20), // Small offset to ensure popup is visible above marker
                        className: 'property-popup',
                        maxWidth: 300,
                        minWidth: 200,
                        autoClose: false,
                        closeButton: true
                    });
                    // Add click event to marker - this should open the popup
                    marker.on('click', (e) => {
                        // Prevent event bubbling
                        e.originalEvent.stopPropagation();
                        e.originalEvent.preventDefault();
                        
                        // Check if there's already an open popup
                        if (this.map && this.map._popup) {
                            const currentPopup = this.map._popup;
                            const currentPropertyId = currentPopup._source && currentPopup._source.propertyId;
                            
                            // If clicking on the same property marker, toggle the popup
                            if (currentPropertyId === property.id) {
                                this.map.closePopup();
                                return; // Don't proceed with opening popup
                            }
                            
                            // If clicking on a different property marker, close the current popup
                            if (currentPropertyId && currentPropertyId !== property.id) {
                                this.map.closePopup();
                            }
                        }
                        
                        // When clicking on marker, open the popup
                        this.showPropertyOnMap(property);
                        this.highlightPropertyCard(property.id);
                    });
                    this.markers.push(marker);
                    this.markerCluster.addLayer(marker);
                    // Create property card
                    this.createPropertyCard(property, propertiesGrid);
                } catch (error) {
                }
            });
        } else {
            this.properties.forEach(property => {
                this.createPropertyCard(property, propertiesGrid);
            });
        }
        // Ensure markers are properly rendered with a single, efficient refresh
        if (this.markerCluster && this.markers.length > 0) {
            // Use requestAnimationFrame for smooth rendering
            requestAnimationFrame(() => {
                this.markerCluster.refreshClusters();
                if (this.map) {
                    this.map.invalidateSize();
                }
            });
        }
        
        // Process any pending property shows once after properties are displayed
        this.processPendingPropertyShows();
    }
    // New method to sort properties
    sortProperties() {
        if (!this.properties || this.properties.length === 0) {
            return;
        }
        // Get sorting function from options
        const sortOption = sortOptions[globalFilters.sortOrder] || sortOptions.default;
        // Apply sorting
        this.properties.sort(sortOption.fn);
        // Log first few properties to verify sorting
        if (this.properties.length > 0) {
            this.properties.slice(0, 3).forEach((prop, index) => {
            });
        }
    }
    // New method to create sorting dropdown
    createSortingDropdown(container) {
        // Find the existing sorting dropdown
        const sortDropdown = document.querySelector('.sort-dropdown');
        if (!sortDropdown) {
            return;
        }
        // Find the sort options
        const sortOptions = sortDropdown.querySelectorAll('.sort-option');
        // Add click event listeners to each sort option
        sortOptions.forEach(option => {
            option.addEventListener('click', (e) => {
                e.preventDefault();
                e.stopPropagation();
                const newSortOrder = option.dataset.value;
                // Update the selected text
                const selectedText = document.querySelector('.custom-select[data-filter="sort"] .selected-text');
                if (selectedText) {
                    selectedText.textContent = option.querySelector('span').textContent;
                }
                // Update global filter
                globalFilters.sortOrder = newSortOrder;
                // Close the dropdown
                const customSelect = document.querySelector('.custom-select[data-filter="sort"]');
                if (customSelect) {
                    customSelect.classList.remove('active');
                }
                // Sort properties and update display without fetching from API
                this.sortProperties();
                // Just redisplay the properties without making an API call
                const propertyListContainer = document.querySelector('.property-list');
                if (propertyListContainer) {
                    const propertiesGrid = propertyListContainer.querySelector('.properties-grid');
                    if (propertiesGrid) {
                        // Clear existing property cards
                        propertiesGrid.innerHTML = '';
                        // Create property cards with sorted properties
                        this.properties.forEach(property => {
                            this.createPropertyCard(property, propertiesGrid);
                        });
                    } else {
                    }
                } else {
                }
                // Update URL with new sort order
                this.updateUrlWithFilters();
            });
        });
        // Also add click event to the select header to toggle dropdown
        const selectHeader = document.querySelector('.custom-select[data-filter="sort"] .select-header');
        if (selectHeader) {
            selectHeader.addEventListener('click', (e) => {
                e.preventDefault();
                e.stopPropagation();
                const customSelect = document.querySelector('.custom-select[data-filter="sort"]');
                if (customSelect) {
                    customSelect.classList.toggle('active');
                }
            });
        }
        // Close dropdown when clicking outside
        document.addEventListener('click', (e) => {
            const customSelect = document.querySelector('.custom-select[data-filter="sort"]');
            if (customSelect && !customSelect.contains(e.target)) {
                customSelect.classList.remove('active');
            }
        });
    }
    updateFilters(newFilters) {
        // Only update filters that are provided in newFilters
        Object.keys(newFilters).forEach(key => {
            if (newFilters[key] === undefined || newFilters[key] === null) {
                delete globalFilters[key];
            } else {
                globalFilters[key] = newFilters[key];
            }
        });
        
        // If the location was changed by the user (via UI interaction), clear the
        // initial URL-driven flags so that subsequent overlay updates and URL
        // construction use the *new* location instead of the one that came from
        // the page load.
        if (Object.prototype.hasOwnProperty.call(newFilters, 'location')) {
            this.locationSetFromUrl = false;
            this.originalLocationParam = null;
            this.mainLocationForUI = null;
            if (this.urlResetTimer) {
                clearTimeout(this.urlResetTimer);
                this.urlResetTimer = null;
            }
        }
        
        // Update URL parameters
        this.updateUrlWithFilters();
        
        // Always use client-side filtering if background data is loaded
        if (this.backgroundLoaded && this.allProperties.size > 0) {
            console.log('⚡ Using client-side filtering (instant results)');
            this.filterPropertiesClientSide(newFilters);
            // Hide loading indicator immediately since filtering is instant
            if (window.hideGlobalLoader) {
                window.hideGlobalLoader();
            }
            return; // Exit early - no need for API call
        }
        
        // Fallback to API call if client-side filtering is not available
        console.log('🌐 Using API filtering (background data not ready)');
        
        // Show loading indicator
        if (window.showGlobalLoader) {
            window.showGlobalLoader();
        }
        
        // Load properties directly since this is the SearchByMap class
        this.debouncedLoadProperties(1, 'updateFilters')
            .then(() => {
                // Hide loading indicator when properties are loaded
                if (window.hideGlobalLoader) {
                    window.hideGlobalLoader();
                }
            })
            .catch(error => {
                // Hide loading indicator even if there's an error
                if (window.hideGlobalLoader) {
                    window.hideGlobalLoader();
                }
            });
    }
    // Helper method to load properties with proper loading indicator
    async loadPropertiesWithLoader(page = 1) {
        // Prevent multiple simultaneous calls
        if (this.isLoadingProperties) {
            console.log('Properties already loading, skipping request');
            return;
        }
        
        this.isLoadingProperties = true;
        
        // Show loading indicator
        if (window.showGlobalLoader) {
            window.showGlobalLoader();
        }
        try {
            await this.loadProperties(page);
        } catch (error) {
            console.error('Error loading properties:', error);
        } finally {
            // Hide loading indicator
            if (window.hideGlobalLoader) {
                window.hideGlobalLoader();
            }
            this.isLoadingProperties = false;
        }
    }
    showLoadingIndicator() {
        this.loadingStartTime = Date.now();
        this.currentLoadingStage = 0;
        let loader = document.getElementById('properties-loader');
        if (!loader) {
            this.createEnhancedLoader();
            loader = document.getElementById('properties-loader');
        }
        loader.style.display = 'flex';
        // Start progressive enhancement after 15 seconds
        this.loadingEnhancementTimer = setTimeout(() => {
            this.enhanceLoadingExperience();
        }, 15000);
        // Update loading stages every 5 seconds after initial 15
        this.loadingStageTimer = setTimeout(() => {
            this.updateLoadingStage();
        }, 20000);
        // Start real-time timer update
        this.startLoadingTimer();
    }
    createEnhancedLoader() {
        const loader = document.createElement('div');
        loader.id = 'properties-loader';
        loader.innerHTML = `
            <div class="loader-content">
                <div class="loader-visual">
                    <div class="loader-spinner"></div>
                    <div class="loader-progress-ring">
                        <svg class="progress-ring" width="60" height="60">
                            <circle class="progress-ring__circle" stroke="#EA682F" stroke-width="2" 
                                    fill="transparent" r="28" cx="30" cy="30"/>
                        </svg>
                    </div>
                </div>
                <div class="loader-text">Loading Properties...</div>
                <div class="loader-subtext">Please wait</div>
                <div class="loader-details"></div>
                <div class="loader-tips"></div>
            </div>
        `;
        this.addEnhancedLoaderStyles();
        document.body.appendChild(loader);
    }
    addEnhancedLoaderStyles() {
        const styleId = 'enhanced-loader-styles';
        if (document.getElementById(styleId)) return;
        const style = document.createElement('style');
        style.id = styleId;
        style.textContent = `
            #properties-loader {
                position: fixed;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                background: rgba(255, 255, 255, 0.95);
                backdrop-filter: blur(5px);
                display: flex;
                justify-content: center;
                align-items: center;
                z-index: 9999;
                font-family: "Onest", -apple-system, BlinkMacSystemFont, sans-serif;
            }
            .loader-content {
                text-align: center;
                padding: 2.5rem;
                background: white;
                border-radius: 16px;
                box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
                max-width: 400px;
                width: 90%;
                position: relative;
                overflow: hidden;
            }
            .loader-visual {
                position: relative;
                width: 60px;
                height: 60px;
                margin: 0 auto 1.5rem;
            }
            .loader-spinner {
                width: 48px;
                height: 48px;
                border: 3px solid rgba(234, 104, 47, 0.1);
                border-top: 3px solid #EA682F;
                        border-radius: 50%;
                        animation: spin 1s linear infinite;
                position: absolute;
                top: 6px;
                left: 6px;
            }
            .loader-progress-ring {
                position: absolute;
                top: 0;
                left: 0;
                opacity: 0;
                transition: opacity 0.5s ease;
            }
            .progress-ring__circle {
                transform: rotate(-90deg);
                transform-origin: 50% 50%;
                stroke-dasharray: 175.93;
                stroke-dashoffset: 175.93;
                transition: stroke-dashoffset 0.5s ease;
            }
            .loader-text {
                font-size: 1.2rem;
                color: #333;
                margin-bottom: 0.5rem;
                font-weight: 600;
                transition: all 0.3s ease;
            }
            .loader-subtext {
                font-size: 1rem;
                color: #666;
                margin-bottom: 1rem;
                transition: all 0.3s ease;
            }
            .loader-details {
                font-size: 0.9rem;
                color: #EA682F;
                margin-bottom: 1rem;
                min-height: 20px;
                opacity: 0;
                transition: all 0.3s ease;
            }
            .loader-tips {
                font-size: 0.85rem;
                color: #666;
                background: rgba(234, 104, 47, 0.05);
                padding: 0.75rem;
                border-radius: 8px;
                border-left: 3px solid #EA682F;
                opacity: 0;
                transition: all 0.3s ease;
                text-align: left;
            }
            .loader-tips.show {
                opacity: 1;
            }
            .loader-details.show {
                opacity: 1;
            }
            .progress-ring.show {
                opacity: 1;
            }
            @keyframes spin {
                0% { transform: rotate(0deg); }
                100% { transform: rotate(360deg); }
            }
            @keyframes pulse {
                0%, 100% { transform: scale(1); }
                50% { transform: scale(1.05); }
            }
            .loader-content.enhanced {
                animation: pulse 2s ease-in-out infinite;
            }
            .loader-content.stage-2 {
                background: linear-gradient(135deg, #fff 0%, rgba(234, 104, 47, 0.02) 100%);
            }
            .loader-content.stage-3 {
                background: linear-gradient(135deg, #fff 0%, rgba(234, 104, 47, 0.05) 100%);
                border: 1px solid rgba(234, 104, 47, 0.1);
            }
        `;
        document.head.appendChild(style);
    }
    enhanceLoadingExperience() {
        const loader = document.getElementById('properties-loader');
        if (!loader) return;
        const content = loader.querySelector('.loader-content');
        const text = loader.querySelector('.loader-text');
        const subtext = loader.querySelector('.loader-subtext');
        const details = loader.querySelector('.loader-details');
        const tips = loader.querySelector('.loader-tips');
        const progressRing = loader.querySelector('.loader-progress-ring');
        // Add enhanced class for animation
        content.classList.add('enhanced');
        // Update text to be more reassuring
        text.textContent = 'Still loading properties...';
        subtext.textContent = this.getRandomEncouragingMessage();
        // Show progress ring
        progressRing.classList.add('show');
        // Show details with encouraging message
        details.textContent = '🔍 Searching through thousands of properties...';
        details.classList.add('show');
        // Show helpful tips
        tips.innerHTML = `
            <strong>💡 Did you know?</strong><br>
            We're searching through our entire property database to find the perfect matches for your criteria. 
            Quality results take a moment!
        `;
        tips.classList.add('show');
        // Animate progress ring
        this.animateProgressRing();
        // Change encouraging messages every 3 seconds
        this.encouragingMessageTimer = setInterval(() => {
            if (subtext) {
                subtext.textContent = this.getRandomEncouragingMessage();
            }
        }, 3000);
    }
    getRandomEncouragingMessage() {
        const messages = [
            'Our servers are working hard for you!',
            'Searching for the perfect properties...',
            'Almost ready with your results!',
            'Finding the best matches in Costa del Sol...',
            'Quality properties take a moment to find!',
            'Hang tight, great things are coming!',
            'Curating the finest properties for you...',
            'Your dream property might be in this search!',
            'Costa del Sol has amazing options loading...',
            'Worth the wait - premium properties ahead!'
        ];
        return messages[Math.floor(Math.random() * messages.length)];
    }
    updateLoadingStage() {
        const loader = document.getElementById('properties-loader');
        if (!loader) return;
        this.currentLoadingStage++;
        const content = loader.querySelector('.loader-content');
        const text = loader.querySelector('.loader-text');
        const subtext = loader.querySelector('.loader-subtext');
        const details = loader.querySelector('.loader-details');
        const tips = loader.querySelector('.loader-tips');
        const loadingTime = Math.floor((Date.now() - this.loadingStartTime) / 1000);
        switch (this.currentLoadingStage) {
            case 1: // 20+ seconds
                content.classList.add('stage-2');
                text.textContent = 'Processing your request...';
                subtext.textContent = `Loading for ${loadingTime}s - Hang tight!`;
                details.textContent = '⚙️ Optimizing search parameters...';
                tips.innerHTML = `
                    <strong>🎯 Pro tip:</strong><br>
                    Try adjusting your search area or price range if this takes too long. 
                    Smaller areas load faster!
                `;
                break;
            case 2: // 25+ seconds
                content.classList.add('stage-3');
                text.textContent = 'Almost there!';
                subtext.textContent = `${loadingTime}s elapsed - Final steps...`;
                details.textContent = '🚀 Finalizing property data...';
                tips.innerHTML = `
                    <strong>🌟 Fun fact:</strong><br>
                    We're checking ${this.getRandomPropertyCount()} properties across the Costa del Sol 
                    to ensure you get the best selection!
                `;
                break;
            case 3: // 30+ seconds
                text.textContent = 'Taking longer than expected...';
                subtext.textContent = 'Our servers might be busy - thanks for your patience!';
                details.textContent = '🔄 Retrying connection...';
                tips.innerHTML = `
                    <strong>⏰ Still here?</strong><br>
                    If this continues, try refreshing the page or contact our support team. 
                    We're here to help!
                `;
                break;
            default: // 35+ seconds and beyond
                const minutes = Math.floor(loadingTime / 60);
                const seconds = loadingTime % 60;
                const timeStr = minutes > 0 ? `${minutes}m ${seconds}s` : `${seconds}s`;
                text.textContent = 'Something seems unusual...';
                subtext.textContent = `Loading time: ${timeStr}`;
                details.textContent = '🔧 Please consider refreshing the page';
                tips.innerHTML = `
                    <strong>📞 Need help?</strong><br>
                    This is taking unusually long. Please refresh the page or 
                    <a href="mailto:support@solvista.com" style="color: #EA682F;">contact support</a>.
                `;
                break;
        }
        // Schedule next stage
        if (this.currentLoadingStage < 10) {
            this.loadingStageTimer = setTimeout(() => {
                this.updateLoadingStage();
            }, 5000);
        }
    }
    animateProgressRing() {
        const circle = document.querySelector('.progress-ring__circle');
        if (!circle) return;
        let progress = 0;
        const animate = () => {
            progress += 1;
            const circumference = 2 * Math.PI * 28;
            const offset = circumference - (progress / 100) * circumference;
            circle.style.strokeDashoffset = offset;
            if (progress < 100) {
                setTimeout(animate, 100);
            } else {
                // Reset and repeat
                setTimeout(() => {
                    progress = 0;
                    animate();
                }, 1000);
            }
        };
        animate();
    }
    getRandomPropertyCount() {
        const counts = ['2,500+', '3,200+', '4,100+', '2,800+', '3,600+', '5,000+'];
        return counts[Math.floor(Math.random() * counts.length)];
    }
    startLoadingTimer() {
        // Update timer every second
        this.loadingTimerInterval = setInterval(() => {
            if (!this.loadingStartTime) return;
            const elapsed = Math.floor((Date.now() - this.loadingStartTime) / 1000);
            const loader = document.getElementById('properties-loader');
            if (!loader) return;
            const subtext = loader.querySelector('.loader-subtext');
            if (subtext && elapsed < 15) {
                // Show timer for first 15 seconds
                subtext.textContent = `${elapsed}s elapsed...`;
            }
        }, 1000);
    }
    hideLoadingIndicator() {
        // Clear all loading timers
        if (this.loadingEnhancementTimer) {
            clearTimeout(this.loadingEnhancementTimer);
            this.loadingEnhancementTimer = null;
        }
        if (this.loadingStageTimer) {
            clearTimeout(this.loadingStageTimer);
            this.loadingStageTimer = null;
        }
        if (this.loadingTimerInterval) {
            clearInterval(this.loadingTimerInterval);
            this.loadingTimerInterval = null;
        }
        if (this.encouragingMessageTimer) {
            clearInterval(this.encouragingMessageTimer);
            this.encouragingMessageTimer = null;
        }
        // Reset loading state
        this.currentLoadingStage = 0;
        this.loadingStartTime = null;
        // Hide enhanced loader
        const loader = document.getElementById('properties-loader');
        if (loader) {
            loader.style.display = 'none';
        }
        // Also hide old loading indicator if it exists
        const oldLoader = document.getElementById('loading-indicator');
        if (oldLoader) {
            oldLoader.style.display = 'none';
        }
    }
    updateUrlWithFilters() {
        const urlParams = new URLSearchParams(window.location.search);
        // Clear existing filter parameters
        for (const key of urlParams.keys()) {
            if (key.startsWith('filter_') ||
                key === 'Location' ||
                key === 'PropertyType' ||
                key === 'PMin' ||
                key === 'PMax' ||
                key === 'MinSize' ||
                key === 'MaxSize' ||
                key === 'Beds' ||
                key === 'Baths' ||
                key === 'rsoref' ||
                key === 'reference' ||
                key === 'beach' ||
                key === 'golf' ||
                key === 'modern' ||
                key === 'new' ||
                key === 'seaview' ||
                key === 'investment' ||
                key === 'min-built' ||
                key === 'features' ||
                key === 'sort') {
                urlParams.delete(key);
            }
        }
        // Add quick filters to URL
        if (globalFilters.beach) urlParams.set('beach', 'true');
        if (globalFilters.golf) urlParams.set('golf', 'true');
        if (globalFilters.modern) urlParams.set('modern', 'true');
        if (globalFilters.new) urlParams.set('new', 'true');
        if (globalFilters.seaview) urlParams.set('seaview', 'true');
        if (globalFilters.investment) urlParams.set('investment', 'true');
        // Add advanced filters to URL (only if true)
        if (globalFilters.minBuilt > 0) {
            urlParams.set('MinSize', globalFilters.minBuilt);
        } else if (globalFilters.minSize > 0) {
            urlParams.set('MinSize', globalFilters.minSize);
        }
        if (globalFilters.maxSize > 0) {
            urlParams.set('MaxSize', globalFilters.maxSize);
        }
        if (globalFilters.features && globalFilters.features !== 'any') urlParams.set('features', globalFilters.features);
        if (globalFilters.sortOrder && globalFilters.sortOrder !== 'default') urlParams.set('sort', globalFilters.sortOrder);
        // Add other filters with correct case and comma separation for multiple values
        if (globalFilters.location) {
            // If location was set from URL, preserve the original parameter
            if (this.locationSetFromUrl && this.originalLocationParam) {
                urlParams.set('Location', this.originalLocationParam);
            } else {
                const locations = Array.isArray(globalFilters.location) ? globalFilters.location : [globalFilters.location];
                if (locations.length > 0) {
                    urlParams.set('Location', locations.join(','));
                }
            }
        }
        if (globalFilters.propertyType) {
            const propertyTypes = Array.isArray(globalFilters.propertyType) ? globalFilters.propertyType : [globalFilters.propertyType];
            if (propertyTypes.length > 0) {
                urlParams.set('PropertyType', propertyTypes.join(','));
            }
        }
        if (globalFilters.minPrice > 0) {
            urlParams.set('PMin', globalFilters.minPrice);
        }
        if (globalFilters.maxPrice > 0) {
            urlParams.set('PMax', globalFilters.maxPrice);
        }
        if (globalFilters.minSize > 0) {
            urlParams.set('MinSize', globalFilters.minSize);
        }
        if (globalFilters.maxSize > 0) {
            urlParams.set('MaxSize', globalFilters.maxSize);
        }
        if (globalFilters.bedrooms) {
            const bedrooms = Array.isArray(globalFilters.bedrooms) ? globalFilters.bedrooms : [globalFilters.bedrooms];
            if (bedrooms.length > 0) {
                urlParams.set('Beds', bedrooms.join(','));
            }
        }
        if (globalFilters.bathrooms) {
            const bathrooms = Array.isArray(globalFilters.bathrooms) ? globalFilters.bathrooms : [globalFilters.bathrooms];
            if (bathrooms.length > 0) {
                urlParams.set('Baths', bathrooms.join(','));
            }
        }
        // Add reference filter to URL
        if (globalFilters.reference && globalFilters.reference.trim() !== '') {
            urlParams.set('rsoref', globalFilters.reference.trim());
        }
        // Update URL without reloading the page
        const newUrl = `${window.location.pathname}?${urlParams.toString()}`;
        window.history.pushState({}, '', newUrl);
    }
    setupEventListeners() {
        try {
            // Filter toggle
            const filterToggle = document.querySelector('.filter-toggle');
            const filterContent = document.querySelector('.filter-content');
            if (filterToggle && filterContent) {
                filterToggle.addEventListener('click', (e) => {
                    e.preventDefault();
                    e.stopPropagation();
                    filterContent.classList.toggle('active');
                    filterToggle.classList.toggle('active');
                });
                // Close dropdown when clicking outside
                document.addEventListener('click', (e) => {
                    const isClickInside = filterContent.contains(e.target) || filterToggle.contains(e.target);
                    if (!isClickInside) {
                        filterContent.classList.remove('active');
                        filterToggle.classList.remove('active');
                    }
                });
                filterContent.addEventListener('click', (e) => {
                    e.stopPropagation();
                });
            }
            // Reset filters button
            const resetButton = document.querySelector('.reset-filters');
            if (resetButton) {
                resetButton.addEventListener('click', (e) => {
                    e.preventDefault();
                    this.resetAllFilters();
                });
            }
            // Toggle advanced filters
            const toggleAdvancedFiltersBtn = document.querySelector('.toggle-advanced-filters');
            const advancedFiltersContainer = document.querySelector('.advanced-filters-container');
            if (toggleAdvancedFiltersBtn && advancedFiltersContainer) {
                toggleAdvancedFiltersBtn.addEventListener('click', () => {
                    const isHidden = advancedFiltersContainer.style.display === 'none';
                    advancedFiltersContainer.style.display = isHidden ? 'block' : 'none';
                    // Update button text
                    const buttonText = toggleAdvancedFiltersBtn.querySelector('span');
                    if (buttonText) {
                        buttonText.textContent = isHidden ? 'Hide Advanced Filters' : 'Advanced Filters';
                    }
                });
            }
            // Setup filter controls
            this.setupFilterControls();
            // Map container
            const mapContainer = document.querySelector('.property-search-map-container');
            if (mapContainer) {
                mapContainer.addEventListener('click', (e) => {
                    if (e.target === mapContainer) {
                        filterContent?.classList.remove('active');
                        filterToggle?.classList.remove('active');
                    }
                });
            }
            // Clear highlights when clicking on map (outside markers)
            if (this.map) {
                this.map.on('click', (e) => {
                    // Only clear if clicking on the map itself, not on markers
                    if (e.originalEvent.target.classList.contains('leaflet-interactive') ||
                        e.originalEvent.target.classList.contains('leaflet-pane')) {
                        this.clearAllHighlights();
                    }
                });
            }
            // Add global click handler for all dropdowns
            document.addEventListener('click', (e) => {
                // Close all select dropdowns when clicking outside
                document.querySelectorAll('.select-dropdown').forEach(dropdown => {
                    const select = dropdown.closest('.custom-select');
                    if (select && !select.contains(e.target)) {
                        dropdown.classList.remove('active');
                    }
                });
                // Close filter content when clicking outside
                if (filterContent && !filterContent.contains(e.target) && !filterToggle.contains(e.target)) {
                    filterContent.classList.remove('active');
                    filterToggle.classList.remove('active');
                }
            });
            // Add map movement detection
            if (this.map) {
                let mapMoveTimeout;
                let isMapLoading = false;
                // Disable map movement while loading
                const disableMapMovement = () => {
                    if (this.map) {
                        this.map.dragging.disable();
                        this.map.touchZoom.disable();
                        this.map.doubleClickZoom.disable();
                        this.map.scrollWheelZoom.disable();
                        this.map.boxZoom.disable();
                        this.map.keyboard.disable();
                    }
                };
                // Enable map movement after loading
                const enableMapMovement = () => {
                    if (this.map) {
                        this.map.dragging.enable();
                        this.map.touchZoom.enable();
                        this.map.doubleClickZoom.enable();
                        this.map.scrollWheelZoom.enable();
                        this.map.boxZoom.enable();
                        this.map.keyboard.enable();
                    }
                };
                
                // Add zoom change event listener
                this.map.on('zoomend', () => {
                    console.log('🔍 ZOOM EVENT - Current zoom level:', this.map.getZoom());
                    console.log('🔍 ZOOM EVENT - Is property focused:', this.isPropertyFocused);
                    console.log('🔍 ZOOM EVENT - Background loaded:', this.backgroundLoaded);
                    console.log('🔍 ZOOM EVENT - All properties size:', this.allProperties.size);
                    console.log('🔍 ZOOM EVENT - Current filters:', globalFilters);
                    this.handleZoomChange();
                });
                
                this.map.on('moveend', () => {
                    console.log('🗺️ MAP MOVE EVENT - Map moved to new position');
                    console.log('🗺️ MAP MOVE EVENT - Is property focused:', this.isPropertyFocused);
                    console.log('🗺️ MAP MOVE EVENT - Location set from URL:', this.locationSetFromUrl);
                    console.log('🗺️ MAP MOVE EVENT - Current filters:', globalFilters);
                    
                    if (this.isPropertyFocused) {
                        console.log('🗺️ MAP MOVE EVENT - Skipping due to property focus');
                        return;
                    }
                    // Prevent popup closing during property focus
                    if (this.preventPopupClose) {
                        console.log('🗺️ MAP MOVE EVENT - Skipping due to popup close prevention');
                        return;
                    }
                    if (isMapLoading) {
                        console.log('🗺️ MAP MOVE EVENT - Skipping due to map loading');
                        return;
                    }
                    if (mapMoveTimeout) clearTimeout(mapMoveTimeout);
                    mapMoveTimeout = setTimeout(async () => {
                        const bounds = this.map.getBounds();
                        const center = bounds.getCenter();
                        console.log('🗺️ MAP MOVE EVENT - Map bounds:', bounds);
                        console.log('🗺️ MAP MOVE EVENT - Map center:', center);
                        
                        const citiesInView = [];
                        for (const [city, coords] of Object.entries(cityCoordinates)) {
                            const distance = this.calculateDistance(center.lat, center.lng, coords.lat, coords.lng);
                            if (distance <= 10) citiesInView.push(city);
                        }
                        console.log('🗺️ MAP MOVE EVENT - Cities in view:', citiesInView);
                        console.log('🗺️ MAP MOVE EVENT - Last visible cities:', lastVisibleCities);
                        
                        if (!arraysEqual(citiesInView, lastVisibleCities)) {
                            console.log('🗺️ MAP MOVE EVENT - Cities changed, updating...');
                            lastVisibleCities = citiesInView.slice();
                            // Reset URL flag on significant map movement to re-enable dynamic loading
                            if (this.locationSetFromUrl && citiesInView.length > 0) {
                                console.log('🗺️ MAP MOVE EVENT - Resetting URL flag');
                                this.locationSetFromUrl = false;
                                if (this.urlResetTimer) {
                                    clearTimeout(this.urlResetTimer);
                                    this.urlResetTimer = null;
                                }
                            }
                            // Don't override location if it was set from URL
                            if (!this.locationSetFromUrl) {
                                console.log('🗺️ MAP MOVE EVENT - Updating global filters location to:', citiesInView);
                                globalFilters.location = citiesInView;
                                // Update query params
                                if (typeof this.updateUrlWithFilters === 'function') {
                                    this.updateUrlWithFilters();
                                } else if (window.searchByMap && typeof window.searchByMap.updateUrlWithFilters === 'function') {
                                    window.searchByMap.updateUrlWithFilters();
                                }
                            }
                            // Only update UI and reload properties if location wasn't set from URL
                            if (!this.locationSetFromUrl) {
                                console.log('🗺️ MAP MOVE EVENT - Updating UI and reloading properties');
                                // Update location filter UI
                                if (typeof this.updateCheckboxesFromFilters === 'function') {
                                    this.updateCheckboxesFromFilters(globalFilters);
                                } else if (window.searchByMap && typeof window.searchByMap.updateCheckboxesFromFilters === 'function') {
                                    window.searchByMap.updateCheckboxesFromFilters(globalFilters);
                                }
                                
                                // Load properties for the new cities in view
                                console.log('🗺️ Map moved - loading properties for cities:', citiesInView);
                                
                                // Check if we have cached data for these cities
                                if (this.backgroundLoaded && this.allProperties.size > 0) {
                                    console.log('⚡ Using cached data for map movement');
                                    const success = this.filterPropertiesClientSide(globalFilters);
                                    console.log('⚡ Client-side filtering result:', success);
                                } else {
                                    console.log('🌐 Loading properties from API for map movement');
                                    await this.loadProperties(1);
                                }
                            } else {
                                console.log('🗺️ MAP MOVE EVENT - Skipping property reload due to URL location');
                            }
                        } else {
                            console.log('🗺️ Map moved but same cities in view');
                        }
                    }, 500);
                });
            }
        } catch (error) {
            console.error('❌ Error in setupEventListeners:', error);
        }
    }
    setupFilterControls() {
        try {
            // Setup custom select dropdowns
            document.querySelectorAll('.custom-select').forEach(select => {
                const header = select.querySelector('.select-header');
                const dropdown = select.querySelector('.select-dropdown');
                if (header && dropdown) {
                    // Toggle dropdown on header click
                    header.addEventListener('click', (e) => {
                        e.stopPropagation();
                        // Close all other dropdowns
                        document.querySelectorAll('.custom-select.open').forEach(otherSelect => {
                            if (otherSelect !== select) {
                                otherSelect.classList.remove('open');
                                otherSelect.querySelector('.select-dropdown').style.display = 'none';
                            }
                        });
                        // Toggle this dropdown
                        const isOpen = select.classList.toggle('open');
                        dropdown.style.display = isOpen ? 'block' : 'none';
                    });
                    // Setup search functionality
                    const searchInput = dropdown.querySelector('.search-box input');
                    if (searchInput) {
                        searchInput.addEventListener('input', (e) => {
                            const searchValue = e.target.value.toLowerCase();
                            const options = dropdown.querySelectorAll('.checkbox-wrapper-4');
                            options.forEach(option => {
                                const text = option.textContent.toLowerCase();
                                option.style.display = text.includes(searchValue) ? '' : 'none';
                            });
                        });
                        // Prevent dropdown from closing when clicking in search input
                        searchInput.addEventListener('click', (e) => {
                            e.stopPropagation();
                        });
                    }
                    // Prevent dropdown from closing when clicking inside dropdown
                    dropdown.addEventListener('click', (e) => {
                        e.stopPropagation();
                    });
                }
            });
            // Close all dropdowns when clicking outside
            document.addEventListener('click', () => {
                document.querySelectorAll('.custom-select.open').forEach(select => {
                    select.classList.remove('open');
                    const dropdown = select.querySelector('.select-dropdown');
                    if (dropdown) {
                        dropdown.style.display = 'none';
                    }
                });
            });
            // Location filter - handle checkboxes
            const locationCheckboxes = document.querySelectorAll('input[name="location"]');
            if (locationCheckboxes.length > 0) {
                // Only set initial value to Málaga if location wasn't set from URL
                if (!this.locationSetFromUrl) {
                    // Find Málaga checkbox and check it
                    const malagaCheckbox = document.querySelector('input[name="location"][value="Málaga"]');
                    if (malagaCheckbox) {
                        malagaCheckbox.checked = true;
                        globalFilters.location = 'Málaga';
                        // Set initial previous location to avoid unnecessary centering on first search
                        this.previousLocation = 'Málaga';
                        // Add initial city overlay
                        this.updateCityOverlays(Array.isArray(globalFilters.location) ? globalFilters.location : [globalFilters.location]);
                    }
                }
                
                // Add event listeners to all location checkboxes
                locationCheckboxes.forEach(checkbox => {
                    checkbox.addEventListener('change', (e) => {
                        const locationName = e.target.value;
                        console.log('Location checkbox changed:', locationName, 'checked:', e.target.checked);
                        
                        // For now, keep single selection behavior
                        // Uncheck all other checkboxes
                        locationCheckboxes.forEach(cb => {
                            if (cb !== e.target) {
                                cb.checked = false;
                            }
                        });
                        
                        // Update global filters
                        if (e.target.checked) {
                            globalFilters.location = locationName;
                            console.log('Location changed to:', locationName, '- waiting for Search Properties button');
                        } else {
                            globalFilters.location = '';
                        }
                        
                        // Only update URL, don't trigger API call or update city overlays
                        this.updateUrlWithFilters();
                        // Don't call loadProperties here - wait for Search Properties button
                        // Don't call updateCityOverlays here - wait for Search Properties button
                        // Don't center map here - wait for Search Properties button
                    });
                });
            }
            // Property type filter
            const propertyTypeFilter = document.querySelector('.property-type-filter');
            if (propertyTypeFilter) {
                propertyTypeFilter.addEventListener('change', (e) => {
                    const value = e.target.value;
                    globalFilters.propertyType = value === 'any' ? '' : value;
                    this.updateUrlWithFilters();
                    // Removed: this.loadPropertiesWithLoader(1);
                });
            }
            // Price range filter - mutually exclusive (only min OR max, not both)
            const minPriceFilter = document.querySelector('.min-price-filter');
            const maxPriceFilter = document.querySelector('.max-price-filter');
            if (minPriceFilter) {
                minPriceFilter.addEventListener('change', (e) => {
                    const value = e.target.value;
                    globalFilters.minPrice = value === 'any' ? 0 : parseInt(value);
                    
                    // Clear max price when min price is selected
                    if (globalFilters.minPrice > 0) {
                        globalFilters.maxPrice = 0;
                        if (maxPriceFilter) {
                            maxPriceFilter.value = 'any';
                        }
                        // Clear max price checkboxes
                        const maxPriceCheckboxes = document.querySelectorAll('input[name="max-price"]');
                        maxPriceCheckboxes.forEach(cb => cb.checked = false);
                        // Update max price dropdown text
                        const maxPriceSelect = document.querySelector('.custom-select[data-filter="max-price"] .selected-text');
                        if (maxPriceSelect) {
                            maxPriceSelect.textContent = 'Choose price to';
                        }
                    }
                    
                    this.updateUrlWithFilters();
                });
            }
            if (maxPriceFilter) {
                maxPriceFilter.addEventListener('change', (e) => {
                    const value = e.target.value;
                    globalFilters.maxPrice = value === 'any' ? 0 : parseInt(value);
                    
                    // Clear min price when max price is selected
                    if (globalFilters.maxPrice > 0) {
                        globalFilters.minPrice = 0;
                        if (minPriceFilter) {
                            minPriceFilter.value = 'any';
                        }
                        // Clear min price checkboxes if they exist
                        const minPriceCheckboxes = document.querySelectorAll('input[name="min-price"]');
                        minPriceCheckboxes.forEach(cb => cb.checked = false);
                        // Update min price dropdown text
                        const minPriceSelect = document.querySelector('.custom-select[data-filter="min-price"] .selected-text');
                        if (minPriceSelect) {
                            minPriceSelect.textContent = 'Choose price from';
                        }
                    }
                    
                    this.updateUrlWithFilters();
                });
            }
            // Size range filter - min size
            const minSizeFilter = document.querySelector('.min-size-filter');
            if (minSizeFilter) {
                minSizeFilter.addEventListener('change', (e) => {
                    const value = e.target.value;
                    globalFilters.minSize = value === 'any' ? 0 : parseInt(value);
                    this.updateUrlWithFilters();
                    // Removed: this.loadProperties(1);
                });
            }
            // Size range filter - max size
            const maxSizeFilter = document.querySelector('.max-size-filter');
            if (maxSizeFilter) {
                maxSizeFilter.addEventListener('change', (e) => {
                    const value = e.target.value;
                    globalFilters.maxSize = value === 'any' ? 0 : parseInt(value);
                    this.updateUrlWithFilters();
                    // Removed: this.loadProperties(1);
                });
            }
            // Bedrooms filter
            const bedroomsFilter = document.querySelector('.bedrooms-filter');
            if (bedroomsFilter) {
                bedroomsFilter.addEventListener('change', (e) => {
                    const value = e.target.value;
                    globalFilters.bedrooms = value === 'any' ? 0 : parseInt(value);
                    this.updateUrlWithFilters();
                    // Removed: this.loadProperties(1);
                });
            }
            // Bathrooms filter
            const bathroomsFilter = document.querySelector('.bathrooms-filter');
            if (bathroomsFilter) {
                bathroomsFilter.addEventListener('change', (e) => {
                    const value = e.target.value;
                    globalFilters.bathrooms = value === 'any' ? 0 : parseInt(value);
                    this.updateUrlWithFilters();
                    // Removed: this.loadProperties(1);
                });
            }
            // Features filter - handle checkboxes
            const featuresCheckboxes = document.querySelectorAll('input[name="features"]');
            if (featuresCheckboxes.length > 0) {
                featuresCheckboxes.forEach(checkbox => {
                    checkbox.addEventListener('change', (e) => {
                        const selectedFeatures = Array.from(featuresCheckboxes)
                            .filter(cb => cb.checked)
                            .map(cb => cb.value); // Use the value directly as it should be the ParamName
                        globalFilters.features = selectedFeatures.join(',');
                        this.updateUrlWithFilters();
                        // Removed: this.loadProperties(1);
                    });
                });
            }
            // Min Built Size filter - handle checkboxes as single selection
            const minBuiltCheckboxes = document.querySelectorAll('input[name="min-built"]');
            if (minBuiltCheckboxes.length > 0) {
                minBuiltCheckboxes.forEach(checkbox => {
                    checkbox.addEventListener('change', (e) => {
                        // Uncheck all other min-built checkboxes
                        minBuiltCheckboxes.forEach(cb => {
                            if (cb !== checkbox) {
                                cb.checked = false;
                            }
                        });
                        const value = checkbox.value;
                        globalFilters.minBuilt = value === 'any' ? 0 : parseInt(value);
                        // Update the selected text in the dropdown
                        const selectHeader = checkbox.closest('.custom-select').querySelector('.selected-text');
                        if (selectHeader) {
                            const label = checkbox.nextElementSibling.querySelector('span');
                            selectHeader.textContent = label ? label.textContent : 'Choose size';
                        }
                        this.updateUrlWithFilters();
                        // Removed: this.loadProperties(1);
                    });
                });
            }
            // Price To filter - handle checkboxes (mutually exclusive with min price)
            const maxPriceCheckboxes = document.querySelectorAll('input[name="max-price"]');
            if (maxPriceCheckboxes.length > 0) {
                maxPriceCheckboxes.forEach(checkbox => {
                    checkbox.addEventListener('change', (e) => {
                        // Uncheck other price to checkboxes
                        maxPriceCheckboxes.forEach(cb => {
                            if (cb !== checkbox) {
                                cb.checked = false;
                            }
                        });
                        const value = checkbox.value;
                        globalFilters.maxPrice = value === 'any' ? 0 : parseInt(value);
                        
                        // Clear min price when max price is selected
                        if (globalFilters.maxPrice > 0) {
                            globalFilters.minPrice = 0;
                            const minPriceFilter = document.querySelector('.min-price-filter');
                            if (minPriceFilter) {
                                minPriceFilter.value = 'any';
                            }
                            // Clear min price checkboxes if they exist
                            const minPriceCheckboxes = document.querySelectorAll('input[name="min-price"]');
                            minPriceCheckboxes.forEach(cb => cb.checked = false);
                            // Update min price dropdown text
                            const minPriceSelect = document.querySelector('.custom-select[data-filter="min-price"] .selected-text');
                            if (minPriceSelect) {
                                minPriceSelect.textContent = 'Choose price from';
                            }
                        }
                        
                        // Update the selected text in the dropdown
                        const selectHeader = checkbox.closest('.custom-select')?.querySelector('.selected-text');
                        if (selectHeader) {
                            const label = checkbox.nextElementSibling?.querySelector('span');
                            selectHeader.textContent = label ? label.textContent : 'Choose price to';
                        }
                        this.updateUrlWithFilters();
                    });
                });
            } else {
                // Try to find checkboxes with alternative naming
                const altMaxPriceCheckboxes = document.querySelectorAll('.custom-select[data-filter="max-price"] input[type="checkbox"]');
                if (altMaxPriceCheckboxes.length > 0) {
                    altMaxPriceCheckboxes.forEach(checkbox => {
                        checkbox.addEventListener('change', (e) => {
                            // Uncheck other price to checkboxes
                            altMaxPriceCheckboxes.forEach(cb => {
                                if (cb !== checkbox) {
                                    cb.checked = false;
                                }
                            });
                            const value = checkbox.value;
                            globalFilters.maxPrice = value === 'any' ? 0 : parseInt(value);
                            
                            // Clear min price when max price is selected
                            if (globalFilters.maxPrice > 0) {
                                globalFilters.minPrice = 0;
                                const minPriceFilter = document.querySelector('.min-price-filter');
                                if (minPriceFilter) {
                                    minPriceFilter.value = 'any';
                                }
                                // Clear min price checkboxes if they exist
                                const minPriceCheckboxes = document.querySelectorAll('input[name="min-price"]');
                                minPriceCheckboxes.forEach(cb => cb.checked = false);
                                // Update min price dropdown text
                                const minPriceSelect = document.querySelector('.custom-select[data-filter="min-price"] .selected-text');
                                if (minPriceSelect) {
                                    minPriceSelect.textContent = 'Choose price from';
                                }
                            }
                            
                            // Update the selected text in the dropdown
                            const selectHeader = checkbox.closest('.custom-select')?.querySelector('.selected-text');
                            if (selectHeader) {
                                const label = checkbox.nextElementSibling?.querySelector('span');
                                selectHeader.textContent = label ? label.textContent : 'Choose price to';
                            }
                            this.updateUrlWithFilters();
                        });
                    });
                }
            }
            // Quick filters
            const quickFilterButtons = document.querySelectorAll('.quick-filter-button');
            quickFilterButtons.forEach(button => {
                button.addEventListener('click', () => {
                    const filterType = button.dataset.filter;
                    button.classList.toggle('active');
                    // Update global filters based on button state
                    switch (filterType) {
                        case 'new-development':
                            globalFilters.new = button.classList.contains('active');
                            break;
                        case 'frontline-beach':
                            globalFilters.beach = button.classList.contains('active');
                            break;
                        case 'frontline-golf':
                            globalFilters.golf = button.classList.contains('active');
                            break;
                        case 'modern':
                            globalFilters.modern = button.classList.contains('active');
                            break;
                        case 'frontline-beach':
                    button.classList.toggle('active', !!filters.beach);
                    break;
                case 'frontline-golf':
                    button.classList.toggle('active', !!filters.golf);
                    break;
                case 'modern':
                    button.classList.toggle('active', !!filters.modern);
                    break;
                case 'frontline-beach':
                    button.classList.toggle('active', !!filters.beach);
                    break;
                case 'frontline-golf':
                    button.classList.toggle('active', !!filters.golf);
                    break;
                case 'modern':
                    button.classList.toggle('active', !!filters.modern);
                    break;
                case 'beachfront':
                            globalFilters.beach = button.classList.contains('active');
                            break;
                        case 'golf':
                            globalFilters.golf = button.classList.contains('active');
                            break;
                        case 'sea-view':
                            globalFilters.seaview = button.classList.contains('active');
                            break;
                        case 'investment':
                            globalFilters.investment = button.classList.contains('active');
                            break;
                    }
                    // Update URL only, don't reload properties
                    this.updateUrlWithFilters();
                });
            });
            // Sort filter - handle checkboxes
            const sortCheckboxes = document.querySelectorAll('input[name="sort"]');
            if (sortCheckboxes.length > 0) {
                sortCheckboxes.forEach(checkbox => {
                    checkbox.addEventListener('change', (e) => {
                        // Uncheck other sort checkboxes
                        sortCheckboxes.forEach(cb => {
                            if (cb !== checkbox) {
                                cb.checked = false;
                            }
                        });
                        const value = checkbox.value;
                        // Update the selected text in the dropdown
                        const selectHeader = checkbox.closest('.custom-select')?.querySelector('.selected-text');
                        if (selectHeader) {
                            const label = checkbox.nextElementSibling?.querySelector('span');
                            selectHeader.textContent = label ? label.textContent : 'Choose sorting';
                        }
                        // Update global filter and resort
                        globalFilters.sortOrder = value;
                        // Sort properties and update display without fetching from API
                        this.sortProperties();
                        // Just redisplay the properties without making an API call
                        const container = document.querySelector('.property-list');
                        if (container) {
                            const propertiesGrid = container.querySelector('.properties-grid');
                            if (propertiesGrid) {
                                // Clear existing property cards
                                propertiesGrid.innerHTML = '';
                                // Create property cards with sorted properties
                                this.properties.forEach(property => {
                                    this.createPropertyCard(property, propertiesGrid);
                                });
                            }
                        }
                        // Update URL with new sort order
                        this.updateUrlWithFilters();
                    });
                });
            } else {
            }
            // Reset filters button
            const resetButton = document.querySelector('.clear-all-filters');
            if (resetButton) {
                resetButton.addEventListener('click', (e) => {
                    e.preventDefault();
                    // Show loader
                    if (window.showGlobalLoader) {
                        window.showGlobalLoader();
                    }
                    // Reset all checkboxes
                    document.querySelectorAll('input[type="checkbox"]').forEach(checkbox => {
                        checkbox.checked = false;
                    });
                    // Reset all select dropdowns text
                    document.querySelectorAll('.custom-select .selected-text').forEach(text => {
                        const defaultText = text.closest('.custom-select').dataset.filter;
                        text.textContent = defaultText ? `Choose ${defaultText}` : 'Choose option';
                    });
                    // Reset global filters to default values
                    Object.assign(globalFilters, {
                        location: 'Málaga',
                        propertyType: '',
                        minPrice: 0,
                        maxPrice: 0,
                        minSize: 0,
                        maxSize: 0,
                        bedrooms: 0,
                        bathrooms: 0,
                        beach: false,
                        golf: false,
                        modern: false,
                        new: false,
                        seaview: false,
                        investment: false,
                        minBuilt: 0,
                        features: '',
                        sortOrder: 'default',
                        advanced: {}
                    });
                    
                    // Reset price filter UI elements specifically
                    const minPriceFilter = document.querySelector('.min-price-filter');
                    const maxPriceFilter = document.querySelector('.max-price-filter');
                    if (minPriceFilter) minPriceFilter.value = 'any';
                    if (maxPriceFilter) maxPriceFilter.value = 'any';
                    
                    // Reset price dropdown texts specifically
                    const minPriceSelect = document.querySelector('.custom-select[data-filter="min-price"] .selected-text');
                    const maxPriceSelect = document.querySelector('.custom-select[data-filter="max-price"] .selected-text');
                    if (minPriceSelect) minPriceSelect.textContent = 'Choose price from';
                    if (maxPriceSelect) maxPriceSelect.textContent = 'Choose price to';
                    
                    // Reset quick filter buttons
                    document.querySelectorAll('.quick-filter-button').forEach(button => {
                        button.classList.remove('active');
                    });
                    // Reset location to Málaga
                    globalFilters.location = 'Málaga';
                    // Check the Málaga checkbox
                    const malagaCheckbox = document.querySelector('input[name="location"][value="Málaga"]');
                    if (malagaCheckbox) {
                        // Uncheck all location checkboxes first
                        document.querySelectorAll('input[name="location"]').forEach(cb => {
                            cb.checked = false;
                        });
                        // Then check only Málaga
                        malagaCheckbox.checked = true;
                    }
                    // Update URL only, don't trigger API call
                    this.updateUrlWithFilters();
                });
            }
        } catch (error) {
        }
    }
    initializeFiltersFromUrl() {
        const urlParams = new URLSearchParams(window.location.search);
        
        // Location - handle multiple locations
        if (urlParams.has('Location')) {
            // Set flag that location came from URL
            this.locationSetFromUrl = true;
            this.originalLocationParam = urlParams.get('Location');
            // Always process location from URL, even if UI element isn't found
            const locationValue = urlParams.get('Location');
            // Parse location parameter to handle comma-separated values
            const locations = locationValue.split(',').map(loc => decodeURIComponent(loc.trim()));
            const mainLocation = locations[0]; // Use first location for UI display
            this.mainLocationForUI = mainLocation;
            // Set global filter to full array for API calls
            globalFilters.location = locations;
            
            // Set previous location when loading from URL to avoid unnecessary centering
            this.previousLocation = mainLocation;
            console.log('Location loaded from URL:', mainLocation, '- will center when Search Properties clicked');
            // Check all corresponding checkboxes for all locations
            locations.forEach(loc => {
                const locationCheckbox = document.querySelector(`input[name="location"][value="${loc}"]`);
                if (locationCheckbox) {
                    locationCheckbox.checked = true;
                } else {
                }
            });
            // Uncheck the "All" checkbox if specific locations are selected
            const allLocationCheckbox = document.getElementById('location-all');
            if (allLocationCheckbox) {
                allLocationCheckbox.checked = false;
            }
            // Uncheck other location checkboxes
            document.querySelectorAll('input[name="location"]').forEach(cb => {
                if (!locations.includes(cb.value) && cb.id !== 'location-all') {
                    cb.checked = false;
                }
            });
        } else {
            // If no location in URL, set to Málaga
            globalFilters.location = 'Málaga';
            // Set previous location when defaulting to Málaga to avoid unnecessary centering
            this.previousLocation = 'Málaga';
            // Find and check the Málaga checkbox
            const malagaCheckbox = document.querySelector('input[name="location"][value="Málaga"]');
            if (malagaCheckbox) {
                malagaCheckbox.checked = true;
            }
            // Uncheck other location checkboxes
            document.querySelectorAll('input[name="location"]').forEach(cb => {
                if (cb.value !== 'Málaga' && cb.id !== 'location-all') {
                    cb.checked = false;
                }
            });
        }
        // Update the selected text in the location filter
        this.updateSelectedText('location');
        // Also update the custom select dropdown text
        const customSelect = document.querySelector('.custom-select[data-filter="location"]');
        if (customSelect) {
            const selectedText = customSelect.querySelector('.selected-text');
            if (selectedText) {
                const checkedLocation = document.querySelector('input[name="location"]:checked');
                if (checkedLocation && checkedLocation.value !== 'all') {
                    selectedText.textContent = checkedLocation.value;
                    selectedText.setAttribute('data-count', '1');
                } else {
                    selectedText.textContent = 'Choose location';
                    selectedText.setAttribute('data-count', '0');
                }
            }
        }
        // Property type
        if (urlParams.has('PropertyType')) {
            const propertyTypeFilter = document.querySelector('.property-type-filter');
            if (propertyTypeFilter) {
                const propertyTypes = urlParams.get('PropertyType').split(',');
                propertyTypeFilter.value = propertyTypes[0]; // Set first value as default
                globalFilters.propertyType = propertyTypes;
            }
        }
        // Price range
        if (urlParams.has('PMin')) {
            const minPriceFilter = document.querySelector('.min-price-filter');
            if (minPriceFilter) {
                minPriceFilter.value = urlParams.get('PMin');
                globalFilters.minPrice = parseInt(urlParams.get('PMin'));
            }
        }
        if (urlParams.has('PMax')) {
            const maxPriceFilter = document.querySelector('.max-price-filter');
            if (maxPriceFilter) {
                maxPriceFilter.value = urlParams.get('PMax');
                globalFilters.maxPrice = parseInt(urlParams.get('PMax'));
            }
        }
        // Size range
        if (urlParams.has('MinSize')) {
            const minSizeFilter = document.querySelector('.min-size-filter');
            if (minSizeFilter) {
                minSizeFilter.value = urlParams.get('MinSize');
                globalFilters.minSize = parseInt(urlParams.get('MinSize'));
            }
        }
        if (urlParams.has('MaxSize')) {
            const maxSizeFilter = document.querySelector('.max-size-filter');
            if (maxSizeFilter) {
                maxSizeFilter.value = urlParams.get('MaxSize');
                globalFilters.maxSize = parseInt(urlParams.get('MaxSize'));
            }
        }
        // Bedrooms
        if (urlParams.has('Beds')) {
            const bedroomsFilter = document.querySelector('.bedrooms-filter');
            if (bedroomsFilter) {
                const bedrooms = urlParams.get('Beds').split(',').map(Number);
                bedroomsFilter.value = bedrooms[0]; // Set first value as default
                globalFilters.bedrooms = bedrooms;
            }
        }
        // Bathrooms
        if (urlParams.has('Baths')) {
            const bathroomsFilter = document.querySelector('.bathrooms-filter');
            if (bathroomsFilter) {
                const bathrooms = urlParams.get('Baths').split(',').map(Number);
                bathroomsFilter.value = bathrooms[0]; // Set first value as default
                globalFilters.bathrooms = bathrooms;
                // Check all corresponding checkboxes
                bathrooms.forEach(bath => {
                    const checkbox = document.querySelector(`input[name="bathrooms"][value="${bath}"]`);
                    if (checkbox) {
                        checkbox.checked = true;
                    }
                });
            }
        }
        // Quick filters
        if (urlParams.has('beach')) globalFilters.beach = true;
        if (urlParams.has('golf')) globalFilters.golf = true;
        if (urlParams.has('modern')) globalFilters.modern = true;
        if (urlParams.has('new')) globalFilters.new = true;
        // Advanced filters
        for (const [key, value] of urlParams.entries()) {
            if (key.startsWith('filter_')) {
                const filterType = key.replace('filter_', '');
                globalFilters.advanced[filterType] = value.split(',');
            }
        }
        // Update UI based on filters
        this.updateCheckboxesFromFilters(globalFilters);
        // Load properties if there are active filters
        if (Object.keys(globalFilters).some(key => {
            if (key === 'advanced') {
                return globalFilters.advanced && Object.keys(globalFilters.advanced).length > 0;
            }
            return globalFilters[key] && globalFilters[key] !== 'null' && globalFilters[key] !== 0;
        })) {
            if (this.searchByMap) {
                // Don't load properties here - it will be loaded by the initialize method
                // this.searchByMap.loadProperties(1);
            }
        }
        // Sort order
        if (urlParams.has('sort')) {
            const sortValue = urlParams.get('sort');
            const sortCheckbox = document.querySelector(`input[name="sort"][value="${sortValue}"]`);
            if (sortCheckbox) {
                sortCheckbox.checked = true;
                globalFilters.sortOrder = sortValue;
                // Update the selected text in the dropdown
                const selectHeader = sortCheckbox.closest('.custom-select')?.querySelector('.selected-text');
                if (selectHeader) {
                    const label = sortCheckbox.nextElementSibling?.querySelector('span');
                    selectHeader.textContent = label ? label.textContent : 'Choose sorting';
                }
            }
        }
        // After setting location from URL, update overlays
        const locationsForOverlay = Array.isArray(globalFilters.location) ? globalFilters.location : [globalFilters.location];
        this.updateCityOverlays(locationsForOverlay);
        // Double-check that the location is properly selected in the UI
        setTimeout(() => {
            const checkedLocation = document.querySelector('input[name="location"]:checked');
            if (checkedLocation && checkedLocation.value !== 'all') {
            } else {
                // Try to fix it by checking the first location from globalFilters
                if (globalFilters.location && globalFilters.location !== 'Málaga') {
                    const locationToCheck = Array.isArray(globalFilters.location) ? globalFilters.location[0] : globalFilters.location;
                    const checkbox = document.querySelector(`input[name="location"][value="${locationToCheck}"]`);
                    if (checkbox) {
                        checkbox.checked = true;
                        this.updateSelectedText('location');
                    }
                }
            }
        }, 200);
        // Reference filter
        if (urlParams.has('rsoref') || urlParams.has('reference')) {
            const referenceValue = urlParams.get('rsoref') || urlParams.get('reference');
            const referenceInput = document.getElementById('reference-input');
            if (referenceInput && referenceValue) {
                referenceInput.value = referenceValue;
                globalFilters.reference = referenceValue;
            }
        }
    }
    showTooltip(content, latlng) {
        this.tooltipContainer.innerHTML = content;
        this.tooltipContainer.appendChild(this.closeButton);
        this.tooltipContainer.style.display = 'block';
        // Position the tooltip
        const mapContainer = document.getElementById('map');
        if (!mapContainer) return;
        // Get map dimensions
        const mapRect = mapContainer.getBoundingClientRect();
        // Get pixel coordinates relative to the map
        const point = this.map.latLngToContainerPoint(latlng);
        // Position tooltip below the marker with a small offset
        const tooltipTop = point.y + 10; // 10px below the marker
        const tooltipLeft = point.x + 10; // 10px to the right of the marker
        // Adjust if the tooltip would go outside the map
        this.tooltipContainer.style.top = `${tooltipTop}px`;
        this.tooltipContainer.style.left = `${tooltipLeft}px`;
    }
    updateAdvancedFilters() {
        const selectedFeatures = Array.from(document.querySelectorAll('.advanced-filters input[type="checkbox"]:checked'))
            .map(checkbox => checkbox.value);
        // Update global filters with selected advanced filters
        globalFilters.features = selectedFeatures.join(',');
        this.updateUrlWithFilters();
    }
    initializeQuickFilters() {
        try {
            const quickFilters = document.querySelector('.quick-filters-section');
            if (!quickFilters) {
                return;
            }
            const clearAllButton = quickFilters.querySelector('.clear-all-filters');
            if (clearAllButton) {
                clearAllButton.addEventListener('click', (e) => {
                    e.preventDefault();
                    // Reset quick filter buttons
                    document.querySelectorAll('.quick-filter-button').forEach(button => {
                        button.classList.remove('active');
                    });
                    // Reset quick filter values in global filters
                    globalFilters.beach = false;
                    globalFilters.golf = false;
                    globalFilters.modern = false;
                    globalFilters.new = false;
                    globalFilters.seaview = false;
                    globalFilters.investment = false;
                    // Update URL only, don't trigger API call
                    this.updateUrlWithFilters();
                });
            }
            // Set initial state of quick filter buttons from URL params
            const urlParams = new URLSearchParams(window.location.search);
            document.querySelectorAll('.quick-filter-button').forEach(button => {
                const filterType = button.dataset.filter;
                let isActive = false;
                switch (filterType) {
                    case 'new-development':
                        isActive = urlParams.has('new') || globalFilters.new;
                        globalFilters.new = isActive;
                        break;
                    case 'frontline-beach':
                        isActive = urlParams.has('beach') || globalFilters.beach;
                        globalFilters.beach = isActive;
                        break;
                    case 'frontline-golf':
                        isActive = urlParams.has('golf') || globalFilters.golf;
                        globalFilters.golf = isActive;
                        break;
                    case 'modern':
                        isActive = urlParams.has('modern') || globalFilters.modern;
                        globalFilters.modern = isActive;
                        break;
                    case 'frontline-beach':
                    button.classList.toggle('active', !!filters.beach);
                    break;
                case 'frontline-golf':
                    button.classList.toggle('active', !!filters.golf);
                    break;
                case 'modern':
                    button.classList.toggle('active', !!filters.modern);
                    break;
                case 'frontline-beach':
                    button.classList.toggle('active', !!filters.beach);
                    break;
                case 'frontline-golf':
                    button.classList.toggle('active', !!filters.golf);
                    break;
                case 'modern':
                    button.classList.toggle('active', !!filters.modern);
                    break;
                case 'beachfront':
                        isActive = urlParams.has('beach') || globalFilters.beach;
                        globalFilters.beach = isActive;
                        break;
                    case 'golf':
                        isActive = urlParams.has('golf') || globalFilters.golf;
                        globalFilters.golf = isActive;
                        break;
                    case 'sea-view':
                        isActive = urlParams.has('seaview') || globalFilters.seaview;
                        globalFilters.seaview = isActive;
                        break;
                    case 'investment':
                        isActive = urlParams.has('investment') || globalFilters.investment;
                        globalFilters.investment = isActive;
                        break;
                }
                if (isActive) {
                    button.classList.add('active');
                }
            });
        } catch (error) {
            // Graceful degradation - don't let this stop the whole map from working
        }
    }
    formatPrice(price) {
        if (!price) return 'Price on request';
        
        // Check if it's a price range (contains - or to)
        const priceStr = String(price);
        if (priceStr.includes('-') || priceStr.toLowerCase().includes(' to ')) {
            // Handle price range
            const parts = priceStr.split(/\s*[-–—]\s*|\s+to\s+/i);
            if (parts.length === 2) {
                const minPrice = parseInt(parts[0].replace(/[^\d]/g, ''));
                const maxPrice = parseInt(parts[1].replace(/[^\d]/g, ''));
                
                if (!isNaN(minPrice) && !isNaN(maxPrice)) {
                    const formattedMin = minPrice.toLocaleString('de-DE'); // German format for periods
                    const formattedMax = maxPrice.toLocaleString('de-DE');
                    return `${formattedMin} - ${formattedMax} €`;
                }
            }
        }
        
        // Single price
        const numPrice = typeof price === 'string' ? parseInt(price.replace(/[^\d]/g, '')) : price;
        if (isNaN(numPrice)) return 'Price on request';
        
        // Format with periods as thousand separators
        const formatted = numPrice.toLocaleString('de-DE');
        return `${formatted} €`;
    }

    // Helper method to check if a price is a range
    isPriceRange(price) {
        if (!price) return false;
        const priceStr = String(price);
        return priceStr.includes('-') || priceStr.toLowerCase().includes(' to ');
    }
    createPropertyPopup(property) {
        return `
            <div class="property-popup">
                <div class="property-popup-image">
                    <img src="${property.image || 'data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAJYAAABkCAYAAABkW8nwAAADT0lEQVR4Xu3YQU7CQBSG0XGp7H8DrpCNa5eq/02wsjQx4QpC9c17OQmJ0unfb+bo9PV6vV78IUAYFIG1YNWozHvDClrAClaFQGF02LAKWsAKVoVAYXTYsApawApWhUBhdNiwClrAClaFQGF02LAKWsAKVoVAYXTYsApawApWhUBhdNiwClrAClaFQGF02LAKWsAKVoVAYXTYsApawApWhUBhdNiwClrAClYFwePx+Lher7/fx+PxOJ/Ph+l0Os1F3O/3r7Omy+UyXK/X6/CZsra/XWvZeF6/rP94/qM1/e/7/Ot+wSrgTZhms9nw4+1q7bgnCxez2exrzcVi8XXdcv0E5AlitVp9rpv3W87Pt46X+zn2/MVehnVk0O/WPs5tdGtbXnc4HIbj8TgcDofher3efq3b+Xa7/XrNL2HL9e12O6xWq2GxWAy73W5YLpfDdrud9z3fb7fbzTDn80fn73a7+eVlYO33+3lfz3uez/lfr9f5pbfdbo9sfHjNYR1G9O0Fx+PxDGGCNCFYLpc3GOv1+lwul8NmsxlWq9Xw1xdYp9NpnguWPM+r2+12eP5Tul6v77jSrfn4sF68ElgvBjVfbkKRbnM8Hm8T0m1Sw1mv13fPV/bFVXq+cnVzeZ5X18O+5ytX+m5+7/zFtubLX3uB9SJiy7DNbdKJpvssp/V6vTxDmVCdz+fheUwp44Qzoys/oa7n13KiOU8jXZ2S5/yEK/ub+8n+Jp7Zmwxr7Xcez7vdb8B6AdCEJZPp9Xo9j++5+ix3mzRXnqTZZwYp3S3jl0FJjrtdLWOYIc1+Jqoz7HStPM+wbTabO9Tp9DLeSfdaXveEMVP6dNF0w+xnhnb+Z4vbvvK5+f/5y7hXwfqJVH6Xplvk9yn5QZlhffcFMzaV0clnc9c8Y5ZBzYhm/DK26ULpZrnOrGy9Xs/rmzV1a8v6dL90yQxtnmeks9cM6YxpdrfcXf6tOhPzHGn282x/P3HmtWsAlnEUKMACq0igMNqOBaygBaxgVQgURocNq6AFrGBVCBRGhw2roAWsYFUIFEaHDaugBaxgVQgURocNq6AFrGBVCBRGhw2roAWsYFUIFEaHDaugBaxgVQgURocNq6AFrGBVCBRGhw2roAWsYFUIFEaHDaugBaxgVQgURocNq6AFrGBVCBRGhw2roAWsYFUIFEaHDaugBaxgVQgURocNq6AFrGBVCBRGhw2roAWsYFUIFEaHDaugBaxgVQgURocNq6AFrGBVCBRGhw2roAWsYFUIFEaHDaugBaxgVQgURocNq6AFrGBVCBRGhw2roAWsYFUIFEaHDaugBaxgVQgURocNq6AFrGBVCBRGhw2roAWsYFUIFEaHDaugBaxgVQgURocNq6AFrGBVCBRGhw2roAWsYFUIFEaHDaugBaxgVQgURocNq6AFrGBVCBRGhw2roAWsYFUIFEaHDaugBaxgVQgURocNq6AFrGBVCBRGhw2roAWsYFUIFEaHDaugBaxgVQgURocNq6AFrGBVCBRGhw2roAWsYFUIFEaHDaugBaxgVQgURocNq6AFrGBVCBRGhw2roAWsYFUIFEaHDaugBaxgVQgURocNq6AFrGBVCBRGhw2roAWsYFUIFEaHDaugBaxgVQgURocNq6AFrGBVCBRGhw2roAWsYFUIFEaHDaugBaxgVQgURocNq6AFrGBVCBRGhw2roAWsYFUIFEaHDaugBaxgVQgURocNq6AFrGBVCBRGhw2roAWsYFUIFEaHDaugBaxgVQgURocNq6AFrGBVCBRGhw2roAWsYFUIFEaHDaugBaxgVQgURocNq6AFrGBVCBRGhw2roAWsYFUIFEaHDaugBaxgVQgURocNq6AFrGBVCBRGhw2roAWsYFUIFEaHDaugBaxgVQgURocNq6AFrGBVCBRGhw2roAWsYFUIFEaHDaugBaxgVQgURocNq6AFrGBVCBRGhw2roAWsYFUIFEaHDaugBaxgVQgURocNq6AFrGBVCBRGhw2roAWsYFUIFEaHDaugBaxgVQgURocNq6AFrGBVCBRGhw2roAWsYFUIFEaHDaugBaxgVQgURocNq6AFrGBVCBRGhw2roAWsYFUIFEaHDaugBaxgVQgURocNq6AFrGBVCBRGhw2roAWsYFUIFEaHDaugBaxgVQgURocNq6AFrGBVCBRGhw2roAWsYFUIFEaHDaugBaxgVQgURocNq6AFrGBVCBRGhw2roAWsYFUIFEaHDaugBaxgVQgURocNq6AFrGBVCBRGhw2roAWsYFUIFEaHDaugBaxgVQgURocNq6AFrGBVCBRGhw2roAWsYFUIFEaHDaugBaxgVQgURocNq6AFrGBVCBRGhw2roAWsYFUIFEaHDaugBaxgVQgURocNq6AFrGBVCBRGhw2roAWsYFUIFEaHDaugBaxgVQgURocNq6AFrGBVCBRGhw2roAWsYFUIFEaHDaugBaxgVQgURocNq6AFrGBVCBRGhw2roAWsYFUIFEaHDaugBaxgVQgURocNq6AFrGBVCBRGhw2roAWsYFUIFEaHDaugBaxgVQgURocNq6AFrGBVCBRGhw2roAWsYFUIFEaHDaugBaxgVQgURocNq6AFrGBVCBRGhw2roAWsYFUIFEaHDaugBaxgVQgURocNq6AFrGBVCBRGhw2roAWsYFUIFEaHDaugBaxgVQgURocNq6AFrGBVCBRGhw2roAWsYFUIFEaHDaugBaxgVQgURocNq6AFrGBVCBRGhw2roAWsYFUIFEaHDaugBaxgVQgURocNq6AFrGBVCBRGhw2roAWsYFUIFEaHDaugBaxgVQgURocNq6AFrGBVCBRGhw2roAWsYFUIFEaHDaugBaxgVQgURocNq6AFrGBVCBRGhw2roAWsYFUIFEaHDaugBaxgVQgURocNq6AFrGBVCBRGhw2roAWsYFUIFEaHDaugBaxgVQgURocNq6AFrGBVCBRGhw2roAWsYFUIFEaHDaugBaxgVQgURocNq6AFrGBVCBRGhw2roAWsYFUIFEaHDaugBaxgVQgURocNq6AFrGBVCBRGhw2roAWsYFUIFEaHDaugBaxgVQgURocNq6AFrGBVCBRGhw2roAWsYFUIFEaHDaugBaxgVQgURocNq6AFrGBVCBRGhw2roAWsYFUIFEaHDaugBaxgVQgURocNq6AFrGBVCBRGhw2roAWsYFUIFEaHDaugBaxgVQgURocNq6AFrGBVCBRGhw2roAWsYFUIFEaHDaugBaxgVQgURocNq6AFrGBVCBRGhw2roAWsYFUIFEaHDaugBaxgVQgURocNq6AFrGBVCBRGhw2roAWsYFUIFEaHDaugBaxgVQgURocNq6AFrGBVCBRGhw2roAWsYFUIFEaHDaugBaxgVQgURocNq6AFrGBVCBRGhw2roAWsYFUIFEaHDaugBaxgVQgURocNq6AFrGBVCBRGhw2roAWsYFUIFEaHDaugBaxgVQgURocNq6AFrGBVCBRGhw2roAWsYFUIFEaHDaugBaxgVQgURocNq6AFrGBVCBRGhw2roAWsYFUIFEaHDaugBaxgVQgURocNq6AFrGBVCBRGhw2roAWsYFUIFEaHDaugBaxgVQgURocNq6AFrGBVCBRGhw2roAWsYFUIFEaHDaugBaxgVQgURocNq6AFrGBVCBRGhw2roAWsYFUIFEaHDaugBaxgVQgURocNq6AFrGBVCBRGhw2roAWsYFUIFEaHDaugBaxgVQgURocNq6AFrGBVCBRGhw2roAWsYFUIFEaHDaugBaxgVQgURocNq6AFrGBVCBRGhw2roAWsYFUIFEaHDaugBaxgVQgURocNq6AFrGBVCBRGhw2roAWsYFUIFEaHDaugBaxgVQgURocNq6AFrGBVCBRGhw2roAWsYFUIFEaHDaugBaxgVQgURocNq6AFrGBVCBRGhw2roAWsYFUIFEaHDaugBaxgVQgURocNq6AFrGBVCBRGhw2roAWsYFUIFEaHDaugBaxgVQgURocNq6AFrGBVCBRGhw2roAWsYFUIFEaHDaugBaxgVQgURocNq6AFrGBVCBRGhw2roAWsYFUIFEaHDaugBaxgVQgURocNq6AFrGBVCBRGhw2roAWsYFUIFEaHDaugBaxgVQgURocNq6AFrGBVCBRGhw2roAWsYFUIFEaHDaugBaxgVQgURocNq6AFrGBVCBRGhw2roAWsYFUIFEaHDaugBaxgVQgURocNq6AFrGBVCBRGhw2roAWsYFUIFEaHDaugBaxgVQgURocNq6AFrGBVCBRGhw2roAWsYFUIFEaHDaugBaxgVQgURocNq6AFrGBVCBRGhw2roAWsYFUIFEaHDaugBaxgVQgURocNq6AFrGBVCBRGhw2roAWsYFUIFEaHDaugBaxgVQgURocNq6AFrGBVCBRGhw2roAWsYFUIFEaHDaugBaxgVQgURocNq6AFrGBVCBRGhw2roAWsYFUIFEaHDaugBaxgVQgURocNq6AFrGBVCBRGhw2roAWsYFUIFEaHDaugBaxgVQgURof9AXTSRXwu84FQAAAAAElFTkSuQmCC'}" alt="${property.title}">
                </div>
                <div class="property-popup-content">
                    <div class="price">${this.formatPrice(property.price)}</div>
                    <div class="location"><i class="fas fa-map-marker-alt"></i> ${property.location}</div>
                    <div class="features">
                        <span> ${property.beds === 1 ? 'Bedroom' : 'Bedrooms'}: ${property.beds || ''}</span>
                        <span> ${property.baths === 1 ? 'Bathroom' : 'Bathrooms'}: ${property.baths || ''}</span>
                        <span>sq ft: ${property.propertySize || ''}</span>
                        <span>ref. id: ${property.propertySize || ''}</span>
                    </div>
                    <div class="popup-actions">
                        <a href="${property.url}" class="view-details-btn" target="_blank">View Details</a>
                    </div>
                </div>
            </div>
        `;
    }
    createPropertyCard(property, container) {
        const card = document.createElement('div');
        card.className = 'property-card';
        card.dataset.propertyId = property.id;
        const imageUrl = property.image;
    // Ensure property URL is properly constructed
    const propertyUrl = property.url || `/property-details/${property.reference}`;
    card.innerHTML = `
        <div class="property-image">
            <img src="${imageUrl}" alt="${property.title}">
        </div>
        <div class="property-details">
        <div class="property-title-container"><div class="property-title">${property.location}</div> 
        </div>
        <div class="property-price">${this.formatPrice(property.price)}</div>
            <div class="property-description">${property.description.length > 80 ? property.description.substring(0, 80) + '...' : property.description}</div>
             <div class="property-features">
            <div class="property-feature"> 
               <span>${property.beds || ''} </span> <span>${property.beds === 1 ? 'Bedroom' : 'Bedrooms'}</span>
            </div>
            <div class="property-feature"> 
               <span> ${property.baths || ''} </span><span>${property.baths === 1 ? 'Bathroom' : 'Bathrooms'}</span>
            </div>
            <div class="property-feature"> 
                        <span> ${property.propertySize || ''} </span><span>sq ft</span>
            </div>
            <div class="property-feature"> 
                        <span> ${property.propertySize || ''} </span><span>refid</span>
            </div>
            </div>
            <a href="${propertyUrl}" class="property-link" target="_blank">View Details</a>
        </div>
    `;
        // Add click handler to highlight on map (but not open popup)
        card.addEventListener('click', (e) => {
            // Don't trigger if clicking on the "View Details" link
            if (e.target.classList.contains('property-link') || 
                e.target.parentElement.classList.contains('property-link')) {
                return;
            }
            e.preventDefault();
            e.stopPropagation();
            // Highlight this property card
            this.highlightPropertyCard(property.id);
            // Only highlight the pin on map, don't open popup
            this.highlightPropertyOnMap(property);
        });
        container.appendChild(card);
        return card;
    }
    showPropertyOnMap(property) {
        try {
            // Check if map is available
            if (!this.map) {
                if (!window.pendingPropertyShows) {
                    window.pendingPropertyShows = [];
                }
                window.pendingPropertyShows.push(property);
                return;
            }
            if (!this.markers || this.markers.length === 0) {
                if (!window.pendingPropertyShows) {
                    window.pendingPropertyShows = [];
                }
                window.pendingPropertyShows.push(property);
                return;
            }
            // Validate coordinates
            const lat = parseFloat(property.latitude);
            const lng = parseFloat(property.longitude);
            if (isNaN(lat) || isNaN(lng)) {
                return;
            }
            // Find marker for this property
            let targetMarker = null;
            for (const marker of this.markers) {
                if (marker.propertyId === property.id) {
                    targetMarker = marker;
                    break;
                }
            }
            if (targetMarker) {
                // Set flag to prevent backend calls during property focus
                this.isPropertyFocused = true;
                // Clear any existing focus timeout
                if (this.propertyFocusTimeout) {
                    clearTimeout(this.propertyFocusTimeout);
                }
                // Reset focus flag after property focus duration
                this.propertyFocusTimeout = setTimeout(() => {
                    this.isPropertyFocused = false;
                }, this.propertyFocusDuration);
                // Simple marker highlighting
                try {
                    const markerElement = targetMarker.getElement();
                    if (markerElement) {
                        markerElement.style.zIndex = '1001';
                    }
                } catch (error) {
                    // Marker element not ready yet, skip
                }
                // Close any existing popups
                this.map.closePopup();
                // Get current zoom level
                const currentZoom = this.map.getZoom();
                const targetZoom = 17;
                // Create LatLng object
                const propertyLatLng = L.latLng(lat, lng);
                // Step 1: Go to marker location (don't touch the marker itself)
                // Step 2: Zoom to 17 if not already zoomed in
                // Step 3: Open popup
                if (currentZoom < targetZoom) {
                    // Need to zoom in - just center the map, don't touch the marker
                    // Just center the map on the marker's location - don't use zoomToShowLayer
                    this.map.setView(propertyLatLng, targetZoom, {
                        animate: true,
                        duration: 1.0
                    });
                    // Wait for zoom animation to complete, then open popup
                    this.map.once('zoomend', () => {
                        targetMarker.openPopup();
                    });
                } else {
                    // Already at zoom 17 or higher, just center and open popup
                    this.map.setView(propertyLatLng, currentZoom, {
                        animate: true,
                        duration: 0.5
                    });
                    // Wait for centering animation to complete, then open popup
                    this.map.once('moveend', () => {
                        targetMarker.openPopup();
                    });
                }
            } else {
                // Fallback: just pan to location and show fallback popup
                const propertyLatLng = L.latLng(lat, lng);
                this.map.setView(propertyLatLng, 17, {
                    animate: true,
                    duration: 1.0
                });
                this.map.once('zoomend', () => {
                    this.openFallbackPopup(property, propertyLatLng);
                });
            }
        } catch (error) {
        }
    }

    // New function to just highlight the pin without opening popup
    highlightPropertyOnMap(property) {
        try {
            // Check if map is available
            if (!this.map) {
                return;
            }
            if (!this.markers || this.markers.length === 0) {
                return;
            }
            
            // Validate coordinates
            const lat = parseFloat(property.latitude);
            const lng = parseFloat(property.longitude);
            if (isNaN(lat) || isNaN(lng)) {
                return;
            }
            
            // Clear all existing highlights first
            this.clearAllMarkerHighlights();
            
            // Find marker for this property
            let targetMarker = null;
            for (const marker of this.markers) {
                if (marker.propertyId === property.id) {
                    targetMarker = marker;
                    break;
                }
            }
            
            if (targetMarker) {
                // Set flag to prevent backend calls during property focus
                this.isPropertyFocused = true;
                
                // Clear any existing focus timeout
                if (this.propertyFocusTimeout) {
                    clearTimeout(this.propertyFocusTimeout);
                }
                
                // Reset focus flag after property focus duration
                this.propertyFocusTimeout = setTimeout(() => {
                    this.isPropertyFocused = false;
                }, this.propertyFocusDuration);
                
                // Highlight the marker
                this.highlightMarker(targetMarker);
                
                // Get current zoom level
                const currentZoom = this.map.getZoom();
                const targetZoom = 17;
                
                // Create LatLng object
                const propertyLatLng = L.latLng(lat, lng);
                
                // Only center the map, don't open popup
                if (currentZoom < targetZoom) {
                    this.map.setView(propertyLatLng, targetZoom, {
                        animate: true,
                        duration: 1.0
                    });
                } else {
                    this.map.setView(propertyLatLng, currentZoom, {
                        animate: true,
                        duration: 0.5
                    });
                }
            }
        } catch (error) {
        }
    }

    // Helper function to highlight a marker
    highlightMarker(marker) {
        try {
            const markerElement = marker.getElement();
            if (markerElement) {
                markerElement.style.zIndex = '1001';
                markerElement.classList.add('marker-highlighted');
            }
        } catch (error) {
            // Marker element not ready yet, skip
        }
    }

    // Helper function to clear all marker highlights
    clearAllMarkerHighlights() {
        this.markers.forEach(marker => {
            try {
                const markerElement = marker.getElement();
                if (markerElement) {
                    markerElement.style.zIndex = '';
                    markerElement.classList.remove('marker-highlighted');
                }
            } catch (error) {
                // Marker element not ready yet, skip
            }
        });
    }

    // Removed complex popup opening methods - using simple targetMarker.openPopup() instead
    isMarkerReady(marker) {
        if (!marker) return false;
        try {
            // Check if marker has an element
            const markerElement = marker.getElement();
            if (!markerElement) return false;
            // Check if marker is visible
            const rect = markerElement.getBoundingClientRect();
            if (rect.width === 0 || rect.height === 0) return false;
            // Check if marker is within viewport
            const mapContainer = this.map.getContainer();
            const mapRect = mapContainer.getBoundingClientRect();
            return (
                rect.left >= mapRect.left &&
                rect.right <= mapRect.right &&
                rect.top >= mapRect.top &&
                rect.bottom <= mapRect.bottom
            );
        } catch (error) {
            // Marker element not ready yet
            return false;
        }
    }
    // Removed complex popup opening methods - using simple targetMarker.openPopup() instead
    openFallbackPopup(property, latlng) {
        try {
            const popupContent = this.createPropertyPopup(property);
            const popup = L.popup({
                offset: L.point(0, 20), // Small offset to ensure popup is visible above marker
                className: 'property-popup',
                maxWidth: 300,
                minWidth: 200,
                closeButton: true,
                autoClose: false
            })
            .setLatLng(latlng)
            .setContent(popupContent)
            .openOn(this.map);
            // Add event listener to prevent popup from closing during property focus
            setTimeout(() => {
                const popupElement = document.querySelector('.leaflet-popup');
                if (popupElement) {
                    this.ensurePopupVisibility(popupElement);
                    // Add event listener to prevent popup from closing during property focus
                    const closeButton = popupElement.querySelector('.leaflet-popup-close-button');
                    if (closeButton) {
                        closeButton.addEventListener('click', (e) => {
                            if (this.preventPopupClose) {
                                e.preventDefault();
                                e.stopPropagation();
                                return false;
                            }
                        });
                    }
                }
            }, 100); // Increased delay for better reliability
        } catch (error) {
        }
    }
    ensurePopupVisibility(popupElement) {
        // Force popup to be visible with proper z-index
        popupElement.style.zIndex = '9999';
        popupElement.style.display = 'block';
        popupElement.style.visibility = 'visible';
        popupElement.style.opacity = '1';
        popupElement.style.pointerEvents = 'auto';
        // Simple positioning - just ensure it's visible
        const popupRect = popupElement.getBoundingClientRect();
        const mapContainer = this.map.getContainer();
        const mapRect = mapContainer.getBoundingClientRect();
        // If popup is completely outside map bounds, reposition it
        if (popupRect.right < mapRect.left || popupRect.left > mapRect.right || 
            popupRect.bottom < mapRect.top || popupRect.top > mapRect.bottom) {
            // Position popup in center of map
            const centerX = mapRect.left + (mapRect.width / 2) - (popupRect.width / 2);
            const centerY = mapRect.top + (mapRect.height / 2) - (popupRect.height / 2);
            popupElement.style.position = 'fixed';
            popupElement.style.left = Math.max(mapRect.left + 10, centerX) + 'px';
            popupElement.style.top = Math.max(mapRect.top + 10, centerY) + 'px';
            popupElement.style.transform = 'none';
        }
    }
    processPendingPropertyShows() {
        // Check window storage first
        if (window.pendingPropertyShows && window.pendingPropertyShows.length > 0) {
            // Check if map is ready
            if (!this.map) {
                return false;
            }
            if (!this.markers || this.markers.length === 0) {
                return false;
            }
            // Process the most recent one
            const latestProperty = window.pendingPropertyShows[window.pendingPropertyShows.length - 1];
            // Clear window storage
            window.pendingPropertyShows = [];
            // Show the property
            setTimeout(() => {
                this.showPropertyOnMap(latestProperty);
            }, 100);
            return true;
        } else {
            return true;
        }
    }
    highlightPropertyCard(propertyId) {
        // Remove active class from all property cards
        const allCards = document.querySelectorAll('.property-card');
        allCards.forEach(card => {
            card.classList.remove('active');
        });
        // Add active class to the corresponding property card
        const targetCard = document.querySelector(`.property-card[data-property-id="${propertyId}"]`);
        if (targetCard) {
            targetCard.classList.add('active');
            
            // Only scroll to property card on desktop (not mobile)
            const isMobile = window.innerWidth <= 768;
            if (!isMobile) {
                // Find the property-list container (the scrollable container)
                const propertyList = document.querySelector('.property-list');
                if (propertyList) {
                    // Calculate the card's position relative to the property-list container
                    const containerRect = propertyList.getBoundingClientRect();
                    const cardRect = targetCard.getBoundingClientRect();
                    const additionalOffset = 20; // 20px additional space above
                    
                    // Calculate the scroll position to center the card in the container
                    const cardTop = targetCard.offsetTop;
                    const containerHeight = propertyList.clientHeight;
                    const cardHeight = targetCard.offsetHeight;
                    
                    // Calculate the target scroll position to show the card with some space above
                    const targetScrollTop = cardTop - additionalOffset;
                    
                    // Smooth scroll to the target position
                    propertyList.scrollTo({
                        top: targetScrollTop,
                        behavior: 'smooth'
                    });
                }
            }
        } else {
        }
    }
    clearAllHighlights() {
        // Remove active class from all property cards
        document.querySelectorAll('.property-card').forEach(card => {
            card.classList.remove('active');
        });
        // Remove active class from all markers - safely check if marker is ready
        this.markers.forEach(marker => {
            try {
                const markerElement = marker.getElement();
                if (markerElement) {
                    markerElement.classList.remove('marker-active');
                }
            } catch (error) {
                // Marker element not ready yet, skip
            }
        });
        // Close all popups if map is available
        if (this.map) {
            this.map.closePopup();
        }
    }
    updateSelectedText(filterType) {
        const select = document.querySelector(`.custom-select[data-filter="${filterType}"]`);
        if (!select) {
            return;
        }
        const selectedTextElement = select.querySelector('.selected-text');
        if (!selectedTextElement) {
            return;
        }
        // Get all checked checkboxes for this filter
        const checkedCheckboxes = Array.from(select.querySelectorAll(`input[name="${filterType}"]:checked`));
        if (checkedCheckboxes.length === 0) {
            // No checkboxes checked, show default text
            selectedTextElement.textContent = `Choose ${filterType}`;
            return;
        }
        if (checkedCheckboxes.length === 1 && checkedCheckboxes[0].id === `${filterType}-all`) {
            // "All" option is checked
            selectedTextElement.textContent = `All ${filterType.charAt(0).toUpperCase() + filterType.slice(1)}`;
            return;
        }
        // Multiple options selected or specific option(s)
        if (checkedCheckboxes.length === 1) {
            // Single option
            selectedTextElement.textContent = checkedCheckboxes[0].nextElementSibling.textContent.trim();
        } else {
            // Multiple options
            selectedTextElement.textContent = `${checkedCheckboxes.length} ${filterType} selected`;
        }
    }
    updateCheckboxesFromFilters(filters) {
        // Update location checkboxes
        if (filters.location) {
            const locationCheckbox = document.querySelector(`input[name="location"][value="${filters.location}"]`);
            if (locationCheckbox) {
                locationCheckbox.checked = true;
                // Uncheck the "All" checkbox and other location checkboxes
                const allLocationCheckbox = document.getElementById('location-all');
                if (allLocationCheckbox) {
                    allLocationCheckbox.checked = false;
                }
                document.querySelectorAll('input[name="location"]').forEach(cb => {
                    if (cb !== locationCheckbox && cb.id !== 'location-all') {
                        cb.checked = false;
                    }
                });
                this.updateSelectedText('location');
            }
        }
        // Update property type checkboxes
        if (filters.propertyType) {
            // Clear existing property type selections
            document.querySelectorAll('input[name="property_type"]').forEach(cb => {
                cb.checked = false;
            });
            // Handle array or string
            const propertyTypes = Array.isArray(filters.propertyType) ? 
                filters.propertyType : [filters.propertyType];
            // Check corresponding checkboxes
            propertyTypes.forEach(type => {
                const checkbox = document.querySelector(`input[name="property_type"][value="${type}"]`);
                if (checkbox) {
                    checkbox.checked = true;
                }
            });
            this.updateSelectedText('property_type');
        }
        // Update quick filter buttons
        document.querySelectorAll('.quick-filter-button').forEach(button => {
            const filterType = button.dataset.filter;
            switch (filterType) {
                case 'frontline-beach':
                    button.classList.toggle('active', !!filters.beach);
                    break;
                case 'frontline-golf':
                    button.classList.toggle('active', !!filters.golf);
                    break;
                case 'modern':
                    button.classList.toggle('active', !!filters.modern);
                    break;
                case 'beachfront':
                    button.classList.toggle('active', !!filters.beach);
                    break;
                case 'golf':
                    button.classList.toggle('active', !!filters.golf);
                    break;
                case 'new-development':
                    button.classList.toggle('active', !!filters.new);
                    break;
                case 'sea-view':
                    button.classList.toggle('active', !!filters.seaview);
                    break;
                case 'investment':
                    button.classList.toggle('active', !!filters.investment);
                    break;
            }
        });
    }
    resetAllFilters() {
        // Reset global filters
        globalFilters.location = 'Málaga';
        globalFilters.propertyType = '';
        globalFilters.minPrice = 0;
        globalFilters.maxPrice = 0;
        globalFilters.minSize = 0;
        globalFilters.maxSize = 0;
        globalFilters.bedrooms = 0;
        globalFilters.bathrooms = 0;
        globalFilters.beach = false;
        globalFilters.golf = false;
        globalFilters.modern = false;
        globalFilters.new = false;
        globalFilters.seaview = false;
        globalFilters.investment = false;
        globalFilters.minBuilt = 0;
        globalFilters.features = '';
        globalFilters.sortOrder = 'default';
        globalFilters.advanced = {};
        
        // Reset price filter UI elements
        const minPriceFilter = document.querySelector('.min-price-filter');
        const maxPriceFilter = document.querySelector('.max-price-filter');
        if (minPriceFilter) minPriceFilter.value = 'any';
        if (maxPriceFilter) maxPriceFilter.value = 'any';
        
        // Reset all price checkboxes
        const allPriceCheckboxes = document.querySelectorAll('input[name="price"], input[name="min-price"], input[name="max-price"]');
        allPriceCheckboxes.forEach(cb => cb.checked = false);
        
        // Reset price dropdown texts
        const minPriceSelect = document.querySelector('.custom-select[data-filter="min-price"] .selected-text');
        const maxPriceSelect = document.querySelector('.custom-select[data-filter="max-price"] .selected-text');
        if (minPriceSelect) minPriceSelect.textContent = 'Choose price from';
        if (maxPriceSelect) maxPriceSelect.textContent = 'Choose price to';
        
        // Reset UI
        this.updateCheckboxesFromFilters(globalFilters);
        // Reset location to Málaga
        const locationFilter = document.querySelector('.location-filter');
        if (locationFilter) {
            locationFilter.value = 'Málaga';
        }
        // Check the Málaga checkbox
        const malagaCheckbox = document.querySelector('input[name="location"][value="Málaga"]');
        if (malagaCheckbox) {
            malagaCheckbox.checked = true;
        }
        // Update URL and reload properties
        this.updateUrlWithFilters();
        // Use debounced version to prevent double loading
        this.debouncedLoadProperties(1, 'updateFiltersFromVisibleCities');
        // Remove city overlay
        this.removeCityOverlay();
    }
    debouncedCheckVisibleCities() {
        if (this.isMapUpdating) return;
        // Clear any existing timer
        clearTimeout(this.debounceTimer);
        // Set a new timer
        this.debounceTimer = setTimeout(() => {
            this.checkVisibleCities();
        }, this.debounceDelay);
    }
    // Handle zoom changes and reload properties if necessary
    handleZoomChange() {
        // Don't reload properties if a property is currently focused
        if (this.isPropertyFocused) {
            return;
        }
        const currentZoom = this.map.getZoom();
        
        // Zoom-based property limiting removed - using client-side filtering instead
        // If we have cached data, use it instantly
        if (this.backgroundLoaded && this.allProperties.size > 0) {
            console.log('⚡ Instant zoom change with cached data');
            this.filterPropertiesClientSide(globalFilters);
        } else {
            // Fallback to API call only if cache is not ready
            console.log('🔄 Zoom change - using API fallback');
            this.debouncedLoadPropertiesForZoom();
        }
        
        this.lastZoom = currentZoom;
    }
    // Update zoom level indicator
    // Zoom indicator removed - using client-side filtering instead
    // Zoom indicator creation removed - using client-side filtering instead
    // Zoom indicator styles removed - using client-side filtering instead
    // Zoom onboarding tooltip removed - using client-side filtering instead
    // Zoom onboarding styles removed - using client-side filtering instead
    // Debounced property loading for zoom changes
    debouncedLoadPropertiesForZoom() {
        // Don't load properties for zoom if a property is currently focused
        if (this.isPropertyFocused) {
            return;
        }
        clearTimeout(this.zoomDebounceTimer);
        this.zoomDebounceTimer = setTimeout(() => {
            // Use cached data if available, otherwise fall back to API
            if (this.backgroundLoaded && this.allProperties.size > 0) {
                console.log('⚡ Using cached data for zoom change (no API call)');
                this.filterPropertiesClientSide(globalFilters);
            } else {
                // Only make API call if cache is not ready
                console.log('🔄 Zoom change - API fallback');
                this.loadProperties(1);
            }
        }, 500); // 500ms debounce for zoom-based reloading
    }
    checkVisibleCities() {
        if (!this.map || this.isMapUpdating) return;
        const bounds = this.map.getBounds();
        this.visibleCities.clear();
        // Check which cities are visible in the current map bounds
        for (const [cityName, coords] of Object.entries(cityCoordinates)) {
            const cityLatLng = L.latLng(coords.lat, coords.lng);
            if (bounds.contains(cityLatLng)) {
                this.visibleCities.add(cityName);
            }
        }
        // Update current bounds
        this.currentBounds = bounds;
        // Update filters based on visible cities
        this.updateFiltersFromVisibleCities();
    }
    updateFiltersFromVisibleCities() {
        if (this.visibleCities.size === 0 || this.isMapUpdating) return;
        // Don't auto-update location if it was set from URL (but allow after timeout or user interaction)
        if (this.locationSetFromUrl) {
            // Still update overlays but use main location for UI display
            const displayLocation = this.mainLocationForUI || (Array.isArray(globalFilters.location) ? globalFilters.location[0] : globalFilters.location);
            this.updateCityOverlays([displayLocation]);
            // Auto-reset the flag after 15 seconds to re-enable map movement functionality
            if (!this.urlResetTimer) {
                this.urlResetTimer = setTimeout(() => {
                    this.locationSetFromUrl = false;
                    this.urlResetTimer = null;
                }, 15000); // 15 seconds
            }
            // Don't call updateUrlWithFilters or change globalFilters.location
            return;
        }
        // Set updating state
        this.isMapUpdating = true;
        // If only one city is visible, update the location filter
        if (this.visibleCities.size === 1) {
            const visibleCity = Array.from(this.visibleCities)[0];
            if (globalFilters.location !== visibleCity) {
                globalFilters.location = visibleCity;
                const locationFilter = document.querySelector('.location-filter');
                if (locationFilter) {
                    locationFilter.value = visibleCity;
                }
                document.querySelectorAll('input[name="location"]').forEach(cb => {
                    cb.checked = cb.value === visibleCity;
                });
                this.updateUrlWithFilters();
            }
        } else if (this.visibleCities.size > 1) {
            // If multiple cities are visible, set location to array
            globalFilters.location = Array.from(this.visibleCities);
            this.updateUrlWithFilters();
        }
        // Always update overlays to match current location filter
        this.updateCityOverlays(Array.isArray(globalFilters.location) ? globalFilters.location : [globalFilters.location]);
        setTimeout(() => {
            this.isMapUpdating = false;
        }, 200);
        this.updateSelectedText('location');
    }
    // Helper function to calculate distance between two points in km
    calculateDistance(lat1, lon1, lat2, lon2) {
        const R = 6371; // Radius of the earth in km
        const dLat = this.deg2rad(lat2 - lat1);
        const dLon = this.deg2rad(lon2 - lon1);
        const a = 
            Math.sin(dLat/2) * Math.sin(dLat/2) +
            Math.cos(this.deg2rad(lat1)) * Math.cos(this.deg2rad(lat2)) * 
            Math.sin(dLon/2) * Math.sin(dLon/2); 
        const c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1-a)); 
        const distance = R * c; // Distance in km
        return distance;
    }
    deg2rad(deg) {
        return deg * (Math.PI/180);
    }
    // Initialize max price filter
    initializeMaxPriceFilter() {
        try {
            const maxPriceCheckboxes = document.querySelectorAll('input[name="max-price"]');
            // Set up event handlers
            maxPriceCheckboxes.forEach(checkbox => {
                checkbox.addEventListener('change', (e) => {
                    const value = checkbox.value;
                    // Uncheck other checkboxes
                    maxPriceCheckboxes.forEach(cb => {
                        if (cb !== checkbox) {
                            cb.checked = false;
                        }
                    });
                    // Update the filter
                    globalFilters.maxPrice = value === 'any' ? 0 : parseInt(value);
                    
                    // Clear min price when max price is selected
                    if (globalFilters.maxPrice > 0) {
                        globalFilters.minPrice = 0;
                        const minPriceFilter = document.querySelector('.min-price-filter');
                        if (minPriceFilter) {
                            minPriceFilter.value = 'any';
                        }
                        // Clear min price checkboxes if they exist
                        const minPriceCheckboxes = document.querySelectorAll('input[name="min-price"]');
                        minPriceCheckboxes.forEach(cb => cb.checked = false);
                        // Update min price dropdown text
                        const minPriceSelect = document.querySelector('.custom-select[data-filter="min-price"] .selected-text');
                        if (minPriceSelect) {
                            minPriceSelect.textContent = 'Choose price from';
                        }
                    }
                    
                    // Update the selected text in the dropdown
                    const selectHeader = checkbox.closest('.custom-select')?.querySelector('.selected-text');
                    if (selectHeader) {
                        const label = checkbox.nextElementSibling?.querySelector('span');
                        selectHeader.textContent = label ? label.textContent : 'Choose price to';
                    }
                    // Update URL only, don't trigger API call
                    this.updateUrlWithFilters();
                });
            });
            // Load initial value from URL
            const urlParams = new URLSearchParams(window.location.search);
            if (urlParams.has('PMax')) {
                const maxPrice = urlParams.get('PMax');
                // Find and check the matching checkbox
                const matchingCheckbox = Array.from(maxPriceCheckboxes).find(cb => 
                    cb.value === maxPrice || (cb.value === 'any' && maxPrice === '0')
                );
                if (matchingCheckbox) {
                    matchingCheckbox.checked = true;
                    // Update the dropdown text
                    const selectHeader = matchingCheckbox.closest('.custom-select')?.querySelector('.selected-text');
                    if (selectHeader) {
                        const label = matchingCheckbox.nextElementSibling?.querySelector('span');
                        selectHeader.textContent = label ? label.textContent : 'Choose price to';
                    }
                    // Update the filter without triggering a load (will be done after initialization)
                    globalFilters.maxPrice = maxPrice === '0' ? 0 : parseInt(maxPrice);
                }
            }
        } catch (error) {
        }
    }
}
// PropertyFilters Class
class PropertyFilters {
    constructor() {
        this.apiUrl = 'https://solvistaproperty.com/wp-json/resales/v1/map-properties';
        this.searchByMap = null;
    }
    init() {
        this.setupEventListeners();
        // Get reference to SearchByMap instance
        this.searchByMap = window.searchByMap;
        // Don't load filters from URL here - SearchByMap handles it
        // this.loadFiltersFromUrl();
    }
    showLoadingIndicator() {
        if (this.searchByMap) {
            this.searchByMap.showLoadingIndicator();
        }
    }
    hideLoadingIndicator() {
        if (this.searchByMap) {
            this.searchByMap.hideLoadingIndicator();
        }
    }
    updateCheckboxesFromFilters(filters) {
        if (this.searchByMap) {
            this.searchByMap.updateCheckboxesFromFilters(filters);
        }
    }
    updateSelectedText(filterType) {
        if (this.searchByMap) {
            this.searchByMap.updateSelectedText(filterType);
        }
    }
    updateFilters(newFilters) {
        // Only update filters that are provided in newFilters
        Object.keys(newFilters).forEach(key => {
            if (newFilters[key] === undefined || newFilters[key] === null) {
                delete globalFilters[key];
            } else {
                globalFilters[key] = newFilters[key];
            }
        });
        // Update URL parameters only, don't trigger API call
        this.updateUrlWithFilters();
    }
    loadFiltersFromUrl() {
        const urlParams = new URLSearchParams(window.location.search);
        // Location - ensure single selection
        if (urlParams.has('Location')) {
            const locationFilter = document.querySelector('.location-filter');
            if (locationFilter) {
                const locationValue = urlParams.get('Location');
                locationFilter.value = locationValue;
                globalFilters.location = locationValue;
                // Find and check the corresponding checkbox
                const locationCheckbox = document.querySelector(`input[name="location"][value="${locationValue}"]`);
                if (locationCheckbox) {
                    locationCheckbox.checked = true;
                }
            }
        } else {
            // If no location in URL, set to Málaga
            const locationFilter = document.querySelector('.location-filter');
            if (locationFilter) {
                locationFilter.value = 'Málaga';
                globalFilters.location = 'Málaga';
                // Find and check the Málaga checkbox
                const malagaCheckbox = document.querySelector('input[name="location"][value="Málaga"]');
                if (malagaCheckbox) {
                    malagaCheckbox.checked = true;
                }
            }
        }
        // Update the selected text in the location filter
        this.updateSelectedText('location');
        // Property type
        if (urlParams.has('PropertyType')) {
            const propertyTypeFilter = document.querySelector('.property-type-filter');
            if (propertyTypeFilter) {
                const propertyTypes = urlParams.get('PropertyType').split(',');
                propertyTypeFilter.value = propertyTypes[0]; // Set first value as default
                globalFilters.propertyType = propertyTypes;
            }
        }
        // Price range
        if (urlParams.has('PMin')) {
            const minPriceFilter = document.querySelector('.min-price-filter');
            if (minPriceFilter) {
                minPriceFilter.value = urlParams.get('PMin');
                globalFilters.minPrice = parseInt(urlParams.get('PMin'));
            }
        }
        if (urlParams.has('PMax')) {
            const maxPriceFilter = document.querySelector('.max-price-filter');
            if (maxPriceFilter) {
                maxPriceFilter.value = urlParams.get('PMax');
                globalFilters.maxPrice = parseInt(urlParams.get('PMax'));
            }
        }
        // Size range
        const minSizeFilter = document.querySelector('.min-size-filter');
        const maxSizeFilter = document.querySelector('.max-size-filter');
        if (minSizeFilter) {
            minSizeFilter.value = urlParams.get('MinSize');
            globalFilters.minSize = parseInt(urlParams.get('MinSize'));
        }
        if (maxSizeFilter) {
            maxSizeFilter.value = urlParams.get('MaxSize');
            globalFilters.maxSize = parseInt(urlParams.get('MaxSize'));
        }
        // Bedrooms
        if (urlParams.has('Beds')) {
            const bedroomsFilter = document.querySelector('.bedrooms-filter');
            if (bedroomsFilter) {
                const bedrooms = urlParams.get('Beds').split(',').map(Number);
                bedroomsFilter.value = bedrooms[0]; // Set first value as default
                globalFilters.bedrooms = bedrooms;
            }
        }
        // Bathrooms
        if (urlParams.has('Baths')) {
            const bathroomsFilter = document.querySelector('.bathrooms-filter');
            if (bathroomsFilter) {
                const bathrooms = urlParams.get('Baths').split(',').map(Number);
                bathroomsFilter.value = bathrooms[0]; // Set first value as default
                globalFilters.bathrooms = bathrooms;
                // Check all corresponding checkboxes
                bathrooms.forEach(bath => {
                    const checkbox = document.querySelector(`input[name="bathrooms"][value="${bath}"]`);
                    if (checkbox) {
                        checkbox.checked = true;
                    }
                });
            }
        }
        // Quick filters
        if (urlParams.has('beach')) globalFilters.beach = true;
        if (urlParams.has('golf')) globalFilters.golf = true;
        if (urlParams.has('modern')) globalFilters.modern = true;
        if (urlParams.has('new')) globalFilters.new = true;
        // Advanced filters
        for (const [key, value] of urlParams.entries()) {
            if (key.startsWith('filter_')) {
                const filterType = key.replace('filter_', '');
                globalFilters.advanced[filterType] = value.split(',');
            }
        }
        // Update UI based on filters
        this.updateCheckboxesFromFilters(globalFilters);
        // Load properties if there are active filters
        if (Object.keys(globalFilters).some(key => {
            if (key === 'advanced') {
                return globalFilters.advanced && Object.keys(globalFilters.advanced).length > 0;
            }
            return globalFilters[key] && globalFilters[key] !== 'null' && globalFilters[key] !== 0;
        })) {
            if (this.searchByMap) {
                // Don't load properties here - it will be loaded by the initialize method
                // this.searchByMap.loadProperties(1);
            }
        }
        // Sort order
        if (urlParams.has('sort')) {
            const sortValue = urlParams.get('sort');
            if (sortOptions[sortValue]) {
                globalFilters.sortOrder = sortValue;
                // Update sort dropdown if it exists
                const sortDropdown = document.getElementById('property-sorting-dropdown');
                if (sortDropdown) {
                    sortDropdown.value = sortValue;
                }
            }
        }
    }
    setupEventListeners() {
        // Get all custom selects
        const customSelects = document.querySelectorAll('.custom-select');
        customSelects.forEach((select) => {
            const header = select.querySelector('.select-header');
            const dropdown = select.querySelector('.select-dropdown');
            const searchBox = select.querySelector('.search-box input');
            if (header && dropdown) {
                // Add click listener to header
                header.addEventListener('click', (e) => {
                    e.stopPropagation();
                    // Close all other dropdowns
                    customSelects.forEach(otherSelect => {
                        if (otherSelect !== select) {
                            const otherDropdown = otherSelect.querySelector('.select-dropdown');
                            if (otherDropdown) {
                                otherDropdown.classList.remove('active');
                            }
                        }
                    });
                    // Toggle current dropdown
                    dropdown.classList.toggle('active');
                });
            }
            // Add search functionality if search box exists
            if (searchBox) {
                searchBox.addEventListener('input', (e) => {
                    const searchTerm = e.target.value.toLowerCase();
                    const options = select.querySelectorAll('.option-group');
                    options.forEach(group => {
                        const groupHeader = group.querySelector('.group-header');
                        const groupItems = group.querySelectorAll('.group-items .checkbox-wrapper-4');
                        let hasVisibleItems = false;
                        // Check if group header matches search
                        const headerText = groupHeader.textContent.toLowerCase();
                        const headerMatches = headerText.includes(searchTerm);
                        groupHeader.style.display = headerMatches ? 'block' : 'none';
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
            }
        });
        // Location checkboxes
        const locationCheckboxes = document.querySelectorAll('input[name="location"]');
        locationCheckboxes.forEach(checkbox => {
            checkbox.addEventListener('change', (e) => {
                
                // Reset the URL flag when user manually changes location
                if (window.searchByMap) {
                    window.searchByMap.locationSetFromUrl = false;
                    if (window.searchByMap.urlResetTimer) {
                        clearTimeout(window.searchByMap.urlResetTimer);
                        window.searchByMap.urlResetTimer = null;
                    }
                }
                if (checkbox.id === 'location-all') {
                    const isChecked = checkbox.checked;
                    locationCheckboxes.forEach(cb => {
                        if (cb.id !== 'location-all') {
                            cb.checked = isChecked;
                        }
                    });
                    // Update global filters only, don't trigger API call
                    if (window.searchByMap) {
                        globalFilters.location = 'Málaga';
                        window.searchByMap.updateUrlWithFilters();
                    } else {
                    }
                } else {
                    const allCheckbox = document.getElementById('location-all');
                    if (allCheckbox) {
                        allCheckbox.checked = false;
                    }
                    // Uncheck all other location checkboxes
                    locationCheckboxes.forEach(cb => {
                        if (cb !== checkbox && cb.id !== 'location-all') {
                            cb.checked = false;
                        }
                    });
                    // Update global filters only, don't trigger API call
                    if (window.searchByMap) {
                        globalFilters.location = checkbox.value;
                        window.searchByMap.updateUrlWithFilters();
                    } else {
                    }
                }
                this.updateSelectedText('location');
            });
        });
        // Property type checkboxes
        const propertyTypeCheckboxes = document.querySelectorAll('input[name="property_type"]');
        propertyTypeCheckboxes.forEach(checkbox => {
            checkbox.addEventListener('change', (e) => {
                if (checkbox.id === 'property_type-all') {
                    const isChecked = checkbox.checked;
                    propertyTypeCheckboxes.forEach(cb => {
                        if (cb.id !== 'property_type-all') {
                            cb.checked = isChecked;
                        }
                    });
                } else {
                    const allCheckbox = document.getElementById('property_type-all');
                    if (allCheckbox) {
                        allCheckbox.checked = false;
                    }
                    const selectedTypes = Array.from(propertyTypeCheckboxes)
                        .filter(cb => cb.checked && cb.id !== 'property_type-all')
                        .map(cb => {
                            const propertyTypeMap = {
                                'apartment': '2-3',
                                'villa': '2-4',
                                'townhouse': '2-5',
                                'penthouse': '2-6',
                                'plot': '2-7',
                                'commercial': '2-8'
                            };
                            return propertyTypeMap[cb.value] || cb.value;
                        });
                    // Update global filters only, don't trigger API call
                    if (window.searchByMap) {
                        globalFilters.propertyType = selectedTypes;
                        window.searchByMap.updateUrlWithFilters();
                    }
                }
                this.updateSelectedText('property_type');
            });
        });
        // Price checkboxes - mutually exclusive (radio button behavior)
        const priceCheckboxes = document.querySelectorAll('input[name="price"]');
        
        priceCheckboxes.forEach((checkbox, index) => {
            // Store the last known state
            checkbox.dataset.lastKnownState = checkbox.checked ? 'true' : 'false';
            
            // Use change event to handle after the browser updates the checkbox
            checkbox.addEventListener('change', (e) => {
                // Get the state that the checkbox had before this change
                const wasChecked = checkbox.dataset.lastKnownState === 'true';
                const isNowChecked = checkbox.checked;
                
                // If this checkbox is now checked
                if (isNowChecked) {
                    // Uncheck ALL other price checkboxes
                    priceCheckboxes.forEach(cb => {
                        if (cb !== checkbox) {
                            cb.checked = false;
                            cb.dataset.lastKnownState = 'false';
                            
                            // Update visual state for unchecked boxes
                            const wrapper = cb.closest('.checkbox-wrapper-4');
                            if (wrapper) {
                                wrapper.classList.remove('active');
                            }
                        }
                    });
                    
                    // Update state for this checkbox
                    checkbox.dataset.lastKnownState = 'true';
                    
                    // Update filters
                    if (window.searchByMap) {
                        if (checkbox.id === 'price-all') {
                            // Clear both price filters when "all" is selected
                            globalFilters.minPrice = 0;
                            globalFilters.maxPrice = 0;
                        } else {
                            // Handle individual price values as minimum price
                            const priceValue = parseInt(checkbox.value);
                            if (priceValue > 0) {
                                globalFilters.minPrice = priceValue;
                                globalFilters.maxPrice = 0;
                            }
                        }
                        window.searchByMap.updateUrlWithFilters();
                    }
                } else {
                    // If unchecked and it was the only one checked, allow it to stay unchecked
                    checkbox.dataset.lastKnownState = 'false';
                    
                    // Clear filters
                    if (window.searchByMap) {
                        globalFilters.minPrice = 0;
                        globalFilters.maxPrice = 0;
                        window.searchByMap.updateUrlWithFilters();
                    }
                }
                
                this.updateSelectedText('price');
            });
        });
        // Bedrooms checkboxes
        const bedroomsCheckboxes = document.querySelectorAll('input[name="bedrooms"]');
        bedroomsCheckboxes.forEach(checkbox => {
            checkbox.addEventListener('change', (e) => {
                if (checkbox.id === 'bedrooms-all') {
                    const isChecked = checkbox.checked;
                    bedroomsCheckboxes.forEach(cb => {
                        if (cb.id !== 'bedrooms-all') {
                            cb.checked = isChecked;
                        }
                    });
                    // Update global filters only, don't trigger API call
                    if (window.searchByMap) {
                        globalFilters.bedrooms = 0;
                        window.searchByMap.updateUrlWithFilters();
                    }
                } else {
                    const allCheckbox = document.getElementById('bedrooms-all');
                    if (allCheckbox) {
                        allCheckbox.checked = false;
                    }
                    const selectedBedrooms = Array.from(bedroomsCheckboxes)
                        .filter(cb => cb.checked && cb.id !== 'bedrooms-all')
                        .map(cb => parseInt(cb.value));
                    // Update global filters only, don't trigger API call
                    if (window.searchByMap) {
                        globalFilters.bedrooms = selectedBedrooms;
                        window.searchByMap.updateUrlWithFilters();
                    }
                }
                this.updateSelectedText('bedrooms');
            });
        });
        // Bathrooms checkboxes
        const bathroomsCheckboxes = document.querySelectorAll('input[name="bathrooms"]');
        bathroomsCheckboxes.forEach(checkbox => {
            checkbox.addEventListener('change', (e) => {
                if (checkbox.id === 'bathrooms-all') {
                    const isChecked = checkbox.checked;
                    bathroomsCheckboxes.forEach(cb => {
                        if (cb.id !== 'bathrooms-all') {
                            cb.checked = isChecked;
                        }
                    });
                    // Update global filters only, don't trigger API call
                    if (window.searchByMap) {
                        globalFilters.bathrooms = [];
                        window.searchByMap.updateUrlWithFilters();
                    }
                } else {
                    const allCheckbox = document.getElementById('bathrooms-all');
                    if (allCheckbox) {
                        allCheckbox.checked = false;
                    }
                    const selectedBathrooms = Array.from(bathroomsCheckboxes)
                        .filter(cb => cb.checked && cb.id !== 'bathrooms-all')
                        .map(cb => parseInt(cb.value));
                    // Update global filters only, don't trigger API call
                    if (window.searchByMap) {
                        globalFilters.bathrooms = selectedBathrooms;
                        window.searchByMap.updateUrlWithFilters();
                    }
                }
                this.updateSelectedText('bathrooms');
            });
        });
        // Search Properties Button - This is the ONLY place that should trigger API calls
        const searchButton = document.querySelector('.search-properties-button');
        if (searchButton && !searchButton.hasAttribute('data-listener-added')) {
            searchButton.setAttribute('data-listener-added', 'true');
            searchButton.addEventListener('click', (e) => {
                e.preventDefault();
                
                // Prevent multiple clicks during loading
                if (searchButton.hasAttribute('data-loading')) {
                    console.log('Search already in progress, ignoring click');
                    return;
                }
                
                // Mark button as loading
                searchButton.setAttribute('data-loading', 'true');
                searchButton.style.pointerEvents = 'none';
                searchButton.style.opacity = '0.6';
                
                // Get reference value from input and update global filters
                const referenceInput = document.getElementById('reference-input');
                if (referenceInput) {
                    const referenceValue = referenceInput.value.trim();
                    if (typeof globalFilters !== 'undefined') {
                        globalFilters.reference = referenceValue;
                    }
                }
                
                // Update city overlays now (when user clicks search, not when filter changes)
                if (window.searchByMap && window.searchByMap.updateCityOverlays) {
                    const locations = Array.isArray(globalFilters.location) ? globalFilters.location : [globalFilters.location];
                    window.searchByMap.updateCityOverlays(locations);
                }
                
                // Center map logic - only center in appropriate cases
                const currentLocation = globalFilters.location;
                let shouldCenterMap = false;
                
                if (currentLocation && window.searchByMap && window.searchByMap.map) {
                    // Case 1: Location was set from URL (should center when Search Properties clicked)
                    if (window.searchByMap.locationSetFromUrl) {
                        shouldCenterMap = true;
                    }
                    // Case 2: Location was changed by user and is different from previous (should center when Search Properties clicked)
                    else if (currentLocation !== window.searchByMap.previousLocation) {
                        shouldCenterMap = true;
                    }
                    // Case 3: First time loading (should center)
                    else if (!window.searchByMap.previousLocation) {
                        shouldCenterMap = true;
                    }
                }
                
                // Actually center the map if conditions are met
                if (shouldCenterMap && window.searchByMap && window.searchByMap.map) {
                    const coords = cityCoordinates[currentLocation];
                    if (coords) {
                        window.searchByMap.map.setView([coords.lat, coords.lng], 14);
                        console.log('Map centered to:', currentLocation, coords);
                    }
                    // Update previous location
                    window.searchByMap.previousLocation = currentLocation;
                    // Clear the URL flag after centering
                    window.searchByMap.locationSetFromUrl = false;
                }
                
                // Check if we have cached data and use client-side filtering
                if (window.searchByMap && window.searchByMap.backgroundLoaded && window.searchByMap.allProperties && window.searchByMap.allProperties.size > 0) {
                    console.log('⚡ Search Properties: Using cached data for instant results');
                    
                    // Use client-side filtering with current global filters
                    const success = window.searchByMap.filterPropertiesClientSide(globalFilters);
                    
                    if (success) {
                        // Hide loader immediately since filtering is instant
                        if (window.hideGlobalLoader) {
                            window.hideGlobalLoader();
                        }
                        console.log('✅ Search Properties: Client-side filtering successful');
                    } else {
                        console.log('❌ Search Properties: Client-side filtering failed, falling back to API call');
                        // Fall back to API call
                        if (window.searchByMap && window.searchByMap.loadPropertiesWithLoader) {
                            window.searchByMap.loadPropertiesWithLoader(1);
                        } else if (window.searchByMap && window.searchByMap.loadProperties) {
                            window.searchByMap.loadProperties(1);
                        }
                    }
                    
                    // Reset button state after client-side filtering
                    setTimeout(() => {
                        searchButton.removeAttribute('data-loading');
                        searchButton.style.pointerEvents = 'auto';
                        searchButton.style.opacity = '1';
                    }, 100);
                } else {
                    console.log('🌐 Search Properties: No cached data, making API call');
                    // Show loader
                    if (window.showGlobalLoader) {
                        window.showGlobalLoader();
                    }
                    // Trigger the actual API call with current global filters
                    if (window.searchByMap && window.searchByMap.loadPropertiesWithLoader) {
                        window.searchByMap.loadPropertiesWithLoader(1);
                    } else if (window.searchByMap && window.searchByMap.loadProperties) {
                        window.searchByMap.loadProperties(1);
                    } else {
                        if (window.hideGlobalLoader) {
                            window.hideGlobalLoader();
                        }
                    }
                    
                    // Reset button state after API call
                    setTimeout(() => {
                        searchButton.removeAttribute('data-loading');
                        searchButton.style.pointerEvents = 'auto';
                        searchButton.style.opacity = '1';
                    }, 100);
                }
            });
        } else {
        }
    }
    updateUrlWithFilters() {
        const urlParams = new URLSearchParams(window.location.search);
        // Clear existing filter parameters
        for (const key of urlParams.keys()) {
            if (key.startsWith('filter_') ||
                key === 'Location' ||
                key === 'PropertyType' ||
                key === 'PMin' ||
                key === 'PMax' ||
                key === 'MinSize' ||
                key === 'MaxSize' ||
                key === 'Beds' ||
                key === 'Baths' ||
                key === 'beach' ||
                key === 'golf' ||
                key === 'modern' ||
                key === 'new' ||
                key === 'seaview' ||
                key === 'investment' ||
                key === 'min-built' ||
                key === 'features' ||
                key === 'sort') {
                urlParams.delete(key);
            }
        }
        // Add quick filters to URL
        if (globalFilters.beach) urlParams.set('beach', 'true');
        if (globalFilters.golf) urlParams.set('golf', 'true');
        if (globalFilters.modern) urlParams.set('modern', 'true');
        if (globalFilters.new) urlParams.set('new', 'true');
        if (globalFilters.seaview) urlParams.set('seaview', 'true');
        if (globalFilters.investment) urlParams.set('investment', 'true');
        // Add advanced filters to URL (only if true)
        if (globalFilters.minBuilt > 0) {
            urlParams.set('MinSize', globalFilters.minBuilt);
        } else if (globalFilters.minSize > 0) {
            urlParams.set('MinSize', globalFilters.minSize);
        }
        if (globalFilters.maxSize > 0) {
            urlParams.set('MaxSize', globalFilters.maxSize);
        }
        if (globalFilters.features && globalFilters.features !== 'any') urlParams.set('features', globalFilters.features);
        if (globalFilters.sortOrder && globalFilters.sortOrder !== 'default') urlParams.set('sort', globalFilters.sortOrder);
        // Add other filters with correct case and comma separation for multiple values
        if (globalFilters.location) {
            const locations = Array.isArray(globalFilters.location) ? globalFilters.location : [globalFilters.location];
            if (locations.length > 0) {
                urlParams.set('Location', locations.join(','));
            }
        }
        if (globalFilters.propertyType) {
            const propertyTypes = Array.isArray(globalFilters.propertyType) ? globalFilters.propertyType : [globalFilters.propertyType];
            if (propertyTypes.length > 0) {
                urlParams.set('PropertyType', propertyTypes.join(','));
            }
        }
        if (globalFilters.minPrice > 0) {
            urlParams.set('PMin', globalFilters.minPrice);
        }
        if (globalFilters.maxPrice > 0) {
            urlParams.set('PMax', globalFilters.maxPrice);
        }
        if (globalFilters.minSize > 0) {
            urlParams.set('MinSize', globalFilters.minSize);
        }
        if (globalFilters.maxSize > 0) {
            urlParams.set('MaxSize', globalFilters.maxSize);
        }
        if (globalFilters.bedrooms) {
            const bedrooms = Array.isArray(globalFilters.bedrooms) ? globalFilters.bedrooms : [globalFilters.bedrooms];
            if (bedrooms.length > 0) {
                urlParams.set('Beds', bedrooms.join(','));
            }
        }
        if (globalFilters.bathrooms) {
            const bathrooms = Array.isArray(globalFilters.bathrooms) ? globalFilters.bathrooms : [globalFilters.bathrooms];
            if (bathrooms.length > 0) {
                urlParams.set('Baths', bathrooms.join(','));
            }
        }
        // Update URL without reloading the page
        const newUrl = `${window.location.pathname}?${urlParams.toString()}`;
        window.history.pushState({}, '', newUrl);
    }
}
// Initialize the map when the DOM is loaded
document.addEventListener('DOMContentLoaded', async () => {
    try {
        // Prevent multiple initializations
        if (window.mapInitializationInProgress) {
            return;
        }
        if (window.searchByMap && window.searchByMap.initialized) {
            return;
        }
        window.mapInitializationInProgress = true;
        // On first load, if no PMin in URL, add it
        const urlParams = new URLSearchParams(window.location.search);
        if (!urlParams.has('PMin')) {
            urlParams.set('PMin', '250000');
            const newUrl = `${window.location.pathname}?${urlParams.toString()}`;
            window.history.replaceState({}, '', newUrl);
        }
        // Initialize only if not already initialized
        if (!window.searchByMap) {
            window.searchByMap = new SearchByMap();
            // Initialize SearchByMap first
            await window.searchByMap.initialize();
            // Then initialize PropertyFilters
            const propertyFilters = new PropertyFilters();
            propertyFilters.init();
        }
    } catch (error) {
    } finally {
        window.mapInitializationInProgress = false;
    }
});
// Add CSS animation for the spinner
const style = document.createElement('style');
style.textContent = `
    @keyframes spin {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }
`;
document.head.appendChild(style);
// Function to render a property card with the new premium design
function renderPropertyCard(property) {
    // Determine if the property has a status tag to display
    let statusBadge = '';
    if (property.is_new) {
        statusBadge = '<div class="property-status status-new">New</div>';
    } else if (property.is_reduced) {
        statusBadge = '<div class="property-status status-reduced">Reduced</div>';
    }
    // Generate the price display with optional negotiable indicator
    const priceClass = property.is_negotiable ? 'property-price negotiable' : 'property-price';
    // Create property card element
    const propertyCard = document.createElement('div');
    propertyCard.className = 'property-card';
    propertyCard.dataset.id = property.id;
    propertyCard.innerHTML = `
        ${statusBadge}
        <div class="property-image">
            <img src="${property.image}" alt="${property.title}">
        </div>
        <div class="property-details">
            <div class="property-type">${property.property_type || 'Residential'}</div>
            <div class="${priceClass}">€${formatPrice(property.price)}</div>
            <div class="property-location">
                <i class="fas fa-map-marker-alt"></i>
                <span>${property.location}</span>
            </div>
            <div class="property-divider"></div>
            <div class="property-features">
            <div class="property-feature"> 
               <span>${property.beds || ''} </span> <span>${property.beds === 1 ? 'Bedroom' : 'Bedrooms'}</span>
            </div>
            <div class="property-feature"> 
               <span> ${property.baths || ''} </span><span>${property.baths === 1 ? 'Bathroom' : 'Bathrooms'}</span>
            </div>
            <div class="property-feature"> 
                        <span> ${property.propertySize || ''} </span><span>sq ft</span>
            </div>
            <div class="property-feature"> 
                        <span> ${property.propertySize || ''} </span><span>refid</span>
            </div>
            </div>
            <div class="property-actions">
                <a href="${property.url}" class="property-link">View Details</a>
                <button class="property-favorite" data-id="${property.id}">
                    <i class="far fa-heart"></i>
                </button>
            </div>
        </div>
    `;
    // Add click event to the favorite button
    const favoriteBtn = propertyCard.querySelector('.property-favorite');
    favoriteBtn.addEventListener('click', function(e) {
        e.stopPropagation(); // Prevent card click
        this.classList.toggle('active');
        // Toggle the heart icon between outlined and filled
        const heartIcon = this.querySelector('i');
        if (heartIcon.classList.contains('far')) {
            heartIcon.classList.replace('far', 'fas');
        } else {
            heartIcon.classList.replace('fas', 'far');
        }
        // Here you would normally also save this to localStorage or a database
        const propertyId = this.dataset.id;
        toggleFavoriteProperty(propertyId);
    });
    // Make the card clickable to view details
    propertyCard.addEventListener('click', function() {
        window.location.href = property.url;
    });
    return propertyCard;
}
// Helper function to format price with periods and handle ranges
function formatPrice(price) {
    if (!price) return 'Price on request';
    
    // Check if it's a price range (contains - or to)
    const priceStr = String(price);
    if (priceStr.includes('-') || priceStr.toLowerCase().includes(' to ')) {
        // Handle price range
        const parts = priceStr.split(/\s*[-–—]\s*|\s+to\s+/i);
        if (parts.length === 2) {
            const minPrice = parseInt(parts[0].replace(/[^\d]/g, ''));
            const maxPrice = parseInt(parts[1].replace(/[^\d]/g, ''));
            
            if (!isNaN(minPrice) && !isNaN(maxPrice)) {
                const formattedMin = minPrice.toLocaleString('de-DE'); // German format for periods
                const formattedMax = maxPrice.toLocaleString('de-DE');
                return `${formattedMin} - ${formattedMax} €`;
            }
        }
    }
    
    // Single price
    const numPrice = typeof price === 'string' ? parseInt(price.replace(/[^\d]/g, '')) : price;
    if (isNaN(numPrice)) return 'Price on request';
    
    // Format with periods as thousand separators (German format)
    const formatted = numPrice.toLocaleString('de-DE');
    return `${formatted} €`;
}
// Function to toggle a property as favorite
function toggleFavoriteProperty(propertyId) {
    let favorites = JSON.parse(localStorage.getItem('propertyFavorites') || '[]');
    if (favorites.includes(propertyId)) {
        favorites = favorites.filter(id => id !== propertyId);
    } else {
        favorites.push(propertyId);
    }
    localStorage.setItem('propertyFavorites', JSON.stringify(favorites));
}
// Function to initialize favorites from localStorage
function initializeFavorites() {
    const favorites = JSON.parse(localStorage.getItem('propertyFavorites') || '[]');
    // Mark all favorite buttons that match saved favorites
    favorites.forEach(propertyId => {
        const favoriteBtn = document.querySelector(`.property-favorite[data-id="${propertyId}"]`);
        if (favoriteBtn) {
            favoriteBtn.classList.add('active');
            const heartIcon = favoriteBtn.querySelector('i');
            heartIcon.classList.replace('far', 'fas');
        }
    });
}
// Call this when the property list is populated
// document.addEventListener('DOMContentLoaded', initializeFavorites);
let lastVisibleCities = [];
function arraysEqual(a, b) {
    if (!Array.isArray(a) || !Array.isArray(b)) return false;
    if (a.length !== b.length) return false;
    const sortedA = a.slice().sort();
    const sortedB = b.slice().sort();
    for (let i = 0; i < sortedA.length; i++) {
        if (sortedA[i] !== sortedB[i]) return false;
    }
    return true;
}
function deterministicOffset(reference, count) {
    // Simple hash: sum char codes + count, mod a range
    let hash = 0;
    for (let i = 0; i < reference.length; i++) {
        hash += reference.charCodeAt(i);
    }
    hash += count * 31;
    // Use hash to get a value between -0.005 and 0.005
    const lat = ((hash % 1000) / 1000 - 0.5) * 0.010;
    const lng = (((hash * 7) % 1000) / 1000 - 0.5) * 0.010;
    return { lat, lng };
}
async function fetchAndDrawBoundary(cityName, map) {
    try {
        // 1. Search for the city with multiple approaches
        let searchData = [];
        // Try city search first
        let searchUrl = `https://nominatim.openstreetmap.org/search?city=${encodeURIComponent(cityName)}&country=Spain&format=jsonv2&limit=5`;
        let searchRes = await fetch(searchUrl);
        searchData = await searchRes.json();
        // If no results, try general search
        if (!searchData || searchData.length === 0) {
            searchUrl = `https://nominatim.openstreetmap.org/search?q=${encodeURIComponent(cityName + ', Spain')}&format=jsonv2&limit=5`;
            searchRes = await fetch(searchUrl);
            searchData = await searchRes.json();
        }
        if (!searchData || searchData.length === 0) {
            return;
        }
        // Look for a relation (administrative boundary) first, then way, then node
        let selectedResult = searchData.find(result => result.osm_type === 'relation') ||
                           searchData.find(result => result.osm_type === 'way') ||
                           searchData[0];
        if (!selectedResult) {
            return;
        }
        // 2. Fetch the boundary GeoJSON
        const osmId = selectedResult.osm_id;
        const osmType = selectedResult.osm_type === 'relation' ? 'R' : 
                       selectedResult.osm_type === 'way' ? 'W' : 'N';
        const lookupUrl = `https://nominatim.openstreetmap.org/lookup?osm_ids=${osmType}${osmId}&format=jsonv2&polygon_geojson=1`;
        const lookupRes = await fetch(lookupUrl);
        const lookupData = await lookupRes.json();
        if (!lookupData || !lookupData[0] || !lookupData[0].geojson) {
            return;
        }
        // 3. Draw on the map
        const boundary = L.geoJSON(lookupData[0].geojson, {
            style: {
                color: '#EA682F', // orange outline
                weight: 3,
                fillColor: '#EA682F',
                fillOpacity: 0.15
            }
        }).addTo(map);
        return boundary;
    } catch (error) {
    }
}
// Global function to safely reinitialize the map
window.reinitializeMap = function() {
    try {
        // Destroy existing instance if it exists
        if (window.searchByMap && typeof window.searchByMap.destroy === 'function') {
            window.searchByMap.destroy();
        }
        // Clear the global reference
        window.searchByMap = null;
        // Create new instance
        const newMapInstance = new SearchByMap();
        newMapInstance.initialize().then(() => {
        }).catch((error) => {
        });
    } catch (error) {
    }
};
// Global function for image map area clicks
window.selectLocationFromMap = function(event, locationName) {
    if (event) {
        event.preventDefault();
    }
    
    console.log('selectLocationFromMap called with:', locationName);
    
    // Check if the location exists in our coordinates
    if (!cityCoordinates[locationName]) {
        console.log('Location not found in coordinates:', locationName);
        return;
    }
    try {
        // Update the location filter directly
        const locationCheckboxes = document.querySelectorAll('input[name="location"]');
        // Uncheck all location checkboxes first
        locationCheckboxes.forEach(checkbox => {
            checkbox.checked = false;
        });
        // Check the specific location
        const targetCheckbox = document.querySelector(`input[name="location"][value="${locationName}"]`);
        if (targetCheckbox) {
            targetCheckbox.checked = true;
            console.log('Checkbox checked for:', locationName);
        } else {
            console.log('Checkbox not found for:', locationName);
        }
        
        // Update global filters
        if (typeof globalFilters !== 'undefined') {
            globalFilters.location = locationName;
        }
        
        // Update selected text in the custom dropdown
        const customSelect = document.querySelector('.custom-select[data-filter="location"]');
        if (customSelect) {
            const selectedText = customSelect.querySelector('.selected-text');
            if (selectedText) {
                selectedText.textContent = locationName;
                selectedText.setAttribute('data-count', '1');
            }
        }
        
        // Check if we have cached data for this location
        if (window.searchByMap && window.searchByMap.allProperties && window.searchByMap.allProperties.has(locationName)) {
            console.log('⚡ Using cached data for location:', locationName);
            
            // Get cached properties
            const cachedProperties = window.searchByMap.allProperties.get(locationName);
            
            // Use client-side filtering to display the cached data
            const filters = { location: locationName };
            const success = window.searchByMap.filterPropertiesClientSide(filters);
            
            if (success) {
                // Center map on the location
                if (window.searchByMap.map && cityCoordinates[locationName]) {
                    const coords = cityCoordinates[locationName];
                    window.searchByMap.map.setView([coords.lat, coords.lng], 14);
                    console.log('Map centered on:', locationName, coords);
                }
                
                // Update URL
                if (typeof window.searchByMap.updateUrlWithFilters === 'function') {
                    window.searchByMap.updateUrlWithFilters();
                }
                
                // Update selected text display
                if (typeof window.searchByMap.updateSelectedText === 'function') {
                    window.searchByMap.updateSelectedText('location');
                }
                
                console.log('✅ Location changed using cached data');
            } else {
                console.log('❌ Client-side filtering failed, falling back to backend call');
                // Fall back to backend call
                if (typeof window.searchByMap.loadProperties === 'function') {
                    window.searchByMap.loadProperties(1);
                }
            }
            
        } else {
            console.log('🌐 No cached data, making backend call for:', locationName);
            
            // Update the map and reload properties if SearchByMap instance exists
            if (window.searchByMap) {
                // Center map on the location
                if (window.searchByMap.map && cityCoordinates[locationName]) {
                    const coords = cityCoordinates[locationName];
                    window.searchByMap.map.setView([coords.lat, coords.lng], 14);
                    console.log('Map centered on:', locationName, coords);
                }
                
                // Load properties from backend
                if (typeof window.searchByMap.loadProperties === 'function') {
                    window.searchByMap.loadProperties(1);
                }
                
                // Update URL
                if (typeof window.searchByMap.updateUrlWithFilters === 'function') {
                    window.searchByMap.updateUrlWithFilters();
                }
                
                // Update selected text display
                if (typeof window.searchByMap.updateSelectedText === 'function') {
                    window.searchByMap.updateSelectedText('location');
                }
            }
        }
        
    } catch (error) {
        console.error('Error in selectLocationFromMap:', error);
    }
};
// Global functions for map overlays (if they don't exist)
window.showOverlay = window.showOverlay || function(overlayId) {
    // You can add custom overlay functionality here if needed
};
window.hideOverlay = window.hideOverlay || function() {
    // You can add custom overlay functionality here if needed
};
window.resetZoomOnboarding = function() {
    localStorage.removeItem('zoom-onboarding-seen');
};
// Demo function to test the enhanced loading experience
window.testEnhancedLoading = function() {
    if (window.searchByMap) {
        window.searchByMap.showLoadingIndicator();
        // Auto-hide after 45 seconds to demonstrate all stages
        setTimeout(() => {
            window.searchByMap.hideLoadingIndicator();
        }, 45000);
    } else {
    }
};
