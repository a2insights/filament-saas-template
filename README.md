# Filament SaaS

<!-- CI & Coverage -->
[![CI](https://github.com/a2insights/filament-saas-template/actions/workflows/ci.yml/badge.svg?branch=main)](https://github.com/a2insights/filament-saas-template/actions/workflows/ci.yml)
[![codecov](https://codecov.io/gh/a2insights/filament-saas-template/branch/main/graph/badge.svg)](https://codecov.io/gh/a2insights/filament-saas-template)

<!-- Tests -->
[![Pest](https://img.shields.io/badge/Pest-v4-F43F5E?style=flat-square)](https://pestphp.com)
[![Arch Tests](https://img.shields.io/badge/Arch%20Tests-Pest-F43F5E?style=flat-square)](tests/ArchTest.php)

<!-- Quality & Static Analysis -->
[![PHPStan](https://img.shields.io/badge/PHPStan-level%20max-2563EB?style=flat-square&logo=php&logoColor=white)](phpstan.neon)
[![Larastan](https://img.shields.io/badge/Larastan-v3-FF2D20?style=flat-square&logo=laravel&logoColor=white)](phpstan.neon)
[![Laravel Pint](https://img.shields.io/badge/Code%20Style-Laravel%20Pint-FF2D20?style=flat-square&logo=laravel&logoColor=white)](pint.json)
[![Rector](https://img.shields.io/badge/Rector-v2-10B981?style=flat-square)](rector.php)
[![Peck](https://img.shields.io/badge/Peck-Spellcheck-F59E0B?style=flat-square)](peck.json)
[![PHP Insights](https://img.shields.io/badge/Audit-PHP%20Insights-0EA5E9?style=flat-square)](composer.json)
[![ESLint](https://img.shields.io/badge/ESLint-v9-4B32C3?style=flat-square&logo=eslint&logoColor=white)](eslint.config.js)
[![Prettier](https://img.shields.io/badge/Prettier-v3-F7B93E?style=flat-square&logo=prettier&logoColor=black)](.prettierrc)

<!-- Stack -->
[![PHP](https://img.shields.io/badge/PHP-8.4-777BB4?style=flat-square&logo=php&logoColor=white)](composer.json)
[![Laravel](https://img.shields.io/badge/Laravel-13-FF2D20?style=flat-square&logo=laravel&logoColor=white)](composer.json)
[![Filament](https://img.shields.io/badge/Filament-v5-FDAE4B?style=flat-square)](composer.json)
[![Livewire](https://img.shields.io/badge/Livewire-v4-FB70A9?style=flat-square&logo=livewire&logoColor=white)](composer.json)
[![Alpine.js](https://img.shields.io/badge/Alpine.js-v3-8BC0D0?style=flat-square&logo=alpinedotjs&logoColor=black)](package.json)
[![Tailwind CSS](https://img.shields.io/badge/Tailwind%20CSS-4-06B6D4?style=flat-square&logo=tailwindcss&logoColor=white)](package.json)
[![MySQL](https://img.shields.io/badge/MySQL-8-4479A1?style=flat-square&logo=mysql&logoColor=white)](docker-compose.yml)
[![Redis](https://img.shields.io/badge/Redis-Alpine-DC382D?style=flat-square&logo=redis&logoColor=white)](docker-compose.yml)
[![License](https://img.shields.io/badge/License-MIT-22C55E?style=flat-square)](LICENSE.md)

<details>
<summary>Coverage Graphs (Codecov)</summary>

| Sunburst | Grid | Icicle |
| :---: | :---: | :---: |
| [![Sunburst](https://codecov.io/gh/a2insights/filament-saas-template/graphs/sunburst.svg)](https://codecov.io/gh/a2insights/filament-saas-template) | [![Grid](https://codecov.io/gh/a2insights/filament-saas-template/graphs/tree.svg)](https://codecov.io/gh/a2insights/filament-saas-template) | [![Icicle](https://codecov.io/gh/a2insights/filament-saas-template/graphs/icicle.svg)](https://codecov.io/gh/a2insights/filament-saas-template) |

</details>

## A stable version is coming.
All changes in the database during the beta versions need to be updated manually. In the first stable versions, I will not introduce several breaking changes without migrations.

# Overview
This repository provides a robust template for building scalable, multi-tenant SaaS applications. It addresses the common challenges faced in multi-tenant development.

## Key features:

Flexibility: Adapts to different use cases and requirements.
Scalability: Designed to handle growing user bases.
Security: Protects user data.
Get started today and build your multi-tenant SaaS application with confidence.

## Introduction

The purpose of this project is provide a simple way to create web aplications. We use [Laravel](https://laravel.com/) framework with [Filament Admin](https://filamentphp.com/).


## Getting started

### Installation

Please check the official laravel installation guide for server requirements before you start. [Official Documentation](https://laravel.com/docs/5.8/installation#installation)

Clone the repository or create from template:

    git clone https://github.com/A2Insights/filament-saas-template.git

Switch to the repo folder:

    cd filament-saas-template

Install all php dependencies using composer:

    composer install

Copy the example env file and config the database credentials.

    cp .env.example .env

> See all env vars available in the .env.example file.

Config in the .env the database vars

Generate a new application key:

    php artisan key:generate

Flush de application cache:

    php artisan optimize

Run the database migrations.

    php artisan filament-saas:install --no-interaction

PS: Make sure you set the correct database connection information before running the install command.

Start the local development server:

    php artisan serve

Install all node dependencies using npm:

    npm install

Compile the css and javascript assets:

    npm run dev

You can now access the server at <http://127.0.0.1:8000>

### Finish 

Go to <http://localhost/sysadmin/login> and login with the following credentials:

#### Super Admin
- **Email:** `super_admin@filament-saas.dev`
- **Senha:** `123456`

#### Admin 
- **Email:** `admin@filament-saas.dev`
- **Senha:** `123456`

#### User 
- **Email:** `user@filament-saas.dev`
- **Senha:** `123456`

### Using Laravel Sail to develop

make .env config:

    DB_CONNECTION=mysql
    DB_HOST=mysql
    DB_PORT=3306
    DB_DATABASE=laravel
    DB_USERNAME=root
    DB_PASSWORD=

And run:

    vendor/bin/sail build

    vendor/bin/sail up -d

    vendor/bin/sail sail artisan optimize

    vendor/bin/sail artisan filament-saas:install --no-interaction

    npm run install 

    npm run dev

You can now access the server at <http://localhost>

**For more information: <https://laravel.com/docs/sail>**

## Changelog

Please see [CHANGELOG](CHANGELOG.md) for more information what has changed recently.

## Contributing

Please see [CONTRIBUTING](CONTRIBUTING.md) for details.

## Security

If you discover any security related issues, please email atila.danvi@outlook.com instead of using the issue tracker.

## Credits

-   [Atila Silva](https://github.com/a21ns1g4ts)
-   [All Contributors](../../contributors)

## License

The MIT License. Please see [license file](LICENSE.md) for more information.
