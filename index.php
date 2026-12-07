<?php
/**
 * Main Fallback Template
 *
 * @package Huurbaken
 */

get_header();
?>
<section class="hb-section hb-section-cream">
	<div class="hb-container">
		<?php if ( have_posts() ) : ?>
			<div class="hb-section-header">
				<span class="hb-eyebrow"><?php esc_html_e( 'UPDATES', 'huurbaken' ); ?></span>
				<h1 class="hb-section-title"><?php echo esc_html( get_bloginfo( 'name' ) ); ?></h1>
			</div>
			<div class="hb-post-grid">
				<?php while ( have_posts() ) : the_post(); ?>
					<article id="post-<?php the_ID(); ?>" <?php post_class( 'hb-post-card' ); ?>>
						<div class="hb-post-body">
							<h2 class="hb-post-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
							<p class="hb-post-excerpt"><?php echo esc_html( get_the_excerpt() ); ?></p>
							<a class="hb-inline-link" href="<?php the_permalink(); ?>"><?php esc_html_e( 'Read More →', 'huurbaken' ); ?></a>
						</div>
					</article>
				<?php endwhile; ?>
			</div>
			<div class="hb-pagination"><?php the_posts_pagination(); ?></div>
		<?php else : ?>
			<div class="hb-empty-state">
				<h2><?php esc_html_e( 'Welcome to Huurbaken', 'huurbaken' ); ?></h2>
				<p><?php esc_html_e( 'Go to Appearance → Huurbaken Setup to install required plugins and import the Elementor starter design.', 'huurbaken' ); ?></p>
				<?php if ( current_user_can( 'edit_theme_options' ) ) : ?>
					<a class="hb-btn hb-btn-primary" href="<?php echo esc_url( admin_url( 'themes.php?page=huurbaken-setup' ) ); ?>">
						<?php esc_html_e( 'Open Huurbaken Setup', 'huurbaken' ); ?>
					</a>
				<?php endif; ?>
			</div>
		<?php endif; ?>
	</div>
</section>
<?php
get_footer();
