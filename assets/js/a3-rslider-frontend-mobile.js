(function($) {
$(function(){
	$(document).on( 'click', '.a3-cycle-slideshow[a3-slider] .a3-rslider-image-url', function() {
		var link = $(this).attr( 'data-a3-rslider-link' );
		var a = document.createElement( 'a' );
		if ( ! link ) return;
		a.href = link;
		// open only web, mail and phone links
		if ( -1 === [ 'http:', 'https:', 'mailto:', 'tel:' ].indexOf( a.protocol ) ) return;
		if ( '_blank' === $(this).attr( 'data-a3-rslider-target' ) ) {
			window.open( link, '_blank' );
		} else {
			window.location = link;
		}
	});

	$( '.a3-cycle-slideshow' ).on( 'cycle-before', function( event, optionHash, outgoingSlideEl, incomingSlideEl, forwardFlag ) {
		$( outgoingSlideEl ).find('iframe').each( function(){
			origin_src = $(this).attr( 'origin_src' );

			$(this).attr( 'src', origin_src );
		});

		$( incomingSlideEl ).find('iframe').each( function(){
			origin_src = $(this).attr( 'origin_src' );
			autoplay = $(this).data( 'autoplay' );
			if ( 1 == autoplay ) {

				$(this).attr( 'src', origin_src + '&autoplay=1' );
			}
		});
	});
	
	if($.fn.lazyLoadXT !== undefined && a3_rslider_frontend_params.enable_lazyload == 1 ) {
		function removeLazyHidden(){
			var myVar = setInterval( function(){
				$(".cycle-pre-initialized").find('div.a3-cycle-lazy-hidden').remove();
				clearInterval(myVar);
			}, 700 );
		}
		$(".a3-cycle-slideshow[a3-slider] img.a3-rslider-image").on('lazyload', function(){
			$(this).parents('.a3-cycle-slideshow[a3-slider]').on( 'cycle-pre-initialize', function( event, opts ) {
				$(this).parent().addClass('cycle-pre-initialized');
				removeLazyHidden();
			});
			$(this).parents('.a3-cycle-slideshow[a3-slider]').cycle();
		}).lazyLoadXT();
	}
});
})(jQuery);
