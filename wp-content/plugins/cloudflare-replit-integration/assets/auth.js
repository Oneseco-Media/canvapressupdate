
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
            addReplitAuthButton();
        }
        
        // Add Cloudflare performance optimizations
        optimizeCloudflareSettings();
        
        // Listen for Replit auth events
        window.addEventListener('message', handleReplitAuth);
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
    
    function addReplitAuthButton() {
        if (!$('#replit-login-floating').length) {
            var authButton = $('<div id="replit-login-floating" style="position: fixed; top: 20px; right: 20px; z-index: 10000;">' +
                '<button class="replit-auth-btn" style="background: #667eea; color: white; border: none; padding: 12px 20px; border-radius: 6px; font-weight: bold; cursor: pointer; box-shadow: 0 2px 10px rgba(0,0,0,0.2);">' +
                'Login with Replit' +
                '</button>' +
                '</div>');
            
            authButton.find('.replit-auth-btn').on('click', function() {
                LoginWithReplit();
            });
            
            $('body').append(authButton);
        }
    }
    
    function LoginWithReplit() {
        window.addEventListener("message", authComplete);
        var h = 500;
        var w = 350;
        var left = screen.width / 2 - w / 2;
        var top = screen.height / 2 - h / 2;

        var authWindow = window.open(
            "https://replit.com/auth_with_repl_site?domain=" + location.host,
            "_blank",
            "modal=yes, toolbar=no, location=no, directories=no, status=no, menubar=no, scrollbars=no, resizable=no, copyhistory=no, width=" + w + ", height=" + h + ", top=" + top + ", left=" + left
        );

        function authComplete(e) {
            if (e.data !== "auth_complete") {
                return;
            }
            window.removeEventListener("message", authComplete);
            authWindow.close();
            location.reload();
        }
    }
    
    function handleReplitAuth(event) {
        if (event.data === 'auth_complete') {
            // Authentication completed, reload page to get new auth state
            setTimeout(function() {
                location.reload();
            }, 1000);
        }
    }
    
    async function getUserInfo() {
        try {
            const response = await fetch('/__replauthuser');
            if (response.ok) {
                return await response.json();
            }
        } catch (error) {
            console.log('Could not fetch user info:', error);
        }
        return null;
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
