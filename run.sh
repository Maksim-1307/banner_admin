docker run -d \
  --name php-admin-panel \
  -p 8080:80 \
  -v "$(pwd)/admin:/var/www/html/admin" \
  php:8.2-apache