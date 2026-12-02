<?php
/**
 * Theme Functions
 *
 * @package beyond_Tiger_HD
 */

if ( ! function_exists( 'beyond_tiger_setup' ) ) {
	/**
	 * テーマの基本設定を登録します。
	 */
	function beyond_tiger_setup() {
		// 1. 各ページのタイトルタグを自動生成
		add_theme_support( 'title-tag' );

		// 2. HTML5マークアップをサポート
		add_theme_support(
			'html5',
			array(
				'search-form',
				'comment-form',
				'comment-list',
				'gallery',
				'caption',
				'style',
				'script',
			)
		);

		// 3. メインナビゲーションの登録
		register_nav_menus(
			array(
				'main-menu' => 'Main Menu',
			)
		);
	}
}
add_action( 'after_setup_theme', 'beyond_tiger_setup' );

/**
 * スタイルシートとJavaScriptを安全に読み込みます。
 */
function beyond_tiger_scripts() {
	// 4. style.cssの読み込み
	wp_enqueue_style( 'beyond-tiger-style', get_stylesheet_uri(), array(), '1.0.0' );

	// 5. JavaScript（ハンバーガーメニュー・FAQ開閉用）の読み込み
	// 今後のテンプレート分割後にテーマ内JSとして安全に稼働させるため、標準スクリプトとしてキューへ登録します。
	wp_enqueue_script( 'beyond-tiger-main-script', get_template_directory_uri() . '/js/main.js', array(), '1.0.0', true );
}
add_action( 'wp_enqueue_scripts', 'beyond_tiger_scripts' );
