# Учебный проект Laravel

## Ссылки на лабораторные и домашние задания

| Папка | Работа | Локально | Render |
| --- | --- | --- | --- |
| `3_main` | ЛР №1. Макет сайта | [Открыть](http://localhost:3000/3_main) | [Открыть](https://project-name-m8em.onrender.com/3_main) |
| `4_preview` | ЛР №2. Статьи из JSON и галерея | [Статьи](http://localhost:3000/4_preview) · [О нас](http://localhost:3000/4_preview/about) | [Статьи](https://project-name-m8em.onrender.com/4_preview) · [О нас](https://project-name-m8em.onrender.com/4_preview/about) |
| `5_reg` | ЛР №3. Форма регистрации | [Открыть](http://localhost:3000/5_reg/signin) | [Открыть](https://project-name-m8em.onrender.com/5_reg/signin) |
| `6_articles` | ЛР №4. Список статей из базы | [Открыть](http://localhost:3000/6_articles) | [Открыть](https://project-name-m8em.onrender.com/6_articles) |
| `7_crud` | ЛР №5. Пагинация и CRUD статей | [Открыть](http://localhost:3000/7_crud) | [Открыть](https://project-name-m8em.onrender.com/7_crud) |
| `8_hw3` | ДЗ №3. Комментарии к статьям | [Открыть](http://localhost:3000/8_hw3) | [Открыть](https://project-name-m8em.onrender.com/8_hw3) |
| `9_app_reg` | ЛР №6. Регистрация, вход и выход | [Открыть](http://localhost:3000/9_app_reg) | [Открыть](https://project-name-m8em.onrender.com/9_app_reg) |
| `10_roles` | ЛР №7. Роли и политики | [Открыть](http://localhost:3000/10_roles) | [Открыть](https://project-name-m8em.onrender.com/10_roles) |
| `11_hw4` | ДЗ №4. Права автора комментария | [Открыть](http://localhost:3000/11_hw4) | [Открыть](https://project-name-m8em.onrender.com/11_hw4) |
| `12_email` | ЛР №8. Письмо о новой статье | [Открыть](http://localhost:3000/12_email) | [Открыть](https://project-name-m8em.onrender.com/12_email) |
| `13_moderation` | ЛР №9. Модерация комментариев | [Статьи](http://localhost:3000/13_moderation) · [Очередь](http://localhost:3000/13_moderation/queue) | [Статьи](https://project-name-m8em.onrender.com/13_moderation) · [Очередь](https://project-name-m8em.onrender.com/13_moderation/queue) |
| `14_mass_1` | ЛР №10. Отправка писем через очередь задач | [Открыть](http://localhost:3000/14_mass_1) | [Открыть](https://project-name-m8em.onrender.com/14_mass_1) |
| `15_mass_2` | ЛР №11. Онлайн-уведомления о новых статьях | [Открыть](http://localhost:3000/15_mass_2) | [Открыть](https://project-name-m8em.onrender.com/15_mass_2) |
| `16_notification` | ЛР №12. Уведомления читателей в базе | [Открыть](http://localhost:3000/16_notification) | [Открыть](https://project-name-m8em.onrender.com/16_notification) |
| `17_cache` | ЛР №13. Кеширование новостей и комментариев | [Открыть](http://localhost:3000/17_cache) | [Открыть](https://project-name-m8em.onrender.com/17_cache) |
| `18_planning` | ЛР №14. Планировщик и отчёт модератору | [Открыть](http://localhost:3000/18_planning) | [Открыть](https://project-name-m8em.onrender.com/18_planning) |
| `19_backend` | ЛР №15. Backend API, список статей в JSON | [Открыть API](http://localhost:3000/api/19_backend/articles) | [Открыть API](https://project-name-m8em.onrender.com/api/19_backend/articles) |

Очередь модерации открывается после входа под модератором. Для проверки API можно использовать [коллекцию Postman](labs/19_backend/backend.postman_collection.json).

Работы по Python представлены скриншотами. [Задание 1](labs/1_python_1/image.png) · [Задание 2](labs/2_python_2/image.png)

## Локальный запуск

Эта команда запускает сайт и обработчик очереди из корня проекта.

```bash
bash start-labs.sh
```

Таблица использует порт `3000`. Если при запуске задан другой `LAB_PORT`, поменяйте порт в локальном адресе.

---

<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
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

You may also try the [Laravel Bootcamp](https://bootcamp.laravel.com), where you will be guided through building a modern Laravel application from scratch.

If you don't feel like reading, [Laracasts](https://laracasts.com) can help. Laracasts contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

## Laravel Sponsors

We would like to extend our thanks to the following sponsors for funding Laravel development. If you are interested in becoming a sponsor, please visit the [Laravel Partners program](https://partners.laravel.com).

### Premium Partners

- **[Vehikl](https://vehikl.com/)**
- **[Tighten Co.](https://tighten.co)**
- **[WebReinvent](https://webreinvent.com/)**
- **[Kirschbaum Development Group](https://kirschbaumdevelopment.com)**
- **[64 Robots](https://64robots.com)**
- **[Curotec](https://www.curotec.com/services/technologies/laravel/)**
- **[Cyber-Duck](https://cyber-duck.co.uk)**
- **[DevSquad](https://devsquad.com/hire-laravel-developers)**
- **[Jump24](https://jump24.co.uk)**
- **[Redberry](https://redberry.international/laravel/)**
- **[Active Logic](https://activelogic.com)**
- **[byte5](https://byte5.de)**
- **[OP.GG](https://op.gg)**

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
