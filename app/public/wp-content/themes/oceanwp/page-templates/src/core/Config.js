/**
 * Configuration and Constants for Property Search System
 * Centralizes all configuration values for better maintainability
 */

export const CONFIG = {
    // API Configuration with Performance Optimizations
    API: {
        BASE_URL: 'https://solvistaproperty.com/wp-json/resales/v1',
        ENDPOINTS: {
            PROPERTIES: '/map-properties'
        },
        // Performance-optimized timeouts
        TIMEOUT: 15000, // 15 seconds (increased from 10s)
        RETRY_ATTEMPTS: 2, // Reduced from 3 to fail faster
        RETRY_DELAY: 2000, // Increased to 2s for better server recovery
        
        // New performance features
        PROGRESSIVE_TIMEOUT: 8000, // Show partial results after 8s
        CACHE_FIRST_TIMEOUT: 3000, // Try cache for 3s before hitting API
        FALLBACK_ENABLED: true, // Enable fallback strategies
        CONCURRENT_REQUESTS: 3, // Max concurrent API requests
        
        // Circuit breaker pattern
        CIRCUIT_BREAKER: {
            FAILURE_THRESHOLD: 3, // Failures before opening circuit
            RECOVERY_TIMEOUT: 30000, // 30s before trying again
            SUCCESS_THRESHOLD: 2 // Successes needed to close circuit
        }
    },

    // Map Configuration
    MAP: {
        DEFAULT_CENTER: [36.7213, -4.4217], // Costa del Sol
        DEFAULT_ZOOM: 14,
        MIN_ZOOM: 11,
        MAX_ZOOM: 17,
        TILE_LAYER: 'https://{s}.tile.openstreetmap.fr/hot/{z}/{x}/{y}.png',
        ATTRIBUTION: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors',
        CLUSTER_DISTANCE: 50,
        CLUSTER_MAX_ZOOM: 16,
        
        // Movement optimization settings
        MOVEMENT_THRESHOLD: 0.01, // Minimum movement in degrees to trigger city detection
        CITY_DETECTION_DEBOUNCE: 2000, // 2 seconds debounce for city detection
        MIN_ZOOM_FOR_CITIES: 9, // Minimum zoom level for city detection
        SIGNIFICANT_ZOOM_CHANGE: 1 // Minimum zoom change to trigger city detection
    },

    // City Coordinates
    CITIES: {
        'Málaga': { lat: 36.7213, lng: -4.4217 },
        'Marbella': { lat: 36.5101, lng: -4.8824 },
        'Estepona': { lat: 36.4182, lng: -5.1456 },
        'Fuengirola': { lat: 36.5394, lng: -4.6245 },
        'Mijas': { lat: 36.5956, lng: -4.6378 },
        'Benalmadena': { lat: 36.5982, lng: -5.5148 },
        'Torremolinos': { lat: 36.6177, lng: -4.5005 },
        'Antequera': { lat: 37.0196, lng: -4.5599 },
        'Ronda': { lat: 36.7465, lng: -5.1651 },
        'Sotogrande': { lat: 36.2814, lng: -5.2714 },
        'Casares': { lat: 36.3494, lng: -5.3250 },
        'Benahavis': { lat: 36.5126, lng: -5.0463 }
    },

    // Filter Configuration
    FILTERS: {
        DEFAULT_VALUES: {
            location: 'Málaga',
            propertyType: '',
            minPrice: 250000,
            maxPrice: 0,
            minSize: 0,
            maxSize: 0,
            bedrooms: 0,
            bathrooms: 0,
            beach: false,
            golf: false,
            exclusive: false,
            modern: false,
            new: false,
            seaview: false,
            investment: false,
            minBuilt: 0,
            features: '',
            sortOrder: 'default',
            advanced: {}
        },
        
        QUICK_FILTER_MAPPING: {
            'new-development': '1Category15',
            'frontline-beach': '1Setting1',
            'frontline-golf': '1Setting2',
            'exclusive-offers': '1Category8',
            'modern': '1Category14'
        },

        FEATURE_MAPPING: {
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
            'Communal Pool': '1Pool1',
            'Private Pool': '1Pool2',
            'Indoor Pool': '1Pool3',
            'Heated Pool': '1Pool4',
            'Room For Pool': '1Pool5',
            'Childrens Pool': '1Pool6'
        }
    },

    // Sorting Configuration
    SORTING: {
        OPTIONS: {
            'default': { 
                label: 'Default', 
                fn: (a, b) => 0 
            },
            'price-asc': { 
                label: 'Price (Low to High)', 
                fn: (a, b) => parseInt(a.price || 0) - parseInt(b.price || 0) 
            },
            'price-desc': { 
                label: 'Price (High to Low)', 
                fn: (a, b) => parseInt(b.price || 0) - parseInt(a.price || 0) 
            },
            'size-asc': { 
                label: 'Size (Small to Large)', 
                fn: (a, b) => parseInt(a.propertySize || 0) - parseInt(b.propertySize || 0) 
            },
            'size-desc': { 
                label: 'Size (Large to Small)', 
                fn: (a, b) => parseInt(b.propertySize || 0) - parseInt(a.propertySize || 0) 
            },
            'newest': { 
                label: 'Newest First', 
                fn: (a, b) => new Date(b.dateAdded || 0) - new Date(a.dateAdded || 0) 
            }
        }
    },

    // UI Configuration
    UI: {
        ITEMS_PER_PAGE: 10,
        INITIAL_LOAD_LIMIT: 50, // Limit initial property load to 50 for performance
        ZOOM_THRESHOLD_FOR_FULL_LOAD: 14, // Zoom level required to load all properties
        DEBOUNCE_DELAY: 300,
        MAP_MOVE_DELAY: 500,
        URL_RESET_TIMEOUT: 15000, // 15 seconds
        CITY_DETECTION_RADIUS: 10, // km
        
        LOADING_MESSAGES: {
            PROPERTIES: 'Loading Properties...',
            FILTERS: 'Applying Filters...',
            MAP: 'Loading Map...',
            PARTIAL_LOAD: 'Showing first 50 properties. Zoom in for more.',
            ZOOM_FOR_MORE: 'Zoom in to see more properties in this area'
        },

        CSS_CLASSES: {
            LOADING: 'property-loading',
            ERROR: 'property-error',
            ACTIVE: 'active',
            SELECTED: 'selected'
        }
    },

    // Loading Configuration
    LOADING: {
        DEFAULT_MESSAGE: 'Loading...',
        MESSAGES: {
            PROPERTIES: 'Loading Properties...',
            FILTERS: 'Applying Filters...',
            MAP: 'Loading Map...',
            INITIALIZATION: 'Initializing...'
        },
        TIMEOUT: 30000, // 30 seconds
        SHOW_PROGRESS: true
    },

    // Performance Configuration
    PERFORMANCE: {
        CACHE_TTL: 300000, // 5 minutes
        MAX_CACHE_SIZE: 100,
        BATCH_SIZE: 20,
        VIRTUAL_SCROLL_THRESHOLD: 50
    },

    // Development Configuration
    DEBUG: {
        ENABLED: true,
        LOG_LEVEL: 'info', // 'debug', 'info', 'warn', 'error'
        LOG_CATEGORIES: {
            API: true,
            MAP: true,
            FILTERS: true,
            UI: true,
            PERFORMANCE: true
        }
    }
};

// Validation schemas for configuration
export const VALIDATION_SCHEMAS = {
    COORDINATES: {
        lat: { min: -90, max: 90 },
        lng: { min: -180, max: 180 }
    },
    
    PRICE: {
        min: 0,
        max: 50000000 // 50M EUR
    },
    
    SIZE: {
        min: 0,
        max: 10000 // 10,000 sqm
    },
    
    ROOMS: {
        min: 0,
        max: 20
    }
};

// Helper functions for configuration
export const ConfigHelpers = {
    /**
     * Get city coordinates by name
     */
    getCityCoordinates(cityName) {
        return CONFIG.CITIES[cityName] || CONFIG.MAP.DEFAULT_CENTER;
    },

    /**
     * Get sort function by key
     */
    getSortFunction(sortKey) {
        const sortOption = CONFIG.SORTING.OPTIONS[sortKey];
        return sortOption ? sortOption.fn : CONFIG.SORTING.OPTIONS.default.fn;
    },

    /**
     * Get API endpoint URL
     */
    getApiUrl(endpoint) {
        return CONFIG.API.BASE_URL + CONFIG.API.ENDPOINTS[endpoint];
    },

    /**
     * Check if debug logging is enabled for category
     */
    isDebugEnabled(category) {
        return CONFIG.DEBUG.ENABLED && CONFIG.DEBUG.LOG_CATEGORIES[category];
    },

    /**
     * Validate coordinates
     */
    validateCoordinates(lat, lng) {
        const latNum = parseFloat(lat);
        const lngNum = parseFloat(lng);
        
        return !isNaN(latNum) && !isNaN(lngNum) &&
               latNum >= VALIDATION_SCHEMAS.COORDINATES.lat.min &&
               latNum <= VALIDATION_SCHEMAS.COORDINATES.lat.max &&
               lngNum >= VALIDATION_SCHEMAS.COORDINATES.lng.min &&
               lngNum <= VALIDATION_SCHEMAS.COORDINATES.lng.max;
    },

    /**
     * Validate price range
     */
    validatePrice(price) {
        const priceNum = parseFloat(price);
        return !isNaN(priceNum) && 
               priceNum >= VALIDATION_SCHEMAS.PRICE.min &&
               priceNum <= VALIDATION_SCHEMAS.PRICE.max;
    }
};

export default CONFIG; 