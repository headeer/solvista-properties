<?php
/**
 * Template Name: Property Details Template
 * Template Post Type: page
 * 
 * This template displays property details in the exact same format as the reference page
 * https://solvistaproperty.com/property-details/?P_RefId=R4855651&P_ApiId=60826
 */

get_header(); ?>

<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php wp_head(); ?>
    <link href="https://fonts.googleapis.com/css2?family=Onest:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <style>
        /* Reset and base styles */
        .property-details-container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 20px;
            background: white;
        }

        /* Header Section */
        .property-header {
            margin-bottom: 40px;
        }

        .property-title {
            font-size: 42px;
            font-weight: 600;
            color: #2E2118;
            margin-bottom: 10px;
            line-height: 1.2;
        }

        .property-location {
            font-size: 18px;
            color: #666;
            margin-bottom: 20px;
        }

        .property-price {
            font-size: 36px;
            font-weight: 700;
            color: #EA682F;
            margin-bottom: 30px;
        }

        /* Gallery Section */
        .property-gallery {
            margin-bottom: 40px;
        }

        .gallery-main {
            position: relative;
            margin-bottom: 20px;
        }

        .main-image {
            width: 100%;
            height: 500px;
            object-fit: cover;
            border-radius: 8px;
        }

        .gallery-thumbnails {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 10px;
            margin-top: 15px;
        }

        .thumbnail {
            width: 100%;
            height: 100px;
            object-fit: cover;
            border-radius: 4px;
            cursor: pointer;
            transition: opacity 0.3s;
        }

        .thumbnail:hover {
            opacity: 0.8;
        }

        /* Property Info Grid */
        .property-info-grid {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 40px;
            margin-bottom: 40px;
        }

        .property-details {
            background: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .property-sidebar {
           
        }

        .section-title {
            font-size: 24px;
            font-weight: 600;
            color: #2E2118;
            margin-bottom: 20px;
            border-bottom: 2px solid #EA682F;
            padding-bottom: 10px;
        }

        .property-description {
            font-size: 16px;
            line-height: 1.8;
            color: #555;
            margin-bottom: 30px;
        }

        /* Property Stats */
        .property-stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-item {
            text-align: center;
            padding: 20px;
            background: #f8f9fa;
            border-radius: 8px;
            border-left: 4px solid #EA682F;
        }

        .stat-value {
            font-size: 28px;
            font-weight: 700;
            color: #EA682F;
            margin-bottom: 5px;
        }

        .stat-label {
            font-size: 14px;
            color: #666;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        /* Property Specifications */
        .property-specs {
            margin-bottom: 30px;
        }

        .specs-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 15px;
        }

        .spec-item {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 8px;
            border-left: 3px solid #EA682F;
        }

        .spec-label {
            font-size: 14px;
            color: #666;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 5px;
        }

        .spec-value {
            font-size: 16px;
            font-weight: 600;
            color: #2E2118;
        }

        /* Features Section */
        .features-section {
            margin-bottom: 30px;
        }

        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 20px;
        }

        .feature-category {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 8px;
        }

        .feature-category h4 {
            font-size: 18px;
            font-weight: 600;
            color: #2E2118;
            margin-bottom: 15px;
            border-bottom: 1px solid #ddd;
            padding-bottom: 8px;
        }

        .feature-list {
            list-style: none;
            margin: 0;
            padding: 0;
        }

        .feature-list li {
            padding: 5px 0;
            color: #555;
            position: relative;
            padding-left: 20px;
        }

        .feature-list li:before {
            content: "✓";
            position: absolute;
            left: 0;
            color: #EA682F;
            font-weight: bold;
        }

        /* Energy Rating */
        .energy-rating {
            background: #e8f5e8;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 30px;
        }

        .energy-rating h4 {
            color: #2E2118;
            margin-bottom: 15px;
        }

        .energy-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
        }

        .energy-item {
            text-align: center;
            padding: 15px;
            background: white;
            border-radius: 6px;
        }

        .energy-letter {
            font-size: 32px;
            font-weight: 700;
            color: #EA682F;
            margin-bottom: 5px;
        }

        .energy-label {
            font-size: 12px;
            color: #666;
            text-transform: uppercase;
        }

        /* Pricing Details */
        .pricing-details {
            background: #fff3e0;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 30px;
        }

        .pricing-details h4 {
            color: #2E2118;
            margin-bottom: 15px;
        }

        .pricing-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
        }

        .pricing-item {
            background: white;
            padding: 15px;
            border-radius: 6px;
            text-align: center;
        }

        .pricing-value {
            font-size: 20px;
            font-weight: 700;
            color: #EA682F;
            margin-bottom: 5px;
        }

        .pricing-label {
            font-size: 12px;
            color: #666;
            text-transform: uppercase;
        }

        /* Contact Form */
        .contact-form {
            background: #f8f9fa;
            padding: 25px;
            border-radius: 8px;
            border: 2px solid #EA682F;
        }

        .contact-form h3 {
            font-size: 20px;
            font-weight: 600;
            color: #2E2118;
            margin-bottom: 20px;
        }

        .form-group {
            margin-bottom: 15px;
        }

        .form-group label {
            display: block;
            font-size: 14px;
            font-weight: 500;
            color: #555;
            margin-bottom: 5px;
        }

        .form-group input,
        .form-group textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 14px;
            font-family: 'Onest', sans-serif;
        }

        .form-group textarea {
            resize: vertical;
            min-height: 100px;
        }

        .submit-btn {
            background: #EA682F;
            color: white;
            border: none;
            padding: 15px 30px;
            border-radius: 4px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.3s;
            width: 100%;
        }

        .submit-btn:hover {
            background: #d45a25;
        }

        /* Map Section */
        .map-section {
            margin-bottom: 40px;
        }

        #property-map {
            width: 100%;
            height: 400px;
            border-radius: 8px;
            overflow: hidden;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .property-info-grid {
                grid-template-columns: 1fr;
                gap: 20px;
            }

            .property-title {
                font-size: 28px;
            }

            .property-price {
                font-size: 28px;
            }

            .main-image {
                height: 300px;
            }

            .property-stats {
                grid-template-columns: repeat(2, 1fr);
            }

            .features-grid {
                grid-template-columns: 1fr;
            }
        }

        /* Loading States */
        .loading {
            text-align: center;
            padding: 40px;
            color: #666;
        }

        .error {
            background: #ffebee;
            color: #c62828;
            padding: 20px;
            border-radius: 8px;
            margin: 20px 0;
        }

        /* Empty state for features */
        .no-features {
            color: #999;
            font-style: italic;
            text-align: center;
            padding: 20px;
        }
    </style>
</head>

<main class="property-details-container">
    <?php
    // Get property ID from URL parameter or use default
    $property_id = isset($_GET['property_id']) ? intval($_GET['property_id']) : 0;
    
    if ($property_id && get_post_type($property_id) === 'property') {
        $property = get_post($property_id);
        $fields = get_fields($property_id);
        
        // Property data - Basic Details
        $title = $property->post_title;
        $location = $fields['location'] ?? '';
        $province = $fields['province'] ?? '';
        $country = $fields['country'] ?? 'Spain';
        $type = $fields['type'] ?? 'Property';
        $listed_by = $fields['listed_by'] ?? '';
        $viewings = $fields['viewings'] ?? '';
        
        // Property Specifications
        $bedrooms = $fields['beds'] ?? 0;
        $bathrooms = $fields['baths'] ?? 0;
        $built_size = $fields['built_sqm'] ?? 0;
        $terrace_size = $fields['terrace_sqm'] ?? 0;
        $total_size = $fields['total_size'] ?? 0;
        $garden_plot_size = $fields['garden_plot_size'] ?? 0;
        $floor = $fields['floor'] ?? 0;
        $levels = $fields['levels'] ?? 0;
        $storeys = $fields['storeys'] ?? 0;
        $properties_in_building = $fields['properties_in_building'] ?? 0;
        $orientation = $fields['orientation'] ?? '';
        $dimensions = $fields['dimensions'] ?? 'Metres';
        $completed = $fields['completed'] ?? '';
        $completion_year = $fields['completion_year'] ?? '';
        $garages = $fields['garages'] ?? 0;
        
        // Pricing Information
        $sale_price_type = $fields['sale_price_type'] ?? 'Fixed Price';
        $sale_price = $fields['sale_price'] ?? 0;
        $sale_price_from = $fields['sale_price_from'] ?? 0;
        $sale_price_to = $fields['sale_price_to'] ?? 0;
        $rental_price = $fields['rental_price'] ?? 0;
        $for_sale = $fields['for_sale'] ?? false;
        $for_rent = $fields['for_rent'] ?? false;
        $commission = $fields['commission'] ?? 0;
        $commission_percentage = $fields['commission_percentage'] ?? 0;
        $community_fees = $fields['community_fees'] ?? 0;
        $garbage_tax = $fields['garbage_tax'] ?? 0;
        $ibi_fees = $fields['ibi_fees'] ?? 0;
        $pricing_notes = $fields['pricing_notes'] ?? '';
        
        // Energy Rating
        $energy_rating = $fields['energy_rating_section'] ?? array();
        $co2_emissions = $energy_rating['co2_emissions'] ?? 0;
        $co2_rating_letter = $energy_rating['co2_rating_letter'] ?? '';
        $energy_consumption = $energy_rating['energy_consumption'] ?? 0;
        $energy_rating_letter = $energy_rating['energy_rating_letter'] ?? '';
        
        // Documents
        $nota_simple = $fields['nota_simple'] ?? false;
        $ibi_receipt = $fields['ibi_receipt'] ?? false;
        $first_occupancy_licence = $fields['first_occupancy_licence'] ?? false;
        $agency_ref = $fields['agency_ref'] ?? '';
        
        // Address Information
        $address_1 = $fields['address_1'] ?? '';
        $address_2 = $fields['address_2'] ?? '';
        $address_3 = $fields['address_3'] ?? '';
        $post_code = $fields['post_code'] ?? '';
        $gps_x = $fields['gps_x'] ?? 36.5;
        $gps_y = $fields['gps_y'] ?? -4.5;
        $directions = $fields['directions'] ?? '';
        
        // Descriptions
        $description_en = $fields['description_en'] ?? '';
        $description_pl = $fields['description_pl'] ?? '';
        $description = $description_en ?: $description_pl ?: $property->post_content;
        
        // Features - All categories
        $setting_features = $fields['setting_features'] ?? array();
        $orientation_features = $fields['orientation_features'] ?? array();
        $condition_features = $fields['condition_features'] ?? array();
        $pool_features = $fields['pool_features'] ?? array();
        $climate_control_features = $fields['climate_control_features'] ?? array();
        $views_features = $fields['views_features'] ?? array();
        $general_features = $fields['general_features'] ?? array();
        $furniture_features = $fields['furniture_features'] ?? array();
        $kitchen_features = $fields['kitchen_features'] ?? array();
        $garden_features = $fields['garden_features'] ?? array();
        $security_features = $fields['security_features'] ?? array();
        $parking_features = $fields['parking_features'] ?? array();
        $utilities_features = $fields['utilities_features'] ?? array();
        $category_features = $fields['category_features'] ?? array();
        
        // Media
        $property_gallery = $fields['property_gallery'] ?? array();
        $reference = $fields['reference'] ?? 'MAN-' . $property_id;
        
        // Format price based on type
        $formatted_price = '';
        if ($sale_price_type === 'Fixed Price' && $sale_price > 0) {
            $formatted_price = '€' . number_format($sale_price);
        } elseif ($sale_price_type === 'Price Min.' && $sale_price > 0) {
            $formatted_price = '€' . number_format($sale_price) . ' (Min.)';
        } elseif ($sale_price_type === 'Price Range' && $sale_price_from > 0 && $sale_price_to > 0) {
            $formatted_price = '€' . number_format($sale_price_from) . ' - €' . number_format($sale_price_to);
        } else {
            $formatted_price = 'Price on request';
        }
        
        // Get images
        $images = array();
        if (has_post_thumbnail($property_id)) {
            $featured_image = wp_get_attachment_image_src(get_post_thumbnail_id($property_id), 'large');
            if ($featured_image) {
                $images[] = $featured_image[0];
            }
        }
        
        if (!empty($property_gallery)) {
            foreach ($property_gallery as $image) {
                $images[] = $image['sizes']['large'] ?? $image['url'];
            }
        }
        
        if (empty($images)) {
            $images[] = 'https://via.placeholder.com/1200x800/cccccc/666666?text=No+Image+Available';
        }
    ?>
    
    <!-- Property Header -->
    <div class="property-header">
        <h1 class="property-title"><?php echo esc_html($title); ?></h1>
        <div class="property-location">
            <?php echo esc_html($location); ?><?php echo $province ? ', ' . esc_html($province) : ''; ?>, <?php echo esc_html($country); ?>
        </div>
        <div class="property-price"><?php echo esc_html($formatted_price); ?></div>
    </div>

    <!-- Property Gallery -->
    <div class="property-gallery">
        <div class="gallery-main">
            <img id="main-image" src="<?php echo esc_url($images[0]); ?>" alt="<?php echo esc_attr($title); ?>" class="main-image">
        </div>
        <?php if (count($images) > 1): ?>
        <div class="gallery-thumbnails">
            <?php foreach ($images as $index => $image): ?>
            <img src="<?php echo esc_url($image); ?>" 
                 alt="<?php echo esc_attr($title); ?> - Image <?php echo $index + 1; ?>" 
                 class="thumbnail" 
                 onclick="changeMainImage('<?php echo esc_url($image); ?>')">
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </div>

    <!-- Property Info Grid -->
    <div class="property-info-grid">
        <!-- Property Details -->
        <div class="property-details">
            <h2 class="section-title">Property Description</h2>
            <div class="property-description">
                <?php echo wp_kses_post(wpautop($description)); ?>
            </div>

            <!-- Property Stats -->
            <div class="property-stats">
                <div class="stat-item">
                    <div class="stat-value"><?php echo esc_html($type); ?></div>
                    <div class="stat-label">Type</div>
                </div>
                <?php if ($bedrooms > 0): ?>
                <div class="stat-item">
                    <div class="stat-value"><?php echo $bedrooms; ?></div>
                    <div class="stat-label">Bedrooms</div>
                </div>
                <?php endif; ?>
                <?php if ($bathrooms > 0): ?>
                <div class="stat-item">
                    <div class="stat-value"><?php echo $bathrooms; ?></div>
                    <div class="stat-label">Bathrooms</div>
                </div>
                <?php endif; ?>
                <?php if ($built_size > 0): ?>
                <div class="stat-item">
                    <div class="stat-value"><?php echo $built_size; ?> m²</div>
                    <div class="stat-label">Built Size</div>
                </div>
                <?php endif; ?>
                <?php if ($terrace_size > 0): ?>
                <div class="stat-item">
                    <div class="stat-value"><?php echo $terrace_size; ?> m²</div>
                    <div class="stat-label">Terrace</div>
                </div>
                <?php endif; ?>
            </div>

            <!-- Property Specifications -->
            <div class="property-specs">
                <h3 class="section-title">Property Specifications</h3>
                <div class="specs-grid">
                    <?php if ($floor > 0): ?>
                    <div class="spec-item">
                        <div class="spec-label">Floor</div>
                        <div class="spec-value"><?php echo $floor; ?></div>
                    </div>
                    <?php endif; ?>
                    
                    <?php if ($levels > 0): ?>
                    <div class="spec-item">
                        <div class="spec-label">Levels</div>
                        <div class="spec-value"><?php echo $levels; ?></div>
                    </div>
                    <?php endif; ?>
                    
                    <?php if ($storeys > 0): ?>
                    <div class="spec-item">
                        <div class="spec-label">Storeys</div>
                        <div class="spec-value"><?php echo $storeys; ?></div>
                    </div>
                    <?php endif; ?>
                    
                    <?php if ($properties_in_building > 0): ?>
                    <div class="spec-item">
                        <div class="spec-label">Properties in Building</div>
                        <div class="spec-value"><?php echo $properties_in_building; ?></div>
                    </div>
                    <?php endif; ?>
                    
                    <?php if ($orientation): ?>
                    <div class="spec-item">
                        <div class="spec-label">Orientation</div>
                        <div class="spec-value"><?php echo esc_html($orientation); ?></div>
                    </div>
                    <?php endif; ?>
                    
                    <?php if ($completed): ?>
                    <div class="spec-item">
                        <div class="spec-label">Status</div>
                        <div class="spec-value"><?php echo esc_html($completed); ?></div>
                    </div>
                    <?php endif; ?>
                    
                    <?php if ($completion_year): ?>
                    <div class="spec-item">
                        <div class="spec-label">Year Completed</div>
                        <div class="spec-value"><?php echo esc_html($completion_year); ?></div>
                    </div>
                    <?php endif; ?>
                    
                    <?php if ($garages > 0): ?>
                    <div class="spec-item">
                        <div class="spec-label">Garages/Parking</div>
                        <div class="spec-value"><?php echo $garages; ?></div>
                    </div>
                    <?php endif; ?>
                    
                    <?php if ($total_size > 0): ?>
                    <div class="spec-item">
                        <div class="spec-label">Total Size</div>
                        <div class="spec-value"><?php echo $total_size; ?> m²</div>
                    </div>
                    <?php endif; ?>
                    
                    <?php if ($garden_plot_size > 0): ?>
                    <div class="spec-item">
                        <div class="spec-label">Garden/Plot Size</div>
                        <div class="spec-value"><?php echo $garden_plot_size; ?> m²</div>
                    </div>
                    <?php endif; ?>
                    
                    <?php if ($agency_ref): ?>
                    <div class="spec-item">
                        <div class="spec-label">Agency Ref</div>
                        <div class="spec-value"><?php echo esc_html($agency_ref); ?></div>
                    </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Energy Rating -->
            <?php if ($energy_rating_letter || $co2_rating_letter || $energy_consumption > 0 || $co2_emissions > 0): ?>
            <div class="energy-rating">
                <h4>Energy Rating</h4>
                <div class="energy-grid">
                    <?php if ($energy_rating_letter): ?>
                    <div class="energy-item">
                        <div class="energy-letter"><?php echo esc_html($energy_rating_letter); ?></div>
                        <div class="energy-label">Energy Rating</div>
                    </div>
                    <?php endif; ?>
                    
                    <?php if ($co2_rating_letter): ?>
                    <div class="energy-item">
                        <div class="energy-letter"><?php echo esc_html($co2_rating_letter); ?></div>
                        <div class="energy-label">CO2 Rating</div>
                    </div>
                    <?php endif; ?>
                    
                    <?php if ($energy_consumption > 0): ?>
                    <div class="energy-item">
                        <div class="energy-letter"><?php echo $energy_consumption; ?></div>
                        <div class="energy-label">Energy Consumption (kWh/m²)</div>
                    </div>
                    <?php endif; ?>
                    
                    <?php if ($co2_emissions > 0): ?>
                    <div class="energy-item">
                        <div class="energy-letter"><?php echo $co2_emissions; ?></div>
                        <div class="energy-label">CO2 Emissions (kg/m²)</div>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
            <?php endif; ?>

            <!-- Pricing Details -->
            <?php if ($community_fees > 0 || $garbage_tax > 0 || $ibi_fees > 0 || $commission > 0): ?>
            <div class="pricing-details">
                <h4>Additional Costs</h4>
                <div class="pricing-grid">
                    <?php if ($community_fees > 0): ?>
                    <div class="pricing-item">
                        <div class="pricing-value">€<?php echo number_format($community_fees); ?></div>
                        <div class="pricing-label">Community Fees (monthly)</div>
                    </div>
                    <?php endif; ?>
                    
                    <?php if ($garbage_tax > 0): ?>
                    <div class="pricing-item">
                        <div class="pricing-value">€<?php echo number_format($garbage_tax); ?></div>
                        <div class="pricing-label">Garbage Tax (yearly)</div>
                    </div>
                    <?php endif; ?>
                    
                    <?php if ($ibi_fees > 0): ?>
                    <div class="pricing-item">
                        <div class="pricing-value">€<?php echo number_format($ibi_fees); ?></div>
                        <div class="pricing-label">IBI Fees (yearly)</div>
                    </div>
                    <?php endif; ?>
                    
                    <?php if ($commission > 0): ?>
                    <div class="pricing-item">
                        <div class="pricing-value">€<?php echo number_format($commission); ?></div>
                        <div class="pricing-label">Commission</div>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
            <?php endif; ?>

            <!-- Features Section -->
            <?php 
            $all_features = array(
                'Setting' => $setting_features,
                'Orientation' => $orientation_features,
                'Condition' => $condition_features,
                'Pool' => $pool_features,
                'Climate Control' => $climate_control_features,
                'Views' => $views_features,
                'Features' => $general_features,
                'Furniture' => $furniture_features,
                'Kitchen' => $kitchen_features,
                'Garden' => $garden_features,
                'Security' => $security_features,
                'Parking' => $parking_features,
                'Utilities' => $utilities_features,
                'Category' => $category_features
            );
            
            $has_features = false;
            foreach ($all_features as $features) {
                if (!empty($features)) {
                    $has_features = true;
                    break;
                }
            }
            ?>
            
            <?php if ($has_features): ?>
            <div class="features-section">
                <h3 class="section-title">Features and Details</h3>
                <div class="features-grid">
                    <?php foreach ($all_features as $category_name => $features): ?>
                        <?php if (!empty($features)): ?>
                        <div class="feature-category">
                            <h4><?php echo esc_html($category_name); ?></h4>
                            <ul class="feature-list">
                                <?php foreach ($features as $feature): ?>
                                <li><?php echo esc_html(ucwords(str_replace('_', ' ', $feature))); ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php else: ?>
            <div class="features-section">
                <h3 class="section-title">Features and Details</h3>
                <div class="no-features">No features have been added to this property yet.</div>
            </div>
            <?php endif; ?>

            <!-- Documents Available -->
            <?php if ($nota_simple || $ibi_receipt || $first_occupancy_licence): ?>
            <div class="features-section">
                <h3 class="section-title">Documents Available</h3>
                <div class="features-grid">
                    <div class="feature-category">
                        <h4>Legal Documents</h4>
                        <ul class="feature-list">
                            <?php if ($nota_simple): ?>
                            <li>Nota Simple</li>
                            <?php endif; ?>
                            <?php if ($ibi_receipt): ?>
                            <li>IBI Receipt</li>
                            <?php endif; ?>
                            <?php if ($first_occupancy_licence): ?>
                            <li>First Occupancy Licence / AFO</li>
                            <?php endif; ?>
                        </ul>
                    </div>
                </div>
            </div>
            <?php endif; ?>

            <!-- Property Location -->
            <div class="map-section">
                <h3 class="section-title">Property Location</h3>
                <div id="property-map"></div>
                <?php if ($directions): ?>
                <div style="margin-top: 15px; padding: 15px; background: #f8f9fa; border-radius: 6px;">
                    <h4 style="margin-bottom: 10px; color: #2E2118;">Directions</h4>
                    <p style="color: #555; line-height: 1.6;"><?php echo esc_html($directions); ?></p>
                </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Property Sidebar -->
        <div class="property-sidebar">
            <div class="contact-form">
                <h3>Contact form</h3>
                <form id="property-contact-form">
                    <input type="hidden" name="property_id" value="<?php echo $property_id; ?>">
                    <input type="hidden" name="property_reference" value="<?php echo esc_attr($reference); ?>">
                    
                    <div class="form-group">
                        <label for="first_name">First Name</label>
                        <input type="text" id="first_name" name="first_name" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="last_name">Last Name</label>
                        <input type="text" id="last_name" name="last_name" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="email" id="email" name="email" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="phone">Phone</label>
                        <input type="tel" id="phone" name="phone">
                    </div>
                    
                    <div class="form-group">
                        <label for="reference">Reference</label>
                        <input type="text" id="reference" name="reference" value="<?php echo esc_attr($reference); ?>" readonly>
                    </div>
                    
                    <div class="form-group">
                        <label for="message">Message</label>
                        <textarea id="message" name="message" placeholder="Your message about this property..."></textarea>
                    </div>
                    
                    <button type="submit" class="submit-btn">Send</button>
                </form>
                
                <div id="form-messages"></div>
            </div>
            
            <!-- Property Contact Info -->
            <?php if ($listed_by || $viewings): ?>
            <div style="margin-top: 30px; padding: 20px; background: #f8f9fa; border-radius: 8px;">
                <h4 style="margin-bottom: 15px; color: #2E2118;">Property Contact</h4>
                <?php if ($listed_by): ?>
                <p style="margin-bottom: 10px;"><strong>Listed by:</strong> <?php echo esc_html($listed_by); ?></p>
                <?php endif; ?>
                <?php if ($viewings && $viewings !== 'None'): ?>
                <p style="margin-bottom: 10px;"><strong>Viewings:</strong> <?php echo esc_html($viewings); ?></p>
                <?php endif; ?>
            </div>
            <?php endif; ?>
        </div>
    </div>

    <script>
    // Gallery functionality
    function changeMainImage(src) {
        document.getElementById('main-image').src = src;
    }

    // Initialize map
    document.addEventListener('DOMContentLoaded', function() {
        if (typeof L !== 'undefined') {
            var map = L.map('property-map').setView([<?php echo floatval($gps_x); ?>, <?php echo floatval($gps_y); ?>], 14);
            
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
            }).addTo(map);
            
            var marker = L.marker([<?php echo floatval($gps_x); ?>, <?php echo floatval($gps_y); ?>]).addTo(map);
            marker.bindPopup('<b><?php echo esc_js($title); ?></b><br><?php echo esc_js($location); ?>').openPopup();
        }

        // Contact form submission
        document.getElementById('property-contact-form').addEventListener('submit', function(e) {
            e.preventDefault();
            
            var formData = new FormData(this);
            formData.append('action', 'property_contact_form');
            formData.append('nonce', '<?php echo wp_create_nonce("property_contact_nonce"); ?>');
            
            var submitBtn = this.querySelector('.submit-btn');
            var originalText = submitBtn.textContent;
            submitBtn.textContent = 'Sending...';
            submitBtn.disabled = true;
            
            fetch('<?php echo admin_url("admin-ajax.php"); ?>', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                var messagesDiv = document.getElementById('form-messages');
                if (data.success) {
                    messagesDiv.innerHTML = '<div class="success">Message sent successfully!</div>';
                    this.reset();
                } else {
                    messagesDiv.innerHTML = '<div class="error">' + (data.data || 'There was an error sending your message.') + '</div>';
                }
            })
            .catch(error => {
                document.getElementById('form-messages').innerHTML = '<div class="error">There was an error sending your message.</div>';
            })
            .finally(() => {
                submitBtn.textContent = originalText;
                submitBtn.disabled = false;
            });
        });
    });
    </script>

    <style>
    .success {
        background: #e8f5e8;
        color: #388e3c;
        padding: 10px;
        border-radius: 4px;
        margin-top: 15px;
    }
    
    .error {
        background: #ffebee;
        color: #c62828;
        padding: 10px;
        border-radius: 4px;
        margin-top: 15px;
    }
    </style>

    <?php } else { ?>
    <div class="error">
        <h2>Property Not Found</h2>
        <p>The requested property could not be found. Please check the URL and try again.</p>
        <a href="/properties" style="color: #EA682F; text-decoration: none;">← Back to Properties</a>
    </div>
    <?php } ?>
</main>

<?php get_footer(); ?> 