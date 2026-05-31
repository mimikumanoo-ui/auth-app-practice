# auth-app-practice

## 概要
COACHTECH 教材 Tutorial 10-1「認証機能 ハンズオン演習」で作成した成果物です。
Laravel Fortifyを使用して、ユーザー登録・ログイン機能を持つ認証アプリケーションを作成しました。

## 使用技術
- PHP 8.x
- Laravel 10.x
- Laravel Fortify（認証）
- MySQL

## 学んだこと
- Fortifyを用いた認証機能（ログイン・登録）の構築手順
- フォームリクエストを用いたバリデーションの役割分担
- 認証が必要なページに対するミドルウェアによるアクセス制限

## 動作確認
1. プロジェクトをクローンし、`sail up` でコンテナを起動
2. `php artisan migrate` でデータベーステーブルを作成
3. ブラウザで `/register` にアクセスし、ユーザー登録ができることを確認
4. 登録した情報で `/login` からログインし、`/dashboard` に移動