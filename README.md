# 🎓 Talabalar boshqaruv tizimi (PHP + PDO)

PHP da **PDO** yordamida ma'lumotlar bazasi bilan ishlashni ko'rsatuvchi o'quv loyihasi.
TATU "Multimedia texnologiyalari" kafedrasi, "Web dasturlashga kirish" fani, mustaqil ish (20-variant).

## Imkoniyatlar

- 📋 Talabalar ro'yxatini ko'rish (READ)
- ➕ Yangi talaba qo'shish (CREATE)
- ✏️ Talaba ma'lumotlarini tahrirlash (UPDATE)
- 🗑️ Talabani o'chirish, tasdiqlash bilan (DELETE)
- ✅ Server tomonida tekshirish (validatsiya)

## Texnologiyalar

PHP, PDO, MySQL, HTML, CSS, XAMPP

## Xavfsizlik

- Barcha so'rovlar **Prepared Statements** orqali bajariladi (SQL Injection dan himoya)
- Sahifaga chiqariladigan matnlar `htmlspecialchars()` bilan qayta ishlanadi (XSS dan himoya)
- URL dan kelgan `id` butun songa (`int`) o'tkaziladi

## Fayllar

| Fayl | Vazifasi |
|------|----------|
| `config.php` | Bazaga PDO orqali ulanish |
| `index.php` | Talabalar ro'yxati |
| `qoshish.php` | Talaba qo'shish formasi |
| `tahrirlash.php` | Talabani tahrirlash |
| `ochirish.php` | Talabani o'chirish |
| `style.css` | Dizayn |

## Ishga tushirish

1. **XAMPP** ni o'rnating va **Apache** hamda **MySQL** ni ishga tushiring.
2. Loyihani yuklab oling:
   ```
   git clone https://github.com/RayhonaSayfiddinova/pdo-amaliyot.git
   ```
3. Papkani `C:\xampp\htdocs\` ichiga joylang.
4. `http://localhost/phpmyadmin` da quyidagi SQL kodni bajaring:

   ```sql
   CREATE DATABASE IF NOT EXISTS pdo_db
     CHARACTER SET utf8 COLLATE utf8_general_ci;
   USE pdo_db;

   CREATE TABLE IF NOT EXISTS students (
       id       INT AUTO_INCREMENT PRIMARY KEY,
       ism      VARCHAR(50) NOT NULL,
       familiya VARCHAR(50) NOT NULL,
       yosh     INT         NOT NULL,
       guruh    VARCHAR(20) NOT NULL
   );
   ```
5. Brauzerda oching: `http://localhost/pdo-amaliyot/index.php`

### XAMPP siz (PHP o'rnatilgan bo'lsa)

Loyiha papkasida:

```
php -S localhost:8000
```

so'ng `http://localhost:8000/index.php` ni oching. MySQL baribir ishlab turishi kerak.

## Sozlamalar

Baza ma'lumotlari `config.php` da:

```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'pdo_db');
define('DB_USER', 'root');
define('DB_PASS', '');
```

## Muallif

**Sayfiddinova Rayhona**, TATU, Kompyuter injiniringi
