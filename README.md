# PawtnersFurever

- [Taboleiro do proxecto](#taboleiro-do-proxecto)
- [Descrición](#descrición)
- [Instalación / Posta en marcha](#instalación--posta-en-marcha)
- [Uso](#uso)
- [Sobre o autor](#sobre-o-autor)
- [Licenza](#licenza)
- [Índice](#índice)
- [Guía de contribución](#guía-de-contribución)
- [Links](#links)

## Taboleiro do proxecto

**Estado: En desenvolvemento.**

PawtnersFurever é un proxecto en desenvolvemento como parte do Proxecto de Fin de Ciclo. As súas funcionalidades principais están implementadas, aínda que continúa o traballo de revisión, mellora e corrección de posibles erros.

## Descrición

PawtnersFurever é unha aplicación web destinada a facilitar a adopción de animais e poñer en contacto persoas interesadas en adoptar con refuxios e asociacións protectoras. O seu obxectivo principal é ofrecer un espazo no que os animais que buscan un fogar poidan ter maior visibilidade e no que os procesos de adopción resulten máis accesibles e organizados.

A aplicación permite consultar animais dispoñibles, coñecer as súas características e información relevante sobre a súa saúde, así como solicitar a súa adopción. Tamén ofrece funcionalidades para que os refuxios poidan xestionar os seus animais, atender as solicitudes recibidas e manter actualizada a información dos seus perfís.

O proxecto desenvolveuse empregando PHP para a lóxica da aplicación, seguindo unha arquitectura Modelo-Vista-Controlador (MVC), e MariaDB para almacenar a información. A interface utiliza HTML, CSS e JavaScript, con peticións AJAX para actualizar determinados contidos sen necesidade de recargar a páxina. Ademais, emprégase Docker para facilitar a configuración e execución do entorno de desenvolvemento.

## Instalación / Posta en marcha

Para executar PawtnersFurever nun entorno local é necesario ter instalados:

- Docker.
- Docker Compose.

### Pasos de instalación

1. Clonar o repositorio:

   `git clone https://github.com/IagoOubinhaDios/PawtnersFurever.git`

2. Acceder ao directorio do proxecto:

   `cd PawtnersFurever`

3. Construír e iniciar os contedores:

   `docker compose up -d --build`

4. Acceder á aplicación desde o navegador:

   - Aplicación web: http://localhost
   - phpMyAdmin: http://localhost:8000

A base de datos MariaDB configúrase automaticamente mediante Docker Compose. O ficheiro `bd.sql` contén a estrutura e os datos iniciais empregados para a súa inicialización.

**Nota:** os scripts de inicialización da base de datos execútanse cando se crea por primeira vez o volume de datos de MariaDB. Se xa existe un volume anterior, os cambios realizados en `bd.sql` non se aplicarán automaticamente.

Para deter os contedores:

`docker compose down`

Os datos da base de datos consérvanse no volume de Docker ao deter os contedores deste xeito.

## Uso

PawtnersFurever ofrece diferentes funcionalidades segundo o tipo de usuario:

- **Usuarios interesados en adoptar:** poden consultar os animais dispoñibles, acceder ás súas fichas, gardar favoritos, realizar solicitudes de adopción e comunicarse cos refuxios.
- **Refuxios:** poden xestionar os seus animais, actualizar a súa información, consultar e tramitar solicitudes de adopción e atender as comunicacións recibidas.
- **Administradores:** dispoñen de ferramentas para xestionar os usuarios, os refuxios e os distintos elementos da aplicación.

A aplicación tamén permite consultar información sobre enfermidades dos animais, publicar comentarios e manter a comunicación entre os usuarios e os refuxios.

## Sobre o autor

O proxecto foi desenvolvido por **Iago Oubiña Dios**, estudante do ciclo formativo de Desenvolvemento de Aplicacións Multiplataforma (DAM), con formación tamén en Desenvolvemento de Aplicacións Web (DAW).

O meu interese polo desenvolvemento de software e pola creación de aplicacións web motivou a realización deste proxecto. A idea nace da intención de aplicar os coñecementos adquiridos durante a formación a unha problemática real, contribuíndo a facilitar a difusión dos animais que buscan un fogar e o contacto entre persoas adoptantes e refuxios.

Para contactar comigo durante o desenvolvemento do proxecto:

- Correo electrónico: **IagoOuDi@gmail.com**
- GitHub: **https://github.com/IagoOubinhaDios/2026-2027_Proxecto_Oubinha-Dios-Iago.git**

## Licenza

Este proxecto distribúese baixo os termos da **GNU Free Documentation License, versión 1.3 (GFDL 1.3)**.

Esta licenza permite copiar, distribuír e modificar a documentación do proxecto, sempre que se respecten as condicións establecidas nela.

O texto completo da licenza está dispoñible no ficheiro `LICENSE` incluído na raíz do repositorio e na [páxina oficial da Free Software Foundation](https://www.gnu.org/licenses/fdl-1.3.html).

## Índice

1. [Anteproxecto](./templates/1_Anteproxecto.md)
2. [Empresa](./templates/2_Empresa.md)
3. [Análise](./templates/3_Analise.md)
4. [Deseño](./templates/4_Deseño.md)
5. [Codificación e probas](./templates/5_Codificacion_e_probas.md)
6. [Implantación](./templates/6_Implantación.md)
7. [Referencias](./templates/7_Referencias.md)
8. [Incidencias](./templates/8_Incidencias.md)

## Guía de contribución

Calquera persoa interesada en colaborar con PawtnersFurever pode propoñer melloras ou comunicar posibles erros.

Algunhas formas de contribuír son:

- Propoñer novas funcionalidades.
- Identificar e comunicar erros da aplicación.
- Mellorar a interface e a accesibilidade.
- Optimizar e mellorar o código existente.
- Ampliar a documentación do proxecto.

As propostas e correccións poden realizarse mediante *Issues* e *Pull Requests* no repositorio de GitHub.

## Links
