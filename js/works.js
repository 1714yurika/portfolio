jQuery(document).ready(function($) {
    // スクロール時にheaderにscrolledクラスを追加
    $(window).scroll(function() {
        if ($(this).scrollTop() > $('.main-visual').height()) {
            $('header').addClass('scrolled');
        } else {
            $('header').removeClass('scrolled');
        }
    });


    

    // トップに戻るボタンの表示/非表示
    $(window).on("scroll", function () {
        if ($(window).scrollTop() > $("#works").offset().top) {
            $("#back-to-top").fadeIn();
        } else {
            $("#back-to-top").fadeOut();
        }
    });

    // トップに戻るボタンの動作
    $("#back-to-top").on("click", function () {
        $("html, body").animate({ scrollTop: 0 }, 500);
    });

    

    // ページネーション
    let currentPage = 1;
    const totalPages = 2;

    function updateContent(page) {
        // すべてのページコンテンツを非表示
        $(".page-content").hide();

        // 現在のページを表示
        $(`#page-${page}`).show();

        // ページ番号リンクのアクティブ化
        $(".pagination a").removeClass("active");
        $(`.pagination a.page-number:contains(${page})`).addClass("active");
    }

    // 初期表示
    updateContent(currentPage);

    // ページ番号クリック
    $(".page-number").on("click", function (e) {
        e.preventDefault();
        currentPage = parseInt($(this).text());
        updateContent(currentPage);
    });

    // 前へボタンクリック
    $(".prev").on("click", function (e) {
        e.preventDefault();
        if (currentPage > 1) {
            currentPage--;
            updateContent(currentPage);
        }
    });

    // 次へボタンクリック
    $(".next").on("click", function (e) {
        e.preventDefault();
        if (currentPage < totalPages) {
            currentPage++;
            updateContent(currentPage);
        }
    });

    console.log('Works JS is working!');
});


