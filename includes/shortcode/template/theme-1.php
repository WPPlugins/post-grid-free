<?php
    if( !defined( 'ABSPATH' ) ){
    	exit;
	}
?>

	<style>
		.picgrid-st1-area-<?php echo esc_attr($postid); ?>{
		    display: flex;
		    flex-wrap: wrap;
		    overflow: hidden;
		}
		.picgrid-st1-area-<?php echo esc_attr($postid); ?> .picgrid-single-items {
		    background: <?php echo esc_attr( $pic_postgrid_background_items ); ?>;
		    border: 1px solid <?php echo esc_attr( $pic_postgrid_bordercolor_items ); ?>;
		    transition: .3s all ease;
		}
		.picgrid-st1-area-<?php echo esc_attr($postid); ?> .picgrid-single-items .picgrid-items-thumbnail{
			position: relative;
			transition: .3s all ease;
			overflow: hidden;
		}
		.picgrid-st1-area-<?php echo esc_attr($postid); ?> .picgrid-single-items .picgrid-items-thumbnail img{
			transition: .3s all ease;
		}
		.picgrid-st1-area-<?php echo esc_attr($postid); ?> .picgrid-single-items:hover .picgrid-items-thumbnail img {
			transition: .3s all ease;
		    transform: scale(1.2);
		}
		.picgrid-st1-area-<?php echo esc_attr($postid); ?> .picgrid-item-content {
		    display: block;
		    overflow: hidden;
		    padding: 25px;
		}
		.picgrid-st1-area-<?php echo esc_attr($postid); ?> .picgrid-item-content h2.picgrid-title {
		    line-height: unset;
		}
		.picgrid-st1-area-<?php echo esc_attr($postid); ?> .picgrid-item-content h2.picgrid-title a {
		    color: <?php echo esc_attr( $pic_postgrid_color_title ); ?>;
		    text-transform: <?php echo esc_attr( $pic_postgrid_transform_title ); ?>;
		    line-height: <?php echo esc_attr( $pic_postgrid_height_title ); ?>px;
		    font-size: <?php echo esc_attr( $pic_postgrid_size_title ); ?>px;
		    font-weight: <?php echo esc_attr( $pic_postgrid_fontweight_title ); ?>;
		    font-style: <?php echo esc_attr( $pic_postgrid_fontstyle_title ); ?>;
		}
		.picgrid-st1-area-<?php echo esc_attr($postid); ?> .picgrid-item-content h2.picgrid-title a:hover {
		  	color: <?php echo esc_attr( $pic_postgrid_color_title_hover ); ?>;
		}
		.picgrid-st1-area-<?php echo esc_attr($postid); ?> .picgrid-item-content ul.picgrid-author-meta{
		    margin:0;
		    padding:0;
		}
		.picgrid-st1-area-<?php echo esc_attr($postid); ?> .picgrid-item-content ul.picgrid-author-meta li{
		    list-style: none;
		    display: inline-block;
		    margin-right:10px;
		}
		.picgrid-st1-area-<?php echo esc_attr($postid); ?> .picgrid-item-content ul.picgrid-author-meta li:last-child{
		    margin-right:0px;
		}
		.picgrid-st1-area-<?php echo esc_attr($postid); ?> .picgrid-item-content ul.picgrid-author-meta li.post-author a{
		    font-size: 14px;
		    text-transform: capitalize;
		    color: <?php echo esc_attr( $pic_postgrid_color_author ); ?>;
		}
		.picgrid-st1-area-<?php echo esc_attr($postid); ?> .picgrid-item-content ul.picgrid-author-meta li.post-date {
		    font-size: 14px;
		    text-transform: capitalize;
		    color: <?php echo esc_attr( $pic_postgrid_color_postdate ); ?>;
		}
		.picgrid-st1-area-<?php echo esc_attr($postid); ?> .picgrid-item-content ul.picgrid-author-meta li.post-comments {
		    font-size: 14px;
		    text-transform: capitalize;
		    color: <?php echo esc_attr( $pic_postgrid_color_postdate ); ?>;
		}
		.picgrid-st1-area-<?php echo esc_attr($postid); ?> .picgrid-item-content ul.picgrid-author-meta li.post-author i.fa,
		.picgrid-st1-area-<?php echo esc_attr($postid); ?> .picgrid-item-content ul.picgrid-author-meta li.post-date i.fa,
		.picgrid-st1-area-<?php echo esc_attr($postid); ?> .picgrid-item-content ul.picgrid-author-meta li.post-comments i.fa{
		    margin-right: 5px;
		    font-size: 15px;
		}
		.picgrid-st1-area-<?php echo esc_attr($postid); ?> .picgrid-item-content .picgrid-post-content p {
		    font-size: <?php echo esc_attr( $pic_postgrid_size_content ); ?>px;
		    color: <?php echo esc_attr( $pic_postgrid_color_content ); ?>;
		    margin-bottom: 15px;
		}
		.picgrid-st1-area-<?php echo esc_attr($postid); ?> .picgrid-item-content .picgrid-readmore-btn a {
		    color: <?php echo esc_attr( $pic_postgrid_color_readmore ); ?>;
		    font-size: <?php echo esc_attr( $pic_postgrid_size_readmore ); ?>px;
		    font-weight: 500;
		}
		.picgrid-st1-area-<?php echo esc_attr($postid); ?> .picgrid-item-content .picgrid-readmore-btn a:hover {
		    color: <?php echo esc_attr( $pic_postgrid_color_readmore_hover ); ?>;
		}
		.picgrid-st1-area-<?php echo esc_attr($postid); ?> .picgrid-item-content .picgrid-readmore-btn a i.fa{
		    margin-left:5px;
		    font-size: 12px;
		}
	</style>

	<div class="picgrid-st1-area-<?php echo esc_attr($postid); ?>">
		<?php
		while ( $pic_postquery->have_posts() ) : $pic_postquery->the_post();
			$content = get_the_content(get_the_ID());
		?>
		<div class="picgrids-col-lg-<?php echo esc_attr( $pic_postgrid_columns ); ?> picgrids-col-md-<?php echo esc_attr( $pic_postgrid_laptop_columns ); ?> picgrids-col-sm-<?php echo esc_attr( $pic_postgrid_tablet_columns ); ?> picgrids-col-xs-<?php echo esc_attr( $pic_postgrid_mobile_columns ); ?>">
			<div class="picgrid-single-items">
				<?php if(has_post_thumbnail()) : ?>
					<div class="picgrid-items-thumbnail">
						<?php the_post_thumbnail(); ?>
					</div>
				<?php endif; ?>
				<div class="picgrid-item-content">
					<ul class="picgrid-author-meta">
						<li class="post-author"><i class="fa fa-user"></i><?php the_author_posts_link(); ?></li>
						<li class="post-date"><i class="fa fa-clock-o"></i><?php echo esc_html ( get_the_date() ); ?></li>
						<li class="post-comments"><i class="fa fa-comments"></i><?php comments_number( '0 Comments', '1 Comment', '% Comments' ); ?></li>
					</ul>
					<h2 class="picgrid-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
					<div class="picgrid-post-content">
						<p><?php echo wp_trim_words( $content, '20', '' ); ?></p>
					</div>
					<?php if( $pic_postgrid_hide_readmore == 1 ) : ?>
						<div class="picgrid-readmore-btn">
							<a href="<?php the_permalink();?>"><?php echo esc_html__( 'Read More', 'post-grid-free' ); ?> <i class="fa fa-arrow-right"></i></a>
						</div>
					<?php endif; ?>
				</div>
			</div>
		</div>
		<?php endwhile; wp_reset_postdata(); ?>
	</div>