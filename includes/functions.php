<?php
function biz_techs_shortcode_plugin_footer_text() {
	$year = date('Y');
		echo"<div id=\"fixedfooterbar\">&copy;";
		echo"$year";
		echo"<a href=\"https://biztechssolutions.com/\"> biztechssolutions</a>.<a href=\"https://biztechssolutions.com/#followus\">Follow us</a> <strong>for our newest posts</strong> on business technologies <a id=\"removebar\">removebar</a></div>";
} 	
 

add_action( 'wp_footer', 'biz_techs_shortcode_plugin_footer_text' );

if (!function_exists('biz_techs_shotcode_current_year_function()')) {
function biz_techs_shotcode_current_year_function() {
    $year = date( 'Y' );
    return $year;
}
}
add_shortcode( 'current_year', 'biz_techs_shotcode_current_year_function' );
