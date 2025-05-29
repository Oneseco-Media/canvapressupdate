
<?php
/**
 * Replit Auth Widget
 */

class Replit_Auth_Widget extends WP_Widget {
    
    public function __construct() {
        parent::__construct(
            'replit_auth_widget',
            'Replit Authentication',
            array('description' => 'Display Replit authentication status and controls')
        );
    }
    
    public function widget($args, $instance) {
        echo $args['before_widget'];
        
        if (!empty($instance['title'])) {
            echo $args['before_title'] . apply_filters('widget_title', $instance['title']) . $args['after_title'];
        }
        
        $replit_integration = new CloudflareReplitIntegration();
        
        if ($replit_integration->is_replit_authenticated()) {
            $user_data = $replit_integration->get_replit_user_data();
            ?>
            <div class="replit-auth-status authenticated">
                <h4>Welcome, <?php echo esc_html($user_data['username']); ?>!</h4>
                <p>Authenticated via Replit</p>
                <a href="?replit_logout=1" class="button">Logout</a>
            </div>
            <?php
        } else {
            ?>
            <div class="replit-auth-status not-authenticated">
                <p>Not authenticated</p>
                <button onclick="LoginWithReplit()" class="button button-primary">Login with Replit</button>
            </div>
            <?php
        }
        
        echo $args['after_widget'];
    }
    
    public function form($instance) {
        $title = !empty($instance['title']) ? $instance['title'] : 'Replit Auth';
        ?>
        <p>
            <label for="<?php echo $this->get_field_id('title'); ?>">Title:</label>
            <input class="widefat" id="<?php echo $this->get_field_id('title'); ?>" name="<?php echo $this->get_field_name('title'); ?>" type="text" value="<?php echo esc_attr($title); ?>">
        </p>
        <?php
    }
    
    public function update($new_instance, $old_instance) {
        $instance = array();
        $instance['title'] = (!empty($new_instance['title'])) ? sanitize_text_field($new_instance['title']) : '';
        return $instance;
    }
}

// Register the widget
function register_replit_auth_widget() {
    register_widget('Replit_Auth_Widget');
}
add_action('widgets_init', 'register_replit_auth_widget');
?>
