FROM php:8.6-fpm-alpine

RUN mv "$PHP_INI_DIR/php.ini-development" "$PHP_INI_DIR/php.ini"

RUN apk add --no-cache git

COPY --from=mlocati/php-extension-installer /usr/bin/install-php-extensions /usr/bin/
RUN install-php-extensions intl mbstring pdo_mysql
# Xdebug 3.6 (first release supporting PHP 8.6) is not stable yet and not on PECL,
# so it is built from the GitHub tag; switch back to xdebug-stable once 3.6 is released
RUN IPE_DONT_ENABLE=1 install-php-extensions xdebug/xdebug@3.6.0alpha1

COPY --from=composer /usr/bin/composer /usr/bin/composer
