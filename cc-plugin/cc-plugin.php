<?php
/*
Plugin Name: CC Metro Tools
Description: A custom plugin for Assignment 4.
Version: 1.0
Author: Charley Corneil
*/

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/*
 * Action Hook
 */
function cc_footer_message() {
    echo '<p style="text-align:center; font-size:15px; padding:10px; color: #526647; font-family: Arial, sans-serif;">Thanks for reading The Metro Report! Have a Great Day!</p>';
}
add_action( 'wp_footer', 'cc_footer_message' );

/*
 * Filter Hook
 */
function cc_reading_time_bar( $content ) {
    if ( is_single() && in_the_loop() && is_main_query() ) {

        $word_count = str_word_count( wp_strip_all_tags( $content ) );
        $reading_time = ceil( $word_count / 500 );

        $bar = '<div style="background:#f4f4f4; border-left:4px solid #48963f; padding:12px; margin-bottom:20px;">';
        $bar .= '<strong>Read Time:</strong> ' . esc_html( $reading_time ) . ' minute(s)';
        $bar .= ' | ';
        $bar .= '<strong>Word Count:</strong> ' . esc_html( $word_count );
        $bar .= '</div>';

        return $bar . $content;
    }

    return $content;
}
add_filter( 'the_content', 'cc_reading_time_bar' );

/*
 * Shortcode
 */
function cc_note_shortcode( $atts ) {

    $atts = shortcode_atts(
        array(
            'text' => 'Editors Note'
        ),
        $atts,
        'cc_note'
    );

    $output = '<div style="display:inline-block; background: #48963f; color: #ffffff; padding:10px 16px; font-weight:bold; margin:10px 0;">';
    $output .= esc_html( $atts['text'] );
    $output .= '</div>';

    return $output;
}
add_shortcode( 'cc_note', 'cc_note_shortcode' );