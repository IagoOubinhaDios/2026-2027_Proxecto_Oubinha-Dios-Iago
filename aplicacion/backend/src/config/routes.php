<?php
use controller\AuthController;
use core\middleware\JwtUserMiddleware;
use core\middleware\JwtUserInvitadoMiddleware;
use controller\AdopcionController;
use controller\AnimalController;
use controller\AnimalEnfermedadController;
use controller\ComentarioController;
use controller\EnfermedadController;
use controller\FavoritoController;
use controller\MensajeController;
use controller\RefugioController;
use controller\UsuarioController;

// --- USUARIOS ---

$router->get(
    '/usuarios',
    [UsuarioController::class, 'index'],
    [JwtUserMiddleware::class]
);

$router->get(
    '/usuarios/add',
    [UsuarioController::class, 'add']
);

$router->post(
    '/usuarios',
    [UsuarioController::class, 'store']
);

$router->get(
    '/usuarios/{id_usuario}',
    [UsuarioController::class, 'show'],
    [JwtUserMiddleware::class]
);

$router->put(
    '/usuarios/{id_usuario}',
    [UsuarioController::class, 'update'],
    [JwtUserMiddleware::class]
);

$router->post(
    '/usuarios/{id_usuario}',
    [UsuarioController::class, 'update'],
    [JwtUserMiddleware::class]
);

$router->delete(
    '/usuarios/{id_usuario}',
    [UsuarioController::class, 'destroy'],
    [JwtUserMiddleware::class]
);


// --- FAVORITOS ---
$router->get(
    '/usuarios/{id_usuario}/favoritos',
    [FavoritoController::class, 'index_usuario'],
    [JwtUserMiddleware::class]
);

$router->post(
    '/usuarios/{id_usuario}/favoritos',
    [FavoritoController::class, 'store'],
    [JwtUserMiddleware::class]
);

$router->delete(
    '/usuarios/{id_usuario}/favoritos/{id_animal}',
    [FavoritoController::class, 'destroy'],
    [JwtUserMiddleware::class]
);

$router->post(
    '/animales/{id_animal}/favorito',
    [FavoritoController::class, 'add'],
    [JwtUserMiddleware::class]
);

$router->delete(
    '/animales/{id_animal}/favorito',
    [FavoritoController::class, 'destroy'],
    [JwtUserMiddleware::class]
);

// --- REFUGIOS ---
$router->get('/refugios', [RefugioController::class, 'index'], [JwtUserInvitadoMiddleware::class]);
$router->get('/refugios/add', [RefugioController::class, 'add'], [JwtUserMiddleware::class]);
$router->get('/refugios/{id_refugio}', [RefugioController::class, 'show'], [JwtUserInvitadoMiddleware::class]);
$router->post('/refugios', [RefugioController::class, 'store'], [JwtUserMiddleware::class]);
$router->put('/refugios/{id_refugio}', [RefugioController::class, 'update'], [JwtUserMiddleware::class]);
$router->delete('/refugios/{id_refugio}', [RefugioController::class, 'destroy'], [JwtUserMiddleware::class]);

// --- MENSAJES ---
$router->get(
    '/mensajes/{id_usuario}',
    [MensajeController::class, 'index'],
    [JwtUserMiddleware::class]
);

$router->get(
    '/mensajes/show/{id}',
    [MensajeController::class, 'show'],
    [JwtUserMiddleware::class]
);

$router->get(
    '/usuarios/{id_usuario}/mensajes/add',
    [MensajeController::class, 'add'],
    [JwtUserMiddleware::class]
);

$router->post(
    '/usuarios/{id_usuario}/mensajes/add',
    [MensajeController::class, 'add'],
    [JwtUserMiddleware::class]
);

$router->post(
    '/mensajes',
    [MensajeController::class, 'store'],
    [JwtUserMiddleware::class]
);

$router->delete(
    '/mensajes/{id}',
    [MensajeController::class, 'destroy'],
    [JwtUserMiddleware::class]
);

// --- ANIMALES ---
$router->get('/animales', [AnimalController::class, 'index'], [JwtUserInvitadoMiddleware::class]);
$router->get('/animales/add', [AnimalController::class, 'add'], [JwtUserMiddleware::class]);
$router->post('/animales', [AnimalController::class, 'store'], [JwtUserMiddleware::class]);
$router->get('/animales/{id_animal}', [AnimalController::class, 'show'], [JwtUserInvitadoMiddleware::class]);
$router->put('/animales/{id_animal}', [AnimalController::class, 'update'], [JwtUserMiddleware::class]);
$router->delete('/animales/{id_animal}', [AnimalController::class, 'destroy'], [JwtUserMiddleware::class]);

// --- COMENTARIOS ---
$router->get('/animales/{id_animal}/comentarios', [ComentarioController::class, 'index_animal'], [JwtUserMiddleware::class]);

$router->get('/animales/{id_animal}/comentarios/add', [ComentarioController::class, 'add'], [JwtUserMiddleware::class]);
$router->post('/animales/{id_animal}/comentarios', [ComentarioController::class, 'store'], [JwtUserMiddleware::class]);

$router->get(
    '/animales/{id_animal}/comentarios/{id_comentario}',
    [ComentarioController::class, 'show'],
    [JwtUserMiddleware::class]
);

$router->put(
    '/animales/{id_animal}/comentarios/{id_comentario}',
    [ComentarioController::class, 'update'],
    [JwtUserMiddleware::class]
);

$router->delete(
    '/animales/{id_animal}/comentarios/{id_comentario}',
    [ComentarioController::class, 'destroy'],
    [JwtUserMiddleware::class]
);


// --- ENFERMEDADES ---
$router->get('/enfermedades', [EnfermedadController::class, 'index'], [JwtUserMiddleware::class]);
$router->get('/enfermedades/add', [EnfermedadController::class, 'add'], [JwtUserMiddleware::class]);
$router->get('/enfermedades/{id}', [EnfermedadController::class, 'show'], [JwtUserMiddleware::class]);
$router->post('/enfermedades', [EnfermedadController::class, 'store'], [JwtUserMiddleware::class]);
$router->patch('/enfermedades/{id}', [EnfermedadController::class, 'update'], [JwtUserMiddleware::class]);
$router->delete('/enfermedades/{id}', [EnfermedadController::class, 'destroy'], [JwtUserMiddleware::class]);


// --- ENFERMEDADES DE UN ANIMAL ---
$router->get(
    '/animales/{id_animal}/enfermedades',
    [AnimalEnfermedadController::class, 'index'],
    [JwtUserMiddleware::class]
);

$router->get(
    '/animales/{id_animal}/enfermedades/{id_enfermedad}',
    [AnimalEnfermedadController::class, 'show'],
    [JwtUserMiddleware::class]
);

$router->get(
    '/animales/{id_animal}/enfermedades/add',
    [AnimalEnfermedadController::class, 'add'],
    [JwtUserMiddleware::class]
);

$router->post(
    '/animales/{id_animal}/enfermedades',
    [AnimalEnfermedadController::class, 'store'],
    [JwtUserMiddleware::class]
);

$router->patch(
    '/animales/{id_animal}/enfermedades/{id_enfermedad}',
    [AnimalEnfermedadController::class, 'update'],
    [JwtUserMiddleware::class]
);

$router->delete(
    '/animales/{id_animal}/enfermedades/{id_enfermedad}',
    [AnimalEnfermedadController::class, 'destroy'],
    [JwtUserMiddleware::class]
);

// --- ADOPCIONES ---
$router->get(
    '/adopciones',
    [AdopcionController::class, 'index'],
    [JwtUserMiddleware::class]
);

$router->get(
    '/adopciones/{id}',
    [AdopcionController::class, 'show'],
    [JwtUserMiddleware::class]
);

$router->get(
    '/adopciones/add/{id_animal}',
    [AdopcionController::class, 'add'],
    [JwtUserMiddleware::class]
);

$router->post(
    '/adopciones',
    [AdopcionController::class, 'store'],
    [JwtUserMiddleware::class]
);

$router->patch(
    '/adopciones/{id}/estado/{id_estado}',
    [AdopcionController::class, 'update'],
    [JwtUserMiddleware::class]
);

$router->delete(
    '/adopciones/{id}',
    [AdopcionController::class, 'destroy'],
    [JwtUserMiddleware::class]
);

$router->get(
    '/refugios/{id_refugio}/adopciones',
    [AdopcionController::class, 'listarAdopcionesRefugio'],
    [JwtUserMiddleware::class]
);

$router->get(
    '/animales/{id_animal}/adopciones',
    [AdopcionController::class, 'listarAdopcionesAnimal'],
    [JwtUserMiddleware::class]
);

$router->get('/', [AuthController::class, 'showLanding']);
$router->get('/login', [AuthController::class, 'showLogin']);
$router->post('/login', [AuthController::class, 'login']);
$router->post('/logout', [AuthController::class, 'logout']);