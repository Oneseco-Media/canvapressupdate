
# Configuration Guide

This guide covers all configuration options available for the Canva Integration plugin, including WordPress settings, Cloudflare optimization, and advanced customization options.

## Table of Contents

1. [WordPress Configuration](#wordpress-configuration)
2. [Canva API Configuration](#canva-api-configuration)
3. [Cloudflare Configuration](#cloudflare-configuration)
4. [Security Configuration](#security-configuration)
5. [Performance Optimization](#performance-optimization)
6. [Custom Styling](#custom-styling)
7. [Advanced Options](#advanced-options)

## WordPress Configuration

### Basic Plugin Settings

Navigate to **Settings → Canva Settings** in your WordPress admin panel.

#### Required Settings

**Canva API Key**
- Location: Settings → Canva Settings → Canva API Key
- Format: String (e.g., `CANVAxxxxxxxxxxxxxxxxxxxxxx`)
- Required: Yes
- Description: Your Canva application API key from the developer portal

```php
// Programmatic configuration (wp-config.php)
define('CANVA_API_KEY', 'your_api_key_here');
```

**Team ID (Optional)**
- Location: Settings → Canva Settings → Team ID  
- Format: String (e.g., `team_12345`)
- Required: No
- Description: Canva team identifier for team-specific designs

#### WordPress Constants

Add these constants to your `wp-config.php` file for environment-based configuration:

```php
// Canva Integration Configuration
define('CANVA_API_KEY', 'your_canva_api_key');
define('CANVA_TEAM_ID', 'your_team_id'); // Optional
define('CANVA_DEBUG_MODE', true); // Enable debug logging
define('CANVA_CACHE_TIMEOUT', 3600); // Cache timeout in seconds
define('CANVA_RATE_LIMIT', 100); // Requests per hour per user
```

### Permalink Configuration

The plugin adds custom rewrite rules. Ensure permalinks are configured:

1. Go to **Settings → Permalinks**
2. Select any option except "Plain"  
3. Click "Save Changes" to flush rewrite rules

Custom endpoints created:
- `/canva-editor/` - Full studio interface
- `/canva-api/` - API proxy (if using Cloudflare Worker)

### User Capabilities

Configure user access to Canva features:

```php
// Add to functions.php or custom plugin
function canva_add_capabilities() {
    $role = get_role('editor');
    $role->add_cap('use_canva_editor');
    $role->add_cap('manage_canva_designs');
    
    $role = get_role('author');
    $role->add_cap('use_canva_editor');
}
add_action('init', 'canva_add_capabilities');
```

Check capabilities in your code:
```php
if (current_user_can('use_canva_editor')) {
    // Show Canva editor
}
```

## Canva API Configuration

### Developer Portal Setup

1. **Application Configuration**
   ```
   App Name: Your WordPress Site
   App Type: Server-side integration
   Description: WordPress Canva integration
   Website: https://yoursite.com
   ```

2. **API Scopes Required**
   ```
   design:read
   design:write
   design:content:read
   user:read
   folder:read
   ```

3. **Webhook Configuration (Optional)**
   ```
   Webhook URL: https://yoursite.com/wp-json/canva/v1/webhook
   Events: design.published, design.updated
   ```

### API Rate Limits

Canva API has built-in rate limits:
- 100 requests per minute per API key
- 1000 requests per hour per API key
- 10,000 requests per day per API key

Configure client-side rate limiting:

```javascript
// In your theme's functions.php
function canva_rate_limit_config() {
    wp_localize_script('canva-integration', 'canvaRateLimit', array(
        'requests_per_minute' => 50,
        'requests_per_hour' => 500,
        'burst_limit' => 10
    ));
}
add_action('wp_enqueue_scripts', 'canva_rate_limit_config');
```

### Error Handling Configuration

Configure how API errors are handled:

```php
// Add to wp-config.php
define('CANVA_ERROR_LOGGING', true);
define('CANVA_ERROR_EMAIL', 'admin@yoursite.com');
define('CANVA_FALLBACK_MODE', true); // Enable fallback when API fails
```

## Cloudflare Configuration

### Worker Deployment

1. **Create Worker**
   ```bash
   # Using Wrangler CLI
   wrangler generate canva-proxy
   cd canva-proxy
   # Copy cloudflare-worker.js content to src/index.js
   wrangler publish
   ```

2. **Environment Variables**
   ```bash
   wrangler secret put CANVA_API_KEY
   wrangler secret put ALLOWED_ORIGINS
   wrangler secret put RATE_LIMIT_THRESHOLD
   ```

3. **Route Configuration**
   ```
   Route: yoursite.com/canva-api/*
   Zone: yoursite.com
   ```

### DNS Configuration

Based on your `oneseco.com` domain setup:

```dns
# Main domain
oneseco.com.                IN  A     192.0.2.1
www.oneseco.com.            IN  CNAME oneseco.com.

# API subdomain (optional)
api.oneseco.com.            IN  CNAME oneseco.com.

# CDN for assets
cdn.oneseco.com.            IN  CNAME oneseco.com.
```

### Security Headers

Configure security headers in Cloudflare:

```javascript
// In cloudflare-worker.js
const securityHeaders = {
    'X-Frame-Options': 'SAMEORIGIN',
    'X-Content-Type-Options': 'nosniff',
    'X-XSS-Protection': '1; mode=block',
    'Referrer-Policy': 'strict-origin-when-cross-origin',
    'Content-Security-Policy': "default-src 'self'; script-src 'self' 'unsafe-inline' https://www.canva.com; frame-src https://www.canva.com;",
    'Strict-Transport-Security': 'max-age=31536000; includeSubDomains; preload'
};
```

### Caching Configuration

Configure caching for optimal performance:

```javascript
// Cache configuration
const cacheConfig = {
    // Static assets
    assets: {
        ttl: 31536000, // 1 year
        files: /\.(css|js|png|jpg|jpeg|gif|svg|woff|woff2|ttf|eot)$/
    },
    // API responses
    api: {
        ttl: 300, // 5 minutes
        endpoints: ['/canva-api/designs', '/canva-api/templates']
    }
};
```

## Security Configuration

### WordPress Security

#### Nonce Configuration
```php
// Customize nonce lifetime (default: 24 hours)
add_filter('nonce_life', function() {
    return 12 * HOUR_IN_SECONDS; // 12 hours
});
```

#### User Input Sanitization
```php
// Custom sanitization for Canva data
function canva_sanitize_design_data($data) {
    return array(
        'title' => sanitize_text_field($data['title']),
        'design_type' => sanitize_key($data['design_type']),
        'description' => sanitize_textarea_field($data['description'])
    );
}
```

#### File Upload Security
```php
// Restrict file uploads for Canva integration
function canva_upload_restrictions($file) {
    $allowed_types = array('image/jpeg', 'image/png', 'image/gif');
    
    if (!in_array($file['type'], $allowed_types)) {
        $file['error'] = 'File type not allowed for Canva integration.';
    }
    
    return $file;
}
add_filter('wp_handle_upload_prefilter', 'canva_upload_restrictions');
```

### API Security

#### Request Validation
```php
// Validate API requests
function canva_validate_api_request($request_data) {
    // Check required fields
    $required_fields = array('design_type', 'title');
    foreach ($required_fields as $field) {
        if (empty($request_data[$field])) {
            return new WP_Error('missing_field', "Required field missing: $field");
        }
    }
    
    // Validate design type
    $allowed_types = array('presentation', 'poster', 'social-media-post', 'logo', 'business-card', 'flyer');
    if (!in_array($request_data['design_type'], $allowed_types)) {
        return new WP_Error('invalid_type', 'Invalid design type');
    }
    
    return true;
}
```

#### Rate Limiting
```php
// Advanced rate limiting with user roles
function canva_get_rate_limit($user_id) {
    $user = get_user_by('id', $user_id);
    
    switch (true) {
        case user_can($user, 'administrator'):
            return 1000; // Admin: 1000 requests/hour
        case user_can($user, 'editor'):
            return 500;  // Editor: 500 requests/hour
        case user_can($user, 'author'):
            return 200;  // Author: 200 requests/hour
        default:
            return 100;  // Subscriber: 100 requests/hour
    }
}
```

## Performance Optimization

### Caching Configuration

#### WordPress Object Cache
```php
// Enable object caching for Canva data
function canva_cache_design_data($design_id, $data) {
    wp_cache_set("canva_design_$design_id", $data, 'canva_designs', 3600);
}

function canva_get_cached_design($design_id) {
    return wp_cache_get("canva_design_$design_id", 'canva_designs');
}
```

#### Transient Cache
```php
// Cache API responses using transients
function canva_cache_api_response($endpoint, $data, $expiration = 3600) {
    $cache_key = 'canva_api_' . md5($endpoint);
    set_transient($cache_key, $data, $expiration);
}

function canva_get_cached_api_response($endpoint) {
    $cache_key = 'canva_api_' . md5($endpoint);
    return get_transient($cache_key);
}
```

### Database Optimization

#### Custom Tables
```sql
-- Create custom table for design metadata
CREATE TABLE wp_canva_designs (
    id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
    user_id bigint(20) unsigned NOT NULL,
    canva_design_id varchar(255) NOT NULL,
    title varchar(255) NOT NULL,
    design_type varchar(50) NOT NULL,
    thumbnail_url varchar(500),
    created_at datetime DEFAULT CURRENT_TIMESTAMP,
    updated_at datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    KEY user_id (user_id),
    KEY canva_design_id (canva_design_id)
);
```

#### Index Optimization
```php
// Add database indexes for better performance
function canva_add_db_indexes() {
    global $wpdb;
    
    $table_name = $wpdb->prefix . 'canva_designs';
    
    $wpdb->query("CREATE INDEX idx_user_created ON $table_name (user_id, created_at)");
    $wpdb->query("CREATE INDEX idx_design_type ON $table_name (design_type)");
}
```

### Asset Optimization

#### JavaScript Optimization
```php
// Minify and combine JavaScript files
function canva_optimize_scripts() {
    if (!is_admin() && !wp_script_is('canva-integration', 'enqueued')) {
        return;
    }
    
    // Defer non-critical scripts
    add_filter('script_loader_tag', function($tag, $handle) {
        if ($handle === 'canva-integration') {
            return str_replace('<script', '<script defer', $tag);
        }
        return $tag;
    }, 10, 2);
}
add_action('wp_enqueue_scripts', 'canva_optimize_scripts');
```

#### CSS Optimization
```php
// Inline critical CSS
function canva_inline_critical_css() {
    if (is_page() && has_shortcode(get_post()->post_content, 'canva_editor')) {
        echo '<style>' . file_get_contents(plugin_dir_path(__FILE__) . 'assets/critical.css') . '</style>';
    }
}
add_action('wp_head', 'canva_inline_critical_css');
```

## Custom Styling

### CSS Customization

#### Theme Integration
```css
/* Add to your theme's style.css */

/* Canva Editor Container */
.canva-editor-container {
    max-width: 1200px;
    margin: 0 auto;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    border-radius: 8px;
    overflow: hidden;
}

/* Custom toolbar styling */
.canva-toolbar {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 15px 20px;
}

/* Responsive design */
@media (max-width: 768px) {
    .canva-editor-container {
        margin: 10px;
        border-radius: 4px;
    }
    
    .canva-toolbar {
        padding: 10px 15px;
        flex-direction: column;
    }
}

/* Dark theme */
.canva-dark-theme {
    --bg-color: #1a1a1a;
    --text-color: #ffffff;
    --border-color: #333333;
}

.canva-dark-theme .canva-toolbar {
    background: #2a2a2a;
    border-bottom: 1px solid var(--border-color);
}

/* Custom button styles */
.canva-btn-primary {
    background: #00c4cc;
    color: white;
    border: none;
    padding: 12px 24px;
    border-radius: 6px;
    font-weight: 600;
    transition: all 0.3s ease;
}

.canva-btn-primary:hover {
    background: #00a8b0;
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(0, 196, 204, 0.3);
}
```

#### Customizer Integration
```php
// Add Canva settings to WordPress Customizer
function canva_customize_register($wp_customize) {
    // Add section
    $wp_customize->add_section('canva_styling', array(
        'title' => 'Canva Integration',
        'priority' => 30
    ));
    
    // Primary color
    $wp_customize->add_setting('canva_primary_color', array(
        'default' => '#00c4cc',
        'sanitize_callback' => 'sanitize_hex_color'
    ));
    
    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'canva_primary_color', array(
        'label' => 'Primary Color',
        'section' => 'canva_styling'
    )));
    
    // Editor theme
    $wp_customize->add_setting('canva_editor_theme', array(
        'default' => 'light'
    ));
    
    $wp_customize->add_control('canva_editor_theme', array(
        'label' => 'Editor Theme',
        'section' => 'canva_styling',
        'type' => 'select',
        'choices' => array(
            'light' => 'Light',
            'dark' => 'Dark'
        )
    ));
}
add_action('customize_register', 'canva_customize_register');
```

### JavaScript Customization

#### Custom Event Handlers
```javascript
// Custom event handling
document.addEventListener('DOMContentLoaded', function() {
    // Custom design creation handler
    window.CanvaCustom = {
        onDesignCreated: function(designData) {
            // Custom logic when design is created
            console.log('Design created:', designData);
            
            // Send analytics event
            if (typeof gtag !== 'undefined') {
                gtag('event', 'canva_design_created', {
                    'design_type': designData.design_type,
                    'user_id': canvaIntegration.current_user_id
                });
            }
        },
        
        onDesignLoaded: function(designData) {
            // Custom logic when design is loaded
            document.body.classList.add('canva-design-active');
        },
        
        onError: function(error) {
            // Custom error handling
            console.error('Canva Error:', error);
            
            // Send error to logging service
            if (window.errorLogger) {
                window.errorLogger.log(error);
            }
        }
    };
    
    // Hook into existing events
    if (window.CanvaApp) {
        const originalCreateDesign = CanvaApp.createNewDesign;
        CanvaApp.createNewDesign = function(event) {
            originalCreateDesign.call(this, event);
            CanvaCustom.onDesignCreated();
        };
    }
});
```

## Advanced Options

### Multi-site Configuration

For WordPress multisite installations:

```php
// Network-wide settings
function canva_network_admin_menu() {
    add_submenu_page(
        'settings.php',
        'Canva Integration',
        'Canva Settings',
        'manage_network_options',
        'canva-network-settings',
        'canva_network_settings_page'
    );
}
add_action('network_admin_menu', 'canva_network_admin_menu');

// Per-site overrides
function canva_site_specific_config($site_id) {
    switch_to_blog($site_id);
    
    $config = array(
        'api_key' => get_option('canva_api_key'),
        'team_id' => get_option('canva_team_id'),
        'features' => get_option('canva_enabled_features', array())
    );
    
    restore_current_blog();
    
    return $config;
}
```

### Custom Post Type Integration

```php
// Add Canva support to custom post types
function canva_add_meta_boxes() {
    $post_types = array('product', 'portfolio', 'custom_type');
    
    foreach ($post_types as $post_type) {
        add_meta_box(
            'canva-designs',
            'Canva Designs',
            'canva_meta_box_callback',
            $post_type,
            'side'
        );
    }
}
add_action('add_meta_boxes', 'canva_add_meta_boxes');

function canva_meta_box_callback($post) {
    $designs = get_post_meta($post->ID, '_canva_designs', true) ?: array();
    
    echo '<div id="canva-post-designs">';
    echo '<button type="button" class="button" id="add-canva-design">Add Design</button>';
    echo '<div id="canva-design-list">';
    
    foreach ($designs as $design) {
        echo '<div class="canva-design-item">';
        echo '<img src="' . esc_url($design['thumbnail']) . '" alt="' . esc_attr($design['title']) . '">';
        echo '<span>' . esc_html($design['title']) . '</span>';
        echo '</div>';
    }
    
    echo '</div></div>';
}
```

### API Extension

```php
// Extend the plugin with custom API endpoints
function canva_register_custom_endpoints() {
    register_rest_route('canva/v1', '/custom-designs', array(
        'methods' => 'GET',
        'callback' => 'canva_get_custom_designs',
        'permission_callback' => function() {
            return current_user_can('edit_posts');
        }
    ));
}
add_action('rest_api_init', 'canva_register_custom_endpoints');

function canva_get_custom_designs($request) {
    // Custom logic for retrieving designs
    $designs = canva_fetch_user_designs_with_metadata();
    
    return new WP_REST_Response($designs, 200);
}
```

### Environment-Specific Configuration

```php
// Different configurations for different environments
function canva_get_environment_config() {
    if (defined('WP_ENVIRONMENT_TYPE')) {
        switch (WP_ENVIRONMENT_TYPE) {
            case 'development':
                return array(
                    'debug' => true,
                    'cache_timeout' => 0,
                    'api_timeout' => 60
                );
            case 'staging':
                return array(
                    'debug' => true,
                    'cache_timeout' => 300,
                    'api_timeout' => 30
                );
            case 'production':
                return array(
                    'debug' => false,
                    'cache_timeout' => 3600,
                    'api_timeout' => 15
                );
        }
    }
    
    // Default configuration
    return array(
        'debug' => false,
        'cache_timeout' => 1800,
        'api_timeout' => 30
    );
}
```

This configuration guide provides comprehensive options for customizing the Canva Integration plugin to meet your specific needs. Always test configurations in a staging environment before applying to production.
