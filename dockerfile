# 1. Usamos una version de PHP oficial que viene con Debian y apache listos.
FROM php:8.4-apache

# 2. Comandos de instalación.
# ! Cada instrucción RUN crea una capa en la imagen, muchas capas la hacen más pesada y lenta.
# Para evitar esto encadenamos multiples comandos usando [&&].

# 2.1 Actualizar e instalar las dependencias básicas.
RUN apt-get update && apt-get install -y \
    nano \
    curl \
    gnupg \
    unixodbc-dev \
    net-tools \
    iputils-ping \
    ca-certificates \
    vsftpd
    
# 2.2 Añadir el repositorio de Microsoft.
# La imagen de php:8.4-apache viene con Debian 12 'bookworm'.
RUN curl -fsSL https://packages.microsoft.com/keys/microsoft.asc | gpg --dearmor > /usr/share/keyrings/microsoft-prod.gpg \
&& echo "deb [arch=amd64 signed-by=/usr/share/keyrings/microsoft-prod.gpg] https://packages.microsoft.com/debian/12/prod bookworm main" > /etc/apt/sources.list.d/mssql-release.list

# 2.3 Instalar los drivers de MIcrosoft (ODBC).
RUN apt-get update \
    && ACCEPT_EULA=Y apt-get install -y \
        msodbcsql18 \
        mssql-tools18 \
    && rm -rf /var/lib/apt/lists/*

# 2.4 Instalar las extensiones de PHP para SQL Server.
RUN pecl install sqlsrv pdo_sqlsrv \
    && docker-php-ext-enable sqlsrv pdo_sqlsrv

# 2.5 Añadimos composer.
RUN curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer

# 3. El directorio de trabajo, de aqui en adelante los siguientes comando aplicaran en el.
WORKDIR /var/www/html

# 3.1 Copia de solo los archivos de dependencias. (mejora el caché de las capas de docker)
# COPY ./src/backend/composer.json ./src/backend/composer.lock ./

# 3.2 Instalación de las dependencias.
# RUN composer install --no-dev --optimize-autoloader

# 4. Copia el resto de archivos de nuestra app.
COPY . .
# COPY ./src/backend/ .

# 5. Configuración de VSFTPD
# 5.1 Hacer backup del archivo original
RUN cp /etc/vsftpd.conf /etc/vsftpd.conf.orig

# 5.2 Crear el archivo de configuración de vsftpd
RUN echo "listen=YES" > /etc/vsftpd.conf && \
    echo "anonymous_enable=NO" >> /etc/vsftpd.conf && \
    echo "local_enable=YES" >> /etc/vsftpd.conf && \
    echo "userlist_enable=YES" >> /etc/vsftpd.conf && \
    echo "userlist_deny=NO" >> /etc/vsftpd.conf && \
    echo "userlist_file=/etc/vsftpd.userlist" >> /etc/vsftpd.conf && \
    echo "write_enable=YES" >> /etc/vsftpd.conf && \
    echo "local_umask=0002" >> /etc/vsftpd.conf && \
    echo "local_root=/var/www" >> /etc/vsftpd.conf && \
    echo "allow_writeable_chroot=YES" >> /etc/vsftpd.conf && \
    echo "pasv_enable=YES" >> /etc/vsftpd.conf && \
    echo "pasv_address=0.0.0.0" >> /etc/vsftpd.conf && \
    echo "pasv_min_port=65500" >> /etc/vsftpd.conf && \
    echo "pasv_max_port=65515" >> /etc/vsftpd.conf && \
    echo "listen_ipv6=NO" >> /etc/vsftpd.conf

# 5.3 Crear usuario FTP (ajusta el usuario y contraseña según necesites)
RUN useradd -m -s /bin/bash u_ftp && \
    echo "u_ftp:1234" | chpasswd && \
    usermod -aG www-data u_ftp && \
    chown -R u_ftp:www-data /var/www && \
    chmod -R 755 /var/www && \
    echo "u_ftp" > /etc/vsftpd.userlist

# 6. Copiar y configurar el script de inicio
COPY start.sh /usr/local/bin/start.sh
RUN chmod +x /usr/local/bin/start.sh

# RUN apt-get update && apt-get install -y dos2unix && \
#     dos2unix /usr/local/bin/start.sh && \
#     chmod +x /usr/local/bin/start.sh

# 7. Usar el script de inicio como comando por defecto
CMD ["/usr/local/bin/start.sh"]
