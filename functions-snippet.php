<?php
/**
 * ============================================================
 *  「令和のステップ採用」LP  -  functions.php 追加コード
 * ============================================================
 *  ▼ 使い方
 *   この中身を、子テーマの functions.php の末尾に貼り付けてください。
 *   （ファイルごと上書きしないこと。先頭の <?php は重複させない）
 *
 *  ・CSS / JS を wp_enqueue_* で読み込み（LPテンプレートのときだけ）
 *  ・管理画面で編集する項目を ACF で登録（ACF有効時のみ）
 * ============================================================
 */

if ( ! defined( 'ABSPATH' ) ) { exit; }

/**
 * 1) CSS / JS の読み込み
 *    page-reiwa-step.php（テンプレート名: 令和のステップ採用 LP）の
 *    ページでのみ読み込みます。他ページには影響しません。
 */
function reiwa_step_enqueue_assets() {
	// このテンプレートのページ以外では何もしない
	if ( ! is_page_template( 'page-reiwa-step.php' ) ) {
		return;
	}

	$theme_uri = trailingslashit( get_stylesheet_directory_uri() );
	$theme_dir = trailingslashit( get_stylesheet_directory() );

	// Google Fonts（Noto Sans JP）
	wp_enqueue_style(
		'reiwa-step-fonts',
		'https://fonts.googleapis.com/css2?family=Noto+Sans+JP:wght@400;500;700;900&display=swap',
		array(),
		null
	);

	// LP専用CSS（ファイル更新時刻をバージョンにしてキャッシュ対策）
	$css_path = $theme_dir . 'assets/css/reiwa-step.css';
	wp_enqueue_style(
		'reiwa-step',
		$theme_uri . 'assets/css/reiwa-step.css',
		array( 'reiwa-step-fonts' ),
		file_exists( $css_path ) ? filemtime( $css_path ) : '1.0.0'
	);

	// LP専用JS（フッターで読み込み・jQuery非依存）
	$js_path = $theme_dir . 'assets/js/reiwa-step.js';
	wp_enqueue_script(
		'reiwa-step',
		$theme_uri . 'assets/js/reiwa-step.js',
		array(),
		file_exists( $js_path ) ? filemtime( $js_path ) : '1.0.0',
		true
	);
}
add_action( 'wp_enqueue_scripts', 'reiwa_step_enqueue_assets' );


/**
 * 2) 管理画面で編集する項目（ACF フィールドグループ）
 *    Advanced Custom Fields（無料版でOK）が有効な場合のみ登録します。
 *    固定ページ「令和のステップ採用 LP」テンプレートの編集画面に
 *    入力欄が表示されます。
 *
 *    ※ ACF を使わない場合、この関数は何もしません。
 *      page-reiwa-step.php 側のデフォルト値で正常に表示されます。
 */
function reiwa_step_register_acf_fields() {
	if ( ! function_exists( 'acf_add_local_field_group' ) ) {
		return;
	}

	acf_add_local_field_group( array(
		'key'    => 'group_reiwa_step',
		'title'  => '令和のステップ採用 LP 設定',
		'fields' => array(

			// --- リンク類 ---
			array( 'key' => 'field_rs_contact_url', 'label' => '問い合わせ/無料相談フォームURL', 'name' => 'rs_contact_url', 'type' => 'url', 'placeholder' => 'https://...' ),
			array( 'key' => 'field_rs_line_url', 'label' => '公式LINEのURL', 'name' => 'rs_line_url', 'type' => 'url', 'placeholder' => 'https://lin.ee/...' ),
			array( 'key' => 'field_rs_primary_cta_url', 'label' => '最終CTAの遷移先URL（未入力時はLINE）', 'name' => 'rs_primary_cta_url', 'type' => 'url' ),
			array( 'key' => 'field_rs_contact_form_shortcode', 'label' => '問い合わせフォームのショートコード（例: [contact-form-7 id="123" title="お問い合わせ"]）', 'name' => 'rs_contact_form_shortcode', 'type' => 'text', 'instructions' => '入力すると、最終CTA内にフォームを直接埋め込みます（「フォームで相談する」ボタンはそのフォームへスクロール）。空欄なら、ボタンは上の問い合わせフォームURLへ遷移します。' ),

			// --- 動画 ---
			array( 'key' => 'field_rs_youtube1', 'label' => 'YouTube動画①（代表者インタビュー）埋め込みURL', 'name' => 'rs_youtube1', 'type' => 'url', 'instructions' => '例: https://www.youtube.com/embed/動画ID' ),
			array( 'key' => 'field_rs_youtube2', 'label' => 'YouTube動画②（スタッフ1日密着）埋め込みURL', 'name' => 'rs_youtube2', 'type' => 'url', 'instructions' => '例: https://www.youtube.com/embed/動画ID' ),

			// --- 料金 ---
			array( 'key' => 'field_rs_price_initial_regular', 'label' => '初期導入費・通常価格（取り消し線表示／例: 300,000）', 'name' => 'rs_price_initial_regular', 'type' => 'text', 'default_value' => '300,000' ),
			array( 'key' => 'field_rs_price_initial', 'label' => '初期導入費・キャンペーン価格（先着10社／例: 150,000）', 'name' => 'rs_price_initial', 'type' => 'text', 'default_value' => '150,000' ),
			array( 'key' => 'field_rs_price_monthly', 'label' => '月額運用費（数字のみ／例: 90,000）', 'name' => 'rs_price_monthly', 'type' => 'text', 'default_value' => '90,000' ),
			array(
				'key' => 'field_rs_price_meeting', 'label' => '面談設定費', 'name' => 'rs_price_meeting', 'type' => 'repeater',
				'button_label' => '行を追加', 'layout' => 'table',
				'sub_fields' => array(
					array( 'key' => 'field_rs_meeting_label', 'label' => '区分', 'name' => 'label', 'type' => 'text' ),
					array( 'key' => 'field_rs_meeting_value', 'label' => '金額', 'name' => 'value', 'type' => 'text' ),
				),
			),

			// --- 代表プロフィール ---
			array( 'key' => 'field_rs_profile_role', 'label' => '代表プロフィール：肩書き', 'name' => 'rs_profile_role', 'type' => 'text', 'default_value' => '株式会社be the actress 代表' ),
			array( 'key' => 'field_rs_profile_name', 'label' => '代表プロフィール：氏名', 'name' => 'rs_profile_name', 'type' => 'text', 'default_value' => '弘中 かぐら' ),
			array( 'key' => 'field_rs_profile_text', 'label' => '代表プロフィール：本文（経歴・想い等）', 'name' => 'rs_profile_text', 'type' => 'textarea' ),
			array( 'key' => 'field_rs_profile_image', 'label' => '代表プロフィール：顔写真', 'name' => 'rs_profile_image', 'type' => 'image', 'return_format' => 'url' ),

			// --- 働く人の声 ---
			array( 'key' => 'field_rs_voice_quote', 'label' => '働く人の声：入社を決めた理由', 'name' => 'rs_voice_quote', 'type' => 'textarea' ),
			array( 'key' => 'field_rs_voice_meta', 'label' => '働く人の声：肩書き/お名前（匿名可）', 'name' => 'rs_voice_meta', 'type' => 'text' ),
			array( 'key' => 'field_rs_voice_image', 'label' => '働く人の声：写真（任意）', 'name' => 'rs_voice_image', 'type' => 'image', 'return_format' => 'url' ),

			// --- 画像（任意） ---
			array( 'key' => 'field_rs_feeling_image', 'label' => 'セクション8 写真', 'name' => 'rs_feeling_image', 'type' => 'image', 'return_format' => 'url' ),
			array( 'key' => 'field_rs_case1_image', 'label' => '事例①画像', 'name' => 'rs_case1_image', 'type' => 'image', 'return_format' => 'url' ),
			array( 'key' => 'field_rs_case2_image', 'label' => '事例②画像（指定するとThreadsカードの代わりに表示）', 'name' => 'rs_case2_image', 'type' => 'image', 'return_format' => 'url' ),
			array( 'key' => 'field_rs_threads_avatar', 'label' => '事例②Threadsカードのアバター画像', 'name' => 'rs_threads_avatar', 'type' => 'image', 'return_format' => 'url' ),

			// --- 導入事例（リピーター：使う場合のみ。空ならデフォルト2件を表示） ---
			array(
				'key' => 'field_rs_cases', 'label' => '導入事例（入力するとデフォルトを上書き）', 'name' => 'rs_cases', 'type' => 'repeater',
				'button_label' => '事例を追加', 'layout' => 'block',
				'sub_fields' => array(
					array( 'key' => 'field_rs_case_tag', 'label' => 'ラベル', 'name' => 'tag', 'type' => 'text' ),
					array( 'key' => 'field_rs_case_title', 'label' => '見出し', 'name' => 'title', 'type' => 'text' ),
					array( 'key' => 'field_rs_case_image', 'label' => '画像', 'name' => 'image', 'type' => 'image', 'return_format' => 'url' ),
					array( 'key' => 'field_rs_case_before', 'label' => 'Before', 'name' => 'before_text', 'type' => 'textarea' ),
					array( 'key' => 'field_rs_case_after', 'label' => 'After', 'name' => 'after_text', 'type' => 'textarea' ),
					array( 'key' => 'field_rs_case_impl', 'label' => '実施内容', 'name' => 'impl_text', 'type' => 'textarea' ),
					array( 'key' => 'field_rs_case_result', 'label' => '結果（強調表示）', 'name' => 'result_text', 'type' => 'text' ),
				),
			),

			// --- よくある質問（リピーター：空ならデフォルト6件を表示） ---
			array(
				'key' => 'field_rs_faqs', 'label' => 'よくある質問（入力するとデフォルトを上書き）', 'name' => 'rs_faqs', 'type' => 'repeater',
				'button_label' => '質問を追加', 'layout' => 'block',
				'sub_fields' => array(
					array( 'key' => 'field_rs_faq_q', 'label' => '質問', 'name' => 'question', 'type' => 'text' ),
					array( 'key' => 'field_rs_faq_a', 'label' => '回答', 'name' => 'answer', 'type' => 'textarea' ),
				),
			),
		),

		// 表示条件：このページテンプレートのときだけ
		'location' => array(
			array(
				array( 'param' => 'page_template', 'operator' => '==', 'value' => 'page-reiwa-step.php' ),
			),
		),
	) );
}
add_action( 'acf/init', 'reiwa_step_register_acf_fields' );


/* ============================================================
 *  Salon Loop LP  -  追加コード
 *  page-salon-loop.php（テンプレート名: Salon Loop LP）専用。
 * ============================================================ */

/** 1) CSS / JS の読み込み（Salon Loop LPのページでのみ） */
function salon_loop_enqueue_assets() {
	if ( ! is_page_template( 'page-salon-loop.php' ) ) {
		return;
	}

	$theme_uri = trailingslashit( get_stylesheet_directory_uri() );
	$theme_dir = trailingslashit( get_stylesheet_directory() );

	// Google Fonts（Noto Sans JP + Noto Serif JP）
	wp_enqueue_style(
		'salon-loop-fonts',
		'https://fonts.googleapis.com/css2?family=Noto+Sans+JP:wght@400;500;700;900&family=Noto+Serif+JP:wght@500;700&display=swap',
		array(),
		null
	);

	$css_path = $theme_dir . 'assets/css/salon-loop.css';
	wp_enqueue_style(
		'salon-loop',
		$theme_uri . 'assets/css/salon-loop.css',
		array( 'salon-loop-fonts' ),
		file_exists( $css_path ) ? filemtime( $css_path ) : '1.0.0'
	);

	$js_path = $theme_dir . 'assets/js/salon-loop.js';
	wp_enqueue_script(
		'salon-loop',
		$theme_uri . 'assets/js/salon-loop.js',
		array(),
		file_exists( $js_path ) ? filemtime( $js_path ) : '1.0.0',
		true
	);
}
add_action( 'wp_enqueue_scripts', 'salon_loop_enqueue_assets' );


/** 2) 管理画面で編集する項目（ACF・有効時のみ） */
function salon_loop_register_acf_fields() {
	if ( ! function_exists( 'acf_add_local_field_group' ) ) {
		return;
	}

	acf_add_local_field_group( array(
		'key'    => 'group_salon_loop',
		'title'  => 'Salon Loop LP 設定',
		'fields' => array(
			array( 'key' => 'field_sl_contact_url', 'label' => '問い合わせ/相談フォームURL', 'name' => 'sl_contact_url', 'type' => 'url', 'placeholder' => 'https://...' ),
			array( 'key' => 'field_sl_contact_form_shortcode', 'label' => '問い合わせフォームのショートコード（例: [contact-form-7 id="123"]）', 'name' => 'sl_contact_form_shortcode', 'type' => 'text', 'instructions' => '入力すると、最終CTA内にフォームを直接埋め込みます。空欄なら、ボタンが上のフォームURLへ遷移します。' ),
			array( 'key' => 'field_sl_price', 'label' => '買い切り価格（数字のみ／例: 99,900）', 'name' => 'sl_price', 'type' => 'text', 'default_value' => '99,900' ),
			array( 'key' => 'field_sl_owner_image', 'label' => 'サロンオーナー時代の写真', 'name' => 'sl_owner_image', 'type' => 'image', 'return_format' => 'url', 'instructions' => '未指定なら assets/images/owner.jpg を表示します。' ),
			array( 'key' => 'field_sl_owner_name', 'label' => '代表氏名', 'name' => 'sl_owner_name', 'type' => 'text', 'default_value' => '弘中 かぐら' ),
			array( 'key' => 'field_sl_company', 'label' => '運営会社名', 'name' => 'sl_company', 'type' => 'text', 'default_value' => '株式会社 be the actress' ),
			array( 'key' => 'field_sl_address', 'label' => '住所', 'name' => 'sl_address', 'type' => 'text', 'default_value' => '大阪市西区土佐堀2-1-3' ),
			array( 'key' => 'field_sl_email', 'label' => 'メールアドレス', 'name' => 'sl_email', 'type' => 'text', 'default_value' => 'info@betheactress.com' ),
		),
		'location' => array(
			array(
				array( 'param' => 'page_template', 'operator' => '==', 'value' => 'page-salon-loop.php' ),
			),
		),
	) );
}
add_action( 'acf/init', 'salon_loop_register_acf_fields' );
