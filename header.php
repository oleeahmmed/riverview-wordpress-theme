<?php
/**
 * The header for our theme
 *
 * This is the template that displays all of the <head> section and everything up until <div id="content">
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package ChittagongIdealCollege
 */

// থিম সেটিংস থেকে ডেটা আনুন
$college_settings = get_option('chittagong_ideal_college_theme_settings');

// ডিফল্ট মান সেট করুন যদি সেটিংস না থাকে
$school_name_bn = isset($college_settings['school_name_bn']) ? $college_settings['school_name_bn'] : 'চট্টগ্রাম আদর্শ কলেজ';
$school_name_en = isset($college_settings['school_name_en']) ? $college_settings['school_name_en'] : 'Chittagong Ideal College';
$school_logo_url = isset($college_settings['school_logo']) ? $college_settings['school_logo'] : '/placeholder.svg?height=100&width=100';
$school_phone_bn = isset($college_settings['school_phone_bn']) ? $college_settings['school_phone_bn'] : '০১৩০৯-১৩৯১৬২';
$school_phone_en = isset($college_settings['school_phone_en']) ? preg_replace('/[^0-9+]/', '', $college_settings['school_phone_en']) : '+8801309139162';
$school_email = isset($college_settings['school_email']) ? $college_settings['school_email'] : 'info@chittagongideal.edu.bd';
$school_slogan_bn = isset($college_settings['school_slogan_bn']) ? $college_settings['school_slogan_bn'] : 'শিক্ষায় উৎকর্ষতা ২০০১ সাল থেকে';
$school_slogan_en = isset($college_settings['school_slogan_en']) ? $college_settings['school_slogan_en'] : 'Excellence in Education Since 2001';
$school_address_bn = isset($college_settings['school_address_bn']) ? $college_settings['school_address_bn'] : 'নাসিরাবাদ, চট্টগ্রাম';
$school_address_en = isset($college_settings['school_address_en']) ? $college_settings['school_address_en'] : 'Nasirabad, Chittagong';
$google_map_embed_url = isset($college_settings['google_map_embed_url']) ? $college_settings['google_map_embed_url'] : 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3689.8479073370143!2d91.79731831495508!3d22.35736998530684!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x30acd8a64dafa8c3%3A0x5045a6fd3d3a3b2a!2sChittagong!5e0!3m2!1sen!2sbd!4v1627555377579!5m2!1sen!2sbd';

// অর্জনসমূহ পোস্ট টাইপ থেকে লোড করুন
$achievements = [];
$achievements_query = new WP_Query(array(
    'post_type' => 'achievement',
    'posts_per_page' => 3,
    'order' => 'ASC'
));

if ($achievements_query->have_posts()) {
    while ($achievements_query->have_posts()) {
        $achievements_query->the_post();
        $achievement_image = get_the_post_thumbnail_url(get_the_ID(), 'thumbnail');
        $achievement_text_bn = get_the_title();
        $achievement_text_en = get_field('achievement_text_en') ?: get_the_title();
        
        if (empty($achievement_image)) {
            $achievement_image = '/placeholder.svg?height=80&width=80';
        }
        
        $achievements[] = [
            'image' => $achievement_image,
            'text_bn' => $achievement_text_bn,
            'text_en' => $achievement_text_en,
        ];
    }
    wp_reset_postdata();
}
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo( 'charset' ); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?php wp_title( '|', true, 'right' ); bloginfo( 'name' ); ?></title>
  <?php wp_head(); ?>
</head>
<body id="protectedContent" <?php body_class( 'font-bengali bg-stone-400 text-black scroll-smooth' ); ?>>
  <!-- Top Bar -->
  <section class="bg-college-dark text-college-text-light py-2 text-sm">
    <div class="container mx-auto px-4 flex justify-between items-center">
      <div class="hidden md:flex items-center space-x-4">
        <div class="flex items-center space-x-2">
          <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" data-lucide="phone">
            <path d="M22 16.92v3.06a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07 19.5 19.5 0 01-6-6A19.79 19.79 0 012 3.18 2 2 0 014.1 1h3.06A2 2 0 019.2 3.18c.2.38.31.84.31 1.31 0 .48-.1.94-.31 1.32l-1.17 2.14a1 1 0 00.16 1.07 10.5 10.5 0 004.57 4.57 1 1 0 001.07.16l2.14-1.17c.38-.2.84-.31 1.32-.31.48 0 .94.1 1.31.31A2 2 0 0122 16.92z"></path>
          </svg>
          <span class="lang-bn"><?php echo esc_html($school_phone_bn); ?></span>
          <span class="lang-en"><?php echo esc_html($school_phone_en); ?></span>
        </div>
        <div class="flex items-center space-x-2">
          <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" data-lucide="mail">
            <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path>
            <polyline points="22,6 12,13 2,6"></polyline>
          </svg>
          <span><?php echo esc_html($school_email); ?></span>
        </div>
      </div>
      <div class="flex items-center space-x-2">
        <div class="relative inline-block text-left">
          <select id="language-switcher" class="bg-transparent text-white border border-white rounded-md p-1 cursor-pointer text-sm">
            <option value="bn" class="bg-gray-800 text-white">বাংলা</option>
            <option value="en" class="bg-gray-800 text-white">English</option>
          </select>
        </div>
      </div>
    </div>
  </section>


  <!-- Non-Sticky Header -->
  <header class="bg-college-header border-b-4 border-college-accent shadow-md">
    <div class="container mx-auto px-4 py-4 md:py-6">
      <!-- Mobile View: Logo, Site Title, and Menu Button -->
      <div class="flex items-center justify-between md:hidden">
        <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="flex items-center space-x-4">
          <img src="<?php echo esc_url($school_logo_url); ?>" alt="<?php echo esc_attr($school_name_en); ?>" class="h-16 w-16 object-contain rounded-full border-2 border-college-accent shadow-md">
          <div>
            <h1 class="text-college-text-light text-xl font-bold lang-bn"><?php echo esc_html($school_name_bn); ?></h1>
            <h1 class="text-college-text-light text-xl font-bold lang-en"><?php echo esc_html($school_name_en); ?></h1>
          </div>
        </a>
        <button id="mobile-menu-btn" class="text-college-text-light hover:text-college-accent transition-colors duration-300">
          <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" data-lucide="menu">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
          </svg>
        </button>
      </div>

      <!-- Desktop View: Full Header -->
      <div class="hidden md:flex flex-col lg:flex-row items-center justify-between gap-8">
        <div class="flex flex-col lg:flex-row items-center lg:items-start space-y-6 lg:space-y-0 lg:space-x-8 text-center lg:text-left">
          <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="flex flex-col lg:flex-row items-center lg:items-start">
            <div class="relative">
              <img src="<?php echo esc_url($school_logo_url); ?>" alt="<?php echo esc_attr($school_name_en); ?>" class="h-24 md:h-32 lg:h-40 w-auto object-contain rounded-full border-4 border-college-accent shadow-xl bg-white p-2 hover:scale-105 transition-transform duration-300">
              <div class="absolute -top-2 -right-2 bg-college-accent rounded-full p-2 shadow-lg">
                <svg class="w-6 h-6 text-college-header" fill="currentColor" viewBox="0 0 24 24">
                  <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                </svg>
              </div>
            </div>
            <div class="lg:ml-8 mt-4 lg:mt-0">
				
				
              <h1 class="text-college-text-light text-3xl md:text-4xl lg:text-5xl xl:text-6xl font-bold leading-tight drop-shadow-2xl lang-bn">
                <?php echo esc_html($school_name_bn); ?>
              </h1>
				
				
              <h1 class="text-college-text-light text-3xl md:text-4xl lg:text-5xl xl:text-6xl font-bold leading-tight drop-shadow-2xl lang-en">
                <?php echo esc_html($school_name_en); ?>
              </h1>
              <div class="mt-4 bg-college-accent rounded-lg px-6 py-3 inline-block shadow-xl">
                <p class="text-college-header text-lg md:text-xl lg:text-2xl font-bold lang-bn">
                  <?php echo esc_html($school_slogan_bn); ?>
                </p>
                <p class="text-college-header text-lg md:text-xl lg:text-2xl font-bold lang-en">
                  <?php echo esc_html($school_slogan_en); ?>
                </p>
              </div>
              <div class="mt-4 flex flex-col sm:flex-row gap-4 text-college-text-light">
                <div class="flex items-center justify-center lg:justify-start">
                  <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                  </svg>
                  <span class="text-sm md:text-base font-medium">
                    <span class="lang-bn">পোস্তগোলা সেনানিবাস, ঢাকা-১২০৪</span>
                    <span class="lang-en">Postgola Senanibas, Dhaka-1204</span>
                  </span>
                </div>
                <div class="flex items-center justify-center lg:justify-start">
                  <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                  </svg>
                  <span class="text-sm md:text-base font-medium">
                    <span class="lang-bn">প্রতিষ্ঠিত ২০০১</span>
                    <span class="lang-en">Established 2001</span>
                  </span>
                </div>
              </div>
            </div>
          </a>
        </div>
        <div class="hidden xl:flex items-center space-x-8">
            <?php foreach ($achievements as $achievement) : ?>
                <div class="text-center animate-float bg-white/10 backdrop-blur-sm rounded-2xl p-6 border-2 border-college-accent shadow-xl hover:bg-white/20 transition-all duration-300">
                    <img src="<?php echo esc_url($achievement['image']); ?>" class="h-16 w-16 mx-auto mb-4 rounded-full border-4 border-college-accent shadow-xl bg-white p-1 object-contain" alt="<?php echo esc_attr($achievement['text_en']); ?>">
                    <p class="text-college-accent text-sm font-bold lang-bn"><?php echo esc_html($achievement['text_bn']); ?></p>
                    <p class="text-college-accent text-sm font-bold lang-en"><?php echo esc_html($achievement['text_en']); ?></p>
                </div>
            <?php endforeach; ?>
        </div>
        <button id="mobile-menu-btn" class="hidden md:block lg:hidden text-college-text-light hover:text-college-accent transition-colors duration-300 bg-white/10 p-3 rounded-full border-2 border-college-accent">
          <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24" data-lucide="menu">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
          </svg>
        </button>
      </div>
    </div>
  </header>

  <!-- Sticky Navigation -->
  <nav class="bg-college-nav border-t border-college-accent sticky top-0 z-50">
    <div class="container mx-auto px-4">
      <?php
      // ডাইনামিক মেনু লোড করুন
      if (has_nav_menu('primary')) {
          wp_nav_menu(array(
              'theme_location' => 'primary',
              'container' => false,
              'menu_class' => 'hidden lg:flex items-center space-x-1',
              'walker' => new Bilingual_Walker_Nav_Menu(),
              'fallback_cb' => false
          ));
      } else {
          // ফলব্যাক মেনু যদি কোনো মেনু সেট না থাকে
          echo '<ul class="hidden lg:flex items-center space-x-1">';
          echo '<li><a href="' . esc_url(home_url('/')) . '" class="block px-4 py-3 text-college-text-light hover:bg-college-nav-hover hover:text-college-accent transition-all duration-300">';
          echo '<span class="lang-bn">হোম</span>';
          echo '<span class="lang-en">Home</span>';
          echo '</a></li>';
          echo '</ul>';
      }
      ?>
    </div>
  </nav>

  <!-- Mobile Menu -->
  <nav id="mobile-menu" class="mobile-menu fixed top-0 left-0 w-80 h-full bg-college-header z-50 lg:hidden overflow-y-auto">
    <div class="p-4">
      <div class="flex justify-between items-center mb-6">
        <h3 class="text-college-text-light text-lg font-semibold">
          <span class="lang-bn">মেনু</span>
          <span class="lang-en">Menu</span>
        </h3>
        <button id="close-mobile-menu" class="text-college-text-light hover:text-college-accent transition-colors duration-300">
          <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" data-lucide="x">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
          </svg>
        </button>
      </div>
      
      <?php
      // মোবাইল মেনু লোড করুন
      if (has_nav_menu('mobile')) {
          wp_nav_menu(array(
              'theme_location' => 'mobile',
              'container' => false,
              'menu_class' => 'space-y-2',
              'walker' => new Bilingual_Mobile_Walker_Nav_Menu(),
              'fallback_cb' => false
          ));
      } elseif (has_nav_menu('primary')) {
          // প্রাইমারি মেনু ব্যবহার করুন যদি মোবাইল মেনু না থাকে
          wp_nav_menu(array(
              'theme_location' => 'primary',
              'container' => false,
              'menu_class' => 'space-y-2',
              'walker' => new Bilingual_Mobile_Walker_Nav_Menu(),
              'fallback_cb' => false
          ));
      } else {
          // ফলব্যাক মেনু
          echo '<ul class="space-y-2">';
          echo '<li><a href="' . esc_url(home_url('/')) . '" class="block px-4 py-3 text-college-text-light hover:bg-college-nav rounded transition-all duration-300">';
          echo '<span class="lang-bn">হোম</span>';
          echo '<span class="lang-en">Home</span>';
          echo '</a></li>';
          echo '</ul>';
      }
      ?>
    </div>
  </nav>

  <!-- Mobile Menu Overlay -->
  <div id="mobile-menu-overlay" class="fixed inset-0 bg-black bg-opacity-50 z-40 hidden lg:hidden"></div>

  <!-- Marquee Notice -->
  <div class="bg-college-marquee border-b-2 border-college-accent py-2">
    <div class="container mx-auto px-4">
      <div class="flex items-center">
        <span class="bg-college-accent text-college-header px-3 py-1 rounded text-sm font-semibold mr-4 flex items-center">
          <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" data-lucide="megaphone">
            <path d="M18 11a3 3 0 00-3 3v2a3 3 0 003 3h1a3 3 0 003-3v-2a3 3 0 00-3-3h-1zM4 11a3 3 0 00-3 3v2a3 3 0 003 3h1a3 3 0 003-3v-2a3 3 0 00-3-3H4zM12 2v20M12 12h9.5M12 12H2.5"></path>
          </svg>
          <span class="lang-bn">নোটিশ</span>
          <span class="lang-en">Notice</span>
        </span>
        <div class="flex-1 overflow-hidden">
          <div class="animate-marquee whitespace-nowrap text-college-marquee-text text-sm font-medium">
            <?php
            // নোটিশ পোস্ট টাইপ থেকে নোটিশ লোড করুন
            $marquee_args = array(
                'post_type'      => 'notice',
                'posts_per_page' => 5, // ৫টি নোটিশ দেখাবে
                'orderby'        => 'date',
                'order'          => 'DESC',
            );
            $marquee_notices_query = new WP_Query($marquee_args);
            $marquee_content_bn = '';
            $marquee_content_en = '';

            if ($marquee_notices_query->have_posts()) :
                while ($marquee_notices_query->have_posts()) : $marquee_notices_query->the_post();
                    $english_title = get_field('notice_title_en') ?: get_the_title(); // ACF ফিল্ড থেকে ইংরেজি টাইটেল বা ডিফল্ট
                    $bengali_title = get_the_title(); // ডিফল্ট বাংলা টাইটেল

                    $marquee_content_bn .= esc_html($bengali_title) . ' **** ';
                    $marquee_content_en .= esc_html($english_title) . ' **** ';
                endwhile;
                wp_reset_postdata();
            else :
                $marquee_content_bn = 'কোনো নোটিশ পাওয়া যায়নি। **** ';
                $marquee_content_en = 'No notices found. **** ';
            endif;
            ?>
            <span class="lang-bn"><?php echo esc_html($marquee_content_bn); ?></span>
            <span class="lang-en"><?php echo esc_html($marquee_content_en); ?></span>
          </div>
        </div>
      </div>
    </div>
  </div>