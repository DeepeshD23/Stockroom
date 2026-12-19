# Stockroom

Stockroom is a CodeIgniter 4 inventory app for a single stock location. Prices are in Indian rupees and movement times use Asia/Kolkata.

## Run locally

Start MySQL, open PowerShell in the project directory and run `php spark serve`. Visit [Stockroom](http://localhost:8080/login). The existing installation already has its tables and superadmin account.

- Use **My account** to change the initial password before sharing the app.
- In **Roles & permissions**, create a role and select its inventory permissions. **View inventory** is required for other inventory actions. Only the protected superadmin manages roles and users.
- In **Users**, create an account and assign a role. Editing a role affects all assigned users on their next request. Disabling an account or changing its password invalidates existing sessions.
- In **Products**, add a unique SKU, category, unit price and reorder level. Record the opening balance with **Stock in**. Use **Stock out** for withdrawals. Only empty products can be archived. Archived SKUs can be restored from the Archived filter.

## Fresh installation

Install Composer dependencies with `composer install`. If the project has no `.env` file, copy `env` to `.env`. Configure the default MySQL connection, create the database, and set `app.baseURL` to `http://localhost:8080/`. Serve the application at the site root with `public/` as the document root.

Run these commands from PowerShell on a new installation. The seeder creates the **admin** account, Stock clerk and Viewer roles. It skips initialization if users already exist.

```powershell
php spark migrate
$credential = Get-Credential -UserName admin -Message 'Choose an initial admin password (8–72 bytes)'
$env:INVENTORY_ADMIN_PASSWORD = $credential.GetNetworkCredential().Password
try { php spark db:seed InventorySeeder } finally { Remove-Item Env:INVENTORY_ADMIN_PASSWORD }
php spark serve
```

## Tests

The test suite uses the in-memory SQLite test connection. On XAMPP with the SQLite3 extension disabled, load it for the test process only.

```powershell
php -d extension=sqlite3 vendor/bin/phpunit --no-coverage
```

## What is CodeIgniter?

CodeIgniter is a PHP full-stack web framework that is light, fast, flexible and secure.
More information can be found at the [official site](https://codeigniter.com).

This repository holds a composer-installable app starter.
It has been built from the
[development repository](https://github.com/codeigniter4/CodeIgniter4).

More information about the plans for version 4 can be found in [CodeIgniter 4](https://forum.codeigniter.com/forumdisplay.php?fid=28) on the forums.

You can read the [user guide](https://codeigniter.com/user_guide/)
corresponding to the latest version of the framework.

## Installation & updates

`composer create-project codeigniter4/appstarter` then `composer update` whenever
there is a new release of the framework.

When updating, check the release notes to see if there are any changes you might need to apply
to your `app` folder. The affected files can be copied or merged from
`vendor/codeigniter4/framework/app`.

## Setup

Copy `env` to `.env` and tailor for your app, specifically the baseURL
and any database settings.

## Important Change with index.php

`index.php` is no longer in the root of the project! It has been moved inside the *public* folder,
for better security and separation of components.

This means that you should configure your web server to "point" to your project's *public* folder, and
not to the project root. A better practice would be to configure a virtual host to point there. A poor practice would be to point your web server to the project root and expect to enter *public/...*, as the rest of your logic and the
framework are exposed.

**Please** read the user guide for a better explanation of how CI4 works!

## Repository Management

We use GitHub issues, in our main repository, to track **BUGS** and to track approved **DEVELOPMENT** work packages.
We use our [forum](http://forum.codeigniter.com) to provide SUPPORT and to discuss
FEATURE REQUESTS.

This repository is a "distribution" one, built by our release preparation script.
Problems with it can be raised on our forum, or as issues in the main repository.

## Server Requirements

PHP version 8.2 or higher is required, with the following extensions installed:

- [intl](http://php.net/manual/en/intl.requirements.php)
- [mbstring](http://php.net/manual/en/mbstring.installation.php)

> [!WARNING]
> - The end of life date for PHP 7.4 was November 28, 2022.
> - The end of life date for PHP 8.0 was November 26, 2023.
> - The end of life date for PHP 8.1 was December 31, 2025.
> - If you are still using below PHP 8.2, you should upgrade immediately.
> - The end of life date for PHP 8.2 will be December 31, 2026.

Additionally, make sure that the following extensions are enabled in your PHP:

- json (enabled by default - don't turn it off)
- [mysqlnd](http://php.net/manual/en/mysqlnd.install.php) if you plan to use MySQL
- [libcurl](http://php.net/manual/en/curl.requirements.php) if you plan to use the HTTP\CURLRequest library
