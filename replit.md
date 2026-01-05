# Canva Integration for WordPress

## Overview

This is a WordPress plugin that integrates Canva's design tools directly into WordPress sites. The plugin provides embedded Canva editor functionality, user design management, and is optimized for Cloudflare infrastructure with Replit authentication support.

Key capabilities:
- Full Canva editor embedding via shortcode `[canva_editor]`
- Support for multiple design types (presentations, posters, social media graphics, logos, business cards, flyers)
- User design save/load functionality within WordPress
- Cloudflare Workers integration for performance and security
- WordPress admin settings panel for API configuration

## Current Status

**WordPress is running** with SQLite database on port 5000.

### Installed Plugins:
- **Canva Integration** (`wp-content/plugins/canva-integration/`) - Main plugin for Canva design tools
- **SQLite Database Integration** (`wp-content/plugins/sqlite-database-integration/`) - Database layer
- **Cloudflare/Replit Integration** (`wp-content/plugins/cloudflare-replit-integration/`) - Security and auth
- **Akismet** - Default spam protection

### Next Steps to Complete Setup:
1. Log into WordPress admin (`/wp-admin/`)
2. Activate the Canva Integration plugin
3. Go to Settings > Canva Settings and enter your Canva API key
4. Flush permalinks (Settings > Permalinks > Save)

## User Preferences

Preferred communication style: Simple, everyday language.

## System Architecture

### WordPress Plugin Structure

The plugin follows standard WordPress plugin architecture:
- **Admin Settings Page**: Located at Settings > Canva Settings for API key and Team ID configuration
- **Shortcode System**: `[canva_editor]` shortcode embeds the design editor on any page/post
- **AJAX Endpoints**: WordPress AJAX handlers for design creation and management
- **Custom Page Route**: `/canva-editor/` provides a full studio experience

### Database

Using SQLite database stored in `wp-content/database/.ht.sqlite`

### API Integration Pattern

The plugin uses a proxy architecture for Canva API communication:
- WordPress AJAX endpoints handle authenticated requests from the frontend
- Cloudflare Workers can optionally proxy and cache API requests at `/canva-api/*`
- Nonce-based security for all AJAX operations

### Configuration Approach

Settings can be configured via:
1. WordPress Admin UI (Settings > Canva Settings)
2. PHP constants in `wp-config.php` for environment-based configuration:
   - `CANVA_API_KEY` - Required API key
   - `CANVA_TEAM_ID` - Optional team identifier
   - `CANVA_DEBUG_MODE` - Enable debug logging
   - `CANVA_CACHE_TIMEOUT` - Cache duration in seconds

### Frontend Architecture

- jQuery-based AJAX communication with WordPress backend
- Localized script data via `canvaIntegration` object (ajaxurl, nonce)
- Responsive design for cross-device compatibility

## File Structure

```
wp-content/plugins/canva-integration/
├── canva-integration.php      # Main plugin file
├── assets/
│   ├── canva-app.js          # Frontend JavaScript
│   └── canva-style.css       # Plugin styles
└── readme.txt                # WordPress plugin readme

wp-content/mu-plugins/
└── cloudflare-config.php     # Cloudflare configuration

cloudflare-worker.js          # Cloudflare Worker script
```

## External Dependencies

### Required Services

- **Canva Developer API**: Core design functionality - requires developer account and API key from developers.canva.com
- **WordPress**: Version 5.0+ (recommended 6.0+), PHP 7.4+ (recommended 8.0+)

### Optional Services

- **Cloudflare**: Workers for API proxying and caching, DNS management and CDN

## Recent Changes

- 2026-01-05: Updated documentation (README.md, INSTALLATION.md) for Replit/SQLite setup
- 2026-01-05: Fixed FORCE_SSL_ADMIN setting for development environment
- 2026-01-05: Set up SQLite database integration plugin
- 2026-01-05: Configured PHP 8.2 environment and workflow
- 2026-01-05: Fixed cloudflare-config.php whitespace issue causing header warnings

## Development Notes

### Running Locally
The WordPress server runs on port 5000 using PHP's built-in development server:
```
php -S 0.0.0.0:5000 -t .
```

### Database Location
SQLite database file: `wp-content/database/.ht.sqlite`

### Admin Access
- Login page: `/wp-login.php`
- Admin dashboard: `/wp-admin/`

### Activating Plugins
After logging into WordPress admin:
1. Go to Plugins menu
2. Activate "Canva Integration"
3. Go to Settings > Permalinks and click Save to flush rewrite rules
