<?php get_header(); ?>
<?php
if (is_page('service')) {
    echo '<script>console.log("page-service.php が読み込まれました");</script>';
}
?>
<!---------  メインビジュアル  ----------->
<section class="main-visual"></section>


<!----------  SERVICE  ----------->
<section id="service" class="service">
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
        <div class="service-item">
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
        <div class="service-item">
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
        <div class="service-item">
            <div class="service-icon">
                <img src="<?php echo get_template_directory_uri(); ?>/img/dictionary_icon.png" alt="中国語/英語">
            </div>
            <h4 class="en">中国語/英語</h4>
            <p style="width: 100%; line-height: 26px;">
                台湾留学経験あり。中文読み書き<br>
                会話が可能（普通话限定）。<br>
                実務にて英文でのビジネスメール<br>
                使用経験あり。会話不可。<br>
            </p>
        </div>
    </div>
</section>



<?php get_footer(); ?>