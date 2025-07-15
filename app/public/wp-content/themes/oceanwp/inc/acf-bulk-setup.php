<?php
/**
 * Complete ACF Field Setup for Property Post Type
 * This file creates all necessary ACF field groups for properties
 * Based on the original comprehensive field structure with TABBED LAYOUT
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Initialize ACF fields when ACF is available
 */
function solvista_init_acf_fields() {
    // Only run if ACF is active
    if (!function_exists('acf_add_local_field_group')) {
        error_log('ACF not available - cannot create fields');
        return;
    }
    
    error_log('=== FORCE CREATING Solvista ACF Field Groups ===');
    
    // TEMPORARY: Force creation every time for debugging
    // $fields_created = get_option('solvista_acf_fields_created', false);
    // error_log('Fields already created option: ' . ($fields_created ? 'true' : 'false'));
    
    // if ($fields_created) {
    //     error_log('Fields already marked as created, skipping...');
    //     return;
    // }
    
    error_log('=== Creating Solvista ACF Field Groups with Tabbed Layout ===');
    
    try {
        // Delete any existing field groups first
        if (function_exists('acf_get_field_groups')) {
            $field_groups = acf_get_field_groups(['post_type' => 'property']);
            foreach ($field_groups as $field_group) {
                if (isset($field_group['key']) && $field_group['key'] === 'group_property_tabbed') {
                    acf_delete_field_group($field_group['key']);
                    error_log('Deleted existing field group: ' . $field_group['key']);
                }
            }
        }
        
        // Create all field groups with tabbed layout
        create_property_tabbed_fields();
        
        // Mark as completed
        update_option('solvista_acf_fields_created', true);
        
        error_log('=== ACF Field Groups Created Successfully ===');
        
        // Show admin notice
        add_action('admin_notices', function() {
            echo '<div class="notice notice-success is-dismissible">
                <p><strong>ACF Fields Created!</strong> All property field groups have been set up with tabbed layout for easy navigation.</p>
            </div>';
        });
    } catch (Exception $e) {
        error_log('Error creating ACF fields: ' . $e->getMessage());
    }
}

/**
 * Create all property fields in a single tabbed field group
 */
function create_property_tabbed_fields() {
    error_log('=== Starting create_property_tabbed_fields ===');
    
    $field_group = [
        'key' => 'group_property_tabbed',
        'title' => 'Property Information',
        'fields' => [
            // Tab: Basic Details
            [
                'key' => 'field_tab_basic_details',
                'label' => 'Basic Details',
                'name' => '',
                'type' => 'tab',
                'instructions' => '',
                'required' => 0,
                'conditional_logic' => 0,
                'wrapper' => [
                    'width' => '',
                    'class' => '',
                    'id' => ''
                ],
                'placement' => 'top',
                'endpoint' => 0
            ],
            [
                'key' => 'field_country',
                'label' => 'Country',
                'name' => 'country',
                'type' => 'select',
                'required' => 0,
                'choices' => ['Spain' => 'Spain'],
                'default_value' => 'Spain',
                'wrapper' => ['width' => '50%']
            ],
            [
                'key' => 'field_province',
                'label' => 'Province',
                'name' => 'province',
                'type' => 'select',
                'required' => 0,
                'choices' => [
                    'Málaga' => 'Málaga',
                    'Alicante' => 'Alicante',
                    'Barcelona' => 'Barcelona',
                    'Madrid' => 'Madrid',
                    'Valencia' => 'Valencia'
                ],
                'wrapper' => ['width' => '50%']
            ],
            [
                'key' => 'field_location',
                'label' => 'Location',
                'name' => 'location',
                'type' => 'text',
                'required' => 0,
                'placeholder' => 'e.g., Marbella, Estepona',
                'wrapper' => ['width' => '50%']
            ],
            [
                'key' => 'field_type',
                'label' => 'Property Type',
                'name' => 'type',
                'type' => 'select',
                'required' => 0,
                'choices' => [
                    'Apartment' => 'Apartment',
                    'House' => 'House',
                    'Villa' => 'Villa',
                    'Townhouse' => 'Townhouse',
                    'Penthouse' => 'Penthouse',
                    'Plot' => 'Plot',
                    'Commercial' => 'Commercial'
                ],
                'wrapper' => ['width' => '50%']
            ],
            [
                'key' => 'field_beds',
                'label' => 'Bedrooms',
                'name' => 'beds',
                'type' => 'number',
                'required' => 0,
                'min' => 0,
                'max' => 20,
                'wrapper' => ['width' => '33%']
            ],
            [
                'key' => 'field_baths',
                'label' => 'Bathrooms',
                'name' => 'baths',
                'type' => 'number',
                'required' => 0,
                'min' => 0,
                'max' => 20,
                'wrapper' => ['width' => '33%']
            ],
            [
                'key' => 'field_floor',
                'label' => 'Floor Number',
                'name' => 'floor',
                'type' => 'number',
                'min' => 0,
                'wrapper' => ['width' => '33%']
            ],
            [
                'key' => 'field_built_sqm',
                'label' => 'Built Size (m²)',
                'name' => 'built_sqm',
                'type' => 'number',
                'required' => 0,
                'min' => 0,
                'wrapper' => ['width' => '33%']
            ],
            [
                'key' => 'field_terrace_sqm',
                'label' => 'Terrace (m²)',
                'name' => 'terrace_sqm',
                'type' => 'number',
                'min' => 0,
                'wrapper' => ['width' => '33%']
            ],
            [
                'key' => 'field_garden_plot_sqm',
                'label' => 'Garden/Plot (m²)',
                'name' => 'garden_plot_sqm',
                'type' => 'number',
                'min' => 0,
                'wrapper' => ['width' => '33%']
            ],
            [
                'key' => 'field_completion_year',
                'label' => 'Completion Year',
                'name' => 'completion_year',
                'type' => 'select',
                'choices' => get_year_choices(),
                'wrapper' => ['width' => '50%']
            ],
            [
                'key' => 'field_completed',
                'label' => 'Completion Status',
                'name' => 'completed',
                'type' => 'select',
                'choices' => [
                    'Completed' => 'Completed',
                    'Under Construction' => 'Under Construction',
                    'Off Plan' => 'Off Plan'
                ],
                'wrapper' => ['width' => '50%']
            ],

            // Tab: Pricing
            [
                'key' => 'field_tab_pricing',
                'label' => 'Pricing',
                'name' => '',
                'type' => 'tab',
                'placement' => 'top',
                'endpoint' => 0
            ],
            [
                'key' => 'field_for_sale',
                'label' => 'For Sale',
                'name' => 'for_sale',
                'type' => 'true_false',
                'default_value' => 1,
                'ui' => 1,
                'wrapper' => ['width' => '100%']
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
                ]]],
                'wrapper' => ['width' => '50%']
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
                ]]],
                'wrapper' => ['width' => '50%']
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
                ]]],
                'wrapper' => ['width' => '33%']
            ],
            [
                'key' => 'field_community_fees',
                'label' => 'Community Fees (€/month)',
                'name' => 'community_fees',
                'type' => 'number',
                'min' => 0,
                'wrapper' => ['width' => '33%']
            ],
            [
                'key' => 'field_ibi_fees',
                'label' => 'IBI Fees (€/year)',
                'name' => 'ibi_fees',
                'type' => 'number',
                'min' => 0,
                'wrapper' => ['width' => '33%']
            ],

            // Tab: Features
            [
                'key' => 'field_tab_features',
                'label' => 'Features',
                'name' => '',
                'type' => 'tab',
                'placement' => 'top',
                'endpoint' => 0
            ],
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
                'wrapper' => ['width' => '100%']
            ],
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
                'wrapper' => ['width' => '100%']
            ],
            [
                'key' => 'field_views',
                'label' => 'Views',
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
                    'pool' => 'Pool View'
                ],
                'layout' => 'horizontal',
                'wrapper' => ['width' => '100%']
            ],

            // Tab: Descriptions
            [
                'key' => 'field_tab_descriptions',
                'label' => 'Descriptions',
                'name' => '',
                'type' => 'tab',
                'placement' => 'top',
                'endpoint' => 0
            ],
            [
                'key' => 'field_description_en',
                'label' => 'Description (English)',
                'name' => 'description_en',
                'type' => 'textarea',
                'rows' => 6,
                'wrapper' => ['width' => '100%']
            ],
            [
                'key' => 'field_description_es',
                'label' => 'Description (Spanish)',
                'name' => 'description_es',
                'type' => 'textarea',
                'rows' => 6,
                'wrapper' => ['width' => '100%']
            ],
            [
                'key' => 'field_description_pl',
                'label' => 'Description (Polish)',
                'name' => 'description_pl',
                'type' => 'textarea',
                'rows' => 6,
                'wrapper' => ['width' => '100%']
            ],

            // Tab: Media
            [
                'key' => 'field_tab_media',
                'label' => 'Media',
                'name' => '',
                'type' => 'tab',
                'placement' => 'top',
                'endpoint' => 0
            ],
            [
                'key' => 'field_property_gallery',
                'label' => 'Property Gallery',
                'name' => 'property_gallery',
                'type' => 'gallery',
                'instructions' => 'Upload property photos. The first image will be used as the main property image.',
                'min' => 0,
                'max' => 50,
                'preview_size' => 'medium',
                'insert' => 'append',
                'library' => 'all',
                'wrapper' => ['width' => '100%']
            ],
            [
                'key' => 'field_virtual_tour',
                'label' => 'Virtual Tour URL',
                'name' => 'virtual_tour',
                'type' => 'url',
                'placeholder' => 'https://my.matterport.com/show/?m=...',
                'wrapper' => ['width' => '50%']
            ],
            [
                'key' => 'field_video_tour',
                'label' => 'Video Tour URL',
                'name' => 'video_tour',
                'type' => 'url',
                'placeholder' => 'https://youtube.com/watch?v=...',
                'wrapper' => ['width' => '50%']
            ],

            // Tab: Address
            [
                'key' => 'field_tab_address',
                'label' => 'Address',
                'name' => '',
                'type' => 'tab',
                'placement' => 'top',
                'endpoint' => 0
            ],
            [
                'key' => 'field_address_1',
                'label' => 'Address Line 1',
                'name' => 'address_1',
                'type' => 'text',
                'wrapper' => ['width' => '100%']
            ],
            [
                'key' => 'field_address_2',
                'label' => 'Address Line 2',
                'name' => 'address_2',
                'type' => 'text',
                'wrapper' => ['width' => '100%']
            ],
            [
                'key' => 'field_post_code',
                'label' => 'Post Code',
                'name' => 'post_code',
                'type' => 'text',
                'wrapper' => ['width' => '50%']
            ],
            [
                'key' => 'field_gps_x',
                'label' => 'GPS Latitude',
                'name' => 'gps_x',
                'type' => 'number',
                'step' => 'any',
                'instructions' => 'Enter latitude coordinate (e.g., 36.5108)',
                'wrapper' => ['width' => '50%']
            ],
            [
                'key' => 'field_gps_y',
                'label' => 'GPS Longitude',
                'name' => 'gps_y',
                'type' => 'number',
                'step' => 'any',
                'instructions' => 'Enter longitude coordinate (e.g., -4.8854)',
                'wrapper' => ['width' => '50%']
            ],
            [
                'key' => 'field_directions',
                'label' => 'Directions',
                'name' => 'directions',
                'type' => 'textarea',
                'rows' => 4,
                'wrapper' => ['width' => '100%']
            ],

            // Tab: Contacts
            [
                'key' => 'field_tab_contacts',
                'label' => 'Contacts',
                'name' => '',
                'type' => 'tab',
                'placement' => 'top',
                'endpoint' => 0
            ],
            [
                'key' => 'field_owner_1',
                'label' => 'Owner 1',
                'name' => 'owner_1',
                'type' => 'text',
                'wrapper' => ['width' => '50%']
            ],
            [
                'key' => 'field_owner_2',
                'label' => 'Owner 2',
                'name' => 'owner_2',
                'type' => 'text',
                'wrapper' => ['width' => '50%']
            ],
            [
                'key' => 'field_key_holder',
                'label' => 'Key Holder',
                'name' => 'key_holder',
                'type' => 'text',
                'wrapper' => ['width' => '50%']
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
                ],
                'wrapper' => ['width' => '50%']
            ],
            [
                'key' => 'field_key_id',
                'label' => 'Key ID',
                'name' => 'key_id',
                'type' => 'text',
                'wrapper' => ['width' => '50%']
            ],
            [
                'key' => 'field_developer',
                'label' => 'Developer',
                'name' => 'developer',
                'type' => 'text',
                'wrapper' => ['width' => '50%']
            ],
            [
                'key' => 'field_lawyer_contact',
                'label' => 'Lawyer Contact',
                'name' => 'lawyer_contact',
                'type' => 'textarea',
                'rows' => 2,
                'wrapper' => ['width' => '100%']
            ],
            [
                'key' => 'field_private_notes',
                'label' => 'Private Notes',
                'name' => 'private_notes',
                'type' => 'textarea',
                'rows' => 4,
                'wrapper' => ['width' => '100%']
            ],

            // Tab: Advanced (Optional)
            [
                'key' => 'field_tab_advanced',
                'label' => 'Advanced',
                'name' => '',
                'type' => 'tab',
                'placement' => 'top',
                'endpoint' => 0
            ],
            [
                'key' => 'field_subtype',
                'label' => 'SubType',
                'name' => 'subtype',
                'type' => 'select',
                'required' => 0,
                'choices' => [],
                'wrapper' => ['width' => '50%']
            ],
            [
                'key' => 'field_levels',
                'label' => 'Levels',
                'name' => 'levels',
                'type' => 'number',
                'min' => 0,
                'wrapper' => ['width' => '50%']
            ],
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
                        'type' => 'number',
                        'wrapper' => ['width' => '25%']
                    ],
                    [
                        'key' => 'field_co2_letter',
                        'label' => 'CO2 Letter',
                        'name' => 'co2_letter',
                        'type' => 'select',
                        'choices' => ['A'=>'A','B'=>'B','C'=>'C','D'=>'D','E'=>'E','F'=>'F','G'=>'G'],
                        'wrapper' => ['width' => '25%']
                    ],
                    [
                        'key' => 'field_energy_consumption',
                        'label' => 'Energy Consumption',
                        'name' => 'energy_consumption',
                        'type' => 'number',
                        'wrapper' => ['width' => '25%']
                    ],
                    [
                        'key' => 'field_energy_letter',
                        'label' => 'Energy Letter', 
                        'name' => 'energy_letter',
                        'type' => 'select',
                        'choices' => ['A'=>'A','B'=>'B','C'=>'C','D'=>'D','E'=>'E','F'=>'F','G'=>'G'],
                        'wrapper' => ['width' => '25%']
                    ]
                ],
                'wrapper' => ['width' => '100%']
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
        'menu_order' => 0,
        'position' => 'normal',
        'style' => 'default',
        'label_placement' => 'top',
        'instruction_placement' => 'label'
    ];
    
    error_log('=== About to call acf_add_local_field_group ===');
    $result = acf_add_local_field_group($field_group);
    error_log('=== acf_add_local_field_group result: ' . ($result ? 'success' : 'failed') . ' ===');
    
    return $result;
}

/**
 * Helper function to generate year choices
 */
function get_year_choices() {
    $years = ['-- Select --' => ''];
    for ($year = date('Y') + 5; $year >= 1950; $year--) {
        $years[$year] = $year;
    }
    $years['Pre 1970'] = 'Pre 1970';
    return $years;
}

/**
 * Reset ACF fields (for development)
 */
function solvista_reset_acf_fields() {
    delete_option('solvista_acf_fields_created');
    
    // Also try to delete existing field groups
    if (function_exists('acf_get_field_groups')) {
        $field_groups = acf_get_field_groups(['post_type' => 'property']);
        foreach ($field_groups as $field_group) {
            if (isset($field_group['key']) && $field_group['key'] === 'group_property_tabbed') {
                acf_delete_field_group($field_group['key']);
                error_log('Deleted existing ACF field group: ' . $field_group['key']);
            }
        }
    }
    
    error_log('ACF fields reset - will be recreated on next page load');
}

/**
 * Force create ACF fields (bypasses the "already created" check)
 */
function solvista_force_create_acf_fields() {
    delete_option('solvista_acf_fields_created');
    solvista_init_acf_fields();
}

// Initialize ACF fields when ACF is loaded
add_action('acf/init', 'solvista_init_acf_fields');

// Also try to initialize on init if ACF is already loaded
add_action('init', function() {
    if (function_exists('acf_add_local_field_group')) {
        solvista_init_acf_fields();
    }
});

// TEMPORARY: Force create fields immediately when this file is loaded
if (function_exists('acf_add_local_field_group')) {
    error_log('=== IMMEDIATE FORCE CREATE ===');
    solvista_init_acf_fields();
}

// Add admin notice if ACF is not active
add_action('admin_notices', function() {
    if (!function_exists('acf_add_local_field_group') && is_admin()) {
        echo '<div class="notice notice-warning is-dismissible">
            <p><strong>ACF Required:</strong> Advanced Custom Fields Pro plugin is required for property fields. Please install and activate ACF Pro.</p>
        </div>';
    }
}); 