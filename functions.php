<?php
function galeri_tema_kurulumu() {
    // Öne çıkan görsel desteği (Arabalar için şart)
    add_theme_support('post-thumbnails');
    // Sayfa başlığı desteği
    add_theme_support('title-tag');
    // Sayfa düzenleyiciler için tam genişlik stilleri
    add_theme_support('align-wide');
    
    // Menü konumu tanımı
    register_nav_menus(array(
        'primary' => __('Ana Menü', 'galeri-tema')
    ));
}
add_action('after_setup_theme', 'galeri_tema_kurulumu');

// CSS Dosyasını Dahil Etme
function galeri_stilleri() {
    wp_enqueue_style('galeri-main-style', get_stylesheet_uri());
}
add_action('wp_enqueue_scripts', 'galeri_stilleri');

// Akademik Puan Artıracak Kod: Özel Araba Post Türü Oluşturma
function araba_post_turu() {
    $labels = array(
        'name'               => 'Arabalar',
        'singular_name'      => 'Araba',
        'menu_name'          => 'Araba Galerisi',
        'add_new_item'       => 'Yeni Araba Ekle',
        'edit_item'          => 'Arabayı Düzenle'
    );
    $args = array(
        'labels'             => $labels,
        'public'             => true,
        'has_archive'        => true,
        'menu_icon'          => 'dashicons-performance', // Panelde araba ikonu gösterir
        'supports'           => array('title', 'editor', 'thumbnail', 'excerpt'),
        'show_in_rest'       => true, // Sayfa düzenleyicinin (Gutenberg) çalışması için ŞART
    );
    register_post_type('araba', $args);
}
add_action('init', 'araba_post_turu');