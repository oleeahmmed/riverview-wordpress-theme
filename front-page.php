<?php
/**
 * The front page template file
 *
 * This is the most generic template file in a WordPress theme
 * and one of the two required files for a theme (the other being style.css).
 * It is used to display a page when nothing more specific matches a query.
 *
 * @package ChittagongIdealCollege
 */

get_header();

// Get theme settings
$college_settings = get_option('chittagong_ideal_college_theme_settings');

// School information
$school_name_bn = isset($college_settings['school_name_bn']) ? $college_settings['school_name_bn'] : 'রিভারভিউ ক্যান্টনমেন্ট বোর্ড স্কুল';
$school_name_en = isset($college_settings['school_name_en']) ? $college_settings['school_name_en'] : 'Riverview Cantonment Board School';
$institution_intro_bn = isset($college_settings['institution_intro_bn']) ? $college_settings['institution_intro_bn'] : '';
$institution_intro_en = isset($college_settings['institution_intro_en']) ? $college_settings['institution_intro_en'] : '';

// Principal and Chairman information
$principal_name_bn = isset($college_settings['principal_name_bn']) ? $college_settings['principal_name_bn'] : 'জনাব রবীন্দ্রনাথ দাস';
$principal_name_en = isset($college_settings['principal_name_en']) ? $college_settings['principal_name_en'] : 'Mr. Rabindranath Das';
$principal_photo = isset($college_settings['principal_photo']) ? $college_settings['principal_photo'] : '/placeholder.svg?height=300&width=300';
$principal_message_bn = isset($college_settings['principal_message_bn']) ? $college_settings['principal_message_bn'] : '';
$principal_message_en = isset($college_settings['principal_message_en']) ? $college_settings['principal_message_en'] : '';

$chairman_name_bn = isset($college_settings['chairman_name_bn']) ? $college_settings['chairman_name_bn'] : 'লেফটেন্যান্ট কর্নেল রেহগীর আল শহীদ';
$chairman_name_en = isset($college_settings['chairman_name_en']) ? $college_settings['chairman_name_en'] : 'Lt. Colonel Rehgir Al Shahid';
$chairman_photo = isset($college_settings['chairman_photo']) ? $college_settings['chairman_photo'] : '/placeholder.svg?height=300&width=300';
$chairman_message_bn = isset($college_settings['chairman_message_bn']) ? $college_settings['chairman_message_bn'] : '';
$chairman_message_en = isset($college_settings['chairman_message_en']) ? $college_settings['chairman_message_en'] : '';
?>

<main id="main" class="site-main">

<!-- Hero Slider Section -->
<section class="relative h-64 md:h-80 lg:h-96 overflow-hidden bg-college-header">
  <div class="hero-slider relative w-full h-full">
    <?php
    // Get hero slides
    $hero_slides = new WP_Query(array(
        'post_type' => 'hero_slide',
        'posts_per_page' => 5,
        'orderby' => 'menu_order',
        'order' => 'ASC'
    ));

    if ($hero_slides->have_posts()) :
        $slide_count = 0;
        while ($hero_slides->have_posts()) : $hero_slides->the_post();
            $slide_image = get_the_post_thumbnail_url(get_the_ID(), 'full');
            if (!$slide_image) {
                $slide_image = '/placeholder.svg?height=400&width=800';
            }
            $slide_count++;
    ?>
    <div class="carousel-item absolute inset-0 <?php echo $slide_count === 1 ? 'active' : ''; ?>">
      <div class="relative w-full h-full">
        <img src="<?php echo esc_url($slide_image); ?>" alt="<?php the_title(); ?>" class="w-full h-full object-cover">
        <div class="absolute inset-0 bg-black bg-opacity-40"></div>
        <div class="absolute inset-0 flex items-center justify-center">
          <div class="text-center text-white px-2 max-w-2xl">
            <h2 class="text-xl md:text-2xl lg:text-3xl font-bold mb-2 animate-fade-in">
              <span class="lang-bn"><?php the_title(); ?></span>
              <span class="lang-en"><?php echo get_field('slide_title_en') ?: get_the_title(); ?></span>
            </h2>
            <?php if (get_the_content()) : ?>
            <p class="text-sm md:text-base mb-3 animate-slide-up">
              <span class="lang-bn"><?php echo wp_trim_words(get_the_content(), 15); ?></span>
              <span class="lang-en"><?php echo wp_trim_words(get_field('slide_content_en') ?: get_the_content(), 15); ?></span>
            </p>
            <?php endif; ?>
          </div>
        </div>
      </div>
    </div>
    <?php
        endwhile;
        wp_reset_postdata();
    else :
    ?>
    <!-- Default slide if no slides are found -->
    <div class="carousel-item absolute inset-0 active">
      <div class="relative w-full h-full">
        <img src="/placeholder.svg?height=400&width=800" alt="School Campus" class="w-full h-full object-cover">
        <div class="absolute inset-0 bg-black bg-opacity-40"></div>
        <div class="absolute inset-0 flex items-center justify-center">
          <div class="text-center text-white px-2 max-w-2xl">
            <h2 class="text-xl md:text-2xl lg:text-3xl font-bold mb-2 animate-fade-in">
              <span class="lang-bn">স্বাগতম <?php echo esc_html($school_name_bn); ?></span>
              <span class="lang-en">Welcome to <?php echo esc_html($school_name_en); ?></span>
            </h2>
            <p class="text-sm md:text-base mb-3 animate-slide-up">
              <span class="lang-bn">শিক্ষায় উৎকর্ষতা ও মানবিক মূল্যবোধের বিকাশে আমাদের অঙ্গীকার</span>
              <span class="lang-en">Committed to Excellence in Education and Human Values</span>
            </p>
          </div>
        </div>
      </div>
    </div>
    <?php endif; ?>
  </div>

  <!-- Slider Navigation -->
  <div class="absolute bottom-2 left-1/2 transform -translate-x-1/2 flex space-x-1">
    <?php for ($i = 1; $i <= max(1, $slide_count); $i++) : ?>
    <button class="slider-dot w-2 h-2 rounded-full bg-white bg-opacity-50 hover:bg-opacity-75 transition-all duration-300 <?php echo $i === 1 ? 'bg-opacity-75' : ''; ?>" data-slide="<?php echo $i; ?>"></button>
    <?php endfor; ?>
  </div>

  <!-- Slider Arrows -->
  <button class="slider-prev absolute left-2 top-1/2 transform -translate-y-1/2 bg-black bg-opacity-20 hover:bg-opacity-40 text-white p-1 rounded-full transition-all duration-300">
    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" data-lucide="chevron-left">
      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
    </svg>
  </button>
  <button class="slider-next absolute right-2 top-1/2 transform -translate-y-1/2 bg-black bg-opacity-20 hover:bg-opacity-40 text-white p-1 rounded-full transition-all duration-300">
    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" data-lucide="chevron-right">
      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
    </svg>
  </button>
</section>

  <!-- Main Content Container -->
  <div class="container mx-auto px-4 py-8">
    <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
      
      <!-- Main Content Area -->
      <div class="lg:col-span-3 space-y-8">
        
        <!-- About School Section -->
        <?php if (!empty($institution_intro_bn) || !empty($institution_intro_en)) : ?>
        <section class="bg-white rounded-lg shadow-lg p-6 border-l-4 border-college-accent">
          <h2 class="text-2xl font-bold mb-4 text-college-header flex items-center">
            <svg class="w-6 h-6 mr-2 text-college-accent" fill="none" stroke="currentColor" viewBox="0 0 24 24" data-lucide="school">
              <path d="M14 22v-4a2 2 0 00-2-2h-4a2 2 0 00-2 2v4"></path>
              <path d="M14 22v-4a2 2 0 012-2h4a2 2 0 012 2v4"></path>
              <path d="M4 13h16l-7-7-9 7z"></path>
            </svg>
            <span class="lang-bn">প্রতিষ্ঠান পরিচিতি</span>
            <span class="lang-en">About Our Institution</span>
          </h2>
          <div class="prose max-w-none text-gray-700">
            <span class="lang-bn"><?php echo wp_kses_post(nl2br($institution_intro_bn)); ?></span>
            <span class="lang-en"><?php echo wp_kses_post(nl2br($institution_intro_en)); ?></span>
          </div>
        </section>
        <?php endif; ?>

<!-- Principal and Chairman Messages -->
<!-- Principal and Chairman Messages -->
<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
  
  <!-- Principal Message -->
  <?php if (!empty($principal_message_bn) || !empty($principal_message_en)) : ?>
  <section class="relative bg-gradient-to-br from-indigo-50 to-indigo-200 rounded-xl shadow-md p-4 overflow-hidden transition-all duration-300 hover:shadow-lg hover:-translate-y-1 flex flex-col items-center justify-center h-full">
    <div class="relative z-10 text-center mb-4 flex-1 flex flex-col items-center justify-center">
      <div class="relative overflow-hidden rounded-lg border-2 border-indigo-400/70 shadow-sm p-2 bg-white mx-auto">
        <img src="<?php echo esc_url($principal_photo); ?>" alt="<?php echo esc_attr($principal_name_en); ?>" class="w-40 h-48 md:w-44 md:h-52 object-contain transform transition-transform duration-300 hover:scale-105">
        <div class="absolute inset-0 bg-gradient-to-t from-indigo-900/20 to-transparent"></div>
      </div>
      <h3 class="text-xl font-bold text-indigo-900 mb-1 mt-3">
        <span class="lang-bn"><?php echo esc_html($principal_name_bn); ?></span>
        <span class="lang-en"><?php echo esc_html($principal_name_en); ?></span>
      </h3>
      <p class="text-indigo-700 text-sm font-medium">
        <span class="lang-bn">প্রধান শিক্ষক</span>
        <span class="lang-en">Head Teacher</span>
      </p>
    </div>
    <div class="text-gray-800 text-sm leading-relaxed line-clamp-3 text-center px-2">
      <span class="lang-bn"><?php echo wp_kses_post(wp_trim_words($principal_message_bn, 30)); ?></span>
      <span class="lang-en"><?php echo wp_kses_post(wp_trim_words($principal_message_en, 30)); ?></span>
    </div>
    <div class="mt-4 text-center">
      <a href="<?php echo esc_url(get_site_url(null, '/principal-message/')); ?>" class="inline-flex items-center px-4 py-1.5 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 font-medium text-xs transition-all duration-300 shadow-sm hover:shadow-md">
        <span class="lang-bn">সম্পূর্ণ বার্তা পড়ুন</span>
        <span class="lang-en">Read Full Message</span>
        <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" data-lucide="arrow-right">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14m-7-7l7 7-7 7"></path>
        </svg>
      </a>
    </div>
  </section>
  <?php endif; ?>

  <!-- Chairman Message -->
  <?php if (!empty($chairman_message_bn) || !empty($chairman_message_en)) : ?>
  <section class="relative bg-gradient-to-br from-teal-50 to-teal-200 rounded-xl shadow-md p-4 overflow-hidden transition-all duration-300 hover:shadow-lg hover:-translate-y-1 flex flex-col items-center justify-center h-full">
    <div class="relative z-10 text-center mb-4 flex-1 flex flex-col items-center justify-center">
      <div class="relative overflow-hidden rounded-lg border-2 border-teal-400/70 shadow-sm p-2 bg-white mx-auto">
        <img src="<?php echo esc_url($chairman_photo); ?>" alt="<?php echo esc_attr($chairman_name_en); ?>" class="w-40 h-48 md:w-44 md:h-52 object-contain transform transition-transform duration-300 hover:scale-105">
        <div class="absolute inset-0 bg-gradient-to-t from-teal-900/20 to-transparent"></div>
      </div>
      <h3 class="text-xl font-bold text-teal-900 mb-1 mt-3">
        <span class="lang-bn"><?php echo esc_html($chairman_name_bn); ?></span>
        <span class="lang-en"><?php echo esc_html($chairman_name_en); ?></span>
      </h3>
      <p class="text-teal-700 text-sm font-medium">
        <span class="lang-bn">সভাপতি</span>
        <span class="lang-en">Chairman</span>
      </p>
    </div>
    <div class="text-gray-800 text-sm leading-relaxed line-clamp-3 text-center px-2">
      <span class="lang-bn"><?php echo wp_kses_post(wp_trim_words($chairman_message_bn, 30)); ?></span>
      <span class="lang-en"><?php echo wp_kses_post(wp_trim_words($chairman_message_en, 30)); ?></span>
    </div>
    <div class="mt-4 text-center">
      <a href="<?php echo esc_url(get_site_url(null, '/secretary-message/')); ?>" class="inline-flex items-center px-4 py-1.5 bg-teal-600 text-white rounded-lg hover:bg-teal-700 font-medium text-xs transition-all duration-300 shadow-sm hover:shadow-md">
        <span class="lang-bn">সম্পূর্ণ বার্তা পড়ুন</span>
        <span class="lang-en">Read Full Message</span>
        <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" data-lucide="arrow-right">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14m-7-7l7 7-7 7"></path>
        </svg>
      </a>
    </div>
  </section>
  <?php endif; ?>
</div>

        <!-- Photo Gallery Section -->
        <section class="bg-white rounded-lg shadow-lg p-6">
          <div class="flex items-center justify-between mb-6">
            <h2 class="text-2xl font-bold text-college-header flex items-center">
              <svg class="w-6 h-6 mr-2 text-college-accent" fill="none" stroke="currentColor" viewBox="0 0 24 24" data-lucide="images">
                <path d="M18 22H4a2 2 0 01-2-2V6"></path>
                <path d="M22 13v2a2 2 0 01-2 2h-4l-3-3-3 3H6a2 2 0 01-2-2V4a2 2 0 012-2h12a2 2 0 012 2v9z"></path>
                <circle cx="12" cy="8" r="2"></circle>
              </svg>
              <span class="lang-bn">ফটো গ্যালারি</span>
              <span class="lang-en">Photo Gallery</span>
            </h2>
            <a href="<?php echo esc_url(get_post_type_archive_link('gallery')); ?>" class="text-college-accent hover:text-college-accent-dark font-medium text-sm transition-colors duration-300">
              <span class="lang-bn">সব দেখুন</span>
              <span class="lang-en">View All</span>
            </a>
          </div>
          
          <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
            <?php
            $gallery_query = new WP_Query(array(
                'post_type' => 'gallery',
                'posts_per_page' => 8,
                'orderby' => 'date',
                'order' => 'DESC'
            ));

            if ($gallery_query->have_posts()) :
                while ($gallery_query->have_posts()) : $gallery_query->the_post();
                    $gallery_image = get_the_post_thumbnail_url(get_the_ID(), 'medium');
                    if (!$gallery_image) {
                        $gallery_image = '/placeholder.svg?height=200&width=200';
                    }
            ?>
            <div class="group relative overflow-hidden rounded-lg aspect-square bg-gray-200">
              <img src="<?php echo esc_url($gallery_image); ?>" alt="<?php the_title(); ?>" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-300">
              <div class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-40 transition-all duration-300 flex items-center justify-center">
                <div class="text-white text-center opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                  <h4 class="font-medium text-sm"><?php the_title(); ?></h4>
                </div>
              </div>
            </div>
            <?php
                endwhile;
                wp_reset_postdata();
            else :
            ?>
            <div class="col-span-full text-center py-8 text-gray-500">
              <span class="lang-bn">কোনো ছবি পাওয়া যায়নি</span>
              <span class="lang-en">No images found</span>
            </div>
            <?php endif; ?>
          </div>
        </section>

        <!-- Latest Events Section -->
<section class="bg-white rounded-lg shadow-lg p-6">
  <div class="flex items-center justify-between mb-6">
    <h2 class="text-2xl font-bold text-college-header flex items-center">
      <svg class="w-6 h-6 mr-2 text-college-accent" fill="none" stroke="currentColor" viewBox="0 0 24 24" data-lucide="calendar">
        <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
        <line x1="16" y1="2" x2="16" y2="6"></line>
        <line x1="8" y1="2" x2="8" y2="6"></line>
        <line x1="3" y1="10" x2="21" y2="10"></line>
      </svg>
      <span class="lang-bn">সাম্প্রতিক ইভেন্ট</span>
      <span class="lang-en">Recent Events</span>
    </h2>
    <a href="<?php echo esc_url(get_post_type_archive_link('event')); ?>" class="text-college-accent hover:text-college-accent-dark font-medium text-sm transition-colors duration-300">
      <span class="lang-bn">সব দেখুন</span>
      <span class="lang-en">View All</span>
    </a>
  </div>
  
  <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    <?php
    $events_query = new WP_Query(array(
        'post_type' => 'event',
        'posts_per_page' => 4,
        'orderby' => 'date',
        'order' => 'DESC'
    ));

    if ($events_query->have_posts()) :
        while ($events_query->have_posts()) : $events_query->the_post();
            $event_image = get_the_post_thumbnail_url(get_the_ID(), 'medium');
            if (!$event_image) {
                $event_image = '/placeholder.svg?height=200&width=300';
            }
            // Get Bangla title and description (default WordPress fields)
            $bengali_title = get_the_title();
            $bengali_description = get_the_excerpt();
            // Get English title and description (from ACF fields, fallback to Bangla)
            $english_title = get_field('event-title-en') ?: $bengali_title;
            $english_description = get_field('event-description-en') ?: $bengali_description;
            // Get post date
            $post_date = get_the_date('U'); // Get timestamp for formatting
            // Format date for Bangla (e.g., ২৬ আগস্ট ২০২৫)
            $bengali_date = date_i18n('j F Y', $post_date);
            // Replace English month names with Bangla equivalents
            $bengali_months = array(
                'January' => 'জানুয়ারি',
                'February' => 'ফেব্রুয়ারি',
                'March' => 'মার্চ',
                'April' => 'এপ্রিল',
                'May' => 'মে',
                'June' => 'জুন',
                'July' => 'জুলাই',
                'August' => 'আগস্ট',
                'September' => 'সেপ্টেম্বর',
                'October' => 'অক্টোবর',
                'November' => 'নভেম্বর',
                'December' => 'ডিসেম্বর'
            );
            $bengali_date = str_replace(
                array_keys($bengali_months),
                array_values($bengali_months),
                $bengali_date
            );
            // Convert English digits to Bangla digits
            $bengali_digits = array('0' => '০', '1' => '১', '2' => '২', '3' => '৩', '4' => '৪', '5' => '৫', '6' => '৬', '7' => '৭', '8' => '৮', '9' => '৯');
            $bengali_date = strtr($bengali_date, $bengali_digits);
            // Format date for English (e.g., 26 August 2025)
            $english_date = date_i18n('j F Y', $post_date);
    ?>
    <article class="flex bg-gray-50 rounded-lg overflow-hidden hover:shadow-md transition-shadow duration-300">
      <div class="w-24 h-24 flex-shrink-0">
        <img src="<?php echo esc_url($event_image); ?>" alt="<?php echo esc_attr($bengali_title); ?>" class="w-full h-full object-cover">
      </div>
      <div class="flex-1 p-4">
        <h3 class="font-semibold text-gray-800 mb-2 line-clamp-2">
          <a href="<?php the_permalink(); ?>" class="hover:text-college-accent transition-colors duration-300">
            <span class="lang-bn"><?php echo esc_html($bengali_title); ?></span>
            <span class="lang-en"><?php echo esc_html($english_title); ?></span>
          </a>
        </h3>
        <p class="text-gray-600 text-sm line-clamp-2">
          <span class="lang-bn"><?php echo wp_trim_words($bengali_description, 15); ?></span>
          <span class="lang-en"><?php echo wp_trim_words($english_description, 15); ?></span>
        </p>
        <div class="mt-2 text-xs text-gray-500">
          <span class="lang-bn"><?php echo esc_html($bengali_date); ?></span>
          <span class="lang-en"><?php echo esc_html($english_date); ?></span>
        </div>
      </div>
    </article>
    <?php
        endwhile;
        wp_reset_postdata();
    else :
    ?>
    <div class="col-span-full text-center py-8 text-gray-500">
      <span class="lang-bn">কোনো ইভেন্ট পাওয়া যায়নি</span>
      <span class="lang-en">No events found</span>
    </div>
    <?php endif; ?>
  </div>
</section>
      </div>

      <!-- Sidebar -->
      <div class="lg:col-span-1 space-y-6">
        
<!-- Notice Board -->
<!-- Notice Board -->
<section class="bg-college-notice rounded-lg shadow-lg overflow-hidden">
  <div class="bg-college-notice-dark px-4 py-3 border-b border-college-accent">
    <h3 class="text-lg font-bold text-college-text-light flex items-center">
      <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" data-lucide="megaphone">
        <path d="M18 11a3 3 0 00-3 3v2a3 3 0 003 3h1a3 3 0 003-3v-2a3 3 0 00-3-3h-1zM4 11a3 3 0 00-3 3v2a3 3 0 003 3h1a3 3 0 003-3v-2a3 3 0 00-3-3H4zM12 2v20M12 12h9.5M12 12H2.5"></path>
      </svg>
      <span class="lang-bn">নোটিশ বোর্ড</span>
      <span class="lang-en">Notice Board</span>
    </h3>
  </div>
  <div class="p-4 max-h-96 overflow-y-auto">
    <?php
    $notices_query = new WP_Query(array(
        'post_type' => 'notice',
        'posts_per_page' => 10,
        'orderby' => 'date',
        'order' => 'DESC'
    ));

    if ($notices_query->have_posts()) :
        while ($notices_query->have_posts()) : $notices_query->the_post();
            // Get Bangla title and content (default WordPress fields)
            $bengali_title = get_the_title();
            $bengali_content = get_the_content();
            // Get English title and content (from ACF fields, fallback to Bangla)
            $english_title = get_field('notice_title_en') ?: $bengali_title;
            $english_content = get_field('notice_content_en') ?: $bengali_content;
            // Get post date
            $post_date = get_the_date('U'); // Get timestamp for formatting
            // Format date for Bangla (e.g., ২৬ আগস্ট ২০২৫)
            $bengali_date = date_i18n('j F Y', $post_date);
            // Replace English month names with Bangla equivalents
            $bengali_months = array(
                'January' => 'জানুয়ারি',
                'February' => 'ফেব্রুয়ারি',
                'March' => 'মার্চ',
                'April' => 'এপ্রিল',
                'May' => 'মে',
                'June' => 'জুন',
                'July' => 'জুলাই',
                'August' => 'আগস্ট',
                'September' => 'সেপ্টেম্বর',
                'October' => 'অক্টোবর',
                'November' => 'নভেম্বর',
                'December' => 'ডিসেম্বর'
            );
            $bengali_date = str_replace(
                array_keys($bengali_months),
                array_values($bengali_months),
                $bengali_date
            );
            // Convert English digits to Bangla digits
            $bengali_digits = array('0' => '০', '1' => '১', '2' => '২', '3' => '৩', '4' => '৪', '5' => '৫', '6' => '৬', '7' => '৭', '8' => '৮', '9' => '৯');
            $bengali_date = strtr($bengali_date, $bengali_digits);
            // Format date for English (e.g., 26 August 2025)
            $english_date = date_i18n('j F Y', $post_date);
    ?>
    <article class="mb-4 pb-4 border-b border-gray-300 last:border-b-0">
      <h4 class="font-medium text-college-text-light mb-2 hover:text-college-accent transition-colors duration-300">
        <a href="<?php the_permalink(); ?>" class="line-clamp-2">
          <span class="lang-bn"><?php echo esc_html($bengali_title); ?></span>
          <span class="lang-en"><?php echo esc_html($english_title); ?></span>
        </a>
      </h4>
      <div class="text-xs text-stone-400 mb-2">
        <span class="lang-bn"><?php echo esc_html($bengali_date); ?></span>
        <span class="lang-en"><?php echo esc_html($english_date); ?></span>
      </div>
      <?php if ($bengali_content || $english_content) : ?>
      <div class="text-sm text-stone-300 line-clamp-3">
        <span class="lang-bn"><?php echo wp_trim_words($bengali_content, 20); ?></span>
        <span class="lang-en"><?php echo wp_trim_words($english_content, 20); ?></span>
      </div>
      <?php endif; ?>
    </article>
    <?php
        endwhile;
        wp_reset_postdata();
    else :
    ?>
    <p class="text-stone-400 text-center py-4">
      <span class="lang-bn">কোনো নোটিশ পাওয়া যায়নি</span>
      <span class="lang-en">No notices found</span>
    </p>
    <?php endif; ?>
  </div>
  <div class="bg-college-notice-dark px-4 py-2 text-center">
    <a href="<?php echo esc_url(get_post_type_archive_link('notice')); ?>" class="text-college-accent hover:text-college-text-light font-medium text-sm transition-colors duration-300">
      <span class="lang-bn">সকল নোটিশ দেখুন</span>
      <span class="lang-en">View All Notices</span>
    </a>
  </div>
</section>

        <!-- Quick Links -->
        <section class="bg-white rounded-lg shadow-lg p-4">
          <h3 class="text-lg font-bold text-college-header mb-4 flex items-center">
            <svg class="w-5 h-5 mr-2 text-college-accent" fill="none" stroke="currentColor" viewBox="0 0 24 24" data-lucide="link">
              <path d="M10 13a5 5 0 007.54.54l3-3a5 5 0 00-7.07-7.07L9.54 2.46c-.92.92-1.38 2.18-1.38 3.44s.46 2.52 1.38 3.44"></path>
              <path d="M14 11a5 5 0 00-7.54-.54l-3 3a5 5 0 007.07 7.07l1.71-1.71c.92-.92 1.38-2.18 1.38-3.44s-.46-2.52-1.38-3.44"></path>
            </svg>
            <span class="lang-bn">দ্রুত লিংক</span>
            <span class="lang-en">Quick Links</span>
          </h3>
          <div class="space-y-2">
            <a href="<?php echo esc_url(get_site_url(null, '/teachers/')); ?>" class="block bg-college-accent hover:bg-college-accent-dark text-white px-3 py-2 rounded text-sm font-medium transition-colors duration-300">
              <span class="lang-bn">শিক্ষক-কর্মচারী</span>
              <span class="lang-en">Teachers & Staff</span>
            </a>
            <a href="<?php echo esc_url(get_site_url(null, '/management-committee/')); ?>" class="block bg-college-notice hover:bg-college-notice-dark text-white px-3 py-2 rounded text-sm font-medium transition-colors duration-300">
              <span class="lang-bn">পরিচালনা কমিটি</span>
              <span class="lang-en">Management Committee</span>
            </a>
            <a href="<?php echo esc_url(get_post_type_archive_link('gallery')); ?>" class="block bg-blue-600 hover:bg-blue-700 text-white px-3 py-2 rounded text-sm font-medium transition-colors duration-300">
              <span class="lang-bn">ফটো গ্যালারি</span>
              <span class="lang-en">Photo Gallery</span>
            </a>
            <a href="<?php echo esc_url(get_site_url(null, '/admission/')); ?>" class="block bg-orange-600 hover:bg-orange-700 text-white px-3 py-2 rounded text-sm font-medium transition-colors duration-300">
              <span class="lang-bn">ভর্তি তথ্য</span>
              <span class="lang-en">Admission Info</span>
            </a>
            <a href="<?php echo esc_url(get_site_url(null, '/contact/')); ?>" class="block bg-purple-600 hover:bg-purple-700 text-white px-3 py-2 rounded text-sm font-medium transition-colors duration-300">
              <span class="lang-bn">যোগাযোগ</span>
              <span class="lang-en">Contact Us</span>
            </a>
          </div>
        </section>

<section class="bg-gradient-to-br from-yellow-50 to-orange-50 rounded-lg shadow-lg p-4 border border-yellow-200">
  <h3 class="text-lg font-bold text-orange-800 mb-4 flex items-center">
    <svg class="w-5 h-5 mr-2 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" data-lucide="award">
      <circle cx="12" cy="8" r="7"></circle>
      <polyline points="8.21 13.89 7 23 12 20 17 23 15.79 13.88"></polyline>
    </svg>
    <span class="lang-bn">অর্জনসমূহ</span>
    <span class="lang-en">Achievements</span>
  </h3>
  <div class="space-y-3">
    <?php
    $achievements_query = new WP_Query(array(
        'post_type' => 'achievement',
        'posts_per_page' => 3,
        'orderby' => 'date',
        'order' => 'DESC'
    ));

    if ($achievements_query->have_posts()) :
        while ($achievements_query->have_posts()) : $achievements_query->the_post();
            $achievement_image = get_the_post_thumbnail_url(get_the_ID(), 'thumbnail');
            if (!$achievement_image) {
                $achievement_image = '/placeholder.svg?height=60&width=60';
            }
            // Get Bangla title and description (default WordPress fields)
            $bengali_title = get_the_title();
            $bengali_description = get_the_excerpt();
            // Get English title and description (from ACF fields, fallback to Bangla)
            $english_title = get_field('achievements-title-en') ?: $bengali_title;
            $english_description = get_field('achievements-description-en') ?: $bengali_description;
            // Get post date
            $post_date = get_the_date('U'); // Get timestamp for formatting
            // Format date for Bangla (e.g., ২৬ আগস্ট ২০২৫)
            $bengali_date = date_i18n('j F Y', $post_date);
            // Replace English month names with Bangla equivalents
            $bengali_months = array(
                'January' => 'জানুয়ারি',
                'February' => 'ফেব্রুয়ারি',
                'March' => 'মার্চ',
                'April' => 'এপ্রিল',
                'May' => 'মে',
                'June' => 'জুন',
                'July' => 'জুলাই',
                'August' => 'আগস্ট',
                'September' => 'সেপ্টেম্বর',
                'October' => 'অক্টোবর',
                'November' => 'নভেম্বর',
                'December' => 'ডিসেম্বর'
            );
            $bengali_date = str_replace(
                array_keys($bengali_months),
                array_values($bengali_months),
                $bengali_date
            );
            // Convert English digits to Bangla digits
            $bengali_digits = array('0' => '০', '1' => '১', '2' => '২', '3' => '৩', '4' => '৪', '5' => '৫', '6' => '৬', '7' => '৭', '8' => '৮', '9' => '৯');
            $bengali_date = strtr($bengali_date, $bengali_digits);
            // Format date for English (e.g., 26 August 2025)
            $english_date = date_i18n('j F Y', $post_date);
    ?>
    <div class="flex items-center space-x-3 bg-white p-3 rounded-lg border border-yellow-200">
      <img src="<?php echo esc_url($achievement_image); ?>" alt="<?php echo esc_attr($bengali_title); ?>" class="w-12 h-12 rounded-full object-cover border-2 border-yellow-300">
      <div class="flex-1">
        <h4 class="font-medium text-orange-800 text-sm line-clamp-2">
          <a href="<?php the_permalink(); ?>" class="hover:text-orange-600 transition-colors duration-300">
            <span class="lang-bn"><?php echo esc_html($bengali_title); ?></span>
            <span class="lang-en"><?php echo esc_html($english_title); ?></span>
          </a>
        </h4>
        <p class="text-xs text-orange-600 mt-1 line-clamp-2">
          <span class="lang-bn"><?php echo wp_trim_words($bengali_description, 15); ?></span>
          <span class="lang-en"><?php echo wp_trim_words($english_description, 15); ?></span>
        </p>
        <p class="text-xs text-orange-600 mt-1">
          <span class="lang-bn"><?php echo esc_html($bengali_date); ?></span>
          <span class="lang-en"><?php echo esc_html($english_date); ?></span>
        </p>
      </div>
    </div>
    <?php
        endwhile;
        wp_reset_postdata();
    else :
    ?>
    <p class="text-orange-600 text-center py-4 text-sm">
      <span class="lang-bn">কোনো অর্জন পাওয়া যায়নি</span>
      <span class="lang-en">No achievements found</span>
    </p>
    <?php endif; ?>
  </div>
</section>
      </div>
    </div>
  </div>
</main>

<script>
// Hero Slider Functionality
document.addEventListener('DOMContentLoaded', function() {
    const slides = document.querySelectorAll('.carousel-item');
    const dots = document.querySelectorAll('.slider-dot');
    const prevBtn = document.querySelector('.slider-prev');
    const nextBtn = document.querySelector('.slider-next');
    let currentSlide = 0;
    const totalSlides = slides.length;

    function showSlide(index) {
        slides.forEach((slide, i) => {
            slide.classList.remove('active');
            if (i === index) {
                slide.classList.add('active');
            }
        });
        
        dots.forEach((dot, i) => {
            dot.classList.toggle('bg-opacity-100', i === index);
            dot.classList.toggle('bg-opacity-50', i !== index);
        });
    }

    function nextSlide() {
        currentSlide = (currentSlide + 1) % totalSlides;
        showSlide(currentSlide);
    }

    function prevSlide() {
        currentSlide = (currentSlide - 1 + totalSlides) % totalSlides;
        showSlide(currentSlide);
    }

    // Event listeners
    if (nextBtn) nextBtn.addEventListener('click', nextSlide);
    if (prevBtn) prevBtn.addEventListener('click', prevSlide);

    dots.forEach((dot, index) => {
        dot.addEventListener('click', () => {
            currentSlide = index;
            showSlide(currentSlide);
        });
    });

    // Auto-play slider
    if (totalSlides > 1) {
        setInterval(nextSlide, 5000);
    }
});
</script>

<?php
get_footer();
?>
