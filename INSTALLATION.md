# Installation Guide

This guide provides step-by-step instructions for installing and configuring the Canva Integration plugin for WordPress.

## System Requirements

### Minimum Requirements
- WordPress 5.0 or higher
- PHP 7.4 or higher
- SQLite support (via WordPress SQLite plugin) OR MySQL 5.6+
- SSL certificate (recommended for production)

### Recommended Requirements (Replit)
- WordPress 5.9 or higher
- PHP 8.2 (installed)
- SQLite database (configured)
- Cloudflare account for optimization (optional)

## Pre-Installation Setup

### 1. Canva Developer Account

1. **Create Developer Account**
   - Visit [https://developers.canva.com/](https://developers.canva.com/)
   - Sign up or log in with your Canva account
   - Complete the developer verification process

2. **Create New App**
   - Navigate to "My Apps" in the developer dashboard
   - Click "Create App"
   - Fill in your app details:
     - App name: Your WordPress site name
     - Description: Brief description of your integration
     - App type: Server-side integration
   - Note down your API key and App ID

3. **Configure App Settings**
   - Set redirect URLs (if needed)
   - Configure scopes and permissions
   - Enable required API endpoints

### 2. Cloudflare Setup (Optional but Recommended)

1. **Domain Configuration**
   - Add your domain to Cloudflare
   - Update nameservers to Cloudflare's
   - Configure DNS records as needed

2. **Worker Setup**
   - Navigate to Workers & Pages in Cloudflare dashboard
   - Create a new Worker
   - Copy the provided `cloudflare-worker.js` code
   - Configure routing for your domain

## Plugin Installation

### Method 1: Manual Installation

1. **Download Plugin Files**
   - Download or clone the plugin files
   - Ensure all files are present in the plugin directory

2. **Upload to WordPress**
   ```bash
   # Via FTP or file manager
   wp-content/plugins/canva-integration/
   ```

3. **Set File Permissions**
   ```bash
   # Set proper permissions
   chmod 755 wp-content/plugins/canva-integration/
   chmod 644 wp-content/plugins/canva-integration/*.php
   chmod 644 wp-content/plugins/canva-integration/assets/*
   ```

### Method 2: WordPress Admin Upload

1. **Prepare Plugin Archive**
   - Create a ZIP file of the `canva-integration` folder
   - Include all files and subdirectories

2. **Upload via WordPress Admin**
   - Go to Plugins → Add New
   - Click "Upload Plugin"
   - Select your ZIP file
   - Click "Install Now"

## Plugin Activation

1. **Activate Plugin**
   - Go to Plugins → Installed Plugins
   - Find "Canva Integration"
   - Click "Activate"

2. **Verify Activation**
   - Check for any error messages
   - Ensure plugin appears in active plugins list
   - Look for new "Canva Settings" menu item

## Initial Configuration

### 1. Basic Settings

1. **Access Settings**
   - Navigate to Settings → Canva Settings in WordPress admin
   - You should see the configuration page

2. **Configure API Key**
   ```
   Canva API Key: [Your API key from Canva Developer Portal]
   Team ID: [Optional - your Canva team ID]
   ```

3. **Save Settings**
   - Click "Save Changes"
   - Verify success message appears

### 2. Test Basic Functionality

1. **Test Shortcode**
   - Create a new page or post
   - Add the shortcode: `[canva_editor]`
   - Preview the page
   - Verify the editor interface loads

2. **Test Full Studio**
   - Visit `yoursite.com/canva-editor/`
   - Verify the full studio interface loads
   - Test creating a new design

## Advanced Configuration

### 1. Cloudflare Worker Deployment

1. **Worker Script Setup**
   ```javascript
   // Copy the entire cloudflare-worker.js content
   // Paste into Cloudflare Workers editor
   ```

2. **Route Configuration**
   ```
   Route: yoursite.com/canva-api/*
   Zone: yoursite.com
   ```

3. **Environment Variables**
   ```
   CANVA_API_KEY: Your Canva API key
   ALLOWED_ORIGINS: yoursite.com
   ```

### 2. WordPress Must-Use Plugin

1. **Install MU Plugin**
   - Copy `cloudflare-config.php` to `wp-content/mu-plugins/`
   - This ensures Cloudflare integration is always active

2. **Configure Settings**
   ```php
   // Update configuration in cloudflare-config.php
   define('CLOUDFLARE_ZONE_ID', 'your-zone-id');
   define('CLOUDFLARE_API_TOKEN', 'your-api-token');
   ```

### 3. Security Configuration

1. **Set File Permissions**
   ```bash
   # Plugin files
   find wp-content/plugins/canva-integration/ -type f -exec chmod 644 {} \;
   find wp-content/plugins/canva-integration/ -type d -exec chmod 755 {} \;
   
   # Configuration files
   chmod 600 wp-config.php
   ```

2. **Configure WordPress Security**
   ```php
   // Add to wp-config.php
   define('DISALLOW_FILE_EDIT', true);
   define('WP_DEBUG', false); // Set to true for development
   ```

## Verification Steps

### 1. Plugin Functionality

1. **Check Admin Interface**
   - Settings page loads without errors
   - API key can be saved successfully
   - No PHP errors in debug log

2. **Test Frontend**
   - Shortcode renders properly
   - Full studio page loads
   - JavaScript files load without errors

3. **Test API Integration**
   - Create a test design
   - Verify API calls work
   - Check browser network tab for errors

### 2. Cloudflare Integration

1. **Worker Functionality**
   - API proxy requests work
   - Security headers are applied
   - Rate limiting functions properly

2. **Performance**
   - Static assets are cached
   - Page load times are optimized
   - CDN distribution works

## Troubleshooting Installation

### Common Issues

1. **Plugin Won't Activate**
   ```
   Possible Causes:
   - PHP version incompatibility
   - Missing WordPress functions
   - File permission issues
   
   Solutions:
   - Check PHP version (7.4+ required)
   - Verify WordPress version (5.0+ required)
   - Fix file permissions
   ```

2. **API Key Not Working**
   ```
   Possible Causes:
   - Incorrect API key
   - API key permissions
   - Cloudflare blocking requests
   
   Solutions:
   - Verify API key in Canva dashboard
   - Check API permissions and scopes
   - Whitelist Cloudflare IPs
   ```

3. **Editor Not Loading**
   ```
   Possible Causes:
   - JavaScript errors
   - CORS issues
   - Missing dependencies
   
   Solutions:
   - Check browser console
   - Configure CORS headers
   - Verify all files are uploaded
   ```

### Debug Mode

Enable debug mode for troubleshooting:

```php
// Add to wp-config.php
define('WP_DEBUG', true);
define('WP_DEBUG_LOG', true);
define('WP_DEBUG_DISPLAY', false);
```

Check logs in `/wp-content/debug.log`

## Post-Installation

### 1. Create First Design

1. **Test Basic Functionality**
   - Go to a page with the Canva editor
   - Create a simple design
   - Save and verify it appears in your designs

2. **Test Advanced Features**
   - Try different design types
   - Test upload functionality
   - Verify responsive design

### 2. User Training

1. **Create Documentation**
   - Document workflow for your users
   - Create video tutorials if needed
   - Set up user access controls

2. **Test User Experience**
   - Have users test the interface
   - Gather feedback for improvements
   - Document any user-specific issues

## Support

If you encounter issues during installation:

1. Check the troubleshooting section
2. Review WordPress and PHP error logs
3. Verify all requirements are met
4. Test with minimal plugin configuration
5. Contact support with specific error messages

Remember to always test installations on a staging environment before deploying to production.
