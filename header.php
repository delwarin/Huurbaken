<?php
/**
 * Theme Header — Supports Separate Elementor Header Template via HFE (`header-footer-elementor`)
 *
 * @package Huurbaken
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="profile" href="https://gmpg.org/xfn/11">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<a class="skip-link screen-reader-text" href="#hb-main-content">
	<?php esc_html_e( 'Skip to content', 'huurbaken' ); ?>
</a>

<?php
if ( function_exists( 'hfe_header_enabled' ) && hfe_header_enabled() ) {
	hfe_render_header();
} elseif ( function_exists( 'elementor_theme_do_location' ) && elementor_theme_do_location( 'header' ) ) {
	// Rendered by Elementor Theme Builder if present.
} else {
	$cta_url = is_front_page() ? '#hb-assessment' : home_url( '/#hb-assessment' );
	?>
	<header class="hb-site-header" id="hb-site-header" role="banner">
		<div class="hb-container hb-header-inner">
			<div class="hb-brand">
				<?php if ( has_custom_logo() ) : ?>
					<?php the_custom_logo(); ?>
				<?php else : ?>
					<a class="hb-brand-link" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>">
						<?php echo huurbaken_get_brand_markup( 'dark' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					</a>
				<?php endif; ?>
			</div>

			<nav class="hb-primary-nav" aria-label="<?php esc_attr_e( 'Primary Navigation', 'huurbaken' ); ?>">
				<?php
				if ( has_nav_menu( 'primary' ) ) {
					wp_nav_menu(
						array(
							'theme_location' => 'primary',
							'menu_class'     => 'hb-nav-list',
							'container'      => false,
							'depth'          => 2,
						)
					);
				} else {
					?>
					<ul class="hb-nav-list">
						<li><a href="<?php echo esc_url( home_url( '/#hb-what-we-buy' ) ); ?>"><?php esc_html_e( 'What We Buy', 'huurbaken' ); ?></a></li>
						<li><a href="<?php echo esc_url( home_url( '/#hb-how-it-works' ) ); ?>"><?php esc_html_e( 'How It Works', 'huurbaken' ); ?></a></li>
						<li><a href="<?php echo esc_url( home_url( '/#hb-why-us' ) ); ?>"><?php esc_html_e( 'Why Us', 'huurbaken' ); ?></a></li>
						<li><a href="<?php echo esc_url( home_url( '/#hb-properties' ) ); ?>"><?php esc_html_e( 'Our Properties', 'huurbaken' ); ?></a></li>
						<li><a href="<?php echo esc_url( home_url( '/#hb-faq' ) ); ?>"><?php esc_html_e( 'FAQ', 'huurbaken' ); ?></a></li>
					</ul>
					<?php
				}
				?>
			</nav>

			<div class="hb-header-actions">
				<div class="hb-lang-switch" aria-label="<?php esc_attr_e( 'Language Switcher', 'huurbaken' ); ?>">
					<a href="<?php echo esc_url( add_query_arg( 'lang', 'nl', home_url( '/' ) ) ); ?>" class="hb-lang-btn">NL</a>
					<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="hb-lang-btn is-active" aria-current="true">EN</a>
				</div>

				<a class="hb-btn hb-btn-primary hb-btn-sm" href="<?php echo esc_url( $cta_url ); ?>">
					<?php esc_html_e( 'Sell Your Property', 'huurbaken' ); ?>
					<span aria-hidden="true">→</span>
				</a>

				<button class="hb-menu-toggle" id="hb-menu-toggle" type="button" aria-expanded="false" aria-controls="hb-mobile-drawer" aria-label="<?php esc_attr_e( 'Toggle navigation menu', 'huurbaken' ); ?>">
					<span></span><span></span><span></span>
				</button>
			</div>
		</div>

		<div class="hb-mobile-drawer" id="hb-mobile-drawer" hidden>
			<div class="hb-container">
				<?php
				if ( has_nav_menu( 'primary' ) ) {
					wp_nav_menu(
						array(
							'theme_location' => 'primary',
							'menu_class'     => 'hb-mobile-nav-list',
							'container'      => false,
							'depth'          => 2,
						)
					);
				} else {
					?>
					<ul class="hb-mobile-nav-list">
						<li><a href="<?php echo esc_url( home_url( '/#hb-what-we-buy' ) ); ?>"><?php esc_html_e( 'What We Buy', 'huurbaken' ); ?></a></li>
						<li><a href="<?php echo esc_url( home_url( '/#hb-how-it-works' ) ); ?>"><?php esc_html_e( 'How It Works', 'huurbaken' ); ?></a></li>
						<li><a href="<?php echo esc_url( home_url( '/#hb-why-us' ) ); ?>"><?php esc_html_e( 'Why Us', 'huurbaken' ); ?></a></li>
						<li><a href="<?php echo esc_url( home_url( '/#hb-properties' ) ); ?>"><?php esc_html_e( 'Our Properties', 'huurbaken' ); ?></a></li>
						<li><a href="<?php echo esc_url( home_url( '/#hb-faq' ) ); ?>"><?php esc_html_e( 'FAQ', 'huurbaken' ); ?></a></li>
					</ul>
					<?php
				}
				?>
				<div class="hb-mobile-lang-row">
					<div class="hb-lang-switch hb-lang-switch-mobile" aria-label="<?php esc_attr_e( 'Language Switcher', 'huurbaken' ); ?>">
						<a href="<?php echo esc_url( add_query_arg( 'lang', 'nl', home_url( '/' ) ) ); ?>" class="hb-lang-btn">NL</a>
						<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="hb-lang-btn is-active" aria-current="true">EN</a>
					</div>
				</div>
				<a class="hb-btn hb-btn-primary hb-btn-full" href="<?php echo esc_url( $cta_url ); ?>">
					<?php esc_html_e( 'Sell Your Property →', 'huurbaken' ); ?>
				</a>
			</div>
		</div>
	</header>
	<?php
}
?>
<main id="hb-main-content" class="hb-main-content" role="main">
