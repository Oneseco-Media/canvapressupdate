
<?php
/**
 * Plugin Name: Canva Integration
 * Plugin URI: https://oneseco.com
 * Description: Integration with Canva design platform for WordPress with Cloudflare and Replit auth
 * Version: 1.0.0
 * Author: OneSeco
 * License: GPL v2 or later
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

class CanvaIntegration {
    
    private $plugin_url;
    private $plugin_path;
    
    public function __construct() {
        $this->plugin_url = plugin_dir_url(__FILE__);
        $this->plugin_path = plugin_dir_path(__FILE__);
        
        add_action('init', array($this, 'init'));
        add_action('wp_enqueue_scripts', array($this, 'enqueue_scripts'));
        add_action('admin_enqueue_scripts', array($this, 'admin_enqueue_scripts'));
        add_action('wp_ajax_canva_auth', array($this, 'handle_canva_auth'));
        add_action('wp_ajax_nopriv_canva_auth', array($this, 'handle_canva_auth'));
        add_action('wp_ajax_canva_create_design', array($this, 'create_design'));
        add_action('wp_ajax_canva_save_design', array($this, 'save_design'));
        add_shortcode('canva_editor', array($this, 'canva_editor_shortcode'));
        add_action('admin_menu', array($this, 'add_admin_menu'));
    }
    
    public function init() {
        // Initialize plugin
        if (!session_id()) {
            session_start();
        }
    }
    
    public function enqueue_scripts() {
        wp_enqueue_script('canva-app', $this->plugin_url . 'assets/canva-app.js', array('jquery'), '1.0.0', true);
        wp_enqueue_style('canva-style', $this->plugin_url . 'assets/canva-style.css', array(), '1.0.0');
        
        // Localize script with AJAX URL and nonce
        wp_localize_script('canva-app', 'canva_ajax', array(
            'ajax_url' => admin_url('admin-ajax.php'),
            'nonce' => wp_create_nonce('canva_nonce'),
            'replit_user' => defined('REPLIT_USER_ID') ? REPLIT_USER_ID : '',
            'replit_name' => defined('REPLIT_USER_NAME') ? REPLIT_USER_NAME : ''
        ));
    }
    
    public function admin_enqueue_scripts($hook) {
        wp_enqueue_script('canva-app', $this->plugin_url . 'assets/canva-app.js', array('jquery'), '1.0.0', true);
        wp_enqueue_style('canva-style', $this->plugin_url . 'assets/canva-style.css', array(), '1.0.0');
        
        wp_localize_script('canva-app', 'canva_ajax', array(
            'ajax_url' => admin_url('admin-ajax.php'),
            'nonce' => wp_create_nonce('canva_nonce'),
            'replit_user' => defined('REPLIT_USER_ID') ? REPLIT_USER_ID : '',
            'replit_name' => defined('REPLIT_USER_NAME') ? REPLIT_USER_NAME : ''
        ));
    }
    
    public function add_admin_menu() {
        add_menu_page(
            'Canva Integration',
            'Canva Designer',
            'manage_options',
            'canva-integration',
            array($this, 'admin_page'),
            'dashicons-art',
            30
        );
    }
    
    public function admin_page() {
        ?>
        <div class="wrap">
            <h1>Canva Designer</h1>
            <div id="canva-admin-container">
                <div class="canva-header">
                    <h2>Design Tools</h2>
                    <button id="new-design-btn" class="button button-primary">Create New Design</button>
                </div>
                <div id="canva-editor-container"></div>
                <div id="design-gallery">
                    <h3>Your Designs</h3>
                    <div id="saved-designs"></div>
                </div>
            </div>
        </div>
        <?php
    }
    
    public function canva_editor_shortcode($atts) {
        $atts = shortcode_atts(array(
            'width' => '100%',
            'height' => '600px',
            'template' => 'blank'
        ), $atts);
        
        ob_start();
        ?>
        <div class="canva-editor-wrapper" style="width: <?php echo esc_attr($atts['width']); ?>; height: <?php echo esc_attr($atts['height']); ?>;">
            <div class="canva-toolbar">
                <div class="toolbar-section">
                    <button class="canva-btn" data-tool="text">Add Text</button>
                    <button class="canva-btn" data-tool="image">Add Image</button>
                    <button class="canva-btn" data-tool="shape">Add Shape</button>
                    <button class="canva-btn" data-tool="background">Background</button>
                </div>
                <div class="toolbar-section">
                    <button class="canva-btn canva-btn-primary" id="save-design">Save Design</button>
                    <button class="canva-btn" id="export-design">Export</button>
                </div>
            </div>
            <div class="canva-canvas-container">
                <canvas id="canva-canvas" width="800" height="600"></canvas>
            </div>
            <div class="canva-sidebar">
                <div class="sidebar-section" id="text-controls" style="display: none;">
                    <h4>Text Properties</h4>
                    <input type="text" id="text-input" placeholder="Enter text">
                    <select id="font-family">
                        <option value="Arial">Arial</option>
                        <option value="Helvetica">Helvetica</option>
                        <option value="Times New Roman">Times New Roman</option>
                        <option value="Georgia">Georgia</option>
                    </select>
                    <input type="range" id="font-size" min="12" max="72" value="24">
                    <input type="color" id="text-color" value="#000000">
                </div>
                <div class="sidebar-section" id="image-controls" style="display: none;">
                    <h4>Image Upload</h4>
                    <input type="file" id="image-upload" accept="image/*">
                    <button class="canva-btn" id="upload-btn">Upload Image</button>
                </div>
                <div class="sidebar-section" id="shape-controls" style="display: none;">
                    <h4>Shapes</h4>
                    <button class="shape-btn" data-shape="rectangle">Rectangle</button>
                    <button class="shape-btn" data-shape="circle">Circle</button>
                    <button class="shape-btn" data-shape="triangle">Triangle</button>
                    <input type="color" id="shape-color" value="#ff0000">
                </div>
                <div class="sidebar-section" id="background-controls" style="display: none;">
                    <h4>Background</h4>
                    <input type="color" id="bg-color" value="#ffffff">
                    <button class="canva-btn" id="apply-bg">Apply Background</button>
                </div>
            </div>
        </div>
        <?php
        return ob_get_clean();
    }
    
    public function handle_canva_auth() {
        check_ajax_referer('canva_nonce', 'nonce');
        
        $user_id = defined('REPLIT_USER_ID') ? REPLIT_USER_ID : get_current_user_id();
        $user_name = defined('REPLIT_USER_NAME') ? REPLIT_USER_NAME : wp_get_current_user()->display_name;
        
        if (!$user_id) {
            wp_send_json_error('Authentication required');
            return;
        }
        
        // Store user session for Canva integration
        $_SESSION['canva_user_id'] = $user_id;
        $_SESSION['canva_user_name'] = $user_name;
        
        wp_send_json_success(array(
            'user_id' => $user_id,
            'user_name' => $user_name,
            'message' => 'Authenticated successfully'
        ));
    }
    
    public function create_design() {
        check_ajax_referer('canva_nonce', 'nonce');
        
        $user_id = defined('REPLIT_USER_ID') ? REPLIT_USER_ID : get_current_user_id();
        if (!$user_id) {
            wp_send_json_error('Authentication required');
            return;
        }
        
        $template = sanitize_text_field($_POST['template'] ?? 'blank');
        $title = sanitize_text_field($_POST['title'] ?? 'Untitled Design');
        
        $design_id = wp_generate_uuid4();
        
        // Create design entry in database
        global $wpdb;
        $table_name = $wpdb->prefix . 'canva_designs';
        
        // Create table if not exists
        $this->create_designs_table();
        
        $result = $wpdb->insert(
            $table_name,
            array(
                'design_id' => $design_id,
                'user_id' => $user_id,
                'title' => $title,
                'template' => $template,
                'design_data' => json_encode(array('elements' => array())),
                'created_at' => current_time('mysql'),
                'updated_at' => current_time('mysql')
            ),
            array('%s', '%s', '%s', '%s', '%s', '%s', '%s')
        );
        
        if ($result) {
            wp_send_json_success(array(
                'design_id' => $design_id,
                'title' => $title,
                'template' => $template
            ));
        } else {
            wp_send_json_error('Failed to create design');
        }
    }
    
    public function save_design() {
        check_ajax_referer('canva_nonce', 'nonce');
        
        $user_id = defined('REPLIT_USER_ID') ? REPLIT_USER_ID : get_current_user_id();
        if (!$user_id) {
            wp_send_json_error('Authentication required');
            return;
        }
        
        $design_id = sanitize_text_field($_POST['design_id'] ?? '');
        $design_data = wp_unslash($_POST['design_data'] ?? '');
        $title = sanitize_text_field($_POST['title'] ?? 'Untitled Design');
        
        if (!$design_id) {
            wp_send_json_error('Design ID required');
            return;
        }
        
        global $wpdb;
        $table_name = $wpdb->prefix . 'canva_designs';
        
        $result = $wpdb->update(
            $table_name,
            array(
                'title' => $title,
                'design_data' => $design_data,
                'updated_at' => current_time('mysql')
            ),
            array(
                'design_id' => $design_id,
                'user_id' => $user_id
            ),
            array('%s', '%s', '%s'),
            array('%s', '%s')
        );
        
        if ($result !== false) {
            wp_send_json_success(array(
                'message' => 'Design saved successfully',
                'design_id' => $design_id
            ));
        } else {
            wp_send_json_error('Failed to save design');
        }
    }
    
    private function create_designs_table() {
        global $wpdb;
        
        $table_name = $wpdb->prefix . 'canva_designs';
        
        $charset_collate = $wpdb->get_charset_collate();
        
        $sql = "CREATE TABLE IF NOT EXISTS $table_name (
            id int(11) NOT NULL AUTO_INCREMENT,
            design_id varchar(36) NOT NULL,
            user_id varchar(100) NOT NULL,
            title varchar(255) NOT NULL,
            template varchar(50) DEFAULT 'blank',
            design_data longtext NOT NULL,
            created_at datetime DEFAULT CURRENT_TIMESTAMP,
            updated_at datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            PRIMARY KEY (id),
            UNIQUE KEY design_id (design_id),
            KEY user_id (user_id)
        ) $charset_collate;";
        
        require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
        dbDelta($sql);
    }
}

// Initialize the plugin
new CanvaIntegration();

// Activation hook
register_activation_hook(__FILE__, function() {
    $canva = new CanvaIntegration();
    $canva->create_designs_table();
});
