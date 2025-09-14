
// Canva Access Bridge - Client-side JavaScript for Canva integration
class CanvaWordPressBridge {
    constructor(options = {}) {
        this.wpSiteUrl = options.wpSiteUrl || '';
        this.apiEndpoint = options.apiEndpoint || '';
        this.webhookEndpoint = options.webhookEndpoint || '';
        this.accessToken = options.accessToken || '';
        
        this.init();
    }
    
    init() {
        // Listen for messages from WordPress iframe
        window.addEventListener('message', this.handleWordPressMessage.bind(this));
        
        // Set up Canva API if available
        if (window.Canva) {
            this.setupCanvaIntegration();
        }
    }
    
    handleWordPressMessage(event) {
        if (event.data && event.data.type === 'wordpress_content') {
            const { contentType, contentId } = event.data;
            
            switch (contentType) {
                case 'post':
                    this.importWordPressPost(contentId);
                    break;
                case 'media':
                    this.importWordPressMedia(contentId);
                    break;
            }
        }
    }
    
    async importWordPressPost(postId) {
        try {
            const response = await fetch(`${this.apiEndpoint}?action=get_wp_content&type=posts&post_id=${postId}`);
            const data = await response.json();
            
            if (data.success && data.data.length > 0) {
                const post = data.data[0];
                
                // Add post content to Canva design
                if (window.Canva && window.Canva.addTextElement) {
                    await window.Canva.addTextElement({
                        text: post.post_title,
                        fontSize: 24,
                        fontWeight: 'bold'
                    });
                    
                    await window.Canva.addTextElement({
                        text: this.stripHtml(post.post_content),
                        fontSize: 14
                    });
                }
                
                console.log('WordPress post imported to Canva:', post.post_title);
            }
        } catch (error) {
            console.error('Error importing WordPress post:', error);
        }
    }
    
    async importWordPressMedia(mediaId) {
        try {
            const response = await fetch(`${this.apiEndpoint}?action=get_wp_content&type=media&post_id=${mediaId}`);
            const data = await response.json();
            
            if (data.success && data.data.length > 0) {
                const media = data.data[0];
                
                // Add media to Canva design
                if (window.Canva && window.Canva.addImageElement) {
                    await window.Canva.addImageElement({
                        imageUrl: media.url,
                        altText: media.post_title
                    });
                }
                
                console.log('WordPress media imported to Canva:', media.post_title);
            }
        } catch (error) {
            console.error('Error importing WordPress media:', error);
        }
    }
    
    async sendDesignToWordPress(designData) {
        try {
            const response = await fetch(this.webhookEndpoint, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    event_type: 'design_created',
                    user_id: this.getCurrentUserId(),
                    design_data: designData
                })
            });
            
            const result = await response.json();
            
            if (result.success) {
                console.log('Design sent to WordPress successfully');
                return result.data;
            } else {
                throw new Error(result.data || 'Failed to send design to WordPress');
            }
        } catch (error) {
            console.error('Error sending design to WordPress:', error);
            throw error;
        }
    }
    
    async exportToWordPress(exportOptions = {}) {
        try {
            const designData = await this.getCurrentDesignData();
            
            const response = await fetch(this.webhookEndpoint, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    event_type: 'export_request',
                    user_id: this.getCurrentUserId(),
                    design_data: {
                        ...designData,
                        export_options: exportOptions
                    }
                })
            });
            
            const result = await response.json();
            
            if (result.success) {
                console.log('Design exported to WordPress successfully');
                return result.data;
            } else {
                throw new Error(result.data || 'Failed to export to WordPress');
            }
        } catch (error) {
            console.error('Error exporting to WordPress:', error);
            throw error;
        }
    }
    
    setupCanvaIntegration() {
        // Register WordPress content provider
        if (window.Canva.registerContentProvider) {
            window.Canva.registerContentProvider({
                id: 'wordpress',
                name: 'WordPress',
                icon: 'wordpress-icon',
                getContent: this.getWordPressContent.bind(this),
                insertContent: this.insertWordPressContent.bind(this)
            });
        }
        
        // Add export to WordPress button
        if (window.Canva.addMenuItem) {
            window.Canva.addMenuItem({
                label: 'Export to WordPress',
                icon: 'export-icon',
                action: () => {
                    this.showExportDialog();
                }
            });
        }
    }
    
    async getWordPressContent(searchQuery = '', contentType = 'posts') {
        try {
            const url = `${this.apiEndpoint}?action=get_wp_content&type=${contentType}&limit=20${searchQuery ? `&search=${encodeURIComponent(searchQuery)}` : ''}`;
            const response = await fetch(url);
            const data = await response.json();
            
            if (data.success) {
                return data.data.map(item => ({
                    id: item.ID,
                    title: item.post_title,
                    thumbnail: item.thumbnail || item.featured_image,
                    type: contentType,
                    metadata: item
                }));
            }
            
            return [];
        } catch (error) {
            console.error('Error fetching WordPress content:', error);
            return [];
        }
    }
    
    async insertWordPressContent(contentItem) {
        if (contentItem.type === 'media') {
            await this.importWordPressMedia(contentItem.id);
        } else {
            await this.importWordPressPost(contentItem.id);
        }
    }
    
    showExportDialog() {
        // Create and show export dialog
        const dialog = document.createElement('div');
        dialog.innerHTML = `
            <div style="position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 10000;">
                <div style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); background: white; padding: 20px; border-radius: 8px; width: 400px;">
                    <h3>Export to WordPress</h3>
                    <form id="wp-export-form">
                        <div style="margin-bottom: 15px;">
                            <label>Post Title:</label>
                            <input type="text" id="wp-post-title" style="width: 100%; padding: 8px; margin-top: 5px;" placeholder="Enter post title">
                        </div>
                        <div style="margin-bottom: 15px;">
                            <label>Post Status:</label>
                            <select id="wp-post-status" style="width: 100%; padding: 8px; margin-top: 5px;">
                                <option value="draft">Draft</option>
                                <option value="publish">Publish</option>
                            </select>
                        </div>
                        <div style="text-align: right;">
                            <button type="button" onclick="this.closest('div').remove()" style="margin-right: 10px; padding: 8px 16px;">Cancel</button>
                            <button type="submit" style="padding: 8px 16px; background: #0073aa; color: white; border: none; border-radius: 4px;">Export</button>
                        </div>
                    </form>
                </div>
            </div>
        `;
        
        document.body.appendChild(dialog);
        
        // Handle form submission
        dialog.querySelector('#wp-export-form').addEventListener('submit', async (e) => {
            e.preventDefault();
            
            const title = dialog.querySelector('#wp-post-title').value;
            const status = dialog.querySelector('#wp-post-status').value;
            
            try {
                await this.exportToWordPress({
                    post_title: title,
                    post_status: status
                });
                
                alert('Design exported to WordPress successfully!');
                dialog.remove();
            } catch (error) {
                alert('Error exporting to WordPress: ' + error.message);
            }
        });
    }
    
    async getCurrentDesignData() {
        // Get current design data from Canva
        if (window.Canva && window.Canva.getCurrentDesign) {
            return await window.Canva.getCurrentDesign();
        }
        
        // Fallback for basic design data
        return {
            title: 'Canva Design',
            elements: [],
            width: 800,
            height: 600
        };
    }
    
    getCurrentUserId() {
        // Get current user ID (this would come from Canva's user context)
        if (window.Canva && window.Canva.user) {
            return window.Canva.user.id;
        }
        
        return 'anonymous';
    }
    
    stripHtml(html) {
        const tmp = document.createElement('div');
        tmp.innerHTML = html;
        return tmp.textContent || tmp.innerText || '';
    }
}

// Initialize the bridge when loaded
window.CanvaWordPressBridge = CanvaWordPressBridge;

// Auto-initialize if configuration is available
if (window.wpCanvaConfig) {
    window.canvaWordPressBridge = new CanvaWordPressBridge(window.wpCanvaConfig);
}
