<?php get_header(); ?>
<script>
    
</script>
<section class="main-visual"></section>

<div id="page-1" class="page-content">
    <section id="works" class="works">
        <h2 class="title en">WORKS</h2>
        <h3 class="title-p">せいさくぶつ</h3>
        <div class="title-logo">
            <img src="<?php echo get_template_directory_uri(); ?>/img/pc_hat.png">
        </div>

        <div class="works-content">
            <?php
			$paged = (get_query_var('paged')) ? get_query_var('paged') : 1;
            $args = array(
                'post_type' => 'works',
                'posts_per_page' => 6, // 1ページあたりの表示件数
				'orderby' => 'menu_order',
				'order' => 'ASC',
                //'paged' => get_query_var('paged', 1), // ページネーション
                'paged' => $paged,
            );
            $works_query = new WP_Query($args);

            if ($works_query->have_posts()) :
                while ($works_query->have_posts()) : $works_query->the_post();
                    // 各WORKSアイテムのHTML構造（画像やリンクなど）
                    ?>
        <div class="works-item">
            <div class="works-image">
                <a href="<?php the_permalink(); ?>"><img src="<?php echo esc_url(get_field('work_image')); ?>" alt="<?php the_title(); ?>" />
</a>
            </div>
            <div class="works-type en"><?php the_field('type'); ?></div>
            <p><?php the_title(); ?></p>
        </div>
        <?php
        endwhile;
        endif;
        wp_reset_postdata();
        ?>
        </div>
    </section>
</div>

	


<ul class="pagination">
<!--     <li><button class="prev">&laquo; 前のページ</button></li> -->
<!--     <li><button class="next">次のページ &raquo;</button></li> -->
	<?php
$args = array(
    'mid_size' => 1,
    'prev_text' => '&lt;&lt;',
    'next_text' => '&gt;&gt;',
    'screen_reader_text' => ' ',
);
the_posts_pagination($args);
?>
</ul>

<?php get_footer(); ?>