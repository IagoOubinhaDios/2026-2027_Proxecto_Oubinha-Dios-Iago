<?php
namespace controller;

use core\Request;
use core\Response;
use model\ComentarioModel;
use model\AnimalModel;
use model\UsuarioModel;
use model\vo\ComentarioVo;
use Exception;

class ComentarioController extends Controller
{
    private Request $request;

    public function __construct()
    {
        parent::__construct();
        $this->request = new Request();
    }

    /*
    |--------------------------------------------------------------------------
    | GET /animales/{id_animal}/comentarios
    |--------------------------------------------------------------------------
    */

    public function index_animal(int $idAnimal)
    {
        try {

            $registros = ComentarioModel::getByAnimal($idAnimal);

            $animal = AnimalModel::getById($idAnimal);

            if ($registros !== null && $animal !== null) {

                $this->vista->showView(
                    'listado',
                    [
                        'tipo' => 'comentarios',
                        'comentarios' => $registros,
                        'animal' => $animal
                    ]
                );

            } else {

                $this->vista->showView(
                    'listado',
                    [
                        'tipo' => 'comentarios',
                        'comentarios' => [],
                        'animal' => AnimalModel::getById($idAnimal),
                        'errores' => [
                            'No se pudieron cargar los comentarios'
                        ]
                    ]
                );

            }

        } catch (\Throwable $th) {

            error_log(
                "ComentarioController->index_animal() " .
                $th->getMessage()
            );

            $this->vista->showView(
                'listado',
                [
                    'tipo' => 'comentarios',
                    'comentarios' => [],
                    'animal' => AnimalModel::getById($idAnimal),
                    'errores' => [
                        'Error al mostrar comentarios'
                    ]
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
        $errores = [];

        $id_usuario =
            (int) ($_SESSION['usuario']['id'] ?? 0);

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $contenido =
                trim($_POST['contenido'] ?? '');

            $puntuacion =
                (int) ($_POST['puntuacion'] ?? 0);

            if ($contenido === '') {

                $errores[] =
                    'Contenido vacío';

            }

            if (
                $puntuacion < 1 ||
                $puntuacion > 5
            ) {

                $errores[] =
                    'Puntuación inválida';

            }

            if ($id_usuario <= 0) {

                $errores[] =
                    'Usuario inválido';

            }

            if ($id_animal <= 0) {

                $errores[] =
                    'Animal inválido';

            }

            if (!empty($errores)) {

                $animal =
                    AnimalModel::getById($id_animal);

                $this->vista->showView(
                    "formulario",
                    [
                        'tipo' => 'comentario',
                        'errores' => $errores,
                        'animal' => $animal
                    ]
                );

                return;
            }

            $comentario = new ComentarioVo(
                null,
                $contenido,
                $puntuacion,
                date('Y-m-d H:i:s'),
                $id_usuario,
                $id_animal
            );

            if (!ComentarioModel::add($comentario)) {

                $animal = AnimalModel::getById($id_animal);

                $this->vista->showView(
                    "formulario",
                    [
                        'tipo' => 'comentario',
                        'animal' => $animal,
                        'errores' => [
                            'No se pudo añadir el comentario'
                        ]
                    ]
                );

                return;

            } else {

                $this->vista->showView(
                    'listado',
                    [
                        'tipo' => 'comentarios',
                        'comentarios' =>
                            ComentarioModel::getByAnimal($id_animal),
                        'animal' =>
                            AnimalModel::getById($id_animal),
                        'success' =>
                            'Comentario añadido correctamente'
                    ]
                );
            }

        } else {

            $animal =
                AnimalModel::getById($id_animal);

            $this->vista->showView(
                "formulario",
                [
                    'tipo' => 'comentario',
                    'animal' => $animal
                ]
            );
        }
    }

    public function store(int $idAnimal)
    {
        try {

            $data = $_POST;

            $comentario = new ComentarioVo(
                null,
                trim($data['contenido']),
                (int) $data['puntuacion'],
                date('Y-m-d H:i:s'),
                (int) $_SESSION['usuario']['id'],
                $idAnimal
            );

            $ok = ComentarioModel::add($comentario);


            if (!$ok) {

                $this->vista->showView(
                    "formulario",
                    [
                        'tipo' => 'comentario',
                        'animal' =>
                            AnimalModel::getById($idAnimal),
                        'errores' => [
                            'No se pudo añadir el comentario'
                        ]
                    ]
                );

                return;
            }

            $this->vista->showView(
                'listado',
                [
                    'tipo' => 'comentarios',
                    'comentarios' =>
                        ComentarioModel::getByAnimal($idAnimal),
                    'animal' =>
                        AnimalModel::getById($idAnimal),
                    'success' =>
                        'Comentario añadido correctamente'
                ]
            );

        } catch (\Throwable $th) {

            error_log(
                "ComentarioController->store() " .
                $th->getMessage()
            );

            $this->vista->showView(
                "formulario",
                [
                    'tipo' => 'comentario',
                    'animal' =>
                        AnimalModel::getById($idAnimal),
                    'errores' => [
                        'Error al añadir comentario'
                    ]
                ]
            );
        }
    }

    public function show(int $idAnimal, int $idComentario)
    {
        try {

            $comentario = ComentarioModel::getById($idComentario);

            if (!$comentario) {

                $this->vista->showView(
                    'listado',
                    [
                        'tipo' => 'comentarios',
                        'comentarios' =>
                            ComentarioModel::getByAnimal($idAnimal),
                        'animal' =>
                            AnimalModel::getById($idAnimal),
                        'errores' => [
                            'Comentario no encontrado'
                        ]
                    ]
                );
                return;
            }

            $animal = AnimalModel::getById($comentario->getIdAnimal());
            $usuario = UsuarioModel::getById($comentario->getIdUsuario());

            $this->vista->showView(
                "detalle",
                [
                    'tipo' => 'comentario',
                    'comentario' => $comentario,
                    'animal' => $animal,
                    'usuario' => $usuario
                ]
            );

        } catch (\Throwable $th) {

            error_log(
                "ComentarioController->show() " .
                $th->getMessage()
            );

            $this->vista->showView(
                'listado',
                [
                    'tipo' => 'comentarios',
                    'comentarios' =>
                        ComentarioModel::getByAnimal($idAnimal),
                    'errores' => [
                        'Error al mostrar el comentario'
                    ]
                ]
            );
        }
    }

    public function update(int $idAnimal, int $idComentario)
    {
        try {

            $comentarioActual = ComentarioModel::getById($idComentario);
            $comentario = new ComentarioVo();
            $comentario
                ->setIdComentario($idComentario)
                ->setContenido(
                    trim($_POST['contenido'])
                )
                ->setPuntuacion(
                    (int) $_POST['puntuacion']
                )
                ->setFecha(
                    $comentarioActual->getFecha()
                )
                ->setIdUsuario(
                    $comentarioActual->getIdUsuario()
                )
                ->setIdAnimal(
                    $comentarioActual->getIdAnimal()
                );

            $ok = ComentarioModel::update($comentario);

            if ($ok) {

                $this->vista->showView(
                    "detalle",
                    [
                        'tipo' => 'comentario',
                        'comentario' =>
                            ComentarioModel::getById($idComentario),
                        'animal' =>
                            AnimalModel::getById(
                                $idAnimal
                            ),
                        'usuario' =>
                            UsuarioModel::getById(
                                $comentarioActual->getIdUsuario()
                            ),
                        'success' =>
                            'Comentario modificado correctamente'
                    ]
                );

                exit;
            }

            $this->vista->showView(
                "detalle",
                [
                    'tipo' => 'comentario',
                    'comentario' =>
                        $comentarioActual,
                    'animal' =>
                        AnimalModel::getById(
                            $idAnimal
                        ),
                    'usuario' =>
                        UsuarioModel::getById(
                            $comentarioActual->getIdUsuario()
                        ),
                    'errores' => [
                        'No se pudo modificar el comentario'
                    ]
                ]
            );

        } catch (\Throwable $th) {

            error_log(
                "ComentarioController->update() " .
                $th->getMessage()
            );

            $this->vista->showView(
                "detalle",
                [
                    'tipo' => 'comentario',
                    'comentario' =>
                        ComentarioModel::getById($idComentario),
                    'animal' =>
                        AnimalModel::getById(
                            $idAnimal
                        ),
                    'usuario' =>
                        UsuarioModel::getById(
                            $comentarioActual->getIdUsuario()
                        ),
                    'errores' => [
                        'Error al modificar comentario'
                    ]
                ]
            );
        }
    }

    public function destroy(int $idAnimal, int $idComentario)
    {
        try {

            $comentario = ComentarioModel::getById($idComentario);

            if (!ComentarioModel::delete($idComentario)) {

                $this->vista->showView(
                    "detalle",
                    [
                        'tipo' => 'comentario',
                        'comentario' => $comentario,
                        'animal' =>
                            AnimalModel::getById(
                                $idAnimal
                            ),
                        'usuario' =>
                            UsuarioModel::getById(
                                $comentario->getIdUsuario()
                            ),
                        'errores' => [
                            'No se pudo eliminar el comentario'
                        ]
                    ]
                );
                return;
            }

            $this->vista->showView(
                'listado',
                [
                    'tipo' => 'comentarios',
                    'comentarios' =>
                        ComentarioModel::getByAnimal($comentario->getIdAnimal()),
                    'animal' =>
                        AnimalModel::getById($idAnimal),
                    'success' =>
                        'Comentario eliminado correctamente'
                ]
            );

        } catch (\Throwable $th) {

            error_log(
                "ComentarioController->destroy() " .
                $th->getMessage()
            );

            $this->vista->showView(
                "detalle",
                [
                    'tipo' => 'comentario',
                    'comentario' =>
                        ComentarioModel::getById($idComentario),
                    'errores' => [
                        $th->getMessage()
                    ]
                ]
            );
        }
    }
}