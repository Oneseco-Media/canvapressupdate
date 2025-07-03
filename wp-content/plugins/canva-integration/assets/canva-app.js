
jQuery(document).ready(function($) {
    'use strict';

    // Canva Editor Class
    class CanvaEditor {
        constructor() {
            this.canvas = null;
            this.ctx = null;
            this.elements = [];
            this.selectedElement = null;
            this.isDragging = false;
            this.dragStart = {x: 0, y: 0};
            this.currentTool = null;
            this.designId = null;
            
            this.init();
        }
        
        init() {
            this.canvas = document.getElementById('canva-canvas');
            if (!this.canvas) return;
            
            this.ctx = this.canvas.getContext('2d');
            this.setupEventListeners();
            this.authenticate();
            
            // Set default background
            this.ctx.fillStyle = '#ffffff';
            this.ctx.fillRect(0, 0, this.canvas.width, this.canvas.height);
        }
        
        authenticate() {
            $.ajax({
                url: canva_ajax.ajax_url,
                method: 'POST',
                data: {
                    action: 'canva_auth',
                    nonce: canva_ajax.nonce
                },
                success: (response) => {
                    if (response.success) {
                        console.log('Authenticated:', response.data);
                        this.loadUserDesigns();
                    }
                },
                error: (xhr, status, error) => {
                    console.error('Authentication failed:', error);
                }
            });
        }
        
        setupEventListeners() {
            // Tool buttons
            $('.canva-btn[data-tool]').on('click', (e) => {
                this.setTool($(e.target).data('tool'));
            });
            
            // Shape buttons
            $('.shape-btn[data-shape]').on('click', (e) => {
                this.addShape($(e.target).data('shape'));
            });
            
            // Canvas events
            $(this.canvas).on('mousedown', this.handleMouseDown.bind(this));
            $(this.canvas).on('mousemove', this.handleMouseMove.bind(this));
            $(this.canvas).on('mouseup', this.handleMouseUp.bind(this));
            $(this.canvas).on('click', this.handleCanvasClick.bind(this));
            
            // Control events
            $('#text-input').on('input', this.updateSelectedText.bind(this));
            $('#font-family').on('change', this.updateSelectedText.bind(this));
            $('#font-size').on('input', this.updateSelectedText.bind(this));
            $('#text-color').on('change', this.updateSelectedText.bind(this));
            $('#shape-color').on('change', this.updateSelectedShape.bind(this));
            $('#bg-color').on('change', this.updateBackground.bind(this));
            
            // Action buttons
            $('#save-design').on('click', this.saveDesign.bind(this));
            $('#export-design').on('click', this.exportDesign.bind(this));
            $('#new-design-btn').on('click', this.createNewDesign.bind(this));
            $('#apply-bg').on('click', this.applyBackground.bind(this));
            $('#upload-btn').on('click', this.uploadImage.bind(this));
            
            // Image upload
            $('#image-upload').on('change', this.handleImageUpload.bind(this));
        }
        
        setTool(tool) {
            this.currentTool = tool;
            
            // Hide all control panels
            $('.sidebar-section').hide();
            
            // Show relevant control panel
            $(`#${tool}-controls`).show();
            
            // Update tool button states
            $('.canva-btn[data-tool]').removeClass('active');
            $(`.canva-btn[data-tool="${tool}"]`).addClass('active');
        }
        
        handleCanvasClick(e) {
            const rect = this.canvas.getBoundingClientRect();
            const x = e.clientX - rect.left;
            const y = e.clientY - rect.top;
            
            if (this.currentTool === 'text') {
                this.addText(x, y);
            }
        }
        
        handleMouseDown(e) {
            const rect = this.canvas.getBoundingClientRect();
            const x = e.clientX - rect.left;
            const y = e.clientY - rect.top;
            
            this.selectedElement = this.getElementAt(x, y);
            
            if (this.selectedElement) {
                this.isDragging = true;
                this.dragStart = {x: x - this.selectedElement.x, y: y - this.selectedElement.y};
            }
        }
        
        handleMouseMove(e) {
            if (!this.isDragging || !this.selectedElement) return;
            
            const rect = this.canvas.getBoundingClientRect();
            const x = e.clientX - rect.left;
            const y = e.clientY - rect.top;
            
            this.selectedElement.x = x - this.dragStart.x;
            this.selectedElement.y = y - this.dragStart.y;
            
            this.redraw();
        }
        
        handleMouseUp() {
            this.isDragging = false;
        }
        
        getElementAt(x, y) {
            for (let i = this.elements.length - 1; i >= 0; i--) {
                const element = this.elements[i];
                
                if (element.type === 'text') {
                    const textWidth = this.ctx.measureText(element.text).width;
                    if (x >= element.x && x <= element.x + textWidth &&
                        y >= element.y - element.fontSize && y <= element.y) {
                        return element;
                    }
                } else if (element.type === 'shape') {
                    if (x >= element.x && x <= element.x + element.width &&
                        y >= element.y && y <= element.y + element.height) {
                        return element;
                    }
                } else if (element.type === 'image') {
                    if (x >= element.x && x <= element.x + element.width &&
                        y >= element.y && y <= element.y + element.height) {
                        return element;
                    }
                }
            }
            return null;
        }
        
        addText(x, y) {
            const text = $('#text-input').val() || 'Sample Text';
            const fontSize = parseInt($('#font-size').val()) || 24;
            const fontFamily = $('#font-family').val() || 'Arial';
            const color = $('#text-color').val() || '#000000';
            
            const textElement = {
                type: 'text',
                text: text,
                x: x,
                y: y,
                fontSize: fontSize,
                fontFamily: fontFamily,
                color: color,
                id: this.generateId()
            };
            
            this.elements.push(textElement);
            this.redraw();
        }
        
        addShape(shapeType) {
            const color = $('#shape-color').val() || '#ff0000';
            
            const shapeElement = {
                type: 'shape',
                shape: shapeType,
                x: 100,
                y: 100,
                width: 100,
                height: 100,
                color: color,
                id: this.generateId()
            };
            
            this.elements.push(shapeElement);
            this.redraw();
        }
        
        addImage(imageData, x = 100, y = 100) {
            const img = new Image();
            img.onload = () => {
                const imageElement = {
                    type: 'image',
                    image: img,
                    x: x,
                    y: y,
                    width: img.width > 200 ? 200 : img.width,
                    height: img.height > 200 ? 200 : img.height,
                    id: this.generateId()
                };
                
                this.elements.push(imageElement);
                this.redraw();
            };
            img.src = imageData;
        }
        
        handleImageUpload(e) {
            const file = e.target.files[0];
            if (!file) return;
            
            const reader = new FileReader();
            reader.onload = (e) => {
                this.addImage(e.target.result);
            };
            reader.readAsDataURL(file);
        }
        
        uploadImage() {
            $('#image-upload').click();
        }
        
        updateSelectedText() {
            if (!this.selectedElement || this.selectedElement.type !== 'text') return;
            
            this.selectedElement.text = $('#text-input').val();
            this.selectedElement.fontSize = parseInt($('#font-size').val());
            this.selectedElement.fontFamily = $('#font-family').val();
            this.selectedElement.color = $('#text-color').val();
            
            this.redraw();
        }
        
        updateSelectedShape() {
            if (!this.selectedElement || this.selectedElement.type !== 'shape') return;
            
            this.selectedElement.color = $('#shape-color').val();
            this.redraw();
        }
        
        updateBackground() {
            this.redraw();
        }
        
        applyBackground() {
            const color = $('#bg-color').val();
            this.ctx.fillStyle = color;
            this.ctx.fillRect(0, 0, this.canvas.width, this.canvas.height);
            this.redraw();
        }
        
        redraw() {
            // Clear canvas
            this.ctx.clearRect(0, 0, this.canvas.width, this.canvas.height);
            
            // Apply background
            const bgColor = $('#bg-color').val() || '#ffffff';
            this.ctx.fillStyle = bgColor;
            this.ctx.fillRect(0, 0, this.canvas.width, this.canvas.height);
            
            // Draw all elements
            this.elements.forEach(element => {
                this.drawElement(element);
            });
        }
        
        drawElement(element) {
            if (element.type === 'text') {
                this.ctx.font = `${element.fontSize}px ${element.fontFamily}`;
                this.ctx.fillStyle = element.color;
                this.ctx.fillText(element.text, element.x, element.y);
            } else if (element.type === 'shape') {
                this.ctx.fillStyle = element.color;
                
                if (element.shape === 'rectangle') {
                    this.ctx.fillRect(element.x, element.y, element.width, element.height);
                } else if (element.shape === 'circle') {
                    this.ctx.beginPath();
                    this.ctx.arc(element.x + element.width/2, element.y + element.height/2, 
                               Math.min(element.width, element.height)/2, 0, 2 * Math.PI);
                    this.ctx.fill();
                } else if (element.shape === 'triangle') {
                    this.ctx.beginPath();
                    this.ctx.moveTo(element.x + element.width/2, element.y);
                    this.ctx.lineTo(element.x, element.y + element.height);
                    this.ctx.lineTo(element.x + element.width, element.y + element.height);
                    this.ctx.closePath();
                    this.ctx.fill();
                }
            } else if (element.type === 'image') {
                this.ctx.drawImage(element.image, element.x, element.y, element.width, element.height);
            }
        }
        
        createNewDesign() {
            const title = prompt('Enter design title:', 'My Design') || 'Untitled Design';
            
            $.ajax({
                url: canva_ajax.ajax_url,
                method: 'POST',
                data: {
                    action: 'canva_create_design',
                    nonce: canva_ajax.nonce,
                    title: title,
                    template: 'blank'
                },
                success: (response) => {
                    if (response.success) {
                        this.designId = response.data.design_id;
                        this.elements = [];
                        this.redraw();
                        this.showNotification('New design created successfully!', 'success');
                    } else {
                        this.showNotification('Failed to create design: ' + response.data, 'error');
                    }
                },
                error: (xhr, status, error) => {
                    this.showNotification('Error creating design: ' + error, 'error');
                }
            });
        }
        
        saveDesign() {
            if (!this.designId) {
                this.createNewDesign();
                return;
            }
            
            const designData = {
                elements: this.elements,
                canvas: {
                    width: this.canvas.width,
                    height: this.canvas.height,
                    background: $('#bg-color').val() || '#ffffff'
                }
            };
            
            $.ajax({
                url: canva_ajax.ajax_url,
                method: 'POST',
                data: {
                    action: 'canva_save_design',
                    nonce: canva_ajax.nonce,
                    design_id: this.designId,
                    design_data: JSON.stringify(designData),
                    title: 'My Design'
                },
                success: (response) => {
                    if (response.success) {
                        this.showNotification('Design saved successfully!', 'success');
                    } else {
                        this.showNotification('Failed to save design: ' + response.data, 'error');
                    }
                },
                error: (xhr, status, error) => {
                    this.showNotification('Error saving design: ' + error, 'error');
                }
            });
        }
        
        exportDesign() {
            const link = document.createElement('a');
            link.download = 'canva-design.png';
            link.href = this.canvas.toDataURL();
            link.click();
            
            this.showNotification('Design exported successfully!', 'success');
        }
        
        loadUserDesigns() {
            // Load saved designs - placeholder for future implementation
            console.log('Loading user designs...');
        }
        
        generateId() {
            return 'element_' + Math.random().toString(36).substr(2, 9);
        }
        
        showNotification(message, type = 'info') {
            const notification = $(`
                <div class="canva-notification canva-notification-${type}">
                    ${message}
                </div>
            `);
            
            $('body').append(notification);
            
            setTimeout(() => {
                notification.fadeOut(() => {
                    notification.remove();
                });
            }, 3000);
        }
    }

    // Initialize Canva Editor when canvas is available
    if ($('#canva-canvas').length > 0) {
        new CanvaEditor();
    }

    // Admin interface handlers
    if ($('#canva-admin-container').length > 0) {
        // Admin-specific functionality can be added here
        console.log('Canva admin interface loaded');
    }
});
