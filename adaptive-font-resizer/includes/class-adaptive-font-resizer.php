<?php
namespace AdaptiveFontResizer;

/**
 * Main plugin class
 */
class AdaptiveFontResizer {
    /**
     * Plugin instance
     *
     * @var AdaptiveFontResizer
     */
    private static $instance = null;

    /**
     * Admin class instance
     *
     * @var Admin\Admin
     */
    private $admin;

    /**
     * Frontend class instance
     *
     * @var Frontend\Frontend
     */
    private $frontend;

    /**
     * Initialize the plugin
     */
    public function init() {
        // Load plugin dependencies
        $this->load_dependencies();

        // Initialize admin and frontend functionality
        if (is_admin()) {
            $this->init_admin();
        }
        $this->init_frontend();

        // Register activation and deactivation hooks
        register_activation_hook(AFR_PLUGIN_BASENAME, [$this, 'activate']);
        register_deactivation_hook(AFR_PLUGIN_BASENAME, [$this, 'deactivate']);
    }

    /**
     * Load required dependencies
     */
    private function load_dependencies() {
        require_once AFR_PLUGIN_DIR . 'includes/admin/class-admin.php';
        require_once AFR_PLUGIN_DIR . 'includes/frontend/class-frontend.php';
    }

    /**
     * Initialize admin functionality
     */
    private function init_admin() {
        $this->admin = new Admin\Admin();
        $this->admin->init();
    }

    /**
     * Initialize frontend functionality
     */
    private function init_frontend() {
        $this->frontend = new Frontend\Frontend();
        $this->frontend->init();
    }

    /**
     * Plugin activation hook
     */
    public function activate() {
        // Set default options
        $default_options = [
            'min_font_size' => 12,
            'max_font_size' => 32,
            'scale_factor' => 1.2,
            'transition_duration' => 300,
            'enable_auto_scaling' => true,
            'enable_user_controls' => true,
        ];
        
        add_option('afr_settings', $default_options);
        
        // Clear any cached styles
        delete_transient('afr_dynamic_styles');
    }

    /**
     * Plugin deactivation hook
     */
    public function deactivate() {
        // Clear any cached data
        delete_transient('afr_dynamic_styles');
    }

    /**
     * Get plugin instance
     *
     * @return AdaptiveFontResizer
     */
    public static function get_instance() {
        if (null === self::$instance) {
            self::$instance = new self();
        }
        return self::$instance;
    }
}