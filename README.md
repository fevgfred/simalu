# Sistem Informasi Desa - Website Landing Page

Website landing page sistem informasi desa yang dibangun dengan Laravel dan Tailwind CSS. Platform ini menyediakan informasi lengkap tentang desa termasuk berita, agenda, sejarah, wisata, UMKM, dan berbagai informasi penting lainnya.

## 🎨 Fitur Utama

### Halaman Tersedia:
1. **Beranda (Home)** - Halaman utama dengan:
   - Carousel berita terbaru
   - Highlight berita desa
   - Agenda desa mendatang
   - Sambutan kepala desa
   - Sejarah desa singkat
   - Peta wilayah desa
   - Potensi desa
   - Highlight wisata desa
   - Produk unggulan UMKM
   - Highlight galeri desa

2. **Berita Desa** - Daftar berita dengan pagination
3. **Agenda Desa** - Jadwal kegiatan desa
4. **Sejarah Desa** - Riwayat dan budaya desa
5. **Wilayah Desa** - Pembagian wilayah administrasi dengan peta
6. **UMKM Desa** - Usaha mikro kecil menengah lokal
7. **Wisata Desa** - Destinasi wisata
8. **Statistik Desa** - Data demografi dan statistik
9. **Galeri Desa** - Koleksi foto kegiatan
10. **Struktur Pemerintahan** - Informasi aparat pemerintahan desa

## 🎯 Spesifikasi Desain

### Palet Warna:
- **Primary**: #36d4ad (Hijau Muda)
- **Secondary**: #86cde5 (Biru Muda)
- **Accent**: #60a6dd (Biru)

### Font:
- **Heading**: Rubik
- **Paragraph**: Plus Jakarta Sans

### Framework & Tools:
- **Backend**: Laravel 12
- **Frontend**: Tailwind CSS
- **Database**: SQLite
- **Google Fonts**: Rubik, Plus Jakarta Sans

## 📦 Instalasi & Setup

### Requirements:
- PHP 8.2+
- Composer
- Node.js & npm
- Laravel 12

### Langkah Instalasi:

1. **Clone atau buka project**
   ```bash
   cd d:\Ngoding\simalu2
   ```

2. **Install dependencies**
   ```bash
   composer install
   npm install
   ```

3. **Setup environment**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Create database & run migrations**
   ```bash
   php artisan migrate
   ```

5. **Seed sample data**
   ```bash
   php artisan db:seed
   ```

6. **Build Tailwind CSS**
   ```bash
   npm run dev
   ```

7. **Start development server**
   ```bash
   php artisan serve
   ```

8. **Open browser**
   - Akses: http://127.0.0.1:8000

## 📁 Struktur Project

```
simalu2/
├── app/
│   ├── Http/
│   │   └── Controllers/
│   │       ├── PageController.php
│   │       ├── NewsController.php
│   │       ├── AgendaController.php
│   │       └── GalleryController.php
│   └── Models/
│       ├── News.php
│       ├── Agenda.php
│       ├── History.php
│       ├── Gallery.php
│       ├── Tourism.php
│       ├── UMKM.php
│       ├── Statistic.php
│       ├── GovernmentStructure.php
│       ├── Region.php
│       └── Setting.php
├── database/
│   ├── migrations/
│   │   └── [migration files]
│   └── seeders/
│       ├── NewsSeeder.php
│       ├── AgendaSeeder.php
│       ├── HistorySeeder.php
│       ├── GallerySeeder.php
│       ├── TourismSeeder.php
│       ├── UMKMSeeder.php
│       ├── StatisticSeeder.php
│       └── GovernmentStructureSeeder.php
├── resources/
│   ├── css/
│   │   └── app.css
│   ├── js/
│   │   └── app.js
│   └── views/
│       ├── layouts/
│       │   └── app.blade.php
│       ├── pages/
│       │   ├── history.blade.php
│       │   ├── regions.blade.php
│       │   ├── umkm.blade.php
│       │   ├── tourism.blade.php
│       │   ├── statistics.blade.php
│       │   ├── government.blade.php
│       │   └── gallery.blade.php
│       ├── news/
│       │   └── index.blade.php
│       ├── agenda/
│       │   └── index.blade.php
│       ├── gallery/
│       │   └── index.blade.php
│       └── index.blade.php
├── routes/
│   └── web.php
├── tailwind.config.js
├── postcss.config.js
└── README.md
```

## 🗄️ Database Models

### News
- Title, Slug, Content, Image, Published At

### Agenda
- Title, Description, Date, Time, Location

### History
- Title, Content, Image

### Gallery
- Title, Image, Description, Category

### Tourism
- Name, Description, Image, Location, Contact

### UMKM
- Name, Description, Image, Owner, Contact, Category

### Statistic
- Label, Value, Category

### GovernmentStructure
- Name, Position, Image, Bio, Contact

### Region
- Name, Description, Image

### Setting
- Key, Value

## 🚀 Pengembangan Lebih Lanjut

### Fitur yang bisa ditambahkan:
1. **Admin Panel** - Dashboard untuk mengelola content
2. **Authentication** - Login untuk admin dan user
3. **Comment System** - Komentar pada berita dan agenda
4. **Search Feature** - Pencarian konten
5. **API** - REST API untuk mobile apps
6. **SEO Optimization** - Meta tags dan sitemap
7. **Analytics** - Google Analytics integration
8. **Email Notification** - Notifikasi email untuk agenda
9. **File Upload** - Image upload dengan validation
10. **Multi-language** - Dukungan bahasa ganda

## 📋 NPM Scripts

```bash
npm run dev      # Develop dengan hot reload
npm run build    # Build untuk production
```

## 🔐 Security

- Pastikan `.env` file tidak di-commit ke repository
- Update Laravel dan dependencies secara berkala
- Gunakan HTTPS di production
- Validate semua user inputs

## 📞 Support

Untuk pertanyaan atau bug reports, silakan hubungi tim development.

## 📄 License

MIT License - Gratis untuk digunakan dan dimodifikasi.

---

**Created**: Desember 2025
**Version**: 1.0
**Status**: Production Ready

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework. You can also check out [Laravel Learn](https://laravel.com/learn), where you will be guided through building a modern Laravel application.

If you don't feel like reading, [Laracasts](https://laracasts.com) can help. Laracasts contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

## Laravel Sponsors

We would like to extend our thanks to the following sponsors for funding Laravel development. If you are interested in becoming a sponsor, please visit the [Laravel Partners program](https://partners.laravel.com).

### Premium Partners

- **[Vehikl](https://vehikl.com)**
- **[Tighten Co.](https://tighten.co)**
- **[Kirschbaum Development Group](https://kirschbaumdevelopment.com)**
- **[64 Robots](https://64robots.com)**
- **[Curotec](https://www.curotec.com/services/technologies/laravel)**
- **[DevSquad](https://devsquad.com/hire-laravel-developers)**
- **[Redberry](https://redberry.international/laravel-development)**
- **[Active Logic](https://activelogic.com)**

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
