# Source
# https://hub.docker.com/_/php/
# Docker File Source
# https://hub.docker.com/_/debian

#How to build
#sudo docker build -f debian13_apache_php86_mariadb.Dockerfile . -t debian13_apache_php86_mariadb

#How use iterative mode
#sudo docker exec -it debian13_apache_php86_mariadb:last /bin/bash

#How use iterative mode image
#sudo docker run -it debian13_apache_php86_mariadb:last /bin/bash           #only bash
#sudo docker run -p 80:80 -it debian13_apache_php86_mariadb:last /bin/bash
#sudo docker run -d -p 80:80 debian13_apache_php86_mariadb:last

#Stop all containers
#sudo docker stop $(sudo docker ps -a -q)

#Remove all containers
#sudo docker rm $(sudo docker ps -a -q)

#######################################
FROM debian:13
LABEL maintainer="bjverde@yahoo.com.br"

#Uso exclusivo do MPDFT, para agilizar com uso interno no MPDFT
#RUN export http_proxy="http://ss-aptcacher.mpdft.mp.br:3142"

ENV DEBIAN_FRONTEND noninteractive

# Set default environment variables
ENV TIMEZONE America/Sao_Paulo

#Install update
RUN apt-get update
RUN apt-get upgrade -y

#Install facilitators
RUN apt-get -y install plocate wget apt-utils curl apt-transport-https lsb-release \
    ca-certificates zip unzip vim rpl gnupg build-essential

## ------------- Install Apache2 + PHP 8.6  x86_64 ------------------
#Thread Safety 	disabled 
#PHP Modules : calendar,Core,ctype,date,exif,fileinfo,filter,ftp,gettext,hash,iconv,json,libxml
#PHP Modules : ,openssl,pcntl,pcre,PDO,Phar,posix,readline,Reflection,session,shmop,sockets,SPL,standard
#PHP Modules : ,sysvmsg,sysvsem,sysvshm,tokenizer,Zend OPcache,zlib

RUN mkdir -p /etc/apt/keyrings \
    && curl -fsSL https://packages.sury.org/php/apt.gpg | gpg --dearmor -o /etc/apt/keyrings/deb.sury.org-php.gpg \
    && echo "deb [signed-by=/etc/apt/keyrings/deb.sury.org-php.gpg] https://packages.sury.org/php/ $(lsb_release -sc) main" | tee /etc/apt/sources.list.d/php.list

#Install update
RUN apt-get update


# Set Timezone
RUN ln -fs /usr/share/zoneinfo/${TIMEZONE} /etc/localtime \
    && apt-get update \
    && apt-get install -y --no-install-recommends tzdata \
    && dpkg-reconfigure --frontend noninteractive tzdata

#Install Apache + PHP 8.6
RUN apt-get -y install apache2 libapache2-mod-php8.6 php8.6 php8.6-cli php8.6-common

#PHP Install CURL
RUN apt-get -y install curl php8.6-curl

#PHP Install DOM, XML, Zip, Soap, Intl e XSL
RUN apt-get -y install php8.6-dom php8.6-xml php8.6-zip php8.6-soap php8.6-intl php8.6-xsl

#PHP Install MbString
RUN apt-get -y install php8.6-mbstring

#PHP Install GD
RUN apt-get -y install php8.6-gd

#PHP Install PDO SqLite
RUN apt-get -y install php8.6-pdo php8.6-pdo-sqlite php8.6-sqlite3

#PHP Install PDO MySQL / MariaDB
RUN apt-get -y install php8.6-pdo php8.6-pdo-mysql php8.6-mysql 

#PHP Install PDO PostGres
RUN apt-get -y install php8.6-pdo php8.6-pgsql

## -------- Config Apache ----------------
RUN a2dismod mpm_event
RUN a2dismod mpm_worker
RUN a2enmod  mpm_prefork
RUN a2enmod  rewrite
RUN a2enmod  php8.6

# Enable .htaccess reading
RUN LANG="en_US.UTF-8" rpl "AllowOverride None" "AllowOverride All" /etc/apache2/apache2.conf

## ------------- LDAP ------------------
#PHP Install LDAP
RUN apt-get -y install php8.6-ldap

#Apache2 enable LDAP
RUN a2enmod authnz_ldap
RUN a2enmod ldap

## ------------- SSH ------------------
# Permite o PHP se conectar com outro servidor via SSH2
RUN apt-get -y install php8.6-ssh2 openssl

## ------------- Add-ons ------------------
#Install GIT
RUN apt-get -y install git-core

#PHP Install Composer
RUN curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer

#PHP Install PHPUnit
#https://phpunit.de/announcements/phpunit-13.html
RUN wget -O /usr/local/bin/phpunit-13.phar https://phar.phpunit.de/phpunit-13.phar; chmod +x /usr/local/bin/phpunit-13.phar; \
    ln -s /usr/local/bin/phpunit-13.phar /usr/local/bin/phpunit

## ------------- X-DEBUG 3.X ------------------
#PHP Install X-debug (configurado e controlado via volume em ./config/xdebug.ini)
RUN apt-get -y install php8.6-xdebug


##------------ Install Precondition for Drive SQL Server -----------
# The installation of Drive SQL Server for PHP on Linux is not so simple.
# You should combine the PHP version with Drive PDO version with the ODBC version
# with the SQL Server version. Complete information on:
# https://learn.microsoft.com/pt-br/sql/connect/php/installation-tutorial-linux-mac
#
# This installation works with Debian 13, PHP 8.6, Drive PDO_SQLSRV 5.14+ (via PIE), Microsoft ODBC Driver 18 for SQL Server

RUN apt-get -y install php8.6-dev php8.6-xml php8.6-intl

ENV ACCEPT_EULA=Y

# apt-key foi removido no Debian 12+ — usar gpg dearmor
RUN curl -fsSL https://packages.microsoft.com/keys/microsoft.asc | gpg --dearmor -o /usr/share/keyrings/microsoft-prod.gpg \
    && echo "deb [arch=amd64,armhf,arm64 signed-by=/usr/share/keyrings/microsoft-prod.gpg] https://packages.microsoft.com/debian/12/prod bookworm main" > /etc/apt/sources.list.d/mssql-release.list

RUN apt-get update

RUN apt-get install -y --no-install-recommends \
    locales \
    apt-transport-https \
    && echo "en_US.UTF-8 UTF-8" > /etc/locale.gen \
    && locale-gen

# install MS ODBC 18
# https://learn.microsoft.com/pt-br/sql/connect/odbc/linux-mac/installing-the-microsoft-odbc-driver-for-sql-server
RUN apt-get -y install msodbcsql18 mssql-tools18

RUN echo 'export PATH="$PATH:/opt/mssql-tools18/bin"' >> ~/.bash_profile
RUN echo 'export PATH="$PATH:/opt/mssql-tools18/bin"' >> ~/.bashrc

RUN apt-get install -y unixodbc-dev libgssapi-krb5-2

##------------ Install Drive 5.14+ for SQL Server via PIE -----------
# A partir da versão 5.14.0 (suporte ao PHP 8.6), a distribuição oficial migrou do PECL para o PIE (PHP Installer for Extensions)
# https://github.com/php/pie
RUN curl -fsSL https://github.com/php/pie/releases/latest/download/pie.phar -o /usr/local/bin/pie \
    && chmod +x /usr/local/bin/pie

RUN pie install microsoft/sqlsrv --no-interaction \
    && pie install microsoft/pdo_sqlsrv --no-interaction

#For PHP CLI (garante carregamento mesmo quando php.ini é montado via volume)
RUN mkdir -p /etc/php/8.6/cli/conf.d \
    && echo "extension=pdo_sqlsrv.so" > /etc/php/8.6/cli/conf.d/30-pdo_sqlsrv.ini \
    && echo "extension=sqlsrv.so" > /etc/php/8.6/cli/conf.d/20-sqlsrv.ini

#For PHP WEB (garante carregamento mesmo quando php.ini é montado via volume)
RUN mkdir -p /etc/php/8.6/apache2/conf.d \
    && echo "extension=pdo_sqlsrv.so" > /etc/php/8.6/apache2/conf.d/30-pdo_sqlsrv.ini \
    && echo "extension=sqlsrv.so" > /etc/php/8.6/apache2/conf.d/20-sqlsrv.ini

RUN a2dismod mpm_event
RUN a2enmod mpm_prefork
RUN a2enmod php8.6


#PHP Install Mongodb ext
RUN apt-get -y install php8.6-mongodb

## ------------- Finishing ------------------
# Limpa o cache do apt para reduzir o tamanho da imagem
RUN apt-get clean && rm -rf /var/lib/apt/lists/*

#Creating index of files
RUN updatedb

EXPOSE 80
EXPOSE 443
EXPOSE 9003
CMD apachectl -D FOREGROUND
