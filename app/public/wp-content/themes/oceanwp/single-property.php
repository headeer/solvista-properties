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
        <style>
            .ekit-template-content-markup >div >div {
        background-color: black;
        margin-bottom: 0;
        padding-bottom: 40px;
    }
    .property-template-default div .ekit-template-content-header>div {
        padding-bottom: 0;
    }
    .property-details-container .property-details {
        background-color: transparent!important;
        padding: 0!important;
        box-shadow: none!important;
    }
    .cta-section .elementor-widget-container .elementor-button-wrapper .elementor-button  {
            background-color: white !important;
         color: #2E2118 !important;
         border-radius: 2px!important;
        }

        .cta-section .elementor-widget-container .elementor-button-wrapper .elementor-button:hover  {
            background-color: black !important;
         color: #FFFFFF !important;
        }
    .property-sidebar .rs-card-2 {
        padding: 30px!important;
        box-shadow: none!important;
    }
    @media screen and (max-width: 768px) {
        .property-sidebar .rs-card-2 {
            padding: 0!important;
        }
    }
    .property-details-container {
                max-width: 1300px;
                margin: 0 auto;
                padding-top:20px;
            }
        </style>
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
            
            // Normalize Orientation field to a string to avoid array-to-string warnings
            $orientation_raw = $fields['orientation'] ?? '';
            if (is_array($orientation_raw)) {
                $orientation_raw = implode(', ', array_filter(array_map('trim', $orientation_raw)));
            }
            $orientation_display = $orientation_raw;
            
            // Format price - display exact price from backend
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
                
                <!-- Inline navigation arrows for main gallery -->
                <?php if (count($images) > 1): ?>
                <button class="main-gallery-nav prev" aria-label="Previous photo" onclick="changeMainImageBy(-1)">&#10094;</button>
                <button class="main-gallery-nav next" aria-label="Next photo" onclick="changeMainImageBy(1)">&#10095;</button>
                <?php endif; ?>
                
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
            <?php echo do_shortcode('[metform form_id="392"]'); ?>

                    
                    
                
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
                        <?php if (!empty($setting)): ?>
                            <?php foreach ($setting as $feature): ?>
                            <div class="feature-item">
                                <span class="feature-value"><?php echo esc_html(ucwords(str_replace('_', ' ', $feature))); ?></span>
                            </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>
                
                <div id="feature-tab-1" class="feature-tab-content">
                    <div class="feature-grid">
                        <?php if (!empty($orientation)): ?>
                            <?php foreach ($orientation as $feature): ?>
                            <div class="feature-item">
                                <span class="feature-value"><?php echo esc_html(ucwords(str_replace('_', ' ', $feature))); ?></span>
                            </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>
                
                <div id="feature-tab-2" class="feature-tab-content">
                    <div class="feature-grid">
                        <?php if (!empty($condition)): ?>
                            <?php foreach ($condition as $feature): ?>
                            <div class="feature-item">
                                <span class="feature-value"><?php echo esc_html(ucwords(str_replace('_', ' ', $feature))); ?></span>
                            </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>
                
                <div id="feature-tab-3" class="feature-tab-content">
                    <div class="feature-grid">
                        <?php if (!empty($views)): ?>
                            <?php foreach ($views as $feature): ?>
                            <div class="feature-item">
                                <span class="feature-value"><?php echo esc_html(ucwords(str_replace('_', ' ', $feature))); ?></span>
                            </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>
                
                <div id="feature-tab-4" class="feature-tab-content">
                    <div class="feature-grid">
                        <?php if (!empty($features)): ?>
                            <?php foreach ($features as $feature): ?>
                            <div class="feature-item">
                                <span class="feature-value"><?php echo esc_html(ucwords(str_replace('_', ' ', $feature))); ?></span>
                            </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>
                
                <div id="feature-tab-5" class="feature-tab-content">
                    <div class="feature-grid">
                        <?php if (!empty($kitchen)): ?>
                            <?php foreach ($kitchen as $feature): ?>
                            <div class="feature-item">
                                <span class="feature-value"><?php echo esc_html(ucwords(str_replace('_', ' ', $feature))); ?></span>
                            </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>
                
                <div id="feature-tab-6" class="feature-tab-content">
                    <div class="feature-grid">
                        <?php if (!empty($category)): ?>
                            <?php foreach ($category as $feature): ?>
                            <div class="feature-item">
                                <span class="feature-value"><?php echo esc_html(ucwords(str_replace('_', ' ', $feature))); ?></span>
                            </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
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
                        <p>Let us guide you from search to signature — with expert advice, local insight, and a fully client-focused approach — because every property journey is personal.</p>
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
        var pgImages = <?php echo wp_json_encode(array_values($images)); ?>;
        var currentMainIndex = 0;

        function changeMainImage(src) {
            var el = document.getElementById('main-image');
            el.src = src;
            var idx = pgImages.indexOf(src);
            if (idx >= 0) currentMainIndex = idx;
        }

        function changeMainImageBy(delta) {
            if (!pgImages || pgImages.length === 0) return;
            currentMainIndex = (currentMainIndex + delta + pgImages.length) % pgImages.length;
            document.getElementById('main-image').src = pgImages[currentMainIndex];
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
            const selectedContent = document.getElementById('feature-tab-' + tabIndex);
            if (selectedContent) {
                selectedContent.classList.add('active');
                // On mobile, place the active content directly below the clicked tab button
                const isMobile = window.matchMedia('(max-width: 768px)').matches;
                const contentContainer = document.querySelector('.feature-content');
                if (isMobile && contentContainer) {
                    // Move all tab contents back to the container first
                    document.querySelectorAll('.feature-tab-content').forEach(el => contentContainer.appendChild(el));
                    // Then insert the currently active content under the clicked button
                    button.insertAdjacentElement('afterend', selectedContent);
                } else if (!isMobile && contentContainer && !contentContainer.contains(selectedContent)) {
                    // Ensure desktop layout keeps contents inside the container
                    contentContainer.appendChild(selectedContent);
                }
            }
        }

        // Initialize map and gallery slider (only if more than 1 photo)
        document.addEventListener('DOMContentLoaded', function() {
            if (typeof L !== 'undefined') {
                var map = L.map('property-map').setView([<?php echo floatval($gps_x); ?>, <?php echo floatval($gps_y); ?>], 14);
                
                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
                }).addTo(map);
                
                var marker = L.marker([<?php echo floatval($gps_x); ?>, <?php echo floatval($gps_y); ?>]).addTo(map);
                marker.bindPopup('<b><?php echo esc_js($title); ?></b><br><?php echo esc_js($location); ?>').openPopup();
            }

            // Initialize simple slider only when multiple images are available
            if (Array.isArray(pgImages) && pgImages.length > 1) {
                var prevBtn = document.querySelector('.main-gallery-nav.prev');
                var nextBtn = document.querySelector('.main-gallery-nav.next');
                if (prevBtn && nextBtn) {
                    // Keyboard navigation
                    document.addEventListener('keydown', function(e) {
                        if (e.key === 'ArrowLeft') { changeMainImageBy(-1); }
                        if (e.key === 'ArrowRight') { changeMainImageBy(1); }
                    });
                }
            }

            // Legacy contact form submission handler (guarded if not present)
            var sendBtn = document.getElementById('wiisendbutt');
            if (sendBtn) {
                sendBtn.addEventListener('click', function() {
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
            }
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

        /* Main gallery inline arrows */
        .gallery-main {
            position: relative;
            border-radius: 2px!important;
        }
        .main-gallery-nav {
            position: absolute;
            top: 50%;
            padding: 0!important;
            border-radius: 0!important;
            transform: translateY(-50%);
            border: none;
            width: 56px;
            background-color: transparent!important;
            height: 56px;
            border-radius: 50%;
            cursor: pointer;
            z-index: 11;
            display: flex;
            align-items: center;
            justify-content: center;
            text-indent: -9999px; /* hide button text */
        }
        .main-gallery-nav:before {
            content: '';
            display: block;
            width: 69px;
            height: 69px;
            background-repeat: no-repeat;
            background-position: center;
            background-size: contain;
            /* User-provided chevron, scaled down and white */
            background-image: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 64 64" fill="none" stroke="%23FFFFFF" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="28 40 36 32 28 24"/></svg>');
        }
        .main-gallery-nav.prev { 
            transform: translateY(-70%) rotate(180deg);
            left: 15px; }
            @media screen and (max-width: 768px) {
                .main-gallery-nav.prev {
            transform: translateY(-50%) rotate(180deg);
                }
            }
        .main-gallery-nav.next { right: 15px; }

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
            margin-top: 40px;
        }

        /* Contact form styles */
        .rs-card-2 {
            background: white;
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
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .feature-item {
            position: relative;
            padding: 6px 0 6px 16px;
            background: transparent;
            border-radius: 0;
        }

        .feature-item:before {
            content: '';
            position: absolute;
            left: 0;
            top: 0.78em;
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: #EA682F;
        }

        /* Hide labels; show only values next to the orange dot */
        .feature-label {
            display: none;
        }
        .feature-value {
            display: inline;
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
            margin-bottom: 60px;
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
            max-width: 740px;
            margin-left: auto;
            margin-right: auto;
        }

        .elementor-widget-text-editor p {
            font-size: 18px;
            line-height: 1.6;
            margin-bottom: 30px;
            color: white !important;
            max-width: 740px;
            margin-left: auto;
            margin-right: auto;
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
                flex-direction: row;
                font-size: 13px;
                align-items: center;
                justify-content: center;
                gap: 0;
                left: 0;
                right: 0;
                .photo-count-btn,.location-btn {
                    padding: 8px 21px;
                }
            }
            
            .feature-grid {
                grid-template-columns: 1fr;
            }
        }
        </style>

        <?php endwhile; ?>
    </main>

    <?php get_footer(); ?> 