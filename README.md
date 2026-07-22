# Web Tool Dashboard Template
PHP (PDO / MySQL) とピュアCSSで構築された、**ダークモード対応の汎用Webツール・SaaS開発用スターターキット**です。
レスポンシブなダッシュボードレイアウト、セッションベースのログイン・ログアウト認証、データベース/テーブルの自動初期化機能を備えています。

## 🚀 特長
- **自動DB初期化**: 初回アクセス時に指定データベース、テーブル、初期管理者ユーザー（`admin`）を自動生成。
- **ダークモードUI**: CSS変数（Custom Properties）を用いた洗練されたダークテーマデザイン。
- **セッション認証ガード**: 未ログインユーザーの直接アクセスを保護するセッション管理。
- **軽量・依存関係なし**: 外部ライブラリ（BootstrapやNode.js等）に依存せず、PHPと標準CSSのみで軽量・高速に動作。
- **モジュール化**: ヘッダー、フッター、サイドバーなどの共通パーツを分離した保守性の高いディレクトリ構成。

## 📁 ディレクトリ構成
```text
webtool/
├── assets/
│   ├── css/
│   │   └── style.css       # ダークモード統合CSS
│   └── img/                # 画像アセット用ディレクトリ
├── inc/
│   ├── db.php              # PDO接続 & DB/テーブル自動生成スクリプト
│   ├── header.php          # 共通ヘッダー（ログインガード・セッション管理）
│   ├── sidebar.php         # 共通左サイドバーナビゲーション
│   └── footer.php          # 共通フッター
├── index.php               # メインダッシュボード画面
├── login.php               # ログイン処理・ログイン画面
└── logout.php              # ログアウト処理
```

## ⚙️ 動作環境
* **Web Server**: Apache (XAMPP / MAMP / 独自サーバー)
* **PHP**: 7.4 以上 (8.x 推奨)
* **Database**: MySQL 5.7+ / MariaDB 10.2+

## 🛠️ セットアップ & 使い方

### 1. リポジトリのクローン / 配置
ローカル開発環境（例: XAMPPの `htdocs` 配下）に配置します。
```bash
cd C:\xampp\htdocs
git clone <repository-url> webtool
```

### 2. データベース接続設定の確認・変更
必要に応じて `inc/db.php` 内の接続情報を変更してください。（デフォルト設定は以下の通りです）
```php
$host   = 'localhost';$user   = 'root';
$pass   = '0000';$dbname = 'webtool';
```

### 3. アプリケーションの起動
1. Apache および MySQL サーバーを起動します。
2. ブラウザで以下のURLにアクセスします。
`http://localhost/webtool/login.php`

> **Note**: 初回アクセス時に `webtool` データベース、`users` テーブル、および初期管理者ユーザーが自動構築されます。

## 🔑 デフォルトログイン情報
初回ログイン時は以下の初期アカウントをご使用ください。

* **ユーザー名**: `admin`
* **パスワード**: `admin123`

## 🎨 デザインのカスタマイズ
カラーパレットやテーマの修正は `assets/css/style.css` の `:root` セクションで一括管理されています。

```css
:root {
    --bg-base: #18191a;         /* 全体背景色 */
    --bg-surface: #242526;      /* カード・コンテナ背景色 */
    --bg-sidebar: #1c1e21;      /* サイドバー背景色 */
    --accent-color: #007bff;    /* メインアクセントカラー */
    --accent-light: #2684ff;    /* ハイライト・リンクカラー */
    /* ... */
}

```

## 📄 ライセンス
MIT License
