FROM php:8.2-apache

# تثبيت وتشغيل امتداد mysqli
RUN docker-php-ext-install mysqli && docker-php-ext-enable mysqli

# نسخ ملفات المشروع
COPY . /var/www/html/

# فتح المنفذ 80
EXPOSE 80