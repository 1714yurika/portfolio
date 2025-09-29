<?php get_header(); ?>

<section class="main-visual"></section>

<section id="works" class="works">
    <h2 class="title en">WORKS</h2>
    <h3 class="title-p">せいさくぶつ</h3>
    <div class="title-logo">
        <img src="<?php echo get_template_directory_uri(); ?>/img/pc_hat.png">
    </div>

    <?php if (have_posts()) : while (have_posts()) : the_post(); ?>
        <div class="works-flex">
            <div class="site-title">
                <div class="works-type en">WEB
                    <?php echo esc_html(get_field('works_type')); // 作品タイプ ?>
                </div>
                <h3><?php the_title(); ?></h3>
            </div>
            <div class="desktop-img">
                <?php the_post_thumbnail('full'); // アイキャッチ画像 ?>
            </div>

            <div class="works-description">
                <!-- 追加のカスタムフィールド -->
                <?php if ($site_description = get_field('site_description')) : ?>
                    <div class="description-item">
                        <h4>サイト概要</h4>
                        <div class="bar"></div>
                        <p><?php echo wp_kses_post($site_description); ?></p>
                    </div>
                <?php endif; ?>

                <?php if ($target_audience = get_field('target_audience')) : ?>
                    <div class="description-item">
                        <h4>ターゲット層</h4>
                        <div class="bar"></div>
                        <p><?php echo wp_kses_post($target_audience); ?></p>
                    </div>
                <?php endif; ?>

                <?php if ($goal = get_field('goal')) : ?>
                    <div class="description-item">
                        <h4>目的</h4>
                        <div class="bar"></div>
                        <p><?php echo wp_kses_post($goal); ?></p>
                    </div>
                <?php endif; ?>

                <?php if ($production_points = get_field('production_points')) : ?>
                    <div class="description-item">
                        <h4>制作ポイント</h4>
                        <div class="bar"></div>
                        <p><?php echo wp_kses_post($production_points); ?></p>
                    </div>
                <?php endif; ?>

                <?php if ($responsibility = get_field('responsibility')) : ?>
                    <div class="description-item">
                        <h4>担当範囲</h4>
                        <div class="bar"></div>
                        <p><?php echo wp_kses_post($responsibility); ?></p>
                    </div>
                <?php endif; ?>

                <?php if ($tools_used = get_field('tools_used')) : ?>
                    <div class="description-item">
                        <h4>使用ツール</h4>
                        <div class="bar"></div>
                        <p><?php echo wp_kses_post($tools_used); ?></p>
                    </div>
                <?php endif; ?>
            </div>
        </div>

    <div class="site-page">
        <div class="site-page_flex">

        <?php $pc_image = get_field('pc_image'); ?>
            <?php if ($pc_image) : ?>
                <img class="pc_image" src="<?php echo esc_url($pc_image); ?>">
            <?php endif; ?>

        <?php $sp_image = get_field('sp_image'); ?>
            <?php if ($sp_image) : ?>
                <img src="<?php echo esc_url($sp_image); ?>">
            <?php endif; ?>
        </div>

        <!-------  下層ページ  -------->
        <div class="lower-page_flex">
        <?php $pc_lower_layer = get_field('pc_lower_layer'); ?>
            <?php if ($pc_lower_layer) : ?>
                <img class="pc_lower_layer" src="<?php echo esc_url($pc_lower_layer); ?>">
            <?php endif; ?>

        <?php $sp_lower_layer = get_field('sp_lower_layer'); ?>
            <?php if ($sp_lower_layer) : ?>
                <img src="<?php echo esc_url($sp_lower_layer); ?>">
            <?php endif; ?>
        </div>

        </div>
    <?php endwhile; endif; ?>
</section>

<?php get_footer(); ?>