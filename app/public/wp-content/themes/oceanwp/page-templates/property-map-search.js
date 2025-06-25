/**
 * Property Map Search - Modern Modular Implementation
 * 
 * This file replaces the old monolithic implementation with the new modular system.
 * It maintains 100% backward compatibility while providing enhanced performance and maintainability.
 * 
 * The old implementation has been preserved as test_property-map-search.js for reference.
 * 
 * VERSION: 2025-06-25-12:45 - FIXED DUPLICATE EVENT SUBSCRIPTION BUG
 */

// Global state
let propertySearchApp = null;
let searchByMap = null;
let globalFilters = {};
let sortOptions = {};
let cityCoordinates = {};
let quickFilterMapping = {};
let featureMap = {};

// Add initialization flag to prevent multiple runs
let systemInitialized = false;

// Module references (will be loaded dynamically)
let PropertySearchApp = null;
let CONFIG = null;
let LoadingManager = null;
let UIInteractionManager = null;

// Add CSS for city boundaries and performance messaging
const cityBoundaryCSS = `
    /* City boundary styling */
    .city-selected {
        filter: grayscale(20%);
        transition: filter 0.3s ease;
    }
    
    .city-selected .leaflet-tile {
        filter: contrast(1.1) brightness(0.95);
    }
    
    /* Performance messaging */
    .performance-message {
        background: #f0f8ff;
        border: 1px solid #EA682F;
        border-radius: 4px;
        padding: 12px;
        margin-bottom: 15px;
        color: #333;
        font-size: 14px;
        display: flex;
        align-items: center;
        gap: 8px;
        animation: slideIn 0.3s ease-out;
    }
    
    .performance-icon {
        font-size: 18px;
        flex-shrink: 0;
    }
    
    .performance-content {
        flex: 1;
    }
    
    .performance-help {
        color: #666;
    }
    
    @keyframes slideIn {
        from {
            transform: translateY(-10px);
            opacity: 0;
        }
        to {
            transform: translateY(0);
            opacity: 1;
        }
    }
    
    .property-stats {
        font-size: 14px;
        color: #666;
        margin-bottom: 10px;
        padding: 8px;
        background: #f8f9fa;
        border-radius: 4px;
    }
    
    /* Zoom guidance overlay */
    .zoom-guidance {
        position: absolute;
        top: 10px;
        right: 10px;
        background: rgba(255, 255, 255, 0.95);
        padding: 10px;
        border-radius: 6px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        font-size: 12px;
        max-width: 200px;
        z-index: 1000;
        border-left: 3px solid #EA682F;
    }
    
    /* Property message container */
    .property-message-container {
        position: relative;
        z-index: 10;
    }
    
    /* No properties message */
    .no-properties-message {
        text-align: center;
        padding: 40px 20px;
        color: #666;
    }
    
    .no-properties-message i {
        font-size: 48px;
        color: #ccc;
        margin-bottom: 20px;
    }
    
    .no-properties-message h3 {
        margin: 0 0 10px 0;
        color: #333;
    }
    
    .no-properties-message p {
        margin: 0;
        font-size: 14px;
    }
`;

/**
 * Load required modules dynamically
 */
async function loadModules() {
    try {
        console.log('📦 Loading required modules...');
        
        // Load all required modules dynamically
        const [
            PropertySearchAppModule,
            ConfigModule,
            LoadingManagerModule,
            UIInteractionManagerModule
        ] = await Promise.all([
            import('./src/core/PropertySearchApp.js'),
            import('./src/core/Config.js'),
            import('./src/components/LoadingManager.js'),
            import('./src/components/UIInteractionManager.js')
        ]);
        
        // Extract the exported classes/objects
        PropertySearchApp = PropertySearchAppModule.PropertySearchApp;
        CONFIG = ConfigModule.CONFIG;
        LoadingManager = LoadingManagerModule.LoadingManager;
        UIInteractionManager = UIInteractionManagerModule.UIInteractionManager;
        
        console.log('✅ All modules loaded successfully');
        return true;
    } catch (error) {
        console.error('❌ Failed to load modules:', error);
        return false;
    }
}

/**
 * Ensure map container exists and is properly configured
 */
function ensureMapContainer() {
    console.log('📍 ensureMapContainer: Starting container creation/verification...');
    
    let mapContainer = document.getElementById('map');
    if (mapContainer) {
        console.log('📍 Map container already exists:', {
            id: mapContainer.id,
            tagName: mapContainer.tagName,
            offsetWidth: mapContainer.offsetWidth,
            offsetHeight: mapContainer.offsetHeight,
            display: getComputedStyle(mapContainer).display,
            position: getComputedStyle(mapContainer).position,
            inDOM: document.contains(mapContainer)
        });
        
        // Ensure existing container has proper dimensions and styles
        if (!mapContainer.offsetWidth || !mapContainer.offsetHeight) {
            console.log('📍 Container needs dimension fixes...');
            mapContainer.style.cssText = `
                width: 100%;
                height: 400px;
                margin: 20px auto;
                max-width: 1200px;
                border: 1px solid #ddd;
                border-radius: 8px;
                position: relative;
                overflow: hidden;
                background-color: #f5f5f5;
                display: block;
                visibility: visible;
                z-index: 10;
                box-sizing: border-box;
            `;
            
            // Force layout calculation
            mapContainer.offsetHeight;
            console.log('📍 Container dimensions after fix:', {
                offsetWidth: mapContainer.offsetWidth,
                offsetHeight: mapContainer.offsetHeight
            });
        }
        
        return mapContainer;
    }
    
    console.log('📍 Creating new map container...');
    mapContainer = document.createElement('div');
    mapContainer.id = 'map';
    
    // Set comprehensive styles to prevent layout issues
    mapContainer.style.cssText = `
        width: 100%;
        height: 400px;
        margin: 20px 0;
        border: 1px solid #ddd;
        border-radius: 4px;
        position: relative;
        overflow: hidden;
        background-color: #f5f5f5;
        display: block;
        visibility: visible;
        z-index: 1;
        min-width: 200px;
        min-height: 200px;
    `;
    
    // Try to find the best place to insert the container
    const insertionTargets = [
        '.property-filters',
        '.filters', 
        '.search-filters',
        '.property-search',
        '.content',
        '.main-content',
        '#main',
        'main',
        'body'
    ];
    
    let inserted = false;
    for (const selector of insertionTargets) {
        const target = document.querySelector(selector);
        if (target) {
            console.log(`📍 Inserting map container after: ${selector}`);
            
            if (selector === 'body') {
                // Insert at the beginning of body for better visibility
                target.insertBefore(mapContainer, target.firstChild);
            } else {
                // Insert after the target element
                target.parentNode.insertBefore(mapContainer, target.nextSibling);
            }
            
            inserted = true;
            break;
        }
    }
    
    if (!inserted) {
        console.log('📍 No suitable insertion point found, appending to body');
        document.body.appendChild(mapContainer);
    }
    
    // Force layout calculation
    mapContainer.offsetHeight;
    
    // Verify the container was properly inserted and has dimensions
    const verification = document.getElementById('map');
    if (!verification) {
        console.error('📍 Failed to create map container - not found in DOM');
        return null;
    }
    
    console.log('📍 Map container created successfully:', {
        id: verification.id,
        offsetWidth: verification.offsetWidth,
        offsetHeight: verification.offsetHeight,
        parentElement: verification.parentElement?.tagName,
        computedDisplay: getComputedStyle(verification).display,
        computedPosition: getComputedStyle(verification).position,
        inDOM: document.contains(verification)
    });
    
    // Add a small delay to ensure styles are applied
    setTimeout(() => {
        if (verification.offsetWidth === 0 || verification.offsetHeight === 0) {
            console.warn('📍 Container still has zero dimensions after creation, forcing styles...');
            verification.style.width = '100%';
            verification.style.height = '400px';
            verification.style.display = 'block';
            verification.style.position = 'relative';
        }
    }, 50);
    
    return verification;
}

/**
 * Initialize the new modular system
 */
async function initializeModernSystem() {
    try {
        // Prevent multiple initializations
        if (systemInitialized) {
            console.log('🔄 System already initialized, skipping...');
            return true;
        }
        
        console.log('🚀 Initializing Modern Property Search System...');
        console.log('🔍 Debug: Checking if document is ready:', document.readyState);
        
        // Ensure map container exists BEFORE initializing modules
        console.log('🔍 Debug: Ensuring map container exists...');
        const containerResult = ensureMapContainer();
        
        // Wait for container to be ready
        let mapContainer = document.getElementById('map');
        if (mapContainer) {
            console.log('✅ Map container ready for initialization');
        }
        
        // Load all required modules
        console.log('🔍 Debug: Loading modules...');
        await loadModules();
        console.log('🔍 Debug: Modules loaded successfully');
        
        // Create the main application instance
        console.log('🔍 Debug: Creating PropertySearchApp instance...');
        propertySearchApp = new PropertySearchApp(CONFIG);
        console.log('🔍 Debug: PropertySearchApp instance created');
        
        // Initialize the application
        console.log('🔍 Debug: About to call propertySearchApp.initialize()');
        await propertySearchApp.initialize();
        console.log('🔍 Debug: propertySearchApp.initialize() completed successfully');
        
        // Set up backward compatibility references
        setupBackwardCompatibility();
        console.log('🔍 Debug: Backward compatibility setup completed');
        
        // Mark as initialized
        systemInitialized = true;
        
        console.log('✅ Modern Property Search System initialized successfully!');
        
        return true;
    } catch (error) {
        console.error('❌ Failed to initialize modern system:', error);
        console.log('🔍 Debug: Error details:', error.message, error.stack);
        console.log('🔄 Falling back to legacy system...');
        
        // If modern system fails, fall back to legacy
        await loadLegacySystem();
        return false;
    }
}

/**
 * Set up backward compatibility references
 */
function setupBackwardCompatibility() {
    // Update global variables with config values
    globalFilters = { ...CONFIG.FILTERS.DEFAULT_VALUES };
    sortOptions = { ...CONFIG.SORTING.OPTIONS };
    cityCoordinates = { ...CONFIG.CITIES };
    quickFilterMapping = { ...CONFIG.FILTERS.QUICK_FILTER_MAPPING };
    featureMap = { ...CONFIG.FILTERS.FEATURE_MAPPING };
    
    // Create backward-compatible searchByMap object
    searchByMap = {
        // State properties
        config: propertySearchApp.config,
        properties: [],
        currentPage: 1,
        totalPages: 1,
        isLoading: false,
        initialized: true,
        
        // Core methods with modern implementation
        async initialize() {
            return await propertySearchApp.initialize();
        },
        
        async loadProperties(page = 1) {
            try {
                await propertySearchApp.loadProperties(page);
                const state = propertySearchApp.getState();
                this.properties = state.properties;
                this.currentPage = state.currentPage;
                this.totalPages = state.totalPages;
                this.isLoading = state.loading;
                return this.properties;
            } catch (error) {
                console.error('Error loading properties:', error);
                return [];
            }
        },
        
        updateFilters(newFilters) {
            // Update global filters for backward compatibility
            Object.assign(globalFilters, newFilters);
            
            // Update modern system
            return propertySearchApp.updateFilters(newFilters);
        },
        
        async debouncedLoadProperties(page = 1, source = 'legacy') {
            console.log(`[LEGACY COMPAT] debouncedLoadProperties called from ${source}`);
            return await this.loadProperties(page);
        },
        
        formatPrice(price) {
            if (!price || price === 0) return 'Price on request';
            return price.toLocaleString('es-ES', {
                style: 'currency',
                currency: 'EUR',
                minimumFractionDigits: 0
            });
        },
        
        calculateDistance(lat1, lon1, lat2, lon2) {
            const R = 6371; // Radius of Earth in kilometers
            const dLat = (lat2 - lat1) * Math.PI / 180;
            const dLon = (lon2 - lon1) * Math.PI / 180;
            const a = Math.sin(dLat/2) * Math.sin(dLat/2) +
                    Math.cos(lat1 * Math.PI / 180) * Math.cos(lat2 * Math.PI / 180) *
                    Math.sin(dLon/2) * Math.sin(dLon/2);
            const c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1-a));
            return R * c;
        },
        
        showLoadingIndicator() {
            const loadingManager = propertySearchApp.getModule('loadingManager');
            if (loadingManager) {
                loadingManager.startOperation('legacy', 'Loading...');
            }
        },
        
        hideLoadingIndicator() {
            const loadingManager = propertySearchApp.getModule('loadingManager');
            if (loadingManager) {
                loadingManager.finishOperation('legacy');
            }
        },
        
        updateUrlWithFilters() {
            const urlService = propertySearchApp.getModule('urlService');
            if (urlService) {
                urlService.updateUrl(globalFilters);
            }
        },
        
        updateCheckboxesFromFilters(filters) {
            const filterManager = propertySearchApp.getModule('filterManager');
            if (filterManager) {
                filterManager.updateFromFilters(filters);
            }
        },
        
        resetAllFilters() {
            return propertySearchApp.resetFilters();
        },
        
        // Location and URL management
        locationSetFromUrl: false,
        originalLocationParam: null,
        mainLocationForUI: null,
        urlResetTimer: null,
        
        // Get current state
        getState() {
            return propertySearchApp.getState();
        }
    };
    
    // Global function references for backward compatibility
    window.showGlobalLoader = function(message) {
        const loadingManager = propertySearchApp.getModule('loadingManager');
        if (loadingManager) {
            loadingManager.showGlobalLoader(message);
        }
    };
    
    window.hideGlobalLoader = function() {
        const loadingManager = propertySearchApp.getModule('loadingManager');
        if (loadingManager) {
            loadingManager.hideGlobalLoader();
        }
    };
    
    // Set global references
    window.searchByMap = searchByMap;
    window.propertySearchApp = propertySearchApp;
    window.globalFilters = globalFilters;
    window.sortOptions = sortOptions;
    window.cityCoordinates = cityCoordinates;
    window.quickFilterMapping = quickFilterMapping;
    window.featureMap = featureMap;
    
    console.log('🔗 Backward compatibility layer established');
}

/**
 * Load legacy search system as fallback
 */
async function loadLegacySystem() {
    try {
        console.log('📥 Loading legacy system fallback...');
        
        // Instead of loading external file, create minimal fallback
        window.searchByMap = {
            properties: [],
            initialized: true,
            config: CONFIG,
            
            async initialize() {
                console.log('Legacy fallback initialized');
                return true;
            },
            
            async loadProperties(page = 1) {
                console.log('Legacy fallback: loadProperties called');
                // Use fallback data if available
                if (window.FALLBACK_DATA && window.FALLBACK_DATA.properties) {
                    this.properties = window.FALLBACK_DATA.properties;
                } else {
                    this.properties = [];
                }
                return this.properties;
            },
            
            displayProperties() {
                console.log('Legacy fallback: displayProperties called with', this.properties.length, 'properties');
                // Basic display logic
                const container = document.querySelector('.property-list') || document.getElementById('property-list');
                if (container) {
                    if (this.properties.length === 0) {
                        container.innerHTML = '<div class="no-properties-message"><h3>No properties available</h3><p>Please try again later.</p></div>';
                    } else {
                        // Very basic property display
                        container.innerHTML = this.properties.map(property => `
                            <div class="property-card">
                                <h3>${property.title || property.location}</h3>
                                <p>Price: ${this.formatPrice(property.price)}</p>
                                <p>Location: ${property.location}</p>
                            </div>
                        `).join('');
                    }
                }
            },
            
            formatPrice(price) {
                if (!price || price === 0) return 'Price on request';
                return price.toLocaleString('es-ES', {
                    style: 'currency',
                    currency: 'EUR',
                    minimumFractionDigits: 0
                });
            }
        };
        
        console.log('✅ Legacy fallback system created');
        
    } catch (error) {
        console.error('❌ Failed to create legacy fallback system:', error);
    }
}

/**
 * Utility functions for backward compatibility
 */
function debounce(func, wait) {
    let timeout;
    return function(...args) {
        const context = this;
        clearTimeout(timeout);
        timeout = setTimeout(() => func.apply(context, args), wait);
    };
}

function arraysEqual(a, b) {
    if (a === b) return true;
    if (a == null || b == null) return false;
    if (a.length !== b.length) return false;
    for (let i = 0; i < a.length; ++i) {
        if (a[i] !== b[i]) return false;
    }
    return true;
}

function deterministicOffset(reference, count) {
    const hash = reference.split('').reduce((a, b) => {
        a = ((a << 5) - a) + b.charCodeAt(0);
        return a & a;
    }, 0);
    
    const angle = (hash % 360) * (Math.PI / 180);
    const distance = 0.0001 * (count + 1);
    
    return {
        lat: Math.cos(angle) * distance,
        lng: Math.sin(angle) * distance
    };
}

// Additional compatibility functions
function formatPrice(price) {
    if (!price || price === 0) return 'Price on request';
    return price.toLocaleString('es-ES', {
        style: 'currency',
        currency: 'EUR',
        minimumFractionDigits: 0
    });
}

function renderPropertyCard(property) {
    const renderer = propertySearchApp?.getModule('propertyRenderer');
    if (renderer) {
        return renderer.createPropertyCard(property);
    }
    return null;
}

function toggleFavoriteProperty(propertyId) {
    console.log('Toggle favorite for property:', propertyId);
    // This would integrate with a favorites system
}

// Export functions for external use
window.debounce = debounce;
window.arraysEqual = arraysEqual;
window.deterministicOffset = deterministicOffset;
window.formatPrice = formatPrice;
window.renderPropertyCard = renderPropertyCard;
window.toggleFavoriteProperty = toggleFavoriteProperty;

/**
 * Initialize the system when DOM is ready
 */
document.addEventListener('DOMContentLoaded', async function() {
    console.log('🌟 Starting Property Search System initialization...');
    
    // Add additional DOM readiness checks
    const waitForDOM = () => {
        return new Promise((resolve) => {
            if (document.readyState === 'complete') {
                resolve();
            } else {
                const checkReady = () => {
                    if (document.readyState === 'complete') {
                        resolve();
                    } else {
                        setTimeout(checkReady, 10);
                    }
                };
                checkReady();
            }
        });
    };
    
    try {
        // Ensure DOM is fully loaded
        await waitForDOM();
        console.log('✅ DOM fully loaded');
        
        // Add a small delay to ensure all styles are applied
        await new Promise(resolve => setTimeout(resolve, 100));
        
        // Try to initialize the modern system
        const success = await initializeModernSystem();
        
        if (success) {
            console.log('🎉 Modern Property Search System is ready!');
            
            // Emit a custom event to signal readiness
            const readyEvent = new CustomEvent('propertySearchReady', {
                detail: {
                    system: 'modern',
                    app: propertySearchApp,
                    searchByMap: searchByMap
                }
            });
            document.dispatchEvent(readyEvent);
        } else {
            console.log('🔄 Legacy system fallback initiated');
            
            // Emit event for legacy system
            const readyEvent = new CustomEvent('propertySearchReady', {
                detail: {
                    system: 'legacy',
                    searchByMap: window.searchByMap
                }
            });
            document.dispatchEvent(readyEvent);
        }
        
    } catch (error) {
        console.error('💥 Critical initialization error:', error);
    }
});

// Handle page visibility changes for performance optimization
document.addEventListener('visibilitychange', function() {
    if (propertySearchApp) {
        const performanceOptimizer = propertySearchApp.getModule('performanceOptimizer');
        if (performanceOptimizer) {
            if (document.hidden) {
                performanceOptimizer.pause();
            } else {
                performanceOptimizer.resume();
            }
        }
    }
});

// Global error handling and cleanup
window.addEventListener('error', (event) => {
    console.log('🚨 Global Error:', event.error?.message || event.message);
    // Don't prevent default to allow normal error handling
});

window.addEventListener('unhandledrejection', (event) => {
    console.log('🚨 Unhandled Promise Rejection:', event.reason?.message || event.reason);
    // Prevent the default handling only for known issues
    if (event.reason?.message?.includes('Failed to fetch') || 
        event.reason?.message?.includes('runtime.lastError')) {
        console.log('🔇 Suppressing known network/extension error');
        event.preventDefault();
    }
});

// Enhanced browser extension error suppression - TEMPORARILY DISABLED FOR DEBUGGING
const originalConsoleError = console.error;
console.error = function(...args) {
    const message = args[0]?.toString() || '';
    // Suppress only extension errors, allow our debug messages
    if (message.includes('runtime.lastError') || 
        message.includes('tab with id') ||
        message.includes('message port closed') ||
        message.includes('service-worker-loader') ||
        message.includes('Could not establish connection') ||
        message.includes('Receiving end does not exist') ||
        message.includes('chrome-extension://')) {
        // Suppress browser extension errors silently
        return;
    }
    // Allow all other messages including our debugging
    originalConsoleError.apply(console, args);
};

// Also suppress console.warn for extension warnings
const originalConsoleWarn = console.warn;
console.warn = function(...args) {
    const message = args[0]?.toString() || '';
    if (message.includes('runtime.lastError') || 
        message.includes('chrome-extension://') ||
        message.includes('service-worker')) {
        return;
    }
    originalConsoleWarn.apply(console, args);
};

// Performance monitoring
if ('PerformanceObserver' in window) {
    const observer = new PerformanceObserver((list) => {
        const entries = list.getEntries();
        entries.forEach(entry => {
            if (entry.entryType === 'navigation') {
                console.log('📊 Page load performance:', {
                    domContentLoaded: entry.domContentLoadedEventEnd - entry.domContentLoadedEventStart,
                    loadComplete: entry.loadEventEnd - entry.loadEventStart,
                    total: entry.loadEventEnd - entry.fetchStart
                });
            }
        });
    });
    
    observer.observe({ entryTypes: ['navigation'] });
}

// Export the main application for external access
window.propertySearchApp = propertySearchApp;
window.searchByMap = searchByMap;
window.globalFilters = globalFilters;
window.sortOptions = sortOptions;
window.cityCoordinates = cityCoordinates;

console.log('📝 Modern Property Search System script loaded');

// Inject CSS
if (!document.querySelector('#city-boundary-styles')) {
    const styleSheet = document.createElement('style');
    styleSheet.id = 'city-boundary-styles';
    styleSheet.textContent = cityBoundaryCSS;
    document.head.appendChild(styleSheet);
}

// Create map container immediately when script loads
(function createMapContainerImmediately() {
    console.log('🗺️ Map container check - PHP should have created it already...');
    
    // Check if container already exists (it should from PHP)
    const existingContainer = document.getElementById('map');
    if (existingContainer) {
        console.log('✅ Map container found from PHP:', {
            id: existingContainer.id,
            offsetWidth: existingContainer.offsetWidth,
            offsetHeight: existingContainer.offsetHeight
        });
        return;
    }
    
    console.log('⚠️ Map container not found - PHP template may have issue');
})(); 