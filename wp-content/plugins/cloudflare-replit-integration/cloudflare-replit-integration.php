
<?php
/**
 * Plugin Name: Cloudflare Replit Integration
 * Description: Integrates Cloudflare services and Replit Auth with WordPress
 * Version: 1.0
 * Author: Your Name
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

class CloudflareReplitIntegration {
    
    public function __construct() {
        add_action('init', array($this, 'init'));
        add_action('wp_enqueue_scripts', array($this, 'enqueue_scripts'));
        add_action('wp_head', array($this, 'add_cloudflare_headers'));
        add_action('template_redirect', array($this, 'handle_replit_auth'));
        add_action('wp_footer', array($this, 'add_replit_auth_script'));
    }
    
    public function init() {
        // Initialize Cloudflare settings
        $this->setup_cloudflare();
        
        // Handle Replit Auth
        $this->setup_replit_auth();
    }
    
    public function setup_cloudflare() {
        // Add Cloudflare security headers
        if (!headers_sent()) {
            header('X-Frame-Options: SAMEORIGIN');
            header('X-Content-Type-Options: nosniff');
            header('X-XSS-Protection: 1; mode=block');
            header('Referrer-Policy: strict-origin-when-cross-origin');
        }
    }
    
    public function add_cloudflare_headers() {
        echo '<meta name="cf-settings" content="security-level=medium">' . "\n";
        echo '<meta name="cf-cache" content="cache-level=aggressive">' . "\n";
    }
    
    public function setup_replit_auth() {
        // Check if user is authenticated via Replit headers
        if ($this->is_replit_authenticated()) {
            $user_data = $this->get_replit_user_data();
            $this->create_or_update_wp_user($user_data);
        }
    }
    
    public function is_replit_authenticated() {
        return !empty($_SERVER['HTTP_X_REPLIT_USER_ID']) && 
               !empty($_SERVER['HTTP_X_REPLIT_USER_NAME']);
    }
    
    public function get_replit_user_data() {
        return array(
            'user_id' => sanitize_text_field($_SERVER['HTTP_X_REPLIT_USER_ID'] ?? ''),
            'username' => sanitize_text_field($_SERVER['HTTP_X_REPLIT_USER_NAME'] ?? ''),
            'roles' => sanitize_text_field($_SERVER['HTTP_X_REPLIT_USER_ROLES'] ?? '')
        );
    }
    
    public function create_or_update_wp_user($user_data) {
        if (empty($user_data['user_id']) || empty($user_data['username'])) {
            return false;
        }
        
        $user_login = 'replit_' . $user_data['user_id'];
        $user_email = $user_data['username'] . '@replit.user';
        
        $user = get_user_by('login', $user_login);
        
        if (!$user) {
            // Create new user
            $user_id = wp_create_user($user_login, wp_generate_password(), $user_email);
            if (!is_wp_error($user_id)) {
                update_user_meta($user_id, 'replit_user_id', $user_data['user_id']);
                update_user_meta($user_id, 'replit_username', $user_data['username']);
                update_user_meta($user_id, 'display_name', $user_data['username']);
                
                $user = get_user_by('id', $user_id);
            }
        }
        
        if ($user && !is_user_logged_in()) {
            wp_set_current_user($user->ID);
            wp_set_auth_cookie($user->ID);
        }
        
        return $user;
    }
    
    public function handle_replit_auth() {
        // Handle logout
        if (isset($_GET['replit_logout'])) {
            wp_logout();
            wp_redirect(home_url());
            exit;
        }
    }
    
    public function enqueue_scripts() {
        wp_enqueue_script('cloudflare-replit-auth', plugin_dir_url(__FILE__) . 'assets/auth.js', array('jquery'), '1.0', true);
        
        // Pass data to JavaScript
        wp_localize_script('cloudflare-replit-auth', 'crAuth', array(
            'ajaxurl' => admin_url('admin-ajax.php'),
            'nonce' => wp_create_nonce('cr_auth_nonce'),
            'is_authenticated' => $this->is_replit_authenticated(),
            'user_data' => $this->is_replit_authenticated() ? $this->get_replit_user_data() : null
        ));
    }
    
    public function add_replit_auth_script() {
        if (!$this->is_replit_authenticated()) {
            echo '<div id="replit-auth-container">';
            echo '<script authed="location.reload()" src="https://auth.util.repl.co/script.js"></script>';
            echo '</div>';
        }
    }
}

// Initialize the plugin
new CloudflareReplitIntegration();

// Add admin menu for settings
add_action('admin_menu', 'cr_integration_admin_menu');

function cr_integration_admin_menu() {
    add_options_page(
        'Cloudflare Replit Integration',
        'CF Replit Auth',
        'manage_options',
        'cr-integration',
        'cr_integration_settings_page'
    );
}

function cr_integration_settings_page() {
    ?>
    <div class="wrap">
        <h1>Cloudflare Replit Integration Settings</h1>
        <form method="post" action="options.php">
            <?php
            settings_fields('cr_integration_settings');
            do_settings_sections('cr_integration_settings');
            ?>
            <table class="form-table">
                <tr>
                    <th scope="row">Cloudflare Zone ID</th>
                    <td>
                        <input type="text" name="cf_zone_id" value="<?php echo esc_attr(get_option('cf_zone_id')); ?>" class="regular-text" />
                        <p class="description">Your Cloudflare Zone ID</p>
                    </td>
                </tr>
                <tr>
                    <th scope="row">Cloudflare API Key</th>
                    <td>
                        <input type="password" name="cf_api_key" value="<?php echo esc_attr(get_option('cf_api_key')); ?>" class="regular-text" />
                        <p class="description">Your Cloudflare API Key</p>
                    </td>
                </tr>
                <tr>
                    <th scope="row">Enable Replit Auth</th>
                    <td>
                        <input type="checkbox" name="enable_replit_auth" value="1" <?php checked(get_option('enable_replit_auth'), 1); ?> />
                        <p class="description">Enable automatic login with Replit authentication</p>
                    </td>
                </tr>
            </table>
            <?php submit_button(); ?>
        </form>
        
        <h2>Current Status</h2>
        <table class="widefat">
            <tr>
                <td><strong>Replit Auth Status:</strong></td>
                <td><?php echo !empty($_SERVER['HTTP_X_REPLIT_USER_ID']) ? 'Authenticated' : 'Not Authenticated'; ?></td>
            </tr>
            <?php if (!empty($_SERVER['HTTP_X_REPLIT_USER_ID'])): ?>
            <tr>
                <td><strong>Replit User ID:</strong></td>
                <td><?php echo esc_html($_SERVER['HTTP_X_REPLIT_USER_ID']); ?></td>
            </tr>
            <tr>
                <td><strong>Replit Username:</strong></td>
                <td><?php echo esc_html($_SERVER['HTTP_X_REPLIT_USER_NAME'] ?? 'N/A'); ?></td>
            </tr>
            <?php endif; ?>
        </table>
    </div>
    <?php
}

// Register settings
add_action('admin_init', 'cr_integration_admin_init');

function cr_integration_admin_init() {
    register_setting('cr_integration_settings', 'cf_zone_id');
    register_setting('cr_integration_settings', 'cf_api_key');
    register_setting('cr_integration_settings', 'enable_replit_auth');
}
?>
