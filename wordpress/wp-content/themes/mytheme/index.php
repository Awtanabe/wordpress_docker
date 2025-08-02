<?php
/**
 * メインテンプレート (index.php)
 * 投稿の一覧表示と基本的な WordPress API の使い方サンプル
 */

get_header(); // ヘッダー呼び出し

// 投稿データを取得 (WordPress Loop)
if ( have_posts() ) :
    while ( have_posts() ) :
        the_post(); ?>
        
        <article id="post-<?php the_ID(); ?>">
            <h2><?php the_title(); ?></h2>

            <div class="entry-content">
                <?php the_content(); ?>
            </div>

            <div class="meta">
                <p>公開日: <?php the_time('Y-m-d'); ?></p>
            </div>

            <?php
            // Advanced Custom Fields (ACF) を使ってカスタムフィールドを取得
            if ( function_exists('get_field') ) {
                $custom_value = get_field('test1'); // ACFのフィールド名を指定
                if ( $custom_value ) {
                    echo '<p>ACFカスタムフィールド: ' . esc_html($custom_value) . '</p>';
                }
            }
            ?>
        </article>

    <?php
    endwhile;
else :
    echo '<p>記事がありません。</p>';
endif;

?>

<div style="margin: 30px 0; text-align:center;">
    <button id="sendButton">AJAX送信</button>
</div>

<?php
get_footer(); // フッター呼び出し
