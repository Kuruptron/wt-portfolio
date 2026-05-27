<?php
/**
 * One-time setup: creates required pages with correct templates.
 * Run via WP-Admin → Appearance → Theme Setup, or triggered automatically on first activation.
 * Delete this file after running, or it is no-op after pages exist.
 */
defined('ABSPATH') || exit;

function wealthtree_create_pages() {
    $pages = [
        [
            'title'    => 'Home',
            'slug'     => 'home',
            'template' => 'page-home.php',
            'content'  => '',
        ],
        [
            'title'    => 'About Us',
            'slug'     => 'about',
            'template' => 'page-about.php',
            'content'  => '',
        ],
        [
            'title'    => 'Services',
            'slug'     => 'services',
            'template' => 'page-services.php',
            'content'  => '',
        ],
        [
            'title'    => 'Financial Calculators',
            'slug'     => 'calculators',
            'template' => 'page-calculators.php',
            'content'  => '',
        ],
        [
            'title'    => 'Resources',
            'slug'     => 'resources',
            'template' => 'page-resources.php',
            'content'  => '',
        ],
        [
            'title'    => 'Contact Us',
            'slug'     => 'contact',
            'template' => 'page-contact.php',
            'content'  => '',
        ],
        [
            'title'    => 'Blog',
            'slug'     => 'blog',
            'template' => '',
            'content'  => '',
        ],
        [
            'title'    => 'Privacy Policy',
            'slug'     => 'privacy-policy',
            'template' => '',
            'content'  => '<p>This Privacy Policy governs the manner in which Wealth Tree Investments collects, uses, maintains and discloses information collected from users of this website.</p><p>We collect personal information such as name, email address, and phone number only when voluntarily submitted by our visitors for the purpose of contacting us.</p><p>We do not sell, trade, or rent your personal information to others. We may share generic aggregated demographic information not linked to any personal identification information regarding visitors and users with our business partners and trusted affiliates for the purposes outlined above.</p><p>This website may use "cookies" to enhance user experience. By using this website, you consent to our use of cookies in accordance with our Privacy Policy.</p><p>For questions about this Privacy Policy, please contact us at wealthtreeinvest@gmail.com.</p>',
        ],
        [
            'title'    => 'Disclaimer',
            'slug'     => 'disclaimer',
            'template' => '',
            'content'  => '<p><strong>Mutual Fund investments are subject to market risks. Please read all scheme related documents carefully before investing.</strong></p><p>The content on this website is for informational and educational purposes only and should not be construed as financial, investment, tax, or legal advice. Past performance is not indicative of future results.</p><p>Wealth Tree Investments is an AMFI-registered Mutual Fund Distributor. We are not a SEBI-registered Investment Advisor. All recommendations are made in the capacity of a distributor.</p><p>The financial calculators on this website provide illustrative projections only, based on assumed constant rates of return. Actual returns will vary based on market conditions and other factors.</p><p>By using this website, you acknowledge and agree that Wealth Tree Investments is not liable for any investment decisions made based on information provided here.</p>',
        ],
    ];

    $created = [];

    foreach ($pages as $page) {
        $existing = get_page_by_path($page['slug']);
        if (!$existing) {
            $post_id = wp_insert_post([
                'post_title'   => $page['title'],
                'post_name'    => $page['slug'],
                'post_content' => $page['content'],
                'post_status'  => 'publish',
                'post_type'    => 'page',
            ]);

            if (!is_wp_error($post_id)) {
                if (!empty($page['template'])) {
                    update_post_meta($post_id, '_wp_page_template', $page['template']);
                }
                $created[] = $page['title'];
            }
        }
    }

    // Set home page and blog page
    $home = get_page_by_path('home');
    $blog = get_page_by_path('blog');
    if ($home) {
        update_option('show_on_front', 'page');
        update_option('page_on_front', $home->ID);
    }
    if ($blog) {
        update_option('page_for_posts', $blog->ID);
    }

    // Create CPT taxonomy terms
    if (!term_exists('pdf', 'resource_type')) {
        wp_insert_term('PDF', 'resource_type', ['slug' => 'pdf']);
    }
    if (!term_exists('video', 'resource_type')) {
        wp_insert_term('Video', 'resource_type', ['slug' => 'video']);
    }
    if (!term_exists('image', 'resource_type')) {
        wp_insert_term('Image / Gallery', 'resource_type', ['slug' => 'image']);
    }

    // Flush rewrite rules
    flush_rewrite_rules();

    return $created;
}

// Hook on theme activation
function wealthtree_after_switch_theme() {
    wealthtree_create_pages();
}
add_action('after_switch_theme', 'wealthtree_after_switch_theme');

// Admin action for manual trigger
function wealthtree_setup_admin_page() {
    if (isset($_POST['wt_run_setup']) && check_admin_referer('wt_setup')) {
        $created = wealthtree_create_pages();
        echo '<div class="notice notice-success"><p><strong>Setup complete!</strong> Created pages: ' . implode(', ', $created ?: ['(all pages already exist)']) . '</p></div>';
    }
    ?>
    <div class="wrap">
        <h1>Wealth Tree – Site Setup</h1>
        <p>Click below to create all required pages with the correct templates. Safe to run multiple times (skips existing pages).</p>
        <form method="post">
            <?php wp_nonce_field('wt_setup'); ?>
            <input type="hidden" name="wt_run_setup" value="1">
            <?php submit_button('Create Pages & Configure Site', 'primary large'); ?>
        </form>
    </div>
    <?php
}

function wealthtree_setup_menu() {
    add_submenu_page(
        'themes.php',
        'Wealth Tree Setup',
        'Site Setup',
        'manage_options',
        'wealthtree-setup',
        'wealthtree_setup_admin_page'
    );
}
add_action('admin_menu', 'wealthtree_setup_menu');
