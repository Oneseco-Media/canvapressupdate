
# Configuration Guide

## Overview

This guide covers advanced configuration options for the WordPress-Canva integration system, including security settings, performance optimization, and customization options.

## WordPress Configuration

### Database Settings

Edit `wp-config.php` to configure database connection:

```php
// Database configuration
define('DB_NAME', 'your_database_name');
define('DB_USER', 'your_database_user');
define('DB_PASSWORD', 'your_database_password');
define('DB_HOST', 'your_database_host');
define('DB_CHARSET', 'utf8mb4');
define('DB_COLLATE', '');

// Table prefix
$table_prefix = 'wp_';
```

### Security Keys and Salts

Generate unique authentication keys:

```php
// Authentication unique keys and salts
define('AUTH_KEY',         'your-unique-auth-key');
define('SECURE_AUTH_KEY',  'your-unique-secure-auth-key');
define('LOGGED_IN_KEY',    'your-unique-logged-in-key');
define('NONCE_KEY',        'your-unique-nonce-key');
define('AUTH_SALT',        'your-unique-auth-salt');
define('SECURE_AUTH_SALT', 'your-unique-secure-auth-salt');
define('LOGGED_IN_SALT',   'your-unique-logged-in-salt');
define('NONCE_SALT',       'your-unique-nonce-salt');
```

### Debug Configuration

For development environments:

```php
// Enable debugging
define('WP_DEBUG', true);
define('WP_DEBUG_LOG', true);
define('WP_DEBUG_DISPLAY', false);
define('SCRIPT_DEBUG', true);

// Log file location
ini_set('log_errors', 1);
ini_set('error_log', ABSPATH . 'wp-content/debug.log');
```

### Custom WordPress Settings

```php
// Memory limit
define('WP_MEMORY_LIMIT', '256M');

// File permissions
define('FS_CHMOD_DIR', (0755 & ~ umask()));
define('FS_CHMOD_FILE', (0644 & ~ umask()));

// Automatic updates
define('WP_AUTO_UPDATE_CORE', true);

// SSL settings
define('FORCE_SSL_ADMIN', true);

// Multisite (if needed)
// define('WP_ALLOW_MULTISITE', true);
```

## Canva Integration Configuration

### Plugin Settings

The Canva Integration plugin can be configured by modifying `wp-content/plugins/canva-integration/canva-integration.php`:

#### Design Storage Settings

```php
// Maximum designs per user
define('CANVA_MAX_DESIGNS_PER_USER', 100);

// Design data size limit (in bytes)
define('CANVA_MAX_DESIGN_SIZE', 1048576); // 1MB

// Design thumbnail generation
define('CANVA_GENERATE_THUMBNAILS', true);
```

#### API Rate Limiting

```php
// API request limits
define('CANVA_API_RATE_LIMIT', 100); // requests per minute
define('CANVA_WEBHOOK_RATE_LIMIT', 50); // webhooks per minute

// Cache expiration for content API
define('CANVA_CONTENT_CACHE_EXPIRATION', 300); // 5 minutes
```

#### Template Settings

```php
// Available design templates
$canva_templates = [
    'blank' => 'Blank Canvas',
    'blog-post' => 'Blog Post',
    'social-media' => 'Social Media Post',
    'presentation' => 'Presentation Slide',
    'flyer' => 'Flyer/Poster',
    'infographic' => 'Infographic'
];
```

### Custom Canvas Sizes

Define custom canvas sizes for different design types:

```php
// Custom canvas sizes
$canva_canvas_sizes = [
    'instagram-post' => ['width' => 1080, 'height' => 1080],
    'facebook-cover' => ['width' => 820, 'height' => 312],
    'blog-header' => ['width' => 1200, 'height' => 400],
    'youtube-thumbnail' => ['width' => 1280, 'height' => 720],
    'a4-poster' => ['width' => 2480, 'height' => 3508]
];
```

### Webhook Configuration

Configure webhook endpoints and security:

```php
// Webhook settings
define('CANVA_WEBHOOK_SECRET', 'your-webhook-secret-key');
define('CANVA_WEBHOOK_TIMEOUT', 30); // seconds
define('CANVA_WEBHOOK_RETRY_COUNT', 3);

// Allowed webhook origins
$canva_webhook_origins = [
    'https://www.canva.com',
    'https://canva.com',
    'https://app.canva.com'
];
```

## Cloudflare Worker Configuration

### Security Headers

Modify `cloudflare-worker.js` to customize security headers:

```javascript
const securityHeaders = {
  'X-Frame-Options': 'SAMEORIGIN',
  'X-Content-Type-Options': 'nosniff',
  'X-XSS-Protection': '1; mode=block',
  'Referrer-Policy': 'strict-origin-when-cross-origin',
  'Permissions-Policy': 'camera=(), microphone=(), geolocation=()',
  'Strict-Transport-Security': 'max-age=31536000; includeSubDomains; preload',
  'Content-Security-Policy': "default-src 'self'; script-src 'self' 'unsafe-inline' 'unsafe-eval'; style-src 'self' 'unsafe-inline';"
};
```

### Cache Configuration

Configure caching for different content types:

```javascript
const cacheConfig = {
  // Static assets
  static: {
    maxAge: 31536000, // 1 year
    extensions: ['css', 'js', 'png', 'jpg', 'jpeg', 'gif', 'svg', 'woff', 'woff2', 'ttf', 'eot']
  },
  
  // HTML pages
  html: {
    maxAge: 3600, // 1 hour
    patterns: ['/wp-content/', '/wp-includes/']
  },
  
  // API responses
  api: {
    maxAge: 300, // 5 minutes
    patterns: ['/wp-admin/admin-ajax.php']
  }
};
```

### Rate Limiting Configuration

```javascript
const rateLimits = {
  // Admin area protection
  adminArea: {
    maxRequests: 10,
    windowMs: 60000, // 1 minute
    paths: ['/wp-admin/', '/wp-login.php']
  },
  
  // API endpoints
  api: {
    maxRequests: 100,
    windowMs: 60000, // 1 minute
    paths: ['/wp-admin/admin-ajax.php']
  },
  
  // Webhook endpoints
  webhook: {
    maxRequests: 50,
    windowMs: 60000, // 1 minute
    paths: ['?action=canva_webhook']
  }
};
```

## Replit Environment Configuration

### Environment Variables

Set these in your Replit environment (.env file or environment settings):

```bash
# Replit Authentication
REPLIT_USER_ID=your_replit_user_id
REPLIT_USER_NAME=your_display_name

# Database Configuration
DB_HOST=your_database_host
DB_NAME=your_database_name
DB_USER=your_database_username
DB_PASSWORD=your_database_password

# WordPress Configuration
WP_ENV=development
WP_HOME=https://your-repl-url
WP_SITEURL=https://your-repl-url

# Canva Integration
CANVA_CLIENT_ID=your_canva_client_id
CANVA_CLIENT_SECRET=your_canva_client_secret

# Security Keys (generate unique values)
WP_AUTH_KEY=your_unique_auth_key
WP_SECURE_AUTH_KEY=your_unique_secure_auth_key
WP_LOGGED_IN_KEY=your_unique_logged_in_key
WP_NONCE_KEY=your_unique_nonce_key
```

### Replit Configuration (.replit)

```toml
run = "php -S 0.0.0.0:8000 -t ."

[nix]
channel = "stable-22_11"

[deployment]
run = ["sh", "-c", "php -S 0.0.0.0:8000 -t ."]

[[ports]]
localPort = 8000
externalPort = 80
```

## Performance Optimization

### WordPress Performance Settings

```php
// Object caching
define('WP_CACHE', true);

// Enable compression
define('COMPRESS_CSS', true);
define('COMPRESS_SCRIPTS', true);

// Optimize database queries
define('WP_DEBUG_QUERIES', false);

// Limit post revisions
define('WP_POST_REVISIONS', 3);

// Automatic cleanup
define('EMPTY_TRASH_DAYS', 7);
```

### Plugin Performance Settings

```php
// Canva Integration performance
define('CANVA_LAZY_LOAD_DESIGNS', true);
define('CANVA_COMPRESS_DESIGN_DATA', true);
define('CANVA_ENABLE_DESIGN_CACHE', true);

// Design thumbnail sizes
$canva_thumbnail_sizes = [
    'small' => [150, 150],
    'medium' => [300, 300],
    'large' => [600, 600]
];
```

### Database Optimization

```php
// MySQL settings for wp-config.php
define('WP_DEBUG_QUERIES', false);

// Enable MySQL query cache
// Add to MySQL configuration:
// query_cache_type = 1
// query_cache_size = 256M
```

## Security Configuration

### WordPress Security

```php
// Disable file editing in admin
define('DISALLOW_FILE_EDIT', true);

// Disable file modifications
define('DISALLOW_FILE_MODS', false); // Keep true for plugin updates

// Limit login attempts
define('WP_LOGIN_ATTEMPTS', 3);
define('WP_LOGIN_LOCKOUT_TIME', 1800); // 30 minutes

// Secure authentication
define('WP_SECURE_AUTH', true);
```

### Plugin Security Settings

```php
// Canva Integration security
define('CANVA_REQUIRE_AUTH', true);
define('CANVA_VALIDATE_ORIGIN', true);
define('CANVA_LOG_SECURITY_EVENTS', true);

// Nonce lifetime (default: 24 hours)
define('CANVA_NONCE_LIFETIME', 86400);

// Secure webhook validation
define('CANVA_WEBHOOK_VERIFY_SSL', true);
```

### File Permissions

Set proper file permissions:

```bash
# Directories
find /path/to/wordpress/ -type d -exec chmod 755 {} \;

# Files
find /path/to/wordpress/ -type f -exec chmod 644 {} \;

# wp-config.php
chmod 600 wp-config.php

# .htaccess
chmod 644 .htaccess
```

## Custom Hooks and Filters

### WordPress Hooks

```php
// Custom hooks for Canva integration
add_action('canva_design_created', 'my_custom_design_handler');
add_action('canva_design_updated', 'my_custom_update_handler');
add_action('canva_design_deleted', 'my_custom_delete_handler');

// Filter design data before saving
add_filter('canva_design_data_before_save', 'my_custom_design_filter');

// Modify available templates
add_filter('canva_available_templates', 'my_custom_templates');

// Custom content for Canva API
add_filter('canva_api_content', 'my_custom_content_provider');
```

### Example Custom Functions

```php
// Custom design handler
function my_custom_design_handler($design_data) {
    // Send notification email
    wp_mail(
        get_option('admin_email'),
        'New Canva Design Created',
        'A new design has been created: ' . $design_data['title']
    );
    
    // Log the event
    error_log('Canva design created: ' . $design_data['design_id']);
}

// Custom template provider
function my_custom_templates($templates) {
    $templates['custom-newsletter'] = 'Newsletter Template';
    $templates['custom-business-card'] = 'Business Card';
    return $templates;
}

// Custom content provider
function my_custom_content_provider($content, $type) {
    if ($type === 'products') {
        // Add WooCommerce products
        $products = wc_get_products(['limit' => 20]);
        foreach ($products as $product) {
            $content[] = [
                'ID' => $product->get_id(),
                'title' => $product->get_name(),
                'price' => $product->get_price(),
                'image' => wp_get_attachment_url($product->get_image_id())
            ];
        }
    }
    return $content;
}
```

## Backup and Recovery

### Database Backup Configuration

```bash
# Automated database backup script
#!/bin/bash
DATE=$(date +%Y%m%d_%H%M%S)
mysqldump -u $DB_USER -p$DB_PASSWORD $DB_NAME > backup_$DATE.sql
gzip backup_$DATE.sql

# Keep only last 7 days of backups
find . -name "backup_*.sql.gz" -mtime +7 -delete
```

### File Backup Configuration

```bash
# Backup wp-content directory
tar -czf wp-content-backup-$(date +%Y%m%d).tar.gz wp-content/

# Exclude unnecessary files
tar --exclude='wp-content/cache' \
    --exclude='wp-content/uploads/cache' \
    -czf wp-content-backup-$(date +%Y%m%d).tar.gz wp-content/
```

## Monitoring and Logging

### Error Logging Configuration

```php
// Custom logging for Canva integration
function canva_log($message, $level = 'info') {
    $log_file = WP_CONTENT_DIR . '/canva-integration.log';
    $timestamp = date('Y-m-d H:i:s');
    $log_entry = "[{$timestamp}] [{$level}] {$message}" . PHP_EOL;
    file_put_contents($log_file, $log_entry, FILE_APPEND | LOCK_EX);
}

// Usage
canva_log('Design created successfully', 'info');
canva_log('Failed to save design: ' . $error_message, 'error');
```

### Performance Monitoring

```php
// Monitor API response times
function canva_monitor_api_performance($endpoint, $start_time) {
    $execution_time = microtime(true) - $start_time;
    
    if ($execution_time > 2.0) { // Log slow queries
        canva_log("Slow API response for {$endpoint}: {$execution_time}s", 'warning');
    }
    
    // Store metrics (implement your preferred method)
    update_option('canva_api_metrics', [
        'endpoint' => $endpoint,
        'execution_time' => $execution_time,
        'timestamp' => time()
    ]);
}
```

This configuration guide provides comprehensive coverage of all settings and options available in the WordPress-Canva integration system.
