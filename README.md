# mocktest2
## 環境構築
git clone https://github.com/hiroka-like-flowers/mocktest2.git
docker-compose up -d --build
docker-compose exec php bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan db:seed
## 環境開発
ユーザー側登録画面:http://localhost:8087/register
ユーザー側ログイン:http://localhost:8087/login
管理者側ログイン:http://localhost:8087/admin/login
phpMyAdmin:http://localhost:8088
## テストユーザー
ユーザー側: mail(reina.n@coachtech.com)
           password(password)
管理者側:mail(admin@coachtech.com)
        password(password)
## 実行環境
php:8.2-fpm
nginx:1.21.1
mysql:8.0.26
Laravel Framework 8.83.29
## ER図
![alt text](image.png)
