
# API Documentation

## Overview

This document describes the REST API endpoints and JavaScript integration methods for the WordPress-Canva integration system.

## Authentication

All API requests require proper WordPress authentication. The system supports:
- WordPress session cookies
- Replit user authentication
- Nonce verification for AJAX requests

### Getting a Nonce
```javascript
// Nonce is automatically provided in localized script
const nonce = canva_ajax.nonce;
```

## WordPress Content API

### Get Content Endpoint

**Endpoint**: `GET /wp-admin/admin-ajax.php?action=get_wp_content`

Retrieve WordPress content for use in Canva designs.

#### Parameters

| Parameter | Type | Default | Description |
|-----------|------|---------|-------------|
| `type` | string | `posts` | Content type: `posts`, `pages`, `media`, `users` |
| `limit` | integer | `10` | Number of items to retrieve (max 50) |
| `search` | string | - | Search term to filter content |
| `post_id` | integer | - | Specific post/page ID to retrieve |

#### Examples

```javascript
// Get recent posts
fetch('/wp-admin/admin-ajax.php?action=get_wp_content&type=posts&limit=10')
  .then(response => response.json())
  .then(data => {
    if (data.success) {
      console.log('Posts:', data.data);
    }
  });

// Get media files
fetch('/wp-admin/admin-ajax.php?action=get_wp_content&type=media&limit=20')
  .then(response => response.json())
  .then(data => {
    if (data.success) {
      console.log('Media:', data.data);
    }
  });

// Search for specific content
fetch('/wp-admin/admin-ajax.php?action=get_wp_content&type=posts&search=example&limit=5')
  .then(response => response.json())
  .then(data => {
    if (data.success) {
      console.log('Search results:', data.data);
    }
  });

// Get specific post
fetch('/wp-admin/admin-ajax.php?action=get_wp_content&type=posts&post_id=123')
  .then(response => response.json())
  .then(data => {
    if (data.success) {
      console.log('Post:', data.data[0]);
    }
  });
```

#### Response Format

**Posts Response:**
```json
{
  "success": true,
  "data": [
    {
      "ID": 123,
      "post_title": "Sample Post",
      "post_content": "Post content here...",
      "post_excerpt": "Brief excerpt...",
      "post_date": "2024-01-01 12:00:00",
      "permalink": "https://example.com/sample-post/",
      "featured_image": "https://example.com/wp-content/uploads/image.jpg"
    }
  ]
}
```

**Media Response:**
```json
{
  "success": true,
  "data": [
    {
      "ID": 456,
      "post_title": "Image Title",
      "url": "https://example.com/wp-content/uploads/image.jpg",
      "thumbnail": "https://example.com/wp-content/uploads/image-150x150.jpg",
      "medium": "https://example.com/wp-content/uploads/image-300x300.jpg",
      "mime_type": "image/jpeg"
    }
  ]
}
```

## Authentication API

### Canva Auth Endpoint

**Endpoint**: `POST /wp-admin/admin-ajax.php?action=canva_auth`

Authenticate user for Canva integration.

#### Parameters

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| `nonce` | string | Yes | WordPress security nonce |

#### Example

```javascript
fetch('/wp-admin/admin-ajax.php?action=canva_auth', {
  method: 'POST',
  headers: {
    'Content-Type': 'application/x-www-form-urlencoded',
  },
  body: `nonce=${canva_ajax.nonce}`
})
.then(response => response.json())
.then(data => {
  if (data.success) {
    console.log('User authenticated:', data.data);
  }
});
```

#### Response Format

```json
{
  "success": true,
  "data": {
    "user_id": "123",
    "user_name": "John Doe",
    "message": "Authenticated successfully"
  }
}
```

## Design Management API

### Create Design

**Endpoint**: `POST /wp-admin/admin-ajax.php?action=canva_create_design`

Create a new design in the system.

#### Parameters

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| `nonce` | string | Yes | WordPress security nonce |
| `title` | string | No | Design title (default: "Untitled Design") |
| `template` | string | No | Design template (default: "blank") |

#### Example

```javascript
const formData = new FormData();
formData.append('action', 'canva_create_design');
formData.append('nonce', canva_ajax.nonce);
formData.append('title', 'My New Design');
formData.append('template', 'blog-post');

fetch('/wp-admin/admin-ajax.php', {
  method: 'POST',
  body: formData
})
.then(response => response.json())
.then(data => {
  if (data.success) {
    console.log('Design created:', data.data);
  }
});
```

### Save Design

**Endpoint**: `POST /wp-admin/admin-ajax.php?action=canva_save_design`

Save design data to the database.

#### Parameters

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| `nonce` | string | Yes | WordPress security nonce |
| `design_id` | string | Yes | Unique design identifier |
| `design_data` | string | Yes | JSON string of design data |
| `title` | string | No | Design title |

#### Example

```javascript
const designData = {
  elements: [
    { type: 'text', content: 'Hello World', x: 100, y: 100 },
    { type: 'image', src: 'image.jpg', x: 200, y: 200 }
  ],
  canvas: { width: 800, height: 600 }
};

const formData = new FormData();
formData.append('action', 'canva_save_design');
formData.append('nonce', canva_ajax.nonce);
formData.append('design_id', 'design-123');
formData.append('design_data', JSON.stringify(designData));
formData.append('title', 'Updated Design');

fetch('/wp-admin/admin-ajax.php', {
  method: 'POST',
  body: formData
})
.then(response => response.json())
.then(data => {
  if (data.success) {
    console.log('Design saved:', data.data);
  }
});
```

## Webhook API

### Canva Webhook

**Endpoint**: `POST /wp-admin/admin-ajax.php?action=canva_webhook`

Receive webhook events from Canva platform.

#### Supported Event Types

- `design_created`: New design created in Canva
- `design_updated`: Existing design modified
- `export_request`: Design export requested

#### Example Webhook Payload

```json
{
  "event_type": "design_created",
  "user_id": "user123",
  "design_data": {
    "title": "New Design from Canva",
    "design_id": "canva-design-456",
    "elements": [...],
    "metadata": {...}
  }
}
```

#### Example Usage

```javascript
// From Canva app
fetch('/wp-admin/admin-ajax.php?action=canva_webhook', {
  method: 'POST',
  headers: {
    'Content-Type': 'application/json',
  },
  body: JSON.stringify({
    event_type: 'design_created',
    user_id: 'current-user-id',
    design_data: {
      title: 'Design from Canva',
      elements: designElements,
      canvas: canvasData
    }
  })
})
.then(response => response.json())
.then(data => {
  if (data.success) {
    console.log('Webhook processed:', data.data);
  }
});
```

## WordPress Access API

### Direct Access URL

**URL Pattern**: `/?canva_access=1&token={nonce}`

Provides direct access to WordPress content from within Canva iframe.

#### Parameters

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| `canva_access` | string | Yes | Must be "1" |
| `token` | string | Yes | Valid WordPress nonce |

#### Example

```javascript
// Generate access URL
const accessUrl = `${siteUrl}/?canva_access=1&token=${accessToken}`;

// Use in iframe
const iframe = document.createElement('iframe');
iframe.src = accessUrl;
iframe.style.width = '100%';
iframe.style.height = '600px';
document.body.appendChild(iframe);
```

## Canva Bridge JavaScript API

### CanvaWordPressBridge Class

The bridge facilitates communication between WordPress and Canva applications.

#### Initialization

```javascript
const bridge = new CanvaWordPressBridge({
  wpSiteUrl: 'https://your-site.com',
  apiEndpoint: '/wp-admin/admin-ajax.php',
  webhookEndpoint: '/wp-admin/admin-ajax.php?action=canva_webhook',
  accessToken: 'your-access-token'
});
```

#### Methods

**Import WordPress Post:**
```javascript
bridge.importWordPressPost(postId)
  .then(result => console.log('Post imported:', result))
  .catch(error => console.error('Import failed:', error));
```

**Import WordPress Media:**
```javascript
bridge.importWordPressMedia(mediaId)
  .then(result => console.log('Media imported:', result))
  .catch(error => console.error('Import failed:', error));
```

**Send Design to WordPress:**
```javascript
const designData = {
  title: 'My Design',
  elements: [...],
  canvas: {...}
};

bridge.sendDesignToWordPress(designData)
  .then(result => console.log('Design sent:', result))
  .catch(error => console.error('Send failed:', error));
```

**Export to WordPress:**
```javascript
bridge.exportToWordPress({
  post_title: 'Design Export',
  post_status: 'draft'
})
.then(result => console.log('Exported:', result))
.catch(error => console.error('Export failed:', error));
```

#### Event Handling

```javascript
// Listen for WordPress content messages
window.addEventListener('message', (event) => {
  if (event.data.type === 'wordpress_content') {
    const { contentType, contentId } = event.data;
    
    if (contentType === 'post') {
      bridge.importWordPressPost(contentId);
    } else if (contentType === 'media') {
      bridge.importWordPressMedia(contentId);
    }
  }
});
```

## Error Handling

### Common Error Responses

**Authentication Error:**
```json
{
  "success": false,
  "data": "Authentication required"
}
```

**Invalid Parameters:**
```json
{
  "success": false,
  "data": "Missing required parameter: design_id"
}
```

**Database Error:**
```json
{
  "success": false,
  "data": "Failed to save design to database"
}
```

### Error Handling Best Practices

```javascript
async function handleApiRequest(url, options) {
  try {
    const response = await fetch(url, options);
    const data = await response.json();
    
    if (!data.success) {
      throw new Error(data.data || 'API request failed');
    }
    
    return data.data;
  } catch (error) {
    console.error('API Error:', error.message);
    throw error;
  }
}
```

## Rate Limiting

The Cloudflare Worker implements rate limiting for admin endpoints:
- **Admin pages**: 10 requests per minute per IP
- **API endpoints**: 100 requests per minute per IP
- **Webhook endpoints**: 50 requests per minute per IP

## Security Considerations

1. **Nonce Verification**: All AJAX requests must include valid nonces
2. **User Authentication**: Verify user permissions before processing requests
3. **Input Sanitization**: All input data is sanitized and validated
4. **CORS Headers**: Appropriate CORS headers for Canva integration
5. **Iframe Security**: Secure iframe policies for cross-origin communication

## Testing the API

### Using cURL

```bash
# Test content API
curl -X GET "https://your-site.com/wp-admin/admin-ajax.php?action=get_wp_content&type=posts&limit=5"

# Test webhook (requires authentication)
curl -X POST "https://your-site.com/wp-admin/admin-ajax.php?action=canva_webhook" \
  -H "Content-Type: application/json" \
  -d '{"event_type":"design_created","user_id":"test","design_data":{"title":"Test"}}'
```

### Using JavaScript Console

```javascript
// Test from WordPress admin
fetch('/wp-admin/admin-ajax.php?action=get_wp_content&type=posts&limit=3')
  .then(r => r.json())
  .then(console.log);

// Test authentication
fetch('/wp-admin/admin-ajax.php?action=canva_auth', {
  method: 'POST',
  headers: {'Content-Type': 'application/x-www-form-urlencoded'},
  body: `nonce=${canva_ajax.nonce}`
})
.then(r => r.json())
.then(console.log);
```

This API documentation provides comprehensive coverage of all available endpoints and integration methods for the WordPress-Canva integration system.
