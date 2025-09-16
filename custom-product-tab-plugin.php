<?php 

/**
 * Plugin Name: Custom Product Tab Plugin
 * Drescription: a plugin to add custom product tabs in woocommerce product page 
 * Version: 1.0.0
 * Author: Muslim khan
 * License: GPL2
 * Text Domain: custom-product-tab-plugin
 */


 if( ! defined( 'ABSPATH' ) ) {
     exit; // Exit if accessed directly
 }


 if( !class_exists( 'Woocommerce_custom_product_tab' ) ) {


     class Woocommerce_custom_product_tab {

          public function __construct() {

               add_filter( 'woocommerce_product_tabs', array( $this, 'woocommerce_product_tabs_custom' ) );
          }




          //woocommerce_product_tabs_custom
          public function woocommerce_product_tabs_custom($tabs) {

               // FAQ Tab
               $tabs['faq_tab'] = array(
                    'title' => __('FAQ', 'custom-product-tab-plugin' ),
                    'priority' => 50,
                    'callback' => array( $this, 'custom_product_tab_content' ),
               );



               // Warranty Tab
               $tabs['warranty_tab'] = array(
                    'title' => __('Warranty', 'custom-product-tab-plugin' ),
                    'priority' => 50,
                    'callback' => array( $this, 'Warranty_tab_content' ),
               );


                // Video Guide Tab
               $tabs['video_tab'] = array(
                    'title' => __('Video Guide', 'custom-product-tab-plugin' ),
                    'priority' => 50,
                    'callback' => array( $this, 'video_tab_content' ),
               );
               return $tabs;    
          }
          

          //custom_product_tab_content
          public function custom_product_tab_content() {
               echo '<h2>' .__('Frequently Asked Questions'), 'custom-product-tab' . '</h2>';

               echo '<ul
                        
                    <li><strong>Q:</strong> How do I use this product?<br><strong>A:</strong> Please check the user manual inside the package.</li>
                    <li><strong>Q:</strong> Is there any return policy?<br><strong>A:</strong> Yes, you can return within 7 days.</li>
               </ul>';
          }



          //Warranty_tab_content
          public function Warranty_tab_content() {
            echo '<h2>' . __( 'Warranty Information', 'custom-product-tab' ) . '</h2>';
            echo '<p>This product comes with a <strong>1-year warranty</strong> covering manufacturing defects only.</p>';
          }


          //video_tab_content
          public function video_tab_content() {
               echo '<h2>' . __( 'Video Guide', 'custom-product-tab' ) . '</h2>';
               echo '<p>Watch the step-by-step guide below:</p>';
               echo '<iframe width="560" height="315" src="https://www.youtube.com/embed/dQw4w9WgXcQ" 
                         title="Video Guide" frameborder="0" allowfullscreen></iframe>';
   
          }


     }
 }

 new Woocommerce_custom_product_tab();


?>