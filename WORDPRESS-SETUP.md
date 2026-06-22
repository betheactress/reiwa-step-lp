# WordPress 設置手順書 ―「令和のステップ採用」LP

既存のWordPressサイト（既存テーマ）を**直接編集せず**、子テーマに専用ページとして追加する手順です。

---

## 0. 前提

- 既存テーマが稼働中のWordPressサイト。
- 管理者권限でログインできること。
- FTP / 管理画面のテーマファイルエディター / サーバーのファイルマネージャーのいずれかでファイルを設置できること。
- （任意・推奨）プラグイン **Advanced Custom Fields（ACF）無料版** … 料金・URL・事例・FAQを管理画面から編集したい場合のみ。

---

## 1. 子テーマを用意する

すでに子テーマがある場合はこの手順を飛ばしてください。

子テーマが無い場合、`wp-content/themes/` に新規フォルダ（例：`oya-theme-child`）を作り、最低限の2ファイルを置きます。

**style.css**
```css
/*
Theme Name: 親テーマ Child
Template: 親テーマのフォルダ名
*/
```
> `Template:` は現在有効な**親テーマのフォルダ名**（`wp-content/themes/◯◯`）を正確に記入。

**functions.php**
```php
<?php
add_action( 'wp_enqueue_scripts', function () {
    wp_enqueue_style( 'parent-style', get_template_directory_uri() . '/style.css' );
} );
```

管理画面 → 外観 → テーマ で子テーマを**有効化**します。

---

## 2. ファイルを子テーマへコピーする

子テーマフォルダの直下に、次のように配置します。

```
wp-content/themes/（子テーマ）/
├── page-reiwa-step.php          ← このプロジェクトの page-reiwa-step.php
├── functions.php               ← 既存に「3.」のコードを追記
└── assets/
    ├── css/reiwa-step.css
    ├── js/reiwa-step.js
    └── images/                 ← feeling.jpg / case-1.jpg / case-2.jpg など
```

> `index.html` と `functions-snippet.php` はWordPressへはアップロードしません（参照用）。

---

## 3. functions.php に読み込みコードを追記する

`functions-snippet.php` の中身（先頭の `<?php` を除く本体）を、子テーマの `functions.php` の**末尾に貼り付け**ます。

これにより：

- LPページでのみ `reiwa-step.css` / `reiwa-step.js` が **`wp_enqueue_style` / `wp_enqueue_script`** で読み込まれます（他ページには影響しません）。
- ACFが有効なら、LP用の編集フィールドが固定ページに追加されます。

> 既存の `functions.php` を丸ごと上書きしないでください。`<?php` は重複させないこと。

---

## 4. 固定ページを作成してテンプレートを割り当てる

1. 管理画面 → 固定ページ → 新規追加。
2. タイトル（例：令和のステップ採用）を入力。
3. 右側「ページ属性」→ テンプレート → **「令和のステップ採用 LP」** を選択。
4. パーマリンク（スラッグ）を `reiwa-step` などに設定。
5. 公開。

これで `https://サイトURL/reiwa-step/` でLPが表示されます。

> テンプレートが一覧に出ない場合：`page-reiwa-step.php` の先頭コメント `Template Name: 令和のステップ採用 LP` が残っているか、ファイルが子テーマ直下にあるかを確認してください。

---

## 5.（任意）管理画面から内容を編集する（ACF）

ACFを有効化すると、固定ページ編集画面の下部に「**令和のステップ採用 LP 設定**」が表示されます。編集できる項目：

| 項目 | フィールド |
|---|---|
| 初期導入費 | rs_price_initial（例: `300,000`） |
| 月額運用費 | rs_price_monthly（例: `90,000`） |
| 面談設定費 | rs_price_meeting（区分・金額の行を追加） |
| 公式LINEのURL | rs_line_url |
| 問い合わせフォームのURL | rs_contact_url |
| 最終CTAの遷移先 | rs_primary_cta_url（未入力時はLINE） |
| YouTube動画①② | rs_youtube1 / rs_youtube2（`embed` URL） |
| 導入事例 | rs_cases（リピーター。入力するとデフォルト2件を上書き） |
| よくある質問 | rs_faqs（リピーター。入力するとデフォルト6件を上書き） |
| 問い合わせフォーム | rs_contact_form_shortcode（フォームのショートコード。CTA内に直接埋め込み） |
| 画像 | rs_feeling_image / rs_case1_image / rs_case2_image |

> 入力しない項目はテンプレートのデフォルト値で表示されます。ACF未導入でも崩れません。

### 最終CTAの「LINE」と「フォーム」2択について

最終CTAには **「公式LINEで相談する」** と **「フォームで相談する」** の2ボタンがあります。

- **LINEボタン** … `rs_line_url`（公式LINEのURL）へ遷移します。
- **フォームボタン** … 次の2通りから選べます。

#### パターンA：ページ内にフォームを埋め込む（推奨）
1. プラグイン **Contact Form 7**（または WPForms 等）をインストール・有効化。
2. フォームを作成し、発行されるショートコード（例 `[contact-form-7 id="123" title="お問い合わせ"]`）をコピー。
3. ACF項目 **「問い合わせフォームのショートコード」** に貼り付ける。
4. → 最終CTA内にフォームが表示され、「フォームで相談する」ボタンはそのフォームへスクロールします。

#### パターンB：別の問い合わせページ／外部フォームへ飛ばす
1. ACFの「問い合わせフォームのショートコード」は**空欄**のまま。
2. ACF項目 **「問い合わせフォームURL」**（`rs_contact_url`）に、問い合わせ固定ページや Googleフォーム等のURLを入力。
3. → 「フォームで相談する」ボタンがそのURLへ遷移します。

> ヘッダー・ファーストビュー・スマホ固定の「無料相談はこちら」ボタンは、すべて `rs_contact_url` へ遷移します。

### YouTube URL の形式
共有URL（`https://youtu.be/XXXX`）ではなく**埋め込み用**を使います：
`https://www.youtube.com/embed/XXXX`

---

## 6. 解析タグ（GA / Metaピクセル）

- テーマやプラグイン（例：GA4、Site Kit、PixelYourSite等）で全体に挿入するのが推奨です。
- このLPだけに入れたい場合は、`page-reiwa-step.php` の `get_header()` 直後などに `wp_head` を妨げない形でスニペットを追加してください。

---

## 7. 確認チェックリスト

- [ ] PC・タブレット・スマホで表示崩れがない
- [ ] スマホ下部の固定CTAが表示・動作する
- [ ] ヘッダーのハンバーガーメニューが開閉する
- [ ] FAQアコーディオンが開閉する
- [ ] CTAボタンが問い合わせ/LINEへ遷移する
- [ ] YouTube動画2本が再生できる（URL設定時）
- [ ] 既存テーマの他ページにCSS/JSの影響が出ていない
- [ ] 料金・事例・FAQが意図どおり表示される

---

## トラブルシューティング

| 症状 | 対処 |
|---|---|
| CSSが当たらない | `assets/css/reiwa-step.css` のパス、子テーマ有効化、`is_page_template('page-reiwa-step.php')` の条件を確認 |
| レイアウトが既存テーマで崩れる | 親テーマが `.reiwa-step-lp` 内に強い `!important` を当てていないか確認。基本は接頭辞＋スコープで競合しません |
| テンプレートが選べない | `page-reiwa-step.php` が子テーマ直下にあるか、`Template Name:` コメントが残っているか確認 |
| 動画が出ない | `embed` 形式URLか、ACF/CONFIGに入力されているか確認 |
| ACF欄が出ない | ACF有効化、`acf/init` フック、テンプレート割り当てを確認 |

---

## 付録：Salon Loop LP（サロン向け経営システム）

同じ仕組みで、もう1枚のLP「**Salon Loop**」を追加できます。設置方法は本編と同じです。

### 設置ファイル

```
wp-content/themes/（子テーマ）/
├── page-salon-loop.php          ← このプロジェクトの page-salon-loop.php
├── functions.php                ← functions-snippet.php の「Salon Loop LP 追加コード」も追記
└── assets/
    ├── css/salon-loop.css
    ├── js/salon-loop.js
    └── images/owner.jpg          ← サロンオーナー時代の代表写真
```

### 手順

1. 上記4ファイルを子テーマへコピー（`owner.jpg` は管理画面のメディアからACFで指定してもOK）。
2. `functions-snippet.php` 内の **「Salon Loop LP 追加コード」** ブロックを子テーマ `functions.php` の末尾に追記（reiwa-step 分とは別関数なので併存できます）。
3. 固定ページを新規作成 → ページ属性のテンプレートで **「Salon Loop LP」** を選択 → スラッグ `salon-loop` などで公開。

### ACFで編集できる項目（「Salon Loop LP 設定」）

| 項目 | フィールド |
|---|---|
| 問い合わせ/相談フォームURL | sl_contact_url |
| フォームのショートコード（CTAに直接埋め込み） | sl_contact_form_shortcode |
| 買い切り価格 | sl_price（例: `99,900`） |
| サロンオーナー時代の写真 | sl_owner_image（未指定なら `assets/images/owner.jpg`） |
| 代表氏名 | sl_owner_name |
| 運営会社名 / 住所 / メール | sl_company / sl_address / sl_email |

> ACF未導入でも、テンプレートのデフォルト値（be the actress の情報・¥99,900）で正常表示されます。CTAは `sl_contact_url` を入れるまで `#`（リンク無効）です。
