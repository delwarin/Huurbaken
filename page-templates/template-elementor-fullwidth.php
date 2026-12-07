<?php
/**
 * Template Name: Huurbaken Elementor Full Width
 * Template Post Type: page
 *
 * @package Huurbaken
 */

get_header();

while ( have_posts() ) :
	the_post();
	the_content();
endwhile;

get_footer();
