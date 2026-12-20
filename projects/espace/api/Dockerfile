# espace-api's own Dockerfile: libs/docker/symfony/Dockerfile, the Dockerfile of
# every Symfony API, plus what the Temporal worker needs (docs/espace/architecture.md),
# marked "Espace:" below. It replaces the shared one everywhere: in
# .moon/scripts/docker-buildx.sh, which takes an API's own Dockerfile, and in
# compose.override.yml. Keep it in step: a change to the shared Dockerfile is made
# here too, and the diff between the two is only the "Espace:" blocks.
#
# The shared Dockerfile's header follows.
#
# The Dockerfile of every Symfony API (FrankenPHP): its dev, test and production
# images. An API without a Dockerfile of its own is built from this one, with its
# own directory as the build context. An API that needs something else puts its
# own Dockerfile at its root, which then replaces this one everywhere:
# .moon/scripts/docker-buildx.sh for the moon tasks, and its compose.override.yml
# (drop `dockerfile`, and the additional contexts its own Dockerfile does not
# copy from) for the dev container.
#
# What every API shares comes from named build contexts, passed by
# docker-buildx.sh (set in .moon/tasks/tag-symfony.yml) and by the API's compose
# files (additional_contexts). PHP's settings, the entrypoint and the Caddyfiles
# are defaults, which an API adds to or replaces from its own frankenphp/, never
# copies:
# - docker-symfony (this directory): PHP's settings (conf.d/) and the entrypoint.
#   An API adds settings in frankenphp/conf.d/ (30-<name>.ini: they load after
#   these, in every image), or replaces the entrypoint with its own
#   frankenphp/docker-entrypoint.sh.
# - caddy-config (libs/caddy/symfony): the Caddyfiles, see libs/caddy/README.md.
# - packages (libs/php): the lychen/* bundles, which composer.json's path
#   repository (../packages/*) installs from /packages. The test and production
#   images bake them in; the dev container mounts libs/php there.
# - phpstan-tools (tools/phpstan): PHPStan and its extensions, the APIs' lint, in
#   the dev and test images. The editor runs the same ones from their own image
#   (.moon/scripts/phpstan.sh).
# - events (libs/events): the example body of each event on the bus, which the
#   test stage copies (libs/events/README.md). The other stages do not read it,
#   so compose builds the dev image without it.

FROM dunglas/frankenphp:1.13-php8.5 AS frankenphp_upstream

# Espace: RoadRunner, which runs the Temporal worker (bin/worker.php, .rr.yml). A Go
# binary, copied from its image: nothing to compile.
FROM ghcr.io/roadrunner-server/roadrunner:3.5.0 AS roadrunner

FROM frankenphp_upstream AS frankenphp_base

WORKDIR /app

RUN apt-get update && apt-get install -y --no-install-recommends \
	acl \
	file \
	gettext \
	git \
    unzip \
    librabbitmq-dev \
    $PHPIZE_DEPS \
	&& rm -rf /var/lib/apt/lists/*

ENV COMPOSER_ALLOW_SUPERUSER=1

RUN set -eux; \
	install-php-extensions \
		@composer \
		apcu \
		intl \
		opcache \
        exif \
		zip \
        curl \
        pdo_pgsql \
	;

RUN set -eux; \
    git clone https://github.com/php-amqp/php-amqp.git /tmp/php-amqp; \
    cd /tmp/php-amqp; \
    phpize; \
    ./configure; \
    make -j$(nproc); \
    make install; \
    docker-php-ext-enable amqp; \
    rm -rf /tmp/php-amqp;

# Espace: the Temporal worker, in every image (the production one runs it): sockets,
# through which RoadRunner talks to PHP, and RoadRunner itself. No grpc here: the API
# reaches Temporal over its HTTP API (App\Temporal\HttpTemporalClient), as grpc and
# protobuf, compiled under QEMU for arm64, pushed every API image build past
# GitHub's 6 h job limit. After the shared extensions, so that their layers stay
# cached.
RUN set -eux; \
	install-php-extensions \
		sockets \
	;
COPY --link --from=roadrunner /usr/bin/rr /usr/local/bin/rr

ENV PHP_INI_SCAN_DIR=":$PHP_INI_DIR/app.conf.d"

# The shared PHP settings and entrypoint, then the API's own settings and
# entrypoint, which replaces the shared one. The bracket globs make both
# optional: a COPY whose sources match nothing copies nothing. The folder's too
# (frankenph[p]): a plain frankenphp/ fails the build of an API that has none.
COPY --link --from=docker-symfony conf.d/10-app.ini $PHP_INI_DIR/app.conf.d/
COPY --link frankenph[p]/conf.[d] $PHP_INI_DIR/app.conf.d/
COPY --link --chmod=755 --from=docker-symfony docker-entrypoint.sh /usr/local/bin/docker-entrypoint
COPY --link --chmod=755 frankenph[p]/docker-entrypoint.s[h] /usr/local/bin/docker-entrypoint
# The shared Caddyfile, then what the API adds to it (frankenphp/Caddyfile.d/) or
# its own Caddyfile, which replaces it. The bracket globs make both optional: a
# COPY whose sources match nothing copies nothing. The empty fragments spare
# Caddy a warning at every start for an import that matches no file.
RUN set -eux; \
	for point in global site extra; do \
		mkdir -p /etc/caddy/Caddyfile.d/$point; \
		touch /etc/caddy/Caddyfile.d/$point/.empty.Caddyfile; \
	done
COPY --link --from=caddy-config Caddyfile /etc/caddy/Caddyfile
COPY --link frankenph[p]/Caddyfile.[d] /etc/caddy/Caddyfile.d/
COPY --link frankenph[p]/Caddyfil[e] /etc/caddy/

ENTRYPOINT ["docker-entrypoint"]

HEALTHCHECK --start-period=60s CMD curl -f http://localhost:2019/metrics || exit 1
CMD [ "frankenphp", "run", "--config", "/etc/caddy/Caddyfile" ]

# PHPStan and its extensions (the phpstan-tools build context: tools/phpstan),
# which the APIs' lint runs in their container: copied into the dev and test
# images, in /opt/phpstan, out of /app, which the dev container mounts the
# sources over. PHPStan loads the analysed API's vendor/autoload.php from its
# working directory. Installed with Composer's own image (the version the
# monorepo's other tool images pin), not from the base stage: only its
# composer files key the layer, so one cached install serves every API and
# survives any change to their base.
FROM composer:2.11.2 AS phpstan

COPY --link --from=phpstan-tools composer.json composer.lock /opt/phpstan/
RUN set -eux; \
	composer install --no-cache --prefer-dist --no-progress --no-interaction --working-dir=/opt/phpstan

# Espace: the Temporal Test Framework, in the dev and test images only
# (tests/Functional/Temporal): the grpc extension, which its client needs, and the
# time-skipping test server. These images are built for the machine's own platform
# (the test one by ci-test-image, from its registry cache), never under QEMU.
FROM frankenphp_base AS frankenphp_temporal_testing

RUN set -eux; \
	install-php-extensions \
		grpc \
	;

ARG TARGETARCH
ARG TEMPORAL_TEST_SERVER_VERSION=1.42.0
RUN set -eux; \
	curl -fsSL "https://github.com/temporalio/sdk-java/releases/download/v${TEMPORAL_TEST_SERVER_VERSION}/temporal-test-server_${TEMPORAL_TEST_SERVER_VERSION}_linux_${TARGETARCH}.tar.gz" \
		| tar -xz --strip-components=1 -C /usr/local/bin "temporal-test-server_${TEMPORAL_TEST_SERVER_VERSION}_linux_${TARGETARCH}/temporal-test-server"

# Dev FrankenPHP image
FROM frankenphp_temporal_testing AS frankenphp_dev

ENV APP_ENV=dev XDEBUG_MODE=off

VOLUME /app/var/

RUN mv "$PHP_INI_DIR/php.ini-development" "$PHP_INI_DIR/php.ini"

RUN set -eux; \
	install-php-extensions \
		xdebug \
	;

COPY --link --from=docker-symfony conf.d/20-app.dev.ini $PHP_INI_DIR/app.conf.d/
COPY --link --from=phpstan /opt/phpstan /opt/phpstan

CMD [ "frankenphp", "run", "--config", "/etc/caddy/Caddyfile", "--watch" ]

# Test FrankenPHP image
FROM frankenphp_temporal_testing AS frankenphp_test

ENV APP_ENV=test XDEBUG_MODE=off

RUN mv "$PHP_INI_DIR/php.ini-development" "$PHP_INI_DIR/php.ini"

# The lychen/* bundles, from the packages build context (libs/php), where
# composer.json's path repository (../packages/*) finds them.
COPY --link --from=packages . /packages
COPY --link --from=docker-symfony conf.d/20-app.dev.ini $PHP_INI_DIR/app.conf.d/

# Bake the vendors into the image (dev dependencies included, the test suite needs
# them) so the CI no longer has to run `composer install` at runtime. Installing
# before copying the sources keeps this layer cached as long as the lock files
# don't change.
COPY --link composer.* symfony.* ./
RUN set -eux; \
	composer install --no-cache --prefer-dist --no-autoloader --no-scripts --no-progress

# PHPStan, for the lint: the CI runs each command in a fresh `docker compose run
# --rm` container of this image.
COPY --link --from=phpstan /opt/phpstan /opt/phpstan

# copy sources (tests, phpunit config and .env.test are required to run the suite)
COPY --link . ./

RUN set -eux; \
	mkdir -p var/cache var/log; \
	composer dump-autoload

# The example payloads of the events on the bus (libs/events), which the event tests of
# their producers and consumers read: the `events` build context, passed by
# docker-buildx.sh (BUILD_CONTEXT_EVENTS). The dev container mounts them at the same place.
# Last, so that a change to an example rebuilds no other layer.
COPY --link --from=events . /events/

CMD [ "frankenphp", "run", "--config", "/etc/caddy/Caddyfile" ]

# Prod FrankenPHP image
FROM frankenphp_base AS frankenphp_prod

ENV APP_ENV=prod

ENV FRANKENPHP_CONFIG="import worker.Caddyfile"

RUN mv "$PHP_INI_DIR/php.ini-production" "$PHP_INI_DIR/php.ini"

COPY --link --from=packages . /packages
COPY --link --from=docker-symfony conf.d/20-app.prod.ini $PHP_INI_DIR/app.conf.d/
# The shared worker configuration, unless the API has its own.
COPY --link --from=caddy-config worker.Caddyfile /etc/caddy/worker.Caddyfile
COPY --link frankenph[p]/worker.Caddyfil[e] /etc/caddy/

# prevent the reinstallation of vendors at every changes in the source code
COPY --link composer.* symfony.* ./
RUN set -eux; \
	composer install --no-cache --prefer-dist --no-dev --no-autoloader --no-scripts --no-progress

# copy sources
COPY --link . ./
RUN rm -Rf frankenphp/ docker/ fixtures/ tests/ config/jwt/ cron/ .env.test phpunit.xml.dist

RUN set -eux; \
	mkdir -p var/cache var/log; \
	composer dump-autoload --classmap-authoritative --no-dev; \
	composer dump-env prod;

RUN composer run-script --no-dev post-install-cmd; \
	chmod +x bin/console; sync;

RUN set -eux; \
    bin/console assets:install

# The commit this image was built from, served as /version.txt: the staging deploy
# polls it to confirm the new version is the one actually answering.
ARG GIT_SHA=unknown
RUN echo "$GIT_SHA" > public/version.txt
