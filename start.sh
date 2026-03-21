#!/bin/bash

# Iniciar el servicio VSFTPD
service vsftpd start

# Iniciar Apache en primer plano
apache2-foreground
