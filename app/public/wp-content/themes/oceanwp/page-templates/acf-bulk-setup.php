<?php
/**
 * Bulk ACF Field Creation for Manual Properties
 * Based on resales-online form structure
 */

if (!defined('ABSPATH')) {
    exit;
}

// Test if file is loaded - this should show immediately
add_action('wp_head', function() {
    echo '<!-- ACF Bulk Setup file loaded successfully -->';
});

/**
 * Create all ACF field groups for manual properties
 * Call this function once to set up all fields
 */
function create_manual_property_acf_fields() {
    // Add debugging
    error_log('=== ACF Pro Field Creation Started ===');
    
    if (!function_exists('acf_add_local_field_group')) {
        error_log('ACF function not available');
        return;
    }
    
    error_log('ACF Pro function available, creating enhanced field groups...');

    // Details Tab
    error_log('Creating Details field group...');
    create_details_field_group();
    
    // Pricing Tab  
    error_log('Creating Pricing field group...');
    create_pricing_field_group();
    
    // Features Tab (Pro version with flexible content)
    error_log('Creating Features field group...');
    create_features_field_group_pro();
    
    // Descriptions Tab
    error_log('Creating Descriptions field group...');
    create_descriptions_field_group();
    
    // Media Gallery Tab (Pro version)
    error_log('Creating Media Gallery field group...');
    create_media_gallery_field_group();
    
    // Documents Tab (Pro repeater version)
    error_log('Creating Documents field group...');
    create_documents_field_group_pro();
    
    // Address Tab
    error_log('Creating Address field group...');
    create_address_field_group();
    
    // Contacts Tab
    error_log('Creating Contacts field group...');
    create_contacts_field_group();
    
    error_log('=== ACF Pro Field Creation Completed ===');
    
    // Add admin notice to confirm creation
    add_action('admin_notices', function() {
        echo '<div class="notice notice-success is-dismissible"><p><strong>ACF Pro Setup:</strong> Enhanced field groups created successfully! 🎉</p></div>';
    });
}

/**
 * Details Tab Fields
 */
function create_details_field_group() {
    acf_add_local_field_group([
        'key' => 'group_property_details',
        'title' => 'Property Details',
        'fields' => [
            // Country
            [
                'key' => 'field_country',
                'label' => 'Country',
                'name' => 'country',
                'type' => 'select',
                'required' => 0, // Changed from 1 to 0 to make optional
                'choices' => ['Spain' => 'Spain'],
                'default_value' => '' // Removed default to prevent conflicts
            ],
            // Province
            [
                'key' => 'field_province',
                'label' => 'Province',
                'name' => 'province',
                'type' => 'select',
                'required' => 0, // Changed from 1 to 0 to make optional
                'choices' => [
                    'Málaga' => 'Málaga',
                    'Alicante' => 'Alicante',
                    'Barcelona' => 'Barcelona',
                    // Add more provinces
                ]
            ],
            // Location  
            [
                'key' => 'field_location',
                'label' => 'Location',
                'name' => 'location',
                'type' => 'select',
                'required' => 0, // Changed from 1 to 0 to make optional
                'choices' => []
            ],
            // Type
            [
                'key' => 'field_type',
                'label' => 'Type',
                'name' => 'type',
                'type' => 'select',
                'required' => 0, // Changed from 1 to 0 to make optional
                'choices' => [
                    'Apartment' => 'Apartment',
                    'House' => 'House', 
                    'Plot' => 'Plot',
                    'Commercial' => 'Commercial'
                ]
            ],
            // SubType
            [
                'key' => 'field_subtype',
                'label' => 'SubType',
                'name' => 'subtype',
                'type' => 'select',
                'required' => 0, // Changed from 1 to 0 to make optional
                'choices' => []
            ],
            // Beds
            [
                'key' => 'field_beds',
                'label' => 'Beds',
                'name' => 'beds',
                'type' => 'number',
                'required' => 0, // Changed from 1 to 0 to make optional
                'min' => 0,
                'max' => 20
            ],
            // Baths
            [
                'key' => 'field_baths',
                'label' => 'Baths',
                'name' => 'baths',
                'type' => 'number',
                'required' => 0, // Changed from 1 to 0 to make optional
                'min' => 0,
                'max' => 20
            ],
            // Built Size
            [
                'key' => 'field_built_sqm',
                'label' => 'Built (m²)',
                'name' => 'built_sqm',
                'type' => 'number',
                'required' => 0, // Changed from 1 to 0 to make optional
                'min' => 0
            ],
            // Terrace
            [
                'key' => 'field_terrace_sqm',
                'label' => 'Terrace (m²)',
                'name' => 'terrace_sqm',
                'type' => 'number',
                'min' => 0
            ],
            // Floor Number
            [
                'key' => 'field_floor',
                'label' => 'Floor No',
                'name' => 'floor',
                'type' => 'number',
                'required' => 0, // Changed from 1 to 0 to make optional
                'min' => 0
            ],
            // Levels
            [
                'key' => 'field_levels',
                'label' => 'Levels',
                'name' => 'levels',
                'type' => 'number',
                'required' => 0, // Changed from 1 to 0 to make optional
                'min' => 0
            ],
            // Completed Status
            [
                'key' => 'field_completed',
                'label' => 'Completed',
                'name' => 'completed',
                'type' => 'select',
                'required' => 0, // Changed from 1 to 0 to make optional
                'choices' => [
                    'Completed' => 'Completed',
                    'Under Construction' => 'Under Construction',
                    'Off Plan' => 'Off Plan'
                ]
            ],
            // Year
            [
                'key' => 'field_completion_year',
                'label' => 'Year',
                'name' => 'completion_year',
                'type' => 'select',
                'required' => 0, // Changed from 1 to 0 to make optional
                'choices' => get_year_choices(),
                'default_value' => '' // Removed default to prevent conflicts
            ],
            // Garden/Plot Size
            [
                'key' => 'field_garden_plot_sqm',
                'label' => 'Garden/Plot (m²)',
                'name' => 'garden_plot_sqm',
                'type' => 'number',
                'min' => 0
            ],
            // Energy Rating
            [
                'key' => 'field_energy_rating',
                'label' => 'Energy Rating',
                'name' => 'energy_rating',
                'type' => 'group',
                'sub_fields' => [
                    [
                        'key' => 'field_co2_rating',
                        'label' => 'CO2 Emissions',
                        'name' => 'co2_rating',
                        'type' => 'number'
                    ],
                    [
                        'key' => 'field_co2_letter',
                        'label' => 'CO2 Letter',
                        'name' => 'co2_letter',
                        'type' => 'select',
                        'choices' => ['A'=>'A','B'=>'B','C'=>'C','D'=>'D','E'=>'E','F'=>'F','G'=>'G']
                    ],
                    [
                        'key' => 'field_energy_consumption',
                        'label' => 'Energy Consumption',
                        'name' => 'energy_consumption',
                        'type' => 'number'
                    ],
                    [
                        'key' => 'field_energy_letter',
                        'label' => 'Energy Letter', 
                        'name' => 'energy_letter',
                        'type' => 'select',
                        'choices' => ['A'=>'A','B'=>'B','C'=>'C','D'=>'D','E'=>'E','F'=>'F','G'=>'G']
                    ]
                ]
            ]
        ],
        'location' => [
            [
                [
                    'param' => 'post_type',
                    'operator' => '==',
                    'value' => 'property'
                ]
            ]
        ]
    ]);
}

/**
 * Pricing Tab Fields
 */
function create_pricing_field_group() {
    acf_add_local_field_group([
        'key' => 'group_property_pricing',
        'title' => 'Property Pricing',
        'fields' => [
            // For Sale Section
            [
                'key' => 'field_for_sale',
                'label' => 'For Sale',
                'name' => 'for_sale',
                'type' => 'true_false',
                'default_value' => 0 // Changed from 1 to 0 to prevent auto-selection
            ],
            [
                'key' => 'field_sale_price',
                'label' => 'Sale Price (€)',
                'name' => 'sale_price',
                'type' => 'number',
                'min' => 0,
                'conditional_logic' => [[[
                    'field' => 'field_for_sale',
                    'operator' => '==',
                    'value' => '1'
                ]]]
            ],
            [
                'key' => 'field_commission',
                'label' => 'Commission (€)',
                'name' => 'commission',
                'type' => 'number',
                'min' => 0,
                'conditional_logic' => [[[
                    'field' => 'field_for_sale',
                    'operator' => '==',
                    'value' => '1'
                ]]]
            ],
            [
                'key' => 'field_commission_pct',
                'label' => 'Commission (%)',
                'name' => 'commission_pct',
                'type' => 'number',
                'min' => 0,
                'max' => 100,
                'conditional_logic' => [[[
                    'field' => 'field_for_sale',
                    'operator' => '==',
                    'value' => '1'
                ]]]
            ],
            // Community Fees
            [
                'key' => 'field_community_fees',
                'label' => 'Community Fees (€/month)',
                'name' => 'community_fees',
                'type' => 'number',
                'min' => 0
            ],
            // IBI Fees
            [
                'key' => 'field_ibi_fees',
                'label' => 'IBI Fees (€/year)',
                'name' => 'ibi_fees',
                'type' => 'number',
                'min' => 0
            ],
            // Garbage Tax
            [
                'key' => 'field_garbage_tax',
                'label' => 'Garbage Tax (€/year)',
                'name' => 'garbage_tax',
                'type' => 'number',
                'min' => 0
            ]
        ],
        'location' => [
            [
                [
                    'param' => 'post_type',
                    'operator' => '==',
                    'value' => 'property'
                ]
            ]
        ]
    ]);
}

/**
 * Features Tab Fields - ACF Pro Version with Flexible Content
 */
function create_features_field_group_pro() {
    acf_add_local_field_group([
        'key' => 'group_property_features_pro',
        'title' => 'Property Features',
        'fields' => [
            // Quick Features (Most Important)
            [
                'key' => 'field_quick_features',
                'label' => 'Quick Features',
                'name' => 'quick_features',
                'type' => 'checkbox',
                'instructions' => 'Select the most important features for quick filtering',
                'choices' => [
                    'frontline_beach' => 'Frontline Beach',
                    'frontline_golf' => 'Frontline Golf',
                    'sea_views' => 'Sea Views',
                    'pool' => 'Swimming Pool',
                    'garage' => 'Garage/Parking',
                    'furnished' => 'Furnished',
                    'new_construction' => 'New Construction',
                    'renovation_required' => 'Renovation Required',
                    'investment' => 'Investment Property',
                    'luxury' => 'Luxury Property'
                ],
                'layout' => 'horizontal',
                'wrapper' => [
                    'width' => '',
                    'class' => 'quick-features-grid',
                    'id' => ''
                ]
            ],
            
            // Flexible Content for Organized Features
            [
                'key' => 'field_property_features_flex',
                'label' => 'Detailed Features',
                'name' => 'property_features',
                'type' => 'flexible_content',
                'instructions' => 'Add and organize property features by category',
                'button_label' => 'Add Feature Category',
                'layouts' => [
                    // Location & Setting Layout
                    'layout_location' => [
                        'key' => 'layout_location',
                        'name' => 'location_setting',
                        'label' => 'Location & Setting',
                        'display' => 'block',
                        'sub_fields' => [
                            [
                                'key' => 'field_location_features',
                                'label' => 'Location Features',
                                'name' => 'location_features',
                                'type' => 'checkbox',
                                'choices' => [
                                    'beachfront' => 'Beachfront',
                                    'frontline_golf' => 'Frontline Golf',
                                    'town' => 'Town',
                                    'suburban' => 'Suburban',
                                    'country' => 'Country',
                                    'commercial_area' => 'Commercial Area',
                                    'beachside' => 'Beachside',
                                    'port' => 'Port',
                                    'village' => 'Village',
                                    'mountain_pueblo' => 'Mountain Pueblo',
                                    'close_to_golf' => 'Close To Golf',
                                    'close_to_port' => 'Close To Port',
                                    'close_to_shops' => 'Close To Shops',
                                    'close_to_sea' => 'Close To Sea',
                                    'close_to_town' => 'Close To Town',
                                    'close_to_schools' => 'Close To Schools',
                                    'close_to_skiing' => 'Close To Skiing',
                                    'close_to_forest' => 'Close To Forest',
                                    'marina' => 'Marina',
                                    'close_to_marina' => 'Close To Marina',
                                    'urbanisation' => 'Urbanisation',
                                    'front_line_beach_complex' => 'Front Line Beach Complex'
                                ],
                                'layout' => 'horizontal'
                            ]
                        ]
                    ],
                    
                    // Property Condition Layout
                    'layout_condition' => [
                        'key' => 'layout_condition',
                        'name' => 'property_condition',
                        'label' => 'Property Condition & Orientation',
                        'display' => 'block',
                        'sub_fields' => [
                            [
                                'key' => 'field_condition',
                                'label' => 'Property Condition',
                                'name' => 'condition',
                                'type' => 'radio',
                                'choices' => [
                                    'excellent' => 'Excellent',
                                    'good' => 'Good',
                                    'fair' => 'Fair',
                                    'renovation_required' => 'Renovation Required',
                                    'recently_renovated' => 'Recently Renovated',
                                    'recently_refurbished' => 'Recently Refurbished',
                                    'restoration_required' => 'Restoration Required',
                                    'new_construction' => 'New Construction'
                                ],
                                'layout' => 'horizontal',
                                'wrapper' => ['width' => '50%']
                            ],
                            [
                                'key' => 'field_orientation',
                                'label' => 'Orientation',
                                'name' => 'orientation',
                                'type' => 'checkbox',
                                'choices' => [
                                    'north' => 'North',
                                    'north_east' => 'North East',
                                    'east' => 'East',
                                    'south_east' => 'South East',
                                    'south' => 'South',
                                    'south_west' => 'South West',
                                    'west' => 'West',
                                    'north_west' => 'North West'
                                ],
                                'layout' => 'horizontal',
                                'wrapper' => ['width' => '50%']
                            ]
                        ]
                    ],
                    
                    // Pool & Outdoor Layout
                    'layout_pool_outdoor' => [
                        'key' => 'layout_pool_outdoor',
                        'name' => 'pool_outdoor',
                        'label' => 'Pool & Outdoor Features',
                        'display' => 'block',
                        'sub_fields' => [
                            [
                                'key' => 'field_pool_type',
                                'label' => 'Pool Type',
                                'name' => 'pool_type',
                                'type' => 'checkbox',
                                'choices' => [
                                    'communal' => 'Communal Pool',
                                    'private' => 'Private Pool',
                                    'indoor' => 'Indoor Pool',
                                    'heated' => 'Heated Pool',
                                    'room_for_pool' => 'Room For Pool',
                                    'childrens_pool' => 'Children\'s Pool'
                                ],
                                'layout' => 'horizontal',
                                'wrapper' => ['width' => '50%']
                            ],
                            [
                                'key' => 'field_garden_type',
                                'label' => 'Garden Features',
                                'name' => 'garden_features',
                                'type' => 'checkbox',
                                'choices' => [
                                    'communal_garden' => 'Communal Garden',
                                    'private_garden' => 'Private Garden',
                                    'landscaped' => 'Landscaped Garden',
                                    'easy_maintenance' => 'Easy Maintenance Garden',
                                    'terrace' => 'Terrace',
                                    'balcony' => 'Balcony',
                                    'solarium' => 'Solarium'
                                ],
                                'layout' => 'horizontal',
                                'wrapper' => ['width' => '50%']
                            ]
                        ]
                    ],
                    
                    // Views Layout
                    'layout_views' => [
                        'key' => 'layout_views',
                        'name' => 'property_views',
                        'label' => 'Property Views',
                        'display' => 'block',
                        'sub_fields' => [
                            [
                                'key' => 'field_views',
                                'label' => 'Available Views',
                                'name' => 'views',
                                'type' => 'checkbox',
                                'choices' => [
                                    'sea' => 'Sea View',
                                    'mountain' => 'Mountain View',
                                    'golf' => 'Golf View',
                                    'beach' => 'Beach View',
                                    'port' => 'Port View',
                                    'country' => 'Country View',
                                    'panoramic' => 'Panoramic View',
                                    'garden' => 'Garden View',
                                    'pool' => 'Pool View',
                                    'courtyard' => 'Courtyard View',
                                    'lake' => 'Lake View',
                                    'urban' => 'Urban View',
                                    'ski' => 'Ski View',
                                    'forest' => 'Forest View',
                                    'street' => 'Street View'
                                ],
                                'layout' => 'horizontal'
                            ]
                        ]
                    ],
                    
                    // Interior Features Layout
                    'layout_interior' => [
                        'key' => 'layout_interior',
                        'name' => 'interior_features',
                        'label' => 'Interior Features & Amenities',
                        'display' => 'block',
                        'sub_fields' => [
                            [
                                'key' => 'field_interior_features',
                                'label' => 'Interior Features',
                                'name' => 'interior_features',
                                'type' => 'checkbox',
                                'choices' => [
                                    'lift' => 'Lift/Elevator',
                                    'fitted_wardrobes' => 'Fitted Wardrobes',
                                    'storage_room' => 'Storage Room',
                                    'utility_room' => 'Utility Room',
                                    'ensuite_bathroom' => 'Ensuite Bathroom',
                                    'wood_flooring' => 'Wood Flooring',
                                    'marble_flooring' => 'Marble Flooring',
                                    'jacuzzi' => 'Jacuzzi',
                                    'bar' => 'Bar',
                                    'basement' => 'Basement',
                                    'fiber_optic' => 'Fiber Optic',
                                    'disabled_access' => 'Disabled Access'
                                ],
                                'layout' => 'horizontal',
                                'wrapper' => ['width' => '50%']
                            ],
                            [
                                'key' => 'field_climate_control',
                                'label' => 'Climate Control',
                                'name' => 'climate_control',
                                'type' => 'checkbox',
                                'choices' => [
                                    'air_conditioning' => 'Air Conditioning',
                                    'pre_installed_ac' => 'Pre Installed A/C',
                                    'hot_ac' => 'Hot A/C',
                                    'cold_ac' => 'Cold A/C',
                                    'central_heating' => 'Central Heating',
                                    'fireplace' => 'Fireplace',
                                    'underfloor_heating' => 'Underfloor Heating',
                                    'underfloor_heating_bathrooms' => 'U/F/H Bathrooms'
                                ],
                                'layout' => 'horizontal',
                                'wrapper' => ['width' => '50%']
                            ]
                        ]
                    ],
                    
                    // Furniture & Kitchen Layout
                    'layout_furniture' => [
                        'key' => 'layout_furniture',
                        'name' => 'furniture_kitchen',
                        'label' => 'Furniture & Kitchen',
                        'display' => 'block',
                        'sub_fields' => [
                            [
                                'key' => 'field_furniture_status',
                                'label' => 'Furniture Status',
                                'name' => 'furniture_status',
                                'type' => 'radio',
                                'choices' => [
                                    'fully_furnished' => 'Fully Furnished',
                                    'part_furnished' => 'Part Furnished',
                                    'not_furnished' => 'Not Furnished',
                                    'optional' => 'Optional'
                                ],
                                'layout' => 'horizontal',
                                'wrapper' => ['width' => '50%']
                            ],
                            [
                                'key' => 'field_kitchen_status',
                                'label' => 'Kitchen Status',
                                'name' => 'kitchen_status',
                                'type' => 'radio',
                                'choices' => [
                                    'fully_fitted' => 'Fully Fitted',
                                    'partially_fitted' => 'Partially Fitted',
                                    'not_fitted' => 'Not Fitted',
                                    'kitchen_lounge' => 'Kitchen-Lounge'
                                ],
                                'layout' => 'horizontal',
                                'wrapper' => ['width' => '50%']
                            ]
                        ]
                    ],
                    
                    // Security & Parking Layout
                    'layout_security_parking' => [
                        'key' => 'layout_security_parking',
                        'name' => 'security_parking',
                        'label' => 'Security & Parking',
                        'display' => 'block',
                        'sub_fields' => [
                            [
                                'key' => 'field_security_features',
                                'label' => 'Security Features',
                                'name' => 'security_features',
                                'type' => 'checkbox',
                                'choices' => [
                                    'gated_complex' => 'Gated Complex',
                                    'electric_blinds' => 'Electric Blinds',
                                    'entry_phone' => 'Entry Phone',
                                    'alarm_system' => 'Alarm System',
                                    '24_hour_security' => '24 Hour Security',
                                    'safe' => 'Safe'
                                ],
                                'layout' => 'horizontal',
                                'wrapper' => ['width' => '50%']
                            ],
                            [
                                'key' => 'field_parking_features',
                                'label' => 'Parking Features',
                                'name' => 'parking_features',
                                'type' => 'checkbox',
                                'choices' => [
                                    'underground' => 'Underground Parking',
                                    'garage' => 'Garage',
                                    'covered' => 'Covered Parking',
                                    'open' => 'Open Parking',
                                    'street' => 'Street Parking',
                                    'more_than_one' => 'More Than One Space',
                                    'communal' => 'Communal Parking',
                                    'private' => 'Private Parking',
                                    'ev_charge_point' => 'EV Charge Point'
                                ],
                                'layout' => 'horizontal',
                                'wrapper' => ['width' => '50%']
                            ]
                        ]
                    ]
                ]
            ]
        ],
        'location' => [
            [
                [
                    'param' => 'post_type',
                    'operator' => '==',
                    'value' => 'property'
                ]
            ]
        ],
        'menu_order' => 3,
        'position' => 'normal',
        'style' => 'default',
        'label_placement' => 'top',
        'instruction_placement' => 'label'
    ]);
}

/**
 * Descriptions Tab
 */
function create_descriptions_field_group() {
    acf_add_local_field_group([
        'key' => 'group_property_descriptions',
        'title' => 'Property Descriptions',
        'fields' => [
            [
                'key' => 'field_description_en',
                'label' => 'Description (English)',
                'name' => 'description_en',
                'type' => 'textarea',
                'required' => 0, // Changed from 1 to 0 to make optional
                'rows' => 6
            ],
            [
                'key' => 'field_description_es',
                'label' => 'Description (Spanish)', 
                'name' => 'description_es',
                'type' => 'textarea',
                'rows' => 6
            ],
            [
                'key' => 'field_description_pl',
                'label' => 'Description (Polish)',
                'name' => 'description_pl', 
                'type' => 'textarea',
                'rows' => 6
            ],
            [
                'key' => 'field_virtual_tour',
                'label' => 'Virtual Tour URL',
                'name' => 'virtual_tour',
                'type' => 'url'
            ],
            [
                'key' => 'field_video_tour',
                'label' => 'Video Tour URL',
                'name' => 'video_tour',
                'type' => 'url'
            ]
        ],
        'location' => [
            [
                [
                    'param' => 'post_type',
                    'operator' => '==',
                    'value' => 'property'
                ]
            ]
        ]
    ]);
}

/**
 * Documents Tab - ACF Pro Version with Repeater
 */
function create_documents_field_group_pro() {
    acf_add_local_field_group([
        'key' => 'group_property_documents_pro',
        'title' => 'Property Documents',
        'fields' => [
            [
                'key' => 'field_property_documents_repeater',
                'label' => 'Property Documents',
                'name' => 'property_documents',
                'type' => 'repeater',
                'instructions' => 'Upload and organize all property-related documents. You can add as many documents as needed.',
                'required' => 0,
                'collapsed' => 'field_doc_name',
                'min' => 0,
                'max' => 20,
                'layout' => 'table',
                'button_label' => 'Add Document',
                'sub_fields' => [
                    [
                        'key' => 'field_doc_name',
                        'label' => 'Document Name',
                        'name' => 'document_name',
                        'type' => 'text',
                        'instructions' => 'Give this document a descriptive name',
                        'required' => 0, // Changed from 1 to 0 to make optional
                        'placeholder' => 'e.g., Energy Certificate 2024',
                        'wrapper' => ['width' => '25%']
                    ],
                    [
                        'key' => 'field_doc_type',
                        'label' => 'Type',
                        'name' => 'document_type',
                        'type' => 'select',
                        'instructions' => 'Select the type of document',
                        'required' => 0, // Changed from 1 to 0 to make optional
                        'choices' => [
                            'contract' => 'Sales Contract',
                            'deed' => 'Property Deed',
                            'plans' => 'Floor Plans',
                            'energy_certificate' => 'Energy Certificate',
                            'building_license' => 'Building License',
                            'survey' => 'Survey Report',
                            'valuation' => 'Valuation Report',
                            'insurance' => 'Insurance Documents',
                            'tax' => 'Tax Documents (IBI)',
                            'community' => 'Community Documents',
                            'legal' => 'Legal Documents',
                            'mortgage' => 'Mortgage Information',
                            'rental' => 'Rental Information',
                            'photos' => 'Additional Photos',
                            'brochure' => 'Property Brochure',
                            'other' => 'Other'
                        ],
                        'default_value' => '',
                        'wrapper' => ['width' => '20%']
                    ],
                    [
                        'key' => 'field_doc_file',
                        'label' => 'File',
                        'name' => 'document_file',
                        'type' => 'file',
                        'instructions' => 'Upload the document file',
                        'required' => 0, // Changed from 1 to 0 to make optional
                        'return_format' => 'array',
                        'preview_size' => 'thumbnail',
                        'mime_types' => 'pdf,doc,docx,xls,xlsx,jpg,jpeg,png,gif,zip',
                        'wrapper' => ['width' => '25%']
                    ],
                    [
                        'key' => 'field_doc_private',
                        'label' => 'Private',
                        'name' => 'document_private',
                        'type' => 'true_false',
                        'instructions' => 'Hide from public view',
                        'message' => 'Private Document',
                        'default_value' => 0,
                        'ui' => 1,
                        'wrapper' => ['width' => '10%']
                    ],
                    [
                        'key' => 'field_doc_notes',
                        'label' => 'Notes',
                        'name' => 'document_notes',
                        'type' => 'textarea',
                        'instructions' => 'Optional notes about this document',
                        'required' => 0,
                        'rows' => 2,
                        'placeholder' => 'Additional information or notes...',
                        'wrapper' => ['width' => '20%']
                    ]
                ]
            ]
        ],
        'location' => [
            [
                [
                    'param' => 'post_type',
                    'operator' => '==',
                    'value' => 'property'
                ]
            ]
        ],
        'menu_order' => 6,
        'position' => 'normal',
        'style' => 'default',
        'label_placement' => 'top',
        'instruction_placement' => 'label'
    ]);
}

/**
 * Media Gallery Tab - ACF Pro Version
 */
function create_media_gallery_field_group() {
    acf_add_local_field_group([
        'key' => 'group_property_media',
        'title' => 'Property Media',
        'fields' => [
            // Main Photo Gallery
            [
                'key' => 'field_property_gallery',
                'label' => 'Property Gallery',
                'name' => 'property_gallery',
                'type' => 'gallery',
                'instructions' => 'Upload property photos. The first image will be used as the main property image.',
                'required' => 0,
                'min' => 0,
                'max' => 50,
                'preview_size' => 'medium',
                'insert' => 'append',
                'library' => 'all'
            ],
            
            // Virtual Tour
            [
                'key' => 'field_virtual_tour_group',
                'label' => 'Virtual Tours',
                'name' => 'virtual_tours',
                'type' => 'group',
                'instructions' => 'Add virtual tour and video links',
                'layout' => 'block',
                'sub_fields' => [
                    [
                        'key' => 'field_virtual_tour_url',
                        'label' => 'Virtual Tour URL',
                        'name' => 'virtual_tour_url',
                        'type' => 'url',
                        'instructions' => 'Link to 360° virtual tour (Matterport, etc.)',
                        'placeholder' => 'https://my.matterport.com/show/?m=...',
                        'wrapper' => ['width' => '50%']
                    ],
                    [
                        'key' => 'field_video_tour_url',
                        'label' => 'Video Tour URL',
                        'name' => 'video_tour_url',
                        'type' => 'url',
                        'instructions' => 'Link to video tour (YouTube, Vimeo, etc.)',
                        'placeholder' => 'https://youtube.com/watch?v=...',
                        'wrapper' => ['width' => '50%']
                    ],
                    [
                        'key' => 'field_drone_video_url',
                        'label' => 'Drone/Aerial Video',
                        'name' => 'drone_video_url',
                        'type' => 'url',
                        'instructions' => 'Link to drone or aerial footage',
                        'placeholder' => 'https://youtube.com/watch?v=...',
                        'wrapper' => ['width' => '50%']
                    ],
                    [
                        'key' => 'field_live_tour_url',
                        'label' => 'Live Tour Booking',
                        'name' => 'live_tour_url',
                        'type' => 'url',
                        'instructions' => 'Link to schedule live virtual tour',
                        'placeholder' => 'https://calendly.com/...',
                        'wrapper' => ['width' => '50%']
                    ]
                ]
            ],
            
            // Floor Plans
            [
                'key' => 'field_floor_plans',
                'label' => 'Floor Plans',
                'name' => 'floor_plans',
                'type' => 'repeater',
                'instructions' => 'Upload floor plan images or PDFs',
                'required' => 0,
                'collapsed' => 'field_floor_plan_name',
                'min' => 0,
                'max' => 10,
                'layout' => 'table',
                'button_label' => 'Add Floor Plan',
                'sub_fields' => [
                    [
                        'key' => 'field_floor_plan_name',
                        'label' => 'Plan Name',
                        'name' => 'floor_plan_name',
                        'type' => 'text',
                        'instructions' => 'Name of this floor plan',
                        'required' => 0, // Changed from 1 to 0 to make optional
                        'placeholder' => 'e.g., Ground Floor, Level 1, Basement',
                        'wrapper' => ['width' => '30%']
                    ],
                    [
                        'key' => 'field_floor_plan_file',
                        'label' => 'Floor Plan File',
                        'name' => 'floor_plan_file',
                        'type' => 'image',
                        'instructions' => 'Upload floor plan image',
                        'required' => 0, // Changed from 1 to 0 to make optional
                        'return_format' => 'array',
                        'preview_size' => 'thumbnail',
                        'mime_types' => 'jpg,jpeg,png,pdf',
                        'wrapper' => ['width' => '40%']
                    ],
                    [
                        'key' => 'field_floor_plan_description',
                        'label' => 'Description',
                        'name' => 'floor_plan_description',
                        'type' => 'textarea',
                        'instructions' => 'Optional description',
                        'required' => 0,
                        'rows' => 2,
                        'placeholder' => 'Description of this floor...',
                        'wrapper' => ['width' => '30%']
                    ]
                ]
            ],
            
            // Additional Media
            [
                'key' => 'field_additional_media',
                'label' => 'Additional Media',
                'name' => 'additional_media',
                'type' => 'flexible_content',
                'instructions' => 'Add additional media content like embedded videos, maps, etc.',
                'required' => 0,
                'button_label' => 'Add Media',
                'layouts' => [
                    'embedded_video' => [
                        'key' => 'embedded_video',
                        'name' => 'embedded_video',
                        'label' => 'Embedded Video',
                        'display' => 'block',
                        'sub_fields' => [
                            [
                                'key' => 'field_embed_title',
                                'label' => 'Video Title',
                                'name' => 'video_title',
                                'type' => 'text',
                                'required' => 0, // Changed from 1 to 0 to make optional
                                'wrapper' => ['width' => '50%']
                            ],
                            [
                                'key' => 'field_embed_code',
                                'label' => 'Embed Code',
                                'name' => 'embed_code',
                                'type' => 'textarea',
                                'instructions' => 'Paste YouTube/Vimeo embed code',
                                'required' => 0, // Changed from 1 to 0 to make optional
                                'rows' => 3,
                                'wrapper' => ['width' => '50%']
                            ]
                        ]
                    ],
                    'google_maps' => [
                        'key' => 'google_maps',
                        'name' => 'google_maps',
                        'label' => 'Google Maps Embed',
                        'display' => 'block',
                        'sub_fields' => [
                            [
                                'key' => 'field_map_title',
                                'label' => 'Map Title',
                                'name' => 'map_title',
                                'type' => 'text',
                                'required' => 0, // Changed from 1 to 0 to make optional
                                'placeholder' => 'e.g., Property Location',
                                'wrapper' => ['width' => '50%']
                            ],
                            [
                                'key' => 'field_map_embed',
                                'label' => 'Google Maps Embed Code',
                                'name' => 'map_embed_code',
                                'type' => 'textarea',
                                'instructions' => 'Paste Google Maps embed iframe code',
                                'required' => 0, // Changed from 1 to 0 to make optional
                                'rows' => 3,
                                'wrapper' => ['width' => '50%']
                            ]
                        ]
                    ]
                ]
            ]
        ],
        'location' => [
            [
                [
                    'param' => 'post_type',
                    'operator' => '==',
                    'value' => 'property'
                ]
            ]
        ],
        'menu_order' => 5,
        'position' => 'normal',
        'style' => 'default',
        'label_placement' => 'top',
        'instruction_placement' => 'label'
    ]);
}

/**
 * Address Tab
 */
function create_address_field_group() {
    acf_add_local_field_group([
        'key' => 'group_property_address',
        'title' => 'Property Address',
        'fields' => [
            [
                'key' => 'field_address_1',
                'label' => 'Property Address Line 1',
                'name' => 'address_1',
                'type' => 'text',
                'required' => 0 // Changed from 1 to 0 to make optional
            ],
            [
                'key' => 'field_address_2',
                'label' => 'Property Address Line 2',
                'name' => 'address_2',
                'type' => 'text'
            ],
            [
                'key' => 'field_address_3',
                'label' => 'Property Address Line 3',
                'name' => 'address_3',
                'type' => 'text'
            ],
            [
                'key' => 'field_post_code',
                'label' => 'Post Code',
                'name' => 'post_code',
                'type' => 'text'
            ],
            [
                'key' => 'field_gps_x',
                'label' => 'GPS-X (Latitude)',
                'name' => 'gps_x',
                'type' => 'number',
                'step' => 'any'
            ],
            [
                'key' => 'field_gps_y', 
                'label' => 'GPS-Y (Longitude)',
                'name' => 'gps_y',
                'type' => 'number',
                'step' => 'any'
            ],
            [
                'key' => 'field_directions',
                'label' => 'Directions',
                'name' => 'directions',
                'type' => 'textarea',
                'rows' => 4
            ]
        ],
        'location' => [
            [
                [
                    'param' => 'post_type',
                    'operator' => '==',
                    'value' => 'property'
                ]
            ]
        ]
    ]);
}

/**
 * Contacts Tab
 */
function create_contacts_field_group() {
    acf_add_local_field_group([
        'key' => 'group_property_contacts',
        'title' => 'Property Contacts',
        'fields' => [
            [
                'key' => 'field_owner_1',
                'label' => 'Owner 1',
                'name' => 'owner_1',
                'type' => 'text'
            ],
            [
                'key' => 'field_owner_2',
                'label' => 'Owner 2',
                'name' => 'owner_2',
                'type' => 'text'
            ],
            [
                'key' => 'field_key_holder',
                'label' => 'Key Holder',
                'name' => 'key_holder',
                'type' => 'text'
            ],
            [
                'key' => 'field_lawyer_contact',
                'label' => 'Lawyer Contact',
                'name' => 'lawyer_contact',
                'type' => 'textarea',
                'rows' => 2
            ],
            [
                'key' => 'field_developer',
                'label' => 'Developer',
                'name' => 'developer',
                'type' => 'text'
            ],
            [
                'key' => 'field_key_status',
                'label' => 'Key Status',
                'name' => 'key_status',
                'type' => 'select',
                'choices' => [
                    'vendor' => 'Vendor',
                    'office' => 'In Office',
                    'booked' => 'Booked Out',
                    'none' => 'None'
                ]
            ],
            [
                'key' => 'field_key_id',
                'label' => 'Key ID',
                'name' => 'key_id',
                'type' => 'text'
            ],
            [
                'key' => 'field_key_details',
                'label' => 'Key Details',
                'name' => 'key_details',
                'type' => 'textarea',
                'rows' => 4
            ],
            [
                'key' => 'field_private_notes',
                'label' => 'Private Notes',
                'name' => 'private_notes',
                'type' => 'textarea',
                'rows' => 4
            ]
        ],
        'location' => [
            [
                [
                    'param' => 'post_type',
                    'operator' => '==',
                    'value' => 'property'
                ]
            ]
        ]
    ]);
}

/**
 * Helper function to generate year choices
 */
function get_year_choices() {
    $years = ['-- Select --' => '-- Select --', 'Unknown' => 'Unknown'];
    for ($year = date('Y') + 15; $year >= 1950; $year--) {
        $years[$year] = $year;
    }
    $years['Pre 1970'] = 'Pre 1970';
    return $years;
}

/**
 * Create dummy test properties for testing ACF fields
 * Call this function to add sample properties
 */
function create_dummy_properties() {
    // Only run in admin context to avoid frontend issues
    if (!is_admin()) {
        return;
    }
    
    // Safety checks to prevent critical errors
    if (!function_exists('acf_add_local_field_group')) {
        error_log('ACF not available - skipping dummy properties creation');
        return;
    }
    
    if (!post_type_exists('property')) {
        error_log('Property post type does not exist - skipping dummy properties creation');
        add_action('admin_notices', function() {
            echo '<div class="notice notice-error is-dismissible"><p><strong>Error:</strong> Property post type does not exist. Please create the property post type first.</p></div>';
        });
        return;
    }
    
    if (!function_exists('update_field')) {
        error_log('ACF update_field function not available - skipping dummy properties creation');
        return;
    }
    
    // Check if already created to prevent multiple runs
    if (get_option('dummy_properties_created', false)) {
        return;
    }
    
    // Clean up existing dummy properties first (safer approach)
    $existing_properties = get_posts([
        'post_type' => 'property',
        'post_status' => 'any',
        'numberposts' => -1,
        'meta_query' => [
            [
                'key' => '_dummy_property',
                'value' => '1'
            ]
        ]
    ]);
    
    foreach ($existing_properties as $property) {
        wp_delete_post($property->ID, true);
        error_log("Deleted dummy property: {$property->post_title} (ID: {$property->ID})");
    }
    
    if (count($existing_properties) > 0) {
        error_log("Cleaned up " . count($existing_properties) . " existing dummy properties");
    }
    
    // Simple sample properties for testing (reduced set to avoid issues)
    $properties = [
        [
            'title' => 'Luxury Penthouse Puerto Banús',
            'description' => 'Exceptional penthouse apartment in Puerto Banús with sea views.',
            'location' => 'Marbella',
            'type' => 'Apartment',
            'beds' => 4,
            'baths' => 3,
            'price' => 1850000
        ],
        [
            'title' => 'Family Villa San Pedro',
            'description' => 'Spacious family villa with garden and pool.',
            'location' => 'San Pedro de Alcántara',
            'type' => 'House',
            'beds' => 4,
            'baths' => 3,
            'price' => 695000
        ],
        [
            'title' => 'Budget Apartment Fuengirola',
            'description' => 'Cozy beachfront apartment, perfect for investment.',
            'location' => 'Fuengirola',
            'type' => 'Apartment',
            'beds' => 2,
            'baths' => 1,
            'price' => 295000
        ]
    ];

    $created_count = 0;
    foreach ($properties as $index => $property_data) {
        // Create simple property post
        $post_id = wp_insert_post([
            'post_title' => $property_data['title'],
            'post_content' => $property_data['description'],
            'post_status' => 'publish',
            'post_type' => 'property',
            'meta_input' => [
                '_dummy_property' => '1'
            ]
        ]);

        if ($post_id && !is_wp_error($post_id)) {
            $created_count++;
            
            // Add basic ACF fields safely
            try {
                update_field('location', $property_data['location'], $post_id);
                update_field('type', $property_data['type'], $post_id);
                update_field('beds', $property_data['beds'], $post_id);
                update_field('baths', $property_data['baths'], $post_id);
                update_field('sale_price', $property_data['price'], $post_id);
                update_field('for_sale', 1, $post_id);
                
                error_log("Created dummy property: {$property_data['title']} (ID: {$post_id})");
                
            } catch (Exception $e) {
                error_log("Error adding fields to property {$post_id}: " . $e->getMessage());
            }
        }
    }
    
    // Mark as completed
    update_option('dummy_properties_created', true);
    
    // Add admin notice
    if ($created_count > 0) {
        add_action('admin_notices', function() use ($created_count) {
            echo '<div class="notice notice-success is-dismissible"><p><strong>Dummy Properties Created!</strong> ' . $created_count . ' simple test properties added. 🏡</p></div>';
        });
    }
}

// Remove test function since it worked
// add_action('init', 'test_acf_bulk_setup');

// Create fields automatically on init (fixed to prevent publishing failures)
add_action('init', 'create_manual_property_acf_fields'); 

// Uncomment the line below to create dummy properties (do this only once!)
// add_action('init', 'create_dummy_properties'); 

// FIELD CREATION COMPLETED - Fixed required fields to prevent publishing failures 

// Add this to functions.php to register property post type
function register_property_post_type() {
    register_post_type('property', [
        'public' => true,
        'label' => 'Properties',
        'supports' => ['title', 'editor', 'thumbnail', 'custom-fields'],
        'show_in_rest' => true
    ]);
}
add_action('init', 'register_property_post_type'); 

// delete_option('dummy_properties_created'); 