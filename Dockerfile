# Dùng bản PHP 8.1 tích hợp Apache (chuẩn bài cho MVC)
FROM php:8.1-apache

# Cài đặt extension MySQL để PHP kết nối được DB
RUN docker-php-ext-install mysqli pdo pdo_mysql

# Bật rewrite module của Apache để chạy được các URL thân thiện của mô hình MVC
RUN a2enmod rewrite

# COPY toàn bộ code từ máy bro vào thẳng bên trong container
# (Lúc này code sẽ được nén chặt vào Image, mang đi đâu cũng chạy được)
COPY . /var/www/html/

# Phân quyền cho user www-data (của Apache) để không bị lỗi upload file hay session
RUN chown -R www-data:www-data /var/www/html/