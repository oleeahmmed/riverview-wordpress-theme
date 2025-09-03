<?php
/**
 * The template for displaying all single posts
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/#single-post
 *
 * @package ChittagongIdealCollege
 */

get_header();
?>

<main id="primary" class="site-main bg-college-content py-8">
    <div class="container mx-auto px-4">
        <div class="bg-white rounded-lg shadow-xl p-8 text-college-text-dark prose max-w-none">
            <?php
            while ( have_posts() ) :
                the_post();
                // ইংরেজি টাইটেল এবং কন্টেন্ট মেটা ফিল্ড থেকে আনুন
                $english_title = get_post_meta( get_the_ID(), '_notice_title_en', true );
                $english_content = get_post_meta( get_the_ID(), '_notice_content_en', true );
                ?>
                <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
                    <header class="entry-header mb-6">
                        <h1 class="entry-title text-3xl font-bold text-college-header">
                            <span class="lang-bn"><?php the_title(); ?></span>
                            <span class="lang-en"><?php echo esc_html( $english_title ); ?></span>
                        </h1>
                        <div class="entry-meta text-sm text-gray-500 mt-2">
                            <?php
                            printf(
                                '<span class="posted-on">%1$s</span><span class="byline"> %2$s</span>',
                                sprintf(
                                    '<time class="entry-date published updated" datetime="%1$s">%2$s</time>',
                                    esc_attr( get_the_date( 'c' ) ),
                                    esc_html( get_the_date() )
                                ),
                                sprintf(
                                    '<span class="author vcard">%1$s<a class="url fn n" href="%2$s">%3$s</a></span>',
                                    esc_html__( 'by', 'chittagong-ideal-college' ),
                                    esc_url( get_author_posts_url( get_the_author_meta( 'ID' ) ) ),
                                    esc_html( get_the_author() )
                                )
                            );
                            ?>
                        </div><!-- .entry-meta -->
                    </header><!-- .entry-header -->

                    <div class="entry-content">
                        <div class="lang-bn">
                            <?php the_content(); // বাংলা কন্টেন্ট দেখাবে (ডিফল্ট এডিটর থেকে) ?>
                        </div>
                        <div class="lang-en">
                            <?php echo wp_kses_post( $english_content ); // ইংরেজি কন্টেন্ট দেখাবে (কাস্টম মেটা ফিল্ড থেকে) ?>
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
                                    wp_kses(
                                        /* translators: %s: Name of current post. Only visible to screen readers */
                                        __( 'Edit <span class="screen-reader-text">%s</span>', 'chittagong-ideal-college' ),
                                        array(
                                            'span' => array(
                                                'class' => array(),
                                            ),
                                        )
                                    ),
                                    wp_kses_post( get_the_title() )
                                ),
                                '<span class="edit-link">',
                                '</span>'
                            );
                            ?>
                        </footer><!-- .entry-footer -->
                    <?php endif; ?>
                </article><!-- #post-<?php the_ID(); ?> -->
                <?php
                // If comments are open or we have at least one comment, load up the comment template.
                if ( comments_open() || get_comments_number() ) :
                    comments_template();
                endif;

            endwhile; // End of the loop.
            ?>
        </div>
    </div>
</main><!-- #main -->

<?php
get_footer();
