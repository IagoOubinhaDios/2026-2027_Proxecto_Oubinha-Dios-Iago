# FASE DE IMPLANTACIÓN

- [FASE DE IMPLANTACIÓN](#fase-de-implantación)
  - [1- Manual técnico](#1--manual-técnico)
    - [1.1- Instalación](#11--instalación)
    - [1.2- Administración do sistema](#12--administración-do-sistema)
  - [2- Manual de usuario](#2--manual-de-usuario)
  - [3- Melloras futuras](#3--melloras-futuras)


# 1- Manual técnico

## 1.1- Instalación

Para executar a aplicación nun contorno de produción será necesario dispoñer dun servizo de hosting compatible con PHP e MySQL, así como dun dominio asociado á aplicación.

### Requisitos de hardware

Ao tratarse dunha aplicación web de tamaño reducido, os requisitos mínimos recomendados son:

* 1 vCPU.
* 1 GB de memoria RAM.
* Entre 2 e 3 GB de almacenamento SSD.
* Conectividade permanente a Internet.

### Software necesario

O servidor deberá contar con:

* Sistema operativo Linux.
* Servidor web Apache.
* PHP 8.0 ou superior.
* MySQL.
* PHPMyAdmin para a administración da base de datos.
* Certificado SSL para permitir conexións seguras mediante HTTPS.
* Panel de administración tipo cPanel ou similar.

### Pasos de instalación

1. Contratar un servizo de hosting compatible con PHP e MySQL.
2. Rexistrar e configurar un dominio para a aplicación (por exemplo, **[www.pawtnersfurever.com](http://www.pawtnersfurever.com)**).
3. Crear unha base de datos MySQL desde o panel de administración do hosting.
4. Crear un usuario con permisos completos sobre a base de datos.
5. Importar o ficheiro SQL incluído no proxecto mediante PHPMyAdmin.
6. Subir os ficheiros da aplicación ao directorio público do servidor mediante FTP ou o xestor de ficheiros do hosting.
7. Configurar os parámetros de conexión á base de datos no ficheiro de configuración da aplicación:

   * Host.
   * Nome da base de datos.
   * Usuario.
   * Contrasinal.
8. Configurar os permisos necesarios para os directorios destinados á subida de imaxes.
9. Activar o certificado SSL para garantir a comunicación segura mediante HTTPS.
10. Comprobar o correcto funcionamento da aplicación accedendo ao dominio configurado.

### Usuarios da aplicación

A aplicación contará cos seguintes perfís de usuario:

* **Administrador:** responsable da xestión global da plataforma.
* **Refuxio ou protectora:** encargado da publicación e administración dos animais.
* **Usuario adoptante:** poderá consultar animais, gardar favoritos, comentar e solicitar adopcións.

### Diagrama de despregue

A aplicación seguirá unha arquitectura cliente-servidor composta por:

* Cliente web accesible mediante navegador.
* Servidor Apache con PHP.
* Base de datos MySQL.
* Panel de administración PHPMyAdmin.
* Comunicación segura mediante HTTPS.

### Contorno empregado durante o desenvolvemento

Aínda que o despregue previsto para produción é o descrito anteriormente, durante o desenvolvemento e realización das probas utilizouse un contorno local baseado en:

* XAMPP.
* Apache.
* PHP 8.
* MySQL.
* PHPMyAdmin.

Este contorno permitiu desenvolver e validar a aplicación sen necesidade de contratar un servizo de hosting durante a fase académica do proxecto. A continuación, añadirase o proceso de instalación no contorno: 

### Requisitos de hardware

Para o desenvolvemento e execución local da aplicación recoméndase:

- Procesador: Intel i3 ou superior.
- Memoria RAM: mínimo 4 GB.
- Almacenamento: mínimo 10 GB libres.
- Conexión a internet para descargar dependencias e realizar probas.

### Software necesario

As ferramentas necesarias para executar a aplicación son:

- Sistema operativo: Windows, Linux ou macOS.
- XAMPP: entorno local que inclúe:
  - Apache.
  - PHP 8 ou superior.
  - MySQL.
  - PHPMyAdmin.
- Navegador web actualizado (Google Chrome, Firefox ou Edge).
- Editor de código como Visual Studio Code.

### Pasos de instalación
1. Descargar e instalar XAMPP.
2. Iniciar os servizos Apache e MySQL desde o panel de control de XAMPP.
3. Copiar o proxecto no directorio: htdocs/
4. Acceder a PHPMyAdmin desde: http://localhost/phpmyadmin
5. Crear unha base de datos chamada: pawtnersfurever
6. Importar o ficheiro `.sql` incluído no proxecto para crear as táboas e datos iniciais.
7. Configurar os parámetros de conexión á base de datos no ficheiro de configuración da aplicación:
   Host: localhost
   Usuario: root
   Contrasinal:
   Base de datos: pawtnersfurever
8. Acceder á aplicación desde o navegador: http://localhost/pawtnersfurever

### Usuarios da aplicación

A aplicación contará inicialmente cos seguintes tipos de usuarios:

- **Administrador**: encargado da xestión global da plataforma.
- **Protectora ou refuxio**: poderá publicar e administrar animais.
- **Usuario adoptante**: poderá consultar animais e enviar solicitudes de contacto.

### Diagrama de despregue

A aplicación seguirá unha arquitectura cliente-servidor:

- Cliente web accesible desde navegador.
- Servidor Apache con PHP.
- Base de datos MySQL.
- Comunicación mediante protocolo HTTPS.



## 1.2- Administración do sistema

Unha vez despregada a aplicación, será necesario realizar determinadas tarefas de mantemento e administración para garantir o correcto funcionamento do sistema.

### Copias de seguridade do sistema

Recoméndase realizar copias de seguridade semanais dos seguintes elementos:

- Arquivos da aplicación.
- Imaxes dos animais.
- Configuración do servidor.

Estas copias poderán almacenarse nun disco externo ou nun servizo de almacenamento na nube.

### Copias de seguridade da base de datos

A base de datos MySQL deberá exportarse periodicamente mediante PHPMyAdmin ou comandos MySQL:

    mysqldump -u root pawtnersfurever > copia.sql

### Xestión de usuarios

O administrador poderá:

- Crear e eliminar contas.
- Modificar permisos.
- Bloquear usuarios con actividade sospeitosa.

### Xestión de seguridade

Para mellorar a seguridade do sistema aplicaranse as seguintes medidas:

- Validación de formularios.
- Contrasinais cifrados.
- Protección fronte a inxección SQL.
- Control de sesións e autenticación.

### Xestión de incidencias

Os principais tipos de incidencias que poden aparecer son:

#### Incidencias do sistema

- Accesos non autorizados.
- Fallos do servidor.
- Problemas coa base de datos.

#### Incidencias da aplicación

- Erros nos formularios.
- Problemas na subida de imaxes.
- Fallos de navegación ou visualización.

Nestes casos revisaranse os rexistros do servidor e realizaranse tarefas de mantemento correctivo.


# 2- Manual de usuario

A aplicación está deseñada para ser intuitiva e sinxela, polo que non será necesaria unha formación técnica avanzada para os usuarios.

Non obstante, proporcionarase unha pequena guía de uso accesible desde a propia web.

## Funcionalidades principais

### Usuarios adoptantes

Os usuarios poderán:

- Consultar animais dispoñibles.
- Solicitar adopción de animais.
- Engadir comentarios e puntuacións aos animais.
- Engadir e visualizar unha listaxe de animais favoritos.
- Consultar refuxios da aplicación.
- Poñerse en contacto con refuxios mediante mensaxes.
- Ver información detallada.
- Filtrar segundo características.

### Protectoras e refuxios

As entidades rexistradas poderán:

- Engadir novos animais.
- Editar información e fotografías tanto do seu refuxio como dos animais.
- Xestionar solicitudes de adopción recibidas.

### Administrador

O administrador poderá:

- Supervisar publicacións.
- Xestionar usuarios.
- Eliminar contido incorrecto.
- Controlar o funcionamento xeral da plataforma.

## FAQ básica

### Como podo adoptar un animal?

Accedendo ao perfil do animal e completando o formulario de contacto.

### É necesario rexistrarse?

Para consultar animais non será necesario, pero si para publicar información ou realizar certas accións como, principalmente, solicitar directamente dende a páxina adopcións.

### Como contactar cunha protectora?

Cada perfil de animal e de refuxio incluirá a posibilidade de mandar mensaxes ao refuxio correspondente.

### Usuarios para pruebas

Co fin de facilitar as probar da aplicación, púxose no código que se ao entrar ao login non hai mínimo un usuario creado de cada tipo (administrador, usuario e refuxio), crearase un automáticamente. Os datos destos usuarios para iniciar sesión son:

- Administrador:
  - __Nome de usuario__: **admin**
  - __Contrasinal__: **abc**

- Usuario estándar:
  - __Nome de usuario__: **ioubina**
  - __Contrasinal__: **abc**

- Administrador:
  - __Nome de usuario__: **pfelices**
  - __Contrasinal__: **abc**
  - __Refuxio asociado__: **Patas Felices** (co documento SQL pra crear a base de datos adxuntado xunto ao proxecto, créanse varios refuxios pra axilizar o proceso de probas, sendo este refuxio un deles)



# 3- Melloras futuras

No futuro poderían implementarse novas funcionalidades para ampliar as capacidades da aplicación:

- Aplicación móbil para Android e iOS.
- Xeolocalización de refuxios e animais.
- Posibilidade de que os refuxios leven un rexistro dos estados polos que un animal pasa.
- Integración con redes sociais.
- Notificacións por correo electrónico.
- Integración con clínicas veterinarias.
- Implementación de IA para recomendar mascotas segundo preferencias dos usuarios.

Estas melloras permitirían aumentar a utilidade da plataforma e mellorar a experiencia dos usuarios.

[**<-Anterior**](../README.md)
