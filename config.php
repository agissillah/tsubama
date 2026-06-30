<?php
/**
 * =============================================
 * KONFIGURASI WEBSITE PT. TSUBAMA INDONESIA
 * =============================================
 * Modern Industrial Premium Design
 * File ini berisi semua data konfigurasi website.
 * Ubah data di sini untuk mengupdate seluruh website.
 */

// ---- Informasi Perusahaan ----
define('COMPANY_NAME', 'PT. Tsubama Indonesia');
define('COMPANY_BRAND', 'TSUBAMA');
define('COMPANY_TAGLINE', 'Jasa Pembuatan Mesin Industri');
define('COMPANY_DESCRIPTION', 'Jasa pembuatan mesin industri, conveyor, dust collector, filter press, ducting &amp; insulating, fabrication, dan special propose machine.');

// ---- Kontak ----
define('CONTACT_PHONE', '0812 - 8302 - 3362');
define('CONTACT_PHONE_RAW', '081283023362');
define('CONTACT_EMAIL', 'abdul.hakim@tsubama.co.id');

// ---- Alamat ----
define('ADDRESS_SHORT', 'Perum Permata Gardenia, Gresik - Indonesia 61151');
define('ADDRESS_FULL', 'Perum Permata Gardenia No. 6, Manyar, Gresik');
define('ADDRESS_CITY', 'Gresik, Jawa Timur');

// ---- Social Media ----
$social_media = [
    ['icon' => 'fab fa-twitter',      'url' => '#', 'label' => 'Twitter'],
    ['icon' => 'fab fa-facebook-f',   'url' => '#', 'label' => 'Facebook'],
    ['icon' => 'fab fa-linkedin-in',  'url' => '#', 'label' => 'LinkedIn'],
    ['icon' => 'fab fa-instagram',    'url' => '#', 'label' => 'Instagram'],
];

// ---- Navigasi ----
$nav_items = [
    ['label' => 'Home',       'url' => '#hero'],
    ['label' => 'Products',   'url' => '#products'],
    ['label' => 'About',      'url' => '#about'],
    ['label' => 'News',       'url' => '#news'],
    ['label' => 'Contact',    'url' => '#contact'],
];

// ---- Produk ----
$products = [
    [
        'name'  => 'Conveyor',
        'icon'  => 'fas fa-industry',
        'image' => 'uploads/ts_conveyor-722x368.png',
        'desc'  => 'Sistem conveyor berkualitas tinggi untuk berbagai kebutuhan industri manufaktur.',
    ],
    [
        'name'  => 'Dust Collector',
        'icon'  => 'fas fa-cog',
        'image' => 'uploads/ts_dustcolector-722x368.png',
        'desc'  => 'Penangkap debu industri dengan efisiensi tinggi untuk lingkungan kerja bersih.',
    ],
    [
        'name'  => 'Filter Press',
        'icon'  => 'fas fa-filter',
        'image' => 'uploads/filterpress-722x368.png',
        'desc'  => 'Mesin filter press untuk pemisahan padatan dan cairan secara efektif.',
    ],
    [
        'name'  => 'Ducting & Insulating',
        'icon'  => 'fas fa-wrench',
        'image' => 'uploads/Ducting-Insulation-600x368.jpg',
        'desc'  => 'Instalasi ducting dan insulasi untuk distribusi udara yang optimal.',
    ],
    [
        'name'  => 'Fabrication',
        'icon'  => 'fas fa-fire',
        'image' => 'uploads/fabrication-722x368.jpg',
        'desc'  => 'Fabrikasi logam presisi tinggi untuk komponen dan struktur industri.',
    ],
    [
        'name'  => 'Special Propose Machine',
        'icon'  => 'fas fa-puzzle-piece',
        'image' => 'uploads/spm-722x368.png',
        'desc'  => 'Mesin khusus yang dirancang sesuai kebutuhan spesifik pelanggan.',
    ],
];

// ---- Berita ----
$news_items = [
    [
        'title'    => 'Responsible to Environment',
        'date'     => 'January 18, 2016',
        'category' => 'Sustainability',
        'comments' => 0,
        'excerpt'  => 'Komitmen kami terhadap lingkungan diwujudkan melalui teknologi ramah lingkungan dalam setiap produk yang kami hasilkan.',
        'image'    => 'https://images.unsplash.com/photo-1611273426858-450d8e3c9fce?w=600',
        'url'      => '#',
    ],
    [
        'title'    => 'The Engineering of Today',
        'date'     => 'January 7, 2016',
        'category' => 'Engineering',
        'comments' => 0,
        'excerpt'  => 'Inovasi teknik terbaru yang kami terapkan memberikan solusi terbaik bagi kebutuhan industri modern.',
        'image'    => 'https://images.unsplash.com/photo-1504328345606-18bbc8c9d7d1?w=600',
        'url'      => '#',
    ],
    [
        'title'    => 'The Humble Beginnings',
        'date'     => 'January 7, 2016',
        'category' => 'Company',
        'comments' => 0,
        'excerpt'  => 'Perjalanan kami dimulai dari workshop kecil hingga menjadi perusahaan terpercaya di bidang mesin industri.',
        'image'    => 'https://images.unsplash.com/photo-1565793979429-2cbefcaa9994?w=600',
        'url'      => '#',
    ],
];

// ---- Footer Navigation ----
$footer_nav = [
    ['label' => 'Home',       'url' => '#hero'],
    ['label' => 'Products',   'url' => '#products'],
    ['label' => 'About Us',   'url' => '#about'],
    ['label' => 'News',       'url' => '#news'],
    ['label' => 'Contact',    'url' => '#contact'],
];
