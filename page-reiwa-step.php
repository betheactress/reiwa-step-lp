<?php
/**
 * Template Name: 令和のSTEP採用 LP
 * Description: 「令和のSTEP採用」専用ランディングページ
 *
 * 子テーマにこのファイルを置き、固定ページのテンプレートとして選択します。
 * ・CSS / JS は functions.php の wp_enqueue_* で読み込みます（このファイルには書きません）。
 * ・管理画面で変更したい項目は ACF（Advanced Custom Fields）で出力しています。
 *   ACF が無い場合でも、下記 rs_field() のデフォルト値で表示が崩れないようにしています。
 *
 * @package reiwa-step
 */

if ( ! defined( 'ABSPATH' ) ) { exit; }

/**
 * ACF があれば get_field()、無ければデフォルト値を返すヘルパー。
 */
if ( ! function_exists( 'rs_field' ) ) {
	function rs_field( $name, $default = '' ) {
		if ( function_exists( 'get_field' ) ) {
			$v = get_field( $name );
			if ( $v !== null && $v !== false && $v !== '' ) {
				return $v;
			}
		}
		return $default;
	}
}

/* ===========================================================
   管理画面で変更可能な値（ACFフィールド名 → デフォルト）
   =========================================================== */
$rs_contact_url = rs_field( 'rs_contact_url', 'https://forms.gle/sNSoot4LBe1SWViU7' ); // 問い合わせ/無料相談フォームURL
$rs_line_url    = rs_field( 'rs_line_url', 'https://lin.ee/7ferNNo' );           // 公式LINE URL
$rs_primary_cta = rs_field( 'rs_primary_cta_url', $rs_line_url ); // 最終CTA遷移先
$rs_youtube1    = rs_field( 'rs_youtube1', '' );           // 代表者インタビュー動画 埋め込みURL
$rs_youtube2    = rs_field( 'rs_youtube2', '' );           // スタッフ1日密着動画 埋め込みURL
$rs_form_shortcode = rs_field( 'rs_contact_form_shortcode', '' ); // 問い合わせフォームのショートコード（例: Contact Form 7）。入力するとCTA内にフォームを直接埋め込みます。

$rs_price_initial         = rs_field( 'rs_price_initial', '150,000' );         // 初期導入費（キャンペーン価格）
$rs_price_initial_regular = rs_field( 'rs_price_initial_regular', '300,000' ); // 初期導入費（通常価格・取り消し線表示）
$rs_price_monthly = rs_field( 'rs_price_monthly', '90,000' );  // 月額運用費
$rs_price_meeting = rs_field( 'rs_price_meeting', array(       // 面談設定費（ラベル/金額）
	array( 'label' => '一般職種',           'value' => '1件 10,000円' ),
	array( 'label' => '資格必須職種',       'value' => '1件 15,000〜25,000円' ),
	array( 'label' => '採用難易度の高い職種', 'value' => '1件 20,000〜30,000円' ),
) );

$rs_img = trailingslashit( get_stylesheet_directory_uri() ) . 'assets/images/';

get_header();
?>

<script>
  /* JS用の設定値（CTA / LINE / 動画URL）をPHPから出力。
     reiwa-step.js はこの window.REIWA_STEP_CONFIG を優先して使います。 */
  window.REIWA_STEP_CONFIG = {
    contactUrl:    <?php echo wp_json_encode( $rs_contact_url ); ?>,
    lineUrl:       <?php echo wp_json_encode( $rs_line_url ); ?>,
    primaryCtaUrl: <?php echo wp_json_encode( $rs_primary_cta ); ?>,
    youtube1:      <?php echo wp_json_encode( $rs_youtube1 ); ?>,
    youtube2:      <?php echo wp_json_encode( $rs_youtube2 ); ?>
  };
</script>

<div class="reiwa-step-lp" id="reiwa-step-top">

  <!-- ============================ ヘッダー ============================ -->
  <header class="reiwa-step-header">
    <div class="reiwa-step-wrap reiwa-step-header__inner">
      <a href="#reiwa-step-top" class="reiwa-step-brand"><span class="reiwa-step-brand-mark">令</span>令和のSTEP採用</a>
      <nav class="reiwa-step-nav" aria-label="グローバルナビゲーション">
        <a href="#about">STEP採用とは</a>
        <a href="#flow">導入の流れ</a>
        <a href="#support">支援内容</a>
        <a href="#cases">導入事例</a>
        <a href="#pricing">料金</a>
        <a href="#faq">よくある質問</a>
      </nav>
      <div class="reiwa-step-header-ctas">
        <a href="<?php echo esc_url( $rs_line_url ); ?>" class="reiwa-step-btn reiwa-step-btn--line">
          <svg width="17" height="17" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3.2c-4.6 0-8.4 3-8.4 6.7 0 3.3 3 6.1 7.1 6.6.3 0 .6.1.7.3.1.2.1.6 0 .8l-.1.7c0 .2-.2.8.7.4s4.8-2.8 6.5-4.8c1.1-1.2 1.7-2.4 1.7-4 0-3.7-3.8-6.7-8.2-6.7z" fill="#fff"/></svg>
          LINEで相談
        </a>
        <a href="<?php echo esc_url( $rs_contact_url ); ?>" class="reiwa-step-btn reiwa-step-btn--red">無料相談はこちら</a>
      </div>
      <button class="reiwa-step-hamburger" type="button" aria-label="メニューを開く" aria-expanded="false">
        <span></span><span></span><span></span>
      </button>
    </div>
  </header>

  <main>

    <!-- ===================== ファーストビュー ===================== -->
    <section class="reiwa-step-hero" id="hero">
      <div class="reiwa-step-wrap reiwa-step-hero-grid">
        <div class="reiwa-step-hero-copy">
          <span class="reiwa-step-hero-kicker">中小企業のための、新しい採用のかたち</span>
          <h1 class="reiwa-step-hero-title"><span class="reiwa-step-accent">いきなり正社員はNG!?</span></h1>
          <p class="reiwa-step-hero-sub">面接だけで、長く働ける相手かどうかは分からない。</p>
          <p class="reiwa-step-hero-msg">
            <span class="reiwa-step-hero-big">まずは小さく一緒に働き、良ければ次のSTEPへ。</span>
            業務委託・パート・アルバイトなどから関係を始め、<br>
            実際の仕事を通して、お互いの相性や働き方を確認する。<br><br>
            中小企業のための、新しい段階型人材獲得・採用方式。
            <span class="reiwa-step-hero-brandname">令和のSTEP採用</span>
          </p>
          <div class="reiwa-step-hero-cta">
            <a href="<?php echo esc_url( $rs_contact_url ); ?>" class="reiwa-step-btn reiwa-step-btn--red">無料相談はこちら</a>
            <a href="#about" class="reiwa-step-btn reiwa-step-btn--ghost">令和のSTEP採用を見る</a>
          </div>
          <p class="reiwa-step-hero-foot">
            人柄も、仕事の進め方も、会社との相性も、面接だけですべてを判断することはできません。<br>
            企業と働く人が、実際の仕事を通して少しずつ信頼を育て、双方が良ければ、仕事・勤務時間・役割を広げていきます。
          </p>
        </div>

        <div class="reiwa-step-hero-visual">
          <div class="reiwa-step-hsj-intro">令和の採用は、相互理解。</div>
          <img class="reiwa-step-hero-illust" src="<?php echo esc_url( $rs_img ); ?>hero-hsj.jpg" alt="ホップ：業務委託で単発の仕事から／STEP：パート・アルバイトで6ヶ月お試し／ジャンプ：正社員に昇格。段階的に進むSTEP採用の図">
          <div class="reiwa-step-hero-badges">
            <span class="reiwa-step-chip">
              <svg width="16" height="16" viewBox="0 0 24 24" aria-hidden="true"><defs><linearGradient id="rs-igb" x1="0" y1="1" x2="1" y2="0"><stop offset="0" stop-color="#feda75"/><stop offset=".5" stop-color="#d62976"/><stop offset="1" stop-color="#4f5bd5"/></linearGradient></defs><rect x="2" y="2" width="20" height="20" rx="6" fill="url(#rs-igb)"/><circle cx="12" cy="12" r="4.5" fill="none" stroke="#fff" stroke-width="2"/><circle cx="17.5" cy="6.5" r="1.4" fill="#fff"/></svg>
              Instagram
            </span>
            <span class="reiwa-step-chip">
              <svg width="16" height="16" viewBox="0 0 24 24" fill="#000" aria-hidden="true"><path d="M12.2 22C6.6 22 3 18.3 3 12S6.7 2 12.2 2c3.9 0 6.7 1.7 8.2 5l-2.4 1c-1-2.2-2.8-3.4-5.8-3.4C8.1 4.6 5.6 7.2 5.6 12s2.4 7.4 6.6 7.4c2.4 0 3.9-.9 4.6-2.4-1 .3-2 .4-3 .3-2.7-.2-4.4-1.6-4.3-3.7.1-2 1.9-3.3 4.4-3.2 1.3.1 2.4.5 3.1 1.3.1-1.6-.6-2.7-2.3-3l.5-2c3 .5 4.5 2.5 4.2 5.7v.2c1.1 1 1.6 2.3 1.5 4-.2 2.9-2.6 4.6-6.3 4.6h-.2zm.6-7.3c-1.3-.1-2.1.4-2.1 1.2 0 .7.8 1.2 1.9 1.3 1.6.1 2.6-.6 2.9-2-.7-.4-1.6-.7-2.6-.5z"/></svg>
              Threads
            </span>
          </div>
        </div>
      </div>
    </section>

    <!-- ===================== サービス要約 ===================== -->
    <section class="reiwa-step-section reiwa-step-section--pad reiwa-step-section--soft" id="overview">
      <div class="reiwa-step-wrap">
        <div class="reiwa-step-reveal reiwa-step-center">
          <span class="reiwa-step-eyebrow">ひとことで言うと</span>
          <h2 class="reiwa-step-title">面接だけで決めない採用を、<br>募集から定着まで“丸ごと”。</h2>
          <p class="reiwa-step-lead">「令和のSTEP採用」は、SNS・動画・採用LP・公式LINEなどを手段に、採用の設計から運用・面談設定までを一社でまるごと支援。バラバラに頼む必要はありません。</p>
        </div>
        <div class="reiwa-step-overview">
          <div class="reiwa-step-ov reiwa-step-reveal">
            <div class="reiwa-step-ov-num">1</div>
            <div class="reiwa-step-ov-label">設計する</div>
            <p class="reiwa-step-ov-desc">誰を・どう採るかを、最初に設計します。</p>
            <span class="reiwa-step-ov-means">採用戦略 / 採用LP / 公式LINE / 応募フォーム</span>
          </div>
          <div class="reiwa-step-ov reiwa-step-reveal">
            <div class="reiwa-step-ov-num">2</div>
            <div class="reiwa-step-ov-label">知ってもらう</div>
            <p class="reiwa-step-ov-desc">価値観の合う人と、接点をつくります。</p>
            <span class="reiwa-step-ov-means">SNS / Threads / 動画 / Meta広告</span>
          </div>
          <div class="reiwa-step-ov reiwa-step-reveal">
            <div class="reiwa-step-ov-num">3</div>
            <div class="reiwa-step-ov-label">見極める</div>
            <p class="reiwa-step-ov-desc">まず一緒に働いて相性を確認。良ければ正社員へ。</p>
            <span class="reiwa-step-ov-means">段階採用 / 面談設定 / 内製化支援</span>
          </div>
        </div>
      </div>
    </section>

    <!-- ===================== セクション3 ===================== -->
    <section class="reiwa-step-section reiwa-step-section--pad" id="about">
      <div class="reiwa-step-wrap reiwa-step-reveal">
        <span class="reiwa-step-eyebrow">なぜ「STEP採用」なのか</span>
        <h2 class="reiwa-step-title">会社と人は、面接だけでは分からない。</h2>
        <p class="reiwa-step-subtitle">まずは一緒に仕事をしながら、お互いを知る。</p>
        <div class="reiwa-step-prose reiwa-step-lead" style="max-width:900px">
          <p>履歴書や面接だけで分かるのは、その人のごく一部分です。</p>
          <p>企業側も、応募者の人柄、仕事の進め方、報告や相談の仕方、コミュニケーションの相性まで、短い面接だけで判断することはできません。</p>
          <p>働く側も、求人票や面接だけでは、実際の職場の雰囲気、代表者の考え方、一緒に働く人との関係、働きやすさまで知ることはできません。</p>
          <p>だから、最初から長期雇用だけを前提にするのではなく、まずは小さな仕事や短時間の勤務から、一緒に働いてみる。</p>
          <p>実際の仕事を通してお互いを知り、双方が、</p>
        </div>
        <p class="reiwa-step-quote">「これからも一緒に働きたい」と思えたら、次のSTEPへ進みます。</p>
      </div>
    </section>

    <!-- ===================== セクション4 ===================== -->
    <section class="reiwa-step-section reiwa-step-section--pad reiwa-step-section--soft">
      <div class="reiwa-step-wrap">
        <div class="reiwa-step-reveal">
          <span class="reiwa-step-eyebrow">働き続ける理由は、ひとつではない</span>
          <h2 class="reiwa-step-title">仕事が大変だから辞める。<br>給料が良いから長く働く。<br>それだけではありません。</h2>
          <p class="reiwa-step-lead">働き続けるかどうかには、給与だけでなく、次のような要素も大きく関係します。</p>
          <div class="reiwa-step-mini-grid">
            <div class="reiwa-step-mini-chip">職場の人間関係</div>
            <div class="reiwa-step-mini-chip">働く時間</div>
            <div class="reiwa-step-mini-chip">休日</div>
            <div class="reiwa-step-mini-chip">シフトの自由度</div>
            <div class="reiwa-step-mini-chip">家事や育児との両立</div>
            <div class="reiwa-step-mini-chip">代表者や会社の考え方</div>
            <div class="reiwa-step-mini-chip">自分らしく働けるか</div>
            <div class="reiwa-step-mini-chip">一緒に働く人との相性</div>
          </div>
        </div>

        <div class="reiwa-step-split reiwa-step-reveal" style="margin-top:24px">
          <div class="reiwa-step-card">
            <p class="reiwa-step-card-title">転職した人が前職を辞めた理由</p>
            <p style="font-size:13.5px;color:var(--rs-gray);margin-bottom:18px">男女ともに、「給料」だけでなく人間関係や労働条件が大きな理由になっています。</p>
            <div class="reiwa-step-legend"><span><i class="m"></i>男性</span><span><i class="f"></i>女性</span></div>

            <div class="reiwa-step-bargrp">
              <div class="reiwa-step-bargrp-title">労働時間・休日等の労働条件が悪かった</div>
              <div class="reiwa-step-barline"><span class="reiwa-step-glabel">男性</span><div class="reiwa-step-bar-track"><div class="reiwa-step-bar-fill reiwa-step-bar-fill--male" data-w="67"></div></div><span class="reiwa-step-bnum reiwa-step-bnum--m">8.6%</span></div>
              <div class="reiwa-step-barline"><span class="reiwa-step-glabel">女性</span><div class="reiwa-step-bar-track"><div class="reiwa-step-bar-fill" data-w="100"></div></div><span class="reiwa-step-bnum reiwa-step-bnum--f">12.8%</span></div>
            </div>
            <div class="reiwa-step-bargrp">
              <div class="reiwa-step-bargrp-title">職場の人間関係が好ましくなかった</div>
              <div class="reiwa-step-barline"><span class="reiwa-step-glabel">男性</span><div class="reiwa-step-bar-track"><div class="reiwa-step-bar-fill reiwa-step-bar-fill--male" data-w="70"></div></div><span class="reiwa-step-bnum reiwa-step-bnum--m">9.0%</span></div>
              <div class="reiwa-step-barline"><span class="reiwa-step-glabel">女性</span><div class="reiwa-step-bar-track"><div class="reiwa-step-bar-fill" data-w="91"></div></div><span class="reiwa-step-bnum reiwa-step-bnum--f">11.7%</span></div>
            </div>
            <div class="reiwa-step-bargrp">
              <div class="reiwa-step-bargrp-title">給料等収入が少なかった</div>
              <div class="reiwa-step-barline"><span class="reiwa-step-glabel">男性</span><div class="reiwa-step-bar-track"><div class="reiwa-step-bar-fill reiwa-step-bar-fill--male" data-w="79"></div></div><span class="reiwa-step-bnum reiwa-step-bnum--m">10.1%</span></div>
              <div class="reiwa-step-barline"><span class="reiwa-step-glabel">女性</span><div class="reiwa-step-bar-track"><div class="reiwa-step-bar-fill" data-w="65"></div></div><span class="reiwa-step-bnum reiwa-step-bnum--f">8.3%</span></div>
            </div>

            <div class="reiwa-step-card-callout">特に女性は、「労働条件」と「人間関係」が“給料”を上回る離職理由になっています。</div>
            <p class="reiwa-step-source">出典：厚生労働省「令和6年雇用動向調査」（転職入職者が前職を辞めた理由・個人的理由）</p>
          </div>

          <div class="reiwa-step-card">
            <p class="reiwa-step-card-title">「すぐ辞めたい」は、入社直後から始まっている</p>
            <p style="font-size:13.5px;color:var(--rs-gray);margin-bottom:14px">3年未満で退職した若手への調査では——</p>
            <div class="reiwa-step-bignum"><span class="reiwa-step-num">30.8</span><span class="reiwa-step-unit">%</span></div>
            <p style="font-size:13.5px;color:var(--rs-gray);margin:0 0 20px">退職した若手の<b>約3人に1人</b>が、<b>入社半年未満</b>で離職しています。</p>
            <p style="font-size:12.5px;font-weight:900;color:var(--rs-ink);margin-bottom:10px">入社後に「辞めようかな」と思った時期</p>
            <div class="reiwa-step-bar-row">
              <div class="reiwa-step-bar-label"><span>入社初日</span><span class="reiwa-step-pct">10.2%</span></div>
              <div class="reiwa-step-bar-track"><div class="reiwa-step-bar-fill reiwa-step-bar-fill--gr" data-w="20"></div></div>
            </div>
            <div class="reiwa-step-bar-row">
              <div class="reiwa-step-bar-label"><span>1ヶ月未満</span><span class="reiwa-step-pct">32.9%</span></div>
              <div class="reiwa-step-bar-track"><div class="reiwa-step-bar-fill reiwa-step-bar-fill--gr" data-w="64"></div></div>
            </div>
            <div class="reiwa-step-bar-row">
              <div class="reiwa-step-bar-label"><span>3ヶ月未満</span><span class="reiwa-step-pct">51.0%</span></div>
              <div class="reiwa-step-bar-track"><div class="reiwa-step-bar-fill reiwa-step-bar-fill--gr" data-w="100"></div></div>
            </div>
            <div class="reiwa-step-card-callout">だからこそ、最初から絶対に正社員！と決めず、まずは小さな仕事から相性を確かめる。</div>
            <p class="reiwa-step-source">出典：スタッフサービス・ホールディングス「新卒3年未満で正社員を退職した若年層の意識調査」（2025年6月）</p>
          </div>
        </div>

        <div class="reiwa-step-summary reiwa-step-reveal">
          <p><span class="reiwa-step-summary-big">給与や仕事内容だけで、人は働き続けるわけではありません。</span>
          誰と、どのような時間で、どのように働くのか――面接だけでは分からない部分こそ、長く働けるかを左右します。令和のSTEP採用は、まず一緒に働いて相性を確かめることで、入社後のミスマッチを減らします。</p>
        </div>
      </div>
    </section>

    <section class="reiwa-step-ctaband-section">
      <div class="reiwa-step-wrap">
        <div class="reiwa-step-ctaband reiwa-step-reveal">
          <p class="reiwa-step-ctaband-text">面接だけでは分からないことを、一緒に確かめませんか？</p>
          <div class="reiwa-step-ctaband-btns">
            <a href="<?php echo esc_url( $rs_line_url ); ?>" class="reiwa-step-btn reiwa-step-btn--line">公式LINEで相談</a>
            <a href="<?php echo esc_url( $rs_contact_url ); ?>" class="reiwa-step-btn reiwa-step-btn--white">フォームで相談</a>
          </div>
        </div>
      </div>
    </section>

    <!-- ===================== セクション5 ===================== -->
    <section class="reiwa-step-section reiwa-step-section--pad">
      <div class="reiwa-step-wrap">
        <div class="reiwa-step-reveal reiwa-step-center">
          <span class="reiwa-step-eyebrow">採用設計の出発点</span>
          <h2 class="reiwa-step-title">まず、「なぜ人が必要なのか？」から考えます。</h2>
          <p class="reiwa-step-lead">最初に考えるのは「正社員を何人採るか」ではありません。</p>
        </div>
        <div class="reiwa-step-cards3">
          <div class="reiwa-step-rcard reiwa-step-reveal">
            <div class="reiwa-step-rnum">1</div>
            <h3>なぜ人が必要なのか？</h3>
            <p>「忙しいから、とりあえず正社員を一人採用する」のではなく、現在の業務を整理します。</p>
            <ul class="reiwa-step-ticks">
              <li>どの仕事が不足しているのか</li><li>週に何時間必要なのか</li><li>誰が担当すべき仕事なのか</li><li>社内で行う必要があるのか</li><li>外部に依頼できる仕事なのか</li>
            </ul>
          </div>
          <div class="reiwa-step-rcard reiwa-step-reveal">
            <div class="reiwa-step-rnum">2</div>
            <h3>本当に正社員でなければならないのか？</h3>
            <p>必要な仕事が週に数時間であれば、業務委託や短時間パートで対応できる場合があります。</p>
            <p>一方で、会社の指示を受けながらシフト勤務をする仕事であれば、パート・アルバイトなどの雇用契約が適している場合があります。</p>
            <p>雇用形態を先に決めるのではなく、実際の仕事に必要な時間と働き方から考えます。</p>
          </div>
          <div class="reiwa-step-rcard reiwa-step-reveal">
            <div class="reiwa-step-rnum">3</div>
            <h3>その人は、なぜ働くのか？</h3>
            <ul class="reiwa-step-ticks">
              <li>収入を増やしたい</li><li>子育てと両立したい</li><li>副業として経験を広げたい</li><li>短時間から仕事に復帰したい</li><li>自由度の高い働き方をしたい</li><li>将来的に正社員を目指したい</li><li>この会社や代表者と一緒に働きたい</li>
            </ul>
            <p>企業側の都合だけでなく、働く人が求めていることまで整理し、双方に無理のない関係を設計します。</p>
          </div>
        </div>
      </div>
    </section>

    <!-- ===================== セクション6 ===================== -->
    <section class="reiwa-step-section reiwa-step-section--pad reiwa-step-section--soft">
      <div class="reiwa-step-wrap">
        <div class="reiwa-step-reveal">
          <span class="reiwa-step-eyebrow reiwa-step-eyebrow--ig">令和のSTEP採用とは？</span>
          <h2 class="reiwa-step-title">実際の仕事を通して、相性を確認する採用方式。</h2>
          <p class="reiwa-step-lead">令和のSTEP採用とは、面接だけで人材を見極めようとするのではなく、実際の仕事を通して、企業と働く人が相性・価値観・働き方を確認していく採用方式です。</p>
        </div>
        <div class="reiwa-step-panel reiwa-step-reveal">
          <p style="font-weight:700;color:var(--rs-black)">仕事内容に応じて、最初は次のような形から関係を始めます。</p>
          <div class="reiwa-step-mini-grid">
            <div class="reiwa-step-mini-chip">単発の業務委託</div><div class="reiwa-step-mini-chip">継続的な業務委託</div><div class="reiwa-step-mini-chip">短時間のパート</div><div class="reiwa-step-mini-chip">アルバイト</div><div class="reiwa-step-mini-chip">その他、仕事に合った働き方</div>
          </div>
          <p style="color:var(--rs-gray)">一定の契約期間や確認時期を設け、企業と本人の双方が、次の点を確認します。</p>
          <ul class="reiwa-step-ticks" style="margin-top:16px">
            <li>この仕事を続けたいか</li><li>一緒に働き続けたいか</li><li>働く時間や役割を増やしたいか</li><li>現在の契約・雇用形態が合っているか</li>
          </ul>
          <p style="color:var(--rs-gray);margin-top:18px">双方が継続を希望すれば、担当業務や勤務時間を広げ、必要に応じてパート採用や正社員登用へ進みます。相性が合わなければ、契約内容や法令に沿って、継続しないという判断もできます。</p>
        </div>
      </div>
    </section>

    <!-- ===================== セクション7 ===================== -->
    <section class="reiwa-step-section reiwa-step-section--pad" id="flow">
      <div class="reiwa-step-wrap">
        <div class="reiwa-step-reveal reiwa-step-center">
          <span class="reiwa-step-eyebrow">導入の流れ</span>
          <h2 class="reiwa-step-title">5つのSTEP</h2>
          <p class="reiwa-step-lead">最初の接点から、次のSTEPまで。段階的に関係を育てます。</p>
        </div>
        <div class="reiwa-step-steps">
          <div class="reiwa-step-step reiwa-step-reveal">
            <div class="reiwa-step-step-badge">STEP 1</div>
            <div class="reiwa-step-step-icon"><svg viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg></div>
            <h3>必要な仕事を整理する</h3>
            <p>現在の業務、必要な時間、任せたい役割、人材が必要な理由を整理します。</p>
            <span class="reiwa-step-step-arrow"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg></span>
          </div>
          <div class="reiwa-step-step reiwa-step-reveal">
            <div class="reiwa-step-step-badge">STEP 2</div>
            <div class="reiwa-step-step-icon"><svg viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 3v18h18"/><path d="M7 14l4-4 3 3 5-6"/></svg></div>
            <h3>最初の関わり方を設計する</h3>
            <p>業務委託、パート、アルバイトなど、仕事内容と働き方の実態に合った入口を設計します。</p>
            <span class="reiwa-step-step-arrow"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg></span>
          </div>
          <div class="reiwa-step-step reiwa-step-reveal">
            <div class="reiwa-step-step-badge">STEP 3</div>
            <div class="reiwa-step-step-icon"><svg viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87M16 3.13A4 4 0 0 1 16 11"/></svg></div>
            <h3>実際に一緒に働く</h3>
            <p>一つの仕事や短時間勤務から始め、仕事の進め方、人柄、コミュニケーション、会社との相性を双方で確認します。</p>
            <span class="reiwa-step-step-arrow"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg></span>
          </div>
          <div class="reiwa-step-step reiwa-step-reveal">
            <div class="reiwa-step-step-badge">STEP 4</div>
            <div class="reiwa-step-step-icon"><svg viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg></div>
            <h3>継続について話し合う</h3>
            <p>あらかじめ決めたタイミングで、仕事を継続するか、役割や時間を変更するかを確認します。</p>
            <span class="reiwa-step-step-arrow"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg></span>
          </div>
          <div class="reiwa-step-step reiwa-step-reveal">
            <div class="reiwa-step-step-badge">STEP 5</div>
            <div class="reiwa-step-step-icon"><svg viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M13 2L3 14h7l-1 8 10-12h-7z"/></svg></div>
            <h3>良ければ次のSTEPへ</h3>
            <p>双方にとって無理のない、長く続けられる働き方を一緒に見つけます。</p>
          </div>
        </div>

        <div class="reiwa-step-step-extra reiwa-step-reveal">
          <div class="reiwa-step-step-grid">
            <div>単発業務から継続契約へ</div><div>業務委託の担当範囲を拡大</div><div>業務委託からパート採用へ</div><div>短時間パートから勤務日数を拡大</div><div>パート・アルバイトから正社員へ</div><div>一般スタッフから責任者へ</div>
          </div>
          <div class="reiwa-step-goal">
            全員を正社員にすることが目的ではありません。<br>
            <strong>企業と本人の双方にとって、長く無理なく続けられる働き方を見つけることがゴールです。</strong>
          </div>
        </div>
      </div>
    </section>

    <!-- ===================== 中間CTA① ===================== -->
    <section class="reiwa-step-ctaband-section">
      <div class="reiwa-step-wrap">
        <div class="reiwa-step-ctaband reiwa-step-reveal">
          <p class="reiwa-step-ctaband-text">まずは「なぜ人が必要なのか？」から。<br>無料で相談してみませんか？</p>
          <div class="reiwa-step-ctaband-btns">
            <a href="<?php echo esc_url( $rs_line_url ); ?>" class="reiwa-step-btn reiwa-step-btn--line">公式LINEで相談</a>
            <a href="<?php echo esc_url( $rs_contact_url ); ?>" class="reiwa-step-btn reiwa-step-btn--white">フォームで相談</a>
          </div>
        </div>
      </div>
    </section>

    <!-- ===================== セクション8 ===================== -->
    <section class="reiwa-step-section reiwa-step-section--pad reiwa-step-section--soft">
      <div class="reiwa-step-wrap reiwa-step-reveal">
        <div class="reiwa-step-feeling">
          <figure class="reiwa-step-feeling-photo">
            <?php $rs_feeling = rs_field( 'rs_feeling_image', '' ); if ( $rs_feeling ) : ?>
              <img src="<?php echo esc_url( is_array( $rs_feeling ) ? $rs_feeling['url'] : $rs_feeling ); ?>" alt="実際に一緒に働くスタッフの様子">
            <?php else : ?>
              <figcaption class="reiwa-step-ph-note">［ 写真スロット ］<br>一緒に働くスタッフ／職場の雰囲気が伝わる写真を配置<br>（alt：実際に一緒に働くスタッフの様子）</figcaption>
            <?php endif; ?>
          </figure>
          <div class="reiwa-step-feeling-body">
            <span class="reiwa-step-eyebrow">会社の魅力は、働く時間の中で伝わる</span>
            <h2>素敵な会社ほど、働くうちに好きになる。</h2>
            <p>会社の魅力は、求人票や面接だけですべて伝わるものではありません。実際に一緒に仕事をする中で、こんな気持ちが生まれることがあります。</p>
            <div class="reiwa-step-feeling-quotes">
              <blockquote>「この人と、もっと仕事をしたい」</blockquote>
              <blockquote>「この会社なら長く働けそう」</blockquote>
              <blockquote>「業務委託として始めたけれど、この会社の社員になりたい」</blockquote>
            </div>
            <p>代表者の人柄、一緒に働く人、仕事への考え方、柔軟な働き方。会社の本当の魅力は、一緒に過ごす時間の中で伝わります。</p>
          </div>
        </div>
      </div>
    </section>

    <!-- ===================== 代表プロフィール ===================== -->
    <section class="reiwa-step-section reiwa-step-section--pad" id="profile">
      <div class="reiwa-step-wrap">
        <div class="reiwa-step-reveal reiwa-step-center">
          <span class="reiwa-step-eyebrow">代表プロフィール</span>
          <h2 class="reiwa-step-title">「令和のSTEP採用」を、つくった人。</h2>
        </div>
        <div class="reiwa-step-profile reiwa-step-reveal">
          <figure class="reiwa-step-profile-photo">
            <?php $rs_pimg = rs_field( 'rs_profile_image', '' ); if ( $rs_pimg ) : ?>
              <img src="<?php echo esc_url( is_array( $rs_pimg ) ? $rs_pimg['url'] : $rs_pimg ); ?>" alt="株式会社be the actress 代表 弘中かぐら">
            <?php else : ?>
              <figcaption class="reiwa-step-ph">［ 顔写真スロット ］<br>（alt：代表 弘中かぐら）</figcaption>
            <?php endif; ?>
          </figure>
          <div class="reiwa-step-profile-body">
            <p class="reiwa-step-profile-role"><?php echo esc_html( rs_field( 'rs_profile_role', '株式会社be the actress 代表' ) ); ?></p>
            <p class="reiwa-step-profile-name"><?php echo esc_html( rs_field( 'rs_profile_name', '弘中 かぐら' ) ); ?></p>
            <div class="reiwa-step-profile-text">
              <?php $rs_ptext = rs_field( 'rs_profile_text', '' ); if ( $rs_ptext ) : echo wp_kses_post( wpautop( $rs_ptext ) ); else : ?>
                <p>関西大学卒。2021年に<b>夫・夫の友人との3人で起業。</b>ゲーム機修理・買取（ゲームドクター）、眉毛サロン、中古iPhone販売（リノスマ.com）など複数の事業を立ち上げ、2025年には2事業を譲渡。2026年に株式会社be the actress へ。</p>
                <p>業種は変わっても、<b>SNS・SEO・YouTube・動画・広告で「集客から問い合わせ・継続利用までの仕組み」を構築する力</b>は一貫しています。その経験を採用に応用したのが「令和のSTEP採用」です。</p>
                <p>令和は、就職難と人手不足が同時に起こる、混沌とした時代です。さらにAIが急速に進化し、これからは「人と働くこと」「この会社で働く理由」が、これまで以上に問われていきます。だからこそ、面接だけで決めるのではなく、実際に一緒に働きながらお互いの相性を確かめる採用のかたちを、中小企業に広げていきたいと考えています。</p>
              <?php endif; ?>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- ===================== セクション9 ===================== -->
    <section class="reiwa-step-section reiwa-step-section--pad" id="support">
      <div class="reiwa-step-wrap">
        <div class="reiwa-step-split">
          <div class="reiwa-step-reveal">
            <span class="reiwa-step-eyebrow">なぜ初期設計が重要なのか？</span>
            <h2 class="reiwa-step-title">人を集める前に、採用の仕組みを設計する。</h2>
            <div class="reiwa-step-prose" style="margin-top:22px">
              <p>採用LPやSNSを作るだけでは、人材獲得はうまくいきません。最初に、次のことまで設計します。</p>
            </div>
            <ul class="reiwa-step-ticks" style="margin-top:18px">
              <li>なぜ人が必要なのか</li><li>どの仕事を任せるのか</li><li>本当に正社員が必要なのか</li><li>どのような人と働きたいのか</li><li>働く人は何を求めているのか</li><li>最初はどのような形で関わるのか</li><li>どのタイミングで継続を判断するのか</li><li>将来どのような働き方を目指すのか</li>
            </ul>
            <div class="reiwa-step-callout" style="margin-top:26px">
              そのため、令和のSTEP採用では、<strong>継続運用費よりも初期設計費のウエイトを大きくしています。</strong>
            </div>
          </div>
          <div class="reiwa-step-reveal">
            <div class="reiwa-step-card">
              <p class="reiwa-step-card-title">初期設計に含む内容</p>
              <div class="reiwa-step-design-list">
                <?php
                $rs_design = array( '事業内容・現在の組織のヒアリング','人材が必要な理由の整理','業務の棚卸し','切り出す仕事内容の設計','必要な時間・勤務日数の設計','業務委託・パート・アルバイト等の入口設計','求める人物像の整理','働く人が求める条件の整理','継続確認と次のSTEPの設計','採用コンセプト設計','発信内容・応募導線の設計' );
                foreach ( $rs_design as $rs_d ) : ?>
                  <div class="reiwa-step-design-item"><span class="reiwa-step-design-ic"></span><span><?php echo esc_html( $rs_d ); ?></span></div>
                <?php endforeach; ?>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- ===================== セクション10 ===================== -->
    <section class="reiwa-step-section reiwa-step-section--pad reiwa-step-section--soft">
      <div class="reiwa-step-wrap">
        <div class="reiwa-step-reveal">
          <span class="reiwa-step-eyebrow">バラバラに作るより、丸ごと設計</span>
          <h2 class="reiwa-step-title">採用まわり、丸ごとお任せください。</h2>
          <p class="reiwa-step-lead">採用LP、公式LINE、応募フォーム、SNS、広告、動画を別々の会社へ依頼すると、こんな問題が起こることがあります。</p>
        </div>
        <ul class="reiwa-step-problems reiwa-step-reveal">
          <li>コンセプトが揃わない</li><li>デザインや言葉に統一感がない</li><li>修正のやり取りが増える</li><li>余計な制作費がかかる</li><li>応募までの導線がつながらない</li><li>誰が全体を管理するのか分からなくなる</li>
        </ul>
        <div class="reiwa-step-callout reiwa-step-reveal">
          令和のSTEP採用では、<strong>採用コンセプトの設計から、発信、応募導線、応募者対応までを一体で設計します。</strong>
        </div>
        <div class="reiwa-step-subcard reiwa-step-reveal">
          <h3>すでにお持ちのものがある場合</h3>
          <p>採用LP、公式LINE、応募フォーム、SNSアカウントなどをすでにお持ちの場合は、内容を確認したうえで、制作が不要な項目を初期費用から減額できます。ただし、現在の採用コンセプトや応募導線と合わない場合は、部分修正ではなく再設計をご提案することがあります。</p>
        </div>
      </div>
    </section>

    <!-- ===================== セクション11 ===================== -->
    <section class="reiwa-step-section reiwa-step-section--pad">
      <div class="reiwa-step-wrap">
        <div class="reiwa-step-reveal reiwa-step-center">
          <span class="reiwa-step-eyebrow">STEP採用と相性の良い人材獲得導線</span>
          <h2 class="reiwa-step-title">SNSや動画は、STEP採用を<br>実現するための手段です。</h2>
          <p class="reiwa-step-lead">主役はあくまで「令和のSTEP採用」。SNS・広告・動画・LP・LINEは、価値観の合う人材と接点をつくる手段として組み合わせます。</p>
        </div>
        <div class="reiwa-step-channels">
          <div class="reiwa-step-channel reiwa-step-reveal">
            <div class="reiwa-step-channel-logo">
              <svg viewBox="0 0 24 24" fill="#000" height="32" aria-label="Threads"><path d="M12.2 22C6.6 22 3 18.3 3 12S6.7 2 12.2 2c3.9 0 6.7 1.7 8.2 5l-2.4 1c-1-2.2-2.8-3.4-5.8-3.4C8.1 4.6 5.6 7.2 5.6 12s2.4 7.4 6.6 7.4c2.4 0 3.9-.9 4.6-2.4-1 .3-2 .4-3 .3-2.7-.2-4.4-1.6-4.3-3.7.1-2 1.9-3.3 4.4-3.2 1.3.1 2.4.5 3.1 1.3.1-1.6-.6-2.7-2.3-3l.5-2c3 .5 4.5 2.5 4.2 5.7v.2c1.1 1 1.6 2.3 1.5 4-.2 2.9-2.6 4.6-6.3 4.6h-.2zm.6-7.3c-1.3-.1-2.1.4-2.1 1.2 0 .7.8 1.2 1.9 1.3 1.6.1 2.6-.6 2.9-2-.7-.4-1.6-.7-2.6-.5z"/></svg>
              <span style="font-weight:900;font-size:18px;margin-left:8px;color:#000">Threads</span>
            </div>
            <p>代表者の考え方、仕事への姿勢、会社の日常を発信します。条件だけではなく、人柄や価値観に共感する人材との接点をつくります。</p>
          </div>
          <div class="reiwa-step-channel reiwa-step-reveal">
            <div class="reiwa-step-channel-logo">
              <svg viewBox="0 0 24 24" height="32" aria-label="Instagram"><defs><linearGradient id="rs-ig1" x1="0" y1="1" x2="1" y2="0"><stop offset="0" stop-color="#feda75"/><stop offset=".35" stop-color="#fa7e1e"/><stop offset=".6" stop-color="#d62976"/><stop offset=".8" stop-color="#962fbf"/><stop offset="1" stop-color="#4f5bd5"/></linearGradient></defs><rect x="2" y="2" width="20" height="20" rx="6" fill="url(#rs-ig1)"/><circle cx="12" cy="12" r="4.5" fill="none" stroke="#fff" stroke-width="2"/><circle cx="17.5" cy="6.5" r="1.4" fill="#fff"/></svg>
              <span style="font-weight:900;font-size:18px;margin-left:8px;color:#000">Instagram</span>
            </div>
            <p>職場の雰囲気、仕事内容、一緒に働くスタッフ、働き方を写真や動画で伝えます。</p>
          </div>
          <div class="reiwa-step-channel reiwa-step-reveal">
            <div class="reiwa-step-channel-logo">
              <svg viewBox="0 0 24 24" height="30" aria-label="Meta"><path d="M2.04 12.27C2.04 6.6 6.64 2 12.3 2c5.67 0 10.27 4.6 10.27 10.27 0 5.66-4.6 10.26-10.27 10.26-5.66 0-10.26-4.6-10.26-10.26z" fill="#0081FB"/><path d="M7.9 7.5c-1.6 0-3 1.9-3 4.6 0 1.7.6 2.7 1.6 2.7.9 0 1.4-.6 2.4-2.3l.9-1.6c.2-.4.4-.7.6-1 .3.5.6 1 .9 1.6l1.2 2c.6 1 1.3 1.3 2.1 1.3 1.3 0 2-1.1 2-2.8 0-2.8-1.4-4.5-3-4.5-.9 0-1.6.6-2.4 1.9-.7-1.2-1.4-1.9-2.3-1.9h-1zm.2 1.6c.4 0 .8.4 1.5 1.5l-.7 1.2c-.7 1.2-1 1.5-1.4 1.5-.4 0-.6-.4-.6-1.2 0-1.7.7-3 1.2-3zm6.3 0c.6 0 1.3 1.1 1.3 3 0 .8-.2 1.2-.7 1.2-.4 0-.7-.3-1.3-1.3l-.8-1.4c.7-1.2 1.1-1.5 1.5-1.5z" fill="#fff"/></svg>
              <span style="font-weight:900;font-size:18px;margin-left:8px;color:#0081FB">Meta</span>
              <span style="font-weight:700;font-size:13px;margin-left:6px;color:var(--rs-gray)">広告</span>
            </div>
            <p>地域、年齢、関心などを設定し、募集内容に合う人へ情報を届けます。</p>
            <span class="reiwa-step-tag">広告費は別途実費です</span>
          </div>
          <div class="reiwa-step-channel reiwa-step-reveal">
            <div class="reiwa-step-channel-logo"><span style="font-weight:900;font-size:18px;color:var(--rs-red)">採用LP</span></div>
            <p>令和のSTEP採用の考え方、仕事内容、働き方、会社の価値観、応募方法を一つのページにまとめます。</p>
            <span class="reiwa-step-tag">応募フォーム付きで制作</span>
          </div>
          <div class="reiwa-step-channel reiwa-step-reveal">
            <div class="reiwa-step-channel-logo">
              <svg viewBox="0 0 24 24" height="30" aria-label="LINE"><rect x="2" y="2" width="20" height="20" rx="6" fill="#06C755"/><path d="M12 5.2c-3.9 0-7 2.5-7 5.6 0 2.8 2.5 5.1 5.9 5.5.2 0 .5.1.6.3.1.2 0 .5 0 .6l-.1.6c0 .2-.1.7.6.4.7-.3 4-2.3 5.4-4 .9-1 1.4-2 1.4-3.4 0-3.1-3.1-5.6-6.8-5.6z" fill="#fff"/></svg>
              <span style="font-weight:900;font-size:17px;margin-left:8px;color:#06C755">採用専用公式LINE</span>
            </div>
            <p>応募前の質問、面談案内、自動返信、応募後の連絡を行うための公式LINEを構築します。</p>
          </div>
        </div>
        <div class="reiwa-step-subcard reiwa-step-reveal" style="margin-top:24px">
          <h3>SEO記事（オプション）</h3>
          <p>SEO記事はメイン施策ではなく、中長期的な検索流入や信頼性向上のためのオプションとしてご提案します。</p>
        </div>
      </div>
    </section>

    <section class="reiwa-step-ctaband-section">
      <div class="reiwa-step-wrap">
        <div class="reiwa-step-ctaband reiwa-step-reveal">
          <p class="reiwa-step-ctaband-text">自社に合った発信・採用の設計、まるごとご相談ください。</p>
          <div class="reiwa-step-ctaband-btns">
            <a href="<?php echo esc_url( $rs_line_url ); ?>" class="reiwa-step-btn reiwa-step-btn--line">公式LINEで相談</a>
            <a href="<?php echo esc_url( $rs_contact_url ); ?>" class="reiwa-step-btn reiwa-step-btn--white">フォームで相談</a>
          </div>
        </div>
      </div>
    </section>

    <!-- ===================== セクション12 ===================== -->
    <section class="reiwa-step-section reiwa-step-section--pad reiwa-step-section--soft">
      <div class="reiwa-step-wrap">
        <div class="reiwa-step-reveal reiwa-step-center">
          <span class="reiwa-step-eyebrow">採用LP掲載用の動画制作</span>
          <h2 class="reiwa-step-title">応募する前に、働く姿が見える。</h2>
          <p class="reiwa-step-lead">文章や写真だけでは伝わりにくい、代表者の考え方、仕事内容、職場の雰囲気を動画で伝えます。次の2種類の動画を、採用LPへ掲載するために撮影・編集します。</p>
        </div>
        <div class="reiwa-step-videos">
          <div class="reiwa-step-video reiwa-step-reveal">
            <h3><svg width="24" height="18" viewBox="0 0 24 24" aria-hidden="true"><rect x="1" y="4" width="22" height="16" rx="4" fill="#FF0000"/><path d="M10 8.5l6 3.5-6 3.5z" fill="#fff"/></svg>代表者インタビュー動画</h3>
            <div class="reiwa-step-vframe" data-rs-video="1">
              <?php if ( $rs_youtube1 ) : ?>
                <iframe src="<?php echo esc_url( $rs_youtube1 ); ?>" title="代表者インタビュー動画" loading="lazy" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
              <?php else : ?>
                <div class="reiwa-step-vph"><div class="reiwa-step-vplay"></div><small>YouTube動画 埋め込み枠①</small></div>
              <?php endif; ?>
            </div>
            <ul><li>会社を始めた理由</li><li>事業への思い</li><li>どのような人と働きたいか</li><li>大切にしている価値観</li><li>今後の会社のビジョン</li></ul>
          </div>
          <div class="reiwa-step-video reiwa-step-reveal">
            <h3><svg width="24" height="18" viewBox="0 0 24 24" aria-hidden="true"><rect x="1" y="4" width="22" height="16" rx="4" fill="#FF0000"/><path d="M10 8.5l6 3.5-6 3.5z" fill="#fff"/></svg>スタッフ1日密着動画</h3>
            <div class="reiwa-step-vframe" data-rs-video="2">
              <?php if ( $rs_youtube2 ) : ?>
                <iframe src="<?php echo esc_url( $rs_youtube2 ); ?>" title="スタッフ1日密着動画" loading="lazy" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
              <?php else : ?>
                <div class="reiwa-step-vph"><div class="reiwa-step-vplay"></div><small>YouTube動画 埋め込み枠②</small></div>
              <?php endif; ?>
            </div>
            <ul><li>実際の仕事内容</li><li>1日の流れ</li><li>職場の雰囲気</li><li>一緒に働く人</li><li>シフトや働き方</li><li>求職者が入社前に知りたいこと</li></ul>
          </div>
        </div>
        <div class="reiwa-step-video-note reiwa-step-reveal">
          撮影した動画はYouTubeへアップロードし、採用LP内に埋め込みます。<br>
          これは<b>YouTubeチャンネル運用を主目的としたサービスではありません。</b>採用LPの説得力を高め、応募前に会社への理解を深めてもらうための動画制作です。
        </div>
      </div>
    </section>

    <!-- ===================== セクション13（導入事例 / ACFリピーター対応） ===================== -->
    <section class="reiwa-step-section reiwa-step-section--pad" id="cases">
      <div class="reiwa-step-wrap">
        <div class="reiwa-step-reveal reiwa-step-center">
          <span class="reiwa-step-eyebrow">導入事例</span>
          <h2 class="reiwa-step-title">実際の成果で見る、STEP採用。</h2>
        </div>

        <?php
        /* 管理画面（ACFリピーター rs_cases）があればそれを使用。無ければデフォルト2件。 */
        $rs_cases = array();
        if ( function_exists( 'have_rows' ) && have_rows( 'rs_cases' ) ) {
          while ( have_rows( 'rs_cases' ) ) { the_row();
            $rs_cases[] = array(
              'tag'     => get_sub_field( 'tag' ),
              'title'   => get_sub_field( 'title' ),
              'image'   => get_sub_field( 'image' ),
              'before'  => get_sub_field( 'before_text' ),
              'after'   => get_sub_field( 'after_text' ),
              'impl'    => get_sub_field( 'impl_text' ),
              'result'  => get_sub_field( 'result_text' ),
            );
          }
        }
        if ( empty( $rs_cases ) ) :
          /* ---- デフォルト（静的版と同じ内容）はマークアップで直接出力 ---- */
        ?>
        <article class="reiwa-step-case reiwa-step-reveal">
          <figure class="reiwa-step-case-img reiwa-step-case-graph">
            <div class="reiwa-step-grow">
              <div class="reiwa-step-grow-head">
                <span class="reiwa-step-grow-title">登録者数の推移</span>
                <span class="reiwa-step-grow-badge">▲ 約3.3倍</span>
              </div>
              <div class="reiwa-step-grow-bars">
                <div class="reiwa-step-grow-col">
                  <div class="reiwa-step-grow-val">28<span>名</span></div>
                  <div class="reiwa-step-grow-bar reiwa-step-grow-bar--before" style="height:30%"></div>
                  <div class="reiwa-step-grow-label">支援前<br>（1年半）</div>
                </div>
                <div class="reiwa-step-grow-col">
                  <div class="reiwa-step-grow-val reiwa-step-grow-val--after">92<span>名</span></div>
                  <div class="reiwa-step-grow-bar reiwa-step-grow-bar--after" style="height:100%"></div>
                  <div class="reiwa-step-grow-label">支援開始<br>7か月後</div>
                </div>
              </div>
              <div class="reiwa-step-grow-note">わずか7か月で +64名（約3.3倍）</div>
            </div>
          </figure>
          <div class="reiwa-step-case-body">
            <span class="reiwa-step-case-tag">導入事例1｜ベビーシッター会社</span>
            <h3>資格必須の募集でも、7か月で登録者28名から92名へ。</h3>
            <div class="reiwa-step-ba">
              <div class="reiwa-step-ba-box reiwa-step-ba-box--before">
                <div class="reiwa-step-ba-h">BEFORE</div>
                <ul><li>支援前は1年半で登録者28名</li><li>保育士資格または看護師資格が必要</li><li>WEBマーケティングが苦手で、ほぼリファラル（紹介）採用</li><li>紹介だけの採用に限界を感じていた</li></ul>
              </div>
              <div class="reiwa-step-ba-arrow"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg></div>
              <div class="reiwa-step-ba-box reiwa-step-ba-box--after">
                <div class="reiwa-step-ba-h">AFTER</div>
                <ul><li>支援開始から7か月で登録者92名</li><li>資格が必要な募集でも登録者数を増加</li><li>発信と応募導線を連動させ短期間で成果</li></ul>
              </div>
            </div>
            <div class="reiwa-step-kpi">
              <div class="reiwa-step-k"><div class="reiwa-step-k-v">120<span style="font-size:.5em">人</span></div><div class="reiwa-step-k-l">公式LINE登録</div></div>
              <div class="reiwa-step-k"><div class="reiwa-step-k-v">100<span style="font-size:.5em">人超</span></div><div class="reiwa-step-k-l">フォーム応募</div></div>
              <div class="reiwa-step-k"><div class="reiwa-step-k-v"><span style="font-size:.45em">28→</span><span class="reiwa-step-g">92</span><span style="font-size:.5em">名</span></div><div class="reiwa-step-k-l">厳選して登録（支援前→7か月後）</div></div>
            </div>
            <div class="reiwa-step-result" style="margin-bottom:18px">
              <div class="reiwa-step-result-r">応募の母集団を集めた上で、資格要件を満たす人材をしっかり厳選</div>
            </div>
            <div class="reiwa-step-impl">
              <div class="reiwa-step-impl-h">実施内容</div>
              <div class="reiwa-step-chips"><span>Instagram</span><span>TikTok</span><span>YouTube</span><span>Threads</span><span>Meta広告</span><span>SEO</span><span>採用専用LP</span></div>
            </div>
          </div>
        </article>

        <article class="reiwa-step-case reiwa-step-reveal">
          <?php $rs_c2 = rs_field( 'rs_case2_image', '' ); if ( $rs_c2 ) : ?>
          <figure class="reiwa-step-case-img">
            <img src="<?php echo esc_url( is_array($rs_c2)?$rs_c2['url']:$rs_c2 ); ?>" alt="自社Threadsによる業務委託人材獲得の実績">
          </figure>
          <?php else : ?>
          <figure class="reiwa-step-case-img reiwa-step-case-threads">
            <div class="reiwa-step-thread-card">
              <div class="reiwa-step-thread-top">
                <div>
                  <div class="reiwa-step-thread-name">M&amp;A後の暇人</div>
                  <div class="reiwa-step-thread-handle">shakaifuteki.5</div>
                </div>
                <div class="reiwa-step-thread-avatar">
                  <?php $rs_tav = rs_field( 'rs_threads_avatar', '' ); if ( $rs_tav ) : ?><img src="<?php echo esc_url( is_array($rs_tav)?$rs_tav['url']:$rs_tav ); ?>" alt="代表のThreadsアカウント"><?php endif; ?>
                </div>
              </div>
              <div class="reiwa-step-thread-bio">会食なしで事業成長→売却できました<br>事業売ったら、暇すぎてニート中<br>売るものないのに、マーケ得意です<br>INTJ 内向的なビジネス戦略</div>
              <div class="reiwa-step-thread-tags"><span>M&amp;A</span><span>経営者</span><span>ビジネス</span><span>YouTube</span></div>
              <div class="reiwa-step-thread-foot">
                <span class="reiwa-step-thread-followers">フォロワー 951人<span class="reiwa-step-thread-badge">1,000人未満</span></span>
                <svg width="22" height="22" viewBox="0 0 24 24" fill="#fff" aria-label="Threads"><path d="M12.2 22C6.6 22 3 18.3 3 12S6.7 2 12.2 2c3.9 0 6.7 1.7 8.2 5l-2.4 1c-1-2.2-2.8-3.4-5.8-3.4C8.1 4.6 5.6 7.2 5.6 12s2.4 7.4 6.6 7.4c2.4 0 3.9-.9 4.6-2.4-1 .3-2 .4-3 .3-2.7-.2-4.4-1.6-4.3-3.7.1-2 1.9-3.3 4.4-3.2 1.3.1 2.4.5 3.1 1.3.1-1.6-.6-2.7-2.3-3l.5-2c3 .5 4.5 2.5 4.2 5.7v.2c1.1 1 1.6 2.3 1.5 4-.2 2.9-2.6 4.6-6.3 4.6h-.2zm.6-7.3c-1.3-.1-2.1.4-2.1 1.2 0 .7.8 1.2 1.9 1.3 1.6.1 2.6-.6 2.9-2-.7-.4-1.6-.7-2.6-.5z"/></svg>
              </div>
            </div>
          </figure>
          <?php endif; ?>
          <div class="reiwa-step-case-body">
            <span class="reiwa-step-case-tag">導入事例2｜自社Threads人材獲得</span>
            <h3>Threadsのみ・求人媒体費、広告費0円で、業務委託人材5名以上が参画。</h3>
            <div class="reiwa-step-card-callout">フォロワー951人＝<b>1,000人未満でも採用に成功。</b>フォロワー数の多さより、価値観への共感が人材獲得につながりました。</div>
            <div class="reiwa-step-ba">
              <div class="reiwa-step-ba-box reiwa-step-ba-box--before">
                <div class="reiwa-step-ba-h">BEFORE</div>
                <ul><li>運用媒体はThreadsのみ</li><li>代表者がM&amp;A・起業・仕事について発信</li><li>求人媒体や採用広告は使用していない</li></ul>
              </div>
              <div class="reiwa-step-ba-arrow"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg></div>
              <div class="reiwa-step-ba-box reiwa-step-ba-box--after">
                <div class="reiwa-step-ba-h">AFTER</div>
                <ul><li>業務委託人材5名以上が参画</li><li>現時点で半年以上継続</li><li>うち1名は業務委託からパートとして採用済み</li><li>現在、正社員登用を目指している</li></ul>
              </div>
            </div>
            <div class="reiwa-step-impl" style="margin-bottom:18px">
              <div class="reiwa-step-impl-h">実施内容</div>
              <div class="reiwa-step-chips"><span>Threadsで代表者の考え方や日常を発信</span><span>価値観に共感する人材と接点を獲得</span><span>業務委託として小さな仕事からスタート</span><span>実際の仕事で相性を確認</span></div>
            </div>
            <div class="reiwa-step-result">
              <div class="reiwa-step-result-r">求人媒体費・広告費 0円</div>
              <div class="reiwa-step-result-r">業務委託人材5名以上が半年以上継続</div>
              <div class="reiwa-step-result-r">業務委託 → パート → 正社員登用を目指す</div>
            </div>
            <p class="reiwa-step-source">※本事例は、代表・弘中本人のThreadsアカウントでの実践例です。提供するノウハウを、まず自社で実証しています。</p>
          </div>
        </article>

        <?php else : /* ---- ACF 事例ループ ---- */
          foreach ( $rs_cases as $rc ) : ?>
          <article class="reiwa-step-case reiwa-step-reveal">
            <figure class="reiwa-step-case-img">
              <?php if ( ! empty( $rc['image'] ) ) : $rcimg = is_array($rc['image']) ? $rc['image']['url'] : $rc['image']; ?>
                <img src="<?php echo esc_url( $rcimg ); ?>" alt="<?php echo esc_attr( $rc['title'] ); ?>">
              <?php else : ?>
                <figcaption class="reiwa-step-ph">［ 事例画像 スロット ］</figcaption>
              <?php endif; ?>
            </figure>
            <div class="reiwa-step-case-body">
              <?php if ( $rc['tag'] ) : ?><span class="reiwa-step-case-tag"><?php echo esc_html( $rc['tag'] ); ?></span><?php endif; ?>
              <h3><?php echo esc_html( $rc['title'] ); ?></h3>
              <div class="reiwa-step-ba">
                <div class="reiwa-step-ba-box reiwa-step-ba-box--before"><div class="reiwa-step-ba-h">BEFORE</div><div><?php echo wp_kses_post( wpautop( $rc['before'] ) ); ?></div></div>
                <div class="reiwa-step-ba-arrow"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg></div>
                <div class="reiwa-step-ba-box reiwa-step-ba-box--after"><div class="reiwa-step-ba-h">AFTER</div><div><?php echo wp_kses_post( wpautop( $rc['after'] ) ); ?></div></div>
              </div>
              <?php if ( $rc['impl'] ) : ?><div class="reiwa-step-impl"><div class="reiwa-step-impl-h">実施内容</div><div><?php echo wp_kses_post( wpautop( $rc['impl'] ) ); ?></div></div><?php endif; ?>
              <?php if ( $rc['result'] ) : ?><div class="reiwa-step-result"><div class="reiwa-step-result-r"><?php echo wp_kses_post( $rc['result'] ); ?></div></div><?php endif; ?>
            </div>
          </article>
        <?php endforeach; endif; ?>
      </div>
    </section>

    <!-- ===================== 働く人の声 ===================== -->
    <section class="reiwa-step-section reiwa-step-section--pad" id="voice">
      <div class="reiwa-step-wrap">
        <div class="reiwa-step-reveal reiwa-step-center">
          <span class="reiwa-step-eyebrow">働く人の声</span>
          <h2 class="reiwa-step-title">なぜ、この会社で働こうと思ったのか。</h2>
          <p class="reiwa-step-lead">「令和のSTEP採用」で実際に関わり、今も一緒に働いているスタッフのリアルな声です。</p>
        </div>
        <div class="reiwa-step-voice reiwa-step-reveal">
          <figure class="reiwa-step-voice-photo">
            <?php $rs_vimg = rs_field( 'rs_voice_image', '' ); if ( $rs_vimg ) : ?>
              <img src="<?php echo esc_url( is_array( $rs_vimg ) ? $rs_vimg['url'] : $rs_vimg ); ?>" alt="一緒に働くパートスタッフ">
            <?php else : ?>
              <figcaption class="reiwa-step-ph" style="font-size:12px">［ 写真 ］<br>任意</figcaption>
            <?php endif; ?>
          </figure>
          <div class="reiwa-step-voice-body">
            <blockquote class="reiwa-step-voice-quote"><?php echo wp_kses_post( rs_field( 'rs_voice_quote', '［ ここにパートさんが入社を決めた理由が入ります。ご本人の言葉で。例：「最初は業務委託として少しだけ関わるつもりでしたが、実際に働くうちに……」 ］' ) ); ?></blockquote>
            <p class="reiwa-step-voice-meta"><?php echo esc_html( rs_field( 'rs_voice_meta', '［ 例：週3勤務のパートスタッフ／K.Sさん（匿名・イニシャルも可） ］' ) ); ?></p>
          </div>
        </div>
      </div>
    </section>

    <!-- ===================== 中間CTA② ===================== -->
    <section class="reiwa-step-ctaband-section">
      <div class="reiwa-step-wrap">
        <div class="reiwa-step-ctaband reiwa-step-reveal">
          <p class="reiwa-step-ctaband-text">あなたの会社でも、同じことができるかもしれません。</p>
          <div class="reiwa-step-ctaband-btns">
            <a href="<?php echo esc_url( $rs_line_url ); ?>" class="reiwa-step-btn reiwa-step-btn--line">公式LINEで相談</a>
            <a href="<?php echo esc_url( $rs_contact_url ); ?>" class="reiwa-step-btn reiwa-step-btn--white">フォームで相談</a>
          </div>
        </div>
      </div>
    </section>

    <!-- ===================== セクション14 ===================== -->
    <section class="reiwa-step-section reiwa-step-section--pad reiwa-step-section--soft">
      <div class="reiwa-step-wrap">
        <div class="reiwa-step-subsidy reiwa-step-reveal">
          <span class="reiwa-step-eyebrow">キャリアアップ助成金</span>
          <h2 class="reiwa-step-title">パート・アルバイトから正社員へ。<br>条件が合えば、助成金を活用できることも。</h2>
          <p class="reiwa-step-lead">パート・アルバイトなどの非正規雇用からスタートし、一定の要件を満たしたうえで正社員へ転換した場合、キャリアアップ助成金の正社員化コースを活用できる可能性があります。採用だけで終わらず、将来の正社員登用まで見据えた人材計画を設計します。</p>
          <div class="reiwa-step-subsidy-notes">
            <p>※キャリアアップ助成金には、キャリアアップ計画、就業規則、雇用期間、賃金増額、正社員転換後の雇用期間など、複数の要件があります。</p>
            <p>※業務委託は雇用契約ではないため、業務委託期間がそのまま助成金の対象となる雇用期間になるものではありません。</p>
            <p>※受給を保証するものではありません。制度の詳細は、社労士または管轄の労働局へご確認ください。</p>
          </div>
        </div>
      </div>
    </section>

    <!-- ===================== セクション15（料金） ===================== -->
    <section class="reiwa-step-section reiwa-step-section--pad" id="pricing">
      <div class="reiwa-step-wrap">
        <div class="reiwa-step-reveal reiwa-step-center">
          <span class="reiwa-step-eyebrow">料金プラン</span>
          <h2 class="reiwa-step-title">令和のSTEP採用 料金プラン</h2>
          <p class="reiwa-step-lead">基本は「まるごと支援」。必要な施策だけを部分的に頼むこともできます。<br>契約期間：6ヶ月〜／価格はすべて税別</p>
        </div>

        <div class="reiwa-step-mainplan reiwa-step-reveal">
          <div class="reiwa-step-mainplan-info">
            <div class="reiwa-step-mainplan-name">採用導線まるごと支援</div>
            <p class="reiwa-step-mainplan-sub">設計〜運用〜面談まで一気通貫。これ一つで、採用が回ります。</p>
            <div class="reiwa-step-mainplan-price">月額 180,000<span>円（税別）</span></div>
            <div class="reiwa-step-mainplan-meta">初期費用なし（採用LP込み）　／　面談獲得 1件 1万円</div>
            <div class="reiwa-step-mainplan-cta">
              <a href="#" class="reiwa-step-btn reiwa-step-btn--line" data-rs-link="line">公式LINEで相談</a>
              <a href="#" class="reiwa-step-btn reiwa-step-btn--red" data-rs-link="contact">フォームで相談</a>
            </div>
          </div>
          <div class="reiwa-step-mainplan-feat">
            <div class="reiwa-step-mainplan-feat-h">含まれるもの（フルパッケージ）</div>
            <ul class="reiwa-step-feat">
              <li>採用SNS運用（Threads・Instagram）</li><li>採用専用 長尺動画制作</li><li>採用SEO記事</li><li>Meta広告 運用</li><li>採用LP構築</li><li>採用公式LINE構築</li><li>応募フォーム構築</li><li>LINE／フォーム一次返信</li><li>面談日程調整</li><li>AIを活用した内製化支援</li>
            </ul>
            <p class="reiwa-step-mainplan-note">※広告費は別途実費。※撮影は3ヶ月に1回まで。※面談設定は月3件まで含み、4件目以降は職種に応じて別途。</p>
          </div>
        </div>

        <p class="reiwa-step-subplan-lead reiwa-step-reveal">必要な施策だけを、部分的に頼むことも可能です</p>
        <div class="reiwa-step-pricing">
          <div class="reiwa-step-price reiwa-step-reveal">
            <div class="reiwa-step-price-name">Threadsプラン</div>
            <div class="reiwa-step-price-value">月額 29,000<span class="reiwa-step-tax">円（税別）</span></div>
            <div class="reiwa-step-price-initial">＋ 初期セットアップ 90,000円<span>採用LP・応募フォーム・公式LINE 構築</span></div>
            <div class="reiwa-step-price-meeting-line">面談獲得 <b>1件 2万円</b></div>
            <div class="reiwa-step-price-divider"></div>
            <ul class="reiwa-step-feat">
              <li>Threads運用（代表・職場の考え方を発信）</li><li>価値観に共感する人材との接点づくり</li><li>投稿・コンテンツ制作</li>
            </ul>
            <div class="reiwa-step-price-note">広告に頼らず、コストを抑えたい方の入口に。</div>
          </div>
          <div class="reiwa-step-price reiwa-step-reveal">
            <div class="reiwa-step-price-name">Instagram × Meta広告プラン</div>
            <div class="reiwa-step-price-value">月額 59,000<span class="reiwa-step-tax">円（税別）</span></div>
            <div class="reiwa-step-price-initial">＋ 初期セットアップ 90,000円<span>採用LP・応募フォーム・公式LINE 構築</span></div>
            <div class="reiwa-step-price-meeting-line">面談獲得 <b>1件 2万円</b></div>
            <div class="reiwa-step-price-divider"></div>
            <ul class="reiwa-step-feat">
              <li>採用ショート動画・リール運用</li><li>Meta広告 配信設計・運用・改善</li><li>投稿・コンテンツ制作</li>
            </ul>
            <div class="reiwa-step-price-note">※Instagramは広告併用が前提。<b>広告費は別途実費</b>（Meta社へ直接・当社の利益ではありません）。</div>
          </div>
          <div class="reiwa-step-price reiwa-step-reveal">
            <div class="reiwa-step-price-name">Metaフルプラン</div>
            <div class="reiwa-step-price-value">月額 90,000<span class="reiwa-step-tax">円（税別）</span></div>
            <div class="reiwa-step-price-initial">＋ 初期セットアップ 90,000円<span>採用LP・応募フォーム・公式LINE 構築</span></div>
            <div class="reiwa-step-price-meeting-line">面談獲得 <b>1件 1.5万円</b></div>
            <div class="reiwa-step-price-divider"></div>
            <ul class="reiwa-step-feat">
              <li>Threads運用</li><li>Instagram運用（ショート動画・リール）</li><li>Meta広告 運用</li><li>投稿・コンテンツ制作</li><li>応募数・面談数の確認／改善提案</li>
            </ul>
            <div class="reiwa-step-price-note">※広告費は別途実費です。</div>
          </div>
        </div>

        <div class="reiwa-step-subcard reiwa-step-meeting-detail reiwa-step-reveal" style="margin-top:24px">
          <div>
            <h3>面談獲得（面談設定費）について</h3>
            <div class="reiwa-step-countbox reiwa-step-countbox--yes">
              <h4>カウントするケース</h4>
              <ul><li>実際に面談が実施された場合</li><li>面談後に企業側が不採用と判断した場合</li><li>面談日時確定後、企業側の都合でキャンセルした場合</li><li>企業側の都合で日時変更した場合</li><li>面談後に応募者が辞退した場合</li></ul>
            </div>
            <div class="reiwa-step-countbox reiwa-step-countbox--no">
              <h4>カウントしないケース</h4>
              <ul><li>応募者都合による面談前の辞退</li><li>応募者都合による面談キャンセル</li><li>応募者の無断欠席</li><li>応募者都合で日時変更となり、まだ面談が実施されていない場合</li></ul>
            </div>
            <p class="reiwa-step-price-foot">企業側の都合で日時を変更し、その後面談を実施した場合も、同一応募者につき合計1件としてカウントします。</p>
          </div>
          <div class="reiwa-step-meeting-rates">
            <h4>職種別の面談設定費（目安）</h4>
            <div class="reiwa-step-meeting">
              <div class="reiwa-step-meeting-row"><span class="reiwa-step-meeting-lab">資格必須職種</span><span class="reiwa-step-meeting-val">1件 15,000〜25,000円</span></div>
              <div class="reiwa-step-meeting-row"><span class="reiwa-step-meeting-lab">採用難易度の高い職種</span><span class="reiwa-step-meeting-val">1件 20,000〜30,000円</span></div>
            </div>
            <p class="reiwa-step-price-foot">※面談設定費は職種により変わります。上記は目安です。</p>
          </div>
        </div>

        <p class="reiwa-step-compare-note">※価格はすべて税別。初期セットアップ費（採用LP・応募フォーム・公式LINE）は部分プランに別途。広告費はすべて別途実費（Meta社へ直接お支払いいただく実費で、当社の利益ではありません）。契約期間は6ヶ月〜。</p>
      </div>
    </section>

    <!-- ===================== 採用手段の比較 ===================== -->
    <section class="reiwa-step-section reiwa-step-section--pad reiwa-step-section--soft" id="compare">
      <div class="reiwa-step-wrap">
        <div class="reiwa-step-reveal reiwa-step-center">
          <span class="reiwa-step-eyebrow">採用手段の比較</span>
          <h2 class="reiwa-step-title">他の採用手段と、何が違うのか。</h2>
          <p class="reiwa-step-lead">同じ「採用にかけるお金」でも、“何が自社に残るか”“会社の魅力が伝わるか”が大きく変わります。</p>
        </div>
        <div class="reiwa-step-compare">
          <div class="reiwa-step-cmp reiwa-step-reveal">
            <div class="reiwa-step-cmp-head">有料の人材紹介</div>
            <div class="reiwa-step-cmp-cost"><b>理論年収の30〜35%／1名</b><span>年収400万円なら 約120〜140万円／1名</span></div>
            <ul class="reiwa-step-cmp-list">
              <li class="is-ng">採用LP・動画・SNSなどの資産が自社に残らない</li>
              <li class="is-ng">会社の価値観や普段の空気感が伝わりにくい</li>
              <li class="is-ng">入社するまで一緒に働いて相性を見られない</li>
            </ul>
          </div>
          <div class="reiwa-step-cmp reiwa-step-reveal">
            <div class="reiwa-step-cmp-head">採用媒体（Indeed等）</div>
            <div class="reiwa-step-cmp-cost"><b>クリック課金・月 数万〜30万円程度</b><span>運用次第で応募数・採用単価は変動</span></div>
            <ul class="reiwa-step-cmp-list">
              <li class="is-ng">掲載が終わると、載せた情報は残らない</li>
              <li class="is-ng">条件中心で、他社との差別化・人柄が伝わりにくい</li>
              <li class="is-ng">基本は面接のみでの判断になりやすい</li>
            </ul>
          </div>
          <div class="reiwa-step-cmp reiwa-step-cmp--own reiwa-step-reveal">
            <div class="reiwa-step-cmp-head">令和のSTEP採用</div>
            <div class="reiwa-step-cmp-cost"><b>月29,000円〜（税別）</b><span>続けるほど、LP・動画・SNS・LINEが自社の資産に</span></div>
            <ul class="reiwa-step-cmp-list">
              <li class="is-ok">採用LP・動画・SNS・公式LINEが自社に残り続ける</li>
              <li class="is-ok">発信と動画で、会社の価値観・空気感が伝わる</li>
              <li class="is-ok">まず業務委託・パート等で一緒に働き、相性を確認できる</li>
              <li class="is-ok">最終的には内製化（自社運用）の支援も可能 ※助成金を活用できる場合があります</li>
            </ul>
          </div>
        </div>
        <p class="reiwa-step-compare-note">※人材紹介手数料は想定（理論）年収の30〜35%が一般的な相場。Indeed等はクリック課金で月額上限を任意設定。いずれも時期・職種・運用により変動します。</p>
      </div>
    </section>

    <!-- ===================== 中間CTA③ ===================== -->
    <section class="reiwa-step-ctaband-section">
      <div class="reiwa-step-wrap">
        <div class="reiwa-step-ctaband reiwa-step-reveal">
          <p class="reiwa-step-ctaband-text">まずは月29,000円から、お気軽にご相談ください。</p>
          <div class="reiwa-step-ctaband-btns">
            <a href="<?php echo esc_url( $rs_line_url ); ?>" class="reiwa-step-btn reiwa-step-btn--line">公式LINEで相談</a>
            <a href="<?php echo esc_url( $rs_contact_url ); ?>" class="reiwa-step-btn reiwa-step-btn--white">フォームで相談</a>
          </div>
        </div>
      </div>
    </section>

    <!-- ===================== セクション16 ===================== -->
    <section class="reiwa-step-section reiwa-step-section--pad reiwa-step-section--soft">
      <div class="reiwa-step-wrap">
        <div class="reiwa-step-reveal reiwa-step-center">
          <span class="reiwa-step-eyebrow">こんな企業におすすめ</span>
          <h2 class="reiwa-step-title">ひとつでも当てはまれば、ご相談ください。</h2>
        </div>
        <div class="reiwa-step-reco">
          <?php
          $rs_reco = array( 'いきなり正社員を採用することに不安がある','面接だけで人材を判断することに限界を感じている','ミスマッチや早期離職を減らしたい','必要な仕事から小さく人材を増やしたい','業務委託やパート人材も含めて探したい','SNSで会社の人柄や価値観を発信したい','子育て中の人や短時間勤務人材とも一緒に働きたい','将来の正社員候補を実務を通して見極めたい','採用LPやLINE、SNSを丸ごと任せたい','小さくチームづくりを始めたい' );
          foreach ( $rs_reco as $rs_r ) : ?>
            <div class="reiwa-step-reco-item reiwa-step-reveal"><span class="reiwa-step-reco-check"></span><span><?php echo esc_html( $rs_r ); ?></span></div>
          <?php endforeach; ?>
        </div>
      </div>
    </section>

    <section class="reiwa-step-ctaband-section">
      <div class="reiwa-step-wrap">
        <div class="reiwa-step-ctaband reiwa-step-reveal">
          <p class="reiwa-step-ctaband-text">気になったら、まずは話だけでも聞いてみてください。</p>
          <div class="reiwa-step-ctaband-btns">
            <a href="<?php echo esc_url( $rs_line_url ); ?>" class="reiwa-step-btn reiwa-step-btn--line">公式LINEで相談</a>
            <a href="<?php echo esc_url( $rs_contact_url ); ?>" class="reiwa-step-btn reiwa-step-btn--white">フォームで相談</a>
          </div>
        </div>
      </div>
    </section>

    <!-- ===================== セクション17（FAQ / ACFリピーター対応） ===================== -->
    <section class="reiwa-step-section reiwa-step-section--pad" id="faq">
      <div class="reiwa-step-wrap">
        <div class="reiwa-step-reveal reiwa-step-center">
          <span class="reiwa-step-eyebrow">よくある質問</span>
          <h2 class="reiwa-step-title">よくあるご質問</h2>
        </div>
        <div class="reiwa-step-faq">
          <?php
          $rs_faqs = array();
          if ( function_exists( 'have_rows' ) && have_rows( 'rs_faqs' ) ) {
            while ( have_rows( 'rs_faqs' ) ) { the_row();
              $rs_faqs[] = array( 'q' => get_sub_field( 'question' ), 'a' => get_sub_field( 'answer' ) );
            }
          }
          if ( empty( $rs_faqs ) ) {
            $rs_faqs = array(
              array( 'q' => '正社員採用を否定するサービスですか？', 'a' => 'いいえ。正社員採用そのものを否定するものではありません。最初から正社員が必要な仕事もあります。令和のSTEP採用では、なぜ人が必要なのか、仕事内容や必要な時間を整理したうえで、適切な入口を設計します。' ),
              array( 'q' => '必ず業務委託から始める必要がありますか？', 'a' => 'ありません。会社の指示を受けながら、決められた時間や場所で働く仕事は、最初からパート・アルバイトなどの雇用契約が適している場合があります。' ),
              array( 'q' => '絶対に社員にしなければいけないですか？', 'a' => 'いいえ。業務委託のまま、パートのままでももちろん大丈夫です。全員を正社員にすることが目的ではありません。御社とご本人にとって合った形態を、よく話し合って決めていただけますと幸いです。' ),
              array( 'q' => 'すでに採用LPや公式LINEがあります。', 'a' => '現在の内容を確認し、活用できる場合は初期費用から減額します。コンセプトや応募導線が合っていない場合は、修正または再設計をご提案します。' ),
              array( 'q' => 'キャリアアップ助成金は必ず利用できますか？', 'a' => '受給を保証するものではありません。就業規則、雇用期間、賃金、転換制度などの要件があるため、社労士や管轄の労働局へ確認が必要です。' ),
              array( 'q' => 'SNSだけで必ず応募が来ますか？', 'a' => 'SNSはあくまで人材と接点をつくるための手段です。仕事内容、会社の魅力、募集条件、地域、広告費などによって結果は異なります。発信だけではなく、採用LP、動画、LINE、応募フォームまで含めて導線を改善します。' ),
              array( 'q' => '面談後に不採用にしても費用は発生しますか？', 'a' => '面談が実施された場合は、採用・不採用にかかわらず面談設定費が発生します。' ),
            );
          }
          foreach ( $rs_faqs as $rs_f ) : ?>
            <div class="reiwa-step-faq-item reiwa-step-reveal">
              <button class="reiwa-step-faq-q" type="button"><span class="reiwa-step-faq-mark">Q</span><span class="reiwa-step-faq-qt"><?php echo esc_html( $rs_f['q'] ); ?></span><span class="reiwa-step-faq-plus"></span></button>
              <div class="reiwa-step-faq-a"><div class="reiwa-step-faq-inner"><?php echo wp_kses_post( $rs_f['a'] ); ?></div></div>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    </section>

    <!-- ===================== セクション18 ===================== -->
    <section class="reiwa-step-final" id="contact">
      <div class="reiwa-step-wrap reiwa-step-reveal">
        <h2>いきなり正社員を募集する前に、<br>まずは「なぜ人が必要なのか？」を整理しませんか。</h2>
        <p>貴社の仕事、組織、必要な人材、働き方を確認し、貴社に合った「令和のSTEP採用」をご提案します。</p>
        <div class="reiwa-step-final-buttons">
          <a href="<?php echo esc_url( $rs_line_url ); ?>" class="reiwa-step-btn reiwa-step-btn--line reiwa-step-btn--lg"<?php echo ( strpos( $rs_line_url, 'http' ) === 0 ) ? ' target="_blank" rel="noopener"' : ''; ?>>
            <svg width="22" height="22" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3.2c-4.6 0-8.4 3-8.4 6.7 0 3.3 3 6.1 7.1 6.6.3 0 .6.1.7.3.1.2.1.6 0 .8l-.1.7c0 .2-.2.8.7.4s4.8-2.8 6.5-4.8c1.1-1.2 1.7-2.4 1.7-4 0-3.7-3.8-6.7-8.2-6.7z" fill="#fff"/></svg>
            公式LINEで相談する
          </a>
          <a href="<?php echo esc_url( $rs_form_shortcode ? '#reiwa-step-form' : $rs_contact_url ); ?>" class="reiwa-step-btn reiwa-step-btn--white reiwa-step-btn--lg">フォームで相談する</a>
        </div>
        <p class="reiwa-step-final-sub">現在の採用状況や、任せたい仕事が整理できていない段階でもご相談いただけます。<br>ご相談は、使いやすい方をお選びください。</p>

        <?php if ( $rs_form_shortcode ) : ?>
        <div class="reiwa-step-formbox" id="reiwa-step-form">
          <?php echo do_shortcode( $rs_form_shortcode ); ?>
        </div>
        <?php endif; ?>
      </div>
    </section>

  </main>

  <!-- ============================ フッター ============================ -->
  <footer class="reiwa-step-footer">
    <div class="reiwa-step-wrap">
      <div class="reiwa-step-brand"><span class="reiwa-step-brand-mark">令</span>令和のSTEP採用</div>
      <p>面接だけで正社員採用を決めず、まずは小さな仕事から一緒に働き、双方の相性を確認する段階型採用支援。</p>
      <nav class="reiwa-step-footer-links" aria-label="フッターナビゲーション">
        <a href="#about">STEP採用とは</a>
        <a href="#flow">導入の流れ</a>
        <a href="#support">支援内容</a>
        <a href="#cases">導入事例</a>
        <a href="#pricing">料金</a>
        <a href="#faq">よくある質問</a>
        <a href="<?php echo esc_url( $rs_contact_url ); ?>">無料相談</a>
      </nav>
      <dl class="reiwa-step-company">
        <div><dt>会社名</dt><dd>株式会社be the actress</dd></div>
        <div><dt>代表者</dt><dd>弘中かぐら</dd></div>
        <div><dt>所在地</dt><dd>大阪市西区土佐堀2-1-3</dd></div>
      </dl>
      <p class="reiwa-step-copy">© <span data-rs-year></span> 株式会社be the actress｜令和のSTEP採用. All rights reserved.</p>
    </div>
  </footer>

  <div class="reiwa-step-mobile-cta">
    <a href="<?php echo esc_url( $rs_contact_url ); ?>" class="reiwa-step-btn reiwa-step-btn--red">無料相談はこちら</a>
    <a href="#about" class="reiwa-step-btn reiwa-step-btn--ghost">詳しく見る</a>
  </div>

</div><!-- /.reiwa-step-lp -->

<?php
get_footer();
