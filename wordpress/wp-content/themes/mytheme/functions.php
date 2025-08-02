<?php
// wp_footerフックに処理を追加
function mytheme_custom_footer_text() {
    echo '<p style="text-align:center;color:gray;">カスタムフッター: これは add_action の例です</p>';
}
add_action('wp_footer', 'mytheme_custom_footer_text');

// ajax クライアントのアクションに応じて
function mytheme_handle_ajax_request() {
    // 送信された値を取得
    $data = isset($_POST['message']) ? sanitize_text_field($_POST['message']) : '';

    // ここでデータベース処理やACFの更新などもできる
    $response = array(
        'status' => 'success',
        'received' => $data,
    );

    // JSON を返す
    wp_send_json($response);
}

// ログインしているユーザー用
add_action('wp_ajax_my_action', 'mytheme_handle_ajax_request');
// 未ログインユーザー用
add_action('wp_ajax_nopriv_my_action', 'mytheme_handle_ajax_request');

function mytheme_enqueue_scripts() {
    wp_enqueue_script('mytheme-js', get_template_directory_uri() . '/js/mytheme.js', array('jquery'), null, true);

    // admin-ajax.php のURLをJSに渡す
    wp_localize_script('mytheme-js', 'ajax_object', array(
        'ajax_url' => admin_url('admin-ajax.php')
    ));
}
add_action('wp_enqueue_scripts', 'mytheme_enqueue_scripts');