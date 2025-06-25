# Property Search System Refactoring Plan

## 🎯 **Objectives**
- **Maintainability**: Break down 3,800+ line monolith into manageable modules
- **Readability**: Clear separation of concerns and consistent naming
- **Performance**: Remove duplicates and optimize critical paths
- **Testability**: Enable unit and integration testing
- **Extensibility**: Make it easy to add new features

## 📊 **Current State Analysis**

### **Issues Identified:**
1. **Monolithic Structure**: Single 3,835-line file
2. **Code Duplication**: Multiple implementations of similar functionality
3. **Mixed Responsibilities**: Map, filters, API, UI all in one class
4. **Global State**: Scattered global variables
5. **No Testing**: Zero test coverage
6. **Inconsistent Patterns**: Multiple ways to do the same thing

### **Working Functionality to Preserve:**
✅ Map initialization and rendering  
✅ Property loading from API  
✅ Filter system (location, price, type, etc.)  
✅ URL parameter handling  
✅ Map movement detection  
✅ Property sorting  
✅ City boundary overlays  
✅ Marker clustering  
✅ Property cards and popups  
✅ ACF Pro integration (enhanced version)  

## 🏗️ **Proposed Modular Architecture**

```
src/
├── core/
│   ├── PropertySearchApp.js          # Main application controller
│   ├── Config.js                     # Configuration and constants
│   └── EventBus.js                   # Event system for loose coupling
├── services/
│   ├── PropertyApiService.js         # API communication
│   ├── PropertyCacheService.js       # Caching and storage
│   └── UrlService.js                 # URL parameter management
├── components/
│   ├── map/
│   │   ├── MapController.js          # Map initialization and management
│   │   ├── MarkerManager.js          # Marker creation and clustering
│   │   └── BoundaryManager.js        # City boundaries and overlays
│   ├── filters/
│   │   ├── FilterManager.js          # Filter state management
│   │   ├── FilterUI.js               # Filter UI components
│   │   └── FilterValidation.js       # Filter validation logic
│   ├── properties/
│   │   ├── PropertyRenderer.js       # Property card rendering
│   │   ├── PropertySorter.js         # Sorting functionality
│   │   └── PropertyProcessor.js      # Data transformation
│   └── ui/
│       ├── LoadingManager.js         # Loading states
│       ├── TooltipManager.js         # Tooltips and popups
│       └── UIHelpers.js              # Common UI utilities
├── utils/
│   ├── Debounce.js                   # Debouncing utility
│   ├── GeoUtils.js                   # Geographic calculations
│   ├── Validation.js                 # Data validation
│   └── Formatting.js                 # Price, date formatting
└── tests/
    ├── unit/                         # Unit tests for each module
    ├── integration/                  # Integration tests
    └── e2e/                          # End-to-end tests
```

## 📋 **Refactoring Phases**

### **Phase 1: Foundation & Testing (Week 1)**
1. ✅ Create test suite for existing functionality
2. ✅ Set up module structure
3. ✅ Extract configuration and constants
4. ✅ Create EventBus for communication

### **Phase 2: Service Layer (Week 2)**
1. Extract API service
2. Create caching service
3. Build URL service
4. Add service tests

### **Phase 3: Core Components (Week 3)**
1. Extract MapController
2. Create FilterManager
3. Build PropertyRenderer
4. Add component tests

### **Phase 4: UI & Utilities (Week 4)**
1. Extract UI components
2. Create utility modules
3. Add integration tests
4. Performance optimization

### **Phase 5: Integration & Cleanup (Week 5)**
1. Wire all modules together
2. Remove duplicated code
3. Add comprehensive tests
4. Documentation

## 🔧 **Module Specifications**

### **PropertySearchApp.js** (Main Controller)
```javascript
class PropertySearchApp {
    constructor(config) {
        this.eventBus = new EventBus();
        this.mapController = new MapController(config.map);
        this.filterManager = new FilterManager(config.filters);
        this.propertyService = new PropertyApiService(config.api);
        // ... other services
    }

    async initialize() {
        await this.mapController.initialize();
        this.filterManager.initialize();
        this.setupEventListeners();
        await this.loadInitialProperties();
    }

    setupEventListeners() {
        this.eventBus.on('filters:changed', this.handleFiltersChanged.bind(this));
        this.eventBus.on('map:moved', this.handleMapMoved.bind(this));
        // ... other events
    }
}
```

### **Config.js** (Configuration)
```javascript
export const CONFIG = {
    API: {
        BASE_URL: 'https://solvistaproperty.com/wp-json/resales/v1',
        ENDPOINTS: {
            PROPERTIES: '/map-properties',
            ENHANCED: '/enhanced-properties',
            UNIFIED: '/unified-properties'
        },
        TIMEOUT: 10000
    },
    MAP: {
        DEFAULT_CENTER: [36.7213, -4.4217],
        DEFAULT_ZOOM: 14,
        MIN_ZOOM: 11,
        MAX_ZOOM: 17
    },
    CITIES: {
        'Málaga': { lat: 36.7213, lng: -4.4217 },
        'Marbella': { lat: 36.5101, lng: -4.8824 },
        // ... other cities
    }
};
```

### **EventBus.js** (Event System)
```javascript
class EventBus {
    constructor() {
        this.events = {};
    }

    on(event, callback) {
        if (!this.events[event]) {
            this.events[event] = [];
        }
        this.events[event].push(callback);
    }

    emit(event, data) {
        if (this.events[event]) {
            this.events[event].forEach(callback => callback(data));
        }
    }

    off(event, callback) {
        if (this.events[event]) {
            this.events[event] = this.events[event].filter(cb => cb !== callback);
        }
    }
}
```

## 🧪 **Testing Strategy**

### **Unit Tests**
- Each module tested in isolation
- Mock external dependencies
- Test edge cases and error conditions
- Aim for 90%+ code coverage

### **Integration Tests**
- Test module interactions
- Test data flow between components
- Test event system communication

### **End-to-End Tests**
- Test complete user workflows
- Test across different browsers
- Test responsive behavior

## 📈 **Performance Optimizations**

### **Code Splitting**
- Lazy load non-critical modules
- Bundle optimization
- Tree shaking for unused code

### **Caching Strategy**
- Cache API responses
- Cache processed property data
- Cache map tiles and boundaries

### **Debouncing & Throttling**
- Debounce filter changes
- Throttle map movement events
- Batch DOM updates

## 🔄 **Migration Strategy**

### **Backward Compatibility**
- Maintain existing global interfaces
- Gradual migration of features
- Feature flags for new vs old code

### **Rollback Plan**
- Keep original file as backup
- Feature toggles for each module
- Monitoring and error tracking

## 📚 **Documentation Plan**

### **Developer Documentation**
- Module API documentation
- Architecture diagrams
- Code examples and patterns

### **User Documentation**
- Feature documentation
- Troubleshooting guide
- Performance best practices

## 🎯 **Success Metrics**

### **Code Quality**
- ✅ Reduce file size from 3,835 to <500 lines per module
- ✅ Achieve 90%+ test coverage
- ✅ Eliminate code duplication
- ✅ Improve maintainability score

### **Performance**
- ✅ Reduce initial load time by 30%
- ✅ Improve filter response time by 50%
- ✅ Reduce memory usage by 25%

### **Developer Experience**
- ✅ Reduce time to add new features by 60%
- ✅ Reduce bug investigation time by 70%
- ✅ Improve code review efficiency by 80%

## 🚀 **Implementation Timeline**

| Week | Focus | Deliverables |
|------|-------|-------------|
| 1 | Foundation | Tests, structure, config |
| 2 | Services | API, cache, URL services |
| 3 | Core | Map, filters, properties |
| 4 | UI | Components, utilities |
| 5 | Integration | Final integration, cleanup |

## 🔧 **Tools & Technologies**

### **Development**
- **ES6 Modules**: For module system
- **Jest**: For testing framework
- **ESLint**: For code quality
- **Webpack**: For bundling (if needed)

### **Testing**
- **Jest**: Unit and integration tests
- **Cypress**: End-to-end tests
- **Testing Library**: DOM testing utilities

### **Documentation**
- **JSDoc**: Code documentation
- **Mermaid**: Architecture diagrams
- **Markdown**: Documentation files

---

**Next Steps**: Start with Phase 1 - create the test suite and basic module structure while preserving all existing functionality. 