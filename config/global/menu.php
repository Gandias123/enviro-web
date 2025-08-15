<?php

return array(
    // Documentation menu

    // Main menu
    'main'          => array(
        //// Dashboard
        array(
            'title' => 'Dashboard',
            'path'  => '/dashboard',
            'icon'  => '<i class="bi bi-house-door fs-2"></i>',
        ),

        array(
            'title' => 'Data User',
            'path'  => 'users',
            'permission'  => 'users',
            'icon'  => '<i class="bi bi-people fs-2"></i>',
        ),

        // Hak Akses
        array(
            'title' => 'Hak Akses',
            'path'  => 'roles',
            'permission'  => 'roles',
            'icon'  => '<i class="bi bi-lock fs-2"></i>',
        ),

        // Setting Website
        array(
            'title' => 'Setting Website',
            'permission'  => 'settings',
            'icon'  => '<i class="bi bi-gear fs-2"></i>',
            "attributes"       => array(
                "item" => array(
                    "data-kt-menu-trigger"   => "click",
                    "data-kt-menu-placement" => "left-start",
                ),
                'link' => array(
                    "data-bs-trigger"   => "hover",
                    "data-bs-dismiss"   => "click",
                    "data-bs-placement" => "right",
                ),
            ),
            'classes'    => array('item' => 'menu-accordion'),
            'sub'        => array(
                "class" => "menu-sub-dropdown w-225px px-1 py-4 bg-sub-menu",
                'items' => array(
                    array(
                        'title'  => 'Profile Website',
                        'path'   => 'settings/common',
                        'bullet' => '<span class="bullet bullet-dot"></span>',
                        "data-kt-menu-placement" => "left-start",
                    ),
                    array(
                        'title'  => 'FaQ',
                        'path'   => 'settings?key=faq',
                        'bullet' => '<span class="bullet bullet-dot"></span>',
                    ),
                    array(
                        'title'  => 'MetaTag',
                        'path'   => 'settings/meta',
                        'bullet' => '<span class="bullet bullet-dot"></span>',
                    ),
                    array(
                        'title'  => 'Kebijakan Privasi',
                        'path'   => 'settings/privacy-policy',
                        'bullet' => '<span class="bullet bullet-dot"></span>',
                    ),
                    array(
                        'title'  => 'Syarat & Ketentuan',
                        'path'   => 'settings/tos',
                        'bullet' => '<span class="bullet bullet-dot"></span>',
                    ),
                    array(
                        'title'  => 'Services',
                        'path'   => 'settings?key=services',
                        'bullet' => '<span class="bullet bullet-dot"></span>',
                    )
                ),
            ),
        ),

        array(
            'title' => 'Panduan Pengguna',
            'path'  => 'userGuides',
            'permission'  => 'userGuides',
            'icon'  => '<i class="bi bi-journals fs-2"></i>',
        ),

        // Separator
        array(
            'content' => '<div class="separator mx-1 my-4" style="border-bottom-color:white !important"></div>',
        ),
    ),

    // Horizontal menu
    'horizontal'    => array(
        // Dashboard
        array(
            'title'   => 'Dashboard',
            'path'    => '',
            'classes' => array('item' => 'me-lg-1'),
        ),
    ),
);
