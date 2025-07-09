# Property Editing Guide

## Overview

This guide explains how to edit properties and use the new property details templates that match the design from the reference page exactly.

## Available Templates

### 1. Property Details Template (New)
- **File**: `property-details-template.php`
- **Usage**: Create a new page and select "Property Details Template" from the template dropdown
- **URL Format**: `your-site.com/property-details-page/?property_id=123`
- **Features**: 
  - Matches the reference design 1:1
  - Dynamic data from ACF fields
  - Responsive gallery with thumbnails
  - Interactive map
  - Contact form with AJAX submission
  - Professional styling

### 2. Single Property Template (Updated)
- **File**: `single-property.php`
- **Usage**: Automatically used for individual property pages
- **URL Format**: `your-site.com/property/property-name/`
- **Features**:
  - Updated styling to match the design
  - Tabbed interface for property information
  - Contact form
  - Property gallery
  - Map integration

## How to Edit Properties

### Method 1: WordPress Admin Panel

1. **Access Properties**:
   - Go to WordPress Admin → Properties
   - You'll see all your properties listed

2. **Edit a Property**:
   - Click on any property title to edit
   - You'll see the ACF fields organized in tabs:
     - **Property Details**: Basic info (type, bedrooms, bathrooms, etc.)
     - **Pricing**: Sale/rental prices and availability
     - **Features**: Property features and amenities
     - **Property Address**: Full address and GPS coordinates
     - **Property Contact**: Owner and key information
     - **Descriptions**: Multi-language descriptions
     - **Media & Gallery**: Images, virtual tours, videos

3. **Key Fields to Fill**:
   - **Title**: Property name (e.g., "Luxury Penthouse Puerto Banús")
   - **Location**: City/area (e.g., "Marbella")
   - **Type**: Property type (Apartment, House, etc.)
   - **Beds/Baths**: Number of bedrooms and bathrooms
   - **Built Size**: Property size in square meters
   - **Sale Price**: Price in euros
   - **Description**: Detailed property description
   - **Property Gallery**: Upload multiple images
   - **GPS Coordinates**: For map display

### Method 2: Using the Property Details Template

1. **Create a New Page**:
   - Go to Pages → Add New
   - Set title (e.g., "Property Details")
   - In Page Attributes, select "Property Details Template"
   - Publish the page

2. **Access Property Details**:
   - Use URL: `your-site.com/property-details-page/?property_id=123`
   - Replace `123` with the actual property ID
   - The template will automatically load the property data

3. **Find Property ID**:
   - Go to Properties in admin
   - Hover over a property title
   - The ID appears in the URL or use the "Quick Edit" option

## ACF Fields Reference

### Property Details Tab
- **Country**: Spain (default)
- **Province**: Málaga, Alicante, Barcelona
- **Location**: City/area name
- **Type**: Apartment, House, Plot, Commercial
- **SubType**: Specific property type
- **Beds**: Number of bedrooms
- **Baths**: Number of bathrooms
- **Built (m²)**: Property size
- **Terrace (m²)**: Terrace size
- **Floor No**: Floor number
- **Levels**: Number of levels
- **Completed**: Completion status
- **Year Completed**: Construction year
- **Garages/Parking**: Number of parking spaces
- **Orientation**: Property orientation

### Pricing Tab
- **Sale Price (€)**: Property price
- **Rental Price (€/month)**: Monthly rent
- **For Sale**: Toggle for sale availability
- **For Rent**: Toggle for rental availability

### Features Tab
- **Quick Features**: Checkboxes for common features
  - Sea Views, Mountain Views, Golf Views
  - Pool, Garage, Terrace, Garden
  - Furnished, Air Conditioning, Heating
  - Luxury, New Construction, Investment
  - Frontline Beach, Frontline Golf

### Property Address Tab
- **Property Address Line 1-3**: Full address
- **Post Code**: Postal code
- **GPS-X (Latitude)**: Latitude coordinate
- **GPS-Y (Longitude)**: Longitude coordinate
- **Directions**: How to get there

### Property Contact Tab
- **Owner 1/2**: Property owner names
- **Key Holder**: Person holding the keys
- **Lawyer Contact**: Legal contact information
- **Developer**: Property developer
- **Key Status**: Vendor, In Office, Booked Out, None
- **Key ID**: Key identification
- **Key Details**: Additional key information
- **Private Notes**: Internal notes

### Descriptions Tab
- **Description (English)**: English description with rich text editor
- **Description (Spanish)**: Spanish description with rich text editor

### Media & Gallery Tab
- **Property Gallery**: Upload multiple images
- **Virtual Tour URL**: Link to virtual tour
- **Video Tour URL**: Link to video tour

## Styling and Customization

### CSS File
- **File**: `property-details.css`
- **Location**: `page-templates/property-details.css`
- **Features**: Complete styling that matches the reference design

### Key Design Elements
- **Colors**: 
  - Primary: #EA682F (Orange)
  - Secondary: #2E2118 (Dark Brown)
  - Background: #f8f9fa (Light Gray)
- **Font**: Onest (Google Fonts)
- **Layout**: Responsive grid system
- **Components**: Cards, forms, galleries, maps

### Customization Options
1. **Colors**: Edit the CSS variables in `property-details.css`
2. **Layout**: Modify the grid system in the CSS
3. **Components**: Customize individual component styles
4. **Responsive**: Adjust breakpoints for different screen sizes

## Contact Form

### Features
- AJAX submission (no page reload)
- Email notifications to admin
- Form validation
- Success/error messages
- Spam protection with nonces

### Configuration
- **Admin Email**: Set in WordPress Settings → General
- **Email Template**: Customizable in `functions.php`
- **Storage**: Enquiries stored as post meta

## Map Integration

### Features
- Interactive Leaflet.js map
- Property marker with popup
- GPS coordinates from ACF fields
- Responsive design

### Configuration
- **Map Provider**: OpenStreetMap (free)
- **Zoom Level**: 14 (default)
- **Marker**: Custom property marker
- **Popup**: Property title and location

## Troubleshooting

### Common Issues

1. **Property Not Found**:
   - Check property ID in URL
   - Verify property exists and is published
   - Check ACF fields are properly set

2. **Images Not Displaying**:
   - Ensure featured image is set
   - Check property gallery field
   - Verify image URLs are accessible

3. **Contact Form Not Working**:
   - Check AJAX handler is loaded
   - Verify nonce is generated
   - Check email settings in WordPress

4. **Map Not Loading**:
   - Verify GPS coordinates are set
   - Check Leaflet.js is loaded
   - Ensure coordinates are valid

### Debug Mode
Add this to `wp-config.php` for debugging:
```php
define('WP_DEBUG', true);
define('WP_DEBUG_LOG', true);
```

## Best Practices

### Content Guidelines
1. **Images**: Use high-quality images (1200x800px minimum)
2. **Descriptions**: Write detailed, engaging descriptions
3. **Features**: Be specific about property features
4. **Pricing**: Always include accurate pricing
5. **Location**: Provide exact GPS coordinates

### SEO Optimization
1. **Titles**: Use descriptive property titles
2. **Descriptions**: Include relevant keywords
3. **Images**: Add alt text to all images
4. **Meta**: Fill in all ACF fields for better search

### Performance
1. **Images**: Optimize images before upload
2. **Gallery**: Limit gallery to 10-15 images
3. **Caching**: Enable WordPress caching
4. **CDN**: Use CDN for images if possible

## Support

For technical support or customization requests:
- Check the WordPress error logs
- Review the browser console for JavaScript errors
- Verify all required plugins are active
- Test with default theme to isolate issues

## Updates and Maintenance

### Regular Tasks
1. **Backup**: Regular backups of property data
2. **Updates**: Keep WordPress and plugins updated
3. **Testing**: Test contact forms regularly
4. **Monitoring**: Monitor site performance

### Security
1. **Nonces**: Contact form uses WordPress nonces
2. **Sanitization**: All form data is sanitized
3. **Validation**: Server-side validation implemented
4. **Updates**: Keep security plugins updated 