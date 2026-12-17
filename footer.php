        <div id="subscription">
            <div class="container">
                <div class="col-md-4 pull-right">
                    <div id="wrapper">
                       <p>
                          <?php esc_html_e( 'Enter your name and email to hear about new posts. I might send you something else once in a while. No spam.', 'nihil' ); ?> <span dir="ltr">:)</span>
                       </p>
                       <div id="form-wrapper">
                         <form id="form" method="post" action="<?php echo esc_url( add_query_arg( 'na', 's', home_url( '/' ) ) ); ?>">
                           <fieldset <?php disabled( ! class_exists( 'Newsletter' ) ); ?>>
                               <input type="text" id="sname" name="nn" placeholder="<?php esc_attr_e( 'Your Name', 'nihil' ); ?>" aria-label="<?php esc_attr_e( 'Your Name', 'nihil' ); ?>" class="form-control"><br>
                               <input type="email" id="semail" name="ne" placeholder="<?php esc_attr_e( 'Your Email', 'nihil' ); ?>" aria-label="<?php esc_attr_e( 'Your Email', 'nihil' ); ?>" class="form-control" required><br>
                               <button class="btn" type="submit"><?php esc_html_e( 'Subscribe', 'nihil' ); ?></button>
                           </fieldset>
                         </form>
                          <div id="loading"></div>
                          <div id="result"></div>
                       </div>
                    </div>
                </div>
                <div class="col-md-4 pull-right">
                    <div id="rss-wrapper">
                        <p><?php esc_html_e( 'Have a cup of RSS on me.', 'nihil' ); ?></p>
                        <a href="<?php echo esc_url( get_feed_link() ); ?>"><span id="rss"></span></a>
                    </div>
                </div>
                <div class="col-md-4 pull-right">
                        <?php if ( ! dynamic_sidebar( 'Footer' ) ) : ?>
                        <?php endif; // end sidebar widget area ?>
                </div>
            </div>
        </div>
        <footer>
            <div class="container">
                <div id="smile" class="pull-left"></div>
                <p id="copyright">
                    <a href="<?php echo esc_url( home_url() ); ?>"><?php bloginfo( 'name' ); ?></a> - <?php bloginfo('description'); ?><br>
                     <?php
                     /* translators: %s: Current year. */
                     printf( esc_html__( 'Copyright © %s. You may republish posts with credit to the author.', 'nihil' ), esc_html( wp_date( 'Y' ) ) );
                     ?>
                </p>
            </div>
        </footer>




    <?php wp_footer(); ?>
</body>
</html>
