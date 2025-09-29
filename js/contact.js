jQuery(document).ready(function($) {
    console.log('✅ main.js is loaded!');

    // スクロールイベントの処理
    $(window).on("scroll", function() {
        console.log("✅ Scrolling detected!"); // スクロールが検出されているか確認

        let scrollTop = $(window).scrollTop();
        console.log("scrollTop:", scrollTop); // スクロール位置

        let mainVisualHeight = $(".main-visual").outerHeight();
        console.log("main-visual height:", mainVisualHeight); // .main-visualの高さ

        // スクロール位置が .main-visual の高さを超えた場合
        if (scrollTop > mainVisualHeight) {
            console.log("✅ Adding .scrolled to header"); // .scrolled を追加する処理が動いているか確認
            $("header").addClass("scrolled");
        } else {
            console.log("✅ Removing .scrolled from header");
            $("header").removeClass("scrolled");
        }
    });

    /************
    ハンバーガーメニューの処理
    ************/
    // $('.hamburger').click(function() {
    //     $(this).toggleClass('open');
    //     $('.header_gnav').toggleClass('open');  // メニューの表示/非表示切り替え
    // });

    /************
    コンタクトページのアニメーション
    ************/
    // ボタンホバー時のアニメーション
    $('button').hover(function () {
        $(this).css('transform', 'scale(1.05)');
    }, function () {
        $(this).css('transform', 'scale(1)');
    });

    // フォーム送信処理
    $('button[type="submit"]').on('click', function (e) {
        e.preventDefault();  // フォームのデフォルト送信を防ぐ
        $('#contact-form').submit();  // フォーム送信を手動で発火
    });

    // フォームのsubmitイベント
    $('#contact-form').on('submit', function (e) {
        e.preventDefault();  // フォーム送信のデフォルト動作を防止
        alert('送信されました！');  // メッセージ表示
    });

    console.log('Contact JS is working!');
});
