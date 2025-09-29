// // jQuery が読み込まれる前提で、$ を jQuery として使うための記述
// jQuery(document).ready(function($) {
//     $('.service-item').click(function() {
//         $(this).fadeIn();
//     });

// $(document).ready(function () {
//     // スクロール時にheaderにscrolledクラスを追加
//     $(window).scroll(function() {
//         if ($(this).scrollTop() > $('.main-visual').height()) {
//             $('header').addClass('scrolled');
//         } else {
//             $('header').removeClass('scrolled');
//         }
//     });

//     // // ハンバーガーメニューをクリックしたときの処理
//     // $('.hamburger').click(function() {
//     //     $(this).toggleClass('open');
//     //     $('.header_gnav').toggleClass('open');  // メニューの表示/非表示切り替え
//     // });

//     // トップに戻るボタンの表示/非表示
//     // $(window).on("scroll", function () {
//     // if ($(window).scrollTop() > $("/#service").offset().top) {
//     //     $("#back-to-top").fadeIn();
//     // } else {
//     //     $("#back-to-top").fadeOut();
//     // }
//     // });
//     if ($("#service").length > 0) { // #service が存在する場合のみ処理を実行
//         $(window).on("scroll", function () {
//             if ($(window).scrollTop() > $("#service").offset().top) {
//                 console.log($("#service"));
//                 $("#back-to-top").fadeIn();
//             } else {
//                 $("#back-to-top").fadeOut();
//             }
//         });
//     } else {
//         console.warn("Warning: #service がページ内に見つかりません。");
//     }

//     // トップに戻るボタンの動作
//     $("#back-to-top").on("click", function () {
//     $("html, body").animate({ scrollTop: 0 }, 500);
//     });
// });


// // 他のコードをここに追加
// console.log('Service JS is working!');
// });

jQuery(document).ready(function() {
    console.log("Service JS is working!");

    var $service = jQuery("#service");

    if ($service.length > 0) {
        console.log("#service が見つかりました:", $service);

        jQuery(window).on("scroll", function () {
            if (jQuery(window).scrollTop() > $service.offset().top) {
                jQuery("#back-to-top").fadeIn();
            } else {
                jQuery("#back-to-top").fadeOut();
            }
        });
    } else {
        console.warn("Warning: #service がページ内に見つかりません。");
    }

    // トップに戻るボタンの動作
    jQuery("#back-to-top").on("click", function () {
        jQuery("html, body").animate({ scrollTop: 0 }, 500);
    });
});