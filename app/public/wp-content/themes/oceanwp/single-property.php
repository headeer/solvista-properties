<?php
/**
 * Single Property Template for ACF Properties
 * Displays individual property pages with galleries, details, and contact forms
 * 
 * @package OceanWP
 */

get_header(); ?>

<div class="property-single-container">
    <?php while (have_posts()) : the_post(); 
        $property_id = get_the_ID();
        $fields = get_fields($property_id);
        
        // Property basic info
        $title = get_the_title();
        $location = $fields['location'] ?? '';
        $price = $fields['sale_price'] ?? 0;
        $type = $fields['type'] ?? 'Property';
        $bedrooms = $fields['beds'] ?? 0;
        $bathrooms = $fields['baths'] ?? 0;
        $built_size = $fields['built_sqm'] ?? 0;
        $terrace_size = $fields['terrace_sqm'] ?? 0;
        $description_en = $fields['description_en'] ?? get_the_content();
        $property_gallery = $fields['property_gallery'] ?? array();
        $gps_x = $fields['gps_x'] ?? 36.5;
        $gps_y = $fields['gps_y'] ?? -4.5;
        $reference = 'MAN-' . $property_id;
        
        // Format price
        $formatted_price = $price ? '€' . number_format($price) : 'Price on request';
        
        // Get property features
        $quick_features = $fields['quick_features'] ?? array();
        $property_features = $fields['property_features'] ?? array();
        
        // Get virtual tours
        $virtual_tour = $fields['virtual_tour'] ?? '';
        $video_tour = $fields['video_tour'] ?? '';
    ?>
    
    <div class="elementor-element elementor-element-4ee0df0 elementor-widget elementor-widget-shortcode" data-id="4ee0df0" data-element_type="widget" data-widget_type="shortcode.default">
        <div class="elementor-widget-container">
            <div class="elementor-shortcode">
                <div class="rs-container sglprop1">
                    <div class="rs-row">
                        <h2 class="sglproptitle"><?php echo esc_html($title); ?></h2>
                    </div>
                    
                    <!-- Property Image Gallery -->
                    <div class="rs-row">
                        <div class="swiper swiper-initialized swiper-horizontal">
                            <div class="swiper-wrapper" id="property-gallery-<?php echo $property_id; ?>">
                                <?php 
                                $images = array();
                                
                                // Add featured image first
                                if (has_post_thumbnail()) {
                                    $featured_image = wp_get_attachment_image_src(get_post_thumbnail_id(), 'large');
                                    if ($featured_image) {
                                        $images[] = array(
                                            'url' => $featured_image[0],
                                            'caption' => get_the_title()
                                        );
                                    }
                                }
                                
                                // Add gallery images
                                if (!empty($property_gallery)) {
                                    foreach ($property_gallery as $image) {
                                        $images[] = array(
                                            'url' => $image['sizes']['large'] ?? $image['url'],
                                            'caption' => $image['caption'] ?? ''
                                        );
                                    }
                                }
                                
                                // Default image if no images
                                if (empty($images)) {
                                    $images[] = array(
                                        'url' => 'https://via.placeholder.com/1200x800/cccccc/666666?text=No+Image+Available',
                                        'caption' => 'No image available'
                                    );
                                }
                                
                                foreach ($images as $index => $image): 
                                    $active_class = $index === 0 ? 'swiper-slide-active' : '';
                                ?>
                                <div class="swiper-slide <?php echo $active_class; ?>" style="width: 1268px; margin-right: 10px;" role="group" aria-label="<?php echo ($index + 1) . ' / ' . count($images); ?>">
                                    <a class="glightbox2" href="<?php echo esc_url($image['url']); ?>" data-gallery="gallery1">
                                        <div class="singimg" style="background-image: url(<?php echo esc_url($image['url']); ?>); background-size:cover;background-position: center center;background-repeat:no-repeat;width:100%;height:400px;">
                                            &nbsp;
                                        </div>
                                    </a>
                                </div>
                                <?php endforeach; ?>
                            </div>
                            <div class="swiper-pagination"></div>
                            <div class="swiper-button-prev" tabindex="-1" role="button" aria-label="Previous slide"></div>
                            <div class="swiper-button-next" tabindex="0" role="button" aria-label="Next slide"></div>
                        </div>
                        
                        <script>
                        document.addEventListener('DOMContentLoaded', function() {
                            // Initialize GLightbox
                            if (typeof GLightbox !== 'undefined') {
                                var lightbox = GLightbox({
                                    selector: '.glightbox2'
                                });
                            }

                            // Initialize Swiper
                            if (typeof Swiper !== 'undefined') {
                                var swiper = new Swiper('.swiper', {
                                    spaceBetween: 10,
                                    navigation: {
                                        nextEl: '.swiper-button-next',
                                        prevEl: '.swiper-button-prev',
                                    },
                                    pagination: {
                                        el: '.swiper-pagination',
                                        clickable: true,
                                    },
                                    loop: true,
                                    autoplay: {
                                        delay: 5000,
                                    },
                                });
                            }
                        });
                        </script>
                    </div>
                    
                    <!-- Property Details Section -->
                    <div class="rs-container">
                        <div class="rs-row">
                            <div class="rs-col s12 m12 l8">
                                <h4>Property Description</h4>
                                <?php if ($description_en): ?>
                                    <div class="property-description">
                                        <?php echo wp_kses_post(wpautop($description_en)); ?>
                                    </div>
                                <?php endif; ?>
                                
                                <?php if ($virtual_tour || $video_tour): ?>
                                <div class="virtual-tours">
                                    <h4>Virtual Tours</h4>
                                    <?php if ($virtual_tour): ?>
                                        <p><a href="<?php echo esc_url($virtual_tour); ?>" target="_blank" class="rs-button rs-blue">🏠 Virtual Tour</a></p>
                                    <?php endif; ?>
                                    <?php if ($video_tour): ?>
                                        <p><a href="<?php echo esc_url($video_tour); ?>" target="_blank" class="rs-button rs-green">🎥 Video Tour</a></p>
                                    <?php endif; ?>
                                </div>
                                <?php endif; ?>
                            </div>
                            
                            <!-- Property Info & Contact Form -->
                            <div class="rs-col s12 m12 l4">
                                <div class="rs-row rs-card-2 rs-round-large rs-white rs-padding rs-Contact-form">
                                    <h3 class="sglpropprice"><?php echo esc_html($formatted_price); ?></h3>
                                    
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
                                            <div class="rs-col s6 rs-right-align">built sqm</div>
                                        </div>
                                        <?php endif; ?>
                                        <?php if ($terrace_size > 0): ?>
                                        <div class="rs-row rs-border-bottom">
                                            <div class="rs-col s6"><?php echo $terrace_size; ?></div>
                                            <div class="rs-col s6 rs-right-align">terrace sqm</div>
                                        </div>
                                        <?php endif; ?>
                                        <div class="rs-row rs-border-bottom">
                                            <div class="rs-col s8"><?php echo esc_html($reference); ?></div>
                                            <div class="rs-col s4 rs-right-align">reference</div>
                                        </div>
                                    </div>
                                    
                                    <!-- Contact Form -->
                                    <p class="Contact-form">Contact form <span class="rs-status"></span></p>
                                    <input type="hidden" id="p1" value="<?php echo $property_id; ?>">
                                    <input type="hidden" id="p2" value="manual_property">
                                    <input type="hidden" id="lang" value="1">
                                    <input type="hidden" id="p_reference" value="<?php echo esc_attr($reference); ?>">
                                    
                                    <div class="rs-row">
                                        <div class="rs-row">
                                            <label for="fname">First Name</label>
                                            <input id="fname" class="rs-input rs-border" type="text" placeholder="First Name" required>
                                        </div>
                                        <div class="rs-row">
                                            <label for="lname">Last Name</label>
                                            <input id="lname" class="rs-input rs-border" type="text" placeholder="Last Name" required>
                                        </div>
                                    </div>
                                    <div class="rs-row">
                                        <div class="rs-row">
                                            <label for="cemail">Email</label>
                                            <input id="cemail" class="rs-input rs-border" type="email" placeholder="Email" required>
                                        </div>
                                        <div class="rs-row">
                                            <label for="ctel">Phone</label>
                                            <input id="ctel" class="rs-input rs-border" type="text" placeholder="Phone">
                                        </div>
                                    </div>
                                    <div class="rs-row">
                                        <div class="rs-row">
                                            <label for="cmessage">Message</label>
                                            <textarea id="cmessage" class="rs-input rs-border" placeholder="Your message about this property..." rows="4"></textarea>
                                        </div>
                                        <div class="rs-row">
                                            <button id="property-contact-send" type="button" class="rs-button rs-white rs-border rs-block rs-xlarge">Send Enquiry</button>
                                            <div id="contact-message"></div>
                                        </div>
                                    </div>
                                    <div class="rs-row rs-padding">
                                        <div id="contact_error" class="rs-red" style="display:none">
                                            <p>There has been an error sending your message.</p>
                                        </div>
                                        <div id="contact_success" class="rs-green" style="display:none">
                                            <p>Message sent successfully!</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Property Gallery Grid -->
                    <div class="rs-container">
                        <h4>Property Gallery</h4>
                        <div class="rs-row-padding">
                            <?php foreach ($images as $index => $image): ?>
                                <a class="rs-col l4 m6 s12" href="<?php echo esc_url($image['url']); ?>" data-gallery="gallery1">
                                    <div class="imgrowa" style="background-image: url(<?php echo esc_url($image['url']); ?>); background-size:cover;background-position: center center;background-repeat:no-repeat;height:200px;">
                                        &nbsp;
                                    </div>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    
                    <!-- Property Features -->
                    <div class="rs-container fs-feats">
                        <div class="rs-section rs-desc">
                            <div class="rs-row">
                                <?php if (!empty($quick_features)): ?>
                                <div class="rs-col l2 m3 s6">
                                    <b>Quick Features</b>
                                    <?php foreach ($quick_features as $feature): ?>
                                        <div class="rs-row rs-small"><?php echo esc_html(ucwords(str_replace('_', ' ', $feature))); ?></div>
                                    <?php endforeach; ?>
                                </div>
                                <?php endif; ?>
                                
                                <?php if ($location): ?>
                                <div class="rs-col l2 m3 s6">
                                    <b>Location</b>
                                    <div class="rs-row rs-small"><?php echo esc_html($location); ?></div>
                                </div>
                                <?php endif; ?>
                                
                                <?php if ($fields['completion_year']): ?>
                                <div class="rs-col l2 m3 s6">
                                    <b>Year Built</b>
                                    <div class="rs-row rs-small"><?php echo esc_html($fields['completion_year']); ?></div>
                                </div>
                                <?php endif; ?>
                                
                                <?php if (!empty($property_features)): ?>
                                    <?php foreach ($property_features as $feature_group): 
                                        $layout = $feature_group['acf_fc_layout'] ?? '';
                                        switch ($layout):
                                            case 'location_setting':
                                                if (!empty($feature_group['location_features'])): ?>
                                                <div class="rs-col l2 m3 s6">
                                                    <b>Location Features</b>
                                                    <?php foreach ($feature_group['location_features'] as $feature): ?>
                                                        <div class="rs-row rs-small"><?php echo esc_html($feature); ?></div>
                                                    <?php endforeach; ?>
                                                </div>
                                                <?php endif;
                                                break;
                                            case 'property_views':
                                                if (!empty($feature_group['views'])): ?>
                                                <div class="rs-col l2 m3 s6">
                                                    <b>Views</b>
                                                    <?php foreach ($feature_group['views'] as $view): ?>
                                                        <div class="rs-row rs-small"><?php echo esc_html($view); ?></div>
                                                    <?php endforeach; ?>
                                                </div>
                                                <?php endif;
                                                break;
                                            case 'pool_outdoor':
                                                if (!empty($feature_group['pool_type']) || !empty($feature_group['garden_features'])): ?>
                                                <div class="rs-col l2 m3 s6">
                                                    <b>Outdoor Features</b>
                                                    <?php 
                                                    if (!empty($feature_group['pool_type'])) {
                                                        foreach ($feature_group['pool_type'] as $pool): ?>
                                                            <div class="rs-row rs-small"><?php echo esc_html($pool); ?></div>
                                                        <?php endforeach;
                                                    }
                                                    if (!empty($feature_group['garden_features'])) {
                                                        foreach ($feature_group['garden_features'] as $garden): ?>
                                                            <div class="rs-row rs-small"><?php echo esc_html($garden); ?></div>
                                                        <?php endforeach;
                                                    }
                                                    ?>
                                                </div>
                                                <?php endif;
                                                break;
                                        endswitch;
                                    endforeach; ?>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Property Map -->
                    <div class="rs-container">
                        <div class="rs-row-padding">
                            <div id="property-map" class="leaflet-container" style="height: 400px; width: 100%;"></div>
                        </div>
                    </div>
                    
                    <script>
                    document.addEventListener('DOMContentLoaded', function() {
                        // Initialize property map
                        if (typeof L !== 'undefined') {
                            var propertyLocation = [<?php echo floatval($gps_x); ?>, <?php echo floatval($gps_y); ?>];
                            var map = L.map('property-map').setView(propertyLocation, 14);
                            
                            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                                attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
                            }).addTo(map);
                            
                            var marker = L.marker(propertyLocation).addTo(map);
                            marker.bindPopup('<b><?php echo esc_js($title); ?></b><br><?php echo esc_js($location); ?>').openPopup();
                        }
                        
                        // Contact form submission
                        document.getElementById('property-contact-send').addEventListener('click', function() {
                            var fname = document.getElementById('fname').value.trim();
                            var lname = document.getElementById('lname').value.trim();
                            var email = document.getElementById('cemail').value.trim();
                            var phone = document.getElementById('ctel').value.trim();
                            var message = document.getElementById('cmessage').value.trim();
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
                            formData.append('fname', fname);
                            formData.append('lname', lname);
                            formData.append('email', email);
                            formData.append('phone', phone);
                            formData.append('message', message || 'Enquiry about property: ' + reference);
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
                                    document.getElementById('cmessage').value = '';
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
                                this.textContent = 'Send Enquiry';
                                this.disabled = false;
                            });
                        });
                    });
                    </script>
                    
                    <input type="hidden" id="email_address" value="<?php echo get_option('admin_email', 'info@solvistaproperty.com'); ?>">
                </div>
            </div>
        </div>
    </div>
    
    <?php endwhile; ?>
</div>

<style>
/* Custom styles for single property page */
.property-single-container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 20px;
}

.sglproptitle {
    color: #333;
    font-size: 28px;
    margin-bottom: 20px;
    border-bottom: 3px solid #007cba;
    padding-bottom: 10px;
}

.rs-container {
    margin: 20px 0;
}

.rs-row {
    display: flex;
    flex-wrap: wrap;
    margin: 0 -10px;
}

.rs-col {
    padding: 0 10px;
    box-sizing: border-box;
}

.rs-col.s12 { width: 100%; }
.rs-col.l8 { width: 66.666%; }
.rs-col.l4 { width: 33.333%; }
.rs-col.l2 { width: 16.666%; }
.rs-col.m3 { width: 25%; }
.rs-col.m6 { width: 50%; }
.rs-col.s6 { width: 50%; }

.rs-card-2 {
    background: white;
    border: 1px solid #ddd;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
}

.rs-round-large {
    border-radius: 8px;
}

.rs-padding {
    padding: 20px;
}

.rs-white {
    background: white;
}

.sglpropprice {
    color: #007cba;
    font-size: 24px;
    font-weight: bold;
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
    border-radius: 4px;
    margin-bottom: 10px;
}

.rs-button {
    background: #007cba;
    color: white;
    border: none;
    padding: 12px 20px;
    border-radius: 4px;
    cursor: pointer;
    text-decoration: none;
    display: inline-block;
    transition: background 0.3s;
}

.rs-button:hover {
    background: #005a87;
}

.rs-button.rs-blue {
    background: #2196F3;
}

.rs-button.rs-green {
    background: #4CAF50;
}

.rs-block {
    display: block;
    width: 100%;
}

.rs-xlarge {
    font-size: 16px;
    padding: 15px;
}

.rs-red {
    color: #d32f2f;
    background: #ffebee;
    padding: 10px;
    border-radius: 4px;
}

.rs-green {
    color: #388e3c;
    background: #e8f5e8;
    padding: 10px;
    border-radius: 4px;
}

.imgrowa {
    width: 100%;
    height: 200px;
    margin-bottom: 15px;
    border-radius: 4px;
    transition: transform 0.3s;
}

.imgrowa:hover {
    transform: scale(1.05);
}

.rs-small {
    font-size: 14px;
    color: #666;
    margin: 2px 0;
}

.property-description {
    line-height: 1.6;
    margin-bottom: 20px;
}

.virtual-tours {
    margin: 20px 0;
}

.virtual-tours .rs-button {
    margin: 5px 10px 5px 0;
}

/* Responsive */
@media (max-width: 768px) {
    .rs-col.l8, .rs-col.l4, .rs-col.l2, .rs-col.m3, .rs-col.m6 {
        width: 100%;
        margin-bottom: 20px;
    }
    
    .rs-row {
        flex-direction: column;
    }
    
    .sglproptitle {
        font-size: 24px;
    }
}
</style>

<?php get_footer(); ?> 