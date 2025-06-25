/**
 * LoadingManager - Handles loading states and indicators
 * Provides centralized loading management for the entire application
 */

import { CONFIG } from '../core/Config.js';

export class LoadingManager {
    constructor(config = {}, eventBus = null) {
        this.config = {
            ...CONFIG.LOADING,
            ...config
        };
        
        this.eventBus = eventBus;
        
        // Loading state
        this.loadingStates = new Map();
        this.activeOperations = new Set();
        
        // DOM elements
        this.globalLoader = null;
        this.progressBar = null;
        this.loadingOverlays = new Map();
        
        // Configuration
        this.defaultMessages = {
            loading: 'Loading...',
            properties: 'Loading Properties...',
            filters: 'Applying Filters...',
            map: 'Initializing Map...',
            search: 'Searching Properties...',
            cache: 'Processing Data...'
        };
        
        this.log('LoadingManager initialized');
    }

    /**
     * Initialize the loading manager
     */
    initialize() {
        try {
            this.log('Initializing LoadingManager...');
            
            // Create global loader
            this.createGlobalLoader();
            
            // Create progress bar
            this.createProgressBar();
            
            // Setup event listeners
            this.setupEventListeners();
            
            this.log('LoadingManager initialized successfully');
            
            if (this.eventBus) {
                this.eventBus.emit('loading:initialized');
            }
            
        } catch (error) {
            this.handleError('Failed to initialize LoadingManager', error);
        }
    }

    /**
     * Create global loading overlay
     */
    createGlobalLoader() {
        // Check if already exists
        this.globalLoader = document.getElementById('global-loader');
        
        if (!this.globalLoader) {
            this.globalLoader = document.createElement('div');
            this.globalLoader.id = 'global-loader';
            this.globalLoader.className = 'global-loader';
            this.globalLoader.innerHTML = `
                <div class="global-loader-content">
                    <div class="global-loader-spinner"></div>
                    <div class="global-loader-text">Loading</div>
                    <div class="global-loader-subtext">Please wait...</div>
                </div>
            `;
            
            // Add styles if not already present
            this.addGlobalStyles();
            
            document.body.appendChild(this.globalLoader);
            this.log('Created global loader');
        }
        
        // Initially hidden
        this.hideGlobalLoader();
    }

    /**
     * Create progress bar
     */
    createProgressBar() {
        this.progressBar = document.getElementById('loading-progress');
        
        if (!this.progressBar) {
            this.progressBar = document.createElement('div');
            this.progressBar.id = 'loading-progress';
            this.progressBar.className = 'loading-progress';
            this.progressBar.innerHTML = `
                <div class="progress-bar">
                    <div class="progress-fill"></div>
                </div>
                <div class="progress-text">0%</div>
            `;
            
            document.body.appendChild(this.progressBar);
            this.log('Created progress bar');
        }
        
        this.hideProgress();
    }

    /**
     * Add CSS styles for loading components
     */
    addGlobalStyles() {
        if (document.getElementById('loading-manager-styles')) {
            return; // Already added
        }

        const style = document.createElement('style');
        style.id = 'loading-manager-styles';
        style.textContent = `
            /* Global Loader */
            .global-loader {
                position: fixed;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                background: rgba(255, 255, 255, 0.9);
                display: flex;
                flex-direction: column;
                justify-content: center;
                align-items: center;
                z-index: 999999;
                opacity: 0;
                visibility: hidden;
                transition: all 0.3s ease;
            }

            .global-loader.active {
                opacity: 1;
                visibility: visible;
            }

            .global-loader-content {
                text-align: center;
                padding: 2rem;
                background: white;
                border-radius: 8px;
                box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
                max-width: 300px;
            }

            .global-loader-spinner {
                width: 48px;
                height: 48px;
                border: 3px solid rgba(234, 104, 47, 0.1);
                border-top: 3px solid #EA682F;
                border-radius: 50%;
                animation: spin 1s linear infinite;
                margin: 0 auto 1.5rem;
            }

            .global-loader-text {
                font-size: 1.2rem;
                color: #333;
                margin-bottom: 0.5rem;
                font-weight: 500;
                font-family: "Onest", sans-serif;
            }

            .global-loader-subtext {
                font-size: 0.9rem;
                color: #666;
                font-family: "Onest", sans-serif;
            }

            /* Progress Bar */
            .loading-progress {
                position: fixed;
                top: 0;
                left: 0;
                width: 100%;
                background: white;
                padding: 1rem;
                box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
                z-index: 999998;
                transform: translateY(-100%);
                transition: transform 0.3s ease;
            }

            .loading-progress.active {
                transform: translateY(0);
            }

            .progress-bar {
                width: 100%;
                height: 6px;
                background: #f0f0f0;
                border-radius: 3px;
                overflow: hidden;
                margin-bottom: 0.5rem;
            }

            .progress-fill {
                height: 100%;
                background: linear-gradient(90deg, #EA682F, #ff9500);
                width: 0%;
                transition: width 0.3s ease;
                border-radius: 3px;
            }

            .progress-text {
                text-align: center;
                font-size: 0.9rem;
                color: #666;
                font-family: "Onest", sans-serif;
            }

            /* Component Loading Overlays */
            .component-loading {
                position: relative;
            }

            .component-loading::before {
                content: "";
                position: absolute;
                top: 0;
                left: 0;
                right: 0;
                bottom: 0;
                background: rgba(255, 255, 255, 0.8);
                z-index: 1000;
                display: flex;
                align-items: center;
                justify-content: center;
            }

            .component-loading::after {
                content: "";
                position: absolute;
                top: 50%;
                left: 50%;
                transform: translate(-50%, -50%);
                width: 32px;
                height: 32px;
                border: 2px solid #f3f3f3;
                border-top: 2px solid #EA682F;
                border-radius: 50%;
                animation: spin 1s linear infinite;
                z-index: 1001;
            }

            /* Pulse Loading Animation */
            .loading-pulse {
                animation: pulse 1.5s ease-in-out infinite;
            }

            @keyframes spin {
                0% { transform: rotate(0deg); }
                100% { transform: rotate(360deg); }
            }

            @keyframes pulse {
                0% { opacity: 1; }
                50% { opacity: 0.5; }
                100% { opacity: 1; }
            }

            /* Skeleton Loading */
            .skeleton {
                background: linear-gradient(90deg, #f0f0f0 25%, #e0e0e0 50%, #f0f0f0 75%);
                background-size: 200% 100%;
                animation: skeleton-loading 1.5s infinite;
            }

            @keyframes skeleton-loading {
                0% { background-position: 200% 0; }
                100% { background-position: -200% 0; }
            }
        `;
        document.head.appendChild(style);
    }

    /**
     * Setup event listeners
     */
    setupEventListeners() {
        if (!this.eventBus) return;

        // Listen for loading events from other components
        this.eventBus.on('properties:loading', this.handlePropertiesLoading.bind(this));
        this.eventBus.on('properties:loaded', this.handlePropertiesLoaded.bind(this));
        this.eventBus.on('filters:loading', this.handleFiltersLoading.bind(this));
        this.eventBus.on('filters:loaded', this.handleFiltersLoaded.bind(this));
        this.eventBus.on('map:loading', this.handleMapLoading.bind(this));
        this.eventBus.on('map:loaded', this.handleMapLoaded.bind(this));
        this.eventBus.on('api:loading', this.handleApiLoading.bind(this));
        this.eventBus.on('api:loaded', this.handleApiLoaded.bind(this));
    }

    /**
     * Show global loading overlay
     */
    showGlobalLoader(message = null, subtext = null) {
        if (!this.globalLoader) return;

        // Update messages if provided
        if (message) {
            const textElement = this.globalLoader.querySelector('.global-loader-text');
            if (textElement) textElement.textContent = message;
        }

        if (subtext) {
            const subtextElement = this.globalLoader.querySelector('.global-loader-subtext');
            if (subtextElement) subtextElement.textContent = subtext;
        }

        this.globalLoader.classList.add('active');
        this.log('Global loader shown:', message);

        // Emit event
        if (this.eventBus) {
            this.eventBus.emit('loading:global-shown', { message, subtext });
        }
    }

    /**
     * Hide global loading overlay
     */
    hideGlobalLoader() {
        if (!this.globalLoader) return;

        this.globalLoader.classList.remove('active');
        this.log('Global loader hidden');

        // Emit event
        if (this.eventBus) {
            this.eventBus.emit('loading:global-hidden');
        }
    }

    /**
     * Show progress bar
     */
    showProgress(progress = 0, message = '') {
        if (!this.progressBar) return;

        const fillElement = this.progressBar.querySelector('.progress-fill');
        const textElement = this.progressBar.querySelector('.progress-text');

        if (fillElement) {
            fillElement.style.width = `${Math.min(100, Math.max(0, progress))}%`;
        }

        if (textElement) {
            textElement.textContent = message || `${Math.round(progress)}%`;
        }

        this.progressBar.classList.add('active');
        this.log('Progress shown:', progress, message);
    }

    /**
     * Update progress
     */
    updateProgress(progress, message = '') {
        this.showProgress(progress, message);
    }

    /**
     * Hide progress bar
     */
    hideProgress() {
        if (!this.progressBar) return;

        this.progressBar.classList.remove('active');
        this.log('Progress hidden');
    }

    /**
     * Show loading overlay for specific component
     */
    showComponentLoading(selector, message = '') {
        const element = typeof selector === 'string' ? 
            document.querySelector(selector) : selector;

        if (!element) return;

        element.classList.add('component-loading');
        
        // Store reference for cleanup
        this.loadingOverlays.set(element, message);
        
        this.log('Component loading shown:', selector, message);
    }

    /**
     * Hide loading overlay for specific component
     */
    hideComponentLoading(selector) {
        const element = typeof selector === 'string' ? 
            document.querySelector(selector) : selector;

        if (!element) return;

        element.classList.remove('component-loading');
        
        // Remove reference
        this.loadingOverlays.delete(element);
        
        this.log('Component loading hidden:', selector);
    }

    /**
     * Start loading operation
     */
    startOperation(operationId, message = null) {
        this.activeOperations.add(operationId);
        this.loadingStates.set(operationId, {
            startTime: Date.now(),
            message: message || this.defaultMessages.loading
        });

        // Show global loader if this is the first operation
        if (this.activeOperations.size === 1) {
            this.showGlobalLoader(message);
        }

        this.log('Started operation:', operationId, message);

        // Emit event
        if (this.eventBus) {
            this.eventBus.emit('loading:operation-started', { 
                operationId, 
                message 
            });
        }
    }

    /**
     * Finish loading operation
     */
    finishOperation(operationId) {
        if (!this.activeOperations.has(operationId)) return;

        const state = this.loadingStates.get(operationId);
        const duration = state ? Date.now() - state.startTime : 0;

        this.activeOperations.delete(operationId);
        this.loadingStates.delete(operationId);

        // Hide global loader if no operations are active
        if (this.activeOperations.size === 0) {
            this.hideGlobalLoader();
        }

        this.log('Finished operation:', operationId, `${duration}ms`);

        // Emit event
        if (this.eventBus) {
            this.eventBus.emit('loading:operation-finished', { 
                operationId, 
                duration 
            });
        }
    }

    /**
     * Check if any operations are active
     */
    isLoading() {
        return this.activeOperations.size > 0;
    }

    /**
     * Get active operations
     */
    getActiveOperations() {
        return Array.from(this.activeOperations);
    }

    /**
     * Create skeleton loading for elements
     */
    createSkeleton(selector, count = 1) {
        const container = typeof selector === 'string' ? 
            document.querySelector(selector) : selector;

        if (!container) return;

        container.innerHTML = '';
        
        for (let i = 0; i < count; i++) {
            const skeleton = document.createElement('div');
            skeleton.className = 'skeleton';
            skeleton.style.height = '20px';
            skeleton.style.marginBottom = '10px';
            skeleton.style.borderRadius = '4px';
            container.appendChild(skeleton);
        }

        this.log('Created skeleton loading:', selector, count);
    }

    /**
     * Event Handlers
     */
    handlePropertiesLoading(data) {
        this.startOperation('properties', this.defaultMessages.properties);
    }

    handlePropertiesLoaded(data) {
        this.finishOperation('properties');
    }

    handleFiltersLoading(data) {
        this.startOperation('filters', this.defaultMessages.filters);
    }

    handleFiltersLoaded(data) {
        this.finishOperation('filters');
    }

    handleMapLoading(data) {
        this.startOperation('map', this.defaultMessages.map);
    }

    handleMapLoaded(data) {
        this.finishOperation('map');
    }

    handleApiLoading(data) {
        this.startOperation('api', this.defaultMessages.search);
    }

    handleApiLoaded(data) {
        this.finishOperation('api');
    }

    /**
     * Batch operations for coordinated loading
     */
    startBatch(batchId, operations = []) {
        this.log('Starting batch operation:', batchId, operations);
        
        operations.forEach(op => {
            this.startOperation(`${batchId}:${op.id}`, op.message);
        });

        if (this.eventBus) {
            this.eventBus.emit('loading:batch-started', { batchId, operations });
        }
    }

    finishBatch(batchId) {
        const batchOperations = Array.from(this.activeOperations)
            .filter(op => op.startsWith(`${batchId}:`));

        batchOperations.forEach(op => {
            this.finishOperation(op);
        });

        this.log('Finished batch operation:', batchId);

        if (this.eventBus) {
            this.eventBus.emit('loading:batch-finished', { batchId });
        }
    }

    /**
     * Get loading statistics
     */
    getStats() {
        return {
            activeOperations: this.activeOperations.size,
            operations: Array.from(this.activeOperations),
            loadingStates: Object.fromEntries(this.loadingStates),
            componentOverlays: this.loadingOverlays.size,
            isGlobalLoaderVisible: this.globalLoader?.classList.contains('active') || false,
            isProgressVisible: this.progressBar?.classList.contains('active') || false
        };
    }

    /**
     * Force hide all loading states
     */
    hideAll() {
        this.hideGlobalLoader();
        this.hideProgress();
        
        // Clear all operations
        this.activeOperations.clear();
        this.loadingStates.clear();
        
        // Hide component overlays
        this.loadingOverlays.forEach((message, element) => {
            element.classList.remove('component-loading');
        });
        this.loadingOverlays.clear();
        
        this.log('All loading states hidden');
    }

    /**
     * Error handling
     */
    handleError(message, error) {
        console.error(`[LoadingManager] ${message}:`, error);
        
        if (this.eventBus) {
            this.eventBus.emit('loading:error', { message, error });
        }
    }

    /**
     * Logging utility
     */
    log(...args) {
        if (CONFIG.DEBUG.ENABLED && CONFIG.DEBUG.LOG_CATEGORIES.LOADING) {
            console.log('[LoadingManager]', ...args);
        }
    }

    /**
     * Destroy loading manager and cleanup
     */
    destroy() {
        // Hide all loading states
        this.hideAll();
        
        // Remove DOM elements
        if (this.globalLoader && this.globalLoader.parentNode) {
            this.globalLoader.parentNode.removeChild(this.globalLoader);
        }
        
        if (this.progressBar && this.progressBar.parentNode) {
            this.progressBar.parentNode.removeChild(this.progressBar);
        }
        
        // Remove styles
        const styles = document.getElementById('loading-manager-styles');
        if (styles && styles.parentNode) {
            styles.parentNode.removeChild(styles);
        }
        
        // Clear state
        this.activeOperations.clear();
        this.loadingStates.clear();
        this.loadingOverlays.clear();
        
        this.log('LoadingManager destroyed');
    }
}

export default LoadingManager; 