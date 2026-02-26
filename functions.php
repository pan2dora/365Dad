<?php 
function dad_files(){
    // Javascript
   wp_enqueue_script('main-script-js', get_theme_file_uri('scripts.js'), NULL, '1.0', true);
//    Css
   wp_enqueue_style('dad_css2', get_theme_file_uri( 'css/css2.css') );
   wp_enqueue_style('dad_main_styles', get_theme_file_uri('style.css'  ));
   wp_enqueue_style('font-awesome','//cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css');
//    Google Fonts
   wp_enqueue_style('google-fonts','//fonts.googleapis.com');
   wp_enqueue_style('google-fonts-two','//fonts.gstatic.com');


}



add_action('wp_enqueue_scripts', 'dad_files' );







?>