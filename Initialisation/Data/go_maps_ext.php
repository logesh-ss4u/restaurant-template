<?php

// Demo map of restaurant_template for clickstorm/go-maps-ext, replaces the cbgooglemaps map of version 1.0.0 (imported once by InitializeDemoSite when go_maps_ext is installed)
return [
    'tx_gomapsext_domain_model_map' => [
        ['uid' => 1, 'pid' => 7, 'tstamp' => 1763251200, 'crdate' => 1763251200, 'title' => 'Location', 'width' => '100%', 'height' => '500px', 'zoom' => 7, 'default_type' => 0, 'scroll_zoom' => 0, 'addresses' => 1, 'latitude' => '46.947974', 'longitude' => '7.447447', 'draggable' => 1, 'double_click_zoom' => 1, 'marker_cluster' => 0, 'marker_search' => 0, 'scale_control' => 0, 'streetview_control' => 1, 'fullscreen_control' => 1, 'zoom_control' => 1, 'map_type_control' => 1, 'map_types' => '0,1,2', 'show_addresses' => 0, 'show_categories' => 0, 'show_route' => 0, 'calc_route' => 0, 'travel_mode' => 0, 'unit_system' => 2, 'kml_url' => '', 'kml_local' => 0, 'kml_preserve_viewport' => 0, 'styled_map_code' => '', 'geolocation' => 0],
    ],
    'tx_gomapsext_domain_model_address' => [
        ['uid' => 1, 'pid' => 7, 'tstamp' => 1763251200, 'crdate' => 1763251200, 'title' => 'Restaurant', 'city' => 'Bern', 'latitude' => 46.947974, 'longitude' => 7.447447, 'map' => 1, 'info_window_content' => 'Restaurant Template', 'opened' => 0],
    ],
    'tx_gomapsext_map_address_mm' => [
        ['uid_local' => 1, 'uid_foreign' => 1, 'sorting' => 1, 'sorting_foreign' => 1],
    ],
];
