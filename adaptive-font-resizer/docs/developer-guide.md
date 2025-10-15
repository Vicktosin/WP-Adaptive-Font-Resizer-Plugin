# Adaptive Font Resizer - Developer Documentation

## Overview

The Adaptive Font Resizer plugin provides a flexible and accessible way to implement dynamic font resizing in WordPress websites. This documentation covers the plugin's architecture, APIs, hooks, and customization options.

## Architecture

The plugin follows a modular architecture with clear separation of concerns:

```
adaptive-font-resizer/
├── admin/
│   └── class-admin.php            # Admin interface and settings
├── includes/
│   ├── class-adaptive-font-resizer.php  # Main plugin class
│   └── frontend/
│       └── class-frontend.php     # Frontend functionality
├── public/
│   ├── css/
│   │   └── adaptive-font-resizer.css    # Frontend styles
│   └── js/
│       └── adaptive-font-resizer.js     # Frontend scripts
└── adaptive-font-resizer.php      # Plugin bootstrap file
```

## Integration

### Basic Integration

1. Install and activate the plugin
2. Configure settings in WordPress admin under Settings > Font Resizer
3. The font resizer controls will automatically appear on your site

### Advanced Integration

#### Custom Positioning

You can programmatically position the controls using filters:

```php
add_filter('afr_control_position', function($position) {
    return 'top-right'; // Possible values: top-left, top-right, bottom-left, bottom-right
});
```

#### Custom Control Style

Choose between buttons or slider interface:

```php
add_filter('afr_control_style', function($style) {
    return 'slider'; // Possible values: buttons, slider
});
```

## Available Hooks

### Actions

1. `afr_before_font_resize`
   - Fires before the font size is changed
   - Parameters: `$new_size`, `$old_size`

```php
add_action('afr_before_font_resize', function($new_size, $old_size) {
    // Custom logic before font resize
}, 10, 2);
```

2. `afr_after_font_resize`
   - Fires after the font size is changed
   - Parameters: `$new_size`

```php
add_action('afr_after_font_resize', function($new_size) {
    // Custom logic after font resize
});
```

### Filters

1. `afr_min_font_size`
   - Modify the minimum font size
   - Default: 12px

```php
add_filter('afr_min_font_size', function($size) {
    return 14; // Set minimum font size to 14px
});
```

2. `afr_max_font_size`
   - Modify the maximum font size
   - Default: 32px

```php
add_filter('afr_max_font_size', function($size) {
    return 28; // Set maximum font size to 28px
});
```

3. `afr_scale_factor`
   - Modify the scaling factor for font size increments
   - Default: 1.2

```php
add_filter('afr_scale_factor', function($factor) {
    return 1.5; // Set scaling factor to 1.5
});
```

4. `afr_transition_duration`
   - Modify the transition duration in milliseconds
   - Default: 300

```php
add_filter('afr_transition_duration', function($duration) {
    return 500; // Set transition duration to 500ms
});
```

## JavaScript API

The plugin exposes a JavaScript API for programmatic control:

```javascript
// Get current font size
const currentSize = window.AFR.getCurrentSize();

// Set font size
window.AFR.setFontSize(16);

// Listen for font size changes
window.AFR.on('change', (newSize) => {
    console.log(`Font size changed to ${newSize}px`);
});

// Reset to default size
window.AFR.reset();
```

## CSS Customization

### Custom Styling

Override the default styles by targeting the following classes:

```css
/* Control container */
.afr-controls {
    /* Your styles */
}

/* Buttons */
.afr-controls button {
    /* Your styles */
}

/* Slider */
.afr-slider {
    /* Your styles */
}
```

### CSS Custom Properties

The plugin uses CSS custom properties that can be overridden:

```css
:root {
    --afr-primary-color: #your-color;
    --afr-background-color: #your-color;
    --afr-text-color: #your-color;
    --afr-border-color: #your-color;
    --afr-focus-color: #your-color;
}
```

## Performance Considerations

1. **Font Loading**
   - Use `font-display: swap` for web fonts
   - Consider preloading critical fonts

2. **JavaScript Performance**
   - The plugin uses efficient debouncing for resize events
   - Transitions are hardware-accelerated where possible

3. **Caching**
   - User preferences are cached in cookies/local storage
   - Styles are cached using WordPress transients

## Accessibility Features

1. **Keyboard Support**
   - Alt + Plus: Increase font size
   - Alt + Minus: Decrease font size
   - Alt + 0: Reset font size

2. **Screen Reader Support**
   - ARIA labels on all controls
   - Live region announcements for size changes

3. **High Contrast Support**
   - Automatic detection of high contrast mode
   - Fallback styles for forced colors mode

## Testing

### Automated Testing

The plugin includes PHPUnit tests:

```bash
# Run PHP unit tests
composer test

# Run JavaScript tests
npm test
```

### Accessibility Testing

1. Use WAVE or aXe for automated checks
2. Test with screen readers (NVDA, VoiceOver)
3. Verify keyboard navigation
4. Check color contrast ratios

### Browser Testing

Verify functionality in:
- Chrome
- Firefox
- Safari
- Edge
- Mobile browsers

## Troubleshooting

### Common Issues

1. **Font size not persisting**
   - Check cookie settings
   - Verify user permissions
   - Clear browser cache

2. **Controls not showing**
   - Check if `enable_user_controls` is true
   - Verify z-index conflicts
   - Check JavaScript console for errors

3. **Transitions not working**
   - Verify CSS support
   - Check `prefers-reduced-motion` settings
   - Review browser compatibility

## Support

For bug reports and feature requests, please use the GitHub issue tracker:
[https://github.com/yourusername/adaptive-font-resizer/issues](https://github.com/yourusername/adaptive-font-resizer/issues)

## License

This plugin is licensed under the GPL v2 or later.

## Contributing

1. Fork the repository
2. Create your feature branch
3. Write and test your changes
4. Submit a pull request

For detailed contribution guidelines, see CONTRIBUTING.md