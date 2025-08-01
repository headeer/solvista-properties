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
                    'Álava' => 'Álava',
                    'Albacete' => 'Albacete',
                    'Alicante' => 'Alicante',
                    'Almería' => 'Almería',
                    'Asturias' => 'Asturias',
                    'Ávila' => 'Ávila',
                    'Badajoz' => 'Badajoz',
                    'Barcelona' => 'Barcelona',
                    'Burgos' => 'Burgos',
                    'Cáceres' => 'Cáceres',
                    'Cádiz' => 'Cádiz',
                    'Cantabria' => 'Cantabria',
                    'Castellón' => 'Castellón',
                    'Ceuta' => 'Ceuta',
                    'Ciudad Real' => 'Ciudad Real',
                    'Córdoba' => 'Córdoba',
                    'Cuenca' => 'Cuenca',
                    'Girona' => 'Girona',
                    'Granada' => 'Granada',
                    'Guadalajara' => 'Guadalajara',
                    'Guipúzcoa' => 'Guipúzcoa',
                    'Huelva' => 'Huelva',
                    'Huesca' => 'Huesca',
                    'Islas Baleares' => 'Islas Baleares',
                    'Jaén' => 'Jaén',
                    'La Coruña' => 'La Coruña',
                    'La Rioja' => 'La Rioja',
                    'Las Palmas' => 'Las Palmas',
                    'León' => 'León',
                    'Lérida' => 'Lérida',
                    'Lugo' => 'Lugo',
                    'Madrid' => 'Madrid',
                    'Málaga' => 'Málaga',
                    'Melilla' => 'Melilla',
                    'Murcia' => 'Murcia',
                    'Navarra' => 'Navarra',
                    'Orense' => 'Orense',
                    'Palencia' => 'Palencia',
                    'Pontevedra' => 'Pontevedra',
                    'Salamanca' => 'Salamanca',
                    'Santa Cruz de Tenerife' => 'Santa Cruz de Tenerife',
                    'Segovia' => 'Segovia',
                    'Sevilla' => 'Sevilla',
                    'Soria' => 'Soria',
                    'Tarragona' => 'Tarragona',
                    'Teruel' => 'Teruel',
                    'Toledo' => 'Toledo',
                    'Valencia' => 'Valencia',
                    'Valladolid' => 'Valladolid',
                    'Vizcaya' => 'Vizcaya',
                    'Zamora' => 'Zamora',
                    'Zaragoza' => 'Zaragoza'
                ],
                'wrapper' => ['width' => '50%']
            ],
            [
                'key' => 'field_location',
                'label' => 'Location',
                'name' => 'location',
                'type' => 'select',
                'required' => 0,
                'choices' => [
                    'Marbella' => 'Marbella',
                    'Estepona' => 'Estepona',
                    'Benahavís' => 'Benahavís',
                    'Fuengirola' => 'Fuengirola',
                    'Mijas' => 'Mijas',
                    'Torremolinos' => 'Torremolinos',
                    'Nerja' => 'Nerja',
                    'Frigiliana' => 'Frigiliana',
                    'Torrox' => 'Torrox',
                    'Vélez-Málaga' => 'Vélez-Málaga',
                    'Rincón de la Victoria' => 'Rincón de la Victoria',
                    'Málaga' => 'Málaga',
                    'Casares' => 'Casares',
                    'Manilva' => 'Manilva',
                    'San Pedro de Alcántara' => 'San Pedro de Alcántara',
                    'Puerto Banús' => 'Puerto Banús',
                    'Nueva Andalucía' => 'Nueva Andalucía',
                    'Las Chapas' => 'Las Chapas',
                    'Elviria' => 'Elviria',
                    'Calahonda' => 'Calahonda',
                    'Cabopino' => 'Cabopino',
                    'La Duquesa' => 'La Duquesa',
                    'Sotogrande' => 'Sotogrande',
                    'La Reserva' => 'La Reserva',
                    'Los Monteros' => 'Los Monteros',
                    'El Paraíso' => 'El Paraíso',
                    'Guadalmina' => 'Guadalmina',
                    'San Roque' => 'San Roque',
                    'La Línea' => 'La Línea',
                    'Algeciras' => 'Algeciras',
                    'Tarifa' => 'Tarifa',
                    'Conil' => 'Conil',
                    'Chiclana' => 'Chiclana',
                    'Cádiz' => 'Cádiz',
                    'Jerez' => 'Jerez',
                    'Rota' => 'Rota',
                    'El Puerto de Santa María' => 'El Puerto de Santa María',
                    'Chipiona' => 'Chipiona',
                    'Sanlúcar de Barrameda' => 'Sanlúcar de Barrameda',
                    'Arcos de la Frontera' => 'Arcos de la Frontera',
                    'Vejer de la Frontera' => 'Vejer de la Frontera',
                    'Barbate' => 'Barbate',
                    'Zahara de los Atunes' => 'Zahara de los Atunes',
                    'Los Caños de Meca' => 'Los Caños de Meca',
                    'Bolonia' => 'Bolonia',
                    'La Barrosa' => 'La Barrosa',
                    'Nueva Umbría' => 'Nueva Umbría',
                    'Isla Cristina' => 'Isla Cristina',
                    'Ayamonte' => 'Ayamonte',
                    'Punta Umbría' => 'Punta Umbría',
                    'Huelva' => 'Huelva',
                    'Mazagón' => 'Mazagón',
                    'Matalascañas' => 'Matalascañas',
                    'Doñana' => 'Doñana',
                    'El Rocío' => 'El Rocío',
                    'Almonte' => 'Almonte',
                    'Palos de la Frontera' => 'Palos de la Frontera',
                    'Moguer' => 'Moguer',
                    'Lepe' => 'Lepe',
                    'Cartaya' => 'Cartaya',
                    'Punta del Moral' => 'Punta del Moral',
                    'Isla Canela' => 'Isla Canela',
                    'Punta del Sebo' => 'Punta del Sebo',
                    'La Antilla' => 'La Antilla',
                    'El Portil' => 'El Portil',
                    'Punta Umbría' => 'Punta Umbría',
                    'Mazagón' => 'Mazagón',
                    'Matalascañas' => 'Matalascañas',
                    'Doñana' => 'Doñana',
                    'El Rocío' => 'El Rocío',
                    'Almonte' => 'Almonte',
                    'Palos de la Frontera' => 'Palos de la Frontera',
                    'Moguer' => 'Moguer',
                    'Lepe' => 'Lepe',
                    'Cartaya' => 'Cartaya',
                    'Punta del Moral' => 'Punta del Moral',
                    'Isla Canela' => 'Isla Canela',
                    'Punta del Sebo' => 'Punta del Sebo',
                    'La Antilla' => 'La Antilla',
                    'El Portil' => 'El Portil'
                ],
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
            [
                'key' => 'field_dimensions',
                'label' => 'Dimensions',
                'name' => 'dimensions',
                'type' => 'text',
                'placeholder' => 'e.g., 10m x 15m',
                'wrapper' => ['width' => '50%']
            ],
            [
                'key' => 'field_agency_ref',
                'label' => 'Agency Ref',
                'name' => 'agency_ref',
                'type' => 'text',
                'placeholder' => 'Agency reference number',
                'wrapper' => ['width' => '50%']
            ],
            [
                'key' => 'field_nota_simple',
                'label' => 'Nota Simple **',
                'name' => 'nota_simple',
                'type' => 'file',
                'instructions' => 'Upload Nota Simple document',
                'return_format' => 'array',
                'library' => 'all',
                'mime_types' => 'pdf,doc,docx',
                'wrapper' => ['width' => '50%']
            ],
            [
                'key' => 'field_ibi_receipt',
                'label' => 'IBI Receipt **',
                'name' => 'ibi_receipt',
                'type' => 'file',
                'instructions' => 'Upload IBI Receipt document',
                'return_format' => 'array',
                'library' => 'all',
                'mime_types' => 'pdf,doc,docx',
                'wrapper' => ['width' => '50%']
            ],
            [
                'key' => 'field_first_occupancy_licence',
                'label' => 'First Occupancy Licence / AFO',
                'name' => 'first_occupancy_licence',
                'type' => 'file',
                'instructions' => 'Upload First Occupancy Licence or AFO document',
                'return_format' => 'array',
                'library' => 'all',
                'mime_types' => 'pdf,doc,docx',
                'wrapper' => ['width' => '100%']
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
                'key' => 'field_sale_price_type',
                'label' => 'Sale Price Type',
                'name' => 'sale_price_type',
                'type' => 'select',
                'choices' => [
                    'fixed_price' => 'Fixed Price',
                    'price_min' => 'Price Min.',
                    'price_range' => 'Price Range'
                ],
                'default_value' => 'fixed_price',
                'conditional_logic' => [[[
                    'field' => 'field_for_sale',
                    'operator' => '==',
                    'value' => '1'
                ]]],
                'wrapper' => ['width' => '50%']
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
                'key' => 'field_sale_price_from',
                'label' => 'Sale Price From (€)',
                'name' => 'sale_price_from',
                'type' => 'number',
                'min' => 0,
                'conditional_logic' => [[[
                    'field' => 'field_sale_price_type',
                    'operator' => '==',
                    'value' => 'price_range'
                ]]],
                'wrapper' => ['width' => '50%']
            ],
            [
                'key' => 'field_sale_price_to',
                'label' => 'Sale Price To (€)',
                'name' => 'sale_price_to',
                'type' => 'number',
                'min' => 0,
                'conditional_logic' => [[[
                    'field' => 'field_sale_price_type',
                    'operator' => '==',
                    'value' => 'price_range'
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
                'key' => 'field_garbage_tax',
                'label' => 'Garbage Tax (€/year)',
                'name' => 'garbage_tax',
                'type' => 'number',
                'min' => 0,
                'wrapper' => ['width' => '33%']
            ],
            [
                'key' => 'field_pricing_notes',
                'label' => 'Pricing Notes',
                'name' => 'pricing_notes',
                'type' => 'textarea',
                'rows' => 3,
                'wrapper' => ['width' => '100%']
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
                'key' => 'field_setting',
                'label' => 'Setting',
                'name' => 'setting',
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
                'layout' => 'horizontal',
                'wrapper' => ['width' => '100%']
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
                'wrapper' => ['width' => '100%']
            ],
            [
                'key' => 'field_condition',
                'label' => 'Condition',
                'name' => 'condition',
                'type' => 'checkbox',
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
                'key' => 'field_pool',
                'label' => 'Pool',
                'name' => 'pool',
                'type' => 'checkbox',
                'choices' => [
                    'communal' => 'Communal',
                    'private' => 'Private',
                    'indoor' => 'Indoor',
                    'heated' => 'Heated',
                    'room_for_pool' => 'Room For Pool',
                    'childrens_pool' => 'Children`s Pool'
                ],
                'layout' => 'horizontal',
                'wrapper' => ['width' => '100%']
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
                    'uf_heating' => 'U/F Heating',
                    'ufh_bathrooms' => 'U/F/H Bathrooms'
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
                    'sea' => 'Sea',
                    'mountain' => 'Mountain',
                    'golf' => 'Golf',
                    'beach' => 'Beach',
                    'port' => 'Port',
                    'country' => 'Country',
                    'panoramic' => 'Panoramic',
                    'garden' => 'Garden',
                    'pool' => 'Pool',
                    'courtyard' => 'Courtyard',
                    'lake' => 'Lake',
                    'urban' => 'Urban',
                    'ski' => 'Ski',
                    'forest' => 'Forest',
                    'street' => 'Street'
                ],
                'layout' => 'horizontal',
                'wrapper' => ['width' => '100%']
            ],
            [
                'key' => 'field_features',
                'label' => 'Features',
                'name' => 'features',
                'type' => 'checkbox',
                'choices' => [
                    'covered_terrace' => 'Covered Terrace',
                    'lift' => 'Lift',
                    'fitted_wardrobes' => 'Fitted Wardrobes',
                    'near_transport' => 'Near Transport',
                    'private_terrace' => 'Private Terrace',
                    'solarium' => 'Solarium',
                    'satellite_tv' => 'Satellite TV',
                    'wifi' => 'WiFi',
                    'gym' => 'Gym',
                    'sauna' => 'Sauna',
                    'games_room' => 'Games Room',
                    'paddle_tennis' => 'Paddle Tennis',
                    'tennis_court' => 'Tennis Court',
                    'guest_apartment' => 'Guest Apartment',
                    'guest_house' => 'Guest House',
                    'storage_room' => 'Storage Room',
                    'utility_room' => 'Utility Room',
                    'ensuite_bathroom' => 'Ensuite Bathroom',
                    'wood_flooring' => 'Wood Flooring',
                    'access_reduced_mobility' => 'Access for people with reduced mobility',
                    'marble_flooring' => 'Marble Flooring',
                    'jacuzzi' => 'Jacuzzi',
                    'bar' => 'Bar',
                    'barbeque' => 'Barbeque',
                    'double_glazing' => 'Double Glazing',
                    'domotics' => 'Domotics',
                    '24_hour_reception' => '24 Hour Reception',
                    'restaurant_on_site' => 'Restaurant On Site',
                    'car_hire_facility' => 'Car Hire Facility',
                    'courtesy_bus' => 'Courtesy Bus',
                    'day_care' => 'Day Care',
                    'near_mosque' => 'Near Mosque',
                    'staff_accommodation' => 'Staff Accommodation',
                    'stables' => 'Stables',
                    'near_church' => 'Near Church',
                    'basement' => 'Basement',
                    'fiber_optic' => 'Fiber Optic'
                ],
                'layout' => 'horizontal',
                'wrapper' => ['width' => '100%']
            ],
            [
                'key' => 'field_furniture',
                'label' => 'Furniture',
                'name' => 'furniture',
                'type' => 'checkbox',
                'choices' => [
                    'fully_furnished' => 'Fully Furnished',
                    'part_furnished' => 'Part Furnished',
                    'not_furnished' => 'Not Furnished',
                    'optional' => 'Optional'
                ],
                'layout' => 'horizontal',
                'wrapper' => ['width' => '100%']
            ],
            [
                'key' => 'field_kitchen',
                'label' => 'Kitchen',
                'name' => 'kitchen',
                'type' => 'checkbox',
                'choices' => [
                    'fully_fitted' => 'Fully Fitted',
                    'partially_fitted' => 'Partially Fitted',
                    'not_fitted' => 'Not Fitted',
                    'kitchen_lounge' => 'Kitchen-Lounge'
                ],
                'layout' => 'horizontal',
                'wrapper' => ['width' => '100%']
            ],
            [
                'key' => 'field_garden',
                'label' => 'Garden',
                'name' => 'garden',
                'type' => 'checkbox',
                'choices' => [
                    'communal' => 'Communal',
                    'private' => 'Private',
                    'landscaped' => 'Landscaped',
                    'easy_maintenance' => 'Easy Maintenance'
                ],
                'layout' => 'horizontal',
                'wrapper' => ['width' => '100%']
            ],
            [
                'key' => 'field_security',
                'label' => 'Security',
                'name' => 'security',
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
                'wrapper' => ['width' => '100%']
            ],
            [
                'key' => 'field_parking',
                'label' => 'Parking',
                'name' => 'parking',
                'type' => 'checkbox',
                'choices' => [
                    'underground' => 'Underground',
                    'garage' => 'Garage',
                    'covered' => 'Covered',
                    'open' => 'Open',
                    'street' => 'Street',
                    'more_than_one' => 'More Than One',
                    'communal' => 'Communal',
                    'private' => 'Private',
                    'ev_charge_point' => 'EV charge point'
                ],
                'layout' => 'horizontal',
                'wrapper' => ['width' => '100%']
            ],
            [
                'key' => 'field_utilities',
                'label' => 'Utilities',
                'name' => 'utilities',
                'type' => 'checkbox',
                'choices' => [
                    'electricity' => 'Electricity',
                    'drinkable_water' => 'Drinkable Water',
                    'telephone' => 'Telephone',
                    'gas' => 'Gas',
                    'photovoltaic_solar_panels' => 'Photovoltaic solar panels',
                    'solar_water_heating' => 'Solar water heating'
                ],
                'layout' => 'horizontal',
                'wrapper' => ['width' => '100%']
            ],
            [
                'key' => 'field_category',
                'label' => 'Category',
                'name' => 'category',
                'type' => 'checkbox',
                'choices' => [
                    'bargain' => 'Bargain',
                    'beachfront' => 'Beachfront',
                    'cheap' => 'Cheap',
                    'distressed' => 'Distressed',
                    'golf' => 'Golf',
                    'holiday_homes' => 'Holiday Homes',
                    'investment' => 'Investment',
                    'luxury' => 'Luxury',
                    'off_plan' => 'Off Plan',
                    'reduced' => 'Reduced',
                    'repossession' => 'Repossession',
                    'resale' => 'Resale',
                    'with_planning_permission' => 'With Planning Permission',
                    'contemporary' => 'Contemporary',
                    'new_development' => 'New Development'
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

            // Tab: Documents
            [
                'key' => 'field_tab_documents',
                'label' => 'Documents',
                'name' => '',
                'type' => 'tab',
                'placement' => 'top',
                'endpoint' => 0
            ],
            [
                'key' => 'field_documents',
                'label' => 'Property Documents',
                'name' => 'documents',
                'type' => 'repeater',
                'instructions' => 'Add property documents and certificates',
                'min' => 0,
                'max' => 20,
                'layout' => 'table',
                'button_label' => 'Add Document',
                'sub_fields' => [
                    [
                        'key' => 'field_document_type',
                        'label' => 'Document Type',
                        'name' => 'document_type',
                        'type' => 'select',
                        'choices' => [
                            'nota_simple' => 'Nota Simple',
                            'ibi_receipt' => 'IBI Receipt',
                            'first_occupancy_licence' => 'First Occupancy Licence',
                            'energy_certificate' => 'Energy Certificate',
                            'floor_plan' => 'Floor Plan',
                            'title_deeds' => 'Title Deeds',
                            'community_rules' => 'Community Rules',
                            'building_licence' => 'Building Licence',
                            'planning_permission' => 'Planning Permission',
                            'other' => 'Other'
                        ],
                        'required' => 1,
                        'wrapper' => ['width' => '30%']
                    ],
                    [
                        'key' => 'field_document_name',
                        'label' => 'Document Name',
                        'name' => 'document_name',
                        'type' => 'text',
                        'required' => 1,
                        'wrapper' => ['width' => '40%']
                    ],
                    [
                        'key' => 'field_document_file',
                        'label' => 'Document File',
                        'name' => 'document_file',
                        'type' => 'file',
                        'required' => 1,
                        'return_format' => 'array',
                        'library' => 'all',
                        'mime_types' => 'pdf,doc,docx,jpg,jpeg,png',
                        'wrapper' => ['width' => '30%']
                    ]
                ],
                'wrapper' => ['width' => '100%']
            ],
            [
                'key' => 'field_documents_notes',
                'label' => 'Documents Notes',
                'name' => 'documents_notes',
                'type' => 'textarea',
                'rows' => 3,
                'instructions' => 'Additional notes about documents',
                'wrapper' => ['width' => '100%']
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
                'key' => 'field_listed_by',
                'label' => 'Listed by',
                'name' => 'listed_by',
                'type' => 'select',
                'required' => 0,
                'choices' => [
                    'ARKADIUSZ@SOPROP7' => 'Arkadiusz Szulc',
                    'MALGORZATA@SOPROP7' => 'Malgorzata Danilczuk',
                    'PAWEL@SOPROP7' => 'Pawel Chaladaj'
                ],
                'wrapper' => ['width' => '50%']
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