## アプリケーション概要

- **アプリ名**: coachtech フリマアプリ（Laravel版）
- **概要**: ユーザー登録を行い、商品を出品・閲覧・購入できるフリマアプリです。いいね機能やコメント機能、マイページ（プロフィール編集・出品一覧・購入一覧・いいね一覧）など、要件シートに沿った機能を実装しています。

## 使用技術

- **言語 / フレームワーク**: PHP 8.1, Laravel 8.x, Laravel Fortify
- **インフラ / ミドルウェア**:
  - **Web サーバー**: nginx
  - **AP サーバー**: php-fpm（Docker コンテナ）
  - **DB**: MySQL 8.0
  - **phpMyAdmin**: DB 管理ツール
- **開発環境**: Docker / docker-compose（`docker-compose.yml` に定義）

## 機能一覧

- **認証機能**
  - 会員登録 / ログイン / ログアウト（Laravel Fortify）
  - プロフィール編集（名前・メールアドレス・プロフィール画像・郵便番号・住所・建物名）
- **商品機能**
  - 商品一覧表示（トップページ）
  - 商品名検索
  - カテゴリによる絞り込み
  - マイリストタブ（いいねした商品のみ表示）
  - 商品詳細表示
  - 商品出品（画像アップロード、状態・カテゴリの選択）
  - 売却済み表示（`is_sold` フラグ）
- **購入機能**
  - 購入確認画面の表示
  - 購入処理（支払い方法の選択）
  - 配送先住所の入力 / 変更（セッション保存）
- **マイページ機能**
  - プロフィール編集画面
  - 出品した商品一覧
  - 購入した商品一覧
  - いいねした商品一覧
- **いいね機能**
  - 商品へのいいね / いいね解除
  - 商品詳細画面・マイリストでのいいね数表示
- **コメント機能**
  - 商品へのコメント投稿
  - 商品詳細画面でのコメント一覧表示

## 画面と主なルーティング

※ 詳細は `docs/基本設計書_記入用.tsv` を参照してください。

- **商品一覧画面（トップ）**: `/`  
- **商品一覧（マイリストタブ）**: `/?tab=mylist`  
- **商品詳細**: `/item/{item}`  
- **商品出品フォーム**: `/sell`  
- **商品出品登録**: `POST /items`  
- **購入確認**: `/purchase/{item}`  
- **購入確定**: `POST /purchase/{item}`  
- **送付先住所変更画面**: `/purchase/address/{item}`  
- **送付先住所更新**: `POST /purchase/address/{item}`  
- **マイページトップ**: `/mypage`  
- **プロフィール編集**: `/mypage/profile`  
- **購入した商品一覧**: `/mypage?page=buy` または `/mypage/purchased`  
- **出品した商品一覧**: `/mypage?page=sell` または `/mypage/selling`  
- **いいねした商品一覧**: `/mypage/liked`  
- **いいね登録 / 解除**: `POST /items/{item}/like`, `DELETE /items/{item}/like`  
- **コメント投稿**: `POST /items/{item}/comments`

## ER 図 / テーブル仕様

- **ER 図**: 要件シート「テーブル仕様書」シートの ER 図欄に貼り付けた画像を参照してください。
- **テーブル仕様書**: `docs/テーブル仕様書_記入用.tsv` に、マイグレーションと一致するテーブル定義を記載しています。

## 環境構築手順

### 1. リポジトリの取得

- **既にこのディレクトリが手元にある場合**は、この手順は不要です。

```bash
git clone <このリポジトリのURL>
cd furima
```

### 2. Docker コンテナの起動

```bash
docker-compose up -d --build
```

- アプリケーション: `http://localhost`
- phpMyAdmin: `http://localhost:8080`

### 3. PHP コンテナ内でのセットアップ

```bash
docker-compose exec php bash
cd /var/www

# 依存パッケージのインストール
composer install

# .env 作成（存在しない場合）
cp .env.example .env

# アプリケーションキー生成
php artisan key:generate

# マイグレーション & シーディング
php artisan migrate:fresh --seed

# ストレージへのシンボリックリンク（画像表示用）
php artisan storage:link
```

### 4. ログインについて

- **会員登録画面** `/register` から任意のユーザーを新規作成してログインしてください。  
- 必要であれば、テスト用アカウント情報をここに追記して運用してください。

### 5. メール認証の確認方法（開発用ショートカット）

- 本来は、会員登録後に送信される認証メール内の URL を開いてメール認証を完了します。  
- 開発環境では、次のいずれかの方法でメール認証済み状態を確認できます。
  - `http://localhost:8080`（phpMyAdmin） → `laravel_db` → `users` テーブルで、対象ユーザーの `email_verified_at` に任意の日時（例: `2026-02-24 12:00:00`）を手動で入力して保存する。
  - `src/storage/logs/laravel.log` に出力される認証用 URL をブラウザで開き、メール認証を完了する。

## フォルダ構成（抜粋）

- **`/src`**: Laravel アプリケーション本体
  - **`app/Models`**: `User`, `Item`, `Category`, `Condition`, `Like`, `Comment`, `Purchase` などの Eloquent モデル
  - **`app/Http/Controllers`**: `ItemController`, `PurchaseController`, `LikeController`, `CommentController`, `MypageController` など
  - **`database/migrations`**: 各テーブルのマイグレーション
  - **`resources/views`**: Blade テンプレート（`items/*`, `purchases/*`, `mypage/*` など）
- **`/docker`**: nginx, php, mysql の設定ファイル
- **`/docs`**: 基本設計書・テーブル仕様書の TSV ファイル

## 注意事項

- このアプリケーションは学習用の模擬案件として作成しています。  
- 本番運用を行う場合は、環境変数・認証・バリデーション・セキュリティ設定などを別途見直してください。

