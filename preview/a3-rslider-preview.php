<?php
namespace A3Rev\RSlider;

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly
}

class Preview
{
	
	public static function a3_slider_preview() {
		check_ajax_referer( 'a3-slider-preview', 'security' );
		if ( ! current_user_can( 'edit_posts' ) ) {
			wp_die( -1, 403 );
		}
		$request = $_REQUEST;
		//var_dump( $request );
		
		$slider_html = '';
		if ( isset( $request['view'] ) && $request['view'] == 'list' ) {
			if ( isset( $request['slider_id'] ) && 'a3_slider' === get_post_type( absint( $request['slider_id'] ) ) && current_user_can( 'read_post', absint( $request['slider_id'] ) ) ) {
				$slider_html = Display::a3_responsive_slider( absint( $request['slider_id'] ) );
			}
		} else {
			$slider_settings = isset( $request['slider_settings'] ) && is_array( $request['slider_settings'] )
				? array_map( 'sanitize_text_field', $request['slider_settings'] )
				: array();
			$photo_galleries = isset( $request['photo_galleries'] ) && is_array( $request['photo_galleries'] )
				? $request['photo_galleries']
				: array();
			$slider_template = isset( $request['slider_template'] ) ? sanitize_key( $request['slider_template'] ) : '';

			if ( count( $photo_galleries ) > 0 ) {
				if ( ! isset( $slider_settings['is_auto_start'] ) ) $slider_settings['is_auto_start'] = 0;
				if ( ! isset( $slider_settings['data-cycle-tile-vertical'] ) ) $slider_settings['data-cycle-tile-vertical'] = 'false';
				if ( ! isset( $slider_settings['is_2d_effects'] ) ) $slider_settings['is_2d_effects'] = 1;
				if ( ! isset( $slider_settings['kb_is_auto_start'] ) ) $slider_settings['kb_is_auto_start'] = 0;

				if ( ! isset( $slider_settings['is_enable_progressive'] ) ) $slider_settings['is_enable_progressive'] = 0;
				
				// Youtube support
				if ( ! isset( $slider_settings['support_youtube_videos'] ) ) $slider_settings['support_youtube_videos'] = 0;
				if ( ! isset( $slider_settings['is_yt_auto_start'] ) ) $slider_settings['is_yt_auto_start'] = 'false';
			
				$slide_items =array();
				$num = 0;
				foreach ( $photo_galleries['image'] as $key => $images ) {
					$num++;
					if ( trim( $images ) != '' ) {
						$my_item = new \stdClass();
						$my_item->img_url = trim( $images );
						$my_item->video_url = '';
						$my_item->is_video = 0;
						$my_item->img_title = trim( sanitize_text_field( $photo_galleries['title'][$key] ) );
						$my_item->img_alt = trim( sanitize_text_field( $photo_galleries['alt'][$key] ) );
						$my_item->img_description = trim( sanitize_textarea_field( $photo_galleries['text'][$key] ) );
						$my_item->img_link = trim( sanitize_text_field( $photo_galleries['link'][$key] ) );
						$my_item->open_newtab = ! empty( $photo_galleries['open_newtab'][$key] ) ? 1 : 0;
						$my_item->show_readmore = ! empty( $photo_galleries['show_readmore'][$key] ) ? 1 : 0;
						$my_item->img_order = $num;
						$slide_items[] = $my_item;
					}
				}
				$slider_html = Display::dispay_slider( $slide_items, $slider_template, array(), $slider_settings );
			}
		}
		
		echo '<div style="text-align:center; padding:10px 20px 20px;">';
		echo $slider_html;
		echo '</div>';
?>
		<script>
		(function($) {
		$(document).ready(function() {
			$('.cycle-slideshow').cycle();
		});
		})(jQuery);
		</script>
<?php
			
		die();
	}	
}
