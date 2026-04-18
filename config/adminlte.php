<?php

return [
    /**
     * AdminLTE Sidebar Menu Configuration
     * 
     * Menu structure following standard AdminLTE template
     */
    'menu' => [
        // Main menu section
        [
            'type' => 'header',
            'text' => 'MAIN NAVIGATION',
        ],
        [
            'text' => 'Dashboard',
            'route' => 'dashboard',
            'icon' => 'fas fa-chart-pie',
        ],
        
        // Products section
        [
            'text' => 'Produk',
            'route' => 'admin.products.index',
            'icon' => 'fas fa-box',
        ],

        // Management section header
        [
            'type' => 'header',
            'text' => 'MANAGEMENT',
        ],
    ],

    /**
     * Menu rendering options
     */
    'options' => [
        'treeview' => true,
        'accordion' => false,
    ],
];
