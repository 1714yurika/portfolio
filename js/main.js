// jQuery が読み込まれる前提で、$ を jQuery として使うための記述
jQuery(document).ready(function($) {

    $('#element').hide();

    // スクロール時にheaderにscrolledクラスを追加
    $(window).scroll(function() {
        if ($(this).scrollTop() > $('.main-visual').height()) {
            $('header').addClass('scrolled');
        } else {
            $('header').removeClass('scrolled');
        }
    });


    jQuery(document).ready(function($) {
        // 🟢 ハンバーガーメニューの開閉
        $('.hamburger').click(function() {
            $(this).toggleClass('open');
            $('.header_gnav').toggleClass('open');
        });
    
        // 🟢 メニュー内のリンクをクリックしたらスクロール
        $('.header_gnav a').click(function(event) {
            let targetId = $(this).attr('href');  
            let cleanId = targetId.replace(/^\/#/, '#'); 
            let targetElement = $(cleanId);
    
            if (targetElement.length) {
                // **メニューを閉じるのをスクロール前にする**
                $('.header_gnav, .hamburger').removeClass('open'); 
                console.log(`✅ メニューを閉じて ${cleanId} へスクロールします`);
    
                event.preventDefault();
                $('html, body').animate({ scrollTop: targetElement.offset().top }, 500);
            }
        });
    });


    // トップに戻るボタンの表示/非表示
$(window).on("scroll", function () {
    var scrollTop = $(window).scrollTop();
    var worksOffset = $("#works").offset().top;

    // #worksセクションを過ぎたらボタンを表示
    if (scrollTop > worksOffset) {
        if (!$("#back-to-top").hasClass('visible')) {
            $("#back-to-top").addClass('visible');
        }
    } else {
        if ($("#back-to-top").hasClass('visible')) {
            $("#back-to-top").removeClass('visible');
        }
    }
});

// トップに戻るボタンの動作
$("#back-to-top").on("click", function () {
    $("html, body").animate({ scrollTop: 0 }, 500, function() {
        // スクロール完了後にボタンを非表示
        $("#back-to-top").removeClass('visible');
    });
});



    /***********
    スクロールでフワッと表示
    ************/
    $(window).scroll(function() {
        $('.fade').each(function() {
            let pos = $(this).offset().top;
            let scroll = $(window).scrollTop();
            let windowH = $(window).height();
            console.log(windowH); // コンソールに現在のウィンドウ高さを表示
            if (scroll > pos - windowH + 150) {
                $(this).addClass('active');
            }
        });
    });

    /************
    コンタクトページのアニメーション
    ************/
    // ボタンホバー時のアニメーション
    $('button').hover(function () {
        $(this).css('transform', 'scale(1.05)');
    }, function () {
        $(this).css('transform', 'scale(1)');
    });

    // フォーム送信時に確認メッセージを表示
    $('#contact-form').on('submit', function (e) {
        e.preventDefault();  // デフォルトの送信を防止
        alert('送信されました！');
    });



    console.log('Main JS is working!');

});


//サイトを開くトップページがフェードインする
document.addEventListener("DOMContentLoaded", function () {
    document.querySelector(".main-visual").classList.add("show");
});

