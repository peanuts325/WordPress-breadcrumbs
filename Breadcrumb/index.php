<?php get_header(); ?>
<main>
    <div class="wrapper">
        <ul class="product-list">
            <?php
            if (have_posts()):
                while (have_posts()):
                    the_post();
                    ?>
            <li>
                <a href="<?php the_permalink(); ?>">
                    <?php the_post_thumbnail(null, array('class' => 'post-thumb')); ?>
                    <!-- the_post_thumbnail関数の中身をこう記述することによってクラス名をつけることができる -->
                    <p>
                        <?php the_title(); ?>
                    </p>
                    <p>&yen;99,999 +tax</p>
                </a>
            </li>
            <?php
                endwhile;
            else:
                ?>
            <p>投稿データがありませんでした</p>
            <?php endif; ?>

        </ul>

    </div>
</main>

<?php get_footer(); ?>