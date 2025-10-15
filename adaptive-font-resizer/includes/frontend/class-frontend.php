<?php
namespace AdaptiveFontResizer\Frontend;

/**
 * Frontend functionality handler
 */
class Frontend {
    /**
     * Initialize frontend functionality
     */
    public function init() {
        add_action('wp_enqueue_scripts', [$this, 'enqueue_scripts']);
        add_action('wp_footer', [$this, 'render_controls']);
        add_action('wp_ajax_afr_save_preference', [$this, 'save_user_preference']);
        add_action('wp_ajax_nopriv_afr_save_preference', [$this, 'save_user_preference']);
    }

    /**
     * Enqueue frontend scripts and styles
     */
    public function enqueue_scripts() {
        wp_enqueue_style(
            'adaptive-font-resizer',
            AFR_PLUGIN_URL . 'public/css/adaptive-font-resizer.css',
            [],
            AFR_VERSION
        );

        wp_enqueue_script(
            'adaptive-font-resizer',
            AFR_PLUGIN_URL . 'public/js/adaptive-font-resizer.js',
            ['jquery'],
            AFR_VERSION,
            true
        );

        wp_localize_script('adaptive-font-resizer', 'afrData', [
            'settings' => get_option('afr_settings'),
            'customizer' => get_option('afr_customizer'),
            'ajaxUrl' => admin_url('admin-ajax.php'),
            'nonce' => wp_create_nonce('afr_nonce'),
        ]);
    }

    /**
     * Render font size controls
     */
    public function render_controls() {
        $options = get_option('afr_settings');
        if (empty($options['enable_user_controls'])) {
            return;
        }

        $customizer = get_option('afr_customizer');
        $control_style = $customizer['control_style'] ?? 'buttons';
        $position = $customizer['control_position'] ?? 'bottom-right';

        ?>
        <div id="afr-controls" class="afr-controls afr-position-<?php echo esc_attr($position); ?>">
            <?php if ($control_style === 'buttons') : ?>
                <button type="button" class="afr-decrease" aria-label="<?php esc_attr_e('Decrease Font Size', 'adaptive-font-resizer'); ?>">
                    A-
                </button>
                <button type="button" class="afr-reset" aria-label="<?php esc_attr_e('Reset Font Size', 'adaptive-font-resizer'); ?>">
                    A
                </button>
                <button type="button" class="afr-increase" aria-label="<?php esc_attr_e('Increase Font Size', 'adaptive-font-resizer'); ?>">
                    A+
                </button>
            <?php else : ?>
                <input
                    type="range"
                    class="afr-slider"
                    min="<?php echo esc_attr($options['min_font_size']); ?>"
                    max="<?php echo esc_attr($options['max_font_size']); ?>"
                    value="<?php echo esc_attr($options['min_font_size']); ?>"
                    aria-label="<?php esc_attr_e('Adjust Font Size', 'adaptive-font-resizer'); ?>"
                >
            <?php endif; ?>
        </div>
        <?php
    }

    /**
     * Save user font size preference
     */
    public function save_user_preference() {
        if (!check_ajax_referer('afr_nonce', 'nonce', false)) {
            wp_send_json_error('Invalid nonce');
        }

        $size = filter_input(INPUT_POST, 'size', FILTER_VALIDATE_FLOAT);
        if ($size === false) {
            wp_send_json_error('Invalid size');
        }

        $options = get_option('afr_settings');
        $min = $options['min_font_size'];
        $max = $options['max_font_size'];

        // Ensure size is within bounds
        $size = max($min, min($max, $size));

        if (is_user_logged_in()) {
            update_user_meta(get_current_user_id(), 'afr_font_size', $size);
        } else {
            setcookie('afr_font_size', $size, time() + YEAR_IN_SECONDS, COOKIEPATH, COOKIE_DOMAIN);
        }

        wp_send_json_success(['size' => $size]);
    }
}