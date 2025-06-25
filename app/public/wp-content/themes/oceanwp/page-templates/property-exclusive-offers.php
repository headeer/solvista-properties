<?php
/**
 * Template Name: Exclusive Offers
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
    <style>
        /* Global font settings */
        .filters-section {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Oxygen-Sans, Ubuntu, Cantarell, "Helvetica Neue", sans-serif;
            font-size: 15px;
            color: #333;
        }

        /* Main content max-width and centering */
        .site-content {
            max-width: 1300px;
            margin: 0 auto;
            padding: 0 20px;
        }

        .map-search-header {
            max-width: 1300px;
            margin: 0 auto;
        }

        .map-search-header .map-search-breadcrumbs {
            color: rgb(76, 75, 66);
            font-family: Onest, sans-serif;
            font-size: 13px;
            font-weight: 500;
            letter-spacing: 3px;
            line-height: 1.6;
            text-transform: uppercase;
            margin-bottom: 27px;
        }

        .map-search-breadcrumbs a {
            color: rgb(76, 75, 66);
            font-family: Onest, sans-serif;
            font-size: 14px;
            font-weight: 500;
            letter-spacing: 3px;
            text-transform: uppercase;
            text-decoration: none;
        }

        .map-search-breadcrumbs .separator {
            color: rgb(76, 75, 66);
            font-family: Onest, sans-serif;
            font-size: 13px;
            font-weight: 500;
            letter-spacing: 3px;
        }

        .map-search-breadcrumbs span {
            color: rgb(76, 75, 66);
            font-family: Onest, sans-serif;
            font-size: 14px;
            font-weight: 500;
            letter-spacing: 3px;
            text-transform: uppercase;
        }

        .map-search-title h1 {
            font-family: Onest, sans-serif;
            margin: 0;
            padding: 0;
            font-family: var(--e-global-typography-secondary-font-family), Sans-serif;
            font-size: var(--e-global-typography-secondary-font-size);
            font-weight: var(--e-global-typography-secondary-font-weight);
            text-transform: var(--e-global-typography-secondary-text-transform);
            font-style: var(--e-global-typography-secondary-font-style);
            text-decoration: var(--e-global-typography-secondary-text-decoration);
            line-height: var(--e-global-typography-secondary-line-height);
            letter-spacing: var(--e-global-typography-secondary-letter-spacing);
            color: var(--e-global-color-primary);
        }

        .map-search-header .map-search-title h1 {
            font-family: var(--e-global-typography-secondary-font-family), Sans-serif;
            font-size: var(--e-global-typography-secondary-font-size);
            font-weight: var(--e-global-typography-secondary-font-weight);
            text-transform: var(--e-global-typography-secondary-text-transform);
            font-style: var(--e-global-typography-secondary-font-style);
            text-decoration: var(--e-global-typography-secondary-text-decoration);
            line-height: var(--e-global-typography-secondary-line-height);
            letter-spacing: var(--e-global-typography-secondary-letter-spacing);
            color: var(--e-global-color-primary);
        }

        .map-search-header .map-search-subtitle {
            color: rgb(119, 119, 119);
            font-family: Onest, sans-serif;
            font-size: 16px;
            font-weight: 400;
            line-height: 24px;
            margin-bottom: 20px;
            padding: 0;
        }

        .map-search-quick-text {
            color: rgb(76, 75, 66);
            font-family: Onest, sans-serif;
            font-size: 13px;
            font-weight: 500;
            letter-spacing: 3px;
            line-height: 20.8px;
            text-transform: uppercase;
            margin-bottom: 10px;
            padding: 0;
            margin-left: 30px;
        }

        .filters-section {
            max-width: 1300px;
            margin: 0 auto;
            padding: 0;
        }

        .property-search-map-container {
            max-width: 1300px;
            margin: 0 auto;
        }

        /* Filter sections styles */
        .filters-section {
            border-radius: 2px;
        }

        /* Basic filters grid */
        .basic-filters-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 15px;
        }

        .quick-filters-container .quick-filters-row .quick-filter-button {
            display: flex;
            align-items: flex-start;
            justify-content: flex-start;
            padding: 0 !important;
        }

        /* Advanced filters */
        .advanced-filters-container {
            margin-top: 15px;
        }

        .advanced-filters-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 15px;
        }

        /* Form element styles */
        .form-group {
            margin-bottom: 15px;
        }



        /* Dropdown styling for all select elements */
        .custom-select,
        .filter-select {
            position: relative;
            width: 100%;
            border-radius: 4px;
            transition: all 0.3s ease;
        }



        .custom-select.open {
            border-color: #ea682f;
            border-radius: 6px 6px 0 0;
        }

        /* Custom select header */
        .select-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 6px 10px;
            cursor: pointer;
            min-height: 38px;
            border-radius: 0;
            transition: background-color 0.2s ease;
            width: 100%;
            box-sizing: border-box;
        }

        .custom-select:hover .select-header {
            background-color: #f8f8f8;
        }

        .custom-select.open .select-header {
            border-bottom: 1px solid #eee;
            background-color: #f9f9f9;
            border-radius: 5px 5px 0 0;
        }

        .selected-text,
        .form-group .reference-input-container .reference-input,
        .form-group .reference-input-container .reference-input::placeholder {
            color: #4C4B42 !important;
            text-transform: uppercase !important;
            font-weight: 500 !important;
            letter-spacing: 3px !important;
            font-size: 14px !important;
            font-family: Onest, sans-serif;
            line-height: 22.4px !important;
            opacity: 1 !important;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            flex: 1;
            min-width: 0;
            margin-right: 10px;
        }

        .custom-select.open .selected-text {
            text-transform: uppercase;
        }

        .select-arrow {
            display: flex;
            align-items: center;
            justify-content: center;
            color: #777;
            margin-left: 10px;
        }

        .arrow-svg {
            width: 20px;
            height: 20px;
            stroke: #777;
            transition: transform 0.3s ease, stroke 0.2s ease;
            /* Start with arrow pointing down */
            transform: rotate(180deg);
        }

        .custom-select.open .select-arrow .arrow-svg {
            /* Rotate to pointing up when open */
            transform: rotate(0deg);
            stroke: #ea682f;
        }

        /* Dropdown menu */
        .select-dropdown {
            display: none;
            position: absolute;
            top: 100%;
            left: 0;
            right: 0;
            z-index: 100;
            background-color: #fff;
            border: 1px solid #ddd;
            border-top: none;
            border-radius: 0 0 6px 6px;
            box-shadow: 0 6px 12px rgba(0, 0, 0, 0.1);
            max-height: 280px;
            overflow-y: auto;
        }

        .custom-select.open .select-dropdown {
            display: block;
            animation: fadeIn 0.2s ease;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(-5px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Search box in dropdowns */
        .search-box {
            padding: 5px 8px;
            background-color: #f9f9f9;
            border-bottom: 1px solid #eee;
            position: sticky;
            top: 0;
            z-index: 2;
        }

        .search-box input {
            width: 100%;
            padding: 5px 8px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 13px;
            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05) inset;
        }

        .search-box input:focus {
            outline: none;
            border-color: #ea682f;
            box-shadow: 0 1px 3px rgba(52, 152, 219, 0.2) inset;
        }

        /* Divider in dropdowns */
        .select-divider {
            margin: 0;
            border: none;
            border-top: 1px solid #eee;
        }

        /* Options container */
        .options-container {
            padding: 2px 0;
        }

        /* Option groups */
        .option-group {
            margin-bottom: 3px;
            padding: 0;
        }

        .option-group:last-child {
            margin-bottom: 0;
        }

        .group-header {
            padding: 4px 8px 3px;
            font-weight: 600;
            color: #333;
            font-size: 13px;
            background-color: rgba(248, 248, 248, 0.5);
        }

        .group-items {
            padding: 1px 5px 1px 18px;
        }

        /* Checkbox styling */
        .checkbox-wrapper-4 {
            margin-bottom: 1px;
            border-radius: 3px;
        }

        .checkbox-wrapper-4:last-child {
            margin-bottom: 0;
        }

        .checkbox-wrapper-4 .cbx {
            display: block;
            cursor: pointer;
            font-size: 13px;
            color: #555;
            border-radius: 3px;
        }

        .checkbox-wrapper-4 .cbx:hover {
            color: #333;
            background-color: #f5f5f5;
        }

        .checkbox-wrapper-4 input:checked+.cbx {
            background-color: rgba(52, 152, 219, 0.08);
            color: #2980b9;
            font-weight: 500;
        }

        .checkbox-wrapper-4 .inp-cbx {
            display: none;
        }

        /* Standard dropdown select styling */
        select.filter-select {
            -webkit-appearance: none;
            -moz-appearance: none;
            appearance: none;
            background-image: url('data:image/svg+xml;utf8,<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M7 10.5l5 5 5-5" stroke="%23777" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path></svg>');
            background-repeat: no-repeat;
            background-position: right 10px center;
            background-size: 20px;
            padding: 10px 35px 10px 14px;
            font-size: 15px;
            color: #555;
            min-height: 42px;
        }

        select.filter-select:focus {
            outline: none;
            border-color: #ea682f;
        }

        select.filter-select option {
            font-size: 15px;
            padding: 8px;
        }

        /* Toggle button styles */
        .toggle-advanced-filters-wrapper {
            margin: 0;
        }

        .toggle-advanced-filters {
            background-color: #f8f8f8;
            color: #333;
            border: 1px solid #ddd;
            padding: 10px 16px;
            border-radius: 4px;
            cursor: pointer;
            transition: all 0.2s ease;
            width: 100%;
            height: 100%;
            min-height: 42px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: normal;
            text-transform: none;
            font-size: 15px;
        }

        .toggle-advanced-filters:hover {
            background-color: #e6e6e6;
        }

        .toggle-advanced-filters i {
            margin-right: 8px;
            color: white;
            font-size: 15px;
        }

        .page-template-property-map-search div .ekit-template-content-header>div {
            background-color: black !important;
            padding-bottom: 80px;
        }

        /* Quick filters section */
        .quick-filters-section {
            margin-bottom: 40px;
            margin-left: 31px;
        }

        .quick-filters-row {
            display: flex;
            flex-wrap: wrap;
            gap: 0;
            justify-content: center;
            border-radius: 4px;
            overflow: hidden;
        }

        .quick-filter-button {
            background-color: transparent;
            border: none;
            border-radius: 0;
            padding: 12px 20px;
            font-family: Onest, sans-serif;
            font-size: 13px;
            font-weight: 500;
            color: rgb(76, 75, 66);
            text-transform: uppercase;
            letter-spacing: 3px;
            cursor: pointer;
            transition: color 0.3s ease, background-color 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
        }

        .quick-filter-button:last-child {
            border-right: none;
        }

        .quick-filter-button:first-child {
            border-radius: 0;
        }

        .quick-filter-button:last-child {
            border-radius: 0;
        }

        .quick-filter-divider {
            width: 2px;
            height: 20px;
            background-color: var(--e-global-color-secondary);
            align-self: center;
        }

        .quick-filters-divider {
            border: none;
            height: 1px;
            background-color: var(--e-global-color-secondary);
            margin: 20px 0;
        }

        .quick-filter-button span {
            font-family: Onest, sans-serif;
            font-size: 14px;
            font-weight: 500;
            color: rgb(76, 75, 66);
            text-transform: uppercase;
            letter-spacing: 3px;
            line-height: 22.4px;
        }




        .quick-filter-button.active span {
            color: white;
        }

        /* Clear filters button styles */
        .clear-filters-row {
            display: flex;
            justify-content: flex-end;
            max-height: 36px;
        }

        .clear-all-filters {
            background-color: transparent !important;
            color: #777 !important;
            border: 2px solid #777 !important;
            border-radius: 2px !important;
            padding: 4px 16px !important;
            font-size: 12px;
            font-weight: 700;
            width: 192.5px;
            cursor: pointer;
            transition: all 0.2s ease;
            display: flex;
            align-items: center;
            gap: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .clear-all-filters:hover {
            background: var(--e-global-color-475fe97) !important;
            ;
            color: white !important;
            border-color: var(--e-global-color-475fe97) !important;
        }

        .clear-all-filters i {
            font-size: 15px;
        }

        /* Responsive adjustments */
        @media (max-width: 768px) {

            .basic-filters-grid,
            .advanced-filters-grid {
                grid-template-columns: 1fr;
            }

            .quick-filters-row {
                justify-content: flex-start;
                overflow-x: auto;
                padding-bottom: 10px;
            }

            .quick-filter-button {
                white-space: nowrap;
            }
        }

        /* Custom scrollbar for dropdowns */
        .select-dropdown::-webkit-scrollbar {
            width: 8px;
        }

        .select-dropdown::-webkit-scrollbar-track {
            background: #f5f5f5;
            border-radius: 0 0 8px 0;
        }

        .select-dropdown::-webkit-scrollbar-thumb {
            background: #ddd;
            border-radius: 4px;
        }

        .select-dropdown::-webkit-scrollbar-thumb:hover {
            background: #ccc;
        }

        /* Empty state when nothing found in search */
        .options-container:empty::after {
            content: "No options found";
            display: block;
            padding: 16px;
            text-align: center;
            color: #999;
            font-style: italic;
        }

        /* Custom selection count badge */
        .selected-text[data-count]:not([data-count="0"])::after {
            content: attr(data-count);
            background-color: #ea682f;
            color: white;
            font-size: 12px;
            font-weight: 600;
            height: 20px;
            min-width: 20px;
            padding: 0 6px;
            border-radius: 10px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-left: 8px;
            line-height: 1;
        }

        /* Property card styling - Premium Design */
        .property-card {
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
            overflow: hidden;
            cursor: pointer;
            transition: all 0.25s cubic-bezier(0.19, 1, 0.22, 1);
            height: 100%;
            position: relative;
            border: 1px solid rgba(0, 0, 0, 0.05);
        }

        .property-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 24px rgba(0, 0, 0, 0.12);
        }

        .property-card.active {
            border: 2px solid #ea682f;
            box-shadow: 0 8px 20px rgba(52, 152, 219, 0.2);
        }

        /* Property status indicator */
        .property-status {
            position: absolute;
            top: 12px;
            left: 12px;
            z-index: 2;
            font-size: 11px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            padding: 4px 8px;
            border-radius: 3px;
            color: #fff;
        }

        .status-new {
            background-color: #2ecc71;
        }

        .status-exclusive {
            background-color: #e74c3c;
        }

        .status-reduced {
            background-color: #f39c12;
        }

        /* Property image container with overlay gradient */
        .property-image {
            height: 200px;
            overflow: hidden;
            position: relative;
        }

        .property-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }

        .property-card:hover .property-image img {
            transform: scale(1.05);
        }

        /* Property details container */
        .property-details {
            display: flex;
            flex-direction: column;
            padding: 20px 20px;
            min-width: 20px;
        }


        /* Property type badge */
        .property-type {
            font-size: 11px;
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #777;
            margin-bottom: -2px;
        }

        /* Property title */
        .property-title {
            margin: 0;
            font-size: 16px;
            font-weight: 600;
            color: #333;
            line-height: 1.4;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
            text-overflow: ellipsis;
            font-family: var(--e-global-typography-85f589e-font-family), Sans-serif;
            font-size: var(--e-global-typography-85f589e-font-size);
            font-weight: var(--e-global-typography-85f589e-font-weight);
            text-transform: var(--e-global-typography-85f589e-text-transform);
            font-style: var(--e-global-typography-85f589e-font-style);
            text-decoration: var(--e-global-typography-85f589e-text-decoration);
            line-height: var(--e-global-typography-85f589e-line-height);
            letter-spacing: var(--e-global-typography-85f589e-letter-spacing);
            font-weight: 500;
            font-size: 30px !important;
            color: rgb(76, 75, 66) !important;

            @media (min-width: 768px) {
                font-size: 24px !important;
            }
        }

        /* Property price */
        .property-price {
            font-size: 18px;
            font-weight: 700;
            color: #ea682f;
            display: flex;
            align-items: center;

            @media (min-width: 768px) {
                font-size: 24px !important;
            }
        }

        .property-price.negotiable::after {
            content: 'Negotiable';
            font-size: 11px;
            font-weight: 500;
            background-color: rgba(52, 152, 219, 0.1);
            color: #ea682f;
            padding: 2px 6px;
            border-radius: 3px;
            margin-left: 8px;
        }

        /* Property location */
        .property-location {
            color: #666;
            font-size: 13px;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .property-location i {
            color: #999;
            font-size: 14px;
        }

        /* Property divider */
        .property-divider {
            height: 1px;
            background-color: #f0f0f0;
            margin: 2px 0;
        }

        /* Property features */
        .property-features {
            display: flex;
            justify-content: space-between;
            gap: 5px;
            color: #666;
            font-size: 13px;
            padding: 4px 0;
        }

        .property-feature {
            display: flex;
            align-items: center;
            gap: 4px;
            color: rgb(76, 75, 66);
            font-size: 16px;
        }

        .property-feature span {
            color: rgb(76, 75, 66);
            font-size: 14px;
        }

        .property-feature i {
            color: #999;
            font-size: 14px;
        }

        /* Action row */
        .property-actions {
            display: flex;
            justify-content: space-between;
            margin-top: 8px;
        }

        /* Property link button */
        .property-link {
            display: inline-block;
            background-color: #ea682f;
            background-image: linear-gradient(135deg, #ea682f, #2980b9);
            color: white;
            padding: 8px 12px;
            border-radius: 4px;
            text-decoration: none;
            font-size: 13px;
            font-weight: 500;
            transition: all 0.2s ease;
            text-align: center;
            flex-grow: 1;
            box-shadow: 0 2px 5px rgba(52, 152, 219, 0.2);
        }


        /* Property favorite button */
        .property-favorite {
            width: 36px;
            height: 36px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            margin-left: 10px;
            border: 1px solid #eee;
            background-color: #fff;
            color: #999;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .property-favorite:hover {
            background-color: #fff5f5;
            color: #e74c3c;
            border-color: #ffcece;
        }

        .property-favorite.active {
            background-color: #ffebeb;
            color: #e74c3c;
            border-color: #e74c3c;
        }

        /* Global Loader Styles */
        .global-loader {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(255, 255, 255, 0.6);
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 9999;
            visibility: hidden;
            opacity: 0;
            transition: opacity 0.3s ease, visibility 0.3s ease;
        }

        .global-loader.visible {
            visibility: visible;
            opacity: 0.6;
        }

        .global-loader .loader-content {
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            text-align: center;
        }

        .global-loader .loader-spinner {
            width: 40px;
            height: 40px;
            border: 4px solid #f3f3f3;
            border-top: 4px solid #3498db;
            border-radius: 50%;
            animation: spin 1s linear infinite;
            margin: 0 auto 10px;
        }

        @keyframes spin {
            0% {
                transform: rotate(0deg);
            }

            100% {
                transform: rotate(360deg);
            }
        }

        .quick-filters-divider {
            border: none;
            height: 1px;
            background-color: var(--e-global-color-secondary);
            margin: 20px 0;
        }

        /* Custom selection count badge */
        .selected-text[data-count]:not([data-count="0"])::after {
            content: attr(data-count);
            background-color: #ea682f;
            color: white;
            font-size: 12px;
            font-weight: 600;
            height: 20px;
            min-width: 20px;
            padding: 0 6px;
            border-radius: 10px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-left: 8px;
            line-height: 1;
        }

        /* Reference input field styling */
        .reference-input-container {
            position: relative;
            width: 100%;
        }

        .reference-input {
            width: 100%;
            padding: 10px 14px;
            font-size: 12px;
            color: #777777;
            text-transform: uppercase;
            font-weight: 700;
            letter-spacing: .1em;
            border: 1px solid #ddd;
            border-radius: 4px;
            min-height: 38px;
            box-sizing: border-box;
            transition: border-color 0.2s ease;
            border-top: none !important;
            border-left: none !important;
            border-right: none !important;
        }

        .map-search-header .map-search-subtitle {
            color: rgb(119, 119, 119);
            font-family: Onest, sans-serif;
            font-size: 16px;
            font-weight: 400;
            line-height: 24px;
            margin-bottom: 20px;
            padding: 0;
        }

        .map-search-breadcrumbs a {
            color: #666;
            text-decoration: none;
            transition: color 0.3s ease;
        }

        .map-search-breadcrumbs span {
            color: rgb(76, 75, 66);
            font-family: Onest, sans-serif;
            font-size: 14px;
            font-weight: 500;
            letter-spacing: 3px;
            text-transform: uppercase;
        }

        .map-search-header .map-search-title h1 {
            font-family: var(--e-global-typography-secondary-font-family), Sans-serif;
            font-size: 63px;
            font-weight: 500;
            text-transform: var(--e-global-typography-secondary-text-transform);
            font-style: var(--e-global-typography-secondary-font-style);
            text-decoration: var(--e-global-typography-secondary-text-decoration);
            line-height: var(--e-global-typography-secondary-line-height);
            letter-spacing: var(--e-global-typography-secondary-letter-spacing);
            color: var(--e-global-color-primary);
        }

        .reference-input:focus {
            outline: none !important;
            border-color: #ea682f !important;
        }

        .reference-input::placeholder {
            color: #777777 !important;
            text-transform: uppercase !important;
            font-weight: 700 !important;
            letter-spacing: .1em !important;
            font-size: 12px !important;
        }

        /* Search properties button styles */
        .search-properties-row {
            display: flex;
            justify-content: center;
            margin-top: 5px;
        }

        .search-properties-button {
            color: white;
            background: #ea682f;
            border: none !important;
            border-radius: 2px !important;
            padding: 4px 16px !important;
            font-size: 15px;
            cursor: pointer;
            transition: all 0.2s ease;
            display: flex;
            align-items: center;
            gap: 8px;
            height: 36px;
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .form-group .search-properties-button:hover {
            background-color: var(--e-global-color-475fe97);
        }

        .search-properties-button i {
            font-size: 15px;
        }

        /* Filters Toggle Buttons */
        .filters-toggle-container {
            display: flex;
            justify-content: space-between;
            gap: 30px;
            margin-top: 56px;
            margin-bottom: 10px;
            margin-left: 10px;
        }

        .filters-toggle-container-2 {
            margin-bottom: 10px;
            margin-left: 10px;
        }

        .filters-toggle-button {
            background-color: transparent !important;
            border: none !important;
            border-radius: 0 !important;
            padding: 0 !important;
            margin: 0 !important;
            font-family: Onest, sans-serif !important;
            font-size: 13px !important;
            font-weight: 500 !important;
            color: #4C4B42 !important;
            text-transform: uppercase !important;
            letter-spacing: 3px !important;
            cursor: pointer !important;
            transition: all 0.3s ease !important;
            display: flex !important;
            align-items: center !important;
            gap: 8px !important;
            outline: none !important;
            text-decoration: none !important;
            line-height: normal !important;
        }

        .filters-toggle-button:hover {
            color: #2E2118 !important;
        }

        .filters-toggle-button i {
            font-size: 14px;
            transition: color 0.3s ease;
            color: #ea682f !important;
        }

        .filters-toggle-button:hover i {
            color: #2E2118 !important;
        }

        /* Hide all filters by default - REMOVED FOR ANIMATIONS */
        /* .filters-section,
        .quick-filters-section {
            display: none;
        } */

        /* .filters-section.show,
        .quick-filters-section.show {
            display: block;
        } */

        /* Hide quick search section by default - REMOVED FOR ANIMATIONS */
        /* .map-search-quick-text {
            display: none;
        }
        
        .map-search-quick-text.show {
            display: block;
        } */

        /* Ensure filters section is hidden with higher specificity */
        .site-content .filters-section {
            display: none !important;
        }

        .site-content .filters-section.show {
            display: block !important;
            max-width: 1300px;
            margin: 0 auto 20px;
            padding: 15px 20px;
            z-index: 60;
            position: relative;
        }

        /* Smooth animations for filters */
        .site-content .filters-section,
        .site-content .quick-filters-section,
        .site-content .map-search-quick-text {
            opacity: 0 !important;
            max-height: 0 !important;
            overflow: hidden !important;
            transform: translateY(-20px) !important;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1) !important;
            margin-bottom: 40px !important;
            display: block !important;
        }

        .site-content .map-search-quick-text {
            display: flex !important;
            justify-content: space-between !important;
            align-items: center !important;
        }

        .site-content .filters-section.show,
        .site-content .quick-filters-section.show,
        .site-content .map-search-quick-text.show {
            opacity: 1 !important;
            max-height: 2000px !important;
            transform: translateY(0) !important;
            overflow: visible !important;
        }

        /* Additional layout properties for filters-section when shown */
        .site-content .filters-section.show {
            max-width: 1300px !important;
            margin: 0 auto 20px !important;
            padding: 15px 20px !important;
        }

        /* Quick search text specific margin when shown */


        .map-search-quick-text p {
            color: rgb(76, 75, 66);
            font-family: Onest, sans-serif;
            font-size: 12px;
            font-weight: 500;
            letter-spacing: 3px;
            line-height: 19.2px;
            text-transform: uppercase;
            box-sizing: border-box;
            display: block;
        }

        /* Pagination arrows styling */
        .wiidoo-pagination .prev,
        .wiidoo-pagination .next {
            position: relative;
            text-indent: -9999px;
            overflow: hidden;
            width: 24px;
            height: 24px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .wiidoo-pagination .prev::before,
        .wiidoo-pagination .next::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 20px;
            height: 20px;
            background-image: url('data:image/svg+xml;utf8,<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M7 14.5l5-5 5 5" stroke="%23777" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path></svg>');
            background-repeat: no-repeat;
            background-position: center;
            background-size: contain;
            text-indent: 0;
        }

        /* Rotate arrows correctly */
        .wiidoo-pagination .prev::before {
            transform: translate(-50%, -50%) rotate(90deg);
        }

        .wiidoo-pagination .next::before {
            transform: translate(-50%, -50%) rotate(-90deg);
        }

        /* Hover effects for arrows */
        .wiidoo-pagination li:not(.disabled) .prev:hover::before,
        .wiidoo-pagination li:not(.disabled) .next:hover::before {
            background-image: url('data:image/svg+xml;utf8,<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M7 14.5l5-5 5 5" stroke="%23ea682f" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path></svg>');
        }

        /* Call to Action Section */
        .cta-section {
            position: relative;
            padding: 80px 20px;
            margin-top: 60px;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 400px;
            overflow: hidden;
            background-color: #EA682F;
        }

        .cta-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image: url('https://solvistaproperty.com/wp-content/uploads/2025/02/bgoverlay3.png');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            z-index: 0;
        }

        .cta-content {
            position: relative;
            z-index: 1;
            max-width: 800px;
            text-align: center;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .cta-heading {
            font-family: var(--e-global-typography-secondary-font-family), Sans-serif !important;
            font-size: var(--e-global-typography-secondary-font-size) !important;
            font-weight: var(--e-global-typography-secondary-font-weight) !important;
            text-transform: var(--e-global-typography-secondary-text-transform) !important;
            font-style: var(--e-global-typography-secondary-font-style) !important;
            text-decoration: var(--e-global-typography-secondary-text-decoration) !important;
            line-height: var(--e-global-typography-secondary-line-height) !important;
            letter-spacing: var(--e-global-typography-secondary-letter-spacing) !important;
            color: #FFFFFF !important;
            margin: 0 0 40px 0 !important;
        }

        .cta-description {
            border: none !important;
            box-sizing: border-box !important;
            color: rgb(255, 255, 255) !important;
            display: block !important;
            font-family: Onest, sans-serif !important;
            font-size: 16px !important;
            font-weight: 400 !important;
            line-height: 25.6px !important;
            margin: 0 0 60px 0 !important;
            padding: 0 !important;
            text-align: center !important;
            text-transform: none !important;
        }

        .cta-button.elementor-button {
            background-color: rgb(250, 250, 250) !important;
            border: none !important;
            border-radius: 2px !important;
            box-shadow: none !important;
            box-sizing: border-box !important;
            color: rgb(76, 75, 66) !important;
            cursor: pointer !important;
            display: inline-block !important;
            font-family: Onest, sans-serif !important;
            font-size: 13px !important;
            font-weight: 500 !important;
            height: 43px !important;
            line-height: 13px !important;
            margin: 0 !important;
            padding: 15px 30px !important;
            text-align: center !important;
            text-decoration: none !important;
            text-transform: none !important;
            transition: all 0.3s ease !important;
            vertical-align: baseline !important;
        }

        .cta-button.elementor-button:hover {
            background-color: #2E2118 !important;
            color: #FFFFFF !important;
        }

        .cta-button .elementor-button-content-wrapper {
            display: flex !important;
            align-items: center !important;
            justify-content: center !important;
        }

        .cta-button .elementor-button-text {
            color: inherit !important;
        }

        .cta-section .cta-content .cta-heading {
            font-family: var(--e-global-typography-secondary-font-family), Sans-serif !important;
            font-size: var(--e-global-typography-secondary-font-size) !important;
            font-weight: var(--e-global-typography-secondary-font-weight) !important;
            text-transform: var(--e-global-typography-secondary-text-transform) !important;
            font-style: var(--e-global-typography-secondary-font-style) !important;
            text-decoration: var(--e-global-typography-secondary-text-decoration) !important;
            line-height: var(--e-global-typography-secondary-line-height) !important;
            letter-spacing: var(--e-global-typography-secondary-letter-spacing) !important;
            color: #FFFFFF !important;
            margin: 0 0 40px 0 !important;
        }

        .cta-section .cta-content .cta-description {
            border: none !important;
            box-sizing: border-box !important;
            color: rgb(255, 255, 255) !important;
            display: block !important;
            font-family: Onest, sans-serif !important;
            font-size: 16px !important;
            font-weight: 400 !important;
            line-height: 25.6px !important;
            margin: 0 0 60px 0 !important;
            padding: 0 !important;
            text-align: center !important;
            text-transform: none !important;
        }

        .cta-section .cta-content .cta-button.elementor-button {
            background-color: rgb(250, 250, 250) !important;
            border: none !important;
            border-radius: 2px !important;
            box-shadow: none !important;
            box-sizing: border-box !important;
            color: rgb(76, 75, 66) !important;
            cursor: pointer !important;
            display: inline-block !important;
            font-family: Onest, sans-serif !important;
            font-size: 13px !important;
            font-weight: 500 !important;
            height: 43px !important;
            line-height: 13px !important;
            margin: 0 !important;
            padding: 15px 30px !important;
            text-align: center !important;
            text-decoration: none !important;
            text-transform: none !important;
            transition: all 0.3s ease !important;
            vertical-align: baseline !important;
        }

        .cta-section .cta-content .cta-button.elementor-button:hover {
            background-color: #2E2118 !important;
            color: #FFFFFF !important;
        }

        .cta-section .cta-content .cta-button .elementor-button-content-wrapper {
            display: flex !important;
            align-items: center !important;
            justify-content: center !important;
        }

        .cta-section .cta-content .cta-button .elementor-button-text {
            color: inherit !important;
        }

        /* Fullscreen Properties Layout */
        .property-search-container-fullscreen {
            max-width: 1400px;
            margin: 0 auto;
            width: 100%;
        }

        .property-list-container-fullscreen {
            width: 100%;
            padding: 0;
        }

        .property-list-fullscreen {
            display: flex;
            flex-direction: column;
            gap: 30px;
            padding: 20px 0;
            width: 100%;
        }

        /* Single row property card layout */
        .property-card {
            display: flex;
            max-width: 1400px;
            width: 100%;
            background: #fff;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            cursor: pointer;
        }

        .property-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.15);
        }

        .property-image {
            width: 66.6%;
            flex: 0 0 66.6%;
            position: relative;
            overflow: hidden;
        }

        .property-image img {
            width: 100%;
            height: 300px;
            object-fit: cover;
            transition: transform 0.3s ease;
        }

        .property-card:hover .property-image img {
            transform: scale(1.05);
        }

        .property-details {
            width: 33.4%;
            flex: 0 0 33.4%;
            padding: 20px;
            display: flex;
            flex-direction: column;
            justify-content: flex-start;
            box-sizing: border-box;
        }

        .property-title-container {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 15px;
        }

        .property-title {
            font-family: 'Onest', sans-serif;
            font-size: 18px;
            font-weight: 600;
            color: #333;
            margin: 0;
            line-height: 1.3;
        }

        .property-price {
            font-family: 'Onest', sans-serif;
            font-size: 18px;
            font-weight: 700;
            color: #4C4B42;
            margin: 0;
        }

        .property-description {
            font-family: 'Onest', sans-serif;
            font-size: 14px;
            color: #666;
            line-height: 1.5;
            margin-bottom: 20px;
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .property-features {
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
            margin-bottom: 25px;
        }

        .property-feature {
            display: flex;
            align-items: center;
            gap: 4px;
            font-family: 'Onest', sans-serif;
            font-size: 13px;
            color: #666;
        }

        .property-feature span:first-child {
            font-weight: 600;
            color: #333;
        }

        .property-link {
            font-family: 'Onest', sans-serif;
            font-size: 14px;
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #4C4B42;
            text-decoration: none;
            padding: 10px 20px;
            border: 1px solid #4C4B42;
            border-radius: 4px;
            transition: all 0.3s ease;
            align-self: flex-start;
            margin-top: auto;
        }

        .property-link:hover {
            background: #4C4B42;
            color: #fff;
        }

        /* Responsive adjustments for fullscreen layout */
        @media (max-width: 768px) {
            .property-card {
                flex-direction: column;
            }

            .property-image,
            .property-details {
                width: 100%;
            }

            .property-image img {
                height: 250px;
            }

            .property-details {
                padding: 20px;
            }

            .property-title {
                font-size: 20px;
            }

            .property-price {
                font-size: 24px;
            }

            .property-features {
                gap: 15px;
            }
        }
    </style>
</head>

<body <?php body_class(); ?>>
    <!-- Global Loader -->
    <div class="global-loader" style="display: none;">
        <div class="global-loader-content">
            <div class="global-loader-spinner"></div>
            <div class="global-loader-text">Loading Properties</div>
            <div class="global-loader-subtext">Please wait while we fetch the latest listings...</div>
        </div>
    </div>

    <!-- Add Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"
        integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />

    <!-- Add property search CSS -->
    <link rel="stylesheet" href="<?php echo get_template_directory_uri(); ?>/page-templates/property-map-search.css">

    <script>
        // Global loader functions
        window.showGlobalLoader = function () {
            document.querySelector('.global-loader').style.display = 'flex';
            document.body.style.overflow = 'hidden'; // Prevent scrolling while loading
        }

        window.hideGlobalLoader = function () {
            document.querySelector('.global-loader').style.display = 'none';
            document.body.style.overflow = ''; // Restore scrolling
        }

        // Add loader to all AJAX requests
        jQuery(document).ready(function ($) {
            $(document).ajaxSend(function () {
                window.showGlobalLoader();
            });

            $(document).ajaxComplete(function () {
                window.hideGlobalLoader();
            });

            $(document).ajaxError(function () {
                window.hideGlobalLoader();
            });
        });

        // Auto-select location from URL parameter - IMPROVED VERSION
        document.addEventListener('DOMContentLoaded', function () {
            // Get URL parameters
            const urlParams = new URLSearchParams(window.location.search);
            const locationParam = urlParams.get('Location');

            if (locationParam) {
                // Find the corresponding checkbox
                const locationInput = document.querySelector(`input[name="location"][value="${locationParam}"]`);

                if (locationInput) {
                    // Clear all other location checkboxes first
                    document.querySelectorAll('input[name="location"]').forEach(input => {
                        if (input.value !== 'all') {
                            input.checked = false;
                        }
                    });

                    // Check the selected location
                    locationInput.checked = true;

                    // Update the dropdown display
                    const customSelect = locationInput.closest('.custom-select');
                    if (customSelect) {
                        const selectedText = customSelect.querySelector('.selected-text');
                        if (selectedText) {
                            selectedText.textContent = locationParam;
                            selectedText.setAttribute('data-count', '1');
                        }
                    }

                    // Set global filter (if exists)
                    if (typeof globalFilters !== 'undefined') {
                        globalFilters.location = locationParam;
                    }

                    // Center map on selected location (if map exists)
                    setTimeout(() => {
                        if (window.searchByMap && window.searchByMap.map) {
                            const cityCoordinates = {
                                'Málaga': { lat: 36.7213, lng: -4.4217 },
                                'Marbella': { lat: 36.5101, lng: -4.8824 },
                                'Estepona': { lat: 36.4182, lng: -5.1456 },
                                'Fuengirola': { lat: 36.5394, lng: -4.6245 },
                                'Mijas': { lat: 36.5956, lng: -4.6378 },
                                'Benalmadena': { lat: 36.5982, lng: -4.5148 },
                                'Torremolinos': { lat: 36.6177, lng: -4.5005 },
                                'Antequera': { lat: 37.0196, lng: -4.5599 },
                                'Ronda': { lat: 36.7465, lng: -5.1651 },
                                'Sotogrande': { lat: 36.2814, lng: -5.2714 },
                                'Casares': { lat: 36.3494, lng: -5.3250 },
                                'Benahavis': { lat: 36.5126, lng: -5.0463 }
                            };

                            const coords = cityCoordinates[locationParam];
                            if (coords) {
                                window.searchByMap.map.setView([coords.lat, coords.lng], 14);
                            }
                        }
                    }, 1000); // Give map time to initialize
                }
            }

            // Prevent automatic URL changes by overriding the default behavior
            // Override the URL update function to preserve Location parameter
            const originalPushState = history.pushState;
            const originalReplaceState = history.replaceState;

            function preserveLocationParam(url) {
                if (locationParam && url && !url.toString().includes('Location=')) {
                    const separator = url.toString().includes('?') ? '&' : '?';
                    return url + separator + 'Location=' + encodeURIComponent(locationParam);
                }
                return url;
            }

            history.pushState = function (state, title, url) {
                originalPushState.call(this, state, title, preserveLocationParam(url));
            };

            history.replaceState = function (state, title, url) {
                originalReplaceState.call(this, state, title, preserveLocationParam(url));
            };
        });

        // Prevent automatic PMin parameter addition when Location exists
        document.addEventListener('DOMContentLoaded', function () {
            const urlParams = new URLSearchParams(window.location.search);
            const hasLocation = urlParams.has('Location');
            const hasPMin = urlParams.has('PMin');

            // Only add PMin if Location is not specified or if PMin is explicitly missing
            if (hasLocation && !hasPMin) {
                // Don't automatically add PMin when coming from map links
                return;
            }

            // Original PMin logic only for direct page visits without Location
            if (!hasLocation && !hasPMin) {
                urlParams.set('PMin', '250000');
                urlParams.set('Location', 'Málaga');
                const newUrl = `${window.location.pathname}?${urlParams.toString()}`;
                window.history.replaceState({}, '', newUrl);
            }
        });

        // Filters Toggle Functionality
        document.addEventListener('DOMContentLoaded', function () {
            const quickFiltersToggle = document.getElementById('quick-filters-toggle');
            const searchFiltersToggle = document.getElementById('search-filters-toggle');
            const filtersSection = document.querySelector('.filters-section');
            const quickFiltersSection = document.querySelector('.quick-filters-section');
            const mapSearchQuickText = document.querySelector('.map-search-quick-text');

            let quickFiltersVisible = false;
            let searchFiltersVisible = false;

            // Quick Filters Toggle
            quickFiltersToggle.addEventListener('click', function () {
                const toggleIcon = quickFiltersToggle.querySelector('i');
                quickFiltersVisible = !quickFiltersVisible;

                if (quickFiltersVisible) {
                    // Show quick filters section
                    quickFiltersSection.classList.add('show');
                    mapSearchQuickText.classList.add('show');
                    toggleIcon.classList.remove('fa-plus');
                    toggleIcon.classList.add('fa-minus');
                    quickFiltersToggle.classList.add('expanded');
                } else {
                    // Hide quick filters section
                    quickFiltersSection.classList.remove('show');
                    mapSearchQuickText.classList.remove('show');
                    toggleIcon.classList.remove('fa-minus');
                    toggleIcon.classList.add('fa-plus');
                    quickFiltersToggle.classList.remove('expanded');
                }
            });

            // Search Filters Toggle
            searchFiltersToggle.addEventListener('click', function () {
                const toggleIcon = searchFiltersToggle.querySelector('i');
                searchFiltersVisible = !searchFiltersVisible;

                if (searchFiltersVisible) {
                    // Show search filters section
                    filtersSection.classList.add('show');
                    toggleIcon.classList.remove('fa-plus');
                    toggleIcon.classList.add('fa-minus');
                    searchFiltersToggle.classList.add('expanded');
                } else {
                    // Hide search filters section
                    filtersSection.classList.remove('show');
                    toggleIcon.classList.remove('fa-minus');
                    toggleIcon.classList.add('fa-plus');
                    searchFiltersToggle.classList.remove('expanded');
                }
            });
        });

        // Location Filter Map Centering
        document.addEventListener('DOMContentLoaded', function () {
            // City coordinates mapping (same as URL parameter handling)
            const cityCoordinates = {
                'Málaga': { lat: 36.7213, lng: -4.4217 },
                'Marbella': { lat: 36.5101, lng: -4.8824 },
                'Estepona': { lat: 36.4182, lng: -5.1456 },
                'Fuengirola': { lat: 36.5394, lng: -4.6245 },
                'Mijas': { lat: 36.5956, lng: -4.6378 },
                'Benalmadena': { lat: 36.5982, lng: -4.5148 },
                'Torremolinos': { lat: 36.6177, lng: -4.5005 },
                'Antequera': { lat: 37.0196, lng: -4.5599 },
                'Ronda': { lat: 36.7465, lng: -5.1651 },
                'Sotogrande': { lat: 36.2814, lng: -5.2714 },
                'Casares': { lat: 36.3494, lng: -5.3250 },
                'Benahavis': { lat: 36.5126, lng: -5.0463 },
                // Sub-locations
                'Málaga Centro': { lat: 36.7213, lng: -4.4217 },
                'Málaga Este': { lat: 36.7213, lng: -4.3500 },
                'Puerto de la Torre': { lat: 36.7500, lng: -4.4800 },
                'Puerto Banús': { lat: 36.4845, lng: -4.9507 },
                'Nueva Andalucía': { lat: 36.4900, lng: -4.9600 },
                'The Golden Mile': { lat: 36.5050, lng: -4.9000 },
                'Sierra Blanca': { lat: 36.5200, lng: -4.9200 },
                'New Golden Mile': { lat: 36.4500, lng: -5.1000 },
                'Cancelada': { lat: 36.4600, lng: -5.0800 },
                'Atalaya': { lat: 36.4650, lng: -5.0750 },
                'Los Boliches': { lat: 36.5300, lng: -4.6100 },
                'Carib Playa': { lat: 36.5250, lng: -4.6050 },
                'Mijas Costa': { lat: 36.5800, lng: -4.6400 },
                'La Cala de Mijas': { lat: 36.5400, lng: -4.6800 },
                'Calahonda': { lat: 36.5100, lng: -4.7000 },
                'Benalmadena Costa': { lat: 36.5982, lng: -4.5148 },
                'Arroyo de la Miel': { lat: 36.6100, lng: -4.5200 },
                'Torremolinos Centro': { lat: 36.6177, lng: -4.5005 },
                'La Carihuela': { lat: 36.6200, lng: -4.5100 },
                'Sotogrande Costa': { lat: 36.2814, lng: -5.2714 },
                'Sotogrande Marina': { lat: 36.2900, lng: -5.2600 },
                'Sotogrande Playa': { lat: 36.2750, lng: -5.2800 }
            };

            // Function to center map on selected location
            function centerMapOnLocation(locationName) {
                if (!locationName || locationName === 'all') return;

                const coords = cityCoordinates[locationName];
                if (coords) {
                    // Wait for map to be available
                    const checkMapInterval = setInterval(() => {
                        if (window.searchByMap && window.searchByMap.map) {
                            console.log(`Centering map on ${locationName}:`, coords);
                            window.searchByMap.map.setView([coords.lat, coords.lng], 14);
                            clearInterval(checkMapInterval);
                        } else if (window.enhancedPropertySearch && window.enhancedPropertySearch.map) {
                            console.log(`Centering map on ${locationName}:`, coords);
                            window.enhancedPropertySearch.map.setView([coords.lat, coords.lng], 14);
                            clearInterval(checkMapInterval);
                        }
                    }, 100);

                    // Clear interval after 10 seconds if map not found
                    setTimeout(() => clearInterval(checkMapInterval), 10000);
                } else {
                    console.warn(`Coordinates not found for location: ${locationName}`);
                }
            }

            // Listen for location checkbox changes
            function attachLocationListeners() {
                const locationCheckboxes = document.querySelectorAll('input[name="location"]');

                locationCheckboxes.forEach(checkbox => {
                    checkbox.addEventListener('change', function () {
                        if (this.checked && this.value !== 'all') {
                            // Get the selected location value
                            const selectedLocation = this.value;
                            console.log('Location filter changed to:', selectedLocation);

                            // Center map on the selected location
                            centerMapOnLocation(selectedLocation);
                        }
                    });
                });
            }

            // Attach listeners initially
            attachLocationListeners();

            // Also listen for when filters are shown (in case checkboxes are dynamically created)
            const filtersSection = document.querySelector('.filters-section');
            if (filtersSection) {
                const observer = new MutationObserver(() => {
                    attachLocationListeners();
                });
                observer.observe(filtersSection, { childList: true, subtree: true });
            }

            // Listen for custom filter change events (if your filter system uses them)
            document.addEventListener('locationFilterChanged', function (event) {
                if (event.detail && event.detail.location) {
                    centerMapOnLocation(event.detail.location);
                }
            });
        });
    </script>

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
                <h1>Our Exclusive Listings</h1>
            </div>
            <div class="map-search-subtitle">
                Discover a curated collection of hand-picked, exceptional homes and luxury apartments across the Costa
                del Sol — properties you won't find listed anywhere else, available exclusively through us. Each
                residence is carefully selected for its unique charm, premium quality, and outstanding location.
            </div>

            <!-- Filters Toggle Buttons -->
            <div class="filters-toggle-container">
                <button type="button" class="filters-toggle-button" id="quick-filters-toggle">
                    <i class="fas fa-plus"></i>
                    <span>Quick Search</span>
                </button>
                <div class="map-search-quick-text">
                    <div class="exclusive-text">
                        <div style="display: flex; justify-content: flex-end;">
                            <span style="
    font-family: 'Onest', sans-serif;
    font-size: 14px;
    font-weight: 500;
    text-transform: uppercase;
    font-style: normal;
    line-height: 1.6em;
    letter-spacing: 3px;
    color: #4C4B42;
    display: inline-flex;
    align-items: center;
    gap: 8px;
  ">
                                Premium Selection
                                <i class="fas fa-star exclusive-icon"></i>
                            </span>
                        </div>

                        <style>
                            .exclusive-icon {
                                color: #EA682F;
                                font-size: 18px;
                            }
                        </style>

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

        <!-- Properties Section - Fullscreen -->
        <div class="property-search-container-fullscreen">
            <div class="property-list-container-fullscreen">
                <div id="property-results-heading" class="property-results-heading">
                </div>
                <div id="property-list" class="property-list-fullscreen"></div>
                <div id="pagination" class="pagination-container"></div>
            </div>
            <div id="loading-indicator" class="loading-indicator">
                <div class="loader-container">
                    <div class="loader-spinner"></div>
                    <div class="loader-text">Loading Properties</div>
                    <div class="loader-subtext">Please wait while we fetch the latest listings...</div>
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

    <!-- Enhanced ACF Pro Integration for Live Site -->
    <script>
        // Global configuration for enhanced property search
        window.propertySearchConfig = {
            restUrl: '<?php echo esc_url(rest_url()); ?>',
            nonce: '<?php echo wp_create_nonce("wp_rest"); ?>',
            acfEnabled: <?php echo function_exists('get_field') ? 'true' : 'false'; ?>,
            manualPropertiesCount: <?php
            $manual_count = wp_count_posts('property');
            echo isset($manual_count->publish) ? intval($manual_count->publish) : 0;
            ?>,
            adminUrl: '<?php echo admin_url(); ?>',
            themeUrl: '<?php echo get_template_directory_uri(); ?>',

            // Enhanced endpoints configuration
            endpoints: {
                unified: '<?php echo rest_url('solvista/v1/unified-properties'); ?>',
                manual: '<?php echo rest_url('solvista/v1/enhanced-properties'); ?>',
                api: '<?php echo rest_url('resales/v1/map-properties'); ?>',
                locations: '<?php echo rest_url('resales/v1/get-locations'); ?>',
                propertyTypes: '<?php echo rest_url('resales/v1/get-property-types'); ?>',
                features: '<?php echo rest_url('resales/v1/get-search-features'); ?>'
            },

            // Data source preferences from admin settings
            dataSourcePreference: '<?php echo get_option('property_data_source_preference', 'unified'); ?>',
            apiEnabled: <?php echo get_option('property_api_enabled', 1) ? 'true' : 'false'; ?>,
            manualEnabled: <?php echo get_option('property_manual_enabled', 1) ? 'true' : 'false'; ?>
        };

        // Initialize enhanced search system
        document.addEventListener('DOMContentLoaded', function () {
            if (typeof EnhancedSearchByMap !== 'undefined') {
                console.log('Initializing Enhanced Property Search System...');

                // Create enhanced search instance
                window.enhancedPropertySearch = new EnhancedSearchByMap({
                    mapId: 'map',
                    defaultLocation: [36.7213, -4.4217], // Costa del Sol default
                    defaultZoom: 10,
                    config: window.propertySearchConfig
                });

                // Initialize the system
                window.enhancedPropertySearch.initialize();

                // Override the original searchByMap if it exists
                if (typeof window.searchByMap !== 'undefined') {
                    console.log('Enhanced system replacing original...');
                    window.searchByMap = window.enhancedPropertySearch;
                }

                console.log('Enhanced Property Search initialized successfully!');
                console.log('Data sources available:', {
                    manual: window.propertySearchConfig.manualEnabled,
                    api: window.propertySearchConfig.apiEnabled,
                    preference: window.propertySearchConfig.dataSourcePreference
                });
            } else {
                console.warn('Enhanced Property Search not available, falling back to original system');
            }
        });
    </script>

    <!-- Include enhanced property search script for live integration -->
    <script
        src="<?php echo get_template_directory_uri(); ?>/page-templates/property-search-custom.js?v=<?php echo time(); ?>"></script>

    <!-- Include reference filter script -->
    <script
        src="<?php echo get_template_directory_uri(); ?>/page-templates/reference-filter.js?v=<?php echo time(); ?>"></script>

    <!-- Enhanced search custom script -->
    <script
        src="<?php echo get_template_directory_uri(); ?>/page-templates/property-search-enhanced-cache.js?v=<?php echo time(); ?>"></script>

    <!-- Display Properties Script -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Global variables
            let allPropertiesData = null;
            let currentFilters = {};

            // Function to fetch exclusive properties using the existing enhanced search system
            async function fetchExclusiveProperties() {
                try {
                    window.showGlobalLoader();
                    
                    // Check if enhanced property search is available
                    if (window.enhancedPropertySearch && typeof window.enhancedPropertySearch.searchProperties === 'function') {
                        console.log('Using Enhanced Property Search system...');
                        
                        // Get URL parameters for filtering
                        const urlParams = getUrlParams();
                        
                        // Build search criteria for enhanced search
                        const searchCriteria = {
                            exclusive_only: true, // This will be our exclusive filter
                        };
                        
                        // Add filters from URL parameters
                        if (urlParams.location) {
                            searchCriteria.location = urlParams.location;
                        }
                        if (urlParams.minPrice) {
                            searchCriteria.min_price = urlParams.minPrice;
                        }
                        if (urlParams.maxPrice) {
                            searchCriteria.max_price = urlParams.maxPrice;
                        }
                        if (urlParams.propertyType) {
                            searchCriteria.property_type = urlParams.propertyType;
                        }
                        if (urlParams.bedrooms) {
                            searchCriteria.bedrooms = urlParams.bedrooms;
                        }
                        if (urlParams.bathrooms) {
                            searchCriteria.bathrooms = urlParams.bathrooms;
                        }
                        
                        console.log('Search criteria:', searchCriteria);
                        
                        // Use the enhanced search system
                        const searchResults = await window.enhancedPropertySearch.searchProperties(searchCriteria);
                        
                        if (searchResults && searchResults.properties) {
                            console.log('Enhanced search returned', searchResults.properties.length, 'properties');
                            allPropertiesData = searchResults;
                            return searchResults;
                        }
                    }
                    
                    // Fallback: Try to get cached properties from the enhanced system
                    console.log('Enhanced Property Search not available, checking for cached data...');
                    
                    if (window.enhancedPropertySearch && window.enhancedPropertySearch.cachedProperties) {
                        console.log('Using cached properties from enhanced search...');
                        const cachedData = {
                            properties: window.enhancedPropertySearch.cachedProperties.filter(property => 
                                property.for_sale && (property.price > 0 || property.sale_price > 0)
                            ),
                            pagination: {
                                total: window.enhancedPropertySearch.cachedProperties.length,
                                pages: 1,
                                current_page: 1,
                                per_page: window.enhancedPropertySearch.cachedProperties.length
                            },
                            source: 'enhanced-cache',
                            is_cache_response: true
                        };
                        
                        allPropertiesData = cachedData;
                        return cachedData;
                    }
                    
                    // Final fallback: Use the sample data that was working before
                    console.log('No enhanced search available, using sample data...');
                    const sampleData = {
                        "properties": [
                            {
                                "id": 4287,
                                "title": "Budget Apartment Fuengirola",
                                "url": "https://solvistaproperty.com/property/budget-apartment-fuengirola/",
                                "description": "Cozy beachfront apartment, perfect for investment.",
                                "thumbnail": false,
                                "location": "Fuengirola",
                                "type": "Apartment",
                                "bedrooms": 2,
                                "bathrooms": 1,
                                "price": 295000,
                                "sale_price": 295000,
                                "currency": "EUR",
                                "for_sale": true,
                                "reference": "MAN-4287",
                                "propertyUrl": "https://solvistaproperty.com/property/budget-apartment-fuengirola/",
                                "province": "Fuengirola",
                                "country": "Spain",
                                "propertyType": "Apartment"
                            },
                            {
                                "id": 4286,
                                "title": "Family Villa San Pedro",
                                "url": "https://solvistaproperty.com/property/family-villa-san-pedro/",
                                "description": "Spacious family villa with garden and pool.",
                                "thumbnail": false,
                                "location": "San Pedro de Alcántara",
                                "type": "House",
                                "bedrooms": 4,
                                "bathrooms": 3,
                                "price": 695000,
                                "sale_price": 695000,
                                "currency": "EUR",
                                "for_sale": true,
                                "reference": "MAN-4286",
                                "propertyUrl": "https://solvistaproperty.com/property/family-villa-san-pedro/",
                                "province": "San Pedro de Alcántara",
                                "country": "Spain",
                                "propertyType": "House"
                            },
                            {
                                "id": 4285,
                                "title": "Luxury Penthouse Puerto Banús",
                                "url": "https://solvistaproperty.com/property/luxury-penthouse-puerto-banus/",
                                "description": "Exceptional penthouse apartment in Puerto Banús with sea views.",
                                "thumbnail": false,
                                "location": "Marbella",
                                "type": "Apartment",
                                "bedrooms": 4,
                                "bathrooms": 3,
                                "price": 1850000,
                                "sale_price": 1850000,
                                "currency": "EUR",
                                "for_sale": true,
                                "reference": "MAN-4285",
                                "propertyUrl": "https://solvistaproperty.com/property/luxury-penthouse-puerto-banus/",
                                "province": "Marbella",
                                "country": "Spain",
                                "propertyType": "Apartment"
                            }
                        ],
                        "pagination": {
                            "total": 3,
                            "pages": 1,
                            "current_page": 1,
                            "per_page": 3
                        },
                        "source": "sample",
                        "is_cache_response": false
                    };
                    
                    allPropertiesData = sampleData;
                    return sampleData;
                    
                } catch (error) {
                    console.error('Error in fetchExclusiveProperties:', error);
                    
                    // Return empty data on error
                    const fallbackData = {
                        properties: [],
                        pagination: { total: 0, pages: 0, current_page: 1, per_page: 0 },
                        source: 'error-fallback',
                        error: error.message
                    };
                    
                    allPropertiesData = fallbackData;
                    return fallbackData;
                } finally {
                    window.hideGlobalLoader();
                }
            }

            // Function to format price
            function formatPrice(price, currency = 'EUR') {
                if (!price || price === 0) return 'Price on Request';
                return new Intl.NumberFormat('en-US', {
                    style: 'currency',
                    currency: currency,
                    minimumFractionDigits: 0,
                    maximumFractionDigits: 0
                }).format(price);
            }

            // Function to create property card HTML
            function createPropertyCard(property) {
                const price = formatPrice(property.price || property.sale_price, property.currency);
                const location = property.location || property.province || 'Location not specified';
                const bedrooms = property.bedrooms || property.beds || 0;
                const bathrooms = property.bathrooms || property.baths || 0;
                const propertyType = property.type || property.propertyType || 'Property';
                const propertySize = property.propertySize || property.built || property.area || 0;
                const reference = property.reference || property.property_reference || '';

                // Use placeholder image if no thumbnail
                const imageUrl = property.thumbnail || 'https://via.placeholder.com/400x250/f0f0f0/666666?text=No+Image';

                return `
                    <div class="property-card" data-property-id="${property.id}">
                        <div class="property-image">
                            <img src="${imageUrl}" alt="${property.title}" loading="lazy">
                        </div>
                        <div class="property-details">
                            <div class="property-title-container">
                                <div class="property-title">${location}</div>
                                <div class="property-price">${price}</div>
                            </div>
                            <div class="property-description">${property.description || property.title}</div>
                            <div class="property-features">
                                <div class="property-feature">
                                    <span>${bedrooms}</span> <span>Bedrooms</span>
                                </div>
                                <div class="property-feature">
                                    <span>${bathrooms}</span> <span>Bathrooms</span>
                                </div>
                                ${propertySize > 0 ? `<div class="property-feature">
                                    <span>${propertySize}</span> <span>sq ft</span>
                                </div>` : ''}
                                ${reference ? `<div class="property-feature">
                                    <span>${reference}</span> <span>refid</span>
                                </div>` : ''}
                            </div>
                            <a href="${property.url || property.propertyUrl}" class="property-link" target="_blank">View Details</a>
                        </div>
                    </div>
                `;
            }

            // Function to display properties
            function displayProperties(data) {
                const propertyList = document.getElementById('property-list');
                const resultsCount = document.getElementById('results-count');

                if (!propertyList) {
                    console.error('Property list container not found');
                    return;
                }

                // Update results count
                if (resultsCount) {
                    resultsCount.textContent = data.pagination.total;
                }

                // Clear existing properties
                propertyList.innerHTML = '';

                // Filter out properties that are not for sale or have no price
                const validProperties = data.properties.filter(property =>
                    property.for_sale && (property.price > 0 || property.sale_price > 0)
                );

                if (validProperties.length === 0) {
                    propertyList.innerHTML = `
                        <div style="grid-column: 1 / -1; text-align: center; padding: 40px;">
                            <h3>No properties found</h3>
                            <p>Please adjust your search criteria.</p>
                        </div>
                    `;
                    return;
                }

                // Create and append property cards
                validProperties.forEach(property => {
                    const propertyCard = createPropertyCard(property);
                    propertyList.innerHTML += propertyCard;
                });

                // Add click handlers for property cards
                document.querySelectorAll('.property-card').forEach(card => {
                    card.addEventListener('click', function (e) {
                        if (!e.target.closest('.property-link')) {
                            const link = this.querySelector('.property-link');
                            if (link) {
                                window.open(link.href, '_blank');
                            }
                        }
                    });
                });
            }

            // Function to get URL parameters
            function getUrlParams() {
                const urlParams = new URLSearchParams(window.location.search);
                return {
                    location: urlParams.get('Location'),
                    minPrice: urlParams.get('PMin') ? parseInt(urlParams.get('PMin')) : null,
                    maxPrice: urlParams.get('PMax') ? parseInt(urlParams.get('PMax')) : null,
                    propertyType: urlParams.get('PropertyType'),
                    bedrooms: urlParams.get('Bedrooms') ? parseInt(urlParams.get('Bedrooms')) : null,
                    bathrooms: urlParams.get('Bathrooms') ? parseInt(urlParams.get('Bathrooms')) : null
                };
            }

            // Function to filter properties based on criteria
            function filterProperties(properties, filters) {
                return properties.filter(property => {
                    // Check if property is for sale and has a valid price
                    if (!property.for_sale || (!property.price && !property.sale_price)) {
                        return false;
                    }

                    const propertyPrice = property.price || property.sale_price;
                    const propertyLocation = property.location || property.province || '';
                    const propertyType = property.type || property.propertyType || '';
                    const propertyBedrooms = property.bedrooms || property.beds || 0;
                    const propertyBathrooms = property.bathrooms || property.baths || 0;

                    // Location filter
                    if (filters.location && propertyLocation.toLowerCase() !== filters.location.toLowerCase()) {
                        return false;
                    }

                    // Price filters
                    if (filters.minPrice && propertyPrice < filters.minPrice) {
                        return false;
                    }
                    if (filters.maxPrice && propertyPrice > filters.maxPrice) {
                        return false;
                    }

                    // Property type filter
                    if (filters.propertyType && propertyType.toLowerCase() !== filters.propertyType.toLowerCase()) {
                        return false;
                    }

                    // Bedrooms filter
                    if (filters.bedrooms && propertyBedrooms < filters.bedrooms) {
                        return false;
                    }

                    // Bathrooms filter
                    if (filters.bathrooms && propertyBathrooms < filters.bathrooms) {
                        return false;
                    }

                    return true;
                });
            }

            // Function to update results count and heading
            function updateResultsDisplay(filteredProperties, filters) {
                const resultsHeading = document.getElementById('property-results-heading');
                const resultsCount = document.getElementById('results-count');

                if (resultsHeading) {
                    let filterInfo = [];

                    if (filters.location) {
                        filterInfo.push(`in ${filters.location}`);
                    }
                    if (filters.minPrice) {
                        filterInfo.push(`from ${formatPrice(filters.minPrice)}`);
                    }
                    if (filters.maxPrice) {
                        filterInfo.push(`up to ${formatPrice(filters.maxPrice)}`);
                    }
                    if (filters.propertyType) {
                        filterInfo.push(`${filters.propertyType}s`);
                    }
                }

                if (resultsCount) {
                    resultsCount.textContent = filteredProperties.length;
                }
            }

                        // Function to apply filters and display results
            async function applyFiltersAndDisplay() {
                const filters = getUrlParams();
                currentFilters = filters;
                
                // If we don't have data yet, fetch it
                if (!allPropertiesData) {
                    allPropertiesData = await fetchExclusiveProperties();
                }
                
                // Apply client-side filtering to the fetched data
                const filteredProperties = filterProperties(allPropertiesData.properties, filters);
                
                // Update the data object with filtered results
                const filteredData = {
                    ...allPropertiesData,
                    properties: filteredProperties,
                    pagination: {
                        ...allPropertiesData.pagination,
                        total: filteredProperties.length
                    }
                };
                
                updateResultsDisplay(filteredProperties, filters);
                displayProperties(filteredData);
                
                console.log('Applied filters:', filters);
                console.log('Filtered properties:', filteredProperties.length, 'out of', allPropertiesData.properties.length);
            }

            // Function to handle filter form changes
            function setupFilterHandlers() {
                // Listen for changes in filter checkboxes and inputs
                document.addEventListener('change', function (e) {
                    if (e.target.matches('input[name="location"], input[name="property_type"], input[name="bedrooms"], input[name="bathrooms"], input[name="min_price"], input[name="max_price"]')) {
                        // Debounce the filter updates to avoid too many API calls
                        clearTimeout(window.filterTimeout);
                        window.filterTimeout = setTimeout(() => {
                            updateUrlAndFilter();
                        }, 300);
                    }
                });

                // Listen for quick filter button clicks
                document.addEventListener('click', function (e) {
                    if (e.target.matches('.quick-filter-button')) {
                        e.preventDefault();
                        const filterType = e.target.dataset.filter;
                        handleQuickFilter(filterType);
                    }
                });

                // Listen for price slider changes
                document.addEventListener('input', function (e) {
                    if (e.target.matches('#min-price-slider, #max-price-slider')) {
                        clearTimeout(window.priceTimeout);
                        window.priceTimeout = setTimeout(() => {
                            updateUrlAndFilter();
                        }, 500);
                    }
                });
            }

                        // Function to update URL parameters and apply filters
            function updateUrlAndFilter() {
                const url = new URL(window.location);
                
                // Get current form values from custom dropdowns
                const locationCheckboxes = document.querySelectorAll('input[name="location"]:checked:not([value="all"])');
                const propertyTypeCheckboxes = document.querySelectorAll('input[name="property_type"]:checked:not([value="all"])');
                const bedroomsCheckboxes = document.querySelectorAll('input[name="bedrooms"]:checked:not([value="all"])');
                const bathroomsCheckboxes = document.querySelectorAll('input[name="bathrooms"]:checked:not([value="all"])');
                const minPriceInput = document.querySelector('input[name="min_price"]');
                const maxPriceInput = document.querySelector('input[name="max_price"]');
                
                // Update URL parameters for location
                if (locationCheckboxes.length > 0) {
                    // For now, use the first selected location (can be enhanced for multiple)
                    url.searchParams.set('Location', locationCheckboxes[0].value);
                } else {
                    url.searchParams.delete('Location');
                }
                
                // Update URL parameters for property type
                if (propertyTypeCheckboxes.length > 0) {
                    url.searchParams.set('PropertyType', propertyTypeCheckboxes[0].value);
                } else {
                    url.searchParams.delete('PropertyType');
                }
                
                // Update URL parameters for bedrooms
                if (bedroomsCheckboxes.length > 0) {
                    url.searchParams.set('Bedrooms', bedroomsCheckboxes[0].value);
                } else {
                    url.searchParams.delete('Bedrooms');
                }
                
                // Update URL parameters for bathrooms
                if (bathroomsCheckboxes.length > 0) {
                    url.searchParams.set('Bathrooms', bathroomsCheckboxes[0].value);
                } else {
                    url.searchParams.delete('Bathrooms');
                }
                
                // Update URL parameters for price range
                if (minPriceInput && minPriceInput.value) {
                    url.searchParams.set('PMin', minPriceInput.value);
                } else {
                    url.searchParams.delete('PMin');
                }
                
                if (maxPriceInput && maxPriceInput.value) {
                    url.searchParams.set('PMax', maxPriceInput.value);
                } else {
                    url.searchParams.delete('PMax');
                }
                
                // Update URL without page reload
                window.history.pushState({}, '', url);
                
                // Apply filters
                applyFiltersAndDisplay();
            }

            // Function to handle quick filter buttons
            function handleQuickFilter(filterType) {
                const url = new URL(window.location);

                // Set specific filters based on quick filter type
                switch (filterType) {
                    case 'new-development':
                        // Could filter by year or specific criteria
                        break;
                    case 'frontline-beach':
                        // Could filter by location or features
                        url.searchParams.set('Location', 'Marbella'); // Example
                        break;
                    case 'frontline-golf':
                        // Could filter by location or features
                        url.searchParams.set('Location', 'Marbella'); // Example
                        break;
                    case 'luxury':
                        url.searchParams.set('PMin', '1000000');
                        break;
                    case 'investment':
                        url.searchParams.set('PMax', '500000');
                        break;
                }

                // Update URL and apply filters
                window.history.pushState({}, '', url);
                applyFiltersAndDisplay();
            }

            // Toggle functionality for filter sections
            function setupToggleButtons() {
                const quickFiltersToggle = document.getElementById('quick-filters-toggle');
                const searchFiltersToggle = document.getElementById('search-filters-toggle');
                const quickFiltersSection = document.querySelector('.quick-filters-section');
                const filtersSection = document.querySelector('.filters-section');
                const mapSearchQuickText = document.querySelector('.map-search-quick-text');

                let quickFiltersVisible = false;
                let searchFiltersVisible = false;

                // Quick Filters Toggle
                if (quickFiltersToggle) {
                    quickFiltersToggle.addEventListener('click', function () {
                        quickFiltersVisible = !quickFiltersVisible;
                        const toggleIcon = this.querySelector('i');
                        const toggleText = this.querySelector('span');

                        if (quickFiltersVisible) {
                            // Show quick filters and quick search text
                            if (quickFiltersSection) {
                                quickFiltersSection.classList.add('visible');
                                quickFiltersSection.style.display = 'block';
                            }
                            if (mapSearchQuickText) {
                                mapSearchQuickText.classList.add('visible');
                                mapSearchQuickText.style.display = 'block';
                            }

                            // Update button appearance
                            toggleIcon.classList.remove('fa-plus');
                            toggleIcon.classList.add('fa-minus');
                            toggleText.textContent = 'Hide Quick Search';
                        } else {
                            // Hide quick filters and quick search text
                            if (quickFiltersSection) {
                                quickFiltersSection.classList.remove('visible');
                                quickFiltersSection.style.display = 'none';
                            }
                            if (mapSearchQuickText) {
                                mapSearchQuickText.classList.remove('visible');
                                mapSearchQuickText.style.display = 'none';
                            }

                            // Update button appearance
                            toggleIcon.classList.remove('fa-minus');
                            toggleIcon.classList.add('fa-plus');
                            toggleText.textContent = 'Quick Search';
                        }
                    });
                }

                // Search Filters Toggle
                if (searchFiltersToggle) {
                    searchFiltersToggle.addEventListener('click', function () {
                        searchFiltersVisible = !searchFiltersVisible;
                        const toggleIcon = this.querySelector('i');
                        const toggleText = this.querySelector('span');

                        if (searchFiltersVisible) {
                            // Show search filters section
                            if (filtersSection) {
                                filtersSection.classList.add('visible');
                                filtersSection.style.display = 'block';
                            }

                            // Update button appearance
                            toggleIcon.classList.remove('fa-plus');
                            toggleIcon.classList.add('fa-minus');
                            toggleText.textContent = 'Hide Search Filters';
                        } else {
                            // Hide search filters section
                            if (filtersSection) {
                                filtersSection.classList.remove('visible');
                                filtersSection.style.display = 'none';
                            }

                            // Update button appearance
                            toggleIcon.classList.remove('fa-minus');
                            toggleIcon.classList.add('fa-plus');
                            toggleText.textContent = 'Search Filters';
                        }
                    });
                }

                // Initially hide both sections
                if (quickFiltersSection) {
                    quickFiltersSection.style.display = 'none';
                }
                if (filtersSection) {
                    filtersSection.style.display = 'none';
                }
                if (mapSearchQuickText) {
                    mapSearchQuickText.style.display = 'none';
                }
            }

            // Custom dropdown functionality
            function setupCustomDropdowns() {
                document.querySelectorAll('.custom-select').forEach(function(dropdown) {
                    const header = dropdown.querySelector('.select-header');
                    const dropdownMenu = dropdown.querySelector('.select-dropdown');
                    const selectedText = dropdown.querySelector('.selected-text');
                    const arrow = dropdown.querySelector('.select-arrow');
                    const checkboxes = dropdown.querySelectorAll('input[type="checkbox"]');
                    const searchInput = dropdown.querySelector('.search-box input');

                    // Toggle dropdown
                    header.addEventListener('click', function(e) {
                        e.preventDefault();
                        e.stopPropagation();
                        
                        // Close other dropdowns
                        document.querySelectorAll('.custom-select').forEach(function(otherDropdown) {
                            if (otherDropdown !== dropdown) {
                                otherDropdown.classList.remove('open');
                            }
                        });
                        
                        // Toggle current dropdown
                        dropdown.classList.toggle('open');
                    });

                    // Handle checkbox changes
                    checkboxes.forEach(function(checkbox) {
                        checkbox.addEventListener('change', function() {
                            updateSelectedText(dropdown);
                            
                            // Handle "All" checkbox logic
                            if (checkbox.value === 'all') {
                                const otherCheckboxes = dropdown.querySelectorAll('input[type="checkbox"]:not([value="all"])');
                                otherCheckboxes.forEach(function(otherCheckbox) {
                                    otherCheckbox.checked = checkbox.checked;
                                });
                            } else {
                                // If any individual checkbox is unchecked, uncheck "All"
                                const allCheckbox = dropdown.querySelector('input[value="all"]');
                                if (allCheckbox && !checkbox.checked) {
                                    allCheckbox.checked = false;
                                }
                                
                                // If all individual checkboxes are checked, check "All"
                                const individualCheckboxes = dropdown.querySelectorAll('input[type="checkbox"]:not([value="all"])');
                                const allIndividualChecked = Array.from(individualCheckboxes).every(cb => cb.checked);
                                if (allCheckbox && allIndividualChecked) {
                                    allCheckbox.checked = true;
                                }
                            }
                        });
                    });

                    // Search functionality
                    if (searchInput) {
                        searchInput.addEventListener('input', function() {
                            const searchTerm = this.value.toLowerCase();
                            const options = dropdown.querySelectorAll('.checkbox-wrapper-4');
                            
                            options.forEach(function(option) {
                                const label = option.querySelector('label span');
                                if (label) {
                                    const text = label.textContent.toLowerCase();
                                    if (text.includes(searchTerm)) {
                                        option.style.display = 'block';
                                    } else {
                                        option.style.display = 'none';
                                    }
                                }
                            });
                        });
                    }
                });

                // Close dropdowns when clicking outside
                document.addEventListener('click', function(e) {
                    if (!e.target.closest('.custom-select')) {
                        document.querySelectorAll('.custom-select').forEach(function(dropdown) {
                            dropdown.classList.remove('open');
                        });
                    }
                });
            }

            // Update selected text for dropdowns
            function updateSelectedText(dropdown) {
                const selectedText = dropdown.querySelector('.selected-text');
                const checkboxes = dropdown.querySelectorAll('input[type="checkbox"]:checked:not([value="all"])');
                const allCheckbox = dropdown.querySelector('input[value="all"]');
                
                if (allCheckbox && allCheckbox.checked) {
                    selectedText.textContent = dropdown.dataset.filter === 'location' ? 'All Locations' : 
                                            dropdown.dataset.filter === 'property_type' ? 'All Types' :
                                            dropdown.dataset.filter === 'bedrooms' ? 'All Bedrooms' :
                                            dropdown.dataset.filter === 'bathrooms' ? 'All Bathrooms' : 'All';
                    selectedText.setAttribute('data-count', 'all');
                } else if (checkboxes.length === 0) {
                    selectedText.textContent = dropdown.dataset.filter === 'location' ? 'Locations' : 
                                            dropdown.dataset.filter === 'property_type' ? 'Property Type' :
                                            dropdown.dataset.filter === 'bedrooms' ? 'Bedrooms' :
                                            dropdown.dataset.filter === 'bathrooms' ? 'Bathrooms' : 'Select';
                    selectedText.removeAttribute('data-count');
                } else if (checkboxes.length === 1) {
                    selectedText.textContent = checkboxes[0].value;
                    selectedText.setAttribute('data-count', '1');
                } else {
                    selectedText.textContent = checkboxes[0].value;
                    selectedText.setAttribute('data-count', checkboxes.length);
                }
            }

            // Price range sliders functionality
            function setupPriceSliders() {
                const minPriceSlider = document.getElementById('min-price-slider');
                const maxPriceSlider = document.getElementById('max-price-slider');
                const minPriceInput = document.getElementById('min-price-input');
                const maxPriceInput = document.getElementById('max-price-input');
                const minPriceDisplay = document.getElementById('min-price-display');
                const maxPriceDisplay = document.getElementById('max-price-display');

                if (minPriceSlider && maxPriceSlider) {
                    // Update displays when sliders change
                    minPriceSlider.addEventListener('input', function() {
                        const value = parseInt(this.value);
                        if (minPriceDisplay) minPriceDisplay.textContent = formatPrice(value);
                        if (minPriceInput) minPriceInput.value = value;
                        
                        // Ensure min doesn't exceed max
                        const maxValue = parseInt(maxPriceSlider.value);
                        if (value > maxValue) {
                            maxPriceSlider.value = value;
                            if (maxPriceDisplay) maxPriceDisplay.textContent = formatPrice(value);
                            if (maxPriceInput) maxPriceInput.value = value;
                        }
                    });

                    maxPriceSlider.addEventListener('input', function() {
                        const value = parseInt(this.value);
                        if (maxPriceDisplay) maxPriceDisplay.textContent = formatPrice(value);
                        if (maxPriceInput) maxPriceInput.value = value;
                        
                        // Ensure max doesn't go below min
                        const minValue = parseInt(minPriceSlider.value);
                        if (value < minValue) {
                            minPriceSlider.value = value;
                            if (minPriceDisplay) minPriceDisplay.textContent = formatPrice(value);
                            if (minPriceInput) minPriceInput.value = value;
                        }
                    });
                }
            }

            // Initialize everything
            setupToggleButtons();
            setupCustomDropdowns();
            setupPriceSliders();
            setupFilterHandlers();
            applyFiltersAndDisplay();
        });
    </script>

</body>

</html>