<?php

namespace controller;

use core\Request;
use model\ComentarioModel;
use model\AnimalModel;
use model\UsuarioModel;
use model\vo\ComentarioVo;

class ComentarioController extends Controller
{
    private Request $request;

    public function __construct()
    {
        parent::__construct();
        $this->request = new Request();
    }

    /**
     * Respuesta JSON.
     */
    private function responderJson(array $datos, int $codigo = 200): void
    {
        http_response_code($codigo);
        header('Content-Type: application/json; charset=utf-8');

        echo json_encode($datos, JSON_UNESCAPED_UNICODE);
        exit;
    }

    /**
     * Obtiene los datos del comentario para AJAX.
     */
    private function datosComentario(ComentarioVo $comentario): array
    {
        $usuario = UsuarioModel::getById(
            $comentario->getIdUsuario()
        );

        return [
            'id_comentario' => $comentario->getIdComentario(),
            'id_animal' => $comentario->getIdAnimal(),
            'contenido' => $comentario->getContenido(),
            'puntuacion' => $comentario->getPuntuacion(),
            'fecha' => $comentario->getFecha(),
            'id_usuario' => $comentario->getIdUsuario(),
            'nombre_usuario' => $usuario
                ? $usuario->getNombreUsuario()
                : 'Usuario desconocido'
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | GET /animales/{id_animal}/comentarios
    |--------------------------------------------------------------------------
    */

    public function index_animal(int $idAnimal)
    {
        try {

            $animal = AnimalModel::getById($idAnimal);

            if (!$animal) {
                $this->vista->showView(
                    'listado',
                    [
                        'tipo' => 'comentario',
                        'comentarios' => [],
                        'animal' => null,
                        'errores' => ['Animal no encontrado']
                    ]
                );
                return;
            }

            $filters = [
                'usuario' => $_GET['usuario'] ?? null,
                'contenido' => $_GET['contenido'] ?? null,
                'puntuacion' => $_GET['puntuacion'] ?? null,
                'orden' => $_GET['orden'] ?? ''
            ];

            $comentarios = ComentarioModel::getFilter(
                $idAnimal,
                $filters
            );

            // Respuesta AJAX
            if (isset($_GET['ajax']) && $_GET['ajax'] === '1') {

                $resultado = [];

                foreach ($comentarios as $comentario) {
                    $resultado[] = $this->datosComentario($comentario);
                }

                $this->responderJson($resultado);
            }

            $this->vista->showView(
                'listado',
                [
                    'tipo' => 'comentario',
                    'comentarios' => $comentarios,
                    'animal' => $animal
                ]
            );

        } catch (\Throwable $th) {

            error_log(
                'ComentarioController->index_animal(): '
                . $th->getMessage()
            );

            if (isset($_GET['ajax']) && $_GET['ajax'] === '1') {
                $this->responderJson([
                    'error' => 'Error al cargar los comentarios'
                ], 500);
            }

            $this->vista->showView(
                'listado',
                [
                    'tipo' => 'comentario',
                    'comentarios' => [],
                    'animal' => AnimalModel::getById($idAnimal),
                    'errores' => ['Error al mostrar comentarios']
                ]
            );
        }
    }

    /*
    |--------------------------------------------------------------------------
    | GET + POST formulario comentario
    |--------------------------------------------------------------------------
    */

    public function addComentario(int $id_animal)
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->store($id_animal);
            return;
        }

        $animal = AnimalModel::getById($id_animal);

        $this->vista->showView(
            'formulario',
            [
                'tipo' => 'comentario',
                'animal' => $animal
            ]
        );
    }

    /*
    |--------------------------------------------------------------------------
    | POST crear comentario
    |--------------------------------------------------------------------------
    */

    public function store(int $idAnimal)
    {
        $errores = [];

        $contenido = trim($_POST['contenido'] ?? '');
        $puntuacion = filter_var(
            $_POST['puntuacion'] ?? null,
            FILTER_VALIDATE_INT
        );

        $idUsuario = (int) ($_SESSION['usuario']['id'] ?? 0);

        if ($contenido === '') {
            $errores[] = 'Contenido obligatorio';
        }

        if (
            $puntuacion === false || $puntuacion === null ||
            $puntuacion < 1 || $puntuacion > 5
        ) {
            $errores[] = 'La puntuación debe estar entre 1 y 5';
        }

        if ($idUsuario <= 0) {
            $errores[] = 'Usuario inválido';
        }

        $animal = AnimalModel::getById($idAnimal);

        if (!$animal) {
            $errores[] = 'Animal no encontrado';
        }

        if (!empty($errores)) {

            if (isset($_POST['ajax']) && $_POST['ajax'] === '1') {
                $this->responderJson([
                    'success' => false,
                    'errors' => $errores
                ], 422);
            }

            $this->vista->showView(
                'formulario',
                [
                    'tipo' => 'comentario',
                    'animal' => $animal,
                    'errores' => $errores
                ]
            );

            return;
        }

        try {

            $comentario = new ComentarioVo(
                null,
                $contenido,
                $puntuacion,
                date('Y-m-d H:i:s'),
                $idUsuario,
                $idAnimal
            );

            $resultado = ComentarioModel::add($comentario);

            if (!$resultado) {

                if (isset($_POST['ajax']) && $_POST['ajax'] === '1') {

                    $this->responderJson([
                        'success' => false,
                        'error' => 'No se pudo añadir el comentario'
                    ], 500);
                }

                $this->vista->showView(
                    'formulario',
                    [
                        'tipo' => 'comentario',
                        'animal' => $animal,
                        'errores' => ['No se pudo añadir el comentario']
                    ]
                );

                return;
            }

            if (isset($_POST['ajax']) && $_POST['ajax'] === '1') {

                $_SESSION['flash_success'] = 'Comentario añadido correctamente';

                $this->responderJson([
                    'success' => true,
                    'redirect' => '/animales/' . $idAnimal . '/comentarios'
                ]);
            }

            $this->vista->showView(
                'listado',
                [
                    'tipo' => 'comentario',
                    'comentarios' => ComentarioModel::getByAnimal($idAnimal),
                    'animal' => $animal
                ]
            );

        } catch (\Throwable $th) {

            error_log(
                'ComentarioController->store(): '
                . $th->getMessage()
            );

            if (isset($_POST['ajax']) && $_POST['ajax'] === '1') {
                $this->responderJson([
                    'success' => false,
                    'error' => 'Error al añadir el comentario'
                ], 500);
            }

            $this->vista->showView(
                'formulario',
                [
                    'tipo' => 'comentario',
                    'animal' => $animal,
                    'errores' => ['Error al añadir comentario']
                ]
            );
        }
    }

    /*
    |--------------------------------------------------------------------------
    | GET /animales/{idAnimal}/comentarios/{idComentario}
    |--------------------------------------------------------------------------
    */

    public function show(int $idAnimal, int $idComentario)
    {
        try {

            $comentario = ComentarioModel::getById($idComentario);

            if (!$comentario || (int) $comentario->getIdAnimal() !== $idAnimal) {

                $this->vista->showView(
                    'listado',
                    [
                        'tipo' => 'comentario',
                        'comentarios' => ComentarioModel::getByAnimal($idAnimal),
                        'animal' => AnimalModel::getById($idAnimal),
                        'errores' => ['Comentario no encontrado']
                    ]
                );

                return;
            }

            $animal = AnimalModel::getById($idAnimal);
            $usuario = UsuarioModel::getById($comentario->getIdUsuario());

            $this->vista->showView(
                'detalle',
                [
                    'tipo' => 'comentario',
                    'comentario' => $comentario,
                    'animal' => $animal,
                    'usuario' => $usuario
                ]
            );

        } catch (\Throwable $th) {

            error_log(
                'ComentarioController->show(): '
                . $th->getMessage()
            );

            $this->vista->showView(
                'listado',
                [
                    'tipo' => 'comentario',
                    'comentarios' => ComentarioModel::getByAnimal($idAnimal),
                    'animal' => AnimalModel::getById($idAnimal),
                    'errores' => ['Error al mostrar el comentario']
                ]
            );
        }
    }

    /*
    |--------------------------------------------------------------------------
    | PUT /animales/{idAnimal}/comentarios/{idComentario}
    |--------------------------------------------------------------------------
    */

    public function update(int $idAnimal, int $idComentario)
    {
        $comentarioActual = null;

        try {

            $comentarioActual = ComentarioModel::getById($idComentario);

            if (!$comentarioActual || (int) $comentarioActual->getIdAnimal() !== $idAnimal) {

                if (isset($_POST['ajax']) && $_POST['ajax'] === '1') {
                    $this->responderJson([
                        'success' => false,
                        'error' => 'Comentario no encontrado'
                    ], 404);
                }

                return;
            }

            $contenido = trim($_POST['contenido'] ?? '');
            $puntuacion = filter_var(
                $_POST['puntuacion'] ?? null,
                FILTER_VALIDATE_INT
            );

            $errores = [];

            if ($contenido === '') {
                $errores[] = 'Contenido obligatorio';
            }

            if (
                $puntuacion === false || $puntuacion === null ||
                $puntuacion < 1 || $puntuacion > 5
            ) {
                $errores[] = 'La puntuación debe estar entre 1 y 5';
            }

            if (!empty($errores)) {

                if (isset($_POST['ajax']) && $_POST['ajax'] === '1') {
                    $this->responderJson([
                        'success' => false,
                        'errors' => $errores
                    ], 422);
                }

                $this->vista->showView(
                    'detalle',
                    [
                        'tipo' => 'comentario',
                        'comentario' => $comentarioActual,
                        'animal' => AnimalModel::getById($idAnimal),
                        'usuario' => UsuarioModel::getById(
                            $comentarioActual->getIdUsuario()
                        ),
                        'errores' => $errores
                    ]
                );

                return;
            }

            $comentario = new ComentarioVo();

            $comentario
                ->setIdComentario($idComentario)
                ->setContenido($contenido)
                ->setPuntuacion($puntuacion)
                ->setFecha($comentarioActual->getFecha())
                ->setIdUsuario($comentarioActual->getIdUsuario())
                ->setIdAnimal($comentarioActual->getIdAnimal());

            if (!ComentarioModel::update($comentario)) {

                if (isset($_POST['ajax']) && $_POST['ajax'] === '1') {
                    $this->responderJson([
                        'success' => false,
                        'error' => 'No se pudo modificar el comentario'
                    ], 500);
                }

                $this->vista->showView(
                    'detalle',
                    [
                        'tipo' => 'comentario',
                        'comentario' => $comentarioActual,
                        'animal' => AnimalModel::getById($idAnimal),
                        'usuario' => UsuarioModel::getById(
                            $comentarioActual->getIdUsuario()
                        ),
                        'errores' => ['No se pudo modificar el comentario']
                    ]
                );

                return;
            }

            $comentarioActualizado = ComentarioModel::getById($idComentario);

            if (isset($_POST['ajax']) && $_POST['ajax'] === '1') {
                $this->responderJson([
                    'success' => true,
                    'contenido' => $comentarioActualizado->getContenido(),
                    'puntuacion' => $comentarioActualizado->getPuntuacion()
                ]);
            }

            $this->vista->showView(
                'detalle',
                [
                    'tipo' => 'comentario',
                    'comentario' => $comentarioActualizado,
                    'animal' => AnimalModel::getById($idAnimal),
                    'usuario' => UsuarioModel::getById(
                        $comentarioActual->getIdUsuario()
                    ),
                    'success' => 'Comentario modificado correctamente'
                ]
            );

        } catch (\Throwable $th) {

            error_log(
                'ComentarioController->update(): '
                . $th->getMessage()
            );

            if (isset($_POST['ajax']) && $_POST['ajax'] === '1') {
                $this->responderJson([
                    'success' => false,
                    'error' => 'Error al modificar el comentario'
                ], 500);
            }

            $this->vista->showView(
                'detalle',
                [
                    'tipo' => 'comentario',
                    'comentario' => $comentarioActual,
                    'animal' => AnimalModel::getById($idAnimal),
                    'usuario' => $comentarioActual
                        ? UsuarioModel::getById($comentarioActual->getIdUsuario())
                        : null,
                    'errores' => ['Error al modificar comentario']
                ]
            );
        }
    }

    /*
    |--------------------------------------------------------------------------
    | DELETE /animales/{idAnimal}/comentarios/{idComentario}
    |--------------------------------------------------------------------------
    */

    public function destroy(int $idAnimal, int $idComentario)
    {
        try {

            $comentario = ComentarioModel::getById($idComentario);

            if (!$comentario || (int) $comentario->getIdAnimal() !== $idAnimal) {

                if (isset($_GET['ajax']) && $_GET['ajax'] === '1') {
                    $this->responderJson([
                        'success' => false,
                        'error' => 'Comentario no encontrado'
                    ], 404);
                }

                return;
            }

            if (!ComentarioModel::delete($idComentario)) {

                if (isset($_GET['ajax']) && $_GET['ajax'] === '1') {
                    $this->responderJson([
                        'success' => false,
                        'error' => 'No se pudo eliminar el comentario'
                    ], 500);
                }

                $this->vista->showView(
                    'detalle',
                    [
                        'tipo' => 'comentario',
                        'comentario' => $comentario,
                        'animal' => AnimalModel::getById($idAnimal),
                        'usuario' => UsuarioModel::getById(
                            $comentario->getIdUsuario()
                        ),
                        'errores' => ['No se pudo eliminar el comentario']
                    ]
                );

                return;
            }

            if (isset($_GET['ajax']) && $_GET['ajax'] === '1') {

                $_SESSION['flash_success'] = 'Comentario eliminado correctamente';

                $this->responderJson([
                    'success' => true,
                    'redirect' => '/animales/' . $idAnimal . '/comentarios'
                ]);
            }

            $this->vista->showView(
                'listado',
                [
                    'tipo' => 'comentario',
                    'comentarios' => ComentarioModel::getByAnimal($idAnimal),
                    'animal' => AnimalModel::getById($idAnimal)
                ]
            );

        } catch (\Throwable $th) {

            error_log(
                'ComentarioController->destroy(): '
                . $th->getMessage()
            );

            if (isset($_GET['ajax']) && $_GET['ajax'] === '1') {
                $this->responderJson([
                    'success' => false,
                    'error' => 'Error al eliminar el comentario'
                ], 500);
            }

            $this->vista->showView(
                'detalle',
                [
                    'tipo' => 'comentario',
                    'comentario' => ComentarioModel::getById($idComentario),
                    'animal' => AnimalModel::getById($idAnimal),
                    'errores' => ['Error al eliminar el comentario']
                ]
            );
        }
    }
}
