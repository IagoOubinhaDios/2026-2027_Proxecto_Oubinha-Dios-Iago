# FASE DE CODIFICACIÓN E PROBAS

- [FASE DE CODIFICACIÓN E PROBAS](#fase-de-codificación-e-probas)
  - [1- Codificación](#1--codificación)
  - [2- Prototipos](#2--prototipos)
  - [3- Innovación](#3--innovación)
  - [4- Probas](#4--probas)

> Este documento explica como se debe realizar a fase de codificación e probas.

## 1- Codificación

Neste mesmo proxecto, pódese acceder ao código da aplicación, que se iré modificando e subindo co paso dos días, para que todo aquel que o requira poida acceder e ver como vai avanzando. Este código está na carpeta chamada 'aplicación'.


## 2- Prototipos

A continuación, no seguinte enlace todo aquel que poida acceder a este proxecto poderá ver o prototipo da aplicación, que mostrará unha primeira impresión de como se vería a aplicación. Este diseño non é definitivo e existe unha gran posibilidade de que se den cambios no mesmo mentras se vau facendo a aplicación.

[Prototipo da aplicación](https://www.figma.com/design/Gj8wNKwD8QMWkCQejskb0f/Mockups-Proyecto?t=3n5TeWOhDsIjdHFY-0)


## 3- Innovación

Aínda que neste proxecto está pensado tratar de usar texnoloxías innovadoras no ámbito nun futuro, com ose verá mais adiante no apartado de 'Melloras futuras', polo de agora non se utilizou ningún tipo de tecnoloxía que se poida considerar como tal, co obxetivo de que a aplicación fose mais sinxela de crear, modificar e usar nun inicio, e pensando en ir engadindo outros servizos conforme a aplicacińo vai obtendo fama e visibilidade.


## 4. Probas

Durante o desenvolvemento da aplicación realizáronse diferentes probas para verificar o correcto funcionamento das funcionalidades implementadas. Os principais tipos de erros atopados ou que podían aparecer foron os seguintes:

### 1. Erros de validación de formularios
Detectáronse posibles problemas relacionados coa introdución de datos incorrectos por parte dos usuarios:
- Campos obrigatorios baleiros.
- Correos electrónicos con formato non válido.
- Valores numéricos fóra dos límites establecidos.
- Datos demasiado longos ou incorrectos.

**Solución:** implementáronse validacións tanto no cliente como no servidor e mostráronse mensaxes de erro informativas.


### 2. Erros de permisos e control de acceso
Ao existir distintos tipos de usuarios (administradores, usuarios e refuxios), era necesario comprobar que cada un só puidese acceder ás funcionalidades permitidas.
- Acceso non autorizado a páxinas restrinxidas.
- Modificación ou eliminación de información sen permisos suficientes.
- Acceso a datos doutros usuarios.

**Solución:** verificouse a sesión e o tipo de usuario en controladores e vistas antes de executar cada acción.


### 3. Erros relacionados coa base de datos
Durante as operacións de creación, modificación e eliminación podían producirse incidencias como:
- Consultas SQL incorrectas.
- Rexistros inexistentes.
- Referencias a elementos eliminados.
- Problemas coas claves foráneas.

**Solución:** utilizáronse consultas preparadas, comprobacións previas e bloques `try-catch` para capturar excepcións.


### 4. Erros lóxicos da aplicación
Foron os erros máis frecuentes durante o desenvolvemento:
- Actualización de datos incorrectos.
- Eliminación de rexistros cando se pretendía modificalos.
- Aplicación incorrecta dos permisos.
- Mostrado de información errónea nalgunhas vistas.

**Solución:** realizáronse probas funcionais para cada caso de uso e revisouse a lóxica dos controladores e modelos.


### 5. Erros na subida de imaxes e ficheiros
Ao permitir subir fotografías de animais, usuarios e refuxios podían aparecer problemas como:
- Formatos non admitidos.
- Fallos na carga do ficheiro.
- Rutas incorrectas.
- Imaxes inexistentes.

**Solución:** validouse o ficheiro recibido e empregáronse imaxes por defecto cando foi necesario.


### 6. Erros de seguridade
Tratándose dunha aplicación con rexistro e autenticación de usuarios, prestouse especial atención a:
- Inxección SQL.
- Cross-Site Scripting (XSS).
- Manipulación de parámetros na URL.
- Accesos non autorizados.

**Solución:** utilizáronse consultas preparadas mediante PDO, a función `htmlspecialchars()` e controis de permisos en todas as accións sensibles.


### Conclusión

As probas realizadas permitiron comprobar o correcto funcionamento da aplicación en condicións normais e ante situacións de erro. Os problemas detectados foron corrixidos mediante validacións adicionais, melloras na xestión de permisos, tratamento de excepcións e revisión da lóxica da aplicación, conseguindo un sistema máis robusto, seguro e fiable.

[**<-Anterior**](../README.md)
