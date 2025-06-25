/**
 * PropertyApiService - Enhanced with Performance Optimizations
 * Handles all property API communication with progressive loading and fallback strategies
 */

import { CONFIG } from '../core/Config.js';
import { ConfigHelpers } from '../core/Config.js';

export class PropertyApiService {
    constructor(config = {}, eventBus) {
        this.config = {
            ...CONFIG.API,
            ...config
        };
        
        this.eventBus = eventBus;
        
        // Store property offsets persistently for coordinate handling
        this.propertyOffsets = new Map();
        
        // Circuit breaker state
        this.circuitBreaker = {
            state: 'CLOSED', // CLOSED, OPEN, HALF_OPEN
            failures: 0,
            lastFailure: null,
            successes: 0
        };
        
        // Request queue for managing concurrent requests
        this.requestQueue = [];
        this.activeRequests = new Map();
        
        // Progressive loading state
        this.progressiveCallbacks = new Map();
        
        // Progress tracking
        this.progressTimers = new Map();
        
        this.initializeCircuitBreaker();
        
        this.log('PropertyApiService initialized with enhanced performance config:', this.config);
    }

    /**
     * Clean up progress tracking for a request
     */
    cleanupProgressTracking(requestId) {
        // Clear progress timer
        if (this.progressTimers.has(requestId)) {
            clearInterval(this.progressTimers.get(requestId));
            this.progressTimers.delete(requestId);
        }
        
        // Remove active request tracking
        if (this.activeRequests.has(requestId)) {
            this.activeRequests.delete(requestId);
        }
    }

    /**
     * Start progress tracking for a request
     */
    startProgressTracking(requestId, options = {}) {
        // Clean up any existing tracking for this request
        this.cleanupProgressTracking(requestId);
        
        const startTime = Date.now();
        this.activeRequests.set(requestId, { startTime, options });
        
        // Set up progress reporting
        if (options.onProgress) {
            const progressInterval = setInterval(() => {
                const elapsed = Date.now() - startTime;
                const seconds = Math.floor(elapsed / 1000);
                
                // Stop if request is no longer active
                if (!this.activeRequests.has(requestId)) {
                    clearInterval(progressInterval);
                    return;
                }
                
                options.onProgress({
                    type: 'progress',
                    timeElapsed: elapsed,
                    message: `Loading... (${seconds}s)`
                });
            }, 2000);
            
            this.progressTimers.set(requestId, progressInterval);
        }
    }

    /**
     * Main method to get properties with enhanced performance features
     * @param {Object} filters - Filter object from global state
     * @param {number} page - Page number for pagination
     * @param {Object} options - Additional options including progressive callback
     * @returns {Promise<Object>} - { properties, totalPages, totalCount }
     */
    async getProperties(filters = {}, page = 1, options = {}) {
        const requestId = `props_${Date.now()}_${Math.random().toString(36).substr(2, 9)}`;
        
        try {
            console.log('🔍 DEBUG PropertyApiService.getProperties called with:', { filters, page, options });
            
            // Check if we should limit properties based on multiple cities or zoom level
            const currentZoom = options.zoom || 12;
            const isMultipleCities = filters._multipleCities || (Array.isArray(filters.location) && filters.location.length > 1);
            const cityCount = filters._cityCount || (Array.isArray(filters.location) ? filters.location.length : 1);
            
            // Limit properties if:
            // 1. Multiple cities are detected, OR
            // 2. Zoom level is below threshold for single city
            const shouldLimitProperties = isMultipleCities || (currentZoom < CONFIG.UI.ZOOM_THRESHOLD_FOR_FULL_LOAD && cityCount === 1);
            const propertyLimit = shouldLimitProperties ? CONFIG.UI.INITIAL_LOAD_LIMIT : null;
            
            console.log(`📊 Performance Mode: zoom=${currentZoom}, multipleCities=${isMultipleCities}, cityCount=${cityCount}, shouldLimit=${shouldLimitProperties}, limit=${propertyLimit}`);
            
            // Clean filters for API call (remove internal flags)
            const cleanFilters = { ...filters };
            delete cleanFilters._multipleCities;
            delete cleanFilters._cityCount;
            
            // Check circuit breaker
            if (this.circuitBreaker.state === 'OPEN') {
                const timeSinceFailure = Date.now() - this.circuitBreaker.lastFailure;
                if (timeSinceFailure < this.config.CIRCUIT_BREAKER.RECOVERY_TIMEOUT) {
                    console.log('🚫 Circuit breaker OPEN - using fallback');
                    return this.getFallbackProperties(cleanFilters, page);
                } else {
                    this.circuitBreaker.state = 'HALF_OPEN';
                    this.circuitBreaker.successes = 0;
                    console.log('🔄 Circuit breaker transitioning to HALF_OPEN');
                }
            }
            
            // Build API URL with filters and optional limit
            const apiUrl = this.buildApiUrl(cleanFilters, page, propertyLimit);
            console.log('🔍 DEBUG API URL built:', apiUrl);

            // Start progress tracking
            this.startProgressTracking(requestId, options);

            // Make API request with enhanced error handling
            console.log('🔍 DEBUG About to make enhanced API request...');
            const response = await this.makeEnhancedApiRequest(apiUrl, { ...options, requestId });
            
            // Clean up progress tracking
            this.cleanupProgressTracking(requestId);
            
            console.log('🔍 DEBUG API response received:', response ? `${response.length} items` : 'null/undefined');
            
            // Record success for circuit breaker
            this.recordSuccess();
            
            // Process raw API response
            const processedProperties = this.processApiResponse(response);
            console.log('🔍 DEBUG Properties processed:', processedProperties.length, 'properties');
            
            // Apply client-side limiting if needed (backup to server-side limiting)
            const finalProperties = shouldLimitProperties && propertyLimit ? 
                processedProperties.slice(0, propertyLimit) : 
                processedProperties;
            
            const wasLimited = finalProperties.length < processedProperties.length;
            
            // Calculate pagination
            const totalCount = processedProperties.length;
            const itemsPerPage = CONFIG.UI.ITEMS_PER_PAGE;
            const totalPages = Math.ceil(finalProperties.length / itemsPerPage);

            console.log(`🔍 DEBUG Final result: ${finalProperties.length}/${processedProperties.length} properties, limited=${wasLimited}, multipleCities=${isMultipleCities}`);

            const result = {
                properties: finalProperties,
                totalPages,
                totalCount,
                actualCount: finalProperties.length,
                currentPage: page,
                itemsPerPage,
                source: 'api',
                isLimited: shouldLimitProperties,
                wasLimited: wasLimited,
                loadTime: Date.now() - (options.startTime || Date.now()),
                zoomLevel: currentZoom,
                limitReason: isMultipleCities ? 'multiple_cities' : (shouldLimitProperties ? 'zoom_level' : null),
                multipleCities: isMultipleCities,
                cityCount: cityCount
            };

            // Add performance message if properties were limited
            if (shouldLimitProperties) {
                if (isMultipleCities) {
                    result.message = `Showing first ${CONFIG.UI.INITIAL_LOAD_LIMIT} properties from ${cityCount} cities. Focus on a specific city to see all properties.`;
                } else {
                    result.message = CONFIG.UI.LOADING_MESSAGES.PARTIAL_LOAD;
                }
            }

            return result;

        } catch (error) {
            console.error('🔍 DEBUG getProperties error:', error);
            
            // Clean up progress tracking on error
            this.cleanupProgressTracking(requestId);
            
            // Record failure for circuit breaker
            this.recordFailure();
            
            // Try fallback strategies
            if (this.config.FALLBACK_ENABLED) {
                console.log('🔄 Attempting fallback strategies...');
                return this.getFallbackProperties(filters, page);
            }
            
            this.handleError('Failed to get properties', error);
            return {
                properties: [],
                totalPages: 0,
                totalCount: 0,
                currentPage: page,
                itemsPerPage: CONFIG.UI.ITEMS_PER_PAGE,
                source: 'error',
                error: error.message,
                isLimited: false,
                wasLimited: false
            };
        }
    }

    /**
     * Fetch properties method for compatibility with PropertySearchApp
     * @param {Object} filters - Filter object
     * @param {Object} options - Options including page number
     * @returns {Promise<Object>} - Properties data
     */
    async fetchProperties(filters = {}, options = {}) {
        console.log('🔍 DEBUG PropertyApiService.fetchProperties called with:', { filters, options });
        const page = options.page || 1;
        console.log('🔍 DEBUG About to call getProperties with page:', page);
        
        try {
            const result = await this.getProperties(filters, page);
            console.log('🔍 DEBUG getProperties returned:', result);
            return result;
        } catch (error) {
            console.error('🔍 DEBUG fetchProperties error:', error);
            throw error;
        }
    }

    /**
     * Build complete API URL with filters
     * @param {Object} filters - Filter object
     * @param {number} page - Page number
     * @param {number} limit - Optional property limit
     * @returns {string} - Complete API URL
     */
    buildApiUrl(filters = {}, page = 1, limit = null) {
        const baseUrl = ConfigHelpers.getApiUrl('PROPERTIES');
        const queryParams = this.buildQueryParams(filters, page, limit);
        return `${baseUrl}?${queryParams.toString()}`;
    }

    /**
     * Build URLSearchParams from filters
     * @param {Object} filters - Filter object
     * @param {number} page - Page number (optional)
     * @param {number} limit - Optional property limit
     * @returns {URLSearchParams} - Query parameters
     */
    buildQueryParams(filters = {}, page = null, limit = null) {
        const params = new URLSearchParams();

        // Location filter
        if (filters.location) {
            const locations = Array.isArray(filters.location) ? filters.location : [filters.location];
            if (locations.length > 0) {
                params.set('Location', locations.join(','));
            }
        }

        // Property type filter
        if (filters.propertyType) {
            const propertyTypes = Array.isArray(filters.propertyType) ? filters.propertyType : [filters.propertyType];
            if (propertyTypes.length > 0) {
                params.set('PropertyType', propertyTypes.join(','));
            }
        }

        // Price filters
        if (filters.minPrice > 0) params.set('PMin', filters.minPrice);
        if (filters.maxPrice > 0) params.set('PMax', filters.maxPrice);

        // Size filters
        if (filters.minSize > 0) params.set('MinSize', filters.minSize);
        if (filters.maxSize > 0) params.set('MaxSize', filters.maxSize);

        // Handle minBuilt as MinSize if minSize is not set
        if (filters.minSize === 0 && filters.minBuilt > 0) {
            params.set('MinSize', filters.minBuilt);
        }

        // Room filters
        if (filters.bedrooms) {
            const bedrooms = Array.isArray(filters.bedrooms) ? filters.bedrooms : [filters.bedrooms];
            if (bedrooms.length > 0) {
                params.set('Beds', bedrooms.join(','));
            }
        }

        if (filters.bathrooms) {
            const bathrooms = Array.isArray(filters.bathrooms) ? filters.bathrooms : [filters.bathrooms];
            if (bathrooms.length > 0) {
                params.set('Baths', bathrooms.join(','));
            }
        }

        // Features filter - build from quick filters and additional features
        const features = this.buildFeaturesArray(filters);
        if (features.length > 0) {
            params.set('Features', features.join(','));
        }

        // Sort order
        if (filters.sortOrder && filters.sortOrder !== 'default') {
            params.set('SortOrder', filters.sortOrder);
        }

        // Reference filter
        if (filters.reference && filters.reference.trim() !== '') {
            params.set('rsoref', filters.reference.trim());
        }

        // Page number (if provided)
        if (page && page > 1) {
            params.set('page', page);
        }

        // Limit filter
        if (limit) {
            params.set('limit', limit);
        }

        return params;
    }

    /**
     * Build features array from quick filters and additional features
     * @param {Object} filters - Filter object
     * @returns {Array} - Array of feature parameter names
     */
    buildFeaturesArray(filters) {
        const features = [];
        const quickFilterMapping = CONFIG.FILTERS.QUICK_FILTER_MAPPING;

        // Map quick filters to their API parameter names
        if (filters.beach) features.push(quickFilterMapping['frontline-beach']);
        if (filters.golf) features.push(quickFilterMapping['frontline-golf']);
        if (filters.exclusive) features.push(quickFilterMapping['exclusive-offers']);
        if (filters.modern) features.push(quickFilterMapping['modern']);
        if (filters.new) features.push(quickFilterMapping['new-development']);

        // Additional feature mappings (these might need API parameter mapping)
        if (filters.seaview) features.push('1Views1'); // Sea Views
        if (filters.investment) features.push('1Category7'); // Investment

        // Add other features from the features filter
        if (filters.features && filters.features !== 'any') {
            const additionalFeatures = filters.features.split(',').filter(f => f.trim());
            features.push(...additionalFeatures);
        }

        // Remove duplicates and empty values
        return [...new Set(features.filter(Boolean))];
    }

    /**
     * Enhanced API request with progressive loading and better error handling
     */
    async makeEnhancedApiRequest(url, options = {}) {
        let lastError;
        
        // Check if we should wait for other requests to complete
        if (this.activeRequests.size >= this.config.CONCURRENT_REQUESTS) {
            console.log('🚦 Request queue: waiting for slot...');
            await this.waitForRequestSlot();
        }
        
        const requestId = options.requestId || `props_${Date.now()}_${Math.random().toString(36).substr(2, 9)}`;
        this.activeRequests.set(requestId, true);
        
        try {
            for (let attempt = 1; attempt <= this.config.RETRY_ATTEMPTS; attempt++) {
                try {
                    this.log(`Enhanced API request attempt ${attempt}/${this.config.RETRY_ATTEMPTS}:`, url);

                    const controller = new AbortController();
                    
                    // Set up timeout
                    const timeoutId = setTimeout(() => {
                        console.log(`⏰ Request timeout after ${this.config.TIMEOUT}ms`);
                        controller.abort();
                    }, this.config.TIMEOUT);

                    // Set up progress updates
                    const startTime = Date.now();
                    let progressTimer = null;
                    
                    if (options.onProgress) {
                        progressTimer = setInterval(() => {
                            const elapsed = Date.now() - startTime;
                            options.onProgress({
                                type: 'progress',
                                timeElapsed: elapsed,
                                message: `Loading... (${Math.floor(elapsed / 1000)}s)`
                            });
                        }, 2000); // Update every 2 seconds
                    }

                    const response = await fetch(url, {
                        method: 'GET',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json'
                        },
                        signal: controller.signal
                    });

                    clearTimeout(timeoutId);
                    if (progressTimer) clearInterval(progressTimer);

                    if (!response.ok) {
                        throw new Error(`HTTP ${response.status}: ${response.statusText}`);
                    }

                    const data = await response.json();

                    if (!data || !Array.isArray(data)) {
                        throw new Error('Invalid API response format');
                    }

                    const loadTime = Date.now() - startTime;
                    this.log(`✅ API request successful in ${loadTime}ms, received ${data.length} properties`);
                    
                    if (options.onProgress) {
                        options.onProgress({
                            type: 'success',
                            timeElapsed: loadTime,
                            message: `Loaded ${data.length} properties`,
                            count: data.length
                        });
                    }
                    
                    return data;

                } catch (error) {
                    lastError = error;
                    const errorType = error.name === 'AbortError' ? 'timeout' : 'error';
                    
                    this.log(`❌ API request attempt ${attempt} failed (${errorType}):`, error.message);

                    if (options.onProgress) {
                        options.onProgress({
                            type: errorType,
                            message: `Attempt ${attempt} failed: ${error.message}`,
                            error: error.message
                        });
                    }

                    // Don't retry timeouts or on last attempt
                    if (error.name === 'AbortError' || attempt === this.config.RETRY_ATTEMPTS) {
                        break;
                    }

                    // Progressive backoff delay
                    const delay = this.config.RETRY_DELAY * Math.pow(1.5, attempt - 1);
                    console.log(`⏳ Waiting ${delay}ms before retry...`);
                    await this.sleep(delay);
                }
            }
        } finally {
            this.activeRequests.delete(requestId);
            this.processRequestQueue();
        }

        throw lastError;
    }

    /**
     * Process raw API response into standardized property objects
     * @param {Array} rawProperties - Raw properties from API
     * @returns {Array} - Processed property objects
     */
    processApiResponse(rawProperties) {
        if (!Array.isArray(rawProperties)) {
            this.log('Invalid API response: not an array');
            return [];
        }

        this.log(`Processing ${rawProperties.length} raw properties`);

        // Create a map to track coordinates and their counts for offset calculation
        const coordinateMap = new Map();

        return rawProperties.map(property => {
            try {
                return this.processProperty(property, coordinateMap);
            } catch (error) {
                this.handleError(`Failed to process property ${property.reference || 'unknown'}`, error);
                return null;
            }
        }).filter(Boolean); // Remove null entries
    }

    /**
     * Process a single property
     * @param {Object} property - Raw property data
     * @param {Map} coordinateMap - Map for tracking coordinate usage
     * @returns {Object} - Processed property object
     */
    processProperty(property, coordinateMap) {
        // Get and validate coordinates
        let { latitude, longitude } = this.processCoordinates(property);

        // Handle coordinate offsets for properties at the same location
        const { lat: offsetLat, lng: offsetLng } = this.calculatePropertyOffset(
            property, latitude, longitude, coordinateMap
        );

        // Apply offset to coordinates
        const finalLatitude = latitude + offsetLat;
        const finalLongitude = longitude + offsetLng;

        // Return standardized property object
        return {
            id: property.reference || `prop_${Date.now()}_${Math.random()}`,
            reference: property.reference || '',
            title: property.reference || 'Property',
            price: this.parseNumber(property.price) || 0,
            location: property.location || 'Location not specified',
            beds: property.beds || '',
            baths: property.baths || '',
            propertySize: this.parseNumber(property.propertySize) || '',
            area: this.parseNumber(property.area) || '',
            image: property.pictureUrl || '',
            status: 'For Sale',
            propertyType: property.propertyType || 'Property',
            latitude: finalLatitude,
            longitude: finalLongitude,
            originalLatitude: latitude,
            originalLongitude: longitude,
            province: property.province || '',
            description: property.description || '',
            features: property.features || [],
            dateAdded: property.dateAdded || new Date().toISOString(),
            isFeatured: Boolean(property.isFeatured),
            isNew: Boolean(property.isNew),
            isReduced: Boolean(property.isReduced),
            url: property.propertyUrl || '',
            source: 'api'
        };
    }

    /**
     * Process and validate property coordinates
     * @param {Object} property - Raw property data
     * @returns {Object} - { latitude, longitude }
     */
    processCoordinates(property) {
        let latitude = parseFloat(property.gps_x);
        let longitude = parseFloat(property.gps_y);

        // Validate coordinates using config helper
        if (!ConfigHelpers.validateCoordinates(latitude, longitude)) {
            this.log(`Invalid coordinates for property ${property.reference}: (${property.gps_x}, ${property.gps_y})`);
            
            // Use random Spain coordinates as fallback
            const randomCoords = this.getRandomSpainCoordinates();
            latitude = randomCoords.latitude;
            longitude = randomCoords.longitude;
        }

        return { latitude, longitude };
    }

    /**
     * Calculate property offset for properties at the same coordinates
     * @param {Object} property - Property data
     * @param {number} latitude - Property latitude
     * @param {number} longitude - Property longitude
     * @param {Map} coordinateMap - Map tracking coordinate usage
     * @returns {Object} - { lat, lng } offset
     */
    calculatePropertyOffset(property, latitude, longitude, coordinateMap) {
        const coordKey = `${latitude.toFixed(6)},${longitude.toFixed(6)}`;
        const propertyKey = `${property.reference}-${coordKey}`;

        // Check if we already have an offset for this property
        if (this.propertyOffsets.has(propertyKey)) {
            return this.propertyOffsets.get(propertyKey);
        }

        // Get the count of properties at this coordinate
        const count = coordinateMap.get(coordKey) || 0;
        coordinateMap.set(coordKey, count + 1);

        // Generate offset (only if there are multiple properties at same location)
        const offset = count > 0 ? this.deterministicOffset(property.reference, count) : { lat: 0, lng: 0 };

        // Store the offset for future use
        this.propertyOffsets.set(propertyKey, offset);

        return offset;
    }

    /**
     * Generate deterministic offset for properties at same coordinates
     * @param {string} reference - Property reference
     * @param {number} count - Count of properties at this coordinate
     * @returns {Object} - { lat, lng } offset
     */
    deterministicOffset(reference, count) {
        // Create hash from reference
        const hash = reference.split('').reduce((a, b) => {
            a = ((a << 5) - a) + b.charCodeAt(0);
            return a & a; // Convert to 32-bit integer
        }, 0);

        // Generate offset based on hash and count
        const angle = (hash % 360) * (Math.PI / 180);
        const distance = 0.0001 * (count + 1); // Small offset in degrees

        return {
            lat: Math.cos(angle) * distance,
            lng: Math.sin(angle) * distance
        };
    }

    /**
     * Get random coordinates within Spain bounds
     * @returns {Object} - { latitude, longitude }
     */
    getRandomSpainCoordinates() {
        // Spain bounding box (approximate)
        const minLat = 36.0;
        const maxLat = 43.8;
        const minLng = -9.3;
        const maxLng = 3.3;

        return {
            latitude: minLat + Math.random() * (maxLat - minLat),
            longitude: minLng + Math.random() * (maxLng - minLng)
        };
    }

    /**
     * Parse number from string or return original if already number
     * @param {*} value - Value to parse
     * @returns {number|null} - Parsed number or null
     */
    parseNumber(value) {
        if (typeof value === 'number') return value;
        if (typeof value === 'string') {
            const parsed = parseFloat(value.replace(/[^\d.-]/g, ''));
            return isNaN(parsed) ? null : parsed;
        }
        return null;
    }

    /**
     * Sleep utility for retry delays
     * @param {number} ms - Milliseconds to sleep
     * @returns {Promise} - Sleep promise
     */
    sleep(ms) {
        return new Promise(resolve => setTimeout(resolve, ms));
    }

    /**
     * Error handling
     * @param {string} message - Error message
     * @param {Error} error - Error object
     */
    handleError(message, error) {
        console.error(`[PropertyApiService] ${message}:`, error);
        
        // Could emit events here for centralized error handling
        if (this.eventBus) {
            this.eventBus.emit('api:error', { message, error });
        }
    }

    /**
     * Logging utility
     * @param {...any} args - Log arguments
     */
    log(...args) {
        if (ConfigHelpers.isDebugEnabled('API')) {
            console.log('[PropertyApiService]', ...args);
        }
    }

    /**
     * Get service statistics
     * @returns {Object} - Service statistics
     */
    getStats() {
        return {
            offsetsCache: this.propertyOffsets.size,
            config: this.config
        };
    }

    /**
     * Clear cached data
     */
    clearCache() {
        this.propertyOffsets.clear();
        this.log('Cache cleared');
    }

    /**
     * Destroy service and cleanup
     */
    destroy() {
        this.clearCache();
        this.log('PropertyApiService destroyed');
    }

    // Circuit breaker methods
    recordSuccess() {
        this.circuitBreaker.successes++;
        if (this.circuitBreaker.state === 'HALF_OPEN') {
            this.circuitBreaker.state = 'CLOSED';
            this.circuitBreaker.failures = 0;
            this.circuitBreaker.lastFailure = null;
            console.log('🟢 Circuit breaker CLOSED');
        }
    }

    recordFailure() {
        this.circuitBreaker.failures++;
        this.circuitBreaker.lastFailure = Date.now();
        if (this.circuitBreaker.state === 'CLOSED' && this.circuitBreaker.failures >= this.config.CIRCUIT_BREAKER.FAILURE_THRESHOLD) {
            this.circuitBreaker.state = 'OPEN';
            console.log('🔴 Circuit breaker OPEN');
        }
    }

    /**
     * Fallback strategies when main API fails
     */
    async getFallbackProperties(filters, page) {
        console.log('🔄 Executing fallback strategies for:', { filters, page });
        
        try {
            // Strategy 1: Try with simplified filters
            const simplifiedFilters = this.simplifyFilters(filters);
            if (JSON.stringify(simplifiedFilters) !== JSON.stringify(filters)) {
                console.log('📝 Trying simplified filters:', simplifiedFilters);
                try {
                    const result = await this.getProperties(simplifiedFilters, page, { isFallback: true });
                    if (result.properties.length > 0) {
                        result.source = 'fallback-simplified';
                        result.message = 'Some filters were simplified due to server load';
                        return result;
                    }
                } catch (error) {
                    console.log('Simplified filters failed:', error.message);
                }
            }

            // Strategy 2: Try cached data from other cities
            console.log('💾 Checking cache for alternative locations...');
            const cachedResult = await this.getCachedAlternatives(filters, page);
            if (cachedResult) {
                cachedResult.source = 'fallback-cache';
                cachedResult.message = 'Showing cached results from similar search';
                return cachedResult;
            }

            // Strategy 3: Return mock data as last resort
            console.log('🔧 Returning fallback data...');
            return {
                properties: this.getMockProperties(filters),
                totalPages: 1,
                totalCount: 3,
                currentPage: page,
                itemsPerPage: CONFIG.UI.ITEMS_PER_PAGE,
                source: 'fallback-mock',
                message: 'Server temporarily unavailable. Showing sample properties.'
            };

        } catch (error) {
            console.error('All fallback strategies failed:', error);
            return {
                properties: [],
                totalPages: 0,
                totalCount: 0,
                currentPage: page,
                itemsPerPage: CONFIG.UI.ITEMS_PER_PAGE,
                source: 'fallback-error',
                error: 'All systems temporarily unavailable'
            };
        }
    }

    /**
     * Simplify filters to reduce server load
     */
    simplifyFilters(filters) {
        const simplified = { ...filters };
        
        // Remove complex filters that might cause timeouts
        delete simplified.features;
        delete simplified.advanced;
        
        // Simplify location to single city if array
        if (Array.isArray(simplified.location)) {
            simplified.location = simplified.location[0];
        }
        
        // Remove price ranges if very specific
        if (simplified.minPrice && simplified.maxPrice && 
            simplified.maxPrice - simplified.minPrice < 50000) {
            delete simplified.maxPrice;
        }
        
        return simplified;
    }

    /**
     * Get cached alternatives from similar searches
     */
    async getCachedAlternatives(filters, page) {
        // This would integrate with the cache service
        // For now, return null to indicate no cached alternatives
        return null;
    }

    /**
     * Generate mock properties for fallback
     */
    getMockProperties(filters) {
        const location = Array.isArray(filters.location) ? filters.location[0] : filters.location || 'Costa del Sol';
        const coords = ConfigHelpers.getCityCoordinates(location);
        
        return [
            {
                id: 'fallback-1',
                reference: 'TEMP001',
                title: `Sample Property in ${location}`,
                price: filters.minPrice || 250000,
                location: location,
                beds: '2',
                baths: '2',
                propertySize: '100',
                area: '100',
                image: '/placeholder-property.jpg',
                status: 'For Sale',
                propertyType: filters.propertyType || 'Apartment',
                latitude: coords.lat,
                longitude: coords.lng,
                province: location,
                description: 'This is sample data shown while the server is temporarily unavailable.',
                features: [],
                dateAdded: new Date().toISOString(),
                isFeatured: false,
                isNew: false,
                isReduced: false,
                url: '#',
                source: 'fallback'
            },
            {
                id: 'fallback-2',
                reference: 'TEMP002',
                title: `Another Property in ${location}`,
                price: (filters.minPrice || 250000) + 50000,
                location: location,
                beds: '3',
                baths: '2',
                propertySize: '120',
                area: '120',
                image: '/placeholder-property.jpg',
                status: 'For Sale',
                propertyType: filters.propertyType || 'Villa',
                latitude: coords.lat + 0.001,
                longitude: coords.lng + 0.001,
                province: location,
                description: 'This is sample data shown while the server is temporarily unavailable.',
                features: [],
                dateAdded: new Date().toISOString(),
                isFeatured: false,
                isNew: false,
                isReduced: false,
                url: '#',
                source: 'fallback'
            }
        ];
    }

    /**
     * Wait for available request slot
     */
    async waitForRequestSlot() {
        return new Promise((resolve) => {
            const checkSlot = () => {
                if (this.activeRequests.size < this.config.CONCURRENT_REQUESTS) {
                    resolve();
                } else {
                    setTimeout(checkSlot, 100);
                }
            };
            checkSlot();
        });
    }

    /**
     * Process queued requests
     */
    processRequestQueue() {
        if (this.requestQueue.length > 0 && this.activeRequests.size < this.config.CONCURRENT_REQUESTS) {
            const nextRequest = this.requestQueue.shift();
            if (nextRequest) {
                nextRequest();
            }
        }
    }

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
}

export default PropertyApiService; 