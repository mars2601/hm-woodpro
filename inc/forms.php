<?php
/**
 * Contact Form 7, all forms: textareas 5 rows high (CF7: 10), unless the tag sets its own
 * ([textarea name x8] or rows:8).
 */

namespace Woodpro;

add_filter( 'wpcf7_form_tag', function ( array $tag ): array {
	if ( 'textarea' !== ( $tag['basetype'] ?? '' ) ) {
		return $tag;
	}
	foreach ( $tag['options'] as $option ) {
		if ( preg_match( '%^(rows:\d+|\d*x\d+(/\d+)?)$%', $option ) ) {
			return $tag;
		}
	}
	$tag['options'][] = 'x5';
	return $tag;
} );
