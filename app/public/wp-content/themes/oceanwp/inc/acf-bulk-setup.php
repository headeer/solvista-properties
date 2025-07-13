<?php
/**
 * Bulk ACF Field Creation for Manual Properties
 * Based on resales-online form structure
 */

if (!defined('ABSPATH')) {
    exit;
}

// Test if file is loaded - this should show immediately
add_action('wp_head', function() {
    echo '<!-- ACF Bulk Setup file loaded successfully -->';
});

/**
 * Create all ACF field groups for manual properties
 * Call this function once to set up all fields
 */
function create_manual_property_acf_fields() {
    // Add debugging
    error_log('=== ACF Pro Field Creation Started ===');
    
    if (!function_exists('acf_add_local_field_group')) {
        error_log('ACF function not available');
        return;
    }
    
    error_log('ACF Pro function available, creating unified tabbed field group...');

    // Create single unified tabbed field group instead of separate ones
    create_unified_property_field_group();
    
    error_log('=== ACF Pro Tabbed Field Creation Completed ===');
    
    // Add admin notice to confirm creation
    add_action('admin_notices', function() {
        echo '<div class="notice notice-success is-dismissible"><p><strong>ACF Pro Setup:</strong> Unified tabbed field group created successfully! 🎉</p></div>';
    });
}

/**
 * Create unified tabbed field group for all property fields
 */
function create_unified_property_field_group() {
    acf_add_local_field_group([
        'key' => 'group_property_unified',
        'title' => 'Property Information',
        'fields' => [
            // Details Tab
            [
                'key' => 'field_tab_details',
                'label' => 'Property Details',
                'name' => '',
                'type' => 'tab',
                'placement' => 'top',
                'endpoint' => 0,
            ],
            // Country
            [
                'key' => 'field_country',
                'label' => 'Country',
                'name' => 'country',
                'type' => 'select',
                'required' => 0,
                'choices' => ['Spain' => 'Spain'],
                'default_value' => ''
            ],
            // Province
            [
                'key' => 'field_province',
                'label' => 'Province',
                'name' => 'province',
                'type' => 'select',
                'required' => 0,
                'choices' => [
                    'Málaga' => 'Málaga',
                    'Alicante' => 'Alicante',
                    'Barcelona' => 'Barcelona',
                    'Madrid' => 'Madrid',
                    'Valencia' => 'Valencia',
                    'Sevilla' => 'Sevilla',
                    'Granada' => 'Granada',
                    'Cádiz' => 'Cádiz',
                    'Huelva' => 'Huelva',
                    'Córdoba' => 'Córdoba',
                    'Jaén' => 'Jaén',
                    'Almería' => 'Almería',
                    'Murcia' => 'Murcia',
                    'Baleares' => 'Baleares',
                    'Las Palmas' => 'Las Palmas',
                    'Santa Cruz de Tenerife' => 'Santa Cruz de Tenerife',
                    'Asturias' => 'Asturias',
                    'Cantabria' => 'Cantabria',
                    'Vizcaya' => 'Vizcaya',
                    'Guipúzcoa' => 'Guipúzcoa',
                    'Álava' => 'Álava',
                    'Navarra' => 'Navarra',
                    'La Rioja' => 'La Rioja',
                    'Huesca' => 'Huesca',
                    'Zaragoza' => 'Zaragoza',
                    'Teruel' => 'Teruel',
                    'Lérida' => 'Lérida',
                    'Gerona' => 'Gerona',
                    'Tarragona' => 'Tarragona',
                    'Castellón' => 'Castellón',
                    'Cuenca' => 'Cuenca',
                    'Guadalajara' => 'Guadalajara',
                    'Toledo' => 'Toledo',
                    'Ciudad Real' => 'Ciudad Real',
                    'Albacete' => 'Albacete',
                    'Badajoz' => 'Badajoz',
                    'Cáceres' => 'Cáceres',
                    'Salamanca' => 'Salamanca',
                    'Ávila' => 'Ávila',
                    'Segovia' => 'Segovia',
                    'Soria' => 'Soria',
                    'Burgos' => 'Burgos',
                    'Palencia' => 'Palencia',
                    'Valladolid' => 'Valladolid',
                    'León' => 'León',
                    'Zamora' => 'Zamora',
                    'Lugo' => 'Lugo',
                    'Orense' => 'Orense',
                    'Pontevedra' => 'Pontevedra',
                    'La Coruña' => 'La Coruña',
                    'Asturias' => 'Asturias',
                    'Cantabria' => 'Cantabria',
                    'Vizcaya' => 'Vizcaya',
                    'Guipúzcoa' => 'Guipúzcoa',
                    'Álava' => 'Álava',
                    'Navarra' => 'Navarra',
                    'La Rioja' => 'La Rioja',
                    'Huesca' => 'Huesca',
                    'Zaragoza' => 'Zaragoza',
                    'Teruel' => 'Teruel',
                    'Lérida' => 'Lérida',
                    'Gerona' => 'Gerona',
                    'Tarragona' => 'Tarragona',
                    'Castellón' => 'Castellón',
                    'Cuenca' => 'Cuenca',
                    'Guadalajara' => 'Guadalajara',
                    'Toledo' => 'Toledo',
                    'Ciudad Real' => 'Ciudad Real',
                    'Albacete' => 'Albacete',
                    'Badajoz' => 'Badajoz',
                    'Cáceres' => 'Cáceres',
                    'Salamanca' => 'Salamanca',
                    'Ávila' => 'Ávila',
                    'Segovia' => 'Segovia',
                    'Soria' => 'Soria',
                    'Burgos' => 'Burgos',
                    'Palencia' => 'Palencia',
                    'Valladolid' => 'Valladolid',
                    'León' => 'León',
                    'Zamora' => 'Zamora',
                    'Lugo' => 'Lugo',
                    'Orense' => 'Orense',
                    'Pontevedra' => 'Pontevedra',
                    'La Coruña' => 'La Coruña'
                ]
            ],
            // Location  
            [
                'key' => 'field_location',
                'label' => 'Location',
                'name' => 'location',
                'type' => 'select',
                'required' => 0,
                'choices' => [
                    '26 de Febrero' => '26 de Febrero',
                    '503 Viviendas' => '503 Viviendas',
                    'Alameda' => 'Alameda',
                    'Alaska' => 'Alaska',
                    'Alcaucín' => 'Alcaucín',
                    'Alfarnate' => 'Alfarnate',
                    'Alfarnatejo' => 'Alfarnatejo',
                    'Algarrobo' => 'Algarrobo',
                    'Algatocin' => 'Algatocin',
                    'Algorrobo Costa' => 'Algorrobo Costa',
                    'Alhaurín de la Torre' => 'Alhaurín de la Torre',
                    'Alhaurín el Grande' => 'Alhaurín el Grande',
                    'Alhaurin Golf' => 'Alhaurin Golf',
                    'Almachar' => 'Almachar',
                    'Almargen' => 'Almargen',
                    'Almayate' => 'Almayate',
                    'Almayate Alto' => 'Almayate Alto',
                    'Almogía' => 'Almogía',
                    'Almudena' => 'Almudena',
                    'Aloha' => 'Aloha',
                    'Alora' => 'Alora',
                    'Alozaina' => 'Alozaina',
                    'Alpandeire' => 'Alpandeire',
                    'Altos de los Monteros' => 'Altos de los Monteros',
                    'Amoníaco' => 'Amoníaco',
                    'Antequera' => 'Antequera',
                    'Árchez' => 'Árchez',
                    'Archidona' => 'Archidona',
                    'Ardales' => 'Ardales',
                    'Arenas' => 'Arenas',
                    'Arriate' => 'Arriate',
                    'Arroyo de la Miel' => 'Arroyo de la Miel',
                    'Arroyo de los Ángeles' => 'Arroyo de los Ángeles',
                    'Artola' => 'Artola',
                    'Atajate' => 'Atajate',
                    'Atalaya' => 'Atalaya',
                    'Atalayas' => 'Atalayas',
                    'Azafranes' => 'Azafranes',
                    'Bahía de Marbella' => 'Bahía de Marbella',
                    'Bailen Miraflores' => 'Bailen Miraflores',
                    'Bajondillo' => 'Bajondillo',
                    'Baños de Vilo' => 'Baños de Vilo',
                    'Bel Air' => 'Bel Air',
                    'Benadalid' => 'Benadalid',
                    'Benagalbon' => 'Benagalbon',
                    'Benahavís' => 'Benahavís',
                    'Benajarafe' => 'Benajarafe',
                    'Benalauría' => 'Benalauría',
                    'Benalmadena' => 'Benalmadena',
                    'Benalmadena Costa' => 'Benalmadena Costa',
                    'Benalmadena Pueblo' => 'Benalmadena Pueblo',
                    'Benamara' => 'Benamara',
                    'Benamargosa' => 'Benamargosa',
                    'Benamocarra' => 'Benamocarra',
                    'Benaoján' => 'Benaoján',
                    'Benarrabá' => 'Benarrabá',
                    'Benavista' => 'Benavista',
                    'Bobadilla' => 'Bobadilla',
                    'Cabopino' => 'Cabopino',
                    'Cabrillas' => 'Cabrillas',
                    'Cajiz' => 'Cajiz',
                    'Cala del Moral' => 'Cala del Moral',
                    'Calahonda' => 'Calahonda',
                    'Calanova Golf' => 'Calanova Golf',
                    'Caleta de Vélez' => 'Caleta de Vélez',
                    'Calypso' => 'Calypso',
                    'Campanillas' => 'Campanillas',
                    'Campillos' => 'Campillos',
                    'Campo Mijas' => 'Campo Mijas',
                    'Cancelada' => 'Cancelada',
                    'Cañete la Real' => 'Cañete la Real',
                    'Canillas de Aceituno' => 'Canillas de Aceituno',
                    'Canillas de Albaida' => 'Canillas de Albaida',
                    'Capuchinos' => 'Capuchinos',
                    'Carib Playa' => 'Carib Playa',
                    'Carranque' => 'Carranque',
                    'Carraspite' => 'Carraspite',
                    'Carratraca' => 'Carratraca',
                    'Cartajima' => 'Cartajima',
                    'Cártama' => 'Cártama',
                    'Carvajal' => 'Carvajal',
                    'Casabermeja' => 'Casabermeja',
                    'Casarabonela' => 'Casarabonela',
                    'Casares' => 'Casares',
                    'Casares Playa' => 'Casares Playa',
                    'Casares Pueblo' => 'Casares Pueblo',
                    'Castañetas' => 'Castañetas',
                    'Castillo Bajo' => 'Castillo Bajo',
                    'Centro de Transporte de Mercancías' => 'Centro de Transporte de Mercancías',
                    'Centro Histórico' => 'Centro Histórico',
                    'Cerrado de Calderón' => 'Cerrado de Calderón',
                    'Cerros del Aguila' => 'Cerros del Aguila',
                    'Chilches' => 'Chilches',
                    'Churriana' => 'Churriana',
                    'Ciudad Jardín' => 'Ciudad Jardín',
                    'Coín' => 'Coín',
                    'Colmenar' => 'Colmenar',
                    'Colmenarejo' => 'Colmenarejo',
                    'Comares' => 'Comares',
                    'Cómpeta' => 'Cómpeta',
                    'Conde de Ureña' => 'Conde de Ureña',
                    'Cortes de la Frontera' => 'Cortes de la Frontera',
                    'Cortijo Bazán' => 'Cortijo Bazán',
                    'Cortijo Blanco' => 'Cortijo Blanco',
                    'Cortijo de Maza' => 'Cortijo de Maza',
                    'Corumbela' => 'Corumbela',
                    'Costabella' => 'Costabella',
                    'Costalita' => 'Costalita',
                    'Cruz del Humilladero' => 'Cruz del Humilladero',
                    'Cuevas Bajas' => 'Cuevas Bajas',
                    'Cuevas De San Marcos' => 'Cuevas De San Marcos',
                    'Cuevas del Becerro' => 'Cuevas del Becerro',
                    'Cútar' => 'Cútar',
                    'Daimalos' => 'Daimalos',
                    'Diana Park' => 'Diana Park',
                    'Doña Julia' => 'Doña Julia',
                    'Dos Hermanas' => 'Dos Hermanas',
                    'El Acebuchal' => 'El Acebuchal',
                    'El Ángel' => 'El Ángel',
                    'El Atabal' => 'El Atabal',
                    'El Borge' => 'El Borge',
                    'El Brillante' => 'El Brillante',
                    'El Bulto' => 'El Bulto',
                    'El Burgo' => 'El Burgo',
                    'El Calvario' => 'El Calvario',
                    'El Candado' => 'El Candado',
                    'El Chaparral' => 'El Chaparral',
                    'El Chorro' => 'El Chorro',
                    'El Colmenar' => 'El Colmenar',
                    'El Cónsul' => 'El Cónsul',
                    'El Cortijuelo' => 'El Cortijuelo',
                    'El Coto' => 'El Coto',
                    'El Ejido' => 'El Ejido',
                    'El Faro' => 'El Faro',
                    'El Higueral' => 'El Higueral',
                    'El Hornillo' => 'El Hornillo',
                    'El Limonero' => 'El Limonero',
                    'El Madroñal' => 'El Madroñal',
                    'El Molinillo' => 'El Molinillo',
                    'El Molino' => 'El Molino',
                    'El Morche' => 'El Morche',
                    'El Olivar' => 'El Olivar',
                    'El Padron' => 'El Padron',
                    'El Palo' => 'El Palo',
                    'El Paraiso' => 'El Paraiso',
                    'El Pinillo' => 'El Pinillo',
                    'El Pizarrillo' => 'El Pizarrillo',
                    'El Prado' => 'El Prado',
                    'El Presidente' => 'El Presidente',
                    'El Romeral' => 'El Romeral',
                    'El Rosario' => 'El Rosario',
                    'El Tarajal' => 'El Tarajal',
                    'El Tejar' => 'El Tejar',
                    'El Tomillar' => 'El Tomillar',
                    'El Torcal' => 'El Torcal',
                    'El Trapiche' => 'El Trapiche',
                    'Elviria' => 'Elviria',
                    'Ensanche Centro' => 'Ensanche Centro',
                    'Entrerrios' => 'Entrerrios',
                    'Estación Archidona' => 'Estación Archidona',
                    'Estación de Campanillas' => 'Estación de Campanillas',
                    'Estacion de Cartama' => 'Estacion de Cartama',
                    'Estación de Gaucin' => 'Estación de Gaucin',
                    'Estepona' => 'Estepona',
                    'Faraján' => 'Faraján',
                    'Finca El Pato' => 'Finca El Pato',
                    'Finca Monsalvez' => 'Finca Monsalvez',
                    'Florisol' => 'Florisol',
                    'Frigiliana' => 'Frigiliana',
                    'Frontones' => 'Frontones',
                    'Fuengirola' => 'Fuengirola',
                    'Fuente Alegre' => 'Fuente Alegre',
                    'Fuente de Piedra' => 'Fuente de Piedra',
                    'Gaucín' => 'Gaucín',
                    'Genalguacil' => 'Genalguacil',
                    'Gibralfaro' => 'Gibralfaro',
                    'Gibralgalia' => 'Gibralgalia',
                    'Girón' => 'Girón',
                    'Gobantes' => 'Gobantes',
                    'Guadalmar' => 'Guadalmar',
                    'Guadalmina Alta' => 'Guadalmina Alta',
                    'Guadalmina Baja' => 'Guadalmina Baja',
                    'Guadalsol' => 'Guadalsol',
                    'Guaro' => 'Guaro',
                    'Hacienda Bizcochero' => 'Hacienda Bizcochero',
                    'Hacienda del Sol' => 'Hacienda del Sol',
                    'Hacienda Las Chapas' => 'Hacienda Las Chapas',
                    'Hacienda Paredes' => 'Hacienda Paredes',
                    'Haza Cuevas' => 'Haza Cuevas',
                    'Higueron' => 'Higueron',
                    'Huelin' => 'Huelin',
                    'Huerta La Palma' => 'Huerta La Palma',
                    'Huerta Nueva' => 'Huerta Nueva',
                    'Huertas Altas' => 'Huertas Altas',
                    'Huertas Bajas' => 'Huertas Bajas',
                    'Huertecilla Mañas' => 'Huertecilla Mañas',
                    'Huit' => 'Huit',
                    'Humilladero' => 'Humilladero',
                    'Igualeja' => 'Igualeja',
                    'Industrial Intelhorce' => 'Industrial Intelhorce',
                    'Industrial Pilar del Prado' => 'Industrial Pilar del Prado',
                    'Istán' => 'Istán',
                    'Iznate' => 'Iznate',
                    'Jardín de Málaga' => 'Jardín de Málaga',
                    'Jimera de Líbar' => 'Jimera de Líbar',
                    'Jubrique' => 'Jubrique',
                    'Júzcar' => 'Júzcar',
                    'La Alcubilla' => 'La Alcubilla',
                    'La Atalaya' => 'La Atalaya',
                    'La Azucarera' => 'La Azucarera',
                    'La Barriguilla' => 'La Barriguilla',
                    'La Cala' => 'La Cala',
                    'La Cala de Mijas' => 'La Cala de Mijas',
                    'La Cala del Moral' => 'La Cala del Moral',
                    'La Cala Golf' => 'La Cala Golf',
                    'La Cala Hills' => 'La Cala Hills',
                    'La Caleta' => 'La Caleta',
                    'La Campana' => 'La Campana',
                    'La Capellania' => 'La Capellania',
                    'La Carihuela' => 'La Carihuela',
                    'La Colina' => 'La Colina',
                    'La Concha de Malaga' => 'La Concha de Malaga',
                    'La Duquesa' => 'La Duquesa',
                    'La Estación' => 'La Estación',
                    'La Fábrica' => 'La Fábrica',
                    'La Florida' => 'La Florida',
                    'La Goleta' => 'La Goleta',
                    'La Heredia' => 'La Heredia',
                    'La Joya' => 'La Joya',
                    'La Leala' => 'La Leala',
                    'La Luz' => 'La Luz',
                    'La Mairena' => 'La Mairena',
                    'La Merced' => 'La Merced',
                    'La Noria' => 'La Noria',
                    'La Palma' => 'La Palma',
                    'La Palmilla' => 'La Palmilla',
                    'La Parrilla' => 'La Parrilla',
                    'La Paz' => 'La Paz',
                    'La Princesa' => 'La Princesa',
                    'La Quinta' => 'La Quinta',
                    'La Roca' => 'La Roca',
                    'La Rosaleda' => 'La Rosaleda',
                    'La Trinidad' => 'La Trinidad',
                    'La Victoria' => 'La Victoria',
                    'La Viñuela' => 'La Viñuela',
                    'La Zagaleta' => 'La Zagaleta',
                    'Lagos' => 'Lagos',
                    'Las Brisas' => 'Las Brisas',
                    'Las Casillas' => 'Las Casillas',
                    'Las Chapas' => 'Las Chapas',
                    'Las Delicias' => 'Las Delicias',
                    'Las Flores' => 'Las Flores',
                    'Las Lagunas' => 'Las Lagunas',
                    'Las Manseras' => 'Las Manseras',
                    'Las Virreinas' => 'Las Virreinas',
                    'Las Zorrillas' => 'Las Zorrillas',
                    'Lauro Golf' => 'Lauro Golf',
                    'Limonar' => 'Limonar',
                    'Loma del Campo' => 'Loma del Campo',
                    'Los Alamos' => 'Los Alamos',
                    'Los Almendros' => 'Los Almendros',
                    'Los Almendros - Puerto de la Torre' => 'Los Almendros - Puerto de la Torre',
                    'Los Arqueros' => 'Los Arqueros',
                    'Los Asperones 2' => 'Los Asperones 2',
                    'Los Boliches' => 'Los Boliches',
                    'Los Casinis' => 'Los Casinis',
                    'Los Castillejos' => 'Los Castillejos',
                    'Los Chopos' => 'Los Chopos',
                    'Los Cipreses' => 'Los Cipreses',
                    'Los Flamingos' => 'Los Flamingos',
                    'Los Guindos' => 'Los Guindos',
                    'Los Monteros' => 'Los Monteros',
                    'Los Morales' => 'Los Morales',
                    'Los Pacos' => 'Los Pacos',
                    'Los Pérez' => 'Los Pérez',
                    'Los Prados' => 'Los Prados',
                    'Los Puertas' => 'Los Puertas',
                    'Los Romanes' => 'Los Romanes',
                    'Los Tilos' => 'Los Tilos',
                    'Los Vados' => 'Los Vados',
                    'Los Valverde' => 'Los Valverde',
                    'Macharaviaya' => 'Macharaviaya',
                    'Mainake' => 'Mainake',
                    'Málaga' => 'Málaga',
                    'Málaga Centro' => 'Málaga Centro',
                    'Málaga Este' => 'Málaga Este',
                    'Malagueta' => 'Malagueta',
                    'Mangas Verdes' => 'Mangas Verdes',
                    'Manilva' => 'Manilva',
                    'Maqueda' => 'Maqueda',
                    'Marbella' => 'Marbella',
                    'Marbesa' => 'Marbesa',
                    'Maro' => 'Maro',
                    'Martiricos' => 'Martiricos',
                    'Mayorazgo' => 'Mayorazgo',
                    'Mercamálaga' => 'Mercamálaga',
                    'Mezquitilla' => 'Mezquitilla',
                    'Mijas' => 'Mijas',
                    'Mijas Costa' => 'Mijas Costa',
                    'Mijas Golf' => 'Mijas Golf',
                    'Miraflores' => 'Miraflores',
                    'Miranda' => 'Miranda',
                    'Moclinejo' => 'Moclinejo',
                    'Mollina' => 'Mollina',
                    'Monda' => 'Monda',
                    'Mondrón' => 'Mondrón',
                    'Monte Azul' => 'Monte Azul',
                    'Monte Halcones' => 'Monte Halcones',
                    'Monte Sancha' => 'Monte Sancha',
                    'Montefrío' => 'Montefrío',
                    'Montejaque' => 'Montejaque',
                    'Montemar' => 'Montemar',
                    'Montes de Málaga' => 'Montes de Málaga',
                    'Morlaco' => 'Morlaco',
                    'Nagüeles' => 'Nagüeles',
                    'Nerja' => 'Nerja',
                    'New Golden Mile' => 'New Golden Mile',
                    'Nueva Andalucía' => 'Nueva Andalucía',
                    'Nuevo San Andrés' => 'Nuevo San Andrés',
                    'Ojén' => 'Ojén',
                    'Olias' => 'Olias',
                    'Oliveros' => 'Oliveros',
                    'Olletas' => 'Olletas',
                    'Pacífico' => 'Pacífico',
                    'Parauta' => 'Parauta',
                    'Parque Cementerio' => 'Parque Cementerio',
                    'Parque Clavero' => 'Parque Clavero',
                    'Parque del Guadalhorce' => 'Parque del Guadalhorce',
                    'Parque Industrial Trévenez' => 'Parque Industrial Trévenez',
                    'Parque Las Virreinas' => 'Parque Las Virreinas',
                    'Parque Mediterráneo' => 'Parque Mediterráneo',
                    'Parque Norte' => 'Parque Norte',
                    'Parque Tecnológico' => 'Parque Tecnológico',
                    'Paseo Marítimo Oeste' => 'Paseo Marítimo Oeste',
                    'Pedregalejo' => 'Pedregalejo',
                    'Peñarrubia' => 'Peñarrubia',
                    'Perchel Norte' => 'Perchel Norte',
                    'Perchel Sur' => 'Perchel Sur',
                    'Periana' => 'Periana',
                    'Pilar del Prado' => 'Pilar del Prado',
                    'Pinares de San Antón' => 'Pinares de San Antón',
                    'Pizarra' => 'Pizarra',
                    'Playamar' => 'Playamar',
                    'Pol. Crta. De Cártama' => 'Pol. Crta. De Cártama',
                    'Polígono Industrial Guadalhorce' => 'Polígono Industrial Guadalhorce',
                    'Polígono Industrial La Huertecilla' => 'Polígono Industrial La Huertecilla',
                    'Poligono Industrial Ordoñez' => 'Poligono Industrial Ordoñez',
                    'Polígonos' => 'Polígonos',
                    'Portada Alta' => 'Portada Alta',
                    'Puente don Manuel' => 'Puente don Manuel',
                    'Puerta Blanca' => 'Puerta Blanca',
                    'Puerto Banús' => 'Puerto Banús',
                    'Puerto de Cabopino' => 'Puerto de Cabopino',
                    'Puerto de la Torre' => 'Puerto de la Torre',
                    'Puertosol' => 'Puertosol',
                    'Pujerra' => 'Pujerra',
                    'Punta Chullera' => 'Punta Chullera',
                    'Real Alto' => 'Real Alto',
                    'Real Bajo' => 'Real Bajo',
                    'Recinto Ferial' => 'Recinto Ferial',
                    'Reserva de Marbella' => 'Reserva de Marbella',
                    'Rincón de la Victoria' => 'Rincón de la Victoria',
                    'Rincona' => 'Rincona',
                    'Río de la Miel' => 'Río de la Miel',
                    'Río Real' => 'Río Real',
                    'Riogordo' => 'Riogordo',
                    'Riviera del Sol' => 'Riviera del Sol',
                    'Ronda' => 'Ronda',
                    'Roquero' => 'Roquero',
                    'Salares' => 'Salares',
                    'San Alberto' => 'San Alberto',
                    'San Carlos Condote' => 'San Carlos Condote',
                    'San Felipe Neri' => 'San Felipe Neri',
                    'San Francisco' => 'San Francisco',
                    'San Luis de Sabinillas' => 'San Luis de Sabinillas',
                    'San Pedro de Alcántara' => 'San Pedro de Alcántara',
                    'San Rafael' => 'San Rafael',
                    'Santa Águeda' => 'Santa Águeda',
                    'Santa Clara' => 'Santa Clara',
                    'Santa Cristina' => 'Santa Cristina',
                    'Santa Fe de los Boliches' => 'Santa Fe de los Boliches',
                    'Santa Paula' => 'Santa Paula',
                    'Santa Rosalía' => 'Santa Rosalía',
                    'Santa Siabel' => 'Santa Siabel',
                    'Sayalonga' => 'Sayalonga',
                    'Sedella' => 'Sedella',
                    'Segovia' => 'Segovia',
                    'Selwo' => 'Selwo',
                    'Serrato' => 'Serrato',
                    'Sierra Blanca' => 'Sierra Blanca',
                    'Sierra Blanquilla' => 'Sierra Blanquilla',
                    'Sierra de Yeguas' => 'Sierra de Yeguas',
                    'Sierrezuela' => 'Sierrezuela',
                    'Soho' => 'Soho',
                    'Suárez' => 'Suárez',
                    'Tabacalera' => 'Tabacalera',
                    'Teatinos' => 'Teatinos',
                    'Teba' => 'Teba',
                    'The Golden Mile' => 'The Golden Mile',
                    'Tolox' => 'Tolox',
                    'Toril' => 'Toril',
                    'Torre de Benagalbón' => 'Torre de Benagalbón',
                    'Torre del Mar' => 'Torre del Mar',
                    'Torre del Río' => 'Torre del Río',
                    'Torre Real' => 'Torre Real',
                    'Torreblanca' => 'Torreblanca',
                    'Torremar' => 'Torremar',
                    'Torremolinos' => 'Torremolinos',
                    'Torremolinos Centro' => 'Torremolinos Centro',
                    'Torremuelle' => 'Torremuelle',
                    'Torrenueva' => 'Torrenueva',
                    'Torrequebrada' => 'Torrequebrada',
                    'Torrox' => 'Torrox',
                    'Torrox Costa' => 'Torrox Costa',
                    'Totalán' => 'Totalán',
                    'Trapiche' => 'Trapiche',
                    'Triana' => 'Triana',
                    'Valdés' => 'Valdés',
                    'Valle de Abdalajis' => 'Valle de Abdalajis',
                    'Valle del Sol' => 'Valle del Sol',
                    'Valle Romano' => 'Valle Romano',
                    'Valle-Niza' => 'Valle-Niza',
                    'Vallejo' => 'Vallejo',
                    'Valtocado' => 'Valtocado',
                    'Vélez-Málaga' => 'Vélez-Málaga',
                    'Victoria Eugenia' => 'Victoria Eugenia',
                    'Villafranco del Guadalhorce' => 'Villafranco del Guadalhorce',
                    'Villanueva de Algaidas' => 'Villanueva de Algaidas',
                    'Villanueva de Cauche' => 'Villanueva de Cauche',
                    'Villanueva De La Concepcion' => 'Villanueva De La Concepcion',
                    'Villanueva de Tapia' => 'Villanueva de Tapia',
                    'Villanueva del Rosario' => 'Villanueva del Rosario',
                    'Villanueva del Trabuco' => 'Villanueva del Trabuco',
                    'Viñuela' => 'Viñuela',
                    'Virgen de Belén' => 'Virgen de Belén',
                    'Virreina' => 'Virreina',
                    'Virreina Alta' => 'Virreina Alta',
                    'Vistafranca' => 'Vistafranca',
                    'Yunquera' => 'Yunquera',
                    'Zalea' => 'Zalea'
                ]
            ],
            // Type
            [
                'key' => 'field_type',
                'label' => 'Type',
                'name' => 'type',
                'type' => 'select',
                'required' => 0,
                'choices' => [
                    'Apartment' => 'Apartment',
                    'House' => 'House', 
                    'Plot' => 'Plot',
                    'Commercial' => 'Commercial'
                ]
            ],
            // Listed By
            [
                'key' => 'field_listed_by',
                'label' => 'Listed By',
                'name' => 'listed_by',
                'type' => 'select',
                'required' => 0,
                'choices' => [
                    'Arkadiusz Szulc' => 'Arkadiusz Szulc',
                    'Malgorzata Danilczuk' => 'Malgorzata Danilczuk',
                    'Pawel Chaladaj' => 'Pawel Chaladaj'
                ]
            ],
            // Viewings
            [
                'key' => 'field_viewings',
                'label' => 'Viewings',
                'name' => 'viewings',
                'type' => 'select',
                'required' => 0,
                'choices' => [
                    'None' => 'None',
                    'Arkadiusz Szulc' => 'Arkadiusz Szulc',
                    'Malgorzata Danilczuk' => 'Malgorzata Danilczuk',
                    'Pawel Chaladaj' => 'Pawel Chaladaj'
                ],
                'default_value' => ''
            ],
            // Beds
            [
                'key' => 'field_beds',
                'label' => 'Beds',
                'name' => 'beds',
                'type' => 'number',
                'required' => 0,
                'min' => 0,
                'max' => 20
            ],
            // Baths
            [
                'key' => 'field_baths',
                'label' => 'Baths',
                'name' => 'baths',
                'type' => 'number',
                'required' => 0,
                'min' => 0,
                'max' => 20
            ],
            // Built Size
            [
                'key' => 'field_built_sqm',
                'label' => 'Built (m²)',
                'name' => 'built_sqm',
                'type' => 'number',
                'required' => 0,
                'min' => 0
            ],
            // Terrace
            [
                'key' => 'field_terrace_sqm',
                'label' => 'Terrace (m²)',
                'name' => 'terrace_sqm',
                'type' => 'number',
                'min' => 0
            ],
            // Floor Number
            [
                'key' => 'field_floor',
                'label' => 'Floor No',
                'name' => 'floor',
                'type' => 'number',
                'required' => 0,
                'min' => 0
            ],
            // Levels
            [
                'key' => 'field_levels',
                'label' => 'Levels',
                'name' => 'levels',
                'type' => 'number',
                'required' => 0,
                'min' => 0
            ],
            // Completed Status
            [
                'key' => 'field_completed',
                'label' => 'Completed',
                'name' => 'completed',
                'type' => 'select',
                'required' => 0,
                'choices' => [
                    'Completed' => 'Completed',
                    'Under Construction' => 'Under Construction',
                    'Off Plan' => 'Off Plan'
                ]
            ],
            // Year Completed
            [
                'key' => 'field_completion_year',
                'label' => 'Year Completed',
                'name' => 'completion_year',
                'type' => 'select',
                'required' => 0,
                'choices' => get_year_choices()
            ],
            // Garages/Parking
            [
                'key' => 'field_garages',
                'label' => 'Garages/Parking',
                'name' => 'garages',
                'type' => 'number',
                'min' => 0
            ],
            // Orientation
            [
                'key' => 'field_orientation',
                'label' => 'Orientation',
                'name' => 'orientation',
                'type' => 'select',
                'choices' => [
                    'North' => 'North',
                    'South' => 'South',
                    'East' => 'East',
                    'West' => 'West',
                    'North-East' => 'North-East',
                    'North-West' => 'North-West',
                    'South-East' => 'South-East',
                    'South-West' => 'South-West'
                ]
            ],
            // Dimensions
            [
                'key' => 'field_dimensions',
                'label' => 'Dimensions',
                'name' => 'dimensions',
                'type' => 'select',
                'required' => 0,
                'choices' => [
                    'Metres' => 'Metres',
                    'Feet' => 'Feet'
                ],
                'default_value' => ''
            ],
            // Agency Ref
            [
                'key' => 'field_agency_ref',
                'label' => 'Agency Ref',
                'name' => 'agency_ref',
                'type' => 'text',
                'maxlength' => 32
            ],
            // Nota Simple
            [
                'key' => 'field_nota_simple',
                'label' => 'Nota Simple',
                'name' => 'nota_simple',
                'type' => 'true_false',
                'ui' => 1,
                'ui_on_text' => 'Available',
                'ui_off_text' => 'Not Available'
            ],
            // IBI Receipt
            [
                'key' => 'field_ibi_receipt',
                'label' => 'IBI Receipt',
                'name' => 'ibi_receipt',
                'type' => 'true_false',
                'ui' => 1,
                'ui_on_text' => 'Available',
                'ui_off_text' => 'Not Available'
            ],
            // First Occupancy Licence / AFO
            [
                'key' => 'field_first_occupancy_licence',
                'label' => 'First Occupancy Licence / AFO',
                'name' => 'first_occupancy_licence',
                'type' => 'true_false',
                'ui' => 1,
                'ui_on_text' => 'Available',
                'ui_off_text' => 'Not Available'
            ],
            // Total Size
            [
                'key' => 'field_total_size',
                'label' => 'Total Size (m²)',
                'name' => 'total_size',
                'type' => 'number',
                'min' => 0
            ],
            // Storeys
            [
                'key' => 'field_storeys',
                'label' => 'Storeys',
                'name' => 'storeys',
                'type' => 'number',
                'required' => 0,
                'min' => 0,
                'max' => 50
            ],
            // Properties in Building
            [
                'key' => 'field_properties_in_building',
                'label' => 'No. Of Properties In Building',
                'name' => 'properties_in_building',
                'type' => 'number',
                'min' => 0,
                'max' => 1000
            ],
            // Interior Floor Space
            [
                'key' => 'field_interior_floor_space',
                'label' => 'Interior Floor Space (m²)',
                'name' => 'interior_floor_space',
                'type' => 'number',
                'min' => 0
            ],
            // Garden/Plot Size
            [
                'key' => 'field_garden_plot_size',
                'label' => 'Garden/Plot Size (m²)',
                'name' => 'garden_plot_size',
                'type' => 'number',
                'min' => 0
            ],
            // Energy Rating Section
            [
                'key' => 'field_energy_rating_section',
                'label' => 'Energy Rating',
                'name' => 'energy_rating_section',
                'type' => 'group',
                'layout' => 'table',
                'sub_fields' => [
                    [
                        'key' => 'field_co2_emissions',
                        'label' => 'CO2 Emissions',
                        'name' => 'co2_emissions',
                        'type' => 'number',
                        'min' => 0,
                        'max' => 999999
                    ],
                    [
                        'key' => 'field_co2_rating_letter',
                        'label' => 'CO2 Rating Letter',
                        'name' => 'co2_rating_letter',
                        'type' => 'select',
                        'choices' => [
                            'A' => 'A',
                            'B' => 'B',
                            'C' => 'C',
                            'D' => 'D',
                            'E' => 'E',
                            'F' => 'F',
                            'G' => 'G'
                        ],
                        'allow_null' => 1,
                        'default_value' => ''
                    ],
                    [
                        'key' => 'field_energy_consumption',
                        'label' => 'Energy Consumption',
                        'name' => 'energy_consumption',
                        'type' => 'number',
                        'min' => 0,
                        'max' => 999999
                    ],
                    [
                        'key' => 'field_energy_rating_letter',
                        'label' => 'Energy Rating Letter',
                        'name' => 'energy_rating_letter',
                        'type' => 'select',
                        'choices' => [
                            'A' => 'A',
                            'B' => 'B',
                            'C' => 'C',
                            'D' => 'D',
                            'E' => 'E',
                            'F' => 'F',
                            'G' => 'G'
                        ],
                        'allow_null' => 1,
                        'default_value' => ''
                    ]
                ]
            ],

            // Pricing Tab
            [
                'key' => 'field_tab_pricing',
                'label' => 'Pricing',
                'name' => '',
                'type' => 'tab',
                'placement' => 'top',
                'endpoint' => 0,
            ],
            // Sale Price Type
            [
                'key' => 'field_sale_price_type',
                'label' => 'Sale Price Type',
                'name' => 'sale_price_type',
                'type' => 'select',
                'required' => 0,
                'choices' => [
                    'Fixed Price' => 'Fixed Price',
                    'Price Min.' => 'Price Min.',
                    'Price Range' => 'Price Range'
                ],
                'default_value' => ''
            ],
            // Sale Price
            [
                'key' => 'field_sale_price',
                'label' => 'Sale Price (€)',
                'name' => 'sale_price',
                'type' => 'number',
                'min' => 0,
                'conditional_logic' => [
                    [
                        [
                            'field' => 'field_sale_price_type',
                            'operator' => '!=',
                            'value' => 'Price Range'
                        ]
                    ]
                ]
            ],
            // Sale Price Range From
            [
                'key' => 'field_sale_price_from',
                'label' => 'Sale Price From (€)',
                'name' => 'sale_price_from',
                'type' => 'number',
                'min' => 0,
                'conditional_logic' => [
                    [
                        [
                            'field' => 'field_sale_price_type',
                            'operator' => '==',
                            'value' => 'Price Range'
                        ]
                    ]
                ]
            ],
            // Sale Price Range To
            [
                'key' => 'field_sale_price_to',
                'label' => 'Sale Price To (€)',
                'name' => 'sale_price_to',
                'type' => 'number',
                'min' => 0,
                'conditional_logic' => [
                    [
                        [
                            'field' => 'field_sale_price_type',
                            'operator' => '==',
                            'value' => 'Price Range'
                        ]
                    ]
                ]
            ],
            // Rental Price
            [
                'key' => 'field_rental_price',
                'label' => 'Rental Price (€/month)',
                'name' => 'rental_price',
                'type' => 'number',
                'min' => 0
            ],
            // For Sale
            [
                'key' => 'field_for_sale',
                'label' => 'For Sale',
                'name' => 'for_sale',
                'type' => 'true_false',
                'default_value' => 0
            ],
            // For Rent
            [
                'key' => 'field_for_rent',
                'label' => 'For Rent',
                'name' => 'for_rent',
                'type' => 'true_false',
                'default_value' => 0
            ],
            // Commission
            [
                'key' => 'field_commission',
                'label' => 'Commission (€)',
                'name' => 'commission',
                'type' => 'number',
                'min' => 0
            ],
            // Commission Percentage
            [
                'key' => 'field_commission_percentage',
                'label' => 'Commission Percentage (%)',
                'name' => 'commission_percentage',
                'type' => 'number',
                'min' => 0,
                'max' => 100
            ],
            // Community Fees
            [
                'key' => 'field_community_fees',
                'label' => 'Community Fees (€/month)',
                'name' => 'community_fees',
                'type' => 'number',
                'min' => 0
            ],
            // Garbage Tax
            [
                'key' => 'field_garbage_tax',
                'label' => 'Garbage Tax (€/year)',
                'name' => 'garbage_tax',
                'type' => 'number',
                'min' => 0
            ],
            // IBI Fees
            [
                'key' => 'field_ibi_fees',
                'label' => 'IBI Fees (€/year)',
                'name' => 'ibi_fees',
                'type' => 'number',
                'min' => 0
            ],
            // Pricing Notes
            [
                'key' => 'field_pricing_notes',
                'label' => 'Pricing Notes',
                'name' => 'pricing_notes',
                'type' => 'textarea',
                'rows' => 3
            ],

            // Features Tab
            [
                'key' => 'field_tab_features',
                'label' => 'Features',
                'name' => '',
                'type' => 'tab',
                'placement' => 'top',
                'endpoint' => 0,
            ],
            // Setting Features
            [
                'key' => 'field_setting_features',
                'label' => 'Setting',
                'name' => 'setting_features',
                'type' => 'checkbox',
                'choices' => [
                    'beachfront' => 'Beachfront',
                    'frontline_golf' => 'Frontline Golf',
                    'town' => 'Town',
                    'suburban' => 'Suburban',
                    'country' => 'Country',
                    'commercial_area' => 'Commercial Area',
                    'beachside' => 'Beachside',
                    'port' => 'Port',
                    'village' => 'Village',
                    'mountain_pueblo' => 'Mountain Pueblo',
                    'close_to_golf' => 'Close To Golf',
                    'close_to_port' => 'Close To Port',
                    'close_to_shops' => 'Close To Shops',
                    'close_to_sea' => 'Close To Sea',
                    'close_to_town' => 'Close To Town',
                    'close_to_schools' => 'Close To Schools',
                    'close_to_skiing' => 'Close To Skiing',
                    'close_to_forest' => 'Close To Forest',
                    'marina' => 'Marina',
                    'close_to_marina' => 'Close To Marina',
                    'urbanisation' => 'Urbanisation',
                    'front_line_beach_complex' => 'Front Line Beach Complex'
                ]
            ],
            // Orientation Features
            [
                'key' => 'field_orientation_features',
                'label' => 'Orientation',
                'name' => 'orientation_features',
                'type' => 'checkbox',
                'choices' => [
                    'north' => 'North',
                    'north_east' => 'North East',
                    'east' => 'East',
                    'south_east' => 'South East',
                    'south' => 'South',
                    'south_west' => 'South West',
                    'west' => 'West',
                    'north_west' => 'North West'
                ]
            ],
            // Condition Features
            [
                'key' => 'field_condition_features',
                'label' => 'Condition',
                'name' => 'condition_features',
                'type' => 'checkbox',
                'choices' => [
                    'excellent' => 'Excellent',
                    'good' => 'Good',
                    'fair' => 'Fair',
                    'renovation_required' => 'Renovation Required',
                    'recently_renovated' => 'Recently Renovated',
                    'recently_refurbished' => 'Recently Refurbished',
                    'restoration_required' => 'Restoration Required',
                    'new_construction' => 'New Construction'
                ]
            ],
            // Pool Features
            [
                'key' => 'field_pool_features',
                'label' => 'Pool',
                'name' => 'pool_features',
                'type' => 'checkbox',
                'choices' => [
                    'communal' => 'Communal',
                    'private' => 'Private',
                    'indoor' => 'Indoor',
                    'heated' => 'Heated',
                    'room_for_pool' => 'Room For Pool',
                    'childrens_pool' => 'Children`s Pool'
                ]
            ],
            // Climate Control Features
            [
                'key' => 'field_climate_control_features',
                'label' => 'Climate Control',
                'name' => 'climate_control_features',
                'type' => 'checkbox',
                'choices' => [
                    'air_conditioning' => 'Air Conditioning',
                    'pre_installed_ac' => 'Pre Installed A/C',
                    'hot_ac' => 'Hot A/C',
                    'cold_ac' => 'Cold A/C',
                    'central_heating' => 'Central Heating',
                    'fireplace' => 'Fireplace',
                    'uf_heating' => 'U/F Heating',
                    'ufh_bathrooms' => 'U/F/H Bathrooms'
                ]
            ],
            // Views Features
            [
                'key' => 'field_views_features',
                'label' => 'Views',
                'name' => 'views_features',
                'type' => 'checkbox',
                'choices' => [
                    'sea' => 'Sea',
                    'mountain' => 'Mountain',
                    'golf' => 'Golf',
                    'beach' => 'Beach',
                    'port' => 'Port',
                    'country' => 'Country',
                    'panoramic' => 'Panoramic',
                    'garden' => 'Garden',
                    'pool' => 'Pool',
                    'courtyard' => 'Courtyard',
                    'lake' => 'Lake',
                    'urban' => 'Urban',
                    'ski' => 'Ski',
                    'forest' => 'Forest',
                    'street' => 'Street'
                ]
            ],
            // General Features
            [
                'key' => 'field_general_features',
                'label' => 'Features',
                'name' => 'general_features',
                'type' => 'checkbox',
                'choices' => [
                    'covered_terrace' => 'Covered Terrace',
                    'lift' => 'Lift',
                    'fitted_wardrobes' => 'Fitted Wardrobes',
                    'near_transport' => 'Near Transport',
                    'private_terrace' => 'Private Terrace',
                    'solarium' => 'Solarium',
                    'satellite_tv' => 'Satellite TV',
                    'wifi' => 'WiFi',
                    'gym' => 'Gym',
                    'sauna' => 'Sauna',
                    'games_room' => 'Games Room',
                    'paddle_tennis' => 'Paddle Tennis',
                    'tennis_court' => 'Tennis Court',
                    'guest_apartment' => 'Guest Apartment',
                    'guest_house' => 'Guest House',
                    'storage_room' => 'Storage Room',
                    'utility_room' => 'Utility Room',
                    'ensuite_bathroom' => 'Ensuite Bathroom',
                    'wood_flooring' => 'Wood Flooring',
                    'access_reduced_mobility' => 'Access for people with reduced mobility',
                    'marble_flooring' => 'Marble Flooring',
                    'jacuzzi' => 'Jacuzzi',
                    'bar' => 'Bar',
                    'barbeque' => 'Barbeque',
                    'double_glazing' => 'Double Glazing',
                    'domotics' => 'Domotics',
                    '24_hour_reception' => '24 Hour Reception',
                    'restaurant_on_site' => 'Restaurant On Site',
                    'car_hire_facility' => 'Car Hire Facility',
                    'courtesy_bus' => 'Courtesy Bus',
                    'day_care' => 'Day Care',
                    'near_mosque' => 'Near Mosque',
                    'staff_accommodation' => 'Staff Accommodation',
                    'stables' => 'Stables',
                    'near_church' => 'Near Church',
                    'basement' => 'Basement',
                    'fiber_optic' => 'Fiber Optic'
                ]
            ],
            // Furniture Features
            [
                'key' => 'field_furniture_features',
                'label' => 'Furniture',
                'name' => 'furniture_features',
                'type' => 'checkbox',
                'choices' => [
                    'fully_furnished' => 'Fully Furnished',
                    'part_furnished' => 'Part Furnished',
                    'not_furnished' => 'Not Furnished',
                    'optional' => 'Optional'
                ]
            ],
            // Kitchen Features
            [
                'key' => 'field_kitchen_features',
                'label' => 'Kitchen',
                'name' => 'kitchen_features',
                'type' => 'checkbox',
                'choices' => [
                    'fully_fitted' => 'Fully Fitted',
                    'partially_fitted' => 'Partially Fitted',
                    'not_fitted' => 'Not Fitted',
                    'kitchen_lounge' => 'Kitchen-Lounge'
                ]
            ],
            // Garden Features
            [
                'key' => 'field_garden_features',
                'label' => 'Garden',
                'name' => 'garden_features',
                'type' => 'checkbox',
                'choices' => [
                    'communal' => 'Communal',
                    'private' => 'Private',
                    'landscaped' => 'Landscaped',
                    'easy_maintenance' => 'Easy Maintenance'
                ]
            ],
            // Security Features
            [
                'key' => 'field_security_features',
                'label' => 'Security',
                'name' => 'security_features',
                'type' => 'checkbox',
                'choices' => [
                    'gated_complex' => 'Gated Complex',
                    'electric_blinds' => 'Electric Blinds',
                    'entry_phone' => 'Entry Phone',
                    'alarm_system' => 'Alarm System',
                    '24_hour_security' => '24 Hour Security',
                    'safe' => 'Safe'
                ]
            ],
            // Parking Features
            [
                'key' => 'field_parking_features',
                'label' => 'Parking',
                'name' => 'parking_features',
                'type' => 'checkbox',
                'choices' => [
                    'underground' => 'Underground',
                    'garage' => 'Garage',
                    'covered' => 'Covered',
                    'open' => 'Open',
                    'street' => 'Street',
                    'more_than_one' => 'More Than One',
                    'communal' => 'Communal',
                    'private' => 'Private',
                    'ev_charge_point' => 'EV charge point'
                ]
            ],
            // Utilities Features
            [
                'key' => 'field_utilities_features',
                'label' => 'Utilities',
                'name' => 'utilities_features',
                'type' => 'checkbox',
                'choices' => [
                    'electricity' => 'Electricity',
                    'drinkable_water' => 'Drinkable Water',
                    'telephone' => 'Telephone',
                    'gas' => 'Gas',
                    'photovoltaic_solar_panels' => 'Photovoltaic solar panels',
                    'solar_water_heating' => 'Solar water heating'
                ]
            ],
            // Category Features
            [
                'key' => 'field_category_features',
                'label' => 'Category',
                'name' => 'category_features',
                'type' => 'checkbox',
                'choices' => [
                    'bargain' => 'Bargain',
                    'beachfront' => 'Beachfront',
                    'cheap' => 'Cheap',
                    'distressed' => 'Distressed',
                    'golf' => 'Golf',
                    'holiday_homes' => 'Holiday Homes',
                    'investment' => 'Investment',
                    'luxury' => 'Luxury',
                    'off_plan' => 'Off Plan',
                    'reduced' => 'Reduced',
                    'repossession' => 'Repossession',
                    'resale' => 'Resale',
                    'with_planning_permission' => 'With Planning Permission',
                    'contemporary' => 'Contemporary',
                    'new_development' => 'New Development'
                ]
            ],

            // Address Tab
            [
                'key' => 'field_tab_address',
                'label' => 'Property Address',
                'name' => '',
                'type' => 'tab',
                'placement' => 'top',
                'endpoint' => 0,
            ],
            [
                'key' => 'field_address_1',
                'label' => 'Property Address Line 1',
                'name' => 'address_1',
                'type' => 'text',
                'required' => 0
            ],
            [
                'key' => 'field_address_2',
                'label' => 'Property Address Line 2',
                'name' => 'address_2',
                'type' => 'text'
            ],
            [
                'key' => 'field_address_3',
                'label' => 'Property Address Line 3',
                'name' => 'address_3',
                'type' => 'text'
            ],
            [
                'key' => 'field_post_code',
                'label' => 'Post Code',
                'name' => 'post_code',
                'type' => 'text'
            ],
            [
                'key' => 'field_gps_x',
                'label' => 'GPS-X (Latitude)',
                'name' => 'gps_x',
                'type' => 'number',
                'step' => 'any'
            ],
            [
                'key' => 'field_gps_y', 
                'label' => 'GPS-Y (Longitude)',
                'name' => 'gps_y',
                'type' => 'number',
                'step' => 'any'
            ],
            [
                'key' => 'field_directions',
                'label' => 'Directions',
                'name' => 'directions',
                'type' => 'textarea',
                'rows' => 4
            ],

            // Contact Tab
            [
                'key' => 'field_tab_contact',
                'label' => 'Property Contact',
                'name' => '',
                'type' => 'tab',
                'placement' => 'top',
                'endpoint' => 0,
            ],
            [
                'key' => 'field_owner_1',
                'label' => 'Owner 1',
                'name' => 'owner_1',
                'type' => 'text'
            ],
            [
                'key' => 'field_owner_2',
                'label' => 'Owner 2',
                'name' => 'owner_2',
                'type' => 'text'
            ],
            [
                'key' => 'field_key_holder',
                'label' => 'Key Holder',
                'name' => 'key_holder',
                'type' => 'text'
            ],
            [
                'key' => 'field_lawyer_contact',
                'label' => 'Lawyer Contact',
                'name' => 'lawyer_contact',
                'type' => 'textarea',
                'rows' => 2
            ],
            [
                'key' => 'field_developer',
                'label' => 'Developer',
                'name' => 'developer',
                'type' => 'text'
            ],
            [
                'key' => 'field_key_status',
                'label' => 'Key Status',
                'name' => 'key_status',
                'type' => 'select',
                'choices' => [
                    'vendor' => 'Vendor',
                    'office' => 'In Office',
                    'booked' => 'Booked Out',
                    'none' => 'None'
                ]
            ],
            [
                'key' => 'field_key_id',
                'label' => 'Key ID',
                'name' => 'key_id',
                'type' => 'text'
            ],
            [
                'key' => 'field_key_details',
                'label' => 'Key Details',
                'name' => 'key_details',
                'type' => 'textarea',
                'rows' => 4
            ],
            [
                'key' => 'field_private_notes',
                'label' => 'Private Notes',
                'name' => 'private_notes',
                'type' => 'textarea',
                'rows' => 4
            ],

            // Descriptions Tab
            [
                'key' => 'field_tab_descriptions',
                'label' => 'Descriptions',
                'name' => '',
                'type' => 'tab',
                'placement' => 'top',
                'endpoint' => 0,
            ],
            [
                'key' => 'field_description_en',
                'label' => 'Description (English)',
                'name' => 'description_en',
                'type' => 'wysiwyg',
                'toolbar' => 'full',
                'media_upload' => 1
            ],
            [
                'key' => 'field_description_es',
                'label' => 'Description (Spanish)',
                'name' => 'description_es',
                'type' => 'wysiwyg',
                'toolbar' => 'full',
                'media_upload' => 1
            ],
            [
                'key' => 'field_description_pl',
                'label' => 'Description (Polish)',
                'name' => 'description_pl',
                'type' => 'wysiwyg',
                'toolbar' => 'full',
                'media_upload' => 1
            ],

            // Documents Tab
            [
                'key' => 'field_tab_documents',
                'label' => 'Documents',
                'name' => '',
                'type' => 'tab',
                'placement' => 'top',
                'endpoint' => 0,
            ],
            [
                'key' => 'field_nota_simple_doc',
                'label' => 'Nota Simple Document',
                'name' => 'nota_simple_doc',
                'type' => 'file',
                'return_format' => 'array',
                'library' => 'all',
                'mime_types' => 'pdf,doc,docx'
            ],
            [
                'key' => 'field_ibi_receipt_doc',
                'label' => 'IBI Receipt Document',
                'name' => 'ibi_receipt_doc',
                'type' => 'file',
                'return_format' => 'array',
                'library' => 'all',
                'mime_types' => 'pdf,doc,docx'
            ],
            [
                'key' => 'field_first_occupancy_licence_doc',
                'label' => 'First Occupancy Licence / AFO Document',
                'name' => 'first_occupancy_licence_doc',
                'type' => 'file',
                'return_format' => 'array',
                'library' => 'all',
                'mime_types' => 'pdf,doc,docx'
            ],
            [
                'key' => 'field_energy_certificate',
                'label' => 'Energy Certificate',
                'name' => 'energy_certificate',
                'type' => 'file',
                'return_format' => 'array',
                'library' => 'all',
                'mime_types' => 'pdf,doc,docx'
            ],
            [
                'key' => 'field_floor_plans',
                'label' => 'Floor Plans',
                'name' => 'floor_plans',
                'type' => 'file',
                'return_format' => 'array',
                'library' => 'all',
                'mime_types' => 'pdf,jpg,jpeg,png'
            ],
            [
                'key' => 'field_other_documents',
                'label' => 'Other Documents',
                'name' => 'other_documents',
                'type' => 'file',
                'return_format' => 'array',
                'library' => 'all',
                'multiple' => 1
            ],

            // Media Tab
            [
                'key' => 'field_tab_media',
                'label' => 'Media & Gallery',
                'name' => '',
                'type' => 'tab',
                'placement' => 'top',
                'endpoint' => 0,
            ],
            [
                'key' => 'field_property_gallery',
                'label' => 'Property Gallery',
                'name' => 'property_gallery',
                'type' => 'gallery',
                'return_format' => 'array',
                'preview_size' => 'medium',
                'insert' => 'append',
                'library' => 'all'
            ],
            [
                'key' => 'field_virtual_tour',
                'label' => 'Virtual Tour URL',
                'name' => 'virtual_tour',
                'type' => 'url'
            ],
            [
                'key' => 'field_video_tour',
                'label' => 'Video Tour URL',
                'name' => 'video_tour',
                'type' => 'url'
            ],
        ],
        'location' => [
            [
                [
                    'param' => 'post_type',
                    'operator' => '==',
                    'value' => 'property'
                ]
            ]
        ],
        'menu_order' => 0,
        'position' => 'normal',
        'style' => 'default',
        'label_placement' => 'top',
        'instruction_placement' => 'label',
        'hide_on_screen' => '',
        'active' => true,
        'description' => 'Unified tabbed interface for all property information',
    ]);
}

/**
 * Helper function to generate year choices
 */
function get_year_choices() {
    $years = ['-- Select --' => '-- Select --', 'Unknown' => 'Unknown'];
    for ($year = date('Y') + 15; $year >= 1950; $year--) {
        $years[$year] = $year;
    }
    $years['Pre 1970'] = 'Pre 1970';
    return $years;
}

/**
 * Create dummy test properties for testing ACF fields
 * Call this function to add sample properties
 */
function create_dummy_properties() {
    // Only run in admin context to avoid frontend issues
    if (!is_admin()) {
        return;
    }
    
    // Safety checks to prevent critical errors
    if (!function_exists('acf_add_local_field_group')) {
        error_log('ACF not available - skipping dummy properties creation');
        return;
    }
    
    if (!post_type_exists('property')) {
        error_log('Property post type does not exist - skipping dummy properties creation');
        add_action('admin_notices', function() {
            echo '<div class="notice notice-error is-dismissible"><p><strong>Error:</strong> Property post type does not exist. Please create the property post type first.</p></div>';
        });
        return;
    }
    
    if (!function_exists('update_field')) {
        error_log('ACF update_field function not available - skipping dummy properties creation');
        return;
    }
    
    // Check if already created to prevent multiple runs
    if (get_option('dummy_properties_created', false)) {
        return;
    }
    
    // Clean up existing dummy properties first (safer approach)
    $existing_properties = get_posts([
        'post_type' => 'property',
        'post_status' => 'any',
        'numberposts' => -1,
        'meta_query' => [
            [
                'key' => '_dummy_property',
                'value' => '1'
            ]
        ]
    ]);
    
    foreach ($existing_properties as $property) {
        wp_delete_post($property->ID, true);
        error_log("Deleted dummy property: {$property->post_title} (ID: {$property->ID})");
    }
    
    if (count($existing_properties) > 0) {
        error_log("Cleaned up " . count($existing_properties) . " existing dummy properties");
    }
    
    // Simple sample properties for testing (reduced set to avoid issues)
    $properties = [
        [
            'title' => 'Luxury Penthouse Puerto Banús',
            'description' => 'Exceptional penthouse apartment in Puerto Banús with sea views.',
            'location' => 'Marbella',
            'type' => 'Apartment',
            'beds' => 4,
            'baths' => 3,
            'price' => 1850000
        ],
        [
            'title' => 'Family Villa San Pedro',
            'description' => 'Spacious family villa with garden and pool.',
            'location' => 'San Pedro de Alcántara',
            'type' => 'House',
            'beds' => 4,
            'baths' => 3,
            'price' => 695000
        ],
        [
            'title' => 'Budget Apartment Fuengirola',
            'description' => 'Cozy beachfront apartment, perfect for investment.',
            'location' => 'Fuengirola',
            'type' => 'Apartment',
            'beds' => 2,
            'baths' => 1,
            'price' => 295000
        ]
    ];

    $created_count = 0;
    foreach ($properties as $index => $property_data) {
        // Create simple property post
        $post_id = wp_insert_post([
            'post_title' => $property_data['title'],
            'post_content' => $property_data['description'],
            'post_status' => 'publish',
            'post_type' => 'property',
            'meta_input' => [
                '_dummy_property' => '1'
            ]
        ]);

        if ($post_id && !is_wp_error($post_id)) {
            $created_count++;
            
            // Add basic ACF fields safely
            try {
                update_field('location', $property_data['location'], $post_id);
                update_field('type', $property_data['type'], $post_id);
                update_field('beds', $property_data['beds'], $post_id);
                update_field('baths', $property_data['baths'], $post_id);
                update_field('sale_price', $property_data['price'], $post_id);
                update_field('for_sale', 1, $post_id);
                
                error_log("Created dummy property: {$property_data['title']} (ID: {$post_id})");
                
            } catch (Exception $e) {
                error_log("Error adding fields to property {$post_id}: " . $e->getMessage());
            }
        }
    }
    
    // Mark as completed
    update_option('dummy_properties_created', true);
    
    // Add admin notice
    if ($created_count > 0) {
        add_action('admin_notices', function() use ($created_count) {
            echo '<div class="notice notice-success is-dismissible"><p><strong>Dummy Properties Created!</strong> ' . $created_count . ' simple test properties added. 🏡</p></div>';
        });
    }
}

// Remove test function since it worked
// add_action('init', 'test_acf_bulk_setup');

// DISABLED - Using fixed field groups from page-templates instead
// add_action('init', 'create_manual_property_acf_fields'); 

// Uncomment the line below to create dummy properties (do this only once!)
// add_action('init', 'create_dummy_properties'); 

// FIELD CREATION COMPLETED - Lines commented out to prevent re-running 

// Add this to functions.php to register property post type
function register_property_post_type() {
    register_post_type('property', [
        'public' => true,
        'label' => 'Properties',
        'supports' => ['title', 'editor', 'thumbnail', 'custom-fields'],
        'show_in_rest' => true
    ]);
}
add_action('init', 'register_property_post_type'); 

// delete_option('dummy_properties_created'); 