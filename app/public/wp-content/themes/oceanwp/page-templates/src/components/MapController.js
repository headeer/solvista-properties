/**
 * MapController - Handles map initialization, markers, and map interactions
 * Extracted from SearchByMap.initMap(), displayProperties(), and map event handlers
 */

import { CONFIG } from '../core/Config.js';

export class MapController {
    constructor(config = {}, eventBus = null) {
        this.config = {
            ...CONFIG.MAP,
            ...config
        };
        
        this.eventBus = eventBus;
        
        // Map state
        this.map = null;
        this.markers = [];
        this.markerCluster = null;
        this.tooltipContainer = null;
        this.closeButton = null;
        this.currentBounds = null;
        this.visibleCities = new Set();
        this.lastSignificantPosition = null; // Track significant map moves
        
        // Map overlay state
        this.cityOverlay = null;
        this.cityBoundary = null;
        this.mapStyle = null;
        this.cityBoundaryLayers = new Map(); // Store multiple city boundaries
        this.cityBoundaryCache = new Map(); // Cache boundary data
        
        // Enhanced debouncing for map events
        this.debounceTimer = null;
        this.debounceDelay = this.config.CITY_DETECTION_DEBOUNCE || 2000;
        this.isMapUpdating = false;
        this.lastZoomLevel = null; // Track zoom changes
        this.movementThreshold = this.config.MOVEMENT_THRESHOLD || 0.01; // Minimum movement to trigger city detection (in degrees)
        
        // Property offset storage for overlapping coordinates
        this.propertyOffsets = new Map();
        
        // Circuit breaker state for map operations
        this.circuitBreaker = {
            state: 'CLOSED', // CLOSED, OPEN, HALF_OPEN
            failures: 0,
            successes: 0,
            lastFailure: null
        };
        
        this.log('MapController initialized');
    }

    /**
     * Initialize the map controller
     */
    async initialize() {
        try {
            this.log('Initializing MapController...');
            
            // Initialize circuit breaker
            this.initializeCircuitBreaker();
            
            // Check if map container exists
            const mapContainer = document.getElementById('map');
            if (!mapContainer) {
                throw new Error('Map container element with id "map" not found');
            }
            
            // Load dependencies if needed
            await this.loadDependencies();
            
            // Verify Leaflet is available
            if (typeof L === 'undefined') {
                throw new Error('Leaflet library failed to load');
            }
            
            // Initialize the map
            await this.initMap();
            
            // Verify map was created successfully
            if (!this.map) {
                throw new Error('Map failed to initialize');
            }
            
            // Verify marker cluster was created
            if (!this.markerCluster) {
                throw new Error('Marker cluster failed to initialize');
            }
            
            // Setup event listeners
            this.setupEventListeners();
            
            // Set initial map view
            this.setInitialView();
            
            this.log('MapController initialized successfully');
            
            if (this.eventBus) {
                this.eventBus.emit('map:initialized', { map: this.map });
            }
            
            return true;
            
        } catch (error) {
            this.handleError('initialize', error);
            throw error;
        }
    }

    /**
     * Initialize circuit breaker state
     */
    initializeCircuitBreaker() {
        // Initialize circuit breaker state
        this.circuitBreaker = {
            state: 'CLOSED', // CLOSED, OPEN, HALF_OPEN
            failures: 0,
            successes: 0,
            lastFailure: null
        };
        
        this.log('Circuit breaker initialized');
    }

    /**
     * Load Leaflet dependencies if not already loaded
     */
    async loadDependencies() {
        return new Promise((resolve, reject) => {
            // Check if Leaflet is already loaded
            if (typeof L !== 'undefined') {
                this.log('Leaflet already loaded');
                // Apply patches after confirming Leaflet is loaded
                this.patchLeafletComprehensively();
                resolve();
                return;
            }

            this.log('Loading Leaflet dependencies...');

            // Load Leaflet CSS
            const leafletCss = document.createElement('link');
            leafletCss.rel = 'stylesheet';
            leafletCss.href = 'https://unpkg.com/leaflet@1.7.1/dist/leaflet.css';
            document.head.appendChild(leafletCss);

            // Load Leaflet JS
            const leafletScript = document.createElement('script');
            leafletScript.src = 'https://unpkg.com/leaflet@1.7.1/dist/leaflet.js';
            leafletScript.onload = () => {
                this.log('Leaflet loaded, applying comprehensive patches...');
                
                // Apply comprehensive patches immediately after Leaflet loads
                this.patchLeafletComprehensively();
                
                this.log('Loading MarkerCluster...');
                
                // Load MarkerCluster CSS
                const markerClusterCss = document.createElement('link');
                markerClusterCss.rel = 'stylesheet';
                markerClusterCss.href = 'https://unpkg.com/leaflet.markercluster@1.4.1/dist/MarkerCluster.css';
                document.head.appendChild(markerClusterCss);

                // Load MarkerCluster JS
                const markerClusterScript = document.createElement('script');
                markerClusterScript.src = 'https://unpkg.com/leaflet.markercluster@1.4.1/dist/leaflet.markercluster.js';
                markerClusterScript.onload = () => {
                    this.log('MarkerCluster loaded successfully');
                    resolve();
                };
                markerClusterScript.onerror = (error) => {
                    this.log('Failed to load MarkerCluster');
                    reject(error);
                };
                document.body.appendChild(markerClusterScript);
            };
            leafletScript.onerror = (error) => {
                this.log('Failed to load Leaflet');
                reject(error);
            };
            document.body.appendChild(leafletScript);
        });
    }

    /**
     * Comprehensive Leaflet patching to prevent DOM errors
     */
    patchLeafletComprehensively() {
        if (typeof L === 'undefined' || !L.DomUtil) {
            this.log('Warning: Cannot patch Leaflet - not available');
            return;
        }

        this.log('Applying comprehensive Leaflet patches...');

        // Patch DomUtil.getSize with comprehensive error handling
        if (!L.DomUtil._originalGetSize) {
            L.DomUtil._originalGetSize = L.DomUtil.getSize;
            
            L.DomUtil.getSize = function(element) {
                try {
                    if (!element) {
                        console.warn('MapController: getSize called with null element, returning fallback');
                        return { x: 400, y: 400 };
                    }
                    
                    // Additional null checks for element properties
                    if (typeof element.offsetWidth === 'undefined' || typeof element.offsetHeight === 'undefined') {
                        console.warn('MapController: Element missing offset properties, returning fallback');
                        return { x: 400, y: 400 };
                    }
                    
                    // Check if element is in DOM and has dimensions
                    if (!element.offsetParent && element !== document.body && element !== document.documentElement) {
                        console.warn('MapController: Element not in DOM or hidden, returning fallback');
                        return { x: 400, y: 400 };
                    }
                    
                    if (!element.offsetWidth || !element.offsetHeight) {
                        console.warn('MapController: Element has zero dimensions, returning fallback');
                        return { x: 400, y: 400 };
                    }
                    
                    return L.DomUtil._originalGetSize.call(this, element);
                } catch (error) {
                    console.warn('MapController: Error in getSize, returning fallback:', error);
                    return { x: 400, y: 400 };
                }
            };
        }

        // Patch DomUtil.getPosition
        if (!L.DomUtil._originalGetPosition) {
            L.DomUtil._originalGetPosition = L.DomUtil.getPosition;
            
            L.DomUtil.getPosition = function(element) {
                if (!element) {
                    console.warn('MapController: getPosition called with null element, returning fallback');
                    return { x: 0, y: 0 };
                }
                
                // Check if element is in DOM
                if (!element.offsetParent && element !== document.body) {
                    console.warn('MapController: Element not in DOM for getPosition, returning fallback');
                    return { x: 0, y: 0 };
                }
                
                return L.DomUtil._originalGetPosition.call(this, element);
            };
        }

        // Comprehensive safety patches for Leaflet DOM access
        if (L.DomUtil && !L.DomUtil._safetyPatched) {
            // Patch getSize to handle null elements
            if (L.DomUtil.getSize) {
                const originalGetSize = L.DomUtil.getSize;
                L.DomUtil.getSize = function(element) {
                    if (!element) {
                        console.warn('DomUtil.getSize called with null element, returning fallback');
                        return { x: 0, y: 0 };
                    }
                    try {
                        return originalGetSize.call(this, element);
                    } catch (error) {
                        console.warn('DomUtil.getSize error, returning fallback:', error);
                        return { x: 0, y: 0 };
                    }
                };
            }
            
            // Patch getPosition to handle null elements
            if (L.DomUtil.getPosition) {
                const originalGetPosition = L.DomUtil.getPosition;
                L.DomUtil.getPosition = function(element) {
                    if (!element) {
                        console.warn('DomUtil.getPosition called with null element, returning fallback');
                        return { x: 0, y: 0 };
                    }
                    try {
                        return originalGetPosition.call(this, element);
                    } catch (error) {
                        console.warn('DomUtil.getPosition error, returning fallback:', error);
                        return { x: 0, y: 0 };
                    }
                };
            }
            
            L.DomUtil._safetyPatched = true;
        }
        
        // Patch Draggable._onDown to prevent the crash without blocking functionality
        if (L.Draggable && L.Draggable.prototype._onDown && !L.Draggable.prototype._safePatch) {
            const originalOnDown = L.Draggable.prototype._onDown;
            L.Draggable.prototype._onDown = function(e) {
                try {
                    return originalOnDown.call(this, e);
                } catch (error) {
                    console.warn('Draggable._onDown error caught and handled:', error);
                    // Don't prevent the event, just log the error
                    return;
                }
            };
            L.Draggable.prototype._safePatch = true;
        }

        // Removed problematic _initContainer patching - let Leaflet handle container setup normally

        // Removed global HTMLElement protection as it was interfering with Leaflet

        // Patch Leaflet's internal functions that might access null elements
        if (L.Browser && L.Browser.any3d !== undefined) {
            // Store original for safety
            this._originalBrowserAny3d = L.Browser.any3d;
        }

        this.log('Comprehensive Leaflet patches applied successfully');
    }

    /**
     * Initialize the Leaflet map
     */
    async initMap() {
        const mapContainer = document.getElementById('map');
        if (!mapContainer) {
            throw new Error('Map container not found');
        }

        // Check if map is already initialized
        if (this.map) {
            this.log('Map already initialized');
            return;
        }

        // Check if container is already being used by another map instance
        if (mapContainer._leaflet_id) {
            this.log('Map container already has a Leaflet instance, cleaning up...');
            try {
                // Clean up existing map instance
                if (mapContainer._leaflet) {
                    mapContainer._leaflet.remove();
                }
                // Clear Leaflet internal references
                delete mapContainer._leaflet_id;
                delete mapContainer._leaflet;
                mapContainer.innerHTML = '';
            } catch (cleanupError) {
                this.log('Warning: Error during map cleanup:', cleanupError);
            }
        }

        // Ensure container is properly sized and visible
        const containerRect = mapContainer.getBoundingClientRect();
        if (containerRect.width === 0 || containerRect.height === 0) {
            this.log('Warning: Map container has zero dimensions, fixing...');
            mapContainer.style.width = '100%';
            mapContainer.style.height = '400px';
            mapContainer.style.display = 'block';
            mapContainer.style.position = 'relative';
            
            // Force layout recalculation
            mapContainer.offsetHeight;
            
            // Wait a moment for layout to settle
            await new Promise(resolve => setTimeout(resolve, 50));
        }

        try {
            // Initialize map directly but with better error handling
            await this.initializeMapInstance(mapContainer);
            
        } catch (error) {
            this.log('Error initializing map:', error);
            throw error;
        }
    }

    /**
     * Initialize the actual map instance
     */
    async initializeMapInstance(mapContainer) {
        try {
            this.log('🗺️ Starting simple map initialization...');
            
            // Basic validation
            if (!mapContainer || !document.contains(mapContainer)) {
                throw new Error('Map container not found or not in DOM');
            }
            
            // Clear any existing Leaflet instance
            if (mapContainer._leaflet_id) {
                this.log('Cleaning up existing map instance...');
                try {
                    if (mapContainer._leaflet) {
                        mapContainer._leaflet.remove();
                    }
                    delete mapContainer._leaflet_id;
                    delete mapContainer._leaflet;
                    mapContainer.innerHTML = '';
                } catch (cleanupError) {
                    this.log('Warning during cleanup:', cleanupError);
                }
            }
            
            // Ensure basic container styling
            if (mapContainer.offsetWidth === 0 || mapContainer.offsetHeight === 0) {
                mapContainer.style.cssText = 'width: 100%; height: 400px; position: relative; display: block;';
                await new Promise(resolve => setTimeout(resolve, 50));
            }
            
            this.log('🗺️ Creating map with basic options...');
            
            // Simple map creation with dragging explicitly enabled
            this.map = L.map(mapContainer, {
                center: [36.5, -4.5], // Simple coordinates for southern Spain
                zoom: 8,
                minZoom: 6,
                maxZoom: 18,
                dragging: true,
                touchZoom: true,
                doubleClickZoom: true,
                scrollWheelZoom: true,
                boxZoom: true,
                keyboard: true
            });
            
            if (!this.map) {
                throw new Error('Map creation failed - Leaflet returned null');
            }
            
            this.log('✅ Map created successfully!');

            // Add basic tile layer
            this.log('🌍 Adding tile layer...');
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '© OpenStreetMap contributors',
                maxZoom: 18
            }).addTo(this.map);

            // Create simple marker cluster
            this.log('📍 Setting up marker cluster...');
            if (window.L && L.markerClusterGroup) {
                this.markerCluster = L.markerClusterGroup({
                    maxClusterRadius: 50,
                    spiderfyOnMaxZoom: true
                });
                this.map.addLayer(this.markerCluster);
            } else {
                // Fallback to simple layer group
                this.markerCluster = L.layerGroup();
                this.map.addLayer(this.markerCluster);
            }

            // Basic event handlers
            this.map.on('moveend', () => {
                if (this.eventBus) {
                    this.eventBus.emit('map:moved', {
                        center: this.map.getCenter(),
                        zoom: this.map.getZoom(),
                        bounds: this.map.getBounds()
                    });
                }
            });

            // Force map to refresh
            setTimeout(() => {
                if (this.map) {
                    this.map.invalidateSize();
                }
            }, 100);

            this.log('🎉 Map initialization completed successfully');
            
        } catch (error) {
            this.log('❌ Map initialization error:', error);
            throw error;
        }
    }

    /**
     * Create cluster icon
     */
    createClusterIcon(cluster) {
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

    /**
     * Add grayscale filter styles
     */
    addGrayscaleFilter() {
        if (document.getElementById('map-grayscale-styles')) {
            return; // Already added
        }

        const style = document.createElement('style');
        style.id = 'map-grayscale-styles';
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

            /* Hide default blue Leaflet markers */
            .leaflet-marker-icon[src$="marker-icon.png"],
            .leaflet-marker-icon[src$="marker-icon-2x.png"],
            .leaflet-marker-shadow[src$="marker-shadow.png"] {
                display: none !important;
            }
        `;
        document.head.appendChild(style);
    }

    /**
     * Create tooltip container
     */
    createTooltipContainer(mapContainer) {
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
    }

    /**
     * Setup map event listeners with enhanced error handling
     */
    setupEventListeners() {
        if (!this.map) return;

        try {
            // Add error handling wrapper for all map events
            const safeEventHandler = (eventName, handler) => {
                return (...args) => {
                    try {
                        // Ensure map container still exists and has proper dimensions
                        const mapContainer = document.getElementById('map');
                        if (!mapContainer || !mapContainer.offsetWidth || !mapContainer.offsetHeight) {
                            this.log(`Warning: Map container invalid during ${eventName} event`);
                            return;
                        }
                        handler(...args);
                    } catch (error) {
                        this.log(`Error in ${eventName} handler:`, error);
                    }
                };
            };

            // Optimized map movement events with longer debouncing and error handling
            this.map.on('moveend', safeEventHandler('moveend', () => {
                this.debouncedCheckMapChanges();
            }));
            
            this.map.on('zoomend', safeEventHandler('zoomend', () => {
                this.debouncedCheckMapChanges();
                this.handleZoomChange();
            }));

            // Map click events with error handling
            this.map.on('click', safeEventHandler('click', () => {
                if (this.tooltipContainer) {
                    this.tooltipContainer.style.display = 'none';
                }
            }));

            // Add dragstart error prevention
            this.map.on('dragstart', safeEventHandler('dragstart', (e) => {
                // Ensure the container is properly sized before allowing drag
                const mapContainer = document.getElementById('map');
                if (!mapContainer || !mapContainer.offsetWidth) {
                    this.log('Preventing drag - container not ready');
                    if (e.originalEvent) {
                        e.originalEvent.preventDefault();
                        e.originalEvent.stopPropagation();
                    }
                    return false;
                }
            }));

            // Add error recovery for drag events
            this.map.on('drag', safeEventHandler('drag', (e) => {
                // Additional safety check during drag
                const mapContainer = document.getElementById('map');
                if (!mapContainer || !mapContainer.offsetWidth) {
                    this.log('Stopping drag - container invalid');
                    this.map.stop(); // Stop current drag
                    return false;
                }
            }));

            this.log('Map event listeners setup with error handling');
            
        } catch (error) {
            this.log('Error setting up map event listeners:', error);
        }
    }

    /**
     * Handle zoom level changes for property loading optimization
     */
    handleZoomChange() {
        const currentZoom = this.map.getZoom();
        const previousZoom = this.lastZoomLevel || currentZoom;
        this.lastZoomLevel = currentZoom;
        
        this.log(`🔍 Zoom changed: ${previousZoom} → ${currentZoom}`);
        
        // Check if we crossed the threshold for full property loading
        const zoomThreshold = CONFIG.UI.ZOOM_THRESHOLD_FOR_FULL_LOAD;
        const crossedThreshold = previousZoom < zoomThreshold && currentZoom >= zoomThreshold;
        
        if (crossedThreshold) {
            this.log('🚀 Zoom threshold crossed - triggering full property reload');
            
            // Emit event to reload properties with full dataset
            if (this.eventBus) {
                this.eventBus.emit('map:zoom-threshold-crossed', {
                    previousZoom,
                    currentZoom,
                    zoomThreshold,
                    shouldLoadAllProperties: true
                });
            }
        } else if (currentZoom >= zoomThreshold) {
            // If we're already above threshold and user is zooming in more, 
            // check if we need to reload for the current area
            this.log('🔍 High zoom level - checking if area-specific reload needed');
            
            if (this.eventBus) {
                this.eventBus.emit('map:high-zoom-changed', {
                    currentZoom,
                    bounds: this.map.getBounds(),
                    center: this.map.getCenter()
                });
            }
        }
    }

    /**
     * Display properties as markers on the map
     */
    displayProperties(properties) {
        try {
            // Ensure map and marker cluster are available
            if (!this.map) {
                this.log('Map not initialized, cannot display properties');
                return;
            }
            
            if (!this.markerCluster) {
                this.log('Marker cluster not initialized, cannot display properties');
                return;
            }

            // Clear existing markers
            try {
                if (this.markerCluster.clearLayers) {
                    this.markerCluster.clearLayers();
                } else if (this.markerCluster.eachLayer) {
                    // Fallback for simple layer group
                    this.markerCluster.eachLayer(layer => {
                        this.markerCluster.removeLayer(layer);
                    });
                }
            } catch (clearError) {
                this.log('Error clearing existing markers:', clearError);
            }
            
            this.markers = [];

            if (!properties || properties.length === 0) {
                this.log('No properties to display on map');
                return;
            }

            // Process properties and create markers
            const processedProperties = this.processProperties(properties);
            let successfulMarkers = 0;
            let failedMarkers = 0;
            
            processedProperties.forEach(property => {
                try {
                    const marker = this.createPropertyMarker(property);
                    if (marker && this.markerCluster) {
                        this.markers.push(marker);
                        
                        // Add marker with error handling
                        try {
                            if (this.markerCluster.addLayer) {
                                this.markerCluster.addLayer(marker);
                                successfulMarkers++;
                            } else {
                                failedMarkers++;
                                this.log('Marker cluster addLayer method not available');
                            }
                        } catch (addError) {
                            failedMarkers++;
                            this.log(`Error adding marker to cluster for property ${property.id || property.reference}:`, addError);
                        }
                    } else {
                        failedMarkers++;
                    }
                } catch (error) {
                    failedMarkers++;
                    this.log(`Error creating marker for property ${property.id || property.reference}:`, error);
                }
            });

            this.log(`Displayed ${successfulMarkers} properties on map (${failedMarkers} failed)`);

            if (this.eventBus) {
                this.eventBus.emit('map:properties-displayed', { 
                    count: successfulMarkers,
                    failed: failedMarkers,
                    properties: processedProperties
                });
            }

        } catch (error) {
            this.handleError('Failed to display properties on map', error);
        }
    }

    /**
     * Process properties to handle coordinate overlaps
     */
    processProperties(properties) {
        const coordinateMap = new Map();

        return properties.map(property => {
            // Get coordinates if available, otherwise use random Spain coordinates
            let latitude = parseFloat(property.gps_x || property.latitude);
            let longitude = parseFloat(property.gps_y || property.longitude);

            // Validate coordinates
            if (isNaN(latitude) || isNaN(longitude) ||
                latitude < -90 || latitude > 90 ||
                longitude < -180 || longitude > 180) {
                console.warn(`Invalid coordinates for property ${property.reference}: (${latitude}, ${longitude})`);
                const randomCoords = this.getRandomSpainCoordinates();
                latitude = randomCoords.latitude;
                longitude = randomCoords.longitude;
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
                offset = count > 0 ? this.deterministicOffset(property.reference, count) : { lat: 0, lng: 0 };
                
                // Store the offset
                this.propertyOffsets.set(propertyKey, offset);
            }

            // Apply offset to coordinates
            return {
                ...property,
                latitude: latitude + offset.lat,
                longitude: longitude + offset.lng,
                originalLatitude: latitude,
                originalLongitude: longitude
            };
        });
    }

    /**
     * Create a marker for a property
     */
    createPropertyMarker(property) {
        const lat = parseFloat(property.latitude);
        const lng = parseFloat(property.longitude);

        if (isNaN(lat) || isNaN(lng)) {
            console.warn(`Invalid coordinates for property ${property.id}: (${lat}, ${lng})`);
            return null;
        }

        // Create marker with custom price icon
        const marker = L.marker([lat, lng], {
            icon: L.divIcon({
                className: 'custom-marker',
                html: `<div class="price-marker">${this.formatPrice(property.price)}</div>`,
                iconSize: [56, 19],
                iconAnchor: [28, 38]
            })
        });

        marker.propertyId = property.id || property.reference;

        // Create popup content
        const popupContent = this.createPropertyPopup(property);
        marker.bindPopup(popupContent, {
            offset: L.point(0, -150),
            className: 'property-popup',
            maxWidth: 300,
            minWidth: 200
        });

        // Add click event to marker
        marker.on('click', (e) => {
            this.handleMarkerClick(property, marker, e);
        });

        return marker;
    }

    /**
     * Create popup content for a property
     */
    createPropertyPopup(property) {
        const imageUrl = property.pictureUrl || property.image || 'https://via.placeholder.com/300x200?text=No+Image';
        const propertyUrl = property.propertyUrl || property.url || '#';
        
        return `
            <div class="marker-popup">
                <img src="${imageUrl}" alt="Property Image" onerror="this.src='https://via.placeholder.com/300x200?text=No+Image'">
                <h4>${property.title || `${property.propertyType || 'Property'} in ${property.location || 'Unknown'}`}</h4>
                <div class="price">${this.formatPrice(property.price)}</div>
                <div class="location"><i class="fas fa-map-marker-alt"></i> ${property.location || 'Unknown'}</div>
                <div class="features">
                    ${property.beds ? `<span><i class="fas fa-bed"></i> ${property.beds}</span>` : ''}
                    ${property.baths ? `<span><i class="fas fa-bath"></i> ${property.baths}</span>` : ''}
                    ${property.propertySize ? `<span><i class="fas fa-ruler-combined"></i> ${property.propertySize}m²</span>` : ''}
                </div>
                <div class="popup-actions">
                    <a href="${propertyUrl}" class="view-details-btn" target="_blank">View Details</a>
                </div>
            </div>
        `;
    }

    /**
     * Handle marker click events
     */
    handleMarkerClick(property, marker, event) {
        // Highlight marker
        this.highlightMarker(marker);
        
        // Emit event for other components
        if (this.eventBus) {
            this.eventBus.emit('map:marker-clicked', { 
                property, 
                marker, 
                event 
            });
        }
    }

    /**
     * Highlight a specific marker
     */
    highlightMarker(targetMarker) {
        // Remove highlight from all markers
        this.markers.forEach(marker => {
            const markerElement = marker.getElement();
            if (markerElement) {
                markerElement.classList.remove('active');
            }
        });

        // Add highlight to target marker
        const markerElement = targetMarker.getElement();
        if (markerElement) {
            markerElement.classList.add('active');
        }
    }

    /**
     * Center map on a specific location
     */
    centerOnLocation(location, zoom = null) {
        if (!this.map || !location) return;

        let coords = null;

        // If location is a string, look up coordinates
        if (typeof location === 'string') {
            coords = CONFIG.CITIES[location];
            if (!coords) {
                console.warn(`Coordinates not found for location: ${location}`);
                return;
            }
        } else if (location.lat && location.lng) {
            // Location is already coordinates
            coords = location;
        } else {
            console.warn('Invalid location format:', location);
            return;
        }

        const targetZoom = zoom || this.config.DEFAULT_ZOOM;
        this.map.setView([coords.lat, coords.lng], targetZoom);

        this.log(`Centered map on location: ${typeof location === 'string' ? location : 'coordinates'}`);

        if (this.eventBus) {
            this.eventBus.emit('map:centered', { location, coords, zoom: targetZoom });
        }
    }

    /**
     * Center map on a specific property
     */
    centerOnProperty(property) {
        if (!property || !property.latitude || !property.longitude) {
            console.warn('Invalid property for centering:', property);
            return;
        }

        const lat = parseFloat(property.latitude);
        const lng = parseFloat(property.longitude);

        if (isNaN(lat) || isNaN(lng)) {
            console.warn('Invalid coordinates for property:', property);
            return;
        }

        this.map.setView([lat, lng], 16);

        // Find and highlight the marker for this property
        const marker = this.markers.find(m => 
            m.propertyId === property.id || m.propertyId === property.reference
        );

        if (marker) {
            marker.openPopup();
            this.highlightMarker(marker);
        }

        this.log(`Centered map on property: ${property.id || property.reference}`);

        if (this.eventBus) {
            this.eventBus.emit('map:property-centered', { property, coordinates: [lat, lng] });
        }
    }

    /**
     * Optimized debounced check for significant map changes
     */
    debouncedCheckMapChanges() {
        if (this.isMapUpdating) return;
        
        // Clear any existing timer
        clearTimeout(this.debounceTimer);
        
        // Set a longer debounce for better performance
        this.debounceTimer = setTimeout(() => {
            this.checkSignificantMapChanges();
        }, this.debounceDelay);
    }

    /**
     * Check if the map has moved significantly enough to warrant city detection
     */
    checkSignificantMapChanges() {
        if (!this.map || this.isMapUpdating) return;
        
        const currentCenter = this.map.getCenter();
        const currentZoom = this.map.getZoom();
        
        // Check if this is a significant movement
        let significantChange = false;
        
        if (!this.lastSignificantPosition) {
            // First time - always significant
            significantChange = true;
        } else {
            // Check distance moved
            const distanceMoved = this.calculateDistance(
                this.lastSignificantPosition.lat, 
                this.lastSignificantPosition.lng,
                currentCenter.lat, 
                currentCenter.lng
            );
            
            // Check zoom change
            const zoomChanged = Math.abs(currentZoom - this.lastSignificantPosition.zoom) >= (this.config.SIGNIFICANT_ZOOM_CHANGE || 1);
            
            // Consider it significant if moved more than threshold distance or zoom changed
            significantChange = distanceMoved > this.movementThreshold || zoomChanged;
            
            this.log('🗺️ Map movement check:', {
                distanceMoved: distanceMoved.toFixed(4),
                zoomChanged,
                threshold: this.movementThreshold,
                significantChange
            });
        }
        
        if (significantChange) {
            this.log('📍 Significant map movement detected - checking cities');
            this.lastSignificantPosition = {
                lat: currentCenter.lat,
                lng: currentCenter.lng,
                zoom: currentZoom
            };
            
            this.checkVisibleCitiesWithPerformance();
        } else {
            this.log('📍 Map movement too small - skipping city detection');
        }
    }

    /**
     * Get available location filter options from DOM
     */
    getAvailableLocationOptions() {
        const locationCheckboxes = document.querySelectorAll('input[name="location"]:not([value="all"])');
        const availableLocations = new Set();
        
        locationCheckboxes.forEach(checkbox => {
            if (checkbox.value && checkbox.value !== 'all') {
                availableLocations.add(checkbox.value);
            }
        });
        
        this.log('📍 Available location filter options:', Array.from(availableLocations));
        return availableLocations;
    }

    /**
     * Check which cities are visible with enhanced performance considerations
     * Only detects cities that are available in the location filter dropdown
     */
    checkVisibleCitiesWithPerformance() {
        if (!this.map || this.isMapUpdating) return;
        
        const bounds = this.map.getBounds();
        const currentZoom = this.map.getZoom();
        const previousVisibleCities = new Set(this.visibleCities);
        
        // Get available location options from filter dropdown
        const availableLocations = this.getAvailableLocationOptions();
        
        this.visibleCities.clear();
        
        // Only perform city detection at appropriate zoom levels
        if (currentZoom >= (this.config.MIN_ZOOM_FOR_CITIES || 9)) {
            const center = bounds.getCenter();
            const viewDistance = this.calculateViewDistance(currentZoom);
            
            // Check which available cities are visible
            for (const [cityName, coords] of Object.entries(CONFIG.CITIES)) {
                // Only check cities that are available in the filter dropdown
                if (!availableLocations.has(cityName)) continue;
                
                // Check if city is within bounds or viewing distance
                const cityLatLng = L.latLng(coords.lat, coords.lng);
                const inBounds = bounds.contains(cityLatLng);
                
                if (!inBounds) {
                    // Check distance from center
                    const distance = this.calculateDistance(center.lat, center.lng, coords.lat, coords.lng);
                    if (distance <= viewDistance) {
                        this.visibleCities.add(cityName);
                    }
                } else {
                    this.visibleCities.add(cityName);
                }
            }
            
            // Only trigger updates if cities actually changed
            const citiesChanged = !this.areSetsEqual(previousVisibleCities, this.visibleCities);
            
            this.log('🏙️ City detection result:', {
                zoom: currentZoom,
                availableOptions: availableLocations.size,
                previousCities: Array.from(previousVisibleCities),
                currentCities: Array.from(this.visibleCities),
                citiesChanged,
                viewDistance: viewDistance.toFixed(1) + 'km'
            });
            
            if (citiesChanged) {
                if (this.visibleCities.size > 0) {
                    this.log('🏙️ Cities in view changed, triggering property reload:', Array.from(this.visibleCities));
                    
                    // Update current bounds
                    this.currentBounds = bounds;
                    
                    // Determine if we should limit properties based on city count
                    const cityCount = this.visibleCities.size;
                    const shouldLimitProperties = cityCount > 1 || currentZoom < CONFIG.UI.ZOOM_THRESHOLD_FOR_FULL_LOAD;
                    
                    // Emit event for filter updates with performance flag
                    if (this.eventBus) {
                        this.eventBus.emit('map:visible-cities-changed', { 
                            visibleCities: Array.from(this.visibleCities),
                            bounds: bounds,
                            zoom: currentZoom,
                            performanceMode: shouldLimitProperties,
                            center: center,
                            viewDistance: viewDistance,
                            cityCount: cityCount,
                            limitProperties: shouldLimitProperties,
                            triggerPropertyReload: true // Important flag to trigger API call
                        });
                    }
                } else {
                    this.log('🏙️ No cities visible - clearing city-based filters');
                    // Emit event to clear city-based location filters
                    if (this.eventBus) {
                        this.eventBus.emit('map:no-cities-visible', {
                            bounds: bounds,
                            zoom: currentZoom,
                            center: center
                        });
                    }
                }
            } else {
                this.log('🏙️ No city changes detected - skipping property reload');
            }
        } else {
            this.log('🔍 Zoom level too low for city detection:', currentZoom);
            
            // Clear visible cities if zoom is too low
            if (this.visibleCities.size > 0) {
                this.visibleCities.clear();
                if (this.eventBus) {
                    this.eventBus.emit('map:zoom-too-low', { 
                        zoom: currentZoom,
                        minZoom: this.config.MIN_ZOOM_FOR_CITIES || 9
                    });
                }
            }
        }
    }

    /**
     * Calculate viewing distance based on zoom level (optimized)
     */
    calculateViewDistance(zoomLevel) {
        // More realistic distance calculation based on zoom
        if (zoomLevel >= 15) return 2;  // Very close zoom
        if (zoomLevel >= 13) return 5;  // City level
        if (zoomLevel >= 11) return 10; // Regional level
        if (zoomLevel >= 9) return 20;  // Area level
        return 30; // Wide area
    }

    /**
     * Calculate distance between two coordinates in kilometers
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
     * Utility to compare two sets
     */
    areSetsEqual(setA, setB) {
        if (setA.size !== setB.size) return false;
        for (let item of setA) {
            if (!setB.has(item)) return false;
        }
        return true;
    }

    /**
     * Get currently visible cities
     */
    getVisibleCities() {
        return Array.from(this.visibleCities);
    }

    /**
     * Reset map view to default
     */
    resetView() {
        if (!this.map) return;

        this.map.setView(
            [this.config.DEFAULT_CENTER[0], this.config.DEFAULT_CENTER[1]], 
            this.config.DEFAULT_ZOOM
        );

        this.log('Map view reset to default');

        if (this.eventBus) {
            this.eventBus.emit('map:view-reset');
        }
    }

    /**
     * Get random coordinates within Spain for invalid properties
     */
    getRandomSpainCoordinates() {
        const spainBounds = {
            north: 43.7,
            south: 36.0,
            east: 3.3,
            west: -9.3
        };

        return {
            latitude: Math.random() * (spainBounds.north - spainBounds.south) + spainBounds.south,
            longitude: Math.random() * (spainBounds.east - spainBounds.west) + spainBounds.west
        };
    }

    /**
     * Generate deterministic offset for overlapping coordinates
     */
    deterministicOffset(reference, count) {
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
     * Show tooltip at specific location
     */
    showTooltip(content, latlng) {
        if (!this.tooltipContainer || !this.map) return;

        const point = this.map.latLngToContainerPoint(latlng);
        this.tooltipContainer.innerHTML = content;
        this.tooltipContainer.style.left = point.x + 'px';
        this.tooltipContainer.style.top = point.y + 'px';
        this.tooltipContainer.style.display = 'block';
    }

    /**
     * Hide tooltip
     */
    hideTooltip() {
        if (this.tooltipContainer) {
            this.tooltipContainer.style.display = 'none';
        }
    }

    /**
     * Get map bounds
     */
    getBounds() {
        return this.map ? this.map.getBounds() : null;
    }

    /**
     * Get map center
     */
    getCenter() {
        return this.map ? this.map.getCenter() : null;
    }

    /**
     * Get map zoom level
     */
    getZoom() {
        return this.map ? this.map.getZoom() : null;
    }

    /**
     * Enable/disable map updating flag
     */
    setMapUpdating(updating) {
        this.isMapUpdating = updating;
        this.log(`Map updating set to: ${updating}`);
    }

    /**
     * Check if map is currently updating
     */
    isUpdating() {
        return this.isMapUpdating;
    }

    /**
     * Get map statistics
     */
    getStats() {
        return {
            initialized: !!this.map,
            markerCount: this.markers.length,
            visibleCities: Array.from(this.visibleCities),
            currentZoom: this.getZoom(),
            center: this.getCenter(),
            bounds: this.getBounds()
        };
    }

    /**
     * Error handling
     */
    handleError(message, error) {
        console.error(`[MapController] ${message}:`, error);
        
        if (this.eventBus) {
            this.eventBus.emit('map:error', { message, error });
        }
    }

    /**
     * Logging utility
     */
    log(...args) {
        if (CONFIG.DEBUG.ENABLED && CONFIG.DEBUG.LOG_CATEGORIES.MAP) {
            console.log('[MapController]', ...args);
        }
    }

    /**
     * Destroy map and cleanup
     */
    destroy() {
        // Clear timers
        if (this.debounceTimer) {
            clearTimeout(this.debounceTimer);
        }

        // Clear markers
        if (this.markerCluster) {
            this.markerCluster.clearLayers();
        }
        this.markers = [];

        // Remove tooltip container
        if (this.tooltipContainer && this.tooltipContainer.parentNode) {
            this.tooltipContainer.parentNode.removeChild(this.tooltipContainer);
        }

        // Destroy map
        if (this.map) {
            this.map.remove();
            this.map = null;
        }

        // Clear state
        this.visibleCities.clear();
        this.propertyOffsets.clear();
        this.currentBounds = null;

        this.log('MapController destroyed');
    }

    /**
     * Update city boundary overlays for selected cities
     * @param {Array} cityNames - Array of city names to highlight
     */
    async updateCityOverlays(cityNames = []) {
        if (!this.map) {
            this.log('No map available for updateCityOverlays');
            return;
        }
        
        this.log('🗺️ Updating city overlays for:', cityNames);
        
        // Extract main cities (handle sub-areas like "Sotogrande Alto" → "Sotogrande")
        const mainCities = [...new Set(cityNames.map(city => {
            if (city.includes(',')) {
                return city.split(',')[0].trim();
            }
            const words = city.split(' ');
            if (words.length > 1 && ['Alto', 'Costa', 'Marina', 'Puerto', 'Beach', 'Golf', 'Playa'].includes(words[1])) {
                return words[0];
            }
            return city;
        }))];
        
        this.log('🏙️ Main cities to highlight:', mainCities);
        
        // Remove overlays for cities no longer selected
        for (const [cityName, layer] of this.cityBoundaryLayers) {
            if (!mainCities.includes(cityName)) {
                this.map.removeLayer(layer);
                this.cityBoundaryLayers.delete(cityName);
                this.log('🗑️ Removed boundary for:', cityName);
            }
        }
        
        // Add overlays for new cities
        for (const cityName of mainCities) {
            if (this.cityBoundaryLayers.has(cityName)) {
                continue; // Already has boundary
            }
            
            try {
                await this.fetchAndDrawCityBoundary(cityName);
            } catch (error) {
                this.log('⚠️ Failed to draw boundary for', cityName, ':', error.message);
            }
        }
        
        // Apply visual styling to map based on city selection
        this.updateMapStyling(mainCities.length > 0);
    }

    /**
     * Fetch and draw boundary for a specific city
     * @param {string} cityName - Name of the city
     */
    async fetchAndDrawCityBoundary(cityName) {
        let geojson = this.cityBoundaryCache.get(cityName);
        
        if (!geojson) {
            this.log('🌐 Fetching boundary data for:', cityName);
            
            // Fetch OSM relation for the city
            const searchUrl = `https://nominatim.openstreetmap.org/search?city=${encodeURIComponent(cityName)}&country=Spain&format=json&limit=1`;
            
            const searchRes = await fetch(searchUrl);
            const searchData = await searchRes.json();
            
            if (!searchData[0]) {
                throw new Error(`No search result for city: ${cityName}`);
            }
            
            const osmType = searchData[0].osm_type;
            const osmId = searchData[0].osm_id;
            
            // Fetch boundary GeoJSON
            const prefix = osmType === 'relation' ? 'R' : osmType === 'way' ? 'W' : 'N';
            const lookupUrl = `https://nominatim.openstreetmap.org/lookup?osm_ids=${prefix}${osmId}&format=json&polygon_geojson=1`;
            
            const lookupRes = await fetch(lookupUrl);
            const lookupData = await lookupRes.json();
            
            if (!lookupData[0] || !lookupData[0].geojson) {
                throw new Error(`No geojson found for city: ${cityName}`);
            }
            
            geojson = lookupData[0].geojson;
            this.cityBoundaryCache.set(cityName, geojson);
            this.log('💾 Cached boundary data for:', cityName);
        }
        
        // Draw boundary with custom styling
        const layer = L.geoJSON(geojson, {
            style: {
                color: '#EA682F',
                weight: 3,
                fillColor: '#EA682F',
                fillOpacity: 0.15,
                dashArray: '5, 5'
            }
        }).addTo(this.map);
        
        this.cityBoundaryLayers.set(cityName, layer);
        this.log('✅ Drew boundary for:', cityName);
        
        // Emit event for successful boundary addition
        if (this.eventBus) {
            this.eventBus.emit('map:city-boundary-added', { cityName, layer });
        }
    }

    /**
     * Update map styling based on city selection
     * @param {boolean} hasCitySelection - Whether any cities are selected
     */
    updateMapStyling(hasCitySelection) {
        const mapContainer = document.getElementById('map');
        if (mapContainer) {
            if (hasCitySelection) {
                mapContainer.classList.add('city-selected');
            } else {
                mapContainer.classList.remove('city-selected');
            }
        }
    }

    /**
     * Clear all city boundaries
     */
    clearCityOverlays() {
        for (const [cityName, layer] of this.cityBoundaryLayers) {
            this.map.removeLayer(layer);
        }
        this.cityBoundaryLayers.clear();
        this.updateMapStyling(false);
        this.log('🧹 Cleared all city overlays');
    }

    /**
     * Set initial map view to default position
     */
    setInitialView() {
        if (!this.map) {
            this.log('Warning: Cannot set initial view, map not initialized');
            return;
        }

        try {
            // Set map to default center and zoom
            this.map.setView(
                [this.config.DEFAULT_CENTER[0], this.config.DEFAULT_CENTER[1]], 
                this.config.DEFAULT_ZOOM
            );

            this.log('Initial map view set to default position:', {
                center: this.config.DEFAULT_CENTER,
                zoom: this.config.DEFAULT_ZOOM
            });

            if (this.eventBus) {
                this.eventBus.emit('map:initial-view-set', {
                    center: this.config.DEFAULT_CENTER,
                    zoom: this.config.DEFAULT_ZOOM
                });
            }
        } catch (error) {
            this.log('Error setting initial view:', error);
        }
    }
}

export default MapController; 