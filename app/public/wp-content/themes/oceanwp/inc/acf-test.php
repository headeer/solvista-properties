<?php
/**
 * ACF Test and Debug Page
 * Use this to test if ACF fields are working properly
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Add ACF test admin page
 */
function add_acf_test_admin_page() {
    add_submenu_page(
        'edit.php?post_type=property',
        'ACF Test',
        'ACF Test',
        'manage_options',
        'acf-test',
        'acf_test_admin_page'
    );
}
add_action('admin_menu', 'add_acf_test_admin_page');

function acf_test_admin_page() {
    ?>
    <div class="wrap">
        <h1>ACF Field Test</h1>
        
        <div class="card">
            <h2>ACF Status Check</h2>
            <table class="form-table">
                <tr>
                    <th>ACF Plugin</th>
                    <td>
                        <?php if (function_exists('acf_add_local_field_group')): ?>
                            <span style="color: green;">✓ Active</span>
                        <?php else: ?>
                            <span style="color: red;">✗ Not Active</span>
                        <?php endif; ?>
                    </td>
                </tr>
                <tr>
                    <th>ACF Pro Features</th>
                    <td>
                        <?php if (function_exists('get_field_object')): ?>
                            <span style="color: green;">✓ Pro Features Available</span>
                        <?php else: ?>
                            <span style="color: orange;">⚠ Free Version Only</span>
                        <?php endif; ?>
                    </td>
                </tr>
                <tr>
                    <th>Field Groups Created</th>
                    <td>
                        <?php 
                        $field_groups = get_posts(['post_type' => 'acf-field-group', 'posts_per_page' => -1]);
                        echo count($field_groups) . ' field groups found';
                        ?>
                    </td>
                </tr>
                <tr>
                    <th>Property Post Type</th>
                    <td>
                        <?php if (post_type_exists('property')): ?>
                            <span style="color: green;">✓ Property post type exists</span>
                        <?php else: ?>
                            <span style="color: red;">✗ Property post type missing</span>
                        <?php endif; ?>
                    </td>
                </tr>
            </table>
        </div>
        
        <div class="card">
            <h2>Field Groups for Properties</h2>
            <?php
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
            
            if (empty($property_field_groups)): ?>
                <p style="color: red;">No ACF field groups found for properties.</p>
                <p><strong>Possible issues:</strong></p>
                <ul>
                    <li>ACF plugin not activated</li>
                    <li>Field groups not created yet</li>
                    <li>Field groups not properly assigned to property post type</li>
                </ul>
            <?php else: ?>
                <table class="wp-list-table widefat fixed striped">
                    <thead>
                        <tr>
                            <th>Field Group</th>
                            <th>Status</th>
                            <th>Fields</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($property_field_groups as $group): ?>
                        <tr>
                            <td><strong><?php echo $group->post_title; ?></strong></td>
                            <td>
                                <?php if ($group->post_status === 'publish'): ?>
                                    <span style="color: green;">✓ Published</span>
                                <?php else: ?>
                                    <span style="color: orange;">⚠ <?php echo $group->post_status; ?></span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php
                                $fields = get_field_objects($group->ID);
                                echo count($fields) . ' fields';
                                ?>
                            </td>
                            <td>
                                <a href="<?php echo get_edit_post_link($group->ID); ?>" class="button button-small">Edit</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
        
        <div class="card">
            <h2>Test Actions</h2>
            <form method="post" action="">
                <?php wp_nonce_field('acf_test_actions', 'acf_test_nonce'); ?>
                
                <p>
                    <input type="submit" name="reset_acf_fields" class="button button-secondary" value="Reset ACF Fields" 
                           onclick="return confirm('This will reset ACF field creation flag. Continue?')">
                    <span class="description">This will allow ACF fields to be recreated on next page load.</span>
                </p>
                
                <p>
                    <input type="submit" name="force_create_acf_fields" class="button button-primary" value="Force Create ACF Fields" 
                           onclick="return confirm('This will force create ACF fields now. Continue?')">
                    <span class="description">Force create ACF fields immediately (bypasses the "already created" check).</span>
                </p>
                
                <p>
                    <input type="submit" name="direct_force_create" class="button button-primary" value="DIRECT Force Create ACF Fields" 
                           style="background: #d63638; border-color: #d63638; color: white;"
                           onclick="return confirm('This will DIRECTLY create ACF fields bypassing ALL checks. Continue?')">
                    <span class="description"><strong>EMERGENCY:</strong> Direct force creation that bypasses all checks and functions.</span>
                </p>
                
                <p>
                    <input type="submit" name="create_test_property" class="button button-primary" value="Create Test Property">
                    <span class="description">Create a single test property to verify ACF fields work.</span>
                </p>
            </form>
        </div>
        
        <?php
        // Handle form submissions
        if (isset($_POST['reset_acf_fields']) && wp_verify_nonce($_POST['acf_test_nonce'], 'acf_test_actions')) {
            delete_option('solvista_acf_fields_created');
            echo '<div class="notice notice-success"><p>ACF fields reset. They will be recreated on next page load.</p></div>';
        }
        
        if (isset($_POST['force_create_acf_fields']) && wp_verify_nonce($_POST['acf_test_nonce'], 'acf_test_actions')) {
            if (function_exists('solvista_force_create_acf_fields')) {
                solvista_force_create_acf_fields();
                echo '<div class="notice notice-success"><p>ACF fields force created! Check the field groups below.</p></div>';
            } else {
                echo '<div class="notice notice-error"><p>Force create function not available.</p></div>';
            }
        }
        
        if (isset($_POST['direct_force_create']) && wp_verify_nonce($_POST['acf_test_nonce'], 'acf_test_actions')) {
            // Direct force creation - bypass all checks
            delete_option('solvista_acf_fields_created');
            
            // Delete any existing field groups
            if (function_exists('acf_get_field_groups')) {
                $field_groups = acf_get_field_groups(['post_type' => 'property']);
                foreach ($field_groups as $field_group) {
                    if (isset($field_group['key']) && $field_group['key'] === 'group_property_tabbed') {
                        acf_delete_field_group($field_group['key']);
                    }
                }
            }
            
            // Force create the fields
            try {
                create_property_tabbed_fields();
                update_option('solvista_acf_fields_created', true);
                echo '<div class="notice notice-success"><p><strong>SUCCESS!</strong> ACF fields created directly! Check the field groups below.</p></div>';
            } catch (Exception $e) {
                echo '<div class="notice notice-error"><p><strong>ERROR:</strong> ' . $e->getMessage() . '</p></div>';
            }
        }
        
        if (isset($_POST['create_test_property']) && wp_verify_nonce($_POST['acf_test_nonce'], 'acf_test_actions')) {
            $post_id = wp_insert_post([
                'post_title' => 'Test Property - ' . date('Y-m-d H:i:s'),
                'post_content' => 'This is a test property to verify ACF fields are working.',
                'post_status' => 'publish',
                'post_type' => 'property'
            ]);
            
            if ($post_id && !is_wp_error($post_id)) {
                // Try to set some ACF fields
                if (function_exists('update_field')) {
                    update_field('location', 'Marbella', $post_id);
                    update_field('type', 'Apartment', $post_id);
                    update_field('beds', 2, $post_id);
                    update_field('baths', 2, $post_id);
                    update_field('sale_price', 250000, $post_id);
                    update_field('for_sale', 1, $post_id);
                }
                
                echo '<div class="notice notice-success"><p>Test property created! <a href="' . get_edit_post_link($post_id) . '">Edit it here</a>.</p></div>';
            } else {
                echo '<div class="notice notice-error"><p>Failed to create test property.</p></div>';
            }
        }
        ?>
        
        <div class="card">
            <h2>Debug Information</h2>
            <p><strong>ACF Functions Available:</strong></p>
            <ul>
                <li>acf_add_local_field_group: <?php echo function_exists('acf_add_local_field_group') ? '✓' : '✗'; ?></li>
                <li>get_field: <?php echo function_exists('get_field') ? '✓' : '✗'; ?></li>
                <li>update_field: <?php echo function_exists('update_field') ? '✓' : '✗'; ?></li>
                <li>get_field_object: <?php echo function_exists('get_field_object') ? '✓' : '✗'; ?></li>
            </ul>
            
            <p><strong>Theme Path:</strong> <?php echo get_template_directory(); ?></p>
            <p><strong>ACF Setup File:</strong> <?php echo get_template_directory() . '/inc/acf-bulk-setup.php'; ?></p>
            <p><strong>ACF Setup File Exists:</strong> <?php echo file_exists(get_template_directory() . '/inc/acf-bulk-setup.php') ? '✓' : '✗'; ?></p>
            
            <p><strong>ACF Fields Created Option:</strong> <?php echo get_option('solvista_acf_fields_created', 'not set'); ?></p>
            <p><strong>ACF Init Hook:</strong> <?php echo has_action('acf/init', 'solvista_init_acf_fields') ? '✓ Hooked' : '✗ Not Hooked'; ?></p>
            <p><strong>ACF Init Hook Priority:</strong> <?php echo has_action('acf/init', 'solvista_init_acf_fields') ? 'Hooked' : 'Not Hooked'; ?></p>
            
            <?php if (function_exists('solvista_init_acf_fields')): ?>
                <p><strong>solvista_init_acf_fields function:</strong> ✓ Available</p>
            <?php else: ?>
                <p><strong>solvista_init_acf_fields function:</strong> ✗ Not Available</p>
            <?php endif; ?>
        </div>
    </div>
    <?php
} 