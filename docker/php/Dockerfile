FROM php:8.5-cli-alpine

RUN docker-php-ext-install pdo_mysql

COPY --from=composer:2 /usr/bin/composer /usr/local/bin/composer
COPY entrypoint.sh /usr/local/bin/entrypoint

# Mesmo UID/GID do host, para os arquivos criados no volume não ficarem como root.
ARG HOST_UID=1000
ARG HOST_GID=1000
RUN apk add --no-cache unzip \
    && chmod +x /usr/local/bin/entrypoint \
    && (getent group "$HOST_GID" >/dev/null || addgroup -g "$HOST_GID" app) \
    && adduser -D -u "$HOST_UID" -G "$(getent group "$HOST_GID" | cut -d: -f1)" app

USER app
WORKDIR /app

ENTRYPOINT ["entrypoint"]
CMD ["php", "artisan", "serve", "--host=0.0.0.0", "--port=8000"]
