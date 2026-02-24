FROM nginx:latest

ARG APP_ID=1000
RUN groupadd -g "$APP_ID" app \
  && useradd -g "$APP_ID" -u "$APP_ID" -d /var/www -s /bin/bash app

RUN touch /var/run/nginx.pid

RUN mkdir -p /sock /var/www /usr/local/etc/php/ \
 && chown -R app:app /sock /var/www /usr/local/etc/php/ /etc/nginx /var/cache/nginx /etc/nginx/nginx.conf /var/run/nginx.pid

RUN mkdir -p /sock && chmod 777 /sock

RUN apt-get update && apt-get install -y \
    curl \
    vim \
    && rm -rf /var/lib/apt/lists/*

USER app:app

VOLUME /var/www

WORKDIR /var/www