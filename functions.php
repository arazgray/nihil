<?php
defined( 'ABSPATH' ) || exit;

require_once __DIR__ . '/functions/theme-language.php';
Araz_Gray_Theme_Language::register( 'nihil', __DIR__ );

function nihil_setup() {
    load_theme_textdomain( 'nihil', get_template_directory() . '/languages' );
    add_theme_support( 'title-tag' );
    add_theme_support( 'automatic-feed-links' );
    add_theme_support( 'post-thumbnails' );
    add_theme_support( 'responsive-embeds' );

}
add_action( 'after_setup_theme', 'nihil_setup' );

function nihil_assets() {
    $version = wp_get_theme( get_template() )->get( 'Version' );
    $uri = get_template_directory_uri() . '/';
    $dependencies = array();
    wp_enqueue_style( 'nihil-bootstrap', $uri . 'css/bootstrap.min.css', $dependencies, $version );
    $dependencies = array( 'nihil-bootstrap' );
    wp_enqueue_style( 'nihil-bootstrap-theme', $uri . 'css/bootstrap-theme.min.css', $dependencies, $version );
    $dependencies = array( 'nihil-bootstrap-theme' );
    wp_enqueue_style( 'nihil-font-awesome', $uri . 'css/font-awesome.min.css', $dependencies, $version );
    $dependencies = array( 'nihil-font-awesome' );
    wp_enqueue_style( 'nihil-jquery', $uri . 'css/jquery.pageslide.css', $dependencies, $version );
    $dependencies = array( 'nihil-jquery' );
    wp_enqueue_style( 'nihil', $uri . 'style.css', $dependencies, $version );
    // The original stylesheet references Mitra but its font declaration was commented out.
    wp_add_inline_style( 'nihil', '@font-face{font-family:Mitra;src:url("' . esc_url_raw( $uri . 'fonts/mitra.woff' ) . '") format("woff");font-display:swap}' );
    wp_enqueue_style( 'nihil-layout', $uri . 'css/layout.css', array( 'nihil' ), $version );
    wp_enqueue_script( 'nihil-navigation', $uri . 'js/navigation.js', array(), $version, true );
    if ( is_child_theme() ) {
        wp_enqueue_style( 'nihil-child', get_stylesheet_uri(), array( 'nihil-layout' ), wp_get_theme()->get( 'Version' ) );
    }
    if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
        wp_enqueue_script( 'comment-reply' );
    }
}
add_action( 'wp_enqueue_scripts', 'nihil_assets' );

function nihil_head() {
    if ( ! has_site_icon() && is_file( get_theme_file_path( 'favicon.ico' ) ) ) {
        printf( '<link rel="icon" href="%s">' . "\n", esc_url( get_theme_file_uri( 'favicon.ico' ) ) );
    }
    if ( defined( 'WPSEO_VERSION' ) || defined( 'RANK_MATH_VERSION' ) || defined( 'AIOSEO_VERSION' )
        || defined( 'SEOPRESS_VERSION' ) || defined( 'THE_SEO_FRAMEWORK_VERSION' ) ) {
        return;
    }

    $description = '';
    if ( is_home() || is_front_page() ) {
        $description = get_bloginfo( 'description' );
    } elseif ( is_singular() ) {
        $post = get_queried_object();
        if ( $post instanceof WP_Post && 'publish' === $post->post_status && '' === $post->post_password ) {
            $description = get_the_excerpt( $post );
        }
    } elseif ( is_category() || is_tag() ) {
        $description = term_description();
    }
    $description = apply_filters( 'nihil_meta_description', wp_trim_words( strip_shortcodes( $description ), 28 ) );
    if ( is_string( $description ) && '' !== trim( $description ) ) {
        printf( '<meta name="description" content="%s">' . "\n", esc_attr( $description ) );
    }
}
add_action( 'wp_head', 'nihil_head', 5 );

function nihil_widgets() {
    register_sidebar( array(
        'name'          => __( 'Footer', 'nihil' ),
        'id'            => 'footer',
        'before_widget' => '',
        'after_widget'  => '',
        'before_title'  => '<h3>',
        'after_title'   => '</h3>',
    ) );
}
add_action( 'widgets_init', 'nihil_widgets' );

function nihil_comment( $comment, $args, $depth ) {
    ?>
    <li <?php comment_class( '', $comment ); ?> id="comment-<?php comment_ID(); ?>">
        <div class="comment-card">
            <h4 dir="auto"><?php echo get_comment_author_link( $comment ); ?></h4>
            <div dir="auto"><?php comment_text( $comment ); ?></div>
            <?php if ( '0' === $comment->comment_approved ) : ?>
                <em><?php esc_html_e( 'Your comment is awaiting moderation.', 'nihil' ); ?></em>
            <?php endif; ?>
            <?php comment_reply_link( array_merge( $args, array( 'depth' => $depth ) ), $comment ); ?>
        </div>
    <?php
}
