# Git and shared hosting deployment

Replace `USER`, `yourdomain.co.za` and the repository name with yours.

## 1. Put the project in git (your Windows machine)

Create an **empty private** repository on GitHub (no README), e.g. `concept254/powerpro`. Then, in the project folder:

```bash
git init -b main
git add .
git status
```

Check the list before committing. `.env`, `vendor/` and `database/database.sqlite` must **not** appear. `composer.lock` **must** appear.

```bash
git commit -m "PowerPro Machines website"
git remote add origin git@github.com:concept254/powerpro.git
git push -u origin main
```

(No SSH key on your PC? Use `https://github.com/concept254/powerpro.git` instead.)

## 2. Check the server

```bash
ssh USER@yourdomain.co.za
php -v          # must be 8.3 or newer
php -m          # needs pdo_mysql, mbstring, openssl, fileinfo, curl, dom, tokenizer, ctype
which composer git
```

If `php -v` is older, find the 8.3 binary. On cPanel it is often `/opt/cpanel/ea-php83/root/usr/bin/php`. Then for this session:

```bash
export PHP=/opt/cpanel/ea-php83/root/usr/bin/php
alias php=$PHP
```

No composer? Install it in your home folder using the commands at https://getcomposer.org/download/ and use `php ~/composer.phar` in place of `composer`.

## 3. Give the server read access to the repository

```bash
ssh-keygen -t ed25519 -f ~/.ssh/powerpro_deploy -N ""
cat ~/.ssh/powerpro_deploy.pub
```

Add that public key on GitHub: repository > Settings > Deploy keys > Add (leave write access off). Then:

```bash
cat >> ~/.ssh/config <<'CFG'
Host github-powerpro
    HostName github.com
    User git
    IdentityFile ~/.ssh/powerpro_deploy
    IdentitiesOnly yes
CFG
chmod 600 ~/.ssh/config
cd ~
git clone git@github-powerpro:concept254/powerpro.git
```

Keep the project in your home folder, **not** inside `public_html`.

## 4. Create the database

In your hosting panel create a MySQL database and a user, and give the user all privileges on it. Note the full names (often prefixed, like `USER_powerpro`).

## 5. Configure

```bash
cd ~/powerpro
cp .env.example .env
nano .env
```

Set these (remove the `DB_CONNECTION=sqlite` line, and quote passwords containing spaces, `#` or `$` in single quotes):

```
APP_ENV=production
APP_DEBUG=false
APP_URL=https://yourdomain.co.za
SESSION_SECURE_COOKIE=true

ADMIN_EMAIL=you@yourdomain.co.za
ADMIN_PASSWORD='a-long-unique-password'

DB_CONNECTION=mysql
DB_HOST=localhost
DB_PORT=3306
DB_DATABASE=USER_powerpro
DB_USERNAME=USER_powerpro
DB_PASSWORD='...'

MAIL_MAILER=smtp
MAIL_HOST=mail.yourdomain.co.za
MAIL_PORT=587
MAIL_USERNAME=no-reply@yourdomain.co.za
MAIL_PASSWORD='...'
MAIL_FROM_ADDRESS=no-reply@yourdomain.co.za
```

## 6. Install

```bash
composer install --no-dev --optimize-autoloader
php artisan key:generate
php artisan migrate --seed --force
php artisan optimize
chmod -R u+rwX storage bootstrap/cache public/uploads
```

## 7. Point the domain at `public/`

**Addon domain or subdomain:** set its document root to `powerpro/public` in the hosting panel.

**Main domain locked to `public_html`:** replace it with a symlink. Look first; this moves the existing site aside.

```bash
cd ~
ls -la public_html              # anything here you still need?
mv public_html public_html.bak
ln -s ~/powerpro/public public_html
```

If `public_html.bak` held `.well-known` or `cgi-bin`, copy them into `powerpro/public`. If the host had a PHP version handler in `public_html/.htaccess`, add those lines to the top of `powerpro/public/.htaccess` on the server, or set the PHP version in the panel.

Select PHP 8.3 for the domain and turn on SSL / force HTTPS in the panel.

## 8. Check the live site

- Home, a product, add to cart, request a quote, WhatsApp button
- `https://yourdomain.co.za/.env` must **not** show your settings
- Sign in at `/admin`, upload one image, then complete the dashboard "Before you go live" list
- Send a test enquiry and confirm the email arrives
- After the first sign-in, remove `ADMIN_PASSWORD` from `.env` and run `php artisan optimize`

Content you added locally is in your SQLite file and `public/uploads`; neither is in git. The live site starts from the seed data.

## 9. Later updates

On your PC: commit and push. On the server:

```bash
cd ~/powerpro && bash deploy.sh
```

Back up regularly: the MySQL database, `public/uploads` and `.env`.

## If something fails

| Symptom | Check |
|---|---|
| Blank page or 500 | `tail -n 50 storage/logs/laravel.log` |
| "requires php >= 8.3" | The command line is using an older PHP (step 2) |
| 403 or a file listing | Document root is not `powerpro/public`, or the host blocks symlinks |
| "Specified key was too long" | Old database version: add `Schema::defaultStringLength(191);` in `AppServiceProvider::boot()`, drop the tables, migrate again |
| `.env` change ignored | `php artisan optimize:clear && php artisan optimize` |

## Adding the heavy equipment products, news and financing page

After `git pull` and `./deploy.sh`:

```bash
$PHP artisan db:seed --class=HeavyEquipmentSeeder --force
$PHP artisan optimize:clear && $PHP artisan optimize
```

It only adds missing rows (matched by slug) and never changes existing data. Safe to run again.
