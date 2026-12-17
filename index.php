<?php get_header(); ?>
        <div id="article">
          <?php if ( have_posts() ) : ?>
          <?php while ( have_posts() ) : the_post(); ?>
            <article class="container">
                <a href="<?php the_permalink() ?>"><h2><?php the_title(); ?></h2></a>
                <?php echo get_the_post_thumbnail( get_the_ID(),'large'); ?>
                <?php the_content('<div class="more pull-right">' . esc_html__( 'Continue reading', 'nihil' ) . '</div>'); ?>
                <div class="more pull-right">
                    <?php comments_popup_link('‌دیدگاه‌ها', 'دیدگاه‌ها (1)', 'دیدگاه‌ها (%) '); ?>
                </div>
                <div class="meta pull-left">
                    <?php the_author(); ?><br>
                    <span><?php the_time('j') ?></span> <?php the_time('F') ?> <span><?php the_time('Y') ?></span>
                </div>
            </article>
            <?php endwhile; ?>
            <span id="navlinks">
             <?php posts_nav_link(' ', __( 'Newer posts', 'nihil' ), ' '); ?><br>
             <?php posts_nav_link(' ', ' ', __( 'Older posts', 'nihil' )); ?>
            </span>
          <?php else : ?>
            <article class="container" id="nopost">
                  <h4><?php esc_html_e( '404 — Page not found.', 'nihil' ); ?></h4>
                  <p><?php esc_html_e( 'The page may be gone or the link may be wrong.', 'nihil' ); ?></p>
            </article>
           <?php endif; ?>
        </div>
<?php get_footer(); ?>
