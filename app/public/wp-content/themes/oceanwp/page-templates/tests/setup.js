/**
 * Test Setup - Phase 4
 * Global test configuration and mocks
 */

import { jest } from '@jest/globals';

// Mock console.error to prevent noise in tests
const originalError = console.error;
console.error = (...args) => {
    // Only show real errors, not JSDOM navigation warnings
    if (!args[0]?.toString().includes('Not implemented: navigation')) {
        originalError.apply(console, args);
    }
};

// Global DOM setup
global.window = global.window || {};
global.document = global.document || {};
global.navigator = global.navigator || {};

// Mock basic DOM methods
if (!global.window.location) {
    global.window.location = {
        search: '',
        pathname: '/',
        href: 'http://localhost/',
        assign: jest.fn(),
        replace: jest.fn(),
        reload: jest.fn()
    };
}

if (!global.window.history) {
    global.window.history = {
        pushState: jest.fn(),
        replaceState: jest.fn(),
        back: jest.fn(),
        forward: jest.fn(),
        go: jest.fn()
    };
}

// Mock performance API
global.performance = global.performance || {
    now: jest.fn(() => Date.now()),
    mark: jest.fn(),
    measure: jest.fn(),
    getEntriesByType: jest.fn(() => []),
    getEntriesByName: jest.fn(() => [])
};

// Mock ResizeObserver
global.ResizeObserver = jest.fn().mockImplementation(() => ({
    observe: jest.fn(),
    unobserve: jest.fn(),
    disconnect: jest.fn()
}));

// Mock IntersectionObserver
global.IntersectionObserver = jest.fn().mockImplementation(() => ({
    observe: jest.fn(),
    unobserve: jest.fn(),
    disconnect: jest.fn()
}));

// Mock URLSearchParams
global.URLSearchParams = class MockURLSearchParams {
    constructor(search = '') {
        this.params = new Map();
        if (search.startsWith('?')) search = search.substring(1);
        if (search) {
            search.split('&').forEach(param => {
                const [key, value] = param.split('=');
                if (key && value !== undefined) {
                    this.params.set(key, decodeURIComponent(value));
                }
            });
        }
    }
    
    get(key) { return this.params.get(key); }
    has(key) { return this.params.has(key); }
    set(key, value) { this.params.set(key, value); }
    delete(key) { this.params.delete(key); }
    entries() { return this.params.entries(); }
    keys() { return this.params.keys(); }
    values() { return this.params.values(); }
    toString() {
        return Array.from(this.params.entries())
            .map(([key, value]) => `${key}=${encodeURIComponent(value)}`)
            .join('&');
    }
};

// Increase timeout for async operations
jest.setTimeout(30000);

// Cleanup after each test
afterEach(() => {
    jest.clearAllMocks();
    jest.restoreAllMocks();
    
    // Don't reset window.location here - let individual tests manage it
}); 