<?php
// テーマのセットアップ
function custom_theme_setup() {
    // サポートする機能を追加
    add_theme_support('title-tag');  // タイトルタグのサポート
    add_theme_support('post-thumbnails');  // アイキャッチ画像のサポート
    add_theme_support('custom-logo');  // カスタムロゴのサポート
}
add_action('after_setup_theme', 'custom_theme_setup');

function register_my_menus() {
    register_nav_menus(
        array(
            'header_menu' => __( 'Header Menu' ),
        )
    );
}
add_action( 'after_setup_theme', 'register_my_menus' );

function my_portfolio_theme_setup() {
    register_nav_menus( array(
        'header_menu' => 'ヘッダーメニュー',
    ) );
}
add_action( 'after_setup_theme', 'my_portfolio_theme_setup' );

// スタイルシートの読み込み
function theme_enqueue_styles() {
    wp_enqueue_style('reset', get_template_directory_uri() . '/css/reset.css');
    // メインスタイルシート
    wp_enqueue_style('main-style', get_template_directory_uri() . '/style.css');

    // 固定ページごとにCSSを読み込む
    if (is_page('contact')) {
        wp_enqueue_style('contact-style', get_template_directory_uri() . '/css/contact.css');
    }
    if (is_page('service')) {
        wp_enqueue_style('service-style', get_template_directory_uri() . '/css/service.css');
    }
    if (is_post_type_archive('works')) {
        wp_enqueue_style('works-style', get_template_directory_uri() . '/css/works.css');
    }
    if (is_singular('works')) {
        wp_enqueue_style('works-page-style', get_template_directory_uri() . '/css/works_page.css');
    }
}
add_action('wp_enqueue_scripts', 'theme_enqueue_styles');



function theme_scripts() {
    // jQuery を先に読み込む
    wp_enqueue_script('jquery');

    // 他のスクリプトの読み込み
    wp_enqueue_script('main-js', get_template_directory_uri() . '/js/main.js', array('jquery'), null, true);

    if (is_page('contact')) {
        wp_enqueue_script('contact-js', get_template_directory_uri() . '/js/contact.js', array('jquery'), null, true);
    }
    if (is_page('service')) {
        wp_enqueue_script('service-js', get_template_directory_uri() . '/js/service.js', array('jquery'), null, true);
    }
    if (is_singular('works')) {
        wp_enqueue_script('works-js', get_template_directory_uri() . '/js/works.js', array('jquery'), null, true);
    }
}
add_action('wp_enqueue_scripts', 'theme_scripts');



// WORKSセクションを表示するショートコード
function display_works_section() {
    ob_start();
    ?>
    <section id="works" class="works fade">
        <h2 class="title en">WORKS</h2>
        <h3 class="title-p">せいさくぶつ</h3>
        <div class="title-logo">
            <img src="<?php echo get_template_directory_uri(); ?>/img/pc_hat.png">
        </div>
        <div class="works-content">
            <?php
            // "works" カスタム投稿タイプの投稿を取得
            $args = array(
                'post_type' => 'works',
                'posts_per_page' => 6,
            );
            $works_query = new WP_Query($args);
            if ($works_query->have_posts()) :
                while ($works_query->have_posts()) : $works_query->the_post();
            ?>
            <div class="works-item">
                <div class="works-image">
                    <a href="<?php the_permalink(); ?>">
                        <img src="<?php the_field('work_image'); ?>" alt="<?php the_title(); ?>">
                    </a>
                </div>
                <div class="works-type en">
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
        <a href="/works.php"><button class="view-more en">View More ></button></a>
    </section>
    <?php
    return ob_get_clean();
}
add_shortcode('display_works', 'display_works_section');

// WORKSのカスタム投稿タイプの登録
function create_works_post_type() {
    // Worksカスタム投稿タイプ
    register_post_type('works',
        array(
            'labels' => array(
                'name' => 'Works',
                'singular_name' => 'Work',
            ),
            'public' => true,
            'has_archive' => true,
            'rewrite' => array('slug' => 'works'),
            'show_in_rest' => true, // Gutenberg対応
            'supports' => array('title', 'editor', 'thumbnail'),
        )
    );
}
add_action('init', 'create_works_post_type');


//　コンタクトフォームの送信の登録
function handle_contact_form() {
    // ✅ セキュリティチェック（nonce の確認）
    if (!isset($_POST['nonce']) || !wp_verify_nonce($_POST['nonce'], 'contact_form_nonce')) {
        wp_die('Nonce verification failed.');
    }

    // ✅ データ取得＆サニタイズ
    $name = sanitize_text_field($_POST['name']);
    $email = sanitize_email($_POST['email']);
    $message = sanitize_textarea_field($_POST['message']);

    // ✅ 管理者メールアドレス取得
    $admin_email = get_option('admin_email');
    $subject = "お問い合わせ: " . $name;
    $headers = "From: $name <$email>\r\n";

    // ✅ メール送信
    if (wp_mail($admin_email, $subject, $message, $headers)) {
        wp_redirect(home_url('/thanks')); // 送信完了後のリダイレクト先
        exit;
    } else {
        wp_die('メール送信に失敗しました。');
    }
}

// ✅ 未ログインユーザー用
add_action('admin_post_nopriv_contact_form', 'handle_contact_form');

// ✅ ログインユーザー用
add_action('admin_post_contact_form', 'handle_contact_form');

?>
