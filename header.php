<!doctype html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

    <div id="pageslide" aria-hidden="true" inert><div id="sidebar">
        <button class="btn" type="button" id="close-panel"><?php esc_html_e( 'Close menu', 'nihil' ); ?></button>
        <div id="search" >
           <form role="search" action="<?php echo esc_url( home_url() ); ?>">
            <input type="text" class="form-control" placeholder="<?php esc_attr_e( 'Search', 'nihil' ); ?>" aria-label="<?php esc_attr_e( 'Search', 'nihil' ); ?>" name="s">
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


        <div id="fbss"><img src="<?php echo get_template_directory_uri(); ?>/img/safe_image.jpg" alt="<?php esc_attr_e( 'Screenshot', 'nihil' ); ?>"></div>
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

                    <a id="avatar" href="https://arazgray.com/"><img class="pull-left" src="<?php echo esc_url( get_theme_file_uri( 'img/avatar.png' ) ); ?>" alt="Araz Gray"></a>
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
                        <a href="https://facebook.com/heshzad" aria-label="<?php esc_attr_e( 'Facebook', 'nihil' ); ?>"><i class="fa fa-facebook" aria-hidden="true"></i></a>
                        <a href="https://twitter.com/heshzad" aria-label="<?php esc_attr_e( 'X', 'nihil' ); ?>"><i class="fa fa-twitter" aria-hidden="true"></i></a>
                    </div>
                </div>
            </div>
        </nav>
