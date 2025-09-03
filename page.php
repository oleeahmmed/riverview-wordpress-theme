<?php
/**
 * The template for displaying all pages
 *
 * This is the template that displays all pages by default.
 * Please note that this is the WordPress construct of pages
 * and that other 'pages' on your WordPress site may use a
 * different template.
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package ChittagongIdealCollege
 */

get_header(); // header.php ফাইল লোড করে।
?>

<!-- main এরিয়াকে সম্পূর্ণ সাদা এবং পরিষ্কার করা হয়েছে -->
<main id="primary" class="site-main bg-white ">
    <div class="container mx-auto ">
        <?php
        // WordPress লুপ শুরু
        while ( have_posts() ) :
            the_post();

            // ACF ফিল্ড থেকে ইংরেজি টাইটেল এবং কন্টেন্ট আনুন। যদি ACF ফিল্ড না থাকে, ডিফল্ট বাংলা কন্টেন্ট ব্যবহার করুন।
            $english_title = get_field( 'page_title_en' );
            $english_content = get_field( 'page_content_en' );
            ?>
            <!-- article থেকে বর্ডার ক্লাসগুলো সরিয়ে দেওয়া হয়েছে -->
            <article id="post-<?php the_ID(); ?>" <?php post_class( 'bg-white rounded-lg shadow-xl text-college-text-dark' ); ?>>
                <header class="page-header mb-6">
                    <h1 class="entry-title text-3xl font-bold font-inter text-college-primary-dark">
                        <!-- বাংলা টাইটেল (ডিফল্ট) -->
<!--                         <span class="lang-bn"><?php the_title(); ?></span> -->
                        <!-- ইংরেজি টাইটেল -->
<!--                         <span class="lang-en hidden"><?php echo esc_html( $english_title ? $english_title : get_the_title() ); ?></span> -->
                    </h1>
                </header><!-- .page-header -->

                <div class="entry-content prose max-w-none text-college-text-dark font-poppins">
                    <!-- কন্টেন্ট প্রদর্শন -->
                    <div class="lang-bn">
                        <?php the_content(); // বাংলা কন্টেন্ট দেখাবে ?>
                    </div>
                    <div class="lang-en hidden">
                        <?php echo wp_kses_post( $english_content ? $english_content : get_the_content() ); // ইংরেজি কন্টেন্ট দেখাবে (ACF ফিল্ড বা ডিফল্ট) ?>
                    </div>
                    <?php

                    wp_link_pages(
                        array(
                            'before' => '<div class="page-links">' . esc_html__( 'Pages:', 'chittagong-ideal-college' ),
                            'after'  => '</div>',
                        )
                    );
                    ?>
                </div><!-- .entry-content -->

                <?php if ( get_edit_post_link() ) : ?>
                    <footer class="entry-footer mt-6 text-right text-sm text-gray-500">
                        <?php
                        edit_post_link(
                            sprintf(
                                /* translators: %s: Name of current post. Only visible to screen readers */
                                __( 'Edit <span class="screen-reader-text">%s</span>', 'chittagong-ideal-college' ),
                                get_the_title()
                            ),
                            '<span class="edit-link">',
                            '</span>'
                        );
                        ?>
                    </footer><!-- .entry-footer -->
                <?php endif; ?>
            </article><!-- #post-<?php the_ID(); ?> -->
            <?php
        endwhile; // লুপ শেষ
        ?>
    </div>
</main><!-- #main -->

<?php
get_footer(); // footer.php ফাইল লোড করে।
