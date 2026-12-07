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

In addition, [Laracasts](https://laracasts.com) contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

You can also watch bite-sized lessons with real-world projects on [Laravel Learn](https://laravel.com/learn), where you will be guided through building a Laravel application from scratch while learning PHP fundamentals.

## Agentic Development

Laravel's predictable structure and conventions make it ideal for AI coding agents like Claude Code, Cursor, and GitHub Copilot. Install [Laravel Boost](https://laravel.com/docs/ai) to supercharge your AI workflow:

```bash
composer require laravel/boost --dev

php artisan boost:install
```

Boost provides your agent 15+ tools and skills that help agents build Laravel applications while following best practices.

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).


# Documentation du site internet de VEM sous Laravel

Ce document fournit les éléments qui ont permis la conception du site internet de VEM, de l'analyse à la programmation.

# Analyse des besoins

## Analyse préliminaire

VEM est une PME se spécialisant dans l'extraction et la recherche autour du Vercorium. Dans ce contexte imaginaire, nous devons réaliser un site internet afin de promouvoir les activités de l'entreprise au plus grand nombre. 

Pour réaliser au mieux le projet, il est essentel de plannifier les tâches à réaliser. Le plan initial était donc :

- Analyse du sujet et des ressources proposées
- Repérage des besoins utilisateurs et fonctionnels
- Séquencement et plannification des tâches du projet

## Analyse du sujet

Après lecture des documents, on se rend compte que VEM demande plusieurs fonctionnalités. 

D'abord la PME souhaite une page vitrine, qui présente au plus grand nombre les activités de VEM. On va y présenter :

- L'entreprise
- Son histoire
- Ses locaux
- Les personnes qui y travaillent
- Ses partenaires

Des pages complémentaires sont aussi demandées, comme un fil d'actualité ou encore un formulaire de contact.

Le site a aussi besoin d'une partie fonctionnelle pour les employés. Après s'être connecté avec ses identifiants, l'utilisateur aura accès à différentes applications selon ses droits. Des besoins sont notamment exprimés en ce qui concerne : 
- la gestion des stocks
- la logistique
- la communication 
- le cycle de modélisation scientifique

## Analyse fonctionnelle

Après avoir décortiqué le contexte de base, nous pouvons nous pencher sur les fonctions concrètes à implémenter dans notre application. Cette étape va reprendre les points abordés au-dessus, en spécifiant les solutions techniques et logicielles à apporter. Pour notre programme, il faudra donc :
- un site internet sous Laravel, avec un front-end en guise de site vitrine.
- une base de données qui gère les informations concernant les salariés, leurs informations et les droits accordés.
- un back-end interne à VEM afin de coordonner les différentes activités de l'entreprise
