# Test runner with all database drivers the bundle is tested against.
FROM php:8.6.1-cli@sha256:a0db6ef9e38b73a8f87ea30c1797bbb7425f4213488c98d43a25d989916b0a50
RUN apt-get update \
    && apt-get install -y --no-install-recommends libpq-dev libonig-dev \
    && docker-php-ext-install mbstring pdo_mysql pdo_pgsql \
    && rm -rf /var/lib/apt/lists/*
RUN echo 'memory_limit = -1' > "$PHP_INI_DIR/conf.d/memory-limit.ini"
