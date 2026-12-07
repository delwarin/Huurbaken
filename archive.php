<?php
/**
 * Generic Archive Template
 *
 * @package Huurbaken
 */

get_header();
?>
<section class="hb-section hb-section-cream">
	<div class="hb-container">
		<h1 class="hb-section-title"><?php the_archive_title(); ?></h1>
		<?php if ( have_posts() ) : ?>
			<div class="hb-post-grid" style="margin-top:32px;">
				<?php while ( have_posts() ) : the_post(); ?>
					<article class="hb-post-card">
						<div class="hb-post-body">
							<h2 class="hb-post-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
							<p class="hb-post-excerpt"><?php echo esc_html( get_the_excerpt() ); ?></p>
							<a class="hb-inline-link" href="<?php the_permalink(); ?>"><?php esc_html_e( 'Read More →', 'huurbaken' ); ?></a>
						</div>
					</article>
				<?php endwhile; ?>
			</div>
			<div class="hb-pagination"><?php the_posts_pagination(); ?></div>
		<?php endif; ?>
	</div>
</section>
<?php
get_footer();
