<?php
/**
 * VISIONiQ Theme Options
 *
 * @package VISIONiQ
 */

if (!defined('ABSPATH')) {
    exit;
}
if (!class_exists('VisionIQ_Theme_Options')) {
    /**
     * Theme Options Admin Panel Class.
     *
     * Creates an admin page under Appearance > Opciones del Theme with
     * comprehensive settings for the VISIONiQ theme.
     */
    class VisionIQ_Theme_Options {

        /**
         * Option name used in wp_options table.
         */
        private $option_name = 'visioniq_theme_options';

        /**
         * Default option values.
         */
        private $defaults = array(
            // Section order & visibility
            'section_order'       => 'hero,stats,services,portfolio,pricing,testimonials,faq,cta,contact',
            'section_visibility'  => array(
                'hero'       => 'on',
                'stats'      => 'on',
                'services'   => 'on',
                'portfolio'  => 'on',
                'pricing'    => 'on',
                'testimonials' => 'on',
                'sobre-nosotros' => 'on',
                'faq'        => 'on',
                'cta'        => 'on',
                'contact'    => 'on',
            ),

            // Layout options
            'disable_sidebar'     => false,
            'related_services'    => true,

            // Service page toggles
            'service_iframe'      => true,
            'service_carousel'    => true,
            'service_before_after'=> true,

            // Color palette
            'color_palette'       => 'cobalto',

            // Contact info
            'contact_email'       => 'info@visioniq.es',
            'contact_phone'       => '+34 910 000 000',
            'contact_address'     => 'Madrid, España',

            // Social media
            'social_instagram'    => '',
            'social_facebook'     => '',
            'social_linkedin'     => '',
            'social_youtube'      => '',
            'social_tiktok'       => '',
            'social_twitter'      => '',
            'social_whatsapp'     => '',

            // Services menu item ID (for dropdown detection)
            'services_menu_item_id' => 0,

            // Theme settings
            'disable_animations'  => false,
            'disable_parallax'    => false,
            'disable_tilt_mobile' => true,
        );

        /**
         * Constructor — hooks into WordPress admin.
         */
        public function __construct() {
            add_action('admin_menu', array($this, 'add_admin_menu'));
            add_action('admin_init', array($this, 'register_settings'));
            add_action('admin_enqueue_scripts', array($this, 'admin_scripts'));
        }

        /**
         * Enqueue admin scripts and styles.
         *
         * @param string $hook Current admin page hook.
         */
        public function admin_scripts($hook) {
            if ($hook !== 'appearance_page_visioniq-theme-options') {
                return;
            }
            wp_enqueue_style('wp-color-picker');
            wp_enqueue_script('wp-color-picker');
            wp_add_inline_style('wp-admin', '
                .visioniq-admin-wrap { max-width: 800px; margin: 20px auto; }
                .visioniq-admin-wrap .visioniq-card { background: #fff; border: 1px solid #ccd0d4; border-radius: 12px; padding: 24px; margin-bottom: 20px; box-shadow: 0 1px 3px rgba(0,0,0,0.04); }
                .visioniq-admin-wrap h2 { margin-top: 0; padding-bottom: 12px; border-bottom: 1px solid #eee; }
                .visioniq-admin-wrap .form-table th { width: 220px; font-weight: 600; }
                .visioniq-admin-wrap .visioniq-section-toggle { display: flex; align-items: center; gap: 8px; margin-bottom: 8px; }
                .visioniq-admin-wrap .visioniq-section-toggle label { margin: 0; }
                .visioniq-admin-wrap .visioniq-description { color: #666; font-style: italic; margin-top: 4px; font-size: 12px; }
                .visioniq-admin-wrap .visioniq-notice { background: #fff3cd; border-left: 4px solid #ffc107; padding: 12px 16px; margin-bottom: 20px; border-radius: 4px; }
            ');
        }

        /**
         * Add admin menu page.
         */
        public function add_admin_menu() {
            add_theme_page(
                esc_html__('Opciones del Theme', 'visioniq'),
                esc_html__('Opciones VISIONiQ', 'visioniq'),
                'edit_theme_options',
                'visioniq-theme-options',
                array($this, 'render_admin_page'),
                2
            );
        }

        /**
         * Register settings and fields.
         */
        public function register_settings() {
            register_setting(
                'visioniq_theme_options_group',
                $this->option_name,
                array($this, 'sanitize_options')
            );
        }

        /**
         * Sanitize and validate options on save.
         *
         * @param array $input Raw input.
         * @return array Sanitized options.
         */
        public function sanitize_options($input) {
            $sanitized = $this->defaults;
            $current   = get_option($this->option_name, $this->defaults);

            // Section order
            if (isset($input['section_order']) && is_string($input['section_order'])) {
                $sections = array_map('trim', explode(',', $input['section_order']));
                $allowed  = array('hero', 'stats', 'services', 'portfolio', 'pricing', 'testimonials', 'sobre-nosotros', 'faq', 'cta', 'contact');
                $valid    = array_filter($sections, function($s) use ($allowed) {
                    return in_array($s, $allowed);
                });
                $sanitized['section_order'] = implode(',', $valid);
            } else {
                $sanitized['section_order'] = $current['section_order'];
            }

            // Section visibility
            if (isset($input['section_visibility']) && is_array($input['section_visibility'])) {
                $sanitized['section_visibility'] = array_map(function($v) {
                    return $v === 'on' ? 'on' : 'off';
                }, $input['section_visibility']);
            }

            // Boolean toggles
            $bool_fields = array(
                'disable_sidebar',
                'related_services',
                'service_iframe',
                'service_carousel',
                'service_before_after',
                'disable_animations',
                'disable_parallax',
                'disable_tilt_mobile',
            );
            foreach ($bool_fields as $field) {
                $sanitized[$field] = !empty($input[$field]);
            }

            // Color palette
            $allowed_palettes = array('cobalto', 'sage', 'copper');
            if (isset($input['color_palette']) && in_array($input['color_palette'], $allowed_palettes)) {
                $sanitized['color_palette'] = $input['color_palette'];
            }

            // Contact info (sanitized text)
            $text_fields = array(
                'contact_email'   => 'sanitize_email',
                'contact_phone'   => 'sanitize_text_field',
                'contact_address' => 'sanitize_text_field',
            );
            foreach ($text_fields as $field => $sanitize_func) {
                if (isset($input[$field])) {
                    $sanitized[$field] = $sanitize_func($input[$field]);
                }
            }

            // Social media URLs
            $social_fields = array(
                'social_instagram', 'social_facebook', 'social_linkedin',
                'social_youtube', 'social_tiktok', 'social_twitter', 'social_whatsapp',
            );
            foreach ($social_fields as $field) {
                $sanitized[$field] = isset($input[$field]) ? esc_url_raw($input[$field]) : '';
            }

            // Services menu item ID
            if (isset($input['services_menu_item_id'])) {
                $sanitized['services_menu_item_id'] = absint($input['services_menu_item_id']);
            }

            return $sanitized;
        }

        /**
         * Get current options with defaults applied.
         *
         * @return array
         */
        public function get_options() {
            $saved = get_option($this->option_name, array());
            return wp_parse_args($saved, $this->defaults);
        }

        /**
         * Render the admin settings page.
         */
        public function render_admin_page() {
            $options = $this->get_options();
            ?>
            <div class="wrap visioniq-admin-wrap">
                <h1><span class="dashicons dashicons-admin-customizer" style="margin-right: 8px;"></span><?php esc_html_e('Opciones del Theme VISIONiQ', 'visioniq'); ?></h1>

                <div class="visioniq-notice">
                    <p><?php esc_html_e('Configura las secciones, visibilidad, contacto y opciones de visualización del tema VISIONiQ.', 'visioniq'); ?></p>
                </div>

                <form method="post" action="options.php">
                    <?php settings_fields('visioniq_theme_options_group'); ?>

                    <!-- ===== SECCIONES DEL HOME ===== -->
                    <div class="visioniq-card">
                        <h2><?php esc_html_e('📋 Secciones del Home', 'visioniq'); ?></h2>
                        <table class="form-table">
                            <tr>
                                <th scope="row">
                                    <label for="section_order"><?php esc_html_e('Orden de secciones', 'visioniq'); ?></label>
                                </th>
                                <td>
                                    <input type="text" name="visioniq_theme_options[section_order]" id="section_order"
                                        value="<?php echo esc_attr($options['section_order']); ?>"
                                        class="regular-text" />
                                    <p class="visioniq-description">
                                        <?php esc_html_e('Nombres separados por coma: hero, stats, services, portfolio, pricing, testimonials, faq, cta, contact. Arrastra reordena en el Customizer.', 'visioniq'); ?>
                                    </p>
                                </td>
                            </tr>
                        </table>

                        <h3 style="margin-top: 20px;"><?php esc_html_e('Visibilidad de secciones', 'visioniq'); ?></h3>
                        <?php
                        $all_sections = array(
                            'hero'        => __('Hero Principal', 'visioniq'),
                            'stats'       => __('Estadísticas', 'visioniq'),
                            'services'    => __('Servicios', 'visioniq'),
                            'portfolio'   => __('Portfolio', 'visioniq'),
                            'pricing'     => __('Precios', 'visioniq'),
                            'testimonials'=> __('Testimonios', 'visioniq'),
                            'sobre-nosotros' => __('Sobre Nosotros', 'visioniq'),
                            'faq'         => __('Preguntas Frecuentes', 'visioniq'),
                            'cta'         => __('Call to Action', 'visioniq'),
                            'contact'     => __('Contacto', 'visioniq'),
                        );
                        foreach ($all_sections as $key => $label) :
                            $checked = isset($options['section_visibility'][$key]) && $options['section_visibility'][$key] === 'on' ? 'checked' : '';
                        ?>
                        <div class="visioniq-section-toggle">
                            <input type="checkbox" name="visioniq_theme_options[section_visibility][<?php echo esc_attr($key); ?>]"
                                id="vis_<?php echo esc_attr($key); ?>" value="on" <?php echo $checked; ?> />
                            <label for="vis_<?php echo esc_attr($key); ?>"><?php echo esc_html($label); ?></label>
                        </div>
                        <?php endforeach; ?>
                    </div>

                    <!-- ===== LAYOUT ===== -->
                    <div class="visioniq-card">
                        <h2><?php esc_html_e('🎨 Layout', 'visioniq'); ?></h2>
                        <table class="form-table">
                            <tr>
                                <th scope="row"><?php esc_html_e('Sidebar desactivado', 'visioniq'); ?></th>
                                <td>
                                    <label for="disable_sidebar">
                                        <input type="checkbox" name="visioniq_theme_options[disable_sidebar]" id="disable_sidebar"
                                            value="1" <?php checked($options['disable_sidebar']); ?> />
                                        <?php esc_html_e('Desactivar sidebar en todas las páginas', 'visioniq'); ?>
                                    </label>
                                </td>
                            </tr>
                            <tr>
                                <th scope="row"><?php esc_html_e('Servicios relacionados', 'visioniq'); ?></th>
                                <td>
                                    <label for="related_services">
                                        <input type="checkbox" name="visioniq_theme_options[related_services]" id="related_services"
                                            value="1" <?php checked($options['related_services']); ?> />
                                        <?php esc_html_e('Mostrar servicios relacionados en páginas de servicio', 'visioniq'); ?>
                                    </label>
                                </td>
                            </tr>
                            <tr>
                                <th scope="row">
                                    <label for="color_palette"><?php esc_html_e('Paleta de colores', 'visioniq'); ?></label>
                                </th>
                                <td>
                                    <select name="visioniq_theme_options[color_palette]" id="color_palette">
                                        <option value="cobalto" <?php selected($options['color_palette'], 'cobalto'); ?>><?php esc_html_e('Cobalto (azul marino)', 'visioniq'); ?></option>
                                        <option value="sage" <?php selected($options['color_palette'], 'sage'); ?>><?php esc_html_e('Sage (verde salvia)', 'visioniq'); ?></option>
                                        <option value="copper" <?php selected($options['color_palette'], 'copper'); ?>><?php esc_html_e('Copper (cobre cálido)', 'visioniq'); ?></option>
                                    </select>
                                </td>
                            </tr>
                        </table>
                    </div>

                    <!-- ===== SECCIONES DE SERVICIO ===== -->
                    <div class="visioniq-card">
                        <h2><?php esc_html_e('🔧 Secciones por página de servicio', 'visioniq'); ?></h2>
                        <p class="visioniq-description" style="margin-bottom: 16px;">
                            <?php esc_html_e('Activa o desactiva las secciones adicionales que aparecen en cada página de servicio individual.', 'visioniq'); ?>
                        </p>
                        <table class="form-table">
                            <tr>
                                <th scope="row"><?php esc_html_e('Iframe / Tour 360', 'visioniq'); ?></th>
                                <td>
                                    <label>
                                        <input type="checkbox" name="visioniq_theme_options[service_iframe]"
                                            value="1" <?php checked($options['service_iframe']); ?> />
                                        <?php esc_html_e('Mostrar sección iframe/tour embebido', 'visioniq'); ?>
                                    </label>
                                </td>
                            </tr>
                            <tr>
                                <th scope="row"><?php esc_html_e('Carrusel de imágenes', 'visioniq'); ?></th>
                                <td>
                                    <label>
                                        <input type="checkbox" name="visioniq_theme_options[service_carousel]"
                                            value="1" <?php checked($options['service_carousel']); ?> />
                                        <?php esc_html_e('Mostrar carrusel de galería', 'visioniq'); ?>
                                    </label>
                                </td>
                            </tr>
                            <tr>
                                <th scope="row"><?php esc_html_e('Before / After', 'visioniq'); ?></th>
                                <td>
                                    <label>
                                        <input type="checkbox" name="visioniq_theme_options[service_before_after]"
                                            value="1" <?php checked($options['service_before_after']); ?> />
                                        <?php esc_html_e('Mostrar slider antes/después', 'visioniq'); ?>
                                    </label>
                                </td>
                            </tr>
                        </table>
                    </div>

                    <!-- ===== EFECTOS VISUALES ===== -->
                    <div class="visioniq-card">
                        <h2><?php esc_html_e('✨ Efectos Visuales', 'visioniq'); ?></h2>
                        <table class="form-table">
                            <tr>
                                <th scope="row"><?php esc_html_e('Desactivar animaciones', 'visioniq'); ?></th>
                                <td>
                                    <label>
                                        <input type="checkbox" name="visioniq_theme_options[disable_animations]"
                                            value="1" <?php checked($options['disable_animations']); ?> />
                                        <?php esc_html_e('Desactivar todas las animaciones (reveal, tilt, etc.)', 'visioniq'); ?>
                                    </label>
                                </td>
                            </tr>
                            <tr>
                                <th scope="row"><?php esc_html_e('Desactivar parallax', 'visioniq'); ?></th>
                                <td>
                                    <label>
                                        <input type="checkbox" name="visioniq_theme_options[disable_parallax]"
                                            value="1" <?php checked($options['disable_parallax']); ?> />
                                        <?php esc_html_e('Desactivar efectos parallax e imágenes con movimiento', 'visioniq'); ?>
                                    </label>
                                </td>
                            </tr>
                            <tr>
                                <th scope="row"><?php esc_html_e('Desactivar tilt en móvil', 'visioniq'); ?></th>
                                <td>
                                    <label>
                                        <input type="checkbox" name="visioniq_theme_options[disable_tilt_mobile]"
                                            value="1" <?php checked($options['disable_tilt_mobile']); ?> />
                                        <?php esc_html_e('Desactivar efectos tilt 3D en dispositivos táctiles (móviles/tablets)', 'visioniq'); ?>
                                    </label>
                                </td>
                            </tr>
                        </table>
                    </div>

                    <!-- ===== CONTACTO ===== -->
                    <div class="visioniq-card">
                        <h2><?php esc_html_e('📞 Información de Contacto', 'visioniq'); ?></h2>
                        <p class="visioniq-description" style="margin-bottom: 16px;">
                            <?php esc_html_e('Estos datos se muestran en el footer y en las secciones de contacto del sitio.', 'visioniq'); ?>
                        </p>
                        <table class="form-table">
                            <tr>
                                <th scope="row">
                                    <label for="contact_email"><?php esc_html_e('Email', 'visioniq'); ?></label>
                                </th>
                                <td>
                                    <input type="email" name="visioniq_theme_options[contact_email]" id="contact_email"
                                        value="<?php echo esc_attr($options['contact_email']); ?>" class="regular-text" />
                                </td>
                            </tr>
                            <tr>
                                <th scope="row">
                                    <label for="contact_phone"><?php esc_html_e('Teléfono', 'visioniq'); ?></label>
                                </th>
                                <td>
                                    <input type="text" name="visioniq_theme_options[contact_phone]" id="contact_phone"
                                        value="<?php echo esc_attr($options['contact_phone']); ?>" class="regular-text" />
                                </td>
                            </tr>
                            <tr>
                                <th scope="row">
                                    <label for="contact_address"><?php esc_html_e('Dirección', 'visioniq'); ?></label>
                                </th>
                                <td>
                                    <input type="text" name="visioniq_theme_options[contact_address]" id="contact_address"
                                        value="<?php echo esc_attr($options['contact_address']); ?>" class="regular-text" />
                                </td>
                            </tr>
                        </table>
                    </div>

                    <!-- ===== REDES SOCIALES ===== -->
                    <div class="visioniq-card">
                        <h2><?php esc_html_e('🌐 Redes Sociales', 'visioniq'); ?></h2>
                        <table class="form-table">
                            <?php
                            $social_networks = array(
                                'social_instagram' => 'Instagram',
                                'social_facebook'  => 'Facebook',
                                'social_linkedin'  => 'LinkedIn',
                                'social_youtube'   => 'YouTube',
                                'social_tiktok'    => 'TikTok',
                                'social_twitter'   => 'X (Twitter)',
                                'social_whatsapp'  => 'WhatsApp',
                            );
                            foreach ($social_networks as $key => $label) :
                            ?>
                            <tr>
                                <th scope="row">
                                    <label for="<?php echo esc_attr($key); ?>"><?php echo esc_html($label); ?></label>
                                </th>
                                <td>
                                    <input type="url" name="visioniq_theme_options[<?php echo esc_attr($key); ?>]"
                                        id="<?php echo esc_attr($key); ?>"
                                        value="<?php echo esc_attr($options[$key]); ?>"
                                        class="regular-text" placeholder="https://..." />
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </table>
                    </div>

                    <!-- ===== AVANZADO ===== -->
                    <div class="visioniq-card">
                        <h2><?php esc_html_e('⚙️ Avanzado', 'visioniq'); ?></h2>
                        <table class="form-table">
                            <tr>
                                <th scope="row">
                                    <label for="services_menu_item_id"><?php esc_html_e('ID del item "Servicios"', 'visioniq'); ?></label>
                                </th>
                                <td>
                                    <input type="number" name="visioniq_theme_options[services_menu_item_id]"
                                        id="services_menu_item_id"
                                        value="<?php echo esc_attr($options['services_menu_item_id']); ?>"
                                        class="small-text" min="0" />
                                    <p class="visioniq-description">
                                        <?php esc_html_e('ID numérico del item de menú "Servicios" en Apariencia > Menús. Se usa para el dropdown del menú desktop.', 'visioniq'); ?>
                                    </p>
                                </td>
                            </tr>
                        </table>
                    </div>

                    <!-- ===== SHORTCODE BUILDER ===== -->
                    <div class="visioniq-card">
                        <h2><?php esc_html_e('📎 Shortcode Builder', 'visioniq'); ?></h2>
                        <p class="visioniq-description" style="margin-bottom: 16px;">
                            <?php esc_html_e('Usa estos shortcodes en cualquier página o entrada para insertar secciones del tema. Copia y pega el código en el editor.', 'visioniq'); ?>
                        </p>
                        <table class="widefat fixed striped" style="margin-bottom:0;">
                            <thead>
                                <tr>
                                    <th style="width:25%;"><?php esc_html_e('Shortcode', 'visioniq'); ?></th>
                                    <th style="width:20%;"><?php esc_html_e('Atributos', 'visioniq'); ?></th>
                                    <th><?php esc_html_e('Descripción / Ejemplo', 'visioniq'); ?></th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td><code>[visioniq_related_services]</code></td>
                                    <td><code>ids</code>, <code>count</code>, <code>title</code></td>
                                    <td>
                                        <?php esc_html_e('Muestra una cuadrícula de tarjetas de servicios. Ejemplo:', 'visioniq'); ?><br>
                                        <code style="font-size:11px;word-break:break-all;">[visioniq_related_services ids="tour-virtual-360,home-staging-virtual,fotografia-inmobiliaria" count="3" title="Servicios Relacionados"]</code>
                                    </td>
                                </tr>
                                <tr>
                                    <td><code>[visioniq_presupuesto]</code></td>
                                    <td><?php esc_html_e('Ninguno', 'visioniq'); ?></td>
                                    <td><?php esc_html_e('Sección CTA "Solicitar Presupuesto" con estilo glassmorphism.', 'visioniq'); ?></td>
                                </tr>
                                <tr>
                                    <td><code>[visioniq_testimonios]</code></td>
                                    <td><?php esc_html_e('Ninguno', 'visioniq'); ?></td>
                                    <td><?php esc_html_e('Muestra 3 tarjetas de testimonios con estilo glassmorphism.', 'visioniq'); ?></td>
                                </tr>
                                <tr>
                                    <td><code>[visioniq_precios]</code></td>
                                    <td><?php esc_html_e('Ninguno', 'visioniq'); ?></td>
                                    <td><?php esc_html_e('Muestra 3 tarjetas de precios (Básico, Profesional, Premium) con glassmorphism.', 'visioniq'); ?></td>
                                </tr>
                                <tr>
                                    <td><code>[visioniq_contacto]</code></td>
                                    <td><?php esc_html_e('Ninguno', 'visioniq'); ?></td>
                                    <td><?php esc_html_e('Sección de contacto simplificada con formulario e información.', 'visioniq'); ?></td>
                                </tr>
                                <tr>
                                    <td><code>[visioniq_sobre_nosotros]</code></td>
                                    <td><?php esc_html_e('Ninguno', 'visioniq'); ?></td>
                                    <td><?php esc_html_e('Sección resumida "Sobre Nosotros" con estadísticas y misión/visión/valores.', 'visioniq'); ?></td>
                                </tr>
                                <tr>
                                    <td><code>[visioniq_section]</code></td>
                                    <td><code>type</code>, <code>title</code></td>
                                    <td>
                                        <?php esc_html_e('Inserta una sección completa del tema. Tipos disponibles: presupuesto, testimonios, portfolio, precios, contacto, sobre-nosotros. Ejemplo:', 'visioniq'); ?><br>
                                        <code style="font-size:11px;word-break:break-all;">[visioniq_section type="presupuesto" title="Solicita tu Presupuesto"]</code>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <?php submit_button(__('Guardar Cambios', 'visioniq')); ?>
                </form>
            </div>
            <?php
        }
    }


}
