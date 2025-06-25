/**
 * EventBus - Centralized event management system
 * Enables loose coupling between modules through event-driven communication
 */

export class EventBus {
    constructor() {
        this.events = new Map();
        this.debugMode = false;
    }

    /**
     * Enable debug mode for event logging
     */
    enableDebug() {
        this.debugMode = true;
    }

    /**
     * Disable debug mode
     */
    disableDebug() {
        this.debugMode = false;
    }

    /**
     * Subscribe to an event
     * @param {string} event - Event name
     * @param {Function} callback - Callback function
     * @param {Object} options - Options (once, priority)
     * @returns {Function} Unsubscribe function
     */
    on(event, callback, options = {}) {
        if (typeof callback !== 'function') {
            throw new Error('Callback must be a function');
        }

        if (!this.events.has(event)) {
            this.events.set(event, []);
        }

        const listener = {
            callback,
            once: options.once || false,
            priority: options.priority || 0,
            id: Math.random().toString(36).substr(2, 9)
        };

        const listeners = this.events.get(event);
        listeners.push(listener);

        // Sort by priority (higher priority first)
        listeners.sort((a, b) => b.priority - a.priority);

        if (this.debugMode) {
            console.log(`[EventBus] Subscribed to '${event}' (ID: ${listener.id})`);
        }

        // Return unsubscribe function
        return () => this.off(event, listener.id);
    }

    /**
     * Subscribe to an event that fires only once
     * @param {string} event - Event name
     * @param {Function} callback - Callback function
     * @param {Object} options - Options
     * @returns {Function} Unsubscribe function
     */
    once(event, callback, options = {}) {
        return this.on(event, callback, { ...options, once: true });
    }

    /**
     * Unsubscribe from an event
     * @param {string} event - Event name
     * @param {string|Function} callbackOrId - Callback function or listener ID
     */
    off(event, callbackOrId) {
        if (!this.events.has(event)) {
            return;
        }

        const listeners = this.events.get(event);
        let removedCount = 0;

        if (typeof callbackOrId === 'string') {
            // Remove by ID
            const index = listeners.findIndex(listener => listener.id === callbackOrId);
            if (index !== -1) {
                listeners.splice(index, 1);
                removedCount = 1;
            }
        } else if (typeof callbackOrId === 'function') {
            // Remove by callback function
            for (let i = listeners.length - 1; i >= 0; i--) {
                if (listeners[i].callback === callbackOrId) {
                    listeners.splice(i, 1);
                    removedCount++;
                }
            }
        }

        // Clean up empty event arrays
        if (listeners.length === 0) {
            this.events.delete(event);
        }

        if (this.debugMode && removedCount > 0) {
            console.log(`[EventBus] Unsubscribed ${removedCount} listener(s) from '${event}'`);
        }
    }

    /**
     * Emit an event
     * @param {string} event - Event name
     * @param {*} data - Data to pass to listeners
     * @param {Object} options - Options (async)
     * @returns {Promise|void}
     */
    emit(event, data, options = {}) {
        if (this.debugMode) {
            console.log(`[EventBus] Emitting '${event}'`, data);
        }

        if (!this.events.has(event)) {
            if (this.debugMode) {
                console.log(`[EventBus] No listeners for '${event}'`);
            }
            return;
        }

        const listeners = this.events.get(event);
        const listenersToRemove = [];

        if (options.async) {
            // Async execution
            return Promise.all(
                listeners.map(async (listener, index) => {
                    try {
                        const result = await listener.callback(data, event);
                        
                        if (listener.once) {
                            listenersToRemove.push(index);
                        }
                        
                        return result;
                    } catch (error) {
                        console.error(`[EventBus] Error in listener for '${event}':`, error);
                        throw error;
                    }
                })
            ).finally(() => {
                // Remove 'once' listeners
                listenersToRemove.reverse().forEach(index => {
                    listeners.splice(index, 1);
                });
            });
        } else {
            // Sync execution
            listeners.forEach((listener, index) => {
                try {
                    listener.callback(data, event);
                    
                    if (listener.once) {
                        listenersToRemove.push(index);
                    }
                } catch (error) {
                    console.error(`[EventBus] Error in listener for '${event}':`, error);
                }
            });

            // Remove 'once' listeners
            listenersToRemove.reverse().forEach(index => {
                listeners.splice(index, 1);
            });
        }

        // Clean up empty event arrays
        if (listeners.length === 0) {
            this.events.delete(event);
        }
    }

    /**
     * Emit an event asynchronously
     * @param {string} event - Event name
     * @param {*} data - Data to pass to listeners
     * @returns {Promise}
     */
    emitAsync(event, data) {
        return this.emit(event, data, { async: true });
    }

    /**
     * Get all registered events
     * @returns {Array} Array of event names
     */
    getEvents() {
        return Array.from(this.events.keys());
    }

    /**
     * Get listener count for an event
     * @param {string} event - Event name
     * @returns {number} Number of listeners
     */
    listenerCount(event) {
        return this.events.has(event) ? this.events.get(event).length : 0;
    }

    /**
     * Remove all listeners for an event or all events
     * @param {string} [event] - Event name (optional)
     */
    removeAllListeners(event) {
        if (event) {
            this.events.delete(event);
            if (this.debugMode) {
                console.log(`[EventBus] Removed all listeners for '${event}'`);
            }
        } else {
            this.events.clear();
            if (this.debugMode) {
                console.log('[EventBus] Removed all listeners for all events');
            }
        }
    }

    /**
     * Create a namespaced event bus
     * @param {string} namespace - Namespace prefix
     * @returns {Object} Namespaced event bus methods
     */
    namespace(namespace) {
        const prefixEvent = (event) => `${namespace}:${event}`;

        return {
            on: (event, callback, options) => this.on(prefixEvent(event), callback, options),
            once: (event, callback, options) => this.once(prefixEvent(event), callback, options),
            off: (event, callbackOrId) => this.off(prefixEvent(event), callbackOrId),
            emit: (event, data, options) => this.emit(prefixEvent(event), data, options),
            emitAsync: (event, data) => this.emitAsync(prefixEvent(event), data)
        };
    }

    /**
     * Get debug information
     * @returns {Object} Debug information
     */
    getDebugInfo() {
        const info = {
            totalEvents: this.events.size,
            totalListeners: 0,
            events: {}
        };

        this.events.forEach((listeners, event) => {
            info.totalListeners += listeners.length;
            info.events[event] = {
                listenerCount: listeners.length,
                listeners: listeners.map(l => ({
                    id: l.id,
                    once: l.once,
                    priority: l.priority
                }))
            };
        });

        return info;
    }
}

// Create a default instance
export const eventBus = new EventBus();

// Event constants for consistency
export const EVENTS = {
    // Map events
    MAP_INITIALIZED: 'map:initialized',
    MAP_MOVED: 'map:moved',
    MAP_ZOOMED: 'map:zoomed',
    MAP_BOUNDS_CHANGED: 'map:bounds-changed',

    // Property events
    PROPERTIES_LOADING: 'properties:loading',
    PROPERTIES_LOADED: 'properties:loaded',
    PROPERTIES_ERROR: 'properties:error',
    PROPERTY_SELECTED: 'property:selected',
    PROPERTY_HIGHLIGHTED: 'property:highlighted',

    // Filter events
    FILTERS_CHANGED: 'filters:changed',
    FILTERS_RESET: 'filters:reset',
    FILTER_APPLIED: 'filter:applied',

    // UI events
    UI_LOADING_START: 'ui:loading-start',
    UI_LOADING_END: 'ui:loading-end',
    UI_ERROR: 'ui:error',
    UI_SUCCESS: 'ui:success',

    // System events
    SYSTEM_READY: 'system:ready',
    SYSTEM_ERROR: 'system:error'
};

export default EventBus; 