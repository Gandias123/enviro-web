<?php
$dTable = array(
    'custom' => array(
        'css' => array(
            'plugins/custom/datatables/datatables.bundle.css',
        ),
        'js'  => array(
            'plugins/custom/datatables/datatables.bundle.js',
        ),
    ),
);

return array(
    'admins' => array(
        'title' => 'Data Admin',
        'assets' => $dTable
    ),
    'dashboard' => array(
        'title'       => 'Dashboard',
        'description' => '',
        'view'        => 'index',
        'layout'      => array(
            'page-title' => array(
                'description' => true,
                'breadcrumb'  => false,
            ),
        ),
        'assets' => array(
            'custom' => array(
                'css' => array(
                    'plugins/custom/datatables/datatables.bundle.css',
                ),
                'js'  => array(
                    'plugins/custom/datatables/datatables.bundle.js',
                ),
            ),
        ),
    ),

    'login'           => array(
        'title'  => 'Login',
        'assets' => array(
            'custom' => array(
                'js' => array(
                    'js/custom/authentication/sign-in/general.js?v1',
                ),
            ),
        ),
        'layout' => array(
            'main' => array(
                'type' => 'blank', // Set blank layout
                'body' => array(
                    'class' => theme()->isDarkMode() ? '' : 'bg-body',
                ),
            ),
        ),
    ),
    'register'        => array(
        'title'  => 'Register',
        'assets' => array(
            'custom' => array(
                'js' => array(
                    'js/custom/authentication/sign-up/general.js',
                ),
            ),
        ),
        'layout' => array(
            'main' => array(
                'type' => 'blank', // Set blank layout
                'body' => array(
                    'class' => theme()->isDarkMode() ? '' : 'bg-body',
                ),
            ),
        ),
    ),
    'forgot-password' => array(
        'title'  => 'Forgot Password',
        'assets' => array(
            'custom' => array(
                'js' => array(
                    'js/custom/authentication/password-reset/password-reset.js',
                ),
            ),
        ),
        'layout' => array(
            'main' => array(
                'type' => 'blank', // Set blank layout
                'body' => array(
                    'class' => theme()->isDarkMode() ? '' : 'bg-body',
                ),
            ),
        ),
    ),

    'roles' => array(
        'title'  => 'Hak Akses',
        '?' => [
            'title' => 'Detail Hak Akses',
            'edit' => [
                'title' => 'Edit Hak Akses'
            ],
        ],
        'assets' => array(
            'custom' => array(
                'css' => array(
                    'plugins/custom/datatables/datatables.bundle.css',
                ),
                'js'  => array(
                    'plugins/custom/datatables/datatables.bundle.js',
                ),
            ),
        ),
    ),
    'banners' => array(
        'title' => 'Data Banner',
        'description' => 'Master Data Banner',
        'create'      => [
            'title'       => 'Tambah Data Banner',
            'description' => 'Tambah data Banner',
            'assets'      => $dTable,
        ],
        '?'      => [
            'edit'      => [
                'title'       => 'Edit Data Banner',
                'description' => 'Edit data banner',
                'assets'      => $dTable
            ],
        ],
        'assets'      => $dTable
    ),
    'admins' => array(
        'title' => 'Data Admin',
        'superadmin'      => [
            'title' => 'Data Superadmin',
            'create' => [
                'title' => 'Tambah Data Admin'
            ],
            'assets'      => $dTable
        ],
        'sport_center'      => [
            'title' => 'Data Admin Sport Center',
            'create' => [
                'title' => 'Tambah Data Admin'
            ],
            'assets'      => $dTable
        ],
        'staff'      => [
            'title' => 'Data Staff',
            'create' => [
                'title' => 'Tambah Data Staff'
            ],
            'assets'      => $dTable
        ],
        '?' => [
            'edit' => [
                'superadmin' => [
                    'title' => 'Edit Data Admin'
                ],
                'sport_center' => [
                    'title' => 'Edit Data Admin'
                ],
                'staff' => [
                    'title' => 'Edit Data Staff'
                ],
            ],
        ],
        'assets' => $dTable
    ), 'bookings' => array(
        'title' => 'Tambah Data Booking',
        'create'      => [
            'title'       => 'Tambah Data Booking',
            'description' => 'Tambah Data Booking',
            'assets'      => $dTable
        ],
        'assets' => $dTable
    ), 'bookingDetails' => array(
        'title' => '',
        'assets' => $dTable
    ), 'bookingStatuses' => array(
        'title' => 'Status Booking',
        'create' => [
            'title' => 'Tambah Status Booking',
            'assets' => $dTable
        ],
        '?' => array(
            'title' => 'Detail Status Booking',
            'edit' => array(
                'title' => 'Edit Status Booking',
            ),
        ),
        'assets' => $dTable
    ), 'facilities' => [
        'title'       => 'Fasilitas',
        'description' => 'Master Data Fasilitas',
        'create'      => [
            'title'       => 'Tambah Data Fasilitas',
            'description' => 'Tambah data fasilitas',
            'assets'      => $dTable,
            'page-title' => [
                'breadcrumb'  => true,
            ]
        ],
        '?'      => [
            'title'       => 'Detail Fasilitas',
            'description' => 'Detail fasilitas',
            'assets'      => $dTable,
        ],
        '?'      => [
            'edit' => [
                'title'       => 'Edit Fasilitas',
                'description' => 'Edit fasilitas',
                'assets'      => $dTable,
            ]
        ],
        'assets'      => array(
            'custom' => array(
                'css' => array(
                    'plugins/custom/datatables/datatables.bundle.css',
                ),
                'js'  => array(
                    'plugins/custom/datatables/datatables.bundle.js',
                ),
            ),
        ),
    ], 'holidays' => array(
        'title' => 'Hari Libur',
        'assets' => $dTable
    ), 'paymentMethods' => array(
        'title' => 'Metode Bayar',
        'create' => [
            'title' => 'Tambah Metode Bayar'
        ],
        '?' => [
            'title' => 'Detail Metode Bayar',
            'edit' => [
                'title' => 'Edit Metode Bayar'
            ],
        ],
        'assets' => $dTable
    ), 'paymentStatuses' => array(
        'title' => '',
        'assets' => $dTable
    ), 'permissions' => array(
        'title' => '',
        'assets' => $dTable
    ), 'regions' => array(
        'title' => 'Data Wilayah',
        'create' => [
            'title' => 'Tambah Data Wilayah',
            'description' => 'Tambah data Data Wilayah',
        ],
        '?' => [
            'edit' => [
                'title' => 'Edit Data Wilayah'
            ],
        ],
        'assets' => $dTable
    ), 'galleries' => array(
        'title' => '',
        'assets' => $dTable
    ), 'settings' => array(
        'title' => '',
        'profile'      => [
            'title' => 'Data Profile',
            'assets'      => $dTable
        ],
        'services'      => [
            'title' => 'Data services',
            'assets'      => $dTable
        ],
        'common' => [
            'title' => 'Pengaturan Umum'
        ],
        'meta' => [
            'title' => 'Setting Meta Tag'
        ],
        'privacy-policy' => [
            'title' => 'Setting Kebijakan Privasi'
        ],
        'tos' => [
            'title' => 'Setting Syarat dan Ketentuan Aplikasi'
        ],
        'assets' => $dTable
    ), 'sportCenters' => array(
        'title' => 'Sport Center',
        'create' => [
            'title' => 'Tambah Sport Center',
            'description' => 'Tambah data Sport Center',
        ],
        '?' => [
            'edit' => [
                'title' => 'Edit Sport Center'
            ],
        ],
        'assets' => $dTable
    ), 'userSportTypes' => array(
        'title' => '',
        'assets' => $dTable
    ),
    'users'         => array(
        'title' => 'Data Customer',
        'assets' => $dTable,
        'create' => [
            'title' => 'Tambah Data Customer'
        ],
        '?' => array(
            'title' => 'Detail Customer',
            'edit' => array(
                'title' => 'Edit Customer',
            ),
        ),
    ),
    'venues' => array(
        'title' => 'Venue',
        'create' => [
            'title' => 'Tambah Venue',
            'description' => 'Tambah data venue',
            'assets' => $dTable
        ],
        '?' => [
            'edit' => [
                'title' => 'Edit Venue'
            ],
        ],
        'assets' => $dTable
    ), 'venueCustomPrices' => array(
        'title' => '',
        'assets' => $dTable
    ), 'venueGalleries' => array(
        'title' => '',
        'assets' => $dTable
    ), 'venuePrices' => array(
        'title' => '',
        'assets' => $dTable
    ), 'sportTypes' => array(
        'title' => 'Jenis Olahraga',
        'create' => [
            'title' => 'Tambah Jenis Olahraga',
            'assets' => $dTable
        ],
        '?' => array(
            'title' => 'Detail Jenis Olahraga',
            'edit' => array(
                'title' => 'Edit Jenis Olahraga',
            ),
        ),
        'assets' => $dTable
    ), 'banks' => array(
        'title' => 'Bank',
        'create' => [
            'title' => 'Tambah Bank',
            'layout'      => array(
                'page-title' => array(
                    'description' => true,
                    'breadcrumb'  => true,
                ),
            ),
            'assets' => $dTable
        ],
        '?' => array(
            'edit' => array(
                'title' => 'Edit Bank',
            ),
        ),
        'assets' => $dTable,
    ), 'reports' => array(
        'title' => 'Laporan',
        'customer'      => [
            'title' => 'Laporan Customer',
            'assets'      => $dTable
        ],
        'sport-center'      => [
            'title' => 'Laporan Sport Center',
            'assets'      => $dTable
        ],
        'income'      => [
            'title' => 'Laporan Pemasukan',
            'assets'      => $dTable
        ],
        'order'      => [
            'title'       => 'Rekap Pemesanan',
            'description' => 'Rekap Pemesanan',
            'assets'      => $dTable
        ],
        'venue_use'      => [
            'title'       => 'Rekap Penggunaan Venue',
            'description' => 'Rekap Penggunaan Venue',
            'assets'      => $dTable
        ],
        'assets' => $dTable
    ), 'sport-centers' => array(
        'title' => 'Data Sport Center',
        'barcode' => [
            'title' => 'Qr Code'
        ],
        'assets' => $dTable,
    ), 'userRates' => array(
        'title' => 'Rating Pengguna',
        'assets' => $dTable,
    ), 'userGuides' => array(
        'title' => 'Panduan Pengguna',
        'create' => [
            'title' => 'Tambah Panduan Pengguna',
            'layout'      => array(
                'page-title' => array(
                    'description' => true,
                    'breadcrumb'  => true,
                ),
            ),
            'assets' => $dTable
        ],
        '?' => array(
            'title' => 'Detail Panduan Pengguna',
            'edit' => array(
                'title' => 'Edit Panduan Pengguna',
            ),
        ),
        'assets' => $dTable,
    ),  'userrate' => array(
        'title' => 'Detail Rating',
        'create' => [
            'title' => 'Detail Rating',
            'layout'      => array(
                'page-title' => array(
                    'description' => true,
                    'breadcrumb'  => true,
                ),
            ),
            'assets' => $dTable
        ],
        '?' => array(
            'title' => 'Detail Rating',
            'edit' => array(
                'title' => 'Detail Rating',
            ),
        ),
        'assets' => $dTable,
    ), 'userTypes' => array(
        'title' => 'Tipe Pelanggan',
        'create' => [
            'title' => 'Tambah Tipe Pelanggan',
            'layout'      => array(
                'page-title' => array(
                    'description' => true,
                    'breadcrumb'  => true,
                ),
            ),
            'assets' => $dTable
        ],
        '?' => array(
            'title' => 'Detail Tipe Pelanggan',
            'edit' => array(
                'title' => 'Edit Tipe Pelanggan',
            ),
        ),
        'assets' => $dTable,
    ), 'scUserTypes' => array(
        'title' => 'Tipe Pelanggan Sport Center',
        'create' => [
            'title' => 'Tambah Tipe Pelanggan Sport Center',
            'layout'      => array(
                'page-title' => array(
                    'description' => true,
                    'breadcrumb'  => true,
                ),
            ),
            'assets' => $dTable
        ],
        '?' => array(
            'title' => 'Detail Tipe Pelanggan Sport Center',
            'edit' => array(
                'title' => 'Edit Tipe Pelanggan Sport Center',
            ),
        ),
        'assets' => $dTable,
    ), 'scVouchers' => array(
        'title' => 'Tipe Pelanggan Sport Center',
        'create' => [
            'title' => 'Tambah Tipe Pelanggan Sport Center',
            'layout'      => array(
                'page-title' => array(
                    'description' => true,
                    'breadcrumb'  => true,
                ),
            ),
            'assets' => $dTable
        ],
        '?' => array(
            'title' => 'Detail Tipe Pelanggan Sport Center',
            'edit' => array(
                'title' => 'Edit Tipe Pelanggan Sport Center',
            ),
        ),
        'assets' => $dTable,
    )

);
