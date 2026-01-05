<?php
  

function strategy_assets() {
  
    
  wp_enqueue_style( 'maincss', get_template_directory_uri() . '/assets/css/main.css?ver='.time(), array(), false, 'all' );
  
  wp_enqueue_style( 'vendor', get_template_directory_uri() . '/assets/css/vendor.css?ver='.time(), array(), false, 'all' );
  
  wp_enqueue_script( 'main', get_template_directory_uri() . '/assets/js/main.js?ver=9999', array(), '20151215', true );
}

add_filter('style_loader_tag', 'development_disable_style_caching');
function development_disable_style_caching($tag){
  return str_replace(get_bloginfo('version'), time(), $tag);
}

add_action( 'wp_enqueue_scripts', 'strategy_assets' );
add_theme_support( 'post-thumbnails', array( 'post' ) );

show_admin_bar(false);


function custom_excerpt_length( $length ) {
    return 20; // заменить 20 на нужное количество слов
}
add_filter( 'excerpt_length', 'custom_excerpt_length', 999 );


add_action('init', function() {
    register_post_type('team', [
        'labels' => [
            'name' => 'Команда',
            'singular_name' => 'Сотрудник',
            'add_new' => 'Добавить',
            'add_new_item' => 'Добавить Сотрудника',
            'edit_item' => 'Редактировать Сотрудника',
            'new_item' => 'Новая Сотрудник',
            'view_item' => 'Посмотреть Сотрудника',
            'search_items' => 'Искать Сотрудника',
            'not_found' => 'Ничего не найдено',
            'menu_name' => 'Команда',
        ],
        'public' => true,
        'has_archive' => true,
        'show_in_rest' => true,
        'menu_icon' => 'dashicons-groups',
        'menu_position' => 6,
        'supports' => ['title', 'editor', 'thumbnail', 'excerpt', 'author', 'comments'],
        'rewrite' => ['slug' => 'team'],
        'hierarchical' => false,
    ]);
});

add_action('init', function() {
    register_post_type('job', [
        'labels' => [
            'name' => 'Вакансии',
            'singular_name' => 'Вакансия',
            'add_new' => 'Добавить',
            'add_new_item' => 'Добавить Вакансию',
            'edit_item' => 'Редактировать Вакансию',
            'new_item' => 'Новая Вакансия',
            'view_item' => 'Посмотреть Вакансию',
            'search_items' => 'Искать Вакансию',
            'not_found' => 'Ничего не найдено',
            'menu_name' => 'Вакансии',
        ],
        'public' => true,
        'has_archive' => true,
        'show_in_rest' => true,
        'menu_icon' => 'dashicons-businessperson',
        'menu_position' => 7,
        'supports' => ['title', 'editor', 'thumbnail', 'excerpt', 'author', 'comments'],
        'rewrite' => ['slug' => 'job'],
        'hierarchical' => false,
    ]);
});




if( function_exists('acf_add_options_page') ) {
    acf_add_options_page(array(
        'page_title'    => 'Настройки темы',
        'menu_title'    => 'Настройки контента',
        'menu_slug'     => 'theme-general-settings',
        'capability'    => 'edit_posts',
        'position'    => 8,
        'redirect'      => false
    ));
}

add_filter('wpcf7_autop_or_not', '__return_false');



add_action('wp_ajax_filter_posts', 'filter_posts');
add_action('wp_ajax_nopriv_filter_posts', 'filter_posts');

function filter_posts() {
    $data = json_decode(file_get_contents('php://input'), true);

    $args = [
        'post_type'      => 'post',
        'posts_per_page' => -1,
    ];

    if (!empty($data['category'])) {
        $args['tax_query'] = [
            [
                'taxonomy' => 'category',
                'field'    => 'slug',
                'terms'    => sanitize_text_field($data['category']),
            ],
        ];
    }

    $query = new WP_Query($args);
    $posts = [];

    while ($query->have_posts()) {
        $query->the_post();
        $posts[] = [
            'title'     => get_the_title(),
            'excerpt' => wp_trim_words( get_the_excerpt(), 20, '…' ),
            'permalink' => get_permalink(),
            'thumbnail' => get_the_post_thumbnail_url(get_the_ID(), 'medium'),
            'date'      => get_field('post-date'),
        ];
    }

    wp_reset_postdata();

    wp_send_json($posts);
    wp_die();
}







  





add_action( 'after_setup_theme', 'woocommerce_support' );
function woocommerce_support() {
    add_theme_support( 'woocommerce' );
}













