<?php
if ( post_password_required() ) {
    return;
}
?>
<div id="leave-comment" class="container">
    <?php if ( have_comments() ) : ?>
        <ol class="comment-list">
            <?php wp_list_comments( array( 'avatar_size' => 0, 'callback' => 'nihil_comment' ) ); ?>
        </ol>
        <?php the_comments_pagination(); ?>
    <?php endif; ?>
    <?php comment_form( array(
        'class_form' => 'comment-form row',
        'comment_field' => '<p class="comment-form-comment"><label for="comment">' . esc_html__( 'Your comment', 'nihil' ) . '</label><textarea id="comment" class="form-control" name="comment" required dir="auto"></textarea></p>',
    ) ); ?>
</div>
