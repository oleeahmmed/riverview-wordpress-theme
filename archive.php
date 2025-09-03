<?php
/**
 * Custom Post Type Archive Template
 * Displays archives for Notice, Event, Gallery, Achievement, and Vorti Biggopti post types
 * with category filtering and pagination support
 */

get_header();

// Get current post type
$post_type = get_post_type();
$post_type_object = get_post_type_object($post_type);

// Get taxonomy for current post type
$taxonomy = '';
switch($post_type) {
    case 'notice':
        $taxonomy = 'notice_category';
        break;
    case 'gallery':
        $taxonomy = 'gallery_category';
        break;
    case 'event':
    case 'achievement':
        $taxonomy = 'category'; // Default category
        break;
    case 'vorti_biggopti': // Added new post type
        $taxonomy = 'vorti_biggopti_category'; // Adjust if your taxonomy name is different
        break;
}

// Get current category filter
$current_category = get_query_var('category_name') ?: get_query_var($taxonomy);

// Get all categories for current post type
$categories = array();
if ($taxonomy) {
    $categories = get_terms(array(
        'taxonomy' => $taxonomy,
        'hide_empty' => true,
    ));
}

// Page title based on post type
$page_titles = array(
    'notice' => array(
        'bn' => 'নোটিশসমূহ',
        'en' => 'Notices'
    ),
    'event' => array(
        'bn' => 'ইভেন্টসমূহ', 
        'en' => 'Events'
    ),
    'gallery' => array(
        'bn' => 'গ্যালারি',
        'en' => 'Gallery'
    ),
    'achievement' => array(
        'bn' => 'অর্জনসমূহ',
        'en' => 'Achievements'
    ),
    'vorti_biggopti' => array( // Added titles for new post type
        'bn' => 'ভর্তি বিজ্ঞপ্তি',
        'en' => 'Admission Notices'
    )
);

$current_title = isset($page_titles[$post_type]) ? $page_titles[$post_type] : array('bn' => $post_type_object->labels->name, 'en' => $post_type_object->labels->name);
?>

<main class="min-h-screen bg-gradient-to-br from-slate-50 to-stone-100 py-8">
    <div class="container mx-auto px-4 max-w-7xl">
        
        <!-- Page Header -->
        <div class="text-center mb-6">
     
            
            <h1 class="text-4xl md:text-5xl font-bold text-college-text-dark mb-4">
                <span class="lang-bn"><?php echo esc_html($current_title['bn']); ?></span>
                <span class="lang-en"><?php echo esc_html($current_title['en']); ?></span>
            </h1>
            
            <div class="w-24 h-1 bg-gradient-to-r from-college-accent to-college-accent-dark mx-auto rounded-full"></div>
        </div>

        <!-- Category Filter -->
        <?php if (!empty($categories)): ?>
        <div class="bg-white rounded-2xl shadow-lg p-6 mb-8 border border-stone-200">
            <div class="flex flex-wrap items-center justify-center gap-3">
                <span class="text-college-text-dark font-semibold mr-4">
                    <span class="lang-bn">ক্যাটাগরি:</span>
                    <span class="lang-en">Categories:</span>
                </span>
                
                <!-- All Categories Button -->
                <a href="<?php echo get_post_type_archive_link($post_type); ?>" 
                   class="px-6 py-2 rounded-full text-sm font-medium transition-all duration-300 <?php echo empty($current_category) ? 'bg-college-accent text-white shadow-lg' : 'bg-stone-100 text-college-text-dark hover:bg-college-accent hover:text-white'; ?>">
                    <span class="lang-bn">সকল</span>
                    <span class="lang-en">All</span>
                </a>
                
                <?php foreach ($categories as $category): ?>
                <a href="<?php echo get_term_link($category); ?>" 
                   class="px-6 py-2 rounded-full text-sm font-medium transition-all duration-300 <?php echo ($current_category === $category->slug) ? 'bg-college-accent text-white shadow-lg' : 'bg-stone-100 text-college-text-dark hover:bg-college-accent hover:text-white'; ?>">
                    <?php echo esc_html($category->name); ?>
                </a>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>

        <!-- Posts Grid -->
        <?php if (have_posts()): ?>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 mb-12">
            <?php while (have_posts()): the_post();
                // Get Bangla title and description (default WordPress fields)
                $bengali_title = get_the_title();
                $bengali_description = get_the_excerpt();
                // Get English title and description (from ACF fields, fallback to Bangla)
                $english_title = $bengali_title;
                $english_description = $bengali_description;
                if ($post_type === 'notice') {
                    $english_title = get_field('notice_title_en') ?: $bengali_title;
                    $english_description = get_field('notice_content_en') ?: $bengali_description;
                } elseif ($post_type === 'event') {
                    $english_title = get_field('event-title-en') ?: $bengali_title;
                    $english_description = get_field('event-description-en') ?: $bengali_description;
                } elseif ($post_type === 'achievement') {
                    $english_title = get_field('achievements-title-en') ?: $bengali_title;
                    $english_description = get_field('achievements-description-en') ?: $bengali_description;
                } elseif ($post_type === 'vorti_biggopti') { // Added handling for new post type
                    $english_title = get_field('vorti-biggopti-title-en') ?: $bengali_title;
                    $english_description = get_field('vorti-biggopti-description-en') ?: $bengali_description;
                }
                // Get post date
                $post_date = get_the_date('U'); // Get timestamp for formatting
                // Format date for Bangla (e.g., ২৬ আগস্ট ২০২৫)
                $bengali_date = date_i18n('j F Y', $post_date);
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
                $bengali_digits = array('0' => '০', '1' => '১', '2' => '২', '3' => '৩', '4' => '৪', '5' => '৫', '6' => '৬', '7' => '৭', '8' => '৮', '9' => '৯');
                $bengali_date = strtr($bengali_date, $bengali_digits);
                // Format date for English (e.g., 26 August 2025)
                $english_date = date_i18n('j F Y', $post_date);
                // Date badge components
                $bengali_day = date_i18n('d', $post_date);
                $bengali_day = strtr($bengali_day, $bengali_digits);
                $bengali_month_year = date_i18n('M Y', $post_date);
                $bengali_month_year = str_replace(
                    array_keys($bengali_months),
                    array_values($bengali_months),
                    $bengali_month_year
                );
                $bengali_month_year = strtr($bengali_month_year, $bengali_digits);
                $english_day = date_i18n('d', $post_date);
                $english_month_year = date_i18n('M Y', $post_date);
            ?>
            <article class="bg-white rounded-2xl shadow-lg overflow-hidden border border-stone-200 hover:shadow-2xl hover:-translate-y-2 transition-all duration-500 group">
                
                <!-- Featured Image -->
                <?php if (has_post_thumbnail()): ?>
                <div class="relative overflow-hidden h-64">
                    <?php the_post_thumbnail('large', array(
                        'class' => 'w-full h-full object-cover group-hover:scale-110 transition-transform duration-700',
                        'loading' => 'lazy'
                    )); ?>
                    
                    <!-- Date Badge -->
                    <div class="absolute top-4 right-4 bg-white/90 backdrop-blur-sm rounded-lg px-3 py-2 text-center shadow-lg">
                        <div class="text-college-accent font-bold text-lg leading-none">
                            <span class="lang-bn"><?php echo esc_html($bengali_day); ?></span>
                            <span class="lang-en"><?php echo esc_html($english_day); ?></span>
                        </div>
                        <div class="text-college-text-dark text-xs font-medium">
                            <span class="lang-bn"><?php echo esc_html($bengali_month_year); ?></span>
                            <span class="lang-en"><?php echo esc_html($english_month_year); ?></span>
                        </div>
                    </div>

                    <!-- Category Button for Notice, Gallery, and Vorti Biggopti -->
                    <?php if ($post_type === 'gallery' || $post_type === 'notice' || $post_type === 'vorti_biggopti'): ?> <!-- Added vorti_biggopti -->
                    <?php 
                    $terms = get_the_terms(get_the_ID(), $taxonomy);
                    if ($terms && !is_wp_error($terms)): 
                    ?>
                    <div class="absolute bottom-4 left-4">
                        <a href="<?php echo esc_url(get_term_link($terms[0])); ?>" 
                           class="inline-block px-3 py-1 bg-white/90 backdrop-blur-sm text-college-accent text-xs font-medium rounded-lg shadow-lg hover:bg-college-accent hover:text-white transition-all duration-300">
                            <?php echo esc_html($terms[0]->name); ?>
                        </a>
                    </div>
                    <?php endif; ?>
                    <?php endif; ?>
                </div>
                <?php endif; ?>
                
                <!-- Content -->
                <div class="p-6">
                    <h2 class="text-xl font-bold text-college-text-dark mb-3 line-clamp-2 group-hover:text-college-accent transition-colors duration-300">
                        <a href="<?php the_permalink(); ?>" class="hover:underline">
                            <span class="lang-bn"><?php echo esc_html($bengali_title); ?></span>
                            <span class="lang-en"><?php echo esc_html($english_title); ?></span>
                        </a>
                    </h2>
                    
                    <?php if (has_excerpt() || $english_description): ?>
                    <p class="text-stone-600 text-sm mb-4 line-clamp-3">
                        <span class="lang-bn"><?php echo wp_trim_words($bengali_description, 20); ?></span>
                        <span class="lang-en"><?php echo wp_trim_words($english_description, 20); ?></span>
                    </p>
                    <?php endif; ?>
                    
                    <!-- Meta Information -->
                    <div class="flex items-center justify-between text-xs text-stone-500 mb-4">
                        <span class="flex items-center">
                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                            </svg>
                            <span class="lang-bn"><?php echo esc_html($bengali_date); ?></span>
                            <span class="lang-en"><?php echo esc_html($english_date); ?></span>
                        </span>
                    </div>
                    
                    <!-- Read More Button -->
                    <a href="<?php the_permalink(); ?>" 
                       class="inline-flex items-center px-4 py-2 bg-gradient-to-r from-college-accent to-college-accent-dark text-white text-sm font-semibold rounded-lg hover:shadow-lg hover:scale-105 transition-all duration-300">
                        <span class="lang-bn">বিস্তারিত</span>
                        <span class="lang-en">Read More</span>
                        <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                        </svg>
                    </a>
                </div>
            </article>
            <?php endwhile; ?>
        </div>

        <!-- Pagination -->
        <div class="flex justify-center">
            <?php
            $pagination = paginate_links(array(
                'prev_text' => '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>',
                'next_text' => '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>',
                'type' => 'array',
                'mid_size' => 2,
                'end_size' => 1,
            ));
            
            if ($pagination):
            ?>
            <nav class="flex items-center space-x-2" aria-label="Pagination">
                <?php foreach ($pagination as $page): ?>
                <div class="pagination-item">
                    <?php 
                    // Add classes to pagination links
                    $page = str_replace('page-numbers', 'px-4 py-2 text-sm font-medium rounded-lg transition-all duration-300', $page);
                    $page = str_replace('current', 'bg-college-accent text-white shadow-lg', $page);
                    $page = str_replace('class="px-4 py-2 text-sm font-medium rounded-lg transition-all duration-300"', 'class="px-4 py-2 text-sm font-medium rounded-lg transition-all duration-300 bg-white text-college-text-dark border border-stone-200 hover:bg-college-accent hover:text-white hover:border-college-accent"', $page);
                    echo $page;
                    ?>
                </div>
                <?php endforeach; ?>
            </nav>
            <?php endif; ?>
        </div>

        <?php else: ?>
        <!-- No Posts Found -->
        <div class="text-center py-16">
            <div class="inline-flex items-center justify-center w-24 h-24 bg-stone-100 rounded-full mb-6">
                <svg class="w-12 h-12 text-stone-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 12h6m-6-4h6m2 5.291A7.962 7.962 0 0112 15c-2.34 0-4.29-1.009-5.824-2.562M15 6.306a7.962 7.962 0 00-6 0m6 0V5a2 2 0 00-2-2H9a2 2 0 00-2 2v1.306m8 0V19a2 2 0 01-2 2H9a2 2 0 01-2-2V6.306"></path>
                </svg>
            </div>
            <h2 class="text-2xl font-bold text-college-text-dark mb-4">
                <span class="lang-bn">কোনো পোস্ট পাওয়া যায়নি</span>
                <span class="lang-en">No Posts Found</span>
            </h2>
            <p class="text-stone-600 mb-8">
                <span class="lang-bn">এই ক্যাটাগরিতে এখনো কোনো কন্টেন্ট যোগ করা হয়নি।</span>
                <span class="lang-en">No content has been added to this category yet.</span>
            </p>
            <a href="<?php echo home_url(); ?>" 
               class="inline-flex items-center px-6 py-3 bg-college-accent text-white font-semibold rounded-lg hover:bg-college-accent-dark transition-colors duration-300">
                <span class="lang-bn">হোমে ফিরুন</span>
                <span class="lang-en">Back to Home</span>
            </a>
        </div>
        <?php endif; ?>
        
    </div>
</main>

<?php get_footer(); ?>