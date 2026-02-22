<?php get_header(); ?>
<main>
    <div class="content wrapper">

        <?php
        if (have_posts()):
            while (have_posts()):
                the_post();
                ?>

        <h1 class="page-title"><?php the_title(); ?></h1>
        <div class="item">
            <div class="item-img">
                <?php the_post_thumbnail(null, array('class' => 'single_main_thumb')); ?>
            </div>
            <div class="item-text">
                <?php the_content(); ?>
                <p>&yen;99,999 +tax</p>
                <dl>
                    <dt>SIZE：</dt>
                    <dd>W999 × D999 × H999</dd>
                    <dt>COLOR：</dt>
                    <dd>テキスト</dd>
                    <dt>MATERIAL：</dt>
                    <dd>テキストテキストテキスト</dd>
                </dl>
            </div>
        </div>
        <?php
            endwhile;
        else:
            ?>
        <p>投稿データはありません</p>
        <?php endif; ?>

        <div class="link-text">
            <a href="<?php echo esc_url(home_url()); ?>">Back To Products</a>
        </div>
    </div>
</main>
<?php get_footer(); ?>