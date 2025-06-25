<?php
/**
 * Template Name: Property final v3
 * Template Post Type: page
 * 
 * This is the main template for the property search map functionality.
 * It includes filters, map display, and property listings.
 */

get_header();
?>

<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php wp_head(); ?>
    <!-- Property Map Search Styles -->
    <link rel="stylesheet" type="text/css" href="<?php echo get_template_directory_uri(); ?>/page-templates/property-map-search.css?v=<?php echo time(); ?>" />
    <!-- Leaflet CSS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.3/dist/leaflet.css" />
    <!-- Marker Cluster CSS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet.markercluster@1.4.1/dist/MarkerCluster.css" />
    <link rel="stylesheet" href="https://unpkg.com/leaflet.markercluster@1.4.1/dist/MarkerCluster.Default.css" />
</head>

<body <?php body_class(); ?>>
    <!-- Global Loader -->
    <div class="global-loader">
        <div class="global-loader-content">
            <div class="global-loader-spinner"></div>
            <div class="global-loader-text">Loading Properties</div>
            <div class="global-loader-subtext">Please wait while we fetch the latest listings...</div>
        </div>
    </div>
    <div id="map-lightbox">
        <button id="close-map-lightbox" aria-label="Zamknij mapę"><span>&times;</span></button>

        <!-- Lightbox styles moved to external CSS file -->

        <div class="image-wrapper">
            <img id="mapa-img" class="main-image"
                src="https://solvistaproperty.com/wp-content/uploads/2025/05/mapa_1.jpg" usemap="#mapa-interaktywna"
                alt="Mapa">
            <div id="overlay" class="overlay"></div>
        </div>

        <map name="mapa-interaktywna">
            <area shape="poly"
                coords="174,331,174,349,172,365,183,363,204,379,193,391,211,391,225,358,259,340,277,354,321,322,339,303,342,278,303,271,277,264,268,276,261,287,243,292,220,294,209,306,195,306,181,315"
                onmouseover="showOverlay('soto')" onmouseout="hideOverlay()" 
                href="#" data-location="Sotogrande" onclick="selectLocationFromMap(event, 'Sotogrande')">
            <area shape="poly" coords="345,281,350,303,361,299,379,282,403,266,411,256,422,250,422,213,372,249"
                onmouseover="showOverlay('casares')" onmouseout="hideOverlay()" 
                href="#" data-location="Casares" onclick="selectLocationFromMap(event, 'Casares')">
            <area shape="poly"
                coords="426,210,428,248,436,239,454,215,464,211,471,213,489,200,497,195,507,196,521,197,529,195,556,188,566,189,575,195,588,196,601,202,612,204,619,203,628,175,621,165,595,165,578,158,563,162,549,158,535,168,517,179,496,171,464,181"
                onmouseover="showOverlay('estepona')" onmouseout="hideOverlay()"
                href="#" data-location="Estepona" onclick="selectLocationFromMap(event, 'Estepona')">
            <area shape="poly"
                coords="581,154,594,161,619,159,628,165,645,166,658,163,670,155,662,130,652,124,652,112,644,103,634,106,631,122,617,130,609,120,598,123"
                onmouseover="showOverlay('benahavis')" onmouseout="hideOverlay()"
                href="#" data-location="Benahavis" onclick="selectLocationFromMap(event, 'Benahavis')">
            <area shape="poly"
                coords="628,206,656,199,674,199,695,194,704,194,718,198,757,215,776,234,786,238,801,251,819,266,832,276,844,262,829,255,829,240,812,237,798,231,804,219,803,209,793,198,775,187,789,167,791,159,782,155,775,171,765,173,762,183,734,178,729,170,704,162,695,164,684,157,673,159,652,170,637,170"
                onmouseover="showOverlay('marbella')" onmouseout="hideOverlay()"
                href="#" data-location="Marbella" onclick="selectLocationFromMap(event, 'Marbella')">
            <area shape="poly"
                coords="843,278,868,288,888,282,897,285,906,282,908,291,920,291,938,278,941,266,943,256,956,252,963,242,961,232,981,228,988,224,982,206,974,203,964,206,946,206,938,210,941,221,931,228,896,202,885,207,872,207,869,221,857,225,847,217,840,222,849,239,869,231,883,238,888,246,879,249,878,256,865,255,857,253,849,262"
                onmouseover="showOverlay('mijas')" onmouseout="hideOverlay()" 
                href="#" data-location="Mijas" onclick="selectLocationFromMap(event, 'Mijas')">
            <area shape="poly" coords="943,274,953,270,957,263,975,252,988,248,989,230,966,237,966,248"
                onmouseover="showOverlay('fuengirola')" onmouseout="hideOverlay()"
                href="#" data-location="Fuengirola" onclick="selectLocationFromMap(event, 'Fuengirola')">
            <area shape="poly"
                coords="992,248,1003,250,1014,250,1026,255,1030,262,1039,253,1052,252,1049,232,1042,224,1027,222,1005,232,993,231"
                onmouseover="showOverlay('benalmadena')" onmouseout="hideOverlay()"
                href="#" data-location="Benalmadena" onclick="selectLocationFromMap(event, 'Benalmadena')">
            <area shape="poly" coords="1063,248,1111,217,1105,209,1095,213,1074,220,1067,227,1053,231"
                onmouseover="showOverlay('torremolinos')" onmouseout="hideOverlay()"
                href="#" data-location="Torremolinos" onclick="selectLocationFromMap(event, 'Torremolinos')">
        </map>
    </div>
    <!-- Add Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"
        integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />

    <!-- Add Leaflet JS -->
    <script src="https://unpkg.com/leaflet@1.9.3/dist/leaflet.js"></script>
    <script src="https://unpkg.com/leaflet.markercluster@1.4.1/dist/leaflet.markercluster.js"></script>

    <!-- Add property map search JS -->
    <script src="<?php echo get_template_directory_uri(); ?>/page-templates/property-map-search.js"></script>

    <!-- UI Interaction functionality now handled by UIInteractionManager module -->

    <div class="site-content">
        <!-- Header Section -->
        <div class="map-search-header">
            <!-- Breadcrumbs -->
            <div class="map-search-breadcrumbs">
                <a href="/">OUR</a>
                <span class="separator">/</span>
                <span>Properties</span>
            </div>

            <!-- Title Section -->
            <div class="map-search-title">
                <h1>Search by Map<span class="map-search-title-dot">.</span></h1>
            </div>
            <div class="map-search-subtitle">
                Explore properties across Costa del Sol with our interactive map. Use filters to refine your search by
                location, price, features, and more — and discover your ideal home or investment in just a few clicks.

            </div>

            <!-- Filters Toggle Buttons -->
            <div class="filters-toggle-container">
                <button type="button" class="filters-toggle-button" id="quick-filters-toggle">
                    <i class="fas fa-plus"></i>
                    <span>Quick Search</span>
                </button>
                <div class="map-search-quick-text">
                <div class="map">
                    <!-- Link do otwarcia lightboxa -->
<div class="map-lightbox-container">
  <a href="#" id="open-map-lightbox">
    Search by Map
    <i class="fas fa-map-marker-alt map-icon"></i>
  </a>
</div>

<!-- Map link styles moved to external CSS file -->


<!-- Duplicate lightbox removed - handled above -->

<!-- Skrypty -->
<script src="https://unpkg.com/image-map-resizer@1.0.10/js/imageMapResizer.min.js"></script>

<!-- Map lightbox functionality now handled by UIInteractionManager module -->

                </div>

            </div>

            </div>
       



        </div>

    
        <div class="quick-filters-section">
            <div class="quick-filters-container">
                <div class="quick-filters-row">
                    <button type="button" class="quick-filter-button" data-filter="new-development">
                        <span>New Development</span>
                    </button>
                    <div class="quick-filter-divider"></div>
                    <button type="button" class="quick-filter-button" data-filter="frontline-beach">
                        <span>Frontline Beach</span>
                    </button>
                    <div class="quick-filter-divider"></div>
                    <button type="button" class="quick-filter-button" data-filter="frontline-golf">
                        <span>Frontline Golf</span>
                    </button>
                    <div class="quick-filter-divider"></div>
                    <button type="button" class="quick-filter-button" data-filter="exclusive-offers">
                        <span>Exclusive Offers</span>
                    </button>
                    <div class="quick-filter-divider"></div>
                    <button type="button" class="quick-filter-button" data-filter="modern">
                        <span>Modern</span>
                    </button>
                </div>
                <!-- Added clear all filters button -->

            </div>
        </div>
    <!-- Quick Filters Section (hidden by default) -->
    <div class="filters-toggle-container-2">
            <button type="button" class="filters-toggle-button" id="search-filters-toggle">
                <i class="fas fa-plus"></i>
                <span>Search Filters</span>
            </button>
        </div>
        <!-- Filters Section (hidden by default) - Now positioned under Quick Filters -->
        <div class="filters-section">
            <form id="property-filters" class="filters-form">
                <!-- Basic Filters Row -->
                <div class="basic-filters-grid">
                    <!-- Location -->
                    <div class="form-group">
                        <div class="custom-select" data-filter="location">
                            <div class="select-header">
                                <span class="selected-text">Locations</span>
                                <span class="select-arrow">
                                    <svg class="arrow-svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path d="M7 14.5l5-5 5 5" stroke="currentColor" stroke-width="1.5"
                                            stroke-linecap="round" stroke-linejoin="round"></path>
                                    </svg>
                                </span>
                            </div>
                            <div class="select-dropdown">
                                <div class="search-box">
                                    <input type="text" placeholder="Search location...">
                                </div>
                                <hr class="select-divider">
                                <div class="options-container">
                                    <div class="option-group">
                                        <div class="group-header">
                                            <div class="checkbox-wrapper-4">
                                                <input class="inp-cbx" id="location-all" type="checkbox" name="location"
                                                    value="all" />
                                                <label class="cbx" for="location-all">
                                                    <span>All Locations</span>
                                                </label>
                                            </div>
                                        </div>
                                        <div class="group-items">
                                            <!-- Main Areas -->
                                            <div class="checkbox-wrapper-4">
                                                <input class="inp-cbx" id="location-malaga" type="checkbox"
                                                    name="location" value="Málaga" data-parent="all" />
                                                <label class="cbx" for="location-malaga">
                                                    <span>Málaga</span>
                                                </label>
                                            </div>
                                            <div class="checkbox-wrapper-4">
                                                <input class="inp-cbx" id="location-marbella" type="checkbox"
                                                    name="location" value="Marbella" data-parent="all" />
                                                <label class="cbx" for="location-marbella">
                                                    <span>Marbella</span>
                                                </label>
                                            </div>
                                            <div class="checkbox-wrapper-4">
                                                <input class="inp-cbx" id="location-estepona" type="checkbox"
                                                    name="location" value="Estepona" data-parent="all" />
                                                <label class="cbx" for="location-estepona">
                                                    <span>Estepona</span>
                                                </label>
                                            </div>
                                            <div class="checkbox-wrapper-4">
                                                <input class="inp-cbx" id="location-fuengirola" type="checkbox"
                                                    name="location" value="Fuengirola" data-parent="all" />
                                                <label class="cbx" for="location-fuengirola">
                                                    <span>Fuengirola</span>
                                                </label>
                                            </div>
                                            <div class="checkbox-wrapper-4">
                                                <input class="inp-cbx" id="location-mijas" type="checkbox"
                                                    name="location" value="Mijas" data-parent="all" />
                                                <label class="cbx" for="location-mijas">
                                                    <span>Mijas</span>
                                                </label>
                                            </div>
                                            <div class="checkbox-wrapper-4">
                                                <input class="inp-cbx" id="location-benalmadena" type="checkbox"
                                                    name="location" value="Benalmadena" data-parent="all" />
                                                <label class="cbx" for="location-benalmadena">
                                                    <span>Benalmadena</span>
                                                </label>
                                            </div>
                                            <div class="checkbox-wrapper-4">
                                                <input class="inp-cbx" id="location-torremolinos" type="checkbox"
                                                    name="location" value="Torremolinos" data-parent="all" />
                                                <label class="cbx" for="location-torremolinos">
                                                    <span>Torremolinos</span>
                                                </label>
                                            </div>
                                            <div class="checkbox-wrapper-4">
                                                <input class="inp-cbx" id="location-antequera" type="checkbox"
                                                    name="location" value="Antequera" data-parent="all" />
                                                <label class="cbx" for="location-antequera">
                                                    <span>Antequera</span>
                                                </label>
                                            </div>
                                            <div class="checkbox-wrapper-4">
                                                <input class="inp-cbx" id="location-ronda" type="checkbox"
                                                    name="location" value="Ronda" data-parent="all" />
                                                <label class="cbx" for="location-ronda">
                                                    <span>Ronda</span>
                                                </label>
                                            </div>
                                            <div class="checkbox-wrapper-4">
                                                <input class="inp-cbx" id="location-sotogrande" type="checkbox"
                                                    name="location" value="Sotogrande" data-parent="all" />
                                                <label class="cbx" for="location-sotogrande">
                                                    <span>Sotogrande</span>
                                                </label>
                                            </div>
                                            <div class="checkbox-wrapper-4">
                                                <input class="inp-cbx" id="location-casares" type="checkbox"
                                                    name="location" value="Casares" data-parent="all" />
                                                <label class="cbx" for="location-casares">
                                                    <span>Casares</span>
                                                </label>
                                            </div>
                                            <div class="checkbox-wrapper-4">
                                                <input class="inp-cbx" id="location-benahavis" type="checkbox"
                                                    name="location" value="Benahavis" data-parent="all" />
                                                <label class="cbx" for="location-benahavis">
                                                    <span>Benahavis</span>
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- Málaga Sub-locations -->
                                    <div class="option-group">
                                        <div class="group-header">
                                            <div class="checkbox-wrapper-4">
                                                <input class="inp-cbx" id="location-malaga-centro" type="checkbox"
                                                    name="location" value="Málaga Centro" data-parent="Málaga" />
                                                <label class="cbx" for="location-malaga-centro">
                                                    <span>Málaga Centro</span>
                                                </label>
                                            </div>
                                        </div>
                                        <div class="group-items">
                                            <div class="checkbox-wrapper-4">
                                                <input class="inp-cbx" id="location-malaga-este" type="checkbox"
                                                    name="location" value="Málaga Este" data-parent="Málaga Centro" />
                                                <label class="cbx" for="location-malaga-este">
                                                    <span>Málaga Este</span>
                                                </label>
                                            </div>
                                            <div class="checkbox-wrapper-4">
                                                <input class="inp-cbx" id="location-puerto-torre" type="checkbox"
                                                    name="location" value="Puerto de la Torre"
                                                    data-parent="Málaga Centro" />
                                                <label class="cbx" for="location-puerto-torre">
                                                    <span>Puerto de la Torre</span>
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- Marbella Sub-locations -->
                                    <div class="option-group">
                                        <div class="group-header">
                                            <div class="checkbox-wrapper-4">
                                                <input class="inp-cbx" id="location-puerto-banus" type="checkbox"
                                                    name="location" value="Puerto Banús" data-parent="Marbella" />
                                                <label class="cbx" for="location-puerto-banus">
                                                    <span>Puerto Banús</span>
                                                </label>
                                            </div>
                                        </div>
                                        <div class="group-items">
                                            <div class="checkbox-wrapper-4">
                                                <input class="inp-cbx" id="location-nueva-andalucia" type="checkbox"
                                                    name="location" value="Nueva Andalucía"
                                                    data-parent="Puerto Banús" />
                                                <label class="cbx" for="location-nueva-andalucia">
                                                    <span>Nueva Andalucía</span>
                                                </label>
                                            </div>
                                            <div class="checkbox-wrapper-4">
                                                <input class="inp-cbx" id="location-golden-mile" type="checkbox"
                                                    name="location" value="The Golden Mile"
                                                    data-parent="Puerto Banús" />
                                                <label class="cbx" for="location-golden-mile">
                                                    <span>The Golden Mile</span>
                                                </label>
                                            </div>
                                            <div class="checkbox-wrapper-4">
                                                <input class="inp-cbx" id="location-sierra-blanca" type="checkbox"
                                                    name="location" value="Sierra Blanca" data-parent="Puerto Banús" />
                                                <label class="cbx" for="location-sierra-blanca">
                                                    <span>Sierra Blanca</span>
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- Estepona Sub-locations -->
                                    <div class="option-group">
                                        <div class="group-header">
                                            <div class="checkbox-wrapper-4">
                                                <input class="inp-cbx" id="location-new-golden-mile" type="checkbox"
                                                    name="location" value="New Golden Mile" data-parent="Estepona" />
                                                <label class="cbx" for="location-new-golden-mile">
                                                    <span>New Golden Mile</span>
                                                </label>
                                            </div>
                                        </div>
                                        <div class="group-items">
                                            <div class="checkbox-wrapper-4">
                                                <input class="inp-cbx" id="location-cancelada" type="checkbox"
                                                    name="location" value="Cancelada" data-parent="New Golden Mile" />
                                                <label class="cbx" for="location-cancelada">
                                                    <span>Cancelada</span>
                                                </label>
                                            </div>
                                            <div class="checkbox-wrapper-4">
                                                <input class="inp-cbx" id="location-atalaya" type="checkbox"
                                                    name="location" value="Atalaya" data-parent="New Golden Mile" />
                                                <label class="cbx" for="location-atalaya">
                                                    <span>Atalaya</span>
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- Fuengirola Sub-locations -->
                                    <div class="option-group">
                                        <div class="group-header">
                                            <div class="checkbox-wrapper-4">
                                                <input class="inp-cbx" id="location-los-boliches" type="checkbox"
                                                    name="location" value="Los Boliches" data-parent="Fuengirola" />
                                                <label class="cbx" for="location-los-boliches">
                                                    <span>Los Boliches</span>
                                                </label>
                                            </div>
                                        </div>
                                        <div class="group-items">
                                            <div class="checkbox-wrapper-4">
                                                <input class="inp-cbx" id="location-carib-playa" type="checkbox"
                                                    name="location" value="Carib Playa" data-parent="Los Boliches" />
                                                <label class="cbx" for="location-carib-playa">
                                                    <span>Carib Playa</span>
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- Mijas Sub-locations -->
                                    <div class="option-group">
                                        <div class="group-header">
                                            <div class="checkbox-wrapper-4">
                                                <input class="inp-cbx" id="location-mijas-costa" type="checkbox"
                                                    name="location" value="Mijas Costa" data-parent="Mijas" />
                                                <label class="cbx" for="location-mijas-costa">
                                                    <span>Mijas Costa</span>
                                                </label>
                                            </div>
                                        </div>
                                        <div class="group-items">
                                            <div class="checkbox-wrapper-4">
                                                <input class="inp-cbx" id="location-la-cala" type="checkbox"
                                                    name="location" value="La Cala de Mijas"
                                                    data-parent="Mijas Costa" />
                                                <label class="cbx" for="location-la-cala">
                                                    <span>La Cala de Mijas</span>
                                                </label>
                                            </div>
                                            <div class="checkbox-wrapper-4">
                                                <input class="inp-cbx" id="location-calahonda" type="checkbox"
                                                    name="location" value="Calahonda" data-parent="Mijas Costa" />
                                                <label class="cbx" for="location-calahonda">
                                                    <span>Calahonda</span>
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- Benalmadena Sub-locations -->
                                    <div class="option-group">
                                        <div class="group-header">
                                            <div class="checkbox-wrapper-4">
                                                <input class="inp-cbx" id="location-benalmadena-costa" type="checkbox"
                                                    name="location" value="Benalmadena Costa"
                                                    data-parent="Benalmadena" />
                                                <label class="cbx" for="location-benalmadena-costa">
                                                    <span>Benalmadena Costa</span>
                                                </label>
                                            </div>
                                        </div>
                                        <div class="group-items">
                                            <div class="checkbox-wrapper-4">
                                                <input class="inp-cbx" id="location-arroyo-miel" type="checkbox"
                                                    name="location" value="Arroyo de la Miel"
                                                    data-parent="Benalmadena Costa" />
                                                <label class="cbx" for="location-arroyo-miel">
                                                    <span>Arroyo de la Miel</span>
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- Torremolinos Sub-locations -->
                                    <div class="option-group">
                                        <div class="group-header">
                                            <div class="checkbox-wrapper-4">
                                                <input class="inp-cbx" id="location-torremolinos-centro" type="checkbox"
                                                    name="location" value="Torremolinos Centro"
                                                    data-parent="Torremolinos" />
                                                <label class="cbx" for="location-torremolinos-centro">
                                                    <span>Torremolinos Centro</span>
                                                </label>
                                            </div>
                                        </div>
                                        <div class="group-items">
                                            <div class="checkbox-wrapper-4">
                                                <input class="inp-cbx" id="location-carihuela" type="checkbox"
                                                    name="location" value="La Carihuela"
                                                    data-parent="Torremolinos Centro" />
                                                <label class="cbx" for="location-carihuela">
                                                    <span>La Carihuela</span>
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- Sotogrande Sub-locations -->
                                    <div class="option-group">
                                        <div class="group-header">
                                            <div class="checkbox-wrapper-4">
                                                <input class="inp-cbx" id="location-sotogrande-costa" type="checkbox"
                                                    name="location" value="Sotogrande Costa" data-parent="Sotogrande" />
                                                <label class="cbx" for="location-sotogrande-costa">
                                                    <span>Sotogrande Costa</span>
                                                </label>
                                            </div>
                                        </div>
                                        <div class="group-items">
                                            <div class="checkbox-wrapper-4">
                                                <input class="inp-cbx" id="location-sotogrande-marina" type="checkbox"
                                                    name="location" value="Sotogrande Marina"
                                                    data-parent="Sotogrande Costa" />
                                                <label class="cbx" for="location-sotogrande-marina">
                                                    <span>Sotogrande Marina</span>
                                                </label>
                                            </div>
                                            <div class="checkbox-wrapper-4">
                                                <input class="inp-cbx" id="location-sotogrande-playa" type="checkbox"
                                                    name="location" value="Sotogrande Playa"
                                                    data-parent="Sotogrande Costa" />
                                                <label class="cbx" for="location-sotogrande-playa">
                                                    <span>Sotogrande Playa</span>
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Property Type -->
                    <div class="form-group">
                        <div class="custom-select" data-filter="property_type">
                            <div class="select-header">
                                <span class="selected-text">Property Types</span>
                                <span class="select-arrow">
                                    <svg class="arrow-svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path d="M7 14.5l5-5 5 5" stroke="currentColor" stroke-width="1.5"
                                            stroke-linecap="round" stroke-linejoin="round"></path>
                                    </svg>
                                </span>
                            </div>
                            <div class="select-dropdown">
                                <div class="search-box">
                                    <input type="text" placeholder="Search property type...">
                                </div>
                                <hr class="select-divider">
                                <div class="options-container">
                                    <div class="option-group">
                                        <div class="group-header">
                                            <div class="checkbox-wrapper-4">
                                                <input class="inp-cbx" id="property_type-all" type="checkbox"
                                                    name="property_type" value="all" />
                                                <label class="cbx" for="property_type-all">
                                                    <span>All Property Types</span>
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="option-group">
                                        <div class="group-header">
                                            <div class="checkbox-wrapper-4">
                                                <input class="inp-cbx" id="property_type-apartment" type="checkbox"
                                                    name="property_type" value="1-1" />
                                                <label class="cbx" for="property_type-apartment">
                                                    <span>Apartment</span>
                                                </label>
                                            </div>
                                        </div>
                                        <div class="group-items">
                                            <div class="checkbox-wrapper-4">
                                                <input class="inp-cbx" id="property_type-ground-floor" type="checkbox"
                                                    name="property_type" value="1-2" data-parent="1-1" />
                                                <label class="cbx" for="property_type-ground-floor">
                                                    <span>Ground Floor Apartment</span>
                                                </label>
                                            </div>
                                            <div class="checkbox-wrapper-4">
                                                <input class="inp-cbx" id="property_type-middle-floor" type="checkbox"
                                                    name="property_type" value="1-4" data-parent="1-1" />
                                                <label class="cbx" for="property_type-middle-floor">
                                                    <span>Middle Floor Apartment</span>
                                                </label>
                                            </div>
                                            <div class="checkbox-wrapper-4">
                                                <input class="inp-cbx" id="property_type-top-floor" type="checkbox"
                                                    name="property_type" value="1-5" data-parent="1-1" />
                                                <label class="cbx" for="property_type-top-floor">
                                                    <span>Top Floor Apartment</span>
                                                </label>
                                            </div>
                                            <div class="checkbox-wrapper-4">
                                                <input class="inp-cbx" id="property_type-penthouse" type="checkbox"
                                                    name="property_type" value="1-6" data-parent="1-1" />
                                                <label class="cbx" for="property_type-penthouse">
                                                    <span>Penthouse</span>
                                                </label>
                                            </div>
                                            <div class="checkbox-wrapper-4">
                                                <input class="inp-cbx" id="property_type-penthouse-duplex"
                                                    type="checkbox" name="property_type" value="1-7"
                                                    data-parent="1-1" />
                                                <label class="cbx" for="property_type-penthouse-duplex">
                                                    <span>Penthouse Duplex</span>
                                                </label>
                                            </div>
                                            <div class="checkbox-wrapper-4">
                                                <input class="inp-cbx" id="property_type-duplex" type="checkbox"
                                                    name="property_type" value="1-8" data-parent="1-1" />
                                                <label class="cbx" for="property_type-duplex">
                                                    <span>Duplex</span>
                                                </label>
                                            </div>
                                            <div class="checkbox-wrapper-4">
                                                <input class="inp-cbx" id="property_type-ground-floor-studio"
                                                    type="checkbox" name="property_type" value="1-9"
                                                    data-parent="1-1" />
                                                <label class="cbx" for="property_type-ground-floor-studio">
                                                    <span>Ground Floor Studio</span>
                                                </label>
                                            </div>
                                            <div class="checkbox-wrapper-4">
                                                <input class="inp-cbx" id="property_type-middle-floor-studio"
                                                    type="checkbox" name="property_type" value="1-10"
                                                    data-parent="1-1" />
                                                <label class="cbx" for="property_type-middle-floor-studio">
                                                    <span>Middle Floor Studio</span>
                                                </label>
                                            </div>
                                            <div class="checkbox-wrapper-4">
                                                <input class="inp-cbx" id="property_type-top-floor-studio"
                                                    type="checkbox" name="property_type" value="1-11"
                                                    data-parent="1-1" />
                                                <label class="cbx" for="property_type-top-floor-studio">
                                                    <span>Top Floor Studio</span>
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="option-group">
                                        <div class="group-header">
                                            <div class="checkbox-wrapper-4">
                                                <input class="inp-cbx" id="property_type-house" type="checkbox"
                                                    name="property_type" value="2-1" />
                                                <label class="cbx" for="property_type-house">
                                                    <span>House</span>
                                                </label>
                                            </div>
                                        </div>
                                        <div class="group-items">
                                            <div class="checkbox-wrapper-4">
                                                <input class="inp-cbx" id="property_type-detached-villa" type="checkbox"
                                                    name="property_type" value="2-2" data-parent="2-1" />
                                                <label class="cbx" for="property_type-detached-villa">
                                                    <span>Detached Villa</span>
                                                </label>
                                            </div>
                                            <div class="checkbox-wrapper-4">
                                                <input class="inp-cbx" id="property_type-semi-detached" type="checkbox"
                                                    name="property_type" value="2-4" data-parent="2-1" />
                                                <label class="cbx" for="property_type-semi-detached">
                                                    <span>Semi-Detached House</span>
                                                </label>
                                            </div>
                                            <div class="checkbox-wrapper-4">
                                                <input class="inp-cbx" id="property_type-townhouse" type="checkbox"
                                                    name="property_type" value="2-5" data-parent="2-1" />
                                                <label class="cbx" for="property_type-townhouse">
                                                    <span>Townhouse</span>
                                                </label>
                                            </div>
                                            <div class="checkbox-wrapper-4">
                                                <input class="inp-cbx" id="property_type-finca" type="checkbox"
                                                    name="property_type" value="2-6" data-parent="2-1" />
                                                <label class="cbx" for="property_type-finca">
                                                    <span>Finca - Cortijo</span>
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Price -->
                    <div class="form-group">
                        <div class="custom-select price-filter" data-filter="price">
                            <div class="select-header">
                                <span class="selected-text">Price Min</span>
                                <span class="select-arrow">
                                    <svg class="arrow-svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path d="M7 14.5l5-5 5 5" stroke="currentColor" stroke-width="1.5"
                                            stroke-linecap="round" stroke-linejoin="round"></path>
                                    </svg>
                                </span>
                            </div>
                            <div class="select-dropdown">
                                <div class="search-box">
                                    <input type="text" placeholder="Search price...">
                                </div>
                                <hr class="select-divider">
                                <div class="options-container">
                                    <div class="option-group">
                                        <div class="group-header">
                                            <div class="checkbox-wrapper-4">
                                                <input class="inp-cbx" id="price-all" type="checkbox" name="price"
                                                    value="all" />
                                                <label class="cbx" for="price-all">
                                                    <span>All Prices</span>
                                                </label>
                                            </div>
                                        </div>
                                        <div class="group-items">
                                            <div class="checkbox-wrapper-4">
                                                <input class="inp-cbx" id="price-50000" type="checkbox" name="price"
                                                    value="50000" data-parent="all" />
                                                <label class="cbx" for="price-50000">
                                                    <span>€ 50,000</span>
                                                </label>
                                            </div>
                                            <div class="checkbox-wrapper-4">
                                                <input class="inp-cbx" id="price-100000" type="checkbox" name="price"
                                                    value="100000" data-parent="all" />
                                                <label class="cbx" for="price-100000">
                                                    <span>€ 100,000</span>
                                                </label>
                                            </div>
                                            <div class="checkbox-wrapper-4">
                                                <input class="inp-cbx" id="price-150000" type="checkbox" name="price"
                                                    value="150000" data-parent="all" />
                                                <label class="cbx" for="price-150000">
                                                    <span>€ 150,000</span>
                                                </label>
                                            </div>
                                            <div class="checkbox-wrapper-4">
                                                <input class="inp-cbx" id="price-200000" type="checkbox" name="price"
                                                    value="200000" data-parent="all" />
                                                <label class="cbx" for="price-200000">
                                                    <span>€ 200,000</span>
                                                </label>
                                            </div>
                                            <div class="checkbox-wrapper-4">
                                                <input class="inp-cbx" id="price-250000" type="checkbox" name="price"
                                                    value="250000" data-parent="all" checked />
                                                <label class="cbx" for="price-250000">
                                                    <span>€ 250,000</span>
                                                </label>
                                            </div>
                                            <div class="checkbox-wrapper-4">
                                                <input class="inp-cbx" id="price-300000" type="checkbox" name="price"
                                                    value="300000" data-parent="all" />
                                                <label class="cbx" for="price-300000">
                                                    <span>€ 300,000</span>
                                                </label>
                                            </div>
                                            <div class="checkbox-wrapper-4">
                                                <input class="inp-cbx" id="price-400000" type="checkbox" name="price"
                                                    value="400000" data-parent="all" />
                                                <label class="cbx" for="price-400000">
                                                    <span>€ 400,000</span>
                                                </label>
                                            </div>
                                            <div class="checkbox-wrapper-4">
                                                <input class="inp-cbx" id="price-500000" type="checkbox" name="price"
                                                    value="500000" data-parent="all" />
                                                <label class="cbx" for="price-500000">
                                                    <span>€ 500,000</span>
                                                </label>
                                            </div>
                                            <div class="checkbox-wrapper-4">
                                                <input class="inp-cbx" id="price-750000" type="checkbox" name="price"
                                                    value="750000" data-parent="all" />
                                                <label class="cbx" for="price-750000">
                                                    <span>€ 750,000</span>
                                                </label>
                                            </div>
                                            <div class="checkbox-wrapper-4">
                                                <input class="inp-cbx" id="price-1000000" type="checkbox" name="price"
                                                    value="1000000" data-parent="all" />
                                                <label class="cbx" for="price-1000000">
                                                    <span>€ 1,000,000</span>
                                                </label>
                                            </div>
                                            <div class="checkbox-wrapper-4">
                                                <input class="inp-cbx" id="price-1500000" type="checkbox" name="price"
                                                    value="1500000" data-parent="all" />
                                                <label class="cbx" for="price-1500000">
                                                    <span>€ 1,500,000</span>
                                                </label>
                                            </div>
                                            <div class="checkbox-wrapper-4">
                                                <input class="inp-cbx" id="price-2000000" type="checkbox" name="price"
                                                    value="2000000" data-parent="all" />
                                                <label class="cbx" for="price-2000000">
                                                    <span>€ 2,000,000</span>
                                                </label>
                                            </div>
                                            <div class="checkbox-wrapper-4">
                                                <input class="inp-cbx" id="price-3000000" type="checkbox" name="price"
                                                    value="3000000" data-parent="all" />
                                                <label class="cbx" for="price-3000000">
                                                    <span>€ 3,000,000</span>
                                                </label>
                                            </div>
                                            <div class="checkbox-wrapper-4">
                                                <input class="inp-cbx" id="price-5000000" type="checkbox" name="price"
                                                    value="5000000" data-parent="all" />
                                                <label class="cbx" for="price-5000000">
                                                    <span>€ 5,000,000</span>
                                                </label>
                                            </div>
                                            <div class="checkbox-wrapper-4">
                                                <input class="inp-cbx" id="price-10000000" type="checkbox" name="price"
                                                    value="10000000" data-parent="all" />
                                                <label class="cbx" for="price-10000000">
                                                    <span>€ 10,000,000</span>
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Bedrooms -->
                    <div class="form-group">
                        <div class="custom-select" data-filter="bedrooms">
                            <div class="select-header">
                                <span class="selected-text">Bedrooms</span>
                                <span class="select-arrow">
                                    <svg class="arrow-svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path d="M7 14.5l5-5 5 5" stroke="currentColor" stroke-width="1.5"
                                            stroke-linecap="round" stroke-linejoin="round"></path>
                                    </svg>
                                </span>
                            </div>
                            <div class="select-dropdown">
                                <div class="search-box">
                                    <input type="text" placeholder="Search bedrooms...">
                                </div>
                                <hr class="select-divider">
                                <div class="options-container">
                                    <div class="option-group">
                                        <div class="group-header">
                                            <div class="checkbox-wrapper-4">
                                                <input class="inp-cbx" id="bedrooms-all" type="checkbox" name="bedrooms"
                                                    value="all" />
                                                <label class="cbx" for="bedrooms-all">
                                                    <span>All Bedrooms</span>
                                                </label>
                                            </div>
                                        </div>
                                        <div class="group-items">
                                            <div class="checkbox-wrapper-4">
                                                <input class="inp-cbx" id="bedrooms-0" type="checkbox" name="bedrooms"
                                                    value="0" data-parent="all" />
                                                <label class="cbx" for="bedrooms-0">
                                                    <span>0</span>
                                                </label>
                                            </div>
                                            <div class="checkbox-wrapper-4">
                                                <input class="inp-cbx" id="bedrooms-1" type="checkbox" name="bedrooms"
                                                    value="1" data-parent="all" />
                                                <label class="cbx" for="bedrooms-1">
                                                    <span>1</span>
                                                </label>
                                            </div>
                                            <div class="checkbox-wrapper-4">
                                                <input class="inp-cbx" id="bedrooms-2" type="checkbox" name="bedrooms"
                                                    value="2" data-parent="all" />
                                                <label class="cbx" for="bedrooms-2">
                                                    <span>2</span>
                                                </label>
                                            </div>
                                            <div class="checkbox-wrapper-4">
                                                <input class="inp-cbx" id="bedrooms-3" type="checkbox" name="bedrooms"
                                                    value="3" data-parent="all" />
                                                <label class="cbx" for="bedrooms-3">
                                                    <span>3</span>
                                                </label>
                                            </div>
                                            <div class="checkbox-wrapper-4">
                                                <input class="inp-cbx" id="bedrooms-4" type="checkbox" name="bedrooms"
                                                    value="4" data-parent="all" />
                                                <label class="cbx" for="bedrooms-4">
                                                    <span>4</span>
                                                </label>
                                            </div>
                                            <div class="checkbox-wrapper-4">
                                                <input class="inp-cbx" id="bedrooms-5" type="checkbox" name="bedrooms"
                                                    value="5" data-parent="all" />
                                                <label class="cbx" for="bedrooms-5">
                                                    <span>5+</span>
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Reference -->
                    <div class="form-group">
                        <div class="reference-input-container">
                            <input type="text" id="reference-input" name="reference" placeholder="Reference"
                                class="reference-input filter-input" data-filter="reference">
                        </div>
                    </div>

                    <!-- Search Properties Button -->
                    <div class="form-group">
                        <div class="search-properties-row">
                            <button type="button" class="search-properties-button">
                                <span>Search Properties</span>
                            </button>
                        </div>
                    </div>

                </div>

                <!-- Advanced Filters Row (always visible) -->
                <div class="advanced-filters-container">
                    <div class="advanced-filters-grid">


                        <!-- Bathrooms - Moved from basic filters -->
                        <div class="form-group">
                            <div class="custom-select" data-filter="bathrooms">
                                <div class="select-header">
                                    <span class="selected-text">Bathrooms</span>
                                    <span class="select-arrow">
                                        <svg class="arrow-svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                                            xmlns="http://www.w3.org/2000/svg">
                                            <path d="M7 14.5l5-5 5 5" stroke="currentColor" stroke-width="1.5"
                                                stroke-linecap="round" stroke-linejoin="round"></path>
                                        </svg>
                                    </span>
                                </div>
                                <div class="select-dropdown">
                                    <div class="search-box">
                                        <input type="text" placeholder="Search bathrooms...">
                                    </div>
                                    <hr class="select-divider">
                                    <div class="options-container">
                                        <div class="option-group">
                                            <div class="group-header">
                                                <div class="checkbox-wrapper-4">
                                                    <input class="inp-cbx" id="bathrooms-all" type="checkbox"
                                                        name="bathrooms" value="all" />
                                                    <label class="cbx" for="bathrooms-all">
                                                        <span>All Bathrooms</span>
                                                    </label>
                                                </div>
                                            </div>
                                            <div class="group-items">
                                                <div class="checkbox-wrapper-4">
                                                    <input class="inp-cbx" id="bathrooms-0" type="checkbox"
                                                        name="bathrooms" value="0" data-parent="all" />
                                                    <label class="cbx" for="bathrooms-0">
                                                        <span>0</span>
                                                    </label>
                                                </div>
                                                <div class="checkbox-wrapper-4">
                                                    <input class="inp-cbx" id="bathrooms-1" type="checkbox"
                                                        name="bathrooms" value="1" data-parent="all" />
                                                    <label class="cbx" for="bathrooms-1">
                                                        <span>1</span>
                                                    </label>
                                                </div>
                                                <div class="checkbox-wrapper-4">
                                                    <input class="inp-cbx" id="bathrooms-2" type="checkbox"
                                                        name="bathrooms" value="2" data-parent="all" />
                                                    <label class="cbx" for="bathrooms-2">
                                                        <span>2</span>
                                                    </label>
                                                </div>
                                                <div class="checkbox-wrapper-4">
                                                    <input class="inp-cbx" id="bathrooms-3" type="checkbox"
                                                        name="bathrooms" value="3" data-parent="all" />
                                                    <label class="cbx" for="bathrooms-3">
                                                        <span>3</span>
                                                    </label>
                                                </div>
                                                <div class="checkbox-wrapper-4">
                                                    <input class="inp-cbx" id="bathrooms-4" type="checkbox"
                                                        name="bathrooms" value="4" data-parent="all" />
                                                    <label class="cbx" for="bathrooms-4">
                                                        <span>4</span>
                                                    </label>
                                                </div>
                                                <div class="checkbox-wrapper-4">
                                                    <input class="inp-cbx" id="bathrooms-5" type="checkbox"
                                                        name="bathrooms" value="5" data-parent="all" />
                                                    <label class="cbx" for="bathrooms-5">
                                                        <span>5+</span>
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Features -->
                        <div class="form-group">
                            <div class="custom-select" data-filter="features">
                                <div class="select-header">
                                    <span class="selected-text">Features</span>
                                    <span class="select-arrow">
                                        <svg class="arrow-svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                                            xmlns="http://www.w3.org/2000/svg">
                                            <path d="M7 14.5l5-5 5 5" stroke="currentColor" stroke-width="1.5"
                                                stroke-linecap="round" stroke-linejoin="round"></path>
                                        </svg>
                                    </span>
                                </div>
                                <div class="select-dropdown">
                                    <div class="search-box">
                                        <input type="text" placeholder="Search features...">
                                    </div>
                                    <hr class="select-divider">
                                    <div class="options-container">
                                        <!-- Setting -->
                                        <div class="option-group">
                                            <div class="group-header">Setting</div>
                                            <div class="group-items">
                                                <div class="checkbox-wrapper-4">
                                                    <input class="inp-cbx" id="features-beachfront" type="checkbox"
                                                        name="features" value="1Setting1" data-parent="setting" />
                                                    <label class="cbx" for="features-beachfront">
                                                        <span>Beachfront</span>
                                                    </label>
                                                </div>
                                                <div class="checkbox-wrapper-4">
                                                    <input class="inp-cbx" id="features-frontline-golf" type="checkbox"
                                                        name="features" value="1Setting2" data-parent="setting" />
                                                    <label class="cbx" for="features-frontline-golf">
                                                        <span>Frontline Golf</span>
                                                    </label>
                                                </div>
                                                <!-- Add all other Setting features similarly -->
                                            </div>
                                        </div>

                                        <!-- Orientation -->
                                        <div class="option-group">
                                            <div class="group-header">Orientation</div>
                                            <div class="group-items">
                                                <div class="checkbox-wrapper-4">
                                                    <input class="inp-cbx" id="features-north" type="checkbox"
                                                        name="features" value="1Orientation1"
                                                        data-parent="orientation" />
                                                    <label class="cbx" for="features-north">
                                                        <span>North Facing</span>
                                                    </label>
                                                </div>
                                                <!-- Add all other Orientation features -->
                                            </div>
                                        </div>

                                        <!-- Condition -->
                                        <div class="option-group">
                                            <div class="group-header">Condition</div>
                                            <div class="group-items">
                                                <div class="checkbox-wrapper-4">
                                                    <input class="inp-cbx" id="features-excellent" type="checkbox"
                                                        name="features" value="1Condition1" data-parent="condition" />
                                                    <label class="cbx" for="features-excellent">
                                                        <span>Excellent Condition</span>
                                                    </label>
                                                </div>
                                                <!-- Add all other Condition features -->
                                            </div>
                                        </div>

                                        <!-- Pool -->
                                        <div class="option-group">
                                            <div class="group-header">Pool</div>
                                            <div class="group-items">
                                                <div class="checkbox-wrapper-4">
                                                    <input class="inp-cbx" id="features-communal-pool" type="checkbox"
                                                        name="features" value="1Pool1" data-parent="pool" />
                                                    <label class="cbx" for="features-communal-pool">
                                                        <span>Communal Pool</span>
                                                    </label>
                                                </div>
                                                <!-- Add all other Pool features -->
                                            </div>
                                        </div>

                                        <!-- Climate Control -->
                                        <div class="option-group">
                                            <div class="group-header">Climate Control</div>
                                            <div class="group-items">
                                                <div class="checkbox-wrapper-4">
                                                    <input class="inp-cbx" id="features-ac" type="checkbox"
                                                        name="features" value="1Climate Control1"
                                                        data-parent="climate" />
                                                    <label class="cbx" for="features-ac">
                                                        <span>Air Conditioning</span>
                                                    </label>
                                                </div>
                                                <!-- Add all other Climate Control features -->
                                            </div>
                                        </div>

                                        <!-- Views -->
                                        <div class="option-group">
                                            <div class="group-header">Views</div>
                                            <div class="group-items">
                                                <div class="checkbox-wrapper-4">
                                                    <input class="inp-cbx" id="features-sea-views" type="checkbox"
                                                        name="features" value="1Views1" data-parent="views" />
                                                    <label class="cbx" for="features-sea-views">
                                                        <span>Sea Views</span>
                                                    </label>
                                                </div>
                                                <!-- Add all other Views features -->
                                            </div>
                                        </div>

                                        <!-- Features -->
                                        <div class="option-group">
                                            <div class="group-header">Additional Features</div>
                                            <div class="group-items">
                                                <div class="checkbox-wrapper-4">
                                                    <input class="inp-cbx" id="features-covered-terrace" type="checkbox"
                                                        name="features" value="1Features1" data-parent="features" />
                                                    <label class="cbx" for="features-covered-terrace">
                                                        <span>Covered Terrace</span>
                                                    </label>
                                                </div>
                                                <!-- Add all other Features -->
                                            </div>
                                        </div>

                                        <!-- Furniture -->
                                        <div class="option-group">
                                            <div class="group-header">Furniture</div>
                                            <div class="group-items">
                                                <div class="checkbox-wrapper-4">
                                                    <input class="inp-cbx" id="features-fully-furnished" type="checkbox"
                                                        name="features" value="1Furniture1" data-parent="furniture" />
                                                    <label class="cbx" for="features-fully-furnished">
                                                        <span>Fully Furnished</span>
                                                    </label>
                                                </div>
                                                <!-- Add all other Furniture features -->
                                            </div>
                                        </div>

                                        <!-- Kitchen -->
                                        <div class="option-group">
                                            <div class="group-header">Kitchen</div>
                                            <div class="group-items">
                                                <div class="checkbox-wrapper-4">
                                                    <input class="inp-cbx" id="features-fitted-kitchen" type="checkbox"
                                                        name="features" value="1Kitchen1" data-parent="kitchen" />
                                                    <label class="cbx" for="features-fitted-kitchen">
                                                        <span>Fully Fitted Kitchen</span>
                                                    </label>
                                                </div>
                                                <!-- Add all other Kitchen features -->
                                            </div>
                                        </div>

                                        <!-- Garden -->
                                        <div class="option-group">
                                            <div class="group-header">Garden</div>
                                            <div class="group-items">
                                                <div class="checkbox-wrapper-4">
                                                    <input class="inp-cbx" id="features-communal-garden" type="checkbox"
                                                        name="features" value="1Garden1" data-parent="garden" />
                                                    <label class="cbx" for="features-communal-garden">
                                                        <span>Communal Garden</span>
                                                    </label>
                                                </div>
                                                <!-- Add all other Garden features -->
                                            </div>
                                        </div>

                                        <!-- Security -->
                                        <div class="option-group">
                                            <div class="group-header">Security</div>
                                            <div class="group-items">
                                                <div class="checkbox-wrapper-4">
                                                    <input class="inp-cbx" id="features-gated" type="checkbox"
                                                        name="features" value="1Security1" data-parent="security" />
                                                    <label class="cbx" for="features-gated">
                                                        <span>Gated Complex</span>
                                                    </label>
                                                </div>
                                                <!-- Add all other Security features -->
                                            </div>
                                        </div>

                                        <!-- Parking -->
                                        <div class="option-group">
                                            <div class="group-header">Parking</div>
                                            <div class="group-items">
                                                <div class="checkbox-wrapper-4">
                                                    <input class="inp-cbx" id="features-underground" type="checkbox"
                                                        name="features" value="1Parking1" data-parent="parking" />
                                                    <label class="cbx" for="features-underground">
                                                        <span>Underground Parking</span>
                                                    </label>
                                                </div>
                                                <!-- Add all other Parking features -->
                                            </div>
                                        </div>

                                        <!-- Utilities -->
                                        <div class="option-group">
                                            <div class="group-header">Utilities</div>
                                            <div class="group-items">
                                                <div class="checkbox-wrapper-4">
                                                    <input class="inp-cbx" id="features-electricity" type="checkbox"
                                                        name="features" value="1Utilities1" data-parent="utilities" />
                                                    <label class="cbx" for="features-electricity">
                                                        <span>Electricity</span>
                                                    </label>
                                                </div>
                                                <!-- Add all other Utilities features -->
                                            </div>
                                        </div>

                                        <!-- Category -->
                                        <div class="option-group">
                                            <div class="group-header">Category</div>
                                            <div class="group-items">
                                                <div class="checkbox-wrapper-4">
                                                    <input class="inp-cbx" id="features-bargain" type="checkbox"
                                                        name="features" value="1Category1" data-parent="category" />
                                                    <label class="cbx" for="features-bargain">
                                                        <span>Bargain</span>
                                                    </label>
                                                </div>
                                                <!-- Add all other Category features -->
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Min Built Size -->
                        <div class="form-group">
                            <div class="custom-select" data-filter="min-built">
                                <div class="select-header">
                                    <span class="selected-text">Choose size</span>
                                    <span class="select-arrow">
                                        <svg class="arrow-svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                                            xmlns="http://www.w3.org/2000/svg">
                                            <path d="M7 14.5l5-5 5 5" stroke="currentColor" stroke-width="1.5"
                                                stroke-linecap="round" stroke-linejoin="round"></path>
                                        </svg>
                                    </span>
                                </div>
                                <div class="select-dropdown">
                                    <div class="search-box">
                                        <input type="text" placeholder="Search size...">
                                    </div>
                                    <hr class="select-divider">
                                    <div class="options-container">
                                        <div class="option-group">
                                            <div class="group-header">
                                                <div class="checkbox-wrapper-4">
                                                    <input class="inp-cbx" id="min-built-any" type="checkbox"
                                                        name="min-built" value="any" />
                                                    <label class="cbx" for="min-built-any">
                                                        <span>Any Size</span>
                                                    </label>
                                                </div>
                                            </div>
                                            <div class="group-items">
                                                <div class="checkbox-wrapper-4">
                                                    <input class="inp-cbx" id="min-built-50" type="checkbox"
                                                        name="min-built" value="50" data-parent="any" />
                                                    <label class="cbx" for="min-built-50">
                                                        <span>50+ m²</span>
                                                    </label>
                                                </div>
                                                <div class="checkbox-wrapper-4">
                                                    <input class="inp-cbx" id="min-built-100" type="checkbox"
                                                        name="min-built" value="100" data-parent="any" />
                                                    <label class="cbx" for="min-built-100">
                                                        <span>100+ m²</span>
                                                    </label>
                                                </div>
                                                <div class="checkbox-wrapper-4">
                                                    <input class="inp-cbx" id="min-built-150" type="checkbox"
                                                        name="min-built" value="150" data-parent="any" />
                                                    <label class="cbx" for="min-built-150">
                                                        <span>150+ m²</span>
                                                    </label>
                                                </div>
                                                <div class="checkbox-wrapper-4">
                                                    <input class="inp-cbx" id="min-built-200" type="checkbox"
                                                        name="min-built" value="200" data-parent="any" />
                                                    <label class="cbx" for="min-built-200">
                                                        <span>200+ m²</span>
                                                    </label>
                                                </div>
                                                <div class="checkbox-wrapper-4">
                                                    <input class="inp-cbx" id="min-built-300" type="checkbox"
                                                        name="min-built" value="300" data-parent="any" />
                                                    <label class="cbx" for="min-built-300">
                                                        <span>300+ m²</span>
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Price To -->
                        <div class="custom-select" data-filter="max-price">
                            <div class="select-header">
                                <span class="selected-text">Price Max</span>
                                <span class="select-arrow">
                                    <svg class="arrow-svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path d="M7 14.5l5-5 5 5" stroke="currentColor" stroke-width="1.5"
                                            stroke-linecap="round" stroke-linejoin="round"></path>
                                    </svg>
                                </span>
                            </div>
                            <div class="select-dropdown">
                                <div class="search-box">
                                    <input type="text" placeholder="Search price to...">
                                </div>
                                <hr class="select-divider">
                                <div class="options-container">
                                    <div class="option-group">
                                        <div class="group-header">
                                            <div class="checkbox-wrapper-4">
                                                <input class="inp-cbx" id="max-price-any" type="checkbox"
                                                    name="max-price" value="any" />
                                                <label class="cbx" for="max-price-any">
                                                    <span>Any Price</span>
                                                </label>
                                            </div>
                                        </div>
                                        <div class="group-items">
                                            <div class="checkbox-wrapper-4">
                                                <input class="inp-cbx" id="max-price-250000" type="checkbox"
                                                    name="max-price" value="250000" data-parent="any" />
                                                <label class="cbx" for="max-price-250000">
                                                    <span>Up to €250,000</span>
                                                </label>
                                            </div>
                                            <div class="checkbox-wrapper-4">
                                                <input class="inp-cbx" id="max-price-500000" type="checkbox"
                                                    name="max-price" value="500000" data-parent="any" />
                                                <label class="cbx" for="max-price-500000">
                                                    <span>Up to €500,000</span>
                                                </label>
                                            </div>
                                            <div class="checkbox-wrapper-4">
                                                <input class="inp-cbx" id="max-price-750000" type="checkbox"
                                                    name="max-price" value="750000" data-parent="any" />
                                                <label class="cbx" for="max-price-750000">
                                                    <span>Up to €750,000</span>
                                                </label>
                                            </div>
                                            <div class="checkbox-wrapper-4">
                                                <input class="inp-cbx" id="max-price-1000000" type="checkbox"
                                                    name="max-price" value="1000000" data-parent="any" />
                                                <label class="cbx" for="max-price-1000000">
                                                    <span>Up to €1,000,000</span>
                                                </label>
                                            </div>
                                            <div class="checkbox-wrapper-4">
                                                <input class="inp-cbx" id="max-price-2000000" type="checkbox"
                                                    name="max-price" value="2000000" data-parent="any" />
                                                <label class="cbx" for="max-price-2000000">
                                                    <span>Up to €2,000,000</span>
                                                </label>
                                            </div>
                                            <div class="checkbox-wrapper-4">
                                                <input class="inp-cbx" id="max-price-5000000" type="checkbox"
                                                    name="max-price" value="5000000" data-parent="any" />
                                                <label class="cbx" for="max-price-5000000">
                                                    <span>Up to €5,000,000</span>
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Sort By -->
                        <div class="form-group">
                            <div class="custom-select" data-filter="sort">
                                <div class="select-header">
                                    <span class="selected-text">Sort</span>
                                    <span class="select-arrow">
                                        <svg class="arrow-svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                                            xmlns="http://www.w3.org/2000/svg">
                                            <path d="M7 14.5l5-5 5 5" stroke="currentColor" stroke-width="1.5"
                                                stroke-linecap="round" stroke-linejoin="round"></path>
                                        </svg>
                                    </span>
                                </div>
                                <div class="select-dropdown">
                                    <div class="search-box">
                                        <input type="text" placeholder="Search sorting...">
                                    </div>
                                    <hr class="select-divider">
                                    <div class="options-container">
                                        <div class="option-group">
                                            <div class="group-header">
                                                <div class="checkbox-wrapper-4">
                                                    <input class="inp-cbx" id="sort-default" type="checkbox" name="sort"
                                                        value="default" />
                                                    <label class="cbx" for="sort-default">
                                                        <span>Default</span>
                                                    </label>
                                                </div>
                                            </div>
                                            <div class="group-items">
                                                <div class="checkbox-wrapper-4">
                                                    <input class="inp-cbx" id="sort-price-asc" type="checkbox"
                                                        name="sort" value="price-asc" data-parent="default" />
                                                    <label class="cbx" for="sort-price-asc">
                                                        <span>Price: Low to High</span>
                                                    </label>
                                                </div>
                                                <div class="checkbox-wrapper-4">
                                                    <input class="inp-cbx" id="sort-price-desc" type="checkbox"
                                                        name="sort" value="price-desc" data-parent="default" />
                                                    <label class="cbx" for="sort-price-desc">
                                                        <span>Price: High to Low</span>
                                                    </label>
                                                </div>
                                                <div class="checkbox-wrapper-4">
                                                    <input class="inp-cbx" id="sort-date-desc" type="checkbox"
                                                        name="sort" value="date-desc" data-parent="default" />
                                                    <label class="cbx" for="sort-date-desc">
                                                        <span>Newest First</span>
                                                    </label>
                                                </div>
                                                <div class="checkbox-wrapper-4">
                                                    <input class="inp-cbx" id="sort-size-desc" type="checkbox"
                                                        name="sort" value="size-desc" data-parent="default" />
                                                    <label class="cbx" for="sort-size-desc">
                                                        <span>Size: Largest First</span>
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="clear-filters-row">
                            <button type="button" class="clear-all-filters">
                                <span>Clear All Selections</span>
                            </button>
                        </div>
                    </div>
                </div>


            </form>
        </div>
        <p class="results-count">Showing <span id="results-count">0</span> properties</p>

        <!-- Map and Properties Section -->
        <div class="property-search-map-container">
            <div class="property-search-layout">
                <div class="property-list-container">
                    <div id="property-results-heading" class="property-results-heading">
                    </div>
                    <div id="property-list" class="property-list"></div>
                    <div id="pagination" class="pagination-container"></div>
                </div>
                <div class="map-container">
                    <div id="map" class="property-search-map"></div>
                    <div id="loading-indicator" class="loading-indicator">
                        <div class="loader-container">
                            <div class="loader-spinner"></div>
                            <div class="loader-text">Loading Properties</div>
                            <div class="loader-subtext">Please wait while we fetch the latest listings...</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Call to Action Section -->
        <div class="cta-section">
            <div class="cta-content">
                <h2 class="cta-heading">Can't find what you're looking for?</h2>
                <p class="cta-description">We have properties in our private collection that are not listed online, as
                    per owners' request.&nbsp;<br>Send us a message if you need some help with finding the right
                    property for you.</p>
                <a class="elementor-button elementor-button-link elementor-size-sm cta-button" href="/contact">
                    <span class="elementor-button-content-wrapper">
                        <span class="elementor-button-text">Get In Touch</span>
                    </span>
                </a>
            </div>
        </div>
    </div>

    <!-- Main Property Search Script -->
    <script type="module" src="<?php echo get_template_directory_uri(); ?>/page-templates/property-map-search.js?v=<?php echo time(); ?>"></script>

</body>

</html>