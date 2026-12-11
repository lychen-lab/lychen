#!/bin/sh
set -e

if [ "$1" = 'frankenphp' ] || [ "$1" = 'php' ] || [ "$1" = 'bin/console' ]; then
	if [ -z "$(ls -A 'vendor/' 2>/dev/null)" ]; then
		composer install --prefer-dist --no-progress --no-interaction
	fi

	if grep -q ^DATABASE_URL= .env; then
		echo 'Waiting for database to be ready...'
		# Tries, a second apart. An API whose database is slower to start sets
		# DATABASE_WAIT_ATTEMPTS in its compose.yml.
		ATTEMPTS_LEFT_TO_REACH_DATABASE=${DATABASE_WAIT_ATTEMPTS:-5}
		until [ $ATTEMPTS_LEFT_TO_REACH_DATABASE -eq 0 ] || DATABASE_ERROR=$(php bin/console dbal:run-sql -q "SELECT 1" 2>&1); do
			if [ $? -eq 255 ]; then
				# If the Doctrine command exits with 255, an unrecoverable error occurred
				ATTEMPTS_LEFT_TO_REACH_DATABASE=0
				break
			fi
			sleep 1
			ATTEMPTS_LEFT_TO_REACH_DATABASE=$((ATTEMPTS_LEFT_TO_REACH_DATABASE - 1))
			echo "Still waiting for database to be ready... Or maybe the database is not reachable. $ATTEMPTS_LEFT_TO_REACH_DATABASE attempts left."
		done

		if [ $ATTEMPTS_LEFT_TO_REACH_DATABASE -eq 0 ]; then
			echo 'The database is not up or not reachable:'
			echo "$DATABASE_ERROR"
			exit 1
		else
			echo 'The database is now ready and reachable'
		fi

    echo 'If migrations exist then run it'
		if [ "$( find ./migrations -iname '*.php' -print -quit )" ]; then
			php bin/console doctrine:migrations:migrate --no-interaction --all-or-nothing
		fi
	fi

	# var/ is a bind mount in dev: its ACLs also let the owner of the sources (the
	# host user, on Linux) delete what the container writes there. Docker Desktop
	# for macOS has no ACLs on a bind mount, hence the `|| true`.
	APP_UID=$(stat -c %u .)
	setfacl -R -m u:www-data:rwX -m u:"$(whoami)":rwX -m u:"$APP_UID":rwX var 2>/dev/null || true
	setfacl -dR -m u:www-data:rwX -m u:"$(whoami)":rwX -m u:"$APP_UID":rwX var 2>/dev/null || true

  echo 'Cache warmup'
	php bin/console cache:warmup
fi

exec docker-php-entrypoint "$@"
