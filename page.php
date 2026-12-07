<?php
/**
 * Standard Page Template (Elementor-Aware)
 *
 * @package Huurbaken
 */

get_header();

while ( have_posts() ) :
	the_post();
	$is_elementor = ( 'builder' === get_post_meta( get_the_ID(), '_elementor_edit_mode', true ) );
	if ( $is_elementor ) :
		the_content();
	else :
		?>
		<article id="post-<?php the_ID(); ?>" <?php post_class( 'hb-section hb-section-white' ); ?>>
			<div class="hb-container hb-narrow-container">
				<h1 class="hb-section-title"><?php the_title(); ?></h1>
				<div class="hb-entry-content"><?php the_content(); ?></div>
			</div>
		</article>
		<?php
	endif;
endwhile;

get_footer();
