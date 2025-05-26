
<?php
/**
 * Cloudflare Configuration for WordPress
 * This file is automatically loaded by WordPress
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

class CloudflareConfig {
    
    public function __construct() {
        add_action('init', array($this, 'init'));
        add_filter('wp_headers', array($this, 'add_security_headers'));
        add_action('wp_head', array($this, 'add_cloudflare_optimization'));
    }
    
    public function init() {
        // Trust Cloudflare IPs
        $this->trust_cloudflare_ips();
        
        // Handle real visitor IP
        $this->handle_real_ip();
    }
    
    public function trust_cloudflare_ips() {
        // Cloudflare IP ranges (simplified list)
        $cloudflare_ips = array(
            '173.245.48.0/20',
            '103.21.244.0/22',
            '103.22.200.0/22',
            '103.31.4.0/22',
            '141.101.64.0/18',
            '108.162.192.0/18',
            '190.93.240.0/20',
            '188.114.96.0/20',
            '197.234.240.0/22',
            '198.41.128.0/17',
            '162.158.0.0/15',
            '104.16.0.0/13',
            '104.24.0.0/14',
            '172.64.0.0/13',
            '131.0.72.0/22'
        );
        
        $visitor_ip = $this->get_real_ip();
        
        foreach ($cloudflare_ips as $ip_range) {
            if ($this->ip_in_range($visitor_ip, $ip_range)) {
                // Visitor is coming through Cloudflare
                break;
            }
        }
    }
    
    public function handle_real_ip() {
        // Get real visitor IP from Cloudflare headers
        $real_ip = $this->get_real_ip();
        
        if ($real_ip) {
            $_SERVER['REMOTE_ADDR'] = $real_ip;
        }
    }
    
    public function get_real_ip() {
        // Check Cloudflare headers first
        if (!empty($_SERVER['HTTP_CF_CONNECTING_IP'])) {
            return $_SERVER['HTTP_CF_CONNECTING_IP'];
        }
        
        // Fallback to other headers
        $headers = array(
            'HTTP_X_FORWARDED_FOR',
            'HTTP_X_REAL_IP',
            'HTTP_CLIENT_IP',
            'REMOTE_ADDR'
        );
        
        foreach ($headers as $header) {
            if (!empty($_SERVER[$header])) {
                $ips = explode(',', $_SERVER[$header]);
                return trim($ips[0]);
            }
        }
        
        return $_SERVER['REMOTE_ADDR'] ?? '';
    }
    
    public function ip_in_range($ip, $range) {
        if (strpos($range, '/') == false) {
            $range .= '/32';
        }
        
        list($range, $netmask) = explode('/', $range, 2);
        $range_decimal = ip2long($range);
        $ip_decimal = ip2long($ip);
        $wildcard_decimal = pow(2, (32 - $netmask)) - 1;
        $netmask_decimal = ~ $wildcard_decimal;
        
        return (($ip_decimal & $netmask_decimal) == ($range_decimal & $netmask_decimal));
    }
    
    public function add_security_headers($headers) {
        $headers['X-Frame-Options'] = 'SAMEORIGIN';
        $headers['X-Content-Type-Options'] = 'nosniff';
        $headers['X-XSS-Protection'] = '1; mode=block';
        $headers['Referrer-Policy'] = 'strict-origin-when-cross-origin';
        
        return $headers;
    }
    
    public function add_cloudflare_optimization() {
        echo '<!-- Cloudflare Optimization -->' . "\n";
        echo '<meta name="cf-settings" content="security-level=medium">' . "\n";
        echo '<meta name="cf-cache" content="cache-level=aggressive">' . "\n";
        echo '<link rel="dns-prefetch" href="//cdnjs.cloudflare.com">' . "\n";
        echo '<link rel="preconnect" href="https://cdnjs.cloudflare.com" crossorigin>' . "\n";
    }
}

// Initialize Cloudflare configuration
new CloudflareConfig();

// Add Replit Auth hooks
add_action('wp_login', 'handle_replit_auth_login', 10, 2);
add_action('wp_logout', 'handle_replit_auth_logout');

function handle_replit_auth_login($user_login, $user) {
    // Log Replit auth login
    if (get_user_meta($user->ID, 'replit_user_id', true)) {
        error_log('Replit user logged in: ' . $user_login);
    }
}

function handle_replit_auth_logout() {
    // Handle Replit auth logout
    error_log('User logged out');
}
?>
