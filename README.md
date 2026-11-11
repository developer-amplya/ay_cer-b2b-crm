<<<<<<< HEAD
<p align="center"><a href="https://www.amplya.es" target="_blank"><img src="https://www.softwaredoit.es/logotipos/amplya.jpg" width="400" alt="Amplya Logo"></a></p>
<p align="center">
<a href=""><img src="https://amplya.es/wp-content/uploads/2022/01/instalar-gsbase-para-Linux-1920x960.png" width="250" alt="Build Status"></a>
<a href=""><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="250" alt="Build Status"></a>
</p>

# Acerca de CRM ay_Obras (Laravel 13)

Es una aplicación para el uso de un CRM sobre la plataforma ay_Obras desarrollado en Laravel 11 

## Comandos para Crear el Docker.

* curl -s "https://laravel.build/ay-obras-nuvol?with=mysql" | bash
 
* tar -xvf  ay-obras-nuvol.tar

### Si utilizamos github

- descomprimir el Archivo "ay-obras-nuvol.zip"
- ~~git pull https://github.com/developer-amplya/ay-obras-nuvol.git Amplya_CRM -- Necesitas el usuario y password de GitHub~~
- GitKraken  -- Necesitas el usuario y password de GitHub

## Comandos para trabajar con el Docker.

* alias sail="bash ./vendor/bin/sail"

* Creamos el Docker con: 	sail up -d
* Destruir el Docker con:   sail down
* Ejecutamos las migraciones pendientes: sail artisan migrate --Ejemplo crear las tablas mysql
* Entrar en el Shell de un docker: sail shell o sail docker exec Numero_del_Docker bash EJ Numero_del_Docker:b328d7cda8cd
* Entrar en el mysqul dentro de docker: sail mysql



## Comandos adicionales para bash

* sudo apt-get install unrar=5.5.8
* sudo apt install unrar
* sail npm install
* sail npm run dev  -- Este es un comando estándar de npm (Node Package Manager). npm run se utiliza para ejecutar scripts definidos en el archivo package.json de un proyecto Node.js. En este caso, el script que se ejecuta es dev (Compilar assets).
* find . -name "*:Zone.Identifier" -type f -delete

## Comandos Git para usar desde linea de Comandos

* ssh-keygen -t ed25519 -C "developer-amplya" -- Aqui creamos un acceso SSH mediante una keygen que debemos poner en GitHub
  https://github.com/developer-amplya/ay-obras-nuvol/settings/keys en la parte de Deploy Keys añadimos "Add deploy key" la key generada
  se encuentra dentro de .ssh del directorio de usuario (ls -la recuerda que los directorios '.' esta ocultos)
  Puedes añadir una contraseña a la key cuando te la pida. "Enter passphrase (empty for no passphrase):"
* cat id_ed25519.pub -- visualizamos la clave pública y la copiamos a la Deploy Keys como una nueva con nuestro nombre para asi controlar   accesos
* git clone git@github.com:developer-amplya/ay-obras-nuvol.git ay-obras-nuvol - Así Clonamos el repositorio en el directorio ay-obras-nuvol o donde queramos
* A partir de ahora ya podemos usar los comandos git pull y git push
=======
# ay-obras-nuvol
Se encuentra en la url de pruebas https://ay-obras-nuvol.amplya-whale.es/
>>>>>>> 74ccba42bffd27c956c8872be29d753c444cf5ff
