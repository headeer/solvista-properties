/**
 * Property Cache Service Worker
 * Handles background caching of property data for improved performance
 */

const CACHE_NAME = 'property-cache-v1';
const PROPERTY_CACHE_NAME = 'property-data-v1';
const MAX_CACHE_SIZE = 50; // Maximum number of cached responses
const CACHE_DURATION = 30 * 60 * 1000; // 30 minutes in milliseconds

// Cache storage for property data
let propertyCache = new Map();
let cacheTimestamps = new Map();

// Install event - set up initial cache
self.addEventListener('install', (event) => {
    console.log('🔧 Property Cache Service Worker installing...');
    
    event.waitUntil(
        caches.open(CACHE_NAME)
            .then((cache) => {
                console.log('✅ Property Cache Service Worker installed');
                return cache.addAll([
                    '/wp-content/themes/oceanwp/page-templates/property-map-search.css',
                    '/wp-content/themes/oceanwp/page-templates/property-map-search.js'
                ]);
            })
    );
    
    // Skip waiting to activate immediately
    self.skipWaiting();
});

// Activate event - clean up old caches
self.addEventListener('activate', (event) => {
    console.log('🚀 Property Cache Service Worker activating...');
    
    event.waitUntil(
        caches.keys()
            .then((cacheNames) => {
                return Promise.all(
                    cacheNames.map((cacheName) => {
                        if (cacheName !== CACHE_NAME && cacheName !== PROPERTY_CACHE_NAME) {
                            console.log('🗑️ Deleting old cache:', cacheName);
                            return caches.delete(cacheName);
                        }
                    })
                );
            })
            .then(() => {
                console.log('✅ Property Cache Service Worker activated');
                return self.clients.claim();
            })
    );
});

// Message event - handle cache operations
self.addEventListener('message', (event) => {
    const { type, url, data, cacheType, location, properties } = event.data;
    
    // Check if we have a port for response
    if (!event.ports || event.ports.length === 0) {
        console.warn('No MessagePort provided for service worker communication');
        return;
    }
    
    const port = event.ports[0];
    
    switch (type) {
        case 'SET_CACHE':
            setCache(url, data, cacheType).then(() => {
                port.postMessage({ success: true });
            }).catch(error => {
                port.postMessage({ success: false, error: error.message });
            });
            break;
            
        case 'GET_CACHE':
            getCache(url).then(cachedData => {
                port.postMessage({ success: true, data: cachedData });
            }).catch(error => {
                port.postMessage({ success: false, error: error.message });
            });
            break;
            
        case 'UPDATE_LOCATION_CACHE':
            updateLocationCache(location, properties).then(() => {
                port.postMessage({ success: true });
            }).catch(error => {
                port.postMessage({ success: false, error: error.message });
            });
            break;
            
        case 'CLEAR_CACHE':
            clearCache().then(() => {
                port.postMessage({ success: true });
            }).catch(error => {
                port.postMessage({ success: false, error: error.message });
            });
            break;
            
        case 'GET_CACHE_STATS':
            getCacheStats().then(stats => {
                port.postMessage({ success: true, data: stats });
            }).catch(error => {
                port.postMessage({ success: false, error: error.message });
            });
            break;
            
        default:
            port.postMessage({ success: false, error: 'Unknown message type' });
    }
});

// Fetch event - intercept network requests
self.addEventListener('fetch', (event) => {
    const { request } = event;
    const url = new URL(request.url);
    
    // Only handle property API requests
    if (url.pathname.includes('/wp-json/property-api/')) {
        event.respondWith(handlePropertyRequest(request));
    }
    
    // Handle static assets
    if (url.pathname.includes('/wp-content/themes/oceanwp/page-templates/')) {
        event.respondWith(handleStaticAsset(request));
    }
});

// Handle property API requests
async function handlePropertyRequest(request) {
    const url = request.url;
    
    try {
        // Try to get from cache first
        const cachedResponse = await getCache(url);
        if (cachedResponse && !isCacheExpired(url)) {
            console.log('💾 Cache hit for property request:', url);
            return new Response(JSON.stringify(cachedResponse), {
                headers: { 'Content-Type': 'application/json' }
            });
        }
        
        // Fetch from network
        console.log('🌐 Fetching property data from network:', url);
        const response = await fetch(request);
        
        if (response.ok) {
            const data = await response.json();
            
            // Cache the response
            await setCache(url, data, 'fetch');
            
            return response;
        } else {
            throw new Error(`HTTP ${response.status}: ${response.statusText}`);
        }
        
    } catch (error) {
        console.error('❌ Property request failed:', error);
        
        // Try to return cached data even if expired
        const cachedResponse = await getCache(url);
        if (cachedResponse) {
            console.log('🔄 Returning expired cache as fallback');
            return new Response(JSON.stringify(cachedResponse), {
                headers: { 'Content-Type': 'application/json' }
            });
        }
        
        // Return error response
        return new Response(JSON.stringify({ error: 'Failed to load properties' }), {
            status: 500,
            headers: { 'Content-Type': 'application/json' }
        });
    }
}

// Handle static asset requests
async function handleStaticAsset(request) {
    const cache = await caches.open(CACHE_NAME);
    
    try {
        // Try cache first
        const cachedResponse = await cache.match(request);
        if (cachedResponse) {
            return cachedResponse;
        }
        
        // Fetch from network
        const response = await fetch(request);
        
        if (response.ok) {
            // Cache the response
            cache.put(request, response.clone());
        }
        
        return response;
        
    } catch (error) {
        console.error('❌ Static asset request failed:', error);
        
        // Try to return cached response
        const cachedResponse = await cache.match(request);
        if (cachedResponse) {
            return cachedResponse;
        }
        
        throw error;
    }
}

// Cache management functions
function setCache(url, data, type = 'normal') {
    return new Promise((resolve) => {
        try {
            // Store in memory cache
            propertyCache.set(url, {
                data: data,
                timestamp: Date.now(),
                type: type
            });
            
            // Update timestamp tracking
            cacheTimestamps.set(url, Date.now());
            
            // Enforce cache size limit
            enforceCacheSizeLimit();
            
            console.log(`💾 Cached data for ${url} (${type})`);
            resolve();
            
        } catch (error) {
            console.error('❌ Failed to set cache:', error);
            resolve();
        }
    });
}

function getCache(url) {
    return new Promise((resolve) => {
        try {
            const cached = propertyCache.get(url);
            resolve(cached ? cached.data : null);
        } catch (error) {
            console.error('❌ Failed to get cache:', error);
            resolve(null);
        }
    });
}

function updateLocationCache(location, properties) {
    return new Promise((resolve) => {
        try {
            // Create location-specific cache key
            const cacheKey = `location_${location}`;
            
            propertyCache.set(cacheKey, {
                data: properties,
                timestamp: Date.now(),
                type: 'location',
                location: location
            });
            
            cacheTimestamps.set(cacheKey, Date.now());
            
            console.log(`📍 Updated location cache for ${location}`);
            resolve();
            
        } catch (error) {
            console.error('❌ Failed to update location cache:', error);
            resolve();
        }
    });
}

function isCacheExpired(url) {
    const cached = propertyCache.get(url);
    if (!cached) return true;
    
    const age = Date.now() - cached.timestamp;
    return age > CACHE_DURATION;
}

function enforceCacheSizeLimit() {
    if (propertyCache.size <= MAX_CACHE_SIZE) return;
    
    // Sort by timestamp (oldest first)
    const sortedEntries = Array.from(cacheTimestamps.entries())
        .sort((a, b) => a[1] - b[1]);
    
    // Remove oldest entries
    const entriesToRemove = propertyCache.size - MAX_CACHE_SIZE;
    
    for (let i = 0; i < entriesToRemove; i++) {
        const [url] = sortedEntries[i];
        propertyCache.delete(url);
        cacheTimestamps.delete(url);
    }
    
    console.log(`🧹 Cleaned cache, removed ${entriesToRemove} entries`);
}

function clearCache() {
    return new Promise((resolve) => {
        try {
            propertyCache.clear();
            cacheTimestamps.clear();
            console.log('🗑️ Cache cleared');
            resolve();
        } catch (error) {
            console.error('❌ Failed to clear cache:', error);
            resolve();
        }
    });
}

function getCacheStats() {
    return new Promise((resolve) => {
        try {
            const stats = {
                totalEntries: propertyCache.size,
                maxSize: MAX_CACHE_SIZE,
                cacheTypes: {},
                oldestEntry: null,
                newestEntry: null
            };
            
            // Count cache types
            for (const [url, cached] of propertyCache) {
                const type = cached.type || 'unknown';
                stats.cacheTypes[type] = (stats.cacheTypes[type] || 0) + 1;
            }
            
            // Find oldest and newest entries
            if (cacheTimestamps.size > 0) {
                const timestamps = Array.from(cacheTimestamps.values());
                stats.oldestEntry = Math.min(...timestamps);
                stats.newestEntry = Math.max(...timestamps);
            }
            
            resolve(stats);
            
        } catch (error) {
            console.error('❌ Failed to get cache stats:', error);
            resolve({ error: 'Failed to get cache stats' });
        }
    });
}

// Background sync for cache maintenance
self.addEventListener('sync', (event) => {
    if (event.tag === 'cache-maintenance') {
        event.waitUntil(performCacheMaintenance());
    }
});

async function performCacheMaintenance() {
    // Only run maintenance if we have cache entries
    if (propertyCache.size === 0) {
        return;
    }
    
    console.log('🔧 Performing cache maintenance...');
    
    try {
        // Remove expired entries
        const now = Date.now();
        let expiredCount = 0;
        
        for (const [url, cached] of propertyCache) {
            if (now - cached.timestamp > CACHE_DURATION) {
                propertyCache.delete(url);
                cacheTimestamps.delete(url);
                expiredCount++;
            }
        }
        
        if (expiredCount > 0) {
            console.log(`🧹 Removed ${expiredCount} expired cache entries`);
        }
        
        // Enforce size limit
        enforceCacheSizeLimit();
        
        console.log('✅ Cache maintenance completed');
        
    } catch (error) {
        console.error('❌ Cache maintenance failed:', error);
    }
}

// Periodic cache maintenance - reduced frequency to every 30 minutes
setInterval(() => {
    performCacheMaintenance();
}, 30 * 60 * 1000); // Every 30 minutes instead of 5 minutes

// Error handling
self.addEventListener('error', (event) => {
    console.error('❌ Service Worker error:', event.error);
});

self.addEventListener('unhandledrejection', (event) => {
    console.error('❌ Service Worker unhandled rejection:', event.reason);
});

console.log('🔧 Property Cache Service Worker loaded'); 