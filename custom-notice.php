<?php
/*
Plugin Name: WP Custom Notice
Description: Displays admin notice in WordPress dashboard
Version: 1.0
Author: Ruhil Bano
License: GPL2
*/

add_action('admin_notices', 'customNotice');
function customNotice () {
    echo '<div class="notice notice-success">
            <p>Custom Admin Notice Loaded Ruhi!</p>
          </div>';
};
