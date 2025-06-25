<?php
/**
 * Create Test Properties for ACF Enhancement Testing
 * Run this once to create sample properties
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Create test properties
 */
function create_test_acf_properties() {
    // Check if properties already exist
    $existing = get_posts(array(
        'post_type' => 'property',
        'posts_per_page' => 1,
        'meta_query' => array(
            array(
                'key' => '_test_property',
                'value' => '1',
                'compare' => '='
            )
        )
    ));
    
    if (!empty($existing)) {
        error_log('Test properties already exist, skipping creation');
        return;
    }
    
    error_log('Creating test ACF properties...');
    
    // Test property data
    $test_properties = array(
        array(
            'title' => 'Luxury Villa in Marbella',
            'location' => 'Marbella',
            'type' => 'House',
            'subtype' => 'Villa',
            'sale_price' => 850000,
            'beds' => 4,
            'baths' => 3,
            'built_sqm' => 180,
            'terrace_sqm' => 50,
            'garden_plot_sqm' => 300,
            'gps_x' => 36.5108,
            'gps_y' => -4.8854,
            'description_en' => 'Beautiful luxury villa with sea views in exclusive Marbella location. Features modern amenities and private pool.',
            'for_sale' => true,
            'quick_features' => array('sea_views', 'pool', 'luxury'),
            'completion_year' => '2020'
        ),
        array(
            'title' => 'Modern Apartment in Estepona',
            'location' => 'Estepona',
            'type' => 'Apartment',
            'subtype' => 'Apartment',
            'sale_price' => 320000,
            'beds' => 2,
            'baths' => 2,
            'built_sqm' => 95,
            'terrace_sqm' => 15,
            'gps_x' => 36.4276,
            'gps_y' => -5.1448,
            'description_en' => 'Contemporary apartment near the beach with modern finishes and community pool access.',
            'for_sale' => true,
            'quick_features' => array('frontline_beach', 'pool', 'new_construction'),
            'completion_year' => '2023'
        ),
        array(
            'title' => 'Golf Front Townhouse in Nueva Andalucia',
            'location' => 'Nueva Andalucia',
            'type' => 'House',
            'subtype' => 'Townhouse',
            'sale_price' => 580000,
            'beds' => 3,
            'baths' => 2,
            'built_sqm' => 130,
            'terrace_sqm' => 25,
            'garden_plot_sqm' => 80,
            'gps_x' => 36.4969,
            'gps_y' => -4.9514,
            'description_en' => 'Charming townhouse with direct golf course views. Perfect for golf enthusiasts with easy access to premium courses.',
            'for_sale' => true,
            'quick_features' => array('frontline_golf', 'garage', 'furnished'),
            'completion_year' => '2018'
        ),
        array(
            'title' => 'Investment Apartment in Fuengirola',
            'location' => 'Fuengirola',
            'type' => 'Apartment',
            'subtype' => 'Apartment',
            'sale_price' => 195000,
            'beds' => 1,
            'baths' => 1,
            'built_sqm' => 55,
            'terrace_sqm' => 8,
            'gps_x' => 36.5392,
            'gps_y' => -4.6263,
            'description_en' => 'Perfect investment opportunity in central Fuengirola. Great rental potential and walking distance to beach.',
            'for_sale' => true,
            'quick_features' => array('investment', 'furnished'),
            'completion_year' => '2015'
        ),
        array(
            'title' => 'Beachfront Penthouse in Torremolinos',
            'location' => 'Torremolinos',
            'type' => 'Apartment',
            'subtype' => 'Penthouse',
            'sale_price' => 675000,
            'beds' => 3,
            'baths' => 2,
            'built_sqm' => 120,
            'terrace_sqm' => 40,
            'gps_x' => 36.6200,
            'gps_y' => -4.5000,
            'description_en' => 'Stunning penthouse apartment with panoramic sea views and large terrace. Direct beach access.',
            'for_sale' => true,
            'quick_features' => array('frontline_beach', 'sea_views', 'luxury'),
            'completion_year' => '2021'
        )
    );
    
    foreach ($test_properties as $index => $property_data) {
        $post_data = array(
            'post_title' => $property_data['title'],
            'post_content' => $property_data['description_en'],
            'post_status' => 'publish',
            'post_type' => 'property',
            'post_excerpt' => substr($property_data['description_en'], 0, 100) . '...'
        );
        
        $post_id = wp_insert_post($post_data);
        
        if ($post_id && !is_wp_error($post_id)) {
            // Mark as test property
            update_post_meta($post_id, '_test_property', '1');
            
            // Add ACF fields
            foreach ($property_data as $field_name => $field_value) {
                if ($field_name !== 'title') {
                    update_field($field_name, $field_value, $post_id);
                }
            }
            
            // Set featured image placeholder
            $image_url = 'https://via.placeholder.com/400x300/4f94cd/ffffff?text=Property+' . ($index + 1);
            $image_id = media_sideload_image($image_url, $post_id, $property_data['title'], 'id');
            if (!is_wp_error($image_id)) {
                set_post_thumbnail($post_id, $image_id);
            }
            
            error_log("Created test property: {$property_data['title']} (ID: $post_id)");
        } else {
            error_log("Failed to create test property: {$property_data['title']}");
        }
    }
    
    error_log('Test properties creation completed');
    
    // Add admin notice
    add_action('admin_notices', function() {
        echo '<div class="notice notice-success is-dismissible">
            <p><strong>Test Properties Created!</strong> 5 sample ACF properties have been added for testing the enhanced search system.</p>
        </div>';
    });
}

/**
 * Delete test properties
 */
function delete_test_acf_properties() {
    $test_properties = get_posts(array(
        'post_type' => 'property',
        'posts_per_page' => -1,
        'meta_query' => array(
            array(
                'key' => '_test_property',
                'value' => '1',
                'compare' => '='
            )
        )
    ));
    
    foreach ($test_properties as $property) {
        wp_delete_post($property->ID, true);
        error_log("Deleted test property: {$property->post_title} (ID: {$property->ID})");
    }
    
    error_log('All test properties deleted');
    
    // Add admin notice
    add_action('admin_notices', function() {
        echo '<div class="notice notice-info is-dismissible">
            <p><strong>Test Properties Deleted!</strong> All sample ACF properties have been removed.</p>
        </div>';
    });
}

/**
 * Admin interface for managing test properties
 */
function add_test_properties_admin_page() {
    add_submenu_page(
        'edit.php?post_type=property',
        'Test Properties',
        'Test Properties',
        'manage_options',
        'test-properties',
        'test_properties_admin_page'
    );
}
add_action('admin_menu', 'add_test_properties_admin_page');

function test_properties_admin_page() {
    // Handle form submissions
    if (isset($_POST['create_test_properties']) && wp_verify_nonce($_POST['test_properties_nonce'], 'manage_test_properties')) {
        create_test_acf_properties();
    }
    
    if (isset($_POST['delete_test_properties']) && wp_verify_nonce($_POST['test_properties_nonce'], 'manage_test_properties')) {
        delete_test_acf_properties();
    }
    
    // Count existing test properties
    $test_count = wp_count_posts('property')->publish;
    $test_properties = get_posts(array(
        'post_type' => 'property',
        'posts_per_page' => -1,
        'meta_query' => array(
            array(
                'key' => '_test_property',
                'value' => '1',
                'compare' => '='
            )
        )
    ));
    
    ?>
    <div class="wrap">
        <h1>Test Properties Manager</h1>
        
        <div class="card">
            <h2>Current Status</h2>
            <table class="form-table">
                <tr>
                    <th>Total Properties</th>
                    <td><?php echo $test_count; ?></td>
                </tr>
                <tr>
                    <th>Test Properties</th>
                    <td><?php echo count($test_properties); ?></td>
                </tr>
                <tr>
                    <th>ACF Status</th>
                    <td><?php echo function_exists('get_field') ? '✅ Active' : '❌ Not Active'; ?></td>
                </tr>
            </table>
        </div>
        
        <form method="post" action="">
            <?php wp_nonce_field('manage_test_properties', 'test_properties_nonce'); ?>
            
            <div class="card">
                <h2>Actions</h2>
                <p>Create sample properties to test the enhanced property search system:</p>
                
                <p class="submit">
                    <input type="submit" name="create_test_properties" class="button-primary" value="Create Test Properties" 
                           onclick="return confirm('This will create 5 sample properties. Continue?')">
                    
                    <?php if (count($test_properties) > 0): ?>
                        <input type="submit" name="delete_test_properties" class="button-secondary" value="Delete Test Properties" 
                               onclick="return confirm('This will permanently delete all test properties. Continue?')" style="margin-left: 10px;">
                    <?php endif; ?>
                </p>
            </div>
        </form>
        
        <?php if (count($test_properties) > 0): ?>
        <div class="card">
            <h2>Test Properties</h2>
            <table class="wp-list-table widefat fixed striped">
                <thead>
                    <tr>
                        <th>Title</th>
                        <th>Location</th>
                        <th>Type</th>
                        <th>Price</th>
                        <th>Features</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($test_properties as $property): ?>
                    <tr>
                        <td><strong><?php echo $property->post_title; ?></strong></td>
                        <td><?php echo get_field('location', $property->ID) ?: '—'; ?></td>
                        <td><?php echo get_field('type', $property->ID) ?: '—'; ?></td>
                        <td>€<?php echo number_format(get_field('sale_price', $property->ID) ?: 0); ?></td>
                        <td>
                            <?php 
                            $features = get_field('quick_features', $property->ID);
                            if ($features) {
                                echo implode(', ', $features);
                            } else {
                                echo '—';
                            }
                            ?>
                        </td>
                        <td>
                            <a href="<?php echo get_edit_post_link($property->ID); ?>" class="button button-small">Edit</a>
                            <a href="<?php echo get_permalink($property->ID); ?>" class="button button-small" target="_blank">View</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>
        
        <div class="card">
            <h2>Testing Instructions</h2>
            <ol>
                <li><strong>Create Test Properties:</strong> Click "Create Test Properties" to add 5 sample properties</li>
                <li><strong>Visit Property Search:</strong> Go to the property search page to see if manual properties appear</li>
                <li><strong>Check Enhancement:</strong> Look for the blue enhancement indicator in the top-right corner</li>
                <li><strong>Verify Endpoints:</strong> Test these URLs:
                    <ul style="margin-top: 10px;">
                        <li><code><?php echo rest_url('solvista/v1/enhanced-properties'); ?></code></li>
                        <li><code><?php echo rest_url('solvista/v1/unified-properties'); ?></code></li>
                    </ul>
                </li>
                <li><strong>Clean Up:</strong> Delete test properties when testing is complete</li>
            </ol>
        </div>
    </div>
    <?php
}

// Only run creation function when explicitly called from admin
// Don't auto-create properties on every page load 