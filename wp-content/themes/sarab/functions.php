<?php

function sarab_theme_assets() {

    //Font

     wp_enqueue_style(
        'google-fonts',
        'https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700;900&family=Poppins:wght@300;400;500;600;700&display=swap',
        array(),
        null
    );

    // CSS
    wp_enqueue_style('bootstrap', get_template_directory_uri() . '/css/bootstrap.min.css');
    wp_enqueue_style('aos', get_template_directory_uri() . '/css/aos.css');
    wp_enqueue_style('swiper', get_template_directory_uri() . '/css/swiper-bundle.min.css');
    wp_enqueue_style('fontawesome', get_template_directory_uri() . '/css/all.min.css');
    wp_enqueue_style('magnific', get_template_directory_uri() . '/css/magnific-popup.css');
    wp_enqueue_style('sarab-style', get_template_directory_uri() . '/style.css');

    // JS
    wp_enqueue_script('jquery');

    wp_enqueue_script(
        'bootstrap',
        get_template_directory_uri() . '/js/bootstrap.bundle.min.js',
        array('jquery'),
        null,
        true
    );

    wp_enqueue_script(
        'aos',
        get_template_directory_uri() . '/js/aos.js',
        array(),
        null,
        true
    );

    wp_enqueue_script(
        'swiper',
        get_template_directory_uri() . '/js/swiper-bundle.min.js',
        array(),
        null,
        true
    );

    wp_enqueue_script(
        'magnific',
        get_template_directory_uri() . '/js/jquery.magnific-popup.min.js',
        array('jquery'),
        null,
        true
    );

    wp_enqueue_script(
        'main-js',
        get_template_directory_uri() . '/js/main.js',
        array('jquery'),
        null,
        true
    );
}

add_action('wp_enqueue_scripts', 'sarab_theme_assets');

function sarab_theme_setup() {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');

    register_nav_menus(array(
        'primary-menu' => __('Primary Menu', 'sarab'),
        'footer-menu'  => __('Footer Menu', 'sarab')
    ));
}

add_action('after_setup_theme', 'sarab_theme_setup');

function sarab_register_homepage_acf_fields() {
    if (!function_exists('acf_add_local_field_group')) {
        return;
    }

    acf_add_local_field_group(array(
        'key' => 'group_sarab_homepage',
        'title' => 'Homepage Content',
        'fields' => array(
            array(
                'key' => 'field_homepage_hero_badge',
                'label' => 'Hero Badge',
                'name' => 'hero_badge',
                'type' => 'text',
                'default_value' => '#1 Rated Fast Food Restaurant in New York'
            ),
            array(
                'key' => 'field_homepage_hero_title',
                'label' => 'Hero Title',
                'name' => 'hero_title',
                'type' => 'text',
                'default_value' => 'Delicious Fast Food for Every Moment'
            ),
            array(
                'key' => 'field_homepage_hero_desc',
                'label' => 'Hero Description',
                'name' => 'hero_desc',
                'type' => 'textarea',
                'default_value' => 'Experience bold flavors crafted from premium ingredients.'
            ),
            array(
                'key' => 'field_homepage_hero_btn_text',
                'label' => 'Hero Button Text',
                'name' => 'hero_btn_text',
                'type' => 'text',
                'default_value' => 'Explore Menu'
            ),
            array(
                'key' => 'field_homepage_hero_btn_link',
                'label' => 'Hero Button Link',
                'name' => 'hero_btn_link',
                'type' => 'url',
                'default_value' => '#menu'
            ),
            array(
                'key' => 'field_homepage_hero_video_url',
                'label' => 'Hero Video URL',
                'name' => 'hero_video_url',
                'type' => 'url',
                'default_value' => 'https://www.youtube.com/watch?v=RXv_uIN6e-Y'
            ),
            array(
                'key' => 'field_homepage_hero_watch_text',
                'label' => 'Hero Watch Button Text',
                'name' => 'hero_watch_text',
                'type' => 'text',
                'default_value' => 'Watch Our Story'
            ),
            array(
                'key' => 'field_homepage_site_phone',
                'label' => 'Site Phone',
                'name' => 'site_phone',
                'type' => 'text',
                'default_value' => '+1 (800) 123-4567'
            ),
            array(
                'key' => 'field_homepage_site_address',
                'label' => 'Site Address',
                'name' => 'site_address',
                'type' => 'text',
                'default_value' => '42 Flavor Street, New York'
            ),
            array(
                'key' => 'field_homepage_site_email',
                'label' => 'Site Email',
                'name' => 'site_email',
                'type' => 'email',
                'default_value' => 'hello@sarabfood.com'
            ),
            array(
                'key' => 'field_homepage_site_facebook',
                'label' => 'Facebook URL',
                'name' => 'site_facebook',
                'type' => 'url',
                'default_value' => '#'
            ),
            array(
                'key' => 'field_homepage_site_instagram',
                'label' => 'Instagram URL',
                'name' => 'site_instagram',
                'type' => 'url',
                'default_value' => '#'
            ),
            array(
                'key' => 'field_homepage_site_twitter',
                'label' => 'Twitter URL',
                'name' => 'site_twitter',
                'type' => 'url',
                'default_value' => '#'
            ),
            array(
                'key' => 'field_homepage_site_youtube',
                'label' => 'YouTube URL',
                'name' => 'site_youtube',
                'type' => 'url',
                'default_value' => '#'
            ),
            array(
                'key' => 'field_homepage_site_tiktok',
                'label' => 'TikTok URL',
                'name' => 'site_tiktok',
                'type' => 'url',
                'default_value' => '#'
            ),
            array(
                'key' => 'field_homepage_category_label',
                'label' => 'Category Label',
                'name' => 'category_label',
                'type' => 'text',
                'default_value' => 'What We Offer'
            ),
            array(
                'key' => 'field_homepage_category_title',
                'label' => 'Category Title',
                'name' => 'category_title',
                'type' => 'text',
                'default_value' => 'Browse by Category'
            ),
            array(
                'key' => 'field_homepage_category_desc',
                'label' => 'Category Description',
                'name' => 'category_desc',
                'type' => 'textarea',
                'default_value' => 'From sizzling burgers to exotic world cuisines - find your favourite in our menu'
            ),
            array(
                'key' => 'field_homepage_about_label',
                'label' => 'About Label',
                'name' => 'about_label',
                'type' => 'text',
                'default_value' => 'Our Story'
            ),
            array(
                'key' => 'field_homepage_about_title',
                'label' => 'About Title',
                'name' => 'about_title',
                'type' => 'text',
                'default_value' => 'We Invite You to Visit Our Food Restaurant'
            ),
            array(
                'key' => 'field_homepage_about_desc',
                'label' => 'About Description',
                'name' => 'about_desc',
                'type' => 'textarea',
                'default_value' => 'Founded in 2012, Sarab began as a small corner joint with a big dream.'
            ),
            array(
                'key' => 'field_homepage_about_cta',
                'label' => 'About CTA',
                'name' => 'about_cta',
                'type' => 'text',
                'default_value' => 'View Full Menu'
            ),
            array(
                'key' => 'field_homepage_menu_label',
                'label' => 'Menu Label',
                'name' => 'menu_label',
                'type' => 'text',
                'default_value' => "What's Cooking"
            ),
            array(
                'key' => 'field_homepage_menu_title',
                'label' => 'Menu Title',
                'name' => 'menu_title',
                'type' => 'text',
                'default_value' => 'Our Delicious Menu'
            ),
            array(
                'key' => 'field_homepage_menu_btn',
                'label' => 'Menu Button',
                'name' => 'menu_btn',
                'type' => 'text',
                'default_value' => 'View Full Menu'
            ),
            array(
                'key' => 'field_homepage_special_label',
                'label' => 'Special Label',
                'name' => 'special_label',
                'type' => 'text',
                'default_value' => 'Limited Time Offer'
            ),
            array(
                'key' => 'field_homepage_special_title',
                'label' => 'Special Title',
                'name' => 'special_title',
                'type' => 'text',
                'default_value' => 'Get 30% Off Our Signature Burger Meal'
            ),
            array(
                'key' => 'field_homepage_special_desc',
                'label' => 'Special Description',
                'name' => 'special_desc',
                'type' => 'textarea',
                'default_value' => "Don't miss our weekend special - grab our award-winning signature burger combo."
            ),
            array(
                'key' => 'field_homepage_special_cta',
                'label' => 'Special CTA',
                'name' => 'special_cta',
                'type' => 'text',
                'default_value' => 'Grab the Deal'
            ),
            array(
                'key' => 'field_homepage_gallery_label',
                'label' => 'Gallery Label',
                'name' => 'gallery_label',
                'type' => 'text',
                'default_value' => 'Food Showcase'
            ),
            array(
                'key' => 'field_homepage_gallery_title',
                'label' => 'Gallery Title',
                'name' => 'gallery_title',
                'type' => 'text',
                'default_value' => "Let's See Our Fast Food"
            ),
            array(
                'key' => 'field_homepage_history_label',
                'label' => 'History Label',
                'name' => 'history_label',
                'type' => 'text',
                'default_value' => 'Our Journey'
            ),
            array(
                'key' => 'field_homepage_history_title',
                'label' => 'History Title',
                'name' => 'history_title',
                'type' => 'text',
                'default_value' => 'A History of Restaurant'
            ),
            array(
                'key' => 'field_homepage_history_desc',
                'label' => 'History Description',
                'name' => 'history_desc',
                'type' => 'textarea',
                'default_value' => 'From humble beginnings to the city\'s most beloved restaurant - every chapter written with passion.'
            ),
            array(
                'key' => 'field_homepage_chefs_label',
                'label' => 'Chefs Label',
                'name' => 'chefs_label',
                'type' => 'text',
                'default_value' => 'The Culinary Team'
            ),
            array(
                'key' => 'field_homepage_chefs_title',
                'label' => 'Chefs Title',
                'name' => 'chefs_title',
                'type' => 'text',
                'default_value' => 'Meet Our Expert Chefs'
            ),
            array(
                'key' => 'field_homepage_hours_label',
                'label' => 'Hours Label',
                'name' => 'hours_label',
                'type' => 'text',
                'default_value' => 'Opening Hours'
            ),
            array(
                'key' => 'field_homepage_hours_title',
                'label' => 'Hours Title',
                'name' => 'hours_title',
                'type' => 'text',
                'default_value' => 'We\'re Open For You'
            ),
            array(
                'key' => 'field_homepage_testimonial_label',
                'label' => 'Testimonial Label',
                'name' => 'testimonial_label',
                'type' => 'text',
                'default_value' => 'What People Say'
            ),
            array(
                'key' => 'field_homepage_testimonial_title',
                'label' => 'Testimonial Title',
                'name' => 'testimonial_title',
                'type' => 'text',
                'default_value' => 'Our Customers Feedback'
            ),
            array(
                'key' => 'field_homepage_reservation_label',
                'label' => 'Reservation Label',
                'name' => 'reservation_label',
                'type' => 'text',
                'default_value' => 'Book a Table'
            ),
            array(
                'key' => 'field_homepage_reservation_title',
                'label' => 'Reservation Title',
                'name' => 'reservation_title',
                'type' => 'text',
                'default_value' => 'Make a Reservation'
            ),
            array(
                'key' => 'field_homepage_reservation_desc',
                'label' => 'Reservation Description',
                'name' => 'reservation_desc',
                'type' => 'textarea',
                'default_value' => 'Reserve your table for a memorable dining experience.'
            ),
            array(
                'key' => 'field_homepage_newsletter_label',
                'label' => 'Newsletter Label',
                'name' => 'newsletter_label',
                'type' => 'text',
                'default_value' => 'Stay Connected'
            ),
            array(
                'key' => 'field_homepage_newsletter_title',
                'label' => 'Newsletter Title',
                'name' => 'newsletter_title',
                'type' => 'text',
                'default_value' => 'Subscribe & Get Exclusive Deals'
            ),
            array(
                'key' => 'field_homepage_newsletter_desc',
                'label' => 'Newsletter Description',
                'name' => 'newsletter_desc',
                'type' => 'textarea',
                'default_value' => 'Get 15% off your first order plus early access to new menu items'
            ),
            array(
                'key' => 'field_homepage_contact_label',
                'label' => 'Contact Label',
                'name' => 'contact_label',
                'type' => 'text',
                'default_value' => 'Get In Touch'
            ),
            array(
                'key' => 'field_homepage_contact_title',
                'label' => 'Contact Title',
                'name' => 'contact_title',
                'type' => 'text',
                'default_value' => 'Contact Us'
            ),
            array(
                'key' => 'field_homepage_contact_desc',
                'label' => 'Contact Description',
                'name' => 'contact_desc',
                'type' => 'textarea',
                'default_value' => 'Have a question, feedback, or want to plan a special event?'
            ),
            array(
                'key' => 'field_homepage_contact_info_title',
                'label' => 'Contact Info Title',
                'name' => 'contact_info_title',
                'type' => 'text',
                'default_value' => "Let's Talk"
            ),
            array(
                'key' => 'field_homepage_contact_info_desc',
                'label' => 'Contact Info Description',
                'name' => 'contact_info_desc',
                'type' => 'textarea',
                'default_value' => 'We typically respond within 2 hours during business hours.'
            ),
            array(
                'key' => 'field_homepage_hours_cta_title',
                'label' => 'Hours CTA Title',
                'name' => 'hours_cta_title',
                'type' => 'text',
                'default_value' => 'Order Online'
            ),
            array(
                'key' => 'field_homepage_hours_cta_desc',
                'label' => 'Hours CTA Description',
                'name' => 'hours_cta_desc',
                'type' => 'textarea',
                'default_value' => 'Get hot food delivered in 25 minutes'
            ),
            array(
                'key' => 'field_homepage_hours_cta_button',
                'label' => 'Hours CTA Button',
                'name' => 'hours_cta_button',
                'type' => 'text',
                'default_value' => 'Order Now'
            ),
            array(
                'key' => 'field_homepage_hours_cta_link',
                'label' => 'Hours CTA Link',
                'name' => 'hours_cta_link',
                'type' => 'url',
                'default_value' => '#menu'
            ),
            array(
                'key' => 'field_homepage_find_us_title',
                'label' => 'Find Us Title',
                'name' => 'find_us_title',
                'type' => 'text',
                'default_value' => 'Find Us'
            ),
            array(
                'key' => 'field_homepage_blog_label',
                'label' => 'Blog Label',
                'name' => 'blog_label',
                'type' => 'text',
                'default_value' => 'News & Updates'
            ),
            array(
                'key' => 'field_homepage_blog_title',
                'label' => 'Blog Title',
                'name' => 'blog_title',
                'type' => 'text',
                'default_value' => 'Our Latest Blog Posts'
            ),
            array(
                'key' => 'field_homepage_newsletter_button',
                'label' => 'Newsletter Button Text',
                'name' => 'newsletter_button',
                'type' => 'text',
                'default_value' => 'Subscribe'
            )
        ),
        'location' => array(
            array(
                array(
                    'param' => 'page_type',
                    'operator' => '==',
                    'value' => 'front_page'
                )
            )
        ),
        'menu_order' => 0,
        'position' => 'normal',
        'style' => 'default',
        'label_placement' => 'top',
        'instruction_placement' => 'label',
        'hide_on_screen' => array('the_content')
    ));
}
add_action('acf/init', 'sarab_register_homepage_acf_fields');

function sarab_home_setting($field_name, $fallback = '') {
    if (function_exists('get_field')) {
        $value = get_field($field_name);
        if ($value !== false && $value !== null && $value !== '') {
            return $value;
        }
    }

    return get_option($field_name, $fallback);
}

function sarab_nav_menu_css_class($classes, $item, $args) {

    if ($args->theme_location == 'primary-menu') {
        $classes[] = 'nav-item';
    }

    return $classes;
}
add_filter('nav_menu_css_class', 'sarab_nav_menu_css_class', 10, 3);

function sarab_nav_menu_link_class($atts, $item, $args) {

    if ($args->theme_location == 'primary-menu') {
        $atts['class'] = 'nav-link';
    }

    return $atts;
}
add_filter('nav_menu_link_attributes', 'sarab_nav_menu_link_class', 10, 3);

