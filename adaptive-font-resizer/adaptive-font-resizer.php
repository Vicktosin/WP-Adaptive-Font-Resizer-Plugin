<?php
/**
 * Adaptive Font Resizer
 *
 * @package     AdaptiveFontResizer
 * @author      Victoria Thomas
 * @copyright   2025 Victoria Thomas or Company Name
 * @license     GPL-2.0-or-later
 *
 * @wordpress-plugin
 * Plugin Name: Adaptive Font Resizer
 * Plugin URI:  https://example.com/adaptive-font-resizer
 * Description: Enhances accessibility by automatically adjusting font sizes based on user preferences and content context.
 * Version:     1.0.0
 * Author:      Victoria Thomas
 * Author URI:  https://example.com
 * Text Domain: adaptive-font-resizer
 * License:     GPL v2 or later
 * License URI: http://www.gnu.org/licenses/gpl-2.0.txt
 *
 * This program is free software; you can redistribute it and/or modify
 * it under the terms of the GNU General Public License as published by
 * the Free Software Foundation; either version 2 of the License, or
 * (at your option) any later version.
 *
 * This program is distributed in the hope that it will be useful,
 * but WITHOUT ANY WARRANTY; without even the implied warranty of
 * MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
 * GNU General Public License for more details.
 */

// Prevent direct access to this file
if (!defined('ABSPATH')) {
    exit;
}

// Define plugin constants
define('AFR_VERSION', '1.0.0');
define('AFR_PLUGIN_DIR', plugin_dir_path(__FILE__));
define('AFR_PLUGIN_URL', plugin_dir_url(__FILE__));
define('AFR_PLUGIN_BASENAME', plugin_basename(__FILE__));

// Autoloader for plugin classes
spl_autoload_register(function ($class) {
    $prefix = 'AdaptiveFontResizer\\';
    $base_dir = AFR_PLUGIN_DIR . 'includes/';

    $len = strlen($prefix);
    if (strncmp($prefix, $class, $len) !== 0) {
        return;
    }

    $relative_class = substr($class, $len);
    $file = $base_dir . str_replace('\\', '/', $relative_class) . '.php';

    if (file_exists($file)) {
        require $file;
    }
});

// Initialize the plugin
require_once AFR_PLUGIN_DIR . 'includes/class-adaptive-font-resizer.php';
$adaptive_font_resizer = new AdaptiveFontResizer\AdaptiveFontResizer();
$adaptive_font_resizer->init();