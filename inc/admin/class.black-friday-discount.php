<?php

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly 

if ( ! class_exists('WPB_WMCA_Black_Friday_Discount' ) ) {
	class WPB_WMCA_Black_Friday_Discount {
		function __construct() {
			add_action( 'admin_notices', [ $this, 'bf_discount_notice' ] );
			add_action( 'admin_init', [ $this, 'bf_discount_notice_dismissed' ] );
			add_action( 'admin_enqueue_scripts', [ $this, 'admin_enqueue_scripts' ] );
		}

		public function bf_discount_notice(){
			$user_id = get_current_user_id();
		    if ( ! get_user_meta( $user_id, 'bf_2023_discount_notice_dismissed' ) ){
		        printf(
		        	'<div class="wpb-wmca-bf-discount-notice updated notice is-dismissible"><h3>%s</h3><p>%s <a target="_blank" href="%s">%s</a>!</p><p>%s<b>%s</b></p><a class="notice-dismiss" title="%s" href="%s"></a></div>',
		        	esc_html__( 'WPBean: Our Cyber Monday Campaign is Live.', 'wpb-accordion-menu-or-category' ),
		        	esc_html__( 'Get a 30% exclusive discount on the premium version of the', 'wpb-accordion-menu-or-category' ),
		        	'https://wpbean.com/downloads/wpb-accordion-menu-category-pro/?utm_content=WPB+Accordion+Menu+Pro&utm_campaign=CM2023&utm_medium=discount-notie&utm_source=FreeVersion',
		        	esc_html__( 'WPB Accordion Menu or Category', 'wpb-accordion-menu-or-category' ),
		        	esc_html__( 'Use discount code - ', 'wpb-accordion-menu-or-category' ),
		        	'CM2023',
		        	esc_html__( 'Use discount code - ', 'wpb-accordion-menu-or-category' ),
		        	esc_url( add_query_arg( 'wpb-wmca-bf-discount-admin-notice-dismissed', 'true' ) ),
		        );
		    }
		}

		public function bf_discount_notice_dismissed() {
		    $user_id = get_current_user_id();
		    if ( isset( $_GET['wpb-wmca-bf-discount-admin-notice-dismissed'] ) ){
		      add_user_meta( $user_id, 'bf_2023_discount_notice_dismissed', 'true', true );
		    }
		    //delete_user_meta( $user_id, 'bf_2023_discount_notice_dismissed' );
		}

		public function admin_enqueue_scripts() {
        	wp_enqueue_style( 'wpb-wmca-settings', plugins_url( 'assets/css/settings.css', __FILE__ ), array(), '1.0' );
    	}
	}
}