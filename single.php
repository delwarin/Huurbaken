<?php
/**
 * Single Post Template
 *
 * @package Huurbaken
 */

get_header();
while ( have_posts() ) :
	the_post();
	?>
	<article id="post-<?php the_ID(); ?>" <?php post_class( 'hb-section hb-section-white' ); ?>>
		<div class="hb-container hb-narrow-container">
			<span class="hb-eyebrow"><?php echo esc_html( get_the_date() ); ?></span>
			<h1 class="hb-section-title"><?php the_title(); ?></h1>
			<div class="hb-entry-content"><?php the_content(); ?></div>
		</div>
	</article>
	<?php
endwhile;
get_footer();
