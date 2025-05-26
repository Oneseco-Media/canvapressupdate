
(function($) {
    'use strict';
    
    $(document).ready(function() {
        // Initialize Cloudflare and Replit Auth integration
        initCloudflareReplitAuth();
    });
    
    function initCloudflareReplitAuth() {
        // Check if user is authenticated
        if (crAuth.is_authenticated && crAuth.user_data) {
            displayUserInfo();
            addLogoutButton();
        } else {
            // User is not authenticated, show login prompt
            showLoginPrompt();
        }
        
        // Add Cloudflare performance optimizations
        optimizeCloudflareSettings();
    }
    
    function displayUserInfo() {
        if (crAuth.user_data) {
            var userInfo = $('<div id="replit-user-info" style="position: fixed; top: 10px; right: 10px; background: #f0f0f1; padding: 10px; border-radius: 5px; z-index: 9999; font-size: 12px; box-shadow: 0 2px 5px rgba(0,0,0,0.2);">' +
                '<strong>Welcome, ' + crAuth.user_data.username + '!</strong><br>' +
                '<small>User ID: ' + crAuth.user_data.user_id + '</small>' +
                '</div>');
            
            $('body').append(userInfo);
            
            // Auto-hide after 5 seconds
            setTimeout(function() {
                $('#replit-user-info').fadeOut();
            }, 5000);
        }
    }
    
    function addLogoutButton() {
        var logoutButton = $('<a href="?replit_logout=1" style="position: fixed; top: 60px; right: 10px; background: #dc3232; color: white; padding: 5px 10px; text-decoration: none; border-radius: 3px; z-index: 9999; font-size: 12px;">Logout</a>');
        $('body').append(logoutButton);
        
        // Auto-hide after 5 seconds
        setTimeout(function() {
            logoutButton.fadeOut();
        }, 5000);
    }
    
    function showLoginPrompt() {
        // The Replit auth script will be loaded automatically by PHP
        console.log('Replit authentication not detected. Login prompt will be shown.');
    }
    
    function optimizeCloudflareSettings() {
        // Add meta tags for Cloudflare optimization
        if (!$('meta[name="cf-settings"]').length) {
            $('head').append('<meta name="cf-settings" content="security-level=medium">');
        }
        
        // Enable Cloudflare's browser cache optimization
        if (!$('meta[name="cf-cache"]').length) {
            $('head').append('<meta name="cf-cache" content="cache-level=aggressive">');
        }
        
        // Add Cloudflare rocket loader optimization
        $('head').append('<script data-cfasync="false" src="//cdnjs.cloudflare.com/ajax/libs/rocket-loader/1.0.0/rocket-loader.min.js"></script>');
    }
    
    // Handle authentication state changes
    $(window).on('beforeunload', function() {
        // Clear any temporary auth data
        sessionStorage.removeItem('replit_auth_temp');
    });
    
    // Add AJAX handler for custom auth actions
    function handleAuthAction(action, data) {
        $.ajax({
            url: crAuth.ajaxurl,
            type: 'POST',
            data: {
                action: 'cr_auth_action',
                cr_action: action,
                cr_data: data,
                nonce: crAuth.nonce
            },
            success: function(response) {
                if (response.success) {
                    console.log('Auth action successful:', response.data);
                } else {
                    console.error('Auth action failed:', response.data);
                }
            },
            error: function(xhr, status, error) {
                console.error('AJAX error:', error);
            }
        });
    }
    
})(jQuery);
