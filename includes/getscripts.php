<?php

if (!function_exists('my_plugin_enqueue_assets')) {

function my_plugin_enqueue_assets() {
    
    wp_enqueue_style(
        'my-plugin-style', 
        plugins_url( '../assets/css/mystylesheet.css', __FILE__ ),
        array(), 
        '1.1.0', 
        'all' 
    );

    
    wp_enqueue_script(
        'my-plugin-script', 
        plugins_url( '../assets/js/scripts.js', __FILE__ ), 
        array( 'jquery' ), 
        '2.1.0', 
        true 
    );
}


add_action( 'wp_enqueue_scripts', 'my_plugin_enqueue_assets' );

}
