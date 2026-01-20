<?php
//about theme info
add_action( 'admin_menu', 'skt_hotel_lite_abouttheme' );
function skt_hotel_lite_abouttheme() {    	
	add_theme_page( esc_html__('About Theme', 'skt-hotel-lite'), esc_html__('About Theme', 'skt-hotel-lite'), 'edit_theme_options', 'skt_hotel_lite_guide', 'skt_hotel_lite_mostrar_guide');   
} 
//guidline for about theme
function skt_hotel_lite_mostrar_guide() { 
	//custom function about theme customizer
	$return = add_query_arg( array()) ;
?>
<div class="wrapper-info">
	<div class="col-left">
   		   <div class="col-left-area">
			  <?php esc_html_e('Theme Information', 'skt-hotel-lite'); ?>
		   </div>
          <p><?php esc_html_e('SKT Hotel is a hotel WordPress theme which is responsive. It caters to hotel, motel, hospitality business, restaurant, eatery, cuisine, recipe, cafe, lodge, food joint, resort, chef, booking, room rent and others. It is mobile friendly and has a very nice animated homepage. It is multipurpose template and comes with a ready to import Elementor template plugin as add on which allows to import 150+ design templates for making use in home and other inner pages. Use it to create any type of business, personal, blog and eCommerce website. It is fast, flexible, simple and fully customizable. WooCommerce ready designs.','skt-hotel-lite'); ?></p>
          <a href="<?php echo esc_url(SKT_HOTEL_LITE_SKTTHEMES_PRO_THEME_URL); ?>"><img src="<?php echo esc_url(get_template_directory_uri()); ?>/images/free-vs-pro.png" alt="" /></a>
	</div><!-- .col-left -->
	<div class="col-right">			
			<div class="centerbold">
				<hr />
				<a href="<?php echo esc_url(SKT_HOTEL_LITE_SKTTHEMES_LIVE_DEMO); ?>" target="_blank"><?php esc_html_e('Live Demo', 'skt-hotel-lite'); ?></a> | 
				<a href="<?php echo esc_url(SKT_HOTEL_LITE_SKTTHEMES_PRO_THEME_URL); ?>"><?php esc_html_e('Buy Pro', 'skt-hotel-lite'); ?></a> | 
				<a href="<?php echo esc_url(SKT_HOTEL_LITE_SKTTHEMES_THEME_DOC); ?>" target="_blank"><?php esc_html_e('Documentation', 'skt-hotel-lite'); ?></a>
                <div class="space5"></div>
				<hr />                
                <a href="<?php echo esc_url(SKT_HOTEL_LITE_SKTTHEMES_THEMES); ?>" target="_blank"><img src="<?php echo esc_url(get_template_directory_uri()); ?>/images/sktskill.jpg" alt="" /></a>
			</div>		
	</div><!-- .col-right -->
</div><!-- .wrapper-info -->
<?php } ?>