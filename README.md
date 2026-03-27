<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400"></a></p>

<p align="center">
<a href="https://travis-ci.org/laravel/framework"><img src="https://travis-ci.org/laravel/framework.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework.

If you don't feel like reading, [Laracasts](https://laracasts.com) can help. Laracasts contains over 1500 video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

## Laravel Sponsors

We would like to extend our thanks to the following sponsors for funding Laravel development. If you are interested in becoming a sponsor, please visit the Laravel [Patreon page](https://patreon.com/taylorotwell).

### Premium Partners

- **[Vehikl](https://vehikl.com/)**
- **[Tighten Co.](https://tighten.co)**
- **[Kirschbaum Development Group](https://kirschbaumdevelopment.com)**
- **[64 Robots](https://64robots.com)**
- **[Cubet Techno Labs](https://cubettech.com)**
- **[Cyber-Duck](https://cyber-duck.co.uk)**
- **[Many](https://www.many.co.uk)**
- **[Webdock, Fast VPS Hosting](https://www.webdock.io/en)**
- **[DevSquad](https://devsquad.com)**
- **[Curotec](https://www.curotec.com/)**
- **[OP.GG](https://op.gg)**

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

---

## Performance Optimization & Deployment

This Laravel application has been optimized for maximum performance on low-tier shared hosting. The following optimizations have been implemented:

### Performance Features

1. **Framework-Level Caching**
   - Route caching
   - Config caching
   - View caching
   - Query logging disabled in production

2. **Response Caching**
   - Full HTML response caching (12 hours)
   - Automatic cache invalidation on POST/PUT/DELETE requests

3. **Database Optimization**
   - Performance indexes on frequently queried columns
   - Query result caching using `Cache::remember()`
   - N+1 query prevention with eager loading

4. **Image Optimization**
   - Lazy loading for all images
   - Responsive containers to prevent layout shift

5. **Asset Optimization**
   - JavaScript files loaded with `defer` attribute
   - CSS preloading for critical styles
   - Minification support via Laravel Mix

### Deployment Instructions

After deploying to production, run the following commands to rebuild all caches:

```bash
# Run all optimizations at once
php artisan optimize:all

# Or run individually:
php artisan route:cache
php artisan config:cache
php artisan view:cache
php artisan optimize
```

**Important**: The application automatically creates all required storage directories on boot. If you encounter "Failed to open stream: No such file or directory" errors, ensure:

1. The `storage` directory has proper write permissions (755 or 775)
2. The web server user has write access to the `storage` directory
3. Run `php artisan storage:link` if you need the public storage symlink

The `AppServiceProvider` automatically creates missing storage directories to prevent this error.

### Environment Configuration

For production, ensure your `.env` file has the following settings:

```env
APP_ENV=production
APP_DEBUG=false
LOG_LEVEL=error
```

### Database Migration

After deployment, run the performance indexes migration:

```bash
php artisan migrate
```

This will add indexes to frequently queried columns, significantly improving query performance.

### Cache Management

- **Clear all caches**: `php artisan optimize:clear`
- **Clear specific cache**: `php artisan cache:clear`, `php artisan config:clear`, etc.
- **Rebuild caches**: `php artisan optimize:all`

### Asset Compilation

For production, compile and minify assets:

```bash
npm run production
```

This will create optimized, minified versions of your JavaScript and CSS files.

### Performance Monitoring

Monitor your application's performance using:
- Laravel Debugbar (development only)
- Server logs
- Cache hit rates
- Database query times

---

**Note**: Always run `php artisan optimize:all` after deploying code changes to ensure optimal performance.
