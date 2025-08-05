<?php

  $property_listing_elementor_theme_custom_setting_css = '';

	// Global Color
	$property_listing_elementor_theme_color = get_theme_mod('property_listing_elementor_theme_color', '#33A6FF');

	$property_listing_elementor_theme_custom_setting_css .=':root {';
		$property_listing_elementor_theme_custom_setting_css .='--primary-theme-color: '.esc_attr($property_listing_elementor_theme_color ).'!important;';
	$property_listing_elementor_theme_custom_setting_css .='}';

	// Scroll to top alignment
	$property_listing_elementor_scroll_alignment = get_theme_mod('property_listing_elementor_scroll_alignment', 'right');

    if($property_listing_elementor_scroll_alignment == 'right'){
        $property_listing_elementor_theme_custom_setting_css .='.scroll-up{';
            $property_listing_elementor_theme_custom_setting_css .='right: 30px;!important;';
			$property_listing_elementor_theme_custom_setting_css .='left: auto;!important;';
        $property_listing_elementor_theme_custom_setting_css .='}';
    }else if($property_listing_elementor_scroll_alignment == 'center'){
        $property_listing_elementor_theme_custom_setting_css .='.scroll-up{';
            $property_listing_elementor_theme_custom_setting_css .='left: calc(50% - 10px) !important;';
        $property_listing_elementor_theme_custom_setting_css .='}';
    }else if($property_listing_elementor_scroll_alignment == 'left'){
        $property_listing_elementor_theme_custom_setting_css .='.scroll-up{';
            $property_listing_elementor_theme_custom_setting_css .='left: 30px;!important;';
			$property_listing_elementor_theme_custom_setting_css .='right: auto;!important;';
        $property_listing_elementor_theme_custom_setting_css .='}';
    }