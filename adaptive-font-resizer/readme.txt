=== Adaptive Font Resizer ===
Contributors: yourname
Tags: accessibility, font-resize, wcag, customizer, typography
Requires at least: 5.0
Tested up to: 6.4
Stable tag: 1.0.0
Requires PHP: 7.4
License: GPLv2 or later
License URI: http://www.gnu.org/licenses/gpl-2.0.html

Enhance website accessibility with intelligent font resizing based on user preferences and content context.

== Description ==

Adaptive Font Resizer is a powerful WordPress plugin that improves website accessibility by providing smart, context-aware font resizing capabilities. The plugin automatically adjusts text sizes based on various factors including screen size, user preferences, and content context while maintaining WCAG 2.1 AA compliance.

= Key Features =

* Automatic font scaling based on viewport size and user preferences
* WCAG 2.1 AA compliant font sizing and contrast
* Smooth transitions for size changes
* Context-aware resizing that maintains layout integrity
* Customizable controls (buttons/slider) for manual font size adjustment
* WordPress Customizer integration
* Cross-browser support (Chrome, Firefox, Edge, Safari)
* Developer-friendly API for customization
* Performance optimized with minimal impact on page load

= Developer Features =

* Extensible architecture
* Filter hooks for customization
* API for programmatic control
* Detailed documentation
* Performance monitoring tools

== Installation ==

1. Upload the 'adaptive-font-resizer' folder to the `/wp-content/plugins/` directory
2. Activate the plugin through the 'Plugins' menu in WordPress
3. Configure the plugin settings in the WordPress admin under 'Settings > Adaptive Font Resizer'
4. Optionally customize the appearance through the WordPress Customizer

== Usage ==

= Basic Usage =

After activation, the plugin automatically starts working with default settings. Users will see a font size control interface in the bottom right corner of your website (this position is customizable).

= Admin Configuration =

1. Navigate to Settings > Adaptive Font Resizer
2. Configure the following options:
   * Minimum and maximum font sizes
   * Scaling factor
   * Transition duration
   * Enable/disable automatic scaling
   * Enable/disable user controls
   * Control position and appearance

= Developer API =

The plugin provides several filters and actions for customization:

```php
// Customize minimum font size
add_filter('afr_min_font_size', function($size) {
    return 14; // Set minimum font size to 14px
});

// Customize maximum font size
add_filter('afr_max_font_size', function($size) {
    return 28; // Set maximum font size to 28px
});

// Customize scaling factor
add_filter('afr_scale_factor', function($factor) {
    return 1.5; // Set scaling factor to 1.5
});
```

== Frequently Asked Questions ==

= Does this plugin affect website performance? =

The plugin is designed to have minimal impact on page load times. It uses efficient JavaScript and CSS, implements caching, and loads assets only when needed.

= Is this plugin WCAG compliant? =

Yes, the plugin ensures WCAG 2.1 AA compliance for font sizes and contrast ratios.

= Can I customize the appearance of the font size controls? =

Yes, you can customize the controls' appearance through the WordPress Customizer or using CSS.

== Screenshots ==

1. Font size control interface
2. Admin settings page
3. Customizer integration
4. Mobile view

== Changelog ==

= 1.0.0 =
* Initial release

== Upgrade Notice ==

= 1.0.0 =
Initial release of Adaptive Font Resizer

== Development ==

= Building from Source =

1. Clone the repository
2. Install dependencies: `npm install`
3. Build assets: `npm run build`

= Running Tests =

```bash
npm run test
```

= Contributing =

We welcome contributions! Please see our contributing guidelines for details.