<?php
/**
 * ডাউনলোড আর্কাইভ টেমপ্লেট
 *
 * @package ChittagongIdealCollege
 */

get_header(); ?>

<main class="min-h-screen bg-gradient-to-br from-slate-50 to-stone-100 py-8">
    <div class="container mx-auto px-4">
        <!-- Page Header Section -->
        <div class="text-center mb-12">
            <div class="inline-flex items-center justify-center w-20 h-20 bg-gradient-to-r from-purple-600 to-pink-600 rounded-full mb-6 shadow-lg">
                <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                </svg>
            </div>
            <h1 class="text-4xl md:text-5xl font-bold text-college-text-dark mb-4">
                <span class="lang-bn">ডাউনলোডসমূহ</span>
                <span class="lang-en">Downloads</span>
            </h1>
            <p class="text-lg text-gray-600 max-w-2xl mx-auto">
                <span class="lang-bn">প্রয়োজনীয় ফাইল এবং ডকুমেন্ট ডাউনলোড করুন</span>
                <span class="lang-en">Download necessary files and documents</span>
            </p>
        </div>

        <!-- Category Filter Section -->
        <?php
        $categories = get_terms(array(
            'taxonomy' => 'download_category',
            'hide_empty' => true,
        ));
        if (!empty($categories) && !is_wp_error($categories)): ?>
        <div class="flex flex-wrap justify-center gap-3 mb-8">
            <a href="<?php echo get_post_type_archive_link('download'); ?>" 
               class="filter-btn px-6 py-3 bg-white text-gray-700 rounded-full border-2 border-gray-200 hover:border-purple-500 hover:text-purple-600 transition-all duration-300 shadow-sm hover:shadow-md <?php echo !is_tax() ? 'active bg-purple-600 text-white border-purple-600' : ''; ?>">
                <span class="lang-bn">সকল</span>
                <span class="lang-en">All</span>
            </a>
            <?php foreach ($categories as $category): ?>
            <a href="<?php echo get_term_link($category); ?>" 
               class="filter-btn px-6 py-3 bg-white text-gray-700 rounded-full border-2 border-gray-200 hover:border-purple-500 hover:text-purple-600 transition-all duration-300 shadow-sm hover:shadow-md <?php echo is_tax('download_category', $category->term_id) ? 'active bg-purple-600 text-white border-purple-600' : ''; ?>">
                <?php echo esc_html($category->name); ?>
            </a>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>

        <!-- Downloads Grid -->
        <?php if (have_posts()): ?>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <?php while (have_posts()): the_post(); 
                $download_url = get_post_meta(get_the_ID(), '_download_url', true);
                $categories = get_the_terms(get_the_ID(), 'download_category');
            ?>
            <article class="group bg-white rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-500 transform hover:-translate-y-2 overflow-hidden border border-gray-100">
                <?php if (has_post_thumbnail()): ?>
                <div class="relative overflow-hidden h-48">
                    <?php the_post_thumbnail('medium', array('class' => 'w-full h-full object-cover group-hover:scale-110 transition-transform duration-500')); ?>
                    <div class="absolute inset-0 bg-gradient-to-t from-black/50 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                </div>
                <?php endif; ?>
                
                <div class="p-6">
                    <?php if ($categories && !is_wp_error($categories)): ?>
                    <div class="flex flex-wrap gap-2 mb-3">
                        <?php foreach ($categories as $category): ?>
                        <span class="px-3 py-1 bg-purple-100 text-purple-800 text-xs font-medium rounded-full">
                            <?php echo esc_html($category->name); ?>
                        </span>
                        <?php endforeach; ?>
                    </div>
                    <?php endif; ?>
                    
                    <h2 class="text-xl font-bold text-gray-900 mb-3 group-hover:text-purple-600 transition-colors duration-300">
                        <a href="<?php the_permalink(); ?>" class="hover:underline">
                            <?php the_title(); ?>
                        </a>
                    </h2>
                    
                    <?php if (has_excerpt()): ?>
                    <p class="text-gray-600 mb-4 line-clamp-3">
                        <?php the_excerpt(); ?>
                    </p>
                    <?php endif; ?>
                    
                    <div class="flex items-center justify-between pt-4 border-t border-gray-100">
                        <div class="flex items-center text-sm text-gray-500">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                            </svg>
                            <?php echo get_the_date(); ?>
                        </div>
                        
                        <?php if ($download_url): ?>
                        <a href="<?php echo esc_url($download_url); ?>" 
                           class="inline-flex items-center px-4 py-2 bg-gradient-to-r from-purple-600 to-pink-600 text-white text-sm font-medium rounded-lg hover:from-purple-700 hover:to-pink-700 transition-all duration-300 shadow-md hover:shadow-lg transform hover:scale-105"
                           target="_blank" rel="noopener">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                            </svg>
                            <span class="lang-bn">ডাউনলোড</span>
                            <span class="lang-en">Download</span>
                        </a>
                        <?php endif; ?>
                    </div>
                </div>
            </article>
            <?php endwhile; ?>
        </div>

        <!-- Pagination -->
        <div class="mt-12 flex justify-center">
            <?php
            echo paginate_links(array(
                'prev_text' => '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>',
                'next_text' => '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>',
                'type' => 'list',
                'class' => 'pagination flex items-center space-x-2'
            ));
            ?>
        </div>
        
        <?php else: ?>
        <div class="text-center py-16">
            <div class="inline-flex items-center justify-center w-20 h-20 bg-gray-100 rounded-full mb-6">
                <svg class="w-10 h-10 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                </svg>
            </div>
            <h3 class="text-2xl font-bold text-gray-900 mb-4">
                <span class="lang-bn">কোনো ডাউনলোড পাওয়া যায়নি</span>
                <span class="lang-en">No Downloads Found</span>
            </h3>
            <p class="text-gray-600">
                <span class="lang-bn">এই মুহূর্তে কোনো ডাউনলোড উপলব্ধ নেই।</span>
                <span class="lang-en">No downloads are currently available.</span>
            </p>
        </div>
        <?php endif; ?>
    </div>
</main>

<?php get_footer(); ?>
