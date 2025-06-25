/**
 * PropertyCacheService - Handles caching of property data
 * Implements intelligent caching strategies for better performance
 */

import { CONFIG } from '../core/Config.js';

export class PropertyCacheService {
    constructor(config = {}) {
        this.config = {
            ...CONFIG.PERFORMANCE,
            ...config
        };
        
        // Cache storage
        this.cache = new Map();
        this.metadata = new Map();
        
        // Cache statistics
        this.stats = {
            hits: 0,
            misses: 0,
            sets: 0,
            evictions: 0,
            totalRequests: 0
        };

        this.log('PropertyCacheService initialized with config:', this.config);
    }

    /**
     * Cache properties with a specific key
     * @param {string} key - Cache key
     * @param {Array} properties - Properties to cache
     * @param {Object} options - Caching options
     */
    cacheProperties(key, properties, options = {}) {
        try {
            const {
                ttl = this.config.CACHE_TTL,
                tags = [],
                priority = 1
            } = options;

            // Check if we need to evict old entries
            this.ensureSpace();

            // Create cache entry
            const entry = {
                data: Array.isArray(properties) ? [...properties] : properties,
                timestamp: Date.now(),
                ttl,
                tags: new Set(tags),
                priority,
                accessCount: 0,
                lastAccess: Date.now()
            };

            // Store in cache
            this.cache.set(key, entry);
            this.metadata.set(key, {
                size: this.calculateSize(properties),
                created: Date.now(),
                updated: Date.now()
            });

            this.stats.sets++;
            this.log(`Cached ${Array.isArray(properties) ? properties.length : 1} properties with key: ${key}`);

        } catch (error) {
            this.handleError('Failed to cache properties', error);
        }
    }

    /**
     * Get cached properties by key
     * @param {string} key - Cache key
     * @returns {Array|null} - Cached properties or null if not found/expired
     */
    getCachedProperties(key) {
        this.stats.totalRequests++;

        try {
            const entry = this.cache.get(key);
            
            if (!entry) {
                this.stats.misses++;
                this.log(`Cache miss for key: ${key}`);
                return null;
            }

            // Check if entry has expired
            if (this.isExpired(entry)) {
                this.log(`Cache entry expired for key: ${key}`);
                this.invalidateKey(key);
                this.stats.misses++;
                return null;
            }

            // Update access information
            entry.accessCount++;
            entry.lastAccess = Date.now();

            this.stats.hits++;
            this.log(`Cache hit for key: ${key}, returning ${Array.isArray(entry.data) ? entry.data.length : 1} properties`);
            
            // Return deep copy to prevent mutations
            return Array.isArray(entry.data) ? [...entry.data] : entry.data;

        } catch (error) {
            this.handleError('Failed to get cached properties', error);
            this.stats.misses++;
            return null;
        }
    }

    /**
     * Get filtered properties from cache
     * @param {Object} filters - Filter object
     * @returns {Array} - Filtered properties
     */
    getFilteredProperties(filters) {
        const cacheKey = this.generateFilterKey(filters);
        
        // First try to get exact match
        let cachedProperties = this.getCachedProperties(cacheKey);
        if (cachedProperties) {
            return cachedProperties;
        }

        // Try to find a broader cached result we can filter
        const broadCacheKey = this.generateBroadFilterKey(filters);
        const broadCachedProperties = this.getCachedProperties(broadCacheKey);
        
        if (broadCachedProperties) {
            this.log(`Filtering cached properties for filters:`, filters);
            const filteredProperties = this.filterProperties(broadCachedProperties, filters);
            
            // Cache the filtered result for future use
            this.cacheProperties(cacheKey, filteredProperties, {
                ttl: this.config.CACHE_TTL / 2, // Shorter TTL for filtered results
                tags: ['filtered']
            });
            
            return filteredProperties;
        }

        return [];
    }

    /**
     * Filter properties based on filter object
     * @param {Array} properties - Properties to filter
     * @param {Object} filters - Filter object
     * @returns {Array} - Filtered properties
     */
    filterProperties(properties, filters) {
        return properties.filter(property => {
            // Location filter
            if (filters.location) {
                const locations = Array.isArray(filters.location) ? filters.location : [filters.location];
                if (!locations.includes(property.location) && !locations.includes(property.province)) {
                    return false;
                }
            }

            // Property type filter
            if (filters.propertyType && filters.propertyType !== '') {
                const propertyTypes = Array.isArray(filters.propertyType) ? filters.propertyType : [filters.propertyType];
                if (!propertyTypes.includes(property.propertyType)) {
                    return false;
                }
            }

            // Price filters
            if (filters.minPrice > 0 && property.price < filters.minPrice) {
                return false;
            }
            if (filters.maxPrice > 0 && property.price > filters.maxPrice) {
                return false;
            }

            // Size filters
            if (filters.minSize > 0 && property.propertySize < filters.minSize) {
                return false;
            }
            if (filters.maxSize > 0 && property.propertySize > filters.maxSize) {
                return false;
            }

            // Room filters
            if (filters.bedrooms > 0 && property.beds < filters.bedrooms) {
                return false;
            }
            if (filters.bathrooms > 0 && property.baths < filters.bathrooms) {
                return false;
            }

            // Feature filters (simplified - would need proper feature matching)
            if (filters.beach && !property.features?.includes('beach')) {
                return false;
            }
            if (filters.golf && !property.features?.includes('golf')) {
                return false;
            }

            return true;
        });
    }

    /**
     * Generate cache key from filters
     * @param {Object} filters - Filter object
     * @returns {string} - Cache key
     */
    generateFilterKey(filters) {
        const keyParts = [];
        
        // Add each filter to the key
        if (filters.location) {
            const locations = Array.isArray(filters.location) ? filters.location.sort() : [filters.location];
            keyParts.push(`loc:${locations.join(',')}`);
        }
        if (filters.propertyType) keyParts.push(`type:${filters.propertyType}`);
        if (filters.minPrice > 0) keyParts.push(`pmin:${filters.minPrice}`);
        if (filters.maxPrice > 0) keyParts.push(`pmax:${filters.maxPrice}`);
        if (filters.minSize > 0) keyParts.push(`smin:${filters.minSize}`);
        if (filters.maxSize > 0) keyParts.push(`smax:${filters.maxSize}`);
        if (filters.bedrooms > 0) keyParts.push(`beds:${filters.bedrooms}`);
        if (filters.bathrooms > 0) keyParts.push(`baths:${filters.bathrooms}`);
        
        // Quick filters
        if (filters.beach) keyParts.push('beach');
        if (filters.golf) keyParts.push('golf');
        if (filters.exclusive) keyParts.push('exclusive');
        if (filters.modern) keyParts.push('modern');
        if (filters.new) keyParts.push('new');
        
        if (filters.reference) keyParts.push(`ref:${filters.reference}`);
        
        return `props:${keyParts.join('|')}`;
    }

    /**
     * Generate broader cache key for fallback filtering
     * @param {Object} filters - Filter object
     * @returns {string} - Broad cache key
     */
    generateBroadFilterKey(filters) {
        const keyParts = [];
        
        // Only include major filters for broad key
        if (filters.location) {
            const locations = Array.isArray(filters.location) ? filters.location.sort() : [filters.location];
            keyParts.push(`loc:${locations.join(',')}`);
        }
        if (filters.propertyType) keyParts.push(`type:${filters.propertyType}`);
        
        return `props:broad:${keyParts.join('|')}`;
    }

    /**
     * Invalidate cache entries by key or pattern
     * @param {string|RegExp} pattern - Key or pattern to invalidate
     */
    invalidateCache(pattern) {
        let invalidatedCount = 0;

        if (typeof pattern === 'string') {
            // Invalidate specific key
            if (this.cache.has(pattern)) {
                this.cache.delete(pattern);
                this.metadata.delete(pattern);
                invalidatedCount = 1;
            }
        } else if (pattern instanceof RegExp) {
            // Invalidate by pattern
            for (const key of this.cache.keys()) {
                if (pattern.test(key)) {
                    this.cache.delete(key);
                    this.metadata.delete(key);
                    invalidatedCount++;
                }
            }
        }

        this.log(`Invalidated ${invalidatedCount} cache entries`);
    }

    /**
     * Invalidate cache entries by tags
     * @param {Array|string} tags - Tags to invalidate
     */
    invalidateByTags(tags) {
        const tagsArray = Array.isArray(tags) ? tags : [tags];
        let invalidatedCount = 0;

        for (const [key, entry] of this.cache.entries()) {
            if (tagsArray.some(tag => entry.tags.has(tag))) {
                this.cache.delete(key);
                this.metadata.delete(key);
                invalidatedCount++;
            }
        }

        this.log(`Invalidated ${invalidatedCount} cache entries by tags:`, tagsArray);
    }

    /**
     * Invalidate specific key
     * @param {string} key - Key to invalidate
     */
    invalidateKey(key) {
        if (this.cache.has(key)) {
            this.cache.delete(key);
            this.metadata.delete(key);
            this.log(`Invalidated cache key: ${key}`);
        }
    }

    /**
     * Check if cache entry has expired
     * @param {Object} entry - Cache entry
     * @returns {boolean} - Whether entry has expired
     */
    isExpired(entry) {
        return Date.now() - entry.timestamp > entry.ttl;
    }

    /**
     * Ensure cache doesn't exceed size limits
     */
    ensureSpace() {
        if (this.cache.size >= this.config.MAX_CACHE_SIZE) {
            this.evictLeastRecentlyUsed();
        }
    }

    /**
     * Evict least recently used cache entries
     */
    evictLeastRecentlyUsed() {
        const entries = Array.from(this.cache.entries())
            .map(([key, entry]) => ({ key, ...entry }))
            .sort((a, b) => {
                // Sort by priority first, then by last access time
                if (a.priority !== b.priority) {
                    return a.priority - b.priority; // Lower priority first
                }
                return a.lastAccess - b.lastAccess; // Older access first
            });

        // Remove 25% of entries to avoid frequent evictions
        const toRemove = Math.ceil(this.config.MAX_CACHE_SIZE * 0.25);
        
        for (let i = 0; i < toRemove && entries.length > 0; i++) {
            const entry = entries[i];
            this.cache.delete(entry.key);
            this.metadata.delete(entry.key);
            this.stats.evictions++;
        }

        this.log(`Evicted ${toRemove} cache entries`);
    }

    /**
     * Calculate size of data for cache management
     * @param {*} data - Data to calculate size for
     * @returns {number} - Estimated size
     */
    calculateSize(data) {
        // Simple size estimation - could be more sophisticated
        if (Array.isArray(data)) {
            return data.length;
        }
        return 1;
    }

    /**
     * Clear all cache entries
     */
    clearAll() {
        const size = this.cache.size;
        this.cache.clear();
        this.metadata.clear();
        this.log(`Cleared all ${size} cache entries`);
    }

    /**
     * Clean up expired entries
     */
    cleanup() {
        let cleanedCount = 0;
        const now = Date.now();

        for (const [key, entry] of this.cache.entries()) {
            if (now - entry.timestamp > entry.ttl) {
                this.cache.delete(key);
                this.metadata.delete(key);
                cleanedCount++;
            }
        }

        if (cleanedCount > 0) {
            this.log(`Cleaned up ${cleanedCount} expired cache entries`);
        }
    }

    /**
     * Get cache statistics
     * @returns {Object} - Cache statistics
     */
    getStats() {
        const hitRate = this.stats.totalRequests > 0 ? 
            (this.stats.hits / this.stats.totalRequests * 100).toFixed(2) : 0;

        return {
            ...this.stats,
            hitRate: `${hitRate}%`,
            cacheSize: this.cache.size,
            memoryUsage: this.getMemoryUsage()
        };
    }

    /**
     * Get memory usage estimation
     * @returns {Object} - Memory usage info
     */
    getMemoryUsage() {
        let totalSize = 0;
        let entryCount = 0;

        for (const [key, metadata] of this.metadata.entries()) {
            totalSize += metadata.size || 1;
            entryCount++;
        }

        return {
            totalEntries: entryCount,
            estimatedSize: totalSize,
            maxSize: this.config.MAX_CACHE_SIZE
        };
    }

    /**
     * Get cache contents for debugging
     * @returns {Object} - Cache contents
     */
    getDebugInfo() {
        const entries = {};
        
        for (const [key, entry] of this.cache.entries()) {
            entries[key] = {
                timestamp: entry.timestamp,
                ttl: entry.ttl,
                accessCount: entry.accessCount,
                lastAccess: entry.lastAccess,
                tags: Array.from(entry.tags),
                expired: this.isExpired(entry),
                dataSize: Array.isArray(entry.data) ? entry.data.length : 1
            };
        }

        return {
            entries,
            stats: this.getStats(),
            config: this.config
        };
    }

    /**
     * Preload cache with common queries
     * @param {Array} commonFilters - Array of common filter combinations
     */
    async preloadCache(commonFilters = []) {
        this.log('Preloading cache with common filters...');
        
        // Default common filters if none provided
        if (commonFilters.length === 0) {
            commonFilters = [
                { location: 'Málaga' },
                { location: 'Marbella' },
                { location: 'Estepona' },
                { propertyType: 'Villa' },
                { propertyType: 'Apartment' },
                { minPrice: 250000, maxPrice: 500000 },
                { minPrice: 500000, maxPrice: 1000000 }
            ];
        }

        for (const filters of commonFilters) {
            const key = this.generateFilterKey(filters);
            if (!this.cache.has(key)) {
                // This would typically make an API call to preload
                // For now, we'll just mark the cache as needing this data
                this.log(`Would preload cache for filters:`, filters);
            }
        }
    }

    /**
     * Start automatic cleanup interval
     * @param {number} interval - Cleanup interval in milliseconds
     */
    startAutoCleanup(interval = 60000) { // Default: 1 minute
        if (this.cleanupInterval) {
            clearInterval(this.cleanupInterval);
        }

        this.cleanupInterval = setInterval(() => {
            this.cleanup();
        }, interval);

        this.log(`Started auto-cleanup with ${interval}ms interval`);
    }

    /**
     * Stop automatic cleanup
     */
    stopAutoCleanup() {
        if (this.cleanupInterval) {
            clearInterval(this.cleanupInterval);
            this.cleanupInterval = null;
            this.log('Stopped auto-cleanup');
        }
    }

    /**
     * Error handling
     * @param {string} message - Error message
     * @param {Error} error - Error object
     */
    handleError(message, error) {
        console.error(`[PropertyCacheService] ${message}:`, error);
        
        // Emit error event if event bus is available
        if (window.propertySearchApp?.eventBus) {
            window.propertySearchApp.eventBus.emit('cache:error', { message, error });
        }
    }

    /**
     * Logging utility
     * @param {...any} args - Log arguments
     */
    log(...args) {
        if (CONFIG.DEBUG.ENABLED && CONFIG.DEBUG.LOG_CATEGORIES.PERFORMANCE) {
            console.log('[PropertyCacheService]', ...args);
        }
    }

    /**
     * Destroy service and cleanup
     */
    destroy() {
        this.stopAutoCleanup();
        this.clearAll();
        this.log('PropertyCacheService destroyed');
    }

    /**
     * Clear specific cache entry by key
     * @param {string} key - Cache key to clear
     */
    clearCache(key) {
        if (this.cache.has(key)) {
            this.cache.delete(key);
            this.log(`Cache cleared for key: ${key}`);
        }
    }

    /**
     * Clear all cache entries matching a pattern
     * @param {string} pattern - Pattern to match (e.g., 'props:loc:Málaga')
     */
    clearCacheByPattern(pattern) {
        let clearedCount = 0;
        for (const key of this.cache.keys()) {
            if (key.includes(pattern)) {
                this.cache.delete(key);
                clearedCount++;
            }
        }
        this.log(`Cleared ${clearedCount} cache entries matching pattern: ${pattern}`);
    }

    /**
     * Clear all cache entries
     */
    clearAllCache() {
        const count = this.cache.size;
        this.cache.clear();
        this.log(`Cleared all cache (${count} entries)`);
    }
}

export default PropertyCacheService; 