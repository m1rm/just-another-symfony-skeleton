# just-another-symfony-skeleton
My skeleton project I use for Symfony training

# Prerequisites
- PHP
- Docker
- composer
- just
- Symfony CLI

# Setup
1. Run `just install` to install the dependencies
2. Run `just start` to start the local dev server
3. visit localhost:8080 to check that Symfony is running

# Notes
- **Xdebug is a pre-release:** the PHP 8.6 image installs Xdebug `3.6.0alpha1`, built from
  the GitHub tag, because no stable Xdebug release supports PHP 8.6 yet (3.5.x stops at 8.5).
  Once Xdebug 3.6 is released as stable, switch `docker/php/Dockerfile` back to `xdebug-stable`.

<!-- example:start -->
# Local Sites
- /hello/{name} -> a basic SF Controller showing "Hello <name>"
- /weather -> view of some weather forecast data from Open-Meteo.
This feature is utilized to showcase a basic flow of querying an external
API and processing the response

# Removing the examples
Run `just remove-examples` to delete the example code (hello and weather pages,
the `app:showcase-output` command and their tests) and start from a clean project.

<!-- example:end -->
# Features
- Symfony maker bundle for faster development
<!-- example:start -->
- Showcases of tests
- Showcase of external API usage utilizing [Open-Meteo's](https://open-meteo.com/) forecast api (v1)

# Todo
- unhappy-path tests for existing code
- Symfony UX & Chart.js to display the weather chart data
- useful doctrine entity, migration, fixture & test
<!-- example:end -->
