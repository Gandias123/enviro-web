<?php
return array(
    // Product
    'product' => array(
        'name'        => '',
        'description' => '',
        'preview'     => '',
        'home'        => '',
        'purchase'    => '',
        'licenses'    => array(
            'terms' => '',
            'types' => array(
                array(
                    'title'       => 'Regular License',
                    'description' => 'For single end product used by you or one client',
                    'tooltip'     => 'Use, by you or one client in a single end product which end users are not charged for',
                    'price'       => '39',
                ),
                array(
                    'title'       => 'Extended License',
                    'description' => 'For single SaaS app with paying users',
                    'tooltip'     => 'Use, by you or one client, in a single end product which end users can be charged for.',
                    'price'       => '939',
                ),
            ),
        ),

    ),

    // Meta
    'meta'    => array(
        'title'       => '',
        'description' => '',
        'keywords'    => '',
        'canonical'   => '',
    ),

    // General
    'general' => array(
        'website'             => '',
        'about'               => '',
        'contact'             => '',
        'support'             => '',
        'bootstrap-docs-link' => '',
        'licenses'            => '',
        'social-accounts'     => array(
            array(
                'name' => 'Youtube', 'url' => '', 'logo' => 'svg/social-logos/youtube.svg', "class" => "h-20px",
            ),

        ),
    ),

    // Layout
    'layout'  => array(
        // Docs


        // Illustration
        'illustrations' => array(
            'set' => 'dozzy-1',
        ),


    ),

);
