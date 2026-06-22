# 令和のステップ採用 LP

中小企業向け「令和のステップ採用」のランディングページです。
まずは静的HTML/CSS/JSで制作・確認し、その後WordPressの子テーマへ専用ページとして移植できる構造になっています。

---

## ファイル構成

```
ステップ採用LP/
├── index.html                … 静的版LP（プレビュー・確認用）
├── assets/
│   ├── css/reiwa-step.css     … 全スタイル（接頭辞 reiwa-step- / ルート .reiwa-step-lp にスコープ）
│   ├── js/reiwa-step.js       … 全スクリプト（jQuery非依存・LP配下のみで動作）
│   └── images/                … 画像（事例・写真・OGP）※README.txt参照
├── page-reiwa-step.php        … WordPress 固定ページテンプレート
├── functions-snippet.php      … functions.php へ貼り付ける追加コード（enqueue + ACF）
├── README.md                 … このファイル
└── WORDPRESS-SETUP.md        … WordPress設置手順書
```

---

## 設計方針

- **HTML / CSS / JS を完全分離**。HTML内にスタイルやスクリプトをベタ書きしない。
- すべてのクラスに **`reiwa-step-`** 接頭辞。スタイルはルート要素 **`.reiwa-step-lp`** 配下にスコープし、既存テーマと干渉しない。
- JavaScript は **`.reiwa-step-lp` の範囲内のみ** で動作（他要素に影響しない）。**jQuery 非依存**。
- レスポンシブ対応（PC 1180px基準 / タブレット 〜980px / スマホ 〜680px・390px基準）。
- セマンティックHTML（`header` / `main` / `section` / `article` / `figure` / `footer`）。
- 画像パスは `assets/images/` に集約し、WordPress化時に差し替えやすい。

---

## リンク・動画URLの編集（静的版）

`index.html` 冒頭の **CONFIG ブロック** だけ編集すれば全CTA・動画に反映されます。

```html
<script>
  window.REIWA_STEP_CONFIG = {
    contactUrl:   '#contact', // 問い合わせ/無料相談フォームURL
    lineUrl:      '#',        // 公式LINE URL
    primaryCtaUrl:'#',        // 最終CTAの遷移先（フォーム or LINE）
    youtube1:     '',         // 代表者インタビュー動画（https://www.youtube.com/embed/◯◯◯）
    youtube2:     ''          // スタッフ1日密着動画
  };
</script>
```

- `data-rs-link="contact"` … 問い合わせ系の全ボタンに `contactUrl` を適用
- `data-rs-link="line"` … LINEボタンに `lineUrl` を適用
- `data-rs-link="primary"` … 最終CTAに `primaryCtaUrl` を適用
- `data-rs-video="1" / "2"` … YouTube URLがあれば iframe を自動生成（空ならプレースホルダー表示）

> http(s) で始まるURLは自動的に別タブ（`target="_blank" rel="noopener"`）で開きます。

---

## 画像の差し込み

`assets/images/README.txt` を参照。`index.html` 内の各 `<img>` コメントを有効化して `src="assets/images/..."` を指定します。

| 用途 | 推奨ファイル名 | alt |
|---|---|---|
| セクション8 写真 | feeling.jpg | 実際に一緒に働くスタッフの様子 |
| 導入事例① | case-1.jpg | ベビーシッター会社の登録者数推移 |
| 導入事例② | case-2.jpg | 自社Threadsによる業務委託人材獲得の実績 |
| OGP | ogp.jpg | （`<head>`のog:imageで指定） |

---

## WordPress への移植

詳しい手順は **[WORDPRESS-SETUP.md](WORDPRESS-SETUP.md)** を参照してください。要点のみ：

1. 子テーマに `assets/css` `assets/js` `assets/images` をコピー。
2. `page-reiwa-step.php` を子テーマ直下に置く。
3. `functions-snippet.php` の中身を子テーマの `functions.php` 末尾に貼り付け（CSS/JSは `wp_enqueue_style` / `wp_enqueue_script` で読み込み）。
4. 固定ページを新規作成し、テンプレート「**令和のステップ採用 LP**」を選択。
5. （任意）**ACF** を入れると、下記項目を管理画面から編集できます。

### 管理画面で編集できる項目（ACF）

- 初期導入費 / 月額運用費 / 面談設定費
- 公式LINEのURL / 問い合わせフォームのURL / 最終CTAの遷移先
- YouTube動画2本のURL
- 導入事例（リピーター）/ よくある質問（リピーター）
- セクション8写真・事例画像

> ACF が無くても、テンプレート内のデフォルト値で問題なく表示されます（プラグイン必須ではありません）。

---

## 動作確認

静的版はビルド不要。`index.html` をブラウザで開くだけで確認できます。

```
open index.html      # macOS
```

---

## 注意（コンテンツ面）

- 指示書にある数字・実績のみを使用しています。架空の実績・口コミ・他社ロゴは追加しないでください。
- 助成金や正社員化を「保証する」表現は使用していません。
- 業務委託（請負）と雇用契約（パート・アルバイト・正社員）は明確に区別しています。
