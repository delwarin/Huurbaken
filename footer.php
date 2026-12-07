<?php
/**
 * Theme Footer — Supports Separate Elementor Footer Template via HFE (`header-footer-elementor`)
 *
 * @package Huurbaken
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
</main><!-- #hb-main-content -->

<?php
if ( function_exists( 'hfe_footer_enabled' ) && hfe_footer_enabled() ) {
	hfe_render_footer();
} elseif ( function_exists( 'elementor_theme_do_location' ) && elementor_theme_do_location( 'footer' ) ) {
	// Rendered by Elementor Theme Builder if present.
} else {
	?>
	<footer class="hb-site-footer" role="contentinfo">
		<div class="hb-container hb-footer-bar">
			<div class="hb-footer-left">
				<span class="hb-footer-title">Huurbaken — Direct Property Buyer</span>
				<span class="hb-footer-meta-line">
					<?php esc_html_e( 'Friedrichstraße 123, 10117 Berlin, Germany · info@huurbaken.com · +49 30 5683 7890', 'huurbaken' ); ?>
				</span>
				<span class="hb-footer-copy">
					<?php
					printf(
						/* translators: %s: current year */
						esc_html__( '© %s Huurbaken GmbH. All rights reserved.', 'huurbaken' ),
						esc_html( gmdate( 'Y' ) )
					);
					?>
				</span>
			</div>

			<div class="hb-footer-right">
				<?php
				if ( has_nav_menu( 'footer_legal' ) ) {
					wp_nav_menu(
						array(
							'theme_location' => 'footer_legal',
							'menu_class'     => 'hb-footer-inline-links',
							'container'      => false,
							'depth'          => 1,
						)
					);
				} else {
					?>
					<ul class="hb-footer-inline-links">
						<li><a href="<?php echo esc_url( home_url( '/#hb-what-we-buy' ) ); ?>"><?php esc_html_e( 'What We Buy', 'huurbaken' ); ?></a></li>
						<li><a href="<?php echo esc_url( home_url( '/#hb-properties' ) ); ?>"><?php esc_html_e( 'Properties', 'huurbaken' ); ?></a></li>
						<li><a href="<?php echo esc_url( get_privacy_policy_url() ? get_privacy_policy_url() : home_url( '/privacy-policy/' ) ); ?>"><?php esc_html_e( 'Privacy Policy', 'huurbaken' ); ?></a></li>
						<li><a href="<?php echo esc_url( home_url( '/#hb-assessment' ) ); ?>"><?php esc_html_e( 'Imprint', 'huurbaken' ); ?></a></li>
					</ul>
					<?php
				}
				?>
			</div>
		</div>
	</footer>
	<?php
}

wp_footer();
?>
</body>
</html>
