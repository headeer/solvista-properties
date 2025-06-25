export default {
    testEnvironment: 'jsdom',
    setupFilesAfterEnv: ['<rootDir>/tests/setup.js'],
    testMatch: [
        '<rootDir>/tests/**/*.test.js'
    ],
    collectCoverageFrom: [
        'src/**/*.js',
        '!src/**/*.test.js'
    ],
    transform: {},
    // Optimize for memory usage
    maxWorkers: 1,
    workerIdleMemoryLimit: '1GB',
    // Prevent hanging tests
    testTimeout: 10000,
    // Clear mocks between tests
    clearMocks: true,
    restoreMocks: true,
    // Coverage settings
    coverageDirectory: 'coverage',
    coverageReporters: ['text', 'lcov', 'html']
}; 