<?php
/**
 * Template Name: Contact Page
 */
get_header(); 
?>

<!-- <form id="contact-form" method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
    <input type="hidden" name="action" value="contact_form"> <!-- フォームのアクション名 -->
    <input type="hidden" name="nonce" value="<?php echo wp_create_nonce('contact_form_nonce'); ?>"> -->

    

<!-- 背景動画 -->
<div class="background-video">
    <video autoplay loop muted>
        <source src="<?php echo get_template_directory_uri(); ?>/img/christmas2_3.mp4" type="video/mp4">
        Your browser does not support the video tag.
    </video>
</div>

<section class="main-visual"></section>

<!-----------  コンタクト  ----------->
<section class="Contact">
    <h2>お問い合わせ</h2>
    <div class="message">
        <p>お仕事のご依頼やご質問は<br class="indention">こちらのフォームよりお願いいたします。<br>
        お送りいただいた後、<br class="indention">2~3営業日中にご返信いたします。<br><br>
        また、お仕事のご相談につきまして、<br>
        依頼内容をわかる範囲で内容欄に<br class="indention">ご記入いただけますと幸いです。<br>
        （例）Webサイトの制作を依頼したい、<br class="indention">費用を確認したい　など<br><br>
        まずはお気軽にご連絡ください！</p>
    </div>

    <!-- Contact Form (Contact Form 7) -->
    <?php echo do_shortcode('[contact-form-7 id="bf5c09a" title="コンタクトフォーム"]'); ?>

    <div class="contact-logo">
        <img src="<?php echo get_template_directory_uri(); ?>/img/onsen-monky.png" alt="">
    </div>
</section>

<footer>
<h3 class="en">©︎koizumi yurika</h3>
</footer>

<?php wp_footer(); ?>