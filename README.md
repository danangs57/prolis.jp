### 技術・FW
- Laravel  11.29.0 (PHP  8.3)
- MySQL 8.3

### Dockerによるローカル環境構築手順
```
# dockerビルド・構築
docker-compose up -d --build
# dockerコンテナの中に入る
docker compose exec app bash
# .env作成
cp .env.example .env
composer install
npm install
php artisan key:generate
php artisan storage:link
composer install
```

### ローカルURL
○ サイト
https://localhost
※ .envのAPP_PORTを変更している場合
https://localhost:{APP_PORTの値}

○ phpMyAdmin
http://localhost:8083/index.php?route=/database/structure&db=will_app

ssh dev-0823@dev-0823.sakura.ne.jp
パスワードは、メールの⭐️月に保存してある
