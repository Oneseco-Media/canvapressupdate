
# Canva Integration for WordPress

A comprehensive WordPress plugin that integrates Canva's design tools directly into your WordPress site, optimized for Cloudflare infrastructure and featuring Replit authentication support.

## Features

- **Full Canva Editor Integration** - Embed Canva's powerful design tools directly in WordPress
- **Multiple Design Types** - Support for presentations, posters, social media graphics, logos, business cards, and flyers
- **User Design Management** - Save, load, and manage designs within WordPress
- **Cloudflare Optimization** - Leverages Cloudflare Workers for enhanced performance and security
- **Replit Authentication** - Seamless integration with Replit auth system
- **Responsive Design** - Mobile-friendly interface that works across all devices
- **WordPress Integration** - Native WordPress admin interface and shortcode support

## Quick Start

1. **Configure Canva API**
   - Go to [Canva Developer Portal](https://developers.canva.com/)
   - Create a new app and obtain your API key
   - Navigate to WordPress Admin → Settings → Canva Settings
   - Enter your API key and team ID (optional)

2. **Use the Editor**
   - Add `[canva_editor]` shortcode to any page or post
   - Or visit `/canva-editor/` for the full studio experience

3. **Configure Cloudflare**
   - Deploy the included Cloudflare Worker script
   - Update your domain DNS settings as needed

## Installation

### Prerequisites

- WordPress 5.0 or higher
- PHP 7.4 or higher
- Canva Developer Account
- Cloudflare Account (optional but recommended)

### Plugin Installation

1. Upload the `canva-integration` folder to `/wp-content/plugins/`
2. Activate the plugin through the WordPress admin
3. Configure your Canva API key in Settings → Canva Settings

### Cloudflare Worker Setup

1. Copy the `cloudflare-worker.js` script to your Cloudflare Workers
2. Configure the worker routes to handle `/canva-api/*` requests
3. Set up environment variables for enhanced security

## Configuration

### Canva API Setup

1. **Get API Key**
   - Visit [Canva Developer Portal](https://developers.canva.com/)
   - Create a new application
   - Note down your API key

2. **WordPress Configuration**
   - Navigate to Settings → Canva Settings
   - Enter your Canva API key
   - Optionally add your Team ID for team-specific designs

### Cloudflare Configuration

The plugin includes Cloudflare Worker integration for:
- API request proxying
- Enhanced security headers
- Rate limiting
- Static asset optimization

### DNS Configuration

Based on your `oneseco.com` domain, ensure proper DNS configuration:
- Main domain: `oneseco.com`
- Cloudflare nameservers: `algin.ns.cloudflare.com`, `celine.ns.cloudflare.com`
- Proxy status: Enabled for optimal performance

## Usage

### Shortcode Usage

Basic shortcode:
```
[canva_editor]
```

With parameters:
```
[canva_editor width="100%" height="600px" design_type="presentation"]
```

### Full Studio Mode

Visit `yoursite.com/canva-editor/` for the complete design studio experience with:
- Full-screen editor
- Design type selection
- Recent designs sidebar
- User management

### API Integration

The plugin provides AJAX endpoints for:
- Creating new designs
- Loading user designs
- Managing design templates

## File Structure

```
wp-content/plugins/canva-integration/
├── canva-integration.php      # Main plugin file
├── assets/
│   ├── canva-app.js          # Frontend JavaScript
│   └── canva-style.css       # Plugin styles
└── readme.txt               # WordPress plugin readme

wp-content/mu-plugins/
└── cloudflare-config.php     # Cloudflare configuration

cloudflare-worker.js          # Cloudflare Worker script
```

## Security Features

- **Rate Limiting** - Protects against API abuse
- **CORS Headers** - Proper cross-origin request handling
- **Security Headers** - X-Frame-Options, CSP, and more
- **Input Sanitization** - All user inputs are properly sanitized
- **Nonce Verification** - CSRF protection for all AJAX requests

## Troubleshooting

### Common Issues

1. **API Key Not Working**
   - Verify API key is correct in Canva Developer Portal
   - Check API key permissions and rate limits
   - Ensure proper WordPress configuration

2. **Editor Not Loading**
   - Check browser console for JavaScript errors
   - Verify Cloudflare Worker is properly configured
   - Ensure CORS headers are set correctly

3. **Designs Not Saving**
   - Verify Canva API permissions
   - Check user authentication status
   - Review error logs for API failures

### Debug Mode

Enable WordPress debug mode to see detailed error messages:
```php
define('WP_DEBUG', true);
define('WP_DEBUG_LOG', true);
```

## Development

### Local Development

1. Set up WordPress locally or on Replit
2. Install the plugin in development mode
3. Configure environment variables for API keys
4. Use browser developer tools for debugging

### Contributing

1. Fork the repository
2. Create a feature branch
3. Make your changes
4. Test thoroughly
5. Submit a pull request

## Support

For support and questions:
- Check the troubleshooting section
- Review Canva API documentation
- Contact plugin developer

## License

This plugin is licensed under GPL v2 or later.

## Changelog

### Version 1.0
- Initial release
- Full Canva editor integration
- WordPress admin interface
- Cloudflare optimization
- Replit authentication support
- Responsive design implementation
