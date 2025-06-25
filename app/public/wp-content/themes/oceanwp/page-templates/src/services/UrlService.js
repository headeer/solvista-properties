/**
 * UrlService - Handles URL parameter management and browser history
 * Extracted from SearchByMap.updateUrlWithFilters() and initializeFiltersFromUrl()
 */

import { CONFIG } from '../core/Config.js';

export class UrlService {
    constructor(config = {}) {
        this.config = {
            ...CONFIG.FILTERS,
            ...config
        };
        
        // Track URL state for proper handling
        this.locationSetFromUrl = false;
        this.originalLocationParam = null;
        this.mainLocationForUI = null;
        
        this.log('UrlService initialized');
    }

    /**
     * Get filters from current URL parameters
     * @returns {Object} - Filter object parsed from URL
     */
    getFiltersFromUrl() {
        try {
            const urlParams = new URLSearchParams(window.location.search);
            const filters = {};
            
            this.log('🔍 Parsing URL parameters:', window.location.search);
            
            // Parse location (handle comma-separated values)
            const locationParam = urlParams.get('Location');
            if (locationParam) {
                // Split by comma and clean up values
                const locationValues = locationParam.split(',').map(loc => loc.trim()).filter(loc => loc);
                if (locationValues.length === 1) {
                    filters.location = locationValues[0];
                } else if (locationValues.length > 1) {
                    filters.location = locationValues;
                    filters._multipleCities = true;
                    filters._cityCount = locationValues.length;
                }
                this.originalLocationParam = locationParam;
            }
            
            // Parse other parameters
            filters.propertyType = urlParams.get('PropertyType') || '';
            filters.minPrice = this.parseNumber(urlParams.get('PMin'));
            filters.maxPrice = this.parseNumber(urlParams.get('PMax'));
            filters.minSize = this.parseNumber(urlParams.get('SMin'));
            filters.maxSize = this.parseNumber(urlParams.get('SMax'));
            filters.bedrooms = this.parseNumber(urlParams.get('Beds'));
            filters.bathrooms = this.parseNumber(urlParams.get('Baths'));
            filters.reference = urlParams.get('Reference') || '';
            filters.sortOrder = urlParams.get('sort') || 'default';
            
            // Quick filters
            filters.beach = urlParams.has('beach');
            filters.golf = urlParams.has('golf');
            filters.exclusive = urlParams.has('exclusive');
            filters.modern = urlParams.has('modern');
            filters.new = urlParams.has('new');
            filters.seaview = urlParams.has('seaview');
            filters.investment = urlParams.has('investment');
            
            this.log('🔍 Parsed filters from URL:', filters);
            return filters;
            
        } catch (error) {
            this.log('Error parsing URL filters:', error);
            return {};
        }
    }

    /**
     * Update URL with current filters
     * @param {Object} filters - Current filter state
     */
    updateUrl(filters) {
        try {
            this.log('🔗 Updating URL with filters:', filters);
            
            const url = new URL(window.location);
            
            // Clear existing parameters first
            url.search = '';
            
            // Add filter parameters
            this.addFilterToUrl(url, 'Location', filters.location);
            this.addFilterToUrl(url, 'PropertyType', filters.propertyType);
            this.addFilterToUrl(url, 'PMin', filters.minPrice, 0);
            this.addFilterToUrl(url, 'PMax', filters.maxPrice, 0);
            this.addFilterToUrl(url, 'SMin', filters.minSize, 0);
            this.addFilterToUrl(url, 'SMax', filters.maxSize, 0);
            this.addFilterToUrl(url, 'Beds', filters.bedrooms, 0);
            this.addFilterToUrl(url, 'Baths', filters.bathrooms, 0);
            this.addFilterToUrl(url, 'Reference', filters.reference);
            this.addFilterToUrl(url, 'sort', filters.sortOrder, 'default');
            
            // Quick filters
            if (filters.beach) url.searchParams.set('beach', '1');
            if (filters.golf) url.searchParams.set('golf', '1');
            if (filters.exclusive) url.searchParams.set('exclusive', '1');
            if (filters.modern) url.searchParams.set('modern', '1');
            if (filters.new) url.searchParams.set('new', '1');
            if (filters.seaview) url.searchParams.set('seaview', '1');
            if (filters.investment) url.searchParams.set('investment', '1');
            
            // Update browser URL
            window.history.replaceState({}, '', url);
            this.log('🔗 URL updated:', url.toString());
            
        } catch (error) {
            this.log('Error updating URL:', error);
        }
    }

    /**
     * Add filter parameter to URL
     * @param {URL} url - URL object to modify
     * @param {string} paramName - Parameter name
     * @param {*} value - Parameter value
     * @param {*} defaultValue - Default value to skip
     */
    addFilterToUrl(url, paramName, value, defaultValue = null) {
        if (value !== undefined && value !== null && value !== defaultValue && value !== '') {
            // Handle array values (multiple locations)
            if (Array.isArray(value)) {
                if (value.length > 0) {
                    // Join multiple values with comma
                    url.searchParams.set(paramName, value.join(','));
                }
            } else {
                url.searchParams.set(paramName, value);
            }
        }
    }

    /**
     * Get current URL parameters as object
     * @returns {Object} - Current URL parameters
     */
    getCurrentParams() {
        const urlParams = new URLSearchParams(window.location.search);
        const params = {};
        
        for (const [key, value] of urlParams.entries()) {
            params[key] = value;
        }
        
        return params;
    }

    /**
     * Get specific parameter from URL
     * @param {string} paramName - Parameter name
     * @returns {string|null} - Parameter value or null
     */
    getParam(paramName) {
        const urlParams = new URLSearchParams(window.location.search);
        return urlParams.get(paramName);
    }

    /**
     * Set specific parameter in URL
     * @param {string} paramName - Parameter name
     * @param {string} paramValue - Parameter value
     * @param {boolean} pushState - Whether to push to history
     */
    setParam(paramName, paramValue, pushState = true) {
        const urlParams = new URLSearchParams(window.location.search);
        
        if (paramValue === null || paramValue === undefined || paramValue === '') {
            urlParams.delete(paramName);
        } else {
            urlParams.set(paramName, paramValue);
        }

        const newUrl = `${window.location.pathname}?${urlParams.toString()}`;
        
        if (pushState) {
            window.history.pushState({}, '', newUrl);
        } else {
            window.history.replaceState({}, '', newUrl);
        }
    }

    /**
     * Remove parameter from URL
     * @param {string} paramName - Parameter name to remove
     * @param {boolean} pushState - Whether to push to history
     */
    removeParam(paramName, pushState = true) {
        this.setParam(paramName, null, pushState);
    }

    /**
     * Clear all filter parameters from URL
     * @param {boolean} pushState - Whether to push to history
     */
    clearAllFilters(pushState = true) {
        const urlParams = new URLSearchParams(window.location.search);
        this.clearFilterParams(urlParams, true);
        
        const newUrl = `${window.location.pathname}?${urlParams.toString()}`;
        
        if (pushState) {
            window.history.pushState({}, '', newUrl);
        } else {
            window.history.replaceState({}, '', newUrl);
        }

        // Reset URL state flags
        this.resetUrlState();
    }

    /**
     * Reset URL state flags
     */
    resetUrlState() {
        this.locationSetFromUrl = false;
        this.originalLocationParam = null;
        this.mainLocationForUI = null;
        this.log('URL state reset');
    }

    /**
     * Check if location was set from URL
     * @returns {boolean} - Whether location was set from URL
     */
    isLocationFromUrl() {
        return this.locationSetFromUrl;
    }

    /**
     * Get original location parameter from URL
     * @returns {string|null} - Original location parameter
     */
    getOriginalLocationParam() {
        return this.originalLocationParam;
    }

    /**
     * Get main location for UI display
     * @returns {string|null} - Main location for UI
     */
    getMainLocationForUI() {
        return this.mainLocationForUI;
    }

    /**
     * Create shareable URL with current filters
     * @param {Object} filters - Filter object
     * @returns {string} - Complete shareable URL
     */
    createShareableUrl(filters) {
        const urlParams = new URLSearchParams();
        this.addFiltersToUrl(urlParams, filters);
        
        const baseUrl = `${window.location.protocol}//${window.location.host}${window.location.pathname}`;
        return `${baseUrl}?${urlParams.toString()}`;
    }

    /**
     * Parse URL hash for additional parameters
     * @returns {Object} - Hash parameters
     */
    parseHash() {
        const hash = window.location.hash.substring(1);
        const params = {};
        
        if (hash) {
            const hashParams = new URLSearchParams(hash);
            for (const [key, value] of hashParams.entries()) {
                params[key] = value;
            }
        }
        
        return params;
    }

    /**
     * Update URL hash
     * @param {Object} params - Hash parameters
     */
    updateHash(params) {
        const hashParams = new URLSearchParams();
        
        Object.keys(params).forEach(key => {
            if (params[key] !== null && params[key] !== undefined && params[key] !== '') {
                hashParams.set(key, params[key]);
            }
        });

        window.location.hash = hashParams.toString();
    }

    /**
     * Listen for URL changes (back/forward buttons)
     * @param {Function} callback - Callback function
     * @returns {Function} - Cleanup function
     */
    onUrlChange(callback) {
        const handlePopState = (event) => {
            const filters = this.getFiltersFromUrl();
            callback(filters, event);
        };

        window.addEventListener('popstate', handlePopState);
        
        // Return cleanup function
        return () => {
            window.removeEventListener('popstate', handlePopState);
        };
    }

    /**
     * Validate URL parameters
     * @param {Object} params - Parameters to validate
     * @returns {Object} - Validation result
     */
    validateParams(params) {
        const errors = [];
        const warnings = [];

        // Validate location
        if (params.Location) {
            const locations = params.Location.split(',');
            const validLocations = Object.keys(CONFIG.CITIES);
            
            locations.forEach(location => {
                if (!validLocations.includes(location.trim())) {
                    warnings.push(`Unknown location: ${location}`);
                }
            });
        }

        // Validate price range
        if (params.PMin && params.PMax) {
            const minPrice = parseInt(params.PMin);
            const maxPrice = parseInt(params.PMax);
            
            if (minPrice > maxPrice) {
                errors.push('Minimum price cannot be greater than maximum price');
            }
        }

        // Validate size range
        if (params.MinSize && params.MaxSize) {
            const minSize = parseInt(params.MinSize);
            const maxSize = parseInt(params.MaxSize);
            
            if (minSize > maxSize) {
                errors.push('Minimum size cannot be greater than maximum size');
            }
        }

        return { errors, warnings, isValid: errors.length === 0 };
    }

    /**
     * Error handling
     * @param {string} message - Error message
     * @param {Error} error - Error object
     */
    handleError(message, error) {
        console.error(`[UrlService] ${message}:`, error);
        
        // Emit error event if event bus is available
        if (window.propertySearchApp?.eventBus) {
            window.propertySearchApp.eventBus.emit('url:error', { message, error });
        }
    }

    /**
     * Logging utility
     * @param {...any} args - Log arguments
     */
    log(...args) {
        if (CONFIG.DEBUG.ENABLED && CONFIG.DEBUG.LOG_CATEGORIES.URL) {
            console.log('[UrlService]', ...args);
        }
    }

    /**
     * Get service statistics
     * @returns {Object} - Service statistics
     */
    getStats() {
        return {
            currentUrl: window.location.href,
            locationSetFromUrl: this.locationSetFromUrl,
            originalLocationParam: this.originalLocationParam,
            paramCount: new URLSearchParams(window.location.search).size
        };
    }

    /**
     * Destroy service and cleanup
     */
    destroy() {
        this.resetUrlState();
        this.log('UrlService destroyed');
    }
}

export default UrlService; 