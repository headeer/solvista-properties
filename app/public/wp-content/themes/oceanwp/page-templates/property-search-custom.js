/**
 * Enhanced Property Search with ACF Pro Integration - Live Site Version
 * This EXTENDS the existing working property-map-search.js system
 * Designed to add manual property support to the existing API system
 */

// Configuration for enhanced features
const enhancedConfig = {
    featureMapping: {
        'frontline_beach': 'Frontline Beach',
        'frontline_golf': 'Frontline Golf', 
        'sea_views': 'Sea Views',
        'pool': 'Swimming Pool',
        'garage': 'Garage/Parking',
        'furnished': 'Furnished',
        'new_construction': 'New Construction',
        'renovation_required': 'Renovation Required',
        'investment': 'Investment Property',
        'luxury': 'Luxury Property'
    }
};

/**
 * Enhanced Property Search Extension
 * This waits for and extends the existing SearchByMap system
 */
class PropertySearchEnhancer {
    constructor() {
        this.config = window.propertySearchConfig || {};
        this.originalSearchByMap = null;
        this.enhancementActive = false;


        // Wait for page to load, then enhance
        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', () => this.init());
        } else {
            this.init();
        }
    }

    init() {
        // Wait for searchByMap to be available
        const checkSearchByMap = () => {
            if (window.searchByMap) {
                this.enhanceExistingSystem();
            } else {
                setTimeout(checkSearchByMap, 100);
            }
        };
        
        checkSearchByMap();
    }

    enhanceExistingSystem() {
        const original = this.originalSearchByMap = window.searchByMap;
        
        if (!original) {
            console.log('❌ ENHANCED API: No searchByMap found to enhance');
            return;
        }

        console.log('🔧 ENHANCED API: Enhancing existing searchByMap system...');

        // Store original loadProperties function
        if (original.loadProperties && !original._originalLoadProperties) {
            original._originalLoadProperties = original.loadProperties.bind(original);
        }

        // Enhanced loadProperties with cached manual properties
        original.loadProperties = async (page = 1) => {
            console.log('🔄 ENHANCED API: Starting loadProperties for page:', page);

            try {
                // Call original API function first
                const result = await original._originalLoadProperties(page);
                
                const apiCount = Array.isArray(original.properties) ? original.properties.length : 0;
                console.log(`📡 BEFORE ENHANCEMENT: API Properties = ${apiCount}`);
                
                // Get filtered cached properties
                if (window.enhancedPropertyCache) {
                    console.log('📋 ENHANCED API: Getting filtered cached properties...');
                    
                    // Build filter object from global filters
                    const filters = this.buildFiltersFromGlobals();
                    console.log('🔍 APPLIED FILTERS:', filters);
                    
                    const cachedFiltered = window.enhancedPropertyCache.getFilteredProperties(filters);
                    
                    console.log(`📋 CACHED PROPERTIES: Found ${cachedFiltered.length} matching manual properties`);
                    
                    if (cachedFiltered.length > 0) {
                        // Transform cached properties to match API format
                        const transformedCached = cachedFiltered.map(property => this.transformCachedProperty(property));
                        
                        // Combine properties
                        const combinedProperties = [...(original.properties || []), ...transformedCached];
                        original.properties = combinedProperties;
                        original.allProperties = combinedProperties;
                        
                        console.log(`✅ AFTER ENHANCEMENT: Total Properties = ${combinedProperties.length} (${apiCount} API + ${cachedFiltered.length} Manual)`);
                        
                        // Update the display
                        if (original._originalDisplayProperties) {
                            original._originalDisplayProperties();
                        } else if (original.displayProperties) {
                            original.displayProperties();
                        }
                        
                        // Update source indicator
                        this.updateSourceIndicator(apiCount, cachedFiltered.length);
                    } else {
                        console.log('📋 CACHED PROPERTIES: No manual properties match current filters');
                        // Still update indicator even if no cached properties
                        this.updateSourceIndicator(apiCount, 0);
                    }
                } else {
                    console.log('❌ ENHANCED API: Property cache not available yet');
                    this.updateSourceIndicator(apiCount, 0);
                }
                
                return result;
                
            } catch (error) {
                console.error('❌ ENHANCED API ERROR:', error);
                return null;
            }
        };

        this.enhancementActive = true;
        console.log('✅ ENHANCED API: System enhanced with cached properties');
    }

    /**
     * Build filter object from global variables
     */
    buildFiltersFromGlobals() {
        const filters = {};
        
        if (typeof globalFilters !== 'undefined') {
            console.log('📊 BUILDING FILTERS: Raw globalFilters =', globalFilters);
            
            filters.location = globalFilters.location || '';
            filters.propertyType = globalFilters.propertyType || '';
            filters.bedrooms = globalFilters.bedrooms || '';
            filters.bathrooms = globalFilters.bathrooms || '';
            filters.minPrice = globalFilters.minPrice || '';
            filters.maxPrice = globalFilters.maxPrice || '';
            filters.minSize = globalFilters.minSize || '';
            filters.maxSize = globalFilters.maxSize || '';
            filters.reference = globalFilters.reference || '';
            
            console.log('🔍 PROCESSED FILTERS:', filters);
        } else {
            console.log('⚠️ BUILDING FILTERS: No globalFilters available');
        }
        
        return filters;
    }

    /**
     * Transform cached property to match API property format
     */
    transformCachedProperty(property) {
        return {
            ...property,
            source: 'manual',
            // Map ACF field names to expected API format
            gps_x: property.latitude || property.gps_x || 36.5,
            gps_y: property.longitude || property.gps_y || -4.5,
            price: property.price || property.sale_price || 0,
            beds: property.bedrooms || property.beds || 0,
            baths: property.bathrooms || property.baths || 0,
            propertySize: property.propertySize || property.built_sqm || property.area || 0,
            pictureUrl: property.thumbnail || property.pictureUrl || '',
            propertyUrl: property.url || property.propertyUrl || '',
            propertyType: property.type || property.propertyType || 'Property',
            location: property.location || 'Spain',
            province: property.location || 'Málaga',
            country: 'Spain',
            description: property.description || property.descriptions?.en || '',
            reference: property.reference || `MAN-${property.id}`,
            dateAdded: property.dateAdded || new Date().toISOString().split('T')[0],
            // Ensure latitude and longitude are correctly mapped
            latitude: parseFloat(property.latitude || property.gps_x || 36.5),
            longitude: parseFloat(property.longitude || property.gps_y || -4.5)
        };
    }

    /**
     * Update source indicator to show combined results
     */
    updateSourceIndicator(apiCount, manualCount) {
        // Remove existing indicators
        const existingIndicators = document.querySelectorAll('.property-source-indicator');
        existingIndicators.forEach(indicator => indicator.remove());

        if (apiCount > 0 || manualCount > 0) {
            const indicator = document.createElement('div');
            indicator.className = 'property-source-indicator';
            indicator.style.cssText = `
                position: fixed;
                top: 20px;
                right: 20px;
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                color: white;
                padding: 12px 16px;
                border-radius: 25px;
                font-size: 14px;
                font-weight: 600;
                z-index: 10000;
                box-shadow: 0 4px 15px rgba(0,0,0,0.2);
                backdrop-filter: blur(10px);
                border: 1px solid rgba(255,255,255,0.1);
            `;
            
            const totalCount = apiCount + manualCount;
            indicator.innerHTML = `
                <div style="display: flex; align-items: center; gap: 8px;">
                    <span style="font-size: 16px;">🏠</span>
                    <span>${totalCount} Properties</span>
                </div>
                <div style="font-size: 12px; margin-top: 4px; opacity: 0.9;">
                    ${apiCount} API • ${manualCount} Manual
                </div>
            `;

            document.body.appendChild(indicator);

            // Auto-hide after 5 seconds
            setTimeout(() => {
                if (indicator.parentNode) {
                    indicator.style.transition = 'all 0.3s ease';
                    indicator.style.opacity = '0';
                    indicator.style.transform = 'translateX(100%)';
                    setTimeout(() => {
                        if (indicator.parentNode) {
                            indicator.remove();
                        }
                    }, 300);
                }
            }, 5000);
        }
    }
}

// Initialize the enhancer
if (typeof window !== 'undefined') {
    console.log('🚀 ENHANCED API: Starting Property Search Enhancement...');
    window.propertySearchEnhancer = new PropertySearchEnhancer();
}

// Make classes available globally for debugging
window.PropertySearchEnhancer = PropertySearchEnhancer;
window.enhancedConfig = enhancedConfig;

console.log('✅ ENHANCED API: Enhancement script loaded successfully');

