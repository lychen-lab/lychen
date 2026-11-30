# syntax=docker/dockerfile:1
# The PHP SDKs' generator, on its own: the official PHP image with JanePHP
# (jane-php/open-api-3-1, composer.json and composer.lock of this directory)
# installed in it. .moon/scripts/jane-openapi.sh builds it on first use, again
# when this file or composer.lock changes, and runs it with the repository
# mounted: nothing on the host but Docker, as for PHPStan (tools/phpstan). The
# configuration it reads (defineApiSdkConfig.php, each SDK's jane-openapi.php)
# comes from the mount, not from the image. Only the PHP minor has to be the
# APIs' (libs/docker/symfony/Dockerfile), so that the generated code is the
# PHP they run.
FROM php:8.5-cli-alpine

WORKDIR /opt/jane
COPY composer.json composer.lock ./
# Composer only installs the generator: it is mounted for this step, not kept,
# and leaves no cache. memory_limit: tera's spec is large, and Jane is the only
# thing that runs here.
RUN --mount=from=composer:2.11.2,source=/usr/bin/composer,target=/usr/local/bin/composer \
    apk add --no-cache --virtual .install unzip \
 && COMPOSER_ALLOW_SUPERUSER=1 COMPOSER_HOME=/tmp/composer \
    composer install --no-interaction --no-progress --no-cache --no-dev \
 && rm -rf /tmp/composer \
 && apk del .install \
 && echo 'memory_limit = -1' > "$PHP_INI_DIR/conf.d/jane.ini"

# Takes jane-openapi's own arguments (generate --config-file=…). The runner
# mounts the repository and sets the working directory to the SDK library.
ENTRYPOINT ["php", "/opt/jane/vendor/bin/jane-openapi"]
