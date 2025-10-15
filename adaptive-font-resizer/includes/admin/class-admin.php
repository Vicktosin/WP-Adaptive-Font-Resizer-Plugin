<?php
namespace AdaptiveFontResizer\Admin;

/**
 * Admin functionality handler
 */
class Admin {
    /**
     * Initialize admin functionality
     */
    public function init() {
        add_action('admin_menu', [$this, 'add_menu_page']);
        add_action('admin_init', [$this, 'register_settings']);
        add_action('customize_register', [$this, 'customize_register']);
    }

    /**
     * Add plugin menu page
     */
    public function add_menu_page() {
        add_options_page(
            __('Adaptive Font Resizer Settings', 'adaptive-font-resizer'),
            __('Font Resizer', 'adaptive-font-resizer'),
            'manage_options',
            'adaptive-font-resizer',
            [$this, 'render_settings_page']
        );
    }

    /**
     * Register plugin settings
     */
    public function register_settings() {
        register_setting('afr_settings', 'afr_settings', [
            'type' => 'array',
            'sanitize_callback' => [$this, 'sanitize_settings'],
        ]);

        add_settings_section(
            'afr_general_section',
            __('General Settings', 'adaptive-font-resizer'),
            [$this, 'render_general_section'],
            'adaptive-font-resizer'
        );

        // Add settings fields
        $this->add_settings_fields();
    }

    /**
     * Add settings fields
     */
    private function add_settings_fields() {
        $fields = [
            'min_font_size' => [
                'label' => __('Minimum Font Size (px)', 'adaptive-font-resizer'),
                'type' => 'number',
            ],
            'max_font_size' => [
                'label' => __('Maximum Font Size (px)', 'adaptive-font-resizer'),
                'type' => 'number',
            ],
            'scale_factor' => [
                'label' => __('Scale Factor', 'adaptive-font-resizer'),
                'type' => 'number',
                'step' => '0.1',
            ],
            'transition_duration' => [
                'label' => __('Transition Duration (ms)', 'adaptive-font-resizer'),
                'type' => 'number',
            ],
            'enable_auto_scaling' => [
                'label' => __('Enable Automatic Scaling', 'adaptive-font-resizer'),
                'type' => 'checkbox',
            ],
            'enable_user_controls' => [
                'label' => __('Enable User Controls', 'adaptive-font-resizer'),
                'type' => 'checkbox',
            ],
        ];

        foreach ($fields as $key => $field) {
            add_settings_field(
                "afr_settings[$key]",
                $field['label'],
                [$this, 'render_field'],
                'adaptive-font-resizer',
                'afr_general_section',
                [
                    'label_for' => $key,
                    'field_type' => $field['type'],
                    'step' => $field['step'] ?? '1',
                ]
            );
        }
    }

    /**
     * Render settings page
     */
    public function render_settings_page() {
        if (!current_user_can('manage_options')) {
            return;
        }

        ?>
        <div class="wrap">
            <h1><?php echo esc_html(get_admin_page_title()); ?></h1>
            <form action="options.php" method="post">
                <?php
                settings_fields('afr_settings');
                do_settings_sections('adaptive-font-resizer');
                submit_button();
                ?>
            </form>
        </div>
        <?php
    }

    /**
     * Render general section description
     */
    public function render_general_section($args) {
        ?>
        <p><?php _e('Configure the font resizing behavior and controls.', 'adaptive-font-resizer'); ?></p>
        <?php
    }

    /**
     * Render setting field
     */
    public function render_field($args) {
        $options = get_option('afr_settings');
        $field_id = $args['label_for'];
        $type = $args['field_type'];
        $step = $args['step'];
        $value = $options[$field_id] ?? '';

        switch ($type) {
            case 'checkbox':
                ?>
                <input
                    type="checkbox"
                    id="<?php echo esc_attr($field_id); ?>"
                    name="afr_settings[<?php echo esc_attr($field_id); ?>]"
                    <?php checked($value, true); ?>
                >
                <?php
                break;

            case 'number':
                ?>
                <input
                    type="number"
                    id="<?php echo esc_attr($field_id); ?>"
                    name="afr_settings[<?php echo esc_attr($field_id); ?>]"
                    value="<?php echo esc_attr($value); ?>"
                    step="<?php echo esc_attr($step); ?>"
                >
                <?php
                break;
        }
    }

    /**
     * Sanitize settings
     */
    public function sanitize_settings($input) {
        $sanitized = [];

        if (isset($input['min_font_size'])) {
            $sanitized['min_font_size'] = absint($input['min_font_size']);
        }

        if (isset($input['max_font_size'])) {
            $sanitized['max_font_size'] = absint($input['max_font_size']);
        }

        if (isset($input['scale_factor'])) {
            $sanitized['scale_factor'] = (float) $input['scale_factor'];
        }

        if (isset($input['transition_duration'])) {
            $sanitized['transition_duration'] = absint($input['transition_duration']);
        }

        $sanitized['enable_auto_scaling'] = isset($input['enable_auto_scaling']);
        $sanitized['enable_user_controls'] = isset($input['enable_user_controls']);

        return $sanitized;
    }

    /**
     * Register customizer settings
     */
    public function customize_register($wp_customize) {
        $wp_customize->add_section('afr_customizer_section', [
            'title' => __('Font Resizer', 'adaptive-font-resizer'),
            'priority' => 30,
        ]);

        // Add settings and controls
        $settings = [
            'control_position' => [
                'default' => 'bottom-right',
                'type' => 'select',
                'choices' => [
                    'top-left' => __('Top Left', 'adaptive-font-resizer'),
                    'top-right' => __('Top Right', 'adaptive-font-resizer'),
                    'bottom-left' => __('Bottom Left', 'adaptive-font-resizer'),
                    'bottom-right' => __('Bottom Right', 'adaptive-font-resizer'),
                ],
            ],
            'control_style' => [
                'default' => 'buttons',
                'type' => 'select',
                'choices' => [
                    'buttons' => __('Buttons', 'adaptive-font-resizer'),
                    'slider' => __('Slider', 'adaptive-font-resizer'),
                ],
            ],
        ];

        foreach ($settings as $key => $setting) {
            $wp_customize->add_setting("afr_customizer[$key]", [
                'default' => $setting['default'],
                'type' => 'option',
                'capability' => 'edit_theme_options',
                'transport' => 'postMessage',
            ]);

            $wp_customize->add_control("afr_customizer_$key", [
                'label' => ucfirst(str_replace('_', ' ', $key)),
                'section' => 'afr_customizer_section',
                'settings' => "afr_customizer[$key]",
                'type' => $setting['type'],
                'choices' => $setting['choices'] ?? [],
            ]);
        }
    }
}