
<?php
/**
 * Plugin Name: Canva Integration
 * Description: Integrates Canva design tools with WordPress and Cloudflare/Replit infrastructure
 * Version: 1.0
 * Author: OneSecond
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

class CanvaIntegration {
    
    private $canva_api_url = 'https://api.canva.com/v1/';
    
    public function __construct() {
        add_action('init', array($this, 'init'));
        add_action('wp_enqueue_scripts', array($this, 'enqueue_scripts'));
        add_action('admin_menu', array($this, 'admin_menu'));
        add_action('wp_ajax_canva_create_design', array($this, 'create_design'));
        add_action('wp_ajax_nopriv_canva_create_design', array($this, 'create_design'));
        add_action('wp_ajax_canva_get_designs', array($this, 'get_designs'));
        add_action('wp_ajax_nopriv_canva_get_designs', array($this, 'get_designs'));
        add_shortcode('canva_editor', array($this, 'canva_editor_shortcode'));
    }
    
    public function init() {
        // Initialize Canva integration
        $this->setup_canva_endpoints();
    }
    
    public function setup_canva_endpoints() {
        add_rewrite_rule(
            '^canva-editor/?$',
            'index.php?canva_editor=1',
            'top'
        );
        
        add_filter('query_vars', function($vars) {
            $vars[] = 'canva_editor';
            return $vars;
        });
        
        add_action('template_redirect', array($this, 'handle_canva_editor_page'));
    }
    
    public function handle_canva_editor_page() {
        if (get_query_var('canva_editor')) {
            $this->display_canva_editor();
            exit;
        }
    }
    
    public function enqueue_scripts() {
        wp_enqueue_script('canva-integration', plugin_dir_url(__FILE__) . 'assets/canva-app.js', array('jquery'), '1.0', true);
        wp_enqueue_style('canva-integration', plugin_dir_url(__FILE__) . 'assets/canva-style.css', array(), '1.0');
        
        // Pass data to JavaScript
        wp_localize_script('canva-integration', 'canvaIntegration', array(
            'ajaxurl' => admin_url('admin-ajax.php'),
            'nonce' => wp_create_nonce('canva_nonce'),
            'api_key' => get_option('canva_api_key', ''),
            'base_url' => home_url('/canva-editor/'),
            'cloudflare_domain' => 'oneseco.com'
        ));
    }
    
    public function admin_menu() {
        add_options_page(
            'Canva Integration',
            'Canva Settings',
            'manage_options',
            'canva-integration',
            array($this, 'admin_page')
        );
    }
    
    public function admin_page() {
        if (isset($_POST['submit'])) {
            update_option('canva_api_key', sanitize_text_field($_POST['canva_api_key']));
            update_option('canva_team_id', sanitize_text_field($_POST['canva_team_id']));
            echo '<div class="notice notice-success"><p>Settings saved!</p></div>';
        }
        
        $api_key = get_option('canva_api_key', '');
        $team_id = get_option('canva_team_id', '');
        ?>
        <div class="wrap">
            <h1>Canva Integration Settings</h1>
            <form method="post" action="">
                <table class="form-table">
                    <tr>
                        <th scope="row">Canva API Key</th>
                        <td>
                            <input type="password" name="canva_api_key" value="<?php echo esc_attr($api_key); ?>" class="regular-text" />
                            <p class="description">Enter your Canva API key from the Canva Developer Portal</p>
                        </td>
                    </tr>
                    <tr>
                        <th scope="row">Team ID</th>
                        <td>
                            <input type="text" name="canva_team_id" value="<?php echo esc_attr($team_id); ?>" class="regular-text" />
                            <p class="description">Your Canva team ID (optional)</p>
                        </td>
                    </tr>
                </table>
                <?php submit_button(); ?>
            </form>
            
            <h2>Usage</h2>
            <p>Use the shortcode <code>[canva_editor]</code> to embed the Canva editor on any page or post.</p>
            <p>Direct link to editor: <a href="<?php echo home_url('/canva-editor/'); ?>" target="_blank"><?php echo home_url('/canva-editor/'); ?></a></p>
        </div>
        <?php
    }
    
    public function create_design() {
        check_ajax_referer('canva_nonce', 'nonce');
        
        $design_type = sanitize_text_field($_POST['design_type'] ?? 'presentation');
        $title = sanitize_text_field($_POST['title'] ?? 'New Design');
        
        $api_key = get_option('canva_api_key');
        if (empty($api_key)) {
            wp_die(json_encode(['error' => 'Canva API key not configured']));
        }
        
        $response = wp_remote_post($this->canva_api_url . 'designs', array(
            'headers' => array(
                'Authorization' => 'Bearer ' . $api_key,
                'Content-Type' => 'application/json'
            ),
            'body' => json_encode(array(
                'design_type' => $design_type,
                'title' => $title
            ))
        ));
        
        if (is_wp_error($response)) {
            wp_die(json_encode(['error' => $response->get_error_message()]));
        }
        
        $body = wp_remote_retrieve_body($response);
        $data = json_decode($body, true);
        
        wp_die($body);
    }
    
    public function get_designs() {
        check_ajax_referer('canva_nonce', 'nonce');
        
        $api_key = get_option('canva_api_key');
        if (empty($api_key)) {
            wp_die(json_encode(['error' => 'Canva API key not configured']));
        }
        
        $response = wp_remote_get($this->canva_api_url . 'designs', array(
            'headers' => array(
                'Authorization' => 'Bearer ' . $api_key
            )
        ));
        
        if (is_wp_error($response)) {
            wp_die(json_encode(['error' => $response->get_error_message()]));
        }
        
        wp_die(wp_remote_retrieve_body($response));
    }
    
    public function canva_editor_shortcode($atts) {
        $atts = shortcode_atts(array(
            'width' => '100%',
            'height' => '600px',
            'design_type' => 'presentation'
        ), $atts);
        
        ob_start();
        ?>
        <div id="canva-editor-container" style="width: <?php echo esc_attr($atts['width']); ?>; height: <?php echo esc_attr($atts['height']); ?>;">
            <div id="canva-toolbar">
                <button id="new-design-btn" class="canva-btn primary">New Design</button>
                <button id="load-designs-btn" class="canva-btn">My Designs</button>
                <button id="save-design-btn" class="canva-btn">Save</button>
                <select id="design-type-select">
                    <option value="presentation">Presentation</option>
                    <option value="poster">Poster</option>
                    <option value="social-media-post">Social Media Post</option>
                    <option value="logo">Logo</option>
                    <option value="business-card">Business Card</option>
                    <option value="flyer">Flyer</option>
                </select>
            </div>
            <div id="canva-iframe-container">
                <iframe id="canva-iframe" src="" frameborder="0"></iframe>
            </div>
            <div id="designs-list" style="display: none;">
                <h3>My Designs</h3>
                <div id="designs-grid"></div>
            </div>
        </div>
        <?php
        return ob_get_clean();
    }
    
    public function display_canva_editor() {
        ?>
        <!DOCTYPE html>
        <html <?php language_attributes(); ?>>
        <head>
            <meta charset="<?php bloginfo('charset'); ?>">
            <meta name="viewport" content="width=device-width, initial-scale=1">
            <title>Canva Design Studio - <?php bloginfo('name'); ?></title>
            <?php wp_head(); ?>
            <style>
                body { margin: 0; padding: 0; font-family: Arial, sans-serif; }
                .canva-studio { height: 100vh; display: flex; flex-direction: column; }
                .canva-header { background: #00c4cc; color: white; padding: 15px 20px; display: flex; justify-content: between; align-items: center; }
                .canva-main { flex: 1; display: flex; }
                .canva-sidebar { width: 250px; background: #f5f5f5; padding: 20px; border-right: 1px solid #ddd; }
                .canva-canvas { flex: 1; background: white; position: relative; }
                .logo { font-size: 24px; font-weight: bold; }
                .user-info { display: flex; align-items: center; gap: 10px; }
            </style>
        </head>
        <body>
            <div class="canva-studio">
                <header class="canva-header">
                    <div class="logo">
                        <a href="<?php echo home_url(); ?>" style="color: white; text-decoration: none;">
                            <?php bloginfo('name'); ?> Design Studio
                        </a>
                    </div>
                    <div class="user-info">
                        <?php if (is_user_logged_in()): ?>
                            <span>Welcome, <?php echo wp_get_current_user()->display_name; ?></span>
                            <a href="<?php echo wp_logout_url(home_url()); ?>" style="color: white;">Logout</a>
                        <?php else: ?>
                            <a href="<?php echo wp_login_url(); ?>" style="color: white;">Login</a>
                        <?php endif; ?>
                    </div>
                </header>
                
                <main class="canva-main">
                    <aside class="canva-sidebar">
                        <h3>Design Tools</h3>
                        <button id="new-design" class="canva-btn primary full-width">+ New Design</button>
                        <button id="my-designs" class="canva-btn full-width">My Designs</button>
                        <button id="templates" class="canva-btn full-width">Templates</button>
                        
                        <h4>Design Types</h4>
                        <div class="design-types">
                            <button class="design-type" data-type="presentation">Presentation</button>
                            <button class="design-type" data-type="poster">Poster</button>
                            <button class="design-type" data-type="social-media-post">Social Post</button>
                            <button class="design-type" data-type="logo">Logo</button>
                            <button class="design-type" data-type="business-card">Business Card</button>
                            <button class="design-type" data-type="flyer">Flyer</button>
                        </div>
                        
                        <div id="user-designs">
                            <h4>Recent Designs</h4>
                            <div id="recent-designs-list"></div>
                        </div>
                    </aside>
                    
                    <div class="canva-canvas">
                        <div id="canva-embed-container">
                            <?php echo do_shortcode('[canva_editor height="100%"]'); ?>
                        </div>
                    </div>
                </main>
            </div>
            
            <?php wp_footer(); ?>
        </body>
        </html>
        <?php
    }
}

// Initialize the plugin
new CanvaIntegration();

// Register activation hook
register_activation_hook(__FILE__, function() {
    flush_rewrite_rules();
});

// Register deactivation hook
register_deactivation_hook(__FILE__, function() {
    flush_rewrite_rules();
});
?>
