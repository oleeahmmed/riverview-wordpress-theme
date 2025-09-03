<?php
/**
* Chittagong Ideal College Theme Functions
*
* @package ChittagongIdealCollege
*/

if ( ! function_exists( 'chittagong_ideal_college_setup' ) ) :
  /**
   * থিম সেটআপ ফাংশন।
   * থিম সমর্থন এবং অন্যান্য প্রাথমিক সেটআপ এখানে যোগ করা হয়।
   */
  function chittagong_ideal_college_setup() {
  	// টাইটেল ট্যাগ সমর্থন যোগ করুন।
  	add_theme_support( 'title-tag' );

  	// পোস্ট থাম্বনেইল সমর্থন যোগ করুন।
  	add_theme_support( 'post-thumbnails' );

  	// HTML5 মার্কআপ সমর্থন যোগ করুন।
  	add_theme_support(
  		'html5',
  		array(
  			'search-form',
  			'comment-form',
  			'comment-list',
  			'gallery',
  			'caption',
  			'script',
  			'style',
  		)
  	);

  	// কাস্টম হেডার সমর্থন যোগ করুন।
  	add_theme_support( 'custom-header' );

  	// কাস্টম ব্যাকগ্রাউন্ড সমর্থন যোগ করুন।
  	add_theme_support( 'custom-background' );

  	// ফিড লিঙ্ক সমর্থন যোগ করুন।
  	add_theme_support( 'automatic-feed-links' );


		// ওয়ার্ডপ্রেসের মেনু সিস্টেম রেজিস্টার করুন
		register_nav_menus( array(
			'primary'           => __( 'Primary Menu', 'chittagong-ideal-college' ),
			'mobile'            => __( 'Mobile Menu', 'chittagong-ideal-college' ),
			'sidebar-menu-left' => __( 'Sidebar Menu Left', 'chittagong-ideal-college' ),
			'sidebar-menu-right'=> __( 'Sidebar Menu Right', 'chittagong-ideal-college' ),
		) );

  }
endif;
add_action( 'after_setup_theme', 'chittagong_ideal_college_setup' );

/**
* স্টাইলশীট এবং জাভাস্ক্রিপ্ট ফাইল এনকিউ করুন।
*/
function chittagong_ideal_college_scripts() {
  // Tailwind CSS CDN। প্রোডাকশনের জন্য এটি কম্পাইল করে লোকাল ফাইল ব্যবহার করা ভালো।
  wp_enqueue_script( 'tailwind-cdn', 'https://cdn.tailwindcss.com', array(), null, false );

  // Lucide Icons CDN।
  wp_enqueue_script( 'lucide-icons', 'https://unpkg.com/lucide@latest/dist/umd/lucide.js', array(), null, false );

  // Google Fonts (Inter and Noto Sans Bengali)।
  wp_enqueue_style( 'google-fonts', 'https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Noto+Sans+Bengali:wght@300;400;500;600;700&display=swap', array(), null );

  // আপনার কাস্টম CSS ফাইল।
  wp_enqueue_style( 'chittagong-ideal-college-style', get_stylesheet_uri(), array(), '1.0.0' ); // style.css
  wp_enqueue_style( 'chittagong-ideal-college-custom-css', get_template_directory_uri() . '/assets/css/custom.css', array(), '1.0.0' ); // custom.css

  // আপনার কাস্টম জাভাস্ক্রিপ্ট ফাইল।
  wp_enqueue_script( 'chittagong-ideal-college-custom-js', get_template_directory_uri() . '/assets/js/custom.js', array( 'jquery' ), '1.0.0', true );

}
add_action( 'wp_enqueue_scripts', 'chittagong_ideal_college_scripts' );


/**
* অ্যাডমিন প্যানেল এবং গুটেনবার্গ এডিটরের জন্য স্টাইলশীট এবং জাভাস্ক্রিপ্ট এনকিউ করুন।
*/
function chittagong_ideal_college_admin_scripts() {
  // Tailwind CSS CDN কে অ্যাডমিন প্যানেলে লোড করুন।
  // এটি এডিটরের মধ্যে আপনার কাস্টম ব্লকগুলির স্টাইল দেখানোর জন্য।
  wp_enqueue_script( 'tailwind-cdn-admin', 'https://cdn.tailwindcss.com', array(), null, false );

  // Lucide Icons CDN কে অ্যাডমিন প্যানেলে লোড করুন।
  wp_enqueue_script( 'lucide-icons-admin', 'https://unpkg.com/lucide@latest/dist/umd/lucide.js', array(), null, true );
  
  // এডিটরের জন্য কাস্টম স্টাইল যোগ করুন।
  // এটি এডিটর-এর ভেতরের কন্টেন্টকে ফ্রন্টএন্ডের মতো দেখতে সাহায্য করে।
  add_editor_style( 'style.css' );
}
add_action( 'admin_enqueue_scripts', 'chittagong_ideal_college_admin_scripts' );


/**
* থিম লোড করার সময় ভাষার ক্লাস যোগ করুন।
* এটি আপনার কাস্টম JS ভিত্তিক ভাষা টগলকে সমর্থন করবে।
*/
function chittagong_ideal_college_body_classes( $classes ) {
  $current_lang = get_locale(); // e.g., 'bn_BD' or 'en_US'
  if ( strpos( $current_lang, 'en' ) === 0 ) {
      $classes[] = 'lang-english';
  }
  return $classes;
}
add_filter( 'body_class', 'chittagong_ideal_college_body_classes' );

/**
* সুরক্ষা স্ক্রিপ্ট এনকিউ করুন।
* যদি protection.js ফাইলটি আপনার থিমের assets/js/ ফোল্ডারে থাকে।
*/
function chittagong_ideal_college_protection_script() {
  if ( file_exists( get_template_directory() . '/assets/js/protection.js' ) ) {
      wp_enqueue_script( 'protection-js', get_template_directory_uri() . '/assets/js/protection.js', array(), '1.0.0', true );
  }
}
add_action( 'wp_enqueue_scripts', 'chittagong_ideal_college_protection_script' );

/**
* Tailwind CSS কনফিগ ইনলাইন স্ক্রিপ্ট যোগ করুন।
* এটি সরাসরি HTML এ ছিল, তাই এটি এখানে যোগ করা হচ্ছে।
*/
function chittagong_ideal_college_add_tailwind_config() {
  ?>
  <script>
      tailwind.config = {
          theme: {
              extend: {
                  colors: {
                      // College Colors
                      'college-dark': '#475569',      // slate-600 - Top bar
                      'college-header': '#1e293b',    // slate-800 - Main header
                      'college-nav': '#0c4a6e',       // sky-900 - Navigation
                      'college-nav-hover': '#075985', // sky-800 - Navigation hover
                      'college-accent': '#84cc16',    // lime-500 - Accent color
                      'college-accent-dark': '#65a30d', // lime-600 - Accent dark
                      'college-content': '#d6d3d1',   // stone-300 - Content background
                      'college-notice': '#0f766e',    // teal-700 - Notice boards
                      'college-notice-dark': '#134e4a', // teal-800 - Notice board headers
                      'college-text-light': '#e2e8f0', // slate-200 - Light text
                      'college-text-dark': '#1f2937',  // gray-800 - Dark text
                      'college-border': '#84cc16',     // lime-500 - Borders
                      'college-marquee': '#1e293b',    // slate-800 - Marquee background
                      'college-marquee-text': '#84cc16', // lime-500 - Marquee text
                  },
                  fontFamily: {
                      'inter': ['Inter', 'sans-serif'],
                      'bengali': ['Noto Sans Bengali', 'sans-serif'],
                  },
                  animation: {
                      'fade-in': 'fadeIn 0.5s ease-in-out',
                      'slide-up': 'slideUp 0.5s ease-in-out',
                      'slide-down': 'slideDown 0.3s ease-out',
                      'bounce-gentle': 'bounceGentle 2s infinite',
                      'marquee': 'marquee 30s linear infinite',
                      'float': 'float 3s ease-in-out infinite',
                  },
                  keyframes: {
                      fadeIn: {
                          '0%': { opacity: '0', transform: 'translateY(10px)' },
                          '100%': { opacity: '1', transform: 'translateY(0)' }
                      },
                      slideUp: {
                          '0%': { opacity: '0', transform: 'translateY(20px)' },
                          '100%': { opacity: '1', transform: 'translateY(0)' }
                      },
                      slideDown: {
                          '0%': { opacity: '0', transform: 'translateY(-10px)' },
                          '100%': { opacity: '1', transform: 'translateY(0)' }
                      },
                      bounceGentle: {
                          '0%, 100%': { transform: 'translateY(0)' },
                          '50%': { transform: 'translateY(-5px)' }
                      },
                      marquee: {
                          '0%': { transform: 'translateX(100%)' },
                          '100%': { transform: 'translateX(-100%)' }
                      },
                      float: {
                          '0%, 100%': { transform: 'translateY(0px)' },
                          '50%': { transform: 'translateY(-10px)' }
                      }
                  }
              }
          }
      }
  </script>
  <?php
}
add_action( 'wp_head', 'chittagong_ideal_college_add_tailwind_config' );

/**
* 'ভর্তি বিজ্ঞপ্তি' (Admission Notice) কাস্টম পোস্ট টাইপ রেজিস্টার করুন।
*/
function chittagong_ideal_college_register_admission_notice_post_type() {
  $labels = array(
      'name'                  => _x( 'ভর্তি বিজ্ঞপ্তি', 'Post Type General Name', 'chittagong-ideal-college' ),
      'singular_name'         => _x( 'ভর্তি বিজ্ঞপ্তি', 'Post Type Singular Name', 'chittagong-ideal-college' ),
      'menu_name'             => __( 'ভর্তি বিজ্ঞপ্তি', 'chittagong-ideal-college' ),
      'name_admin_bar'        => __( 'ভর্তি বিজ্ঞপ্তি', 'chittagong-ideal-college' ),
      'archives'              => __( 'ভর্তি বিজ্ঞপ্তি আর্কাইভ', 'chittagong-ideal-college' ),
      'attributes'            => __( 'ভর্তি বিজ্ঞপ্তি অ্যাট্রিবিউট', 'chittagong-ideal-college' ),
      'parent_item_colon'     => __( 'প্যারেন্ট ভর্তি বিজ্ঞপ্তি:', 'chittagong-ideal-college' ),
      'all_items'             => __( 'সকল ভর্তি বিজ্ঞপ্তি', 'chittagong-ideal-college' ),
      'add_new_item'          => __( 'নতুন ভর্তি বিজ্ঞপ্তি যোগ করুন', 'chittagong-ideal-college' ),
      'add_new'               => __( 'নতুন যোগ করুন', 'chittagong-ideal-college' ),
      'new_item'              => __( 'নতুন ভর্তি বিজ্ঞপ্তি', 'chittagong-ideal-college' ),
      'edit_item'             => __( 'ভর্তি বিজ্ঞপ্তি এডিট করুন', 'chittagong-ideal-college' ),
      'update_item'           => __( 'ভর্তি বিজ্ঞপ্তি আপডেট করুন', 'chittagong-ideal-college' ),
      'view_item'             => __( 'ভর্তি বিজ্ঞপ্তি দেখুন', 'chittagong-ideal-college' ),
      'view_items'            => __( 'ভর্তি বিজ্ঞপ্তি দেখুন', 'chittagong-ideal-college' ),
      'search_items'          => __( 'ভর্তি বিজ্ঞপ্তি খুঁজুন', 'chittagong-ideal-college' ),
      'not_found'             => __( 'কোনো ভর্তি বিজ্ঞপ্তি পাওয়া যায়নি', 'chittagong-ideal-college' ),
      'not_found_in_trash'    => __( 'ট্র্যাশে কোনো ভর্তি বিজ্ঞপ্তি পাওয়া যায়নি', 'chittagong-ideal-college' ),
      'featured_image'        => __( 'ফিচারড ইমেজ', 'chittagong-ideal-college' ),
      'set_featured_image'    => __( 'ফিচারড ইমেজ সেট করুন', 'chittagong-ideal-college' ),
      'remove_featured_image' => __( 'ফিচারড ইমেজ সরান', 'chittagong-ideal-college' ),
      'use_featured_image'    => __( 'ফিচারড ইমেজ ব্যবহার করুন', 'chittagong-ideal-college' ),
      'insert_into_item'      => __( 'ভর্তি বিজ্ঞপ্তিতে যোগ করুন', 'chittagong-ideal-college' ),
      'uploaded_to_this_item' => __( 'এই ভর্তি বিজ্ঞপ্তিতে আপলোড করা হয়েছে', 'chittagong-ideal-college' ),
      'items_list'            => __( 'ভর্তি বিজ্ঞপ্তি তালিকা', 'chittagong-ideal-college' ),
      'items_list_navigation' => __( 'ভর্তি বিজ্ঞপ্তি তালিকা নেভিগেশন', 'chittagong-ideal-college' ),
      'filter_items_list'     => __( 'ভর্তি বিজ্ঞপ্তি তালিকা ফিল্টার করুন', 'chittagong-ideal-college' ),
  );
  $args = array(
      'label'                 => __( 'ভর্তি বিজ্ঞপ্তি', 'chittagong-ideal-college' ),
      'description'           => __( 'কলেজের ভর্তি সংক্রান্ত সকল বিজ্ঞপ্তি', 'chittagong-ideal-college' ),
      'labels'                => $labels,
      'supports'              => array( 'title', 'editor', 'excerpt', 'thumbnail', 'revisions' ),
      'hierarchical'          => false,
      'public'                => true,
      'show_ui'               => true,
      'show_in_menu'          => true,
      'menu_position'         => 8,
      'menu_icon'             => 'dashicons-welcome-learn-more',
      'show_in_admin_bar'     => true,
      'show_in_nav_menus'     => true,
      'can_export'            => true,
      'has_archive'           => true,
      'exclude_from_search'   => false,
      'publicly_queryable'    => true,
      'capability_type'       => 'post',
      'show_in_rest'          => true,
  );
  register_post_type( 'vorti_biggopti', $args );
}
add_action( 'init', 'chittagong_ideal_college_register_admission_notice_post_type' );

/**
 * Register Custom Taxonomy for 'ভর্তি বিজ্ঞপ্তি' (Admission Notice) Post Type
 */
function chittagong_ideal_college_register_admission_notice_taxonomy() {
    $labels = array(
        'name'                       => _x( 'ভর্তি বিজ্ঞপ্তি ক্যাটাগরি', 'Taxonomy General Name', 'chittagong-ideal-college' ),
        'singular_name'              => _x( 'ভর্তি বিজ্ঞপ্তি ক্যাটাগরি', 'Taxonomy Singular Name', 'chittagong-ideal-college' ),
        'menu_name'                  => __( 'ক্যাটাগরি', 'chittagong-ideal-college' ),
        'all_items'                  => __( 'সকল ক্যাটাগরি', 'chittagong-ideal-college' ),
        'parent_item'                => __( 'প্যারেন্ট ক্যাটাগরি', 'chittagong-ideal-college' ),
        'parent_item_colon'          => __( 'প্যারেন্ট ক্যাটাগরি:', 'chittagong-ideal-college' ),
        'new_item_name'              => __( 'নতুন ক্যাটাগরি নাম', 'chittagong-ideal-college' ),
        'add_new_item'               => __( 'নতুন ক্যাটাগরি যোগ করুন', 'chittagong-ideal-college' ),
        'edit_item'                  => __( 'ক্যাটাগরি এডিট করুন', 'chittagong-ideal-college' ),
        'update_item'                => __( 'ক্যাটাগরি আপডেট করুন', 'chittagong-ideal-college' ),
        'view_item'                  => __( 'ক্যাটাগরি দেখুন', 'chittagong-ideal-college' ),
        'separate_items_with_commas' => __( 'কমা দিয়ে ক্যাটাগরি আলাদা করুন', 'chittagong-ideal-college' ),
        'add_or_remove_items'        => __( 'ক্যাটাগরি যোগ বা সরান', 'chittagong-ideal-college' ),
        'choose_from_most_used'      => __( 'সর্বাধিক ব্যবহৃত থেকে বেছে নিন', 'chittagong-ideal-college' ),
        'popular_items'              => __( 'জনপ্রিয় ক্যাটাগরি', 'chittagong-ideal-college' ),
        'search_items'               => __( 'ক্যাটাগরি খুঁজুন', 'chittagong-ideal-college' ),
        'not_found'                  => __( 'কোনো ক্যাটাগরি পাওয়া যায়নি', 'chittagong-ideal-college' ),
        'no_terms'                   => __( 'কোনো ক্যাটাগরি নেই', 'chittagong-ideal-college' ),
        'items_list'                 => __( 'ক্যাটাগরি তালিকা', 'chittagong-ideal-college' ),
        'items_list_navigation'      => __( 'ক্যাটাগরি তালিকা নেভিগেশন', 'chittagong-ideal-college' ),
    );
    $args = array(
        'labels'                     => $labels,
        'hierarchical'               => true, // Set to true for category-like taxonomy (like post categories)
        'public'                     => true,
        'show_ui'                    => true,
        'show_admin_column'          => true,
        'show_in_nav_menus'          => true,
        'show_tagcloud'              => false,
        'show_in_rest'               => true,
        'rewrite'                    => array(
            'slug' => 'vorti-biggopti-category', // URL slug for the taxonomy
            'with_front' => false,
        ),
    );
    register_taxonomy( 'vorti_biggopti_category', array( 'vorti_biggopti' ), $args );
}
add_action( 'init', 'chittagong_ideal_college_register_admission_notice_taxonomy' );
/**
* ফলাফল কাস্টম পোস্ট টাইপ রেজিস্টার করুন।
*/
function chittagong_ideal_college_register_results_post_type() {
  $labels = array(
      'name'                  => _x( 'ফলাফলসমূহ', 'Post Type General Name', 'chittagong-ideal-college' ),
      'singular_name'         => _x( 'ফলাফল', 'Post Type Singular Name', 'chittagong-ideal-college' ),
      'menu_name'             => __( 'ফলাফলসমূহ', 'chittagong-ideal-college' ),
      'name_admin_bar'        => __( 'ফলাফল', 'chittagong-ideal-college' ),
      'archives'              => __( 'ফলাফল আর্কাইভ', 'chittagong-ideal-college' ),
      'attributes'            => __( 'ফলাফল অ্যাট্রিবিউট', 'chittagong-ideal-college' ),
      'parent_item_colon'     => __( 'প্যারেন্ট ফলাফল:', 'chittagong-ideal-college' ),
      'all_items'             => __( 'সকল ফলাফল', 'chittagong-ideal-college' ),
      'add_new_item'          => __( 'নতুন ফলাফল যোগ করুন', 'chittagong-ideal-college' ),
      'add_new'               => __( 'নতুন যোগ করুন', 'chittagong-ideal-college' ),
      'new_item'              => __( 'নতুন ফলাফল', 'chittagong-ideal-college' ),
      'edit_item'             => __( 'ফলাফল এডিট করুন', 'chittagong-ideal-college' ),
      'update_item'           => __( 'ফলাফল আপডেট করুন', 'chittagong-ideal-college' ),
      'view_item'             => __( 'ফলাফল দেখুন', 'chittagong-ideal-college' ),
      'view_items'            => __( 'ফলাফলসমূহ দেখুন', 'chittagong-ideal-college' ),
      'search_items'          => __( 'ফলাফল খুঁজুন', 'chittagong-ideal-college' ),
      'not_found'             => __( 'কোনো ফলাফল পাওয়া যায়নি', 'chittagong-ideal-college' ),
      'not_found_in_trash'    => __( 'ট্র্যাশে কোনো ফলাফল পাওয়া যায়নি', 'chittagong-ideal-college' ),
      'featured_image'        => __( 'ফলাফল ইমেজ', 'chittagong-ideal-college' ),
      'set_featured_image'    => __( 'ফলাফল ইমেজ সেট করুন', 'chittagong-ideal-college' ),
      'remove_featured_image' => __( 'ফলাফল ইমেজ সরান', 'chittagong-ideal-college' ),
      'use_featured_image'    => __( 'ফলাফল ইমেজ ব্যবহার করুন', 'chittagong-ideal-college' ),
      'insert_into_item'      => __( 'ফলাফলে যোগ করুন', 'chittagong-ideal-college' ),
      'uploaded_to_this_item' => __( 'এই ফলাফলে আপলোড করা হয়েছে', 'chittagong-ideal-college' ),
      'items_list'            => __( 'ফলাফল তালিকা', 'chittagong-ideal-college' ),
      'items_list_navigation' => __( 'ফলাফল তালিকা নেভিগেশন', 'chittagong-ideal-college' ),
      'filter_items_list'     => __( 'ফলাফল তালিকা ফিল্টার করুন', 'chittagong-ideal-college' ),
  );
  $args = array(
      'label'                 => __( 'ফলাফল', 'chittagong-ideal-college' ),
      'description'           => __( 'পরীক্ষার ফলাফল এবং সার্টিফিকেট', 'chittagong-ideal-college' ),
      'labels'                => $labels,
      'supports'              => array( 'title', 'editor', 'thumbnail', 'custom-fields', 'revisions' ),
      'hierarchical'          => false,
      'public'                => true,
      'show_ui'               => true,
      'show_in_menu'          => true,
      'menu_position'         => 17,
      'menu_icon'             => 'dashicons-chart-line',
      'show_in_admin_bar'     => true,
      'show_in_nav_menus'     => true,
      'can_export'            => true,
      'has_archive'           => true,
      'exclude_from_search'   => false,
      'publicly_queryable'    => true,
      'capability_type'       => 'post',
      'show_in_rest'          => true,
  );
  register_post_type( 'results', $args );

  // ফলাফল ক্যাটাগরি ট্যাক্সোনমি
  register_taxonomy(
      'results_category',
      'results',
      array(
          'label'        => __( 'ফলাফল ক্যাটাগরি', 'chittagong-ideal-college' ),
          'rewrite'      => array( 'slug' => 'results-category' ),
          'hierarchical' => true,
          'public'       => true,
          'show_ui'      => true,
          'show_in_rest' => true,
      )
  );
}
add_action( 'init', 'chittagong_ideal_college_register_results_post_type' );

/**
* ডাউনলোড কাস্টম পোস্ট টাইপ রেজিস্টার করুন।
*/
function chittagong_ideal_college_register_download_post_type() {
  $labels = array(
      'name'                  => _x( 'ডাউনলোডসমূহ', 'Post Type General Name', 'chittagong-ideal-college' ),
      'singular_name'         => _x( 'ডাউনলোড', 'Post Type Singular Name', 'chittagong-ideal-college' ),
      'menu_name'             => __( 'ডাউনলোডসমূহ', 'chittagong-ideal-college' ),
      'name_admin_bar'        => __( 'ডাউনলোড', 'chittagong-ideal-college' ),
      'archives'              => __( 'ডাউনলোড আর্কাইভ', 'chittagong-ideal-college' ),
      'attributes'            => __( 'ডাউনলোড অ্যাট্রিবিউট', 'chittagong-ideal-college' ),
      'parent_item_colon'     => __( 'প্যারেন্ট ডাউনলোড:', 'chittagong-ideal-college' ),
      'all_items'             => __( 'সকল ডাউনলোড', 'chittagong-ideal-college' ),
      'add_new_item'          => __( 'নতুন ডাউনলোড যোগ করুন', 'chittagong-ideal-college' ),
      'add_new'               => __( 'নতুন যোগ করুন', 'chittagong-ideal-college' ),
      'new_item'              => __( 'নতুন ডাউনলোড', 'chittagong-ideal-college' ),
      'edit_item'             => __( 'ডাউনলোড এডিট করুন', 'chittagong-ideal-college' ),
      'update_item'           => __( 'ডাউনলোড আপডেট করুন', 'chittagong-ideal-college' ),
      'view_item'             => __( 'ডাউনলোড দেখুন', 'chittagong-ideal-college' ),
      'view_items'            => __( 'ডাউনলোডসমূহ দেখুন', 'chittagong-ideal-college' ),
      'search_items'          => __( 'ডাউনলোড খুঁজুন', 'chittagong-ideal-college' ),
      'not_found'             => __( 'কোনো ডাউনলোড পাওয়া যায়নি', 'chittagong-ideal-college' ),
      'not_found_in_trash'    => __( 'ট্র্যাশে কোনো ডাউনলোড পাওয়া যায়নি', 'chittagong-ideal-college' ),
      'featured_image'        => __( 'ডাউনলোড ইমেজ', 'chittagong-ideal-college' ),
      'set_featured_image'    => __( 'ডাউনলোড ইমেজ সেট করুন', 'chittagong-ideal-college' ),
      'remove_featured_image' => __( 'ডাউনলোড ইমেজ সরান', 'chittagong-ideal-college' ),
      'use_featured_image'    => __( 'ডাউনলোড ইমেজ ব্যবহার করুন', 'chittagong-ideal-college' ),
      'insert_into_item'      => __( 'ডাউনলোডে যোগ করুন', 'chittagong-ideal-college' ),
      'uploaded_to_this_item' => __( 'এই ডাউনলোডে আপলোড করা হয়েছে', 'chittagong-ideal-college' ),
      'items_list'            => __( 'ডাউনলোড তালিকা', 'chittagong-ideal-college' ),
      'items_list_navigation' => __( 'ডাউনলোড তালিকা নেভিগেশন', 'chittagong-ideal-college' ),
      'filter_items_list'     => __( 'ডাউনলোড তালিকা ফিল্টার করুন', 'chittagong-ideal-college' ),
  );
  $args = array(
      'label'                 => __( 'ডাউনলোড', 'chittagong-ideal-college' ),
      'description'           => __( 'ডাউনলোডযোগ্য ফাইল এবং ডকুমেন্ট', 'chittagong-ideal-college' ),
      'labels'                => $labels,
      'supports'              => array( 'title', 'editor', 'thumbnail', 'custom-fields', 'revisions' ),
      'hierarchical'          => false,
      'public'                => true,
      'show_ui'               => true,
      'show_in_menu'          => true,
      'menu_position'         => 18,
      'menu_icon'             => 'dashicons-download',
      'show_in_admin_bar'     => true,
      'show_in_nav_menus'     => true,
      'can_export'            => true,
      'has_archive'           => true,
      'exclude_from_search'   => false,
      'publicly_queryable'    => true,
      'capability_type'       => 'post',
      'show_in_rest'          => true,
  );
  register_post_type( 'download', $args );

  // ডাউনলোড ক্যাটাগরি ট্যাক্সোনমি
  register_taxonomy(
      'download_category',
      'download',
      array(
          'label'        => __( 'ডাউনলোড ক্যাটাগরি', 'chittagong-ideal-college' ),
          'rewrite'      => array( 'slug' => 'download-category' ),
          'hierarchical' => true,
          'public'       => true,
          'show_ui'      => true,
          'show_in_rest' => true,
      )
  );
}
add_action( 'init', 'chittagong_ideal_college_register_download_post_type' );

/**
* কাস্টম ফিল্ড মেটাবক্স যোগ করুন
*/
function chittagong_ideal_college_add_download_url_metabox() {
    add_meta_box(
        'download_url_metabox',
        __( 'ডাউনলোড URL', 'chittagong-ideal-college' ),
        'chittagong_ideal_college_download_url_callback',
        array( 'results', 'download' ),
        'normal',
        'high'
    );
}
add_action( 'add_meta_boxes', 'chittagong_ideal_college_add_download_url_metabox' );

function chittagong_ideal_college_download_url_callback( $post ) {
    wp_nonce_field( 'chittagong_ideal_college_download_url_nonce', 'chittagong_ideal_college_download_url_nonce' );
    $download_url = get_post_meta( $post->ID, '_download_url', true );
    ?>
    <table class="form-table">
        <tr>
            <th scope="row">
                <label for="download_url"><?php _e( 'ডাউনলোড URL', 'chittagong-ideal-college' ); ?></label>
            </th>
            <td>
                <input type="url" id="download_url" name="download_url" value="<?php echo esc_attr( $download_url ); ?>" class="regular-text" />
                <p class="description"><?php _e( 'ফাইল ডাউনলোডের জন্য URL প্রবেশ করান', 'chittagong-ideal-college' ); ?></p>
            </td>
        </tr>
    </table>
    <?php
}

function chittagong_ideal_college_save_download_url( $post_id ) {
    if ( ! isset( $_POST['chittagong_ideal_college_download_url_nonce'] ) ) {
        return;
    }
    if ( ! wp_verify_nonce( $_POST['chittagong_ideal_college_download_url_nonce'], 'chittagong_ideal_college_download_url_nonce' ) ) {
        return;
    }
    if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
        return;
    }
    if ( ! current_user_can( 'edit_post', $post_id ) ) {
        return;
    }
    if ( isset( $_POST['download_url'] ) ) {
        update_post_meta( $post_id, '_download_url', sanitize_url( $_POST['download_url'] ) );
    }
}
add_action( 'save_post', 'chittagong_ideal_college_save_download_url' );



/**
* 'নোটিশ' কাস্টম পোস্ট টাইপ রেজিস্টার করুন।
*/
function chittagong_ideal_college_register_notice_post_type() {
  $labels = array(
      'name'                  => _x( 'নোটিশসমূহ', 'Post Type General Name', 'chittagong-ideal-college' ),
      'singular_name'         => _x( 'নোটিশ', 'Post Type Singular Name', 'chittagong-ideal-college' ),
      'menu_name'             => __( 'নোটিশসমূহ', 'chittagong-ideal-college' ),
      'name_admin_bar'        => __( 'নোটিশ', 'chittagong-ideal-college' ),
      'archives'              => __( 'নোটিশ আর্কাইভ', 'chittagong-ideal-college' ),
      'attributes'            => __( 'নোটিশ অ্যাট্রিবিউট', 'chittagong-ideal-college' ),
      'parent_item_colon'     => __( 'প্যারেন্ট নোটিশ:', 'chittagong-ideal-college' ),
      'all_items'             => __( 'সকল নোটিশ', 'chittagong-ideal-college' ),
      'add_new_item'          => __( 'নতুন নোটিশ যোগ করুন', 'chittagong-ideal-college' ),
      'add_new'               => __( 'নতুন যোগ করুন', 'chittagong-ideal-college' ),
      'new_item'              => __( 'নতুন নোটিশ', 'chittagong-ideal-college' ),
      'edit_item'             => __( 'নোটিশ এডিট করুন', 'chittagong-ideal-college' ),
      'update_item'           => __( 'নোটিশ আপডেট করুন', 'chittagong-ideal-college' ),
      'view_item'             => __( 'নোটিশ দেখুন', 'chittagong-ideal-college' ),
      'view_items'            => __( 'নোটিশসমূহ দেখুন', 'chittagong-ideal-college' ),
      'search_items'          => __( 'নোটিশ খুঁজুন', 'chittagong-ideal-college' ),
      'not_found'             => __( 'কোনো নোটিশ পাওয়া যায়নি', 'chittagong-ideal-college' ),
      'not_found_in_trash'    => __( 'ট্র্যাশে কোনো নোটিশ পাওয়া যায়নি', 'chittagong-ideal-college' ),
      'featured_image'        => __( 'ফিচারড ইমেজ', 'chittagong-ideal-college' ),
      'set_featured_image'    => __( 'ফিচারড ইমেজ সেট করুন', 'chittagong-ideal-college' ),
      'remove_featured_image' => __( 'ফিচারড ইমেজ সরান', 'chittagong-ideal-college' ),
      'use_featured_image'    => __( 'ফিচারড ইমেজ ব্যবহার করুন', 'chittagong-ideal-college' ),
      'insert_into_item'      => __( 'নোটিশে যোগ করুন', 'chittagong-ideal-college' ),
      'uploaded_to_this_item' => __( 'এই নোটিশে আপলোড করা হয়েছে', 'chittagong-ideal-college' ),
      'items_list'            => __( 'নোটিশ তালিকা', 'chittagong-ideal-college' ),
      'items_list_navigation' => __( 'নোটিশ তালিকা নেভিগেশন', 'chittagong-ideal-college' ),
      'filter_items_list'     => __( 'নোটিশ তালিকা ফিল্টার করুন', 'chittagong-ideal-college' ),
  );
  $args = array(
      'label'                 => __( 'নোটিশ', 'chittagong-ideal-college' ),
      'description'           => __( 'কলেজের সকল নোটিশ', 'chittagong-ideal-college' ),
      'labels'                => $labels,
      'supports'              => array( 'title', 'editor', 'excerpt', 'thumbnail', 'revisions' ), // 'editor' মানে কন্টেন্ট এডিটর থাকবে
      'hierarchical'          => false,
      'public'                => true,
      'show_ui'               => true,
      'show_in_menu'          => true,
      'menu_position'         => 5,
      'menu_icon'             => 'dashicons-megaphone', // নোটিশের জন্য একটি আইকন
      'show_in_admin_bar'     => true,
      'show_in_nav_menus'     => true,
      'can_export'            => true,
      'has_archive'           => true,
      'exclude_from_search'   => false,
      'publicly_queryable'    => true,
      'capability_type'       => 'post',
      'show_in_rest'          => true, // গুটেনবার্গ এডিটর এবং REST API এর জন্য
  );
  register_post_type( 'notice', $args );

  // একটি কাস্টম ট্যাক্সোনমি (ক্যাটাগরি) তৈরি করুন যদি আপনার নোটিশের জন্য নির্দিষ্ট ক্যাটাগরি প্রয়োজন হয়
  register_taxonomy(
      'notice_category', // ট্যাক্সোনমির স্লাগ
      'notice',          // যে পোস্ট টাইপের সাথে এটি যুক্ত হবে
      array(
          'label'        => __( 'নোটিশ ক্যাটাগরি', 'chittagong-ideal-college' ),
          'rewrite'      => array( 'slug' => 'notice-category' ),
          'hierarchical' => true,
          'public'       => true,
          'show_ui'      => true,
          'show_in_rest' => true,
      )
  );
}
add_action( 'init', 'chittagong_ideal_college_register_notice_post_type' );

/**
* 'Hero Slide' কাস্টম পোস্ট টাইপ রেজিস্টার করুন।
*/
function chittagong_ideal_college_register_hero_slide_post_type() {
  $labels = array(
      'name'                  => _x( 'হিরো স্লাইডসমূহ', 'Post Type General Name', 'chittagong-ideal-college' ),
      'singular_name'         => _x( 'হিরো স্লাইড', 'Post Type Singular Name', 'chittagong-ideal-college' ),
      'menu_name'             => __( 'হিরো স্লাইডার', 'chittagong-ideal-college' ),
      'name_admin_bar'        => __( 'হিরো স্লাইড', 'chittagong-ideal-college' ),
      'archives'              => __( 'হিরো স্লাইড আর্কাইভ', 'chittagong-ideal-college' ),
      'attributes'            => __( 'হিরো স্লাইড অ্যাট্রিবিউট', 'chittagong-ideal-college' ),
      'parent_item_colon'     => __( 'প্যারেন্ট হিরো স্লাইড:', 'chittagong-ideal-college' ),
      'all_items'             => __( 'সকল স্লাইড', 'chittagong-ideal-college' ),
      'add_new_item'          => __( 'নতুন স্লাইড যোগ করুন', 'chittagong-ideal-college' ),
      'add_new'               => __( 'নতুন যোগ করুন', 'chittagong-ideal-college' ),
      'new_item'              => __( 'নতুন স্লাইড', 'chittagong-ideal-college' ),
      'edit_item'             => __( 'স্লাইড এডিট করুন', 'chittagong-ideal-college' ),
      'update_item'           => __( 'স্লাইড আপডেট করুন', 'chittagong-ideal-college' ),
      'view_item'             => __( 'স্লাইড দেখুন', 'chittagong-ideal-college' ),
      'view_items'            => __( 'স্লাইডসমূহ দেখুন', 'chittagong-ideal-college' ),
      'search_items'          => __( 'স্লাইড খুঁজুন', 'chittagong-ideal-college' ),
      'not_found'             => __( 'কোনো স্লাইড পাওয়া যায়নি', 'chittagong-ideal-college' ),
      'not_found_in_trash'    => __( 'ট্র্যাশে কোনো স্লাইড পাওয়া যায়নি', 'chittagong-ideal-college' ),
      'featured_image'        => __( 'স্লাইড ইমেজ', 'chittagong-ideal-college' ),
      'set_featured_image'    => __( 'স্লাইড ইমেজ সেট করুন', 'chittagong-ideal-college' ),
      'remove_featured_image' => __( 'স্লাইড ইমেজ সরান', 'chittagong-ideal-college' ),
      'use_featured_image'    => __( 'স্লাইড ইমেজ ব্যবহার করুন', 'chittagong-ideal-college' ),
      'insert_into_item'      => __( 'স্লাইডে যোগ করুন', 'chittagong-ideal-college' ),
      'uploaded_to_this_item' => __( 'এই স্লাইডে আপলোড করা হয়েছে', 'chittagong-ideal-college' ),
      'items_list'            => __( 'স্লাইড তালিকা', 'chittagong-ideal-college' ),
      'items_list_navigation' => __( 'স্লাইড তালিকা নেভিগেশন', 'chittagong-ideal-college' ),
      'filter_items_list'     => __( 'স্লাইড তালিকা ফিল্টার করুন', 'chittagong-ideal-college' ),
  );
  $args = array(
      'label'                 => __( 'হিরো স্লাইড', 'chittagong-ideal-college' ),
      'description'           => __( 'ওয়েবসাইটের হিরো সেকশনের জন্য স্লাইড', 'chittagong-ideal-college' ),
      'labels'                => $labels,
      'supports'              => array( 'title', 'editor', 'thumbnail', 'revisions' ), // 'editor' মানে কন্টেন্ট এডিটর থাকবে
      'hierarchical'          => false,
      'public'                => true,
      'show_ui'               => true,
      'show_in_menu'          => true,
      'menu_position'         => 6, // নোটিশের নিচে দেখাবে
      'menu_icon'             => 'dashicons-images-alt2', // স্লাইডারের জন্য একটি আইকন
      'show_in_admin_bar'     => true,
      'show_in_nav_menus'     => true,
      'can_export'            => true,
      'has_archive'           => false, // আর্কাইভ পেজের প্রয়োজন নেই
      'exclude_from_search'   => true, // সার্চ রেজাল্টে দেখাবে না
      'publicly_queryable'    => true,
      'capability_type'       => 'post',
      'show_in_rest'          => true, // গুটেনবার্গ এডিটর এবং REST API এর জন্য
  );
  register_post_type( 'hero_slide', $args );
}
add_action( 'init', 'chittagong_ideal_college_register_hero_slide_post_type' );


function chittagong_ideal_college_register_event_post_type() {
  $labels = array(
      'name'                  => _x( 'ইভেন্টসমূহ', 'Post Type General Name', 'chittagong-ideal-college' ),
      'singular_name'         => _x( 'ইভেন্ট', 'Post Type Singular Name', 'chittagong-ideal-college' ),
      'menu_name'             => __( 'ইভেন্টসমূহ', 'chittagong-ideal-college' ),
      'name_admin_bar'        => __( 'ইভেন্ট', 'chittagong-ideal-college' ),
      'archives'              => __( 'ইভেন্ট আর্কাইভ', 'chittagong-ideal-college' ),
      'attributes'            => __( 'ইভেন্ট অ্যাট্রিবিউট', 'chittagong-ideal-college' ),
      'parent_item_colon'     => __( 'প্যারেন্ট ইভেন্ট:', 'chittagong-ideal-college' ),
      'all_items'             => __( 'সকল ইভেন্ট', 'chittagong-ideal-college' ),
      'add_new_item'          => __( 'নতুন ইভেন্ট যোগ করুন', 'chittagong-ideal-college' ),
      'add_new'               => __( 'নতুন যোগ করুন', 'chittagong-ideal-college' ),
      'new_item'              => __( 'নতুন ইভেন্ট', 'chittagong-ideal-college' ),
      'edit_item'             => __( 'ইভেন্ট এডিট করুন', 'chittagong-ideal-college' ),
      'update_item'           => __( 'ইভেন্ট আপডেট করুন', 'chittagong-ideal-college' ),
      'view_item'             => __( 'ইভেন্ট দেখুন', 'chittagong-ideal-college' ),
      'view_items'            => __( 'ইভেন্টসমূহ দেখুন', 'chittagong-ideal-college' ),
      'search_items'          => __( 'ইভেন্ট খুঁজুন', 'chittagong-ideal-college' ),
      'not_found'             => __( 'কোনো ইভেন্ট পাওয়া যায়নি', 'chittagong-ideal-college' ),
      'not_found_in_trash'    => __( 'ট্র্যাশে কোনো ইভেন্ট পাওয়া যায়নি', 'chittagong-ideal-college' ),
      'featured_image'        => __( 'ইভেন্ট ইমেজ', 'chittagong-ideal-college' ),
      'set_featured_image'    => __( 'ইভেন্ট ইমেজ সেট করুন', 'chittagong-ideal-college' ),
      'remove_featured_image' => __( 'ইভেন্ট ইমেজ সরান', 'chittagong-ideal-college' ),
      'use_featured_image'    => __( 'ইভেন্ট ইমেজ ব্যবহার করুন', 'chittagong-ideal-college' ),
      'insert_into_item'      => __( 'ইভেন্টে যোগ করুন', 'chittagong-ideal-college' ),
      'uploaded_to_this_item' => __( 'এই ইভেন্টে আপলোড করা হয়েছে', 'chittagong-ideal-college' ),
      'items_list'            => __( 'ইভেন্ট তালিকা', 'chittagong-ideal-college' ),
      'items_list_navigation' => __( 'ইভেন্ট তালিকা নেভিগেশন', 'chittagong-ideal-college' ),
      'filter_items_list'     => __( 'ইভেন্ট তালিকা ফিল্টার করুন', 'chittagong-ideal-college' ),
  );
  $args = array(
      'label'                 => __( 'ইভেন্ট', 'chittagong-ideal-college' ),
      'description'           => __( 'কলেজের ইভেন্টসমূহ', 'chittagong-ideal-college' ),
      'labels'                => $labels,
      'supports'              => array( 'title', 'editor', 'thumbnail', 'custom-fields', 'revisions' ), // 'custom-fields' যোগ করা হয়েছে তারিখের জন্য
      'hierarchical'          => false,
      'public'                => true,
      'show_ui'               => true,
      'show_in_menu'          => true,
      'menu_position'         => 7, // হিরো স্লাইডারের নিচে দেখাবে
      'menu_icon'             => 'dashicons-calendar-alt', // ইভেন্টের জন্য একটি আইকন
      'show_in_admin_bar'     => true,
      'show_in_nav_menus'     => true,
      'can_export'            => true,
      'has_archive'           => true,
      'exclude_from_search'   => false,
      'publicly_queryable'    => true,
      'capability_type'       => 'post',
      'show_in_rest'          => true,
  );
  register_post_type( 'event', $args );
}
add_action( 'init', 'chittagong_ideal_college_register_event_post_type' );


/**
* গ্যালারি কাস্টম পোস্ট টাইপ রেজিস্টার করুন।
*/


function chittagong_ideal_college_register_gallery_post_type() {
  $labels = array(
      'name'                  => _x( 'গ্যালারি', 'Post Type General Name', 'chittagong-ideal-college' ),
      'singular_name'         => _x( 'গ্যালারি আইটেম', 'Post Type Singular Name', 'chittagong-ideal-college' ),
      'menu_name'             => __( 'গ্যালারি', 'chittagong-ideal-college' ),
      'name_admin_bar'        => __( 'গ্যালারি', 'chittagong-ideal-college' ),
      'archives'              => __( 'গ্যালারি আর্কাইভ', 'chittagong-ideal-college' ),
      'attributes'            => __( 'গ্যালারি অ্যাট্রিবিউট', 'chittagong-ideal-college' ),
      'parent_item_colon'     => __( 'প্যারেন্ট গ্যালারি আইটেম:', 'chittagong-ideal-college' ),
      'all_items'             => __( 'সকল গ্যালারি আইটেম', 'chittagong-ideal-college' ),
      'add_new_item'          => __( 'নতুন গ্যালারি আইটেম যোগ করুন', 'chittagong-ideal-college' ),
      'add_new'               => __( 'নতুন যোগ করুন', 'chittagong-ideal-college' ),
      'new_item'              => __( 'নতুন গ্যালারি আইটেম', 'chittagong-ideal-college' ),
      'edit_item'             => __( 'গ্যালারি আইটেম এডিট করুন', 'chittagong-ideal-college' ),
      'update_item'           => __( 'গ্যালারি আইটেম আপডেট করুন', 'chittagong-ideal-college' ),
      'view_item'             => __( 'গ্যালারি আইটেম দেখুন', 'chittagong-ideal-college' ),
      'view_items'            => __( 'গ্যালারি আইটেমসমূহ দেখুন', 'chittagong-ideal-college' ),
      'search_items'          => __( 'গ্যালারি আইটেম খুঁজুন', 'chittagong-ideal-college' ),
      'not_found'             => __( 'কোনো গ্যালারি আইটেম পাওয়া যায়নি', 'chittagong-ideal-college' ),
      'not_found_in_trash'    => __( 'ট্র্যাশে কোনো গ্যালারি আইটেম পাওয়া যায়নি', 'chittagong-ideal-college' ),
      'featured_image'        => __( 'গ্যালারি ইমেজ', 'chittagong-ideal-college' ),
      'set_featured_image'    => __( 'গ্যালারি ইমেজ সেট করুন', 'chittagong-ideal-college' ),
      'remove_featured_image' => __( 'গ্যালারি ইমেজ সরান', 'chittagong-ideal-college' ),
      'use_featured_image'    => __( 'গ্যালারি ইমেজ ব্যবহার করুন', 'chittagong-ideal-college' ),
      'insert_into_item'      => __( 'গ্যালারিতে যোগ করুন', 'chittagong-ideal-college' ),
      'uploaded_to_this_item' => __( 'এই গ্যালারি আইটেমে আপলোড করা হয়েছে', 'chittagong-ideal-college' ),
      'items_list'            => __( 'গ্যালারি তালিকা', 'chittagong-ideal-college' ),
      'items_list_navigation' => __( 'গ্যালারি তালিকা নেভিগেশন', 'chittagong-ideal-college' ),
      'filter_items_list'     => __( 'গ্যালারি তালিকা ফিল্টার করুন', 'chittagong-ideal-college' ),
  );
  $args = array(
      'label'                 => __( 'গ্যালারি', 'chittagong-ideal-college' ),
      'description'           => __( 'ছবি এবং ভিডিও গ্যালারি আইটেম', 'chittagong-ideal-college' ),
      'labels'                => $labels,
      'supports'              => array( 'title', 'editor', 'thumbnail', 'revisions' ), // টাইটেল, কন্টেন্ট (বর্ণনা), থাম্বনেইল (ছবি)
      'hierarchical'          => false,
      'public'                => true,
      'show_ui'               => true,
      'show_in_menu'          => true,
      'menu_position'         => 15, // অন্যান্য কাস্টম পোস্ট টাইপের নিচে দেখাবে
      'menu_icon'             => 'dashicons-images-alt', // গ্যালারির জন্য একটি আইকন
      'show_in_admin_bar'     => true,
      'show_in_nav_menus'     => true,
      'can_export'            => true,
      'has_archive'           => true, // আর্কাইভ পেজ থাকবে
      'exclude_from_search'   => false,
      'publicly_queryable'    => true,
      'capability_type'       => 'post',
      'show_in_rest'          => true, // গুটেনবার্গ এডিটর এবং REST API এর জন্য
  );
  register_post_type( 'gallery', $args );
}
add_action( 'init', 'chittagong_ideal_college_register_gallery_post_type' );

function chittagong_ideal_college_register_gallery_category() {
    $labels = array(
        'name'              => _x( 'গ্যালারি ক্যাটাগরি', 'taxonomy general name', 'chittagong-ideal-college' ),
        'singular_name'     => _x( 'ক্যাটাগরি', 'taxonomy singular name', 'chittagong-ideal-college' ),
        'search_items'      => __( 'ক্যাটাগরি খুঁজুন', 'chittagong-ideal-college' ),
        'all_items'         => __( 'সকল ক্যাটাগরি', 'chittagong-ideal-college' ),
        'parent_item'       => __( 'প্যারেন্ট ক্যাটাগরি', 'chittagong-ideal-college' ),
        'parent_item_colon' => __( 'প্যারেন্ট ক্যাটাগরি:', 'chittagong-ideal-college' ),
        'edit_item'         => __( 'ক্যাটাগরি এডিট করুন', 'chittagong-ideal-college' ),
        'update_item'       => __( 'ক্যাটাগরি আপডেট করুন', 'chittagong-ideal-college' ),
        'add_new_item'      => __( 'নতুন ক্যাটাগরি যোগ করুন', 'chittagong-ideal-college' ),
        'new_item_name'     => __( 'নতুন ক্যাটাগরির নাম', 'chittagong-ideal-college' ),
        'menu_name'         => __( 'গ্যালারি ক্যাটাগরি', 'chittagong-ideal-college' ),
    );

    $args = array(
        'hierarchical'      => true, // true দিলে category মত, false দিলে tag মত
        'labels'            => $labels,
        'show_ui'           => true,
        'show_admin_column' => true,
        'query_var'         => true,
        'show_in_rest'      => true, // Gutenberg এবং REST API এর জন্য
    );

    register_taxonomy( 'gallery_category', array( 'gallery' ), $args );
}
add_action( 'init', 'chittagong_ideal_college_register_gallery_category' );

/**
* অর্জনসমূহ কাস্টম পোস্ট টাইপ রেজিস্টার করুন।
*/
function chittagong_ideal_college_register_achievement_post_type() {
  $labels = array(
      'name'                  => _x( 'অর্জনসমূহ', 'Post Type General Name', 'chittagong-ideal-college' ),
      'singular_name'         => _x( 'অর্জন', 'Post Type Singular Name', 'chittagong-ideal-college' ),
      'menu_name'             => __( 'অর্জনসমূহ', 'chittagong-ideal-college' ),
      'name_admin_bar'        => __( 'অর্জন', 'chittagong-ideal-college' ),
      'archives'              => __( 'অর্জন আর্কাইভ', 'chittagong-ideal-college' ),
      'attributes'            => __( 'অর্জন অ্যাট্রিবিউট', 'chittagong-ideal-college' ),
      'parent_item_colon'     => __( 'প্যারেন্ট অর্জন:', 'chittagong-ideal-college' ),
      'all_items'             => __( 'সকল অর্জন', 'chittagong-ideal-college' ),
      'add_new_item'          => __( 'নতুন অর্জন যোগ করুন', 'chittagong-ideal-college' ),
      'add_new'               => __( 'নতুন যোগ করুন', 'chittagong-ideal-college' ),
      'new_item'              => __( 'নতুন অর্জন', 'chittagong-ideal-college' ),
      'edit_item'             => __( 'অর্জন এডিট করুন', 'chittagong-ideal-college' ),
      'update_item'           => __( 'অর্জন আপডেট করুন', 'chittagong-ideal-college' ),
      'view_item'             => __( 'অর্জন দেখুন', 'chittagong-ideal-college' ),
      'view_items'            => __( 'অর্জনসমূহ দেখুন', 'chittagong-ideal-college' ),
      'search_items'          => __( 'অর্জন খুঁজুন', 'chittagong-ideal-college' ),
      'not_found'             => __( 'কোনো অর্জন পাওয়া যায়নি', 'chittagong-ideal-college' ),
      'not_found_in_trash'    => __( 'ট্র্যাশে কোনো অর্জন পাওয়া যায়নি', 'chittagong-ideal-college' ),
      'featured_image'        => __( 'অর্জন ইমেজ', 'chittagong-ideal-college' ),
      'set_featured_image'    => __( 'অর্জন ইমেজ সেট করুন', 'chittagong-ideal-college' ),
      'remove_featured_image' => __( 'অর্জন ইমেজ সরান', 'chittagong-ideal-college' ),
      'use_featured_image'    => __( 'অর্জন ইমেজ ব্যবহার করুন', 'chittagong-ideal-college' ),
      'insert_into_item'      => __( 'অর্জন যোগ করুন', 'chittagong-ideal-college' ),
      'uploaded_to_this_item' => __( 'এই অর্জনে আপলোড করা হয়েছে', 'chittagong-ideal-college' ),
      'items_list'            => __( 'অর্জন তালিকা', 'chittagong-ideal-college' ),
      'items_list_navigation' => __( 'অর্জন তালিকা নেভিগেশন', 'chittagong-ideal-college' ),
      'filter_items_list'     => __( 'অর্জন তালিকা ফিল্টার করুন', 'chittagong-ideal-college' ),
  );
  $args = array(
      'label'                 => __( 'অর্জনসমূহ', 'chittagong-ideal-college' ),
      'description'           => __( 'কলেজের বিভিন্ন অর্জন ও সাফল্য', 'chittagong-ideal-college' ),
      'labels'                => $labels,
      'supports'              => array( 'title', 'editor', 'thumbnail', 'revisions' ), // টাইটেল, কন্টেন্ট (বর্ণনা), থাম্বনেইল (ছবি)
      'hierarchical'          => false,
      'public'                => true,
      'show_ui'               => true,
      'show_in_menu'          => true,
      'menu_position'         => 16, // গ্যালারির নিচে দেখাবে
      'menu_icon'             => 'dashicons-awards', // অর্জনের জন্য একটি আইকন
      'show_in_admin_bar'     => true,
      'show_in_nav_menus'     => true,
      'can_export'            => true,
      'has_archive'           => true, // আর্কাইভ পেজ থাকবে
      'exclude_from_search'   => false,
      'publicly_queryable'    => true,
      'capability_type'       => 'post',
      'show_in_rest'          => true, // গুটেনবার্গ এডিটর এবং REST API এর জন্য
  );
  register_post_type( 'achievement', $args );
}
add_action( 'init', 'chittagong_ideal_college_register_achievement_post_type' );


// নতুন সেটিংস ফাইলটি অন্তর্ভুক্ত করুন
require_once get_template_directory() . '/inc/theme-settings.php';
/**
* থিম সেটিংস পেজের জন্য মিডিয়া আপলোডার স্ক্রিপ্ট লোড করুন
*/
function chittagong_ideal_college_enqueue_scripts($hook) {
  // ✅ তোর সেটিংস পেজের slug অনুযায়ী চেক কর
  if ($hook != 'toplevel_page_chittagong-ideal-college-settings') {
      return;
  }

  wp_enqueue_media();
  wp_enqueue_script(
      'theme-media-uploader',
      get_template_directory_uri() . '/assets/js/theme-media-uploader.js',
      array('jquery'),
      null,
      true
  );
}
add_action('admin_enqueue_scripts', 'chittagong_ideal_college_enqueue_scripts');






/**
 * কাস্টম মেনু ওয়াকার ক্লাস - বাংলা টাইটেল এবং ইংরেজি স্লাগ সাপোর্ট করে
 */
class Bilingual_Walker_Nav_Menu extends Walker_Nav_Menu {
    
    // শুরুর লেভেল
    function start_lvl( &$output, $depth = 0, $args = null ) {
        $indent = str_repeat("\t", $depth);
        $output .= "\n$indent<div class=\"dropdown-menu absolute top-full left-0 bg-college-header shadow-xl rounded-b-lg min-w-48 z-50 border border-college-accent\">\n";
    }

    // শেষের লেভেল
    function end_lvl( &$output, $depth = 0, $args = null ) {
        $indent = str_repeat("\t", $depth);
        $output .= "$indent</div>\n";
    }

    // মেনু আইটেম শুরু
    function start_el( &$output, $item, $depth = 0, $args = null, $id = 0 ) {
        $indent = ($depth) ? str_repeat("\t", $depth) : '';
        
        $classes = empty( $item->classes ) ? array() : (array) $item->classes;
        $classes[] = 'menu-item-' . $item->ID;
        
        // বাংলা টাইটেল (কাস্টম ফিল্ড থেকে অথবা ডিফল্ট)
        $bengali_title = get_post_meta($item->ID, '_menu_item_bengali_title', true);
        if (empty($bengali_title)) {
            $bengali_title = $item->title;
        }
        
        // ইংরেজি টাইটেল (কাস্টম ফিল্ড থেকে অথবা ডিফল্ট)
        $english_title = get_post_meta($item->ID, '_menu_item_english_title', true);
        if (empty($english_title)) {
            $english_title = $item->title;
        }

        $class_names = join( ' ', apply_filters( 'nav_menu_css_class', array_filter( $classes ), $item, $args ) );
        $class_names = $class_names ? ' class="' . esc_attr( $class_names ) . '"' : '';

        $id = apply_filters( 'nav_menu_item_id', 'menu-item-'. $item->ID, $item, $args );
        $id = $id ? ' id="' . esc_attr( $id ) . '"' : '';

        // চেক করুন যে এটি প্যারেন্ট আইটেম কিনা
        $has_children = in_array('menu-item-has-children', $classes);
        
        if ($depth == 0) {
            // টপ লেভেল মেনু
            if ($has_children) {
                $output .= $indent . '<li class="dropdown relative">';
                $output .= '<a href="' . esc_attr($item->url) . '" class="flex items-center px-4 py-3 text-college-text-light hover:bg-college-nav-hover hover:text-college-accent transition-all duration-300">';
                $output .= '<span class="lang-bn">' . esc_html($bengali_title) . '</span>';
                $output .= '<span class="lang-en">' . esc_html($english_title) . '</span>';
                $output .= '<svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" data-lucide="chevron-down">';
                $output .= '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>';
                $output .= '</svg>';
                $output .= '</a>';
            } else {
                $output .= $indent . '<li>';
                $output .= '<a href="' . esc_attr($item->url) . '" class="block px-4 py-3 text-college-text-light hover:bg-college-nav-hover hover:text-college-accent transition-all duration-300">';
                $output .= '<span class="lang-bn">' . esc_html($bengali_title) . '</span>';
                $output .= '<span class="lang-en">' . esc_html($english_title) . '</span>';
                $output .= '</a>';
            }
        } else {
            // সাব মেনু
            $output .= '<a href="' . esc_attr($item->url) . '" class="block px-4 py-3 text-college-text-light hover:bg-college-nav hover:text-college-accent transition-all duration-300">';
            $output .= '<span class="lang-bn">' . esc_html($bengali_title) . '</span>';
            $output .= '<span class="lang-en">' . esc_html($english_title) . '</span>';
            $output .= '</a>';
        }
    }

    // মেনু আইটেম শেষ
    function end_el( &$output, $item, $depth = 0, $args = null ) {
        if ($depth == 0) {
            $output .= "</li>\n";
        }
    }
}

/**
 * মোবাইল মেনু ওয়াকার ক্লাস
 */
class Bilingual_Mobile_Walker_Nav_Menu extends Walker_Nav_Menu {
    
    function start_lvl( &$output, $depth = 0, $args = null ) {
        $indent = str_repeat("\t", $depth);
        $output .= "\n$indent<ul class=\"mobile-dropdown-menu hidden pl-4 mt-2 space-y-1\">\n";
    }

    function end_lvl( &$output, $depth = 0, $args = null ) {
        $indent = str_repeat("\t", $depth);
        $output .= "$indent</ul>\n";
    }

    function start_el( &$output, $item, $depth = 0, $args = null, $id = 0 ) {
        $indent = ($depth) ? str_repeat("\t", $depth) : '';
        
        $classes = empty( $item->classes ) ? array() : (array) $item->classes;
        $classes[] = 'menu-item-' . $item->ID;
        
        // বাংলা টাইটেল
        $bengali_title = get_post_meta($item->ID, '_menu_item_bengali_title', true);
        if (empty($bengali_title)) {
            $bengali_title = $item->title;
        }
        
        // ইংরেজি টাইটেল
        $english_title = get_post_meta($item->ID, '_menu_item_english_title', true);
        if (empty($english_title)) {
            $english_title = $item->title;
        }

        $has_children = in_array('menu-item-has-children', $classes);
        
        if ($depth == 0) {
            if ($has_children) {
                $output .= $indent . '<li>';
                $output .= '<button class="mobile-dropdown-btn flex items-center justify-between w-full px-4 py-3 text-college-text-light hover:bg-college-nav rounded transition-all duration-300">';
                $output .= '<span class="lang-bn">' . esc_html($bengali_title) . '</span>';
                $output .= '<span class="lang-en">' . esc_html($english_title) . '</span>';
                $output .= '<svg class="w-4 h-4 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24" data-lucide="chevron-down">';
                $output .= '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>';
                $output .= '</svg>';
                $output .= '</button>';
            } else {
                $output .= $indent . '<li>';
                $output .= '<a href="' . esc_attr($item->url) . '" class="block px-4 py-3 text-college-text-light hover:bg-college-nav rounded transition-all duration-300">';
                $output .= '<span class="lang-bn">' . esc_html($bengali_title) . '</span>';
                $output .= '<span class="lang-en">' . esc_html($english_title) . '</span>';
                $output .= '</a>';
            }
        } else {
            $output .= $indent . '<li>';
            $output .= '<a href="' . esc_attr($item->url) . '" class="block px-4 py-2 text-stone-400 hover:text-college-accent transition-colors duration-300">';
            $output .= '<span class="lang-bn">' . esc_html($bengali_title) . '</span>';
            $output .= '<span class="lang-en">' . esc_html($english_title) . '</span>';
            $output .= '</a>';
        }
    }

    function end_el( &$output, $item, $depth = 0, $args = null ) {
        $output .= "</li>\n";
    }
}

/**
 * মেনু আইটেমে কাস্টম ফিল্ড যোগ করার জন্য হুক
 */
add_action('wp_nav_menu_item_custom_fields', 'add_bilingual_menu_fields', 10, 4);
function add_bilingual_menu_fields($item_id, $item, $depth, $args) {
    $bengali_title = get_post_meta($item_id, '_menu_item_bengali_title', true);
    $english_title = get_post_meta($item_id, '_menu_item_english_title', true);
    ?>
    <p class="field-bengali-title description description-wide">
        <label for="edit-menu-item-bengali-title-<?php echo $item_id; ?>">
            বাংলা টাইটেল<br />
            <input type="text" id="edit-menu-item-bengali-title-<?php echo $item_id; ?>" class="widefat code edit-menu-item-bengali-title" name="menu-item-bengali-title[<?php echo $item_id; ?>]" value="<?php echo esc_attr($bengali_title); ?>" />
        </label>
    </p>
    <p class="field-english-title description description-wide">
        <label for="edit-menu-item-english-title-<?php echo $item_id; ?>">
            ইংরেজি টাইটেল<br />
            <input type="text" id="edit-menu-item-english-title-<?php echo $item_id; ?>" class="widefat code edit-menu-item-english-title" name="menu-item-english-title[<?php echo $item_id; ?>]" value="<?php echo esc_attr($english_title); ?>" />
        </label>
    </p>
    <?php
}

/**
 * কাস্টম ফিল্ড সেভ করার জন্য হুক
 */
add_action('wp_update_nav_menu_item', 'save_bilingual_menu_fields', 10, 3);
function save_bilingual_menu_fields($menu_id, $menu_item_db_id, $args) {
    if (isset($_REQUEST['menu-item-bengali-title'][$menu_item_db_id])) {
        update_post_meta($menu_item_db_id, '_menu_item_bengali_title', sanitize_text_field($_REQUEST['menu-item-bengali-title'][$menu_item_db_id]));
    }
    if (isset($_REQUEST['menu-item-english-title'][$menu_item_db_id])) {
        update_post_meta($menu_item_db_id, '_menu_item_english_title', sanitize_text_field($_REQUEST['menu-item-english-title'][$menu_item_db_id]));
    }
}

/**
 * কাস্টম NavWalker ক্লাস
 */
class Chittagong_Ideal_College_Nav_Walker extends Walker_Nav_Menu {
    function start_lvl(&$output, $depth = 0, $args = null) {
        if ($args->theme_location === 'mobile') {
            // মোবাইল মেনুর জন্য সাবমেনু
            $output .= '<ul class="submenu hidden flex-col space-y-2 pl-4">';
        } else {
            // ডেস্কটপ মেনুর জন্য সাবমেনু
            $output .= '<ul class="absolute left-0 mt-2 w-48 bg-college-header shadow-lg rounded-lg py-2 opacity-0 group-hover:opacity-100 transform scale-y-0 group-hover:scale-y-100 transition-all duration-300 origin-top">';
        }
    }

    function start_el(&$output, $item, $depth = 0, $args = null, $id = 0) {
        $classes = empty($item->classes) ? array() : (array) $item->classes;
        $classes[] = 'menu-item-' . $item->ID;

        if ($depth === 0 && $args->theme_location !== 'mobile') {
            $classes[] = 'relative group';
        }

        $class_names = join(' ', apply_filters('nav_menu_css_class', array_filter($classes), $item, $args, $depth));
        $class_names = $class_names ? ' class="' . esc_attr($class_names) . '"' : '';

        // লিঙ্কের অ্যাট্রিবিউট
        $atts = array();
        $atts['title'] = !empty($item->attr_title) ? $item->attr_title : '';
        $atts['target'] = !empty($item->target) ? $item->target : '';
        $atts['rel'] = !empty($item->xfn) ? $item->xfn : '';
        $atts['href'] = !empty($item->url) ? $item->url : '';

        if ($depth === 0 && $args->theme_location !== 'mobile') {
            $atts['class'] = 'text-college-text-light hover:text-college-accent transition-colors duration-300 flex items-center';
        } else {
            $atts['class'] = 'block px-4 py-3 text-college-text-light hover:bg-college-nav rounded transition-all duration-300';
        }

        $atts = apply_filters('nav_menu_link_attributes', $atts, $item, $args, $depth);

        $attributes = '';
        foreach ($atts as $attr => $value) {
            if (!empty($value)) {
                $value = ('href' === $attr) ? esc_url($value) : esc_attr($value);
                $attributes .= ' ' . $attr . '="' . $value . '"';
            }
        }

        // মেনু আইটেমের টাইটেল
        $title = apply_filters('the_title', $item->title, $item->ID);

        $item_output = $args->before;

        if ($depth === 0 && $args->theme_location === 'mobile' && in_array('menu-item-has-children', $item->classes)) {
            // মোবাইল মেনুর জন্য সাবমেনু টগল বাটন
            $item_output .= '<button class="flex items-center justify-between w-full px-4 py-3 text-college-text-light hover:bg-college-nav rounded transition-all duration-300 submenu-toggle"' . $class_names . '>';
            $item_output .= '<span>' . esc_html($title) . '</span>';
            $item_output .= '<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" data-lucide="chevron-down"><polyline points="6 9 12 15 18 9"></polyline></svg>';
            $item_output .= '</button>';
        } else {
            $item_output .= '<a' . $attributes . $class_names . '>';
            $item_output .= $args->link_before . esc_html($title);
            
            if ($depth === 0 && $args->theme_location !== 'mobile' && in_array('menu-item-has-children', $item->classes)) {
                $item_output .= '<svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" data-lucide="chevron-down"><polyline points="6 9 12 15 18 9"></polyline></svg>';
            }
            
            $item_output .= $args->link_after . '</a>';
        }

        $item_output .= $args->after;

        $output .= apply_filters('walker_nav_menu_start_el', $item_output, $item, $depth, $args);
    }

    function end_lvl(&$output, $depth = 0, $args = null) {
        $output .= '</ul>';
    }
}

// Sidebar Menu Walker for Bengali + English
class Sidebar_Menu_Walker extends Walker_Nav_Menu {
    function start_el( &$output, $item, $depth = 0, $args = [], $id = 0 ) {
        $title_parts = explode('|', $item->title); // Format: বাংলা নাম | English Name
        $bn_title = isset($title_parts[0]) ? trim($title_parts[0]) : '';
        $en_title = isset($title_parts[1]) ? trim($title_parts[1]) : '';

        $classes = empty($item->classes) ? [] : (array) $item->classes;
        $class_names = join(' ', array_filter($classes));

        $output .= '<a href="' . esc_url($item->url) . '" class="bg-college-notice text-stone-400 text-sm text-center uppercase px-3 py-2 border border-black/10 hover:bg-college-nav hover:text-college-accent transition-all duration-300 ' . esc_attr($class_names) . '">';
        if ( $bn_title ) {
            $output .= '<span class="lang-bn">' . esc_html($bn_title) . '</span>';
        }
        if ( $en_title ) {
            $output .= '<span class="lang-en">' . esc_html($en_title) . '</span>';
        }
        $output .= '</a>';
    }
}