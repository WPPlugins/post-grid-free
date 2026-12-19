<?php

	if( !defined( 'ABSPATH' ) ){
		exit;
	}

	function pic_postgrid_free_shortcode_attr( $atts, $content = null ) {
		$atts = shortcode_atts(
			array(
				'id' => '',
		), $atts, 'picpostgirds' );
		$postid = absint( $atts['id'] );

		// Only render real, non-trashed grids.
		if ( ! $postid || 'picgridfree' !== get_post_type( $postid ) || 'trash' === get_post_status( $postid ) ) {
			return '';
		}

		$pic_postgrid_catlist              = get_post_meta($postid, 'pic_postgrid_catlist', true);
		$pic_postgrid_styles               = get_post_meta($postid, 'pic_postgrid_styles', true);
		$pic_postgrid_orderby              = get_post_meta($postid, 'pic_postgrid_orderby', true);
		$pic_postgrid_order                = get_post_meta($postid, 'pic_postgrid_order', true);
		
		// title options settings
		$pic_postgrid_size_title           = get_post_meta($postid, 'pic_postgrid_size_title', true);
		$pic_postgrid_height_title         = get_post_meta($postid, 'pic_postgrid_height_title', true);
		$pic_postgrid_color_title          = get_post_meta($postid, 'pic_postgrid_color_title', true);
		$pic_postgrid_color_title_hover    = get_post_meta($postid, 'pic_postgrid_color_title_hover', true);
		$pic_postgrid_transform_title      = get_post_meta($postid, 'pic_postgrid_transform_title', true);
		$pic_postgrid_fontweight_title     = get_post_meta($postid, 'pic_postgrid_fontweight_title', true);
		$pic_postgrid_fontstyle_title      = get_post_meta($postid, 'pic_postgrid_fontstyle_title', true);
		
		// settings
		$pic_postgrid_hide_author          = get_post_meta($postid, 'pic_postgrid_hide_author', true);
		$pic_postgrid_color_author         = get_post_meta($postid, 'pic_postgrid_color_author', true);
		$pic_postgrid_hide_postdate        = get_post_meta($postid, 'pic_postgrid_hide_postdate', true);
		$pic_postgrid_color_postdate       = get_post_meta($postid, 'pic_postgrid_color_postdate', true);
		
		// options
		$pic_postgrid_hide_readmore        = get_post_meta($postid, 'pic_postgrid_hide_readmore', true);
		$pic_postgrid_color_readmore       = get_post_meta($postid, 'pic_postgrid_color_readmore', true);
		$pic_postgrid_color_readmore_hover = get_post_meta($postid, 'pic_postgrid_color_readmore_hover', true);
		$pic_postgrid_size_readmore        = get_post_meta($postid, 'pic_postgrid_size_readmore', true);
		
		// options
		$pic_postgrid_background_items     = get_post_meta($postid, 'pic_postgrid_background_items', true);
		$pic_postgrid_bordercolor_items    = get_post_meta($postid, 'pic_postgrid_bordercolor_items', true);
		$pic_postgrid_color_content        = get_post_meta($postid, 'pic_postgrid_color_content', true);
		$pic_postgrid_size_content         = get_post_meta($postid, 'pic_postgrid_size_content', true);
		$pic_postgrid_columns              = get_post_meta($postid, 'pic_postgrid_columns', true) ?: '3';
		$pic_postgrid_laptop_columns       = get_post_meta($postid, 'pic_postgrid_laptop_columns', true) ?: '3';
		$pic_postgrid_tablet_columns       = get_post_meta($postid, 'pic_postgrid_tablet_columns', true) ?: '2';
		$pic_postgrid_mobile_columns       = get_post_meta($postid, 'pic_postgrid_mobile_columns', true) ?: '1';
		$pic_postgrid_pagesitems           = get_post_meta($postid, 'pic_postgrid_pagesitems', true);

		// ---- Normalise / validate stored values ----
		$clamp_cols = function( $value, $default ) {
			$value = absint( $value );
			return ( $value >= 1 && $value <= 6 ) ? $value : $default;
		};
		$pic_postgrid_columns        = $clamp_cols( $pic_postgrid_columns, 3 );
		$pic_postgrid_laptop_columns = $clamp_cols( $pic_postgrid_laptop_columns, 3 );
		$pic_postgrid_tablet_columns = $clamp_cols( $pic_postgrid_tablet_columns, 2 );
		$pic_postgrid_mobile_columns = $clamp_cols( $pic_postgrid_mobile_columns, 1 );

		$pic_postgrid_styles  = in_array( (int) $pic_postgrid_styles, array( 1, 2, 3 ), true ) ? (int) $pic_postgrid_styles : 1;
		$pic_postgrid_orderby = in_array( $pic_postgrid_orderby, array( 'date', 'title', 'ID', 'author', 'name', 'menu_order', 'rand' ), true ) ? $pic_postgrid_orderby : 'date';
		$pic_postgrid_order   = ( 'ASC' === strtoupper( (string) $pic_postgrid_order ) ) ? 'ASC' : 'DESC';

		$max_posts = (int) apply_filters( 'pic_postgrid_free_max_posts', 100 );
		$pic_postgrid_pagesitems = absint( $pic_postgrid_pagesitems );
		if ( $pic_postgrid_pagesitems < 1 ) {
			$pic_postgrid_pagesitems = 12;
		}
		$pic_postgrid_pagesitems = min( $pic_postgrid_pagesitems, max( 1, $max_posts ) );

		// Values printed into the inline CSS must be plain numbers / known keywords / hex colors.
		$to_number = function( $value ) {
			return is_numeric( $value ) ? 0 + $value : '';
		};
		$pic_postgrid_size_title    = $to_number( $pic_postgrid_size_title );
		$pic_postgrid_height_title  = $to_number( $pic_postgrid_height_title );
		$pic_postgrid_size_readmore = $to_number( $pic_postgrid_size_readmore );
		$pic_postgrid_size_content  = $to_number( $pic_postgrid_size_content );

		$pic_postgrid_transform_title  = in_array( $pic_postgrid_transform_title, array( 'unset', 'capitalize', 'lowercase', 'uppercase' ), true ) ? $pic_postgrid_transform_title : 'unset';
		$pic_postgrid_fontweight_title = in_array( (string) $pic_postgrid_fontweight_title, array( 'unset', '400', '500', '600', '700', '800', '900' ), true ) ? $pic_postgrid_fontweight_title : 'unset';
		$pic_postgrid_fontstyle_title  = in_array( $pic_postgrid_fontstyle_title, array( 'normal', 'italic' ), true ) ? $pic_postgrid_fontstyle_title : 'normal';

		foreach ( array(
			'pic_postgrid_color_title', 'pic_postgrid_color_title_hover', 'pic_postgrid_color_author', 'pic_postgrid_color_postdate',
			'pic_postgrid_color_readmore', 'pic_postgrid_color_readmore_hover', 'pic_postgrid_background_items',
			'pic_postgrid_bordercolor_items', 'pic_postgrid_color_content',
		) as $color_var ) {
			$$color_var = (string) sanitize_hex_color( $$color_var );
		}

		// ---- Query ----
		$args = array(
			'post_type'           => 'post',
			'post_status'         => 'publish',
			'posts_per_page'      => $pic_postgrid_pagesitems,
			'orderby'             => $pic_postgrid_orderby,
			'order'               => $pic_postgrid_order,
			'ignore_sticky_posts' => true,
			'no_found_rows'       => true, // No pagination, so skip the expensive COUNT query.
		);

		if ( is_array( $pic_postgrid_catlist ) ) {
			$picgrid_query_cats = array_values( array_filter( array_map( 'absint', $pic_postgrid_catlist ) ) );
			if ( ! empty( $picgrid_query_cats ) ) {
				$args['tax_query'] = array(
					array(
						'taxonomy' => 'category',
						'field'    => 'term_id',
						'terms'    => $picgrid_query_cats,
					),
				);
			}
		}

		$pic_postquery = new WP_Query( $args );

		// Load frontend assets only when a grid is actually rendered.
		wp_enqueue_style( 'pic-grid-font' );
		wp_enqueue_style( 'pic-grid-public-css' );

		if ( ! $pic_postquery->have_posts() ) {
			return '<p class="picgrid-no-posts">' . esc_html__( 'No posts found.', 'post-grid-free' ) . '</p>';
		}

		ob_start();
		switch ( $pic_postgrid_styles ) {
			case 2:
				include __DIR__ . '/template/theme-2.php';
				break;
			case 3:
				include __DIR__ . '/template/theme-3.php';
				break;
			case 1:
			default:
				include __DIR__ . '/template/theme-1.php';
				break;
		}
		return ob_get_clean();
	}
	add_shortcode( 'picpostgirds', 'pic_postgrid_free_shortcode_attr' );
