<?php
/**
 * Plugin Name: Boulaide Plugin
 * Description: Custom Gutenberg blocks for the Maps post type.
 * Version: 1.3
 * Author: Guilherme Silva Fonseca
 * Author URI: https://github.com/guisfons
 */

if (! defined('ABSPATH')) {
    exit;
}

/**
 * Helper: safe filemtime (avoid warnings if file missing)
 */
function guiga_asset_version( $path ) {
    $full = __DIR__ . '/' . ltrim( $path, '/');
    return file_exists($full) ? filemtime($full) : null;
}

/**
 * Register block assets and block types
 */
add_action('init', function () {

    // Highlight Box handles
    wp_register_script(
        'guiga-highlight-editor',
        plugins_url('highlight-box/editor.js', __FILE__),
        ['wp-blocks', 'wp-element', 'wp-block-editor'],
        guiga_asset_version('highlight-box/editor.js')
    );

    wp_register_style(
        'guiga-highlight-style',
        plugins_url('highlight-box/style.css', __FILE__),
        [],
        guiga_asset_version('highlight-box/style.css')
    );


    // Slider handles
    wp_register_script(
        'guiga-slider-editor',
        plugins_url('slider/editor.js', __FILE__),
        ['wp-blocks', 'wp-element', 'wp-block-editor'],
        guiga_asset_version('slider/editor.js')
    );

    wp_register_style(
        'guiga-slider-style',
        plugins_url('slider/style.css', __FILE__),
        [],
        guiga_asset_version('slider/style.css')
    );
    wp_register_script(
        'guiga-slider-frontend',
        plugins_url('slider/front.js', __FILE__),
        array(),
        filemtime(__DIR__ . '/slider/front.js'),
        true
    );

    // Register block types (these expect block.json inside the folders)
    register_block_type( __DIR__ . '/highlight-box' );
    register_block_type( __DIR__ . '/slider' );
});

add_action('wp_enqueue_scripts', function () {
    if (
    !is_singular('maps')
    && !is_page_template('boulaide-map-template')) {
        return;
    }

    // CSS da single
    wp_enqueue_style(
        'guiga-single-maps-style',
        plugins_url('assets/css/style.css', __FILE__),
        [],
        filemtime(__DIR__ . '/assets/css/style.css')
    );

    // JS da single
    wp_enqueue_script(
        'guiga-single-maps-js',
        plugins_url('assets/js/script.js', __FILE__),
        [],
        filemtime(__DIR__ . '/assets/js/script.js'),
        true
    );

    // Slider CSS
    wp_enqueue_style(
        'guiga-slider-style',
        plugins_url('slider/style.css', __FILE__),
        [],
        filemtime(__DIR__ . '/slider/style.css')
    );

    // Slider JS
    wp_enqueue_script(
        'guiga-slider-frontend',
        plugins_url('slider/front.js', __FILE__),
        [],
        filemtime(__DIR__ . '/slider/front.js'),
        true
    );

    // Google Fonts ✔ PRECONNECT
    wp_enqueue_style(
        'guiga-google-fonts',
        'https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,100..1000;1,9..40,100..1000&family=Nanum+Myeongjo:wght@400;700&family=Open+Sans:ital,wght@0,300..800;1,300..800&display=swap',
        [],
        null
    );

    // PRECONNECT tags
    add_action('wp_head', function () {
        echo '<link rel="preconnect" href="https://fonts.googleapis.com">' . "\n";
        echo '<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>' . "\n";
    }, 1);
});


/**
 * Remove scripts/styles do Divi apenas quando estiver no editor do CPT 'maps'
 * (evita conflitos dentro do Gutenberg apenas para esse post type)
 */
add_action('enqueue_block_editor_assets', function () {
    $screen = function_exists('get_current_screen') ? get_current_screen() : null;
    if (! $screen || $screen->post_type !== 'maps') {
        return;
    }

    // Handles comuns do Divi que costumam injetar editor code
    $divi_scripts = array(
        'et-builder-modules-script',
        'et-frontend-builder-global-functions',
        'et-builder-modules-global-functions-script',
        'et-builder-gutenberg-compat-script',
        'et-analytics-script',
        'et-core-common',
        'et-dynamic-assets-script',
        'divi-builder-scripts',
        'divi-builder-frontend-modules-script',
        'divi-custom-editor-script',
    );

    foreach ( $divi_scripts as $handle ) {
        wp_dequeue_script( $handle );
        wp_deregister_script( $handle );
    }

    $divi_styles = array(
        'et-builder-modules-style',
        'et-core-common',
        'divi-builder-style',
        'divi-frontend-builder-style',
    );

    foreach ( $divi_styles as $handle ) {
        wp_dequeue_style( $handle );
        wp_deregister_style( $handle );
    }
});

/**
 * Register Maps CPT
 */
function guiga_register_maps_cpt() {
    $labels = array(
        'name'               => 'Maps',
        'singular_name'      => 'Map',
        'menu_name'          => 'Maps',
        'name_admin_bar'     => 'Map',
        'add_new'            => 'Add New',
        'add_new_item'       => 'Add New Map',
        'edit_item'          => 'Edit Map',
        'new_item'           => 'New Map',
        'view_item'          => 'View Map',
        'search_items'       => 'Search Maps',
        'not_found'          => 'No maps found.',
        'not_found_in_trash' => 'No maps found in Trash.',
        'all_items'          => 'All Maps',
    );

    $args = array(
        'labels'        => $labels,
        'public'        => true,
        'has_archive'   => true,
        'menu_icon'     => 'dashicons-location',
        'supports'      => array('title', 'editor', 'thumbnail'),
        'taxonomies'    => array('category'),
        'show_in_rest'  => true,
    );

    register_post_type('maps', $args);
}
add_action('init', 'guiga_register_maps_cpt');

add_filter('template_include', function ($template) {
    if (is_singular('maps')) {
        return plugin_dir_path(__FILE__) . 'single-maps.php';
    }
    return $template;
});

add_action('add_meta_boxes', function () {
    add_meta_box(
        'guiga_featured_image_figcaption',
        __('Featured Image Figcaption', 'guiga-blocks'),
        'guiga_render_figcaption_meta_box',
        'maps',
        'side',
        'high'
    );
});

function guiga_render_figcaption_meta_box($post) {
    wp_nonce_field('guiga_save_figcaption_meta_box_data', 'guiga_figcaption_meta_box_nonce');
    $value = get_post_meta($post->ID, '_guiga_featured_image_figcaption', true);
    ?>
    <label for="guiga_featured_image_figcaption_field"><?php _e('Figcaption for Featured Image:', 'guiga-blocks'); ?></label>
    <textarea id="guiga_featured_image_figcaption_field" name="guiga_featured_image_figcaption_field" rows="4" style="width:100%;"><?php echo esc_textarea($value); ?></textarea>
    <?php
}

add_action('save_post', function ($post_id) {
    if (!isset($_POST['guiga_figcaption_meta_box_nonce']) || !wp_verify_nonce($_POST['guiga_figcaption_meta_box_nonce'], 'guiga_save_figcaption_meta_box_data')) {
        return;
    }

    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }

    if (!current_user_can('edit_post', $post_id)) {
        return;
    }

    if (isset($_POST['guiga_featured_image_figcaption_field'])) {
        $figcaption = sanitize_textarea_field($_POST['guiga_featured_image_figcaption_field']);
        update_post_meta($post_id, '_guiga_featured_image_figcaption', $figcaption);
    }
});

add_action('add_meta_boxes', function () {
    add_meta_box(
        'guiga_map_thumbnail',
        __('Map Thumbnail', 'guiga-blocks'),
        'guiga_render_map_thumbnail_meta_box',
        'maps',
        'side',
        'high'
    );
});

function guiga_render_map_thumbnail_meta_box($post) {
    wp_nonce_field('guiga_save_map_thumbnail', 'guiga_map_thumbnail_nonce');

    $image_id  = get_post_meta($post->ID, '_guiga_map_thumbnail_id', true);
    $image_url = $image_id ? wp_get_attachment_image_url($image_id, 'medium') : '';
    ?>

    <div class="guiga-map-thumbnail-wrapper">
        <div class="guiga-map-thumbnail-preview" style="margin-bottom:10px;">
            <?php if ($image_url): ?>
                <img src="<?php echo esc_url($image_url); ?>" style="max-width:100%; height:auto;" />
            <?php endif; ?>
        </div>

        <input type="hidden" id="guiga_map_thumbnail_id" name="guiga_map_thumbnail_id" value="<?php echo esc_attr($image_id); ?>" />

        <button type="button" class="button guiga-map-thumbnail-upload">
            <?php _e('Select Image', 'guiga-blocks'); ?>
        </button>

        <button type="button" class="button guiga-map-thumbnail-remove" style="margin-left:5px;">
            <?php _e('Remove', 'guiga-blocks'); ?>
        </button>
    </div>

    <script>
        jQuery(document).ready(function ($) {
            let frame;

            $('.guiga-map-thumbnail-upload').on('click', function (e) {
                e.preventDefault();

                if (frame) {
                    frame.open();
                    return;
                }

                frame = wp.media({
                    title: 'Select Map Thumbnail',
                    button: { text: 'Use this image' },
                    multiple: false
                });

                frame.on('select', function () {
                    const attachment = frame.state().get('selection').first().toJSON();

                    $('#guiga_map_thumbnail_id').val(attachment.id);
                    $('.guiga-map-thumbnail-preview').html(
                        '<img src="' + attachment.sizes.medium.url + '" style="max-width:100%; height:auto;" />'
                    );
                });

                frame.open();
            });

            $('.guiga-map-thumbnail-remove').on('click', function () {
                $('#guiga_map_thumbnail_id').val('');
                $('.guiga-map-thumbnail-preview').empty();
            });
        });
    </script>
    <?php
}

add_action('save_post', function ($post_id) {

    if (
        !isset($_POST['guiga_map_thumbnail_nonce']) ||
        !wp_verify_nonce($_POST['guiga_map_thumbnail_nonce'], 'guiga_save_map_thumbnail')
    ) {
        return;
    }

    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }

    if (!current_user_can('edit_post', $post_id)) {
        return;
    }

    if (isset($_POST['guiga_map_thumbnail_id'])) {
        update_post_meta(
            $post_id,
            '_guiga_map_thumbnail_id',
            intval($_POST['guiga_map_thumbnail_id'])
        );
    }
});


/**
 * Register Page Template from plugin
 */
add_filter('theme_page_templates', function ($templates) {
    $templates['boulaide-map-template'] = 'Boulaide Map Page';
    return $templates;
});

add_filter('template_include', function ($template) {

    if (is_page()) {
        $page_template = get_page_template_slug();

        if ($page_template === 'boulaide-map-template') {
            $plugin_template = plugin_dir_path(__FILE__) . 'templates/page-map.php';

            if (file_exists($plugin_template)) {
                return $plugin_template;
            }
        }
    }

    return $template;
});
