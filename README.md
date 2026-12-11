# CodeIgniter 4 Application Starter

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

## Deployment

The production base URL is `https://sistem-grn-global.vercel.app/`. Set
`CI_ENVIRONMENT=production` and `app_baseURL` to that URL in the deployment
environment. Set the TiDB Cloud connection values (`database_default_*`) as
environment variables; keep the database password out of source control. The
container image includes the TiDB CA certificate at
`/etc/ssl/tidb/isrgrootx1.pem`.

The project has no `vercel.json`. Vercel's [Container Runtime](https://vercel.com/docs/functions/runtimes/container)
can build the root `Dockerfile` (select the Container framework preset if
Vercel did not detect it), and the default Apache image listens on port 80. A
PHP-only/static Vercel deployment is not sufficient for this CodeIgniter
application.

The app uses file-backed CI sessions and saves GRN attachments under
`public/uploads`. On Vercel, sessions are stored under `/tmp/ci_sessions` to
avoid writing to the read-only application filesystem. This temporary storage
is per-instance and can be cleared on restart, so it does not provide durable
or shared sessions; uploaded attachments under `public/uploads` are also not
persistent. Use shared durable storage for sessions and attachments before
relying on these features across Vercel instances. Alternatively, deploy the
Dockerfile to a PHP/container host with persistent storage mounted for
`writable` and `public/uploads`. To keep the exact `*.vercel.app` URL, use
Vercel as a reverse proxy to that host; otherwise use a custom domain pointed
directly at the host. The live TiDB connection, credentials, and role-based
workflows must be verified using the deployment's configured secrets; they
cannot be confirmed from this source checkout alone. Critical and error-level
CodeIgniter logs are also sent to the Vercel runtime logs.
