<?php get_header(); ?>
<!-- メインビジュアル -->
<section class="main-visual">
    <h2 class="en">KOIZUMI <br class="indention">YURIKA</h2>
    <div class="main-logo">
        <img src="<?php echo get_template_directory_uri(); ?>/img/top-kapibara.png" alt="カピバラ">
    </div>
    <div class="smoke-container">
        <div class="smoke"></div>
        <div class="smoke"></div>
        <div class="smoke"></div>
    </div>
    <div class="uchiwa keyframe">
        <img src="<?php echo get_template_directory_uri(); ?>/img/uchiwa.png">
    </div>
    <p>はじめまして。<br class="indention">WEBデザイナーのこいずみゆりかです。<br>
        使いやすさと目的に合ったデザイン、<br>
        状況に応じた最適な対応を<br class="indention">心がけております。<br>
        ぜひ一緒にいいものをつくらせて<br class="indention">いただければ幸いです。</p>
</section>

<!----------  WORKS  ----------->
<section id="works" class="works fade">
    <h2 class="title en">WORKS</h2>
    <h3 class="title-p">せいさくぶつ</h3>
    <div class="title-logo">
        <img src="<?php echo get_template_directory_uri(); ?>/img/pc_hat.png">
    </div>
    <!-----  各WORKSアイテム  ------>
    <div class="works-content">
        <?php
        // "works" カスタム投稿タイプの投稿を取得
        $args = array(
            'post_type' => 'works',
            'posts_per_page' => 6, // 表示する投稿数
            'orderby' => 'menu_order', 
            'order' => 'ASC'
        );
        $works_query = new WP_Query($args);

        // ループで投稿
        if ($works_query->have_posts()) :
            while ($works_query->have_posts()) : $works_query->the_post();
        ?>
            <div class="works-item">
                <div class="works-image">
                    <!-- 投稿の詳細ページへのリンク -->
                    <a href="<?php the_permalink(); ?>">
                        <img src="<?php echo esc_url(get_field('work_image')); ?>" alt="<?php the_title(); ?>" />
                    </a>
                </div>
                <div class="works-type en">
                    <!-- ACFで設定したタイプフィールドを表示 -->
                    <?php the_field('work_type'); ?>
                </div>
                <p><?php the_field('work_title'); ?></p>
            </div>
        <?php
            endwhile;
            wp_reset_postdata();
        endif;
        ?>
    </div>
    <a href="/works"><button class="view-more en">View More ></button></a>
</section>


<!-- ABOUT -->
<section id="about" class="about fade">
    <div class="wagumo">
        <img src="<?php echo get_template_directory_uri(); ?>/img/wagumo.png">
    </div>
    <h2 class="title en">ABOUT</h2>
    <h3 class="title-p">じぶんについて</h3>
    <div class="title-logo">
        <img src="<?php echo get_template_directory_uri(); ?>/img/pc_hat.png">
    </div>
    <div class="about-content">
        <div class="about-image">
            <img src="<?php echo get_template_directory_uri(); ?>/img/self_icon.png" alt="いらすとや">
        </div>
        <p>
            東京生まれ、上海在住の30歳。<br><br>
            大学卒業後は人の人生をあらゆる場面から<br class="indention">支援する仕事がしたいと思い、<br>
            人材紹介会社の営業職に就業。<br>
            7年勤めた後に夫の帯同に伴い、上海移住。<br><br>
            移住後はWEBデザインを学習、<br>
            シンプルで見やすいサイトを心がけて<br class="indention">サイト作成を手掛ける。<br>
            温泉巡りのほか、<br class="indention">「ととのい」に感動し、サウナにハマる。
        </p>
    </div>
    <div class="wagumo2">
        <img src="<?php echo get_template_directory_uri(); ?>/img/wagumo2.png">
    </div>
</section>

<!----------  SERVICE  ----------->
<section id="service" class="service fade">
    <h2 class="title en">SERVICE</h2>
    <h3 class="title-p">できること</h3>
    <div class="title-logo">
        <img src="<?php echo get_template_directory_uri(); ?>/img/pc_hat.png">
    </div>
    <!-----  各SERVICEアイテム  ------>
    <div class="service-content">
        <div class="service-item">
            <div class="service-icon">
                <img src="<?php echo get_template_directory_uri(); ?>/img/html-css_icon.png" alt="HTML/CSS">
            </div>
            <h4 class="en">HTML/CSS</h4>
            <p style="width: 98%;">
                ・Webページの基本的な構造作成<br>
                ・レスポンシブデザイン<br>
                ・ナビゲーションバー<br>
                ・フォーム作成<br>
                ・アニメーション<br>
                ・インタラクティブ要素の追加<br>&emsp;など
            </p>
        </div>
        <div class="service-item">
            <div class="service-icon">
                <img src="<?php echo get_template_directory_uri(); ?>/img/js_icon.png" alt="JQuery">
            </div>
            <h4 class="en">JQuery</h4>
            <p style="width: 80%;">
                ・ハンバーガーメニュー<br>
                ・スライダー<br>
                ・アコーディオン<br>
                ・ページネーション<br>
                ・トップボタン作成<br>
                ・イベント処理<br>
                　など
            </p>
        </div>
        <div class="service-item ">
            <div class="service-icon">
                <img src="<?php echo get_template_directory_uri(); ?>/img/wordpress_icon.png" alt="WordPress">
            </div>
            <h4 class="en">WordPress</h4>
            <p style="width: 92%; line-height: 26px;">
                ワードプレスも対応可能です。<br>
                更新頻度の高いサイトは<br>
                ワードプレスでの実装を<br>
                ご提案させていただきます。<br>
            </p>
        </div>
        <div class="service-item pc-only">
            <div class="service-icon">
                <img src="<?php echo get_template_directory_uri(); ?>/img/figma_icon.png" alt="Figma">
            </div>
            <h4 class="en">Figma</h4>
            <p style="width: 92%; line-height: 26px;">
                データを扱うことができます。<br>
                ワイヤーフレームはもちろん、<br>
                デザインカンプの作成も可能です。<br>
            </p>
        </div>
        <div class="service-item pc-only">
            <div class="service-icon">
                <img src="<?php echo get_template_directory_uri(); ?>/img/dictionary_icon.png" alt="中国語/英語">
            </div>
            <h4 class="en">中国語/英語</h4>
            <p style="width: 97%; line-height: 26px;">
                台湾留学経験あり。中文読み書き<br>
                会話が可能（普通话限定）。<br>
                実務にて英文でのビジネスメール<br>
                使用経験あり。会話不可。<br>
            </p>
        </div>
    </div>
    <a href=" http://localhost:10068/service/"><button class="view-more en sp-only">View More ></button></a>
</section>

<!-- CONTACT -->
<section id="contact" class="contact fade">
    <h2 class="title en">CONTACT</h2>
    <h3 class="title-p">おといあわせ</h3>
    <div class="title-logo">
        <img src="<?php echo get_template_directory_uri(); ?>/img/pc_hat.png">
    </div>
    <p>
        お仕事のご相談やご質問など<br>
        お気軽にお声がけください。<br><br>
        みなさまの想いを形にする手助けが<br class="indention">できたらと思います。<br>
        ご連絡は下記お問合せフォームより<br>お願いいたします。
    </p>
    <a href="<?php echo home_url('/contact'); ?>"><button class="view-more en">Contact Me ></button></a>
</section>

<?php get_footer(); ?>
