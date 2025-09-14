
# Installation Guide

## Prerequisites

- Replit account and workspace
- Domain configured with Cloudflare (optional but recommended)
- Basic understanding of WordPress administration

## Step 1: Initial WordPress Setup

### Database Configuration
1. Access your Repl and navigate to the WordPress setup:
   ```
   https://your-repl-url/wp-admin/setup-config.php
   ```

2. Enter your database credentials:
   - **Database Name**: Your database name
   - **Username**: Database username
   - **Password**: Database password
   - **Database Host**: Database server host
   - **Table Prefix**: `wp_` (default)

3. Complete the WordPress installation by creating an admin user

### Environment Variables
Set up the following environment variables in your Replit project:

```bash
# Replit Authentication
REPLIT_USER_ID=your_user_id
REPLIT_USER_NAME=your_display_name

# WordPress Configuration (in wp-config.php)
DB_NAME=your_database_name
DB_USER=your_database_user
DB_PASSWORD=your_database_password
DB_HOST=your_database_host
```

## Step 2: Plugin Installation

The required plugins are already included in this project:

### Canva Integration Plugin
Location: `wp-content/plugins/canva-integration/`

**Features:**
- Design editor interface
- WordPress-Canva bridge
- Design storage and management
- API endpoints for content access

### Cloudflare-Replit Integration Plugin
Location: `wp-content/plugins/cloudflare-replit-integration/`

**Features:**
- Replit authentication
- Cloudflare security integration
- Enhanced user management

### Must-Use Plugin
Location: `wp-content/mu-plugins/cloudflare-config.php`

**Features:**
- Automatic Cloudflare configuration
- Security headers
- Performance optimizations

## Step 3: Plugin Activation

1. Access WordPress Admin: `https://your-repl-url/wp-admin/`
2. Navigate to **Plugins > Installed Plugins**
3. Activate the following plugins:
   - **Canva Integration**
   - **Cloudflare Replit Integration**

Note: Must-use plugins are automatically activated.

## Step 4: Database Setup

The Canva Integration plugin automatically creates required database tables upon activation:

```sql
-- Table: wp_canva_designs
CREATE TABLE wp_canva_designs (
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
);
```

## Step 5: Cloudflare Worker Setup (Optional)

If you have a custom domain with Cloudflare:

1. Copy the contents of `cloudflare-worker.js`
2. Create a new Cloudflare Worker in your Cloudflare dashboard
3. Paste the worker code and deploy
4. Configure the worker route to match your domain

**Worker Benefits:**
- Enhanced security headers
- Rate limiting for admin areas
- Static asset caching
- Iframe security for Canva integration

## Step 6: Canva Integration Configuration

### Access Integration Settings
1. In WordPress admin, go to **Canva Designer**
2. Navigate to **Access from Canva** submenu
3. Copy the provided URLs for Canva app configuration

### Integration URLs
- **Direct WordPress Access**: For iframe embedding
- **Webhook Endpoint**: For real-time design sync
- **Content API Endpoint**: For fetching WordPress content

### Canva App Setup
1. Register your application in Canva Developer Portal
2. Configure the iframe URL using the "Direct WordPress Access" URL
3. Set up webhooks using the "Webhook Endpoint" URL
4. Use the "Content API Endpoint" for content fetching

## Step 7: Testing the Installation

### Test WordPress Admin
1. Access `https://your-repl-url/wp-admin/`
2. Verify all plugins are active
3. Check for any error messages

### Test Canva Integration
1. Go to **Canva Designer** in admin menu
2. Try creating a new design
3. Test the editor functionality
4. Verify design saving works

### Test API Endpoints
```javascript
// Test content API
fetch('/wp-admin/admin-ajax.php?action=get_wp_content&type=posts&limit=5')
  .then(response => response.json())
  .then(data => console.log(data));

// Test authentication
fetch('/wp-admin/admin-ajax.php?action=canva_auth', {
  method: 'POST',
  headers: {
    'Content-Type': 'application/x-www-form-urlencoded',
  },
  body: 'nonce=YOUR_NONCE'
})
.then(response => response.json())
.then(data => console.log(data));
```

## Step 8: Security Configuration

### WordPress Security
1. Update default admin username if using 'admin'
2. Set strong passwords for all users
3. Configure user roles appropriately
4. Enable two-factor authentication if available

### Cloudflare Security (if using custom domain)
1. Enable SSL/TLS encryption
2. Configure firewall rules
3. Set up rate limiting
4. Enable bot management

## Troubleshooting

### Common Issues

**Database Connection Errors:**
- Verify database credentials in `wp-config.php`
- Check database server connectivity
- Ensure database exists and user has proper permissions

**Plugin Activation Errors:**
- Check file permissions (files should be 644, directories 755)
- Verify PHP version compatibility
- Check for conflicting plugins

**Canva Integration Issues:**
- Verify iframe security headers are configured
- Check that AJAX endpoints are accessible
- Ensure nonces are properly generated
- Verify user authentication is working

**API Endpoint Issues:**
- Check WordPress rewrite rules
- Verify .htaccess configuration
- Test with different HTTP methods
- Check server logs for errors

### Logging and Debugging

Enable WordPress debugging by adding to `wp-config.php`:
```php
define('WP_DEBUG', true);
define('WP_DEBUG_LOG', true);
define('WP_DEBUG_DISPLAY', false);
```

Logs will be stored in `wp-content/debug.log`

## Post-Installation Steps

1. **Create Content**: Add some sample posts and media files for testing
2. **Configure Themes**: Set up your preferred WordPress theme
3. **User Management**: Create additional user accounts as needed
4. **Backup Setup**: Configure regular backups of your database and files
5. **Performance**: Test loading speeds and optimize as needed

## Next Steps

- Review the [API Documentation](API_DOCUMENTATION.md) for detailed endpoint usage
- Check [Configuration Guide](CONFIGURATION.md) for advanced settings
- Explore the Canva integration features in WordPress admin
- Set up your Canva application using the provided URLs

## Support

If you encounter issues during installation:
1. Check the troubleshooting section above
2. Review WordPress and plugin error logs
3. Verify all configuration files are correct
4. Test individual components separately
