# ACF Field Setup Instructions

## What Was Wrong

You had multiple conflicting ACF field creation files:
1. `page-templates/acf-bulk-setup.php` (conflicting)
2. `inc/create-test-properties.php` (test properties only)
3. Multiple field creation calls in `functions.php`

## What I Fixed

1. **Created a clean ACF setup file**: `inc/acf-bulk-setup.php`
2. **Removed conflicting files**: Deleted the old `page-templates/acf-bulk-setup.php`
3. **Added proper includes**: Updated `functions.php` to include the clean setup
4. **Added test page**: Created `inc/acf-test.php` for debugging

## How to Test

### Step 1: Check ACF Plugin
1. Go to WordPress Admin → Plugins
2. Make sure "Advanced Custom Fields Pro" is installed and activated
3. If not, install and activate it

### Step 2: Test ACF Fields
1. Go to WordPress Admin → Properties → ACF Test
2. Check if all status indicators are green ✓
3. If fields aren't created, click "Reset ACF Fields" and refresh the page
4. Try creating a test property to verify fields work

### Step 3: Create a Property
1. Go to WordPress Admin → Properties → Add New
2. You should see 7 field groups:
   - Property Details
   - Property Pricing
   - Property Features
   - Property Descriptions
   - Property Media
   - Property Address
   - Property Contacts

### Step 4: Test Property Creation
1. Fill in the basic fields (title, location, type, price)
2. Publish the property
3. Check if it appears in your property search

## Troubleshooting

### If ACF Fields Don't Appear:
1. Check if ACF Pro is activated
2. Go to Properties → ACF Test
3. Click "Reset ACF Fields"
4. Refresh any admin page
5. Check if field groups are created

### If Properties Don't Save:
1. Make sure all required fields are filled
2. Check WordPress error logs
3. Try creating a property with minimal data first

### If Fields Are Missing:
1. Go to Custom Fields → Field Groups
2. Check if field groups are assigned to "Property" post type
3. Make sure field groups are published

## File Structure

```
oceanwp/
├── inc/
│   ├── acf-bulk-setup.php     # Clean ACF field creation
│   ├── acf-test.php           # Test and debug page
│   └── create-test-properties.php  # Test property creation
├── functions.php              # Main theme file (includes ACF setup)
└── ACF_SETUP_INSTRUCTIONS.md  # This file
```

## Key Features

- **7 Field Groups**: Organized by category
- **No Conflicts**: Single source of truth for field creation
- **Test Tools**: Built-in testing and debugging
- **Error Prevention**: Checks for ACF availability before creating fields
- **One-time Creation**: Fields are created only once, not on every page load

## Next Steps

1. Test the ACF fields work
2. Create some sample properties
3. Test the property search functionality
4. Remove the test files if everything works

If you need to reset everything, you can:
1. Delete the `solvista_acf_fields_created` option from wp_options table
2. Refresh any admin page to recreate fields 