# FASE DE DESEÑO

- [FASE DE DESEÑO](#fase-de-deseño)
  - [1- Diagrama da arquitectura](#1--diagrama-da-arquitectura)
    - [🔷 Diagrama xeral da arquitectura](#-diagrama-xeral-da-arquitectura)
    - [🔷 Explicación da arquitectura](#-explicación-da-arquitectura)
      - [1. Frontend (Cliente)](#1-frontend-cliente)
      - [2. Backend (Servidor)](#2-backend-servidor)
      - [3. Base de datos](#3-base-de-datos)
    - [🔷 Infraestrutura e despregue](#-infraestrutura-e-despregue)
  - [2- Casos de uso](#2--casos-de-uso)
  - [3- Diagrama de Base de Datos](#3--diagrama-de-base-de-datos)
  - [4- Deseño de interface de usuarios](#4--deseño-de-interface-de-usuarios)


## 1- Diagrama da arquitectura

---

### 🔷 Diagrama xeral da arquitectura
```
            ┌───────────────────────────────┐
            │          USUARIO              │
            │ (Navegador web / Móbil)       │
            └───────────────┬───────────────┘
                            │ HTTP/HTTPS
                            ▼
            ┌───────────────────────────────┐
            │           FRONTEND            │
            │  HTML5 + CSS3 + JavaScript    │
            │                               │
            │ - Interface de usuario        │
            │ - Formularios                 │
            │ - Visualización de animais    │
            └───────────────┬───────────────┘
                            │ Peticións HTTP
                            ▼
            ┌───────────────────────────────┐
            │            BACKEND            │
            │              PHP              │
            │                               │
            │ - Lóxica da aplicación        │
            │ - Xestión de usuarios         │
            │ - Procesamento de formularios │
            │ - Control de sesións          │
            └───────────────┬───────────────┘
                            │ Consultas SQL
                            ▼
            ┌───────────────────────────────┐
            │        BASE DE DATOS          │
            │            MySQL              │
            │                               │
            │ - Usuarios                    │
            │ - Animais                     │
            │ - Refuxios                    │
            │ - Solicitudes de adopción     │
            └───────────────────────────────┘
```

---

### 🔷 Explicación da arquitectura
A arquitectura da aplicación segue un modelo **cliente-servidor**, estruturado en tres capas principais:

#### 1. Frontend (Cliente)
É a parte visible da aplicación coa que interactúan os usuarios a través do navegador web. Está desenvolvida con **HTML5, CSS3 e JavaScript** e permite:
- Consultar os animais dispoñibles para adopción.
- Ver detalles de cada mascota.
- Enviar formularios de contacto ou solicitude.
- Navegar pola aplicación de forma intuitiva.

#### 2. Backend (Servidor)
Desenvolvido en **PHP**, encárgase de xestionar toda a lóxica da aplicación:
- Procesa as peticións enviadas desde o frontend.
- Xestiona usuarios (rexistro, inicio de sesión).
- Administra os datos dos animais e refuxios.
- Valida e procesa formularios.
- Controla a seguridade e sesións.
Segue unha estrutura baseada no patrón **MVC (Modelo-Vista-Controlador)** para mellorar a organización do código.

#### 3. Base de datos
Utilízase **MySQL** para almacenar toda a información da aplicación:
- Datos dos usuarios.
- Información dos animais.
- Datos das protectoras/refuxios.
- Solicitudes de adopción.
O backend comunícase coa base de datos mediante consultas SQL para gardar, modificar ou recuperar información.

### 🔷 Infraestrutura e despregue
A aplicación estará aloxada nun **servidor web con Apache**, incluído nun hosting compatible con PHP e MySQL:
```
┌─────────────────────────────────────────────┐
│                HOSTING WEB                  │
│                                             │
│  ┌───────────────┐   ┌───────────────────┐  │
│  │ Servidor Web  │   │   Base de Datos   │  │
│  │   (Apache)    │   │      MySQL        │  │
│  │               │   │                   │  │
│  │  PHP Backend  │   │   Datos App       │  │
│  └───────────────┘   └───────────────────┘  │
│                                             │
│  Dominio + SSL (HTTPS)                      │
└─────────────────────────────────────────────┘
```



## 2- Casos de uso

**Diagrama de casos de uso**

![Diagrama de casos de uso](../doc/img/DiagramaCasosDeUso.PNG)



## 3- Diagrama de Base de Datos

**Modelo Entidad/Relación:**

![Modelo Entidad/Relación](../doc/img/Entidad-Relacion.png)

**Modelo relacional:**

![Modelo relacional](../doc/img/Modelo_relacional.png)

## 4- Deseño de interface de usuarios

Finalmente, en el siguiente proyecto de Figma mostramos algunos mockups de como se verían las distintas páginas, además de como se navegaría por ellas.

[**Prototipo de deseño**](https://www.figma.com/design/Gj8wNKwD8QMWkCQejskb0f/Mockups-Proyecto?node-id=0-1&t=DFrxq5SxdXSLbUOL-1)

[**<-Anterior**](../README.md)
