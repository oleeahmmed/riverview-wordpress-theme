<?php
/**
 * The main template file.
 *
 * This is the most generic template file in a WordPress theme
 * and one of the two required files for a theme (the other being style.css).
 * It is used to display a page when nothing more specific matches a query.
 * E.g., it puts together the home page when no home.php file exists.
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package ChittagongIdealCollege
 */

get_header(); // header.php ফাইল লোড করে।

// থিম সেটিংস লোড করুন
$college_settings = get_option('chittagong_ideal_college_theme_settings');
?>

  <!-- Redesigned with light background and modern, emotionally engaging layout -->
  <!-- Main Content -->
  <main class="bg-background min-h-screen font-body">
    <!-- Combined Hero and Notice Section into one unified layout -->
    <div class="container mx-auto px-4 py-8">
      <div class="bg-college-header rounded-xl shadow-lg border border-college-accent overflow-hidden">
        <!-- Hero Section with Chairman and Principal -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 p-6">
          
          <!-- Chairman Section -->
          <div class="lg:col-span-2 order-2 lg:order-1">
            <div class="bg-college-notice text-college-text-light rounded-lg shadow-md border border-college-accent overflow-hidden hover:shadow-lg transition-shadow duration-300">
              <div class="h-60 w-full overflow-hidden">
                <?php
                $chairman_photo_url = isset($college_settings['chairman_photo']) ? $college_settings['chairman_photo'] : get_template_directory_uri() . '/assets/images/chairman-placeholder.jpg';
                ?>
                <img src="<?php echo esc_url($chairman_photo_url); ?>" alt="<?php esc_attr_e('Chairman', 'chittagong-ideal-college'); ?>" class="h-full w-full object-cover hover:scale-105 transition-transform duration-300">
              </div>
              <div class="p-4 bg-gradient-to-t from-college-dark/20 to-transparent">
                <h4 class="text-college-text-light font-heading font-semibold text-sm mb-2 text-center">
                  <span class="lang-bn"><?php echo isset($college_settings['chairman_name_bn']) ? esc_html($college_settings['chairman_name_bn']) : 'চেয়ারম্যান'; ?></span>
                  <span class="lang-en"><?php echo isset($college_settings['chairman_name_en']) ? esc_html($college_settings['chairman_name_en']) : 'Chairman'; ?></span>
                </h4>
                <div class="w-12 h-0.5 bg-college-accent mx-auto mb-2"></div>
                <span class="text-college-text-light opacity-80 text-xs text-center block">
                  <span class="lang-bn">সভাপতি সম্পর্কে</span>
                  <span class="lang-en">About Chairman</span>
                </span>
              </div>
            </div>
            <div class="bg-college-notice border border-college-accent rounded-lg mt-4 p-4 shadow-sm">
              <p class="text-college-text-light opacity-90 text-sm line-clamp-6 text-center leading-relaxed">
                <span class="lang-bn"><?php echo isset($college_settings['chairman_message_bn']) ? wp_kses_post($college_settings['chairman_message_bn']) : 'চেয়ারম্যানের বার্তা এখানে প্রদর্শিত হবে।'; ?></span>
                <span class="lang-en"><?php echo isset($college_settings['chairman_message_en']) ? wp_kses_post($college_settings['chairman_message_en']) : 'Chairman\'s message will be displayed here.'; ?></span>
              </p>
              <div class="text-center mt-3">
                <a href="<?php echo esc_url(get_site_url(null, '/secratary-message/')); ?>" class="inline-flex items-center text-college-accent hover:text-yellow-300 transition-colors duration-300 text-xs font-medium">
                  <span class="lang-bn">আরও পড়ুন</span>
                  <span class="lang-en">Read More</span>
                  <svg class="w-3 h-3 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                  </svg>
                </a>
              </div>
            </div>
          </div>

          <!-- Hero Carousel -->
          <div class="lg:col-span-8 order-1 lg:order-2">
            <div class="relative h-80 lg:h-96 overflow-hidden rounded-xl shadow-lg border border-college-accent">
              <div id="carousel" class="relative w-full h-full">
                <?php
                $hero_slides_query = new WP_Query(array(
                    'post_type'      => 'hero_slide',
                    'posts_per_page' => -1,
                    'orderby'        => 'menu_order',
                    'order'          => 'ASC',
                ));

                if ($hero_slides_query->have_posts()) :
                    $slide_count = 0;
                    while ($hero_slides_query->have_posts()) : $hero_slides_query->the_post();
                        $slide_image_url = get_the_post_thumbnail_url(get_the_ID(), 'full') ?: get_template_directory_uri() . '/assets/images/hero-placeholder.jpg';
                        $slide_title_bn = get_the_title();
                        $slide_title_en = get_field('slide_title_en') ?: get_the_title();
                        $slide_content_bn = get_the_content();
                        $slide_content_en = get_field('slide_content_en') ?: get_the_content();
                        $slide_link = get_field('slide_link') ?: '';
                        ?>
                        <div class="carousel-item <?php echo ($slide_count === 0) ? 'active' : ''; ?> absolute inset-0">
                            <img src="<?php echo esc_url($slide_image_url); ?>" alt="<?php echo esc_attr($slide_title_en); ?>" class="w-full h-full object-cover">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-black/20 to-transparent flex items-center justify-center">
                                <div class="text-center text-white animate-fade-in px-6">
                                    <h2 class="text-3xl lg:text-4xl font-heading font-bold mb-4 drop-shadow-lg">
                                        <span class="lang-bn"><?php echo esc_html($slide_title_bn); ?></span>
                                        <span class="lang-en"><?php echo esc_html($slide_title_en); ?></span>
                                    </h2>
                                    <p class="text-lg lg:text-xl font-body mb-6 drop-shadow-md">
                                        <span class="lang-bn"><?php echo wp_kses_post($slide_content_bn); ?></span>
                                        <span class="lang-en"><?php echo wp_kses_post($slide_content_en); ?></span>
                                    </p>
                                    <?php if ($slide_link) : ?>
                                        <a href="<?php echo esc_url($slide_link); ?>" class="inline-flex items-center bg-college-accent hover:bg-yellow-300 text-college-dark font-heading font-semibold py-3 px-8 rounded-full transition-all duration-300 transform hover:scale-105 shadow-lg">
                                            <span class="lang-bn">আরও জানুন</span>
                                            <span class="lang-en">Learn More</span>
                                            <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                            </svg>
                                        </a>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                        <?php
                        $slide_count++;
                    endwhile;
                    wp_reset_postdata();
                else :
                    ?>
                    <div class="carousel-item active absolute inset-0">
                        <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/hero-placeholder.jpg'); ?>" alt="Default Slide" class="w-full h-full object-cover">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-black/20 to-transparent flex items-center justify-center">
                            <div class="text-center text-white animate-fade-in px-6">
                                <h2 class="text-3xl lg:text-4xl font-heading font-bold mb-4 drop-shadow-lg">
                                    <span class="lang-bn">রিভারভিউ ক্যান্টনমেন্ট বোর্ড স্কুলে স্বাগতম</span>
                                    <span class="lang-en">Welcome to Riverview Cantonment Board School</span>
                                </h2>
                                <p class="text-lg lg:text-xl font-body mb-6 drop-shadow-md">
                                    <span class="lang-bn">আপনার শিক্ষাজীবনের নতুন দিগন্ত</span>
                                    <span class="lang-en">New Horizons in Your Education</span>
                                </p>
                                <button class="inline-flex items-center bg-college-accent hover:bg-yellow-300 text-college-dark font-heading font-semibold py-3 px-8 rounded-full transition-all duration-300 transform hover:scale-105 shadow-lg">
                                    <span class="lang-bn">আমাদের সম্পর্কে জানুন</span>
                                    <span class="lang-en">Learn About Us</span>
                                    <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
              </div>
              
              <!-- Carousel Controls -->
              <button id="prev-btn" class="absolute left-4 top-1/2 transform -translate-y-1/2 bg-college-notice/80 hover:bg-college-notice text-college-text-light p-3 transition-all duration-300 rounded-full shadow-lg backdrop-blur-sm">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                </svg>
              </button>
              <button id="next-btn" class="absolute right-4 top-1/2 transform -translate-y-1/2 bg-college-notice/80 hover:bg-college-notice text-college-text-light p-3 transition-all duration-300 rounded-full shadow-lg backdrop-blur-sm">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                </svg>
              </button>
              
              <!-- Carousel Indicators -->
              <div class="absolute bottom-4 left-1/2 transform -translate-x-1/2 flex space-x-2">
                <?php
                if ($hero_slides_query->have_posts()) :
                    for ($i = 0; $i < $hero_slides_query->post_count; $i++) {
                        ?>
                        <button class="carousel-indicator <?php echo ($i === 0) ? 'active' : ''; ?> w-8 h-1 bg-college-notice/60 hover:bg-college-notice transition-all duration-300 rounded-full" data-slide="<?php echo $i; ?>"></button>
                        <?php
                    }
                else :
                    ?>
                    <button class="carousel-indicator active w-8 h-1 bg-college-notice hover:bg-college-notice transition-all duration-300 rounded-full" data-slide="0"></button>
                <?php endif; ?>
              </div>
            </div>
          </div>

          <!-- Principal Section -->
          <div class="lg:col-span-2 order-3">
            <div class="bg-college-notice text-college-text-light rounded-lg shadow-md border border-college-accent overflow-hidden hover:shadow-lg transition-shadow duration-300">
              <div class="h-60 w-full overflow-hidden">
                <?php
                $principal_photo_url = isset($college_settings['principal_photo']) ? $college_settings['principal_photo'] : get_template_directory_uri() . '/assets/images/principal-placeholder.jpg';
                ?>
                <img src="<?php echo esc_url($principal_photo_url); ?>" alt="<?php esc_attr_e('Principal', 'chittagong-ideal-college'); ?>" class="h-full w-full object-cover hover:scale-105 transition-transform duration-300">
              </div>
              <div class="p-4 bg-gradient-to-t from-college-dark/20 to-transparent">
                <h4 class="text-college-text-light font-heading font-semibold text-sm mb-2 text-center">
                  <span class="lang-bn"><?php echo isset($college_settings['principal_name_bn']) ? esc_html($college_settings['principal_name_bn']) : 'প্রধান শিক্ষক'; ?></span>
                  <span class="lang-en"><?php echo isset($college_settings['principal_name_en']) ? esc_html($college_settings['principal_name_en']) : 'Principal'; ?></span>
                </h4>
                <div class="w-12 h-0.5 bg-college-accent mx-auto mb-2"></div>
                <span class="text-college-text-light opacity-80 text-xs text-center block">
                  <span class="lang-bn">প্রধান শিক্ষক সম্পর্কে</span>
                  <span class="lang-en">About Principal</span>
                </span>
              </div>
            </div>
            <div class="bg-college-notice border border-college-accent rounded-lg mt-4 p-4 shadow-sm">
              <p class="text-college-text-light opacity-90 text-sm line-clamp-6 text-center leading-relaxed">
                <span class="lang-bn"><?php echo isset($college_settings['principal_message_bn']) ? wp_kses_post($college_settings['principal_message_bn']) : 'প্রধান শিক্ষকের বার্তা এখানে প্রদর্শিত হবে।'; ?></span>
                <span class="lang-en"><?php echo isset($college_settings['principal_message_en']) ? wp_kses_post($college_settings['principal_message_en']) : 'Principal\'s message will be displayed here.'; ?></span>
              </p>
              <div class="text-center mt-3">
                <a href="<?php echo esc_url(get_site_url(null, '/principal-message/')); ?>" class="inline-flex items-center text-college-accent hover:text-yellow-300 transition-colors duration-300 text-xs font-medium">
                  <span class="lang-bn">আরও পড়ুন</span>
                  <span class="lang-en">Read More</span>
                  <svg class="w-3 h-3 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                  </svg>
                </a>
              </div>
            </div>
          </div>
        </div>

        <!-- Notice Boards Section integrated below hero -->
        <div class="border-t border-college-accent mt-6 pt-6">
          <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
            
            <!-- Left Sidebar - Academic Links -->
            <div class="lg:col-span-2">
              <div class="bg-college-notice text-college-text-light p-4 rounded-lg shadow-md border border-college-accent">
                <h4 class="font-bold text-center mb-3 text-college-text-light text-lg">
                  <span class="lang-bn">একাডেমিক লিংক সমূহ</span>
                  <span class="lang-en">Academic Links</span>
                </h4>
                <div class="flex flex-col space-y-2 text-sm">
                  <?php
                  wp_nav_menu(array(
                      'theme_location' => 'sidebar-menu-left',
                      'container'      => false,
                      'items_wrap'     => '%3$s',
                      'walker'         => new Sidebar_Menu_Walker(),
                      'fallback_cb'    => false,
                  ));
                  ?>
                </div>
              </div>
            </div>

            <!-- Middle Section - Notice Boards -->
            <div class="lg:col-span-8">
              <div class="bg-college-notice text-college-text-light rounded-lg shadow-lg p-6">
                <div class="text-center mb-8">
                  <h2 class="text-3xl font-bold text-college-text-light mb-4">
                    <span class="lang-bn">নোটিশ বোর্ড</span>
                    <span class="lang-en">Notice Board</span>
                  </h2>
                  <div class="w-24 h-1 bg-college-accent mx-auto mb-4"></div>
                  <p class="text-college-text-light opacity-80">
                    <span class="lang-bn">সর্বশেষ ঘোষণা ও তথ্য</span>
                    <span class="lang-en">Latest announcements and information</span>
                  </p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                  
                  <!-- Administrative Notice -->
                  <div class="bg-college-header border border-college-accent rounded-lg shadow-sm overflow-hidden">
                    <div class="bg-college-dark text-college-text-light p-3 text-center">
                      <h5 class="font-bold">
                        <span class="lang-bn">প্রশাসনিক নোটিশ</span>
                        <span class="lang-en">Administrative Notice</span>
                      </h5>
                    </div>
                    <div class="p-4 max-h-64 overflow-y-auto">
                      <ul class="space-y-3">
                        <?php
                        $args = array(
                            'post_type'      => 'notice',
                            'posts_per_page' => 5,
                            'paged'          => get_query_var('paged') ?: 1,
                            'tax_query'      => array(
                                array(
                                    'taxonomy' => 'notice_category',
                                    'field'    => 'slug',
                                    'terms'    => 'administrative-notice',
                                ),
                            ),
                        );
                        $notices_query = new WP_Query($args);

                        if ($notices_query->have_posts()) :
                            while ($notices_query->have_posts()) : $notices_query->the_post();
                                $english_title = get_field('notice_title_en') ?: get_the_title();
                                ?>
                                <li class="border-b border-college-accent/30 pb-3 last:border-b-0">
                                    <div class="mb-2">
                                        <span class="inline-block bg-college-accent text-college-dark px-2 py-1 text-xs rounded">
                                            <?php echo get_the_date('d.m.Y'); ?>
                                        </span>
                                    </div>
                                    <h6 class="text-sm mb-2 line-clamp-2 leading-relaxed font-medium">
                                        <a href="<?php the_permalink(); ?>" class="hover:text-college-accent transition-colors">
                                            <span class="lang-bn"><?php the_title(); ?></span>
                                            <span class="lang-en"><?php echo esc_html($english_title); ?></span>
                                        </a>
                                    </h6>
                                    <div class="text-right">
                                        <a href="<?php the_permalink(); ?>" class="text-college-accent hover:underline text-xs">
                                            <span class="lang-bn">আরও পড়ুন</span>
                                            <span class="lang-en">Read More</span>
                                        </a>
                                    </div>
                                </li>
                                <?php
                            endwhile;
                            ?>
                            <div class="text-center mt-4">
                                <?php
                                echo paginate_links(array(
                                    'total'   => $notices_query->max_num_pages,
                                    'current' => max(1, get_query_var('paged')),
                                    'prev_text' => '<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>',
                                    'next_text' => '<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>',
                                ));
                                ?>
                            </div>
                            <?php
                            wp_reset_postdata();
                        else :
                            ?>
                            <li class="text-center text-college-text-light/60 py-4">
                                <span class="lang-bn">কোনো নোটিশ পাওয়া যায়নি।</span>
                                <span class="lang-en">No notices found.</span>
                            </li>
                            <?php
                        endif;
                        ?>
                      </ul>
                    </div>
                  </div>

                  <!-- Academic Notice -->
                  <div class="bg-college-header border border-college-accent rounded-lg shadow-sm overflow-hidden">
                    <div class="bg-college-dark text-college-text-light p-3 text-center">
                      <h5 class="font-bold">
                        <span class="lang-bn">একাডেমিক নোটিশ</span>
                        <span class="lang-en">Academic Notice</span>
                      </h5>
                    </div>
                    <div class="p-4 max-h-64 overflow-y-auto">
                      <ul class="space-y-3">
                        <?php
                        $args = array(
                            'post_type'      => 'notice',
                            'posts_per_page' => 5,
                            'paged'          => get_query_var('paged') ?: 1,
                            'tax_query'      => array(
                                array(
                                    'taxonomy' => 'notice_category',
                                    'field'    => 'slug',
                                    'terms'    => 'academic-notice',
                                ),
                            ),
                        );
                        $notices_query = new WP_Query($args);

                        if ($notices_query->have_posts()) :
                            while ($notices_query->have_posts()) : $notices_query->the_post();
                                $english_title = get_field('notice_title_en') ?: get_the_title();
                                ?>
                                <li class="border-b border-college-accent/30 pb-3 last:border-b-0">
                                    <div class="mb-2">
                                        <span class="inline-block bg-college-accent text-college-dark px-2 py-1 text-xs rounded">
                                            <?php echo get_the_date('d.m.Y'); ?>
                                        </span>
                                    </div>
                                    <h6 class="text-sm mb-2 line-clamp-2 leading-relaxed font-medium">
                                        <a href="<?php the_permalink(); ?>" class="hover:text-college-accent transition-colors">
                                            <span class="lang-bn"><?php the_title(); ?></span>
                                            <span class="lang-en"><?php echo esc_html($english_title); ?></span>
                                        </a>
                                    </h6>
                                    <div class="text-right">
                                        <a href="<?php the_permalink(); ?>" class="text-college-accent hover:underline text-xs">
                                            <span class="lang-bn">আরও পড়ুন</span>
                                            <span class="lang-en">Read More</span>
                                        </a>
                                    </div>
                                </li>
                                <?php
                            endwhile;
                            ?>
                            <div class="text-center mt-4">
                                <?php
                                echo paginate_links(array(
                                    'total'   => $notices_query->max_num_pages,
                                    'current' => max(1, get_query_var('paged')),
                                    'prev_text' => '<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>',
                                    'next_text' => '<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>',
                                ));
                                ?>
                            </div>
                            <?php
                            wp_reset_postdata();
                        else :
                            ?>
                            <li class="text-center text-college-text-light/60 py-4">
                                <span class="lang-bn">কোনো নোটিশ পাওয়া যায়নি।</span>
                                <span class="lang-en">No notices found.</span>
                            </li>
                            <?php
                        endif;
                        ?>
                      </ul>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <!-- Right Sidebar - Administrative Links -->
            <div class="lg:col-span-2">
              <div class="bg-college-notice text-college-text-light p-4 rounded-lg shadow-md border border-college-accent">
                <h4 class="font-bold text-center mb-3 text-college-text-light text-lg">
                  <span class="lang-bn">প্রশাসনিক লিংক সমূহ</span>
                  <span class="lang-en">Administrative Links</span>
                </h4>
                <div class="flex flex-col space-y-2 text-sm">
                  <?php
                  wp_nav_menu(array(
                      'theme_location' => 'sidebar-menu-right',
                      'container'      => false,
                      'items_wrap'     => '%3$s',
                      'walker'         => new Sidebar_Menu_Walker(),
                      'fallback_cb'    => false,
                  ));
                  ?>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- About Institution Section -->
    <div class="bg-background py-12">
      <div class="container mx-auto px-4">
        <div class="bg-college-header rounded-2xl shadow-xl border border-college-accent p-8">
          <div class="text-center mb-12">
            <h2 class="text-4xl font-bold text-college-text-light mb-4">
              <span class="lang-bn">প্রতিষ্ঠান পরিচিতি</span>
              <span class="lang-en">About the Institution</span>
            </h2>
            <div class="w-24 h-1 bg-college-accent mx-auto mb-4"></div>
            <p class="text-college-text-light opacity-80">
              <span class="lang-bn">আমাদের বিদ্যালয়ের ইতিহাস ও পরিচয়</span>
              <span class="lang-en">History and Introduction of Our School</span>
            </p>
          </div>
          <div class="prose max-w-none text-college-text-light leading-relaxed">
            <p>
              <span class="lang-bn">
                অত্র বিদ্যালয়টি বুড়িগঙ্গা নদীর তীর ঘেষে বাংলাদেশ-চীন ১নং মৈত্রী সেতু সংলগ্ন নারিকেল গাছ শোভিত সবুজ শ্যামল পরিবেশে পোস্তগোলা সেনানিবাস, ঢাকায় অবস্থিত। ১৯ জুন ২০০১ ইং তারিখে ০.২২ একর জমির উপর শিশু শ্রেণি হতে পঞ্চম শ্রেণি পর্যন্ত মোট ০৬ টি শাখা নিয়ে বিদ্যালয়টি যাত্রা শুরু করে এবং ২০০৪ ইং সনে ৬ষ্ঠ শ্রেণি চালু করা হয়। ২০২৩-২০২৪ শিক্ষাবর্ষে ৯ম শ্রেণিতে ছাত্র-ছাত্রী ভর্তি করা হয়।
              </span>
              <span class="lang-en">
                This school is located in the lush, green environment of Postogola Cantonment, Dhaka, adjacent to the Bangladesh-China Friendship Bridge No. 1, along the banks of the Buriganga River, adorned with coconut trees. The school began its journey on 19 June 2001 on 0.22 acres of land, offering classes from Kindergarten to Class 5 with a total of 6 sections. In 2004, Class 6 was introduced. In the academic year 2023-2024, students were admitted to Class 9.
              </span>
            </p>
          </div>
          <div class="text-center mt-8">
            <a href="<?php echo esc_url(home_url('/about')); ?>" 
               class="inline-flex items-center px-6 py-3 bg-college-accent text-white font-semibold rounded-lg hover:bg-opacity-90 transition-colors duration-300">
              <span class="lang-bn">আরো জানুন</span>
              <span class="lang-en">Learn More</span>
              <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
              </svg>
            </a>
          </div>
        </div>
      </div>
    </div>

	  <!-- Mission and Objectives Section -->
<div class="bg-background py-12">
  <div class="container mx-auto px-4">
    <div class="bg-college-header rounded-2xl shadow-xl border border-college-accent p-8">
      <div class="text-center mb-12">
        <h2 class="text-4xl font-bold text-college-text-light mb-4">
          <span class="lang-bn">লক্ষ্য ও উদ্দেশ্য</span>
          <span class="lang-en">Mission and Objectives</span>
        </h2>
        <div class="w-24 h-1 bg-college-accent mx-auto mb-4"></div>
        <p class="text-college-text-light opacity-80">
          <span class="lang-bn">আমাদের শিক্ষাগত দৃষ্টিভঙ্গি ও উদ্দেশ্য</span>
          <span class="lang-en">Our Educational Vision and Goals</span>
        </p>
      </div>
      <div class="prose max-w-none text-college-text-light leading-relaxed">
        <p>
          <span class="lang-bn">
            যুগোপযোগী শিক্ষা ও সহপাঠ্যক্রমিক কার্যক্রমের মাধ্যমে শিক্ষার্থীদের শারীরিক, মানসিক ও নৈতিক গুণাবলির সুষম বিকাশ সাধন এবং প্রত্যেক শিক্ষার্থীকে বৃহত্তর কর্মজীবন ও জাতীয় জীবনের বিভিন্ন ক্ষেত্রে নেতৃত্বদানের উপযোগী সুনাগরিক হিসেবে গড়ে তোলা এ প্রতিষ্ঠানের লক্ষ্য।
          </span>
          <span class="lang-en">
            The mission of this institution is to foster the balanced development of students’ physical, mental, and moral qualities through contemporary education and co-curricular activities, and to prepare each student as a responsible citizen capable of providing leadership in various fields of professional and national life.
          </span>
        </p>
      </div>
      <div class="text-center mt-8">
        <a href="<?php echo esc_url(home_url('/about')); ?>" 
           class="inline-flex items-center px-6 py-3 bg-college-accent text-white font-semibold rounded-lg hover:bg-opacity-90 transition-colors duration-300">
          <span class="lang-bn">আরো জানুন</span>
          <span class="lang-en">Learn More</span>
          <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
          </svg>
        </a>
      </div>
    </div>
  </div>
</div>
	  
    <!-- Enhanced Gallery Section with navy theme background -->
    <div class="bg-college-notice py-12">
      <div class="container mx-auto px-4">
        <div class="bg-college-header rounded-2xl shadow-xl border border-college-accent p-8">
          <div class="text-center mb-12">
            <h2 class="text-4xl font-bold text-college-text-light mb-4">
              <span class="lang-bn">ফটো গ্যালারি</span>
              <span class="lang-en">Photo Gallery</span>
            </h2>
            <div class="w-24 h-1 bg-college-accent mx-auto mb-4"></div>
            <p class="text-college-text-light opacity-80">
              <span class="lang-bn">আমাদের বিদ্যালয়ের স্মৃতিময় মুহূর্তসমূহ</span>
              <span class="lang-en">Memorable moments from our school</span>
            </p>
          </div>

          <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <?php
            $gallery_posts = get_posts(array(
                'post_type'      => 'gallery',
                'posts_per_page' => 6,
                'post_status'    => 'publish',
            ));

            if ($gallery_posts) :
                foreach ($gallery_posts as $post) :
                    setup_postdata($post);
                    $image = get_the_post_thumbnail_url($post->ID, 'medium');
                    if ($image) :
                        ?>
                        <div class="group relative overflow-hidden rounded-xl shadow-lg hover:shadow-2xl transition-all duration-300">
                            <img src="<?php echo esc_url($image); ?>" 
                                 alt="<?php echo esc_attr(get_the_title()); ?>" 
                                 class="w-full h-64 object-cover group-hover:scale-110 transition-transform duration-300">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                                <div class="absolute bottom-4 left-4 right-4">
                                    <h3 class="text-white font-semibold text-lg"><?php echo esc_html(get_the_title()); ?></h3>
                                    <p class="text-white/80 text-sm"><?php echo esc_html(get_the_date()); ?></p>
                                </div>
                            </div>
                        </div>
                        <?php
                    endif;
                endforeach;
                wp_reset_postdata();
            else :
                ?>
                <div class="col-span-full text-center py-12">
                    <div class="text-college-text-light opacity-60">
                        <span class="lang-bn">কোনো ছবি পাওয়া যায়নি</span>
                        <span class="lang-en">No images found</span>
                    </div>
                </div>
                <?php
            endif;
            ?>
          </div>

          <div class="text-center mt-8">
            <a href="<?php echo esc_url(home_url('/gallery')); ?>" 
               class="inline-flex items-center px-6 py-3 bg-college-accent text-white font-semibold rounded-lg hover:bg-opacity-90 transition-colors duration-300">
              <span class="lang-bn">আরো দেখুন</span>
              <span class="lang-en">View More</span>
              <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
              </svg>
            </a>
          </div>
        </div>
      </div>
    </div>

    <!-- Enhanced JavaScript with improved functionality -->
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        // Carousel functionality with smooth transitions
        const carousel = document.getElementById('carousel');
        const prevBtn = document.getElementById('prev-btn');
        const nextBtn = document.getElementById('next-btn');
        const indicators = document.querySelectorAll('.carousel-indicator');
        const items = document.querySelectorAll('.carousel-item');
        let currentSlide = 0;
        let autoPlayInterval;

        if (carousel && items.length > 0) {
            function showSlide(index) {
                items.forEach((item, i) => {
                    item.classList.toggle('active', i === index);
                    item.style.opacity = i === index ? '1' : '0';
                    item.style.transform = i === index ? 'translateX(0)' : (i < index ? 'translateX(-100%)' : 'translateX(100%)');
                });
                indicators.forEach((indicator, i) => {
                    indicator.classList.toggle('active', i === index);
                    indicator.style.backgroundColor = i === index ? 'rgba(255, 255, 255, 1)' : 'rgba(255, 255, 255, 0.6)';
                });
                currentSlide = index;
            }

            function nextSlide() {
                const nextIndex = (currentSlide + 1) % items.length;
                showSlide(nextIndex);
            }

            function prevSlide() {
                const prevIndex = (currentSlide - 1 + items.length) % items.length;
                showSlide(prevIndex);
            }

            function startAutoPlay() {
                if (items.length > 1) {
                    autoPlayInterval = setInterval(nextSlide, 6000);
                }
            }

            function stopAutoPlay() {
                clearInterval(autoPlayInterval);
            }

            if (nextBtn) nextBtn.addEventListener('click', () => {
                stopAutoPlay();
                nextSlide();
                startAutoPlay();
            });

            if (prevBtn) prevBtn.addEventListener('click', () => {
                stopAutoPlay();
                prevSlide();
                startAutoPlay();
            });

            indicators.forEach((indicator, index) => {
                indicator.addEventListener('click', () => {
                    stopAutoPlay();
                    showSlide(index);
                    startAutoPlay();
                });
            });

            carousel.addEventListener('mouseenter', stopAutoPlay);
            carousel.addEventListener('mouseleave', startAutoPlay);

            startAutoPlay();
        }

        // Language switcher functionality with smooth transitions
        const languageSwitcher = document.getElementById('language-switcher');
        if (languageSwitcher) {
            languageSwitcher.addEventListener('change', function() {
                const selectedLang = this.value;
                document.querySelectorAll('.lang-bn, .lang-en').forEach(element => {
                    element.style.transition = 'opacity 0.3s ease';
                    element.style.opacity = '0';
                });
                
                setTimeout(() => {
                    document.querySelectorAll('.lang-bn, .lang-en').forEach(element => {
                        element.style.display = 'none';
                    });
                    document.querySelectorAll(`.lang-${selectedLang}`).forEach(element => {
                        element.style.display = 'inline';
                        element.style.opacity = '1';
                    });
                }, 300);
                
                localStorage.setItem('selectedLanguage', selectedLang);
            });

            const savedLang = localStorage.getItem('selectedLanguage') || 'bn';
            languageSwitcher.value = savedLang;
            languageSwitcher.dispatchEvent(new Event('change'));
        }

        // Enhanced mobile menu functionality
        const mobileMenuBtn = document.getElementById('mobile-menu-btn');
        const mobileMenu = document.getElementById('mobile-menu');
        const closeMobileMenu = document.getElementById('close-mobile-menu');
        const mobileMenuOverlay = document.getElementById('mobile-menu-overlay');

        if (mobileMenuBtn && mobileMenu) {
            mobileMenuBtn.addEventListener('click', function() {
                mobileMenu.classList.add('active');
                mobileMenuOverlay.classList.remove('hidden');
                document.body.style.overflow = 'hidden';
                mobileMenu.style.transform = 'translateX(0)';
                mobileMenu.focus();
            });

            function closeMobileMenuFunc() {
                mobileMenu.style.transform = 'translateX(-100%)';
                setTimeout(() => {
                    mobileMenu.classList.remove('active');
                    mobileMenuOverlay.classList.add('hidden');
                    document.body.style.overflow = '';
                    mobileMenuBtn.focus();
                }, 300);
            }

            if (closeMobileMenu) closeMobileMenu.addEventListener('click', closeMobileMenuFunc);
            if (mobileMenuOverlay) mobileMenuOverlay.addEventListener('click', closeMobileMenuFunc);

            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape' && mobileMenu.classList.contains('active')) {
                    closeMobileMenuFunc();
                }
            });
        }

        // Enhanced back to top button with smooth scroll
        const backToTopBtn = document.getElementById('back-to-top');
        if (backToTopBtn) {
            let scrollTimeout;
            window.addEventListener('scroll', function() {
                clearTimeout(scrollTimeout);
                scrollTimeout = setTimeout(() => {
                    if (window.pageYOffset > 300) {
                        backToTopBtn.classList.remove('opacity-0', 'invisible', 'translate-y-4');
                        backToTopBtn.classList.add('opacity-100', 'visible', 'translate-y-0');
                    } else {
                        backToTopBtn.classList.add('opacity-0', 'invisible', 'translate-y-4');
                        backToTopBtn.classList.remove('opacity-100', 'visible', 'translate-y-0');
                    }
                }, 10);
            });

            backToTopBtn.addEventListener('click', function() {
                window.scrollTo({
                    top: 0,
                    behavior: 'smooth'
                });
            });
        }

        // Smooth scrolling for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });

        // Simple lightbox for gallery images
        document.querySelectorAll('.group.relative').forEach(item => {
            item.addEventListener('click', function() {
                const imgSrc = this.querySelector('img').src;
                const title = this.querySelector('h3').textContent;
                const lightbox = document.createElement('div');
                lightbox.className = 'fixed inset-0 bg-black/80 flex items-center justify-center z-50';
                lightbox.innerHTML = `
                    <div class="relative max-w-4xl w-full">
                        <img src="${imgSrc}" alt="${title}" class="w-full h-auto rounded-lg">
                        <div class="absolute top-4 right-4 bg-white/80 p-2 rounded-full cursor-pointer">
                            <svg class="w-6 h-6 text-black" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                        </div>
                        <h3 class="text-white text-center mt-4">${title}</h3>
                    </div>
                `;
                document.body.appendChild(lightbox);
                lightbox.querySelector('.cursor-pointer').addEventListener('click', () => {
                    lightbox.remove();
                });
            });
        });

        // Add scroll animations for elements
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('animate-fade-in');
                }
            });
        }, observerOptions);

        document.querySelectorAll('.bg-card, .bg-background').forEach(el => {
            observer.observe(el);
        });
    });
    </script>

  </main>

<?php
get_footer(); // footer.php ফাইল লোড করে।
?>