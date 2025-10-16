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
        /* Proper media rules for mobile/desktop quick filters */
        @media (max-width: 768px) {
            .site-content .quick-filters-section.desktop { display: none !important; }
        }
        @media (min-width: 769px) {
            .site-content .quick-filters-section.mobile { display: none !important; }
            /* Ensure desktop quick filters are hidden until toggled */
            .site-content .quick-filters-section.desktop { 
                opacity: 0 !important;
                max-height: 0 !important;
                overflow: hidden !important;
                transform: translateY(-20px) !important;
                display: block !important;
            }
            .site-content .quick-filters-section.desktop.show { 
                opacity: 1 !important;
                max-height: 2000px !important;
                overflow: visible !important;
                transform: translateY(0) !important;
            }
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
            display: none;
            transition: all 0.3s ease;
        }

        .map-search-quick-text.show {
            display: block;
            animation: fadeInDown 0.3s ease;
        }

        @keyframes fadeInDown {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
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
            font-family: Onest, sans-serif;
            font-weight: 500;

            span {
                font-size: 13px;
                line-height: 20.8px;
                letter-spacing: 3px;
                padding: 3px 3px;
                font-weight: 500;
            }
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

        .page-template-property-exclusive-offers div .ekit-template-content-header>div {
            background-color: black !important;
            padding-bottom: 80px;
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
            display: flex;
            flex-direction: row;
            justify-content: flex-start;
            align-items: center;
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
        }

        .quick-filters-row {
            display: flex;
            flex-wrap: wrap;
            gap: 25px;
            align-items: center;
        }

        .quick-filter-button {
            display: inline-flex;
            align-items: center;
            background: #EA682F;
            border: 2px solid transparent;
            border-radius: 2px;
            color: white;
            text-decoration: none;
            font-size: 13px;
            font-weight: 500;
            letter-spacing: 1px;
            transition: all 0.3s ease;
            cursor: pointer;
            white-space: nowrap;
            margin-right: 15px;
            box-sizing: border-box;
            position: relative;
            outline: none;
        }

        .quick-filter-button:hover,
        .quick-filter-button:focus {
            background: transparent;
            border-color: #EA682F;
            color: #4C4B42;
            outline: 2px solid transparent;
            box-shadow: 0 0 0 2px #EA682F;
        }

        .quick-filter-button.active {
            background: #EA682F;
            border-color: transparent;
            color: white;
        }

        .quick-filter-button:focus {
            outline: 2px solid #EA682F;
            outline-offset: 2px;
        }

        .quick-filter-button::before {
            content: "/ ";
            margin-right: 5px;
            font-weight: 300;
        }

        .quick-filter-button:not(.active)::before {
            color: white;
        }

        .quick-filter-button.active::before {
            color: white;
        }

        .quick-filter-divider {
            display: none;
        }

        .quick-filters-divider {
            border: none;
            height: 1px;
            background-color: var(--e-global-color-secondary);
            margin: 20px 0;
        }

        .quick-filter-button span {
            font-size: 13px;
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        /* Clear filters button styles */
        .clear-filters-row {
            display: flex;
            justify-content: flex-end;
            max-height: 36px;
        }

        .clear-all-filters {
            color: #777 !important;
            border: 2px solid #777 !important;
            border-radius: 2px !important;
            font-size: 13px;
            font-weight: 700;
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

        /* Tablet adjustments */
        @media (max-width: 1024px) {
            .quick-filters-section {
                margin-left: 15px;
                padding: 0 15px;
            }

            .quick-filters-row {
                gap: 10px;
                justify-content: flex-start;
                flex-wrap: wrap;
            }

            .quick-filter-button {
                margin-right: 8px;
                min-height: 44px;
                font-size: 12px;
            }
        }

        /* Mobile adjustments - WCAG AA compliant */
        @media (max-width: 768px) {
            /* Show quick filters by default on mobile */
            .site-content .quick-filters-section {
                display: block !important;
                opacity: 1 !important;
                max-height: 2000px !important;
                transform: translateY(0) !important;
                overflow: visible !important;
                padding-left: 0 !important;
                padding-right: 0 !important;
            }

            /* Move and style quick-text under quick filters */
            .map-search-quick-text {
                display: block !important;
                margin: 0 !important;
                padding: 0 !important;
            }

            /* Hide top toggle row and show detailed search toggle below quick filters */
            
            .filters-toggle-container-2 {
                display: flex !important;
                justify-content: flex-start !important;
                align-items: flex-start !important;
                margin: 0 !important;
                padding-left: 20px !important;
                padding-right: 20px !important;
                z-index: 2;
                position: relative;
            }
            main .site-content .filters-section.show {
                padding: 15px 20px !important;
            }
            .basic-filters-grid,
            .advanced-filters-grid {
                grid-template-columns: 1fr;
            }

            /* Filters panel styling on mobile */
            .site-content .filters-section.show {
                padding-left: 20px !important;
                padding-right: 20px !important;
                background: transparent !important;
                box-shadow: none !important;
                border: none !important;
            }

            .quick-filters-section {
                margin-left: 0;
                padding: 0 15px;
                margin-bottom: 20px;
            }

            .quick-filters-row {
                gap: 12px;
                flex-direction: column;
                align-items: stretch;
                padding: 0;
            }

            .quick-filter-button {
                font-size: 16px;
                margin-right: 0;
                margin-bottom: 8px;
                min-height: 48px;
                justify-content: flex-start;
                text-align: left;
                width: 100%;
                max-width: none;
                border-radius: 4px;
                font-weight: 600;
            }

            .quick-filter-button span {
                font-size: 16px;
                font-weight: 600;
            }

            .quick-filter-button::before {
                font-size: 16px;
                margin-right: 8px;
            }

            /* Enhanced focus visibility for accessibility */
            .quick-filter-button:focus {
                outline: 3px solid #EA682F;
                outline-offset: 3px;
                box-shadow: 0 0 0 3px rgba(234, 104, 47, 0.3);
            }

            /* Improve touch target spacing */
            .quick-filter-button:not(:last-child) {
                margin-bottom: 12px;
            }

            /* Better contrast for hover states on mobile */
            .quick-filter-button:hover {
                background: #d85a29;
                border-color: #d85a29;
                color: white;
                transform: none;
            }

            /* Active state improvements */
            .quick-filter-button.active {
                background: #d85a29;
                box-shadow: 0 2px 8px rgba(234, 104, 47, 0.3);
            }
        }

        /* Small mobile devices */
        @media (max-width: 480px) {
            .quick-filters-section {
                padding: 0 10px;
            }

            .quick-filter-button {
                min-height: 52px;
                font-size: 15px;
            }

            .quick-filter-button span {
                font-size: 15px;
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
            width: 222.5px;
            transition: all 0.2s ease;
            display: flex;
            align-items: center;
            gap: 8px;
            height: 36px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        @media (max-width: 768px) {
            .search-properties-button {
                font-size: 13px;
                padding:9px 0 10px 0 !important
            }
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
            padding: 15px 0;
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
            padding: 15px 0 !important;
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

        /* Marker highlighting and animation styles */
        .custom-marker {
            transition: all 0.3s ease;
            z-index: 1000;
        }

        .custom-marker.marker-active {
            z-index: 1001 !important;
            transform: scale(1.3) !important;
            filter: drop-shadow(0 0 12px rgba(234, 104, 47, 1)) !important;
            position: relative !important;
        }

        .custom-marker.marker-active .price-marker {
            background-color: #ea682f !important;
            color: white !important;
            box-shadow: 0 0 15px rgba(234, 104, 47, 0.8) !important;
            font-weight: bold !important;
        }

        /* Bounce animation for markers */
        @keyframes markerBounce {

            0%,
            20%,
            50%,
            80%,
            100% {
                transform: translateY(0) scale(1);
            }

            40% {
                transform: translateY(-10px) scale(1.1);
            }

            60% {
                transform: translateY(-5px) scale(1.05);
            }
        }

        /* Enhanced property card active state */
        .property-card.active {
            border: 2px solid #ea682f !important;
            box-shadow: 0 8px 25px rgba(234, 104, 47, 0.3) !important;
            transform: translateY(-2px) !important;
        }

        /* Property card hover effect when another card is active */
        .property-card:not(.active):hover {
            border-color: rgba(234, 104, 47, 0.3);
            transform: translateY(-1px);
        }

        /* Smooth transition for property cards */
        .property-card {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1) !important;
        }

        /* Map popup enhancement for active property */
        .leaflet-popup-content-wrapper.property-popup {
            border: 2px solid #ea682f;
            box-shadow: 0 8px 25px rgba(234, 104, 47, 0.3);
        }

        /* Enhanced popup styles */
        .property-popup .leaflet-popup-content-wrapper {
            border-radius: 8px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.15);
        }

        .property-popup .leaflet-popup-content {
            margin: 0;
            padding: 0;
        }

        /* Property card scroll behavior */
        .property-list {
            scroll-behavior: smooth;
        }

        /* Ensure property cards have proper spacing when active */
        .property-card.active {
            margin-bottom: 10px;
        }

        /* Add a subtle glow effect to active markers */
        .custom-marker.marker-active::before {
            content: '';
            position: absolute;
            top: -5px;
            left: -5px;
            right: -5px;
            bottom: -5px;
            background: radial-gradient(circle, rgba(234, 104, 47, 0.3) 0%, transparent 70%);
            border-radius: 50%;
            z-index: -1;
            animation: markerGlow 2s ease-in-out infinite alternate;
        }

        @keyframes markerGlow {
            from {
                opacity: 0.5;
                transform: scale(1);
            }

            to {
                opacity: 0.8;
                transform: scale(1.1);
            }
        }

        /* Map container styling to prevent orange background */
        .leaflet-container {
            background-color: #f8f8f8 !important;
        }

        .leaflet-tile-pane {
            background-color: #f8f8f8 !important;
        }

        /* Ensure map tiles load properly */
        .leaflet-tile {
            background-color: transparent !important;
        }

        /* Loading state for map tiles */
        .leaflet-tile-pane .leaflet-tile {
            background-color: #f8f8f8 !important;
        }

        /* Map background when tiles are loading */
        .leaflet-container .leaflet-tile-pane:empty {
            background-color: #f8f8f8 !important;
        }

        .styled-clear-btn {
            appearance: button;
            background-color: rgb(234, 104, 47);
            border: 1px solid rgb(234, 104, 47);
            border-radius: 2px;
            box-sizing: border-box;
            color: #fff;
            cursor: pointer;
            display: inline-block;
            font-family: 'Onest', sans-serif;
            font-size: 13px;
            font-weight: 500;
            height: 36px;
            line-height: 13px;
            margin: 0;
            overflow: hidden;
            padding: 9px 0 10px 0;
            text-align: center;
            text-decoration: none;
            transition: all 0.3s ease;
            user-select: none;
            vertical-align: middle;
            width: 100%;
            /* Will fill its flex container */
        }

        .styled-clear-btn:hover,
        .styled-clear-btn:focus {
            background-color: #d95c0b;
            border-color: #d95c0b;
            color: #fff;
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
    <div id="map-lightbox"
        style="display: none; position: fixed; top: 0; left: 0; width: 100vw; height: 100vh; background: rgba(0,0,0,0.85); z-index: 9999; justify-content: center; align-items: center;">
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
        </style>

        <div class="image-wrapper">
            <img id="mapa-img" class="main-image"
                src="https://solvistaproperty.com/wp-content/uploads/2025/07/mapa_7.jpg" usemap="#mapa-interaktywna"
                alt="Mapa">
            <div id="overlay" class="overlay"></div>
        </div>

        <map name="mapa-interaktywna">
            <area shape="poly"
                coords="174,331,174,349,172,365,183,363,204,379,193,391,211,391,225,358,259,340,277,354,321,322,339,303,342,278,303,271,277,264,268,276,261,287,243,292,220,294,209,306,195,306,181,315"
                onmouseover="showOverlay('soto')" onmouseout="hideOverlay()" href="#" data-location="Sotogrande"
                onclick="selectLocationFromMap(event, 'Sotogrande')">
            <area shape="poly" coords="345,281,350,303,361,299,379,282,403,266,411,256,422,250,422,213,372,249"
                onmouseover="showOverlay('casares')" onmouseout="hideOverlay()" href="#" data-location="Casares"
                onclick="selectLocationFromMap(event, 'Casares')">
            <area shape="poly"
                coords="426,210,428,248,436,239,454,215,464,211,471,213,489,200,497,195,507,196,521,197,529,195,556,188,566,189,575,195,588,196,601,202,612,204,619,203,628,175,621,165,595,165,578,158,563,162,549,158,535,168,517,179,496,171,464,181"
                onmouseover="showOverlay('estepona')" onmouseout="hideOverlay()" href="#" data-location="Estepona"
                onclick="selectLocationFromMap(event, 'Estepona')">
            <area shape="poly"
                coords="581,154,594,161,619,159,628,165,645,166,658,163,670,155,662,130,652,124,652,112,644,103,634,106,631,122,617,130,609,120,598,123"
                onmouseover="showOverlay('benahavis')" onmouseout="hideOverlay()" href="#" data-location="Benahavis"
                onclick="selectLocationFromMap(event, 'Benahavis')">
            <area shape="poly"
                coords="628,206,656,199,674,199,695,194,704,194,718,198,757,215,776,234,786,238,801,251,819,266,832,276,844,262,829,255,829,240,812,237,798,231,804,219,803,209,793,198,775,187,789,167,791,159,782,155,775,171,765,173,762,183,734,178,729,170,704,162,695,164,684,157,673,159,652,170,637,170"
                onmouseover="showOverlay('marbella')" onmouseout="hideOverlay()" href="#" data-location="Marbella"
                onclick="selectLocationFromMap(event, 'Marbella')">
            <area shape="poly"
                coords="843,278,868,288,888,282,897,285,906,282,908,291,920,291,938,278,941,266,943,256,956,252,963,242,961,232,981,228,988,224,982,206,974,203,964,206,946,206,938,210,941,221,931,228,896,202,885,207,872,207,869,221,857,225,847,217,840,222,849,239,869,231,883,238,888,246,879,249,878,256,865,255,857,253,849,262"
                onmouseover="showOverlay('mijas')" onmouseout="hideOverlay()" href="#" data-location="Mijas"
                onclick="selectLocationFromMap(event, 'Mijas')">
            <area shape="poly" coords="943,274,953,270,957,263,975,252,988,248,989,230,966,237,966,248"
                onmouseover="showOverlay('fuengirola')" onmouseout="hideOverlay()" href="#" data-location="Fuengirola"
                onclick="selectLocationFromMap(event, 'Fuengirola')">
            <area shape="poly"
                coords="992,248,1003,250,1014,250,1026,255,1030,262,1039,253,1052,252,1049,232,1042,224,1027,222,1005,232,993,231"
                onmouseover="showOverlay('benalmadena')" onmouseout="hideOverlay()" href="#" data-location="Benalmadena"
                onclick="selectLocationFromMap(event, 'Benalmadena')">
            <area shape="poly" coords="1063,248,1111,217,1105,209,1095,213,1074,220,1067,227,1053,231"
                onmouseover="showOverlay('torremolinos')" onmouseout="hideOverlay()" href="#"
                data-location="Torremolinos" onclick="selectLocationFromMap(event, 'Torremolinos')">
        </map>
    </div>
    <!-- Add Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"
        integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />

    <!-- Add Leaflet CSS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.7.1/dist/leaflet.css" />
    <link rel="stylesheet" href="https://unpkg.com/leaflet.markercluster@1.4.1/dist/MarkerCluster.css" />
    <link rel="stylesheet" href="https://unpkg.com/leaflet.markercluster@1.4.1/dist/MarkerCluster.Default.css" />

    <!-- Add property map search CSS -->
    <link rel="stylesheet" href="<?php echo get_template_directory_uri(); ?>/page-templates/property-map-search.css">

    <!-- Add Leaflet JS -->
    <script src="https://unpkg.com/leaflet@1.7.1/dist/leaflet.js"></script>
    <script src="https://unpkg.com/leaflet.markercluster@1.4.1/dist/leaflet.markercluster.js"></script>

    <!-- Add property map search JS -->
    <script src="<?php echo get_template_directory_uri(); ?>/page-templates/property-map-search.js"></script>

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
                // Handle comma-separated locations - extract the main location (first one)
                let mainLocation = locationParam;
                if (locationParam.includes(',')) {
                    mainLocation = locationParam.split(',')[0].trim();
                }

                // Find the corresponding checkbox
                let locationInput = document.querySelector(`input[name="location"][value="${mainLocation}"]`);

                // If main location not found, try some common variations
                if (!locationInput && mainLocation) {
                    // Try variations like removing accents, different cases, etc.
                    const variations = [
                        mainLocation.toLowerCase(),
                        mainLocation.charAt(0).toUpperCase() + mainLocation.slice(1).toLowerCase(),
                        mainLocation.replace(/á/g, 'a').replace(/é/g, 'e').replace(/í/g, 'i').replace(/ó/g, 'o').replace(/ú/g, 'u')
                    ];

                    for (const variation of variations) {
                        locationInput = document.querySelector(`input[name="location"][value="${variation}"]`);
                        if (locationInput) {
                            mainLocation = variation; // Update mainLocation to the found variation
                            break;
                        }
                    }
                }

                if (locationInput) {
                    // Clear all other location checkboxes first
                    document.querySelectorAll('input[name="location"]').forEach(input => {
                        if (input.value !== 'all') {
                            input.checked = false;
                        }
                    });

                    // Check all locations from the URL parameter
                    if (locationParam.includes(',')) {
                        const allLocations = locationParam.split(',').map(loc => loc.trim());
                        allLocations.forEach(location => {
                            const locationCheckbox = document.querySelector(`input[name="location"][value="${location}"]`);
                            if (locationCheckbox) {
                                locationCheckbox.checked = true;
                            }
                        });
                    } else {
                        // Check the single location
                        locationInput.checked = true;
                    }

                    // Update the dropdown display
                    const customSelect = locationInput.closest('.custom-select');
                    if (customSelect) {
                        const selectedText = customSelect.querySelector('.selected-text');
                        if (selectedText) {
                            selectedText.textContent = mainLocation;
                            selectedText.setAttribute('data-count', '1');
                        }
                    }

                    // Set global filter (if exists) - use all locations for API calls
                    if (typeof globalFilters !== 'undefined') {
                        // For API calls, use all locations from the URL parameter
                        if (locationParam.includes(',')) {
                            const allLocations = locationParam.split(',').map(loc => loc.trim());
                            globalFilters.location = allLocations;
                        } else {
                            globalFilters.location = mainLocation;
                        }
                    }

                    // Set flag to prevent automatic location updates from map movement
                    if (window.searchByMap) {
                        window.searchByMap.locationSetFromUrl = true;
                        window.searchByMap.originalLocationParam = locationParam;
                        // Store the main location for UI display
                        window.searchByMap.mainLocationForUI = mainLocation;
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

                            const coords = cityCoordinates[mainLocation];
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
                if (locationParam && url && !url.includes('Location=')) {
                    const separator = url.includes('?') ? '&' : '?';
                    // Use the original locationParam to preserve the full URL parameter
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
            // Helper to get the correct quick filters element depending on viewport
            const getQuickFiltersSection = () => {
                if (window.matchMedia('(max-width: 768px)').matches) {
                    return document.querySelector('.quick-filters-section.mobile') || document.querySelector('.quick-filters-section');
                }
                return document.querySelector('.quick-filters-section.desktop') || document.querySelector('.quick-filters-section');
            };
            let quickFiltersSection = getQuickFiltersSection();
            const mapSearchQuickText = document.querySelector('.map-search-quick-text');

            let quickFiltersVisible = false;
            let searchFiltersVisible = false;

            // Quick Filters Toggle
            quickFiltersToggle.addEventListener('click', function () {
                const toggleIcon = quickFiltersToggle.querySelector('i');
                // Re-evaluate the correct section on each click (handles resize / DOM changes)
                quickFiltersSection = getQuickFiltersSection();
                // If still not found, try to target both as a fallback
                const desktopSection = document.querySelector('.quick-filters-section.desktop');
                const mobileSection = document.querySelector('.quick-filters-section.mobile');
                quickFiltersVisible = !quickFiltersVisible;

                if (quickFiltersVisible) {
                    // Show quick filters section
                    if (quickFiltersSection) quickFiltersSection.classList.add('show');
                    else {
                        if (desktopSection) desktopSection.classList.add('show');
                        if (mobileSection) mobileSection.classList.add('show');
                    }
                    if (mapSearchQuickText) mapSearchQuickText.classList.add('show');
                    // Rotate arrow to point up when expanded
                    toggleIcon.style.transform = 'rotate(180deg)';
                    quickFiltersToggle.classList.add('expanded');
                } else {
                    // Hide quick filters section
                    if (quickFiltersSection) quickFiltersSection.classList.remove('show');
                    else {
                        if (desktopSection) desktopSection.classList.remove('show');
                        if (mobileSection) mobileSection.classList.remove('show');
                    }
                    if (mapSearchQuickText) mapSearchQuickText.classList.remove('show');
                    // Reset arrow to point down when collapsed
                    toggleIcon.style.transform = 'rotate(0deg)';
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
                    // Rotate arrow to point up when expanded
                    toggleIcon.style.transform = 'rotate(180deg)';
                    searchFiltersToggle.classList.add('expanded');
                } else {
                    // Hide search filters section
                    filtersSection.classList.remove('show');
                    // Reset arrow to point down when collapsed
                    toggleIcon.style.transform = 'rotate(0deg)';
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
                'Sotogrande Playa': { lat: 36.2750, lng: -5.2800 },
                'Los Barrios': { lat: 36.5300, lng: -4.6100 },
                'Algeciras': { lat: 36.1300, lng: -5.4500 },
                'San Roque': { lat: 36.2814, lng: -5.2714 },
                'La Línea': { lat: 36.4182, lng: -5.1456 },
                'La Alcaidesa': { lat: 36.5126, lng: -5.0463 },
                'San Roque Club': { lat: 36.5126, lng: -5.0463 },
                'Sotogrande Alto': { lat: 36.5982, lng: -4.5148 },
                'Sotogrande Puerto': { lat: 36.6177, lng: -4.5005 },
                'Guadiaro': { lat: 36.5394, lng: -4.6245 },
                'Torreguadiaro': { lat: 36.5394, lng: -4.6245 },
                'Pueblo Nuevo de Guadiaro': { lat: 36.5394, lng: -4.6245 },
                'San Enrique': { lat: 36.5394, lng: -4.6245 },
                'San Martín de Tesorillo': { lat: 36.5394, lng: -4.6245 },
                'San Diego': { lat: 36.5394, lng: -4.6245 },
                'Punta Chullera': { lat: 36.5394, lng: -4.6245 },
                'Manilva': { lat: 36.5394, lng: -4.6245 },
                'Sabinillas': { lat: 36.5394, lng: -4.6245 },
                'Duquesa': { lat: 36.5394, lng: -4.6245 },
                'Casares Costa': { lat: 36.5394, lng: -4.6245 },
                'Estepona': { lat: 36.5394, lng: -4.6245 },
                'Cancelada': { lat: 36.5394, lng: -4.6245 },
                'Selwo': { lat: 36.5394, lng: -4.6245 },
                'New Golden Mile': { lat: 36.5394, lng: -4.6245 },
                'Benahavis': { lat: 36.5394, lng: -4.6245 },
                'Marbella': { lat: 36.5394, lng: -4.6245 },
                'San Pedro': { lat: 36.5394, lng: -4.6245 },
                'Puerto Banus': { lat: 36.5394, lng: -4.6245 },
                'Nueva Andalucía': { lat: 36.5394, lng: -4.6245 },
                'Aloha': { lat: 36.5394, lng: -4.6245 },
                'Las Brisas': { lat: 36.5394, lng: -4.6245 },
                'Los Naranjos': { lat: 36.5394, lng: -4.6245 },
                'Golden Mile': { lat: 36.5394, lng: -4.6245 },
                'Sierra Blanca': { lat: 36.5394, lng: -4.6245 },
                'Nagueles': { lat: 36.5394, lng: -4.6245 },
                'Marbella East': { lat: 36.5394, lng: -4.6245 },
                'Cabopino': { lat: 36.5394, lng: -4.6245 },
                'Elviria': { lat: 36.5394, lng: -4.6245 },
                'Las Chapas': { lat: 36.5394, lng: -4.6245 },
                'Costabella': { lat: 36.5394, lng: -4.6245 },
                'El Rosario': { lat: 36.5394, lng: -4.6245 },
                'Elviria Hills': { lat: 36.5394, lng: -4.6245 },
                'La Mairena': { lat: 36.5394, lng: -4.6245 },
                'Ojén': { lat: 36.5394, lng: -4.6245 },
                'Mijas': { lat: 36.5394, lng: -4.6245 },
                'Mijas Costa': { lat: 36.5394, lng: -4.6245 },
                'Mijas Pueblo': { lat: 36.5394, lng: -4.6245 },
                'La Cala': { lat: 36.5394, lng: -4.6245 },
                'La Cala de Mijas': { lat: 36.5394, lng: -4.6245 },
                'Riviera del Sol': { lat: 36.5394, lng: -4.6245 },
                'Calahonda': { lat: 36.5394, lng: -4.6245 },
                'Fuengirola': { lat: 36.5394, lng: -4.6245 },
                'Torreblanca': { lat: 36.5394, lng: -4.6245 },
                'Los Boliches': { lat: 36.5394, lng: -4.6245 },
                'Torremuelle': { lat: 36.5394, lng: -4.6245 },
                'Benalmadena': { lat: 36.5394, lng: -4.6245 },
                'Benalmadena Costa': { lat: 36.5394, lng: -4.6245 },
                'Arroyo de la Miel': { lat: 36.5394, lng: -4.6245 },
                'Torremolinos': { lat: 36.5394, lng: -4.6245 },
                'Playamar': { lat: 36.5394, lng: -4.6245 },
                'Malaga': { lat: 36.5394, lng: -4.6245 }
            };

            // DISABLED: Function to center map on selected location
            // This function was causing unwanted map centering when clicking on locations
            // Map centering should only happen when "Search Properties" button is clicked
            /*
            function centerMapOnLocation(locationName) {
                if (!locationName || locationName === 'all') return;

                const coords = cityCoordinates[locationName];
                if (coords) {
                    // Wait for map to be available
                    const checkMapInterval = setInterval(() => {
                        if (window.searchByMap && window.searchByMap.map) {
                            window.searchByMap.map.setView([coords.lat, coords.lng], 14);
                            clearInterval(checkMapInterval);
                        } else if (window.enhancedPropertySearch && window.enhancedPropertySearch.map) {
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

            // DISABLED: Listen for location checkbox changes
            // This was causing automatic map centering - now handled by Search Properties button
            function attachLocationListeners() {
                const locationCheckboxes = document.querySelectorAll('input[name="location"]');

                locationCheckboxes.forEach(checkbox => {
                    checkbox.addEventListener('change', function () {
                        if (this.checked && this.value !== 'all') {
                            // Get the selected location value
                            const selectedLocation = this.value;

                            // DISABLED: Center map on the selected location
                            // centerMapOnLocation(selectedLocation);
                        }
                    });
                });
            }

            // DISABLED: Attach listeners initially
            // attachLocationListeners();

            // DISABLED: Also listen for when filters are shown
            // This was causing unwanted map centering
            const filtersSection = document.querySelector('.filters-section');
            if (filtersSection) {
                const observer = new MutationObserver(() => {
                    // DISABLED: attachLocationListeners();
                });
                observer.observe(filtersSection, { childList: true, subtree: true });
            }

            // DISABLED: Listen for custom filter change events
            // This was causing unwanted map centering
            document.addEventListener('locationFilterChanged', function (event) {
                if (event.detail && event.detail.location) {
                    // DISABLED: centerMapOnLocation(event.detail.location);
                }
            });
            */

            // NEW: Only log location changes, don't center map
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
                <h1>Search by Map<span class="map-search-title-dot">.</span></h1>
            </div>
            <div class="map-search-subtitle">
                Explore properties across Costa del Sol with our interactive map. Use filters to refine your search by
                location, price, features, and more — and discover your ideal home or investment in just a few clicks.

            </div>

            <!-- Filters Toggle Buttons -->
            <div class="filters-toggle-container">
                <button type="button" class="filters-toggle-button" id="quick-filters-toggle">
                    <i aria-hidden="true" class="icon icon-down-arrow1"></i>
                    <span>Quick Search</span>
                </button>
                <div class="quick-filters-section mobile" role="region" aria-label="Quick property filters">
            <div class="quick-filters-container">
                <div class="quick-filters-row" role="group" aria-label="Property type filters">
                    <a class="quick-filter-button" data-filter="new-development" aria-pressed="false"
                        aria-label="Filter by New Development properties" href="/new-developments/">
                        <span>New Developments</span>
                    </a>
                    <a class="quick-filter-button" data-filter="frontline-beach" aria-pressed="false"
                        aria-label="Filter by Frontline Beach properties" href="/frontline-beach/">
                        <span>Frontline Beach</span>
                    </a>
                    <a class="quick-filter-button" data-filter="frontline-golf" aria-pressed="false"
                        aria-label="Filter by Frontline Golf properties" href="/frontline-golf/">
                        <span>Frontline Golf</span>
                    </a>
                    <a class="quick-filter-button" data-filter="exclusive-offers" aria-pressed="false"
                        aria-label="Filter by Exclusive Offers properties" href="/exclusive-properties/">
                        <span>Exclusive Offers</span>
                    </a>
                    <a class="quick-filter-button" data-filter="modern" aria-pressed="false"
                        aria-label="Filter by Modern properties" href="/modern/">
                        <span>Modern</span>
                    </a>
                </div>
                <!-- Added clear all filters button -->

            </div>
        </div>
                <div class="map-search-quick-text destkop">
                    <!-- Link do otwarcia lightboxa -->
                    <!-- Link do otwarcia lightboxa -->
<div style="display: flex; justify-content: flex-end;">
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
  ">
    Search by Map
    <i class="fas fa-map-marker-alt map-icon"></i>
  </a>
</div>

<style>
  .map-icon {
    color: #EA682F;
    font-size: 18px;
    transition: color 0.3s ease;
  }
  #open-map-lightbox {
    border: 2px solid #EA682F;
    border-radius: 2px;
  }
  #open-map-lightbox:hover {
    color: #2E2118;
    border-color: #4C4B42;
  }

  #open-map-lightbox:hover .map-icon {
    color: #2E2118;
  }
</style>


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
  </style>

  <div class="image-wrapper">
    <img id="mapa-img" class="main-image" src="/wp-content/uploads/2025/07/mapa_7.jpg" usemap="#mapa-interaktywna" alt="Mapa">
    <div id="overlay" class="overlay"></div>
  </div>

  <map name="mapa-interaktywna">
    <area shape="poly" coords="174,331,174,349,172,365,183,363,204,379,193,391,211,391,225,358,259,340,277,354,321,322,339,303,342,278,303,271,277,264,268,276,261,287,243,292,220,294,209,306,195,306,181,315" onmouseover="showOverlay('soto')" onmouseout="hideOverlay()" href="/search-by-map/?Location=Sotogrande&PMin=250000">
    <area shape="poly" coords="345,281,350,303,361,299,379,282,403,266,411,256,422,250,422,213,372,249" onmouseover="showOverlay('casares')" onmouseout="hideOverlay()" href="/search-by-map/?PMin=250000&Location=Casares">
    <area shape="poly" coords="426,210,428,248,436,239,454,215,464,211,471,213,489,200,497,195,507,196,521,197,529,195,556,188,566,189,575,195,588,196,601,202,612,204,619,203,628,175,621,165,595,165,578,158,563,162,549,158,535,168,517,179,496,171,464,181" onmouseover="showOverlay('estepona')" onmouseout="hideOverlay()" href="/search-by-map/?Location=Estepona&PMin=250000">
    <area shape="poly" coords="581,154,594,161,619,159,628,165,645,166,658,163,670,155,662,130,652,124,652,112,644,103,634,106,631,122,617,130,609,120,598,123" onmouseover="showOverlay('benahavis')" onmouseout="hideOverlay()" href="/search-by-map/?PMin=250000&Location=Benahavis">
    <area shape="poly" coords="628,206,656,199,674,199,695,194,704,194,718,198,757,215,776,234,786,238,801,251,819,266,832,276,844,262,829,255,829,240,812,237,798,231,804,219,803,209,793,198,775,187,789,167,791,159,782,155,775,171,765,173,762,183,734,178,729,170,704,162,695,164,684,157,673,159,652,170,637,170" onmouseover="showOverlay('marbella')" onmouseout="hideOverlay()" href="/search-by-map/?Location=Marbella&PMin=250000">
    <area shape="poly" coords="843,278,868,288,888,282,897,285,906,282,908,291,920,291,938,278,941,266,943,256,956,252,963,242,961,232,981,228,988,224,982,206,974,203,964,206,946,206,938,210,941,221,931,228,896,202,885,207,872,207,869,221,857,225,847,217,840,222,849,239,869,231,883,238,888,246,879,249,878,256,865,255,857,253,849,262" onmouseover="showOverlay('mijas')" onmouseout="hideOverlay()" href="/search-by-map/?Location=Mijas&PMin=250000">
    <area shape="poly" coords="943,274,953,270,957,263,975,252,988,248,989,230,966,237,966,248" onmouseover="showOverlay('fuengirola')" onmouseout="hideOverlay()" href="/search-by-map/?PMin=250000&Location=Fuengirola">
    <area shape="poly" coords="992,248,1003,250,1014,250,1026,255,1030,262,1039,253,1052,252,1049,232,1042,224,1027,222,1005,232,993,231" onmouseover="showOverlay('benalmadena')" onmouseout="hideOverlay()" href="/search-by-map/?Location=Benalmadena&PMin=250000">
    <area shape="poly" coords="1063,248,1111,217,1105,209,1095,213,1074,220,1067,227,1053,231" onmouseover="showOverlay('torremolinos')" onmouseout="hideOverlay()" href="/search-by-map/?Location=Torremolinos&PMin=250000">
  </map>
</div>

<!-- Skrypty -->
<script src="https://unpkg.com/image-map-resizer@1.0.10/js/imageMapResizer.min.js"></script>
<script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
<script>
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
    overlay.style.backgroundImage = `url('https://solvistaproperty.com/wp-content/uploads/2025/07/mapa-${region}_7.jpg')`;
    overlay.style.opacity = '1';
  }

  function hideOverlay() {
    const overlay = document.getElementById('overlay');
    overlay.style.opacity = '0';
  }
</script>



                </div>

            </div>




        </div>


        <div class="quick-filters-section desktop" role="region" aria-label="Quick property filters">
            <div class="quick-filters-container">
                <div class="quick-filters-row" role="group" aria-label="Property type filters">
                    <a class="quick-filter-button" data-filter="new-development" aria-pressed="false"
                        aria-label="Filter by New Development properties" href="/new-developments/">
                        <span>New Developments</span>
                    </a>
                    <a class="quick-filter-button" data-filter="frontline-beach" aria-pressed="false"
                        aria-label="Filter by Frontline Beach properties" href="/frontline-beach/">
                        <span>Frontline Beach</span>
                    </a>
                    <a class="quick-filter-button" data-filter="frontline-golf" aria-pressed="false"
                        aria-label="Filter by Frontline Golf properties" href="/frontline-golf/">
                        <span>Frontline Golf</span>
                    </a>
                    <a class="quick-filter-button" data-filter="exclusive-offers" aria-pressed="false"
                        aria-label="Filter by Exclusive Offers properties" href="/exclusive-properties/">
                        <span>Exclusive Offers</span>
                    </a>
                    <a class="quick-filter-button" data-filter="modern" aria-pressed="false"
                        aria-label="Filter by Modern properties" href="/modern/">
                        <span>Modern</span>
                    </a>
                </div>
                <!-- Added clear all filters button -->

            </div>
        </div>
        
        <!-- Quick Filters Section (hidden by default) -->
        <div class="filters-toggle-container-2">
            <button type="button" class="filters-toggle-button" id="search-filters-toggle">
                <i aria-hidden="true" class="icon icon-down-arrow1"></i>
                <span>Detailed Search</span>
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
                                            <!-- Individual locations as separate options -->
                                            <div class="checkbox-wrapper-4"><input class="inp-cbx"
                                                    id="location-los-barrios" type="checkbox" name="location"
                                                    value="Los Barrios" data-parent="all" /><label class="cbx"
                                                    for="location-los-barrios"><span>Los Barrios</span></label></div>
                                            <div class="checkbox-wrapper-4"><input class="inp-cbx"
                                                    id="location-algeciras" type="checkbox" name="location"
                                                    value="Algeciras" data-parent="all" /><label class="cbx"
                                                    for="location-algeciras"><span>Algeciras</span></label></div>
                                            <div class="checkbox-wrapper-4"><input class="inp-cbx"
                                                    id="location-san-roque" type="checkbox" name="location"
                                                    value="San Roque" data-parent="all" /><label class="cbx"
                                                    for="location-san-roque"><span>San Roque</span></label></div>
                                            <div class="checkbox-wrapper-4"><input class="inp-cbx"
                                                    id="location-la-linea" type="checkbox" name="location"
                                                    value="La Línea" data-parent="all" /><label class="cbx"
                                                    for="location-la-linea"><span>La Línea</span></label></div>
                                            <div class="checkbox-wrapper-4"><input class="inp-cbx"
                                                    id="location-la-alcaidesa" type="checkbox" name="location"
                                                    value="La Alcaidesa" data-parent="all" /><label class="cbx"
                                                    for="location-la-alcaidesa"><span>La Alcaidesa</span></label></div>
                                            <div class="checkbox-wrapper-4"><input class="inp-cbx"
                                                    id="location-san-roque-club" type="checkbox" name="location"
                                                    value="San Roque Club" data-parent="all" /><label class="cbx"
                                                    for="location-san-roque-club"><span>San Roque Club</span></label>
                                            </div>
                                            <div class="checkbox-wrapper-4"><input class="inp-cbx"
                                                    id="location-sotogrande" type="checkbox" name="location"
                                                    value="Sotogrande" data-parent="all" /><label class="cbx"
                                                    for="location-sotogrande"><span>Sotogrande</span></label></div>
                                            <div class="checkbox-wrapper-4"><input class="inp-cbx"
                                                    id="location-sotogrande-alto" type="checkbox" name="location"
                                                    value="Sotogrande Alto" data-parent="all" /><label class="cbx"
                                                    for="location-sotogrande-alto"><span>Sotogrande Alto</span></label>
                                            </div>
                                            <div class="checkbox-wrapper-4"><input class="inp-cbx"
                                                    id="location-sotogrande-costa" type="checkbox" name="location"
                                                    value="Sotogrande Costa" data-parent="all" /><label class="cbx"
                                                    for="location-sotogrande-costa"><span>Sotogrande
                                                        Costa</span></label></div>
                                            <div class="checkbox-wrapper-4"><input class="inp-cbx"
                                                    id="location-sotogrande-marina" type="checkbox" name="location"
                                                    value="Sotogrande Marina" data-parent="all" /><label class="cbx"
                                                    for="location-sotogrande-marina"><span>Sotogrande
                                                        Marina</span></label></div>
                                            <div class="checkbox-wrapper-4"><input class="inp-cbx"
                                                    id="location-sotogrande-puerto" type="checkbox" name="location"
                                                    value="Sotogrande Puerto" data-parent="all" /><label class="cbx"
                                                    for="location-sotogrande-puerto"><span>Sotogrande
                                                        Puerto</span></label></div>
                                            <div class="checkbox-wrapper-4"><input class="inp-cbx"
                                                    id="location-guadiaro" type="checkbox" name="location"
                                                    value="Guadiaro" data-parent="all" /><label class="cbx"
                                                    for="location-guadiaro"><span>Guadiaro</span></label></div>
                                            <div class="checkbox-wrapper-4"><input class="inp-cbx"
                                                    id="location-torreguadiaro" type="checkbox" name="location"
                                                    value="Torreguadiaro" data-parent="all" /><label class="cbx"
                                                    for="location-torreguadiaro"><span>Torreguadiaro</span></label>
                                            </div>
                                            <div class="checkbox-wrapper-4"><input class="inp-cbx"
                                                    id="location-pueblo-nuevo-de-guadiaro" type="checkbox"
                                                    name="location" value="Pueblo Nuevo de Guadiaro"
                                                    data-parent="all" /><label class="cbx"
                                                    for="location-pueblo-nuevo-de-guadiaro"><span>Pueblo Nuevo de
                                                        Guadiaro</span></label></div>
                                            <div class="checkbox-wrapper-4"><input class="inp-cbx"
                                                    id="location-san-enrique" type="checkbox" name="location"
                                                    value="San Enrique" data-parent="all" /><label class="cbx"
                                                    for="location-san-enrique"><span>San Enrique</span></label></div>
                                            <div class="checkbox-wrapper-4"><input class="inp-cbx"
                                                    id="location-san-martin-de-tesorillo" type="checkbox"
                                                    name="location" value="San Martín de Tesorillo"
                                                    data-parent="all" /><label class="cbx"
                                                    for="location-san-martin-de-tesorillo"><span>San Martín de
                                                        Tesorillo</span></label></div>
                                            <div class="checkbox-wrapper-4"><input class="inp-cbx"
                                                    id="location-san-diego" type="checkbox" name="location"
                                                    value="San Diego" data-parent="all" /><label class="cbx"
                                                    for="location-san-diego"><span>San Diego</span></label></div>
                                            <div class="checkbox-wrapper-4"><input class="inp-cbx"
                                                    id="location-punta-chullera" type="checkbox" name="location"
                                                    value="Punta Chullera" data-parent="all" /><label class="cbx"
                                                    for="location-punta-chullera"><span>Punta Chullera</span></label>
                                            </div>
                                            <div class="checkbox-wrapper-4"><input class="inp-cbx" id="location-manilva"
                                                    type="checkbox" name="location" value="Manilva"
                                                    data-parent="all" /><label class="cbx"
                                                    for="location-manilva"><span>Manilva</span></label></div>
                                            <div class="checkbox-wrapper-4"><input class="inp-cbx"
                                                    id="location-sabinillas" type="checkbox" name="location"
                                                    value="Sabinillas" data-parent="all" /><label class="cbx"
                                                    for="location-sabinillas"><span>Sabinillas</span></label></div>
                                            <div class="checkbox-wrapper-4"><input class="inp-cbx" id="location-duquesa"
                                                    type="checkbox" name="location" value="Duquesa"
                                                    data-parent="all" /><label class="cbx"
                                                    for="location-duquesa"><span>Duquesa</span></label></div>
                                            <div class="checkbox-wrapper-4"><input class="inp-cbx" id="location-casares"
                                                    type="checkbox" name="location" value="Casares"
                                                    data-parent="all" /><label class="cbx"
                                                    for="location-casares"><span>Casares</span></label></div>
                                            <div class="checkbox-wrapper-4"><input class="inp-cbx"
                                                    id="location-casares-costa" type="checkbox" name="location"
                                                    value="Casares Costa" data-parent="all" /><label class="cbx"
                                                    for="location-casares-costa"><span>Casares Costa</span></label>
                                            </div>
                                            <div class="checkbox-wrapper-4"><input class="inp-cbx"
                                                    id="location-estepona" type="checkbox" name="location"
                                                    value="Estepona" data-parent="all" /><label class="cbx"
                                                    for="location-estepona"><span>Estepona</span></label></div>
                                            <div class="checkbox-wrapper-4"><input class="inp-cbx"
                                                    id="location-cancelada" type="checkbox" name="location"
                                                    value="Cancelada" data-parent="all" /><label class="cbx"
                                                    for="location-cancelada"><span>Cancelada</span></label></div>
                                            <div class="checkbox-wrapper-4"><input class="inp-cbx" id="location-selwo"
                                                    type="checkbox" name="location" value="Selwo"
                                                    data-parent="all" /><label class="cbx"
                                                    for="location-selwo"><span>Selwo</span></label></div>
                                            <div class="checkbox-wrapper-4"><input class="inp-cbx"
                                                    id="location-new-golden-mile" type="checkbox" name="location"
                                                    value="New Golden Mile" data-parent="all" /><label class="cbx"
                                                    for="location-new-golden-mile"><span>New Golden Mile</span></label>
                                            </div>
                                            <div class="checkbox-wrapper-4"><input class="inp-cbx"
                                                    id="location-benahavis" type="checkbox" name="location"
                                                    value="Benahavis" data-parent="all" /><label class="cbx"
                                                    for="location-benahavis"><span>Benahavis</span></label></div>
                                            <div class="checkbox-wrapper-4"><input class="inp-cbx"
                                                    id="location-marbella" type="checkbox" name="location"
                                                    value="Marbella" data-parent="all" /><label class="cbx"
                                                    for="location-marbella"><span>Marbella</span></label></div>
                                            <div class="checkbox-wrapper-4"><input class="inp-cbx"
                                                    id="location-san-pedro" type="checkbox" name="location"
                                                    value="San Pedro" data-parent="all" /><label class="cbx"
                                                    for="location-san-pedro"><span>San Pedro</span></label></div>
                                            <div class="checkbox-wrapper-4"><input class="inp-cbx"
                                                    id="location-puerto-banus" type="checkbox" name="location"
                                                    value="Puerto Banus" data-parent="all" /><label class="cbx"
                                                    for="location-puerto-banus"><span>Puerto Banus</span></label></div>
                                            <div class="checkbox-wrapper-4"><input class="inp-cbx"
                                                    id="location-nueva-andalucia" type="checkbox" name="location"
                                                    value="Nueva Andalucia" data-parent="all" /><label class="cbx"
                                                    for="location-nueva-andalucia"><span>Nueva Andalucia</span></label>
                                            </div>
                                            <div class="checkbox-wrapper-4"><input class="inp-cbx" id="location-aloha"
                                                    type="checkbox" name="location" value="Aloha"
                                                    data-parent="all" /><label class="cbx"
                                                    for="location-aloha"><span>Aloha</span></label></div>
                                            <div class="checkbox-wrapper-4"><input class="inp-cbx"
                                                    id="location-las-brisas" type="checkbox" name="location"
                                                    value="Las Brisas" data-parent="all" /><label class="cbx"
                                                    for="location-las-brisas"><span>Las Brisas</span></label></div>
                                            <div class="checkbox-wrapper-4"><input class="inp-cbx"
                                                    id="location-los-naranjos" type="checkbox" name="location"
                                                    value="Los Naranjos" data-parent="all" /><label class="cbx"
                                                    for="location-los-naranjos"><span>Los Naranjos</span></label></div>
                                            <div class="checkbox-wrapper-4"><input class="inp-cbx"
                                                    id="location-golden-mile" type="checkbox" name="location"
                                                    value="Golden Mile" data-parent="all" /><label class="cbx"
                                                    for="location-golden-mile"><span>Golden Mile</span></label></div>
                                            <div class="checkbox-wrapper-4"><input class="inp-cbx"
                                                    id="location-sierra-blanca" type="checkbox" name="location"
                                                    value="Sierra Blanca" data-parent="all" /><label class="cbx"
                                                    for="location-sierra-blanca"><span>Sierra Blanca</span></label>
                                            </div>
                                            <div class="checkbox-wrapper-4"><input class="inp-cbx"
                                                    id="location-nagueles" type="checkbox" name="location"
                                                    value="Nagueles" data-parent="all" /><label class="cbx"
                                                    for="location-nagueles"><span>Nagueles</span></label></div>
                                            <div class="checkbox-wrapper-4"><input class="inp-cbx"
                                                    id="location-marbella-east" type="checkbox" name="location"
                                                    value="Marbella East" data-parent="all" /><label class="cbx"
                                                    for="location-marbella-east"><span>Marbella East</span></label>
                                            </div>
                                            <div class="checkbox-wrapper-4"><input class="inp-cbx"
                                                    id="location-cabopino" type="checkbox" name="location"
                                                    value="Cabopino" data-parent="all" /><label class="cbx"
                                                    for="location-cabopino"><span>Cabopino</span></label></div>
                                            <div class="checkbox-wrapper-4"><input class="inp-cbx" id="location-elviria"
                                                    type="checkbox" name="location" value="Elviria"
                                                    data-parent="all" /><label class="cbx"
                                                    for="location-elviria"><span>Elviria</span></label></div>
                                            <div class="checkbox-wrapper-4"><input class="inp-cbx"
                                                    id="location-las-chapas" type="checkbox" name="location"
                                                    value="Las Chapas" data-parent="all" /><label class="cbx"
                                                    for="location-las-chapas"><span>Las Chapas</span></label></div>
                                            <div class="checkbox-wrapper-4"><input class="inp-cbx"
                                                    id="location-costabella" type="checkbox" name="location"
                                                    value="Costabella" data-parent="all" /><label class="cbx"
                                                    for="location-costabella"><span>Costabella</span></label></div>
                                            <div class="checkbox-wrapper-4"><input class="inp-cbx"
                                                    id="location-el-rosario" type="checkbox" name="location"
                                                    value="El Rosario" data-parent="all" /><label class="cbx"
                                                    for="location-el-rosario"><span>El Rosario</span></label></div>
                                            <div class="checkbox-wrapper-4"><input class="inp-cbx"
                                                    id="location-elviria-hills" type="checkbox" name="location"
                                                    value="Elviria Hills" data-parent="all" /><label class="cbx"
                                                    for="location-elviria-hills"><span>Elviria Hills</span></label>
                                            </div>
                                            <div class="checkbox-wrapper-4"><input class="inp-cbx"
                                                    id="location-la-mairena" type="checkbox" name="location"
                                                    value="La Mairena" data-parent="all" /><label class="cbx"
                                                    for="location-la-mairena"><span>La Mairena</span></label></div>
                                            <div class="checkbox-wrapper-4"><input class="inp-cbx" id="location-ojén"
                                                    type="checkbox" name="location" value="Ojén"
                                                    data-parent="all" /><label class="cbx"
                                                    for="location-ojén"><span>Ojén</span></label></div>
                                            <div class="checkbox-wrapper-4"><input class="inp-cbx" id="location-mijas"
                                                    type="checkbox" name="location" value="Mijas"
                                                    data-parent="all" /><label class="cbx"
                                                    for="location-mijas"><span>Mijas</span></label></div>
                                            <div class="checkbox-wrapper-4"><input class="inp-cbx"
                                                    id="location-mijas-costa" type="checkbox" name="location"
                                                    value="Mijas Costa" data-parent="all" /><label class="cbx"
                                                    for="location-mijas-costa"><span>Mijas Costa</span></label></div>
                                            <div class="checkbox-wrapper-4"><input class="inp-cbx"
                                                    id="location-mijas-pueblo" type="checkbox" name="location"
                                                    value="Mijas Pueblo" data-parent="all" /><label class="cbx"
                                                    for="location-mijas-pueblo"><span>Mijas Pueblo</span></label></div>
                                            <div class="checkbox-wrapper-4"><input class="inp-cbx" id="location-la-cala"
                                                    type="checkbox" name="location" value="La Cala"
                                                    data-parent="all" /><label class="cbx"
                                                    for="location-la-cala"><span>La Cala</span></label></div>
                                            <div class="checkbox-wrapper-4"><input class="inp-cbx"
                                                    id="location-la-cala-de-mijas" type="checkbox" name="location"
                                                    value="La Cala de Mijas" data-parent="all" /><label class="cbx"
                                                    for="location-la-cala-de-mijas"><span>La Cala de
                                                        Mijas</span></label></div>
                                            <div class="checkbox-wrapper-4"><input class="inp-cbx"
                                                    id="location-riviera-del-sol" type="checkbox" name="location"
                                                    value="Riviera del Sol" data-parent="all" /><label class="cbx"
                                                    for="location-riviera-del-sol"><span>Riviera del Sol</span></label>
                                            </div>
                                            <div class="checkbox-wrapper-4"><input class="inp-cbx"
                                                    id="location-calahonda" type="checkbox" name="location"
                                                    value="Calahonda" data-parent="all" /><label class="cbx"
                                                    for="location-calahonda"><span>Calahonda</span></label></div>
                                            <div class="checkbox-wrapper-4"><input class="inp-cbx"
                                                    id="location-fuengirola" type="checkbox" name="location"
                                                    value="Fuengirola" data-parent="all" /><label class="cbx"
                                                    for="location-fuengirola"><span>Fuengirola</span></label></div>
                                            <div class="checkbox-wrapper-4"><input class="inp-cbx"
                                                    id="location-torreblanca" type="checkbox" name="location"
                                                    value="Torreblanca" data-parent="all" /><label class="cbx"
                                                    for="location-torreblanca"><span>Torreblanca</span></label></div>
                                            <div class="checkbox-wrapper-4"><input class="inp-cbx"
                                                    id="location-los-boliches" type="checkbox" name="location"
                                                    value="Los Boliches" data-parent="all" /><label class="cbx"
                                                    for="location-los-boliches"><span>Los Boliches</span></label></div>
                                            <div class="checkbox-wrapper-4"><input class="inp-cbx"
                                                    id="location-torremuelle" type="checkbox" name="location"
                                                    value="Torremuelle" data-parent="all" /><label class="cbx"
                                                    for="location-torremuelle"><span>Torremuelle</span></label></div>
                                            <div class="checkbox-wrapper-4"><input class="inp-cbx"
                                                    id="location-benalmadena" type="checkbox" name="location"
                                                    value="Benalmadena" data-parent="all" /><label class="cbx"
                                                    for="location-benalmadena"><span>Benalmadena</span></label></div>
                                            <div class="checkbox-wrapper-4"><input class="inp-cbx"
                                                    id="location-benalmadena-costa" type="checkbox" name="location"
                                                    value="Benalmadena Costa" data-parent="all" /><label class="cbx"
                                                    for="location-benalmadena-costa"><span>Benalmadena
                                                        Costa</span></label></div>
                                            <div class="checkbox-wrapper-4"><input class="inp-cbx"
                                                    id="location-arroyo-de-la-miel" type="checkbox" name="location"
                                                    value="Arroyo de la Miel" data-parent="all" /><label class="cbx"
                                                    for="location-arroyo-de-la-miel"><span>Arroyo de la
                                                        Miel</span></label></div>
                                            <div class="checkbox-wrapper-4"><input class="inp-cbx"
                                                    id="location-torremolinos" type="checkbox" name="location"
                                                    value="Torremolinos" data-parent="all" /><label class="cbx"
                                                    for="location-torremolinos"><span>Torremolinos</span></label></div>
                                            <div class="checkbox-wrapper-4"><input class="inp-cbx"
                                                    id="location-playamar" type="checkbox" name="location"
                                                    value="Playamar" data-parent="all" /><label class="cbx"
                                                    for="location-playamar"><span>Playamar</span></label></div>
                                            <div class="checkbox-wrapper-4"><input class="inp-cbx" id="location-malaga"
                                                    type="checkbox" name="location" value="Malaga"
                                                    data-parent="all" /><label class="cbx"
                                                    for="location-malaga"><span>Malaga</span></label></div>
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
                    <!-- Price -->
                    <div class="form-group">
                        <div class="custom-select price-filter" data-filter="price">
                            <div class="select-header">
                                <span class="selected-text">Price</span>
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


                </div>

                <!-- Advanced Filters Row (always visible) -->
                <div class="advanced-filters-container">
                    <div class="advanced-filters-grid">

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
                                    <span class="selected-text">
                                        Built min.</span>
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
                    </div>

                    <div class="search-properties-row filter-actions-row">
                        <div class="form-group reference-col">
                            <div class="reference-input-container">
                                <input type="text" id="reference-input" name="reference" placeholder="Reference"
                                    class="reference-input filter-input" data-filter="reference">
                            </div>
                        </div>
                        <div class="filter-buttons-col">
                            <button type="button" class="clear-all-filters">
                                <span>Clear All Selections</span>
                            </button>
                            <button type="button" class="search-properties-button">
                                <span>Search Properties</span>
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
        <div class="results-sort-row">
            <div class="results-count" id="results-count">
                <span id="property-count">0</span> Results Found
            </div>

            <!-- Sort By -->
            <div class="form-group sort-filter-container">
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
                    <div class="select-dropdown sort-dropdown">
                        <div class="sort-options">
                            <div class="sort-option" data-value="default">
                                <span>Default</span>
                            </div>
                            <div class="sort-option" data-value="price-asc">
                                <span>Price: Low to High</span>
                            </div>
                            <div class="sort-option" data-value="price-desc">
                                <span>Price: High to Low</span>
                            </div>
                            <div class="sort-option" data-value="date-desc">
                                <span>Newest First</span>
                            </div>
                            <div class="sort-option" data-value="size-desc">
                                <span>Size: Largest First</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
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
        <!-- Call to Action Section -->
        <div class="cta-section">
            <div class="elementor-element elementor-element-63e88289 e-con-full e-flex e-con e-child animated fadeInUp">
                <div
                    class="elementor-element elementor-element-4b6141f3 elementor-widget__width-initial elementor-widget elementor-widget-heading animated fadeInUp">
                    <div class="elementor-widget-container">
                        <h2 class="elementor-heading-title elementor-size-default">Ready to Own Property on the Costa
                            del Sol?</h2>
                    </div>
                </div>
                <div
                    class="elementor-element elementor-element-556e2e4 elementor-widget__width-auto elementor-widget elementor-widget-text-editor animated fadeInUp">
                    <div class="elementor-widget-container">
                        <p>Let us guide you from search to signature — with expert advice, local insight, and a fully
                            <br>client-focused approach — because every property journey is personal.</p>
                    </div>
                </div>
                <div
                    class="elementor-element elementor-element-91040f0 elementor-align-center elementor-widget elementor-widget-button animated fadeInUp">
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
    </div>

    <script>
        // Global configuration for property search
        window.propertySearchConfig = {
            apiUrl: '<?php echo rest_url('resales/v1/map-properties'); ?>',
            restUrl: '<?php echo esc_url(rest_url()); ?>',
            nonce: '<?php echo wp_create_nonce("wp_rest"); ?>'
        };

        // Initialize property search system
        document.addEventListener('DOMContentLoaded', function () {

            // Check if already initialized and has a map
            if (window.searchByMap && window.searchByMap.map) {
                return;
            }

            // Check if we've already tried to initialize and it failed
            if (window.propertySearchInitialized && (!window.searchByMap || !window.searchByMap.map)) {
                return;
            }

            // Mark as attempting initialization
            window.propertySearchInitialized = true;

            // Create search instance
            window.searchByMap = new SearchByMap({
                mapId: 'map',
                defaultLocation: [36.7213, -4.4217], // Costa del Sol default
                defaultZoom: 13,
                config: window.propertySearchConfig
            });

            // Initialize the system
            window.searchByMap.initialize();

        });
    </script>



    <!-- Include reference filter script -->
    <script
        src="<?php echo get_template_directory_uri(); ?>/page-templates/reference-filter.js?v=<?php echo time(); ?>"></script>

    <style>
        /* Add spacing above the default theme footer and below CTA for this template only */
        .page-template-property-map-search footer#footer {
            margin-top: 100px !important;
        }

        .page-template-property-map-search .cta-section {
            margin-bottom: 100px !important;
        }
    </style>
    <?php get_footer(); ?>