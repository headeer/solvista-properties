<?php
/**
 * Template Name: Exclusive Offers
 * Template Post Type: page
 * 
 * This template displays exclusive property offers from manual entries.
 * Matches the design of solvistaproperty.com/properties/ with quick filters only.
 */

get_header();
?>

<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php wp_head(); ?>
    <link href="https://fonts.googleapis.com/css2?family=Onest:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo get_template_directory_uri(); ?>/page-templates/property-exclusive-offers.css">
</head>

<main id="main" class="site-main">
    <div class="container">
        <!-- Page Header -->
        <header class="page-header">
            <div class="breadcrumbs">
                <a href="<?php echo home_url(); ?>">OUR</a> <span class="separator">/</span> <span>Properties</span>
            </div>
            
            <div class="page-title">
                <h1>Our Exclusive Listings<span style="color: #EA682F;">.</span></h1>
            </div>
            
            <div class="page-subtitle">
            Discover a curated collection of hand-picked, exceptional homes and luxury apartments across the Costa del Sol — properties you won’t find listed anywhere else, available exclusively through us. Each residence is carefully selected for its unique charm, premium quality, and outstanding location.
</div>
        </header>

        <!-- Quick Filters -->
        <section class="quick-filters-section">
            <div class="quick-filters-top-row">
                <div class="quick-filters-header" id="quick-filters-toggle">
                    <i aria-hidden="true" class="icon icon-down-arrow1 quick-filters-arrow" id="quick-filters-arrow"></i>
                    <div class="quick-filters-label">Quick Search:</div>
                </div>
                <!-- Link do otwarcia lightboxa -->
                <div class="map-search-container">
                  <a href="#" id="open-map-lightbox" style="
                    font-family: 'Onest', sans-serif;
            font-size: 14px;
            font-weight: 500;
            text-transform: uppercase;
                    font-style: normal;
            text-decoration: none;
                    line-height: 1.6em;
            letter-spacing: 3px;
                    color: #4C4B42;
                    padding: 2px 6px;
                    display: inline-flex;
                    align-items: center;
                    gap: 8px;
                    transition: color 0.3s ease;
                    border: 2px solid #EA682F;
            border-radius: 2px;
                  ">
                    Search by Map
                    <i class="fas fa-map-marker-alt map-icon" style="color: #EA682F; font-size: 18px; transition: color 0.3s ease;"></i>
                  </a>
                </div>
            </div>
            <div class="quick-filters-content" id="quick-filters-content">
                <div class="quick-filters-row">
                    <a href="/properties" class="quick-filter-btn">All Properties</a>
                    <a href="#" class="quick-filter-btn" data-filter="new">New Developments</a>
                    <a href="#" class="quick-filter-btn" data-filter="beach">Frontline Beach</a>
                    <a href="#" class="quick-filter-btn" data-filter="golf">Frontline Golf</a>
                    <a href="#" class="quick-filter-btn" data-filter="modern">Modern</a>
                </div>
            </div>
        </section>

        <!-- Results Section -->
        <section class="results-section">
            <div class="results-count" id="results-count">
                Loading properties...
            </div>

            <!-- Properties Grid -->
            <div class="properties-grid" id="properties-grid">
                <div class="loading-container">
                    <div class="loading-spinner"></div>
                </div>
            </div>
        </section>

        <!-- Bottom Sections -->
        <section style="background: #2E2118 url('https://solvistaproperty.com/wp-content/uploads/2025/02/bgoverlay3.png'); background-size: cover; background-position: center; color: white; padding: 60px 0; text-align: center; margin-top: 80px;">
            <div style="max-width: 600px; margin: 0 auto;">
                <h2 style="font-size: 63px; font-weight: 600; margin-bottom: 20px; line-height: 1.2; color: white;">Your Dream Home,<br>Here to Discover<span style="color: #EA682F;">.</span></h2>
                <p style="font-size: 18px; color: #e8e8e8; margin-bottom: 35px; line-height: 1.6; font-weight: 400;">
                    Search stunning homes along the Costa del Sol and beyond. Whether you're looking for a seaside escape, 
                    a luxury villa, or a smart investment — we'll help you find the perfect property to match your lifestyle.
                </p>
                <a href="/property-map-search/" style="background: #EA682F; color: white; padding: 15px 35px; border-radius: 2px; text-decoration: none; font-weight: 600; font-size: 14px; text-transform: uppercase; letter-spacing: 1px; display: inline-block; transition: all 0.3s ease; border: 2px solid #EA682F;" onmouseover="this.style.backgroundColor='transparent'; this.style.color='#EA682F';" onmouseout="this.style.backgroundColor='#EA682F'; this.style.color='white';">Search Properties</a>
            </div>
        </section>
    </div>
</main>

<!-- Lightbox -->
<div id="map-lightbox" style="display: none; position: fixed; top: 0; left: 0; width: 100vw; height: 100vh; background: rgba(0,0,0,0.85); z-index: 9999; justify-content: center; align-items: center;">
  <button id="close-map-lightbox" aria-label="Zamknij mapę"><span>&times;</span></button>

  <style>
    .image-wrapper {
            position: relative;
            display: block;
            width: 100%;
      max-width: 1300px;
    }

    .main-image {
            display: block;
            width: 100%;
      height: auto;
      z-index: 1;
            position: relative;
        }

    .overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
      background-size: cover;
      background-position: center;
            opacity: 0;
      transition: opacity 0.3s ease-in-out;
      z-index: 10;
      pointer-events: none;
    }

    area {
      pointer-events: auto;
      cursor: pointer;
    }

    #close-map-lightbox {
      position: absolute;
      top: 20px;
      right: 20px;
            width: 40px;
            height: 40px;
      background-color: #EA682F;
            border: none;
      border-radius: 50%;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
      padding: 0;
      z-index: 10000;
      transition: background-color 0.3s ease, color 0.3s ease;
    }

    #close-map-lightbox span {
      color: white;
      font-size: 28px;
      font-weight: normal;
      line-height: 1;
            display: block;
    }

    #close-map-lightbox:hover {
      background-color: white;
    }

    #close-map-lightbox:hover span {
            color: #4C4B42;
    }

    #open-map-lightbox:hover {
      color: #2E2118;
      border-color: #4C4B42;
    }

    #open-map-lightbox:hover .map-icon {
      color: #2E2118;
        }
    </style>

  <div class="image-wrapper">
    <img id="mapa-img" class="main-image" src="https://solvistaproperty.com/wp-content/uploads/2025/05/mapa_1.jpg" usemap="#mapa-interaktywna" alt="Mapa">
    <div id="overlay" class="overlay"></div>
        </div>

  <map name="mapa-interaktywna">
    <area shape="poly" coords="174,331,174,349,172,365,183,363,204,379,193,391,211,391,225,358,259,340,277,354,321,322,339,303,342,278,303,271,277,264,268,276,261,287,243,292,220,294,209,306,195,306,181,315" onmouseover="showOverlay('soto')" onmouseout="hideOverlay()" href="/search-by-map/?Location=Sotogrande%2CSotogrande+Alto%2CSotogrande+Costa%2CSotogrande+Marina%2CSotogrande+Puerto&PMin=250000">
    <area shape="poly" coords="345,281,350,303,361,299,379,282,403,266,411,256,422,250,422,213,372,249" onmouseover="showOverlay('casares')" onmouseout="hideOverlay()" href="/manilva-casares/">
    <area shape="poly" coords="426,210,428,248,436,239,454,215,464,211,471,213,489,200,497,195,507,196,521,197,529,195,556,188,566,189,575,195,588,196,601,202,612,204,619,203,628,175,621,165,595,165,578,158,563,162,549,158,535,168,517,179,496,171,464,181" onmouseover="showOverlay('estepona')" onmouseout="hideOverlay()" href="/estepona/">
    <area shape="poly" coords="581,154,594,161,619,159,628,165,645,166,658,163,670,155,662,130,652,124,652,112,644,103,634,106,631,122,617,130,609,120,598,123" onmouseover="showOverlay('benahavis')" onmouseout="hideOverlay()" href="/benahavis/">
    <area shape="poly" coords="628,206,656,199,674,199,695,194,704,194,718,198,757,215,776,234,786,238,801,251,819,266,832,276,844,262,829,255,829,240,812,237,798,231,804,219,803,209,793,198,775,187,789,167,791,159,782,155,775,171,765,173,762,183,734,178,729,170,704,162,695,164,684,157,673,159,652,170,637,170" onmouseover="showOverlay('marbella')" onmouseout="hideOverlay()" href="/marbella/">
    <area shape="poly" coords="843,278,868,288,888,282,897,285,906,282,908,291,920,291,938,278,941,266,943,256,956,252,963,242,961,232,981,228,988,224,982,206,974,203,964,206,946,206,938,210,941,221,931,228,896,202,885,207,872,207,869,221,857,225,847,217,840,222,849,239,869,231,883,238,888,246,879,249,878,256,865,255,857,253,849,262" onmouseover="showOverlay('mijas')" onmouseout="hideOverlay()" href="/mijas/">
    <area shape="poly" coords="943,274,953,270,957,263,975,252,988,248,989,230,966,237,966,248" onmouseover="showOverlay('fuengirola')" onmouseout="hideOverlay()" href="/fuengirola/">
    <area shape="poly" coords="992,248,1003,250,1014,250,1026,255,1030,262,1039,253,1052,252,1049,232,1042,224,1027,222,1005,232,993,231" onmouseover="showOverlay('benalmadena')" onmouseout="hideOverlay()" href="/benalmadena/">
    <area shape="poly" coords="1063,248,1111,217,1105,209,1095,213,1074,220,1067,227,1053,231" onmouseover="showOverlay('torremolinos')" onmouseout="hideOverlay()" href="/torremolinos/">
  </map>
    </div>

<!-- Preload obrazków dla overlay -->
<link rel="preload" as="image" href="https://solvistaproperty.com/wp-content/uploads/2025/05/mapa-soto_1.jpg">
<link rel="preload" as="image" href="https://solvistaproperty.com/wp-content/uploads/2025/05/mapa-casares_1.jpg">
<link rel="preload" as="image" href="https://solvistaproperty.com/wp-content/uploads/2025/05/mapa-estepona_1.jpg">
<link rel="preload" as="image" href="https://solvistaproperty.com/wp-content/uploads/2025/05/mapa-benahavis_1.jpg">
<link rel="preload" as="image" href="https://solvistaproperty.com/wp-content/uploads/2025/05/mapa-marbella_1.jpg">
<link rel="preload" as="image" href="https://solvistaproperty.com/wp-content/uploads/2025/05/mapa-mijas_1.jpg">
<link rel="preload" as="image" href="https://solvistaproperty.com/wp-content/uploads/2025/05/mapa-fuengirola_1.jpg">
<link rel="preload" as="image" href="https://solvistaproperty.com/wp-content/uploads/2025/05/mapa-benalmadena_1.jpg">
<link rel="preload" as="image" href="https://solvistaproperty.com/wp-content/uploads/2025/05/mapa-torremolinos_1.jpg">

<!-- Skrypty -->
<script src="https://unpkg.com/image-map-resizer@1.0.10/js/imageMapResizer.min.js"></script>
<script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>

    <script>
class ExclusivePropertiesPage {
    constructor() {
        this.properties = [];
        this.filteredProperties = [];
        this.currentFilter = 'all';
        this.apiUrl = 'https://solvistaproperty.com/wp-json/solvista/v1/enhanced-properties?cache_all=true&per_page=-1';
        
        this.init();
    }
    
    async init() {
        await this.loadProperties();
        this.setupEventListeners();
        this.renderProperties();
    }
    
    async loadProperties() {
        try {
            console.log('Loading exclusive properties...');
            const response = await fetch(this.apiUrl);
            const data = await response.json();
            
            if (data && data.properties) {
                this.properties = data.properties.filter(property => 
                    property.source === 'manual' && property.for_sale
                );
                this.filteredProperties = [...this.properties];
                console.log(`Loaded ${this.properties.length} exclusive properties`);
            } else {
                throw new Error('Invalid response format');
            }
        } catch (error) {
            console.error('Error loading properties:', error);
            this.showError('Failed to load properties. Please try again later.');
        }
    }
    
    setupEventListeners() {
        const filterButtons = document.querySelectorAll('.quick-filter-btn');
        filterButtons.forEach(button => {
            button.addEventListener('click', (e) => {
                e.preventDefault();
                
                // Remove active class from all buttons
                filterButtons.forEach(btn => btn.classList.remove('active'));
                
                // Add active class to clicked button
                button.classList.add('active');
                
                // Apply filter
                const filter = button.dataset.filter;
                this.applyFilter(filter);
            });
        });
        
        // No default active filter since "All Properties" is now a link to /properties
        // This page shows all exclusive properties by default
    }
    
    applyFilter(filter) {
        this.currentFilter = filter;
        
        switch (filter) {
            case 'new':
                this.filteredProperties = this.properties.filter(p => 
                    p.title.toLowerCase().includes('new') || 
                    p.description.toLowerCase().includes('new development')
                );
                break;
            case 'beach':
                this.filteredProperties = this.properties.filter(p => 
                    p.title.toLowerCase().includes('beach') || 
                    p.description.toLowerCase().includes('beach') ||
                    p.location.toLowerCase().includes('beach')
                );
                break;
            case 'golf':
                this.filteredProperties = this.properties.filter(p => 
                    p.title.toLowerCase().includes('golf') || 
                    p.description.toLowerCase().includes('golf')
                );
                break;
            case 'modern':
                this.filteredProperties = this.properties.filter(p => 
                    p.title.toLowerCase().includes('modern') || 
                    p.title.toLowerCase().includes('luxury') ||
                    p.description.toLowerCase().includes('modern')
                );
                break;
            default:
                this.filteredProperties = [...this.properties];
        }
        
        this.renderProperties();
    }
    
    renderProperties() {
        const grid = document.getElementById('properties-grid');
        const countElement = document.getElementById('results-count');
        
        // Update count
        const count = this.filteredProperties.length;
        countElement.textContent = `${count} Result${count !== 1 ? 's' : ''} Found`;
        
        // Clear grid
        grid.innerHTML = '';
        
        if (count === 0) {
            grid.innerHTML = '<div class="error-message">No properties found matching your criteria.</div>';
            return;
        }
        
        // Render properties
        this.filteredProperties.forEach(property => {
            const card = this.createPropertyCard(property);
            grid.appendChild(card);
        });
    }
    
    createPropertyCard(property) {
        const card = document.createElement('div');
        card.className = 'property-card';
        
        const price = this.formatPrice(property.price);
        const location = property.location || property.province || 'Costa del Sol';
        const type = property.type || property.propertyType || 'Property';
        
        card.innerHTML = `
                        <div class="property-image">
                ${property.pictureUrl ? `<img src="${property.pictureUrl}" alt="${property.title}">` : 'No Image Available'}
                        </div>
            <div class="property-content">
                <div>
                    <h3 class="property-title">${property.title}</h3>
                    <div class="property-location">${location}</div>
                                <div class="property-price">${price}</div>
                                <p class="property-description">${property.description || 'Luxury property in Costa del Sol'}</p>
                            <div class="property-features">
                        <div class="rs-row pricee2">
                            ${property.bedrooms ? `<div class="rs-display-container rs-border-bottom pricee3">
                                <div class="rs-display-left">${property.bedrooms}</div>
                                <div class="rs-display-right">Bedrooms</div>
                                </div>` : ''}
                            ${property.bathrooms ? `<div class="rs-display-container rs-border-bottom pricee3">
                                <div class="rs-display-left">${property.bathrooms}</div>
                                <div class="rs-display-right">Bathrooms</div>
                                </div>` : ''}
                            ${property.built ? `<div class="rs-display-container rs-border-bottom pricee3">
                                <div class="rs-display-left">${property.built}</div>
                                <div class="rs-display-right">sq ft</div>
                            </div>` : ''}
                            <div class="rs-display-container pricee3  rs-border-bottom">
                                <div class="rs-display-left">${property.reference}</div>
                                <div class="rs-display-right">ref. id</div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="property-footer">
                    <a href="${property.url}" class="learn-more-btn" target="_blank">LEARN MORE</a>
                </div>
                        </div>
                    `;
        
        return card;
    }
    
    formatPrice(price) {
        if (!price || price === 0) return 'Contact for Price';
        
        if (price >= 1000000) {
            return `€${(price / 1000000).toFixed(1)}M`;
        } else if (price >= 1000) {
            return `€${(price / 1000).toFixed(0)}K`;
                } else {
            return `€${price.toLocaleString()}`;
        }
    }
    
    showError(message) {
        const grid = document.getElementById('properties-grid');
        const countElement = document.getElementById('results-count');
        
        countElement.textContent = '0 Results Found';
        grid.innerHTML = `<div class="error-message">${message}</div>`;
    }
}

// Initialize when DOM is loaded
document.addEventListener('DOMContentLoaded', () => {
    new ExclusivePropertiesPage();
    initializeQuickFiltersToggle();
});

// Quick filters toggle functionality
function initializeQuickFiltersToggle() {
    const toggleButton = document.getElementById('quick-filters-toggle');
    const content = document.getElementById('quick-filters-content');
    const arrow = document.getElementById('quick-filters-arrow');
    
    toggleButton.addEventListener('click', function() {
        content.classList.toggle('collapsed');
        arrow.classList.toggle('rotated');
    });
}

// Map lightbox functionality
const lightbox = document.getElementById('map-lightbox');
const wrapper = document.querySelector('.image-wrapper');

document.getElementById('open-map-lightbox').addEventListener('click', function(e) {
                        e.preventDefault();
  lightbox.style.display = 'flex';
});

document.getElementById('close-map-lightbox').addEventListener('click', function() {
  lightbox.style.display = 'none';
  hideOverlay();
});

lightbox.addEventListener('click', function(e) {
  if (!wrapper.contains(e.target)) {
    lightbox.style.display = 'none';
    hideOverlay();
  }
});

window.addEventListener('load', () => {
  const mapaImg = document.getElementById('mapa-img');
  if (typeof imageMapResize === 'function' && mapaImg) {
    imageMapResize.call(mapaImg);
  }
});

function showOverlay(region) {
  const overlay = document.getElementById('overlay');
  overlay.style.backgroundImage = `url('https://solvistaproperty.com/wp-content/uploads/2025/05/mapa-${region}_1.jpg')`;
  overlay.style.opacity = '1';
}

function hideOverlay() {
  const overlay = document.getElementById('overlay');
  overlay.style.opacity = '0';
}
    </script>

<?php get_footer(); ?> 