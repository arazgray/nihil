<!doctype html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

    <div id="pageslide" aria-hidden="true"><div id="sidebar" style="display:none;">
        <div id="search" >
           <form role="search" action="<?php echo esc_url( home_url() ); ?>">
            <input type="text" class="form-control" placeholder="<?php esc_attr_e( 'Search', 'nihil' ); ?>" name="s">
          </form>
        </div>
       <div id="pages">
         <ol>
          <h4><?php esc_html_e( 'Pages', 'nihil' ); ?></h4>
             <li><a href="<?php echo esc_url( home_url() ); ?>"><?php esc_html_e( 'Home', 'nihil' ); ?></a></li>
             <?php
                wp_list_pages(array(
                'link_after'   => '',
                'link_before'  => '',
                'post_type'    => 'page',
                'post_status'  => 'publish',
                'show_date'    => '',
                'sort_column'  => 'menu_order, post_title',
                'sort_order'   => '',
                'title_li'     => ''
                ));
             ?>
         </ol>
       </div>
       <div id="categories" >
           <ol>
              <h4><?php esc_html_e( 'Categories', 'nihil' ); ?></h4>
              <?php wp_list_categories('orderby=id&title_li=&use_desc_for_title=1'); ?>
           </ol>
       </div>
     </div></div>


        <div id="fbss"><img src="<?php echo get_template_directory_uri(); ?>/img/safe_image.jpg" alt="Screenshot"></div>
        <header>
          <div class="container">
              <a href="<?php echo esc_url( home_url() ); ?>"><h1><?php bloginfo( 'name' ); ?></h1></a>
              <p><?php bloginfo('description'); ?></p>
          </div>
        </header>
        <nav>
            <div id="pages-wrapper">
                <div class="container">
                    <span class="pull-left" id="sidebarnav"><button class="btn" type="button" aria-controls="pageslide" aria-expanded="false" aria-label="<?php esc_attr_e( 'Open menu', 'nihil' ); ?>"><i class="fa fa-bars" aria-hidden="true"></i></button></span>

                    <a id="avatar" href="http://alirezagholami.com"><img style="margin-left: -30px;" class="pull-left" src="<?php echo get_template_directory_uri(); ?>/img/avatar.png" alt="Avatar"></a>
                    <ol class="pull-right">
                         <li><a href="<?php echo esc_url( home_url() ); ?>"><?php esc_html_e( 'Home', 'nihil' ); ?></a></li>
                         <?php
                            wp_list_pages(array(
                            'link_after'   => '',
                            'link_before'  => '',
                            'post_type'    => 'page',
                            'post_status'  => 'publish',
                            'show_date'    => '',
                            'sort_column'  => 'menu_order, post_title',
                            'sort_order'   => '',
                            'title_li'     => ''
                            ));
                         ?>
                    </ol>
                </div>
            </div>
            <div id="categories-wrapper">
                <div class="container">
                    <ol>
                        <?php wp_list_categories('orderby=id&title_li=&use_desc_for_title=1'); ?>
                    </ol>
                    <div id="socials" class="pull-left">
                        <a href="https://facebook.com/heshzad"><i class="fa fa-facebook"></i></a>
                        <a href="https://twitter.com/heshzad"><i class="fa fa-twitter"></i></a>
                        <a href="https://google.com/+heshzad"><i class="fa fa-google-plus"></i></a>
                    </div>
                </div>
            </div>
        </nav>
