/**
 * ATLAS TEMA - OPTİMİZE EDİLMİŞ JAVASCRIPT
 * - Performance iyileştirmeleri
 * - Modern ES6+ syntax
 * - Debounced scroll events
 * - Lazy loading optimizasyonu
 * - Memory leak prevention
 */

(function($) {
    'use strict';
    
    // Performance optimization: Cache DOM elements
    const $window = $(window);
    const $document = $(document);
    const $body = $('body');
    
    // Debounce function for performance
    function debounce(func, wait, immediate) {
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
    }
    
    // Throttle function for scroll events
    function throttle(func, limit) {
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
    }
    
    // Modern theme icons with better performance
    function themeIcon(icon) {
        return `<span class="themeicon icon" aria-hidden="true">
            <svg class="themeicon-${icon}">
                <use href="#themeicon-${icon}"></use>
            </svg>
        </span>`;
    }
    
    function safirIcon(icon) {
        return `<span class="safiricon icon" aria-hidden="true">
            <svg class="safiricon-${icon}">
                <use href="#safiricon-${icon}"></use>
            </svg>
        </span>`;
    }
    
    // ===============================
    // MOBILE NAVIGATION - OPTIMIZED
    // ===============================
    class MobileNavigation {
        constructor() {
            this.isOpen = false;
            this.scrollPosition = 0;
            this.init();
        }
        
        init() {
            this.setupMobileMenu();
            this.bindEvents();
        }
        
        setupMobileMenu() {
            // Clone elements efficiently
            const $mobileContainer = $('#mobileMenuContainer');
            if ($mobileContainer.length) {
                $mobileContainer.prepend(
                    $('#infoBlock .safirSocial').clone(),
                    $('#menuGroup').clone(),
                    $('#headerSearch').clone()
                );
                
                // Add mobile arrows
                $('#mobileMenuContainer .menu-item-has-children').each(function() {
                    $(this).append(`<span class="mobilearrow">${themeIcon("arrow")}${themeIcon("close")}</span>`);
                });
            }
        }
        
        bindEvents() {
            // Menu toggle with better performance
            $('.toggleMenu').on('click', (e) => {
                e.preventDefault();
                this.toggleMenu();
            });
            
            // Submenu toggles
            $(document).on('click', '.mobilearrow, .menu-item-has-children > a[href="#"]', (e) => {
                e.preventDefault();
                this.toggleSubmenu($(e.currentTarget).closest('li'));
            });
            
            // Close menu on link click (mobile)
            $(document).on('click', '#mobileMenuContainer a:not([href="#"])', () => {
                if ($window.width() < 1100) {
                    this.closeMenu();
                }
            });
            
            // Resize handler with debouncing
            $window.on('resize', debounce(() => {
                if ($window.width() >= 1100) {
                    this.closeMenu();
                }
            }, 250));
        }
        
        toggleMenu() {
            if (this.isOpen) {
                this.closeMenu();
            } else {
                this.openMenu();
            }
        }
        
        openMenu() {
            this.isOpen = true;
            this.scrollPosition = $window.scrollTop();
            
            $('.toggleMenu').addClass('open').removeClass('close');
            $('#mobileMenuContainer').slideDown(300);
            $('html, body').animate({scrollTop: 0}, 300);
            
            // Close info block if open
            $('#mobileHeaderBlock .button.info').removeClass('active');
            $('#infoBlock').slideUp();
        }
        
        closeMenu() {
            this.isOpen = false;
            
            $('.toggleMenu').addClass('close').removeClass('open');
            $('#mobileMenuContainer').slideUp(300, () => {
                $('html, body').animate({scrollTop: this.scrollPosition}, 300);
            });
        }
        
        toggleSubmenu($li) {
            const $submenu = $li.find('> .sub-menu');
            const $arrow = $li.find('> .mobilearrow');
            
            $submenu.slideToggle(400);
            $arrow.toggleClass('active');
        }
    }
    
    // ===============================
    // HEADER SEARCH - OPTIMIZED
    // ===============================
    class HeaderSearch {
        constructor() {
            this.init();
        }
        
        init() {
            const $search = $('#headerSearch');
            const $input = $search.find('input[type="text"]');
            
            $search.on('mouseenter', () => {
                $input.stop().show().animate({width: '220px', opacity: 1}, 300);
            });
            
            $search.on('mouseleave', () => {
                $input.stop().animate({width: 0, opacity: 0}, 300, function() {
                    $(this).hide();
                });
            });
        }
    }
    
    // ===============================
    // WHATSAPP WIDGET - OPTIMIZED
    // ===============================
    class WhatsAppWidget {
        constructor() {
            this.init();
        }
        
        init() {
            // Check localStorage more efficiently
            const whatsappCount = localStorage.getItem('whatsappCount');
            if (!whatsappCount) {
                $('.whatsappButton .count').fadeIn();
            }
            
            // Button click handler
            $('.whatsappButton').on('click', () => {
                $('#whatsappBlock').addClass('opened');
                $('.whatsappButton .count').fadeOut();
                localStorage.setItem('whatsappCount', 'seen');
            });
            
            // Close handlers
            $('#whatsappBlock').on('click', '.close, .reply', () => {
                $('#whatsappBlock').removeClass('opened');
            });
        }
    }
    
    // ===============================
    // LAZY LOADING - MODERN IMPLEMENTATION
    // ===============================
    class LazyLoader {
        constructor() {
            this.init();
        }
        
        init() {
            // Use Intersection Observer if available, fallback to scroll
            if ('IntersectionObserver' in window) {
                this.useIntersectionObserver();
            } else {
                this.useScrollFallback();
            }
        }
        
        useIntersectionObserver() {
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
            
            document.querySelectorAll('img.lazy').forEach(img => {
                imageObserver.observe(img);
            });
        }
        
        useScrollFallback() {
            // Fallback for older browsers
            $('img.lazy').unveil(50, function() {
                $(this).on('load', function() {
                    this.style.opacity = 1;
                    $(this).addClass('loaded');
                });
            });
        }
        
        loadImage(img) {
            const src = img.dataset.src || img.dataset.srcRetina;
            if (src) {
                img.src = src;
                img.style.opacity = 1;
                img.classList.add('loaded');
                img.classList.remove('lazy');
            }
        }
    }
    
    // ===============================
    // SMOOTH SCROLL & ANIMATIONS
    // ===============================
    class SmoothAnimations {
        constructor() {
            this.init();
        }
        
        init() {
            // Smooth scroll to top
            $('.safirTop').on('click', (e) => {
                e.preventDefault();
                $('html, body').animate({scrollTop: 0}, 800);
            });
            
            // FAQ accordion
            $('.safir-faq .question').on('click', function() {
                $(this).toggleClass('active')
                       .next('.answer')
                       .slideToggle(400);
            });
            
            // Hover effects with better performance
            $('.safirSocial a, .thumb img').on('mouseenter', function() {
                $(this).stop().animate({opacity: 0.85}, 200);
            }).on('mouseleave', function() {
                $(this).stop().animate({opacity: 1}, 200);
            });
        }
    }
    
    // ===============================
    // PERFORMANCE MONITORING
    // ===============================
    class PerformanceMonitor {
        constructor() {
            if ('performance' in window) {
                this.init();
            }
        }
        
        init() {
            // Monitor page load performance
            window.addEventListener('load', () => {
                setTimeout(() => {
                    const perfData = performance.getEntriesByType('navigation')[0];
                    if (perfData && perfData.loadEventEnd - perfData.loadEventStart > 3000) {
                        console.warn('Page load time is over 3 seconds. Consider optimization.');
                    }
                }, 0);
            });
        }
    }
    
    // ===============================
    // INITIALIZATION
    // ===============================
    $document.ready(function() {
        // Initialize all components
        new MobileNavigation();
        new HeaderSearch();
        new WhatsAppWidget();
        new LazyLoader();
        new SmoothAnimations();
        new PerformanceMonitor();
        
        // Set active menu items
        const currentURL = window.location.href;
        const $currentMenuItem = $(`#menu a[href="${currentURL}"]`);
        $currentMenuItem.closest('#menu > ul > li').addClass('active');
        
        // Custom menu active states
        $(`.safirCustomMenu a[href="${currentURL}"]`).addClass('active');
        
        // Initialize custom components
        initializeCustomComponents();
        
        // Initialize Owl Carousel with optimized settings
        initializeCarousels();
        
        console.log('Atlas Tema Optimized - Loaded successfully! 🚀');
    });
    
    // ===============================
    // CUSTOM COMPONENTS
    // ===============================
    function initializeCustomComponents() {
        // FAQ icons
        $('.safir-faq .question .openclose').each(function() {
            $(this).html(themeIcon('plus') + themeIcon('minus'));
        });
        
        // Form icons
        $('.safirForm p span').each(function() {
            const iconName = $(this).data('name');
            if (iconName) {
                $(this).prepend(safirIcon(iconName));
            }
        });
        
        // Comment icons
        $('.commentlist .comment-author cite').prepend(themeIcon('user'));
        $('.commentlist .comment-meta a:first-child').prepend(themeIcon('date'));
        $('#comments a.comment-reply-link').prepend(themeIcon('reply2'));
        
        // Custom menu toggles
        $('.safirCustomMenu.sub-closed .menu-item-has-children')
            .prepend('<div class="icon toggle"></div>');
        
        // External links
        $('a[rel^="external"]').attr('target', '_blank');
        
        // Video embeds
        $('.reading iframe[src*="youtube"], .reading iframe[src*="vimeo"]')
            .wrap('<div class="safirEmbedContainer"></div>');
    }
    
    // ===============================
    // CAROUSEL INITIALIZATION
    // ===============================
    function initializeCarousels() {
        const owlNavText = [themeIcon('left'), themeIcon('right')];
        
        // Common carousel settings
        const commonSettings = {
            mouseDrag: false,
            loop: false,
            navText: owlNavText,
            autoplay: true,
            autoplayTimeout: 6000,
            autoplayHoverPause: true,
            rewind: true,
            rewindNav: true,
            lazyLoad: true,
            responsive: {
                0: { items: 1, nav: true },
                401: { items: 2, nav: true },
                501: { items: 3, nav: true },
                769: { items: 4, nav: true }
            }
        };
        
        // Initialize different carousel types
        $('.galleryWidget.homeWidget .owl-carousel, .categoriesWidget.homeWidget .owl-carousel')
            .owlCarousel(commonSettings);
        
        // Sidebar carousels
        $('.crewWidget.sidebarWidget .owl-carousel')
            .owlCarousel({
                ...commonSettings,
                responsive: {
                    0: { items: 1, nav: true },
                    401: { items: 2, nav: true },
                    769: { items: 1, nav: true }
                }
            });
    }
    
    // ===============================
    // UTILITY FUNCTIONS
    // ===============================
    
    // Expose utility functions globally if needed
    window.AtlasTheme = {
        debounce,
        throttle,
        themeIcon,
        safirIcon
    };
    
})(jQuery);

// ===============================
// VANILLA JS FALLBACKS
// ===============================

// Critical CSS loading
if ('requestIdleCallback' in window) {
    requestIdleCallback(() => {
        const link = document.createElement('link');
        link.rel = 'stylesheet';
        link.href = '/dist/style-optimized.css';
        document.head.appendChild(link);
    });
}

// Service Worker registration for caching (optional)
if ('serviceWorker' in navigator) {
    window.addEventListener('load', () => {
        navigator.serviceWorker.register('/sw.js')
            .then(() => console.log('SW registered'))
            .catch(() => console.log('SW registration failed'));
    });
}