<?php
/**
 * Template Name: Salon Loop LP
 * Description: 「Salon Loop」専用ランディングページ（サロン向け経営システム）
 *
 * 子テーマにこのファイルを置き、固定ページのテンプレートとして選択します。
 * ・CSS / JS は functions.php の wp_enqueue_*（functions-snippet.php 参照）で読み込みます。
 * ・管理画面で変更したい項目は ACF（Advanced Custom Fields）で出力しています。
 *   ACF が無い場合でも、下記 sl_field() のデフォルト値で表示が崩れません。
 *
 * @package salon-loop
 */

if ( ! defined( 'ABSPATH' ) ) { exit; }

/** ACF があれば get_field()、無ければデフォルト値を返すヘルパー。 */
if ( ! function_exists( 'sl_field' ) ) {
	function sl_field( $name, $default = '' ) {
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
$sl_contact_url   = sl_field( 'sl_contact_url', '#' );                         // 問い合わせ/相談フォームURL
$sl_form_shortcode = sl_field( 'sl_contact_form_shortcode', '' );              // フォームのショートコード（例: Contact Form 7）
$sl_price         = sl_field( 'sl_price', '99,900' );                          // 買い切り価格（数字のみ）
$sl_company       = sl_field( 'sl_company', '株式会社 be the actress' );        // 運営会社名
$sl_address       = sl_field( 'sl_address', '大阪市西区土佐堀2-1-3' );          // 住所
$sl_email         = sl_field( 'sl_email', 'info@betheactress.com' );           // メール
$sl_owner_name    = sl_field( 'sl_owner_name', '弘中 かぐら' );                 // 代表氏名

$sl_img = trailingslashit( get_stylesheet_directory_uri() ) . 'assets/images/';
$sl_owner_img = sl_field( 'sl_owner_image', $sl_img . 'owner.jpg' );           // サロンオーナー時代の写真

get_header();
?>

<script>
  /* CTAリンク先をPHPからJSへ。salon-loop.js が参照します。 */
  window.SALON_LOOP_CONFIG = {
    contactUrl: <?php echo wp_json_encode( $sl_contact_url ); ?>
  };
</script>

<div class="salon-loop" id="salon-loop-top">

  <!-- ===== header ===== -->
  <header class="sl-hd">
    <div class="wrap hd-inner">
      <a href="#salon-loop-top" class="brand"><span class="mk"><svg width="16" height="16" viewBox="0 0 24 24" fill="none"><path d="M4 12a8 8 0 0 1 13.7-5.6L20 8" stroke="#fff" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/><path d="M20 4v4h-4" stroke="#fff" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/><path d="M20 12a8 8 0 0 1-13.7 5.6L4 16" stroke="#fff" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/><path d="M4 20v-4h4" stroke="#fff" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/></svg></span>Salon&nbsp;Loop</a>
      <a href="<?php echo esc_url( $sl_contact_url ); ?>" data-cta class="hd-cta">気軽に相談する</a>
    </div>
  </header>

  <!-- ===== hero ===== -->
  <section class="hero" id="top">
    <div class="wrap">
      <div class="ey reveal">Salon Loop ｜ サロンのお客様を、ループさせる仕組み</div>
      <h1 class="reveal">サロンは「続ける」か<br>「やめる」かの<span class="hl">二択じゃない</span>。</h1>
      <p class="sub reveal">廃業を経験し、2件のM&amp;Aを成功させた私が届ける、<br>サロンを&ldquo;売れる資産&rdquo;に変えるためのオールインワン経営システム。</p>

      <div class="hero-art reveal">
        <svg viewBox="0 0 460 240" xmlns="http://www.w3.org/2000/svg">
          <path d="M0 240 L200 96 L260 96 L460 240 Z" fill="#E3D3BD"/>
          <path d="M205 96 L218 96 L196 240 L168 240 Z" fill="#CDB694"/>
          <path d="M242 96 L255 96 L292 240 L264 240 Z" fill="#CDB694"/>
          <rect x="228" y="40" width="5" height="60" fill="#8A6F58"/>
          <rect x="156" y="36" width="74" height="22" rx="4" fill="#B0563E"/>
          <rect x="230" y="56" width="74" height="22" rx="4" fill="#7C8B5E"/>
          <text x="193" y="52" font-size="13" fill="#FBF7F2" text-anchor="middle" font-family="sans-serif">やめる</text>
          <text x="267" y="72" font-size="13" fill="#FBF7F2" text-anchor="middle" font-family="sans-serif">続ける</text>
          <circle cx="230" cy="190" r="11" fill="#5A4133"/>
          <path d="M219 232c0-15 5-24 11-24s11 9 11 24z" fill="#5A4133"/>
          <path d="M230 215 C 350 206, 410 188, 448 150" fill="none" stroke="#C89B6A" stroke-width="3.5" stroke-dasharray="8 8" stroke-linecap="round"/>
          <circle cx="448" cy="150" r="9" fill="#C89B6A"/>
          <circle cx="448" cy="150" r="17" fill="none" stroke="#C89B6A" stroke-width="1.5" opacity="0.5"/>
          <text x="430" y="128" font-size="12" fill="#B0563E" text-anchor="middle" font-family="sans-serif" font-weight="bold">第3の道</text>
        </svg>
      </div>

      <div class="hero-badges reveal">
        <div class="hbadge">代表自ら <b>2事業をM&amp;A成功</b></div>
        <div class="hbadge">買い切り <b>¥<?php echo esc_html( $sl_price ); ?></b></div>
        <div class="hbadge">月額固定費 <b>なし</b></div>
      </div>
    </div>
  </section>

  <!-- ===== story ===== -->
  <section class="story" id="story">
    <div class="wrap narrow">
      <div class="sec-ey reveal">MY STORY</div>
      <h2 class="sec-ttl reveal">私は、自分のサロンを<br>たたんでしまいました。</h2>
      <div class="story-card reveal" style="margin-top:36px">
        <figure class="owner-fig">
          <img src="<?php echo esc_url( $sl_owner_img ); ?>" alt="サロンオーナー時代の<?php echo esc_attr( $sl_owner_name ); ?>">
          <figcaption>― サロンオーナー時代の私 ―</figcaption>
        </figure>
        <p>経営が苦しくなったとき、私は「続ける」か「やめる」かの二択しか知らず、結局<strong>たたむ（廃業する）という選択をしてしまいました。</strong></p>
        <p>後になって、サロンにも<strong>「M&amp;A＝第三者に売る」という選択肢があった</strong>ことを知りました。あのとき知っていれば、スタッフもお客様も、積み上げたものも守れたかもしれない——その後悔が、私の原点です。</p>

        <div class="stat-row">
          <div class="stat">
            <div class="num">2</div>
            <div class="lb"><b>事業譲渡を成功</b><br>その後、別事業で実際にM&amp;Aを実現</div>
          </div>
          <div class="stat">
            <div class="num">3rd</div>
            <div class="lb"><b>第3の選択肢</b><br>「たたむ」以外の出口を自ら証明</div>
          </div>
        </div>

        <p>サロンを失った悔しさと、<strong>2度のM&amp;Aを成功させた経験。</strong>その両方を知っているからこそ、確信を持ってお伝えしたいことがあります。</p>
      </div>
    </div>
  </section>

  <!-- ===== quote ===== -->
  <section class="quote">
    <div class="wrap narrow">
      <h2 class="reveal">サロンは「続ける」か<br>「やめる」かの<span class="hl">二択ではありません。</span></h2>
      <p class="q-sub reveal">ただし、ひとつだけ現実があります。<br><strong>オーナーが抜けたら回らないサロンは、売ろうにも売れません。</strong></p>
    </div>
  </section>

  <!-- ===== problem ===== -->
  <section class="prob" id="problem">
    <div class="wrap">
      <div class="sec-ey reveal">THE REAL PROBLEM</div>
      <h2 class="sec-ttl reveal">苦しさの根っこは、<br>いつも「属人化」</h2>
      <p class="sec-lead reveal">買い手が求めるのは「あなた一人で支えている店」ではなく「仕組みで回っている店」。<br>そして属人化は、日々の経営そのものも静かに圧迫しています。</p>

      <div class="prob-grid">
        <div class="pcard reveal">
          <div class="ic"><svg viewBox="0 0 64 64"><circle cx="32" cy="22" r="11" fill="none" stroke="#C89B6A" stroke-width="2.5"/><path d="M14 52c0-10 8-16 18-16s18 6 18 16" fill="none" stroke="#C89B6A" stroke-width="2.5" stroke-linecap="round"/><path d="M44 14l10 10M54 14l-10 10" stroke="#B0563E" stroke-width="2.5" stroke-linecap="round"/></svg></div>
          <h3>オーナー依存</h3>
          <p>オーナーや特定スタッフが抜けると、売上が一気に落ちてしまう。</p>
        </div>
        <div class="pcard reveal">
          <div class="ic"><svg viewBox="0 0 64 64"><rect x="14" y="12" width="36" height="40" rx="4" fill="none" stroke="#C89B6A" stroke-width="2.5"/><path d="M22 24h20M22 32h20M22 40h12" stroke="#C89B6A" stroke-width="2.5" stroke-linecap="round"/><circle cx="46" cy="46" r="10" fill="#FBF7F2" stroke="#B0563E" stroke-width="2.5"/><path d="M46 41v6M43 49h6" stroke="#B0563E" stroke-width="2.5" stroke-linecap="round"/></svg></div>
          <h3>眠る顧客リスト</h3>
          <p>リストはあるのに、最近来なくなったお客様に連絡できていない。</p>
        </div>
        <div class="pcard reveal">
          <div class="ic"><svg viewBox="0 0 64 64"><circle cx="32" cy="32" r="20" fill="none" stroke="#C89B6A" stroke-width="2.5"/><path d="M32 20v12l8 6" stroke="#C89B6A" stroke-width="2.5" stroke-linecap="round" fill="none"/><path d="M48 16l6-6M50 22h8" stroke="#B0563E" stroke-width="2.5" stroke-linecap="round"/></svg></div>
          <h3>手が回らない</h3>
          <p>施術で手一杯。営業・集客・SNSまで、とても時間が足りない。</p>
        </div>
      </div>
    </div>
  </section>

  <!-- ===== bridge ===== -->
  <section class="bridge" id="bridge">
    <div class="wrap">
      <div class="sec-ey reveal">THE BRIDGE</div>
      <h2 class="sec-ttl reveal">&ldquo;今をラクにする&rdquo;ことが、<br>&ldquo;将来の選択肢&rdquo;につながる</h2>
      <p class="sec-lead reveal">属人化をほどくことは、日々の負担を軽くするだけではありません。<br>それは同時に、サロンを「売れる＝価値のある資産」に変える第一歩です。</p>

      <div class="bridge-flow">
        <div class="bnode reveal">
          <div class="step">STEP 01</div>
          <h3>属人化をほどく</h3>
          <p>仕組み化で、誰が対応しても回るサロンへ。</p>
        </div>
        <div class="barrow reveal">→</div>
        <div class="bnode reveal">
          <div class="step">STEP 02</div>
          <h3>日々がラクになる</h3>
          <p>集客もフォローも自動化。施術に集中できる。</p>
        </div>
        <div class="barrow reveal">→</div>
        <div class="bnode fin reveal">
          <div class="step">RESULT</div>
          <h3>&ldquo;売れる&rdquo;サロンに</h3>
          <p>続けるも、譲るも。出口を自分で選べる。</p>
        </div>
      </div>
    </div>
  </section>

  <!-- ===== features ===== -->
  <section class="feat" id="features">
    <div class="wrap">
      <div class="sec-ey reveal">SOLUTION</div>
      <h2 class="sec-ttl reveal">属人化をほどく、<br>オールインワン経営システム</h2>
      <p class="sec-lead reveal">日々の集客・顧客管理・マーケティングを、この画面ひとつに。<br>苦手な作業はシステムが、それでも難しいところは私たちが引き受けます。</p>

      <div class="feat-list">
        <div class="fcard is-core reveal">
          <div class="fic"><svg width="48" height="48" viewBox="0 0 48 48"><rect x="6" y="11" width="36" height="26" rx="4" fill="#F3EADF" stroke="#C89B6A" stroke-width="2"/><path d="M7 13l17 12 17-12" fill="none" stroke="#C89B6A" stroke-width="2"/><circle cx="39" cy="12" r="7" fill="#B0563E"/></svg></div>
          <div class="ftxt">
            <h3>自動リマインドメール <span class="tag">Salon Loop の心臓部</span></h3>
            <p>来店が途絶えたお客様へ、システムが自動でフォローメールを送信。営業が苦手でも、施術で忙しくても、お客様を&ldquo;ループ&rdquo;させ、顧客リストを&ldquo;宝の持ち腐れ&rdquo;にしません。</p>
          </div>
        </div>

        <div class="fcard reveal">
          <div class="fic"><svg width="48" height="48" viewBox="0 0 48 48"><rect x="9" y="6" width="30" height="36" rx="4" fill="#F3EADF" stroke="#C89B6A" stroke-width="2"/><circle cx="24" cy="18" r="5" fill="#C89B6A"/><path d="M15 33c0-5 4-9 9-9s9 4 9 9" fill="none" stroke="#C89B6A" stroke-width="2"/></svg></div>
          <div class="ftxt">
            <h3>顧客カルテ管理 <span class="tag">属人化からの脱却</span></h3>
            <p>お客様一人ひとりの来店履歴・施術内容・好みを一元管理。情報が人ではなくシステムに残るから、誰が対応しても同じ品質を保てます。</p>
          </div>
        </div>

        <div class="fcard reveal">
          <div class="fic"><svg width="48" height="48" viewBox="0 0 48 48"><rect x="6" y="8" width="36" height="32" rx="4" fill="#F3EADF" stroke="#C89B6A" stroke-width="2"/><path d="M11 32l8-9 5 5 7-10 6 8" fill="none" stroke="#C89B6A" stroke-width="2" stroke-linejoin="round"/><circle cx="16" cy="16" r="3" fill="#B0563E"/></svg></div>
          <div class="ftxt">
            <h3>SNS・Web集客を1画面で <span class="tag">マーケ丸ごと</span></h3>
            <p>Instagram・TikTok・YouTube・X・Threadsの投稿と分析、Webページの記事入稿までこの画面から。さらに「どんなキーワードで、どんな企画を出すべきか」の提案まで表示されます。</p>
          </div>
        </div>
      </div>

      <p class="feat-note reveal">※ マーケティングに苦手意識がある方は、記事作成などを <b>私たちが代行</b> することもできます。</p>
    </div>
  </section>

  <!-- ===== price ===== -->
  <section class="price" id="price">
    <div class="wrap">
      <div class="sec-ey reveal">PRICE</div>
      <h2 class="sec-ttl reveal">毎月の固定費で、<br>じわじわ苦しくならない。</h2>
      <div class="price-card reveal">
        <div class="cap">買い切り・追加の月額固定費なし</div>
        <div class="yen"><span class="s">¥</span><span class="n"><?php echo esc_html( $sl_price ); ?></span></div>
        <div class="note">一度の導入で、ずっと使えます。</div>
        <div class="price-incl">
          <span>自動リマインド</span><span>顧客カルテ</span><span>SNS投稿・分析</span><span>記事入稿</span><span>企画提案</span>
        </div>
      </div>
      <p class="price-plus reveal">ご希望のサロン様には、システムを通じた<strong>追加の収益化</strong>のご案内もできます（任意・選ぶ権利は常にサロン様にあります）。詳しくはご相談時にお話しします。</p>
    </div>
  </section>

  <!-- ===== cta ===== -->
  <section class="cta" id="cta">
    <div class="wrap narrow">
      <h2 class="reveal">売り込みは、しません。</h2>
      <p class="reveal">「今をもっとラクにしたい」でも、「いつか手放すときに後悔したくない」でも。<br>かつての私のように二択で悩んでいる方がいたら、一度お話を聞かせてください。<br><strong>無理に商談はしません。まずは相談だけでも大丈夫です。</strong></p>

      <div class="cta-opts">
        <div class="copt reveal">
          <div class="ic">🎓</div>
          <h3>無料オンライン説明会</h3>
          <p>「属人化を脱却する方法」「廃業せずに済むサロンの作り方」を学べる少人数の会。売り込みはありません。</p>
        </div>
        <div class="copt reveal">
          <div class="ic">💬</div>
          <h3>個別の相談</h3>
          <p>もっと詳しく聞きたい方だけ、1対1で。今の悩みでも、将来の出口（M&amp;A）の話でも、どちらでも。</p>
        </div>
      </div>

      <?php if ( $sl_form_shortcode ) : ?>
        <div class="cta-form reveal"><?php echo do_shortcode( $sl_form_shortcode ); ?></div>
      <?php else : ?>
        <a href="<?php echo esc_url( $sl_contact_url ); ?>" data-cta class="cta-btn reveal">気軽に相談してみる →</a>
        <div class="cta-small reveal">フォーム送信・ご返信だけでも大丈夫です。</div>
      <?php endif; ?>
    </div>
  </section>

  <!-- ===== faq ===== -->
  <section class="faq" id="faq">
    <div class="wrap">
      <div class="sec-ey reveal">FAQ</div>
      <h2 class="sec-ttl reveal">よくあるご質問</h2>
      <div class="faq-list">
        <details class="faq-item reveal"><summary class="faq-q">今すぐ売る（M&amp;A）つもりはないのですが、それでも意味はありますか？<span class="pm">＋</span></summary><div class="faq-a">もちろんです。むしろ多くの方が「今をラクにしたい」から始めます。属人化をほどくと日々の経営が軽くなり、その結果として&ldquo;いざというとき売れる状態&rdquo;も手に入る、という順番です。出口は将来の選択肢として持っておくだけで十分です。</div></details>
        <details class="faq-item reveal"><summary class="faq-q">パソコンやSNSが苦手でも使えますか？<span class="pm">＋</span></summary><div class="faq-a">はい。難しい操作の多くはシステムが自動で行います。それでも難しい記事作成などは、私たちが代行することもできますのでご安心ください。</div></details>
        <details class="faq-item reveal"><summary class="faq-q">買い切り<?php echo esc_html( $sl_price ); ?>円のほかに、毎月かかる費用はありますか？<span class="pm">＋</span></summary><div class="faq-a">基本機能は買い切りで、追加の月額固定費はありません。代行など任意のサポートをご希望の場合のみ、別途ご相談となります。</div></details>
        <details class="faq-item reveal"><summary class="faq-q">相談したら、しつこく営業されませんか？<span class="pm">＋</span></summary><div class="faq-a">しません。私たちは無理な商談を行わない方針です。相談はあくまで「お話を聞く・お答えする」場です。合わなければ、それで構いません。</div></details>
      </div>
    </div>
  </section>

  <!-- ===== footer ===== -->
  <footer class="sl-ft">
    <div class="fb">Salon&nbsp;Loop</div>
    <div class="fconcept">サロンのお客様を、ループさせる仕組み。</div>
    <div class="fi">
      運営：<?php echo esc_html( $sl_company ); ?><br>
      <?php echo esc_html( $sl_address ); ?><br>
      Mail：<?php echo esc_html( $sl_email ); ?>
    </div>
    <div class="cp">&copy; <?php echo esc_html( date( 'Y' ) ); ?> <?php echo esc_html( $sl_company ); ?> All rights reserved.</div>
  </footer>

  <!-- ===== sticky mobile cta ===== -->
  <div class="sticky"><a href="<?php echo esc_url( $sl_contact_url ); ?>" data-cta>気軽に相談してみる →</a></div>

</div>

<?php
get_footer();
