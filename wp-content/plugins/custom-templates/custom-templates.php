<?php
/*
Plugin Name: Custom Templates
Description: Templates working alongside Oxygen
Version: 1.0
*/

if(!defined('ABSPATH')) exit;


/*
ADD TEMPLATE DROPDOWN IN PAGE EDITOR
*/

add_action('add_meta_boxes', function(){

add_meta_box(

'custom_template_box',
'Select Custom Template',
function($post){

$value = get_post_meta($post->ID,'_wp_page_template',true);

?>

<select name="custom_page_template" style="width:100%;padding:8px">

<option value="">Default</option>

<option value="about-template.php"
<?php selected($value,'about-template.php'); ?>>

About Page (ACF)

</option>

</select>

<?php

},

'page',
'side'

);

});


/*
SAVE TEMPLATE SELECTION
*/

add_action('save_post', function($post_id){

if(isset($_POST['custom_page_template'])){

update_post_meta(

$post_id,
'_wp_page_template',
$_POST['custom_page_template']

);

}

});


/*
LOAD TEMPLATE FILE
*/

add_filter('template_include', function($template){

$template_slug = get_post_meta(

get_the_ID(),
'_wp_page_template',
true

);

if($template_slug == 'about-template.php'){

return plugin_dir_path(__FILE__) . 'templates/about-template.php';

}

return $template;

});


add_action('wp_enqueue_scripts', function(){

wp_enqueue_style(
'about-style',
plugin_dir_url(__FILE__) . 'style.css'
);

});