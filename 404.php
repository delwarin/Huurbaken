<?php
/**
 * 404 Template
 *
 * @package Huurbaken
 */

get_header();
?>
<section class="hb-section hb-section-cream" style="text-align:center;">
	<div class="hb-container hb-narrow-container">
		<span class="hb-eyebrow">404</span>
		<h1 class="hb-section-title"><?php esc_html_e( 'Page not found.', 'huurbaken' ); ?></h1>
		<p class="hb-section-body" style="margin:14px auto 28px;">
			<?php esc_html_e( 'Return to the homepage or browse our German residential properties.', 'huurbaken' ); ?>
		</p>
		<a class="hb-btn hb-btn-primary" href="<?php echo esc_url( home_url( '/' ) ); ?>">
			<?php esc_html_e( 'Return Home →', 'huurbaken' ); ?>
		</a>
	</div>
</section>
<?php
get_footer();
