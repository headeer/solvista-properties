/**
 * Reference Filter Handler
 * Handles the reference input field and search button functionality
 */

// Wait for DOM to be ready
document.addEventListener('DOMContentLoaded', function() {
    
    // Wait for the main search system to initialize
    setTimeout(function() {
        setupReferenceFilter();
    }, 2000);
});

function setupReferenceFilter() {
    
    // Reference input field
    const referenceInput = document.getElementById('reference-input');
    if (referenceInput) {
        
        // Add input event listener (fires as user types)
        referenceInput.addEventListener('input', debounce(function(e) {
            const value = e.target.value.trim();
            
            // Update global filters
            if (typeof globalFilters !== 'undefined') {
                globalFilters.reference = value;
            }
            
            // Update URL parameters
            updateUrlWithReference(value);
            
            // Trigger search if SearchByMap is available
            if (window.searchByMap && window.searchByMap.loadProperties) {
                window.searchByMap.loadProperties(1);
            } 
        }, 500)); // Debounce for 500ms to avoid too many API calls

        // Add keypress event listener for Enter key
        referenceInput.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                const value = e.target.value.trim();
                
                // Update global filters
                if (typeof globalFilters !== 'undefined') {
                    globalFilters.reference = value;
                }
                
                // Update URL parameters
                updateUrlWithReference(value);
                
                // Trigger search
                if (window.searchByMap && window.searchByMap.loadProperties) {
                    window.searchByMap.loadProperties(1);
                } else {
                }
            }
        });
    }

    // Search Properties Button
    const searchButton = document.querySelector('.search-properties-button');
    if (searchButton) {
        
        searchButton.addEventListener('click', function(e) {
            e.preventDefault();
            
            // Get reference value from input
            const referenceInput = document.getElementById('reference-input');
            if (referenceInput) {
                const referenceValue = referenceInput.value.trim();
                
                // Update global filters
                if (typeof globalFilters !== 'undefined') {
                    globalFilters.reference = referenceValue;
                }
                
                // Update URL parameters
                updateUrlWithReference(referenceValue);
                
                // Trigger search
                if (window.searchByMap && window.searchByMap.loadProperties) {
                    window.searchByMap.loadProperties(1);
                } 
            } else {
                // Just trigger a property reload with current filters
                if (window.searchByMap && window.searchByMap.loadProperties) {
                    window.searchByMap.loadProperties(1);
                }
            }
        });
    }
    
    // Monitor properties loading
    monitorPropertiesLoading();
}

// Function to update URL with reference parameter
function updateUrlWithReference(referenceValue) {
    console.log('🔗 Updating URL with reference:', referenceValue);
    
    const url = new URL(window.location);
    const urlParams = url.searchParams;
    
    if (referenceValue && referenceValue.trim() !== '') {
        urlParams.set('rsoref', referenceValue.trim());
    } else {
        urlParams.delete('rsoref');
    }
    
    // Update URL without reloading the page
    window.history.pushState({}, '', url.toString());
}

// Monitor properties loading and display results
function monitorPropertiesLoading() {
    
    // Check every 2 seconds for properties data
    const propertyMonitor = setInterval(function() {
        if (window.searchByMap) {
            const properties = window.searchByMap.properties;
            if (properties && properties.length > 0) {
                
                // Show which properties match current reference filter (if any)
                if (typeof globalFilters !== 'undefined' && globalFilters.reference) {
                    const matchingProperties = properties.filter(prop => 
                        prop.reference && prop.reference.toLowerCase().includes(globalFilters.reference.toLowerCase())
                    );
                
                }
            }
        }
    }, 2000);
    
    // Stop monitoring after 30 seconds
    setTimeout(function() {
        clearInterval(propertyMonitor);
    }, 30000);
}

// Debounce function (in case it's not available globally)
function debounce(func, wait) {
    let timeout;
    return function executedFunction(...args) {
        const later = () => {
            clearTimeout(timeout);
            func(...args);
        };
        clearTimeout(timeout);
        timeout = setTimeout(later, wait);
    };
}

// Also monitor API calls
const originalFetch = window.fetch;
window.fetch = function(...args) {
    const [url] = args;
    
    // Monitor main API endpoint
    if (url && url.includes('map-properties')) {
        
        // Check if reference parameter is included
        if (url.includes('rsoref=')) {
            const match = url.match(/rsoref=([^&]*)/);
            
        }
    }
    
    // Monitor manual/ACF properties endpoint
    if (url && url.includes('enhanced-properties')) {
        
        // Check if reference parameter is included
        if (url.includes('rsoref=')) {
            const match = url.match(/rsoref=([^&]*)/);
            
        }
    }
    
    // Monitor unified properties endpoint
    if (url && url.includes('unified-properties')) {
        
        // Check if reference parameter is included
        if (url.includes('rsoref=')) {
            const match = url.match(/rsoref=([^&]*)/);
            
        }
    }
    
    return originalFetch.apply(this, args).then(response => {
        // Handle main API response
        if (url && url.includes('map-properties')) {
            response.clone().json().then(data => {
                // Only process if data exists and is valid
                if (data && (Array.isArray(data) || data.properties)) {
                    console.log('🌐 MAIN API Response received');
                }
            }).catch(error => {
                console.log('⚠️ Main API response parsing skipped (not JSON)');
            });
        }
        
        // Handle manual properties response
        if (url && url.includes('enhanced-properties')) {
            response.clone().json().then(data => {
                if (data && (Array.isArray(data) || data.properties)) {
                    console.log('📋 Enhanced API Response received');
                }
            }).catch(error => {
                console.log('⚠️ Enhanced API response parsing skipped (not JSON)');
            });
        }
        
        // Handle unified properties response
        if (url && url.includes('unified-properties')) {
            response.clone().json().then(data => {
                if (Array.isArray(data) && data.length > 0) {
                    console.log('🔗 Unified API Response received');
                    // Show breakdown by source
                    const apiProperties = data.filter(p => p.source === 'api' || !p.source);
                    const manualProperties = data.filter(p => p.source === 'manual');
                    console.log(`📊 API: ${apiProperties.length}, Manual: ${manualProperties.length}`);
                }
            }).catch(error => {
                console.log('⚠️ Unified API response parsing skipped (not JSON)');
            });
        }
        
        return response;
    }).catch(error => {
        console.error('❌ Fetch error:', error);
        throw error;
    });
};
 