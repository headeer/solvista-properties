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
        console.log(`[SORT COMPARE] ${a.id}: ${priceA} vs ${b.id}: ${priceB}`);
        return priceA - priceB;
    }},
    'price-desc': { label: 'Price: High to Low', fn: (a, b) => {
        const priceA = parseInt(a.price) || 0;
        const priceB = parseInt(b.price) || 0;
        console.log(`[SORT COMPARE] ${a.id}: ${priceA} vs ${b.id}: ${priceB}`);
        return priceB - priceA;
    }},
    'size-desc': { label: 'Size: Largest First', fn: (a, b) => {
        const sizeA = parseInt(a.propertySize) || 0;
        const sizeB = parseInt(b.propertySize) || 0;
        console.log(`[SORT COMPARE] ${a.id}: ${sizeA} vs ${b.id}: ${sizeB}`);
        return sizeB - sizeA;
    }},
    'date-desc': { label: 'Newest First', fn: (a, b) => {
        const dateA = new Date(a.dateAdded || 0);
        const dateB = new Date(b.dateAdded || 0);
        console.log(`[SORT COMPARE] ${a.id}: ${dateA} vs ${b.id}: ${dateB}`);
        return dateB - dateA;
    }}
};

// Global loader functions
window.showGlobalLoader = function() {
    console.log('[GLOBAL LOADER] Showing loader');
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
    console.log('[GLOBAL LOADER] Hiding loader');
    const loader = document.getElementById('global-loader');
    if (loader) {
        loader.style.display = 'none';
    }
};

// Add debug mode
const DEBUG = true;

// Helper function for logging
function debug(...args) {
    if (DEBUG) {
        console.log('[DEBUG]', ...args);
    }
}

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

// Zoom-based property loading strategy - Mobile optimized
const ZOOM_STRATEGY = {
    1: { limit: 0, label: "World view" },
    2: { limit: 0, label: "Continent view" },
    3: { limit: 0, label: "Country view" },
    4: { limit: 0, label: "Region view" },
    5: { limit: 0, label: "State view" },
    6: { limit: 0, label: "Large area view" },
    7: { limit: 0, label: "Area view" },
    8: { limit: 0, label: "Province view" },
    9: { limit: 0, label: "Large city view" },
    10: { limit: 25, label: "25 properties" },
    11: { limit: 35, label: "35 properties" },
    12: { limit: 50, label: "50 properties" },
    13: { limit: 75, label: "75 properties" },
    14: { limit: 100, label: "100 properties" },
    15: { limit: 150, label: "150 properties" },
    16: { limit: 200, label: "200 properties" },
    17: { limit: 300, label: "300 properties" },
    18: { limit: 500, label: "500 properties" },
    19: { limit: 500, label: "500 properties" },
    20: { limit: 500, label: "500 properties" }
};

// Helper function to get property limit based on zoom level
function getPropertyLimitForZoom(zoomLevel) {
    const roundedZoom = Math.floor(zoomLevel);
    const strategy = ZOOM_STRATEGY[roundedZoom] || ZOOM_STRATEGY[20];
    const limit = strategy.limit === -1 ? null : strategy.limit; // -1 means no limit
    console.log(`[ZOOM LIMIT] Zoom level ${zoomLevel} (rounded: ${roundedZoom}) -> Limit: ${limit === null ? 'unlimited' : limit} (${strategy.label})`);
    return limit;
}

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
            console.log('[CONSTRUCTOR] SearchByMap already initialized, returning existing instance');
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
        this.lastZoom = 10; // Store last zoom level
        this.lastRequestParams = null; // Track last request to avoid duplicates
        
        // Loading enhancement timers
        this.loadingStartTime = null;
        this.loadingEnhancementTimer = null;
        this.loadingStageTimer = null;
        this.loadingTimerInterval = null;
        this.encouragingMessageTimer = null;
        this.currentLoadingStage = 0;
        
        // Store instance in window object for global access
        // If there's already an instance, only destroy if it's not the same instance and the existing one is truly broken
        if (window.searchByMap && window.searchByMap !== this && typeof window.searchByMap.destroy === 'function') {
            // Only destroy if the existing instance is completely broken (no map at all)
            if (!window.searchByMap.map) {
                console.log('[CONSTRUCTOR] Destroying broken existing SearchByMap instance (no map)');
                window.searchByMap.destroy();
            } else {
                console.log('[CONSTRUCTOR] Existing instance has map, keeping it');
                return; // Don't replace the instance that has a map
            }
        }
        window.searchByMap = this;
        
        // Initialize pending property shows array
        this.pendingPropertyShow = [];
        
        // Restore any pending property shows from previous instance
        if (window.pendingPropertyShows && window.pendingPropertyShows.length > 0) {
            console.log('[CONSTRUCTOR] Restoring', window.pendingPropertyShows.length, 'pending property shows');
            this.pendingPropertyShow = [...window.pendingPropertyShows];
            // Don't clear window storage immediately - let it be cleared after successful processing
        } else {
            console.log('[CONSTRUCTOR] No pending property shows to restore from window');
        }
        

        
        // Initialize debounce timer
        this.debounceTimer = null;
        this.lastDebounceCall = 0;
        this.isPropertyFocused = false;
        this.propertyFocusTimeout = null;
        this.propertyFocusDuration = 1500; // ms, adjust as needed
    }

    // Create debounced version of loadProperties that returns a Promise
    debouncedLoadProperties(page, source = 'unknown') {
        const callTime = Date.now();
        this.lastDebounceCall = callTime;
        
        console.log('[DEBOUNCED DEBUG] debouncedLoadProperties called with page:', page, 'source:', source, 'callTime:', callTime);
        console.log('[DEBOUNCED DEBUG] this context:', this);
        console.log('[DEBOUNCED DEBUG] this.debounceTimer:', this.debounceTimer);
        
        return new Promise((resolve, reject) => {
            console.log('[DEBOUNCED DEBUG] Inside Promise executor');
            console.log('[DEBOUNCED DEBUG] Clearing previous timeout');
            clearTimeout(this.debounceTimer);
            console.log('[DEBOUNCED DEBUG] Setting new timeout for 300ms');
            
            const timeoutId = setTimeout(async () => {
                // Check if this is still the latest call
                if (callTime !== this.lastDebounceCall) {
                    console.log('[DEBOUNCED DEBUG] 🚫 TIMEOUT CANCELLED - newer call exists. CallTime:', callTime, 'Latest:', this.lastDebounceCall);
                    return; // Don't resolve or reject, just exit
                }
                
                console.log('[DEBOUNCED DEBUG] ⭐ TIMEOUT FIRED! Calling loadProperties from source:', source);
                console.log('[DEBOUNCED DEBUG] Current timeout ID when fired:', timeoutId);
                console.log('[DEBOUNCED DEBUG] Current this.debounceTimer when fired:', this.debounceTimer);
                try {
                    console.log('[DEBOUNCED DEBUG] About to call this.loadProperties with page:', page);
                    const result = await this.loadProperties(page);
                    console.log('[DEBOUNCED DEBUG] loadProperties resolved successfully:', result);
                    resolve(result);
                } catch (error) {
                    console.log('[DEBOUNCED DEBUG] loadProperties rejected with error:', error);
                    reject(error);
                }
            }, 300);
            
            this.debounceTimer = timeoutId;
            console.log('[DEBOUNCED DEBUG] Timeout set with ID:', timeoutId, 'for source:', source);
            console.log('[DEBOUNCED DEBUG] this.debounceTimer now set to:', this.debounceTimer);
        });
    }

    async initialize() {
        try {
            // Prevent multiple initializations of the same instance
            if (this.initialized) {
                console.log('[INIT] Already initialized, skipping');
                return;
            }
            
            debug('Initializing SearchByMap');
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
            
            // Always load properties with default location
            await this.loadProperties(1);
            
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
            console.error('Error initializing map:', error);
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
        const initialZoom = isMobile ? 12 : 14; // Lower initial zoom for mobile

        // Initialize map with Costa del Sol coordinates
        this.map = L.map('map', {
            center: L.latLng(36.7213, -4.4217), // Costa del Sol coordinates
            zoom: initialZoom, // Mobile-optimized initial zoom level
            zoomControl: true,
            minZoom: 10, // Allow more zoom out for better overview
            maxZoom: 18, // Allow more zoom in for detail
            crs: L.CRS.EPSG3857, // Explicitly set the coordinate reference system
            scrollWheelZoom: 'center', // Center-focused zoom with scroll wheel
            wheelDebounceTime: 100, // Add debounce to wheel zooming
            attributionControl: false, // Disable attribution
            preferCanvas: true, // Use canvas renderer for better performance
            renderer: L.canvas(), // Force canvas renderer
            zoomSnap: 0.5, // Smoother zooming
        });

        // Add OpenStreetMap tile layer with custom style
        this.mapStyle = L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors',
            maxZoom: 19,
            // Standard tile configuration
            detectRetina: true,
            tileSize: 256,
            zoomOffset: 0
        }).addTo(this.map);

        // Add grayscale filter to map
        this.addGrayscaleFilter();

        // Prevent zoom out beyond minZoom
        this.map.on('zoomend', () => {
            if (this.map.getZoom() < 10) {
                this.map.setZoom(10);
            }
        });

        // Initialize marker cluster group with improved settings
        this.markerCluster = L.markerClusterGroup({
            maxClusterRadius: 50, // Increased cluster radius for better mobile experience
            spiderfyOnMaxZoom: true,
            showCoverageOnHover: true,
            zoomToBoundsOnClick: true,
            disableClusteringAtZoom: 17, // Show individual markers at higher zoom level
            spiderfyDistanceMultiplier: 2.0, // More spacing for mobile touch targets
            iconCreateFunction: function (cluster) {
                const childCount = cluster.getChildCount();
                let size = 'small';
                if (childCount > 50) {
                    size = 'large';
                } else if (childCount > 20) {
                    size = 'medium';
                }
                return L.divIcon({
                    html: `<div class="marker-cluster marker-cluster-${size}">
                            <div class="marker-cluster-count">${childCount}</div>
                          </div>`,
                    className: 'marker-cluster',
                    iconSize: new L.Point(40, 40)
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
            if (currentZoom >= 17) {
                this.markerCluster.options.disableClusteringAtZoom = currentZoom;
            } else {
                this.markerCluster.options.disableClusteringAtZoom = 17;
            }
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
                console.log('[POPUP CLOSE] Preventing popup close during property focus');
                e.popup.openOn(this.map);
                return false;
            }
        });
        
        // Store initial zoom level
        this.lastZoom = this.map.getZoom();
        
        // Initialize zoom indicator
        const initialLimit = getPropertyLimitForZoom(this.lastZoom);
        this.updateZoomIndicator(this.lastZoom, initialLimit);
        
        // Show onboarding tooltip for first-time users
        this.showZoomOnboardingTooltip();
    }

    // Method to properly destroy the map instance
    destroy() {
        console.log('[MAP CLEANUP] Destroying map instance');
        
        // Preserve pending property shows before destroying
        if (this.pendingPropertyShow && this.pendingPropertyShow.length > 0) {
            console.log('[MAP CLEANUP] Preserving', this.pendingPropertyShow.length, 'pending property shows');
            window.pendingPropertyShows = [...this.pendingPropertyShow];
        } else if (window.pendingPropertyShows && window.pendingPropertyShows.length > 0) {
            console.log('[MAP CLEANUP] Window already has', window.pendingPropertyShows.length, 'pending property shows, keeping them');
        } else {
            console.log('[MAP CLEANUP] No pending property shows to preserve');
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
        
        console.log('[MAP CLEANUP] Map instance destroyed successfully');
    }

    addGrayscaleFilter() {
        const style = document.createElement('style');
        style.textContent = `
            /* Apply grayscale only to map tiles */
            .leaflet-container .leaflet-tile-pane {
                filter: grayscale(100%) brightness(1.1);
            }
            
            /* When city is selected, make map slightly darker */
            .leaflet-container.city-selected .leaflet-tile-pane {
                filter: grayscale(100%) brightness(1.1) contrast(0.9);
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
        `;
        document.head.appendChild(style);
    }

    // Add this method to fetch and draw boundaries for multiple cities
    async updateCityOverlays(cityNames) {
        if (!this.map) {
            console.log('[DEBUG] No map available for updateCityOverlays');
            return;
        }
        
        console.log('updateCityOverlays called with:', cityNames);
        console.log('[DEBUG] cityBoundaryLayers:', cityBoundaryLayers);
        console.log('[DEBUG] cityBoundaryCache:', cityBoundaryCache);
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
        
        console.log('Main cities to highlight:', mainCities);
        
        // For debugging: if we have Sotogrande areas, make sure we're highlighting Sotogrande
        if (cityNames.some(city => city.includes('Sotogrande'))) {
            console.log('[DEBUG] Sotogrande detected in cityNames:', cityNames);
            console.log('[DEBUG] Extracted main cities:', mainCities);
            console.log('[DEBUG] Current URL:', window.location.href);
            console.log('[DEBUG] Current globalFilters.location:', globalFilters.location);
        }
        
        // Remove overlays for cities no longer selected
        for (const city in cityBoundaryLayers) {
            if (!mainCities.includes(city)) {
                this.map.removeLayer(cityBoundaryLayers[city]);
                delete cityBoundaryLayers[city];
            }
        }
        // For each city, fetch and draw boundary
        
        for (const cityName of mainCities) {
            console.log(`[DEBUG] Processing city: ${cityName}`);
            
            if (cityBoundaryLayers[cityName]) {
                console.log(`[DEBUG] City ${cityName} already has boundary layer, skipping`);
                continue; // Already drawn
            }
            
            let geojson = cityBoundaryCache[cityName];
            console.log(`[DEBUG] Cached geojson for ${cityName}:`, !!geojson);
            
            if (!geojson) {
                // Fetch OSM relation for the city
                try {
                    const searchUrl = `https://nominatim.openstreetmap.org/search?city=${encodeURIComponent(cityName)}&country=Spain&format=json&limit=1`;
                    console.log(`[DEBUG] Fetching search data for ${cityName}:`, searchUrl);
                    
                    const searchRes = await fetch(searchUrl);
                    const searchData = await searchRes.json();
                    console.log(`[DEBUG] Search response for ${cityName}:`, searchData);
                    
                    if (!searchData[0]) {
                        console.warn(`[updateCityOverlays] No search result for city: ${cityName}`);
                        continue;
                    }
                    
                    const osmType = searchData[0].osm_type;
                    const osmId = searchData[0].osm_id;
                    console.log(`[DEBUG] OSM data for ${cityName}: type=${osmType}, id=${osmId}`);
                    
                    if (osmType !== 'relation') {
                        console.warn(`[updateCityOverlays] OSM type is not relation for city: ${cityName}`);
                        // Let's try to use it anyway if it's a way or node
                        console.log(`[DEBUG] Trying to use ${osmType} for ${cityName}`);
                    }
                    
                    // Fetch boundary GeoJSON
                    const prefix = osmType === 'relation' ? 'R' : osmType === 'way' ? 'W' : 'N';
                    const lookupUrl = `https://nominatim.openstreetmap.org/lookup?osm_ids=${prefix}${osmId}&format=json&polygon_geojson=1`;
                    console.log(`[DEBUG] Fetching boundary for ${cityName}:`, lookupUrl);
                    
                    const lookupRes = await fetch(lookupUrl);
                    const lookupData = await lookupRes.json();
                    console.log(`[DEBUG] Boundary response for ${cityName}:`, lookupData);
                    
                    if (!lookupData[0] || !lookupData[0].geojson) {
                        console.warn(`[updateCityOverlays] No geojson found for city: ${cityName}`);
                        continue;
                    }
                    
                    geojson = lookupData[0].geojson;
                    cityBoundaryCache[cityName] = geojson;
                    console.log(`[DEBUG] Successfully cached geojson for ${cityName}`);
                    
                } catch (e) {
                    console.warn(`[updateCityOverlays] Failed to fetch boundary for ${cityName}:`, e);
                    continue;
                }
            }
            
            // Draw boundary
            try {
                console.log(`[DEBUG] Drawing boundary for ${cityName}`);
                // Check if map is still available before drawing
                if (!this.map) {
                    console.warn(`[updateCityOverlays] Map is not available, skipping boundary for ${cityName}`);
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
                console.log(`[DEBUG] Successfully drew boundary for ${cityName}`);
            } catch (e) {
                console.warn(`[updateCityOverlays] Error drawing boundary for ${cityName}:`, e);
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
        console.log('[LOADPROPERTIES DEBUG] Called with page:', page);
        console.log('[LOADPROPERTIES DEBUG] Current isLoading state:', this.isLoading);
        
        // Check if map is initialized
        if (!this.map) {
            console.log('[LOADPROPERTIES DEBUG] Map not initialized yet, skipping loadProperties');
            return;
        }
        
        if (this.isLoading) {
            console.log('[LOADPROPERTIES DEBUG] Already loading, returning early');
            return;
        }

        console.log('[LOADPROPERTIES DEBUG] Setting isLoading to true');
        this.isLoading = true;
        this.currentPage = page;
        
        try {
            // Show loader
            if (window.showGlobalLoader) {
                window.showGlobalLoader();
            }

            // Get current zoom level and property limit
            const currentZoom = this.map ? this.map.getZoom() : 10;
            const propertyLimit = getPropertyLimitForZoom(currentZoom);
            
            // If zoom level is too low, don't load any properties
            if (propertyLimit === 0) {
                console.log(`[ZOOM LIMIT] Zoom level ${currentZoom} too low, not loading properties`);
                this.properties = [];
                this.totalPages = 0;
                this.updateResultsCount();
                this.displayProperties();
                return;
            }

            // Build API URL with filter parameters
            const params = new URLSearchParams();
            
            // Add zoom-based limit parameter for backend limiting (only if limit is set)
            if (propertyLimit !== null) {
                params.set('limit', propertyLimit);
            }

            // Add filters with correct parameter names and comma separation for multiple values
            if (globalFilters.location) {
                const locations = Array.isArray(globalFilters.location) ? globalFilters.location : [globalFilters.location];
                if (locations.length > 0) {
                    params.set('Location', locations.join(','));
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
                console.log('[REQUEST DEDUPLICATION] Skipping identical request:', currentRequestParams);
                return; // Skip loading - same request as last time
            }
            
            // Store current request parameters for next comparison
            this.lastRequestParams = currentRequestParams;
            
            console.log('API Call Debug:', {
                globalFiltersLocation: globalFilters.location,
                locationParam: params.get('Location'),
                fullApiUrl: apiUrl,
                requestParams: currentRequestParams
            });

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

            // Process properties with frontend limiting as backup
            let processedProperties = this.processProperties(data);
            
                         // Apply frontend limit as a safety net if backend limiting didn't work
             if (propertyLimit !== null && processedProperties.length > propertyLimit) {
                 console.warn(`[FRONTEND LIMITING] Backend returned ${processedProperties.length} properties but limit is ${propertyLimit}. Applying frontend limit.`);
                 processedProperties = processedProperties.slice(0, propertyLimit);
             }
            
            this.properties = processedProperties;
            console.log(`[BACKEND] Received ${data.length} properties, processed ${this.properties.length} for zoom level ${currentZoom}`);
            
            this.totalPages = Math.ceil(this.properties.length / this.config.itemsPerPage);
            
            // Update results count immediately after setting properties
            this.updateResultsCount();
            
            // Update URL with current filters
            this.updateUrlWithFilters();
            
            // Display properties
            this.displayProperties();
        } catch (error) {
            console.error('Error loading properties:', error);
            this.properties = [];
            this.totalPages = 0;
            this.updateResultsCount();
            this.displayProperties();
        } finally {
            console.log('[LOADPROPERTIES DEBUG] In finally block, hiding loader and setting isLoading to false');
            // Hide loader
            if (window.hideGlobalLoader) {
                console.log('[LOADPROPERTIES DEBUG] Calling window.hideGlobalLoader()');
                window.hideGlobalLoader();
            } else {
                console.log('[LOADPROPERTIES DEBUG] window.hideGlobalLoader not found!');
            }
            this.isLoading = false;
            console.log('[LOADPROPERTIES DEBUG] Set isLoading to false, loadProperties complete');
        }
    }



    processProperties(properties) {
        console.log('[PROCESS PROPERTIES] Processing', properties.length, 'properties');
        console.log('[PROCESS PROPERTIES] Sample property:', properties[0]);
        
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
                console.warn(`Invalid coordinates for property ${property.reference}: (${property.gps_x}, ${property.gps_y})`);
                const randomCoords = this.getRandomSpainCoordinates();
                latitude = parseFloat(randomCoords.latitude);
                longitude = parseFloat(randomCoords.longitude);
            }

            // Create a key for the coordinate
            const coordKey = `${latitude.toFixed(6)},${longitude.toFixed(6)}`;
            const propertyKey = `${property.reference}-${coordKey}`;

            // Get or create offset for this property
            let offset;
            if (this.propertyOffsets.has(propertyKey)) {
                offset = this.propertyOffsets.get(propertyKey);
            } else {
                // Get the count of properties at this coordinate
                const count = coordinateMap.get(coordKey) || 0;
                coordinateMap.set(coordKey, count + 1);
                
                // Generate new offset
                offset = count > 0 ? deterministicOffset(property.reference, count) : { lat: 0, lng: 0 };
                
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
            
            // Log first few properties for debugging
            if (properties.indexOf(property) < 3) {
                console.log('[PROCESS PROPERTIES] Processed property', properties.indexOf(property) + 1, ':', {
                    id: processedProperty.id,
                    price: processedProperty.price,
                    propertySize: processedProperty.propertySize,
                    dateAdded: processedProperty.dateAdded
                });
            }
            
            return processedProperty;
        });
    }

    updateResultsCount() {
        const resultsCount = document.getElementById('results-count');
        if (resultsCount) {
            const count = this.properties.length;
            console.log('[RESULTS COUNT] Updating count to:', count);
            resultsCount.textContent = count === 0 ? 'No properties found' : 
                count === 1 ? '1 property found' : `${count} properties found`;
            console.log('[RESULTS COUNT] Results count element text:', resultsCount.textContent);
        } else {
            console.error('[RESULTS COUNT] Element with id "results-count" not found!');
        }
    }

    displayProperties() {
        // Clear existing markers only if markerCluster is initialized
        if (this.markerCluster) {
            this.markerCluster.clearLayers();
        }
        this.markers = [];
        
        // Get or create properties container
        let container = document.querySelector('.property-list');
        if (!container) {
            container = document.createElement('div');
            container.className = 'property-list';
            const mapContainer = document.getElementById('map');
            if (mapContainer) {
                mapContainer.parentNode.insertBefore(container, mapContainer.nextSibling);
            } else {
                console.error('Map container not found, cannot create properties container');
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
                <h3>No Properties Found</h3>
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
                        console.warn(`Skipping property ${property.id} due to invalid coordinates: (${property.latitude}, ${property.longitude})`);
                        return;
                    }

                    // Create marker with validated coordinates - Mobile optimized sizes
                    const isMobile = window.innerWidth <= 768;
                    const markerWidth = isMobile ? 70 : 56;
                    const markerHeight = isMobile ? 25 : 19;
                    
                    const marker = L.marker([lat, lng], {
                        icon: L.divIcon({
                            className: 'custom-marker',
                            html: `<div class="price-marker">${this.formatPrice(property.price)}</div>`,
                            iconSize: [markerWidth, markerHeight],
                            iconAnchor: [markerWidth/2, markerHeight + 19] // Center horizontally, position above point
                        })
                    });

                    marker.propertyId = property.id;

                    // Create popup content
                    const popupContent = this.createPropertyPopup(property);
                    console.log(`[MARKER CREATION] Created popup for property ${property.id}:`, popupContent ? 'Success' : 'Failed');
                    
                    marker.bindPopup(popupContent, {
                        offset: L.point(0, -150), // Adjusted to position popup lower
                        className: 'property-popup',
                        maxWidth: 300,
                        minWidth: 200
                    });
                    
                    console.log(`[MARKER CREATION] Bound popup to marker for property ${property.id}, popup exists:`, !!marker.getPopup());

                    // Add click event to marker
                    marker.on('click', (e) => {
                        this.showPropertyOnMap(property);
                        this.highlightPropertyCard(property.id);
                    });

                    this.markers.push(marker);
                    this.markerCluster.addLayer(marker);

                    // Create property card
                    this.createPropertyCard(property, propertiesGrid);
                } catch (error) {
                    console.error(`Error creating marker for property ${property.id}:`, error);
                }
            });
        } else {
            console.warn('Map or markerCluster not initialized, skipping marker creation');
            this.properties.forEach(property => {
                this.createPropertyCard(property, propertiesGrid);
            });
        }
        
        // Process any pending property shows after properties are displayed
        this.processPendingPropertyShows();
        
        // Also try to process any pending shows that might have been waiting for markers
        setTimeout(() => {
            this.processPendingPropertyShows();
        }, 500);
        
        setTimeout(() => {
            this.processPendingPropertyShows();
        }, 1500);
        
        setTimeout(() => {
            this.processPendingPropertyShows();
        }, 3000);
    }

    // New method to sort properties
    sortProperties() {
        if (!this.properties || this.properties.length === 0) {
            console.log('[SORT] No properties to sort');
            return;
        }

        console.log('[SORT] Sorting properties by:', globalFilters.sortOrder);
        console.log('[SORT] Properties before sorting:', this.properties.length);
        
        // Get sorting function from options
        const sortOption = sortOptions[globalFilters.sortOrder] || sortOptions.default;
        console.log('[SORT] Using sort option:', sortOption.label);
        
        // Apply sorting
        this.properties.sort(sortOption.fn);
        
        console.log('[SORT] Properties after sorting:', this.properties.length);
        
        // Log first few properties to verify sorting
        if (this.properties.length > 0) {
            console.log('[SORT] First 3 properties after sorting:');
            this.properties.slice(0, 3).forEach((prop, index) => {
                console.log(`[SORT] ${index + 1}. ID: ${prop.id}, Price: ${prop.price}, Size: ${prop.propertySize}`);
            });
        }
    }

    // New method to create sorting dropdown
    createSortingDropdown(container) {
        console.log('[SORT DROPDOWN] Setting up existing sorting dropdown');
        
        // Find the existing sorting dropdown
        const sortDropdown = document.querySelector('.sort-dropdown');
        if (!sortDropdown) {
            console.log('[SORT DROPDOWN] Existing sort dropdown not found');
            return;
        }
        
        // Find the sort options
        const sortOptions = sortDropdown.querySelectorAll('.sort-option');
        console.log('[SORT DROPDOWN] Found', sortOptions.length, 'sort options');
        
        // Add click event listeners to each sort option
        sortOptions.forEach(option => {
            option.addEventListener('click', (e) => {
                e.preventDefault();
                e.stopPropagation();
                
                const newSortOrder = option.dataset.value;
                console.log('[SORT DROPDOWN] Sort option clicked:', newSortOrder);
                
                // Update the selected text
                const selectedText = document.querySelector('.custom-select[data-filter="sort"] .selected-text');
                if (selectedText) {
                    selectedText.textContent = option.querySelector('span').textContent;
                }
                
                // Update global filter
                globalFilters.sortOrder = newSortOrder;
                console.log('[SORT DROPDOWN] Updated globalFilters.sortOrder to:', globalFilters.sortOrder);
                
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
                        console.log('[SORT DROPDOWN] Clearing and recreating property cards');
                        // Clear existing property cards
                        propertiesGrid.innerHTML = '';
                        
                        // Create property cards with sorted properties
                        this.properties.forEach(property => {
                            this.createPropertyCard(property, propertiesGrid);
                        });
                        console.log('[SORT DROPDOWN] Recreated', this.properties.length, 'property cards');
                    } else {
                        console.log('[SORT DROPDOWN] Properties grid not found');
                    }
                } else {
                    console.log('[SORT DROPDOWN] Property list container not found');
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
                    console.log('[SORT DROPDOWN] Toggled dropdown visibility');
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
        
        console.log('[SORT DROPDOWN] Successfully set up sorting dropdown with', sortOptions.length, 'options');
    }

    updateFilters(newFilters) {
        console.log('[UPDATEFILTERS DEBUG] Called with:', newFilters);
        console.log('[UPDATEFILTERS DEBUG] Current globalFilters before update:', JSON.parse(JSON.stringify(globalFilters)));
        
        debug('Updating filters:', newFilters);

        // Show loading indicator
        console.log('[UPDATEFILTERS DEBUG] Showing global loader');
        if (window.showGlobalLoader) {
            window.showGlobalLoader();
        } else {
            console.log('[UPDATEFILTERS DEBUG] window.showGlobalLoader not found!');
        }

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
            console.log('[UPDATEFILTERS DEBUG] location changed by user → reset URL flags');
        }

        console.log('[UPDATEFILTERS DEBUG] globalFilters after update:', JSON.parse(JSON.stringify(globalFilters)));

        // Update URL parameters
        console.log('[UPDATEFILTERS DEBUG] Updating URL parameters');
        this.updateUrlWithFilters();
        
        // Load properties directly since this is the SearchByMap class
        console.log('[UPDATEFILTERS DEBUG] About to call debouncedLoadProperties');
        console.log('[UPDATEFILTERS DEBUG] this.debouncedLoadProperties exists:', typeof this.debouncedLoadProperties);
        
        this.debouncedLoadProperties(1, 'updateFilters')
            .then(() => {
                console.log('[UPDATEFILTERS DEBUG] Properties loaded successfully, hiding loader');
                // Hide loading indicator when properties are loaded
                if (window.hideGlobalLoader) {
                    window.hideGlobalLoader();
                } else {
                    console.log('[UPDATEFILTERS DEBUG] window.hideGlobalLoader not found!');
                }
            })
            .catch(error => {
                console.error('[UPDATEFILTERS DEBUG] Error loading properties:', error);
                // Hide loading indicator even if there's an error
                if (window.hideGlobalLoader) {
                    window.hideGlobalLoader();
                } else {
                    console.log('[UPDATEFILTERS DEBUG] window.hideGlobalLoader not found in error handler!');
                }
            });
    }

    // Helper method to load properties with proper loading indicator
    async loadPropertiesWithLoader(page = 1) {
        console.log('[LOADWITHLOADER DEBUG] Called with page:', page);
        
        // Show loading indicator
        if (window.showGlobalLoader) {
            console.log('[LOADWITHLOADER DEBUG] Showing global loader');
            window.showGlobalLoader();
        }

        try {
            await this.loadProperties(page);
            console.log('[LOADWITHLOADER DEBUG] Properties loaded successfully');
        } catch (error) {
            console.error('[LOADWITHLOADER DEBUG] Error loading properties:', error);
        } finally {
            // Hide loading indicator
            if (window.hideGlobalLoader) {
                console.log('[LOADWITHLOADER DEBUG] Hiding global loader');
                window.hideGlobalLoader();
            }
        }
    }

    showLoadingIndicator() {
        console.log('[LOADING] Showing indicator');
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
        
        console.log('[LOADING] Enhancing experience for long load time');
        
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
        console.log(`[LOADING] Updating to stage ${this.currentLoadingStage}`);
        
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
        console.log('[LOADING] Hiding indicator');
        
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
        
        // Log the updated URL for debugging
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

                this.map.on('moveend', () => {
                    console.log('[MOVEEND DEBUG] Moveend event triggered');
                    console.log('[MOVEEND DEBUG] this.isPropertyFocused:', this.isPropertyFocused);
                    
                    if (this.isPropertyFocused) {
                        console.log('[MOVEEND DEBUG] Property focused, skipping property reload');
                        return;
                    }
                    
                    // Prevent popup closing during property focus
                    if (this.preventPopupClose) {
                        console.log('[MOVEEND DEBUG] Popup close prevented during property focus');
                        return;
                    }
                    
                    console.log('[MOVEEND DEBUG] Property not focused, proceeding with reload');
                    if (isMapLoading) return;
                    if (mapMoveTimeout) clearTimeout(mapMoveTimeout);
                    mapMoveTimeout = setTimeout(async () => {
                        const bounds = this.map.getBounds();
                        const center = bounds.getCenter();
                        const citiesInView = [];
                        for (const [city, coords] of Object.entries(cityCoordinates)) {
                            const distance = this.calculateDistance(center.lat, center.lng, coords.lat, coords.lng);
                            if (distance <= 10) citiesInView.push(city);
                        }
                        if (!arraysEqual(citiesInView, lastVisibleCities)) {
                            lastVisibleCities = citiesInView.slice();
                            
                            // Reset URL flag on significant map movement to re-enable dynamic loading
                            if (this.locationSetFromUrl && citiesInView.length > 0) {
                                console.log('Map moved to new cities, re-enabling dynamic loading:', citiesInView);
                                this.locationSetFromUrl = false;
                                if (this.urlResetTimer) {
                                    clearTimeout(this.urlResetTimer);
                                    this.urlResetTimer = null;
                                }
                            }
                            
                            // Don't override location if it was set from URL
                            if (!this.locationSetFromUrl) {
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
                                // Update location filter UI
                                if (typeof this.updateCheckboxesFromFilters === 'function') {
                                    this.updateCheckboxesFromFilters(globalFilters);
                                } else if (window.searchByMap && typeof window.searchByMap.updateCheckboxesFromFilters === 'function') {
                                    window.searchByMap.updateCheckboxesFromFilters(globalFilters);
                                }
                                // Don't trigger API call on map movement - only update UI
                                console.log('[MAP MOVEMENT DEBUG] Map moved to new cities - only updating UI, no API call');
                                // Removed: await this.loadProperties(1);
                            }
                        } else {
                        }
                    }, 500);
                });
            }

        } catch (error) {
            console.error('Error setting up event listeners:', error);
        }
    }

    setupFilterControls() {
        try {
            debug('Setting up filter controls');
            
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

            // Location filter - ensure single selection
            const locationFilter = document.querySelector('.location-filter');
            if (locationFilter) {
                console.log('setupFilterControls - Location Debug:', {
                    locationSetFromUrl: this.locationSetFromUrl,
                    currentGlobalLocation: globalFilters.location,
                    willSetToMalaga: !this.locationSetFromUrl,
                    originalLocationParam: this.originalLocationParam
                });
                
                // Only set initial value to Málaga if location wasn't set from URL
                if (!this.locationSetFromUrl) {
                    locationFilter.value = 'Málaga';
                    globalFilters.location = 'Málaga';
                    
                    // Add initial city overlay
                    this.updateCityOverlays(Array.isArray(globalFilters.location) ? globalFilters.location : [globalFilters.location]);
                }
                
                locationFilter.addEventListener('change', (e) => {
                    console.log('[DROPDOWN DEBUG] Location dropdown changed:', e.target.value);
                    
                    // Only allow single location selection
                    const newLocation = e.target.value;
                    globalFilters.location = newLocation;
                    
                    console.log('[DROPDOWN DEBUG] Set globalFilters.location to:', globalFilters.location);
                    
                    // Update city overlay
                    this.updateCityOverlays(Array.isArray(globalFilters.location) ? globalFilters.location : [globalFilters.location]);
                    
                    // Only update URL, don't trigger API call
                    this.updateUrlWithFilters();
                    
                    // Don't call loadProperties here - wait for Search Properties button
                });
            }

            // Property type filter
            const propertyTypeFilter = document.querySelector('.property-type-filter');
            if (propertyTypeFilter) {
                propertyTypeFilter.addEventListener('change', (e) => {
                    console.log('[FILTER DEBUG] Property type filter changed:', e.target.value);
                    const value = e.target.value;
                    globalFilters.propertyType = value === 'any' ? '' : value;
                    this.updateUrlWithFilters();
                    // Removed: this.loadPropertiesWithLoader(1);
                    console.log('[FILTER DEBUG] Property type filter - only updated URL, no API call');
                });
            }

            // Price range filter
            const minPriceFilter = document.querySelector('.min-price-filter');
            const maxPriceFilter = document.querySelector('.max-price-filter');
            if (minPriceFilter) {
                minPriceFilter.addEventListener('change', (e) => {
                    console.log('[FILTER DEBUG] Min price filter changed:', e.target.value);
                    const value = e.target.value;
                    globalFilters.minPrice = value === 'any' ? 0 : parseInt(value);
                    this.updateUrlWithFilters();
                    // Removed: this.loadPropertiesWithLoader(1);
                    console.log('[FILTER DEBUG] Min price filter - only updated URL, no API call');
                });
            }
            if (maxPriceFilter) {
                maxPriceFilter.addEventListener('change', (e) => {
                    console.log('[FILTER DEBUG] Max price filter changed:', e.target.value);
                    const value = e.target.value;
                    globalFilters.maxPrice = value === 'any' ? 0 : parseInt(value);
                    this.updateUrlWithFilters();
                    // Removed: this.loadPropertiesWithLoader(1);
                    console.log('[FILTER DEBUG] Max price filter - only updated URL, no API call');
                });
            }

            // Size range filter - min size
            const minSizeFilter = document.querySelector('.min-size-filter');
            if (minSizeFilter) {
                minSizeFilter.addEventListener('change', (e) => {
                    console.log('[FILTER DEBUG] Min size filter changed:', e.target.value);
                    const value = e.target.value;
                    globalFilters.minSize = value === 'any' ? 0 : parseInt(value);
                    this.updateUrlWithFilters();
                    // Removed: this.loadProperties(1);
                    console.log('[FILTER DEBUG] Min size filter - only updated URL, no API call');
                });
            }
            
            // Size range filter - max size
            const maxSizeFilter = document.querySelector('.max-size-filter');
            if (maxSizeFilter) {
                maxSizeFilter.addEventListener('change', (e) => {
                    console.log('[FILTER DEBUG] Max size filter changed:', e.target.value);
                    const value = e.target.value;
                    globalFilters.maxSize = value === 'any' ? 0 : parseInt(value);
                    this.updateUrlWithFilters();
                    // Removed: this.loadProperties(1);
                    console.log('[FILTER DEBUG] Max size filter - only updated URL, no API call');
                });
            }

            // Bedrooms filter
            const bedroomsFilter = document.querySelector('.bedrooms-filter');
            if (bedroomsFilter) {
                bedroomsFilter.addEventListener('change', (e) => {
                    console.log('[FILTER DEBUG] Bedrooms filter changed:', e.target.value);
                    const value = e.target.value;
                    globalFilters.bedrooms = value === 'any' ? 0 : parseInt(value);
                    this.updateUrlWithFilters();
                    // Removed: this.loadProperties(1);
                    console.log('[FILTER DEBUG] Bedrooms filter - only updated URL, no API call');
                });
            }

            // Bathrooms filter
            const bathroomsFilter = document.querySelector('.bathrooms-filter');
            if (bathroomsFilter) {
                bathroomsFilter.addEventListener('change', (e) => {
                    console.log('[FILTER DEBUG] Bathrooms filter changed:', e.target.value);
                    const value = e.target.value;
                    globalFilters.bathrooms = value === 'any' ? 0 : parseInt(value);
                    this.updateUrlWithFilters();
                    // Removed: this.loadProperties(1);
                    console.log('[FILTER DEBUG] Bathrooms filter - only updated URL, no API call');
                });
            }

            // Features filter - handle checkboxes
            const featuresCheckboxes = document.querySelectorAll('input[name="features"]');
            if (featuresCheckboxes.length > 0) {
                featuresCheckboxes.forEach(checkbox => {
                    checkbox.addEventListener('change', (e) => {
                        console.log('[FILTER DEBUG] Features filter changed:', checkbox.value, checkbox.checked);
                        const selectedFeatures = Array.from(featuresCheckboxes)
                            .filter(cb => cb.checked)
                            .map(cb => cb.value); // Use the value directly as it should be the ParamName
                        
                        globalFilters.features = selectedFeatures.join(',');
                        this.updateUrlWithFilters();
                        // Removed: this.loadProperties(1);
                        console.log('[FILTER DEBUG] Features filter - only updated URL, no API call');
                    });
                });
            }

            // Min Built Size filter - handle checkboxes as single selection
            const minBuiltCheckboxes = document.querySelectorAll('input[name="min-built"]');
            if (minBuiltCheckboxes.length > 0) {
                minBuiltCheckboxes.forEach(checkbox => {
                    checkbox.addEventListener('change', (e) => {
                        console.log('[FILTER DEBUG] Min built size filter changed:', checkbox.value);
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
                        console.log('[FILTER DEBUG] Min built size filter - only updated URL, no API call');
                    });
                });
            }

            // Price To filter - handle checkboxes
            const maxPriceCheckboxes = document.querySelectorAll('input[name="max-price"]');
            debug('Price to checkboxes found:', maxPriceCheckboxes.length);
            if (maxPriceCheckboxes.length > 0) {
                maxPriceCheckboxes.forEach(checkbox => {
                    checkbox.addEventListener('change', (e) => {
                        console.log('[FILTER DEBUG] Max price filter changed:', checkbox.value);
                        
                        // Uncheck other price to checkboxes
                        maxPriceCheckboxes.forEach(cb => {
                            if (cb !== checkbox) {
                                cb.checked = false;
                            }
                        });
                        
                        const value = checkbox.value;
                        globalFilters.maxPrice = value === 'any' ? 0 : parseInt(value);
                        console.log('[FILTER DEBUG] Set maxPrice to:', globalFilters.maxPrice);
                        
                        // Update the selected text in the dropdown
                        const selectHeader = checkbox.closest('.custom-select')?.querySelector('.selected-text');
                        if (selectHeader) {
                            const label = checkbox.nextElementSibling?.querySelector('span');
                            selectHeader.textContent = label ? label.textContent : 'Choose price to';
                        }
                        
                        this.updateUrlWithFilters();
                        // Removed: this.loadProperties(1);
                        console.log('[FILTER DEBUG] Max price filter - only updated URL, no API call');
                    });
                });
            } else {
                console.warn('No price to checkboxes found with name="max-price"');
                // Try to find checkboxes with alternative naming
                const altMaxPriceCheckboxes = document.querySelectorAll('.custom-select[data-filter="max-price"] input[type="checkbox"]');
                debug('Alternative price to checkboxes found:', altMaxPriceCheckboxes.length);
                if (altMaxPriceCheckboxes.length > 0) {
                    altMaxPriceCheckboxes.forEach(checkbox => {
                        checkbox.addEventListener('change', (e) => {
                            debug('Alt price to checkbox changed:', checkbox.value);
                            
                            // Uncheck other price to checkboxes
                            altMaxPriceCheckboxes.forEach(cb => {
                                if (cb !== checkbox) {
                                    cb.checked = false;
                                }
                            });
                            
                            const value = checkbox.value;
                            globalFilters.maxPrice = value === 'any' ? 0 : parseInt(value);
                            debug('Set maxPrice to:', globalFilters.maxPrice);
                            
                            // Update the selected text in the dropdown
                            const selectHeader = checkbox.closest('.custom-select')?.querySelector('.selected-text');
                            if (selectHeader) {
                                const label = checkbox.nextElementSibling?.querySelector('span');
                                selectHeader.textContent = label ? label.textContent : 'Choose price to';
                            }
                            
                            this.updateUrlWithFilters();
                            // Removed: this.loadProperties(1);
                            console.log('[FILTER DEBUG] Alt max price filter - only updated URL, no API call');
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
                    console.log('[FILTER DEBUG] Quick filter changed:', filterType, '- only updated URL, no API call');
                });
            });

            // Sort filter - handle checkboxes
            const sortCheckboxes = document.querySelectorAll('input[name="sort"]');
            if (sortCheckboxes.length > 0) {
                debug('Found sort checkboxes:', sortCheckboxes.length);
                sortCheckboxes.forEach(checkbox => {
                    checkbox.addEventListener('change', (e) => {
                        debug('Sort checkbox changed:', checkbox.value);
                        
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
                console.log('[SETUP FILTERS] No sort checkboxes found with name="sort" - this is normal if sort dropdown is not present');
            }

            // Reset filters button
            const resetButton = document.querySelector('.clear-all-filters');
            if (resetButton) {
                resetButton.addEventListener('click', (e) => {
                    e.preventDefault();
                    debug('Clearing all filters');
                    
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

                    // Reset quick filter buttons
                    document.querySelectorAll('.quick-filter-button').forEach(button => {
                        button.classList.remove('active');
                    });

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

                    // Update URL only, don't trigger API call
                    this.updateUrlWithFilters();
                    console.log('[SETUP FILTERS DEBUG] Setting up filter controls - only updated URL, no API call');
                });
            }
        } catch (error) {
            console.error('Error setting up filter controls:', error);
        }
    }

    initializeFiltersFromUrl() {
        const urlParams = new URLSearchParams(window.location.search);
        
        console.log('URL Debug:', {
            fullUrl: window.location.href,
            search: window.location.search,
            hasLocation: urlParams.has('Location'),
            locationRaw: urlParams.get('Location'),
            allParams: Object.fromEntries(urlParams.entries())
        });
        
        console.log('Before processing - globalFilters.location:', globalFilters.location);

        // Location - ensure single selection
        console.log('Checking for Location param:', urlParams.has('Location'), urlParams.get('Location'));
        if (urlParams.has('Location')) {
            // Set flag that location came from URL
            this.locationSetFromUrl = true;
            this.originalLocationParam = urlParams.get('Location');
            
            const locationFilter = document.querySelector('.location-filter');
            console.log('Location filter element found:', !!locationFilter, locationFilter);
            
            // Always process location from URL, even if UI element isn't found
            const locationValue = urlParams.get('Location');
            
            // Parse location parameter to handle comma-separated values
            const locations = locationValue.split(',').map(loc => decodeURIComponent(loc.trim()));
            const mainLocation = locations[0]; // Use first location for UI display
            this.mainLocationForUI = mainLocation;
            
            // Set global filter to full array for API calls
            globalFilters.location = locations;
            
            console.log('URL Location processing:', {
                originalParam: this.originalLocationParam,
                parsedLocations: locations,
                mainLocation: mainLocation,
                globalFiltersLocation: globalFilters.location
            });
            
            console.log('After setting - globalFilters.location:', globalFilters.location);
            
            if (locationFilter) {
                // Set UI to show main location
                locationFilter.value = mainLocation;
            }
            
            // Check all corresponding checkboxes for all locations
            locations.forEach(loc => {
                const locationCheckbox = document.querySelector(`input[name="location"][value="${loc}"]`);
                if (locationCheckbox) {
                    locationCheckbox.checked = true;
                }
            });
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
        console.log('[DEBUG] About to call updateCityOverlays with globalFilters.location:', globalFilters.location);
        const locationsForOverlay = Array.isArray(globalFilters.location) ? globalFilters.location : [globalFilters.location];
        console.log('[DEBUG] Processed locations for overlay:', locationsForOverlay);
        this.updateCityOverlays(locationsForOverlay);

        // Reference filter
        if (urlParams.has('rsoref') || urlParams.has('reference')) {
            const referenceValue = urlParams.get('rsoref') || urlParams.get('reference');
            const referenceInput = document.getElementById('reference-input');
            if (referenceInput && referenceValue) {
                referenceInput.value = referenceValue;
                globalFilters.reference = referenceValue;
            }
        }

        // Quick filters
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
        console.log('[ADVANCED FILTERS DEBUG] Advanced filters changed - only updated URL, no API call');
    }

    initializeQuickFilters() {
        try {
            const quickFilters = document.querySelector('.quick-filters-section');
            if (!quickFilters) {
                console.warn('Quick filters section not found');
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
                    console.log('[QUICK FILTERS DEBUG] Clear all filters clicked - only updated URL, no API call');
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
            console.warn('Error initializing quick filters:', error);
            // Graceful degradation - don't let this stop the whole map from working
        }
    }

    formatPrice(price) {
        if (!price) return 'Price on request';

        // Convert to number if it's a string
        const numPrice = typeof price === 'string' ? parseInt(price.replace(/[^\d]/g, '')) : price;
        
        // Format the price with thousand separators
        return numPrice.toLocaleString('es-ES', {
            style: 'currency',
            currency: 'EUR',
            minimumFractionDigits: 0,
            maximumFractionDigits: 0
        });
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
        
        const imageUrl = property.image || 'data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAJYAAABkCAYAAABkW8nwAAADT0lEQVR4Xu3YQU7CQBSG0XGp7H8DrpCNa5eq/02wsjQx4QpC9c17OQmJ0unfb+bo9PV6vV78IUAYFIG1YNWozHvDClrAClaFQGF02LAKWsAKVoVAYXTYsApawApWhUBhdNiwClrAClaFQGF02LAKWsAKVoVAYXTYsApawApWhUBhdNiwClrAClYFwePx+Lher7/fx+PxOJ/Ph+l0Os1F3O/3r7Omy+UyXK/X6/CZsra/XWvZeF6/rP94/qM1/e/7/Ot+wSrgTZhms9nw4+1q7bgnCxez2exrzcVi8XXdcv0E5AlitVp9rpv3W87Pt46X+zn2/MVehnVk0O/WPs5tdGtbXnc4HIbj8TgcDofher3efq3b+Xa7/XrNL2HL9e12O6xWq2GxWAy73W5YLpfDdrud9z3fb7fbzTDn80fn73a7+eVlYO33+3lfz3uez/lfr9f5pbfdbo9sfHjNYR1G9O0Fx+PxDGGCNCFYLpc3GOv1+lwul8NmsxlWq9Xw1xdYp9NpnguWPM+r2+12eP5Tul6v77jSrfn4sF68ElgvBjVfbkKRbnM8Hm8T0m1Sw1mv13fPV/bFVXq+cnVzeZ5X18O+5ytX+m5+7/zFtubLX3uB9SJiy7DNbdKJpvssp/V6vTxDmVCdz+fheUwp44Qzoys/oa7n13KiOU8jXZ2S5/yEK/ub+8n+Jp7Zmwxr7Xcez7vdb8B6AdCEJZPp9Xo9j++5+ix3mzRXnqTZZwYp3S3jl0FJjrtdLWOYIc1+Jqoz7HStPM+wbTabO9Tp9DLeSfdaXveEMVP6dNF0w+xnhnb+Z4vbvvK5+f/5y7hXwfqJVH6Xplvk9yn5QZlhffcFMzaV0clnc9c8Y5ZBzYhm/DK26ULpZrnOrGy9Xs/rmzV1a8v6dL90yQxtnmeks9cM6YxpdrfcXf6tOhPzHGn282x/P3HmtWsAlnEUKMACq0igMNqOBaygBaxgVQgURocNq6AFrGBVCBRGhw2roAWsYFUIFEaHDaugBaxgVQgURocNq6AFrGBVCBRGhw2roAWsYFUIFEaHDaugBaxgVQgURocNq6AFrGBVCBRGhw2roAWsYFUIFEaHDaugBaxgVQgURof9AXTSRXwu84FQAAAAAElFTkSuQmCC';
    
    // Ensure property URL is properly constructed
    const propertyUrl = property.url || `/property/${property.reference}`;
    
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
        
        // Add click handler to highlight on map
        card.addEventListener('click', (e) => {
            console.log('[PROPERTY CLICK] Card clicked for property ID:', property.id);
            console.log('[PROPERTY CLICK] Click target:', e.target);
            console.log('[PROPERTY CLICK] Click target classes:', e.target.classList);
            
            // Don't trigger if clicking on the "View Details" link
            if (e.target.classList.contains('property-link') || 
                e.target.parentElement.classList.contains('property-link')) {
                console.log('[PROPERTY CLICK] Click was on property link, ignoring');
                return;
            }
            
            e.preventDefault();
            console.log('[PROPERTY CLICK] Calling highlightPropertyCard for ID:', property.id);
            
            // Highlight this property card
            this.highlightPropertyCard(property.id);
            
            console.log('[PROPERTY CLICK] Calling showPropertyOnMap for property:', property);
            // Show property on map
            this.showPropertyOnMap(property);
        });
        
        container.appendChild(card);
        return card;
    }

    showPropertyOnMap(property) {
        try {
            console.log('[SHOW PROPERTY] Starting showPropertyOnMap for property ID:', property.id);
            console.log('[SHOW PROPERTY] Property coordinates:', property.latitude, property.longitude);
            
            // Check if map is available
            if (!this.map) {
                console.log('[SHOW PROPERTY] Map not ready, storing in window for later');
                if (!window.pendingPropertyShows) {
                    window.pendingPropertyShows = [];
                }
                window.pendingPropertyShows.push(property);
                return;
            }
            
            if (!this.markers || this.markers.length === 0) {
                console.log('[SHOW PROPERTY] Map ready but no markers, storing in window for later');
                if (!window.pendingPropertyShows) {
                    window.pendingPropertyShows = [];
                }
                window.pendingPropertyShows.push(property);
                return;
            }
            
            console.log('[SHOW PROPERTY] Current map zoom level:', this.map.getZoom());
            console.log('[SHOW PROPERTY] Current map center:', this.map.getCenter());
            
            // Set property focus flag to prevent automatic reloading
            this.isPropertyFocused = true;
            console.log('[SHOW PROPERTY] Set isPropertyFocused to true');
            
            // Clear any existing focus timeout
            if (this.propertyFocusTimeout) {
                console.log('[SHOW PROPERTY] Clearing existing focus timeout');
                clearTimeout(this.propertyFocusTimeout);
            }
            
            // Set timeout to reset focus flag after property focus duration
            this.propertyFocusTimeout = setTimeout(() => {
                console.log('[SHOW PROPERTY] Focus timeout expired, property loading re-enabled');
                this.isPropertyFocused = false;
            }, this.propertyFocusDuration);
            
            // Prevent popup from closing during property focus
            this.preventPopupClose = true;
            setTimeout(() => {
                this.preventPopupClose = false;
            }, 2000); // Prevent closing for 2 seconds
            
            // Validate coordinates before proceeding
            const lat = parseFloat(property.latitude);
            const lng = parseFloat(property.longitude);
            
            if (isNaN(lat) || isNaN(lng)) {
                console.error('[SHOW PROPERTY] Invalid coordinates for property:', property);
                return;
            }
            
            console.log('[SHOW PROPERTY] Valid coordinates:', lat, lng);
            
            // Create LatLng object
            const propertyLatLng = L.latLng(lat, lng);
            
            console.log('[SHOW PROPERTY] Panning map to property location');
            
            // Close any existing popups first
            if (this.map) {
                this.map.closePopup();
                console.log('[SHOW PROPERTY] Closed any existing popups');
            }
            
            // Pan map to property location with smooth animation
            this.map.setView(propertyLatLng, 16, {
                animate: true,
                duration: 1.0
            });
            
            console.log('[SHOW PROPERTY] Looking for marker with property ID:', property.id);
            console.log('[SHOW PROPERTY] Total markers available:', this.markers.length);
            
            // Find marker for this property and highlight it
            let targetMarker = null;
            for (const marker of this.markers) {
                console.log('[SHOW PROPERTY] Checking marker property ID:', marker.propertyId, 'vs target:', property.id);
                if (marker.propertyId === property.id) {
                    targetMarker = marker;
                    console.log('[SHOW PROPERTY] Found target marker!');
                    break;
                }
            }
            
            if (targetMarker) {
                console.log('[SHOW PROPERTY] Target marker found, highlighting...');
                
                // Remove active class from all markers
                this.markers.forEach(marker => {
                    const markerElement = marker.getElement();
                    if (markerElement) {
                        markerElement.classList.remove('marker-active');
                    }
                });
                
                // Add active class to target marker
                const markerElement = targetMarker.getElement();
                if (markerElement) {
                    markerElement.classList.add('marker-active');
                    console.log('[SHOW PROPERTY] Added marker-active class to target marker');
                }
                
                // Add a temporary bounce effect to the marker
                this.addMarkerBounceEffect(targetMarker);
                console.log('[SHOW PROPERTY] Added bounce effect to marker');
                
                // Ensure marker is visible (in case it's in a cluster)
                if (this.markerCluster) {
                    console.log('[SHOW PROPERTY] Using marker cluster, zooming to show layer');
                    this.markerCluster.zoomToShowLayer(targetMarker, () => {
                        console.log('[SHOW PROPERTY] Marker cluster callback - marker is now visible');
                        // Callback when marker is visible - use retry mechanism
                        this.openPropertyPopupWithRetry(targetMarker, property, propertyLatLng);
                    });
                } else {
                    console.log('[SHOW PROPERTY] No marker cluster, opening popup with retry');
                    // If no clustering, open popup with retry mechanism
                    this.openPropertyPopupWithRetry(targetMarker, property, propertyLatLng);
                }
            } else {
                console.log('[SHOW PROPERTY] Target marker NOT found for property ID:', property.id);
                console.log('[SHOW PROPERTY] Available marker IDs:', this.markers.map(m => m.propertyId));
            }
        } catch (error) {
            console.error('[SHOW PROPERTY] Error showing property on map:', error);
        }
    }

    addMarkerBounceEffect(marker) {
        const markerElement = marker.getElement();
        if (markerElement) {
            // Add bounce animation
            markerElement.style.animation = 'markerBounce 0.6s ease-in-out';
            
            // Remove animation after it completes
            setTimeout(() => {
                markerElement.style.animation = '';
            }, 600);
        }
    }

    openPropertyPopupWithRetry(marker, property, latlng, retryCount = 0) {
        console.log('[OPEN POPUP WITH RETRY] Attempt', retryCount + 1, 'for property:', property.id);
        
        // Maximum retry attempts
        const maxRetries = 3;
        
        // Check if marker is ready before attempting to open popup
        if (!this.isMarkerReady(marker)) {
            console.log('[OPEN POPUP WITH RETRY] Marker not ready, waiting...');
            if (retryCount < maxRetries) {
                setTimeout(() => {
                    this.openPropertyPopupWithRetry(marker, property, latlng, retryCount + 1);
                }, 100);
                return;
            }
        }
        
        // Try to open popup
        this.openPropertyPopup(marker, property, latlng);
        
        // Check if popup opened successfully after a delay
        setTimeout(() => {
            const popup = document.querySelector('.leaflet-popup');
            if (!popup && retryCount < maxRetries) {
                console.log('[OPEN POPUP WITH RETRY] Popup not found, retrying...');
                // Retry with exponential backoff
                setTimeout(() => {
                    this.openPropertyPopupWithRetry(marker, property, latlng, retryCount + 1);
                }, 200 * Math.pow(2, retryCount)); // 200ms, 400ms, 800ms
            } else if (popup) {
                console.log('[OPEN POPUP WITH RETRY] Popup opened successfully on attempt', retryCount + 1);
            } else {
                console.log('[OPEN POPUP WITH RETRY] Failed to open popup after', maxRetries, 'attempts, using fallback');
                this.openFallbackPopup(property, latlng);
            }
        }, 200);
    }

    isMarkerReady(marker) {
        if (!marker) return false;
        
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
    }

    openPropertyPopup(marker, property, latlng) {
        console.log('[OPEN POPUP] Starting popup opening for property:', property.id);
        
        try {
            // First, try to open the marker's popup
            if (marker && marker.getPopup()) {
                console.log('[OPEN POPUP] Marker has popup, opening it');
                marker.openPopup();
                
                // Check if popup actually opened and stays open
                setTimeout(() => {
                    const popup = document.querySelector('.leaflet-popup');
                    if (popup) {
                        console.log('[OPEN POPUP] Popup opened successfully via marker');
                        this.ensurePopupVisibility(popup);
                        
                        // Add event listener to prevent popup from closing during property focus
                        const closeButton = popup.querySelector('.leaflet-popup-close-button');
                        if (closeButton) {
                            closeButton.addEventListener('click', (e) => {
                                if (this.preventPopupClose) {
                                    e.preventDefault();
                                    e.stopPropagation();
                                    console.log('[OPEN POPUP] Prevented popup close during property focus');
                                    return false;
                                }
                            });
                        }
                        
                        // Double-check after a bit more time to ensure it stays open
                        setTimeout(() => {
                            const popupStillThere = document.querySelector('.leaflet-popup');
                            if (!popupStillThere) {
                                console.log('[OPEN POPUP] Popup closed unexpectedly, trying fallback');
                                this.openFallbackPopup(property, latlng);
                            } else {
                                console.log('[OPEN POPUP] Popup is stable and open');
                            }
                        }, 500);
                    } else {
                        console.log('[OPEN POPUP] Marker popup failed, trying fallback');
                        this.openFallbackPopup(property, latlng);
                    }
                }, 50); // Reduced delay for faster response
            } else {
                console.log('[OPEN POPUP] Marker has no popup, creating one');
                const popupContent = this.createPropertyPopup(property);
                marker.bindPopup(popupContent, {
                    offset: L.point(0, -150),
                    className: 'property-popup',
                    maxWidth: 300,
                    minWidth: 200,
                    autoClose: false
                }).openPopup();
                
                setTimeout(() => {
                    const popup = document.querySelector('.leaflet-popup');
                    if (popup) {
                        console.log('[OPEN POPUP] Created and opened popup successfully');
                        this.ensurePopupVisibility(popup);
                    } else {
                        console.log('[OPEN POPUP] Created popup failed, trying fallback');
                        this.openFallbackPopup(property, latlng);
                    }
                }, 50); // Reduced delay for faster response
            }
        } catch (error) {
            console.error('[OPEN POPUP] Error opening marker popup:', error);
            this.openFallbackPopup(property, latlng);
        }
    }

    openFallbackPopup(property, latlng) {
        console.log('[FALLBACK POPUP] Opening fallback popup for property:', property.id);
        try {
            const popupContent = this.createPropertyPopup(property);
            const popup = L.popup({
                offset: L.point(0, -150),
                className: 'property-popup',
                maxWidth: 300,
                minWidth: 200,
                closeButton: true,
                autoClose: false
            })
            .setLatLng(latlng)
            .setContent(popupContent)
            .openOn(this.map);
            
            console.log('[FALLBACK POPUP] Fallback popup opened successfully');
            
            // Ensure popup is visible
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
                                console.log('[FALLBACK POPUP] Prevented popup close during property focus');
                                return false;
                            }
                        });
                    }
                }
            }, 50);
        } catch (error) {
            console.error('[FALLBACK POPUP] Error opening fallback popup:', error);
        }
    }

    ensurePopupVisibility(popupElement) {
        console.log('[ENSURE VISIBILITY] Ensuring popup visibility');
        
        // Force popup to be visible
        popupElement.style.zIndex = '9999';
        popupElement.style.display = 'block';
        popupElement.style.visibility = 'visible';
        popupElement.style.opacity = '1';
        popupElement.style.pointerEvents = 'auto';
        
        // Get popup and map dimensions
        const popupRect = popupElement.getBoundingClientRect();
        const mapContainer = this.map.getContainer();
        const mapRect = mapContainer.getBoundingClientRect();
        
        console.log('[ENSURE VISIBILITY] Popup position:', {
            popupTop: popupRect.top,
            popupLeft: popupRect.left,
            mapTop: mapRect.top,
            mapLeft: mapRect.left,
            mapWidth: mapRect.width,
            mapHeight: mapRect.height
        });
        
        // Check if popup is within map bounds
        const isWithinBounds = (
            popupRect.left >= mapRect.left &&
            popupRect.right <= mapRect.right &&
            popupRect.top >= mapRect.top &&
            popupRect.bottom <= mapRect.bottom
        );
        
        if (!isWithinBounds) {
            console.log('[ENSURE VISIBILITY] Popup outside map bounds, repositioning');
            
            // Calculate optimal position within map bounds
            const padding = 20;
            let newTop = popupRect.top;
            let newLeft = popupRect.left;
            
            // Adjust vertical position
            if (popupRect.top < mapRect.top) {
                newTop = mapRect.top + padding;
            } else if (popupRect.bottom > mapRect.bottom) {
                newTop = mapRect.bottom - popupRect.height - padding;
            }
            
            // Adjust horizontal position
            if (popupRect.left < mapRect.left) {
                newLeft = mapRect.left + padding;
            } else if (popupRect.right > mapRect.right) {
                newLeft = mapRect.right - popupRect.width - padding;
            }
            
            // Apply new position relative to map container
            const relativeTop = Math.max(padding, Math.min(newTop - mapRect.top, mapRect.height - popupRect.height - padding));
            const relativeLeft = Math.max(padding, Math.min(newLeft - mapRect.left, mapRect.width - popupRect.width - padding));
            
            popupElement.style.position = 'absolute';
            popupElement.style.top = relativeTop + 'px';
            popupElement.style.left = relativeLeft + 'px';
            popupElement.style.transform = 'none';
            popupElement.style.margin = '0';
            
            console.log('[ENSURE VISIBILITY] Repositioned popup to:', { relativeTop, relativeLeft });
        }
        
        // Ensure popup is above other elements
        popupElement.style.zIndex = '9999';
    }

    processPendingPropertyShows() {
        // Check window storage first
        if (window.pendingPropertyShows && window.pendingPropertyShows.length > 0) {
            console.log('[PENDING SHOWS] Found', window.pendingPropertyShows.length, 'pending shows in window');
            
            // Check if map is ready
            if (!this.map) {
                console.log('[PENDING SHOWS] Map not ready yet, will retry later');
                return false;
            }
            
            if (!this.markers || this.markers.length === 0) {
                console.log('[PENDING SHOWS] Map exists but no markers yet, will retry later');
                return false;
            }
            
            // Process the most recent one
            const latestProperty = window.pendingPropertyShows[window.pendingPropertyShows.length - 1];
            console.log('[PENDING SHOWS] Showing latest property:', latestProperty.id);
            
            // Clear window storage
            window.pendingPropertyShows = [];
            
            // Show the property
            setTimeout(() => {
                this.showPropertyOnMap(latestProperty);
            }, 100);
            
            return true;
        } else {
            console.log('[PENDING SHOWS] No pending property shows to process');
            return true;
        }
    }



    highlightPropertyCard(propertyId) {
        console.log('[HIGHLIGHT CARD] Starting highlightPropertyCard for ID:', propertyId);
        
        // Remove active class from all property cards
        const allCards = document.querySelectorAll('.property-card');
        console.log('[HIGHLIGHT CARD] Found', allCards.length, 'total property cards');
        
        allCards.forEach(card => {
            card.classList.remove('active');
        });
        
        // Add active class to the corresponding property card
        const targetCard = document.querySelector(`.property-card[data-property-id="${propertyId}"]`);
            targetCard.classList.add('active');
            
            
            // Find the property-list-container
            const propertyListContainer = document.querySelector('.property-list-container');
            if (propertyListContainer) {
                console.log('[HIGHLIGHT CARD] Found property-list-container, scrolling within it');
                
                // First scroll the card into view
                targetCard.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start',
                    inline: 'nearest'
                });
                
                // Add a small additional scroll to show more space above the card
                setTimeout(() => {
                    // Calculate the card's position relative to the container
                    const containerRect = propertyListContainer.getBoundingClientRect();
                    const cardRect = targetCard.getBoundingClientRect();
                    const additionalOffset = 20; // 10px additional space above
                    
                    // Calculate how much to scroll within the container
                    const scrollOffset = cardRect.top - containerRect.top - additionalOffset;
                    
                    // Scroll the container
                    propertyListContainer.scrollTop += scrollOffset;
                    
                    console.log('[HIGHLIGHT CARD] Scrolled property-list-container by:', scrollOffset);
                }, 100);
        } else {
            console.log('[HIGHLIGHT CARD] Target card NOT found for ID:', propertyId);
            console.log('[HIGHLIGHT CARD] Available card IDs:', Array.from(allCards).map(card => card.dataset.propertyId));
        }
    }

    clearAllHighlights() {
        // Remove active class from all property cards
        document.querySelectorAll('.property-card').forEach(card => {
            card.classList.remove('active');
        });
        
        // Remove active class from all markers
        this.markers.forEach(marker => {
            const markerElement = marker.getElement();
            if (markerElement) {
                markerElement.classList.remove('marker-active');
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
        console.log('[ZOOM CHANGE DEBUG] handleZoomChange called');
        console.log('[ZOOM CHANGE DEBUG] this.isPropertyFocused:', this.isPropertyFocused);
        
        // Don't reload properties if a property is currently focused
        if (this.isPropertyFocused) {
            console.log('[ZOOM CHANGE DEBUG] Property focused, skipping zoom-based property reload');
            return;
        }
        
        const currentZoom = this.map.getZoom();
        const previousLimit = getPropertyLimitForZoom(this.lastZoom);
        const currentLimit = getPropertyLimitForZoom(currentZoom);
        
        console.log(`[ZOOM CHANGE] From ${this.lastZoom} (limit: ${previousLimit}) to ${currentZoom} (limit: ${currentLimit})`);
        
        // Update zoom indicator
        this.updateZoomIndicator(currentZoom, currentLimit);
        
        // Only reload if the limit has changed significantly or crossing zero threshold
        if (currentLimit !== previousLimit) {
            console.log(`[ZOOM CHANGE] Property limit changed, reloading properties...`);
            this.debouncedLoadPropertiesForZoom();
        }
        
        this.lastZoom = currentZoom;
    }

    // Update zoom level indicator
    updateZoomIndicator(zoomLevel, propertyLimit) {
        let indicator = document.getElementById('zoom-indicator');
        if (!indicator) {
            this.createZoomIndicator();
            indicator = document.getElementById('zoom-indicator');
        }
        
        const strategy = ZOOM_STRATEGY[Math.floor(zoomLevel)] || ZOOM_STRATEGY[20];
        const roundedZoom = Math.floor(zoomLevel);
        
        // Calculate zoom progress (zoom 1-20, with properties starting at zoom 10)
        const minZoom = 1;
        const maxZoom = 20;
        const propertiesStartZoom = 10;
        const zoomProgress = Math.max(0, Math.min(100, ((roundedZoom - minZoom) / (maxZoom - minZoom)) * 100));
        
        // Determine status and messaging
        let status, statusColor, statusIcon, actionHint;
        
        if (propertyLimit === 0) {
            status = 'limited';
            statusColor = '#ff6b6b';
            statusIcon = '🔍';
            actionHint = roundedZoom < propertiesStartZoom ? '+ Zoom in' : '+ Move map';
        } else if (propertyLimit === null) {
            status = 'unlimited';
            statusColor = '#51cf66';
            statusIcon = '✨';
            actionHint = '- Zoom out';
        } else {
            status = 'partial';
            statusColor = '#EA682F';
            statusIcon = '📍';
            // Check if user can get more properties by zooming in
            const nextZoomLimit = getPropertyLimitForZoom(roundedZoom + 1);
            if (nextZoomLimit && nextZoomLimit > propertyLimit) {
                actionHint = '+ Zoom in';
            } else if (propertyLimit > 50) {
                actionHint = '- Zoom out';
            } else {
                actionHint = '↕ Zoom';
            }
        }
        
        // Update the indicator content
        indicator.querySelector('.zoom-level-value').textContent = roundedZoom;
        indicator.querySelector('.property-count').textContent = 
            propertyLimit === 0 ? '0 properties' : 
            propertyLimit === null ? 'All properties' : 
            `${propertyLimit} properties`;
        
        indicator.querySelector('.status-icon').textContent = statusIcon;
        indicator.querySelector('.action-hint').textContent = actionHint;
        
        // Set progress bar width - full when unlimited properties, otherwise based on zoom
        const progressWidth = propertyLimit === null ? 100 : zoomProgress;
        indicator.querySelector('.progress-fill').style.width = `${progressWidth}%`;
        indicator.querySelector('.progress-fill').style.backgroundColor = statusColor;
        indicator.querySelector('.property-count').style.color = statusColor;
        
        // Update status classes
        indicator.className = `zoom-indicator-widget ${status}`;
        
        // Add pulsing animation for limited state
        if (status === 'limited') {
            indicator.classList.add('pulse-animation');
        } else {
            indicator.classList.remove('pulse-animation');
        }
    }

    createZoomIndicator() {
        const indicator = document.createElement('div');
        indicator.id = 'zoom-indicator';
        indicator.className = 'zoom-indicator-widget';
        
        indicator.innerHTML = `
            <div class="zoom-compact-header">
                <span class="status-icon">🔍</span>
                <span class="zoom-level-value">14</span>
            </div>
            <div class="property-count">0 properties</div>
            <div class="zoom-progress-section">
                <div class="progress-bar">
                    <div class="progress-fill"></div>
                </div>
                <div class="action-hint">+ Zoom in</div>
            </div>
        `;
        
        // Add styles for the zoom indicator
        this.addZoomIndicatorStyles();
        
        // Position the indicator
        const mapContainer = document.getElementById('map');
        if (mapContainer) {
            mapContainer.appendChild(indicator);
        } else {
            document.body.appendChild(indicator);
        }
    }

    addZoomIndicatorStyles() {
        const styleId = 'zoom-indicator-styles';
        if (document.getElementById(styleId)) return;
        
        const style = document.createElement('style');
        style.id = styleId;
        style.textContent = `
            .zoom-indicator-widget {
                position: absolute;
                top: 15px;
                right: 15px;
                background: rgba(255, 255, 255, 0.95);
                backdrop-filter: blur(10px);
                border-radius: 8px;
                box-shadow: 0 4px 16px rgba(0, 0, 0, 0.1);
                border: 1px solid rgba(255, 255, 255, 0.2);
                padding: 8px 10px;
                font-family: "Onest", -apple-system, BlinkMacSystemFont, sans-serif;
                z-index: 1000;
                pointer-events: none;
                width: 140px;
                transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
                transform: translateY(0);
            }
            
            .zoom-indicator-widget.pulse-animation {
                animation: pulseGlow 2s ease-in-out infinite;
            }
            
            @keyframes pulseGlow {
                0%, 100% { 
                    box-shadow: 0 4px 16px rgba(0, 0, 0, 0.1);
                    transform: translateY(0);
                }
                50% { 
                    box-shadow: 0 4px 16px rgba(255, 107, 107, 0.3);
                    transform: translateY(-1px);
                }
            }
            
            .zoom-compact-header {
                display: flex;
                justify-content: space-between;
                align-items: center;
                margin-bottom: 4px;
            }
            
            .status-icon {
                font-size: 14px;
                line-height: 1;
            }
            
            .zoom-level-value {
                color: #EA682F;
                font-weight: 700;
                font-size: 14px;
            }
            
            .property-count {
                font-size: 11px;
                font-weight: 600;
                color: #EA682F;
                margin-bottom: 4px;
                text-align: center;
            }
            
            .zoom-progress-section {
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: 6px;
            }
            
            .progress-bar {
                flex: 1;
                height: 3px;
                background: rgba(0, 0, 0, 0.1);
                border-radius: 2px;
                overflow: hidden;
            }
            
            .progress-fill {
                height: 100%;
                background: #EA682F;
                border-radius: 2px;
                transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
                width: 0%;
            }
            
            .action-hint {
                font-size: 9px;
                font-weight: 600;
                color: #666;
                white-space: nowrap;
                opacity: 0.8;
            }
            
            /* Responsive adjustments */
            @media (max-width: 768px) {
                .zoom-indicator-widget {
                    top: 10px;
                    right: 10px;
                    width: 130px;
                    padding: 6px 8px;
                }
                
                .zoom-compact-header {
                    margin-bottom: 3px;
                }
                
                .property-count {
                    font-size: 10px;
                    margin-bottom: 3px;
                }
                
                .progress-bar {
                    height: 2px;
                }
                
                .action-hint {
                    font-size: 8px;
                }
            }
            
            /* Dark theme support */
            @media (prefers-color-scheme: dark) {
                .zoom-indicator-widget {
                    background: rgba(30, 30, 30, 0.95);
                    border: 1px solid rgba(255, 255, 255, 0.1);
                }
                
                .zoom-level-value {
                    color: #EA682F;
                }
                
                .property-count {
                    color: #EA682F;
                }
                
                .progress-bar {
                    background: rgba(255, 255, 255, 0.1);
                }
                
                .zoom-compact-header {
                    border-bottom: none;
                }
            }
        `;
        
        document.head.appendChild(style);
    }

    showZoomOnboardingTooltip() {
        // Check if user has seen the onboarding before
        const hasSeenOnboarding = localStorage.getItem('zoom-onboarding-seen');
        if (hasSeenOnboarding) return;
        
        // Create onboarding tooltip
        setTimeout(() => {
            const tooltip = document.createElement('div');
            tooltip.id = 'zoom-onboarding-tooltip';
            tooltip.className = 'zoom-onboarding-tooltip';
            
            tooltip.innerHTML = `
                <div class="onboarding-content">
                    <div class="onboarding-header">
                        <span class="onboarding-icon">💡</span>
                        <h3>Smart Property Loading</h3>
                        <button class="close-onboarding" aria-label="Close">&times;</button>
                    </div>
                    <div class="onboarding-body">
                        <p>This map uses intelligent zoom-based loading to protect performance:</p>
                        <ul>
                            <li><strong>🔍 Zoom in</strong> to see more properties in detail</li>
                            <li><strong>🔍 Zoom out</strong> to reduce properties and see broader areas</li>
                            <li><strong>📍 Move around</strong> to explore different locations</li>
                        </ul>
                        <p class="tip">The indicator above shows your current zoom level and property limit!</p>
                    </div>
                    <div class="onboarding-footer">
                        <button class="onboarding-btn primary" onclick="this.closest('.zoom-onboarding-tooltip').remove(); localStorage.setItem('zoom-onboarding-seen', 'true');">
                            Got it! 👍
                        </button>
                        <button class="onboarding-btn secondary" onclick="this.closest('.zoom-onboarding-tooltip').remove(); localStorage.setItem('zoom-onboarding-seen', 'true');">
                            Don't show again
                        </button>
                    </div>
                </div>
            `;
            
            // Add onboarding styles
            this.addOnboardingStyles();
            
            // Position tooltip
            const mapContainer = document.getElementById('map');
            if (mapContainer) {
                mapContainer.appendChild(tooltip);
            } else {
                document.body.appendChild(tooltip);
            }
            
            // Add event listeners
            const closeBtn = tooltip.querySelector('.close-onboarding');
            closeBtn.addEventListener('click', () => {
                tooltip.remove();
                localStorage.setItem('zoom-onboarding-seen', 'true');
            });
            
            // Auto-hide after 10 seconds
            setTimeout(() => {
                if (tooltip.parentNode) {
                    tooltip.remove();
                    localStorage.setItem('zoom-onboarding-seen', 'true');
                }
            }, 10000);
            
        }, 2000); // Show after 2 seconds
    }
    
    addOnboardingStyles() {
        const styleId = 'zoom-onboarding-styles';
        if (document.getElementById(styleId)) return;
        
        const style = document.createElement('style');
        style.id = styleId;
        style.textContent = `
            .zoom-onboarding-tooltip {
                position: absolute;
                top: 50%;
                left: 50%;
                transform: translate(-50%, -50%);
                background: rgba(255, 255, 255, 0.98);
                backdrop-filter: blur(15px);
                border-radius: 16px;
                box-shadow: 0 20px 60px rgba(0, 0, 0, 0.2);
                border: 1px solid rgba(255, 255, 255, 0.3);
                max-width: 420px;
                width: 90%;
                z-index: 10000;
                animation: slideInScale 0.4s cubic-bezier(0.4, 0, 0.2, 1);
                font-family: "Onest", -apple-system, BlinkMacSystemFont, sans-serif;
            }
            
            @keyframes slideInScale {
                0% {
                    opacity: 0;
                    transform: translate(-50%, -50%) scale(0.9);
                }
                100% {
                    opacity: 1;
                    transform: translate(-50%, -50%) scale(1);
                }
            }
            
            .onboarding-content {
                padding: 24px;
            }
            
            .onboarding-header {
                display: flex;
                align-items: flex-start;
                gap: 12px;
                margin-bottom: 16px;
                position: relative;
            }
            
            .onboarding-icon {
                font-size: 24px;
                line-height: 1;
                margin-top: 2px;
            }
            
            .onboarding-header h3 {
                margin: 0;
                font-size: 18px;
                font-weight: 700;
                color: #333;
                flex: 1;
            }
            
            .close-onboarding {
                background: none;
                border: none;
                font-size: 24px;
                color: #666;
                cursor: pointer;
                padding: 0;
                width: 24px;
                height: 24px;
                display: flex;
                align-items: center;
                justify-content: center;
                border-radius: 50%;
                transition: all 0.2s ease;
            }
            
            .close-onboarding:hover {
                background: rgba(0, 0, 0, 0.1);
                color: #333;
            }
            
            .onboarding-body {
                margin-bottom: 20px;
            }
            
            .onboarding-body p {
                margin: 0 0 12px 0;
                color: #555;
                font-size: 14px;
                line-height: 1.5;
            }
            
            .onboarding-body ul {
                margin: 12px 0;
                padding-left: 20px;
                color: #555;
                font-size: 14px;
                line-height: 1.6;
            }
            
            .onboarding-body li {
                margin-bottom: 6px;
            }
            
            .tip {
                background: rgba(234, 104, 47, 0.1);
                padding: 10px 12px;
                border-radius: 8px;
                border-left: 3px solid #EA682F;
                margin: 12px 0 0 0 !important;
                font-size: 13px !important;
                color: #EA682F !important;
                font-weight: 500;
            }
            
            .onboarding-footer {
                display: flex;
                gap: 8px;
                justify-content: flex-end;
            }
            
            .onboarding-btn {
                padding: 8px 16px;
                border-radius: 8px;
                border: none;
                font-size: 13px;
                font-weight: 600;
                cursor: pointer;
                transition: all 0.2s ease;
                font-family: inherit;
            }
            
            .onboarding-btn.primary {
                background: #EA682F;
                color: white;
            }
            
            .onboarding-btn.primary:hover {
                background: #d45b2a;
                transform: translateY(-1px);
            }
            
            .onboarding-btn.secondary {
                background: rgba(0, 0, 0, 0.05);
                color: #666;
            }
            
            .onboarding-btn.secondary:hover {
                background: rgba(0, 0, 0, 0.1);
                color: #333;
            }
            
            /* Mobile responsive */
            @media (max-width: 768px) {
                .zoom-onboarding-tooltip {
                    width: 95%;
                    max-width: none;
                    top: 50%;
                }
                
                .onboarding-content {
                    padding: 20px;
                }
                
                .onboarding-header h3 {
                    font-size: 16px;
                }
                
                .onboarding-footer {
                    flex-direction: column;
                }
                
                .onboarding-btn {
                    width: 100%;
                    padding: 12px;
                }
            }
            
            /* Dark theme support */
            @media (prefers-color-scheme: dark) {
                .zoom-onboarding-tooltip {
                    background: rgba(30, 30, 30, 0.98);
                    border: 1px solid rgba(255, 255, 255, 0.1);
                }
                
                .onboarding-header h3 {
                    color: #f8f9fa;
                }
                
                .onboarding-body p,
                .onboarding-body li {
                    color: #adb5bd;
                }
                
                .close-onboarding {
                    color: #adb5bd;
                }
                
                .close-onboarding:hover {
                    background: rgba(255, 255, 255, 0.1);
                    color: #f8f9fa;
                }
                
                .onboarding-btn.secondary {
                    background: rgba(255, 255, 255, 0.1);
                    color: #adb5bd;
                }
                
                .onboarding-btn.secondary:hover {
                    background: rgba(255, 255, 255, 0.2);
                    color: #f8f9fa;
                }
            }
        `;
        
        document.head.appendChild(style);
    }

    // Debounced property loading for zoom changes
    debouncedLoadPropertiesForZoom() {
        console.log('[ZOOM LOAD DEBUG] debouncedLoadPropertiesForZoom called');
        console.log('[ZOOM LOAD DEBUG] this.isPropertyFocused:', this.isPropertyFocused);
        
        // Don't load properties for zoom if a property is currently focused
        if (this.isPropertyFocused) {
            console.log('[ZOOM LOAD DEBUG] Property focused, skipping zoom-based property loading');
            return;
        }
        
        clearTimeout(this.zoomDebounceTimer);
        this.zoomDebounceTimer = setTimeout(() => {
            this.loadProperties(1);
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
            console.log('Skipping automatic location update - location was set from URL');
            // Still update overlays but use main location for UI display
            const displayLocation = this.mainLocationForUI || (Array.isArray(globalFilters.location) ? globalFilters.location[0] : globalFilters.location);
            this.updateCityOverlays([displayLocation]);
            
            // Auto-reset the flag after 15 seconds to re-enable map movement functionality
            if (!this.urlResetTimer) {
                this.urlResetTimer = setTimeout(() => {
                    console.log('Auto-enabling map movement functionality after timeout');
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
            debug('Initializing price to filter');
            const maxPriceCheckboxes = document.querySelectorAll('input[name="max-price"]');
            debug('Found price to checkboxes:', maxPriceCheckboxes.length);
            
            // Set up event handlers
            maxPriceCheckboxes.forEach(checkbox => {
                checkbox.addEventListener('change', (e) => {
                    const value = checkbox.value;
                    debug('Price to changed to:', value);
                    
                    // Uncheck other checkboxes
                    maxPriceCheckboxes.forEach(cb => {
                        if (cb !== checkbox) {
                            cb.checked = false;
                        }
                    });
                    
                    // Update the filter
                    globalFilters.maxPrice = value === 'any' ? 0 : parseInt(value);
                    
                    // Update the selected text in the dropdown
                    const selectHeader = checkbox.closest('.custom-select')?.querySelector('.selected-text');
                    if (selectHeader) {
                        const label = checkbox.nextElementSibling?.querySelector('span');
                        selectHeader.textContent = label ? label.textContent : 'Choose price to';
                    }
                    
                    // Update URL only, don't trigger API call
                    this.updateUrlWithFilters();
                    console.log('[MAX PRICE DEBUG] Max price changed to:', globalFilters.maxPrice, '- only updated URL, no API call');
                });
            });
            
            // Load initial value from URL
            const urlParams = new URLSearchParams(window.location.search);
            if (urlParams.has('PMax')) {
                const maxPrice = urlParams.get('PMax');
                debug('Setting initial price to from URL:', maxPrice);
                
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
            console.error('Error initializing price to filter:', error);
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
        // Load initial filters from URL
        this.loadFiltersFromUrl();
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
        console.log('[PROPERTYFILTERS DEBUG] updateFilters called with:', newFilters);
        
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
        
        console.log('[PROPERTYFILTERS DEBUG] Only updated globalFilters and URL, no API call triggered');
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
        console.log('[CHECKBOX DEBUG] Found location checkboxes:', locationCheckboxes.length);
        
        locationCheckboxes.forEach(checkbox => {
            checkbox.addEventListener('change', (e) => {
                console.log('[CHECKBOX DEBUG] Location checkbox changed:', {
                    checkboxId: checkbox.id,
                    checkboxValue: checkbox.value,
                    isChecked: checkbox.checked,
                    event: e
                });
                
                // Reset the URL flag when user manually changes location
                if (window.searchByMap) {
                    window.searchByMap.locationSetFromUrl = false;
                    if (window.searchByMap.urlResetTimer) {
                        clearTimeout(window.searchByMap.urlResetTimer);
                        window.searchByMap.urlResetTimer = null;
                    }
                }
                
                if (checkbox.id === 'location-all') {
                    console.log('[CHECKBOX DEBUG] "All" checkbox selected');
                    const isChecked = checkbox.checked;
                    locationCheckboxes.forEach(cb => {
                        if (cb.id !== 'location-all') {
                            cb.checked = isChecked;
                        }
                    });
                    console.log('[CHECKBOX DEBUG] Setting location to Málaga - only updating globalFilters and URL');
                    // Update global filters only, don't trigger API call
                    if (window.searchByMap) {
                        globalFilters.location = 'Málaga';
                        window.searchByMap.updateUrlWithFilters();
                    } else {
                        console.error('[CHECKBOX DEBUG] window.searchByMap not found!');
                    }
                } else {
                    console.log('[CHECKBOX DEBUG] Specific location checkbox selected:', checkbox.value);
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
                    console.log('[CHECKBOX DEBUG] Setting location to:', checkbox.value, '- only updating globalFilters and URL');
                    // Update global filters only, don't trigger API call
                    if (window.searchByMap) {
                        globalFilters.location = checkbox.value;
                        window.searchByMap.updateUrlWithFilters();
                    } else {
                        console.error('[CHECKBOX DEBUG] window.searchByMap not found!');
                    }
                }
                this.updateSelectedText('location');
                console.log('[CHECKBOX DEBUG] Location checkbox change complete');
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
                        console.log('[FILTER DEBUG] Property type changed to:', selectedTypes, '- only updated globalFilters and URL');
                    }
                }
                this.updateSelectedText('property_type');
            });
        });

        // Price checkboxes
        const priceCheckboxes = document.querySelectorAll('input[name="price"]');

        priceCheckboxes.forEach(checkbox => {
            checkbox.addEventListener('change', (e) => {
                if (checkbox.id === 'price-all') {
                    const isChecked = checkbox.checked;
                    priceCheckboxes.forEach(cb => {
                        if (cb.id !== 'price-all') {
                            cb.checked = isChecked;
                        }
                    });
                } else {
                    const allCheckbox = document.getElementById('price-all');
                    if (allCheckbox) {
                        allCheckbox.checked = false;
                    }
                }
                this.updateSelectedText('price');
                // Update global filters only, don't trigger API call
                if (window.searchByMap) {
                    globalFilters.minPrice = parseInt(checkbox.value.split('-')[0]);
                    globalFilters.maxPrice = parseInt(checkbox.value.split('-')[1]);
                    window.searchByMap.updateUrlWithFilters();
                    console.log('[FILTER DEBUG] Price changed to:', checkbox.value, '- only updated globalFilters and URL');
                }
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
                        console.log('[FILTER DEBUG] Bedrooms changed to: 0 - only updated globalFilters and URL');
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
                        console.log('[FILTER DEBUG] Bedrooms changed to:', selectedBedrooms, '- only updated globalFilters and URL');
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
                        console.log('[FILTER DEBUG] Bathrooms changed to: [] - only updated globalFilters and URL');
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
                        console.log('[FILTER DEBUG] Bathrooms changed to:', selectedBathrooms, '- only updated globalFilters and URL');
                    }
                }
                this.updateSelectedText('bathrooms');
            });
        });

        // Search Properties Button - This is the ONLY place that should trigger API calls
        const searchButton = document.querySelector('.search-properties-button');
        if (searchButton) {
            searchButton.addEventListener('click', (e) => {
                e.preventDefault();
                console.log('[SEARCH BUTTON DEBUG] Search Properties button clicked - triggering API call');
                
                // Get reference value from input and update global filters
                const referenceInput = document.getElementById('reference-input');
                if (referenceInput) {
                    const referenceValue = referenceInput.value.trim();
                    if (typeof globalFilters !== 'undefined') {
                        globalFilters.reference = referenceValue;
                    }
                    console.log('[SEARCH BUTTON DEBUG] Reference value:', referenceValue);
                }
                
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
                    console.error('[SEARCH BUTTON DEBUG] No loadProperties method found!');
                    if (window.hideGlobalLoader) {
                        window.hideGlobalLoader();
                    }
                }
            });
        } else {
            console.warn('[SEARCH BUTTON DEBUG] Search Properties button not found!');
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
            console.log('[INIT] Initialization already in progress, skipping');
            return;
        }
        
        if (window.searchByMap && window.searchByMap.initialized) {
            console.log('[INIT] Map already initialized, skipping');
            return;
        }
        
        window.mapInitializationInProgress = true;
        console.log('[INIT] Starting map initialization...');
        
        // On first load, if no PMin in URL, add it
        const urlParams = new URLSearchParams(window.location.search);
        if (!urlParams.has('PMin')) {
            urlParams.set('PMin', '250000');
            const newUrl = `${window.location.pathname}?${urlParams.toString()}`;
            window.history.replaceState({}, '', newUrl);
        }
        
        // Initialize only if not already initialized
        if (!window.searchByMap) {
            console.log('[INIT] Creating new SearchByMap instance');
            window.searchByMap = new SearchByMap();
            // Initialize SearchByMap first
            await window.searchByMap.initialize();
            // Then initialize PropertyFilters
            const propertyFilters = new PropertyFilters();
            propertyFilters.init();
        }
        
        console.log('[INIT] Map initialization completed successfully');
    } catch (error) {
        console.error('[INIT] Error initializing map:', error);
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

// Helper function to format price with commas
function formatPrice(price) {
    return price.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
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
    console.log(`[BOUNDARY] Attempting to fetch boundary for: ${cityName}`);
    
    try {
        // 1. Search for the city with multiple approaches
        let searchData = [];
        
        // Try city search first
        let searchUrl = `https://nominatim.openstreetmap.org/search?city=${encodeURIComponent(cityName)}&country=Spain&format=jsonv2&limit=5`;
        let searchRes = await fetch(searchUrl);
        searchData = await searchRes.json();
        
        // If no results, try general search
        if (!searchData || searchData.length === 0) {
            console.log(`[BOUNDARY] City search failed, trying general search for: ${cityName}`);
            searchUrl = `https://nominatim.openstreetmap.org/search?q=${encodeURIComponent(cityName + ', Spain')}&format=jsonv2&limit=5`;
            searchRes = await fetch(searchUrl);
            searchData = await searchRes.json();
        }
        
        if (!searchData || searchData.length === 0) {
            console.log(`[BOUNDARY] No results found for: ${cityName}`);
            return;
        }
        
        console.log(`[BOUNDARY] Found ${searchData.length} results for: ${cityName}`, searchData);
        
        // Look for a relation (administrative boundary) first, then way, then node
        let selectedResult = searchData.find(result => result.osm_type === 'relation') ||
                           searchData.find(result => result.osm_type === 'way') ||
                           searchData[0];
        
        if (!selectedResult) {
            console.log(`[BOUNDARY] No suitable result found for: ${cityName}`);
            return;
        }
        
        console.log(`[BOUNDARY] Selected result for ${cityName}:`, selectedResult);
        
        // 2. Fetch the boundary GeoJSON
        const osmId = selectedResult.osm_id;
        const osmType = selectedResult.osm_type === 'relation' ? 'R' : 
                       selectedResult.osm_type === 'way' ? 'W' : 'N';
        
        const lookupUrl = `https://nominatim.openstreetmap.org/lookup?osm_ids=${osmType}${osmId}&format=jsonv2&polygon_geojson=1`;
        console.log(`[BOUNDARY] Fetching boundary from: ${lookupUrl}`);
        
        const lookupRes = await fetch(lookupUrl);
        const lookupData = await lookupRes.json();
        
        if (!lookupData || !lookupData[0] || !lookupData[0].geojson) {
            console.log(`[BOUNDARY] No boundary data found for: ${cityName}`);
            return;
        }
        
        console.log(`[BOUNDARY] Successfully fetched boundary for: ${cityName}`, lookupData[0]);
        
        // 3. Draw on the map
        const boundary = L.geoJSON(lookupData[0].geojson, {
            style: {
                color: '#EA682F', // orange outline
                weight: 3,
                fillColor: '#EA682F',
                fillOpacity: 0.15
            }
        }).addTo(map);
        
        console.log(`[BOUNDARY] Successfully drew boundary for: ${cityName}`);
        return boundary;
        
    } catch (error) {
        console.error(`[BOUNDARY] Error fetching boundary for ${cityName}:`, error);
    }
}

// Global function to safely reinitialize the map
window.reinitializeMap = function() {
    console.log('[GLOBAL] Reinitializing map...');
    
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
            console.log('[GLOBAL] Map reinitialized successfully');
        }).catch((error) => {
            console.error('[GLOBAL] Failed to reinitialize map:', error);
        });
        
    } catch (error) {
        console.error('[GLOBAL] Error during map reinitialization:', error);
    }
};

// Global function for image map area clicks
window.selectLocationFromMap = function(event, locationName) {
    console.log('[IMAGE MAP] Location selected from image map:', locationName);
    
    if (event) {
        event.preventDefault();
    }
    
    // Check if the location exists in our coordinates
    if (!cityCoordinates[locationName]) {
        console.error('[IMAGE MAP] Location not found in coordinates:', locationName);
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
            console.log('[IMAGE MAP] Checkbox updated for:', locationName);
        } else {
            console.warn('[IMAGE MAP] Checkbox not found for location:', locationName);
        }
        
        // Update global filters
        if (typeof globalFilters !== 'undefined') {
            globalFilters.location = locationName;
            console.log('[IMAGE MAP] Global filters updated with location:', locationName);
        }
        
        // Update the dropdown display
        const locationDropdown = document.querySelector('.location-filter');
        if (locationDropdown) {
            locationDropdown.value = locationName;
        }
        
        // Update selected text in the custom dropdown
        const customSelect = document.querySelector('.custom-select');
        if (customSelect) {
            const selectedText = customSelect.querySelector('.selected-text');
            if (selectedText) {
                selectedText.textContent = locationName;
                selectedText.setAttribute('data-count', '1');
            }
        }
        
        // Update the map and reload properties if SearchByMap instance exists
        if (window.searchByMap) {
            // Center the map on the selected location
            const coords = cityCoordinates[locationName];
            if (coords && window.searchByMap.map) {
                window.searchByMap.map.setView([coords.lat, coords.lng], 14);
            }
            
            // Update filters only, don't trigger API call
            if (typeof window.searchByMap.updateUrlWithFilters === 'function') {
                window.searchByMap.updateUrlWithFilters();
            }
            console.log('[IMAGE MAP DEBUG] Location changed to:', locationName, '- only updated URL, no API call');
            
            // Update URL to reflect the change
            if (typeof window.searchByMap.updateUrlWithFilters === 'function') {
                window.searchByMap.updateUrlWithFilters();
            }
            
            // Update the selected text display
            if (typeof window.searchByMap.updateSelectedText === 'function') {
                window.searchByMap.updateSelectedText('location');
            }
        }
        
        console.log('[IMAGE MAP] Location selection complete for:', locationName);
        
    } catch (error) {
        console.error('[IMAGE MAP] Error selecting location from map:', error);
    }
};

// Global functions for map overlays (if they don't exist)
window.showOverlay = window.showOverlay || function(overlayId) {
    console.log('[OVERLAY] Showing overlay:', overlayId);
    // You can add custom overlay functionality here if needed
};

window.hideOverlay = window.hideOverlay || function() {
    console.log('[OVERLAY] Hiding overlay');
    // You can add custom overlay functionality here if needed
};

// Global function to reset onboarding (for testing/development)
window.resetZoomOnboarding = function() {
    localStorage.removeItem('zoom-onboarding-seen');
    console.log('[ONBOARDING] Reset complete. Reload the page to see the onboarding again.');
};

// Demo function to test the enhanced loading experience
window.testEnhancedLoading = function() {
    if (window.searchByMap) {
        console.log('🧪 Testing enhanced loading experience...');
        window.searchByMap.showLoadingIndicator();
        
        // Auto-hide after 45 seconds to demonstrate all stages
        setTimeout(() => {
            window.searchByMap.hideLoadingIndicator();
            console.log('🧪 Enhanced loading test completed');
        }, 45000);
    } else {
        console.log('❌ SearchByMap instance not found');
    }
};
