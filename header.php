<?php
/*Header*/
?>

<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- OGP -->
    <meta property="og:site_name" content="こいずみゆりか　portfolio">
    <meta property="og:type" content="website">
    <meta property="og:url" content="<?php echo esc_url(home_url()); ?>">
    <meta property="og:title" content="こいずみゆりか　portfolio">
    <meta property="og:description" content="">
    <meta property="og:locale" content="ja_JP">
    <meta property="og:image" content="#####">
    <meta name="twitter:card" content="summary">
    <meta name="format-detection" content="telephone=no" />
    <link rel="icon" href="<?php echo get_template_directory_uri(); ?>/img/onsen_icon.png">

    <!-- フォント設定 -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Crimson+Text:ital,wght@0,400;0,600;0,700;1,400;1,600;1,700&family=Zen+Kaku+Gothic+New&family=Zen+Maru+Gothic&display=swap" rel="stylesheet">

    <!-- WordPress のスタイル読み込み -->
    <?php wp_head(); ?>
</head>
    <body <?php body_class(); ?>>


    <!-- のれんをかける -->
    <div class="noren">
        <img class="pc-1920" src="<?php echo get_template_directory_uri(); ?>/img/noren-1920.png">
        <img class="pc-1280" src="<?php echo get_template_directory_uri(); ?>/img/noren-1280.png">
        <img class="noren-sp-only" src="<?php echo get_template_directory_uri(); ?>/img/noren.png">
    </div>

    <!-- ヘッダー -->
    <header>
        <div class="logo">
            <a href="<?php echo esc_url(home_url()); ?>">
                <img src="<?php echo get_template_directory_uri(); ?>/img/onsen_icon.png">
            </a>
        </div>
        <nav class="header_gnav">
            <ul>
                <li class="header_gnav_item en"><a href="/#works">WORKS</a></li>
                <li class="header_gnav_item en"><a href="/#about">ABOUT</a></li>
                <li class="header_gnav_item en"><a href="/#service">SERVICE</a></li>
                <li class="header_gnav_item en"><a href="/#contact">CONTACT</a></li>
            </ul>
        </nav>
        
        <div class="hamburger">
            <div class="bar"></div>
            <div class="bar"></div>
            <div class="bar"></div>
        </div>
    </header>
