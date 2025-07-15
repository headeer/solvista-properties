<?php
/**
 * Test ACF Fields - Temporary Script
 */

// Load WordPress
require_once('../../../wp-load.php');

echo "<h1>ACF Fields Test</h1>";

// Check if ACF is active
if (!function_exists('acf_add_local_field_group')) {
    die('ACF not available');
}

echo "<p>✓ ACF is active</p>";

// Check field groups
$field_groups = get_posts(['post_type' => 'acf-field-group', 'posts_per_page' => -1]);
echo "<p><strong>Total field groups: " . count($field_groups) . "</strong></p>";

// Check property field groups specifically
$property_field_groups = get_posts([
    'post_type' => 'acf-field-group',
    'posts_per_page' => -1,
    'meta_query' => [
        [
            'key' => 'rule_0_param',
            'value' => 'post_type'
        ],
        [
            'key' => 'rule_0_value',
            'value' => 'property'
        ]
    ]
]);

echo "<p><strong>Property field groups: " . count($property_field_groups) . "</strong></p>";

if (count($property_field_groups) > 0) {
    echo "<p style='color: green;'>✓ SUCCESS! Property field groups found.</p>";
    
    foreach ($property_field_groups as $group) {
        echo "<p><strong>Field Group:</strong> " . $group->post_title . " (ID: " . $group->ID . ")</p>";
        
        // Get the field group data
        $field_group_data = acf_get_field_group($group->ID);
        if ($field_group_data) {
            echo "<p>✓ Field group data retrieved successfully</p>";
            echo "<p><strong>Key:</strong> " . $field_group_data['key'] . "</p>";
            echo "<p><strong>Fields:</strong> " . count($field_group_data['fields']) . " fields</p>";
        } else {
            echo "<p style='color: red;'>✗ Could not retrieve field group data</p>";
        }
    }
    
    // Test creating a property with ACF fields
    echo "<h2>Testing Property Creation</h2>";
    
    $post_id = wp_insert_post([
        'post_title' => 'Test Property with ACF - ' . date('Y-m-d H:i:s'),
        'post_content' => 'This is a test property to verify ACF fields work.',
        'post_status' => 'publish',
        'post_type' => 'property'
    ]);
    
    if ($post_id && !is_wp_error($post_id)) {
        echo "<p>✓ Test property created (ID: $post_id)</p>";
        
        // Try to set some ACF fields
        $fields_to_set = [
            'location' => 'Marbella',
            'type' => 'Apartment',
            'beds' => 2,
            'baths' => 2,
            'sale_price' => 250000,
            'for_sale' => 1
        ];
        
        foreach ($fields_to_set as $field_name => $value) {
            $result = update_field($field_name, $value, $post_id);
            echo "<p>Setting $field_name = $value: " . ($result ? '✓ Success' : '✗ Failed') . "</p>";
        }
        
        // Try to get the fields back
        echo "<h3>Retrieved Field Values:</h3>";
        foreach ($fields_to_set as $field_name => $expected_value) {
            $retrieved_value = get_field($field_name, $post_id);
            echo "<p>$field_name: " . ($retrieved_value === $expected_value ? '✓ Match' : '✗ Mismatch') . " (Expected: $expected_value, Got: " . var_export($retrieved_value, true) . ")</p>";
        }
        
        echo "<p><a href='" . get_edit_post_link($post_id) . "'>Edit Test Property</a></p>";
        
    } else {
        echo "<p style='color: red;'>✗ Failed to create test property</p>";
    }
    
} else {
    echo "<p style='color: red;'>✗ No property field groups found!</p>";
}

echo "<p><strong>Next steps:</strong></p>";
echo "<ol>";
echo "<li>Delete this file: " . __FILE__ . "</li>";
echo "<li>Go to Properties → Add New to see the ACF fields</li>";
echo "<li>Check that the tabbed interface appears</li>";
echo "</ol>";
?> 