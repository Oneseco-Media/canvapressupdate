
# API Documentation

This document describes the API endpoints, JavaScript functions, and integration methods available with the Canva Integration plugin.

## Table of Contents

1. [WordPress AJAX Endpoints](#wordpress-ajax-endpoints)
2. [JavaScript API](#javascript-api)
3. [Cloudflare Worker API](#cloudflare-worker-api)
4. [PHP Hooks and Filters](#php-hooks-and-filters)
5. [Shortcode Parameters](#shortcode-parameters)
6. [Error Handling](#error-handling)

## WordPress AJAX Endpoints

### Create Design

Creates a new design in Canva and returns the design data.

**Endpoint:** `wp_ajax_canva_create_design`

**Method:** POST

**Parameters:**
- `action`: `canva_create_design`
- `nonce`: WordPress nonce for security
- `design_type`: Type of design to create
- `title`: Title for the new design

**Request Example:**
```javascript
jQuery.ajax({
    url: canvaIntegration.ajaxurl,
    type: 'POST',
    data: {
        action: 'canva_create_design',
        nonce: canvaIntegration.nonce,
        design_type: 'presentation',
        title: 'My New Presentation'
    },
    success: function(response) {
        const data = JSON.parse(response);
        console.log('Design created:', data);
    }
});
```

**Response:**
```json
{
    "id": "design_id_123",
    "title": "My New Presentation",
    "design_type": "presentation",
    "edit_url": "https://www.canva.com/design/design_id_123/edit",
    "created_at": "2024-01-01T12:00:00Z"
}
```

### Get User Designs

Retrieves all designs for the current user.

**Endpoint:** `wp_ajax_canva_get_designs`

**Method:** POST

**Parameters:**
- `action`: `canva_get_designs`
- `nonce`: WordPress nonce for security

**Request Example:**
```javascript
jQuery.ajax({
    url: canvaIntegration.ajaxurl,
    type: 'POST',
    data: {
        action: 'canva_get_designs',
        nonce: canvaIntegration.nonce
    },
    success: function(response) {
        const data = JSON.parse(response);
        console.log('User designs:', data.designs);
    }
});
```

**Response:**
```json
{
    "designs": [
        {
            "id": "design_id_123",
            "title": "My Presentation",
            "design_type": "presentation",
            "thumbnail": {
                "url": "https://example.com/thumbnail.jpg"
            },
            "created_at": "2024-01-01T12:00:00Z",
            "updated_at": "2024-01-01T13:00:00Z"
        }
    ]
}
```

## JavaScript API

### CanvaApp Object

The main JavaScript object that handles all Canva integration functionality.

#### Methods

##### `init()`
Initializes the Canva application.

```javascript
CanvaApp.init();
```

##### `createNewDesign(event)`
Creates a new design with user input.

```javascript
CanvaApp.createNewDesign(event);
```

##### `loadUserDesigns(event)`
Loads and displays user designs.

```javascript
CanvaApp.loadUserDesigns(event);
```

##### `loadDesignInEditor(designData)`
Loads a specific design in the editor iframe.

```javascript
CanvaApp.loadDesignInEditor({
    id: 'design_id_123',
    edit_url: 'https://www.canva.com/design/design_id_123/edit'
});
```

##### `showNotification(message, type)`
Displays a notification to the user.

```javascript
CanvaApp.showNotification('Design saved successfully!', 'success');
CanvaApp.showNotification('Error occurred', 'error');
```

### Global Variables

The plugin provides several global variables for JavaScript integration:

```javascript
// Available via wp_localize_script
canvaIntegration = {
    ajaxurl: '/wp-admin/admin-ajax.php',
    nonce: 'security_nonce_here',
    api_key: 'canva_api_key',
    base_url: 'https://yoursite.com/canva-editor/',
    cloudflare_domain: 'oneseco.com'
};
```

## Cloudflare Worker API

### Proxy Endpoints

The Cloudflare Worker provides API proxying for Canva requests.

#### Base URL
```
https://yoursite.com/canva-api/
```

#### Authentication
All requests require the `X-Canva-API-Key` header:

```javascript
headers: {
    'X-Canva-API-Key': 'your_api_key_here',
    'Content-Type': 'application/json'
}
```

#### Available Endpoints

##### Get Designs
```
GET /canva-api/designs
```

##### Create Design
```
POST /canva-api/designs
Content-Type: application/json

{
    "design_type": "presentation",
    "title": "My Design"
}
```

##### Get Design Details
```
GET /canva-api/designs/{design_id}
```

### Security Features

The Cloudflare Worker automatically adds security headers:

```javascript
{
    'X-Frame-Options': 'SAMEORIGIN',
    'X-Content-Type-Options': 'nosniff',
    'X-XSS-Protection': '1; mode=block',
    'Referrer-Policy': 'strict-origin-when-cross-origin',
    'Strict-Transport-Security': 'max-age=31536000; includeSubDomains; preload'
}
```

## PHP Hooks and Filters

### Actions

#### `canva_before_editor_render`
Fired before the Canva editor is rendered.

```php
add_action('canva_before_editor_render', function($user_id) {
    // Custom logic before editor renders
    error_log("User $user_id is accessing Canva editor");
});
```

#### `canva_after_design_created`
Fired after a design is successfully created.

```php
add_action('canva_after_design_created', function($design_data, $user_id) {
    // Custom logic after design creation
    // Log, notify, or process the new design
}, 10, 2);
```

### Filters

#### `canva_api_request_args`
Modify API request arguments before sending to Canva.

```php
add_filter('canva_api_request_args', function($args, $endpoint) {
    // Modify request args
    $args['timeout'] = 30;
    return $args;
}, 10, 2);
```

#### `canva_editor_config`
Modify editor configuration before rendering.

```php
add_filter('canva_editor_config', function($config) {
    $config['theme'] = 'dark';
    $config['sidebar_width'] = '300px';
    return $config;
});
```

#### `canva_design_types`
Add or modify available design types.

```php
add_filter('canva_design_types', function($types) {
    $types['custom_type'] = 'Custom Design';
    return $types;
});
```

## Shortcode Parameters

### `[canva_editor]`

**Available Parameters:**

| Parameter | Type | Default | Description |
|-----------|------|---------|-------------|
| `width` | string | `100%` | Editor width (CSS value) |
| `height` | string | `600px` | Editor height (CSS value) |
| `design_type` | string | `presentation` | Default design type |
| `show_toolbar` | boolean | `true` | Show/hide toolbar |
| `show_sidebar` | boolean | `true` | Show/hide sidebar |
| `theme` | string | `light` | Editor theme (light/dark) |

**Examples:**

```php
// Basic usage
[canva_editor]

// Custom dimensions
[canva_editor width="800px" height="500px"]

// Specific design type
[canva_editor design_type="poster" height="700px"]

// Minimal interface
[canva_editor show_toolbar="false" show_sidebar="false"]

// Dark theme
[canva_editor theme="dark" width="100%" height="800px"]
```

## Error Handling

### JavaScript Error Handling

```javascript
// Standard error handling pattern
try {
    CanvaApp.createNewDesign();
} catch (error) {
    CanvaApp.showNotification('An error occurred: ' + error.message, 'error');
    console.error('Canva Error:', error);
}

// AJAX error handling
jQuery.ajax({
    url: canvaIntegration.ajaxurl,
    type: 'POST',
    data: requestData,
    success: function(response) {
        try {
            const data = JSON.parse(response);
            if (data.error) {
                throw new Error(data.error);
            }
            // Process success
        } catch (e) {
            CanvaApp.showError(e.message);
        }
    },
    error: function(xhr, status, error) {
        CanvaApp.showError('Network error: ' + error);
    }
});
```

### PHP Error Handling

```php
// API request error handling
$response = wp_remote_post($this->canva_api_url . 'designs', $args);

if (is_wp_error($response)) {
    error_log('Canva API Error: ' . $response->get_error_message());
    wp_die(json_encode(['error' => 'API request failed']));
}

$response_code = wp_remote_retrieve_response_code($response);
if ($response_code !== 200) {
    error_log('Canva API HTTP Error: ' . $response_code);
    wp_die(json_encode(['error' => 'API returned error: ' . $response_code]));
}
```

### Common Error Codes

| Code | Description | Solution |
|------|-------------|----------|
| `401` | Unauthorized | Check API key validity |
| `403` | Forbidden | Verify API permissions |
| `404` | Not Found | Check endpoint URL |
| `429` | Rate Limited | Implement retry logic |
| `500` | Server Error | Check Canva API status |

## Rate Limiting

### Client-Side Rate Limiting

```javascript
// Implement client-side rate limiting
const rateLimiter = {
    requests: [],
    maxRequests: 10,
    timeWindow: 60000, // 1 minute
    
    canMakeRequest: function() {
        const now = Date.now();
        this.requests = this.requests.filter(time => now - time < this.timeWindow);
        return this.requests.length < this.maxRequests;
    },
    
    recordRequest: function() {
        this.requests.push(Date.now());
    }
};

// Use before making API calls
if (rateLimiter.canMakeRequest()) {
    rateLimiter.recordRequest();
    // Make API call
} else {
    CanvaApp.showError('Rate limit exceeded. Please wait before making more requests.');
}
```

### Server-Side Rate Limiting

```php
// WordPress transient-based rate limiting
function canva_check_rate_limit($user_id) {
    $transient_key = 'canva_rate_limit_' . $user_id;
    $requests = get_transient($transient_key) ?: [];
    
    $current_time = time();
    $requests = array_filter($requests, function($time) use ($current_time) {
        return $current_time - $time < 3600; // 1 hour window
    });
    
    if (count($requests) >= 100) { // 100 requests per hour
        return false;
    }
    
    $requests[] = $current_time;
    set_transient($transient_key, $requests, 3600);
    
    return true;
}
```

## Authentication

### WordPress User Authentication

The plugin uses WordPress's built-in authentication system:

```php
// Check if user is logged in
if (!is_user_logged_in()) {
    wp_die(json_encode(['error' => 'Authentication required']));
}

// Get current user
$current_user = wp_get_current_user();
$user_id = $current_user->ID;
```

### Replit Authentication Integration

```javascript
// Replit auth integration
if (window.ReplitAuth) {
    ReplitAuth.authenticate().then(user => {
        // User authenticated via Replit
        canvaIntegration.replit_user = user;
        CanvaApp.init();
    }).catch(error => {
        console.error('Replit auth failed:', error);
    });
}
```

This API documentation provides comprehensive information for developers working with the Canva Integration plugin. For additional examples and use cases, refer to the source code and implementation examples.
