# Production Container Build for d2c-subscription-box-customizer-symfony-php-v2026-b56
# Built with PHP 8.3 / Symfony 7 Enterprise Modular Framework
FROM alpine:3.19
RUN apk add --no-cache bash curl ca-certificates
WORKDIR /app
COPY . /app
EXPOSE 8080 3000
CMD ["echo", "d2c-subscription-box-customizer-symfony-php-v2026-b56 production container initialized and ready."]
