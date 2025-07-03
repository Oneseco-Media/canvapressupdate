
# WordPress Canva Integration with Cloudflare & Replit Auth

A comprehensive WordPress setup with Canva design platform integration, enhanced with Cloudflare security and Replit authentication.

## Features

- **WordPress Core**: Full WordPress installation with admin panel
- **Canva Integration**: Direct integration with Canva design platform
  - Import WordPress content into Canva designs
  - Export Canva designs back to WordPress
  - Seamless iframe embedding for Canva access
  - Bridge API for real-time communication
- **Cloudflare Integration**: Enhanced security and performance
  - Rate limiting for admin areas
  - Static asset caching
  - Security headers
  - Iframe policies for Canva integration
- **Replit Authentication**: Seamless auth integration
  - User session management
  - Secure token handling
- **Design Management**: Built-in design storage and retrieval system

## Quick Start

1. **Access WordPress Admin**:
   ```
   https://your-repl-url/wp-admin/
   ```

2. **Configure Database**: Visit setup page if not already configured:
   ```
   https://your-repl-url/wp-admin/setup-config.php
   ```

3. **Access Canva Integration**:
   - Navigate to "Canva Designer" in WordPress admin
   - Use the "Access from Canva" page for iframe URLs

## Canva Integration Usage

### From WordPress Admin
1. Go to **Canva Designer** in the admin menu
2. Create new designs using the built-in editor
3. Import existing Canva designs
4. Manage your design library

### From Canva Platform
1. Get access URLs from **Canva Integration > Access from Canva**
2. Use the iframe URL in Canva apps
3. Use webhook endpoints for real-time sync
4. Use API endpoints to fetch WordPress content

### Available Endpoints

- **Direct Access**: `/?canva_access=1&token=NONCE`
- **Webhook**: `/wp-admin/admin-ajax.php?action=canva_webhook`
- **Content API**: `/wp-admin/admin-ajax.php?action=get_wp_content`

## Project Structure

```
├── wp-content/
│   ├── plugins/
│   │   ├── canva-integration/          # Main Canva plugin
│   │   └── cloudflare-replit-integration/  # Auth & security plugin
│   ├── mu-plugins/
│   │   └── cloudflare-config.php       # Cloudflare configuration
│   └── themes/                         # WordPress themes
├── cloudflare-worker.js                # Cloudflare Worker script
└── docs/                              # Documentation files
```

## Configuration

### Environment Variables
Set these in your Replit environment:
- `REPLIT_USER_ID`: Current user ID
- `REPLIT_USER_NAME`: Current user display name
- Database credentials in `wp-config.php`

### Cloudflare Setup
1. Deploy the `cloudflare-worker.js` to your Cloudflare Workers
2. Configure your domain DNS settings
3. Enable appropriate security policies

### Canva App Configuration
1. Register your WordPress site as a Canva app
2. Use the provided iframe and webhook URLs
3. Configure OAuth if needed for advanced features

## API Reference

### Content API
Fetch WordPress content for use in Canva:

```javascript
// Get recent posts
GET /wp-admin/admin-ajax.php?action=get_wp_content&type=posts&limit=10

// Get media files
GET /wp-admin/admin-ajax.php?action=get_wp_content&type=media&limit=20

// Search content
GET /wp-admin/admin-ajax.php?action=get_wp_content&type=posts&search=example
```

### Webhook Events
Send design data from Canva to WordPress:

```javascript
POST /wp-admin/admin-ajax.php?action=canva_webhook
{
  "event_type": "design_created",
  "user_id": "user123",
  "design_data": {...}
}
```

## Development

### Adding New Features
1. Extend the `CanvaIntegration` class in `wp-content/plugins/canva-integration/canva-integration.php`
2. Add new JavaScript functionality in `canva-app.js`
3. Update the bridge script in `canva-access-bridge.js`

### Database Schema
The plugin creates a `wp_canva_designs` table to store design data with the following structure:
- `id`: Auto-increment primary key
- `design_id`: Unique design identifier
- `user_id`: WordPress user ID
- `title`: Design title
- `template`: Design template type
- `design_data`: JSON design data
- `created_at` / `updated_at`: Timestamps

## Security

- All AJAX requests use WordPress nonces
- Cloudflare Worker provides additional security layers
- Rate limiting on admin pages
- Proper iframe security for Canva integration
- Replit authentication integration

## Support

For issues and feature requests:
1. Check the documentation in the `/docs` folder
2. Review the plugin code for implementation details
3. Test API endpoints using the provided examples

## License

This project follows WordPress GPL licensing.
