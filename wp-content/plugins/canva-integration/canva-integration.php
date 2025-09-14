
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
        add_action('wp_ajax_canva_webhook', array($this, 'handle_canva_webhook'));
        add_action('wp_ajax_nopriv_canva_webhook', array($this, 'handle_canva_webhook'));
        add_action('wp_ajax_get_wp_content', array($this, 'get_wp_content'));
        add_action('wp_ajax_nopriv_get_wp_content', array($this, 'get_wp_content'));
        add_action('init', array($this, 'handle_canva_iframe_access'));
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
        
        add_submenu_page(
            'canva-integration',
            'Canva Access',
            'Access from Canva',
            'manage_options',
            'canva-access',
            array($this, 'canva_access_page')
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
    
    public function canva_access_page() {
        $site_url = get_site_url();
        $access_url = add_query_arg(array(
            'canva_access' => '1',
            'token' => wp_create_nonce('canva_access_token')
        ), $site_url);
        
        ?>
        <div class="wrap">
            <h1>Access WordPress from Canva</h1>
            <div class="canva-access-container">
                <h2>Integration URLs</h2>
                
                <div class="access-method">
                    <h3>1. Direct WordPress Access</h3>
                    <p>Use this URL in Canva to access your WordPress site:</p>
                    <input type="text" value="<?php echo esc_url($access_url); ?>" readonly class="large-text" onclick="this.select();">
                    <button onclick="copyToClipboard('<?php echo esc_url($access_url); ?>')">Copy URL</button>
                </div>
                
                <div class="access-method">
                    <h3>2. Webhook Endpoint</h3>
                    <p>Use this webhook URL for Canva app integrations:</p>
                    <input type="text" value="<?php echo admin_url('admin-ajax.php?action=canva_webhook'); ?>" readonly class="large-text" onclick="this.select();">
                    <button onclick="copyToClipboard('<?php echo admin_url('admin-ajax.php?action=canva_webhook'); ?>')">Copy Webhook URL</button>
                </div>
                
                <div class="access-method">
                    <h3>3. Content API Endpoint</h3>
                    <p>Use this API endpoint to fetch WordPress content:</p>
                    <input type="text" value="<?php echo admin_url('admin-ajax.php?action=get_wp_content'); ?>" readonly class="large-text" onclick="this.select();">
                    <button onclick="copyToClipboard('<?php echo admin_url('admin-ajax.php?action=get_wp_content'); ?>')">Copy API URL</button>
                </div>
                
                <div class="instructions">
                    <h3>How to Use in Canva</h3>
                    <ol>
                        <li><strong>For iframe integration:</strong> Use the Direct WordPress Access URL in Canva's app iframe</li>
                        <li><strong>For webhook:</strong> Configure Canva to send webhook events to the Webhook Endpoint</li>
                        <li><strong>For API access:</strong> Use the Content API Endpoint to fetch WordPress posts, pages, and media</li>
                    </ol>
                    
                    <h4>Supported API Parameters:</h4>
                    <ul>
                        <li><code>type</code> - Content type (posts, pages, media, users)</li>
                        <li><code>limit</code> - Number of items to fetch (default: 10)</li>
                        <li><code>search</code> - Search term</li>
                        <li><code>post_id</code> - Specific post ID</li>
                    </ul>
                    
                    <p><strong>Example:</strong> <code>?action=get_wp_content&type=posts&limit=5&search=example</code></p>
                </div>
            </div>
        </div>
        
        <script>
        function copyToClipboard(text) {
            navigator.clipboard.writeText(text).then(function() {
                alert('URL copied to clipboard!');
            });
        }
        </script>
        
        <style>
        .canva-access-container {
            max-width: 800px;
        }
        .access-method {
            background: #f9f9f9;
            padding: 20px;
            margin: 20px 0;
            border-radius: 5px;
            border-left: 4px solid #0073aa;
        }
        .access-method h3 {
            margin-top: 0;
        }
        .access-method input[type="text"] {
            margin: 10px 0;
        }
        .access-method button {
            margin-left: 10px;
            padding: 5px 15px;
        }
        .instructions {
            background: #fff;
            padding: 20px;
            border: 1px solid #ccd0d4;
            border-radius: 5px;
            margin-top: 20px;
        }
        .instructions code {
            background: #f1f1f1;
            padding: 2px 4px;
            border-radius: 3px;
        }
        </style>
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
    
    public function handle_canva_iframe_access() {
        if (isset($_GET['canva_access']) && $_GET['canva_access'] == '1') {
            if (!wp_verify_nonce($_GET['token'], 'canva_access_token')) {
                wp_die('Invalid access token');
            }
            
            // Set headers for iframe access
            header('X-Frame-Options: ALLOWALL');
            header('Content-Security-Policy: frame-ancestors *;');
            
            // Show simplified WordPress interface for Canva
            $this->show_canva_wordpress_interface();
            exit;
        }
    }
    
    public function show_canva_wordpress_interface() {
        ?>
        <!DOCTYPE html>
        <html>
        <head>
            <title>WordPress - Canva Integration</title>
            <meta charset="utf-8">
            <meta name="viewport" content="width=device-width, initial-scale=1">
            <style>
                body { font-family: Arial, sans-serif; margin: 0; padding: 20px; background: #f1f1f1; }
                .container { max-width: 1200px; margin: 0 auto; background: white; padding: 20px; border-radius: 8px; }
                .header { border-bottom: 1px solid #ddd; padding-bottom: 20px; margin-bottom: 20px; }
                .content-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
                .content-box { border: 1px solid #ddd; padding: 15px; border-radius: 5px; }
                .content-box h3 { margin-top: 0; }
                .post-list { max-height: 300px; overflow-y: auto; }
                .post-item { padding: 10px; border-bottom: 1px solid #eee; cursor: pointer; }
                .post-item:hover { background: #f9f9f9; }
                .media-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(100px, 1fr)); gap: 10px; }
                .media-item { text-align: center; cursor: pointer; }
                .media-item img { width: 100%; height: 80px; object-fit: cover; border-radius: 4px; }
                .btn { background: #0073aa; color: white; padding: 8px 16px; border: none; border-radius: 4px; cursor: pointer; }
                .btn:hover { background: #005a87; }
            </style>
        </head>
        <body>
            <div class="container">
                <div class="header">
                    <h1>WordPress Content - Canva Integration</h1>
                    <p>Select content to use in your Canva design</p>
                </div>
                
                <div class="content-grid">
                    <div class="content-box">
                        <h3>Recent Posts</h3>
                        <div id="posts-list" class="post-list">
                            Loading posts...
                        </div>
                    </div>
                    
                    <div class="content-box">
                        <h3>Media Library</h3>
                        <div id="media-grid" class="media-grid">
                            Loading media...
                        </div>
                    </div>
                </div>
                
                <div class="content-box" style="margin-top: 20px;">
                    <h3>Canva Designer</h3>
                    <div id="canva-editor-embed">
                        <?php echo do_shortcode('[canva_editor width="100%" height="400px"]'); ?>
                    </div>
                </div>
            </div>
            
            <script>
            // Load WordPress content
            fetch('<?php echo admin_url('admin-ajax.php'); ?>?action=get_wp_content&type=posts&limit=10')
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        displayPosts(data.data);
                    }
                });
                
            fetch('<?php echo admin_url('admin-ajax.php'); ?>?action=get_wp_content&type=media&limit=20')
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        displayMedia(data.data);
                    }
                });
            
            function displayPosts(posts) {
                const container = document.getElementById('posts-list');
                container.innerHTML = posts.map(post => `
                    <div class="post-item" onclick="selectPost(${post.ID})">
                        <strong>${post.post_title}</strong>
                        <br><small>${post.post_date}</small>
                    </div>
                `).join('');
            }
            
            function displayMedia(media) {
                const container = document.getElementById('media-grid');
                container.innerHTML = media.map(item => `
                    <div class="media-item" onclick="selectMedia(${item.ID})">
                        <img src="${item.thumbnail}" alt="${item.post_title}">
                        <div style="font-size: 12px; margin-top: 5px;">${item.post_title}</div>
                    </div>
                `).join('');
            }
            
            function selectPost(postId) {
                // Send post data to parent Canva frame
                if (window.parent) {
                    window.parent.postMessage({
                        type: 'wordpress_content',
                        contentType: 'post',
                        contentId: postId
                    }, '*');
                }
            }
            
            function selectMedia(mediaId) {
                // Send media data to parent Canva frame
                if (window.parent) {
                    window.parent.postMessage({
                        type: 'wordpress_content',
                        contentType: 'media',
                        contentId: mediaId
                    }, '*');
                }
            }
            </script>
        </body>
        </html>
        <?php
    }
    
    public function handle_canva_webhook() {
        // Handle incoming webhook from Canva
        $input = json_decode(file_get_contents('php://input'), true);
        
        if (!$input) {
            wp_send_json_error('Invalid webhook data');
            return;
        }
        
        $event_type = $input['event_type'] ?? '';
        $user_id = $input['user_id'] ?? '';
        $design_data = $input['design_data'] ?? array();
        
        switch ($event_type) {
            case 'design_created':
                $this->handle_design_from_canva($design_data, $user_id);
                break;
            case 'design_updated':
                $this->update_design_from_canva($design_data, $user_id);
                break;
            case 'export_request':
                $this->handle_export_request($design_data, $user_id);
                break;
            default:
                wp_send_json_error('Unknown event type');
                return;
        }
        
        wp_send_json_success('Webhook processed successfully');
    }
    
    public function get_wp_content() {
        $type = sanitize_text_field($_GET['type'] ?? 'posts');
        $limit = intval($_GET['limit'] ?? 10);
        $search = sanitize_text_field($_GET['search'] ?? '');
        $post_id = intval($_GET['post_id'] ?? 0);
        
        $response = array();
        
        switch ($type) {
            case 'posts':
                $args = array(
                    'post_type' => 'post',
                    'post_status' => 'publish',
                    'posts_per_page' => $limit,
                    's' => $search
                );
                if ($post_id) {
                    $args['p'] = $post_id;
                }
                $posts = get_posts($args);
                $response = array_map(function($post) {
                    return array(
                        'ID' => $post->ID,
                        'post_title' => $post->post_title,
                        'post_content' => $post->post_content,
                        'post_excerpt' => $post->post_excerpt,
                        'post_date' => $post->post_date,
                        'permalink' => get_permalink($post->ID),
                        'featured_image' => get_the_post_thumbnail_url($post->ID, 'medium')
                    );
                }, $posts);
                break;
                
            case 'pages':
                $args = array(
                    'post_type' => 'page',
                    'post_status' => 'publish',
                    'posts_per_page' => $limit,
                    's' => $search
                );
                $pages = get_posts($args);
                $response = array_map(function($page) {
                    return array(
                        'ID' => $page->ID,
                        'post_title' => $page->post_title,
                        'post_content' => $page->post_content,
                        'permalink' => get_permalink($page->ID)
                    );
                }, $pages);
                break;
                
            case 'media':
                $args = array(
                    'post_type' => 'attachment',
                    'post_status' => 'inherit',
                    'posts_per_page' => $limit,
                    's' => $search
                );
                $media = get_posts($args);
                $response = array_map(function($item) {
                    return array(
                        'ID' => $item->ID,
                        'post_title' => $item->post_title,
                        'url' => wp_get_attachment_url($item->ID),
                        'thumbnail' => wp_get_attachment_image_url($item->ID, 'thumbnail'),
                        'medium' => wp_get_attachment_image_url($item->ID, 'medium'),
                        'mime_type' => $item->post_mime_type
                    );
                }, $media);
                break;
                
            default:
                wp_send_json_error('Invalid content type');
                return;
        }
        
        wp_send_json_success($response);
    }
    
    private function handle_design_from_canva($design_data, $user_id) {
        $design_id = wp_generate_uuid4();
        
        global $wpdb;
        $table_name = $wpdb->prefix . 'canva_designs';
        
        $wpdb->insert(
            $table_name,
            array(
                'design_id' => $design_id,
                'user_id' => $user_id,
                'title' => $design_data['title'] ?? 'Design from Canva',
                'template' => 'canva_import',
                'design_data' => json_encode($design_data),
                'created_at' => current_time('mysql'),
                'updated_at' => current_time('mysql')
            ),
            array('%s', '%s', '%s', '%s', '%s', '%s', '%s')
        );
        
        return $design_id;
    }
    
    private function update_design_from_canva($design_data, $user_id) {
        $design_id = $design_data['design_id'] ?? '';
        
        if (!$design_id) {
            return false;
        }
        
        global $wpdb;
        $table_name = $wpdb->prefix . 'canva_designs';
        
        $wpdb->update(
            $table_name,
            array(
                'design_data' => json_encode($design_data),
                'updated_at' => current_time('mysql')
            ),
            array(
                'design_id' => $design_id,
                'user_id' => $user_id
            ),
            array('%s', '%s'),
            array('%s', '%s')
        );
        
        return true;
    }
    
    private function handle_export_request($design_data, $user_id) {
        // Handle export request from Canva
        // This could involve creating a WordPress post, saving to media library, etc.
        
        $post_data = array(
            'post_title' => $design_data['title'] ?? 'Canva Design Export',
            'post_content' => '[canva_design id="' . ($design_data['design_id'] ?? '') . '"]',
            'post_status' => 'draft',
            'post_author' => $user_id ?: 1
        );
        
        $post_id = wp_insert_post($post_data);
        
        if ($post_id) {
            update_post_meta($post_id, '_canva_design_data', json_encode($design_data));
            return $post_id;
        }
        
        return false;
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
