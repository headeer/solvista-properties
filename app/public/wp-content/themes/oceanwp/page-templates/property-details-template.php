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
            max-width: 1300px;
            margin: 0 auto;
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

        /* Features Section */
        .features-section {
            margin-bottom: 30px;
        }

        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 15px;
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
    </style>
</head>

<main class="property-details-container">
    <?php
    // Get property ID from URL parameter or use default
    $property_id = isset($_GET['property_id']) ? intval($_GET['property_id']) : 0;
    
    if ($property_id && get_post_type($property_id) === 'property') {
        $property = get_post($property_id);
        $fields = get_fields($property_id);
        
        // Property data
        $title = $property->post_title;
        $location = $fields['location'] ?? '';
        $price = $fields['sale_price'] ?? 0;
        $type = $fields['type'] ?? 'Property';
        $bedrooms = $fields['beds'] ?? 0;
        $bathrooms = $fields['baths'] ?? 0;
        $built_size = $fields['built_sqm'] ?? 0;
        $terrace_size = $fields['terrace_sqm'] ?? 0;
        $description = $fields['description_en'] ?? $property->post_content;
        $property_gallery = $fields['property_gallery'] ?? array();
        $gps_x = $fields['gps_x'] ?? 36.5;
        $gps_y = $fields['gps_y'] ?? -4.5;
        $reference = $fields['reference'] ?? 'MAN-' . $property_id;
        
        // Get all feature fields from ACF
        $setting = $fields['setting'] ?? array();
        $orientation = $fields['orientation'] ?? array();
        $condition = $fields['condition'] ?? array();
        $pool = $fields['pool'] ?? array();
        $climate_control = $fields['climate_control'] ?? array();
        $views = $fields['views'] ?? array();
        $features = $fields['features'] ?? array();
        $furniture = $fields['furniture'] ?? array();
        $kitchen = $fields['kitchen'] ?? array();
        $garden = $fields['garden'] ?? array();
        $security = $fields['security'] ?? array();
        $parking = $fields['parking'] ?? array();
        $utilities = $fields['utilities'] ?? array();
        $category = $fields['category'] ?? array();
        
        // Format price
        $formatted_price = $price ? '€' . number_format($price) : 'Price on request';
        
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
        <div class="property-location"><?php echo esc_html($location); ?>, Costa del Sol</div>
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
                    <div class="stat-value"><?php echo $built_size; ?></div>
                    <div class="stat-label">sq ft</div>
                </div>
                <?php endif; ?>
            </div>

            <!-- Features Section -->
            <?php 
            $has_features = !empty($setting) || !empty($orientation) || !empty($condition) || !empty($pool) || 
                           !empty($climate_control) || !empty($views) || !empty($features) || !empty($furniture) || 
                           !empty($kitchen) || !empty($garden) || !empty($security) || !empty($parking) || 
                           !empty($utilities) || !empty($category);
            ?>
            <?php if ($has_features): ?>
            <div class="features-section">
                <h3 class="section-title">Features and Details</h3>
                <div class="features-grid">
                    
                    <?php if (!empty($setting)): ?>
                    <div class="feature-category">
                        <h4>Setting</h4>
                        <ul class="feature-list">
                            <?php foreach ($setting as $feature): ?>
                            <li><?php echo esc_html(ucwords(str_replace('_', ' ', $feature))); ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                    <?php endif; ?>
                    
                    <?php if (!empty($orientation)): ?>
                    <div class="feature-category">
                        <h4>Orientation</h4>
                        <ul class="feature-list">
                            <?php foreach ($orientation as $feature): ?>
                            <li><?php echo esc_html(ucwords(str_replace('_', ' ', $feature))); ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                    <?php endif; ?>
                    
                    <?php if (!empty($condition)): ?>
                    <div class="feature-category">
                        <h4>Condition</h4>
                        <ul class="feature-list">
                            <?php foreach ($condition as $feature): ?>
                            <li><?php echo esc_html(ucwords(str_replace('_', ' ', $feature))); ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                    <?php endif; ?>
                    
                    <?php if (!empty($pool)): ?>
                    <div class="feature-category">
                        <h4>Pool</h4>
                        <ul class="feature-list">
                            <?php foreach ($pool as $feature): ?>
                            <li><?php echo esc_html(ucwords(str_replace('_', ' ', $feature))); ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                    <?php endif; ?>
                    
                    <?php if (!empty($climate_control)): ?>
                    <div class="feature-category">
                        <h4>Climate Control</h4>
                        <ul class="feature-list">
                            <?php foreach ($climate_control as $feature): ?>
                            <li><?php echo esc_html(ucwords(str_replace('_', ' ', $feature))); ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                    <?php endif; ?>
                    
                    <?php if (!empty($views)): ?>
                    <div class="feature-category">
                        <h4>Views</h4>
                        <ul class="feature-list">
                            <?php foreach ($views as $feature): ?>
                            <li><?php echo esc_html(ucwords(str_replace('_', ' ', $feature))); ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                    <?php endif; ?>
                    
                    <?php if (!empty($features)): ?>
                    <div class="feature-category">
                        <h4>Features</h4>
                        <ul class="feature-list">
                            <?php foreach ($features as $feature): ?>
                            <li><?php echo esc_html(ucwords(str_replace('_', ' ', $feature))); ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                    <?php endif; ?>
                    
                    <?php if (!empty($furniture)): ?>
                    <div class="feature-category">
                        <h4>Furniture</h4>
                        <ul class="feature-list">
                            <?php foreach ($furniture as $feature): ?>
                            <li><?php echo esc_html(ucwords(str_replace('_', ' ', $feature))); ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                    <?php endif; ?>
                    
                    <?php if (!empty($kitchen)): ?>
                    <div class="feature-category">
                        <h4>Kitchen</h4>
                        <ul class="feature-list">
                            <?php foreach ($kitchen as $feature): ?>
                            <li><?php echo esc_html(ucwords(str_replace('_', ' ', $feature))); ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                    <?php endif; ?>
                    
                    <?php if (!empty($garden)): ?>
                    <div class="feature-category">
                        <h4>Garden</h4>
                        <ul class="feature-list">
                            <?php foreach ($garden as $feature): ?>
                            <li><?php echo esc_html(ucwords(str_replace('_', ' ', $feature))); ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                    <?php endif; ?>
                    
                    <?php if (!empty($security)): ?>
                    <div class="feature-category">
                        <h4>Security</h4>
                        <ul class="feature-list">
                            <?php foreach ($security as $feature): ?>
                            <li><?php echo esc_html(ucwords(str_replace('_', ' ', $feature))); ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                    <?php endif; ?>
                    
                    <?php if (!empty($parking)): ?>
                    <div class="feature-category">
                        <h4>Parking</h4>
                        <ul class="feature-list">
                            <?php foreach ($parking as $feature): ?>
                            <li><?php echo esc_html(ucwords(str_replace('_', ' ', $feature))); ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                    <?php endif; ?>
                    
                    <?php if (!empty($utilities)): ?>
                    <div class="feature-category">
                        <h4>Utilities</h4>
                        <ul class="feature-list">
                            <?php foreach ($utilities as $feature): ?>
                            <li><?php echo esc_html(ucwords(str_replace('_', ' ', $feature))); ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                    <?php endif; ?>
                    
                    <?php if (!empty($category)): ?>
                    <div class="feature-category">
                        <h4>Category</h4>
                        <ul class="feature-list">
                            <?php foreach ($category as $feature): ?>
                            <li><?php echo esc_html(ucwords(str_replace('_', ' ', $feature))); ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                    <?php endif; ?>
                    
                </div>
            </div>
            <?php endif; ?>

            <!-- Property Location -->
            <div class="map-section">
                <h3 class="section-title">Property Location</h3>
                <div id="property-map"></div>
            </div>
        </div>

        <!-- Property Sidebar -->
        <div class="property-sidebar">
        [metform form_id="392"]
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