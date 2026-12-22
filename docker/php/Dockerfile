# Test runner with all database drivers the bundle is tested against.
FROM php:8.6.0-cli@sha256:9bc69093cdff73d2dcf12bc34f4c308b8496a27dc3e6a4d0c332877289c6bf13
RUN apt-get update \
    && apt-get install -y --no-install-recommends libpq-dev libonig-dev \
    && docker-php-ext-install mbstring pdo_mysql pdo_pgsql \
    && rm -rf /var/lib/apt/lists/*
RUN echo 'memory_limit = -1' > "$PHP_INI_DIR/conf.d/memory-limit.ini"
