<?php
/**
 * The template for displaying 404 pages (not found)
 *
 * @link https://codex.wordpress.org/Creating_an_Error_404_Page
 *
 * @package ChittagongIdealCollege
 */

get_header();
?>

<main id="primary" class="site-main bg-college-content py-8">
    <div class="container mx-auto px-4 text-center">
        <div class="bg-white rounded-lg shadow-xl p-8 text-college-text-dark">
            <h1 class="text-6xl font-bold text-college-header mb-4">404</h1>
            <p class="text-xl mb-6">
                <span class="lang-bn">দুঃখিত, এই পৃষ্ঠাটি খুঁজে পাওয়া যায়নি।</span>
                <span class="lang-en">Oops! That page can&rsquo;t be found.</span>
            </p>
            <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="inline-block bg-college-accent hover:bg-college-accent-dark text-college-header font-semibold px-6 py-3 rounded transition-colors duration-300">
                <span class="lang-bn">হোমপেজে ফিরে যান</span>
                <span class="lang-en">Go to Homepage</span>
            </a>
        </div>
    </div>
</main><!-- #main -->

<?php
get_footer();
