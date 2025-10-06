<?php
if (!defined('_S_VERSION')) {
  define('_S_VERSION', '1.0.0');
}

function fast_vid_setup() {
  add_theme_support('title-tag');

  add_theme_support(
    'html5',
    array(
      'search-form',
      'comment-form',
      'comment-list',
      'gallery',
      'caption',
      'style',
      'script',
    )
  );
}
add_action('after_setup_theme', 'fast_vid_setup');

add_filter('template_include', function($template) {
  if (is_singular('product')) {
      return get_stylesheet_directory() . '/woocommerce/single-product.php';
  }
  return $template;
});

add_filter('template_include', function($template) {
  if ( is_page('отзывы') ) {
      return get_stylesheet_directory() . '/woocommerce/page-product-reviews.php';
  }
  return $template;
});

function fast_vid_scripts() {
  wp_enqueue_style('fast-vid-global-style', get_stylesheet_uri(), array(), _S_VERSION);

  wp_enqueue_style('reset-style', get_template_directory_uri() . '/css/reset.css', array(), _S_VERSION);
  
  wp_enqueue_style('fonts-style', get_template_directory_uri() . '/fonts/fonts.css', array(), _S_VERSION);
  wp_enqueue_style('header-style', get_template_directory_uri() . '/css/header.min.css', array(), _S_VERSION);
  wp_enqueue_style('footer-style', get_template_directory_uri() . '/css/footer.min.css', array(), _S_VERSION);
  
  if ( is_singular('product')) {
    wp_enqueue_style('swiper-style', 'https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css', array(), null);
    wp_enqueue_style('item-page-style', get_template_directory_uri() . '/css/style-item-page.min.css', [], _S_VERSION);
    wp_enqueue_style('quest-style', get_template_directory_uri() . '/css/quest.min.css', [], _S_VERSION);

    wp_enqueue_script('swiper', 'https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js', array(), null, true);
    wp_enqueue_script('item-page-script', get_template_directory_uri() . '/js/script-item-page.js', array('swiper'), true);
  } 

  //template-home
  if (is_page('Главная')) {
    wp_enqueue_style('swiper-style', 'https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css', array(), null);
    wp_enqueue_style('main-style', get_template_directory_uri() . '/css/style.min.css', array(), _S_VERSION);

    wp_enqueue_script('swiper', 'https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js', array(), null, true);
    wp_enqueue_script('running-stroke-script', get_template_directory_uri() . '/js/running-stroke.js', array(), true);
    wp_enqueue_script('main-script', get_template_directory_uri() . '/js/script.js', array('swiper'), true);
  }

  //template-about
  if (is_page_template('template-about.php')) {
    wp_enqueue_style('quest-style', get_template_directory_uri() . '/css/quest.min.css', [], _S_VERSION);
    wp_enqueue_style('swiper-style', 'https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css', array(), null);
    wp_enqueue_style('about-style', get_template_directory_uri() . '/css/style-about.min.css', [], _S_VERSION);
  
    wp_enqueue_script('swiper', 'https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js', array(), null, true);
    wp_enqueue_script('running-stroke-script', get_template_directory_uri() . '/js/running-stroke.js', array(), true);
    wp_enqueue_script('about-script', get_template_directory_uri() . '/js/script-about.js', [], _S_VERSION, true);
  }

  //template-agree
  if (is_page_template('template-agree.php')) {
    wp_enqueue_style('agree-style', get_template_directory_uri() . '/css/style-agree.min.css', [], _S_VERSION);
  }

  //template-best
  if (is_page_template('template-best.php')) {
    wp_enqueue_style('swiper-style', 'https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css', array(), null);
    wp_enqueue_style('catalog-style', get_template_directory_uri() . '/css/style-catalog.min.css', [], _S_VERSION);

    wp_enqueue_script('swiper', 'https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js', array(), null, true);
    wp_enqueue_script('search-script', get_template_directory_uri() . '/js/script-search.js', [], _S_VERSION, true);
    wp_enqueue_script('catalog-script', get_template_directory_uri() . '/js/script-catalog.js', [], _S_VERSION, true);
  }

  //template-brand-page 
  if (is_page_template('template-brand-page.php')) {
    wp_enqueue_style('brand-page-style', get_template_directory_uri() . '/css/style-brand-page.min.css', [], _S_VERSION);

    wp_enqueue_script('brand-page-script', get_template_directory_uri() . '/js/script-brand-page.js', [], _S_VERSION, true);
  }

  //template-brands 
  if (is_page_template('template-brands.php')) {
    wp_enqueue_style('brands-style', get_template_directory_uri() . '/css/style-brands.min.css', [], _S_VERSION);

    wp_enqueue_script('main-script', get_template_directory_uri() . '/js/script.js', array('swiper'), true);
  }

  //template-catalog 
  if (is_page_template('template-catalog.php')) {
    wp_enqueue_style('swiper-style', 'https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css', array(), null);
    wp_enqueue_style('catalog-style', get_template_directory_uri() . '/css/style-catalog.min.css', [], _S_VERSION);

    wp_enqueue_script('swiper', 'https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js', array(), null, true);
    wp_enqueue_script('search-script', get_template_directory_uri() . '/js/script-search.js', [], _S_VERSION, true);
    wp_enqueue_script('catalog-script', get_template_directory_uri() . '/js/script-catalog.js', [], _S_VERSION, true);
  }

  //template-favorite 
  if (is_page_template('template-favorite.php')) {
    wp_enqueue_style('swiper-style', 'https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css', array(), null);
    wp_enqueue_style('catalog-style', get_template_directory_uri() . '/css/style-catalog.min.css', [], _S_VERSION);

    wp_enqueue_script('swiper', 'https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js', array(), null, true);
    wp_enqueue_script('search-script', get_template_directory_uri() . '/js/script-search.js', [], _S_VERSION, true);
    wp_enqueue_script('catalog-script', get_template_directory_uri() . '/js/script-catalog.js', [], _S_VERSION, true);
  }

  //template-confirm 
  if (is_page_template('template-confirm.php')) {
    wp_enqueue_style('confirm-style', get_template_directory_uri() . '/css/style-confrim.min.css', [], _S_VERSION);

    wp_enqueue_script('confirm-script', get_template_directory_uri() . '/js/script-confirm.js', [], _S_VERSION, true);
  }

  //template-contacts 
  if (is_page_template('template-contacts.php')) {
    wp_enqueue_style('contacts-style', get_template_directory_uri() . '/css/style-contacts.min.css', [], _S_VERSION);
    wp_enqueue_style('quest-style', get_template_directory_uri() . '/css/quest.min.css', [], _S_VERSION);

    wp_enqueue_script('delivery-script', get_template_directory_uri() . '/js/script-delivery.js', [], _S_VERSION, true);
  }

  //template-delivery 
  if (is_page_template('template-delivery.php')) {
    wp_enqueue_style('delivery-style', get_template_directory_uri() . '/css/style-deilvery.min.css', [], _S_VERSION);
    wp_enqueue_style('quest-style', get_template_directory_uri() . '/css/quest.min.css', [], _S_VERSION);

    wp_enqueue_script('delivery-script', get_template_directory_uri() . '/js/script-delivery.js', [], _S_VERSION, true);
  }

  //template-product-reviews 
  if (is_page('product-reviews')) {
    wp_enqueue_style('feedback-style', get_template_directory_uri() . '/css/style-feedback.min.css', [], _S_VERSION);

    wp_enqueue_script('feedback-script', get_template_directory_uri() . '/js/script-feedback.js', [], _S_VERSION, true);
  }

  //template-how 
  if (is_page_template('template-how.php')) {
    wp_enqueue_style('how-style', get_template_directory_uri() . '/css/style-how.min.css', [], _S_VERSION);

    wp_enqueue_script('main-script', get_template_directory_uri() . '/js/script.js', array(), true);
  }

  //template-item-page
  if (is_page_template('template-item-page.php')) {
    wp_enqueue_style('swiper-style', 'https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css', array(), null);
    wp_enqueue_style('item-page-style', get_template_directory_uri() . '/css/style-item-page.min.css', [], _S_VERSION);
    wp_enqueue_style('quest-style', get_template_directory_uri() . '/css/quest.min.css', [], _S_VERSION);

    wp_enqueue_script('swiper', 'https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js', array(), null, true);
    wp_enqueue_script('item-page-script', get_template_directory_uri() . '/js/script-item-page.js', array('swiper'), true);
  }

  //template-map
  if (is_page_template('template-map.php')) {
    wp_enqueue_style('map-style', get_template_directory_uri() . '/css/style-map.min.css', [], _S_VERSION);
  }
  
  //template-me
  if (is_page_template('template-me.php')) {
    wp_enqueue_style('me-style', get_template_directory_uri() . '/css/style-me.min.css', [], _S_VERSION);

    wp_enqueue_script('me-script', get_template_directory_uri() . '/js/script-me.js', array(), true);
  }

  //template-new
  if (is_page_template('template-new.php')) {
    wp_enqueue_style('swiper-style', 'https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css', array(), null);
    wp_enqueue_style('catalog-style', get_template_directory_uri() . '/css/style-catalog.min.css', [], _S_VERSION);

    wp_enqueue_script('swiper', 'https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js', array(), null, true);
    wp_enqueue_script('search-script', get_template_directory_uri() . '/js/script-search.js', [], _S_VERSION, true);
    wp_enqueue_script('catalog-script', get_template_directory_uri() . '/js/script-catalog.js', [], _S_VERSION, true);
  }

  //template-news-page
  if (is_page_template('template-news-page.php')) {
    wp_enqueue_style('catalog-style', get_template_directory_uri() . '/css/style-news-page.min.css', [], _S_VERSION);

    wp_enqueue_script('news-page-script', get_template_directory_uri() . '/js/script-news-page.js', [], _S_VERSION, true);
  }

  //template-news
  if (is_page_template('template-news.php')) {
    wp_enqueue_style('swiper-style', 'https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css', array(), null);
    wp_enqueue_style('news-style', get_template_directory_uri() . '/css/style-news.min.css', [], _S_VERSION);

    wp_enqueue_script('swiper', 'https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js', array(), null, true);
    wp_enqueue_script('news-script', get_template_directory_uri() . '/js/script-news.js', [], _S_VERSION, true);
  }

  //template-news
  if (is_page_template('template-privacy.php')) {
    wp_enqueue_style('privacy-style', get_template_directory_uri() . '/css/style-privacy.min.css', [], _S_VERSION);
  }

  //template-registr
  if (is_page_template('template-registr.php')) {
    wp_enqueue_style('registr-style', get_template_directory_uri() . '/css/style-registr.min.css', [], _S_VERSION);

    wp_enqueue_script('registr-script', get_template_directory_uri() . '/js/script-registr.js', [], _S_VERSION, true);
  }

  //template-sales-page
  if (is_page_template('template-sales-page.php')) {
    wp_enqueue_style('sales-page-style', get_template_directory_uri() . '/css/style-sales-page.min.css', [], _S_VERSION);
    wp_enqueue_style('catalog-style', get_template_directory_uri() . '/css/style-catalog.min.css', [], _S_VERSION);

    wp_enqueue_script('sales-page-script', get_template_directory_uri() . '/js/script-sale-page.js', [], _S_VERSION, true);
  }

  //template-sales
  if (is_page_template('template-sales.php')) {
    wp_enqueue_style('swiper-style', 'https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css', array(), null);
    wp_enqueue_style('catalog-style', get_template_directory_uri() . '/css/style-catalog.min.css', [], _S_VERSION);
    wp_enqueue_style('sales-style', get_template_directory_uri() . '/css/style-sales.min.css', [], _S_VERSION);

    wp_enqueue_script('swiper', 'https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js', array(), null, true);
    wp_enqueue_script('search-script', get_template_directory_uri() . '/js/script-search.js', [], _S_VERSION, true);
    wp_enqueue_script('catalog-script', get_template_directory_uri() . '/js/script-catalog.js', [], _S_VERSION, true);
  }

  //phone-number
  function the_phone_link($class = 'header-top__phone-number') {
    $phone = get_field('phone_number');
    if (!$phone) return;

    $tel = preg_replace('/\D+/', '', $phone);
    $tel = '+' . $tel;

    echo '<a class="' .esc_attr($class) .'" href="tel:' . esc_attr($tel) . '">' . esc_html($phone) . '</a>';
  }

  wp_enqueue_script('flubber-script', 'https://unpkg.com/flubber', array(), null, true);
  wp_enqueue_script('header-script', get_template_directory_uri() . '/js/header.js', array(), true);
  
}
add_action('wp_enqueue_scripts', 'fast_vid_scripts');

//search
add_action('wp_ajax_search_products', 'my_search_products');
add_action('wp_ajax_nopriv_search_products', 'my_search_products');

function my_search_products() {
    $term = sanitize_text_field($_GET['term']);

    $args = [
        'post_type'      => 'product',
        'posts_per_page' => 10,
        's'              => $term,
    ];

    $query = new WP_Query($args);
    $results = [];

    if ($query->have_posts()) {
        while ($query->have_posts()) {
            $query->the_post();
            global $product;

            $results[] = [
                'title' => get_the_title(),
                'url'   => get_permalink(),
                'price' => $product->get_price_html(),
                'image' => get_the_post_thumbnail_url(get_the_ID(), 'thumbnail')
            ];
        }
    }

    wp_reset_postdata();
    wp_send_json($results);
}

add_action('wp_enqueue_scripts', function () {
  wp_enqueue_script(
      'my-search', 
      get_stylesheet_directory_uri() . '/js/header.js', 
      ['jquery'], 
      null, 
      true
  );

  wp_localize_script('my-search', 'my_ajax_object', [
      'ajax_url' => admin_url('admin-ajax.php')
  ]);
});

//счетчик товаров
add_action('wp_ajax_get_cart_info', 'get_cart_info_callback');
add_action('wp_ajax_nopriv_get_cart_info', 'get_cart_info_callback');

function get_cart_info_callback() {
    $count = WC()->cart->get_cart_contents_count();
    $total = WC()->cart->get_cart_contents_total();
    $total = round($total);
    wp_send_json(array(
        'count' => $count,
        'total' => $total
    ));
}


//отключение рендеринга страниц woocommerce
remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_title', 5 );
remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_rating', 10 );
remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_price', 10 );
remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_excerpt', 20 );
remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_add_to_cart', 30 );
remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_meta', 40 );
remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_sharing', 50 );


//call-request dynamic options
add_filter('wpcf7_form_elements', function($content) {
  if (strpos($content, 'call_question') !== false) {
      $options = '';
      if (have_rows('call-request')):
          while (have_rows('call-request')): the_row();
              $question = get_sub_field('call-request__question');
              if ($question) {
                  $options .= esc_html($question) . '|';
              }
          endwhile;
      endif;
      $options = rtrim($options, '|');
      $content = str_replace('call_question', 'call_question "' . $options . '"', $content);
  }
  return $content;
});

//registration
add_action('wp_ajax_nopriv_custom_register', 'custom_register');
add_action('wp_ajax_custom_register', 'custom_register');

function custom_register() {
    if (!isset($_POST['email'], $_POST['password'], $_POST['name'])) {
        wp_send_json_error('Не все поля заполнены');
    }

    $email = sanitize_email($_POST['email']);
    $password = $_POST['password'];
    $name = sanitize_text_field($_POST['name']);

    if (email_exists($email)) {
        wp_send_json_error('Пользователь с такой почтой уже существует');
    }

    $user_id = wc_create_new_customer($email, '', $password);
    if (is_wp_error($user_id)) {
        wp_send_json_error($user_id->get_error_message());
    }

    wp_update_user([
        'ID' => $user_id,
        'display_name' => $name,
        'nickname' => $name,
    ]);

    wp_set_current_user($user_id);
    wp_set_auth_cookie($user_id);

    wp_send_json_success('Вы успешно зарегистрированы');
}

add_action('wp_ajax_nopriv_custom_login', 'custom_login');
add_action('wp_ajax_custom_login', 'custom_login');

function custom_login() {
    if (!isset($_POST['email'], $_POST['password'])) {
        wp_send_json_error('Заполните все поля');
    }

    $creds = [
        'user_login'    => sanitize_email($_POST['email']),
        'user_password' => $_POST['password'],
        'remember'      => isset($_POST['remember']) ? true : false,
    ];

    $user = wp_signon($creds, false);

    if (is_wp_error($user)) {
        wp_send_json_error($user->get_error_message());
    } else {
      wp_send_json_success(['redirect' => site_url('/me/')]);
    }

    wp_send_json_success('Вы успешно авторизованы');
}

function my_scripts() {
  if (is_page_template('template-registr.php')) {
      wp_enqueue_script(
          'script-registr',
          get_template_directory_uri() . '/js/script-registr.js',
          ['jquery'],
          '1.0.0',
          true
      );

      wp_localize_script('script-registr', 'my_ajax_object', [
          'ajax_url' => admin_url('admin-ajax.php')
      ]);
  }
}
add_action('wp_enqueue_scripts', 'my_scripts');


//catalog фильтры
add_action( 'wp_enqueue_scripts', 'my_filter_scripts' );
function my_filter_scripts() {
  if (is_page_template('template-catalog.php') || is_page_template('template-best.php')) {
    wp_enqueue_script( 'my-filters', get_template_directory_uri() . '/js/filters.js', ['jquery'], null, true );
    wp_localize_script( 'my-filters', 'ajaxurl', admin_url( 'admin-ajax.php' ));
  }
}

add_action( 'wp_enqueue_scripts', 'enqueue_filters_new' );
function enqueue_filters_new() {
  if (is_page_template('template-new.php')) {
    wp_enqueue_script( 'my-filters-new', get_template_directory_uri() . '/js/filters-new.js', ['jquery'], null, true );
    wp_localize_script( 'my-filters-new', 'ajaxurl', admin_url( 'admin-ajax.php' ));
  }
}

add_action( 'wp_enqueue_scripts', 'enqueue_filters_sales' );
function enqueue_filters_sales() {
  if (is_page_template('template-sales.php')) {
    wp_enqueue_script( 'my-filters-sales', get_template_directory_uri() . '/js/filters-sales.js', ['jquery'], null, true );
    wp_localize_script( 'my-filters-sales', 'ajaxurl', admin_url( 'admin-ajax.php' ));
  }
}

add_action( 'wp_enqueue_scripts', 'enqueue_filters_sales_page' );
function enqueue_filters_sales_page() {
  if (is_page_template('template-sales-page.php')) {
    wp_enqueue_script( 'my-filters-sales-page', get_template_directory_uri() . '/js/filters-sales-page.js', ['jquery'], null, true );
    wp_localize_script( 'my-filters-sales-page', 'ajaxurl', admin_url( 'admin-ajax.php' ));
  }
}

add_action( 'wp_enqueue_scripts', 'enqueue_profile' );
function enqueue_profile() {
  if (is_page_template('template-me.php')) {
    wp_enqueue_script('profile-js', get_template_directory_uri() . '/js/profile.js', ['jquery'], null, true);
    wp_localize_script('profile-js', 'ajaxurl', admin_url('admin-ajax.php'));
  }
}

// Функция для максимальной цены среди товаров со скидкой
function get_max_sale_price_for_category($cat_slug = '') {
  global $wpdb;

  $query = "
      SELECT MAX(CAST(pm.meta_value AS DECIMAL(10,2)))
      FROM {$wpdb->posts} p
      INNER JOIN {$wpdb->postmeta} pm ON p.ID = pm.post_id
      WHERE p.post_type = 'product'
        AND p.post_status = 'publish'
        AND pm.meta_key = '_sale_price'
  ";

  if ($cat_slug) {
      $query .= $wpdb->prepare(" AND EXISTS (
          SELECT 1 FROM {$wpdb->term_relationships} tr
          INNER JOIN {$wpdb->term_taxonomy} tt ON tr.term_taxonomy_id = tt.term_taxonomy_id
          INNER JOIN {$wpdb->terms} t ON tt.term_id = t.term_id
          WHERE tr.object_id = p.ID AND t.slug = %s
      )", $cat_slug);
  }

  $max_price = $wpdb->get_var($query);
  return $max_price ? $max_price : 0;
}
add_action('wp_ajax_get_max_sale_price', 'get_max_sale_price');
add_action('wp_ajax_nopriv_get_max_sale_price', 'get_max_sale_price');

function get_max_sale_price() {
    $cat = !empty($_POST['category']) ? sanitize_text_field($_POST['category']) : '';
    $max_price = get_max_sale_price_for_category($cat);
    wp_send_json(array('max_price' => $max_price));
}

function filter_products() {
  if (!class_exists('WooCommerce')) {
    wp_send_json_error('WooCommerce не активен');
    wp_die();
  }

  $limit     = !empty($_POST['limit']) ? intval($_POST['limit']) : -1;
  $max_price = !empty($_POST['max_price']) ? floatval($_POST['max_price']) : 0;
  $category  = !empty($_POST['category']) ? sanitize_text_field($_POST['category']) : '';
  $is_sales_page = isset($_POST['is_sales_page']) && $_POST['is_sales_page'] == 1;
  $is_sales_attr_page = isset($_POST['is_sales_attr_page']) && $_POST['is_sales_attr_page'] == 1;

  $args = array(
      'post_type'      => 'product',
      'posts_per_page' => $limit,
      'post_status'    => 'publish',
      'orderby'        => 'date',
      'order'          => 'DESC',
      'meta_query'     => array(),
  );

  if ( $max_price > 0 ) {
      $args['meta_query'][] = array(
          'key'     => '_price',
          'value'   => $max_price,
          'compare' => '<=',
          'type'    => 'NUMERIC',
      );
  }

  if ($is_sales_page) {
    $args['meta_query'][] = array(
        'key'     => '_sale_price',
        'value'   => 0,
        'compare' => '>',
        'type'    => 'NUMERIC',
    );
  }

  if ($is_sales_attr_page) {
    $args['tax_query'][] = array(
        'taxonomy' => 'pa_akciya',
        'field'    => 'slug',
        'terms'    => array('skidki-60-vitaminy'),
    );
  }

  if ( !empty($category) ) {
      $args['tax_query'][] = array(
          'taxonomy' => 'product_cat',
          'field'    => 'slug',
          'terms'    => $category,
      );
  }

  $query = new WP_Query($args);

  ob_start();
  $count = 0;

  $is_sales_page = false;
  if (isset($_POST['is_sales_page']) && $_POST['is_sales_page'] == 1) {
      $is_sales_page = true;
  }

  if ($query->have_posts()) {
      while ($query->have_posts()) {
          $query->the_post();

          $product = wc_get_product(get_the_ID());

          if (!$product) {
              continue;
          }
          
          if ($limit > 0 && $count >= $limit) {
            break;
          }
        $count++;
          ?>
    <div class="grid-item__wrapper">
      <div class="swiper-slide-best grid-item">
          <?php
            if ($is_sales_page && $product->is_on_sale()) {
                $regular_price = floatval($product->get_regular_price());
                $sale_price    = floatval($product->get_sale_price());
                $discount_percent = round((($regular_price - $sale_price) / $regular_price) * 100);
                echo '<div class="slide-2-discount">' . $discount_percent . '%</div>';
            }
          ?>
          <div class="slide-best-img">
            <a href="<?php the_permalink(); ?>">
              <?php echo wp_get_attachment_image( $product->get_image_id(), 'medium' ); ?>
            </a>
          </div>
          <?php
          $user_id   = get_current_user_id();
          $favorites = $user_id ? get_user_meta($user_id, '_favorite_products', true) : [];

          $is_favorite = is_array($favorites) && in_array($product->get_id(), $favorites);
          ?>
          <div class="slide-2-heart slide-best-heart <?php echo $is_favorite ? 'slide-heart--active' : ''; ?>" data-product-id="<?php echo esc_attr( get_the_ID() ); ?>">
            <svg width="40" height="40" viewBox="0 0 35 35" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path
                  d="M4.37 12.46C4.37 20.59 17.5 29.89 17.5 29.89C17.5 29.89 30.62 20.59 30.62 12.46C30.62 7.42 27.52 5.1 23.69 5.1C20.98 5.1 18.63 6.76 17.5 9.17C16.36 6.76 14.01 5.1 11.3 5.1C7.47 5.1 4.37 8.39 4.37 12.46Z"
                  stroke="#00582A" stroke-width="1.5" stroke-linejoin="round" />
            </svg>
          </div>
          <div class="grid-item__inner">
            <div class="slide-best-description">
              <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
            </div>
            <div class="slide-best-rate">
                <?php 
                    if ( wc_review_ratings_enabled() ) {
                        $average = $product->get_average_rating();
                        $count   = $product->get_review_count();
                        if ( $count > 0 ) {
                            echo '<div class="rate-avg">' . number_format($average, 1) . '</div>';
                            echo '<div class="rate-star">
                                    <img src="' . get_template_directory_uri() . '/img/star-rate.svg" alt="star-rate">
                                  </div>';
                            echo '<div class="rate-comments">' . $count . ' отзыв' . ($count > 1 ? 'ов' : '') . '</div>';
                        }
                    }
                    ?>
            </div>
            <div class="slide-best-price">
                <?php 
                    if ( $product->is_on_sale() ) {
                        $regular_price = wc_price( $product->get_regular_price() );
                        $sale_price    = wc_price( $product->get_sale_price() );
                        echo '<div class="current-price">' . $sale_price . '</div>';
                        echo '<div class="sale-price">' . $regular_price . '</div>';
                    } else {
                        $price = wc_price( $product->get_price() );
                        echo '<div class="current-price">' . $price . '</div>';
                    }
                    ?>
            </div>
            <button class="slide-best-button button-anim add_to_cart_button ajax_add_to_cart"
                data-product_id="<?php echo $product->get_id(); ?>">
                <span class="button-text">в корзину</span>
                <span class="button-decor">
                  <svg width="40" height="40" viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <path d="M0 0C15.92 16.63 24.69 17.01 40 0L40 40C24.05 24.72 15.31 25.49 0 40L0 0Z" fill="#F0EEEE" />
                  </svg>
                </span>
                <span class="button-arrow">
                  <svg width="35.000000" height="35.000000" viewBox="0 0 35 35" fill="none"
                      xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                      <path
                        d="M23.33 26.25C24.1 26.25 24.84 26.55 25.39 27.1C25.94 27.65 26.25 28.39 26.25 29.16C26.25 29.94 25.94 30.68 25.39 31.22C24.84 31.77 24.1 32.08 23.33 32.08C22.55 32.08 21.81 31.77 21.27 31.22C20.72 30.68 20.41 29.94 20.41 29.16C20.41 28.39 20.72 27.65 21.27 27.1C21.81 26.55 22.55 26.25 23.33 26.25ZM23.33 27.7C22.94 27.7 22.57 27.86 22.3 28.13C22.02 28.4 21.87 28.77 21.87 29.16C21.87 29.55 22.02 29.92 22.3 30.19C22.57 30.47 22.94 30.62 23.33 30.62C23.72 30.62 24.09 30.47 24.36 30.19C24.63 29.92 24.79 29.55 24.79 29.16C24.79 28.77 24.63 28.4 24.36 28.13C24.09 27.86 23.72 27.7 23.33 27.7ZM10.2 26.25C10.98 26.25 11.72 26.55 12.27 27.1C12.81 27.65 13.12 28.39 13.12 29.16C13.12 29.94 12.81 30.68 12.27 31.22C11.72 31.77 10.98 32.08 10.2 32.08C9.43 32.08 8.69 31.77 8.14 31.22C7.59 30.68 7.29 29.94 7.29 29.16C7.29 28.39 7.59 27.65 8.14 27.1C8.69 26.55 9.43 26.25 10.2 26.25ZM10.2 27.7C9.82 27.7 9.45 27.86 9.17 28.13C8.9 28.4 8.75 28.77 8.75 29.16C8.75 29.55 8.9 29.92 9.17 30.19C9.45 30.47 9.82 30.62 10.2 30.62C10.59 30.62 10.96 30.47 11.23 30.19C11.51 29.92 11.66 29.55 11.66 29.16C11.66 28.77 11.51 28.4 11.23 28.13C10.96 27.86 10.59 27.7 10.2 27.7ZM26.25 8.75L6.22 8.75L9.94 17.5L21.87 17.5C22.35 17.5 22.77 17.26 23.04 16.91L27.41 11.08C27.6 10.83 27.7 10.52 27.7 10.2C27.7 9.82 27.55 9.45 27.28 9.17C27 8.9 26.63 8.75 26.25 8.75ZM21.87 18.95L10.01 18.95L8.89 21.23L8.75 21.87C8.75 22.26 8.9 22.63 9.17 22.9C9.45 23.17 9.82 23.33 10.2 23.33L26.25 23.33L26.25 24.79L10.2 24.79C9.43 24.79 8.69 24.48 8.14 23.93C7.59 23.39 7.29 22.64 7.29 21.87C7.29 21.38 7.41 20.89 7.65 20.46L8.7 18.31L3.41 5.83L1.45 5.83L1.45 4.37L4.37 4.37L5.61 7.29L26.25 7.29C27.02 7.29 27.76 7.59 28.31 8.14C28.85 8.69 29.16 9.43 29.16 10.2C29.16 10.93 28.91 11.55 28.51 12.04L24.26 17.71C23.74 18.46 22.86 18.95 21.87 18.95Z"
                        fill="#00582A" fill-opacity="1.000000" fill-rule="nonzero" />
                  </svg>
                </span>
            </button>
          </div>
      </div>
    </div>
    <?php
        }
    } else {
        echo '<p>Товары не найдены.</p>';
    }

    $products_html = ob_get_clean();

    wp_send_json(array(
        'html'  => $products_html,
        'count' => $query->found_posts,
    ));
}
add_action('wp_ajax_filter_products', 'filter_products');
add_action('wp_ajax_nopriv_filter_products', 'filter_products');

//отзывы

add_action('wp_ajax_submit_review', 'my_submit_review');
add_action('wp_ajax_nopriv_submit_review', 'my_submit_review');

function my_submit_review() {
  $product_id = isset($_POST['product_id']) ? intval($_POST['product_id']) : 0;
  $author_raw = isset($_POST['author']) ? wp_unslash($_POST['author']) : '';
  $anonymous  = !empty($_POST['anonymous']);
  $author     = $anonymous ? 'Аноним' : sanitize_text_field($author_raw);
  $comment    = isset($_POST['comment']) ? sanitize_textarea_field($_POST['comment']) : '';
  $rating     = isset($_POST['rating']) ? intval($_POST['rating']) : 0;
  $recommend  = isset($_POST['recommend']) ? sanitize_text_field($_POST['recommend']) : '';

  if ( !$product_id || get_post_type($product_id) !== 'product' ) {
      wp_send_json_error('Неверный ID товара');
  }
  if ( empty($comment) ) {
      wp_send_json_error('Комментарий не может быть пустым');
  }
  if ( $rating < 1 || $rating > 5 ) {
      $rating = 0;
  }

  $author_email = 'anon@example.com';
  if ( is_user_logged_in() ) {
      $user = wp_get_current_user();
      if ( $user && $user->exists() ) {
          if ( !$anonymous ) {
              $author = $user->display_name ?: $user->user_login;
          }
          $author_email = $user->user_email ?: $author_email;
          $user_id = $user->ID;
      } else {
          $user_id = 0;
      }
  } else {
      $user_id = 0;
  }

  $commentdata = [
      'comment_post_ID'      => $product_id,
      'comment_author'       => $author,
      'comment_author_email' => $author_email,
      'comment_content'      => $comment,
      'comment_type'         => 'review',
      'user_id'              => $user_id,
      'comment_approved'     => 1,
  ];

  $comment_id = wp_insert_comment( wp_slash($commentdata) );

  if ( !$comment_id ) {
      wp_send_json_error('Не удалось сохранить отзыв');
  }

  if ( $rating > 0 ) {
      update_comment_meta($comment_id, 'rating', $rating);
  }
  if ( $recommend === 'yes' || $recommend === 'no' ) {
      update_comment_meta($comment_id, 'recommend', $recommend);
  }

  // Фото
  if ( !empty($_FILES['review_image']['name']) ) {
      require_once ABSPATH . 'wp-admin/includes/file.php';
      require_once ABSPATH . 'wp-admin/includes/media.php';
      require_once ABSPATH . 'wp-admin/includes/image.php';

      $attachment_id = media_handle_upload('review_image', $product_id);
      if ( !is_wp_error($attachment_id) ) {
          update_comment_meta($comment_id, 'review_image', $attachment_id);
      }
  }

  // Жёсткий пересчёт рейтинга
  if ( $rating > 0 ) {
      global $wpdb;

      $ratings = $wpdb->get_col( $wpdb->prepare("
          SELECT meta_value 
          FROM {$wpdb->commentmeta} cm
          INNER JOIN {$wpdb->comments} c ON cm.comment_id = c.comment_ID
          WHERE c.comment_post_ID = %d 
            AND c.comment_approved = '1' 
            AND cm.meta_key = 'rating'
      ", $product_id ) );

      $ratings = array_map( 'intval', $ratings );
      $count   = count($ratings);
      $average = $count ? array_sum($ratings) / $count : 0;

      update_post_meta( $product_id, '_wc_review_count', $count );
      update_post_meta( $product_id, '_wc_average_rating', $average );
      update_post_meta( $product_id, '_wc_rating_count', array_count_values($ratings) );

      wc_delete_product_transients($product_id);
      clean_post_cache($product_id);
      wp_cache_delete($product_id, 'products');
  }

  wp_send_json_success([
      'message'    => 'Отзыв добавлен',
      'comment_id' => $comment_id,
      'rating'     => $rating
  ]);
}

add_action( 'template_redirect', function() {
  if ( function_exists('is_product') && is_product() && is_user_logged_in() ) {
      $user_id    = get_current_user_id();
      $product_id = get_the_ID();

      $viewed = get_user_meta( $user_id, '_viewed_products', true );

      if ( ! is_array( $viewed ) ) {
          $viewed = [];
      }

      $viewed = array_diff( $viewed, [ $product_id ] );
      array_unshift( $viewed, $product_id );
      $viewed = array_slice( $viewed, 0, 20 );

      update_user_meta( $user_id, '_viewed_products', $viewed );
  }
});

add_action('template_redirect', function() {
  if ( is_page('me') && !is_user_logged_in() ) {
      wp_redirect( home_url('/me/registr/') );
      exit;
  }
});


add_action('wp_ajax_update_user_profile', 'update_user_profile');
add_action('wp_ajax_nopriv_update_user_profile', 'update_user_profile');

function update_user_profile() {
    if ( !is_user_logged_in() ) {
        wp_send_json_error(['message' => 'Вы не авторизованы']);
    }

    $user_id = get_current_user_id();
    $response = [];

    if ( isset($_POST['name']) ) {
        update_user_meta($user_id, 'first_name', sanitize_text_field($_POST['name']));
        $response['name'] = $_POST['name'];
    }

    if ( !empty($_POST['phone']) ) {
      update_user_meta($user_id, 'billing_phone', sanitize_text_field($_POST['phone']));
  }

    if ( isset($_POST['email']) ) {
        $email = sanitize_email($_POST['email']);
        if ( is_email($email) ) {
            wp_update_user(['ID' => $user_id, 'user_email' => $email]);
            $response['email'] = $email;
        } else {
            wp_send_json_error(['message' => 'Неверный email']);
        }
    }

    if ( isset($_POST['old_password']) && isset($_POST['new_password']) ) {
        $user = get_userdata($user_id);
        if ( wp_check_password($_POST['old_password'], $user->user_pass, $user_id) ) {
            wp_set_password($_POST['new_password'], $user_id);
            $response['password'] = 'changed';
        } else {
            wp_send_json_error(['message' => 'Старый пароль неверный']);
        }
    }

    wp_send_json_success(['message' => 'Изменения сохранены', 'data' => $response]);
}

function get_user_unique_addresses($user_id) {
  $orders = wc_get_orders([
    'customer_id' => $user_id,
    'limit'       => -1,
    'status'      => ['completed', 'processing', 'on-hold'],
]);

$addresses = [];

foreach ($orders as $order) {
    $address = implode(', ', array_filter([
        $order->get_shipping_address_1(),
        $order->get_shipping_address_2(),
        $order->get_shipping_city(),
        $order->get_shipping_postcode(),
        $order->get_shipping_country(),
    ]));

    if (!$address) {
        $address = implode(', ', array_filter([
            $order->get_billing_address_1(),
            $order->get_billing_address_2(),
            $order->get_billing_city(),
            $order->get_billing_postcode(),
            $order->get_billing_country(),
        ]));
    }

    if ($address && !in_array($address, $addresses)) {
        $addresses[] = ['label' => 'Дом', 'value' => $address];
    }
  }

  $saved_addresses = get_user_meta($user_id, 'user_addresses', true);
  if ($saved_addresses && is_array($saved_addresses)) {
      foreach ($saved_addresses as $addr) {
          $exists = false;
          foreach ($addresses as $a) {
              if ($a['value'] === $addr['value']) {
                  $exists = true;
                  break;
              }
          }
          if (!$exists) {
              $addresses[] = $addr;
          }
      }
  }

  return $addresses;
}

add_action('wp_ajax_update_user_addresses', 'update_user_addresses');
add_action('wp_ajax_nopriv_update_user_addresses', 'update_user_addresses');

function update_user_addresses() {
  if(!is_user_logged_in()) wp_send_json_error(['message' => 'Вы не авторизованы']);

  $user_id = get_current_user_id();
  $addresses = [];

  if(!empty($_POST['addresses']) && is_array($_POST['addresses'])){
      foreach($_POST['addresses'] as $addr){
          $label = sanitize_text_field($addr['label']);
          $value = sanitize_text_field($addr['value']);
          if($value) $addresses[] = ['label' => $label, 'value' => $value];
      }
  }

  update_user_meta($user_id, 'user_addresses', $addresses);
  wp_send_json_success(['message' => 'Адреса сохранены']);
}

add_action('wp_ajax_repeat_order', 'my_repeat_order');
add_action('wp_ajax_nopriv_repeat_order', 'my_repeat_order');

function my_repeat_order() {
    if ( !is_user_logged_in() ) {
        wp_send_json_error('Вы должны войти в систему');
    }

    $order_id = intval($_POST['order_id']);
    $order = wc_get_order($order_id);

    if ( !$order ) {
        wp_send_json_error('Заказ не найден');
    }

    $missing = [];

    foreach ( $order->get_items() as $item ) {
        $product = $item->get_product();
        if ( $product && $product->is_in_stock() ) {
          WC()->cart->add_to_cart( $product->get_id(), $item->get_quantity() );
        } else {
          $missing[] = $item->get_name();
        }
    }

    if ( !empty($missing) ) {
        wp_send_json_error('Некоторых товаров в данный момент нет в наличии: ' . implode(', ', $missing));
    }

    wp_send_json_success();
}

// детали заказа 
add_action('wp_ajax_get_order_details', 'my_get_order_details');
add_action('wp_ajax_nopriv_get_order_details', 'my_get_order_details');

function my_get_order_details() {
  if ( !is_user_logged_in() ) {
      wp_send_json_error('Необходима авторизация');
  }

  $order_id = intval($_POST['order_id']);
  $order = wc_get_order($order_id);

  if ( !$order ) {
      wp_send_json_error('Заказ не найден');
  }

  $items_data = [];

  foreach ( $order->get_items() as $item ) {
      $product = $item->get_product();
      if ( !$product ) continue;

      $qty   = $item->get_quantity();
      $total = $item->get_total();
      $price = $qty > 0 ? $total / $qty : 0;

      $items_data[] = [
        'name'   => $product->get_name(),
        'qty'    => $qty,
        'price'  => number_format($price, 0, '', ' ') . ' руб.',
        'total'  => number_format($total, 0, '', ' ') . ' руб.',
        'img'    => wp_get_attachment_image_url($product->get_image_id(), 'thumbnail')
      ];
  }

  $subtotal_raw = $order->get_subtotal();
  $total_raw    = $order->get_total();
  $shipping_raw = $order->get_shipping_total();

  $shipping = $order->get_shipping_method();
  $shipping_cost = $shipping_raw > 0 
      ? number_format($shipping_raw, 0, '', ' ') . ' руб.' 
      : 'Бесплатно';

  $status_map = [
    'pending'    => ['label' => 'Ожидает оплаты', 'class' => ''],
    'processing' => ['label' => 'В обработке',     'class' => 'item-left__top-status--delivery'],
    'on-hold'    => ['label' => 'На удержании',    'class' => ''],
    'completed'  => ['label' => 'Получен',         'class' => 'item-left__top-status--active'],
    'cancelled'  => ['label' => 'Отменён',         'class' => ''],
    'refunded'   => ['label' => 'Возврат',         'class' => ''],
    'failed'     => ['label' => 'Ошибка оплаты',   'class' => ''],
    ];
  
    $status_key   = $order->get_status();
    $status_label = isset($status_map[$status_key]) ? $status_map[$status_key]['label'] : ucfirst($status_key);
    $status_class = isset($status_map[$status_key]) ? $status_map[$status_key]['class'] : '';

  wp_send_json_success([
    'number'      => $order->get_order_number(),
    'status'      => $status_label,
    'status_class'=> $status_class,
    'date'        => $order->get_date_created()->date('d-m-Y'),
    'total'       => number_format($total_raw, 0, '', ' ') . ' руб.',
    'subtotal'    => number_format($subtotal_raw, 0, '', ' ') . ' руб.',
    'items'       => $items_data,
    'shipping'    => $shipping ?: 'Доставка',
    'shipping_price' => $shipping_cost,
  ]);
}

function my_get_user_favorites( $user_id ) {
  $favorites = get_user_meta( $user_id, '_favorite_products', true );

  if ( empty( $favorites ) ) {
      return [];
  }

  if ( ! is_array( $favorites ) ) {
      $favorites = maybe_unserialize( $favorites );
      if ( ! is_array( $favorites ) ) {
          $favorites = (array) $favorites;
      }
  }

  $favorites = array_map( 'intval', $favorites );
  $favorites = array_filter( $favorites, function( $v ) { return $v > 0; } );
  $favorites = array_values( array_unique( $favorites ) );

  return $favorites;
}

add_action( 'wp_ajax_toggle_favorite', 'my_toggle_favorite_product' );
function my_toggle_favorite_product() {
  check_ajax_referer( 'favorites_nonce', '_ajax_nonce' );

  if ( ! is_user_logged_in() ) {
      wp_send_json_error( [ 'message' => 'Необходимо авторизоваться' ] );
  }

  $user_id    = get_current_user_id();
  $product_id = isset( $_POST['product_id'] ) ? intval( $_POST['product_id'] ) : 0;

  if ( $product_id <= 0 ) {
      wp_send_json_error( [ 'message' => 'Неверный ID товара' ] );
  }

  $favorites = my_get_user_favorites( $user_id );

  if ( in_array( $product_id, $favorites, true ) ) {
      $favorites = array_diff( $favorites, [ $product_id ] );
      $favorites = array_values( $favorites );
      update_user_meta( $user_id, '_favorite_products', $favorites );

      wp_send_json_success( [
          'action'      => 'removed',
          'count'       => count( $favorites ),
          'in_favorites'=> false,
      ] );
  } else {
      $favorites[] = $product_id;
      $favorites = array_values( array_unique( array_map( 'intval', $favorites ) ) );
      update_user_meta( $user_id, '_favorite_products', $favorites );

      wp_send_json_success( [
          'action'      => 'added',
          'count'       => count( $favorites ),
          'in_favorites'=> true,
      ] );
  }
}

add_action( 'wp_ajax_get_favorite_count', 'my_get_favorite_count' );
add_action( 'wp_ajax_nopriv_get_favorite_count', 'my_get_favorite_count' );
function my_get_favorite_count() {
  $count = 0;
  if ( is_user_logged_in() ) {
      $favorites = my_get_user_favorites( get_current_user_id() );
      $count = count( $favorites );
  }
  wp_send_json_success( [ 'count' => $count ] );
}

add_action( 'wp_ajax_get_favorite_ids', 'my_get_favorite_ids' );
add_action( 'wp_ajax_nopriv_get_favorite_ids', 'my_get_favorite_ids' );
function my_get_favorite_ids() {
  if ( ! is_user_logged_in() ) {
      wp_send_json_success( [ 'ids' => [], 'count' => 0 ] );
  }

  $favorites = my_get_user_favorites( get_current_user_id() );
  wp_send_json_success( [ 'ids' => $favorites, 'count' => count( $favorites ) ] );
}

add_action( 'wp_enqueue_scripts', function() {
  wp_enqueue_script(
      'favorites-js',
      get_template_directory_uri() . '/js/favorites.js',
      [ 'jquery' ],
      null,
      true
  );

  wp_localize_script( 'favorites-js', 'favorites_ajax', [
      'url'          => admin_url( 'admin-ajax.php' ),
      'nonce'        => wp_create_nonce( 'favorites_nonce' ),
      'is_logged_in' => is_user_logged_in() ? 1 : 0,
      'login_url'    => site_url('/me/registr/'),
  ] );
} );

// Обработка формы подписки
add_action('init', function () {
  if (isset($_POST['sub_submit']) && !empty($_POST['sub_email'])) {
      $email = sanitize_email($_POST['sub_email']);

      if (is_email($email)) {
          $to = "govrinisranbik@gmail.com";
          $subject = "Новая подписка на рассылку";
          $message = "Пользователь с почтой {$email} согласен на email рассылку.";
          $headers = ['Content-Type: text/html; charset=UTF-8'];

          wp_mail($to, $subject, $message, $headers);

          wp_redirect(add_query_arg('subscribed', '1', home_url($_SERVER['REQUEST_URI'])));
          exit;
      }
  }
});

add_action('init', function () {
  if (isset($_POST['call_submit'])) {
      $name     = sanitize_text_field($_POST['call_name'] ?? '');
      $phone    = sanitize_text_field($_POST['call_phone'] ?? '');
      $message  = sanitize_text_field($_POST['call_message'] ?? '');
      $question = sanitize_text_field($_POST['call_question'] ?? '');
      $time     = sanitize_text_field($_POST['callback_time'] ?? '');

      if ($name && $phone && $message && $question && $time) {
          $to = "govrinisranbik@gmail.com";
          $subject = "Заявка на звонок";
          $body = "
            Имя: {$name}<br>
            Телефон: {$phone}<br>
            Сообщение: {$message}<br>
            Вопрос: {$question}<br>
            Удобное время звонка: {$time}
          ";
          $headers = ['Content-Type: text/html; charset=UTF-8'];

          wp_mail($to, $subject, $body, $headers);

          wp_redirect(add_query_arg('call_sent', '1', home_url($_SERVER['REQUEST_URI'])));
          exit;
      }
  }
});

add_action('init', function () {
    if (isset($_POST['quest_submit'])) {
        $name    = sanitize_text_field($_POST['quest_name'] ?? '');
        $phone   = sanitize_text_field($_POST['quest_phone'] ?? '');
        $email   = sanitize_email($_POST['quest_email'] ?? '');
        $message = sanitize_text_field($_POST['quest_message'] ?? '');

        if ($name && $phone && $email && $message && is_email($email)) {
            $to = "govrinisranbik@gmail.com";
            $subject = "Новый запрос с сайта";
            $body = "
              Имя: {$name}<br>
              Телефон: {$phone}<br>
              E-mail: {$email}<br>
              Сообщение: {$message}
            ";
            $headers = ['Content-Type: text/html; charset=UTF-8'];

            wp_mail($to, $subject, $body, $headers);

            wp_redirect(add_query_arg('quest_sent', '1', home_url($_SERVER['REQUEST_URI'])));
            exit;
        }
    }
});

add_action('init', function () {
  if (isset($_POST['mini_call_submit'])) {
      $phone = sanitize_text_field($_POST['mini_call_phone'] ?? '');

      if ($phone) {
          $to = "govrinisranbik@gmail.com";
          $subject = "Запрос звонка (короткая форма)";
          $body = "Телефон: {$phone}";
          $headers = ['Content-Type: text/html; charset=UTF-8'];

          wp_mail($to, $subject, $body, $headers);

          wp_redirect(add_query_arg('mini_call_sent', '1', home_url($_SERVER['REQUEST_URI'])));
          exit;
      }
  }
});

add_filter('template_include', function($template) {

  $custom_templates = [
      'template-catalog.php',
      'template-home.php',
      'template-about.php',
      'template-agree.php',
      'template-best.php',
      'template-brand-page.php',
      'template-brands.php',
      'template-confirm.php',
      'template-contacts.php',
      'template-delivery.php',
      'template-favorite.php',
      'template-how.php',
      'template-item-page.php',
      'template-map.php',
      'template-me.php',
      'template-new.php',
      'template-news.php',
      'template-news-page.php',
      'template-privacy.php',
      'template-registr.php',
      'template-sales.php',
      'template-sales-page.php',
  ];

  foreach ($custom_templates as $file) {
      $custom_template_path = get_stylesheet_directory() . '/' . $file;
      if ( file_exists($custom_template_path) && is_page_template($file) ) {
          return $custom_template_path;
      }
  }

  return $template;
});

// function mytheme_enqueue_woocommerce_scripts() {
//   if ( class_exists('WooCommerce') && (is_page_template('template-catalog.php') || is_page_template('template-home.php')) ) {
//       wp_enqueue_script('wc-add-to-cart');
//       wp_enqueue_script('wc-cart-fragments');

//       // Передаем параметры WC в JS через inline script
//       $params = array(
//           'ajax_url'    => admin_url('admin-ajax.php'),
//           'wc_ajax_url' => class_exists('WC_AJAX') ? WC_AJAX::get_endpoint("%%endpoint%%") : ''
//       );
//       wp_add_inline_script('wc-add-to-cart', 'var wc_add_to_cart_params = ' . wp_json_encode($params) . ';', 'before');
//   }
// }
// add_action('wp_enqueue_scripts', 'mytheme_enqueue_woocommerce_scripts');