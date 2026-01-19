import './bootstrap';
import Alpine from 'alpinejs';
import 'lazysizes';
import 'intersection-observer';

// Import Chart.js dynamically when needed
let Chart;

// Performance optimized Alpine.js setup
window.Alpine = Alpine;

// Global utility functions for performance
window.debounce = function(func, wait) {
    let timeout;
    return function executedFunction(...args) {
        const later = () => {
            clearTimeout(timeout);
            func(...args);
        };
        clearTimeout(timeout);
        timeout = setTimeout(later, wait);
    };
};

window.throttle = function(func, limit) {
    let inThrottle;
    return function() {
        const args = arguments;
        const context = this;
        if (!inThrottle) {
            func.apply(context, args);
            inThrottle = true;
            setTimeout(() => inThrottle = false, limit);
        }
    };
};

// Lazy load Chart.js when needed
window.loadChart = async function() {
    if (!Chart) {
        const chartModule = await import('chart.js/auto');
        Chart = chartModule.default;
    }
    return Chart;
};

// Performance monitoring for development
if (import.meta.env.DEV) {
    // Monitor navigation timing
    window.addEventListener('load', () => {
        setTimeout(() => {
            const perfData = performance.getEntriesByType('navigation')[0];
            if (perfData) {
                console.log('Page Load Performance:', {
                    'DOM Content Loaded': `${perfData.domContentLoadedEventEnd - perfData.domContentLoadedEventStart}ms`,
                    'Load Complete': `${perfData.loadEventEnd - perfData.loadEventStart}ms`,
                    'Total Load Time': `${perfData.loadEventEnd - perfData.navigationStart}ms`
                });
            }
        }, 100);
    });
}

// Optimize Alpine data functions
Alpine.data('searchForm', () => ({
    loading: false,
    results: [],
    
    async search(query) {
        if (!query.trim()) {
            this.results = [];
            return;
        }
        
        this.loading = true;
        
        try {
            const response = await fetch(`/api/search?q=${encodeURIComponent(query)}`);
            this.results = await response.json();
        } catch (error) {
            console.error('Search error:', error);
            this.results = [];
        } finally {
            this.loading = false;
        }
    }
}));

// Optimized chart component
Alpine.data('chartComponent', () => ({
    chart: null,
    
    async initChart(type, data, options = {}) {
        const ChartJS = await loadChart();
        
        if (this.chart) {
            this.chart.destroy();
        }
        
        const ctx = this.$refs.canvas.getContext('2d');
        this.chart = new ChartJS(ctx, {
            type,
            data,
            options: {
                responsive: true,
                maintainAspectRatio: false,
                animation: {
                    duration: 300 // Faster animations
                },
                ...options
            }
        });
    },
    
    updateChart(newData) {
        if (this.chart) {
            this.chart.data = newData;
            this.chart.update('none'); // No animation for updates
        }
    },
    
    destroy() {
        if (this.chart) {
            this.chart.destroy();
            this.chart = null;
        }
    }
}));

// Image lazy loading
Alpine.data('lazyImage', () => ({
    loaded: false,
    error: false,
    
    init() {
        const img = this.$refs.image;
        
        if ('IntersectionObserver' in window) {
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        this.loadImage();
                        observer.unobserve(entry.target);
                    }
                });
            });
            
            observer.observe(img);
        } else {
            // Fallback for older browsers
            this.loadImage();
        }
    },
    
    loadImage() {
        const img = this.$refs.image;
        const src = img.dataset.src;
        
        if (src) {
            img.onload = () => {
                this.loaded = true;
            };
            
            img.onerror = () => {
                this.error = true;
            };
            
            img.src = src;
        }
    }
}));

// Performance optimizations from PHM
document.addEventListener('DOMContentLoaded', function() {
    // Lazy load images
    if ('IntersectionObserver' in window) {
        const imageObserver = new IntersectionObserver((entries, observer) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const img = entry.target;
                    img.src = img.dataset.src;
                    img.classList.remove('lazy');
                    img.classList.add('lazy-loaded');
                    observer.unobserve(img);
                }
            });
        });

        document.querySelectorAll('img[data-src]').forEach(img => {
            imageObserver.observe(img);
        });
    }

    // Optimize scroll performance
    let ticking = false;
    function updateScrollElements() {
        // Update scroll-dependent elements here
        ticking = false;
    }

    function requestTick() {
        if (!ticking) {
            requestAnimationFrame(updateScrollElements);
            ticking = true;
        }
    }

    window.addEventListener('scroll', requestTick, { passive: true });

    // Preload critical resources
    const criticalResources = [
        '/build/assets/app.css',
        '/build/assets/app.js'
    ];

    criticalResources.forEach(resource => {
        const link = document.createElement('link');
        link.rel = 'preload';
        if (resource.endsWith('.css')) {
            link.as = 'style';
        } else if (resource.endsWith('.js')) {
            link.as = 'script';
        }
        link.href = resource;
        document.head.appendChild(link);
    });
});

// Start Alpine
Alpine.start();
