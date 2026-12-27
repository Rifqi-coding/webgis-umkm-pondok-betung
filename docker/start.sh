#!/bin/sh
set -e

# Di Railway, Apache kadang gagal start dengan "More than one MPM loaded".
# Sisakan hanya mpm_prefork, yang dibutuhkan mod_php.
rm -f /etc/apache2/mods-enabled/mpm_event.* /etc/apache2/mods-enabled/mpm_worker.*
a2enmod -q mpm_prefork

# Railway menentukan port lewat variabel PORT.
sed -i "s/^Listen .*/Listen ${PORT}/" /etc/apache2/ports.conf
sed -i "s/<VirtualHost \*:[0-9]*>/<VirtualHost *:${PORT}>/" /etc/apache2/sites-available/000-default.conf

exec apache2-foreground
