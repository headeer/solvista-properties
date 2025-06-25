/**
 * Enhanced Property Cache System
 * Loads all manual properties once on initialization and filters them locally
 */

class EnhancedPropertyCache {
    constructor() {
        this.cachedProperties = [];
        this.isLoaded = false;
        this.isLoading = false;
        this.config = window.propertySearchConfig || {};
        
    }

    /**
     * Initialize cache by loading all enhanced properties
     */
    async init() {
        if (this.isLoaded || this.isLoading) {
            console.log('🔄 CACHE: Already loaded/loading, returning cached properties');
            return this.cachedProperties;
        }

        console.log('📥 CACHE INIT: Loading all enhanced properties for caching...');
        this.isLoading = true;

        try {
            const response = await fetch(`${this.config.restUrl}solvista/v1/enhanced-properties?cache_all=true&per_page=-1`, {
                method: 'GET',
                headers: {
                    'Content-Type': 'application/json',
                    'X-WP-Nonce': this.config.nonce
                }
            });

            if (!response.ok) {
                throw new Error(`HTTP ${response.status}: ${response.statusText}`);
            }

            const data = await response.json();
            console.log('🔍 CACHE RAW RESPONSE:', data);
            
            // Handle different response formats
            if (data.properties && Array.isArray(data.properties)) {
                this.cachedProperties = data.properties;
            } else if (Array.isArray(data)) {
                this.cachedProperties = data;
            } else {
                console.log('⚠️ CACHE: Unexpected response format:', data);
                this.cachedProperties = [];
            }
            
            this.isLoaded = true;
            this.isLoading = false;

            console.log(`✅ CACHE LOADED: ${this.cachedProperties.length} manual properties cached successfully`);
            console.log('📋 CACHED PROPERTIES:', this.cachedProperties);

            return this.cachedProperties;

        } catch (error) {
            console.error('❌ CACHE ERROR: Failed to load enhanced properties:', error);
            this.isLoading = false;
            this.cachedProperties = [];
            return [];
        }
    }

    /**
     * Get properties filtered by the provided criteria
     */
    getFilteredProperties(filters = {}) {
        console.log('🔍 CACHE FILTER: Starting to filter cached properties');
        console.log('🔍 CACHE FILTER: Input filters =', filters);
        console.log('🔍 CACHE FILTER: Total cached properties =', this.cachedProperties.length);

        if (!this.isLoaded || this.cachedProperties.length === 0) {
            console.log('⚠️ CACHE FILTER: No cached properties available');
            return [];
        }

        let filtered = [...this.cachedProperties];
        let initialCount = filtered.length;

        // Apply location filter
        if (filters.location && (Array.isArray(filters.location) ? filters.location.length > 0 : filters.location.trim())) {
            const beforeLocation = filtered.length;
            
            // Handle both string and array formats
            let locationFilters = [];
            if (Array.isArray(filters.location)) {
                locationFilters = filters.location.map(loc => loc.toLowerCase().trim()).filter(loc => loc);
            } else if (typeof filters.location === 'string') {
                locationFilters = [filters.location.toLowerCase().trim()];
            }
            
            if (locationFilters.length > 0) {
                filtered = filtered.filter(property => {
                    const location = (property.location || '').toLowerCase();
                    const city = (property.city || '').toLowerCase();
                    const province = (property.province || '').toLowerCase();
                    
                    // Check if any of the location filters match
                    return locationFilters.some(locationFilter => 
                        location.includes(locationFilter) || 
                        city.includes(locationFilter) || 
                        province.includes(locationFilter)
                    );
                });
                console.log(`🔍 LOCATION FILTER: ${beforeLocation} → ${filtered.length} (filtered by [${locationFilters.join(', ')}])`);
            }
        }

        // Apply property type filter
        if (filters.propertyType && filters.propertyType.trim()) {
            const beforeType = filtered.length;
            filtered = filtered.filter(property => {
                const type = (property.type || property.propertyType || '').toLowerCase();
                const matches = type.includes(filters.propertyType.toLowerCase());
                return matches;
            });
            console.log(`🔍 TYPE FILTER: ${beforeType} → ${filtered.length} (filtered by "${filters.propertyType}")`);
        }

        // Apply bedroom filter
        if (filters.bedrooms && filters.bedrooms !== '') {
            const beforeBeds = filtered.length;
            const bedroomCount = parseInt(filters.bedrooms);
            filtered = filtered.filter(property => {
                const beds = parseInt(property.bedrooms || property.beds || 0);
                return beds >= bedroomCount;
            });
            console.log(`🔍 BEDROOM FILTER: ${beforeBeds} → ${filtered.length} (≥${bedroomCount} bedrooms)`);
        }

        // Apply bathroom filter
        if (filters.bathrooms && filters.bathrooms !== '') {
            const beforeBaths = filtered.length;
            const bathroomCount = parseInt(filters.bathrooms);
            filtered = filtered.filter(property => {
                const baths = parseInt(property.bathrooms || property.baths || 0);
                return baths >= bathroomCount;
            });
            console.log(`🔍 BATHROOM FILTER: ${beforeBaths} → ${filtered.length} (≥${bathroomCount} bathrooms)`);
        }

        // Apply price filters
        if (filters.minPrice && filters.minPrice !== '') {
            const beforeMinPrice = filtered.length;
            const minPrice = parseInt(filters.minPrice);
            filtered = filtered.filter(property => {
                const price = parseInt(property.price || property.sale_price || 0);
                return price >= minPrice;
            });
            console.log(`🔍 MIN PRICE FILTER: ${beforeMinPrice} → ${filtered.length} (≥€${minPrice})`);
        }

        if (filters.maxPrice && filters.maxPrice !== '') {
            const beforeMaxPrice = filtered.length;
            const maxPrice = parseInt(filters.maxPrice);
            filtered = filtered.filter(property => {
                const price = parseInt(property.price || property.sale_price || 0);
                return price <= maxPrice;
            });
            console.log(`🔍 MAX PRICE FILTER: ${beforeMaxPrice} → ${filtered.length} (≤€${maxPrice})`);
        }

        // Apply reference filter
        if (filters.reference && filters.reference.trim()) {
            const beforeRef = filtered.length;
            const refFilter = filters.reference.toLowerCase().trim();
            filtered = filtered.filter(property => {
                const ref = (property.reference || '').toLowerCase();
                const title = (property.title || '').toLowerCase();
                const matches = ref.includes(refFilter) || title.includes(refFilter);
                return matches;
            });
            console.log(`🔍 REFERENCE FILTER: ${beforeRef} → ${filtered.length} (filtered by "${filters.reference}")`);
        }

        console.log(`✅ CACHE FILTER COMPLETE: ${initialCount} → ${filtered.length} properties after all filters`);
        return filtered;
    }

    /**
     * Get current cache status
     */
    getStatus() {
        return {
            isLoaded: this.isLoaded,
            isLoading: this.isLoading,
            count: this.cachedProperties.length
        };
    }

    /**
     * Clear cache (for debugging)
     */
    clearCache() {
        this.cachedProperties = [];
        this.isLoaded = false;
        this.isLoading = false;
    }
}

// Global instance
window.enhancedPropertyCache = new EnhancedPropertyCache();

// Auto-initialize when page loads
document.addEventListener('DOMContentLoaded', () => {
    // Initialize cache after a short delay to ensure other scripts are loaded
    setTimeout(() => {
        window.enhancedPropertyCache.init();
    }, 500);
});
 