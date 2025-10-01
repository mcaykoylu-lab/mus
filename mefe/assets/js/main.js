/**
 * MEFE Theme JavaScript
 * Modern WordPress theme with enterprise-grade features
 * Version: 1.0.0
 */

(function($) {
    'use strict';
    
    // Cache DOM elements
    const $window = $(window);
    const $document = $(document);
    const $body = $('body');
    
    /**
     * Utility Functions
     */
    const Utils = {
        // Debounce function for performance
        debounce: function(func, wait, immediate) {
            let timeout;
            return function executedFunction() {
                const context = this;
                const args = arguments;
                const later = function() {
                    timeout = null;
                    if (!immediate) func.apply(context, args);
                };
                const callNow = immediate && !timeout;
                clearTimeout(timeout);
                timeout = setTimeout(later, wait);
                if (callNow) func.apply(context, args);
            };
        },
        
        // Throttle function
        throttle: function(func, limit) {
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
        },
        
        // Check if element is in viewport
        isInViewport: function(element) {
            const rect = element.getBoundingClientRect();
            return (
                rect.top >= 0 &&
                rect.left >= 0 &&
                rect.bottom <= (window.innerHeight || document.documentElement.clientHeight) &&
                rect.right <= (window.innerWidth || document.documentElement.clientWidth)
            );
        }
    };
    
    /**
     * Mobile Navigation Handler
     */
    const MobileNav = {
        init: function() {
            this.menuToggle = $('.menu-toggle');
            this.navMenu = $('.nav-menu');
            this.bindEvents();
        },
        
        bindEvents: function() {
            this.menuToggle.on('click', this.toggleMenu.bind(this));
            
            // Close menu when clicking outside
            $document.on('click', (e) => {
                if (!$(e.target).closest('.main-navigation').length) {
                    this.closeMenu();
                }
            });
            
            // Close menu on window resize
            $window.on('resize', Utils.debounce(() => {
                if ($window.width() > 991) {
                    this.closeMenu();
                }
            }, 250));
            
            // Handle submenu arrows on mobile
            $('.menu-item-has-children > a').on('click', function(e) {
                if ($window.width() <= 991) {
                    e.preventDefault();
                    $(this).next('.sub-menu').slideToggle();
                    $(this).toggleClass('submenu-open');
                }
            });
        },
        
        toggleMenu: function() {
            this.navMenu.toggleClass('active');
            this.menuToggle.toggleClass('active');
            
            // Animate hamburger lines
            const lines = this.menuToggle.find('.hamburger-line');
            if (this.menuToggle.hasClass('active')) {
                lines.eq(0).css('transform', 'rotate(45deg) translate(5px, 5px)');
                lines.eq(1).css('opacity', '0');
                lines.eq(2).css('transform', 'rotate(-45deg) translate(7px, -6px)');
            } else {
                lines.css({'transform': 'none', 'opacity': '1'});
            }
        },
        
        closeMenu: function() {
            this.navMenu.removeClass('active');
            this.menuToggle.removeClass('active');
            const lines = this.menuToggle.find('.hamburger-line');
            lines.css({'transform': 'none', 'opacity': '1'});
        }
    };
    
    /**
     * Header Search Handler
     */
    const HeaderSearch = {
        init: function() {
            this.searchToggle = $('.search-toggle');
            this.searchContainer = $('.search-form-container');
            this.searchField = $('.search-field');
            this.bindEvents();
        },
        
        bindEvents: function() {
            this.searchToggle.on('click', this.toggleSearch.bind(this));
            
            // Close search when clicking outside
            $document.on('click', (e) => {
                if (!$(e.target).closest('.header-search').length) {
                    this.closeSearch();
                }
            });
            
            // Close on escape key
            $document.on('keydown', (e) => {
                if (e.keyCode === 27) { // ESC key
                    this.closeSearch();
                }
            });
        },
        
        toggleSearch: function(e) {
            e.preventDefault();
            if (this.searchContainer.hasClass('active')) {
                this.closeSearch();
            } else {
                this.openSearch();
            }
        },
        
        openSearch: function() {
            this.searchContainer.addClass('active');
            setTimeout(() => {
                this.searchField.focus();
            }, 300);
        },
        
        closeSearch: function() {
            this.searchContainer.removeClass('active');
        }
    };
    
    /**
     * Smooth Scroll Handler
     */
    const SmoothScroll = {
        init: function() {
            this.bindEvents();
        },
        
        bindEvents: function() {
            // Smooth scroll for anchor links
            $('a[href*=\"#\"]:not([href=\"#\"])').on('click', function(e) {
                if (location.pathname.replace(/^\//, '') === this.pathname.replace(/^\//, '') && 
                    location.hostname === this.hostname) {
                    const target = $(this.hash);
                    if (target.length) {
                        e.preventDefault();
                        $('html, body').animate({
                            scrollTop: target.offset().top - 100
                        }, 800);
                    }
                }
            });
        }
    };
    
    /**
     * Back to Top Button
     */
    const BackToTop = {
        init: function() {
            this.button = $('.back-to-top');
            this.bindEvents();
        },
        
        bindEvents: function() {
            $window.on('scroll', Utils.throttle(this.toggleVisibility.bind(this), 100));
            this.button.on('click', this.scrollToTop.bind(this));
        },
        
        toggleVisibility: function() {
            if ($window.scrollTop() > 300) {
                this.button.addClass('visible');
            } else {
                this.button.removeClass('visible');
            }
        },
        
        scrollToTop: function(e) {
            e.preventDefault();
            $('html, body').animate({scrollTop: 0}, 800);
        }
    };
    
    /**
     * Lazy Loading Images
     */
    const LazyLoad = {
        init: function() {
            if ('IntersectionObserver' in window) {
                this.setupIntersectionObserver();
            } else {
                this.fallbackLazyLoad();
            }
        },
        
        setupIntersectionObserver: function() {
            const imageObserver = new IntersectionObserver((entries, observer) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        const img = entry.target;
                        this.loadImage(img);
                        observer.unobserve(img);
                    }
                });
            }, {
                rootMargin: '50px 0px',
                threshold: 0.01
            });
            
            document.querySelectorAll('img[loading=\"lazy\"]').forEach(img => {
                imageObserver.observe(img);
            });
        },
        
        fallbackLazyLoad: function() {
            // Fallback for older browsers
            $window.on('scroll resize', Utils.throttle(() => {
                $('img[loading=\"lazy\"]').each(function() {
                    if (Utils.isInViewport(this)) {
                        this.loading = 'eager';
                    }
                });
            }, 100));
        },
        
        loadImage: function(img) {
            img.classList.add('loaded');
        }
    };
    
    /**
     * Form Enhancements
     */
    const FormEnhancements = {
        init: function() {
            this.enhanceSearchForms();
            this.enhanceCommentForm();
        },
        
        enhanceSearchForms: function() {
            $('.search-form').each(function() {
                const $form = $(this);
                const $field = $form.find('.search-field');
                
                // Add placeholder animation
                $field.on('focus', function() {
                    $form.addClass('focused');
                }).on('blur', function() {
                    if (!$(this).val()) {
                        $form.removeClass('focused');
                    }
                });
            });
        },
        
        enhanceCommentForm: function() {
            $('.comment-form input, .comment-form textarea').each(function() {
                const $field = $(this);
                const $parent = $field.parent();
                
                $field.on('focus', function() {
                    $parent.addClass('focused');
                }).on('blur', function() {
                    if (!$(this).val()) {
                        $parent.removeClass('focused');
                    }
                });
            });
        }
    };
    
    /**
     * Accessibility Enhancements
     */
    const Accessibility = {
        init: function() {
            this.setupKeyboardNavigation();
            this.setupFocusManagement();
            this.setupAriaLabels();
        },
        
        setupKeyboardNavigation: function() {
            // Enable keyboard navigation for mobile menu
            $('.menu-toggle').on('keydown', function(e) {
                if (e.keyCode === 13 || e.keyCode === 32) { // Enter or Space
                    e.preventDefault();
                    $(this).click();
                }
            });
            
            // Escape key functionality
            $document.on('keydown', function(e) {
                if (e.keyCode === 27) { // ESC
                    MobileNav.closeMenu();\n                    HeaderSearch.closeSearch();\n                }\n            });\n        },\n        \n        setupFocusManagement: function() {\n            // Trap focus in mobile menu when open\n            $('.nav-menu').on('keydown', 'a', function(e) {\n                if (e.keyCode === 9) { // Tab key\n                    const $menu = $(this).closest('.nav-menu');\n                    const $focusable = $menu.find('a');\n                    const currentIndex = $focusable.index(this);\n                    \n                    if (e.shiftKey) {\n                        // Shift + Tab\n                        if (currentIndex === 0) {\n                            e.preventDefault();\n                            $focusable.last().focus();\n                        }\n                    } else {\n                        // Tab\n                        if (currentIndex === $focusable.length - 1) {\n                            e.preventDefault();\n                            $focusable.first().focus();\n                        }\n                    }\n                }\n            });\n        },\n        \n        setupAriaLabels: function() {\n            // Add aria-expanded to menu toggle\n            $('.menu-toggle').attr('aria-expanded', 'false');\n            \n            // Update aria-expanded when menu toggles\n            $document.on('click', '.menu-toggle', function() {\n                const expanded = $(this).attr('aria-expanded') === 'true';\n                $(this).attr('aria-expanded', !expanded);\n            });\n        }\n    };\n    \n    /**\n     * Performance Monitoring\n     */\n    const Performance = {\n        init: function() {\n            if ('performance' in window) {\n                this.monitorPageLoad();\n            }\n        },\n        \n        monitorPageLoad: function() {\n            window.addEventListener('load', () => {\n                setTimeout(() => {\n                    const perfData = performance.getEntriesByType('navigation')[0];\n                    if (perfData) {\n                        const loadTime = perfData.loadEventEnd - perfData.loadEventStart;\n                        if (loadTime > 3000) {\n                            console.warn('MEFE Theme: Page load time is over 3 seconds. Consider optimization.');\n                        }\n                    }\n                }, 0);\n            });\n        }\n    };\n    \n    /**\n     * Theme Customization API\n     */\n    window.MEFE = {\n        Utils: Utils,\n        MobileNav: MobileNav,\n        HeaderSearch: HeaderSearch,\n        BackToTop: BackToTop,\n        \n        // Allow external customization\n        addCustomScript: function(callback) {\n            if (typeof callback === 'function') {\n                callback();\n            }\n        }\n    };\n    \n    /**\n     * Initialize everything when document is ready\n     */\n    $document.ready(function() {\n        // Core functionality\n        MobileNav.init();\n        HeaderSearch.init();\n        SmoothScroll.init();\n        BackToTop.init();\n        LazyLoad.init();\n        FormEnhancements.init();\n        Accessibility.init();\n        Performance.init();\n        \n        // Add loaded class to body for CSS animations\n        setTimeout(() => {\n            $body.addClass('loaded');\n        }, 100);\n        \n        console.log('🚀 MEFE Theme loaded successfully!');\n    });\n    \n    /**\n     * Handle window load event\n     */\n    $window.on('load', function() {\n        // Remove loading states\n        $('.loading').removeClass('loading');\n        \n        // Initialize any plugins that need full page load\n        $body.addClass('fully-loaded');\n    });\n    \n})(jQuery);\n\n/**\n * Vanilla JS fallbacks and modern enhancements\n */\n\n// Service Worker registration for offline functionality\nif ('serviceWorker' in navigator) {\n    window.addEventListener('load', () => {\n        navigator.serviceWorker.register('/sw.js')\n            .then(() => console.log('MEFE: Service Worker registered'))\n            .catch(() => console.log('MEFE: Service Worker registration failed'));\n    });\n}\n\n// WebP support detection\n(function() {\n    function supportsWebP(callback) {\n        const webP = new Image();\n        webP.onload = webP.onerror = function () {\n            callback(webP.height === 2);\n        };\n        webP.src = \"data:image/webp;base64,UklGRjoAAABXRUJQVlA4IC4AAACyAgCdASoCAAIALmk0mk0iIiIiIgBoSygABc6WWgAA/veff/0PP8bA//LwYAAA\";\n    }\n    \n    supportsWebP(function(supported) {\n        document.documentElement.classList.add(supported ? 'webp' : 'no-webp');\n    });\n})();\n\n// Critical resource preloading\nif ('requestIdleCallback' in window) {\n    requestIdleCallback(() => {\n        // Preload non-critical CSS\n        const link = document.createElement('link');\n        link.rel = 'stylesheet';\n        link.href = 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css';\n        link.media = 'print';\n        link.onload = function() { this.media = 'all'; };\n        document.head.appendChild(link);\n    });\n}\n\n// Modern browser feature detection\nconst ModernFeatures = {\n    supportsGrid: CSS.supports('display', 'grid'),\n    supportsFlexbox: CSS.supports('display', 'flex'),\n    supportsCustomProperties: CSS.supports('color', 'var(--color)'),\n    \n    init: function() {\n        // Add feature classes to html element\n        const html = document.documentElement;\n        \n        html.classList.toggle('supports-grid', this.supportsGrid);\n        html.classList.toggle('supports-flexbox', this.supportsFlexbox);\n        html.classList.toggle('supports-custom-properties', this.supportsCustomProperties);\n        \n        // Fallbacks for older browsers\n        if (!this.supportsGrid) {\n            console.warn('MEFE Theme: CSS Grid not supported, using flexbox fallbacks');\n        }\n    }\n};\n\n// Initialize modern features\nif (document.readyState === 'loading') {\n    document.addEventListener('DOMContentLoaded', ModernFeatures.init.bind(ModernFeatures));\n} else {\n    ModernFeatures.init();\n}"