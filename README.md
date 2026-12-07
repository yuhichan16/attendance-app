# COACHTECH 勤怠管理フォーム

勤怠管理フォームの機能を実装したLaravelプロジェクトです。

一般ユーザーは主に以下の内容が可能です。
管理者がログイン後にその内容を確認・管理します。

- 新規会員登録
- ログイン / ログアウト
- 勤怠の打刻 / 勤怠詳細の確認
- 勤怠修正申請 / 申請確認

## 作成者

城 優飛 (タチ ユウヒ)

## 環境構築

Dockerビルド

1. https://github.com/coachtech-prepared-file/Preparedblade-mockcase-Attendance
2. docker-compose up -d --build

- MySQLは、OSによって起動しない場合があるのでそれぞれのPCに合わせて docker-compose.yml ファイルを編集してください。

Laravel環境構築

1. docker-compose exec php bash
2. composer install
3. .env.exampleファイルから.envを作成し、環境変数を変更
4. php artisan key:generate
5. php artisan migrate
6. php artisan db:seed

## 使用技術

- PHP 8.0
- Laravel 10.0
- MySQL 8.0
- nginx
- Docker / Docker Compose / Larael sail
- Vite / tailwiind CSS 3.4
- Laravel Fortify (認証)
- phpMyadmin

<--- 今後プロジェクトを作成しながら追加 --->

## ER図

<--- 作成したER図の画像 --->

## URL

- 開発環境 : http://localhost/
- phpMyadmin : http://localhost:8080/

## 環境構築の手順

1. **リポジトリをクローン**
