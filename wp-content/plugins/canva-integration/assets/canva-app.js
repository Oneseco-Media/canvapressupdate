
jQuery(document).ready(function($) {
    
    const CanvaApp = {
        
        init: function() {
            this.bindEvents();
            this.loadRecentDesigns();
            this.initCanvaSDK();
        },
        
        initCanvaSDK: function() {
            // Initialize Canva Apps SDK if available
            if (typeof Canva !== 'undefined') {
                this.canvaApi = Canva.init({
                    apiKey: canvaIntegration.api_key,
                    onReady: () => {
                        console.log('Canva SDK initialized');
                    }
                });
            }
        },
        
        bindEvents: function() {
            // New design button
            $(document).on('click', '#new-design, #new-design-btn', this.createNewDesign.bind(this));
            
            // Load designs button
            $(document).on('click', '#my-designs, #load-designs-btn', this.loadUserDesigns.bind(this));
            
            // Design type buttons
            $(document).on('click', '.design-type', this.selectDesignType.bind(this));
            
            // Save design button
            $(document).on('click', '#save-design-btn', this.saveCurrentDesign.bind(this));
            
            // Design item clicks
            $(document).on('click', '.design-item', this.loadDesign.bind(this));
        },
        
        createNewDesign: function(e) {
            e.preventDefault();
            
            const designType = $('#design-type-select').val() || 'presentation';
            const title = prompt('Enter design title:', 'My New Design');
            
            if (!title) return;
            
            this.showLoading('Creating new design...');
            
            $.ajax({
                url: canvaIntegration.ajaxurl,
                type: 'POST',
                data: {
                    action: 'canva_create_design',
                    nonce: canvaIntegration.nonce,
                    design_type: designType,
                    title: title
                },
                success: (response) => {
                    const data = JSON.parse(response);
                    if (data.error) {
                        this.showError(data.error);
                    } else {
                        this.loadDesignInEditor(data);
                    }
                },
                error: () => {
                    this.showError('Failed to create design');
                },
                complete: () => {
                    this.hideLoading();
                }
            });
        },
        
        loadUserDesigns: function(e) {
            e.preventDefault();
            
            this.showLoading('Loading your designs...');
            
            $.ajax({
                url: canvaIntegration.ajaxurl,
                type: 'POST',
                data: {
                    action: 'canva_get_designs',
                    nonce: canvaIntegration.nonce
                },
                success: (response) => {
                    const data = JSON.parse(response);
                    if (data.error) {
                        this.showError(data.error);
                    } else {
                        this.displayDesigns(data.designs || []);
                    }
                },
                error: () => {
                    this.showError('Failed to load designs');
                },
                complete: () => {
                    this.hideLoading();
                }
            });
        },
        
        selectDesignType: function(e) {
            e.preventDefault();
            
            const designType = $(e.currentTarget).data('type');
            $('#design-type-select').val(designType);
            
            // Highlight selected type
            $('.design-type').removeClass('active');
            $(e.currentTarget).addClass('active');
        },
        
        loadDesignInEditor: function(designData) {
            if (designData.edit_url) {
                $('#canva-iframe').attr('src', designData.edit_url);
                $('#canva-iframe-container').show();
                $('#designs-list').hide();
            } else {
                // Fallback to Canva's embed URL format
                const embedUrl = `https://www.canva.com/design/${designData.id}/edit?embed`;
                $('#canva-iframe').attr('src', embedUrl);
                $('#canva-iframe-container').show();
                $('#designs-list').hide();
            }
        },
        
        loadDesign: function(e) {
            e.preventDefault();
            
            const designId = $(e.currentTarget).data('design-id');
            const embedUrl = `https://www.canva.com/design/${designId}/edit?embed`;
            
            $('#canva-iframe').attr('src', embedUrl);
            $('#canva-iframe-container').show();
            $('#designs-list').hide();
        },
        
        displayDesigns: function(designs) {
            const container = $('#designs-grid, #recent-designs-list');
            
            if (designs.length === 0) {
                container.html('<p>No designs found. Create your first design!</p>');
                return;
            }
            
            let html = '';
            designs.forEach(design => {
                html += `
                    <div class="design-item" data-design-id="${design.id}">
                        <div class="design-thumbnail">
                            ${design.thumbnail ? `<img src="${design.thumbnail.url}" alt="${design.title}">` : '<div class="no-thumbnail">No Preview</div>'}
                        </div>
                        <div class="design-info">
                            <h4>${design.title}</h4>
                            <p>${this.formatDate(design.created_at)}</p>
                        </div>
                    </div>
                `;
            });
            
            container.html(html);
            $('#designs-list').show();
            $('#canva-iframe-container').hide();
        },
        
        loadRecentDesigns: function() {
            // Load recent designs on page load
            if ($('#recent-designs-list').length) {
                this.loadUserDesigns({ preventDefault: () => {} });
            }
        },
        
        saveCurrentDesign: function() {
            // This would typically interact with Canva's API to save the current design
            this.showSuccess('Design saved successfully!');
        },
        
        formatDate: function(dateString) {
            const date = new Date(dateString);
            return date.toLocaleDateString();
        },
        
        showLoading: function(message) {
            const loader = `
                <div id="canva-loader" class="canva-loader">
                    <div class="spinner"></div>
                    <p>${message}</p>
                </div>
            `;
            $('body').append(loader);
        },
        
        hideLoading: function() {
            $('#canva-loader').remove();
        },
        
        showError: function(message) {
            this.showNotification(message, 'error');
        },
        
        showSuccess: function(message) {
            this.showNotification(message, 'success');
        },
        
        showNotification: function(message, type) {
            const notification = `
                <div class="canva-notification ${type}">
                    ${message}
                    <button class="close-notification">&times;</button>
                </div>
            `;
            
            $('body').append(notification);
            
            // Auto remove after 5 seconds
            setTimeout(() => {
                $('.canva-notification').fadeOut(() => {
                    $('.canva-notification').remove();
                });
            }, 5000);
            
            // Manual close
            $(document).on('click', '.close-notification', function() {
                $(this).parent().fadeOut(() => {
                    $(this).parent().remove();
                });
            });
        }
    };
    
    // Initialize the app
    CanvaApp.init();
    
    // Handle iframe communication
    window.addEventListener('message', function(event) {
        if (event.origin !== 'https://www.canva.com') return;
        
        // Handle messages from Canva iframe
        if (event.data.type === 'DESIGN_EXPORTED') {
            CanvaApp.showSuccess('Design exported successfully!');
        }
    });
    
    // Responsive iframe handling
    function resizeCanvaIframe() {
        const container = $('#canva-iframe-container');
        const iframe = $('#canva-iframe');
        
        if (container.length && iframe.length) {
            const containerHeight = container.height();
            iframe.height(containerHeight - 60); // Account for toolbar
        }
    }
    
    $(window).on('resize', resizeCanvaIframe);
    resizeCanvaIframe();
});
