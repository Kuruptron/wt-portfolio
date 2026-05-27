<?php
/**
 * Wealth Tree Child Theme – Functions
 */

defined('ABSPATH') || exit;

/* ============================================================
   ENQUEUE ASSETS
   ============================================================ */
function wealthtree_enqueue_assets() {
    // Google Fonts
    wp_enqueue_style(
        'wealthtree-fonts',
        'https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&family=Inter:wght@400;500;600&display=swap',
        [],
        null
    );

    // Theme stylesheet
    wp_enqueue_style(
        'wealthtree-style',
        get_stylesheet_uri(),
        ['wealthtree-fonts'],
        wp_get_theme()->get('Version')
    );

    // Main JS
    wp_enqueue_script(
        'wealthtree-main',
        get_stylesheet_directory_uri() . '/assets/js/main.js',
        [],
        wp_get_theme()->get('Version'),
        true
    );

    // Calculators JS (only on calculators page)
    if (is_page_template('page-calculators.php')) {
        wp_enqueue_script(
            'wealthtree-calculators',
            get_stylesheet_directory_uri() . '/assets/js/calculators.js',
            ['wealthtree-main'],
            wp_get_theme()->get('Version'),
            true
        );
    }

    // Pass AJAX URL to JS
    wp_localize_script('wealthtree-main', 'wealthtreeVars', [
        'ajaxUrl' => admin_url('admin-ajax.php'),
        'nonce'   => wp_create_nonce('wealthtree_nonce'),
        'siteUrl' => get_site_url(),
    ]);
}
add_action('wp_enqueue_scripts', 'wealthtree_enqueue_assets');

/* ============================================================
   THEME SETUP
   ============================================================ */
function wealthtree_setup() {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('html5', ['search-form','comment-form','comment-list','gallery','caption','style','script']);
    add_theme_support('customize-selective-refresh-widgets');
    add_theme_support('responsive-embeds');
    add_theme_support('editor-styles');
    add_theme_support('wp-block-styles');

    // Custom logo
    add_theme_support('custom-logo', [
        'height'      => 80,
        'width'       => 220,
        'flex-height' => true,
        'flex-width'  => true,
    ]);

    // Navigation menus
    register_nav_menus([
        'primary'   => 'Primary Navigation',
        'footer-1'  => 'Footer – Company',
        'footer-2'  => 'Footer – Services',
        'footer-3'  => 'Footer – Resources',
    ]);

    // Post formats
    add_theme_support('post-formats', ['aside','image','video','quote','link']);

    load_child_theme_textdomain('wealthtree-child', get_stylesheet_directory() . '/languages');
}
add_action('after_setup_theme', 'wealthtree_setup');

/* ============================================================
   CUSTOM POST TYPES
   ============================================================ */
function wealthtree_register_cpts() {
    // Testimonials CPT
    register_post_type('testimonial', [
        'labels' => [
            'name'          => 'Testimonials',
            'singular_name' => 'Testimonial',
            'add_new_item'  => 'Add New Testimonial',
            'edit_item'     => 'Edit Testimonial',
        ],
        'public'        => false,
        'show_ui'       => true,
        'show_in_menu'  => true,
        'show_in_rest'  => true,
        'menu_icon'     => 'dashicons-format-quote',
        'supports'      => ['title', 'editor', 'thumbnail'],
        'menu_position' => 25,
    ]);

    // Team Members CPT
    register_post_type('team_member', [
        'labels' => [
            'name'          => 'Team Members',
            'singular_name' => 'Team Member',
            'add_new_item'  => 'Add New Team Member',
            'edit_item'     => 'Edit Team Member',
        ],
        'public'        => false,
        'show_ui'       => true,
        'show_in_menu'  => true,
        'show_in_rest'  => true,
        'menu_icon'     => 'dashicons-groups',
        'supports'      => ['title', 'editor', 'thumbnail'],
        'menu_position' => 26,
    ]);

    // Resources CPT
    register_post_type('resource', [
        'labels' => [
            'name'          => 'Resources',
            'singular_name' => 'Resource',
            'add_new_item'  => 'Add New Resource',
            'edit_item'     => 'Edit Resource',
        ],
        'public'        => true,
        'show_ui'       => true,
        'show_in_menu'  => true,
        'show_in_rest'  => true,
        'menu_icon'     => 'dashicons-media-document',
        'supports'      => ['title', 'editor', 'thumbnail'],
        'taxonomies'    => ['resource_type'],
        'menu_position' => 27,
        'rewrite'       => ['slug' => 'resources'],
    ]);

    // Resource type taxonomy
    register_taxonomy('resource_type', 'resource', [
        'labels' => [
            'name'          => 'Resource Types',
            'singular_name' => 'Resource Type',
        ],
        'hierarchical'  => true,
        'show_ui'       => true,
        'show_in_rest'  => true,
    ]);
}
add_action('init', 'wealthtree_register_cpts');

/* ============================================================
   CUSTOM META BOXES
   ============================================================ */
function wealthtree_add_meta_boxes() {
    // Testimonial meta
    add_meta_box('testimonial_meta', 'Testimonial Details', 'wealthtree_testimonial_meta_cb', 'testimonial', 'normal', 'high');
    // Team member meta
    add_meta_box('team_meta', 'Team Member Details', 'wealthtree_team_meta_cb', 'team_member', 'normal', 'high');
    // Resource meta
    add_meta_box('resource_meta', 'Resource Details', 'wealthtree_resource_meta_cb', 'resource', 'normal', 'high');
}
add_action('add_meta_boxes', 'wealthtree_add_meta_boxes');

function wealthtree_testimonial_meta_cb($post) {
    wp_nonce_field('wealthtree_testimonial_nonce', 'testimonial_nonce');
    $client_role    = get_post_meta($post->ID, '_client_role', true);
    $client_company = get_post_meta($post->ID, '_client_company', true);
    $rating         = get_post_meta($post->ID, '_rating', true) ?: '5';
    ?>
    <table class="form-table">
        <tr>
            <th><label for="client_role">Client Role</label></th>
            <td><input type="text" id="client_role" name="client_role" value="<?php echo esc_attr($client_role); ?>" class="regular-text"></td>
        </tr>
        <tr>
            <th><label for="client_company">Company / City</label></th>
            <td><input type="text" id="client_company" name="client_company" value="<?php echo esc_attr($client_company); ?>" class="regular-text"></td>
        </tr>
        <tr>
            <th><label for="rating">Rating (1–5)</label></th>
            <td>
                <select id="rating" name="rating">
                    <?php for($i=1;$i<=5;$i++): ?>
                    <option value="<?php echo $i; ?>" <?php selected($rating, $i); ?>><?php echo $i; ?> Stars</option>
                    <?php endfor; ?>
                </select>
            </td>
        </tr>
    </table>
    <?php
}

function wealthtree_team_meta_cb($post) {
    wp_nonce_field('wealthtree_team_nonce', 'team_nonce');
    $role        = get_post_meta($post->ID, '_team_role', true);
    $linkedin    = get_post_meta($post->ID, '_team_linkedin', true);
    $email       = get_post_meta($post->ID, '_team_email', true);
    $order       = get_post_meta($post->ID, '_team_order', true);
    ?>
    <table class="form-table">
        <tr>
            <th><label for="team_role">Role / Designation</label></th>
            <td><input type="text" id="team_role" name="team_role" value="<?php echo esc_attr($role); ?>" class="regular-text"></td>
        </tr>
        <tr>
            <th><label for="team_linkedin">LinkedIn URL</label></th>
            <td><input type="url" id="team_linkedin" name="team_linkedin" value="<?php echo esc_url($linkedin); ?>" class="regular-text"></td>
        </tr>
        <tr>
            <th><label for="team_email">Email</label></th>
            <td><input type="email" id="team_email" name="team_email" value="<?php echo esc_attr($email); ?>" class="regular-text"></td>
        </tr>
        <tr>
            <th><label for="team_order">Display Order</label></th>
            <td><input type="number" id="team_order" name="team_order" value="<?php echo esc_attr($order); ?>" class="small-text"></td>
        </tr>
    </table>
    <?php
}

function wealthtree_resource_meta_cb($post) {
    wp_nonce_field('wealthtree_resource_nonce', 'resource_nonce');
    $file_url   = get_post_meta($post->ID, '_resource_file_url', true);
    $file_type  = get_post_meta($post->ID, '_resource_file_type', true);
    $file_size  = get_post_meta($post->ID, '_resource_file_size', true);
    ?>
    <table class="form-table">
        <tr>
            <th><label for="resource_file_url">File URL / Embed URL</label></th>
            <td><input type="url" id="resource_file_url" name="resource_file_url" value="<?php echo esc_url($file_url); ?>" class="large-text"></td>
        </tr>
        <tr>
            <th><label for="resource_file_type">File Type</label></th>
            <td>
                <select id="resource_file_type" name="resource_file_type">
                    <option value="pdf" <?php selected($file_type, 'pdf'); ?>>PDF</option>
                    <option value="video" <?php selected($file_type, 'video'); ?>>Video</option>
                    <option value="image" <?php selected($file_type, 'image'); ?>>Image</option>
                </select>
            </td>
        </tr>
        <tr>
            <th><label for="resource_file_size">File Size (e.g. 2.5 MB)</label></th>
            <td><input type="text" id="resource_file_size" name="resource_file_size" value="<?php echo esc_attr($file_size); ?>" class="regular-text"></td>
        </tr>
    </table>
    <?php
}

/* ============================================================
   SAVE META BOXES
   ============================================================ */
function wealthtree_save_meta($post_id) {
    // Testimonial
    if (isset($_POST['testimonial_nonce']) && wp_verify_nonce($_POST['testimonial_nonce'], 'wealthtree_testimonial_nonce')) {
        if (!wp_is_post_autosave($post_id) && !wp_is_post_revision($post_id)) {
            update_post_meta($post_id, '_client_role',    sanitize_text_field($_POST['client_role'] ?? ''));
            update_post_meta($post_id, '_client_company', sanitize_text_field($_POST['client_company'] ?? ''));
            update_post_meta($post_id, '_rating',         absint($_POST['rating'] ?? 5));
        }
    }
    // Team
    if (isset($_POST['team_nonce']) && wp_verify_nonce($_POST['team_nonce'], 'wealthtree_team_nonce')) {
        if (!wp_is_post_autosave($post_id) && !wp_is_post_revision($post_id)) {
            update_post_meta($post_id, '_team_role',     sanitize_text_field($_POST['team_role'] ?? ''));
            update_post_meta($post_id, '_team_linkedin', esc_url_raw($_POST['team_linkedin'] ?? ''));
            update_post_meta($post_id, '_team_email',    sanitize_email($_POST['team_email'] ?? ''));
            update_post_meta($post_id, '_team_order',    absint($_POST['team_order'] ?? 0));
        }
    }
    // Resource
    if (isset($_POST['resource_nonce']) && wp_verify_nonce($_POST['resource_nonce'], 'wealthtree_resource_nonce')) {
        if (!wp_is_post_autosave($post_id) && !wp_is_post_revision($post_id)) {
            update_post_meta($post_id, '_resource_file_url',  esc_url_raw($_POST['resource_file_url'] ?? ''));
            update_post_meta($post_id, '_resource_file_type', sanitize_text_field($_POST['resource_file_type'] ?? ''));
            update_post_meta($post_id, '_resource_file_size', sanitize_text_field($_POST['resource_file_size'] ?? ''));
        }
    }
}
add_action('save_post', 'wealthtree_save_meta');

/* ============================================================
   WIDGET AREAS
   ============================================================ */
function wealthtree_widgets_init() {
    register_sidebar([
        'name'          => 'Blog Sidebar',
        'id'            => 'blog-sidebar',
        'description'   => 'Widgets in the blog sidebar',
        'before_widget' => '<div id="%1$s" class="sidebar-widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h3 class="widget-title">',
        'after_title'   => '</h3>',
    ]);
}
add_action('widgets_init', 'wealthtree_widgets_init');

/* ============================================================
   EXCERPT
   ============================================================ */
function wealthtree_excerpt_length() { return 22; }
add_filter('excerpt_length', 'wealthtree_excerpt_length');

function wealthtree_excerpt_more($more) { return '…'; }
add_filter('excerpt_more', 'wealthtree_excerpt_more');

/* ============================================================
   TEMPLATE PARTS HELPERS
   ============================================================ */
/**
 * Get testimonials.
 */
function wealthtree_get_testimonials($count = 6) {
    return get_posts([
        'post_type'      => 'testimonial',
        'posts_per_page' => $count,
        'post_status'    => 'publish',
        'orderby'        => 'menu_order',
        'order'          => 'ASC',
    ]);
}

/**
 * Get team members.
 */
function wealthtree_get_team($count = 9) {
    return get_posts([
        'post_type'      => 'team_member',
        'posts_per_page' => $count,
        'post_status'    => 'publish',
        'meta_key'       => '_team_order',
        'orderby'        => 'meta_value_num',
        'order'          => 'ASC',
    ]);
}

/**
 * Render star rating HTML.
 */
function wealthtree_stars($rating = 5) {
    $html = '<div class="star-rating" aria-label="' . esc_attr($rating) . ' out of 5 stars">';
    for ($i = 1; $i <= 5; $i++) {
        $html .= $i <= $rating ? '★' : '☆';
    }
    $html .= '</div>';
    return $html;
}

/**
 * Format Indian currency.
 */
function wealthtree_format_inr($amount) {
    return '₹' . number_format($amount);
}

/* ============================================================
   ADMIN CUSTOMISATION
   ============================================================ */
function wealthtree_admin_styles() {
    echo '<style>
        #adminmenu .menu-icon-testimonial .wp-menu-image:before { content: "\f122"; }
        .admin-color-scheme .wp-admin-bar-default { background: #5E142B; }
        .wealthtree-admin-notice { border-left: 4px solid #5E142B; padding: 12px 16px; background: #fff8f5; }
    </style>';
}
add_action('admin_head', 'wealthtree_admin_styles');

// Custom admin footer text
function wealthtree_admin_footer($text) {
    return 'Wealth Tree Investments &mdash; Powered by WordPress';
}
add_filter('admin_footer_text', 'wealthtree_admin_footer');

/* ============================================================
   SECURITY HARDENING
   ============================================================ */
// Hide WordPress version
remove_action('wp_head', 'wp_generator');
add_filter('the_generator', '__return_empty_string');

// Disable file editing in admin
if (!defined('DISALLOW_FILE_EDIT')) {
    define('DISALLOW_FILE_EDIT', true);
}

// Remove unnecessary headers
remove_action('wp_head', 'rsd_link');
remove_action('wp_head', 'wlwmanifest_link');
remove_action('wp_head', 'wp_shortlink_wp_head');

// Disable XML-RPC
add_filter('xmlrpc_enabled', '__return_false');

// Login URL branding
function wealthtree_login_logo() {
    echo '<style>
        #login h1 a {
            background-image: none;
            background-color: #5E142B;
            width: 100%;
            height: 60px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 8px;
            font-family: sans-serif;
            font-size: 1.2rem;
            font-weight: 700;
            color: #fff !important;
            text-decoration: none !important;
        }
        #login h1 a::before { content: "Wealth Tree Investments"; }
        body.login { background: #FAF6F3; }
    </style>';
}
add_action('login_enqueue_scripts', 'wealthtree_login_logo');

function wealthtree_login_url()  { return home_url('/'); }
function wealthtree_login_title() { return get_bloginfo('name'); }
add_filter('login_headerurl',   'wealthtree_login_url');
add_filter('login_headertext',  'wealthtree_login_title');

/* ============================================================
   INCLUDES
   ============================================================ */
require_once get_stylesheet_directory() . '/inc/icons.php';
require_once get_stylesheet_directory() . '/inc/setup-pages.php';

/* ============================================================
   SEO: CUSTOM TITLE SEPARATOR
   ============================================================ */
function wealthtree_document_title_separator($sep) { return '|'; }
add_filter('document_title_separator', 'wealthtree_document_title_separator');

/* ============================================================
   SCHEMA MARKUP
   ============================================================ */
function wealthtree_schema_markup() {
    if (!is_front_page()) return;
    $schema = [
        '@context'        => 'https://schema.org',
        '@type'           => 'FinancialService',
        'name'            => 'Wealth Tree Investments',
        'url'             => home_url('/'),
        'telephone'       => '+91-9880293753',
        'email'           => 'wealthtreeinvest@gmail.com',
        'description'     => 'AMFI-Registered Mutual Fund Distributor offering wealth management, financial planning, and investment advisory services in Bangalore.',
        'areaServed'      => 'IN',
        'currenciesAccepted' => 'INR',
        'address' => [
            '@type'           => 'PostalAddress',
            'streetAddress'   => 'Rainmakers Workspace, 2nd floor, Ramanashree Arcade, 18, MG Road',
            'addressLocality' => 'Bangalore',
            'postalCode'      => '560001',
            'addressCountry'  => 'IN',
        ],
        'openingHoursSpecification' => [
            [
                '@type'     => 'OpeningHoursSpecification',
                'dayOfWeek' => ['Monday','Tuesday','Wednesday','Thursday','Friday'],
                'opens'     => '09:00',
                'closes'    => '17:30',
            ],
        ],
        'sameAs' => [],
    ];
    echo '<script type="application/ld+json">' . wp_json_encode($schema) . '</script>' . "\n";
}
add_action('wp_head', 'wealthtree_schema_markup');
