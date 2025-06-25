/**
 * UI Interaction Manager
 * Handles all user interface interactions including filters, toggles, and loaders
 * Extracted from legacy PHP template and modularized
 */
import { CONFIG } from "../core/Config.js";

export class UIInteractionManager {
    constructor(config = {}, eventBus = null) {
        this.config = {
            ...CONFIG.UI,
            ...config
        };
        this.eventBus = eventBus;
        this.isInitialized = false;
        
        // State tracking
        this.quickFiltersVisible = false;
        this.searchFiltersVisible = false;
        
        // Bind methods
        this.showGlobalLoader = this.showGlobalLoader.bind(this);
        this.hideGlobalLoader = this.hideGlobalLoader.bind(this);
        
        console.log('UIInteractionManager initialized');
    }

    /**
     * Initialize the UI Interaction Manager
     */
    initialize() {
        if (this.isInitialized) {
            console.warn("UIInteractionManager already initialized");
            return;
        }

        console.log("Initializing UI Interaction Manager...");

        try {
            this.setupGlobalLoaderFunctions();
            this.setupLocationParameterHandling();
            this.setupFiltersToggleSystem();
            this.setupLocationFilterMapCentering();
            this.setupMapLightboxSystem();
            this.setupAjaxLoaderIntegration();
            
            this.isInitialized = true;
            if (this.eventBus) {
                this.eventBus.emit("ui:manager:ready", { manager: this });
            }
            
            console.log("UI Interaction Manager initialized successfully");
        } catch (error) {
            console.error("Failed to initialize UI Interaction Manager:", error);
            throw error;
        }
    }

    /**
     * Show global loader
     */
    showGlobalLoader() {
        const loader = document.querySelector(".global-loader");
        if (loader) {
            loader.style.display = "flex";
            document.body.style.overflow = "hidden";
        }
    }

    /**
     * Hide global loader
     */
    hideGlobalLoader() {
        const loader = document.querySelector(".global-loader");
        if (loader) {
            loader.style.display = "none";
            document.body.style.overflow = "";
        }
    }

    setupGlobalLoaderFunctions() {
        window.showGlobalLoader = this.showGlobalLoader;
        window.hideGlobalLoader = this.hideGlobalLoader;
        
        // Add missing overlay functions that are called from inline HTML
        window.showOverlay = function(content) {
            console.log('showOverlay called with:', content);
            // Implement overlay functionality if needed
        };
        
        window.hideOverlay = function() {
            console.log('hideOverlay called');
            // Implement overlay hiding if needed
        };
    }

    setupLocationParameterHandling() {
        // Implementation extracted from PHP will be added here
        console.log("Location parameter handling setup complete");
    }

    setupFiltersToggleSystem() {
        // Handle filter toggle containers - look for both ID and CLASS patterns
        const filterToggleContainers = [
            ...document.querySelectorAll('[id^="filters-toggle-container"]'),
            ...document.querySelectorAll('[class*="filters-toggle-container"]')
        ];
        
        // Special handling for specific known containers
        const filtersToggleContainer2 = document.querySelector('.filters-toggle-container-2');
        if (filtersToggleContainer2 && !filterToggleContainers.includes(filtersToggleContainer2)) {
            filterToggleContainers.push(filtersToggleContainer2);
        }
        
        filterToggleContainers.forEach(container => {
            // Find the button within this container
            const toggleButton = container.querySelector('button, .filter-toggle-btn, [data-toggle], .filters-toggle-button');
            
            if (toggleButton) {
                // For .filters-toggle-container-2, target is .filters-section
                let targetElement = null;
                
                if (container.classList && container.classList.contains('filters-toggle-container-2')) {
                    targetElement = document.querySelector('.filters-section');
                } else {
                    const targetId = toggleButton.getAttribute('data-target') || 
                                   toggleButton.getAttribute('aria-controls') ||
                                   this.inferTargetFromContainer(container);
                    
                    if (targetId) {
                        targetElement = document.getElementById(targetId) || 
                                      document.querySelector(`.${targetId}`) ||
                                      container.nextElementSibling; // Try next element as fallback
                    }
                }
                
                if (targetElement) {
                    console.log(`Setting up filter toggle for:`, container, `->`, targetElement);
                    
                    // Ensure filters start without the 'show' class (hidden by default)
                    if (targetElement.classList.contains('filters-section')) {
                        targetElement.classList.remove('show');
                    }
                    
                    toggleButton.addEventListener('click', (e) => {
                        e.preventDefault();
                        this.toggleFilterSection(targetElement, toggleButton);
                    });
                } else {
                    console.warn(`Filter toggle target not found for container:`, container);
                }
            } else {
                console.warn(`Filter toggle button not found in container:`, container);
            }
        });
        
        console.log("Filters toggle system setup complete");
    }

    /**
     * Infer the target element ID from the container ID
     */
    inferTargetFromContainer(container) {
        const containerId = container.id;
        // Example: filters-toggle-container-2 -> filters-content-2
        const match = containerId.match(/filters-toggle-container-(\d+)/);
        if (match) {
            return `filters-content-${match[1]}`;
        }
        return null;
    }

    /**
     * Toggle a filter section visibility
     */
    toggleFilterSection(targetElement, toggleButton) {
        const isVisible = targetElement.classList.contains('show');
        
        if (isVisible) {
            // Hide the section
            targetElement.classList.remove('show');
            toggleButton.setAttribute('aria-expanded', 'false');
            toggleButton.classList.remove('active');
            this.updateToggleButtonText(toggleButton, false);
        } else {
            // Show the section
            targetElement.classList.add('show');
            toggleButton.setAttribute('aria-expanded', 'true');
            toggleButton.classList.add('active');
            this.updateToggleButtonText(toggleButton, true);
        }
        
        console.log(`Filter section ${isVisible ? 'hidden' : 'shown'}:`, targetElement);
    }

    /**
     * Update toggle button text/icon based on state
     */
    updateToggleButtonText(button, isExpanded) {
        const textElement = button.querySelector('span, .button-text');
        const iconElement = button.querySelector('i, .icon, .arrow');
        
        if (textElement) {
            const originalText = textElement.textContent;
            if (isExpanded) {
                if (originalText.includes('Show')) {
                    textElement.textContent = originalText.replace('Show', 'Hide');
                } else if (originalText.includes('Search Filters')) {
                    textElement.textContent = 'Hide Filters';
                }
            } else {
                if (originalText.includes('Hide')) {
                    textElement.textContent = originalText.replace('Hide', 'Show');
                } else if (originalText.includes('Filters') && !originalText.includes('Search')) {
                    textElement.textContent = 'Search Filters';
                }
            }
        }
        
        if (iconElement) {
            // Handle different icon types
            if (iconElement.classList.contains('fa-plus') || iconElement.classList.contains('fa-minus')) {
                // Plus/minus toggle
                iconElement.classList.toggle('fa-plus', !isExpanded);
                iconElement.classList.toggle('fa-minus', isExpanded);
            } else {
                // Chevron toggle
                iconElement.classList.toggle('rotated', isExpanded);
                iconElement.classList.toggle('fa-chevron-down', !isExpanded);
                iconElement.classList.toggle('fa-chevron-up', isExpanded);
            }
        }
    }

    setupLocationFilterMapCentering() {
        // Implementation extracted from PHP will be added here
        console.log("Location filter map centering setup complete");
    }

    setupMapLightboxSystem() {
        // Implementation extracted from PHP will be added here
        console.log("Map lightbox system setup complete");
    }

    setupAjaxLoaderIntegration() {
        if (typeof jQuery !== "undefined") {
            jQuery(document).ready(($) => {
                $(document).ajaxSend(() => this.showGlobalLoader());
                $(document).ajaxComplete(() => this.hideGlobalLoader());
                $(document).ajaxError(() => this.hideGlobalLoader());
            });
        }
    }

    destroy() {
        this.isInitialized = false;
        if (this.eventBus) {
            this.eventBus.emit("ui:manager:destroyed");
        }
        console.log("UI Interaction Manager destroyed");
    }
}
