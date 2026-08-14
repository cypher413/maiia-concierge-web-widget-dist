<?php
/**
 * Plugin Name: MAIIA Website Sales Agent
 * Description: Adds the MAIIA Website Sales Agent to your WordPress site.
 * Version: 2.3.0
 * Author: MAIIA
 *
 * Previous install method. Prefer mojo-chat-bot.php (v2.4.0+) for new sites.
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Enqueue chat widget scripts and styles
 */
function maiia_enqueue_chat_widget() {
    $domain = get_option('maiia_domain', 'https://websiteaddon.maiiaconcierge.ai');
    $property_id = get_option('maiia_property_id', '');
    $z_index = get_option('maiia_z_index', '9999');
    $theme = get_option('maiia_theme', 'light');
    $locale = get_option('maiia_locale', 'en');

    if (!preg_match('/^https?:\/\//', $domain)) {
        $domain = 'https://' . $domain;
    }
    $domain = rtrim($domain, '/');

    $js_domain = esc_js($domain);
    $js_property_id = esc_js($property_id);
    $js_z_index = esc_js($z_index);
    $js_theme = esc_js($theme);
    $js_locale = esc_js($locale);
    ?>
    <style>
        #maiia-chat-app {
            background: transparent !important;
            position: fixed;
            bottom: 0;
            right: 0;
            z-index: <?php echo esc_attr($z_index); ?>;
        }
    </style>

    <!-- Vue -->
    <script src="https://unpkg.com/vue@3/dist/vue.global.prod.js"></script>

    <!-- Vue Demi -->
    <script src="https://unpkg.com/vue-demi@0.14.7/lib/index.iife.js"></script>

    <!-- Pinia -->
    <script src="https://unpkg.com/pinia@2.1.7/dist/pinia.iife.prod.js"></script>

    <!-- Vuetify -->
    <link href="https://cdn.jsdelivr.net/npm/vuetify@3.4.9/dist/vuetify.min.css" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/vuetify@3.4.9/dist/vuetify.min.js"></script>

    <!-- Material Design Icons -->
    <link href="https://cdn.jsdelivr.net/npm/@mdi/font@7.2.96/css/materialdesignicons.min.css" rel="stylesheet" />

    <!-- MAIIA Widget -->
    <?php $widget_version = '2.3.0'; ?>
    <link rel="stylesheet" href="<?php echo esc_url($domain); ?>/style.css?v=<?php echo $widget_version; ?>" />
    <script src="<?php echo esc_url($domain); ?>/maiia-widget.umd.js?v=<?php echo $widget_version; ?>"></script>

    <!-- Widget Container -->
    <div id="maiia-chat-app"></div>

    <!-- Widget Initialization -->
    <script>
    (function() {
        var maiiaConfig = {
            domain: '<?php echo $js_domain; ?>',
            propertyId: '<?php echo $js_property_id; ?>',
            zIndex: '<?php echo $js_z_index; ?>',
            theme: '<?php echo $js_theme; ?>',
            locale: '<?php echo $js_locale; ?>'
        };

        var checkDependencies = setInterval(function() {
            if (window.Vue && window.VueDemi && window.Pinia && window.Vuetify && window.MaiiaWidget) {
                clearInterval(checkDependencies);
                try {
                    window.MaiiaWidget.init('maiia-chat-app', {
                        theme: maiiaConfig.theme,
                        propertyId: maiiaConfig.propertyId,
                        zIndex: maiiaConfig.zIndex,
                        locale: maiiaConfig.locale,
                        domain: maiiaConfig.domain
                    });
                } catch (error) {
                    console.error('MAIIA Concierge: Widget initialization error:', error);
                }
            }
        }, 100);

        setTimeout(function() {
            clearInterval(checkDependencies);
            if (!window.MaiiaWidget) {
                console.error('MAIIA Concierge: Timeout waiting for dependencies.');
            }
        }, 10000);
    })();
    </script>
    <?php
}
add_action('wp_footer', 'maiia_enqueue_chat_widget');

/**
 * Register plugin settings
 */
function maiia_register_settings() {
    add_option('maiia_domain', 'https://websiteaddon.maiiaconcierge.ai');
    add_option('maiia_property_id', '');
    add_option('maiia_z_index', '9999');
    add_option('maiia_theme', 'light');
    add_option('maiia_locale', 'en');

    register_setting('maiia_options_group', 'maiia_domain', array(
        'sanitize_callback' => 'esc_url_raw'
    ));
    register_setting('maiia_options_group', 'maiia_property_id', array(
        'sanitize_callback' => 'sanitize_text_field'
    ));
    register_setting('maiia_options_group', 'maiia_z_index', array(
        'sanitize_callback' => 'absint'
    ));
    register_setting('maiia_options_group', 'maiia_theme', array(
        'sanitize_callback' => 'sanitize_text_field'
    ));
    register_setting('maiia_options_group', 'maiia_locale', array(
        'sanitize_callback' => 'sanitize_text_field'
    ));
}
add_action('admin_init', 'maiia_register_settings');

/**
 * Register options page in admin menu
 */
function maiia_register_options_page() {
    add_options_page(
        'MAIIA Concierge Settings',
        'MAIIA Concierge',
        'manage_options',
        'maiia-concierge',
        'maiia_options_page'
    );
}
add_action('admin_menu', 'maiia_register_options_page');

/**
 * Render the options page
 */
function maiia_options_page() {
    $themes = array(
        'light' => 'Light',
        'dark' => 'Dark'
    );

    $locales = array(
        'en' => 'English',
        'sr' => 'Srpski (Serbian)',
        'fr' => 'Français (French)',
        'it' => 'Italiano (Italian)',
        'de' => 'Deutsch (German)',
        'es' => 'Español (Spanish)',
        'ru' => 'Русский (Russian)'
    );

    $current_theme = get_option('maiia_theme', 'light');
    $current_locale = get_option('maiia_locale', 'en');
    ?>
    <div class="wrap">
        <h1>MAIIA Concierge Settings</h1>
        <p>Configure the agent widget for this site.</p>
        
        <form method="post" action="options.php">
            <?php settings_fields('maiia_options_group'); ?>
            
            <table class="form-table" role="presentation">
                <tr>
                    <th scope="row">
                        <label for="maiia_domain">Widget Domain</label>
                    </th>
                    <td>
                        <input type="url" id="maiia_domain" name="maiia_domain" 
                               value="<?php echo esc_attr(get_option('maiia_domain')); ?>" 
                               class="regular-text" 
                               placeholder="https://websiteaddon.maiiaconcierge.ai" />
                        <p class="description">The domain where your MAIIA widget is hosted. Leave default unless instructed otherwise.</p>
                    </td>
                </tr>
                <tr>
                    <th scope="row">
                        <label for="maiia_property_id">Property ID</label>
                    </th>
                    <td>
                        <input type="text" id="maiia_property_id" name="maiia_property_id" 
                               value="<?php echo esc_attr(get_option('maiia_property_id')); ?>" 
                               class="regular-text" 
                               required />
                        <p class="description">Your unique property identifier provided by MAIIA. <strong>Required.</strong></p>
                    </td>
                </tr>
                <tr>
                    <th scope="row">
                        <label for="maiia_theme">Theme</label>
                    </th>
                    <td>
                        <select id="maiia_theme" name="maiia_theme">
                            <?php foreach ($themes as $value => $label) : ?>
                                <option value="<?php echo esc_attr($value); ?>" 
                                        <?php selected($current_theme, $value); ?>>
                                    <?php echo esc_html($label); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <p class="description">Visual theme for the chatbot widget.</p>
                    </td>
                </tr>
                <tr>
                    <th scope="row">
                        <label for="maiia_locale">Language</label>
                    </th>
                    <td>
                        <select id="maiia_locale" name="maiia_locale">
                            <?php foreach ($locales as $value => $label) : ?>
                                <option value="<?php echo esc_attr($value); ?>" 
                                        <?php selected($current_locale, $value); ?>>
                                    <?php echo esc_html($label); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <p class="description">Default language for the chatbot interface.</p>
                    </td>
                </tr>
                <tr>
                    <th scope="row">
                        <label for="maiia_z_index">Z-Index</label>
                    </th>
                    <td>
                        <input type="number" id="maiia_z_index" name="maiia_z_index" 
                               value="<?php echo esc_attr(get_option('maiia_z_index')); ?>" 
                               class="small-text" 
                               min="1" max="2147483647" />
                        <p class="description">CSS z-index value. Increase if the widget appears behind other elements (e.g., try 99999 or 999999).</p>
                    </td>
                </tr>
            </table>
            
            <?php submit_button('Save Settings'); ?>
        </form>
        
        <hr />
        
        <h2>Need Help?</h2>
        <p>For support, please contact <a href="mailto:support@maiiaconcierge.ai">support@maiiaconcierge.ai</a></p>
    </div>
    <?php
}

/**
 * Add settings link to plugins page
 */
function maiia_add_settings_link($links) {
    $settings_link = '<a href="options-general.php?page=maiia-concierge">Settings</a>';
    array_unshift($links, $settings_link);
    return $links;
}
add_filter('plugin_action_links_' . plugin_basename(__FILE__), 'maiia_add_settings_link');













