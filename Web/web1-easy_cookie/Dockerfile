FROM php:8.2-apache

# 把 webroot 目录复制到容器的 /var/www/html
COPY ./webroot /var/www/html

# 开启 Apache 的 rewrite 模块
RUN a2enmod rewrite

# 暴露 80 端口
EXPOSE 80

# 容器启动时运行 Apache
CMD ["apache2-foreground"]


