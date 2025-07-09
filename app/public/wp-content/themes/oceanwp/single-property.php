<?php
/**
 * Single Property Template for ACF Properties
 * Displays individual property pages with galleries, details, and contact forms
 * Matches the reference design exactly
 * 
 * @package OceanWP
 */

get_header(); ?>

<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php wp_head(); ?>
    <link href="https://fonts.googleapis.com/css2?family=Onest:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <link rel="stylesheet" href="<?php echo get_template_directory_uri(); ?>/page-templates/property-details.css">
</head>

<main class="property-details-container">
    <?php while (have_posts()) : the_post(); 
        $property_id = get_the_ID();
        $fields = get_fields($property_id);
        
        // Property data
        $title = get_the_title();
        $location = $fields['location'] ?? '';
        $price = $fields['sale_price'] ?? 0;
        $type = $fields['type'] ?? 'Property';
        $bedrooms = $fields['beds'] ?? 0;
        $bathrooms = $fields['baths'] ?? 0;
        $built_size = $fields['built_sqm'] ?? 0;
        $terrace_size = $fields['terrace_sqm'] ?? 0;
        $description = $fields['description_en'] ?? get_the_content();
        $property_gallery = $fields['property_gallery'] ?? array();
        $gps_x = $fields['gps_x'] ?? 36.5;
        $gps_y = $fields['gps_y'] ?? -4.5;
        $reference = $fields['reference'] ?? 'MAN-' . $property_id;
        $quick_features = $fields['quick_features'] ?? array();
        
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
        
        // Count total images
        $total_images = count($images);
    ?>
       <!-- Property Title -->
       <div class="property-title-section">
        <h1 class="property-title"><?php echo esc_html($title); ?></h1>
    </div>

    <!-- Property Gallery with Overlay -->
    <div class="property-gallery-container">
        <div class="gallery-main">
            <img id="main-image" src="<?php echo esc_url($images[0]); ?>" alt="<?php echo esc_attr($title); ?>" class="main-image">
            
            <!-- Gallery Overlay -->
            <div class="gallery-overlay">
                <div class="gallery-overlay-left">
                    <button class="photo-count-btn" onclick="openGallery()"><?php echo $total_images; ?> Photos</button>
                </div>
                <div class="gallery-overlay-right">
                    <button class="location-btn" onclick="scrollToMap()">View Location</button>
                </div>
            </div>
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
        <!-- Property Description -->
        <div class="property-details">
            <h2 class="section-title">Property Description</h2>
            <div class="property-description">
                <?php echo wp_kses_post(wpautop($description)); ?>
            </div>
        </div>

        <!-- Property Sidebar -->
        <div class="property-sidebar">
            <div class="rs-row rs-card-2 rs-round-large rs-white rs-padding rs-Contact-form">
                <h3 class="sglpropprice"><?php echo esc_html($formatted_price); ?></h3>
                <p class="Contact-form">Property details</p>
                
                <div class="rs-list">
                    <div class="rs-row rs-border-bottom">
                        <div class="rs-col s8"><?php echo esc_html($type); ?></div>
                        <div class="rs-col s4 rs-right-align">type</div>
                    </div>
                    <?php if ($bedrooms > 0): ?>
                    <div class="rs-row rs-border-bottom">
                        <div class="rs-col s6"><?php echo $bedrooms; ?></div>
                        <div class="rs-col s6 rs-right-align">bedrooms</div>
                    </div>
                    <?php endif; ?>
                    <?php if ($bathrooms > 0): ?>
                    <div class="rs-row rs-border-bottom">
                        <div class="rs-col s6"><?php echo $bathrooms; ?></div>
                        <div class="rs-col s6 rs-right-align">bathrooms</div>
                    </div>
                    <?php endif; ?>
                    <?php if ($built_size > 0): ?>
                    <div class="rs-row rs-border-bottom">
                        <div class="rs-col s6"><?php echo $built_size; ?></div>
                        <div class="rs-col s6 rs-right-align">sq ft</div>
                    </div>
                    <?php endif; ?>
                </div>
                
                <p class="Contact-form">Contact form <span class="rs-status"></span></p>
                <input type="hidden" id="p1" value="<?php echo $property_id; ?>">
                <input type="hidden" id="p2" value="manual_property">
                <input type="hidden" id="lang" value="1">
                <input type="hidden" id="p_reference" value="<?php echo esc_attr($reference); ?>">
                
                <div class="rs-row">
                    <div class="rs-row">
                        <label class="wiiflabel" for="fname">First Name</label>
                        <input id="fname" class="rs-input rs-border" type="text" placeholder="First Name" required>
                    </div>
                    <div class="rs-row">
                        <label class="wiiflabel" for="lname">Last Name</label>
                        <input id="lname" class="rs-input rs-border" type="text" placeholder="Last Name" required>
                    </div>
                </div>
                <div class="rs-row">
                    <div class="rs-row">
                        <label class="wiiflabel" for="cemail">Email</label>
                        <input id="cemail" class="rs-input rs-border" type="email" placeholder="Email" required>
                    </div>
                    <div class="rs-row">
                        <label class="wiiflabel" for="ctel">Phone</label>
                        <input id="ctel" class="rs-input rs-border" type="text" placeholder="Phone">
                    </div>
                </div>
                <div class="rs-row">
                    <div class="rs-row">
                        <label class="wiiflabel" for="cref">Reference</label>
                        <input id="cref" class="rs-input rs-border" type="text" placeholder="Reference" value="<?php echo esc_attr($reference); ?>" readonly>
                    </div>
                    <div class="rs-row">
                        <button id="wiisendbutt" type="button" class="rs-button rs-white rs-border rs-block rs-xlarge">Send</button>
                        <div id="wiimessage"></div>
                    </div>
                </div>
                <div class="rs-row rs-padding">
                    <div id="contact_error" class="rs-red" style="display:none">
                        <p>There has been an error.</p>
                    </div>
                    <div id="contact_success" class="rs-green" style="display:none">
                        <p>Message sent.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Features and Details Section -->
    <div class="features-details-section">
        <h2 class="section-title">Features and Details</h2>
        
        <!-- Feature Tabs -->
        <div class="feature-tabs">
            <div class="rs-row">
                <button id="featbuto_0" type="button" value="0" onclick="feattab(this);" class="rs-button featbutts active" aria-label="Setting">Setting</button>
                <button id="featbuto_1" type="button" value="1" onclick="feattab(this);" class="rs-button featbutts" aria-label="Orientation">Orientation</button>
                <button id="featbuto_2" type="button" value="2" onclick="feattab(this);" class="rs-button featbutts" aria-label="Condition">Condition</button>
                <button id="featbuto_3" type="button" value="3" onclick="feattab(this);" class="rs-button featbutts" aria-label="Views">Views</button>
                <button id="featbuto_4" type="button" value="4" onclick="feattab(this);" class="rs-button featbutts" aria-label="Features">Features</button>
                <button id="featbuto_5" type="button" value="5" onclick="feattab(this);" class="rs-button featbutts" aria-label="Kitchen">Kitchen</button>
                <button id="featbuto_6" type="button" value="6" onclick="feattab(this);" class="rs-button featbutts" aria-label="Category">Category</button>
            </div>
        </div>
        
        <!-- Feature Content -->
        <div class="feature-content">
            <div id="feature-tab-0" class="feature-tab-content active">
                <div class="feature-grid">
                    <?php if ($location): ?>
                    <div class="feature-item">
                        <span class="feature-label">Location:</span>
                        <span class="feature-value"><?php echo esc_html($location); ?></span>
                    </div>
                    <?php endif; ?>
                    <?php if (!empty($fields['orientation'])): ?>
                    <div class="feature-item">
                        <span class="feature-label">Orientation:</span>
                        <span class="feature-value"><?php echo esc_html($fields['orientation']); ?></span>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
            
            <div id="feature-tab-1" class="feature-tab-content">
                <div class="feature-grid">
                    <?php if (!empty($fields['orientation'])): ?>
                    <div class="feature-item">
                        <span class="feature-label">Orientation:</span>
                        <span class="feature-value"><?php echo esc_html($fields['orientation']); ?></span>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
            
            <div id="feature-tab-2" class="feature-tab-content">
                <div class="feature-grid">
                    <?php if (!empty($fields['completed'])): ?>
                    <div class="feature-item">
                        <span class="feature-label">Condition:</span>
                        <span class="feature-value"><?php echo esc_html($fields['completed']); ?></span>
                    </div>
                    <?php endif; ?>
                    <?php if (!empty($fields['completion_year'])): ?>
                    <div class="feature-item">
                        <span class="feature-label">Year Built:</span>
                        <span class="feature-value"><?php echo esc_html($fields['completion_year']); ?></span>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
            
            <div id="feature-tab-3" class="feature-tab-content">
                <div class="feature-grid">
                    <?php 
                    $view_features = array();
                    if (in_array('sea_views', $quick_features)) $view_features[] = 'Sea Views';
                    if (in_array('mountain_views', $quick_features)) $view_features[] = 'Mountain Views';
                    if (in_array('golf_views', $quick_features)) $view_features[] = 'Golf Views';
                    if (in_array('garden_views', $quick_features)) $view_features[] = 'Garden Views';
                    if (in_array('pool_views', $quick_features)) $view_features[] = 'Pool Views';
                    if (in_array('urban_views', $quick_features)) $view_features[] = 'Urban Views';
                    
                    foreach ($view_features as $view): ?>
                    <div class="feature-item">
                        <span class="feature-value"><?php echo esc_html($view); ?></span>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
            
            <div id="feature-tab-4" class="feature-tab-content">
                <div class="feature-grid">
                    <?php 
                    $general_features = array();
                    if (in_array('pool', $quick_features)) $general_features[] = 'Pool';
                    if (in_array('garage', $quick_features)) $general_features[] = 'Garage';
                    if (in_array('terrace', $quick_features)) $general_features[] = 'Terrace';
                    if (in_array('garden', $quick_features)) $general_features[] = 'Garden';
                    if (in_array('furnished', $quick_features)) $general_features[] = 'Furnished';
                    if (in_array('air_conditioning', $quick_features)) $general_features[] = 'Air Conditioning';
                    if (in_array('heating', $quick_features)) $general_features[] = 'Heating';
                    
                    foreach ($general_features as $feature): ?>
                    <div class="feature-item">
                        <span class="feature-value"><?php echo esc_html($feature); ?></span>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
            
            <div id="feature-tab-5" class="feature-tab-content">
                <div class="feature-grid">
                    <?php if (!empty($fields['kitchen_type'])): ?>
                    <div class="feature-item">
                        <span class="feature-label">Kitchen Type:</span>
                        <span class="feature-value"><?php echo esc_html($fields['kitchen_type']); ?></span>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
            
            <div id="feature-tab-6" class="feature-tab-content">
                <div class="feature-grid">
                    <?php 
                    $category_features = array();
                    if (in_array('luxury', $quick_features)) $category_features[] = 'Luxury';
                    if (in_array('investment', $quick_features)) $category_features[] = 'Investment';
                    if (in_array('new_construction', $quick_features)) $category_features[] = 'New Construction';
                    if (in_array('frontline_beach', $quick_features)) $category_features[] = 'Frontline Beach';
                    if (in_array('frontline_golf', $quick_features)) $category_features[] = 'Frontline Golf';
                    
                    foreach ($category_features as $category): ?>
                    <div class="feature-item">
                        <span class="feature-value"><?php echo esc_html($category); ?></span>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Property Location -->
    <div class="property-location-section">
        <h2 class="section-title">Property Location</h2>
        <div id="property-map"></div>
    </div>

    <!-- Call to Action Section -->
    <div class="cta-section">
        <div class="elementor-element elementor-element-63e88289 e-con-full e-flex e-con e-child animated fadeInUp">
            <div class="elementor-element elementor-element-4b6141f3 elementor-widget__width-initial elementor-widget elementor-widget-heading animated fadeInUp">
                <div class="elementor-widget-container">
                    <h2 class="elementor-heading-title elementor-size-default">Ready to Own Property on the Costa del Sol?</h2>
                </div>
            </div>
            <div class="elementor-element elementor-element-556e2e4 elementor-widget__width-auto elementor-widget elementor-widget-text-editor animated fadeInUp">
                <div class="elementor-widget-container">
                    <p>Let us guide you from search to signature — with expert advice, local insight, and a fully <br>client-focused approach — because every property journey is personal.</p>
                </div>
            </div>
            <div class="elementor-element elementor-element-91040f0 elementor-align-center elementor-widget elementor-widget-button animated fadeInUp">
                <div class="elementor-widget-container">
                    <div class="elementor-button-wrapper">
                        <a class="elementor-button elementor-button-link elementor-size-sm" href="/contact">
                            <span class="elementor-button-content-wrapper">
                                <span class="elementor-button-text">Get in Touch</span>
                            </span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Fullscreen Gallery Modal -->
    <div id="gallery-modal" class="gallery-modal">
        <div class="gallery-modal-content">
            <span class="gallery-close" onclick="closeGallery()">&times;</span>
            <div class="gallery-slider">
                <?php foreach ($images as $index => $image): ?>
                <div class="gallery-slide">
                    <img src="<?php echo esc_url($image); ?>" alt="<?php echo esc_attr($title); ?> - Image <?php echo $index + 1; ?>">
                </div>
                <?php endforeach; ?>
            </div>
            <button class="gallery-nav prev" onclick="changeSlide(-1)">&#10094;</button>
            <button class="gallery-nav next" onclick="changeSlide(1)">&#10095;</button>
        </div>
    </div>

    <script>
    // Gallery functionality
    function changeMainImage(src) {
        document.getElementById('main-image').src = src;
    }

    // Fullscreen gallery
    function openGallery() {
        document.getElementById('gallery-modal').style.display = 'block';
        currentSlide = 1;
        showSlides(currentSlide);
    }

    function closeGallery() {
        document.getElementById('gallery-modal').style.display = 'none';
    }

    let currentSlide = 1;
    function changeSlide(n) {
        showSlides(currentSlide += n);
    }

    function showSlides(n) {
        let slides = document.getElementsByClassName('gallery-slide');
        if (n > slides.length) {currentSlide = 1}
        if (n < 1) {currentSlide = slides.length}
        
        for (let i = 0; i < slides.length; i++) {
            slides[i].style.display = 'none';
        }
        slides[currentSlide-1].style.display = 'block';
    }

    // Smooth scroll to map
    function scrollToMap() {
        document.getElementById('property-map').scrollIntoView({ 
            behavior: 'smooth' 
        });
    }

    // Feature tabs
    function feattab(button) {
        // Remove active class from all buttons
        document.querySelectorAll('.featbutts').forEach(btn => btn.classList.remove('active'));
        
        // Add active class to clicked button
        button.classList.add('active');
        
        // Hide all tab content
        document.querySelectorAll('.feature-tab-content').forEach(content => content.classList.remove('active'));
        
        // Show selected tab content
        const tabIndex = button.getAttribute('value');
        document.getElementById('feature-tab-' + tabIndex).classList.add('active');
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
        document.getElementById('wiisendbutt').addEventListener('click', function() {
            var fname = document.getElementById('fname').value.trim();
            var lname = document.getElementById('lname').value.trim();
            var email = document.getElementById('cemail').value.trim();
            var phone = document.getElementById('ctel').value.trim();
            var reference = document.getElementById('p_reference').value;
            
            // Hide previous messages
            document.getElementById('contact_error').style.display = 'none';
            document.getElementById('contact_success').style.display = 'none';
            
            // Basic validation
            if (!fname || !lname || !email) {
                document.getElementById('contact_error').style.display = 'block';
                document.getElementById('contact_error').querySelector('p').textContent = 'Please fill in all required fields.';
                return;
            }
            
            // Email validation
            var emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailRegex.test(email)) {
                document.getElementById('contact_error').style.display = 'block';
                document.getElementById('contact_error').querySelector('p').textContent = 'Please enter a valid email address.';
                return;
            }
            
            // Prepare form data
            var formData = new FormData();
            formData.append('action', 'property_contact_form');
            formData.append('property_id', '<?php echo $property_id; ?>');
            formData.append('property_reference', reference);
            formData.append('property_title', '<?php echo esc_js($title); ?>');
            formData.append('first_name', fname);
            formData.append('last_name', lname);
            formData.append('email', email);
            formData.append('phone', phone);
            formData.append('nonce', '<?php echo wp_create_nonce("property_contact_nonce"); ?>');
            
            // Submit form
            this.textContent = 'Sending...';
            this.disabled = true;
            
            fetch('<?php echo admin_url("admin-ajax.php"); ?>', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    document.getElementById('contact_success').style.display = 'block';
                    // Clear form
                    document.getElementById('fname').value = '';
                    document.getElementById('lname').value = '';
                    document.getElementById('cemail').value = '';
                    document.getElementById('ctel').value = '';
                } else {
                    document.getElementById('contact_error').style.display = 'block';
                    document.getElementById('contact_error').querySelector('p').textContent = data.data || 'There was an error sending your message.';
                }
            })
            .catch(error => {
                console.error('Error:', error);
                document.getElementById('contact_error').style.display = 'block';
                document.getElementById('contact_error').querySelector('p').textContent = 'There was an error sending your message.';
            })
            .finally(() => {
                this.textContent = 'Send';
                this.disabled = false;
            });
        });
    });
    </script>

    <style>
    /* Gallery overlay styles */
    .property-gallery-container {
        position: relative;
        margin-bottom: 20px;
    }

    .gallery-overlay {
        position: absolute;
        bottom: 21px;
        left: 21px;
        right: 21px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        z-index: 10;
    }

    .photo-count-btn, .location-btn {
        background: #EA682F;
        color: white;
        border: none;
        padding: 10px 20px;
        border-radius: 2px!important;
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        margin-left: 10px;
    }

    .photo-count-btn:hover, .location-btn:hover {
        background: #2E2118!important;
    }

    /* Property title section */
    .property-title-section {
        margin: 20px 0 40px 0;
    }

    .property-title {
        font-size: 42px;
        font-weight: 600;
        color: #2E2118;
        margin: 0;
        line-height: 1.2;
    }

    /* Property info grid */
    .property-info-grid {
        display: grid;
        grid-template-columns: 2fr 1fr;
        gap: 40px;
        margin-bottom: 40px;
    }

    /* Contact form styles */
    .rs-card-2 {
        background: white;
        border: 1px solid #ddd;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        border-radius: 2px;
        padding: 20px;
    }

    .sglpropprice {
        color: #EA682F;
        font-size: 36px;
        font-weight: 700;
        margin-bottom: 15px;
    }

    .rs-list {
        margin-bottom: 20px;
    }

    .rs-border-bottom {
        border-bottom: 1px solid #eee;
        padding: 8px 0;
    }

    .rs-right-align {
        text-align: right;
        color: #666;
        font-size: 12px;
        text-transform: uppercase;
    }

    .rs-input {
        width: 100%;
        padding: 10px;
        border: 1px solid #ddd;
        border-radius: 2px;
        margin-bottom: 10px;
    }

    .rs-button {
        background: #EA682F;
        color: white;
        border: none;
        padding: 12px 20px;
        border-radius: 2px;
        cursor: pointer;
        text-decoration: none;
        display: inline-block;
        transition: background 0.3s;
    }

    .rs-button:hover {
        background: #2E2118;
    }

    .rs-red {
        color: #d32f2f;
        background: #ffebee;
        padding: 10px;
        border-radius: 2px;
    }

    .rs-green {
        color: #388e3c;
        background: #e8f5e8;
        padding: 10px;
        border-radius: 2px;
    }

    /* Feature tabs */
    .features-details-section {
        margin-bottom: 40px;
    }

    .feature-tabs {
        margin-bottom: 20px;
    }

    .featbutts {
        margin-right: 10px;
        margin-bottom: 10px;
    }

    .featbutts.active {
        background: #2E2118;
    }

    .feature-tab-content {
        display: none;
    }

    .feature-tab-content.active {
        display: block;
    }

    .feature-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 15px;
    }

    .feature-item {
        padding: 10px;
        background: #f8f9fa;
        border-radius: 2px;
    }

    .feature-label {
        font-weight: 600;
        color: #2E2118;
        margin-right: 10px;
    }

    .feature-value {
        color: #555;
    }

    /* Property location */
    .property-location-section {
        margin-bottom: 40px;
    }

    #property-map {
        width: 100%;
        height: 400px;
        border-radius: 2px;
        overflow: hidden;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    }

    /* CTA section */
    .cta-section {
        background: #EA682F url("https://solvistaproperty.com/wp-content/uploads/2025/02/bgoverlay3.png") no-repeat center center;
        background-size: cover;
        color: white;
        padding: 80px 0;
        text-align: center;
        margin-top: 40px;
        position: relative;
    }

    .cta-section::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(234, 104, 47, 0.9);
        z-index: 1;
    }

    .cta-section .elementor-element {
        position: relative;
        z-index: 2;
    }

    .elementor-heading-title {
        font-size: 42px;
        font-weight: 600;
        margin-bottom: 20px;
        color: white !important;
        text-shadow: 1px 1px 2px rgba(0,0,0,0.3);
        max-width: 720px;
        margin-left: auto;
        margin-right: auto;
    }

    .elementor-widget-text-editor p {
        font-size: 18px;
        line-height: 1.6;
        margin-bottom: 30px;
        color: white !important;
        text-shadow: 1px 1px 2px rgba(0,0,0,0.3);
        max-width: 720px;
        margin-left: auto;
        margin-right: auto;
    }

    .elementor-button,
    .elementor-button-link,
    .elementor-size-sm {
        background: white !important;
        color: #EA682F !important;
        padding: 15px 30px !important;
        border-radius: 2px !important;
        text-decoration: none !important;
        font-weight: 600 !important;
        transition: all 0.3s ease !important;
        display: inline-block !important;
        border: 2px solid white !important;
    }

    .elementor-button:hover,
    .elementor-button-link:hover,
    .elementor-size-sm:hover {
        background: #2E2118 !important;
        color: white !important;
        border-color: #2E2118 !important;
    }

    .elementor-button-content-wrapper {
        color: inherit !important;
    }

    .elementor-button-text {
        color: inherit !important;
    }

    /* Gallery modal */
    .gallery-modal {
        display: none;
        position: fixed;
        z-index: 10000;
        left: 0;
        top: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(0,0,0,0.9);
    }

    .gallery-modal-content {
        position: relative;
        width: 100%;
        height: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .gallery-close {
        position: absolute;
        top: 20px;
        right: 30px;
        color: white;
        font-size: 40px;
        font-weight: bold;
        cursor: pointer;
        z-index: 10001;
    }

    .gallery-slide {
        display: none;
        text-align: center;
    }

    .gallery-slide img {
        max-width: 90%;
        max-height: 90vh;
        object-fit: contain;
    }

    .gallery-nav {
        position: absolute;
        top: 50%;
        transform: translateY(-50%);
        background: rgba(0,0,0,0.5);
        color: white;
        border: none;
        padding: 15px;
        cursor: pointer;
        font-size: 18px;
    }

    .gallery-nav.prev {
        left: 20px;
    }

    .gallery-nav.next {
        right: 20px;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .property-info-grid {
            grid-template-columns: 1fr;
            gap: 20px;
        }
        
        .property-title {
            font-size: 28px;
        }
        
        .gallery-overlay {
            flex-direction: column;
            gap: 10px;
        }
        
        .feature-grid {
            grid-template-columns: 1fr;
        }
    }
    </style>

    <?php endwhile; ?>
</main>

<?php get_footer(); ?> 