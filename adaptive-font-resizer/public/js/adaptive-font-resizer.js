/**
 * Adaptive Font Resizer JavaScript
 * 
 * Handles font resizing functionality including:
 * - Automatic scaling based on viewport size
 * - User preference detection and application
 * - Smooth transitions
 * - ARIA announcements for accessibility
 */
(function($) {
    'use strict';

    // Store DOM elements and settings
    const elements = {
        controls: null,
        decreaseBtn: null,
        increaseBtn: null,
        resetBtn: null,
        slider: null
    };

    const settings = {
        minSize: parseFloat(afrData.settings.min_font_size),
        maxSize: parseFloat(afrData.settings.max_font_size),
        scaleFactor: parseFloat(afrData.settings.scale_factor),
        transitionDuration: parseInt(afrData.settings.transition_duration),
        enableAutoScaling: Boolean(afrData.settings.enable_auto_scaling),
        enableUserControls: Boolean(afrData.settings.enable_user_controls)
    };

    let currentSize = settings.minSize;
    let baseSize = settings.minSize;
    let resizeTimeout;

    /**
     * Initialize the font resizer
     */
    function init() {
        // Cache DOM elements
        cacheElements();

        // Set up event listeners
        bindEvents();

        // Initialize font size from saved preference or system settings
        initializeFontSize();

        // Apply initial font size
        updateFontSize(currentSize);

        // Initialize automatic scaling if enabled
        if (settings.enableAutoScaling) {
            handleViewportScaling();
        }
    }

    /**
     * Cache DOM elements
     */
    function cacheElements() {
        elements.controls = $('#afr-controls');
        elements.decreaseBtn = elements.controls.find('.afr-decrease');
        elements.increaseBtn = elements.controls.find('.afr-increase');
        elements.resetBtn = elements.controls.find('.afr-reset');
        elements.slider = elements.controls.find('.afr-slider');
    }

    /**
     * Bind event listeners
     */
    function bindEvents() {
        if (settings.enableUserControls) {
            // Button controls
            elements.decreaseBtn.on('click', decreaseSize);
            elements.increaseBtn.on('click', increaseSize);
            elements.resetBtn.on('click', resetSize);

            // Slider control
            elements.slider.on('input', handleSliderChange);
            
            // Keyboard shortcuts
            $(document).on('keydown', handleKeyboardShortcuts);
        }

        // Viewport changes
        if (settings.enableAutoScaling) {
            $(window).on('resize', debounce(handleViewportScaling, 250));
        }
    }

    /**
     * Initialize font size from saved preference or system settings
     */
    function initializeFontSize() {
        // Check for saved preference
        const savedSize = getCookie('afr_font_size');
        if (savedSize) {
            currentSize = parseFloat(savedSize);
            return;
        }

        // Check for system preferences
        if (window.matchMedia) {
            const prefersLargerText = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            if (prefersLargerText) {
                currentSize = Math.min(settings.maxSize, settings.minSize * 1.25);
            }
        }
    }

    /**
     * Update font size and apply changes
     */
    function updateFontSize(newSize) {
        // Ensure size is within bounds
        newSize = Math.max(settings.minSize, Math.min(settings.maxSize, newSize));

        // Update current size
        currentSize = newSize;

        // Apply transitions
        document.documentElement.style.setProperty('--afr-transition-duration', `${settings.transitionDuration}ms`);

        // Update root font size
        document.documentElement.style.setProperty('--afr-font-size', `${newSize}px`);

        // Update UI controls
        updateControls();

        // Save preference
        savePreference(newSize);

        // Announce change to screen readers
        announceChange(newSize);
    }

    /**
     * Handle automatic scaling based on viewport size
     */
    function handleViewportScaling() {
        if (!settings.enableAutoScaling) return;

        const viewportWidth = window.innerWidth;
        let scaleFactor = 1;

        // Calculate scale factor based on viewport width
        if (viewportWidth < 480) {
            scaleFactor = 0.8;
        } else if (viewportWidth > 1920) {
            scaleFactor = 1.2;
        } else {
            scaleFactor = 0.8 + (viewportWidth - 480) * 0.0002;
        }

        // Apply scaling to base size
        updateFontSize(baseSize * scaleFactor);
    }

    /**
     * Increase font size
     */
    function increaseSize() {
        const newSize = currentSize * settings.scaleFactor;
        updateFontSize(newSize);
    }

    /**
     * Decrease font size
     */
    function decreaseSize() {
        const newSize = currentSize / settings.scaleFactor;
        updateFontSize(newSize);
    }

    /**
     * Reset font size to default
     */
    function resetSize() {
        updateFontSize(settings.minSize);
    }

    /**
     * Handle slider change
     */
    function handleSliderChange(e) {
        updateFontSize(parseFloat(e.target.value));
    }

    /**
     * Handle keyboard shortcuts
     */
    function handleKeyboardShortcuts(e) {
        // Only handle if Alt key is pressed
        if (!e.altKey) return;

        switch (e.key) {
            case '+':
                e.preventDefault();
                increaseSize();
                break;
            case '-':
                e.preventDefault();
                decreaseSize();
                break;
            case '0':
                e.preventDefault();
                resetSize();
                break;
        }
    }

    /**
     * Update UI controls to reflect current size
     */
    function updateControls() {
        if (!settings.enableUserControls) return;

        // Update slider value if it exists
        if (elements.slider.length) {
            elements.slider.val(currentSize);
        }

        // Update button states
        elements.decreaseBtn.prop('disabled', currentSize <= settings.minSize);
        elements.increaseBtn.prop('disabled', currentSize >= settings.maxSize);
    }

    /**
     * Save user preference
     */
    function savePreference(size) {
        $.ajax({
            url: afrData.ajaxUrl,
            type: 'POST',
            data: {
                action: 'afr_save_preference',
                nonce: afrData.nonce,
                size: size
            }
        });
    }

    /**
     * Announce font size change to screen readers
     */
    function announceChange(size) {
        const announcement = `Font size changed to ${Math.round(size)}px`;
        const ariaLive = $('<div>', {
            'aria-live': 'polite',
            'class': 'sr-only',
            text: announcement
        });

        $('body').append(ariaLive);
        setTimeout(() => ariaLive.remove(), 1000);
    }

    /**
     * Debounce function for resize events
     */
    function debounce(func, wait) {
        let timeout;
        return function executedFunction(...args) {
            const later = () => {
                clearTimeout(timeout);
                func(...args);
            };
            clearTimeout(timeout);
            timeout = setTimeout(later, wait);
        };
    }

    /**
     * Get cookie value by name
     */
    function getCookie(name) {
        const match = document.cookie.match(new RegExp('(^| )' + name + '=([^;]+)'));
        return match ? decodeURIComponent(match[2]) : null;
    }

    // Initialize on document ready
    $(document).ready(init);

})(jQuery);