/**
 * PerformanceOptimizer - Advanced performance optimization utilities
 * Provides code splitting, lazy loading, and performance monitoring
 */

import { CONFIG } from '../core/Config.js';

export class PerformanceOptimizer {
    constructor(config = {}) {
        this.config = {
            ...CONFIG.PERFORMANCE,
            ...config
        };
        
        // Performance metrics
        this.metrics = {
            loadTimes: new Map(),
            memoryUsage: [],
            apiCalls: [],
            renderTimes: [],
            cacheHits: 0,
            cacheMisses: 0
        };
        
        // Lazy loading queue
        this.lazyQueue = new Map();
        
        // Performance observers
        this.observers = [];
        
        this.log('PerformanceOptimizer initialized');
    }

    /**
     * Initialize performance monitoring
     */
    initialize() {
        try {
            this.log('Initializing performance monitoring...');
            
            // Setup performance observers
            this.setupPerformanceObservers();
            
            // Monitor memory usage
            this.startMemoryMonitoring();
            
            // Setup bundle splitting
            this.initializeBundleSplitting();
            
            this.log('Performance monitoring initialized');
            
        } catch (error) {
            console.error('Failed to initialize PerformanceOptimizer:', error);
        }
    }

    /**
     * Setup performance observers
     */
    setupPerformanceObservers() {
        if (!window.PerformanceObserver) {
            this.log('PerformanceObserver not supported');
            return;
        }

        try {
            // Observe navigation timing
            const navObserver = new PerformanceObserver((list) => {
                for (const entry of list.getEntries()) {
                    this.recordNavigationMetrics(entry);
                }
            });
            navObserver.observe({ entryTypes: ['navigation'] });
            this.observers.push(navObserver);

            // Observe resource timing
            const resourceObserver = new PerformanceObserver((list) => {
                for (const entry of list.getEntries()) {
                    this.recordResourceMetrics(entry);
                }
            });
            resourceObserver.observe({ entryTypes: ['resource'] });
            this.observers.push(resourceObserver);

            // Observe measure timing
            const measureObserver = new PerformanceObserver((list) => {
                for (const entry of list.getEntries()) {
                    this.recordMeasureMetrics(entry);
                }
            });
            measureObserver.observe({ entryTypes: ['measure'] });
            this.observers.push(measureObserver);

        } catch (error) {
            console.error('Error setting up performance observers:', error);
        }
    }

    /**
     * Start memory usage monitoring
     */
    startMemoryMonitoring() {
        if (!window.performance.memory) {
            this.log('Memory API not supported');
            return;
        }

        const monitorMemory = () => {
            const memory = window.performance.memory;
            this.metrics.memoryUsage.push({
                timestamp: Date.now(),
                usedJSHeapSize: memory.usedJSHeapSize,
                totalJSHeapSize: memory.totalJSHeapSize,
                jsHeapSizeLimit: memory.jsHeapSizeLimit
            });

            // Keep only last 100 entries
            if (this.metrics.memoryUsage.length > 100) {
                this.metrics.memoryUsage.shift();
            }
        };

        // Monitor every 30 seconds
        setInterval(monitorMemory, 30000);
        monitorMemory(); // Initial reading
    }

    /**
     * Initialize bundle splitting and lazy loading
     */
    initializeBundleSplitting() {
        // Dynamic import wrapper for lazy loading
        this.lazyImport = this.createLazyImporter();
        
        // Preload critical resources
        this.preloadCriticalResources();
    }

    /**
     * Create lazy import wrapper
     */
    createLazyImporter() {
        return async (modulePath, timeout = 10000) => {
            const startTime = performance.now();
            
            try {
                // Check if already in queue
                if (this.lazyQueue.has(modulePath)) {
                    return await this.lazyQueue.get(modulePath);
                }
                
                // Create import promise with timeout
                const importPromise = Promise.race([
                    import(modulePath),
                    new Promise((_, reject) => 
                        setTimeout(() => reject(new Error('Import timeout')), timeout)
                    )
                ]);
                
                // Cache the promise
                this.lazyQueue.set(modulePath, importPromise);
                
                const module = await importPromise;
                const endTime = performance.now();
                
                // Record metrics
                this.recordLoadTime(modulePath, endTime - startTime);
                
                return module;
                
            } catch (error) {
                this.lazyQueue.delete(modulePath);
                throw error;
            }
        };
    }

    /**
     * Preload critical resources
     */
    preloadCriticalResources() {
        const criticalResources = [
            'https://unpkg.com/leaflet@1.7.1/dist/leaflet.css',
            'https://unpkg.com/leaflet@1.7.1/dist/leaflet.js',
            'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css'
        ];

        criticalResources.forEach(url => {
            const link = document.createElement('link');
            link.rel = 'preload';
            link.href = url;
            link.as = url.endsWith('.css') ? 'style' : 'script';
            document.head.appendChild(link);
        });

        this.log('Preloaded critical resources');
    }

    /**
     * Performance timing utilities
     */
    startTiming(label) {
        performance.mark(`${label}-start`);
    }

    endTiming(label) {
        performance.mark(`${label}-end`);
        performance.measure(label, `${label}-start`, `${label}-end`);
        
        const measure = performance.getEntriesByName(label, 'measure')[0];
        if (measure) {
            this.recordLoadTime(label, measure.duration);
        }
    }

    /**
     * Batch DOM operations
     */
    batchDOMOperations(operations) {
        return new Promise((resolve) => {
            requestAnimationFrame(() => {
                const fragment = document.createDocumentFragment();
                
                operations.forEach(op => {
                    if (typeof op === 'function') {
                        op(fragment);
                    }
                });
                
                resolve(fragment);
            });
        });
    }

    /**
     * Debounce utility with performance tracking
     */
    createOptimizedDebounce(func, wait, options = {}) {
        let timeout;
        let callCount = 0;
        const { immediate = false, maxWait = null } = options;
        
        return function executedFunction(...args) {
            const startTime = performance.now();
            callCount++;
            
            const later = () => {
                timeout = null;
                if (!immediate) {
                    const result = func.apply(this, args);
                    const endTime = performance.now();
                    
                    // Record performance
                    this.recordRenderTime(endTime - startTime);
                    
                    return result;
                }
            };
            
            const callNow = immediate && !timeout;
            
            clearTimeout(timeout);
            timeout = setTimeout(later, wait);
            
            if (maxWait && !timeout) {
                setTimeout(() => {
                    if (timeout) {
                        clearTimeout(timeout);
                        later();
                    }
                }, maxWait);
            }
            
            if (callNow) {
                const result = func.apply(this, args);
                const endTime = performance.now();
                this.recordRenderTime(endTime - startTime);
                return result;
            }
        }.bind(this);
    }

    /**
     * Throttle utility with performance tracking
     */
    createOptimizedThrottle(func, limit) {
        let inThrottle;
        let callCount = 0;
        
        return function(...args) {
            callCount++;
            
            if (!inThrottle) {
                const startTime = performance.now();
                const result = func.apply(this, args);
                const endTime = performance.now();
                
                this.recordRenderTime(endTime - startTime);
                
                inThrottle = true;
                setTimeout(() => inThrottle = false, limit);
                
                return result;
            }
        }.bind(this);
    }

    /**
     * Optimize images with lazy loading and compression
     */
    optimizeImages(container) {
        const images = container.querySelectorAll('img[data-src]');
        
        if (!window.IntersectionObserver) {
            // Fallback for browsers without IntersectionObserver
            images.forEach(img => {
                img.src = img.dataset.src;
                img.removeAttribute('data-src');
            });
            return;
        }

        const imageObserver = new IntersectionObserver((entries, observer) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const img = entry.target;
                    const startTime = performance.now();
                    
                    img.src = img.dataset.src;
                    img.removeAttribute('data-src');
                    
                    img.onload = () => {
                        const endTime = performance.now();
                        this.recordLoadTime(`image-${img.src}`, endTime - startTime);
                        img.classList.add('loaded');
                    };
                    
                    observer.unobserve(img);
                }
            });
        }, {
            rootMargin: '50px'
        });

        images.forEach(img => imageObserver.observe(img));
        
        this.log('Optimized', images.length, 'images for lazy loading');
    }

    /**
     * Bundle splitting helper
     */
    async loadModuleWhenNeeded(moduleName, condition = () => true) {
        if (!condition()) {
            return null;
        }

        const moduleMap = {
            'leaflet': () => this.lazyImport('https://unpkg.com/leaflet@1.7.1/dist/leaflet.js'),
            'leaflet-cluster': () => this.lazyImport('https://unpkg.com/leaflet.markercluster@1.4.1/dist/leaflet.markercluster.js')
        };

        if (moduleMap[moduleName]) {
            try {
                const module = await moduleMap[moduleName]();
                this.log('Loaded module:', moduleName);
                return module;
            } catch (error) {
                console.error('Failed to load module:', moduleName, error);
                return null;
            }
        }

        return null;
    }

    /**
     * Record performance metrics
     */
    recordNavigationMetrics(entry) {
        this.metrics.loadTimes.set('navigation', {
            domContentLoaded: entry.domContentLoadedEventEnd - entry.domContentLoadedEventStart,
            loadComplete: entry.loadEventEnd - entry.loadEventStart,
            domInteractive: entry.domInteractive - entry.navigationStart,
            firstPaint: entry.firstPaint || 0,
            firstContentfulPaint: entry.firstContentfulPaint || 0
        });
    }

    recordResourceMetrics(entry) {
        if (entry.name.includes('api') || entry.name.includes('properties')) {
            this.metrics.apiCalls.push({
                url: entry.name,
                duration: entry.duration,
                size: entry.transferSize || 0,
                timestamp: Date.now()
            });
        }
    }

    recordMeasureMetrics(entry) {
        this.metrics.renderTimes.push({
            name: entry.name,
            duration: entry.duration,
            timestamp: Date.now()
        });
    }

    recordLoadTime(label, duration) {
        this.metrics.loadTimes.set(label, duration);
    }

    recordRenderTime(duration) {
        this.metrics.renderTimes.push({
            duration,
            timestamp: Date.now()
        });
    }

    /**
     * Cache performance tracking
     */
    recordCacheHit() {
        this.metrics.cacheHits++;
    }

    recordCacheMiss() {
        this.metrics.cacheMisses++;
    }

    getCacheHitRate() {
        const total = this.metrics.cacheHits + this.metrics.cacheMisses;
        return total > 0 ? (this.metrics.cacheHits / total) * 100 : 0;
    }

    /**
     * Performance analysis and recommendations
     */
    analyzePerformance() {
        const analysis = {
            summary: this.getPerformanceSummary(),
            bottlenecks: this.identifyBottlenecks(),
            recommendations: this.generateRecommendations(),
            trends: this.analyzeTrends()
        };

        this.log('Performance analysis:', analysis);
        return analysis;
    }

    getPerformanceSummary() {
        const renderTimes = this.metrics.renderTimes.map(r => r.duration);
        const apiTimes = this.metrics.apiCalls.map(a => a.duration);
        
        return {
            avgRenderTime: this.average(renderTimes),
            avgApiTime: this.average(apiTimes),
            cacheHitRate: this.getCacheHitRate(),
            memoryUsage: this.getCurrentMemoryUsage(),
            totalApiCalls: this.metrics.apiCalls.length,
            totalRenders: this.metrics.renderTimes.length
        };
    }

    identifyBottlenecks() {
        const bottlenecks = [];
        
        // Slow API calls
        const slowApiCalls = this.metrics.apiCalls.filter(call => call.duration > 2000);
        if (slowApiCalls.length > 0) {
            bottlenecks.push({
                type: 'slow-api',
                count: slowApiCalls.length,
                urls: slowApiCalls.map(call => call.url)
            });
        }
        
        // Slow renders
        const slowRenders = this.metrics.renderTimes.filter(render => render.duration > 100);
        if (slowRenders.length > 0) {
            bottlenecks.push({
                type: 'slow-render',
                count: slowRenders.length,
                avgDuration: this.average(slowRenders.map(r => r.duration))
            });
        }
        
        // High memory usage
        const currentMemory = this.getCurrentMemoryUsage();
        if (currentMemory > 50 * 1024 * 1024) { // 50MB
            bottlenecks.push({
                type: 'high-memory',
                current: currentMemory,
                limit: window.performance.memory?.jsHeapSizeLimit
            });
        }
        
        return bottlenecks;
    }

    generateRecommendations() {
        const recommendations = [];
        const bottlenecks = this.identifyBottlenecks();
        
        bottlenecks.forEach(bottleneck => {
            switch (bottleneck.type) {
                case 'slow-api':
                    recommendations.push('Consider implementing request caching or API optimization');
                    break;
                case 'slow-render':
                    recommendations.push('Consider using virtual scrolling or pagination for large datasets');
                    break;
                case 'high-memory':
                    recommendations.push('Consider implementing memory cleanup or reducing cached data');
                    break;
            }
        });
        
        return recommendations;
    }

    analyzeTrends() {
        const recentMetrics = this.metrics.renderTimes.slice(-10);
        const trends = {
            renderTimesTrend: this.calculateTrend(recentMetrics.map(r => r.duration)),
            memoryTrend: this.calculateMemoryTrend(),
            apiPerformanceTrend: this.calculateApiTrend()
        };
        
        return trends;
    }

    /**
     * Utility functions
     */
    average(arr) {
        return arr.length > 0 ? arr.reduce((a, b) => a + b, 0) / arr.length : 0;
    }

    getCurrentMemoryUsage() {
        return window.performance.memory?.usedJSHeapSize || 0;
    }

    calculateTrend(values) {
        if (values.length < 2) return 'stable';
        
        const recent = values.slice(-3);
        const older = values.slice(0, 3);
        
        const recentAvg = this.average(recent);
        const olderAvg = this.average(older);
        
        if (recentAvg > olderAvg * 1.1) return 'degrading';
        if (recentAvg < olderAvg * 0.9) return 'improving';
        return 'stable';
    }

    calculateMemoryTrend() {
        if (this.metrics.memoryUsage.length < 2) return 'stable';
        
        const recent = this.metrics.memoryUsage.slice(-3);
        const older = this.metrics.memoryUsage.slice(0, 3);
        
        const recentAvg = this.average(recent.map(m => m.usedJSHeapSize));
        const olderAvg = this.average(older.map(m => m.usedJSHeapSize));
        
        if (recentAvg > olderAvg * 1.2) return 'increasing';
        if (recentAvg < olderAvg * 0.8) return 'decreasing';
        return 'stable';
    }

    calculateApiTrend() {
        const recentCalls = this.metrics.apiCalls.slice(-5);
        if (recentCalls.length < 2) return 'stable';
        
        const avgDuration = this.average(recentCalls.map(c => c.duration));
        
        if (avgDuration > 2000) return 'slow';
        if (avgDuration < 500) return 'fast';
        return 'normal';
    }

    /**
     * Export performance report
     */
    exportReport() {
        const report = {
            timestamp: new Date().toISOString(),
            metrics: {
                loadTimes: Object.fromEntries(this.metrics.loadTimes),
                renderTimes: this.metrics.renderTimes.slice(-20),
                apiCalls: this.metrics.apiCalls.slice(-10),
                memoryUsage: this.metrics.memoryUsage.slice(-10),
                cacheStats: {
                    hits: this.metrics.cacheHits,
                    misses: this.metrics.cacheMisses,
                    hitRate: this.getCacheHitRate()
                }
            },
            analysis: this.analyzePerformance(),
            config: this.config
        };
        
        return report;
    }

    /**
     * Get performance statistics
     */
    getStats() {
        return {
            ...this.getPerformanceSummary(),
            metricsCount: {
                loadTimes: this.metrics.loadTimes.size,
                renderTimes: this.metrics.renderTimes.length,
                apiCalls: this.metrics.apiCalls.length,
                memorySnapshots: this.metrics.memoryUsage.length
            },
            lazyQueueSize: this.lazyQueue.size,
            observersActive: this.observers.length
        };
    }

    /**
     * Logging utility
     */
    log(...args) {
        if (CONFIG.DEBUG.ENABLED) {
            console.log('[PerformanceOptimizer]', ...args);
        }
    }

    /**
     * Cleanup and destroy
     */
    destroy() {
        // Disconnect observers
        this.observers.forEach(observer => {
            observer.disconnect();
        });
        this.observers = [];
        
        // Clear metrics
        this.metrics.loadTimes.clear();
        this.metrics.renderTimes = [];
        this.metrics.apiCalls = [];
        this.metrics.memoryUsage = [];
        
        // Clear lazy queue
        this.lazyQueue.clear();
        
        this.log('PerformanceOptimizer destroyed');
    }
}

export default PerformanceOptimizer; 