# Overview

This is a WordPress-Canva integration system that combines WordPress content management with Canva's design platform capabilities. The project provides a comprehensive WordPress installation with specialized plugins for seamless integration with Canva, enhanced by Cloudflare security features and Replit authentication.

The system enables users to create and manage designs using Canva's tools while maintaining WordPress content, with bidirectional data flow between the platforms. It includes custom API endpoints for content retrieval, iframe embedding for Canva access, and security measures through Cloudflare Workers.

# User Preferences

Preferred communication style: Simple, everyday language.

# System Architecture

## Frontend Architecture
- **WordPress Admin Interface**: Traditional WordPress dashboard with custom menu items for Canva integration
- **Canva Integration Plugin**: Custom plugin providing design editor interface and iframe embedding
- **Responsive Design**: Mobile-friendly interface with CSS optimizations for various screen sizes
- **JavaScript Bridge**: Client-side communication layer between WordPress and Canva platforms

## Backend Architecture
- **WordPress Core**: Standard WordPress installation serving as the content management foundation
- **Custom Plugin System**: Modular plugin architecture for Canva integration functionality
- **AJAX API Layer**: WordPress admin-ajax.php endpoints for real-time data exchange
- **Authentication System**: Multi-layered auth including WordPress sessions, Replit user auth, and nonce verification
- **Content API**: RESTful endpoints for retrieving WordPress content (posts, pages, media, users)

## Data Storage Solutions
- **MySQL Database**: Standard WordPress database structure with custom tables for design management
- **Design Storage**: Built-in system for storing and retrieving Canva design references
- **Media Library**: WordPress native media handling with extended support for design assets
- **Session Management**: WordPress and Replit session handling for user persistence

## Security Architecture
- **Cloudflare Worker Protection**: Rate limiting, security headers, and iframe policies
- **WordPress Security**: Nonce verification, capability checks, and sanitized input handling
- **CORS Management**: Controlled cross-origin resource sharing for Canva integration
- **Frame Security**: Selective iframe embedding policies for trusted Canva domains

## Integration Patterns
- **Iframe Embedding**: Secure embedding of Canva editor within WordPress admin
- **Webhook System**: Real-time notifications between platforms for design updates
- **Bridge API**: JavaScript communication layer for seamless data exchange
- **Content Synchronization**: Bidirectional sync of content between WordPress and Canva

# External Dependencies

## Third-Party Services
- **Canva Platform**: Primary design service integration for creating and editing designs
- **Cloudflare**: CDN, security, and performance optimization services
- **Replit**: Development platform and authentication provider

## APIs and Integrations
- **Canva API**: Design creation, retrieval, and management capabilities
- **WordPress REST API**: Extended with custom endpoints for content access
- **Cloudflare Workers API**: Edge computing for security and performance enhancements
- **Replit Authentication API**: User verification and session management

## Development Tools
- **CodeMirror**: Code editor functionality for theme/plugin editing
- **jQuery UI**: Enhanced user interface components and interactions
- **WordPress Media Library**: Native file management and upload capabilities
- **TinyMCE**: Rich text editor for content creation and editing

## Performance and Monitoring
- **Cloudflare Analytics**: Traffic and performance monitoring
- **WordPress Debug System**: Error logging and development debugging tools
- **Browser Caching**: Static asset optimization through Cloudflare
- **Database Optimization**: WordPress query optimization and caching strategies